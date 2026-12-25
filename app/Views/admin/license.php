<?php $pageTitle = 'Licença'; ?>
<div class="panel">
  <?php if (!$enabled): ?>
    <p>A trava de licença está desligada. Ela liga quando o vendedor gera as chaves (<code>tools/licenca.php</code>).</p>
  <?php else: ?>
    <div class="flash flash-<?= $status['ok'] ? 'success' : 'error' ?>"><?= htmlspecialchars($status['message']) ?></div>
    <p>Domínio deste site: <strong><?= htmlspecialchars($host) ?></strong>
      <?php if (!empty($status['expires'])): ?> · válida até <?= date('d/m/Y', strtotime($status['expires'])) ?><?php endif; ?></p>
    <form method="POST" action="<?= BASE_URL ?>/admin/licenca" class="form-grid">
      <?= \App\Core\Csrf::field() ?>
      <div class="field">
        <label for="license_key">Chave de licença</label>
        <textarea id="license_key" name="license_key" rows="5" required></textarea>
      </div>
      <div><button type="submit" class="btn btn-primary">Ativar</button></div>
    </form>
  <?php endif; ?>
</div>
