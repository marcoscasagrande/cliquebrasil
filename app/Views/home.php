<?php
$pageTitle = null;
$pageMetaTitle = $page['meta_title'] ?? null;
$pageMetaDescription = $page['meta_description'] ?? null;
$pageOgImage = $page['hero_image'] ?? null;

$tema = \App\Core\SiteTheme::current($settings);
if (!$tema['noticias']) {
    require ROOT_PATH . '/app/Views/theme-home.php';
    return;
}

// Cada layout mora em app/Views/layouts/{slug}/ com dois arquivos:
// hero.php (o topo/banner) e home.php (o resto do conteúdo).
// Veja app/Views/layouts/README.md para adicionar um layout novo.
$layoutSlug = preg_replace('/[^a-z0-9_-]/', '', $homeLayout ?? 'classico');
$layoutDir  = ROOT_PATH . '/app/Views/layouts/' . $layoutSlug;
if (!is_dir($layoutDir)) {
    $layoutSlug = 'classico';
    $layoutDir  = ROOT_PATH . '/app/Views/layouts/classico';
}
?>

<?php if (file_exists($layoutDir . '/hero.php')): ?>
  <?php require $layoutDir . '/hero.php'; ?>
<?php endif; ?>

<?php require $layoutDir . '/home.php'; ?>
