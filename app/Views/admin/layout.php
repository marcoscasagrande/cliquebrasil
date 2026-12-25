<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
$painelSettings = \App\Models\Setting::get();
$painelNome = htmlspecialchars(($painelSettings['site_name'] ?? '') ?: 'Painel');
$painelNoticias = \App\Core\SiteTheme::current($painelSettings)['noticias'];
?>
<title>Admin · <?= $painelNome ?></title>
<link rel="icon" href="<?= BASE_URL ?>/favicon.ico" sizes="any">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css?v=<?= (int) @filemtime(ROOT_PATH . '/public/assets/css/admin.css') ?>">
</head>
<body class="admin">

<aside class="admin-sidebar">
  <div class="brand"><?= $painelNome ?> · Admin</div>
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
    <?php if ($canSee('auto_news') && $painelNoticias): ?>
      <a class="<?= bh_admin_active('/admin/noticias-automaticas', $current) ?>" href="<?= BASE_URL ?>/admin/noticias-automaticas">Notícias Automáticas</a>
    <?php endif; ?>
    <?php if ($canSee('diagnostico')): ?>
      <a class="<?= bh_admin_active('/admin/diagnostico', $current) ?>" href="<?= BASE_URL ?>/admin/diagnostico">Diagnóstico do Site</a>
    <?php endif; ?>
    <?php if ($canSee('midia')): ?>
      <a class="<?= bh_admin_active('/admin/midia', $current) ?>" href="<?= BASE_URL ?>/admin/midia">Mídia</a>
    <?php endif; ?>
    <?php if (\App\Core\Auth::isMaster()): ?>
      <a class="<?= bh_admin_active('/admin/licenca', $current) ?>" href="<?= BASE_URL ?>/admin/licenca">Licença</a>
      <a class="<?= bh_admin_active('/admin/usuarios', $current) ?>" href="<?= BASE_URL ?>/admin/usuarios">Usuários</a>
    <?php endif; ?>
    <?php if ($canSee('logs')): ?>
      <a class="<?= bh_admin_active('/admin/logs', $current) ?>" href="<?= BASE_URL ?>/admin/logs">Log de Ações</a>
    <?php endif; ?>
    <?php if ($canSee('configuracoes')): ?>
      <a class="<?= bh_admin_active('/admin/modelos', $current) ?>" href="<?= BASE_URL ?>/admin/modelos">Modelos de site</a>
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
<script src="<?= BASE_URL ?>/assets/js/admin.js?v=<?= (int) @filemtime(ROOT_PATH . '/public/assets/js/admin.js') ?>"></script>
<script>
// Ícones do menu lateral, escolhidos pelo endereço de cada link
(function () {
  var i = {
    admin: 'M3 11l9-8 9 8M5 10v10h14V10', analytics: 'M4 20V10M10 20V4M16 20v-7M22 20H2',
    paginas: 'M6 2h9l5 5v15H6zM14 2v6h6', blog: 'M4 4h16v16H4zM8 8h8M8 12h8M8 16h5',
    categorias: 'M3 3h8l10 10-8 8L3 11zM7.5 7.5h.01', destaques: 'M12 3l2.8 5.8 6.2.9-4.5 4.4 1 6.2-5.5-3-5.5 3 1-6.2L3 9.700l6.2-.9z',
    mensagens: 'M3 5h18v14H3zM3 6l9 7 9-7', newsletter: 'M22 2L11 13M22 2l-7 20-4-9-9-4z',
    backups: 'M12 3v12M7 10l5 5 5-5M4 21h16', 'noticias-automaticas': 'M13 2L4 14h7l-1 8 9-12h-7z',
    usuarios: 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 4-6 8-6s8 2 8 6', logs: 'M12 7v5l3 2M12 21a9 9 0 100-18 9 9 0 000 18z',
    configuracoes: 'M4 6h10M18 6h2M4 12h2M10 12h10M4 18h12M20 18h0M16 4v4M8 10v4M18 16v4',
    banners: 'M3 5h18v14H3zM3 16l5-5 4 4 3-3 6 6', fornecedores: 'M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19h.01M17 19h.01',
    equipe: 'M9 11a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM2 20c0-3.5 3.5-5 7-5s7 1.5 7 5M17 11a3 3 0 000-6M18 15c2.5.5 4 2 4 5', depoimentos: 'M4 4h16v12H9l-5 4z',
    diagnostico: 'M3 12h4l3-8 4 16 3-8h4', midia: 'M3 7h6l2 3h10v10H3zM3 7V4h6l2 3',
    modelos: 'M3 3h8v8H3zM13 3h8v5h-8zM13 10h8v11h-8zM3 13h8v8H3z',
    licenca: 'M15 7a4 4 0 11-3.5 6L8 16.500H6v2H3v-3l6.200-5.500A4 4 0 0115 7z', logout: 'M9 4H4v16h5M15 8l4 4-4 4M19 12H9'
  };
  document.querySelectorAll('.admin-sidebar a').forEach(function (a) {
    var p = a.pathname.replace(/\/+$/, '').split('/'), k = p[p.length - 1];
    a.insertAdjacentHTML('afterbegin', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' + (i[k] || 'M12 12h.01M12 21a9 9 0 100-18 9 9 0 000 18z') + '"/></svg>');
  });
})();

// Agrupa os links do menu em seções que abrem e fecham (a escolha fica salva no navegador)
(function () {
  var nav = document.querySelector('.admin-sidebar nav');
  if (!nav) return;
  var links = {};
  nav.querySelectorAll('a').forEach(function (a) {
    var p = a.pathname.replace(/\/+$/, '').split('/');
    links[p[p.length - 1]] = a;
  });
  var fechados = [];
  try { fechados = JSON.parse(localStorage.getItem('menuFechado')) || []; } catch (e) {}
  [['Visão geral', ['admin', 'analytics']],
   ['Conteúdo', ['blog', 'noticias-automaticas', 'midia', 'categorias', 'paginas', 'destaques']],
   ['Site', ['modelos', 'banners', 'equipe', 'depoimentos', 'fornecedores']],
   ['Contatos', ['mensagens', 'newsletter']],
   ['Sistema', ['usuarios', 'configuracoes', 'diagnostico', 'logs', 'backups', 'licenca']]
  ].forEach(function (g) {
    var itens = g[1].map(function (k) { return links[k]; }).filter(Boolean);
    if (!itens.length) return;
    var grupo = document.createElement('div'), titulo = document.createElement('button'), corpo = document.createElement('div');
    grupo.className = 'menu-grupo';
    titulo.type = 'button';
    titulo.textContent = g[0];
    corpo.className = 'menu-itens';
    itens.forEach(function (a) { corpo.appendChild(a); });
    var ativo = corpo.querySelector('a.active');
    var pintar = function (fechado) {
      grupo.classList.toggle('fechado', fechado);
      titulo.setAttribute('aria-expanded', String(!fechado));
    };
    pintar(!ativo && fechados.indexOf(g[0]) >= 0);
    titulo.addEventListener('click', function () {
      var fechar = !grupo.classList.contains('fechado');
      pintar(fechar);
      fechados = fechados.filter(function (n) { return n !== g[0]; });
      if (fechar) fechados.push(g[0]);
      try { localStorage.setItem('menuFechado', JSON.stringify(fechados)); } catch (e) {}
    });
    grupo.appendChild(titulo);
    grupo.appendChild(corpo);
    nav.appendChild(grupo);
  });
})();
</script>
<script data-base="<?= BASE_URL ?>" src="<?= BASE_URL ?>/assets/js/cms.js?v=<?= (int) @filemtime(ROOT_PATH . '/public/assets/js/cms.js') ?>"></script>
</body>
</html>
