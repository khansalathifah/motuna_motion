<?php
session_start();

// Menghapus semua data session
$_SESSION = [];
session_unset();
session_destroy();

// Redirect langsung ke halaman beranda (index.php)
header("Location: ../index.php");
exit;
?>