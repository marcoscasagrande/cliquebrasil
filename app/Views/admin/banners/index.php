<?php $pageTitle = 'Banners da Home'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Adicionar banner</h3>
  <div class="hint" style="margin-bottom:14px;">
    Escolha onde esse banner aparece: "Topo rotativo" substitui o hero da home por um
    carrossel; as outras zonas são espaços fixos de anúncio (patrocínio, promoção, etc.)
    que aparecem em pontos fixos do site.
  </div>
  <form method="POST" action="<?= BASE_URL ?>/admin/banners" enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>
    <div class="field">
      <label for="image">Imagem do banner</label>
      <input type="file" id="image" name="image" accept="image/*" required>
      <div class="hint" id="image-size-hint">Recomendado: imagem larga, tipo 1600x600px.</div>
    </div>
    <div class="field">
      <label for="zone">Onde esse banner aparece</label>
      <select id="zone" name="zone">
        <?php foreach (\App\Models\Banner::ZONES as $zoneKey => $zoneLabel): ?>
          <option value="<?= htmlspecialchars($zoneKey) ?>"><?= htmlspecialchars($zoneLabel) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <script>
    (function () {
      var sizeHints = {
        hero: 'Recomendado: imagem larga, tipo 1600x600px.',
        header_top: 'Tamanho recomendado: 1110x180px (a mesma proporção do espaço no cabeçalho).',
        in_content: 'Tamanho recomendado: 970x180px.',
        sidebar: 'Tamanho recomendado: 330x305px.'
      };
      var zoneSelect = document.getElementById('zone');
      var hintEl = document.getElementById('image-size-hint');
      if (zoneSelect && hintEl) {
        zoneSelect.addEventListener('change', function () {
          hintEl.textContent = sizeHints[zoneSelect.value] || sizeHints.hero;
        });
      }
    })();
    </script>
    <div class="form-row">
      <div class="field">
        <label for="title">Título (texto sobre o banner, opcional)</label>
        <input type="text" id="title" name="title" placeholder="Ex: Promoção de Verão">
      </div>
      <div class="field">
        <label for="subtitle">Subtítulo (opcional)</label>
        <input type="text" id="subtitle" name="subtitle" placeholder="Ex: Até 30% off em toda a linha">
      </div>
    </div>
    <div class="form-row">
      <div class="field">
        <label for="link_url">Link ao clicar (opcional)</label>
        <input type="text" id="link_url" name="link_url" placeholder="https://... ou /pagina/promocao">
      </div>
      <div class="field">
        <label for="sort_order">Ordem de exibição</label>
        <input type="number" id="sort_order" name="sort_order" value="0">
      </div>
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Adicionar banner</button>
    </div>
  </form>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Banners atuais</h3>
  <?php if (empty($banners)): ?>
    <div class="empty-state">Nenhum banner cadastrado ainda.</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Imagem</th><th>Título</th><th>Zona</th><th>Status</th><th>Ordem</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($banners as $b): ?>
          <tr>
            <td><img src="<?= htmlspecialchars(bh_image_url($b['image'])) ?>" style="width:90px; height:40px; object-fit:cover; border-radius:4px;"></td>
            <td><?= htmlspecialchars($b['title'] ?? '') ?: '<span style="color:var(--a-muted);">(sem título)</span>' ?></td>
            <td><?= htmlspecialchars(\App\Models\Banner::ZONES[$b['zone']] ?? $b['zone']) ?></td>
            <td><span class="badge badge-<?= $b['is_active'] ? 'published' : 'draft' ?>"><?= $b['is_active'] ? 'Ativo' : 'Inativo' ?></span></td>
            <td><?= (int) $b['sort_order'] ?></td>
            <td style="display:flex; gap:6px;">
              <form method="POST" action="<?= BASE_URL ?>/admin/banners/<?= $b['id'] ?>/status">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-secondary btn-sm"><?= $b['is_active'] ? 'Desativar' : 'Ativar' ?></button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/banners/<?= $b['id'] ?>/excluir" data-confirm="Excluir este banner?">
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
