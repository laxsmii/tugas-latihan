<?php
// Konfigurasi cookie session aman (sebelum session_start)
ini_set('session.use_strict_mode', 1);   // tolak session ID buatan penyerang
ini_set('session.use_only_cookies', 1);  // ID tidak diterima dari URL
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']), // otomatis false di localhost
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const IDLE_TIMEOUT = 900;   // 15 menit tidak aktif
const ABS_TIMEOUT  = 3600;  // maksimal 1 jam sejak login

function hancurkanSession(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// Cek timeout idle dan absolut
if (!empty($_SESSION['login'])) {
    $now = time();
    if (($now - ($_SESSION['last'] ?? $now)) > IDLE_TIMEOUT
        || $now > ($_SESSION['expire'] ?? $now + 1)) {
        hancurkanSession();
        header('Location: login.php?msg=timeout');
        exit();
    }
    $_SESSION['last'] = $now;
}

function wajibLogin(): void {
    if (empty($_SESSION['login'])) {
        header('Location: login.php');
        exit();
    }
}

function wajibRole(array $boleh): void {
    wajibLogin();
    if (!in_array($_SESSION['role'], $boleh, true)) {
        http_response_code(403);
        exit('403 - Akses ditolak');
    }
}

function e($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// CSRF token untuk semua form POST
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_cek(): void {
    $t = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(400);
        exit('Token tidak valid');
    }
}
