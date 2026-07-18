<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pegawai');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages/rab.php');
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);
$data = [
    'kode_belanja' => trim($_POST['kode_belanja'] ?? ''),
    'program' => trim($_POST['program'] ?? ''),
    'kegiatan' => trim($_POST['kegiatan'] ?? ''),
    'sub_kegiatan' => trim($_POST['sub_kegiatan'] ?? ''),
    'uraian_belanja' => trim($_POST['uraian_belanja'] ?? ''),
    'target_volume' => $_POST['target_volume'] ?? '',
    'satuan' => trim($_POST['satuan'] ?? ''),
    'harga_satuan' => $_POST['harga_satuan'] ?? '',
    'pagu_anggaran' => $_POST['pagu_anggaran'] ?? '',
];

store_old($data);

foreach ($data as $value) {
    if ($value === '' || $value === null) {
        flash('error', 'Semua field wajib diisi.');
        redirect($id ? 'pages/rab.php?edit=' . $id : 'pages/rab.php');
    }
}

try {
    if ($id) {
        $sql = 'UPDATE rab SET kode_belanja=?, program=?, kegiatan=?, sub_kegiatan=?, uraian_belanja=?, target_volume=?, satuan=?, harga_satuan=?, pagu_anggaran=? WHERE id=?';
        db()->prepare($sql)->execute([
            $data['kode_belanja'], $data['program'], $data['kegiatan'], $data['sub_kegiatan'],
            $data['uraian_belanja'], $data['target_volume'], $data['satuan'], $data['harga_satuan'],
            $data['pagu_anggaran'], $id,
        ]);

        $realisasi = db()->prepare('SELECT id FROM realisasi WHERE rab_id = ?');
        $realisasi->execute([$id]);
        $realisasiId = $realisasi->fetchColumn();
        if ($realisasiId) {
            db()->prepare('UPDATE realisasi SET kode_belanja=?, target_volume=?, pagu_anggaran=? WHERE id=?')
                ->execute([$data['kode_belanja'], $data['target_volume'], $data['pagu_anggaran'], $realisasiId]);
            sync_analisis((int) $realisasiId);
        }

        clear_old();
        flash('success', 'Data RAB berhasil diperbarui.');
    } else {
        $sql = 'INSERT INTO rab (kode_belanja, program, kegiatan, sub_kegiatan, uraian_belanja, target_volume, satuan, harga_satuan, pagu_anggaran, created_by) VALUES (?,?,?,?,?,?,?,?,?,?)';
        db()->prepare($sql)->execute([
            $data['kode_belanja'], $data['program'], $data['kegiatan'], $data['sub_kegiatan'],
            $data['uraian_belanja'], $data['target_volume'], $data['satuan'], $data['harga_satuan'],
            $data['pagu_anggaran'], auth_user()['id'],
        ]);
        clear_old();
        flash('success', 'Data RAB berhasil ditambahkan.');
    }
} catch (PDOException $e) {
    flash('error', 'Gagal menyimpan data: ' . $e->getMessage());
    redirect($id ? 'pages/rab.php?edit=' . $id : 'pages/rab.php');
}

redirect('pages/rab.php');
