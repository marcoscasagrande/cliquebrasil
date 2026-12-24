<?php $pageTitle = 'Editar Destaque'; ?>

<div class="panel">
  <form method="POST" action="<?= BASE_URL ?>/admin/destaques/<?= $item['id'] ?>/editar" enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>
    <div class="form-row">
      <div class="field">
        <label for="name">Nome</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($item['name']) ?>" required>
      </div>
      <div class="field">
        <label for="price">Preço</label>
        <input type="text" id="price" name="price" value="<?= htmlspecialchars($item['price'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="sort_order">Ordem de exibição</label>
        <input type="number" id="sort_order" name="sort_order" value="<?= (int) $item['sort_order'] ?>">
      </div>
    </div>
    <div class="field">
      <label for="description">Descrição curta</label>
      <input type="text" id="description" name="description" value="<?= htmlspecialchars($item['description'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="image">Foto</label>
      <?php if (!empty($item['image'])): ?>
        <img class="preview" id="current-preview" src="<?= htmlspecialchars(bh_image_url($item['image'])) ?>" alt="">
      <?php endif; ?>
      <input type="file" id="image" name="image" accept="image/*" data-preview="#current-preview">
      <div class="hint">Deixe em branco para manter a foto atual.</div>
    </div>
    <div class="field">
      <label for="image_alt">Texto alternativo da imagem</label>
      <input type="text" id="image_alt" name="image_alt" value="<?= htmlspecialchars($item['image_alt'] ?? '') ?>">
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Salvar alterações</button>
      <a href="<?= BASE_URL ?>/admin/destaques" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>
