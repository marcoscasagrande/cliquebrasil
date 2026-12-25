<?php
$footerMostRead = \App\Models\Post::mostRead(7, 3);
$footerAds = \App\Models\Banner::forZone('sidebar');
$footerAd = $footerAds[0] ?? null;
$newsletterMsg = isset($_GET['inscrito']) ? $_GET['inscrito'] : null;
$currentFooterPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<div class="footer-newsletter-bar">
  <div class="container footer-newsletter-inner">
    <div class="footer-newsletter-brand">
      <?= htmlspecialchars($settings['site_name'] ?? 'Clique Brasil') ?>
    </div>
    <form class="newsletter-form" method="POST" action="<?= BASE_URL ?>/newsletter">
      <?= \App\Core\SpamGuard::fields() ?>
      <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentFooterPath) ?>">
      <input type="email" name="email" placeholder="Seu e-mail" required>
      <button type="submit" class="btn btn-primary btn-sm" style="padding:10px 18px;">Inscrever</button>
    </form>
  </div>
  <?php if ($newsletterMsg === '1'): ?>
    <div class="container"><p class="newsletter-note">Inscrito com sucesso! 🎉</p></div>
  <?php elseif ($newsletterMsg === '0'): ?>
    <div class="container"><p class="newsletter-note">E-mail inválido, tente novamente.</p></div>
  <?php endif; ?>
</div>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-col footer-brand">
        <div class="brand"><?= htmlspecialchars($settings['site_name'] ?? 'Clique Brasil') ?></div>
        <p><?= htmlspecialchars($settings['tagline'] ?? '') ?></p>
        <?php if (!empty($settings['address'])): ?>
          <p><?= htmlspecialchars($settings['address']) ?></p>
        <?php endif; ?>
        <?php if (!empty($settings['phone'])): ?><p><?= htmlspecialchars($settings['phone']) ?></p><?php endif; ?>
        <div class="footer-socials">
          <?php if (!empty($settings['instagram_url'])): ?><a href="<?= htmlspecialchars($settings['instagram_url']) ?>" target="_blank" rel="noopener" aria-label="Instagram">IG</a><?php endif; ?>
          <?php if (!empty($settings['facebook_url'])): ?><a href="<?= htmlspecialchars($settings['facebook_url']) ?>" target="_blank" rel="noopener" aria-label="Facebook">FB</a><?php endif; ?>
        </div>
      </div>

      <div class="footer-col">
        <h4>Mais lidas</h4>
        <?php if (!empty($footerMostRead)): ?>
          <ul class="footer-post-list">
            <?php foreach ($footerMostRead as $fp): ?>
              <li>
                <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($fp['slug']) ?>">
                    <img src="<?= htmlspecialchars(bh_image_url($fp['featured_image'])) ?>" alt="">
                  <span>
                    <strong><?= htmlspecialchars($fp['title']) ?></strong>
                    <small><?= date('d/m/Y', strtotime($fp['published_at'] ?? $fp['created_at'])) ?></small>
                  </span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <div class="footer-col">
        <h4>Navegação</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/">Início</a></li>
          <li><a href="<?= BASE_URL ?>/blog"><?= htmlspecialchars(\App\Core\SiteTheme::current($settings)['blog']) ?></a></li>
          <li><a href="<?= BASE_URL ?>/empresa">Sobre</a></li>
          <li><a href="<?= BASE_URL ?>/contato">Contato</a></li>
          <li><a href="<?= BASE_URL ?>/blog/feed.xml">Assine nosso RSS</a></li>
        </ul>
      </div>

      <?php if ($footerAd): ?>
        <div class="footer-col footer-ad-col">
          <h4>Publicidade</h4>
          <?php if (!empty($footerAd['link_url'])): ?>
            <a href="<?= htmlspecialchars($footerAd['link_url']) ?>" target="_blank" rel="noopener" class="footer-ad-slot">
          <?php else: ?>
            <div class="footer-ad-slot">
          <?php endif; ?>
              <img src="<?= htmlspecialchars(bh_image_url($footerAd['image'])) ?>" alt="<?= htmlspecialchars($footerAd['title'] ?? 'Publicidade') ?>">
          <?php if (!empty($footerAd['link_url'])): ?>
            </a>
          <?php else: ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= htmlspecialchars($settings['site_name'] ?? 'Clique Brasil') ?>. Todos os direitos reservados.</span>
      <span><a href="<?= BASE_URL ?>/pagina/politica-de-privacidade" style="color:inherit; text-decoration:underline;">Política de Privacidade</a></span>
    </div>
  </div>
</footer>
