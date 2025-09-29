<?php
// public/cargo_create.php
require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

$errors = [];
$old = [
  'description' => '',
  'weight' => '',
  'origin' => '',
  'destination' => '',
  'status' => '',
  'vessel_id' => ''
];

// carregar embarcações disponíveis
$vessels = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT id, name FROM vessels ORDER BY name");
    $vessels = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = trim($_POST['description'] ?? '');
    $weight = trim($_POST['weight'] ?? '');
    $origin = trim($_POST['origin'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $vessel_id = $_POST['vessel_id'] !== '' ? (int)$_POST['vessel_id'] : null;

    $old = compact('description','weight','origin','destination','status','vessel_id');

    if ($description === '') $errors[] = "Descrição obrigatória.";
    if ($weight === '' || !ctype_digit(strval($weight))) $errors[] = "Peso inválido.";
    if ($origin === '') $errors[] = "Origem obrigatória.";
    if ($destination === '') $errors[] = "Destino obrigatório.";
    if ($status === '') $errors[] = "Status obrigatório.";

    if (empty($errors)) {
        if ($pdo) {
            try {
                $sql = "INSERT INTO cargos (description, weight, origin, destination, status, vessel_id) 
                        VALUES (:description, :weight, :origin, :destination, :status, :vessel_id)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':description' => $description,
                    ':weight' => (int)$weight,
                    ':origin' => $origin,
                    ':destination' => $destination,
                    ':status' => $status,
                    ':vessel_id' => $vessel_id
                ]);
                header("Location: cargos.php?msg=created");
                exit;
            } catch (PDOException $e) {
                $errors[] = "Erro ao salvar no banco: " . $e->getMessage();
            }
        } else {
            $errors[] = "Banco de dados não configurado.";
        }
    }
}
?>

<div class="main">
  <div class="header-row">
    <h1>Nova Carga</h1>
    <a href="cargos.php" class="btn">← Voltar</a>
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
      <label><strong>Descrição</strong><br>
        <input type="text" name="description" value="<?= htmlspecialchars($old['description']) ?>" required>
      </label>

      <label style="margin-top:12px;"><strong>Peso (kg)</strong><br>
        <input type="number" name="weight" min="0" value="<?= htmlspecialchars($old['weight']) ?>" required>
      </label>

      <div style="display:flex;gap:12px;margin-top:12px;">
        <label style="flex:1;">
          <strong>Origem</strong><br>
          <input type="text" name="origin" value="<?= htmlspecialchars($old['origin']) ?>" required>
        </label>
        <label style="flex:1;">
          <strong>Destino</strong><br>
          <input type="text" name="destination" value="<?= htmlspecialchars($old['destination']) ?>" required>
        </label>
      </div>

      <div style="display:flex;gap:12px;margin-top:12px;">
        <label style="flex:1;">
          <strong>Status</strong><br>
          <select name="status" required>
            <option value="">— Selecionar —</option>
            <option value="Em Espera" <?= $old['status']==='Em Espera' ? 'selected':'' ?>>Em Espera</option>
            <option value="Embarcada" <?= $old['status']==='Embarcada' ? 'selected':'' ?>>Embarcada</option>
            <option value="Desembarcada" <?= $old['status']==='Desembarcada' ? 'selected':'' ?>>Desembarcada</option>
          </select>
        </label>

        <label style="flex:1;">
          <strong>Embarcação</strong><br>
          <select name="vessel_id">
            <option value="">— Nenhuma —</option>
            <?php foreach($vessels as $v): ?>
              <option value="<?= $v['id'] ?>" <?= $old['vessel_id']==$v['id']?'selected':'' ?>>
                <?= htmlspecialchars($v['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>

      <div style="margin-top:16px; display:flex; gap:8px;">
        <button type="submit" class="btn">Salvar Carga</button>
        <a href="cargos.php" class="btn" style="background:#e6e9ef;color:#111;">Cancelar</a>
      </div>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
