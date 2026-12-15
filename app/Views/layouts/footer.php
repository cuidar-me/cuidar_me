<?php $base = $config['base_url']; ?>
<footer class="footer">
  <div class="container footer-inner">
    <div>
      <strong>Cuidar<em>.me</em></strong>
      <p>Plataforma de saúde mental idealizada por Felipe Carvalho, Psicólogo (CRP 06/00001), com mais de 10 anos de experiência clínica.</p>
    </div>
    <div>
      <h4>Navegação</h4>
      <a href="<?= $base ?>/busca">Psicólogos</a>
      <a href="<?= $base ?>/registro">Criar conta</a>
      <a href="<?= $base ?>/login">Entrar</a>
    </div>
    <div>
      <h4>Contato</h4>
      <p>contato@cuidar.me</p>
      <p>© <?= date('Y') ?> Cuidar.me — Todos os direitos reservados</p>
    </div>
  </div>
</footer>
<script src="<?= $base ?>/assets/js/app.js"></script>
</body>
</html>