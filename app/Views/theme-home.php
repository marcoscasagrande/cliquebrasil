<?php
/** Página inicial dos modelos que não são de notícias. */
$whats = preg_replace('/\D/', '', $settings['whatsapp'] ?? '');
if ($whats !== '' && substr($whats, 0, 2) !== '55') {
    $whats = '55' . $whats;
}
$acao = $whats !== '' ? 'https://wa.me/' . $whats : BASE_URL . '/contato';
$capa = !empty($page['hero_image']) ? bh_image_url($page['hero_image']) : null;
?>
<section class="n-hero"<?= $capa ? ' style="--capa:url(\'' . htmlspecialchars($capa, ENT_QUOTES) . '\')"' : '' ?>>
  <div class="container">
    <h1><?= htmlspecialchars(($page['title'] ?? '') ?: ($settings['site_name'] ?? '')) ?></h1>
    <p><?= htmlspecialchars(($page['subtitle'] ?? '') ?: ($settings['tagline'] ?? '')) ?></p>
    <a class="btn btn-primary" href="<?= htmlspecialchars($acao) ?>"><?= htmlspecialchars($tema['botao']) ?></a>
  </div>
</section>

<?php if (!empty($page['content'])): ?>
<section class="n-sec"><div class="container"><?= \App\Core\Blocks::render($page['content']) ?></div></section>
<?php endif; ?>

<?php if (!empty($featured)): ?>
<section class="n-sec n-alt">
  <div class="container">
    <h2><?= htmlspecialchars($tema['servicos']) ?></h2>
    <div class="n-grid">
      <?php foreach ($featured as $item): ?>
        <article class="n-card" data-reveal>
          <?php if (!empty($item['image'])): ?><img src="<?= htmlspecialchars(bh_image_url($item['image'])) ?>" alt="<?= htmlspecialchars(($item['image_alt'] ?? '') ?: $item['name']) ?>" loading="lazy"><?php endif; ?>
          <h3><?= htmlspecialchars($item['name']) ?></h3>
          <p><?= htmlspecialchars($item['description'] ?? '') ?></p>
          <?php if (!empty($item['price'])): ?><strong><?= htmlspecialchars($item['price']) ?></strong><?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($testimonials)): ?>
<section class="n-sec">
  <div class="container">
    <h2>Quem já conhece</h2>
    <div class="n-grid">
      <?php foreach ($testimonials as $t): ?>
        <blockquote class="n-card" data-reveal>
          <p>“<?= htmlspecialchars($t['comment']) ?>”</p>
          <strong><?= htmlspecialchars($t['name']) ?></strong>
        </blockquote>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($posts)): ?>
<section class="n-sec n-alt">
  <div class="container">
    <h2><?= htmlspecialchars($tema['blog']) ?></h2>
    <div class="n-grid">
      <?php foreach ($posts as $post): ?>
        <a class="n-card" data-reveal href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($post['slug']) ?>">
          <img src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="" loading="lazy">
          <h3><?= htmlspecialchars($post['title']) ?></h3>
          <p><?= htmlspecialchars(bh_truncate($post['excerpt'] ?? '', 120)) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="n-cta">
  <div class="container">
    <h2><?= htmlspecialchars($tema['chamada']) ?></h2>
    <a class="btn btn-primary" href="<?= htmlspecialchars($acao) ?>"><?= htmlspecialchars($tema['botao']) ?></a>
  </div>
</section>
