<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages/login.php');
}

verify_csrf();

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

store_old(['username' => $username]);

if ($username === '' || $password === '') {
    flash('error', 'Username dan password wajib diisi.');
    redirect('pages/login.php');
}

if (attempt_login($username, $password)) {
    clear_old();
    flash('success', 'Login berhasil. Selamat datang!');
    redirect('pages/dashboard.php');
}

flash('error', 'Username atau password salah.');
redirect('pages/login.php');
