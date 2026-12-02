<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    unset($_SESSION['kunjungan']);
    header('Location: counter.php');
    exit();
}

$_SESSION['kunjungan'] = ($_SESSION['kunjungan'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Counter</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box small">
  <h2>Counter Kunjungan</h2>
  <p>Anda mengunjungi halaman ini <b><?= (int)$_SESSION['kunjungan'] ?></b> kali.</p>
  <form method="post"><button name="reset" value="1" class="abu">Reset</button></form>
  <p><a href="counter.php">Muat ulang halaman</a></p>
</div>
</body>
</html>
