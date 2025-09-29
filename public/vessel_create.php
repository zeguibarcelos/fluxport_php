<?php
// public/vessel_create.php
require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

// inicializa variáveis
$errors = [];
$old = [
  'name' => '',
  'type' => '',
  'flag' => '',
  'capacity' => '',
  'owner' => '',
  'arrival_date' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // coletar e trim
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $flag = trim($_POST['flag'] ?? '');
    $capacity = trim($_POST['capacity'] ?? '');
    $owner = trim($_POST['owner'] ?? '');
    $arrival_date = trim($_POST['arrival_date'] ?? '');

    // manter valores antigos em caso de erro
    $old = compact('name','type','flag','capacity','owner','arrival_date');

    // validações simples
    if ($name === '') $errors[] = "O campo Nome é obrigatório.";
    if ($type === '') $errors[] = "O campo Tipo é obrigatório.";
    if ($flag === '') $errors[] = "O campo Bandeira é obrigatório.";
    if ($capacity === '' || !ctype_digit(strval($capacity))) $errors[] = "Capacidade inválida (use número inteiro).";
    if ($owner === '') $errors[] = "O campo Proprietário é obrigatório.";
    if ($arrival_date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $arrival_date)) $errors[] = "Data de chegada inválida (use YYYY-MM-DD).";

    // se válido, insere
    if (empty($errors)) {
        if ($pdo) {
            try {
                $sql = "INSERT INTO vessels (name, `type`, `flag`, capacity, `owner`, arrival_date, status) 
                        VALUES (:name, :type, :flag, :capacity, :owner, :arrival_date, :status)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':name' => $name,
                    ':type' => $type,
                    ':flag' => $flag,
                    ':capacity' => (int)$capacity,
                    ':owner' => $owner,
                    ':arrival_date' => $arrival_date,
                    ':status' => 'Aguardando Autorização' // estado inicial (adeque ao seu fluxo)
                ]);
                // redirect para lista com mensagem de sucesso
                header("Location: vessels.php?msg=created");
                exit;
            } catch (PDOException $e) {
                $errors[] = "Erro ao salvar no banco: " . $e->getMessage();
            }
        } else {
            // fallback quando não há Conexão PDO (mock)
            $errors[] = "Banco de dados não configurado. Execute o ALTER TABLE e configure includes/db.php.";
        }
    }
}
?>

<div class="main">
  <div class="header-row">
    <h1>Nova Embarcação</h1>
    <a href="vessels.php" class="btn">← Voltar</a>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="card" style="border-left:4px solid #f87171;">
      <strong>Foram encontrados erros:</strong>
      <ul>
        <?php foreach($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" style="margin-top:16px; max-width:760px;">
    <div class="card">
      <label><strong>Nome</strong><br>
        <input type="text" name="name" value="<?= htmlspecialchars($old['name']) ?>" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6e9ef;margin-top:6px;">
      </label>

      <div style="display:flex;gap:12px;margin-top:12px;">
        <label style="flex:1;">
          <strong>Tipo</strong><br>
          <select name="type" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6e9ef;margin-top:6px;">
            <option value="">— Selecionar —</option>
            <option value="Cargo" <?= $old['type']==='Cargo' ? 'selected' : '' ?>>Cargo</option>
            <option value="Passenger" <?= $old['type']==='Passenger' ? 'selected' : '' ?>>Passageiros</option>
            <option value="Tanker" <?= $old['type']==='Tanker' ? 'selected' : '' ?>>Petroleiro / Tanque</option>
            <option value="Tug" <?= $old['type']==='Tug' ? 'selected' : '' ?>>Rebocador</option>
            <option value="Other" <?= $old['type']==='Other' ? 'selected' : '' ?>>Outro</option>
          </select>
        </label>

        <label style="flex:1;">
          <strong>Bandeira</strong><br>
          <input type="text" name="flag" value="<?= htmlspecialchars($old['flag']) ?>" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6e9ef;margin-top:6px;">
        </label>
      </div>

      <div style="display:flex;gap:12px;margin-top:12px;">
        <label style="flex:1;">
          <strong>Capacidade (ton)</strong><br>
          <input type="number" name="capacity" min="0" value="<?= htmlspecialchars($old['capacity']) ?>" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6e9ef;margin-top:6px;">
        </label>

        <label style="flex:1;">
          <strong>Proprietário</strong><br>
          <input type="text" name="owner" value="<?= htmlspecialchars($old['owner']) ?>" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6e9ef;margin-top:6px;">
        </label>
      </div>

      <div style="margin-top:12px;">
        <label>
          <strong>Data de chegada</strong><br>
          <input type="date" name="arrival_date" value="<?= htmlspecialchars($old['arrival_date']) ?>" required style="padding:8px;border-radius:6px;border:1px solid #e6e9ef;margin-top:6px;">
        </label>
      </div>

      <div style="margin-top:16px; display:flex; gap:8px;">
        <button type="submit" class="btn">Salvar Embarcação</button>
        <a href="vessels.php" class="btn" style="background:#e6e9ef;color:#111;">Cancelar</a>
      </div>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
