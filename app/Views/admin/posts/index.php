<?php $pageTitle = 'Postagens'; ?>

<div class="panel">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">Posts</h3>
    <a href="<?= BASE_URL ?>/admin/blog/novo" class="btn btn-primary btn-sm">+ Nova postagem</a>
  </div>

  <form method="GET" action="<?= BASE_URL ?>/admin/blog" class="form-row" style="align-items:flex-end; margin-bottom:18px;">
    <div class="field" style="flex:2;">
      <label for="busca">Buscar por título</label>
      <input type="text" id="busca" name="busca" value="<?= htmlspecialchars($busca) ?>" placeholder="Digite parte do título...">
    </div>
    <div class="field">
      <label for="data_inicio">De</label>
      <input type="date" id="data_inicio" name="data_inicio" value="<?= htmlspecialchars($dataInicio) ?>">
    </div>
    <div class="field">
      <label for="data_fim">Até</label>
      <input type="date" id="data_fim" name="data_fim" value="<?= htmlspecialchars($dataFim) ?>">
    </div>
    <div class="field" style="flex:0; align-self:flex-end; padding-bottom:10px;">
      <label style="display:flex; align-items:center; gap:6px; white-space:nowrap;">
        <input type="checkbox" name="so_ia" value="1" <?= $soIa ? 'checked' : '' ?> style="width:auto;" onchange="this.form.submit()">
        🤖 Só geradas por IA
      </label>
    </div>
    <div class="field" style="flex:0;">
      <button type="submit" class="btn btn-secondary">Filtrar</button>
      <?php if ($busca !== '' || $dataInicio !== '' || $dataFim !== '' || $soIa): ?>
        <a href="<?= BASE_URL ?>/admin/blog" class="btn btn-ghost">Limpar</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if (empty($posts)): ?>
    <div class="empty-state">
      <?= ($busca !== '' || $dataInicio !== '' || $dataFim !== '') ? 'Nenhuma postagem encontrada com esse filtro.' : 'Nenhuma postagem criada ainda.' ?>
    </div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Título</th><th>Status</th><th>Destaque</th><th>Data</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($posts as $p): ?>
          <tr>
            <td>
              <?= htmlspecialchars($p['title']) ?>
              <?php if (!empty($p['original_url'])): ?>
                <span class="badge badge-draft" style="font-size:0.68rem; vertical-align:middle;" title="Gerado automaticamente pelo robô de notícias, a partir de uma fonte externa">🤖 IA</span>
              <?php endif; ?>
            </td>
            <td>
              <?php $isScheduled = $p['status'] === 'published' && !empty($p['published_at']) && strtotime($p['published_at']) > time(); ?>
              <?php if ($isScheduled): ?>
                <span class="badge badge-draft">⏰ Agendado p/ <?= date('d/m H:i', strtotime($p['published_at'])) ?></span>
              <?php else: ?>
                <span class="badge badge-<?= $p['status'] === 'published' ? 'published' : 'draft' ?>"><?= $p['status'] === 'published' ? 'Publicado' : 'Rascunho' ?></span>
              <?php endif; ?>
            </td>
            <td><?= $p['is_featured'] ? '⭐ Sim' : '—' ?></td>
            <td><?= date('d/m/Y', strtotime($p['published_at'] ?? $p['created_at'])) ?></td>
            <td style="display:flex; gap:6px; flex-wrap:wrap;">
              <a href="<?= BASE_URL ?>/admin/blog/<?= $p['id'] ?>/editar" class="btn btn-secondary btn-sm">Editar</a>
              <form method="POST" action="<?= BASE_URL ?>/admin/blog/<?= $p['id'] ?>/status">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-secondary btn-sm"><?= $p['status'] === 'published' ? 'Desativar' : 'Ativar' ?></button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/blog/<?= $p['id'] ?>/destaque">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-secondary btn-sm"><?= $p['is_featured'] ? 'Remover destaque' : 'Destacar' ?></button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/blog/<?= $p['id'] ?>/excluir" data-confirm="Excluir esta postagem?">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php
      $filtrosQuery = http_build_query(array_filter([
        'busca' => $busca, 'data_inicio' => $dataInicio, 'data_fim' => $dataFim, 'so_ia' => $soIa ? '1' : '',
      ]));
      $filtrosSufixo = $filtrosQuery !== '' ? '&' . $filtrosQuery : '';
    ?>
    <?php if ($totalPages > 1): ?>
      <div class="pagination" style="margin-top:18px;">
        <?php if ($page > 1): ?>
          <a href="<?= BASE_URL ?>/admin/blog?pagina=<?= $page - 1 . $filtrosSufixo ?>">‹</a>
        <?php endif; ?>
        <?php foreach (bh_pagination_range($page, $totalPages) as $item): ?>
          <?php if ($item === '…'): ?>
            <span class="pagination-dots">…</span>
          <?php elseif ($item === $page): ?>
            <span class="active"><?= $item ?></span>
          <?php else: ?>
            <a href="<?= BASE_URL ?>/admin/blog?pagina=<?= $item . $filtrosSufixo ?>"><?= $item ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($page < $totalPages): ?>
          <a href="<?= BASE_URL ?>/admin/blog?pagina=<?= $page + 1 . $filtrosSufixo ?>">›</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
