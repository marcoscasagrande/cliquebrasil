<?php $pageTitle = 'Visitas do Site'; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="num" id="live-counter"><?= (int) $liveVisitors ?></div>
    <div class="label">🟢 Ao vivo agora</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= (int) $viewsToday ?></div>
    <div class="label">Visualizações hoje</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= (int) $visitorsToday ?></div>
    <div class="label">Visitantes únicos hoje</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= (int) $viewsWeek ?></div>
    <div class="label">Visualizações nos últimos 7 dias</div>
  </div>
</div>

<div class="panel">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">Visualizações de página</h3>
    <div class="analytics-range-buttons">
      <button type="button" data-range="day">Dia</button>
      <button type="button" data-range="week" class="active">Semana</button>
      <button type="button" data-range="month">Mês</button>
      <button type="button" data-range="year">Ano</button>
    </div>
  </div>
  <canvas id="views-chart" height="90"></canvas>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Páginas mais visitadas (últimos 7 dias)</h3>
  <?php if (empty($topPaths)): ?>
    <div class="empty-state">Ainda não há dados suficientes de visitas.</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Página</th><th>Visualizações</th></tr></thead>
      <tbody>
        <?php foreach ($topPaths as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['path']) ?></td>
            <td><?= (int) $p['total'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var ctx = document.getElementById('views-chart').getContext('2d');
  var chart = new Chart(ctx, {
    type: 'line',
    data: { labels: [], datasets: [{
      label: 'Visualizações',
      data: [],
      borderColor: '#2563EB',
      backgroundColor: 'rgba(156,74,30,0.12)',
      tension: 0.3,
      fill: true,
      pointRadius: 3,
    }] },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
    },
  });

  function loadRange(range) {
    fetch('<?= BASE_URL ?>/admin/analytics/dados?range=' + encodeURIComponent(range))
      .then(function (r) { return r.json(); })
      .then(function (json) {
        chart.data.labels = json.labels;
        chart.data.datasets[0].data = json.data;
        chart.update();
      });
  }

  document.querySelectorAll('.analytics-range-buttons button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.analytics-range-buttons button').forEach(function (b) {
        b.classList.remove('active');
      });
      btn.classList.add('active');
      loadRange(btn.getAttribute('data-range'));
    });
  });

  loadRange('week');

  // Atualiza o contador "ao vivo" a cada 15 segundos
  setInterval(function () {
    fetch('<?= BASE_URL ?>/admin/analytics/ao-vivo')
      .then(function (r) { return r.json(); })
      .then(function (json) {
        document.getElementById('live-counter').textContent = json.live;
      });
  }, 15000);
});
</script>
