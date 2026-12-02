<?php
// Jalankan SEKALI: http://localhost/latihan-session-cookie/seed.php
require __DIR__ . '/inc/koneksi.php';

$users = [
    ['admin',  'admin123',  'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer'],
];
$stmt = $pdo->prepare('INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)');
foreach ($users as [$u, $p, $r]) {
    $stmt->execute([$u, password_hash($p, PASSWORD_DEFAULT), $r]);
}
echo 'User awal dibuat (admin, editor, viewer).';
