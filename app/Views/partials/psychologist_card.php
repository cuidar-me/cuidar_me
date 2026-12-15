<?php /** @var array $p */ $base = $config['base_url']; ?>
<article class="psych-card">
  <!-- Lado Esquerdo: Perfil e Bio -->
  <div class="psych-left">
    <div class="psych-header">
      <div class="psych-avatar">
        <?php if (!empty($p['photo'])): ?>
          <img src="<?= $base ?>/<?= htmlspecialchars($p['photo']) ?>"
               alt="Foto de <?= htmlspecialchars($p['name']) ?>"
               width="80" height="80"
               loading="lazy" decoding="async">
        <?php else: ?>
          <?= strtoupper(substr($p['name'], 0, 1)) ?>
        <?php endif; ?>
      </div>
      <div class="psych-info">
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <div class="psych-crp">CRP <?= htmlspecialchars($p['crp']) ?></div>
      </div>
    </div>

    <div class="psych-price">R$ <?= number_format($p['price'], 0, ',', '.') ?></div>
    <div class="psych-rating">⭐ <?= number_format($p['rating'], 1) ?> (<?= rand(10, 50) ?>)</div>
    <span style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">50 min</span>

    <div class="psych-bio">
      <strong>Sobre mim</strong><br>
      <?= htmlspecialchars($p['bio']) ?>
    </div>
    <a href="<?= $base ?>/psicologo/<?= $p['id'] ?>" style="color: var(--cta); font-weight: 600; font-size: 0.9rem; margin-top: 0.5rem; display: inline-block;">Ver perfil completo</a>
  </div>

  <!-- Lado Direito: Agenda -->
  <div class="psych-right">
    <div class="schedule-header">
      <span>&lt;</span>
      <span>qui 26 nov</span>
      <span>sex 27 nov</span>
      <span>sáb 28 nov</span>
      <span>&gt;</span>
    </div>

    <div class="schedule-days">
      <!-- Simulação de horários estáticos para o protótipo visual -->
      <div class="day-col">
        <span>07:00</span>
        <span>08:00</span>
      </div>
      <div class="day-col">
        <span>08:00</span>
        <div class="time-slot">08:00</div>
      </div>
      <div class="day-col">
        <span>08:30</span>
        <div class="time-slot">08:30</div>
      </div>
      <div class="day-col">
        <span>09:00</span>
        <div class="time-slot">09:00</div>
      </div>
    </div>

    <!-- Botão de Agendar -->
    <a href="<?= $base ?>/agendar/<?= $p['id'] ?>" class="btn-schedule" style="text-decoration: none; background: var(--primary); color: white;">Agendar</a>
  </div>
</article>