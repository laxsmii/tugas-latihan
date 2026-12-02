<?php
require 'auth.php';
require 'koneksi.php';
wajibRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method tidak diizinkan');
}
csrf_cek();

$pdo->prepare('DELETE FROM items WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
header('Location: index.php');
exit();
