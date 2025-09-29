<?php
// public/reports.php
require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="main">
  <div class="header-row">
    <h1>Relatórios</h1>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Relatório de Embarcações em Porto</h3>
      <?php
      if ($pdo) {
          $stmt = $pdo->query("SELECT v.id, v.name, v.status, d.name as dock 
                               FROM vessels v 
                               LEFT JOIN docks d ON v.dock_id = d.id 
                               WHERE v.dock_id IS NOT NULL");
          $rows = $stmt->fetchAll();
      } else {
          $rows = [
            ['id'=>1,'name'=>'MV Atlantic','status'=>'Atracada','dock'=>'Doca 1'],
          ];
      }
      ?>
      <table class="table">
        <thead><tr><th>ID</th><th>Nome</th><th>Status</th><th>Doca</th></tr></thead>
        <tbody>
        <?php foreach($rows as $r): ?>
          <tr><td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['status']) ?></td><td><?= htmlspecialchars($r['dock'] ?? '-') ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <h3>Relatório de Movimentação de Cargas</h3>
      <?php
      if ($pdo) {
          $stmt = $pdo->query("SELECT c.id, c.description, c.status, v.name as vessel 
                               FROM cargos c 
                               LEFT JOIN vessels v ON c.vessel_id = v.id");
          $rows = $stmt->fetchAll();
      } else {
          $rows = [
            ['id'=>1,'description'=>'Container A','status'=>'Esperando','vessel'=>null],
            ['id'=>2,'description'=>'Grãos a granel','status'=>'Carregado','vessel'=>'MV Atlantic'],
          ];
      }
      ?>
      <table class="table">
        <thead><tr><th>ID</th><th>Descrição</th><th>Status</th><th>Embarcação</th></tr></thead>
        <tbody>
        <?php foreach($rows as $r): ?>
          <tr><td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['description']) ?></td><td><?= htmlspecialchars($r['status']) ?></td><td><?= htmlspecialchars($r['vessel'] ?? '-') ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <h3>Relatório de Utilização de Docas</h3>
      <?php
      if ($pdo) {
          $stmt = $pdo->query("SELECT d.id, d.name, d.occupied FROM docks d");
          $rows = $stmt->fetchAll();
      } else {
          $rows = [
            ['id'=>1,'name'=>'Doca 1','occupied'=>1],
            ['id'=>2,'name'=>'Doca 2','occupied'=>0],
          ];
      }
      ?>
      <table class="table">
        <thead><tr><th>ID</th><th>Nome</th><th>Ocupada</th></tr></thead>
        <tbody>
        <?php foreach($rows as $r): ?>
          <tr><td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['occupied'] ? 'Sim' : 'Não' ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
