<?php
session_start();
require_once "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Cari peserta berdasarkan email (tanpa dikunci ke 1 email saja)
    $query = "SELECT * FROM peserta_pameran WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pengguna = mysqli_fetch_assoc($result);

    // Validasi email dan password
    if ($pengguna && $password === $pengguna['password']) {

        $_SESSION['login']      = true;
        $_SESSION['role']       = 'pengguna';
        $_SESSION['id_user']    = $pengguna['id_peserta'];
        $_SESSION['id_peserta'] = $pengguna['id_peserta']; // Disamakan agar terbaca di semua file
        $_SESSION['email']      = $pengguna['email'];

        header("Location: ../pages/pengguna/dashboard.php");
        exit;

    } else {
        echo "<script>
            alert('Email atau password Anda salah!');
            window.location.href='../pages/auth/login_pengguna.php';
        </script>";
        exit;
    }
}
?>