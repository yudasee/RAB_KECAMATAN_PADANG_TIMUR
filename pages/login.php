<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if (auth_user()) {
    redirect('pages/dashboard.php');
}

$error = flash('error');
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= e(app_config('name')) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/app.css')) ?>">
</head>
<body>
<div class="login-page">
    <div class="login-card">
       
        <p class="subtitle">
            Sistem Informasi Monitoring dan Evaluasi Rencana Anggaran Biaya<br>
            <strong><?= e(app_config('instansi')) ?></strong>
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(base_url('actions/login.php')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input class="form-control" type="text" id="username" name="username" required autofocus value="<?= e(old('username')) ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Masuk</button>
        </form>

       
    </div>
</div>
<script>
  document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'light');
</script>
</body>
</html>
