<?php
$pageTitle = $post['title'] ?? '';
$pageMetaTitle = $post['meta_title'] ?? null;
$pageMetaDescription = $post['meta_description'] ?? ($post['excerpt'] ?? null);
$pageOgImage = $post['featured_image'] ?? null;

$shareUrl = BASE_URL . '/blog/' . ($post['slug'] ?? '');
$shareTitle = $post['title'] ?? '';
$shareLinks = [
    'whatsapp' => 'https://api.whatsapp.com/send?text=' . rawurlencode($shareTitle . ' ' . $shareUrl),
    'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($shareUrl),
    'twitter'  => 'https://twitter.com/intent/tweet?text=' . rawurlencode($shareTitle) . '&url=' . rawurlencode($shareUrl),
];
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
    <h1><?= htmlspecialchars($post['title'] ?? '') ?></h1>
    <p class="post-byline">
      <?php if (!empty($author)): ?>
        <?php if (!empty($author['avatar_path'])): ?>
          <img src="<?= htmlspecialchars(bh_image_url($author['avatar_path'])) ?>" alt="" style="width:22px; height:22px; border-radius:50%; object-fit:cover; vertical-align:middle; margin-right:4px;">
        <?php endif; ?>
        Por <strong><?= htmlspecialchars($author['name']) ?></strong> ·
      <?php endif; ?>
      <?= number_format($viewCount, 0, ',', '.') ?> leitura<?= $viewCount === 1 ? '' : 's' ?>
    </p>

    <div class="share-bar" data-share-url="<?= htmlspecialchars($shareUrl) ?>">
      <span class="share-bar-label">Compartilhar:</span>
      <a href="<?= htmlspecialchars($shareLinks['whatsapp']) ?>" target="_blank" rel="noopener" class="share-btn share-whatsapp" aria-label="Compartilhar no WhatsApp">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.9-4.45 9.9-9.92 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m0 1.67a8.2 8.2 0 0 1 5.83 2.42 8.18 8.18 0 0 1 2.41 5.82c0 4.55-3.7 8.25-8.25 8.25a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.38c0-4.55 3.7-8.25 8.25-8.25M8.53 6.87c-.16 0-.43.06-.65.31s-.86.84-.86 2.05.88 2.38 1 2.55c.13.16 1.7 2.7 4.2 3.68 2.08.82 2.5.66 2.95.62.45-.04 1.45-.59 1.65-1.16.2-.57.2-1.06.14-1.16-.06-.1-.23-.16-.48-.28s-1.45-.72-1.68-.8c-.22-.08-.39-.13-.55.13-.16.26-.63.8-.78.97-.14.16-.28.18-.53.06-.26-.13-1.08-.4-2.06-1.27-.76-.68-1.28-1.51-1.43-1.77-.14-.26-.02-.4.11-.53.11-.11.26-.29.39-.43.13-.14.17-.24.26-.4.08-.16.04-.3-.02-.43-.06-.13-.55-1.36-.77-1.85-.2-.48-.4-.42-.55-.42h-.5" /></svg>
        WhatsApp
      </a>
      <a href="<?= htmlspecialchars($shareLinks['facebook']) ?>" target="_blank" rel="noopener" class="share-btn share-facebook" aria-label="Compartilhar no Facebook">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5 3.66 9.15 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.91h-2.34V22c4.78-.79 8.44-4.94 8.44-9.94"/></svg>
        Facebook
      </a>
      <a href="<?= htmlspecialchars($shareLinks['twitter']) ?>" target="_blank" rel="noopener" class="share-btn share-twitter" aria-label="Compartilhar no X (Twitter)">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M18.9 2h3.3l-7.2 8.2L23.4 22h-6.6l-5.2-6.8L5.6 22H2.3l7.7-8.8L1.6 2h6.8l4.7 6.2zm-1.2 18h1.8L7.4 4h-2z"/></svg>
        X
      </a>
      <button type="button" class="share-btn share-copy" id="share-copy-link" aria-label="Copiar link">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="12" height="12" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
        Copiar link
      </button>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!empty($category)): ?>
      <a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($category['slug']) ?>" class="category-tag"><?= htmlspecialchars($category['name']) ?></a>
    <?php endif; ?>

      <img src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="<?= htmlspecialchars($post['image_alt'] ?? $post['title']) ?>" style="border-radius:8px; margin-bottom:2.5rem; max-height:420px; object-fit:cover; width:100%;">

    <div class="prose"><?= \App\Core\AdInjector::intoContent($post['content'] ?? '', $settings['adsense_in_article_code'] ?? '') ?></div>

    <?php if (!empty($post['original_url'])): ?>
      <div class="source-attribution">
        Matéria baseada em conteúdo original<?php if (!empty($post['original_title'])): ?>, "<?= htmlspecialchars($post['original_title']) ?>",<?php endif; ?>
        publicado por terceiros.
        <a href="<?= htmlspecialchars($post['original_url']) ?>" target="_blank" rel="noopener nofollow">Acessar matéria oficial →</a>
      </div>
    <?php endif; ?>

    <?php if (!empty($post['youtube_id'])): ?>
      <div class="video-embed">
        <iframe src="https://www.youtube-nocookie.com/embed/<?= htmlspecialchars($post['youtube_id']) ?>"
                title="Vídeo" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen loading="lazy"></iframe>
      </div>
    <?php endif; ?>

    <?php if (!empty($postTags)): ?>
      <div class="post-tags">
        <?php foreach ($postTags as $tag): ?>
          <a href="<?= BASE_URL ?>/blog/tag/<?= htmlspecialchars($tag['slug']) ?>" class="post-tag-pill">#<?= htmlspecialchars($tag['name']) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php require ROOT_PATH . '/app/Views/partials/pdf-attachments.php'; ?>

    <?php if (!empty($galleryImages)): ?>
      <h2 style="margin-top:3rem;">Galeria de fotos</h2>
      <div class="post-gallery" id="post-gallery">
        <?php foreach ($galleryImages as $img): ?>
          <img src="<?= htmlspecialchars(bh_image_url($img['image'])) ?>" alt="<?= htmlspecialchars($img['image_alt'] ?? $post['title']) ?>" loading="lazy">
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <p style="margin-top:3rem;"><a href="<?= BASE_URL ?>/blog" class="btn btn-ghost">← Voltar para o blog</a></p>

    <?php if (!empty($relatedPosts)): ?>
      <h2 style="margin-top:4rem;">Leia também</h2>
      <div class="card-grid">
        <?php foreach ($relatedPosts as $rp): ?>
          <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($rp['slug']) ?>" class="post-card">
              <img src="<?= htmlspecialchars(bh_image_url($rp['featured_image'])) ?>" alt="<?= htmlspecialchars($rp['image_alt'] ?? $rp['title']) ?>">
            <div class="body">
              <span class="date"><?= date('d/m/Y', strtotime($rp['published_at'] ?? $rp['created_at'])) ?></span>
              <h3><?= htmlspecialchars($rp['title']) ?></h3>
              <span class="read-more">Ler mais →</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
