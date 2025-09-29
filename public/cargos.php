<?php
// public/cargos.php
require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="main">
  <div class="header-row">
    <h1>Gerenciar Cargas</h1>
<a href="cargo_create.php" class="btn">+ Nova Carga</a>
  </div>
  <?php if (!empty($_GET['msg']) && $_GET['msg']==='created'): ?>
  <div class="card" style="margin-top:12px;border-left:4px solid #34d399;">
    Carga cadastrada com sucesso.
  </div>
<?php endif; ?>


  <?php
  if ($pdo) {
      $stmt = $pdo->query("SELECT c.id, c.description, c.status, v.name as vessel 
                           FROM cargos c 
                           LEFT JOIN vessels v ON c.vessel_id = v.id 
                           ORDER BY c.id DESC");
      $rows = $stmt->fetchAll();
  } else {
      $rows = [
        ['id'=>1,'description'=>'Container A','status'=>'Em Espera','vessel'=>null],
        ['id'=>2,'description'=>'Grãos a granel','status'=>'Embarcada','vessel'=>'MV Atlantic'],
      ];
  }
  ?>

  <table class="table">
    <thead><tr><th>ID</th><th>Descrição</th><th>Status</th><th>Embarcação</th><th>Ações</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['description']) ?></td>
          <td><?= htmlspecialchars($r['status']) ?></td>
          <td><?= htmlspecialchars($r['vessel'] ?? '-') ?></td>
          <td><a href="#">Editar</a> | <a href="#">Excluir</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
