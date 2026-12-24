<?php if (!empty($banners)): ?>
<section class="banner-carousel" id="banner-carousel">
  <?php foreach ($banners as $i => $b): ?>
    <?php
      $slideContent = '<img src="' . htmlspecialchars(bh_image_url($b['image'])) . '" alt="' . htmlspecialchars($b['title'] ?? '') . '">'
        . (!empty($b['title']) || !empty($b['subtitle']) ? '<div class="banner-overlay-text">'
            . (!empty($b['title']) ? '<h2>' . htmlspecialchars($b['title']) . '</h2>' : '')
            . (!empty($b['subtitle']) ? '<p>' . htmlspecialchars($b['subtitle']) . '</p>' : '')
          . '</div>' : '');
    ?>
    <?php if (!empty($b['link_url'])): ?>
      <a href="<?= htmlspecialchars($b['link_url']) ?>" class="banner-slide <?= $i === 0 ? 'active' : '' ?>"><?= $slideContent ?></a>
    <?php else: ?>
      <div class="banner-slide <?= $i === 0 ? 'active' : '' ?>"><?= $slideContent ?></div>
    <?php endif; ?>
  <?php endforeach; ?>

  <?php if (count($banners) > 1): ?>
    <div class="banner-dots">
      <?php foreach ($banners as $i => $b): ?>
        <button type="button" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Banner <?= $i + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php else: ?>
<section class="hero">
  <div class="container">
    <div class="hero-copy">
      <span class="eyebrow">Notícias do Brasil</span>
      <h1><?= htmlspecialchars($page['title'] ?? 'Clique Brasil') ?></h1>
      <p class="hero-sub"><?= htmlspecialchars($page['subtitle'] ?? '') ?></p>
      <div class="hero-actions">
        <a href="<?= BASE_URL ?>/blog" class="btn btn-primary">Ver notícias</a>
        <a href="<?= BASE_URL ?>/empresa" class="btn btn-outline">Sobre o Clique Brasil</a>
      </div>
    </div>
    <?php if (!empty($page['hero_image'])): ?>
      <div class="hero-media">
        <img src="<?= htmlspecialchars(bh_image_url($page['hero_image'])) ?>" alt="<?= htmlspecialchars($page['image_alt'] ?? $page['title'] ?? '') ?>" width="440">
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
