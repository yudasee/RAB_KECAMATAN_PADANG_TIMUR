<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pegawai');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages/realisasi.php');
}

verify_csrf();
$id = (int) ($_POST['id'] ?? 0);

if ($id) {
    delete_analisis_by_realisasi($id);
    db()->prepare('DELETE FROM realisasi WHERE id = ?')->execute([$id]);
    flash('success', 'Data realisasi berhasil dihapus.');
}

redirect('pages/realisasi.php');
