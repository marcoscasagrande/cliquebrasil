<?php
// Mapa rápido categoria_id => nome/slug, pra rotular os cards do mosaico
$catById = [];
foreach (($categories ?? []) as $c) {
    $catById[$c['id']] = $c;
}
function mosaico_cat_badge($post, $catById) {
    if (empty($post['category_id']) || empty($catById[$post['category_id']])) {
        return '';
    }
    $cat = $catById[$post['category_id']];
    return '<span class="mosaic-badge">' . htmlspecialchars($cat['name']) . '</span>';
}

$mosaicMain = array_slice($latestPosts ?? [], 0, 6);
$weekendTop = array_slice($latestPosts ?? [], 6, 4);
$recentSidebar = array_slice($latestPosts ?? [], 10, 3);
$inContentAds = \App\Models\Banner::forZone('in_content');
$inContentAd = $inContentAds[0] ?? null;
?>

<?php if (!empty($mosaicMain)): ?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Destaques</h2></div>
    <div class="mosaic-grid reveal">
      <?php foreach ($mosaicMain as $mp): ?>
        <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($mp['slug']) ?>" class="mosaic-card">
            <img src="<?= htmlspecialchars(bh_image_url($mp['featured_image'])) ?>" alt="<?= htmlspecialchars($mp['title']) ?>">
          <div class="mosaic-card-overlay">
            <?= mosaico_cat_badge($mp, $catById) ?>
            <h3><?= htmlspecialchars($mp['title']) ?></h3>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($inContentAd): ?>
<section class="section" style="padding-top:0; padding-bottom:0;">
  <div class="container">
    <?php if (!empty($inContentAd['link_url'])): ?>
      <a href="<?= htmlspecialchars($inContentAd['link_url']) ?>" target="_blank" rel="noopener" class="in-content-ad-slot">
    <?php else: ?>
      <div class="in-content-ad-slot">
    <?php endif; ?>
        <img src="<?= htmlspecialchars(bh_image_url($inContentAd['image'])) ?>" alt="<?= htmlspecialchars($inContentAd['title'] ?? 'Publicidade') ?>">
        <span class="header-ad-tag">Publicidade</span>
    <?php if (!empty($inContentAd['link_url'])): ?>
      </a>
    <?php else: ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($weekendTop)): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-head"><h2>Weekend Top</h2></div>
    <div class="card-grid reveal">
      <?php foreach ($weekendTop as $wp): ?>
        <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($wp['slug']) ?>" class="post-card">
            <img src="<?= htmlspecialchars(bh_image_url($wp['featured_image'])) ?>" alt="<?= htmlspecialchars($wp['title']) ?>">
          <div class="body">
            <?= mosaico_cat_badge($wp, $catById) ?>
            <h3><?= htmlspecialchars($wp['title']) ?></h3>
            <span class="date"><?= date('d/m/Y', strtotime($wp['published_at'] ?? $wp['created_at'])) ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container mosaic-bottom-grid">
    <div class="mosaic-bottom-main">
      <div class="section-head"><h2>O que há de novo</h2></div>
      <?php foreach ($recentSidebar as $rp): ?>
        <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($rp['slug']) ?>" class="list-row">
            <img src="<?= htmlspecialchars(bh_image_url($rp['featured_image'])) ?>" alt="">
          <div>
            <?= mosaico_cat_badge($rp, $catById) ?>
            <h4><?= htmlspecialchars($rp['title']) ?></h4>
            <p><?= htmlspecialchars(mb_strimwidth($rp['excerpt'] ?? '', 0, 140, '…')) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <aside class="mosaic-sidebar">
      <div class="section-head"><h2>Mais lidas</h2></div>
      <ol class="numbered-list">
        <?php foreach (($mostReadPosts ?? []) as $mrp): ?>
          <li>
            <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($mrp['slug']) ?>">
                <img src="<?= htmlspecialchars(bh_image_url($mrp['featured_image'])) ?>" alt="">
              <span>
                <?= mosaico_cat_badge($mrp, $catById) ?>
                <strong><?= htmlspecialchars($mrp['title']) ?></strong>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ol>
    </aside>
  </div>
</section>
