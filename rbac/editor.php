<?php
require '../inc/auth.php';
Auth::mulai();
Auth::wajibRole(['editor', 'admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Halaman Editor</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box">
  <?php include '_nav.php'; ?>
  <h2>Halaman Editor</h2>
  <p>Hanya editor dan admin yang boleh masuk. Viewer akan mendapat 403.</p>
</div>
</body>
</html>
