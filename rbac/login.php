<?php
require '../inc/auth.php';
require '../inc/koneksi.php';
Auth::mulai();

if (!empty($_SESSION['login'])) {
    header('Location: beranda.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $u = $stmt->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        Auth::masuk($u);
        header('Location: beranda.php');
        exit();
    }
    flash_set('Username atau password salah'); // flash message
    header('Location: login.php');
    exit();
}

$flash = flash_get();
$info = '';
if (isset($_GET['expired'])) $info = 'Sesi Anda berakhir';
if (isset($_GET['fp']))      $info = 'Sesi tidak valid (browser berbeda), silakan login lagi.';
if (isset($_GET['logout']))  $info = 'Anda sudah logout.';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box small">
  <h2>Login</h2>
  <?php if ($flash): ?><p class="err"><?= e($flash) ?></p><?php endif; ?>
  <?php if ($info): ?><p class="info"><?= e($info) ?></p><?php endif; ?>
  <form method="post">
    <input name="username" placeholder="Username" required autofocus>
    <input type="password" name="password" placeholder="Password" required>
    <button>Masuk</button>
  </form>
</div>
</body>
</html>
