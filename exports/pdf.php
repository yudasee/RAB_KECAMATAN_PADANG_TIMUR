<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/helpers_laporan.php';
check_role('pimpinan');

$filters = build_laporan_filters();
$items = query_laporan($filters);
$generatedAt = date('d/m/Y H:i');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan RAB PDF</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #111; margin: 24px; }
        h1 { font-size: 16px; margin: 0; text-align: center; }
        h2 { font-size: 12px; margin: 4px 0 14px; text-align: center; font-weight: normal; }
        .meta { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 5px 6px; vertical-align: top; }
        th { background: #e8eef5; font-size: 10px; }
        td { font-size: 9px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .actions { margin-bottom: 16px; }
        @media print { .actions { display: none; } }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="<?= e(base_url('pages/laporan.php?' . http_build_query(array_filter($filters)))) ?>">Kembali</a>
    </div>

    <h1>Sistem Informasi Monitoring dan Evaluasi RAB</h1>
    <h2><?= e(app_config('instansi')) ?></h2>
    <div class="meta">Dicetak: <?= e($generatedAt) ?></div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Belanja</th>
                <th>Program</th>
                <th>Kegiatan</th>
                <th>Pagu</th>
                <th>Realisasi</th>
                <th>Varians</th>
                <th>Status</th>
                <th>Monitoring</th>
                <th>Evaluasi</th>
                <th>Rekomendasi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$items): ?>
            <tr><td colspan="11" class="center">Tidak ada data.</td></tr>
        <?php else: ?>
            <?php foreach ($items as $i => $item): ?>
                <tr>
                    <td class="center"><?= $i + 1 ?></td>
                    <td><?= e($item['kode_belanja']) ?></td>
                    <td><?= e($item['program']) ?></td>
                    <td><?= e($item['kegiatan']) ?></td>
                    <td class="right"><?= e(number_format((float) $item['pagu_anggaran'], 0, ',', '.')) ?></td>
                    <td class="right"><?= e(number_format((float) ($item['realisasi_anggaran'] ?? 0), 0, ',', '.')) ?></td>
                    <td class="right"><?= e(number_format((float) ($item['varians'] ?? 0), 0, ',', '.')) ?></td>
                    <td class="center"><?= e($item['status_varians'] ?? '-') ?></td>
                    <td class="center"><?= e($item['monitoring_kategori'] ?? '-') ?></td>
                    <td class="center"><?= e($item['evaluasi_hasil'] ?? '-') ?></td>
                    <td><?= e($item['rekomendasi'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <script>
      window.addEventListener('load', () => setTimeout(() => window.print(), 300));
    </script>
</body>
</html>
