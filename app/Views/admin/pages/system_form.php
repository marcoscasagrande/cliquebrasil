<?php $pageTitle = 'Editar: ' . ucfirst($page['slug']); ?>

<div class="panel">
  <form method="POST" action="<?= BASE_URL ?>/admin/paginas/sistema/<?= $page['id'] ?>" enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>
    <div class="field">
      <label for="title">Título</label>
      <input type="text" id="title" name="title" value="<?= htmlspecialchars($page['title']) ?>" required>
    </div>

    <div class="field">
      <label for="subtitle">Subtítulo / frase de destaque</label>
      <input type="text" id="subtitle" name="subtitle" value="<?= htmlspecialchars($page['subtitle'] ?? '') ?>">
    </div>

    <div class="field">
      <label for="hero_image">Imagem principal</label>
      <?php if (!empty($page['hero_image'])): ?>
        <img class="preview" id="current-preview" src="<?= htmlspecialchars(bh_image_url($page['hero_image'])) ?>" alt="">
      <?php endif; ?>
      <input type="file" id="hero_image" name="hero_image" accept="image/*" data-preview="#current-preview">
      <div class="hint">Formatos: JPG, PNG ou WEBP. Deixe em branco para manter a imagem atual.</div>
    </div>

    <div class="field">
      <label for="image_alt">Texto alternativo da imagem (SEO/acessibilidade)</label>
      <input type="text" id="image_alt" name="image_alt" value="<?= htmlspecialchars($page['image_alt'] ?? '') ?>" placeholder="Ex: Presidente durante coletiva de imprensa em Brasília">
      <div class="hint">Descreve a imagem para o Google e para leitores de tela. Se deixar em branco, usa o título da página.</div>
    </div>

    <?php if ($page['slug'] === 'contato'): ?>
      <div class="hint" style="background:#F1E7D6; padding:12px 14px; border-radius:6px;">
        O formulário de contato desta página é fixo. Para editar o endereço e o e-mail que recebe as mensagens,
        vá em <a href="<?= BASE_URL ?>/admin/configuracoes">Configurações</a>.
      </div>
    <?php else: ?>
      <div class="field">
        <label for="content">Texto da página</label>
        <textarea id="content" name="content" data-rich-editor placeholder="Conte a história da casa..."><?= htmlspecialchars($page['content'] ?? '') ?></textarea>
      </div>
    <?php endif; ?>

    <hr style="border:none; border-top:1px solid var(--a-border); margin:6px 0;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0; font-size:1rem;">SEO — como aparece no Google</h3>

    <div class="field">
      <label for="meta_title">Título para buscadores</label>
      <input type="text" id="meta_title" name="meta_title" value="<?= htmlspecialchars($page['meta_title'] ?? '') ?>" placeholder="<?= htmlspecialchars($page['title']) ?>">
      <div class="hint">Se deixar em branco, usa o título da página.</div>
    </div>
    <div class="field">
      <label for="meta_description">Descrição para buscadores</label>
      <textarea id="meta_description" name="meta_description" rows="2" placeholder="Resumo curto que aparece embaixo do título no Google (até 160 caracteres)"><?= htmlspecialchars($page['meta_description'] ?? '') ?></textarea>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Salvar alterações</button>
      <a href="<?= BASE_URL ?>/admin/paginas" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>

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
      row.style.cssText = 'display:flex; gap:8px; align-items:center; background:#F4F1EA; padding:8px 10px; border-radius:6px;';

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
      removeBtn.style.cssText = 'width:26px; height:26px; border-radius:50%; border:none; background:#8C2E10; color:#fff; cursor:pointer;';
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

