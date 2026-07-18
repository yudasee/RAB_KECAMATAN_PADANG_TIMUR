<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pegawai');

$pageTitle = 'Analisis Varians';
$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = (int) app_config('per_page', 10);

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'kode_belanja LIKE ?';
    $params[] = '%' . $search . '%';
}
if ($status !== '') {
    $where[] = 'status = ?';
    $params[] = $status;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$count = db()->prepare("SELECT COUNT(*) FROM varians {$whereSql}");
$count->execute($params);
$total = (int) $count->fetchColumn();
$lastPage = max(1, (int) ceil($total / $perPage));
$page = min($page, $lastPage);
$offset = ($page - 1) * $perPage;

$stmt = db()->prepare("SELECT * FROM varians {$whereSql} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$items = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h2>Analisis Varians</h2>
        <p>Varians = Pagu Anggaran - Realisasi Anggaran (otomatis, tidak dapat diinput manual).</p>
        <form class="toolbar" method="get">
            <input class="form-control" style="max-width:220px" type="text" name="search" value="<?= e($search) ?>" placeholder="Cari kode...">
            <select class="form-control" style="max-width:180px" name="status">
                <option value="">Semua Status</option>
                <option value="Favorable" <?= $status === 'Favorable' ? 'selected' : '' ?>>Favorable</option>
                <option value="Unfavorable" <?= $status === 'Unfavorable' ? 'selected' : '' ?>>Unfavorable</option>
            </select>
            <button class="btn btn-outline" type="submit">Terapkan</button>
        </form>
    </div>
    <div class="card-body">
        <?php if (!$items): ?>
            <div class="empty">Belum ada data varians.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Kode</th><th>Pagu</th><th>Realisasi</th><th>Varians</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><strong><?= e($item['kode_belanja']) ?></strong></td>
                            <td><?= e(format_rupiah($item['pagu_anggaran'])) ?></td>
                            <td><?= e(format_rupiah($item['realisasi_anggaran'])) ?></td>
                            <td><?= e(format_rupiah($item['varians'])) ?></td>
                            <td><span class="badge <?= $item['status'] === 'Favorable' ? 'badge-success' : 'badge-danger' ?>"><?= e($item['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                <span class="muted">Halaman <?= $page ?> / <?= $lastPage ?></span>
                <div class="toolbar">
                    <?php if ($page > 1): ?><a class="btn btn-sm btn-outline" href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">Sebelumnya</a><?php endif; ?>
                    <?php if ($page < $lastPage): ?><a class="btn btn-sm btn-outline" href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">Berikutnya</a><?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
