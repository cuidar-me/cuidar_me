<?php 
// Garante que a sessão está disponível
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$base = $config['base_url']; 
$logged = isset($_SESSION['user_id']); 
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<header class="navbar">
  <div class="nav-inner">
    <a href="<?= $base ?>/" class="brand">
      <!-- Ícone SVG de linha contínua (Nó Desatado) -->
      <svg width="32" height="32" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
        <path d="M 10 50 C 30 10, 50 90, 90 50" stroke="#319795" stroke-width="6" fill="none" stroke-linecap="round"/>
      </svg>
      <span>Cuidar<em>.me</em></span>
    </a>
    
    <nav class="nav-links">
      <a href="<?= $base ?>/busca">Encontrar psicólogo</a>
      <a href="<?= $base ?>/profissionais">Para Profissionais</a>
      <a href="<?= $base ?>/#sobre">Sobre</a>
      
      <?php if ($logged): ?>
        <a href="<?= $base ?>/painel">Meu painel</a>
        <?php if ($isAdmin): ?>
          <a href="<?= $base ?>/admin">Admin</a>
        <?php endif; ?>
        <form method="POST" action="<?= $base ?>/logout" style="display:inline; margin:0;">
          <button class="btn btn-outline" type="submit" style="border:none; background:transparent; cursor:pointer; font-family:inherit; font-size:inherit; color:inherit;">Sair</button>
        </form>
      <?php else: ?>
        <a href="<?= $base ?>/login" class="btn btn-outline">Entrar</a>
        <a href="<?= $base ?>/registro" class="btn btn-primary">Cadastrar</a>
      <?php endif; ?>
    </nav>

    <!-- Menu Mobile -->
    <button class="nav-toggle" aria-label="Abrir menu" onclick="document.querySelector('.nav-links').classList.toggle('active')">☰</button>
  </div>
</header>