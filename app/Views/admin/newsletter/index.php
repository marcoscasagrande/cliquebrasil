<?php $pageTitle = 'Newsletter'; ?>

<div class="panel">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">
      Assinantes (<?= count($subscribers) ?>)
    </h3>
    <?php if (!empty($subscribers)): ?>
      <a href="<?= BASE_URL ?>/admin/newsletter/exportar" class="btn btn-secondary btn-sm">Exportar CSV</a>
    <?php endif; ?>
  </div>

  <?php if (empty($subscribers)): ?>
    <div class="empty-state">Ainda ninguém se inscreveu na newsletter.</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>E-mail</th><th>Inscrito em</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($subscribers as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
            <td>
              <form method="POST" action="<?= BASE_URL ?>/admin/newsletter/<?= $s['id'] ?>/excluir" data-confirm="Remover este assinante?">
        <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Remover</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
