<?php
$pageTitle = $page['title'] ?? '';
$pageMetaTitle = $page['meta_title'] ?? null;
$pageMetaDescription = $page['meta_description'] ?? null;
$pageOgImage = $page['hero_image'] ?? null;
?>

<section class="page-hero">
  <div class="container">
    <h1><?= htmlspecialchars($page['title'] ?? '') ?></h1>
    <?php if (!empty($page['subtitle'])): ?><p><?= htmlspecialchars($page['subtitle']) ?></p><?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!empty($page['hero_image'])): ?>
      <img src="<?= htmlspecialchars(bh_image_url($page['hero_image'])) ?>" alt="<?= htmlspecialchars($page['image_alt'] ?? $page['title'] ?? '') ?>" style="border-radius:8px; margin-bottom:2.5rem; max-height:420px; object-fit:cover; width:100%;">
    <?php endif; ?>
    <div class="prose"><?= \App\Core\Blocks::render($page['content'] ?? '') ?></div>

    <?php require ROOT_PATH . '/app/Views/partials/pdf-attachments.php'; ?>

    <?php if ($page['slug'] === 'franquia'): ?>
      <div class="franchise-stats">
        <div class="franchise-stat"><div class="num">20.000+</div><div class="label">Hambúrgueres vendidos no último mês</div></div>
        <div class="franchise-stat"><div class="num">258</div><div class="label">Avaliações 5 estrelas no Google</div></div>
        <div class="franchise-stat"><div class="num">R$1M</div><div class="label">Receita em 2025</div></div>
        <div class="franchise-stat"><div class="num">99%</div><div class="label">Satisfação dos nossos clientes</div></div>
      </div>

      <div class="panel-form" style="max-width:520px; margin-top:2.5rem;">
        <h2>Fale com o chef</h2>
        <?php if (($_GET['enviado'] ?? '') === '1'): ?>
          <div class="alert alert-success">Recebemos seu interesse! Em breve entramos em contato.</div>
        <?php elseif (($_GET['enviado'] ?? '') === '0'): ?>
          <div class="alert alert-error">Preencha nome e e-mail válido para enviar.</div>
        <?php endif; ?>
        <form method="POST" action="<?= BASE_URL ?>/franquia/contato">
          <?= \App\Core\SpamGuard::fields() ?>
          <div class="field"><label for="fname">Nome</label><input type="text" id="fname" name="name" required></div>
          <div class="field"><label for="femail">E-mail</label><input type="email" id="femail" name="email" required></div>
          <div class="field"><label for="fphone">Telefone</label><input type="text" id="fphone" name="phone"></div>
          <div class="field"><label for="fmessage">Mensagem</label><textarea id="fmessage" name="message" rows="4"></textarea></div>
          <button type="submit" class="btn btn-ghost">Enviar</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>
