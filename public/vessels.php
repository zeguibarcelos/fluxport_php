<?php
// public/vessels.php
require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="main">
   <div class="header-row">
    <h1>Gerenciar Embarcações</h1>
    <a href="vessel_create.php" class="btn">+ Nova Embarcação</a>
  </div>

  <?php if (!empty($_GET['msg']) && $_GET['msg'] === 'created'): ?>
    <div class="card" style="margin-top:12px;border-left:4px solid #34d399;">
      Embarcação criada com sucesso.
    </div>
  <?php endif; ?>

  <?php
  if ($pdo) {
      $stmt = $pdo->query("SELECT v.id, v.name, v.status, d.name as dock 
                           FROM vessels v 
                           LEFT JOIN docks d ON v.dock_id = d.id 
                           ORDER BY v.id DESC");
      $rows = $stmt->fetchAll();
  } else {
      $rows = [
        ['id'=>1,'name'=>'MV Atlantic','status'=>'Atracada','dock'=>'Doca 1'],
        ['id'=>2,'name'=>'SS Voyager','status'=>'Em Trânsito','dock'=>null],
      ];
  }
  ?>

 <table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Status</th>
      <th>Doca</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= htmlspecialchars($r['status']) ?></td>
        <td><?= htmlspecialchars($r['dock'] ?? '-') ?></td>
        <td>
          <a href="#">Editar</a> | 
          <a href="#">Excluir</a> | 
          <button 
            class="btn-atracar" 
            data-id="<?= $r['id'] ?>" 
            data-nome="<?= htmlspecialchars($r['name']) ?>" 
            data-bandeira="Brasil" 
            data-proprietario="Companhia Marítima X" 
            data-tipo="carga"
          >
            Atracar
          </button>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

 <script>
document.querySelectorAll(".btn-atracar").forEach(btn => {
  btn.addEventListener("click", async () => {
    const payload = {
      id: btn.dataset.id,
      nome: btn.dataset.nome,
      bandeira: btn.dataset.bandeira,
      proprietario: btn.dataset.proprietario,
      tipo: btn.dataset.tipo
    };

    try {
      const res = await fetch("http://localhost:8080/atracar", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(payload)
      });

      const text = await res.text();
      alert("Resposta: " + text);
    } catch (err) {
      alert("Erro ao atracar: " + err);
    }
  });
});
</script>