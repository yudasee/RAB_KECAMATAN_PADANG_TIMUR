<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pimpinan');

$pageTitle = 'Rekomendasi';
$search = trim($_GET['search'] ?? '');
$rekom = trim($_GET['rekomendasi'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = (int) app_config('per_page', 10);

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(kode_belanja LIKE ? OR rekomendasi LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($rekom !== '') {
    $where[] = 'rekomendasi = ?';
    $params[] = $rekom;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$count = db()->prepare("SELECT COUNT(*) FROM rekomendasi {$whereSql}");
$count->execute($params);
$total = (int) $count->fetchColumn();
$lastPage = max(1, (int) ceil($total / $perPage));
$page = min($page, $lastPage);
$offset = ($page - 1) * $perPage;

$stmt = db()->prepare("SELECT * FROM rekomendasi {$whereSql} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$items = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h2>Rekomendasi</h2>
        <p>Rekomendasi otomatis berdasarkan Status Varians + Monitoring + Evaluasi.</p>
        <form class="toolbar" method="get">
            <input class="form-control" style="max-width:220px" type="text" name="search" value="<?= e($search) ?>" placeholder="Cari...">
            <select class="form-control" style="max-width:220px" name="rekomendasi">
                <option value="">Semua Rekomendasi</option>
                <?php foreach (['Dipertahankan','Monitoring Berkala','Dioptimalkan','Evaluasi Lanjutan','Tindakan Korektif'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= $rekom === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-outline" type="submit">Terapkan</button>
        </form>
    </div>
    <div class="card-body">
        <?php if (!$items): ?>
            <div class="empty">Belum ada rekomendasi.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Kode</th><th>Varians</th><th>Monitoring</th><th>Evaluasi</th><th>Rekomendasi</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><strong><?= e($item['kode_belanja']) ?></strong></td>
                            <td><?= e($item['status_varians']) ?></td>
                            <td><?= e($item['monitoring']) ?></td>
                            <td><?= e($item['evaluasi']) ?></td>
                            <td><span class="badge badge-info"><?= e($item['rekomendasi']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                <span class="muted">Halaman <?= $page ?> / <?= $lastPage ?></span>
                <div class="toolbar">
                    <?php if ($page > 1): ?><a class="btn btn-sm btn-outline" href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&rekomendasi=<?= urlencode($rekom) ?>">Sebelumnya</a><?php endif; ?>
                    <?php if ($page < $lastPage): ?><a class="btn btn-sm btn-outline" href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&rekomendasi=<?= urlencode($rekom) ?>">Berikutnya</a><?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
