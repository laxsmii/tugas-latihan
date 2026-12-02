<?php
require '../inc/auth.php';
Auth::mulai();
Auth::wajibRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Halaman Admin</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box">
  <?php include '_nav.php'; ?>
  <h2>Halaman Admin</h2>
  <p>Hanya admin yang boleh masuk. Editor dan viewer akan mendapat 403.</p>
</div>
</body>
</html>
