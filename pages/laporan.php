<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/helpers_laporan.php';
check_role('pimpinan');

$pageTitle = 'Laporan';
$filters = build_laporan_filters();
$perPage = 15;
$page = max(1, (int) ($_GET['page'] ?? 1));
$total = count_laporan($filters);
$lastPage = max(1, (int) ceil($total / $perPage));
$page = min($page, $lastPage);
$offset = ($page - 1) * $perPage;
$items = query_laporan($filters, $perPage, $offset);

$programs = db()->query('SELECT DISTINCT program FROM rab ORDER BY program')->fetchAll(PDO::FETCH_COLUMN);
$kegiatanList = db()->query('SELECT DISTINCT kegiatan FROM rab ORDER BY kegiatan')->fetchAll(PDO::FETCH_COLUMN);

$queryString = http_build_query(array_filter($filters, fn ($v) => $v !== ''));

require __DIR__ . '/../includes/header.php';
?>

<div class="card no-print">
    <div class="card-header"><h2>Filter Laporan</h2></div>
    <div class="card-body">
        <form method="get" class="grid grid-4">
            <div class="form-group">
                <label>Tanggal Awal</label>
                <input class="form-control" type="date" name="tanggal_awal" value="<?= e($filters['tanggal_awal']) ?>">
            </div>
            <div class="form-group">
                <label>Tanggal Akhir</label>
                <input class="form-control" type="date" name="tanggal_akhir" value="<?= e($filters['tanggal_akhir']) ?>">
            </div>
            <div class="form-group">
                <label>Program</label>
                <select class="form-control" name="program">
                    <option value="">Semua Program</option>
                    <?php foreach ($programs as $p): ?>
                        <option value="<?= e($p) ?>" <?= $filters['program'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Kegiatan</label>
                <select class="form-control" name="kegiatan">
                    <option value="">Semua Kegiatan</option>
                    <?php foreach ($kegiatanList as $k): ?>
                        <option value="<?= e($k) ?>" <?= $filters['kegiatan'] === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Status Varians</label>
                <select class="form-control" name="status_varians">
                    <option value="">Semua</option>
                    <option value="Favorable" <?= $filters['status_varians'] === 'Favorable' ? 'selected' : '' ?>>Favorable</option>
                    <option value="Unfavorable" <?= $filters['status_varians'] === 'Unfavorable' ? 'selected' : '' ?>>Unfavorable</option>
                </select>
            </div>
            <div class="form-group">
                <label>Monitoring</label>
                <select class="form-control" name="monitoring">
                    <option value="">Semua</option>
                    <?php foreach (['Baik','Cukup','Kurang'] as $opt): ?>
                        <option value="<?= $opt ?>" <?= $filters['monitoring'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Evaluasi</label>
                <select class="form-control" name="evaluasi">
                    <option value="">Semua</option>
                    <?php foreach (['Efektif','Efisien','Kurang Efektif'] as $opt): ?>
                        <option value="<?= $opt ?>" <?= $filters['evaluasi'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="display:flex;align-items:end;">
                <div class="toolbar">
                    <button class="btn btn-primary" type="submit">Terapkan Filter</button>
                    <a class="btn btn-secondary" href="<?= e(base_url('pages/laporan.php')) ?>">Reset</a>
                </div>
            </div>
        </form>
        <div class="toolbar" style="margin-top:12px">
            <a class="btn btn-outline" href="<?= e(base_url('exports/pdf.php?' . $queryString)) ?>" target="_blank">Export PDF</a>
            <a class="btn btn-outline" href="<?= e(base_url('exports/excel.php?' . $queryString)) ?>">Export Excel</a>
            <button class="btn btn-outline" type="button" onclick="window.print()">Print</button>
        </div>
    </div>
</div>

<div class="card" id="print-area">
    <div class="card-header">
        <h2>Laporan Monitoring & Evaluasi RAB</h2>
        <p><?= e(app_config('instansi')) ?></p>
    </div>
    <div class="card-body">
        <?php if (!$items): ?>
            <div class="empty">Tidak ada data laporan.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Program</th>
                            <th>Pagu</th>
                            <th>Realisasi</th>
                            <th>Varians</th>
                            <th>Monitoring</th>
                            <th>Evaluasi</th>
                            <th>Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><strong><?= e($item['kode_belanja']) ?></strong></td>
                            <td>
                                <div><?= e($item['program']) ?></div>
                                <div class="muted"><?= e($item['kegiatan']) ?></div>
                            </td>
                            <td><?= e(format_rupiah($item['pagu_anggaran'])) ?></td>
                            <td><?= e(format_rupiah($item['realisasi_anggaran'])) ?></td>
                            <td>
                                <span class="badge <?= ($item['status_varians'] ?? '') === 'Favorable' ? 'badge-success' : 'badge-danger' ?>">
                                    <?= e($item['status_varians'] ?? '-') ?>
                                </span>
                            </td>
                            <td><?= e($item['monitoring_kategori'] ?? '-') ?></td>
                            <td><?= e($item['evaluasi_hasil'] ?? '-') ?></td>
                            <td><?= e($item['rekomendasi'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination no-print">
                <span class="muted">Halaman <?= $page ?> / <?= $lastPage ?> (<?= $total ?> data)</span>
                <div class="toolbar">
                    <?php if ($page > 1): ?>
                        <a class="btn btn-sm btn-outline" href="?<?= e(http_build_query(array_merge($filters, ['page' => $page - 1]))) ?>">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($page < $lastPage): ?>
                        <a class="btn btn-sm btn-outline" href="?<?= e(http_build_query(array_merge($filters, ['page' => $page + 1]))) ?>">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
