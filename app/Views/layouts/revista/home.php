<?php
$heroPost = ($heroPosts[0] ?? null) ?: ($latestPosts[0] ?? null);
// "Mais lidas" agora é de verdade: baseado em visualizações reais dos
// últimos 7 dias ($mostReadPosts, vem do HomeController). Se o post em
// destaque também estiver entre os mais lidos, ele é removido da lista
// pra não aparecer duas vezes.
$sideList = array_filter($mostReadPosts ?? [], function ($p) use ($heroPost) {
    return !$heroPost || $p['id'] !== $heroPost['id'];
});
$sideList = array_slice($sideList, 0, 5);
?>

<?php if ($heroPost): ?>
<section class="section">
  <div class="container">
    <div class="magazine-layout">
      <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($heroPost['slug']) ?>" class="magazine-hero">
          <img src="<?= htmlspecialchars(bh_image_url($heroPost['featured_image'])) ?>" alt="<?= htmlspecialchars($heroPost['title']) ?>">
        <div class="magazine-hero-text">
          <span class="date"><?= date('d/m/Y', strtotime($heroPost['published_at'] ?? $heroPost['created_at'])) ?></span>
          <h2><?= htmlspecialchars($heroPost['title']) ?></h2>
          <p><?= htmlspecialchars($heroPost['excerpt'] ?? '') ?></p>
        </div>
      </a>

      <aside class="magazine-sidebar">
        <h3>Mais lidas da semana</h3>
        <ol>
          <?php foreach ($sideList as $sp): ?>
            <li>
              <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($sp['slug']) ?>">
                <?= htmlspecialchars($sp['title']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ol>
      </aside>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($categories)): ?>
  <?php foreach ($categories as $cat): ?>
    <?php $catPosts = $categoryPosts[$cat['id']] ?? []; ?>
    <?php if (!empty($catPosts)): ?>
      <section class="section section-alt">
        <div class="container">
          <div class="section-head">
            <span class="eyebrow"><?= htmlspecialchars($cat['name']) ?></span>
            <h2><a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($cat['slug']) ?>" style="color:inherit;">Últimas de <?= htmlspecialchars($cat['name']) ?> →</a></h2>
          </div>
          <div class="card-grid">
            <?php foreach ($catPosts as $post): ?>
              <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-card">
                  <img src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                <div class="body">
                  <span class="date"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
                  <h3><?= htmlspecialchars($post['title']) ?></h3>
                  <span class="read-more">Ler mais →</span>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>
  <?php endforeach; ?>
<?php endif; ?>
