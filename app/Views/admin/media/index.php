<?php $pageTitle = 'Biblioteca de mídia'; ?>
<div class="panel">
  <label class="dropzone" id="media-drop" style="display:block;">
    <span class="dz-icon">📁</span>
    Arraste várias imagens, cole com Ctrl+V ou clique para enviar
    <input type="file" id="media-input" accept="image/*" multiple class="dz-hidden-input">
  </label>
  <div class="hint" id="media-status" data-url="<?= BASE_URL ?>/admin/midia" data-token="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>"></div>
</div>
<div class="panel">
  <form method="GET" class="midia-busca">
    <input type="search" name="busca" value="<?= htmlspecialchars($search) ?>" placeholder="Buscar pelo nome do arquivo">
    <button class="btn btn-secondary">Buscar</button>
    <span class="hint"><?= (int) $total ?> imagem(ns)</span>
  </form>
  <div class="midia-grade">
    <?php foreach ($files as $file): ?>
      <figure>
        <img src="<?= htmlspecialchars(BASE_URL . '/uploads/' . $file) ?>" alt="" loading="lazy">
        <figcaption><?= htmlspecialchars($file) ?></figcaption>
        <button type="button" class="btn btn-secondary btn-sm" data-copy="<?= htmlspecialchars('uploads/' . $file) ?>">Copiar endereço</button>
        <form method="POST" action="<?= BASE_URL ?>/admin/midia/excluir" data-confirm="Apagar esta imagem de vez?">
          <?= \App\Core\Csrf::field() ?>
          <input type="hidden" name="file" value="<?= htmlspecialchars($file) ?>">
          <button type="submit" class="btn btn-danger btn-sm">Apagar</button>
        </form>
      </figure>
    <?php endforeach; ?>
  </div>
  <?php if ($totalPages > 1): ?>
    <div class="pagination" style="margin-top:18px;">
      <?php if ($page > 1): ?><a href="?pagina=<?= $page - 1 ?>&busca=<?= urlencode($search) ?>">← Anterior</a><?php endif; ?>
      <span><?= (int) $page ?> de <?= (int) $totalPages ?></span>
      <?php if ($page < $totalPages): ?><a href="?pagina=<?= $page + 1 ?>&busca=<?= urlencode($search) ?>">Próxima →</a><?php endif; ?>
    </div>
  <?php endif; ?>
</div>
