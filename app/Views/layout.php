<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageMetaTitle) && $pageMetaTitle ? htmlspecialchars($pageMetaTitle) : (isset($pageTitle) && $pageTitle ? htmlspecialchars($pageTitle) . ' · ' . htmlspecialchars($settings['site_name'] ?? 'Clique Brasil') : htmlspecialchars($settings['site_name'] ?? 'Clique Brasil')) ?></title>
<meta name="description" content="<?= isset($pageMetaDescription) && $pageMetaDescription ? htmlspecialchars($pageMetaDescription) : htmlspecialchars($settings['tagline'] ?? '') ?>">

<?php
$ogTitle = (isset($pageMetaTitle) && $pageMetaTitle) ? $pageMetaTitle : (isset($pageTitle) && $pageTitle ? $pageTitle : ($settings['site_name'] ?? 'Clique Brasil'));
$ogDescription = (isset($pageMetaDescription) && $pageMetaDescription) ? $pageMetaDescription : ($settings['tagline'] ?? '');
$ogImage = isset($pageOgImage) && $pageOgImage ? bh_image_url($pageOgImage) : (!empty($settings['logo_path']) ? BASE_URL . '/' . $settings['logo_path'] : '');
$currentUrl = BASE_URL . '/' . ltrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= htmlspecialchars($settings['site_name'] ?? 'Clique Brasil') ?>">
<meta property="og:title" content="<?= htmlspecialchars($ogTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($ogDescription) ?>">
<meta property="og:url" content="<?= htmlspecialchars($currentUrl) ?>">
<?php if ($ogImage): ?><meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>"><?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($ogTitle) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($ogDescription) ?>">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": <?= json_encode(\App\Core\SiteTheme::current($settings)['schema']) ?>,
  "name": <?= json_encode($settings['site_name'] ?? 'Clique Brasil', JSON_UNESCAPED_UNICODE) ?>,
  "description": <?= json_encode($settings['tagline'] ?? '', JSON_UNESCAPED_UNICODE) ?>,
  "url": <?= json_encode(BASE_URL, JSON_UNESCAPED_UNICODE) ?>,
  <?php if (!empty($settings['logo_path'])): ?>"logo": <?= json_encode(BASE_URL . '/' . $settings['logo_path'], JSON_UNESCAPED_UNICODE) ?>,<?php endif; ?>
  <?php if (!empty($settings['phone'])): ?>"telephone": <?= json_encode($settings['phone'], JSON_UNESCAPED_UNICODE) ?>,<?php endif; ?>
  "address": {
    "@type": "PostalAddress",
    "addressLocality": <?= json_encode($settings['address'] ?? '', JSON_UNESCAPED_UNICODE) ?>
  }
}
</script>
<?php
$faviconSource = $settings['favicon_path'] ?? $settings['logo_path'] ?? null;
$faviconUrl = !empty($faviconSource) ? BASE_URL . '/' . ltrim($faviconSource, '/') : BASE_URL . '/favicon.ico';
$logoExt = !empty($faviconSource) ? strtolower(pathinfo($faviconSource, PATHINFO_EXTENSION)) : '';
$faviconMimeMap = ['png' => 'image/png', 'webp' => 'image/webp', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
$faviconType = $faviconMimeMap[$logoExt] ?? 'image/x-icon';
?>
<link rel="icon" href="<?= htmlspecialchars($faviconUrl) ?>" type="<?= $faviconType ?>">
<link rel="apple-touch-icon" href="<?= htmlspecialchars($faviconUrl) ?>">
<?php if (!empty($settings['google_site_verification'])): ?>
<meta name="google-site-verification" content="<?= htmlspecialchars($settings['google_site_verification']) ?>">
<?php endif; ?>
<?php if (!empty($settings['bing_site_verification'])): ?>
<meta name="msvalidate.01" content="<?= htmlspecialchars($settings['bing_site_verification']) ?>">
<?php endif; ?>
<?php if (!empty($settings['custom_head_code'])): ?>
<?= $settings['custom_head_code'] ?>
<?php endif; ?>
<link rel="alternate" type="application/rss+xml" title="Blog <?= htmlspecialchars($settings['site_name'] ?? 'Clique Brasil') ?>" href="<?= BASE_URL ?>/blog/feed.xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<?php
$fontDisplay = $settings['font_display'] ?? 'Oswald';
$fontBody = $settings['font_body'] ?? 'Work Sans';
$fontFamilies = urlencode($fontDisplay) . ':wght@500;600;700&family=' . urlencode($fontBody) . ':wght@400;500;600&family=Space+Mono:wght@400;700';
?>
<link href="https://fonts.googleapis.com/css2?family=<?= $fontFamilies ?>&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<style>
  :root {
    --charcoal: <?= htmlspecialchars($settings['color_dark'] ?? '#2B0805') ?>;
    --ember: <?= htmlspecialchars($settings['color_primary'] ?? '#B98D42') ?>;
    --mustard: <?= htmlspecialchars($settings['color_secondary'] ?? '#E3C685') ?>;
    --cream: <?= htmlspecialchars($settings['color_light'] ?? '#F2EEE3') ?>;
    --menu-bg: <?= htmlspecialchars($settings['color_menu'] ?? $settings['color_dark'] ?? '#2B0805') ?>;
    --on-menu: <?= bh_contrast_text($settings['color_menu'] ?? $settings['color_dark'] ?? '#2B0805') ?>;
    --font-display: '<?= htmlspecialchars($fontDisplay) ?>', 'Arial Narrow', sans-serif;
    --font-body: '<?= htmlspecialchars($fontBody) ?>', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

    /* Cores de texto calculadas automaticamente pra sempre ter contraste
       legível em cima de cada cor de fundo escolhida, não importa a
       combinação (ver bh_contrast_text em app/Core/helpers.php). */
    --on-dark: <?= bh_contrast_text($settings['color_dark'] ?? '#2B0805') ?>;
    --on-primary: <?= bh_contrast_text($settings['color_primary'] ?? '#B98D42') ?>;
    --on-secondary: <?= bh_contrast_text($settings['color_secondary'] ?? '#E3C685') ?>;
    --on-light: <?= bh_contrast_text($settings['color_light'] ?? '#F2EEE3') ?>;
  }
</style>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/modern.css?v=<?= @filemtime(ROOT_PATH . '/public/assets/css/modern.css') ?>">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/themes.css?v=<?= @filemtime(ROOT_PATH . '/public/assets/css/themes.css') ?>">
<style><?= \App\Core\SiteTheme::current($settings)['css'] ?></style>
<script>try{var t=localStorage.getItem('tema');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>

<?php if (!empty($settings['ga_id'])): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($settings['ga_id']) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= htmlspecialchars($settings['ga_id']) ?>');
</script>
<?php endif; ?>

<?php if (!empty($settings['fb_pixel_id'])): ?>
<script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '<?= htmlspecialchars($settings['fb_pixel_id']) ?>');
  fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=<?= htmlspecialchars($settings['fb_pixel_id']) ?>&ev=PageView&noscript=1"
/></noscript>
<?php endif; ?>
<?php if (!empty($settings['adsense_client_id'])): ?>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?= htmlspecialchars($settings['adsense_client_id']) ?>" crossorigin="anonymous"></script>
<?php endif; ?>
</head>
<body>

<?php require ROOT_PATH . '/app/Views/partials/header.php'; ?>

<main>
<?= $content ?>
</main>

<?php require ROOT_PATH . '/app/Views/partials/footer.php'; ?>

<?php require ROOT_PATH . '/app/Views/partials/cookie-banner.php'; ?>

<?php if (!empty($settings['whatsapp'])): ?>
<?php
$waNumber = preg_replace('/\D/', '', $settings['whatsapp']);
if (substr($waNumber, 0, 2) !== '55') {
    $waNumber = '55' . $waNumber;
}
?>
<a href="https://wa.me/<?= htmlspecialchars($waNumber) ?>?text=<?= urlencode('Olá! Vim pelo site da ' . ($settings['site_name'] ?? 'Clique Brasil') . '.') ?>"
   class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chamar no WhatsApp">
  <svg viewBox="0 0 32 32" width="30" height="30" fill="currentColor"><path d="M16.001 3C9.373 3 4 8.373 4 15c0 2.386.7 4.607 1.908 6.474L4 29l7.72-1.877A11.94 11.94 0 0 0 16.001 27C22.629 27 28 21.627 28 15S22.629 3 16.001 3zm0 21.818c-1.98 0-3.822-.58-5.373-1.578l-.385-.242-4.583 1.114 1.135-4.472-.253-.402A9.77 9.77 0 0 1 5.182 15c0-5.964 4.855-10.818 10.819-10.818S26.818 9.036 26.818 15 21.965 24.818 16.001 24.818zm5.96-8.146c-.326-.163-1.928-.951-2.227-1.06-.299-.108-.517-.163-.734.163-.217.326-.842 1.06-1.033 1.278-.19.217-.38.245-.706.082-.326-.163-1.375-.507-2.62-1.615-.968-.863-1.622-1.929-1.812-2.255-.19-.326-.02-.502.143-.664.147-.146.326-.38.489-.57.163-.19.217-.326.326-.543.109-.217.054-.407-.027-.57-.082-.163-.734-1.767-1.006-2.421-.265-.637-.534-.551-.734-.561l-.625-.011c-.217 0-.57.082-.868.407-.298.326-1.136 1.11-1.136 2.706s1.163 3.138 1.325 3.355c.163.217 2.29 3.496 5.548 4.903.775.334 1.38.534 1.852.683.778.248 1.486.213 2.046.129.624-.093 1.928-.789 2.2-1.549.271-.76.271-1.412.19-1.549-.081-.136-.298-.217-.624-.38z"/></svg>
</a>
<?php endif; ?>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script src="<?= BASE_URL ?>/assets/js/effects.js?v=<?= @filemtime(ROOT_PATH . '/public/assets/js/effects.js') ?>"></script>
</body>
</html>
