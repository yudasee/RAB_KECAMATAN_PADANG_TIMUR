<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pegawai');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages/realisasi.php');
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);
$rabId = (int) ($_POST['rab_id'] ?? 0);
$realisasiVolume = $_POST['realisasi_volume'] ?? '';
$realisasiAnggaran = $_POST['realisasi_anggaran'] ?? '';
$tanggal = trim($_POST['tanggal_realisasi'] ?? '') ?: date('Y-m-d');
$keterangan = trim($_POST['keterangan'] ?? '');

store_old([
    'rab_id' => $rabId,
    'realisasi_volume' => $realisasiVolume,
    'realisasi_anggaran' => $realisasiAnggaran,
    'tanggal_realisasi' => $tanggal,
    'keterangan' => $keterangan,
]);

if (!$rabId || $realisasiVolume === '' || $realisasiAnggaran === '') {
    flash('error', 'Semua field wajib diisi.');
    redirect($id ? 'pages/realisasi.php?edit=' . $id : 'pages/realisasi.php');
}

$stmt = db()->prepare('SELECT * FROM rab WHERE id = ?');
$stmt->execute([$rabId]);
$rab = $stmt->fetch();

if (!$rab) {
    flash('error', 'Data RAB tidak ditemukan.');
    redirect('pages/realisasi.php');
}

try {
    if ($id) {
        db()->prepare('UPDATE realisasi SET rab_id=?, kode_belanja=?, target_volume=?, realisasi_volume=?, pagu_anggaran=?, realisasi_anggaran=?, tanggal_realisasi=?, keterangan=? WHERE id=?')
            ->execute([
                $rab['id'], $rab['kode_belanja'], $rab['target_volume'], $realisasiVolume,
                $rab['pagu_anggaran'], $realisasiAnggaran, $tanggal, $keterangan ?: null, $id,
            ]);
        sync_analisis($id);
        clear_old();
        flash('success', 'Realisasi diperbarui dan analisis dihitung ulang.');
    } else {
        db()->prepare('INSERT INTO realisasi (rab_id, kode_belanja, target_volume, realisasi_volume, pagu_anggaran, realisasi_anggaran, tanggal_realisasi, keterangan, created_by) VALUES (?,?,?,?,?,?,?,?,?)')
            ->execute([
                $rab['id'], $rab['kode_belanja'], $rab['target_volume'], $realisasiVolume,
                $rab['pagu_anggaran'], $realisasiAnggaran, $tanggal, $keterangan ?: null, auth_user()['id'],
            ]);
        $newId = (int) db()->lastInsertId();
        sync_analisis($newId);
        clear_old();
        flash('success', 'Realisasi ditambahkan dan analisis otomatis dibuat.');
    }
} catch (PDOException $e) {
    flash('error', 'Gagal menyimpan realisasi: ' . $e->getMessage());
    redirect($id ? 'pages/realisasi.php?edit=' . $id : 'pages/realisasi.php');
}

redirect('pages/realisasi.php');
