<?php
$blogNome = htmlspecialchars(\App\Core\SiteTheme::current($settings)['blog']);
$currentPath = '/' . trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
function bh_active($path, $current) {
    return $path === $current ? 'active' : '';
}
$trendingPost = \App\Models\Post::published(1)[0] ?? null;
$headerAds = \App\Models\Banner::forZone('header_top');
$headerAd = $headerAds[0] ?? null;
?>
<div class="top-bar" id="site-top-bar">
  <div class="container top-bar-inner">
    <div class="top-bar-trending">
      <?php if ($trendingPost): ?>
        <span class="top-bar-trending-label">⚡ Últimas</span>
        <a href="<?= BASE_URL ?>/blog/<?= htmlspecialchars($trendingPost['slug']) ?>"><?= htmlspecialchars($trendingPost['title']) ?></a>
      <?php endif; ?>
    </div>
    <div class="top-bar-date"><?= date('d/m/Y') ?></div>
  </div>
  <?php if ($headerAd): ?>
    <div class="container">
      <?php if (!empty($headerAd['link_url'])): ?>
        <a href="<?= htmlspecialchars($headerAd['link_url']) ?>" class="header-ad-slot" target="_blank" rel="noopener">
      <?php else: ?>
        <div class="header-ad-slot">
      <?php endif; ?>
          <img src="<?= htmlspecialchars(bh_image_url($headerAd['image'])) ?>" alt="<?= htmlspecialchars($headerAd['title'] ?? 'Publicidade') ?>">
          <span class="header-ad-tag">Publicidade</span>
      <?php if (!empty($headerAd['link_url'])): ?>
        </a>
      <?php else: ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<header class="site-header" id="site-header">
  <div class="container">
    <a href="<?= BASE_URL ?>/" class="brand">
      <?php $headerDisplay = $settings['header_display'] ?? 'both'; ?>
      <?php if ($headerDisplay !== 'name_only' && !empty($settings['logo_path'])): ?>
        <img src="<?= htmlspecialchars(bh_image_url($settings['logo_path'])) ?>" alt="<?= htmlspecialchars($settings['site_name']) ?>">
      <?php endif; ?>
      <?php if ($headerDisplay !== 'logo_only' || empty($settings['logo_path'])): ?>
      <?= htmlspecialchars($settings['site_name'] ?? 'Clique Brasil') ?>
      <?php endif; ?>
    </a>

    <button class="nav-toggle" aria-expanded="false" aria-label="Abrir menu">☰ Menu</button>

    <nav class="main-nav">
      <ul>
        <li><a href="<?= BASE_URL ?>/" class="<?= bh_active('/', $currentPath) ?>">Início</a></li>
        <?php
          // Quantas categorias aparecem direto no menu; o resto vai pro "+ Notícias".
          $menuCategoryLimit = 4;
          $allMenuCategories = \App\Models\Category::mostActive();
          $visibleCategories = array_slice($allMenuCategories, 0, $menuCategoryLimit);
          $overflowCategories = array_slice($allMenuCategories, $menuCategoryLimit);
        ?>
        <?php foreach ($visibleCategories as $cat): ?>
          <li><a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($cat['slug']) ?>" class="<?= bh_active('/blog/categoria/' . $cat['slug'], $currentPath) ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= BASE_URL ?>/blog" class="<?= bh_active('/blog', $currentPath) ?>"><?= $blogNome ?></a></li>
        <?php if (!empty($overflowCategories)): ?>
          <li class="nav-dropdown">
            <a href="<?= BASE_URL ?>/blog" class="nav-dropdown-toggle">+ <?= $blogNome ?> ▾</a>
            <ul class="nav-dropdown-menu">
              <?php foreach ($overflowCategories as $cat): ?>
                <li><a href="<?= BASE_URL ?>/blog/categoria/<?= htmlspecialchars($cat['slug']) ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
        <?php endif; ?>
        <?php if (\App\Models\TeamMember::count() > 0): ?>
          <li><a href="<?= BASE_URL ?>/equipe" class="<?= bh_active('/equipe', $currentPath) ?>">Equipe</a></li>
        <?php endif; ?>
        <li><a href="<?= BASE_URL ?>/empresa" class="<?= bh_active('/empresa', $currentPath) ?>">Sobre</a></li>
        <li><a href="<?= BASE_URL ?>/contato" class="<?= bh_active('/contato', $currentPath) ?>">Contato</a></li>
      </ul>

      <button type="button" class="search-icon-btn" id="search-toggle" aria-label="Abrir busca">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
      </button>
    </nav>
  </div>
</header>

<div class="search-modal-backdrop" id="search-modal">
  <div class="search-modal-box">
    <button type="button" class="search-modal-close" id="search-close" aria-label="Fechar busca">&times;</button>
    <form method="GET" action="<?= BASE_URL ?>/busca">
      <label for="search-modal-input" class="eyebrow" style="color:var(--mustard);">Buscar no site</label>
      <div class="search-modal-row">
        <input type="search" id="search-modal-input" name="q" placeholder="O que você procura?" autocomplete="off">
        <button type="submit" aria-label="Buscar">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </button>
      </div>
    </form>
  </div>
</div>
