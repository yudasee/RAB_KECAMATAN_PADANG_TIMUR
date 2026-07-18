<?php

declare(strict_types=1);

function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function check_auth(): void
{
    if (!auth_user()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('pages/login.php');
    }
}

function check_role(string ...$roles): void
{
    check_auth();
    $user = auth_user();
    if (!$user || !in_array($user['role'], $roles, true)) {
        flash('error', 'Anda tidak memiliki akses ke halaman ini.');
        redirect('pages/dashboard.php');
    }
}

function attempt_login(string $username, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    if (!(int) $user['is_active']) {
        flash('error', 'Akun Anda tidak aktif.');
        return false;
    }

    unset($user['password']);
    $_SESSION['user'] = $user;
    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function is_pegawai(): bool
{
    return (auth_user()['role'] ?? null) === 'pegawai';
}

function is_pimpinan(): bool
{
    return (auth_user()['role'] ?? null) === 'pimpinan';
}
