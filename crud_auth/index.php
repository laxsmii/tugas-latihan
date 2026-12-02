<?php
require 'auth.php';
require 'koneksi.php';
wajibRole(['admin', 'editor', 'viewer']);

$role  = $_SESSION['role'];
$items = $pdo->query('SELECT * FROM items ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
  <div class="bar">
    <span>Halo, <b><?= e($_SESSION['user']) ?></b> (<?= e($role) ?>)</span>
    <a href="logout.php">Logout</a>
  </div>

  <h2>Data Item</h2>
  <?php if (in_array($role, ['admin', 'editor'], true)): ?>
    <p><a class="btn" href="tambah.php">+ Tambah</a></p>
  <?php endif; ?>

  <table>
    <tr><th>No</th><th>Nama</th><th>Keterangan</th><?php if ($role !== 'viewer'): ?><th>Aksi</th><?php endif; ?></tr>
    <?php foreach ($items as $i => $row): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e($row['nama']) ?></td>
      <td><?= e($row['keterangan']) ?></td>
      <?php if ($role !== 'viewer'): ?>
      <td>
        <a href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
        <?php if ($role === 'admin'): ?>
        <form method="post" action="hapus.php" class="inline" onsubmit="return confirm('Hapus data ini?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
          <button class="link danger">Hapus</button>
        </form>
        <?php endif; ?>
      </td>
      <?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if (!$items): ?><tr><td colspan="4">Belum ada data.</td></tr><?php endif; ?>
  </table>
</div>
</body>
</html>
