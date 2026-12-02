<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['lupa'])) {
        setcookie('nama_pengunjung', '', time() - 3600, '/');
    } else {
        $nama = mb_substr(trim($_POST['nama'] ?? ''), 0, 50);
        if ($nama !== '') {
            setcookie('nama_pengunjung', $nama, [
                'expires'  => time() + 30 * 24 * 3600,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    }
    header('Location: sapaan.php');
    exit();
}
$nama = $_COOKIE['nama_pengunjung'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sapaan</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box small">
  <h2>Sapaan Pengunjung</h2>
  <?php if ($nama !== null): ?>
    <p>Selamat datang kembali, <b><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></b>!</p>
    <form method="post"><button name="lupa" value="1" class="abu">Lupakan saya</button></form>
  <?php else: ?>
    <form method="post">
      <input name="nama" placeholder="Nama Anda" maxlength="50" required>
      <button>Simpan nama</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
