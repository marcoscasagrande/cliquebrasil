<?php $pageTitle = 'Diagnóstico do Site'; ?>

<div class="panel">
  <form method="POST" action="<?= BASE_URL ?>/admin/diagnostico/rodar" style="margin-bottom:4px;">
        <?= \App\Core\Csrf::field() ?>
    <button type="submit" class="btn btn-primary">Rodar diagnóstico agora</button>
  </form>
  <div class="hint" style="margin-top:8px;">
    Pra acompanhar a saúde do site ao longo do tempo (não só o retrato de agora), agende um Cron
    Job no cPanel pra rodar de tempos em tempos, chamando:
    <code style="display:block; margin-top:6px; word-break:break-all;"><?= htmlspecialchars($cronUrl) ?></code>
  </div>
</div>

<?php if (!$latest): ?>
  <div class="panel"><div class="empty-state">Nenhum diagnóstico rodado ainda. Clique em "Rodar diagnóstico agora" acima.</div></div>
<?php else: ?>

  <?php
    $temAlerta = !empty($latest['alertas']);
  ?>
  <?php if ($temAlerta): ?>
    <div class="panel" style="background:#FFF3F0; border:1px solid #E8B8A8;">
      <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0; color:#B91C1C;">⚠ Alertas</h3>
      <p style="margin:0;"><?= htmlspecialchars($latest['alertas']) ?></p>
    </div>
  <?php endif; ?>

  <div class="panel">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">
      Última checagem — <?= htmlspecialchars(date('d/m/Y H:i', strtotime($latest['executado_em']))) ?>
    </h3>
    <div class="diag-grid">
      <div class="diag-card">
        <span class="diag-label">Tempo até 1º byte (TTFB)</span>
        <span class="diag-value <?= ($latest['ttfb_ms'] ?? 0) > 2000 ? 'diag-bad' : 'diag-ok' ?>"><?= $latest['ttfb_ms'] !== null ? (int) $latest['ttfb_ms'] . ' ms' : '—' ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">Tempo total da home</span>
        <span class="diag-value <?= ($latest['tempo_total_ms'] ?? 0) > 4000 ? 'diag-bad' : 'diag-ok' ?>"><?= $latest['tempo_total_ms'] !== null ? (int) $latest['tempo_total_ms'] . ' ms' : '—' ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">Conexão com o banco</span>
        <span class="diag-value diag-ok"><?= $latest['db_conexao_ms'] !== null ? $latest['db_conexao_ms'] . ' ms' : '—' ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">Total de matérias</span>
        <span class="diag-value diag-ok"><?= $latest['total_posts'] !== null ? number_format((int) $latest['total_posts'], 0, ',', '.') : '—' ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">Tamanho da tabela de posts</span>
        <span class="diag-value diag-ok"><?= $latest['tamanho_tabela_mb'] !== null ? $latest['tamanho_tabela_mb'] . ' MB' : '—' ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">Conexões ativas no banco</span>
        <span class="diag-value diag-ok"><?= $latest['conexoes_ativas'] ?? '—' ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">Carga do servidor (1 min)</span>
        <span class="diag-value diag-ok"><?= $latest['load_avg_1min'] ?? '—' ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">Disco livre</span>
        <span class="diag-value <?= ($latest['disco_livre_percent'] ?? 100) < 10 ? 'diag-bad' : 'diag-ok' ?>"><?= $latest['disco_livre_percent'] !== null ? $latest['disco_livre_percent'] . '%' : '—' ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">Versão do PHP</span>
        <span class="diag-value diag-ok"><?= htmlspecialchars($latest['php_version'] ?? '—') ?></span>
      </div>
      <div class="diag-card">
        <span class="diag-label">OPcache</span>
        <span class="diag-value diag-ok"><?= !empty($latest['opcache_ativo']) ? 'Ativo' : 'Inativo' ?></span>
      </div>
    </div>
  </div>

  <?php if (count($history) >= 2): ?>
  <div class="panel">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Tendência (últimas <?= count($history) ?> checagens)</h3>
    <canvas id="diag-chart" height="90"></canvas>
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.4/chart.umd.min.js"></script>
  <script>
  (function () {
    var labels = <?= json_encode(array_map(fn($h) => date('d/m H:i', strtotime($h['executado_em'])), $history)) ?>;
    var ttfb = <?= json_encode(array_map(fn($h) => $h['ttfb_ms'], $history)) ?>;
    var total = <?= json_encode(array_map(fn($h) => $h['tempo_total_ms'], $history)) ?>;

    var ctx = document.getElementById('diag-chart');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [
          { label: 'TTFB (ms)', data: ttfb, borderColor: '#0EA5E9', backgroundColor: 'transparent', tension: 0.25 },
          { label: 'Tempo total (ms)', data: total, borderColor: '#1D4ED8', backgroundColor: 'transparent', tension: 0.25 }
        ]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true } },
        plugins: { legend: { position: 'bottom' } }
      }
    });
  })();
  </script>
  <?php endif; ?>

<?php endif; ?>

<style>
.diag-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px; }
.diag-card { background: var(--a-panel-alt, #F7F4EE); border-radius: 8px; padding: 16px; display: flex; flex-direction: column; gap: 6px; }
.diag-label { font-size: 0.78rem; color: var(--a-muted); }
.diag-value { font-size: 1.5rem; font-weight: 700; font-family: 'Oswald', sans-serif; }
.diag-value.diag-ok { color: #1A6B3A; }
.diag-value.diag-bad { color: #B3261E; }
</style>
