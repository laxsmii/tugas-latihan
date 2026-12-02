<?php
require 'auth.php';
require 'koneksi.php';

if (!empty($_SESSION['login'])) {
    header('Location: index.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $u = $stmt->fetch();

    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);               // cegah session fixation
        $_SESSION['login']  = true;
        $_SESSION['user']   = $u['username'];
        $_SESSION['role']   = $u['role'];
        $_SESSION['last']   = time();              // untuk idle timeout
        $_SESSION['expire'] = time() + ABS_TIMEOUT; // untuk timeout absolut
        header('Location: index.php');
        exit();
    }
    $error = 'Username atau password salah';
}

$msg = '';
if (($_GET['msg'] ?? '') === 'timeout') $msg = 'Sesi Anda berakhir, silakan login lagi.';
if (($_GET['msg'] ?? '') === 'logout')  $msg = 'Anda sudah logout.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box small">
  <h2>Login</h2>
  <?php if ($error): ?><p class="err"><?= e($error) ?></p><?php endif; ?>
  <?php if ($msg): ?><p class="info"><?= e($msg) ?></p><?php endif; ?>
  <form method="post">
    <input name="username" placeholder="Username" required autofocus>
    <input type="password" name="password" placeholder="Password" required>
    <button>Masuk</button>
  </form>
</div>
</body>
</html>
