<?php
require 'auth.php';
require 'koneksi.php';
wajibRole(['admin', 'editor']);

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM items WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) {
    http_response_code(404);
    exit('Data tidak ditemukan');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $nama = trim($_POST['nama'] ?? '');
    $ket  = trim($_POST['keterangan'] ?? '');
    if ($nama === '') {
        $error = 'Nama wajib diisi';
    } else {
        $pdo->prepare('UPDATE items SET nama = ?, keterangan = ? WHERE id = ?')->execute([$nama, $ket, $id]);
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
<title>Edit</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box small">
  <h2>Edit Data</h2>
  <?php if ($error): ?><p class="err"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input name="nama" value="<?= e($row['nama']) ?>" required>
    <input name="keterangan" value="<?= e($row['keterangan']) ?>">
    <button>Update</button>
  </form>
  <p><a href="index.php">&larr; Kembali</a></p>
</div>
</body>
</html>
