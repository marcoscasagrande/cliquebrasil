<?php $pageTitle = 'Fornecedores'; ?>

<div class="panel">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">Fornecedores</h3>
    <a href="<?= BASE_URL ?>/admin/fornecedores/novo" class="btn btn-primary btn-sm">+ Novo fornecedor</a>
  </div>

  <?php if (empty($suppliers)): ?>
    <div class="empty-state">
      Nenhum fornecedor cadastrado ainda. Esse recurso é opcional — só aparece um menu
      "Fornecedores" no site quando você cadastrar pelo menos um.
    </div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Logo</th><th>Nome</th><th>PDFs</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($suppliers as $s): ?>
          <tr>
            <td><?php if (!empty($s['logo'])): ?><img src="<?= htmlspecialchars(bh_image_url($s['logo'])) ?>" style="width:56px; height:56px; object-fit:contain; background:#EFF4FB; border-radius:4px; padding:4px;"><?php endif; ?></td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= (int) ($attachmentCounts[$s['id']] ?? 0) ?></td>
            <td style="display:flex; gap:8px;">
              <a href="<?= BASE_URL ?>/admin/fornecedores/<?= $s['id'] ?>/editar" class="btn btn-secondary btn-sm">Editar</a>
              <form method="POST" action="<?= BASE_URL ?>/admin/fornecedores/<?= $s['id'] ?>/excluir" data-confirm="Excluir este fornecedor?">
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
