<?php $pageTitle = 'Log de Ações'; ?>

<div class="panel">
  <div class="hint" style="margin-bottom:14px;">
    Registro de ações feitas no painel — quem editou, criou ou excluiu o quê, e quando.
  </div>

  <?php if (empty($logs)): ?>
    <div class="empty-state">Nenhuma ação registrada ainda.</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Usuário</th><th>Ação</th><th>Data/Hora</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td><?= htmlspecialchars($log['admin_name']) ?></td>
            <td><?= htmlspecialchars($log['action']) ?></td>
            <td><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
      <div class="pagination" style="margin-top:18px;">
        <?php if ($page > 1): ?>
          <a href="<?= BASE_URL ?>/admin/logs?pagina=<?= $page - 1 ?>">‹</a>
        <?php endif; ?>
        <?php foreach (bh_pagination_range($page, $totalPages) as $item): ?>
          <?php if ($item === '…'): ?>
            <span class="pagination-dots">…</span>
          <?php elseif ($item === $page): ?>
            <span class="active"><?= $item ?></span>
          <?php else: ?>
            <a href="<?= BASE_URL ?>/admin/logs?pagina=<?= $item ?>"><?= $item ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($page < $totalPages): ?>
          <a href="<?= BASE_URL ?>/admin/logs?pagina=<?= $page + 1 ?>">›</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
