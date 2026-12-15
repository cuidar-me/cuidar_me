<?php $base = $config['base_url']; ?>
<section class="section form-section">
  <div class="container form-card">
    <h1>Criar conta</h1>
    <p>Leva menos de 1 minuto.</p>
    <form method="POST" action="<?= $base ?>/registro" class="form">
      <label>Nome completo<input type="text" name="name" required></label>
      <label>E-mail<input type="email" name="email" required></label>
      <label>Senha<input type="password" name="password" minlength="6" required></label>
      <label>Confirme a senha<input type="password" name="password_confirm" minlength="6" required></label>
      <button class="btn btn-primary btn-block" type="submit">Cadastrar</button>
    </form>
    <p class="form-alt">Já tem conta? <a href="<?= $base ?>/login">Entrar</a></p>
  </div>
</section>