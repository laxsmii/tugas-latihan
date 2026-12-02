<?php
require '../inc/koneksi.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $u = $stmt->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        $n = isset($_COOKIE['login_count']) ? (int)$_COOKIE['login_count'] + 1 : 1;
        setcookie('login_count', (string)$n, [
            'expires'  => time() + 30 * 24 * 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        header('Location: counter_cookie.php?ok=1');
        exit();
    }
    $pesan = 'Username atau password salah';
}
$jumlah = isset($_COOKIE['login_count']) ? (int)$_COOKIE['login_count'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Counter Login (Cookie)</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box small">
  <h2>Counter Login (Cookie)</h2>
  <?php if ($pesan): ?><p class="err"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
  <?php if (isset($_GET['ok'])): ?><p class="info">Anda sudah login sebanyak <b><?= $jumlah ?></b> kali.</p><?php endif; ?>
  <form method="post">
    <input name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Login</button>
  </form>
  <p>Total tersimpan di cookie browser ini: <b><?= $jumlah ?></b></p>
</div>
</body>
</html>
