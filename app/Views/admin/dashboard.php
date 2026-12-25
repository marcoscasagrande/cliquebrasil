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

<div class="painel-colunas">
  <div class="panel">
    <h3 style="margin-top:0;">Visitas nos últimos 14 dias</h3>
    <div class="grafico">
      <?php $max = max(1, ...array_values($visits)); foreach ($visits as $day => $total): ?>
        <div title="<?= (int) $total ?> visualizações"><i style="height:<?= round($total / $max * 100) ?>%"></i><?= date('d', strtotime($day)) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="panel">
    <h3 style="margin-top:0;">Mais lidas na semana</h3>
    <table class="admin-table">
      <?php foreach ($topPosts as $p): ?>
        <tr><td><?= htmlspecialchars($p['title']) ?></td><td><?= (int) $p['view_count'] ?></td></tr>
      <?php endforeach; ?>
    </table>
  </div>
  <div class="panel">
    <h3 style="margin-top:0;">Rascunhos aguardando publicação</h3>
    <?php if (!$drafts): ?><p class="hint">Nenhum rascunho.</p><?php endif; ?>
    <table class="admin-table">
      <?php foreach ($drafts as $d): ?>
        <tr><td><a href="<?= BASE_URL ?>/admin/blog/<?= (int) $d['id'] ?>/editar"><?= htmlspecialchars($d['title']) ?></a></td></tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
