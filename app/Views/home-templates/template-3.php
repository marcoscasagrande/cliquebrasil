<?php if (!empty($categories)): ?>
<section class="section">
  <div class="container">
    <div class="columns-layout">
      <?php foreach (array_slice($categories, 0, 4) as $cat): ?>
        <?php $catPosts = $categoryPosts[$cat['id']] ?? []; ?>
        <?php if (!empty($catPosts)): ?>
          <div class="news-column">
            <h3 class="news-column-title"><?= htmlspecialchars($cat['name']) ?></h3>
            <?php foreach ($catPosts as $i => $post): ?>
              <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="news-column-item">
                <?php if ($i === 0 && !empty($post['featured_image'])): ?>
                  <img src="<?= BASE_URL . '/' . htmlspecialchars($post['featured_image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                <?php endif; ?>
                <span class="news-column-item-title"><?= htmlspecialchars($post['title']) ?></span>
                <span class="date"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
              </a>
            <?php endforeach; ?>
            <a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($cat['slug']) ?>" class="news-column-more">Ver mais de <?= htmlspecialchars($cat['name']) ?> →</a>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <?php if (empty($categories)): ?>
      <p>Nenhuma categoria criada ainda.</p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($latestPosts)): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Tudo</span>
      <h2>Últimas notícias</h2>
    </div>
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
</section>
<?php endif; ?>
