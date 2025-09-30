<?php
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main" style="padding:24px;">
  <div class="header-row">
    <h1>Nova Embarcação</h1>
    <a href="vessels.php" class="btn">← Voltar</a>
  </div>

  <div id="errors" style="display:none; background:#fee2e2; border-left:4px solid #f87171; padding:12px; margin-top:16px;"></div>

  <form id="vesselForm" style="margin-top:16px; display:flex; flex-direction:column; gap:16px;">
    <label>
      <strong>Nome</strong>
      <input type="text" name="nome" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
    </label>

    <div style="display:flex; gap:12px;">
      <label style="flex:1;">
        <strong>Tipo</strong>
        <select name="tipo" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
          <option value="">— Selecionar —</option>
          <option value="carga">Carga</option>
          <option value="rebocador">Rebocador</option>
          <option value="petroleiro">Petroleiro</option>
        </select>
      </label>

      <label style="flex:1;">
        <strong>Bandeira</strong>
        <input type="text" name="bandeira" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
      </label>
    </div>

    <label>
      <strong>Proprietário</strong>
      <input type="text" name="proprietario" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
    </label>

    <div style="display:flex; gap:12px;">
      <label style="flex:1;">
        <strong>Comprimento (m)</strong>
        <input type="number" name="comprimento" step="0.1" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
      </label>

      <label style="flex:1;">
        <strong>Largura (m)</strong>
        <input type="number" name="largura" step="0.1" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
      </label>
    </div>

    <div style="display:flex; gap:12px;">
      <button type="submit" class="btn">Salvar Embarcação</button>
      <a href="vessels.php" class="btn" style="background:#e6e9ef;color:#111;text-decoration:none;padding:10px;border-radius:6px;">Cancelar</a>
    </div>
  </form>
</div>

<script>
document.getElementById('vesselForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const errorsDiv = document.getElementById('errors');
  errorsDiv.style.display = 'none';
  errorsDiv.innerHTML = '';

  const formData = new FormData(this);
  const payload = Object.fromEntries(formData.entries());

  // Converte comprimento e largura para números
  payload.comprimento = parseFloat(payload.comprimento);
  payload.largura = parseFloat(payload.largura);

  // Validações simples no front-end
  const errors = [];
  if (!payload.nome) errors.push('O campo Nome é obrigatório.');
  if (!payload.tipo) errors.push('O campo Tipo é obrigatório.');
  if (!payload.bandeira) errors.push('O campo Bandeira é obrigatório.');
  if (!payload.proprietario) errors.push('O campo Proprietário é obrigatório.');
  if (isNaN(payload.comprimento) || payload.comprimento <= 0) errors.push('Comprimento inválido.');
  if (isNaN(payload.largura) || payload.largura <= 0) errors.push('Largura inválida.');

  if (errors.length > 0) {
    errorsDiv.innerHTML = '<strong>Foram encontrados erros:</strong><ul>' + errors.map(e => `<li>${e}</li>`).join('') + '</ul>';
    errorsDiv.style.display = 'block';
    return;
  }

  try {
    const response = await fetch('http://localhost:8080/cadastrar', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const text = await response.text();

    if (response.ok) {
      alert('Embarcação cadastrada com sucesso!');
      window.location.href = 'vessels.php';
    } else {
      errorsDiv.innerHTML = '<strong>Erro:</strong> ' + text;
      errorsDiv.style.display = 'block';
    }
  } catch (err) {
    errorsDiv.innerHTML = '<strong>Erro de conexão:</strong> ' + err.message;
    errorsDiv.style.display = 'block';
  }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
