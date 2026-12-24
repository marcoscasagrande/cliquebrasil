<?php $carouselPosts = array_slice($latestPosts, 0, 5); ?>

<?php if (!empty($carouselPosts)): ?>
<section class="post-carousel" id="post-carousel">
  <?php foreach ($carouselPosts as $i => $post): ?>
    <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-carousel-slide <?= $i === 0 ? 'active' : '' ?>">
      <?php if (!empty($post['featured_image'])): ?>
        <img src="<?= BASE_URL . '/' . htmlspecialchars($post['featured_image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
      <?php endif; ?>
      <div class="banner-overlay-text">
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
</section>
<?php endif; ?>

<?php if (!empty($categories)): ?>
<section class="section">
  <div class="container">
    <div class="tabs-nav" id="category-tabs">
      <button type="button" class="tab-btn active" data-tab="todos">Todos</button>
      <?php foreach ($categories as $cat): ?>
        <button type="button" class="tab-btn" data-tab="cat-<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="tab-panel active" data-panel="todos">
      <div class="card-grid">
        <?php foreach (array_slice($latestPosts, 0, 6) as $post): ?>
          <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-card">
            <?php if (!empty($post['featured_image'])): ?>
              <img src="<?= BASE_URL . '/' . htmlspecialchars($post['featured_image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
            <?php endif; ?>
            <div class="body">
              <span class="date"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
              <h3><?= htmlspecialchars($post['title']) ?></h3>
              <span class="read-more">Ler mais →</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php foreach ($categories as $cat): ?>
      <div class="tab-panel" data-panel="cat-<?= $cat['id'] ?>">
        <div class="card-grid">
          <?php foreach (($categoryPosts[$cat['id']] ?? []) as $post): ?>
            <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-card">
              <?php if (!empty($post['featured_image'])): ?>
                <img src="<?= BASE_URL . '/' . htmlspecialchars($post['featured_image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
              <?php endif; ?>
              <div class="body">
                <span class="date"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
                <h3><?= htmlspecialchars($post['title']) ?></h3>
                <span class="read-more">Ler mais →</span>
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
