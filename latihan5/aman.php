<?php
// Versi PERBAIKAN dari latihan5/rentan.php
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
require '../inc/koneksi.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');   // ?? : tidak error jika tidak ada
    $pass = $_POST['pass'] ?? '';

    if ($user === '' || $pass === '') {
        $pesan = 'Isi username dan password';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?'); // prepared statement
        $stmt->execute([$user]);
        $u = $stmt->fetch();

        if ($u && password_verify($pass, $u['password'])) { // password di-hash di DB
            session_regenerate_id(true);                    // anti session fixation
            $_SESSION['login'] = true;
            $_SESSION['user']  = $u['username'];
            $_SESSION['role']  = $u['role'];                // role di SESSION, bukan cookie
            $pesan = 'Login berhasil';
        } else {
            $pesan = 'Username atau password salah';
        }
    }
}

// escape output: anti XSS
$nama = htmlspecialchars($_GET['nama'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Versi Aman</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box small">
  <h2>Halo <?= $nama ?></h2>
  <?php if ($pesan): ?><p class="info"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
  <form method="post">
    <input name="user" placeholder="Username">
    <input type="password" name="pass" placeholder="Password">
    <button>Login</button>
  </form>
  <p>Coba: <code>aman.php?nama=&lt;script&gt;alert(1)&lt;/script&gt;</code> &rarr; tampil sebagai teks, tidak dijalankan.</p>
</div>
</body>
</html>
