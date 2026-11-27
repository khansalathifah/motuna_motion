<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "motuna_motion";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi database berhasil!";
?>
