<?php $pageTitle = 'Editar Depoimento'; ?>

<div class="panel">
  <form method="POST" action="<?= BASE_URL ?>/admin/depoimentos/<?= $item['id'] ?>/editar" enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>
    <div class="form-row">
      <div class="field">
        <label for="name">Nome do cliente</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($item['name']) ?>" required>
      </div>
      <div class="field">
        <label for="rating">Nota (1 a 5)</label>
        <select id="rating" name="rating">
          <?php for ($i = 5; $i >= 1; $i--): ?>
            <option value="<?= $i ?>" <?= ((int) $item['rating'] === $i) ? 'selected' : '' ?>><?= $i ?> estrela<?= $i > 1 ? 's' : '' ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="field">
        <label for="sort_order">Ordem</label>
        <input type="number" id="sort_order" name="sort_order" value="<?= (int) $item['sort_order'] ?>">
      </div>
    </div>
    <div class="field">
      <label for="comment">Comentário</label>
      <textarea id="comment" name="comment" rows="3" required><?= htmlspecialchars($item['comment']) ?></textarea>
    </div>
    <div class="field">
      <label for="avatar">Foto (opcional)</label>
      <?php if (!empty($item['avatar'])): ?>
        <img class="preview" id="current-preview" src="<?= htmlspecialchars(bh_image_url($item['avatar'])) ?>" alt="">
      <?php endif; ?>
      <input type="file" id="avatar" name="avatar" accept="image/*" data-preview="#current-preview">
      <div class="hint">Deixe em branco para manter a foto atual.</div>
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Salvar alterações</button>
      <a href="<?= BASE_URL ?>/admin/depoimentos" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>
