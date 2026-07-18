<?php
/** @var string $pageTitle */
$user = auth_user();
$current = basename($_SERVER['PHP_SELF']);
$success = flash('success');
$error = flash('error');
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> | <?= e(app_config('name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/app.css')) ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <strong>SI Monet RAB</strong>
            <span><?= e(app_config('instansi')) ?></span>
        </div>
        <nav class="sidebar-nav">
            <?php if (is_pegawai()): ?>
                <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/dashboard.php')) ?>">Dashboard</a>
                <a class="<?= $current === 'rab.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/rab.php')) ?>">Data RAB</a>
                <a class="<?= $current === 'realisasi.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/realisasi.php')) ?>">Data Realisasi</a>
                <a class="<?= $current === 'varians.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/varians.php')) ?>">Analisis Varians</a>
                <a class="<?= $current === 'monitoring.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/monitoring.php')) ?>">Monitoring</a>
                <a class="<?= $current === 'evaluasi.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/evaluasi.php')) ?>">Evaluasi</a>
            <?php else: ?>
                <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/dashboard.php')) ?>">Dashboard</a>
                <a class="<?= $current === 'rekomendasi.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/rekomendasi.php')) ?>">Rekomendasi</a>
                <a class="<?= $current === 'laporan.php' ? 'active' : '' ?>" href="<?= e(base_url('pages/laporan.php')) ?>">Laporan</a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-footer">
            <div class="user-box">
                <strong><?= e($user['name'] ?? '') ?></strong>
                <span><?= e(ucfirst($user['role'] ?? '')) ?></span>
            </div>
            <a class="btn btn-danger btn-block" href="<?= e(base_url('actions/logout.php')) ?>" onclick="return confirmLogout(event)">Logout</a>
        </div>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="btn btn-ghost" id="btnSidebar" aria-label="Toggle sidebar">☰</button>
                <div>
                    <h1><?= e($pageTitle ?? 'Dashboard') ?></h1>
                    <p>Monitoring & Evaluasi RAB Berbasis Web</p>
                </div>
            </div>
            <div class="topbar-right">
                <button type="button" class="btn btn-outline" id="btnTheme" title="Dark Mode">🌓</button>
                <div class="user-chip">
                    <span>Pengguna aktif</span>
                    <strong><?= e($user['name'] ?? '') ?></strong>
                </div>
            </div>
        </header>

        <main class="content">
            <?php if ($success): ?>
                <div class="alert alert-success"><?= e($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>
