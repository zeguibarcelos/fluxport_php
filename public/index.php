<?php
// public/index.php
require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

// Função utilitária para obter counts com fallback se sem PDO
function fetchCount($pdo, $sql, $fallback = 0) {
    if ($pdo) {
        try {
            return (int)$pdo->query($sql)->fetchColumn();
        } catch (Exception $e) { return $fallback; }
    }
    return $fallback;
}

$docksOccupied = fetchCount($pdo, "SELECT COUNT(*) FROM docks WHERE occupied=1", 2);
$vesselsInPort = fetchCount($pdo, "SELECT COUNT(*) FROM vessels WHERE dock_id IS NOT NULL", 1);
$cargosWaiting = fetchCount($pdo, "SELECT COUNT(*) FROM cargos WHERE status='waiting'", 3);
$resourcesAvailable = fetchCount($pdo, "SELECT COUNT(*) FROM resources WHERE available=1", 2);
?>

<div class="main">
  <div class="header-row">
    <h1>Dashboard</h1>
    <div class="meta">Bem-vindo ao FluxPort</div>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Docas ocupadas</h3>
      <p><?= $docksOccupied ?></p>
    </div>
    <div class="card">
      <h3>Embarcações no porto</h3>
      <p><?= $vesselsInPort ?></p>
    </div>
    <div class="card">
      <h3>Cargas em espera</h3>
      <p><?= $cargosWaiting ?></p>
    </div>
    <div class="card">
      <h3>Recursos disponíveis</h3>
      <p><?= $resourcesAvailable ?></p>
    </div>
  </div>

  <section style="margin-top:20px;">
    <h2>Últimas embarcações</h2>
    <?php
    if ($pdo) {
        $stmt = $pdo->query("SELECT id,name,status FROM vessels ORDER BY id DESC LIMIT 6");
        $rows = $stmt->fetchAll();
    } else {
        $rows = [
            ['id'=>1,'name'=>'MV Atlantic','status'=>'docked'],
            ['id'=>2,'name'=>'SS Voyager','status'=>'at_sea']
        ];
    }
    ?>
    <table class="table">
      <thead><tr><th>ID</th><th>Nome</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr><td><?= htmlspecialchars($r['id']) ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['status']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
