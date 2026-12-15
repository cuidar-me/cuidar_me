<?php $base = $config['base_url']; ?>
<section class="section">
  <div class="container">
    <h1>Olá, <?= htmlspecialchars(Session::get('user_name', 'Paciente')) ?> 👋</h1>
    <h2>Minhas consultas</h2>
    <?php if (empty($appointments)): ?>
      <p>Você ainda não tem consultas. <a href="<?= $base ?>/busca">Encontre um psicólogo</a>.</p>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Psicólogo</th><th>Data</th><th>Hora</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($appointments as $a): ?>
          <tr>
            <td><?= $a['psych_id'] ?></td>
            <td><?= htmlspecialchars($a['date']) ?></td>
            <td><?= htmlspecialchars($a['time']) ?></td>
            <td><span class="badge"><?= $a['status'] ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</section>