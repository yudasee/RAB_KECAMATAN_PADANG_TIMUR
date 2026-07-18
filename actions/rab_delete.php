<?php

require_once __DIR__ . '/../includes/bootstrap.php';
check_role('pegawai');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages/rab.php');
}

verify_csrf();
$id = (int) ($_POST['id'] ?? 0);

if ($id) {
    db()->prepare('DELETE FROM rab WHERE id = ?')->execute([$id]);
    flash('success', 'Data RAB berhasil dihapus.');
}

redirect('pages/rab.php');
