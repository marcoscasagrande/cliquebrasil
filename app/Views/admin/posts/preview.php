<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pré-visualização: <?= htmlspecialchars($title) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<style>
  .preview-banner {
    background: #E8A33D;
    color: #241F1B;
    text-align: center;
    padding: 10px;
    font-family: 'Oswald', sans-serif;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.05em;
  }
</style>
</head>
<body>
<div class="preview-banner">👁 Pré-visualização — isto ainda não foi salvo nem publicado</div>

<section class="page-hero">
  <div class="container">
    <h1><?= htmlspecialchars($title) ?></h1>
    <?php if ($excerpt): ?><p><?= htmlspecialchars($excerpt) ?></p><?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="prose"><?= $content ?></div>
    <p style="margin-top:3rem;"><button onclick="window.close()" class="btn btn-ghost" style="border:none; cursor:pointer;">Fechar pré-visualização</button></p>
  </div>
</section>
</body>
</html>
