<?php $pageTitle = 'Modelos de site'; ?>
<p>Escolha o nicho do cliente. O conteúdo cadastrado não é apagado ao trocar.</p>
<div class="temas">
  <?php foreach ($temas as $slug => $t): $c = $t['cores']; ?>
    <form method="POST" action="<?= BASE_URL ?>/admin/modelos/ativar" class="panel tema <?= $slug === $atual ? 'tema-ativo' : '' ?>">
      <?= \App\Core\Csrf::field() ?>
      <input type="hidden" name="theme" value="<?= htmlspecialchars($slug) ?>">
      <div class="tema-amostra" style="background:<?= $c['color_dark'] ?>">
        <span style="background:<?= $c['color_primary'] ?>"></span>
        <span style="background:<?= $c['color_secondary'] ?>"></span>
        <span style="background:<?= $c['color_light'] ?>"></span>
      </div>
      <h3><?= htmlspecialchars($t['nome']) ?></h3>
      <p><?= htmlspecialchars($t['descricao']) ?></p>
      <label><input type="checkbox" name="aplicar_estilo" value="1" checked> Usar as cores e fontes do modelo (substitui as atuais)</label>
      <button type="submit" class="btn btn-primary"><?= $slug === $atual ? 'Reaplicar' : 'Ativar' ?></button>
    </form>
  <?php endforeach; ?>
</div>

<form method="POST" action="<?= BASE_URL ?>/admin/modelos/instalar" enctype="multipart/form-data" class="panel form-grid">
  <?= \App\Core\Csrf::field() ?>
  <h3>Instalar modelo</h3>
  <div class="field">
    <label for="modelo">Arquivo do modelo (.json)</label>
    <div class="dropzone" data-solta>
      Arraste o arquivo aqui ou clique para escolher
      <input type="file" id="modelo" name="modelo" accept=".json" required class="dz-hidden-input">
      <div class="dz-filename"></div>
    </div>
  </div>
  <div><button type="submit" class="btn btn-primary">Instalar</button></div>
</form>
