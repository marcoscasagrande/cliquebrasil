<?php if (!empty($page['content'])): ?>
<section class="section">
  <div class="container">
    <div class="prose"><?= $page['content'] ?></div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($featured)): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Os mais pedidos</span>
      <h2>Direto da chapa para a sua mesa</h2>
    </div>
    <div class="featured-grid">
      <?php foreach ($featured as $item): ?>
        <div class="featured-card">
          <?php if (!empty($item['image'])): ?>
            <img src="<?= BASE_URL . '/' . htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['image_alt'] ?? $item['name']) ?>">
          <?php endif; ?>
          <div class="body">
            <h3><?= htmlspecialchars($item['name']) ?></h3>
            <?php if (!empty($item['description'])): ?><p><?= htmlspecialchars($item['description']) ?></p><?php endif; ?>
            <?php if (!empty($item['price'])): ?><div class="featured-price"><?= htmlspecialchars($item['price']) ?></div><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($settings['cardapio_url'])): ?>
      <div class="cardapio-cta">
        <div>
          <h3>Ficou com fome?</h3>
          <p>Veja o cardápio completo e peça o seu no cardápio digital.</p>
        </div>
        <a href="<?= htmlspecialchars($settings['cardapio_url']) ?>" class="btn btn-outline" target="_blank" rel="noopener">Acessar cardápio</a>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($testimonials)): ?>
<section class="section">
  <div class="container">
    <div class="section-head" style="text-align:center; margin-left:auto; margin-right:auto;">
      <span class="eyebrow">Fala, leitor</span>
      <h2>O que os leitores estão dizendo?</h2>
    </div>
    <div class="testimonial-grid">
      <?php foreach ($testimonials as $t): ?>
        <div class="testimonial-card">
          <?php if (!empty($t['avatar'])): ?>
            <img src="<?= BASE_URL . '/' . htmlspecialchars($t['avatar']) ?>" alt="<?= htmlspecialchars($t['name']) ?>" class="testimonial-avatar">
          <?php else: ?>
            <div class="testimonial-avatar testimonial-avatar-fallback"><?= strtoupper(bh_first_letter($t['name'])) ?></div>
          <?php endif; ?>
          <p>"<?= htmlspecialchars($t['comment']) ?>"</p>
          <div class="testimonial-stars"><?= str_repeat('★', (int) $t['rating']) . str_repeat('☆', 5 - (int) $t['rating']) ?></div>
          <strong><?= htmlspecialchars($t['name']) ?></strong>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($posts)): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Do blog</span>
      <h2>Histórias da casa</h2>
    </div>
    <div class="card-grid">
      <?php foreach ($posts as $post): ?>
        <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="post-card">
          <?php if (!empty($post['featured_image'])): ?>
            <img src="<?= BASE_URL . '/' . htmlspecialchars($post['featured_image']) ?>" alt="<?= htmlspecialchars($post['image_alt'] ?? $post['title']) ?>">
          <?php endif; ?>
          <div class="body">
            <span class="date"><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
            <h3><?= htmlspecialchars($post['title']) ?></h3>
            <p><?= htmlspecialchars($post['excerpt'] ?? '') ?></p>
            <span class="read-more">Ler mais →</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
