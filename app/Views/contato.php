<?php $pageTitle = $page['title'] ?? 'Contato'; ?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Fale com a gente</span>
    <h1><?= htmlspecialchars($page['title'] ?? 'Contato') ?></h1>
    <?php if (!empty($page['subtitle'])): ?><p><?= htmlspecialchars($page['subtitle']) ?></p><?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-layout">
      <div class="contact-form">
        <?php if (!empty($success)): ?>
          <div class="alert alert-success">Mensagem enviada com sucesso! Vamos te responder em breve.</div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
          <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/contato">
          <?= \App\Core\SpamGuard::fields() ?>
          <div class="field">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label for="phone">Telefone (opcional)</label>
            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="message">Mensagem</label>
            <textarea id="message" name="message" rows="6" required><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-ghost">Enviar mensagem</button>
        </form>
      </div>

      <div class="contact-info">
        <?php if (!empty($settings['address'])): ?>
          <div class="info-block">
            <span class="eyebrow">Endereço</span>
            <p><?= htmlspecialchars($settings['address']) ?></p>
          </div>
        <?php endif; ?>
        <?php if (!empty($settings['phone'])): ?>
          <div class="info-block">
            <span class="eyebrow">Telefone</span>
            <p><?= htmlspecialchars($settings['phone']) ?></p>
          </div>
        <?php endif; ?>
        <?php if (!empty($settings['whatsapp'])): ?>
          <div class="info-block">
            <span class="eyebrow">WhatsApp</span>
            <p><?= htmlspecialchars($settings['whatsapp']) ?></p>
          </div>
        <?php endif; ?>

        <?php if (!empty($settings['address'])): ?>
          <div class="info-block">
            <iframe
              src="https://www.google.com/maps?q=<?= urlencode($settings['address']) ?>&output=embed"
              width="100%" height="260" style="border:0; border-radius:8px;"
              allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
              title="Localização no mapa"></iframe>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <?php require ROOT_PATH . '/app/Views/partials/pdf-attachments.php'; ?>
  </div>
</section>
