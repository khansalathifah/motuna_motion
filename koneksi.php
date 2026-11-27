<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "motuna_motion";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $password, $database);

// Mengecek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi database berhasil!";
?>
