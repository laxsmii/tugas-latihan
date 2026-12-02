<?php
// KODE RENTAN dari soal Latihan 5. JANGAN dipakai di aplikasi nyata.
session_start();
if ($_POST['user'] == "admin" &&
    $_POST['pass'] == "123") {
    $_SESSION['login'] = true;
    setcookie('role', 'admin', time() + 86400 * 365);
}
echo "Halo " . $_GET['nama'];
