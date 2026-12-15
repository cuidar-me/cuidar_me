<?php $base = $config['base_url']; ?>
<section class="search-header">
  <h1>Encontre seu psicólogo</h1>
  
  <!-- Filtros -->
  <form method="GET" action="<?= $base ?>/busca" class="filter-bar">
    <input type="text" name="specialty" placeholder="Especialidade ou transtorno (ex: Ansiedade)" value="<?= htmlspecialchars($filters['specialty'] ?? '') ?>">
    <input type="number" name="min_price" placeholder="Valor máximo da consulta (R$)" value="<?= htmlspecialchars($filters['max_price'] ?? '') ?>">
    <button class="btn btn-primary" type="submit">Buscar</button>
  </form>
</section>

<!-- Lista de Resultados -->
<section class="psych-list">
  <?php if(empty($psychologists)): ?>
    <p style="text-align: center; color: var(--text-muted);">Nenhum psicólogo encontrado com esses filtros.</p>
  <?php endif; ?>
  
  <?php foreach ($psychologists as $p): ?>
    <?php require __DIR__ . '/../partials/psychologist_card.php'; ?>
  <?php endforeach; ?>
</section>