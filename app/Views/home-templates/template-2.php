<?php
$heroPost = $latestPosts[0] ?? null;
$sideList = array_slice($latestPosts, 1, 5);
?>

<?php if ($heroPost): ?>
<section class="section">
  <div class="container">
    <div class="magazine-layout">
      <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($heroPost['slug']) ?>" class="magazine-hero">
        <?php if (!empty($heroPost['featured_image'])): ?>
          <img src="<?= BASE_URL . '/' . htmlspecialchars($heroPost['featured_image']) ?>" alt="<?= htmlspecialchars($heroPost['title']) ?>">
        <?php endif; ?>
        <div class="magazine-hero-text">
          <span class="date"><?= date('d/m/Y', strtotime($heroPost['published_at'] ?? $heroPost['created_at'])) ?></span>
          <h2><?= htmlspecialchars($heroPost['title']) ?></h2>
          <p><?= htmlspecialchars($heroPost['excerpt'] ?? '') ?></p>
        </div>
      </a>

      <aside class="magazine-sidebar">
        <h3>Mais lidas</h3>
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
      </section>
    <?php endif; ?>
  <?php endforeach; ?>
<?php endif; ?>
