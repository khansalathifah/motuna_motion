
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Email yang diperbolehkan login sebagai admin
    $query = "SELECT * FROM panitia
              WHERE email IN ('ridwanawan@gmail.com', 'khansa@gmail.com')
              AND email = ?";

    $stmt = mysqli_prepare($conn, $query);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    // Validasi email dan password plain text
    if ($admin && $password === $admin['password']) {

        $_SESSION['login'] = true;
        $_SESSION['role'] = 'admin';
        $_SESSION['id_user'] = $admin['id_panitia'];
        $_SESSION['email'] = $admin['email'];

        header("Location: ../pages/admin/dashboard.php");
        exit;

    } else {

        echo "<script>
            alert('Email atau password admin salah!');
            window.location.href='../pages/auth/login_admin.php';
        </script>";
        exit;
    }
}
?>
