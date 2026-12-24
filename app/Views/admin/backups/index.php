<?php $pageTitle = 'Backups do Banco de Dados'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Gerar backup agora</h3>
  <p style="color:var(--a-muted); font-size:0.9rem;">
    Cria uma cópia completa do banco de dados (todas as páginas, posts, mensagens, configurações...)
    em um arquivo <code>.sql</code> que você pode baixar. Mantemos apenas os últimos 14 dias de backups
    salvos aqui, pra não ocupar espaço demais na hospedagem.
  </p>
  <form method="POST" action="<?= BASE_URL ?>/admin/backups/novo">
        <?= \App\Core\Csrf::field() ?>
    <button type="submit" class="btn btn-primary">Gerar backup agora</button>
  </form>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Backups salvos</h3>

  <?php if (empty($backups)): ?>
    <div class="empty-state">
      Nenhum backup gerado ainda. Clique em "Gerar backup agora" acima, ou configure um Cron Job no
      cPanel para gerar automaticamente todo dia (veja o README do projeto).
    </div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Arquivo</th><th>Tamanho</th><th>Data</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($backups as $b): ?>
          <tr>
            <td><?= htmlspecialchars($b['name']) ?></td>
            <td><?= htmlspecialchars($b['size']) ?></td>
            <td><?= htmlspecialchars($b['date']) ?></td>
            <td><a href="<?= BASE_URL ?>/admin/backups/baixar/<?= urlencode($b['name']) ?>" class="btn btn-secondary btn-sm">Baixar</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
