<?php $pageTitle = $member ? 'Editar Membro da Equipe' : 'Novo Membro da Equipe'; ?>

<div class="panel">
  <form method="POST"
        action="<?= $member ? BASE_URL . '/admin/equipe/' . $member['id'] . '/editar' : BASE_URL . '/admin/equipe/novo' ?>"
        enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>

    <div class="form-row">
      <div class="field">
        <label for="name">Nome</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($member['name'] ?? '') ?>" required>
      </div>
      <div class="field">
        <label for="role">Cargo</label>
        <input type="text" id="role" name="role" value="<?= htmlspecialchars($member['role'] ?? '') ?>" placeholder="Ex: Chef Executivo">
      </div>
    </div>

    <div class="field">
      <label for="photo">Foto</label>
      <?php if (!empty($member['photo'])): ?>
        <img class="preview" id="current-preview" src="<?= htmlspecialchars(bh_image_url($member['photo'])) ?>" alt="">
      <?php endif; ?>
      <input type="file" id="photo" name="photo" accept="image/*" data-preview="#current-preview">
    </div>

    <div class="field">
      <label for="bio">Bio curta</label>
      <textarea id="bio" name="bio" rows="3"><?= htmlspecialchars($member['bio'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
      <div class="field">
        <label for="link_url">Link social (opcional)</label>
        <input type="text" id="link_url" name="link_url" value="<?= htmlspecialchars($member['link_url'] ?? '') ?>" placeholder="LinkedIn, Instagram...">
      </div>
      <div class="field">
        <label for="sort_order">Ordem de exibição</label>
        <input type="number" id="sort_order" name="sort_order" value="<?= (int) ($member['sort_order'] ?? 0) ?>">
      </div>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Salvar</button>
      <a href="<?= BASE_URL ?>/admin/equipe" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>
