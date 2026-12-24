<?php $pageTitle = 'Depoimentos'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Adicionar depoimento</h3>
  <form method="POST" action="<?= BASE_URL ?>/admin/depoimentos" enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>
    <div class="form-row">
      <div class="field">
        <label for="name">Nome do cliente</label>
        <input type="text" id="name" name="name" required>
      </div>
      <div class="field">
        <label for="rating">Nota (1 a 5)</label>
        <select id="rating" name="rating">
          <option value="5" selected>5 estrelas</option>
          <option value="4">4 estrelas</option>
          <option value="3">3 estrelas</option>
          <option value="2">2 estrelas</option>
          <option value="1">1 estrela</option>
        </select>
      </div>
      <div class="field">
        <label for="sort_order">Ordem</label>
        <input type="number" id="sort_order" name="sort_order" value="0">
      </div>
    </div>
    <div class="field">
      <label for="comment">Comentário</label>
      <textarea id="comment" name="comment" rows="3" required></textarea>
    </div>
    <div class="field">
      <label for="avatar">Foto (opcional)</label>
      <input type="file" id="avatar" name="avatar" accept="image/*">
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Adicionar</button>
    </div>
  </form>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Depoimentos atuais</h3>
  <?php if (empty($items)): ?>
    <div class="empty-state">Nenhum depoimento cadastrado ainda.</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Nome</th><th>Nota</th><th>Comentário</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= str_repeat('★', (int) $item['rating']) . str_repeat('☆', 5 - (int) $item['rating']) ?></td>
            <td style="max-width:340px;"><?= htmlspecialchars(bh_truncate($item['comment'], 140)) ?></td>
            <td>
              <a href="<?= BASE_URL ?>/admin/depoimentos/<?= $item['id'] ?>/editar" class="btn btn-secondary btn-sm">Editar</a>
              <form method="POST" action="<?= BASE_URL ?>/admin/depoimentos/<?= $item['id'] ?>/excluir" data-confirm="Remover este depoimento?" style="display:inline;">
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
