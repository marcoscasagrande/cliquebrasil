<?php
$activeTag = $activeTag ?? null;
$pageTitle = $activeCategory ? $activeCategory['name'] : ($activeTag ? '#' . $activeTag['name'] : 'Blog');
$basePath = $activeCategory ? '/blog/categoria/' . $activeCategory['slug'] : ($activeTag ? '/blog/tag/' . $activeTag['slug'] : '/blog');
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Blog</span>
    <h1><?= $activeCategory ? htmlspecialchars($activeCategory['name']) : ($activeTag ? '#' . htmlspecialchars($activeTag['name']) : 'Histórias da casa') ?></h1>
    <p style="margin-top:0.5rem;"><a href="<?= BASE_URL ?>/blog/feed.xml" style="color:var(--mustard); font-size:0.85rem;">📡 Assinar por RSS</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!empty($categories)): ?>
      <?php
        // Mostra só as categorias mais ativas direto (as que têm posts mais
        // recentes primeiro) — o resto fica escondido atrás de "+ mais".
        // Isso evita a "parede" de categoria quando o site tem muitas.
        $categoryFilterLimit = 6;
        $visibleFilterCats = array_slice($categories, 0, $categoryFilterLimit);
        $overflowFilterCats = array_slice($categories, $categoryFilterLimit);
      ?>
      <div class="category-filters" id="category-filters">
        <a href="<?= BASE_URL ?>/blog" class="<?= !$activeCategory ? 'active' : '' ?>">Todos</a>
        <?php foreach ($visibleFilterCats as $cat): ?>
          <a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($cat['slug']) ?>" class="<?= ($activeCategory && $activeCategory['id'] === $cat['id']) ? 'active' : '' ?>"><?= htmlspecialchars($cat['name']) ?></a>
        <?php endforeach; ?>
        <?php foreach ($overflowFilterCats as $cat): ?>
          <a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($cat['slug']) ?>" class="category-filters-extra <?= ($activeCategory && $activeCategory['id'] === $cat['id']) ? 'active' : '' ?>" hidden><?= htmlspecialchars($cat['name']) ?></a>
        <?php endforeach; ?>
        <?php if (!empty($overflowFilterCats)): ?>
          <button type="button" class="category-filters-toggle" id="category-filters-toggle" aria-expanded="false">+ <?= count($overflowFilterCats) ?> categorias</button>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (empty($posts)): ?>
      <p>Ainda não há posts publicados<?= $activeCategory ? ' nessa categoria' : ($activeTag ? ' com essa tag' : '') ?>.</p>
    <?php else: ?>
      <div class="card-grid">
        <?php foreach ($posts as $post): ?>
          <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-card">
              <img src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="<?= htmlspecialchars($post['image_alt'] ?? $post['title']) ?>">
            <div class="body">
              <span class="date"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
              <h3><?= htmlspecialchars($post['title']) ?></h3>
              <p><?= htmlspecialchars($post['excerpt'] ?? '') ?></p>
              <span class="read-more">Ler mais →</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <div class="pagination">
          <?php if ($page > 1): ?>
            <a href="<?= BASE_URL . $basePath ?>?pagina=<?= $page - 1 ?>" aria-label="Página anterior">‹</a>
          <?php endif; ?>

          <?php foreach (bh_pagination_range($page, $totalPages) as $item): ?>
            <?php if ($item === '…'): ?>
              <span class="pagination-dots">…</span>
            <?php elseif ($item === $page): ?>
              <span class="active"><?= $item ?></span>
            <?php else: ?>
              <a href="<?= BASE_URL . $basePath ?>?pagina=<?= $item ?>"><?= $item ?></a>
            <?php endif; ?>
          <?php endforeach; ?>

          <?php if ($page < $totalPages): ?>
            <a href="<?= BASE_URL . $basePath ?>?pagina=<?= $page + 1 ?>" aria-label="Próxima página">›</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
