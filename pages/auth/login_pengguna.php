<?php
session_start();
// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['login_peserta']) && $_SESSION['login_peserta'] === true) {
    header("Location: ../peserta/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peserta | Motuna Motion</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="auth-container">

        <!-- TAB LOGIN -->
        <div class="auth-tabs">
            <a href="login_admin.php">Admin</a>
            <a href="login_pengguna.php" class="active">Peserta</a>
        </div>

        <!-- HEADER -->
        <div class="auth-header">
            <h1>Welcome Ranger!</h1>
            <p>Login to your Motuna Motion account</p>
        </div>

        <!-- NOTIFIKASI ERROR JIKA GAGAL LOGIN -->
        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
            <div style="background-color: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px;">
                Email atau Password salah, atau akun belum terdaftar!
            </div>
        <?php endif; ?>

        <!-- FORM LOGIN -->
        <form action="../../proses/login_pengguna.php" method="POST" class="auth-form">
            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit" class="auth-button">
                Login as Participant
            </button>
        </form>

        <!-- FOOTER -->
        <div class="auth-footer">
            Motuna Motion Exhibition Participant
        </div>

    </div>

</body>
</html>