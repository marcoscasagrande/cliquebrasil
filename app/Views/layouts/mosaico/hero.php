<?php // Este layout já abre com uma matéria em destaque (ver home.php), então o
// "topo" só entra em cena se houver banners promocionais cadastrados. ?>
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
<?php endif; ?>
