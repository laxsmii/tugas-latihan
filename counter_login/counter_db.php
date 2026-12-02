<?php
// Tantangan: hitungan login disimpan di database, per user
session_start();
require '../inc/koneksi.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['keluar'])) {
        $_SESSION = [];
        session_destroy();
        header('Location: counter_db.php');
        exit();
    }
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $u = $stmt->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $pdo->prepare('UPDATE users SET jumlah_login = jumlah_login + 1 WHERE id = ?')->execute([$u['id']]);
        $_SESSION['uid'] = $u['id'];
        header('Location: counter_db.php');
        exit();
    }
    $pesan = 'Username atau password salah';
}

$me = null;
if (!empty($_SESSION['uid'])) {
    $s = $pdo->prepare('SELECT username, jumlah_login FROM users WHERE id = ?');
    $s->execute([$_SESSION['uid']]);
    $me = $s->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Counter Login (Database)</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box small">
  <h2>Counter Login (Database)</h2>
  <?php if ($me): ?>
    <p><b><?= htmlspecialchars($me['username']) ?></b> sudah login sebanyak <b><?= (int)$me['jumlah_login'] ?></b> kali.</p>
    <form method="post"><button name="keluar" value="1" class="abu">Logout</button></form>
  <?php else: ?>
    <?php if ($pesan): ?><p class="err"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
    <form method="post">
      <input name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button>Login</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
