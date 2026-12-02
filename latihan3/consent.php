<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setuju'])) {
    setcookie('consent', '1', [
        'expires'  => time() + 365 * 24 * 3600, // 1 tahun
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: consent.php');
    exit();
}
// tombol bantu untuk demo: hapus cookie consent agar banner muncul lagi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    setcookie('consent', '', time() - 3600, '/');
    header('Location: consent.php');
    exit();
}
$sudahSetuju = isset($_COOKIE['consent']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Banner Persetujuan</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box small">
  <h2>Banner Persetujuan Cookie</h2>
  <p>Status: <?= $sudahSetuju ? 'sudah setuju (cookie consent ada)' : 'belum setuju' ?></p>
  <form method="post"><button name="reset" value="1" class="abu">Reset (untuk demo)</button></form>
</div>

<?php if (!$sudahSetuju): ?>
<div class="banner">
  <span>Situs ini memakai cookie untuk menyimpan preferensi Anda.</span>
  <form method="post"><button name="setuju" value="1">Setuju</button></form>
</div>
<?php endif; ?>
</body>
</html>
