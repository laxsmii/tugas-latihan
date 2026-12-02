<?php
function e($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function flash_set(string $pesan): void { $_SESSION['flash'] = $pesan; }

// Latihan 2 (tantangan): tampil sekali, lalu dihapus
function flash_get(): string {
    $f = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $f;
}

class Auth
{
    const IDLE_TIMEOUT = 120; // Latihan 4: idle timeout 2 menit

    public static function mulai(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode', 1);
            ini_set('session.use_only_cookies', 1);
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => !empty($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
        if (empty($_SESSION['login'])) {
            return;
        }
        $now = time();
        // Latihan 4 (menengah): idle timeout
        if ($now - ($_SESSION['last'] ?? $now) > self::IDLE_TIMEOUT) {
            self::keluar();
            header('Location: login.php?expired=1');
            exit();
        }
        // Latihan 4 (tantangan): fingerprint User-Agent
        if (!hash_equals($_SESSION['fp'] ?? '', self::fingerprint())) {
            self::keluar();
            header('Location: login.php?fp=1');
            exit();
        }
        $_SESSION['last'] = $now;
    }

    private static function fingerprint(): string
    {
        return hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    }

    public static function masuk(array $u): void
    {
        session_regenerate_id(true); // cegah session fixation
        $_SESSION['login'] = true;
        $_SESSION['user']  = $u['username'];
        $_SESSION['role']  = $u['role'];
        $_SESSION['last']  = time();
        $_SESSION['fp']    = self::fingerprint();
    }

    public static function wajibLogin(): void
    {
        if (empty($_SESSION['login'])) {
            header('Location: login.php');
            exit();
        }
    }

    public static function wajibRole(array $boleh): void
    {
        self::wajibLogin();
        if (!in_array($_SESSION['role'], $boleh, true)) {
            http_response_code(403);
            exit('403 - Akses ditolak');
        }
    }

    // Logout lengkap: kosongkan data, hapus cookie, destroy
    public static function keluar(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
