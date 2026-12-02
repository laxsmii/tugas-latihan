<?php
session_start();

$produk = [
    1 => ['nama' => 'Kopi Bali 250g', 'harga' => 65000],
    2 => ['nama' => 'Teh Hijau 100g', 'harga' => 30000],
    3 => ['nama' => 'Gula Aren 500g', 'harga' => 25000],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['tambah']) && isset($produk[$id])) {
        $qty = max(1, min(99, (int)($_POST['qty'] ?? 1)));
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
    }
    if (isset($_POST['hapus'])) {
        unset($_SESSION['cart'][$id]);
    }
    if (isset($_POST['kosongkan'])) {
        unset($_SESSION['cart']);
    }
    header('Location: cart.php');
    exit();
}

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Keranjang</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="box">
  <h2>Produk</h2>
  <table>
    <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th></th></tr>
    <?php foreach ($produk as $id => $p): ?>
    <tr>
      <form method="post">
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
        <td><input type="number" name="qty" value="1" min="1" max="99" style="width:80px;margin:0"></td>
        <td><input type="hidden" name="id" value="<?= $id ?>"><button name="tambah" value="1">Tambah</button></td>
      </form>
    </tr>
    <?php endforeach; ?>
  </table>

  <h2>Keranjang</h2>
  <?php if (!$cart): ?>
    <p>Keranjang kosong.</p>
  <?php else: ?>
  <table>
    <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
    <?php foreach ($cart as $id => $qty):
        $sub = $produk[$id]['harga'] * $qty; $total += $sub; ?>
    <tr>
      <td><?= htmlspecialchars($produk[$id]['nama']) ?></td>
      <td><?= (int)$qty ?></td>
      <td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
      <td><form method="post"><input type="hidden" name="id" value="<?= $id ?>"><button name="hapus" value="1" class="abu">Hapus</button></form></td>
    </tr>
    <?php endforeach; ?>
    <tr><th colspan="2">Total</th><th colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></th></tr>
  </table>
  <form method="post" style="margin-top:12px"><button name="kosongkan" value="1" class="abu">Kosongkan keranjang</button></form>
  <?php endif; ?>
</div>
</body>
</html>
