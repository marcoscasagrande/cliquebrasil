<?php
// Mapa categoria_id => nome, pra rotular os cards com o selo de categoria.
$catById = [];
foreach (($categories ?? []) as $c) {
    $catById[$c['id']] = $c;
}

$heroPosts = $heroPosts ?? array_slice($latestPosts, 0, 5); // se não vier do controller, cai pra mais recentes
$carouselPosts = array_slice($heroPosts, 0, 3); // as 3 que giram no banner grande
$sideCardPosts = array_slice($heroPosts, 3, 2); // as 2 que ficam paradas ao lado
$tabCategories = array_slice($categories, 0, 6); // só as mais ativas viram aba, senão fica um monte
?>

<?php if (!empty($carouselPosts)): ?>
<section class="section" style="padding-top:32px; padding-bottom:32px;">
  <div class="container">
    <div class="hero-carousel-grid">
      <div class="post-carousel" id="post-carousel">
        <?php foreach ($carouselPosts as $i => $post): ?>
          <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-carousel-slide <?= $i === 0 ? 'active' : '' ?>">
              <img src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
            <div class="banner-overlay-text">
              <?php if (!empty($post['category_id']) && !empty($catById[$post['category_id']])): ?>
                <span class="mosaic-badge"><?= htmlspecialchars($catById[$post['category_id']]['name']) ?></span>
              <?php endif; ?>
              <h2><?= htmlspecialchars($post['title']) ?></h2>
              <p><?= htmlspecialchars($post['excerpt'] ?? '') ?></p>
            </div>
          </a>
        <?php endforeach; ?>
        <?php if (count($carouselPosts) > 1): ?>
          <div class="banner-dots">
            <?php foreach ($carouselPosts as $i => $post): ?>
              <button type="button" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Destaque <?= $i + 1 ?>"></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <?php if (!empty($sideCardPosts)): ?>
        <div class="hero-side-cards">
          <?php foreach ($sideCardPosts as $post): ?>
            <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="hero-side-card">
                <img src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
              <div class="hero-side-card-overlay">
                <?php if (!empty($post['category_id']) && !empty($catById[$post['category_id']])): ?>
                  <span class="mosaic-badge"><?= htmlspecialchars($catById[$post['category_id']]['name']) ?></span>
                <?php endif; ?>
                <h3><?= htmlspecialchars($post['title']) ?></h3>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($categories)): ?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Mais notícias</h2></div>
    <div class="tabs-nav" id="category-tabs">
      <button type="button" class="tab-btn active" data-tab="todos">Todos</button>
      <?php foreach ($tabCategories as $cat): ?>
        <button type="button" class="tab-btn" data-tab="cat-<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="tab-panel active" data-panel="todos">
      <div class="card-grid">
        <?php foreach (array_slice($latestPosts, 0, 6) as $post): ?>
          <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-card">
              <img src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
            <div class="body">
              <?php if (!empty($post['category_id']) && !empty($catById[$post['category_id']])): ?>
                <span class="mosaic-badge" style="margin-bottom:6px;"><?= htmlspecialchars($catById[$post['category_id']]['name']) ?></span>
              <?php endif; ?>
              <h3><?= htmlspecialchars($post['title']) ?></h3>
              <span class="date"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php foreach ($tabCategories as $cat): ?>
      <div class="tab-panel" data-panel="cat-<?= $cat['id'] ?>">
        <div class="card-grid">
          <?php foreach (($categoryPosts[$cat['id']] ?? []) as $post): ?>
            <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-card">
                <img src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
              <div class="body">
                <?php if (!empty($post['category_id']) && !empty($catById[$post['category_id']])): ?>
                  <span class="mosaic-badge" style="margin-bottom:6px;"><?= htmlspecialchars($catById[$post['category_id']]['name']) ?></span>
                <?php endif; ?>
                <h3><?= htmlspecialchars($post['title']) ?></h3>
                <span class="date"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
              </div>
            </a>
          <?php endforeach; ?>
          <?php if (empty($categoryPosts[$cat['id']])): ?>
            <p>Nenhum post nessa categoria ainda.</p>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<script>
(function () {
  var carousel = document.getElementById('post-carousel');
  if (carousel) {
    var slides = carousel.querySelectorAll('.post-carousel-slide');
    var dots = carousel.querySelectorAll('.banner-dots button');
    var current = 0;
    function show(i) {
      slides.forEach(function (s, idx) { s.classList.toggle('active', idx === i); });
      dots.forEach(function (d, idx) { d.classList.toggle('active', idx === i); });
      current = i;
    }
    dots.forEach(function (dot, i) { dot.addEventListener('click', function (e) { e.preventDefault(); show(i); }); });
    if (slides.length > 1) {
      setInterval(function () { show((current + 1) % slides.length); }, 6000);
    }
  }

  var tabs = document.getElementById('category-tabs');
  if (tabs) {
    tabs.querySelectorAll('.tab-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-tab');
        tabs.querySelectorAll('.tab-btn').forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        document.querySelectorAll('.tab-panel').forEach(function (p) {
          p.classList.toggle('active', p.getAttribute('data-panel') === target);
        });
      });
    });
  }
})();
</script>
