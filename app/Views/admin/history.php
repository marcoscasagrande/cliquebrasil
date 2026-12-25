<?php if (!empty($versions)): ?>
<div class="panel">
  <h3 style="margin-top:0;">Histórico de versões</h3>
  <div class="hint" style="margin-bottom:12px;">Restaurar volta o título e o texto. A versão atual também fica guardada.</div>
  <table class="admin-table">
    <?php foreach ($versions as $versionId => $v): ?>
      <tr>
        <td><?= date('d/m/Y H:i', strtotime($v['saved_at'])) ?></td>
        <td><?= htmlspecialchars($v['title'] ?? '') ?></td>
        <td><?= htmlspecialchars($v['author'] ?? '') ?></td>
        <td>
          <form method="POST" action="<?= htmlspecialchars($restoreUrl . '/' . $versionId) ?>" data-confirm="Restaurar esta versão?">
            <?= \App\Core\Csrf::field() ?>
            <button type="submit" class="btn btn-secondary btn-sm">Restaurar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php endif; ?>
