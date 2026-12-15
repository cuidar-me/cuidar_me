<?php $base = $config['base_url']; ?>
<section class="section form-section">
  <div class="container form-card">
    <h1>Agendar com <?= htmlspecialchars($psychologist['name']) ?></h1>
    <form method="POST" action="<?= $base ?>/agendar/<?= $psychologist['id'] ?>" class="form">
      <label>Data<input type="date" name="date" required min="<?= date('Y-m-d') ?>"></label>
      <label>Horário
        <select name="time" required>
          <option value="">Selecione...</option>
          <option>09:00</option><option>10:00</option><option>11:00</option>
          <option>14:00</option><option>15:00</option><option>16:00</option>
        </select>
      </label>
      <button class="btn btn-primary btn-block" type="submit">Confirmar agendamento</button>
    </form>
  </div>
</section>