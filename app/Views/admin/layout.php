<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin · Clique Brasil</title>
<link rel="icon" href="<?= BASE_URL ?>/favicon.ico" sizes="any">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin">

<aside class="admin-sidebar">
  <div class="brand">Clique Brasil · Admin</div>
  <nav>
    <?php
    $current = '/' . trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    function bh_admin_active($prefix, $current) {
        return strpos($current, $prefix) === 0 ? 'active' : '';
    }
    $canSee = function (string $section) use ($admin) {
        return \App\Core\Permissions::can($admin, $section);
    };
    ?>
    <a class="<?= bh_admin_active('/admin', $current) === 'active' && $current === '/admin' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin">Painel</a>
    <?php if ($canSee('visitas')): ?>
      <a class="<?= bh_admin_active('/admin/analytics', $current) ?>" href="<?= BASE_URL ?>/admin/analytics">Visitas</a>
    <?php endif; ?>
    <?php if ($canSee('paginas')): ?>
      <a class="<?= bh_admin_active('/admin/paginas', $current) ?>" href="<?= BASE_URL ?>/admin/paginas">Páginas</a>
    <?php endif; ?>
    <?php if ($canSee('blog')): ?>
      <a class="<?= bh_admin_active('/admin/blog', $current) ?>" href="<?= BASE_URL ?>/admin/blog">Postagens</a>
    <?php endif; ?>
    <?php if ($canSee('categorias')): ?>
      <a class="<?= bh_admin_active('/admin/categorias', $current) ?>" href="<?= BASE_URL ?>/admin/categorias">Categorias</a>
    <?php endif; ?>
    <?php if ($canSee('destaques')): ?>
      <a class="<?= bh_admin_active('/admin/destaques', $current) ?>" href="<?= BASE_URL ?>/admin/destaques">Destaques da Home</a>
    <?php endif; ?>
    <?php if ($canSee('fornecedores')): ?>
      <a class="<?= bh_admin_active('/admin/fornecedores', $current) ?>" href="<?= BASE_URL ?>/admin/fornecedores">Fornecedores</a>
    <?php endif; ?>
    <?php if ($canSee('banners')): ?>
      <a class="<?= bh_admin_active('/admin/banners', $current) ?>" href="<?= BASE_URL ?>/admin/banners">Banners</a>
    <?php endif; ?>
    <?php if ($canSee('equipe')): ?>
      <a class="<?= bh_admin_active('/admin/equipe', $current) ?>" href="<?= BASE_URL ?>/admin/equipe">Equipe</a>
    <?php endif; ?>
    <?php if ($canSee('depoimentos')): ?>
      <a class="<?= bh_admin_active('/admin/depoimentos', $current) ?>" href="<?= BASE_URL ?>/admin/depoimentos">Depoimentos</a>
    <?php endif; ?>
    <?php if ($canSee('mensagens')): ?>
      <a class="<?= bh_admin_active('/admin/mensagens', $current) ?>" href="<?= BASE_URL ?>/admin/mensagens">Mensagens</a>
    <?php endif; ?>
    <?php if ($canSee('newsletter')): ?>
      <a class="<?= bh_admin_active('/admin/newsletter', $current) ?>" href="<?= BASE_URL ?>/admin/newsletter">Newsletter</a>
    <?php endif; ?>
    <?php if ($canSee('backups')): ?>
      <a class="<?= bh_admin_active('/admin/backups', $current) ?>" href="<?= BASE_URL ?>/admin/backups">Backups</a>
    <?php endif; ?>
    <?php if ($canSee('auto_news')): ?>
      <a class="<?= bh_admin_active('/admin/noticias-automaticas', $current) ?>" href="<?= BASE_URL ?>/admin/noticias-automaticas">Notícias Automáticas</a>
    <?php endif; ?>
    <?php if ($canSee('diagnostico')): ?>
      <a class="<?= bh_admin_active('/admin/diagnostico', $current) ?>" href="<?= BASE_URL ?>/admin/diagnostico">Diagnóstico do Site</a>
    <?php endif; ?>
    <?php if (\App\Core\Auth::isMaster()): ?>
      <a class="<?= bh_admin_active('/admin/usuarios', $current) ?>" href="<?= BASE_URL ?>/admin/usuarios">Usuários</a>
    <?php endif; ?>
    <?php if ($canSee('logs')): ?>
      <a class="<?= bh_admin_active('/admin/logs', $current) ?>" href="<?= BASE_URL ?>/admin/logs">Log de Ações</a>
    <?php endif; ?>
    <?php if ($canSee('configuracoes')): ?>
      <a class="<?= bh_admin_active('/admin/configuracoes', $current) ?>" href="<?= BASE_URL ?>/admin/configuracoes">Configurações</a>
    <?php endif; ?>
  </nav>
  <a class="logout" href="<?= BASE_URL ?>/admin/logout">Sair</a>
</aside>

<main class="admin-main">
  <div class="admin-topbar">
    <h1><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Painel' ?></h1>
    <span class="who">
      <?php if (!empty($admin['avatar'])): ?>
        <img src="<?= htmlspecialchars(bh_image_url($admin['avatar'])) ?>" alt="" style="width:28px; height:28px; border-radius:50%; object-fit:cover; vertical-align:middle; margin-right:6px;">
      <?php endif; ?>
      Olá, <?= htmlspecialchars($admin['name'] ?? '') ?>
    </span>
  </div>

  <?php
  App\Core\Auth::start();
  if (!empty($_SESSION['flash'])):
      $flash = $_SESSION['flash'];
      unset($_SESSION['flash']);
  ?>
    <div class="flash flash-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
  <?php endif; ?>

  <?= $content ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/admin.js"></script>
</body>
</html>
