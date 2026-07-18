<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pegawai');

$pageTitle = 'Data RAB';
$perPage = (int) app_config('per_page', 10);
$page = max(1, (int) ($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');
$editId = (int) ($_GET['edit'] ?? 0);

$editData = null;
if ($editId) {
    $stmt = db()->prepare('SELECT * FROM rab WHERE id = ?');
    $stmt->execute([$editId]);
    $editData = $stmt->fetch() ?: null;
}

$where = '';
$params = [];
if ($search !== '') {
    $where = 'WHERE kode_belanja LIKE ? OR program LIKE ? OR kegiatan LIKE ? OR sub_kegiatan LIKE ? OR uraian_belanja LIKE ?';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like, $like, $like];
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM rab {$where}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$lastPage = max(1, (int) ceil($total / $perPage));
$page = min($page, $lastPage);
$offset = ($page - 1) * $perPage;

$listStmt = db()->prepare("SELECT * FROM rab {$where} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}");
$listStmt->execute($params);
$items = $listStmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2><?= $editData ? 'Edit Data RAB' : 'Tambah Data RAB' ?></h2>
    </div>
    <div class="card-body">
        <form method="post" action="<?= e(base_url('actions/rab_save.php')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e((string) ($editData['id'] ?? '')) ?>">
            <div class="grid grid-3">
                <?php
                $fields = [
                    'kode_belanja' => 'Kode Belanja',
                    'program' => 'Program',
                    'kegiatan' => 'Kegiatan',
                    'sub_kegiatan' => 'Sub Kegiatan',
                    'target_volume' => 'Target Volume',
                    'satuan' => 'Satuan',
                    'harga_satuan' => 'Harga Satuan',
                    'pagu_anggaran' => 'Pagu Anggaran',
                ];
                foreach ($fields as $name => $label):
                    $type = in_array($name, ['target_volume', 'harga_satuan', 'pagu_anggaran'], true) ? 'number' : 'text';
                    $value = old($name, $editData[$name] ?? '');
                ?>
                <div class="form-group">
                    <label><?= e($label) ?></label>
                    <input class="form-control" type="<?= $type ?>" step="any" name="<?= e($name) ?>" required value="<?= e((string) $value) ?>">
                </div>
                <?php endforeach; ?>
                <div class="form-group" style="grid-column:1/-1">
                    <label>Uraian Belanja</label>
                    <textarea class="form-control" name="uraian_belanja" rows="3" required><?= e((string) old('uraian_belanja', $editData['uraian_belanja'] ?? '')) ?></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit"><?= $editData ? 'Update' : 'Simpan' ?></button>
                <?php if ($editData): ?>
                    <a class="btn btn-secondary" href="<?= e(base_url('pages/rab.php')) ?>">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Daftar RAB</h2>
        <form class="toolbar" method="get">
            <input class="form-control" style="max-width:280px" type="text" name="search" placeholder="Cari kode/program/kegiatan..." value="<?= e($search) ?>">
            <button class="btn btn-outline" type="submit">Cari</button>
        </form>
    </div>
    <div class="card-body">
        <?php if (!$items): ?>
            <div class="empty">Data RAB belum tersedia.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Program / Kegiatan</th>
                            <th>Uraian</th>
                            <th>Volume</th>
                            <th>Pagu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><strong><?= e($item['kode_belanja']) ?></strong></td>
                            <td>
                                <div><?= e($item['program']) ?></div>
                                <div class="muted"><?= e($item['kegiatan']) ?></div>
                                <div class="muted"><?= e($item['sub_kegiatan']) ?></div>
                            </td>
                            <td><?= e($item['uraian_belanja']) ?></td>
                            <td><?= e(format_number($item['target_volume'])) ?> <?= e($item['satuan']) ?></td>
                            <td><?= e(format_rupiah($item['pagu_anggaran'])) ?></td>
                            <td>
                                <a class="btn btn-sm btn-outline" href="<?= e(base_url('pages/rab.php?edit=' . $item['id'])) ?>">Edit</a>
                                <form style="display:inline" method="post" action="<?= e(base_url('actions/rab_delete.php')) ?>" onsubmit="return confirmDelete(this)">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e((string) $item['id']) ?>">
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                <span class="muted">Menampilkan halaman <?= $page ?> / <?= $lastPage ?> (<?= $total ?> data)</span>
                <div class="toolbar">
                    <?php if ($page > 1): ?>
                        <a class="btn btn-outline btn-sm" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($page < $lastPage): ?>
                        <a class="btn btn-outline btn-sm" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
