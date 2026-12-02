<?php
require 'tema_inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset'])) {
        setcookie('tema', '', time() - 3600, '/'); // hapus cookie
    } elseif (in_array($_POST['tema'] ?? '', ['terang', 'gelap'], true)) {
        setcookie('tema', $_POST['tema'], [
            'expires'  => time() + 30 * 24 * 3600, // 30 hari
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    header('Location: tema.php'); // cookie terbaca pada request berikutnya
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pilihan Tema</title><link rel="stylesheet" href="../style.css"></head>
<body style="<?= tema_style() ?>">
<div class="box small" style="color:#222">
  <h2>Pilihan Tema</h2>
  <p>Tema sekarang: <b><?= tema_sekarang() ?></b></p>
  <form method="post">
    <select name="tema">
      <option value="terang" <?= tema_sekarang() === 'terang' ? 'selected' : '' ?>>Terang</option>
      <option value="gelap"  <?= tema_sekarang() === 'gelap' ? 'selected' : '' ?>>Gelap</option>
    </select>
    <button>Simpan (30 hari)</button>
  </form>
  <form method="post" style="margin-top:8px"><button name="reset" value="1" class="abu">Reset (hapus cookie)</button></form>
  <p><a href="halaman_lain.php">Buka halaman lain &rarr;</a></p>
</div>
</body>
</html>
