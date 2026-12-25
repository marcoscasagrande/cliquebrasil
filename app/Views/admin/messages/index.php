<?php $pageTitle = 'Mensagens de Contato'; ?>

<div class="panel">
  <?php if (empty($messages)): ?>
    <div class="empty-state">Nenhuma mensagem recebida ainda.</div>
  <?php else: ?>
    <?php foreach ($messages as $m): ?>
      <div style="border-bottom:1px solid var(--a-border); padding:18px 0;">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">
          <div>
            <strong><?= htmlspecialchars($m['name']) ?></strong>
            <?php if (!$m['is_read']): ?><span class="badge badge-unread">novo</span><?php endif; ?>
            <?php if (($m['source'] ?? 'contato') === 'franquia'): ?><span class="badge badge-draft">franquia</span><?php endif; ?>
            <?php if (!empty($m['replied_at'])): ?><span class="badge badge-published">respondida</span><?php endif; ?>
            <div style="color:var(--a-muted); font-size:0.85rem;">
              <?= htmlspecialchars($m['email']) ?><?php if (!empty($m['phone'])): ?> · <?= htmlspecialchars($m['phone']) ?><?php endif; ?>
              · <?= date('d/m/Y H:i', strtotime($m['created_at'])) ?>
            </div>
          </div>
          <div style="display:flex; gap:8px; align-items:flex-start;">
            <?php if (!$m['is_read']): ?>
              <form method="POST" action="<?= BASE_URL ?>/admin/mensagens/<?= $m['id'] ?>/lida">
        <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-secondary btn-sm">Marcar lida</button>
              </form>
            <?php endif; ?>
            <form method="POST" action="<?= BASE_URL ?>/admin/mensagens/<?= $m['id'] ?>/excluir" data-confirm="Excluir esta mensagem?">
        <?= \App\Core\Csrf::field() ?>
              <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
            </form>
          </div>
        </div>

        <p style="margin:10px 0; white-space:pre-line;"><?= htmlspecialchars($m['message']) ?></p>

        <?php if (!empty($m['reply_text'])): ?>
          <div style="background:#EFF4FB; border-radius:6px; padding:12px 14px; margin-bottom:10px;">
            <strong style="font-size:0.8rem; color:var(--a-muted); text-transform:uppercase;">Sua resposta em <?= date('d/m/Y H:i', strtotime($m['replied_at'])) ?>:</strong>
            <p style="margin:6px 0 0; white-space:pre-line;"><?= htmlspecialchars($m['reply_text']) ?></p>
          </div>
        <?php else: ?>
          <details>
            <summary style="cursor:pointer; color:var(--a-ember); font-size:0.9rem; font-weight:600;">Responder por e-mail</summary>
            <form method="POST" action="<?= BASE_URL ?>/admin/mensagens/<?= $m['id'] ?>/responder" style="margin-top:10px;">
        <?= \App\Core\Csrf::field() ?>
              <textarea name="reply_text" rows="3" placeholder="Digite sua resposta..." style="width:100%; padding:10px 12px; border:1.5px solid var(--a-border); border-radius:5px; font-family:inherit; font-size:0.95rem;" required></textarea>
              <button type="submit" class="btn btn-primary btn-sm" style="margin-top:8px;">Enviar resposta</button>
            </form>
          </details>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
