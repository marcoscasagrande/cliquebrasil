<?php $pageTitle = 'Categorias do Blog'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Nova categoria</h3>
  <form method="POST" action="<?= BASE_URL ?>/admin/categorias" style="display:flex; gap:10px; align-items:flex-end;">
        <?= \App\Core\Csrf::field() ?>
    <div class="field" style="margin:0; max-width:280px;">
      <label for="name">Nome</label>
      <input type="text" id="name" name="name" placeholder="Ex: Política, Esporte, Receitas..." required>
    </div>
    <button type="submit" class="btn btn-primary">Criar categoria</button>
  </form>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Categorias atuais</h3>
  <?php if (empty($categories)): ?>
    <div class="empty-state">Nenhuma categoria criada ainda.</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Nome</th><th>Endereço</th><th>Posts</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td>/blog/categoria/<?= htmlspecialchars($c['slug']) ?></td>
            <td><?= (int) $c['post_count'] ?></td>
            <td>
              <form method="POST" action="<?= BASE_URL ?>/admin/categorias/<?= $c['id'] ?>/excluir" data-confirm="Excluir esta categoria? Os posts nela continuam, só ficam sem categoria.">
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
