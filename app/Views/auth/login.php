<?php $base = $config['base_url']; ?>
<section class="section form-section">
  <div class="container form-card">
    <h1>Entrar</h1>
    <form method="POST" action="<?= $base ?>/login" class="form">
      <label>E-mail<input type="email" name="email" required></label>
      <label>Senha<input type="password" name="password" required></label>
      <button class="btn btn-primary btn-block" type="submit">Entrar</button>
    </form>
    <p class="form-alt">Não tem conta? <a href="<?= $base ?>/registro">Cadastre-se</a></p>
  </div>
</section>