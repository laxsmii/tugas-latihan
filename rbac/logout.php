<?php
require '../inc/auth.php';
Auth::mulai();
Auth::keluar();
header('Location: login.php?logout=1');
exit();
