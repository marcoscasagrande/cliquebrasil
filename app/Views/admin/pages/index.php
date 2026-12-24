<?php $pageTitle = 'Páginas'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Páginas fixas do site</h3>
  <p style="color:var(--a-muted); font-size:0.9rem;">Index, A Casa (empresa) e Contato têm estrutura fixa — você edita textos e imagens, mas não a estrutura da página.</p>
  <table class="admin-table">
    <thead><tr><th>Página</th><th>Título atual</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($systemPages as $sp): ?>
        <tr>
          <td><?= htmlspecialchars(ucfirst($sp['slug'])) ?></td>
          <td><?= htmlspecialchars($sp['title']) ?></td>
          <td><a href="<?= BASE_URL ?>/admin/paginas/sistema/<?= $sp['id'] ?>" class="btn btn-secondary btn-sm">Editar</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="panel">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">Páginas criadas por você</h3>
    <a href="<?= BASE_URL ?>/admin/paginas/nova" class="btn btn-primary btn-sm">+ Nova página</a>
  </div>

  <?php if (empty($customPages)): ?>
    <div class="empty-state">Nenhuma página criada ainda. Que tal começar com "Trabalhe Conosco" ou "Franquias"?</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Título</th><th>URL</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($customPages as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td>/pagina/<?= htmlspecialchars($p['slug']) ?></td>
            <td><span class="badge badge-<?= $p['status'] === 'published' ? 'published' : 'draft' ?>"><?= $p['status'] === 'published' ? 'Publicada' : 'Rascunho' ?></span></td>
            <td style="display:flex; gap:8px;">
              <a href="<?= BASE_URL ?>/admin/paginas/<?= $p['id'] ?>/editar" class="btn btn-secondary btn-sm">Editar</a>
              <form method="POST" action="<?= BASE_URL ?>/admin/paginas/<?= $p['id'] ?>/excluir" data-confirm="Excluir esta página?">
        <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
