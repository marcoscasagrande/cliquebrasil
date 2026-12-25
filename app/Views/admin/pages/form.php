<?php $pageTitle = $page ? 'Editar página' : 'Nova página'; ?>

<div class="panel">
  <form method="POST"
        action="<?= $page ? BASE_URL . '/admin/paginas/' . $page['id'] . '/editar' : BASE_URL . '/admin/paginas/nova' ?>"
        enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>

    <div class="field">
      <label for="title">Título</label>
      <input type="text" id="title" name="title" value="<?= htmlspecialchars($page['title'] ?? '') ?>" required>
    </div>

    <div class="field">
      <label for="subtitle">Subtítulo</label>
      <input type="text" id="subtitle" name="subtitle" value="<?= htmlspecialchars($page['subtitle'] ?? '') ?>">
    </div>

    <div class="field">
      <label for="hero_image">Imagem principal</label>
      <?php if (!empty($page['hero_image'])): ?>
        <img class="preview" id="current-preview" src="<?= htmlspecialchars(bh_image_url($page['hero_image'])) ?>" alt="">
      <?php endif; ?>
      <input type="file" id="hero_image" name="hero_image" accept="image/*" data-preview="#current-preview">
    </div>

    <div class="field">
      <label for="image_alt">Texto alternativo da imagem</label>
      <input type="text" id="image_alt" name="image_alt" value="<?= htmlspecialchars($page['image_alt'] ?? '') ?>" placeholder="Descreva a imagem em poucas palavras">
    </div>

    <div class="field">
      <label for="content">Conteúdo</label>
      <textarea id="content" name="content" data-rich-editor><?= htmlspecialchars(\App\Core\Blocks::decode($page['content'] ?? '') ? '' : ($page['content'] ?? '')) ?></textarea>
    </div>

    <?php $blocks = \App\Core\Blocks::decode($page['content'] ?? ''); ?>
    <div class="field" id="blocos">
      <label>Montar com blocos prontos</label>
      <div class="hint">Arraste um bloco para a área abaixo (ou clique nele) e arraste pelo título para mudar a ordem. Se houver algum bloco, a página mostra os blocos no lugar do texto do editor acima.</div>
      <div class="blocos-barra"></div>
      <div class="blocos-lista"></div>
      <input type="hidden" name="blocks_json" id="blocks_json" value="<?= htmlspecialchars(json_encode($blocks)) ?>">
    </div>

    <hr style="border:none; border-top:1px solid var(--a-border); margin:6px 0;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0; font-size:1rem;">SEO — como aparece no Google</h3>

    <div class="field">
      <label for="meta_title">Título para buscadores</label>
      <input type="text" id="meta_title" name="meta_title" value="<?= htmlspecialchars($page['meta_title'] ?? '') ?>" placeholder="<?= htmlspecialchars($page['title'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="meta_description">Descrição para buscadores</label>
      <textarea id="meta_description" name="meta_description" rows="2" placeholder="Resumo curto (até 160 caracteres)"><?= htmlspecialchars($page['meta_description'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="draft" <?= (($page['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Rascunho</option>
          <option value="published" <?= (($page['status'] ?? '') === 'published') ? 'selected' : '' ?>>Publicada</option>
        </select>
      </div>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Salvar</button>
      <a href="<?= BASE_URL ?>/admin/paginas" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>

<?php if ($page): ?>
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
              <form method="POST" action="<?= BASE_URL ?>/admin/paginas/<?= $page['id'] ?>/pdfs/<?= $att['id'] ?>/excluir" data-confirm="Remover este arquivo?">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Remover</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <form method="POST" action="<?= BASE_URL ?>/admin/paginas/<?= $page['id'] ?>/pdfs" enctype="multipart/form-data">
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

<?php if ($page) {
    $versions = \App\Core\History::all('page', (int) $page['id']);
    $restoreUrl = BASE_URL . '/admin/paginas/' . (int) $page['id'] . '/versoes';
    require ROOT_PATH . '/app/Views/admin/history.php';
} ?>
