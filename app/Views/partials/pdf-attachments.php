<?php if (!empty($attachments)): ?>
<div class="pdf-attachments">
  <div class="pdf-attachments-divider"><span>Veja aqui os arquivos</span></div>
  <div class="pdf-attachments-row">
    <?php foreach ($attachments as $att): ?>
      <a href="<?= BASE_URL . '/' . htmlspecialchars($att['file_path']) ?>" class="pdf-download-btn" target="_blank" rel="noopener" download>
        <span class="pdf-icon">
          <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M6 2c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6H6zm7 7V3.5L18.5 9H13zM8.5 12.5c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5H8v2H6.5v-6h2c.28 0 .55.03.5 0zM8 14.5h.5c.28 0 .5-.22.5-.5s-.22-.5-.5-.5H8v1zm4.5-2h2c.83 0 1.5.67 1.5 1.5v1.5c0 .83-.67 1.5-1.5 1.5h-2v-4.5zm1.5 3.5h.5c.28 0 .5-.22.5-.5v-1c0-.28-.22-.5-.5-.5H14v2zm4-3.5h2.5v1H18.5v.75h1.5v1h-1.5v1.75H17v-4.5h1z"/></svg>
        </span>
        <span class="pdf-download-text">
          <strong><?= htmlspecialchars($att['label'] ?: pathinfo($att['file_path'], PATHINFO_FILENAME)) ?></strong>
          <small>Baixe aqui arquivo em PDF</small>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>
