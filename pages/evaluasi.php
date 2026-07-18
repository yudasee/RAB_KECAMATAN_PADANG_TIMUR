<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pegawai');

$pageTitle = 'Evaluasi';
$search = trim($_GET['search'] ?? '');
$hasil = trim($_GET['hasil'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = (int) app_config('per_page', 10);

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'kode_belanja LIKE ?';
    $params[] = '%' . $search . '%';
}
if ($hasil !== '') {
    $where[] = 'hasil = ?';
    $params[] = $hasil;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$count = db()->prepare("SELECT COUNT(*) FROM evaluasi {$whereSql}");
$count->execute($params);
$total = (int) $count->fetchColumn();
$lastPage = max(1, (int) ceil($total / $perPage));
$page = min($page, $lastPage);
$offset = ($page - 1) * $perPage;

$stmt = db()->prepare("SELECT * FROM evaluasi {$whereSql} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$items = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h2>Evaluasi</h2>
        <p>Persentase Realisasi Fisik dibandingkan dengan Persentase Realisasi Keuangan.</p>
        <form class="toolbar" method="get">
            <input class="form-control" style="max-width:220px" type="text" name="search" value="<?= e($search) ?>" placeholder="Cari kode...">
            <select class="form-control" style="max-width:200px" name="hasil">
                <option value="">Semua Hasil</option>
                <?php foreach (['Efektif','Efisien','Kurang Efektif'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= $hasil === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-outline" type="submit">Terapkan</button>
        </form>
    </div>
    <div class="card-body">
        <?php if (!$items): ?>
            <div class="empty">Belum ada data evaluasi.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Kode</th><th>% Fisik</th><th>% Keuangan</th><th>Hasil</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><strong><?= e($item['kode_belanja']) ?></strong></td>
                            <td><?= e(format_number($item['persentase_realisasi_fisik'])) ?>%</td>
                            <td><?= e(format_number($item['persentase_realisasi_keuangan'])) ?>%</td>
                            <td>
                                <?php
                                $tone = $item['hasil'] === 'Efektif' ? 'badge-info' : ($item['hasil'] === 'Efisien' ? 'badge-success' : 'badge-danger');
                                ?>
                                <span class="badge <?= $tone ?>"><?= e($item['hasil']) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                <span class="muted">Halaman <?= $page ?> / <?= $lastPage ?></span>
                <div class="toolbar">
                    <?php if ($page > 1): ?><a class="btn btn-sm btn-outline" href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&hasil=<?= urlencode($hasil) ?>">Sebelumnya</a><?php endif; ?>
                    <?php if ($page < $lastPage): ?><a class="btn btn-sm btn-outline" href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&hasil=<?= urlencode($hasil) ?>">Berikutnya</a><?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
