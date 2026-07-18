<?php

declare(strict_types=1);

session_start();

date_default_timezone_set('Asia/Jakarta');

define('BASE_PATH', dirname(__DIR__));

$dbConfig = require BASE_PATH . '/config/database.php';
$appConfig = require BASE_PATH . '/config/app.php';

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $dbConfig['host'],
        $dbConfig['port'],
        $dbConfig['dbname'],
        $dbConfig['charset']
    );

    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}

if (empty($appConfig['base_url'])) {
    $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    // Normalisasi agar base mengarah ke root aplikasi php-mysql
    $root = preg_replace('#/(pages|actions|exports)$#', '', $scriptName);
    $appConfig['base_url'] = rtrim($root === '/' ? '' : $root, '/');
}

function app_config(string $key = null, $default = null)
{
    global $appConfig;
    if ($key === null) {
        return $appConfig;
    }
    return $appConfig[$key] ?? $default;
}

function db(): PDO
{
    global $pdo;
    return $pdo;
}

function base_url(string $path = ''): string
{
    $base = app_config('base_url', '');
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return ($base === '' ? '' : $base) . '/' . $path;
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function old(string $key, $default = '')
{
    return $_SESSION['_old'][$key] ?? $default;
}

function store_old(array $data): void
{
    $_SESSION['_old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function format_rupiah($value): string
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function format_number($value, int $digits = 2): string
{
    return number_format((float) $value, $digits, ',', '.');
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Token CSRF tidak valid.');
    }
}

require_once BASE_PATH . '/includes/auth.php';
require_once BASE_PATH . '/includes/analisis.php';
