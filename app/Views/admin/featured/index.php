<?php $pageTitle = 'Destaques da Home'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Adicionar hambúrguer em destaque</h3>
  <form method="POST" action="<?= BASE_URL ?>/admin/destaques" enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>
    <div class="form-row">
      <div class="field">
        <label for="name">Nome</label>
        <input type="text" id="name" name="name" required>
      </div>
      <div class="field">
        <label for="price">Preço (opcional, ex: R$ 32,90)</label>
        <input type="text" id="price" name="price">
      </div>
      <div class="field">
        <label for="sort_order">Ordem de exibição</label>
        <input type="number" id="sort_order" name="sort_order" value="0">
      </div>
    </div>
    <div class="field">
      <label for="description">Descrição curta</label>
      <input type="text" id="description" name="description" placeholder="Ex: pão brioche, blend 180g, queijo prato e molho da casa">
    </div>
    <div class="field">
      <label for="image">Foto</label>
      <input type="file" id="image" name="image" accept="image/*" required>
    </div>
    <div class="field">
      <label for="image_alt">Texto alternativo da imagem</label>
      <input type="text" id="image_alt" name="image_alt" placeholder="Ex: Big Turbinado com bacon e queijo derretido">
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Adicionar à home</button>
    </div>
  </form>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Destaques atuais</h3>

  <?php if (empty($items)): ?>
    <div class="empty-state">Nenhum hambúrguer em destaque ainda.</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Foto</th><th>Nome</th><th>Preço</th><th>Ordem</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?php if (!empty($item['image'])): ?><img src="<?= htmlspecialchars(bh_image_url($item['image'])) ?>" style="width:56px; height:56px; object-fit:cover; border-radius:4px;"><?php endif; ?></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['price'] ?? '') ?></td>
            <td><?= (int) $item['sort_order'] ?></td>
            <td>
              <a href="<?= BASE_URL ?>/admin/destaques/<?= $item['id'] ?>/editar" class="btn btn-secondary btn-sm">Editar</a>
              <form method="POST" action="<?= BASE_URL ?>/admin/destaques/<?= $item['id'] ?>/excluir" data-confirm="Remover este item da home?" style="display:inline;">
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
