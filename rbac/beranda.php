<?php
require '../inc/auth.php';
Auth::mulai();
Auth::wajibRole(['admin', 'editor', 'viewer']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Beranda</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box">
  <?php include '_nav.php'; ?>
  <h2>Beranda</h2>
  <p>Halaman ini boleh dilihat semua role (admin, editor, viewer).</p>
</div>
</body>
</html>
