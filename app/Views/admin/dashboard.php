<?php $pageTitle = 'Painel'; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="num"><?= (int) $totalPosts ?></div>
    <div class="label">Postagens</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= (int) $totalPages ?></div>
    <div class="label">Páginas criadas</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= (int) $totalFeatured ?></div>
    <div class="label">Destaques na home</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= (int) $unreadMessages ?></div>
    <div class="label">Mensagens não lidas</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= (int) $newsletterCount ?></div>
    <div class="label">Assinantes da newsletter</div>
  </div>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Atalhos</h3>
  <div style="display:flex; gap:12px; flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>/admin/blog/novo" class="btn btn-primary">+ Nova postagem</a>
    <a href="<?= BASE_URL ?>/admin/paginas/nova" class="btn btn-secondary">+ Nova página</a>
    <a href="<?= BASE_URL ?>/admin/destaques" class="btn btn-secondary">Gerenciar destaques da home</a>
    <a href="<?= BASE_URL ?>/admin/configuracoes" class="btn btn-secondary">Configurações do site</a>
  </div>
</div>
