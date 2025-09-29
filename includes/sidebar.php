<?php
// includes/sidebar.php
?>
<input type="checkbox" id="nav-toggle" class="nav-toggle" />
<nav class="sidebar">
  <div class="brand">
    <label for="nav-toggle" class="toggle-btn" title="Alternar menu">☰</label>
    <span class="brand-name">FluxPort</span>
  </div>

  <ul class="menu">
    <li>
      <a href="/index.php">
        <!-- Ícone Dashboard (home refinado) -->
        <svg class="icon icon-home" width="20" height="20" viewBox="0 0 24 24" role="img" aria-hidden="false" focusable="false" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <title>Dashboard</title>
          <path d="M3 10.5L12 4l9 6.5" />
          <path d="M5 10.5v8.5a1 1 0 0 0 1 1h3.5v-6h5v6H18a1 1 0 0 0 1-1v-8.5" />
          <rect x="10" y="13" width="4" height="4" rx="0.6" />
        </svg>
        Dashboard
      </a>
    </li>

    <li>
      <a href="/vessels.php">
        <!-- Ícone Embarcações (navio com chaminé e ondas) -->
        <svg class="icon icon-ship" width="20" height="20" viewBox="0 0 24 24" role="img" aria-hidden="false" focusable="false" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <title>Embarcações</title>
          <path d="M3 16s3-3 9-3 9 3 9 3-1-6-9-6-9 6-9 6z" />
          <path d="M7 13v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
          <path d="M12 6v3" />
          <rect x="9.5" y="3.5" width="5" height="2" rx="0.4" />
          <path d="M3.5 19.5c1-.5 2-.5 3 0s2 .5 3 0 2-.5 3 0 2 .5 3 0 2-.5 3 0" stroke-linecap="round" />
        </svg>
        Embarcações
      </a>
    </li>

    <li>
      <a href="/cargos.php">
        <!-- Ícone Cargas (container estilizado) -->
        <svg class="icon icon-container" width="20" height="20" viewBox="0 0 24 24" role="img" aria-hidden="false" focusable="false" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <title>Cargas</title>
          <rect x="2.5" y="5" width="19" height="12" rx="1" />
          <path d="M6 8.5h12" />
          <path d="M6 12h12" />
          <path d="M6 15.5h12" />
          <path d="M9 5v-1.5" stroke-linecap="butt" />
        </svg>
        Cargas
      </a>
    </li>

    <li>
      <a href="/reports.php">
        <!-- Ícone Relatórios (documento com linhas) -->
        <svg class="icon icon-report" width="20" height="20" viewBox="0 0 24 24" role="img" aria-hidden="false" focusable="false" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <title>Relatórios</title>
          <path d="M14 2H6a1 1 0 0 0-1 1v18a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8z" />
          <path d="M14 2v6h6" />
          <line x1="8" y1="12" x2="16" y2="12" />
          <line x1="8" y1="15" x2="16" y2="15" />
          <line x1="8" y1="18" x2="12" y2="18" />
        </svg>
        Relatórios
      </a>
    </li>

    <li>
      <a href="/users.php">
        <!-- Ícone Usuários (duas silhuetas) -->
        <svg class="icon icon-users" width="20" height="20" viewBox="0 0 24 24" role="img" aria-hidden="false" focusable="false" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <title>Usuários</title>
          <circle cx="9" cy="8" r="3" />
          <path d="M6 20v-1a4 4 0 0 1 4-4h2" />
          <circle cx="17" cy="10" r="2.2" />
          <path d="M15 18.5c0-1.5 1.2-2.5 2.7-2.5 1.5 0 2.3 1 2.3 2.5" />
        </svg>
        Usuários
      </a>
    </li>
  </ul>

  <div class="sidebar-footer">
    <small>v1.0</small>
  </div>
</nav>

<!-- Sugestão de CSS (adicione ao seu arquivo de estilos) -->
<style>
  .sidebar .menu { list-style: none; padding: 0; margin: 1.2rem 0; }
  .sidebar .menu li { margin: 0.2rem 0; }
  .sidebar a { display: flex; align-items: center; gap: 0.6rem; color: inherit; text-decoration: none; padding: 0.6rem 0.8rem; border-radius: 8px; transition: background-color .16s ease, transform .14s ease; }
  .sidebar a:hover { background-color: rgba(0,0,0,0.04); transform: translateX(4px); }
  .icon { width: 20px; height: 20px; flex: 0 0 20px; display: inline-block; vertical-align: middle; }
  /* ajuste fino para centralizar texto com o ícone em diferentes fontes */
  .sidebar .menu a { line-height: 1; }
  /* foco acessível */
  .sidebar a:focus { outline: 2px solid rgba(0,123,255,0.25); outline-offset: 2px; }
</style>
