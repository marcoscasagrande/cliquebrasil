<?php $pageTitle = 'Fornecedores'; ?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Parceiros</span>
    <h1>Nossos Fornecedores</h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (empty($suppliers)): ?>
      <p>Nenhum fornecedor cadastrado no momento.</p>
    <?php else: ?>
      <div class="supplier-grid">
        <?php foreach ($suppliers as $s): ?>
          <button type="button" class="supplier-card" data-supplier-id="<?= $s['id'] ?>">
            <?php if (!empty($s['logo'])): ?>
              <img src="<?= htmlspecialchars(bh_image_url($s['logo'])) ?>" alt="<?= htmlspecialchars($s['name']) ?>">
            <?php else: ?>
              <span class="supplier-name-fallback"><?= htmlspecialchars($s['name']) ?></span>
            <?php endif; ?>
          </button>
        <?php endforeach; ?>
      </div>

      <?php foreach ($suppliers as $s): ?>
        <div class="supplier-modal-backdrop" id="supplier-modal-<?= $s['id'] ?>">
          <div class="supplier-modal-box">
            <button type="button" class="lightbox-close supplier-modal-close" aria-label="Fechar" style="position:absolute; top:10px; right:14px; color:var(--ink);">&times;</button>
            <?php if (!empty($s['logo'])): ?>
              <img src="<?= htmlspecialchars(bh_image_url($s['logo'])) ?>" alt="<?= htmlspecialchars($s['name']) ?>" style="max-height:80px; margin-bottom:1rem;">
            <?php endif; ?>
            <h3><?= htmlspecialchars($s['name']) ?></h3>
            <?php if (!empty($s['description'])): ?>
              <p><?= nl2br(htmlspecialchars($s['description'])) ?></p>
            <?php endif; ?>
            <?php if (!empty($s['website_url'])): ?>
              <p><a href="<?= htmlspecialchars($s['website_url']) ?>" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">Visitar site →</a></p>
            <?php endif; ?>
            <?php if (!empty($s['pdfs'])): ?>
              <div class="pdf-attachments-row" style="margin-top:1.2rem;">
                <?php foreach ($s['pdfs'] as $pdf): ?>
                  <a href="<?= BASE_URL . '/' . htmlspecialchars($pdf['file_path']) ?>" class="pdf-download-btn" target="_blank" rel="noopener" download>
                    <span class="pdf-icon">
                      <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M6 2c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6H6zm7 7V3.5L18.5 9H13z"/></svg>
                    </span>
                    <span class="pdf-download-text">
                      <strong><?= htmlspecialchars($pdf['label'] ?: pathinfo($pdf['file_path'], PATHINFO_FILENAME)) ?></strong>
                      <small>Baixe aqui arquivo em PDF</small>
                    </span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
