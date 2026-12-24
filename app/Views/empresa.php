<?php
$pageTitle = $page['title'] ?? 'A Casa';
$pageMetaTitle = $page['meta_title'] ?? null;
$pageMetaDescription = $page['meta_description'] ?? null;
$pageOgImage = $page['hero_image'] ?? null;
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Nossa história</span>
    <h1><?= htmlspecialchars($page['title'] ?? '') ?></h1>
    <?php if (!empty($page['subtitle'])): ?><p><?= htmlspecialchars($page['subtitle']) ?></p><?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!empty($page['hero_image'])): ?>
      <img src="<?= htmlspecialchars(bh_image_url($page['hero_image'])) ?>" alt="<?= htmlspecialchars($page['image_alt'] ?? $page['title'] ?? '') ?>" style="border-radius:8px; margin-bottom:2.5rem; max-height:420px; object-fit:cover; width:100%;">
    <?php endif; ?>

    <div class="prose"><?= $page['content'] ?? '' ?></div>

    <?php require ROOT_PATH . '/app/Views/partials/pdf-attachments.php'; ?>
  </div>
</section>
