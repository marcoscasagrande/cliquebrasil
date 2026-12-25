<?php $pageTitle = $post ? 'Editar postagem' : 'Nova postagem'; ?>

<div class="panel">
  <form method="POST"
        action="<?= $post ? BASE_URL . '/admin/blog/' . $post['id'] . '/editar' : BASE_URL . '/admin/blog/novo' ?>"
        enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>

    <div class="field">
      <label for="title">Título</label>
      <input type="text" id="title" name="title" value="<?= htmlspecialchars($post['title'] ?? '') ?>" required>
    </div>

    <div class="field">
      <label for="excerpt">Resumo (aparece na listagem do blog)</label>
      <textarea id="excerpt" name="excerpt" rows="2"><?= htmlspecialchars($post['excerpt'] ?? '') ?></textarea>
    </div>

    <div class="field">
      <label for="featured_image">Imagem de destaque</label>
      <?php if (!empty($post['featured_image'])): ?>
        <img class="preview" id="current-preview" src="<?= htmlspecialchars(bh_image_url($post['featured_image'])) ?>" alt="">
      <?php endif; ?>
      <input type="file" id="featured_image" name="featured_image" accept="image/*" data-preview="#current-preview">
    </div>

    <div class="field">
      <label for="image_alt">Texto alternativo da imagem</label>
      <input type="text" id="image_alt" name="image_alt" value="<?= htmlspecialchars($post['image_alt'] ?? '') ?>" placeholder="Descreva a imagem em poucas palavras">
    </div>

    <div class="field">
      <label for="content">Conteúdo do post</label>
      <textarea id="content" name="content" data-rich-editor><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
    </div>

    <hr style="border:none; border-top:1px solid var(--a-border); margin:6px 0;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0; font-size:1rem;">SEO — como aparece no Google</h3>

    <div class="field">
      <label for="meta_title">Título para buscadores</label>
      <input type="text" id="meta_title" name="meta_title" value="<?= htmlspecialchars($post['meta_title'] ?? '') ?>" placeholder="<?= htmlspecialchars($post['title'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="meta_description">Descrição para buscadores</label>
      <textarea id="meta_description" name="meta_description" rows="2" placeholder="Resumo curto (até 160 caracteres)"><?= htmlspecialchars($post['meta_description'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="draft" <?= (($post['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Rascunho</option>
          <option value="published" <?= (($post['status'] ?? '') === 'published') ? 'selected' : '' ?>>Publicado</option>
        </select>
      </div>
      <div class="field">
        <label for="published_at">Publicar em</label>
        <input type="datetime-local" id="published_at" name="published_at"
               value="<?= !empty($post['published_at']) ? date('Y-m-d\TH:i', strtotime($post['published_at'])) : '' ?>">
        <div class="hint">
          Deixe em branco para publicar imediatamente ao salvar como "Publicado". Escolha uma data futura
          para <strong>agendar</strong> — o post fica pronto mas só aparece no site quando a hora chegar.
        </div>
      </div>
      <div class="field">
        <label for="category_id">Categoria</label>
        <select id="category_id" name="category_id">
          <option value="">Sem categoria</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= ((int) ($post['category_id'] ?? 0) === (int) $cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="hint">Gerencie categorias em <a href="<?= BASE_URL ?>/admin/categorias">Categorias</a>.</div>
      </div>
      <div class="field">
        <label for="author_id">Autor</label>
        <select id="author_id" name="author_id">
          <?php foreach ($authors as $a): ?>
            <option value="<?= $a['id'] ?>" <?= ((int) ($post['author_id'] ?? 0) === (int) $a['id']) ? 'selected' : '' ?>><?= htmlspecialchars($a['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="field">
      <label for="tags">Tags</label>
      <input type="text" id="tags" name="tags" value="<?= htmlspecialchars($tagsValue ?? '') ?>" placeholder="Ex: eleições 2026, STF, economia">
      <div class="hint">Separe por vírgula. Tags novas são criadas automaticamente.</div>
    </div>

    <div class="field">
      <label for="youtube_id">Vídeo do YouTube (opcional)</label>
      <input type="text" id="youtube_id" name="youtube_id" value="<?= htmlspecialchars($post['youtube_id'] ?? '') ?>" placeholder="Cole o link do vídeo ou só o ID">
      <div class="hint">Aparece na postagem, responsivo, logo abaixo do conteúdo.</div>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Salvar</button>
      <button type="button" id="preview-btn" class="btn btn-secondary">👁 Visualizar</button>
      <a href="<?= BASE_URL ?>/admin/blog" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>

<form id="preview-form" method="POST" action="<?= BASE_URL ?>/admin/blog/preview" target="_blank" style="display:none;">
      <?= \App\Core\Csrf::field() ?>
  <input type="hidden" name="title" id="preview-title">
  <input type="hidden" name="excerpt" id="preview-excerpt">
  <input type="hidden" name="content" id="preview-content">
</form>

<script>
document.getElementById('preview-btn').addEventListener('click', function () {
  document.getElementById('preview-title').value = document.getElementById('title').value;
  document.getElementById('preview-excerpt').value = document.getElementById('excerpt').value;
  document.getElementById('preview-content').value = document.getElementById('content').value;
  document.getElementById('preview-form').submit();
});
</script>

<?php if ($post): ?>
<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Galeria de fotos</h3>
  <div class="hint" style="margin-bottom:14px;">
    Fotos extras do post, além da imagem de destaque — aparecem numa galeria no final do artigo no site.
  </div>

  <?php if (!empty($galleryImages)): ?>
    <div style="display:flex; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
      <?php foreach ($galleryImages as $img): ?>
        <div style="position:relative; width:120px;">
          <img src="<?= htmlspecialchars(bh_image_url($img['image'])) ?>" style="width:120px; height:90px; object-fit:cover; border-radius:6px; border:1px solid var(--a-border);">
          <form method="POST" action="<?= BASE_URL ?>/admin/blog/<?= $post['id'] ?>/galeria/<?= $img['id'] ?>/excluir" data-confirm="Remover esta foto da galeria?" style="margin-top:4px;">
                <?= \App\Core\Csrf::field() ?>
            <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">Remover</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="<?= BASE_URL ?>/admin/blog/<?= $post['id'] ?>/galeria" enctype="multipart/form-data">
        <?= \App\Core\Csrf::field() ?>
    <div class="field" style="max-width:500px;">
      <label for="gallery_images">Adicionar fotos (pode escolher ou arrastar várias de uma vez)</label>
      <div class="dropzone" id="gallery-dropzone">
        <span class="dz-icon">📷</span>
        Arraste várias imagens, cole com Ctrl+V ou clique para escolher
        <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple class="dz-hidden-input">
      </div>
      <div id="gallery-thumbs" style="display:flex; flex-wrap:wrap; gap:10px; margin-top:12px;"></div>
    </div>
    <button type="submit" class="btn btn-secondary" style="margin-top:10px;">Adicionar à galeria</button>
  </form>
</div>

<script>
(function () {
  var input = document.getElementById('gallery_images');
  var dropzone = document.getElementById('gallery-dropzone');
  var thumbsWrap = document.getElementById('gallery-thumbs');
  if (!input || !dropzone) return;

  var currentFiles = [];

  function renderThumbs() {
    thumbsWrap.innerHTML = '';
    currentFiles.forEach(function (file, i) {
      var box = document.createElement('div');
      box.style.cssText = 'position:relative; width:90px;';
      var img = document.createElement('img');
      img.src = URL.createObjectURL(file);
      img.style.cssText = 'width:90px; height:70px; object-fit:cover; border-radius:5px; border:1px solid var(--a-border);';
      var removeBtn = document.createElement('button');
      removeBtn.type = 'button';
      removeBtn.textContent = '✕';
      removeBtn.title = 'Remover da lista';
      removeBtn.style.cssText = 'position:absolute; top:-8px; right:-8px; width:22px; height:22px; border-radius:50%; border:none; background:#B91C1C; color:#fff; cursor:pointer; line-height:1;';
      removeBtn.addEventListener('click', function () {
        currentFiles.splice(i, 1);
        syncInput();
        renderThumbs();
      });
      box.appendChild(img);
      box.appendChild(removeBtn);
      thumbsWrap.appendChild(box);
    });
  }

  function syncInput() {
    var dt = new DataTransfer();
    currentFiles.forEach(function (f) { dt.items.add(f); });
    input.files = dt.files;
  }

  function addFiles(fileList) {
    Array.prototype.forEach.call(fileList, function (f) {
      if (f.type.indexOf('image/') === 0) {
        currentFiles.push(f);
      }
    });
    syncInput();
    renderThumbs();
  }

  dropzone.addEventListener('click', function (e) {
    if (e.target !== input) input.click();
  });

  input.addEventListener('change', function () {
    addFiles(input.files);
  });

  ['dragover', 'dragenter'].forEach(function (evt) {
    dropzone.addEventListener(evt, function (e) { e.preventDefault(); dropzone.classList.add('dragover'); });
  });
  ['dragleave', 'drop'].forEach(function (evt) {
    dropzone.addEventListener(evt, function (e) { e.preventDefault(); dropzone.classList.remove('dragover'); });
  });
  dropzone.addEventListener('drop', function (e) {
    addFiles(e.dataTransfer.files);
  });
})();
</script>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Arquivos em PDF</h3>
  <div class="hint" style="margin-bottom:14px;">
    Anexe catálogos, cardápios, tabelas de preço ou qualquer PDF — aparece como botão de download
    estilizado no site, numa seção "Veja aqui os arquivos".
  </div>

  <?php if (!empty($attachments)): ?>
    <table class="admin-table" style="margin-bottom:18px;">
      <thead><tr><th>Arquivo</th><th>Tamanho</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($attachments as $att): ?>
          <tr>
            <td><?= htmlspecialchars($att['label'] ?: basename($att['file_path'])) ?></td>
            <td><?= round(((int) $att['file_size']) / 1024, 1) ?> KB</td>
            <td>
              <form method="POST" action="<?= BASE_URL ?>/admin/blog/<?= $post['id'] ?>/pdfs/<?= $att['id'] ?>/excluir" data-confirm="Remover este arquivo?">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Remover</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <form method="POST" action="<?= BASE_URL ?>/admin/blog/<?= $post['id'] ?>/pdfs" enctype="multipart/form-data">
        <?= \App\Core\Csrf::field() ?>
    <div class="dropzone" id="pdf-dropzone">
      <span class="dz-icon">📄</span>
      Arraste PDFs aqui ou clique para escolher (pode ser mais de um)
      <input type="file" id="pdf_files" name="pdf_files[]" accept="application/pdf" multiple class="dz-hidden-input">
    </div>
    <div id="pdf-pending-list" style="display:flex; flex-direction:column; gap:8px; margin-top:12px;"></div>
    <button type="submit" class="btn btn-secondary" style="margin-top:10px;">Adicionar arquivos</button>
  </form>
</div>

<script>
(function () {
  var input = document.getElementById('pdf_files');
  var dropzone = document.getElementById('pdf-dropzone');
  var pendingList = document.getElementById('pdf-pending-list');
  if (!input || !dropzone) return;

  var currentFiles = [];

  function renderPending() {
    pendingList.innerHTML = '';
    currentFiles.forEach(function (file, i) {
      var row = document.createElement('div');
      row.style.cssText = 'display:flex; gap:8px; align-items:center; background:#EFF4FB; padding:8px 10px; border-radius:6px;';

      var icon = document.createElement('span');
      icon.textContent = '📄';

      var nameLabel = document.createElement('span');
      nameLabel.textContent = file.name;
      nameLabel.style.cssText = 'font-size:0.82rem; color:var(--a-muted); white-space:nowrap;';

      var labelInput = document.createElement('input');
      labelInput.type = 'text';
      labelInput.name = 'pdf_labels[]';
      labelInput.value = file.name.replace(/\.pdf$/i, '');
      labelInput.placeholder = 'Nome de exibição (opcional)';
      labelInput.style.cssText = 'flex:1; padding:6px 8px; border:1.5px solid var(--a-border); border-radius:5px; font-size:0.85rem;';

      var removeBtn = document.createElement('button');
      removeBtn.type = 'button';
      removeBtn.textContent = '✕';
      removeBtn.style.cssText = 'width:26px; height:26px; border-radius:50%; border:none; background:#B91C1C; color:#fff; cursor:pointer;';
      removeBtn.addEventListener('click', function () {
        currentFiles.splice(i, 1);
        syncInput();
        renderPending();
      });

      row.appendChild(icon);
      row.appendChild(nameLabel);
      row.appendChild(labelInput);
      row.appendChild(removeBtn);
      pendingList.appendChild(row);
    });
  }

  function syncInput() {
    var dt = new DataTransfer();
    currentFiles.forEach(function (f) { dt.items.add(f); });
    input.files = dt.files;
  }

  function addFiles(fileList) {
    Array.prototype.forEach.call(fileList, function (f) {
      if (f.type === 'application/pdf' || /\.pdf$/i.test(f.name)) {
        currentFiles.push(f);
      }
    });
    syncInput();
    renderPending();
  }

  dropzone.addEventListener('click', function (e) {
    if (e.target !== input) input.click();
  });

  input.addEventListener('change', function () {
    addFiles(input.files);
  });

  ['dragover', 'dragenter'].forEach(function (evt) {
    dropzone.addEventListener(evt, function (e) { e.preventDefault(); dropzone.classList.add('dragover'); });
  });
  ['dragleave', 'drop'].forEach(function (evt) {
    dropzone.addEventListener(evt, function (e) { e.preventDefault(); dropzone.classList.remove('dragover'); });
  });
  dropzone.addEventListener('drop', function (e) {
    addFiles(e.dataTransfer.files);
  });
})();
</script>

<?php endif; ?>

<?php if ($post) {
    $versions = \App\Core\History::all('post', (int) $post['id']);
    $restoreUrl = BASE_URL . '/admin/blog/' . (int) $post['id'] . '/versoes';
    require ROOT_PATH . '/app/Views/admin/history.php';
} ?>
