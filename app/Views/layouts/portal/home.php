<?php
/** Layout "Portal": carrossel de manchetes, faixa de últimas, grade por editoria e mais lidas. */
$catById = [];
foreach (($categories ?? []) as $c) {
    $catById[$c['id']] = $c;
}
$data = fn(array $p) => date('d/m/Y H:i', strtotime($p['published_at'] ?? $p['created_at']));
$link = fn(array $p) => BASE_URL . '/blog/' . htmlspecialchars($p['slug']);
$foto = fn(array $p) => htmlspecialchars(bh_image_url($p['featured_image']));
$selo = fn(array $p) => isset($catById[$p['category_id'] ?? 0])
    ? '<span class="p-badge">' . htmlspecialchars($catById[$p['category_id']]['name']) . '</span>' : '';

$principais = $heroPosts ?? [];
$slides = array_slice($principais, 0, 3);
$laterais = array_slice($principais, 3, 2);
$noTopo = array_column($principais, 'id');
$recentes = array_slice(array_values(array_filter($latestPosts ?? [], fn($p) => !in_array($p['id'], $noTopo))), 0, 6);
?>

<?php if (!empty($latestPosts)): ?>
<div class="p-ticker">
  <div class="container p-ticker-inner">
    <span class="p-ticker-label">Agora</span>
    <div class="p-ticker-window">
      <div class="p-ticker-track">
        <?php foreach (array_slice($latestPosts, 0, 8) as $p): ?>
          <a href="<?= $link($p) ?>"><?= htmlspecialchars($p['title']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($slides): ?>
<section class="container p-hero<?= $laterais ? '' : ' p-hero-solo' ?>">
  <div class="p-slider" data-slider>
    <?php foreach ($slides as $i => $p): ?>
      <a href="<?= $link($p) ?>" class="p-slide<?= $i === 0 ? ' active' : '' ?>">
        <img src="<?= $foto($p) ?>" alt="<?= htmlspecialchars($p['title']) ?>"<?= $i ? ' loading="lazy"' : ' fetchpriority="high"' ?>>
        <div class="p-overlay">
          <?= $selo($p) ?>
          <h2><?= htmlspecialchars($p['title']) ?></h2>
          <p><?= htmlspecialchars(bh_truncate($p['excerpt'] ?? '', 160)) ?></p>
        </div>
      </a>
    <?php endforeach; ?>
    <?php if (count($slides) > 1): ?>
      <div class="p-dots">
        <?php foreach ($slides as $i => $p): ?>
          <button type="button" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Manchete <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <?php if ($laterais): ?>
  <div class="p-side">
    <?php foreach ($laterais as $p): ?>
      <a href="<?= $link($p) ?>" class="p-tile">
        <img src="<?= $foto($p) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
        <div class="p-overlay"><?= $selo($p) ?><h3><?= htmlspecialchars($p['title']) ?></h3></div>
      </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
<?php else: ?>
<section class="container p-empty"><p>Ainda não há notícias publicadas.</p></section>
<?php endif; ?>

<div class="container p-columns">
  <div>
    <?php if ($recentes): ?>
    <h2 class="p-title">Últimas notícias</h2>
    <div class="p-grid">
      <?php foreach ($recentes as $p): ?>
        <a href="<?= $link($p) ?>" class="p-card" data-reveal>
          <div class="p-thumb"><img src="<?= $foto($p) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy"></div>
          <div class="p-body">
            <?= $selo($p) ?>
            <h3><?= htmlspecialchars($p['title']) ?></h3>
            <time><?= $data($p) ?></time>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php foreach (array_slice($categories ?? [], 0, 4) as $cat): ?>
      <?php $lista = $categoryPosts[$cat['id']] ?? []; if (!$lista) continue; ?>
      <h2 class="p-title">
        <?= htmlspecialchars($cat['name']) ?>
        <a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($cat['slug']) ?>">Ver tudo →</a>
      </h2>
      <div class="p-grid p-grid-4">
        <?php foreach ($lista as $p): ?>
          <a href="<?= $link($p) ?>" class="p-card" data-reveal>
            <div class="p-thumb"><img src="<?= $foto($p) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy"></div>
            <div class="p-body"><h3><?= htmlspecialchars($p['title']) ?></h3><time><?= $data($p) ?></time></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <aside class="p-aside">
    <?php if (!empty($mostReadPosts)): ?>
      <h2 class="p-title">Mais lidas</h2>
      <ol class="p-ranking">
        <?php foreach ($mostReadPosts as $p): ?>
          <li data-reveal><a href="<?= $link($p) ?>"><?= htmlspecialchars($p['title']) ?></a></li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </aside>
</div>
