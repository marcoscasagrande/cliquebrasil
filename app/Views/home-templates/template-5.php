<section class="section">
  <div class="container">
    <?php if (!empty($categories)): ?>
      <div class="category-filters" style="margin-bottom:2rem;">
        <a href="<?= BASE_URL ?>/blog" class="active">Todos</a>
        <?php foreach ($categories as $cat): ?>
          <a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($cat['slug']) ?>"><?= htmlspecialchars($cat['name']) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($latestPosts)): ?>
      <div class="compact-list">
        <?php foreach ($latestPosts as $post): ?>
          <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="compact-list-item">
            <?php if (!empty($post['featured_image'])): ?>
              <img src="<?= BASE_URL . '/' . htmlspecialchars($post['featured_image']) ?>" alt="">
            <?php else: ?>
              <span class="compact-list-noimg"></span>
            <?php endif; ?>
            <span class="compact-list-text">
              <strong><?= htmlspecialchars($post['title']) ?></strong>
              <span class="compact-list-meta"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p>Nenhum post publicado ainda.</p>
    <?php endif; ?>
  </div>
</section>
