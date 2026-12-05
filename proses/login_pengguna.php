
<?php
session_start();
require_once "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Email yang diperbolehkan login sebagai admin
    $query = "SELECT * FROM peserta_pameran
              WHERE email IN ('ndrie@gmail.com')
              AND email = ?";

    $stmt = mysqli_prepare($conn, $query);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pengguna = mysqli_fetch_assoc($result);

    // Validasi email dan password plain text
    if ($pengguna && $password === $pengguna['password']) {

        $_SESSION['login'] = true;
        $_SESSION['role'] = 'pengguna';
        $_SESSION['id_user'] = $pengguna['id_peserta'];
        $_SESSION['email'] = $pengguna['email'];

        header("Location: ../pages/pengguna/dashboard.php");
        exit;

    } else {

        echo "<script>
            alert('Email atau password Anda salah!');
            window.location.href='../pages/auth/login_admin.php';
        </script>";
        exit;
    }
}
?>
