<?php
session_start();
session_unset();   // hapus semua variabel session
session_destroy(); // hancurkan session

// arahkan ke halaman login
header("Location: auth/login.php");
exit;
?>
