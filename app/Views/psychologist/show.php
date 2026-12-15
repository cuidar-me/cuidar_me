<?php $base = $config['base_url']; ?>
<section class="section" style="padding: 4rem 20px; max-width: 800px; margin: 0 auto;">
  <div class="form-card" style="max-width: 100%;">
    <div style="display: flex; gap: 2rem; align-items: center; margin-bottom: 2rem;">
      <div class="psych-avatar" style="width: 120px; height: 120px; font-size: 3rem;">
        <?php if (!empty($psychologist['photo'])): ?>
          <img src="<?= $base ?>/<?= htmlspecialchars($psychologist['photo']) ?>"
               alt="Foto de <?= htmlspecialchars($psychologist['name']) ?>"
               width="120" height="120"
               loading="lazy" decoding="async">
        <?php else: ?>
          <?= strtoupper(substr($psychologist['name'], 0, 1)) ?>
        <?php endif; ?>
      </div>
      <div>
        <h1 style="margin-bottom: 0.5rem;"><?= htmlspecialchars($psychologist['name']) ?></h1>
        <p style="color: var(--text-muted); font-size: 1.1rem;"><?= htmlspecialchars($psychologist['specialty']) ?></p>
        <p style="font-weight: 600; color: var(--text-muted);">CRP <?= htmlspecialchars($psychologist['crp']) ?> · ⭐ <?= $psychologist['rating'] ?></p>
      </div>
    </div>

    <h2 style="font-size: 1.3rem; margin-bottom: 1rem;">Sobre mim</h2>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 2rem;"><?= htmlspecialchars($psychologist['bio']) ?></p>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border); padding-top: 2rem;">
      <div style="font-size: 1.5rem; font-weight: bold;">R$ <?= number_format($psychologist['price'], 2, ',', '.') ?> <span style="font-size: 1rem; font-weight: normal; color: var(--text-muted);">/ sessão</span></div>
      <a class="btn btn-primary btn-lg" href="<?= $base ?>/agendar/<?= $psychologist['id'] ?>">Agendar consulta</a>
    </div>
  </div>
</section>