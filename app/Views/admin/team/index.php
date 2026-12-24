<?php $pageTitle = 'Equipe'; ?>

<div class="panel">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">Equipe</h3>
    <a href="<?= BASE_URL ?>/admin/equipe/novo" class="btn btn-primary btn-sm">+ Adicionar membro</a>
  </div>

  <?php if (empty($members)): ?>
    <div class="empty-state">
      Ninguém cadastrado ainda. Esse recurso é opcional — o menu "Equipe" só aparece
      no site quando houver pelo menos uma pessoa cadastrada.
    </div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Foto</th><th>Nome</th><th>Cargo</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($members as $m): ?>
          <tr>
            <td><?php if (!empty($m['photo'])): ?><img src="<?= htmlspecialchars(bh_image_url($m['photo'])) ?>" style="width:44px; height:44px; border-radius:50%; object-fit:cover;"><?php endif; ?></td>
            <td><?= htmlspecialchars($m['name']) ?></td>
            <td><?= htmlspecialchars($m['role'] ?? '') ?></td>
            <td style="display:flex; gap:8px;">
              <a href="<?= BASE_URL ?>/admin/equipe/<?= $m['id'] ?>/editar" class="btn btn-secondary btn-sm">Editar</a>
              <form method="POST" action="<?= BASE_URL ?>/admin/equipe/<?= $m['id'] ?>/excluir" data-confirm="Remover esta pessoa da equipe?">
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
