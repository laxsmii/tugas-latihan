<?php
require 'auth.php';
require 'koneksi.php';
wajibRole(['admin', 'editor']);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $nama = trim($_POST['nama'] ?? '');
    $ket  = trim($_POST['keterangan'] ?? '');
    if ($nama === '') {
        $error = 'Nama wajib diisi';
    } else {
        $pdo->prepare('INSERT INTO items (nama, keterangan) VALUES (?, ?)')->execute([$nama, $ket]);
        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box small">
  <h2>Tambah Data</h2>
  <?php if ($error): ?><p class="err"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input name="nama" placeholder="Nama" required>
    <input name="keterangan" placeholder="Keterangan">
    <button>Simpan</button>
  </form>
  <p><a href="index.php">&larr; Kembali</a></p>
</div>
</body>
</html>
