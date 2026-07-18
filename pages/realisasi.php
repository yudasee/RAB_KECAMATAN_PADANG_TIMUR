<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pegawai');

$pageTitle = 'Data Realisasi';
$perPage = (int) app_config('per_page', 10);
$page = max(1, (int) ($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');
$editId = (int) ($_GET['edit'] ?? 0);

$editData = null;
if ($editId) {
    $stmt = db()->prepare('SELECT * FROM realisasi WHERE id = ?');
    $stmt->execute([$editId]);
    $editData = $stmt->fetch() ?: null;
}

$availableSql = 'SELECT id, kode_belanja, uraian_belanja, target_volume, pagu_anggaran FROM rab WHERE id NOT IN (SELECT rab_id FROM realisasi)';
if ($editData) {
    $availableSql .= ' OR id = ' . (int) $editData['rab_id'];
}
$availableSql .= ' ORDER BY kode_belanja';
$availableRab = db()->query($availableSql)->fetchAll();

$where = '';
$params = [];
if ($search !== '') {
    $where = 'WHERE r.kode_belanja LIKE ? OR rb.program LIKE ? OR rb.kegiatan LIKE ? OR rb.uraian_belanja LIKE ?';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like, $like];
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM realisasi r LEFT JOIN rab rb ON rb.id = r.rab_id {$where}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$lastPage = max(1, (int) ceil($total / $perPage));
$page = min($page, $lastPage);
$offset = ($page - 1) * $perPage;

$listStmt = db()->prepare("SELECT r.* FROM realisasi r LEFT JOIN rab rb ON rb.id = r.rab_id {$where} ORDER BY r.id DESC LIMIT {$perPage} OFFSET {$offset}");
$listStmt->execute($params);
$items = $listStmt->fetchAll();

$selectedRabId = old('rab_id', $editData['rab_id'] ?? '');
$selectedRab = null;
foreach ($availableRab as $rab) {
    if ((string) $rab['id'] === (string) $selectedRabId) {
        $selectedRab = $rab;
        break;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2><?= $editData ? 'Edit Realisasi' : 'Tambah Realisasi' ?></h2>
        <p>Setelah disimpan, Varians / Monitoring / Evaluasi / Rekomendasi dihitung otomatis.</p>
    </div>
    <div class="card-body">
        <form method="post" action="<?= e(base_url('actions/realisasi_save.php')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e((string) ($editData['id'] ?? '')) ?>">
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Referensi RAB</label>
                    <select class="form-control" name="rab_id" id="rab_id" required onchange="this.form.submit?null:null; fillRab(this)">
                        <option value="">Pilih kode belanja</option>
                        <?php foreach ($availableRab as $rab): ?>
                            <option
                                value="<?= e((string) $rab['id']) ?>"
                                data-kode="<?= e($rab['kode_belanja']) ?>"
                                data-target="<?= e((string) $rab['target_volume']) ?>"
                                data-pagu="<?= e((string) $rab['pagu_anggaran']) ?>"
                                <?= (string) $selectedRabId === (string) $rab['id'] ? 'selected' : '' ?>
                            >
                                <?= e($rab['kode_belanja']) ?> — <?= e($rab['uraian_belanja']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Realisasi</label>
                    <input class="form-control" type="date" name="tanggal_realisasi" value="<?= e((string) old('tanggal_realisasi', $editData['tanggal_realisasi'] ?? date('Y-m-d'))) ?>">
                </div>
                <div class="form-group">
                    <label>Kode Belanja</label>
                    <input class="form-control" id="preview_kode" value="<?= e($selectedRab['kode_belanja'] ?? ($editData['kode_belanja'] ?? '-')) ?>" disabled>
                </div>
                <div class="form-group">
                    <label>Target Volume</label>
                    <input class="form-control" id="preview_target" value="<?= e((string) ($selectedRab['target_volume'] ?? ($editData['target_volume'] ?? '-'))) ?>" disabled>
                </div>
                <div class="form-group">
                    <label>Pagu Anggaran</label>
                    <input class="form-control" id="preview_pagu" value="<?= e($selectedRab ? format_rupiah($selectedRab['pagu_anggaran']) : ($editData ? format_rupiah($editData['pagu_anggaran']) : '-')) ?>" disabled>
                </div>
                <div class="form-group">
                    <label>Realisasi Volume</label>
                    <input class="form-control" type="number" step="any" name="realisasi_volume" required value="<?= e((string) old('realisasi_volume', $editData['realisasi_volume'] ?? '')) ?>">
                </div>
                <div class="form-group">
                    <label>Realisasi Anggaran</label>
                    <input class="form-control" type="number" step="any" name="realisasi_anggaran" required value="<?= e((string) old('realisasi_anggaran', $editData['realisasi_anggaran'] ?? '')) ?>">
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea class="form-control" name="keterangan" rows="3"><?= e((string) old('keterangan', $editData['keterangan'] ?? '')) ?></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit"><?= $editData ? 'Update' : 'Simpan' ?></button>
                <?php if ($editData): ?>
                    <a class="btn btn-secondary" href="<?= e(base_url('pages/realisasi.php')) ?>">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Daftar Realisasi</h2>
        <form class="toolbar" method="get">
            <input class="form-control" style="max-width:280px" type="text" name="search" value="<?= e($search) ?>" placeholder="Cari...">
            <button class="btn btn-outline" type="submit">Cari</button>
        </form>
    </div>
    <div class="card-body">
        <?php if (!$items): ?>
            <div class="empty">Data realisasi belum tersedia.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Target / Realisasi Volume</th>
                            <th>Pagu / Realisasi Anggaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><strong><?= e($item['kode_belanja']) ?></strong></td>
                            <td><?= e(format_number($item['target_volume'])) ?> / <?= e(format_number($item['realisasi_volume'])) ?></td>
                            <td><?= e(format_rupiah($item['pagu_anggaran'])) ?> / <?= e(format_rupiah($item['realisasi_anggaran'])) ?></td>
                            <td>
                                <a class="btn btn-sm btn-outline" href="<?= e(base_url('pages/realisasi.php?edit=' . $item['id'])) ?>">Edit</a>
                                <form style="display:inline" method="post" action="<?= e(base_url('actions/realisasi_delete.php')) ?>" onsubmit="return confirmDelete(this)">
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
                <span class="muted">Halaman <?= $page ?> / <?= $lastPage ?> (<?= $total ?> data)</span>
                <div class="toolbar">
                    <?php if ($page > 1): ?><a class="btn btn-sm btn-outline" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">Sebelumnya</a><?php endif; ?>
                    <?php if ($page < $lastPage): ?><a class="btn btn-sm btn-outline" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Berikutnya</a><?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function fillRab(select) {
  const opt = select.options[select.selectedIndex];
  document.getElementById('preview_kode').value = opt.dataset.kode || '-';
  document.getElementById('preview_target').value = opt.dataset.target || '-';
  document.getElementById('preview_pagu').value = opt.dataset.pagu
    ? 'Rp ' + Number(opt.dataset.pagu).toLocaleString('id-ID')
    : '-';
}
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
