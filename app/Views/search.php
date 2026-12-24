<?php
$pageTitle = 'Busca';
$pageMetaDescription = 'Resultados da busca no site.';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Busca</span>
    <h1><?= $query !== '' ? 'Resultados para "' . htmlspecialchars($query) . '"' : 'O que você está procurando?' ?></h1>

    <form method="GET" action="<?= BASE_URL ?>/busca" class="search-page-form">
      <input type="search" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Buscar no blog..." autofocus>
      <button type="submit">Buscar</button>
    </form>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($query === ''): ?>
      <p>Digite um termo acima para buscar entre os posts do blog.</p>
    <?php elseif (empty($posts)): ?>
      <p>Nenhum resultado encontrado para "<?= htmlspecialchars($query) ?>". Tente outro termo.</p>
    <?php else: ?>
      <p style="color:var(--ink-soft); margin-bottom:2rem;"><?= $total ?> resultado<?= $total === 1 ? '' : 's' ?> encontrado<?= $total === 1 ? '' : 's' ?>.</p>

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
            <a href="<?= BASE_URL ?>/busca?q=<?= urlencode($query) ?>&pagina=<?= $page - 1 ?>">‹</a>
          <?php endif; ?>
          <?php foreach (bh_pagination_range($page, $totalPages) as $item): ?>
            <?php if ($item === '…'): ?>
              <span class="pagination-dots">…</span>
            <?php elseif ($item === $page): ?>
              <span class="active"><?= $item ?></span>
            <?php else: ?>
              <a href="<?= BASE_URL ?>/busca?q=<?= urlencode($query) ?>&pagina=<?= $item ?>"><?= $item ?></a>
            <?php endif; ?>
          <?php endforeach; ?>
          <?php if ($page < $totalPages): ?>
            <a href="<?= BASE_URL ?>/busca?q=<?= urlencode($query) ?>&pagina=<?= $page + 1 ?>">›</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
