<?php $pageTitle = 'Equipe'; ?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Quem faz acontecer</span>
    <h1>Nossa Equipe</h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (empty($members)): ?>
      <p>Nenhum membro da equipe cadastrado no momento.</p>
    <?php else: ?>
      <div class="team-grid">
        <?php foreach ($members as $m): ?>
          <button type="button" class="team-card supplier-card" data-supplier-id="<?= $m['id'] ?>">
            <?php if (!empty($m['photo'])): ?>
              <img src="<?= htmlspecialchars(bh_image_url($m['photo'])) ?>" alt="<?= htmlspecialchars($m['name']) ?>">
            <?php else: ?>
              <span class="team-photo-fallback"><?= strtoupper(bh_first_letter($m['name'])) ?></span>
            <?php endif; ?>
            <strong><?= htmlspecialchars($m['name']) ?></strong>
            <?php if (!empty($m['role'])): ?><span><?= htmlspecialchars($m['role']) ?></span><?php endif; ?>
          </button>
        <?php endforeach; ?>
      </div>

      <?php foreach ($members as $m): ?>
        <div class="supplier-modal-backdrop" id="supplier-modal-<?= $m['id'] ?>">
          <div class="supplier-modal-box">
            <button type="button" class="lightbox-close supplier-modal-close" aria-label="Fechar" style="position:absolute; top:10px; right:14px; color:var(--ink);">&times;</button>
            <?php if (!empty($m['photo'])): ?>
              <img src="<?= htmlspecialchars(bh_image_url($m['photo'])) ?>" alt="<?= htmlspecialchars($m['name']) ?>" style="width:90px; height:90px; border-radius:50%; object-fit:cover; margin-bottom:1rem;">
            <?php endif; ?>
            <h3><?= htmlspecialchars($m['name']) ?></h3>
            <?php if (!empty($m['role'])): ?><p class="eyebrow" style="justify-content:center; display:flex;"><?= htmlspecialchars($m['role']) ?></p><?php endif; ?>
            <?php if (!empty($m['bio'])): ?><p><?= nl2br(htmlspecialchars($m['bio'])) ?></p><?php endif; ?>
            <?php if (!empty($m['link_url'])): ?>
              <p><a href="<?= htmlspecialchars($m['link_url']) ?>" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">Ver perfil →</a></p>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
