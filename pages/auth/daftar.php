
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta | Motuna Motion</title>

    <link rel="stylesheet" href="../../assets/css/login.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="auth-container">

        <div class="auth-tabs">
            <a href="login_pengguna.php">Login</a>
            <a href="daftar.php" class="active">Sign Up</a>
        </div>

        <div class="auth-header">
            <h1>Create Account</h1>
            <p>Join Motuna Motion and showcase your vehicle!</p>
        </div>

        <form action="../../proses/register.php" method="POST" class="auth-form">

            <input type="text" name="nama" placeholder="Nama Lengkap" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <input type="password" name="konfirmasi_password" placeholder="Confirm Password" required>

            <button type="submit" class="auth-button">
                Create Account
            </button>

        </form>

        <div class="auth-footer">
            Already have an account?
            <a href="login_pengguna.php">Login</a>
        </div>

    </div>

</body>
</html>
