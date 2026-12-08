<?php
session_start();
require_once '../koneksi.php'; // Sesuaikan path ke file koneksi.php Anda

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Query menggunakan prepared statement sesuai kolom di tabel peserta_pameran
    $query = "SELECT id_peserta, nama_pj, nama_komunitas, email, password, id_festival 
              FROM peserta_pameran 
              WHERE email = ? AND password = ?";
              
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Cek apakah data peserta ditemukan
    if ($data = mysqli_fetch_assoc($result)) {
        // Simpan data peserta ke dalam session
        $_SESSION['login_peserta']  = true;
        $_SESSION['id_peserta']     = $data['id_peserta'];
        $_SESSION['nama_pj']        = $data['nama_pj'];
        $_SESSION['nama_komunitas'] = $data['nama_komunitas'];
        $_SESSION['email']          = $data['email'];
        $_SESSION['id_festival']    = $data['id_festival'];

        // Arahkan ke halaman dashboard peserta (sesuaikan path dashboard Anda)
        header("Location: ../pages/pengguna/dashboard.php");
        exit();
    } else {
        // Jika email atau password salah, kembalikan ke halaman login dengan parameter error
        header("Location: ../pages/auth/login_pengguna.php?pesan=gagal");
        exit();
    }
} else {
    header("Location: ../pages/auth/login_pengguna.php");
    exit();
}
?>