<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/helpers_laporan.php';
check_role('pimpinan');

$filters = build_laporan_filters();
$items = query_laporan($filters);

$filename = 'laporan-rab-' . date('Ymd_His') . '.xls';
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "<html><head><meta charset='UTF-8'></head><body>";
echo "<h3>Laporan Monitoring & Evaluasi RAB - " . htmlspecialchars(app_config('instansi')) . "</h3>";
echo "<table border='1' cellpadding='4' cellspacing='0'>";
echo "<tr>
<th>Kode Belanja</th>
<th>Program</th>
<th>Kegiatan</th>
<th>Sub Kegiatan</th>
<th>Uraian</th>
<th>Pagu</th>
<th>Realisasi</th>
<th>Varians</th>
<th>Status Varians</th>
<th>Monitoring %</th>
<th>Kategori Monitoring</th>
<th>Fisik %</th>
<th>Hasil Evaluasi</th>
<th>Rekomendasi</th>
</tr>";

foreach ($items as $item) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars((string) $item['kode_belanja']) . '</td>';
    echo '<td>' . htmlspecialchars((string) $item['program']) . '</td>';
    echo '<td>' . htmlspecialchars((string) $item['kegiatan']) . '</td>';
    echo '<td>' . htmlspecialchars((string) $item['sub_kegiatan']) . '</td>';
    echo '<td>' . htmlspecialchars((string) $item['uraian_belanja']) . '</td>';
    echo '<td>' . htmlspecialchars((string) $item['pagu_anggaran']) . '</td>';
    echo '<td>' . htmlspecialchars((string) ($item['realisasi_anggaran'] ?? '')) . '</td>';
    echo '<td>' . htmlspecialchars((string) ($item['varians'] ?? '')) . '</td>';
    echo '<td>' . htmlspecialchars((string) ($item['status_varians'] ?? '')) . '</td>';
    echo '<td>' . htmlspecialchars((string) ($item['persentase_realisasi_keuangan'] ?? '')) . '</td>';
    echo '<td>' . htmlspecialchars((string) ($item['monitoring_kategori'] ?? '')) . '</td>';
    echo '<td>' . htmlspecialchars((string) ($item['persentase_realisasi_fisik'] ?? '')) . '</td>';
    echo '<td>' . htmlspecialchars((string) ($item['evaluasi_hasil'] ?? '')) . '</td>';
    echo '<td>' . htmlspecialchars((string) ($item['rekomendasi'] ?? '')) . '</td>';
    echo '</tr>';
}

echo '</table></body></html>';
exit;
