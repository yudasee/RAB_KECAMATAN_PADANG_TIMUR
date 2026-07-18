<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_auth();

$pageTitle = 'Dashboard';

$totalPagu = (float) db()->query('SELECT COALESCE(SUM(pagu_anggaran),0) FROM rab')->fetchColumn();
$totalRealisasi = (float) db()->query('SELECT COALESCE(SUM(realisasi_anggaran),0) FROM realisasi')->fetchColumn();
$sisa = $totalPagu - $totalRealisasi;
$serapan = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

$realisasiChart = db()->query('SELECT kode_belanja, pagu_anggaran, realisasi_anggaran FROM realisasi ORDER BY realisasi_anggaran DESC LIMIT 10')->fetchAll();
$monitoringChart = db()->query('SELECT kategori, COUNT(*) AS total FROM monitoring GROUP BY kategori')->fetchAll();
$evaluasiChart = db()->query('SELECT hasil, COUNT(*) AS total FROM evaluasi GROUP BY hasil')->fetchAll();
$trend = db()->query("SELECT DATE_FORMAT(COALESCE(tanggal_realisasi, created_at), '%Y-%m') AS bulan, SUM(realisasi_anggaran) AS total_realisasi FROM realisasi GROUP BY bulan ORDER BY bulan LIMIT 12")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="grid grid-4">
    <div class="stat-card" style="--accent:#0f766e">
        <span>Total Pagu Anggaran</span>
        <strong><?= e(format_rupiah($totalPagu)) ?></strong>
    </div>
    <div class="stat-card" style="--accent:#0284c7">
        <span>Total Realisasi</span>
        <strong><?= e(format_rupiah($totalRealisasi)) ?></strong>
    </div>
    <div class="stat-card" style="--accent:#d97706">
        <span>Sisa Anggaran</span>
        <strong><?= e(format_rupiah($sisa)) ?></strong>
    </div>
    <div class="stat-card" style="--accent:#059669">
        <span>Persentase Serapan</span>
        <strong><?= e(format_number($serapan)) ?>%</strong>
    </div>
</div>

<div class="grid grid-3" style="margin-top:16px">
    <div class="card" style="grid-column: span 2;">
        <div class="card-header"><h2>Grafik Realisasi Anggaran</h2></div>
        <div class="card-body"><canvas id="chartRealisasi" height="120"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><h2>Grafik Monitoring</h2></div>
        <div class="card-body"><canvas id="chartMonitoring"></canvas></div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h2>Grafik Evaluasi</h2></div>
        <div class="card-body"><canvas id="chartEvaluasi"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><h2>Tren Realisasi Bulanan</h2></div>
        <div class="card-body"><canvas id="chartTrend" height="140"></canvas></div>
    </div>
</div>

<script>
const realisasiLabels = <?= json_encode(array_column($realisasiChart, 'kode_belanja')) ?>;
const paguData = <?= json_encode(array_map('floatval', array_column($realisasiChart, 'pagu_anggaran'))) ?>;
const realisasiData = <?= json_encode(array_map('floatval', array_column($realisasiChart, 'realisasi_anggaran'))) ?>;
const monitoringLabels = <?= json_encode(array_column($monitoringChart, 'kategori')) ?>;
const monitoringData = <?= json_encode(array_map('intval', array_column($monitoringChart, 'total'))) ?>;
const evaluasiLabels = <?= json_encode(array_column($evaluasiChart, 'hasil')) ?>;
const evaluasiData = <?= json_encode(array_map('intval', array_column($evaluasiChart, 'total'))) ?>;
const trendLabels = <?= json_encode(array_column($trend, 'bulan')) ?>;
const trendData = <?= json_encode(array_map('floatval', array_column($trend, 'total_realisasi'))) ?>;

new Chart(document.getElementById('chartRealisasi'), {
  type: 'bar',
  data: {
    labels: realisasiLabels,
    datasets: [
      { label: 'Pagu', data: paguData, backgroundColor: 'rgba(15,118,110,.65)', borderRadius: 8 },
      { label: 'Realisasi', data: realisasiData, backgroundColor: 'rgba(14,165,233,.7)', borderRadius: 8 }
    ]
  },
  options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('chartMonitoring'), {
  type: 'doughnut',
  data: {
    labels: monitoringLabels,
    datasets: [{ data: monitoringData, backgroundColor: ['#0f766e','#f59e0b','#e11d48'], borderWidth: 0 }]
  },
  options: { plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('chartEvaluasi'), {
  type: 'doughnut',
  data: {
    labels: evaluasiLabels,
    datasets: [{ data: evaluasiData, backgroundColor: ['#0284c7','#16a34a','#dc2626'], borderWidth: 0 }]
  },
  options: { plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('chartTrend'), {
  type: 'line',
  data: {
    labels: trendLabels,
    datasets: [{
      label: 'Realisasi Bulanan',
      data: trendData,
      borderColor: '#0f766e',
      backgroundColor: 'rgba(15,118,110,.2)',
      fill: true,
      tension: .35
    }]
  },
  options: { plugins: { legend: { display: false } } }
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
