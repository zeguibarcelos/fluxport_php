<?php
// public/users.php
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">
  <div class="header-row">
    <h1>Gerenciar Usuários</h1>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Usuários Cadastrados</h3>
      <?php
      // Lista de usuários hardcoded
      $users = [
          ['id' => 1, 'username' => 'admin', 'role' => 'Administrador'],
      ];
      ?>
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Usuário</th>
            <th>Função</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($users as $user): ?>
            <tr>
              <td><?= $user['id'] ?></td>
              <td><?= htmlspecialchars($user['username']) ?></td>
              <td><?= htmlspecialchars($user['role']) ?></td>
              <td>
                <!-- Botão para trocar senha -->
                <form method="POST" action="change_password.php" style="display:inline;">
                  <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                  <button type="submit" class="btn">Trocar Senha</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
