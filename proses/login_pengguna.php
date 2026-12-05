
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

        <div class="auth-tabs">
            <a href="login_pengguna.php" class="active">Login</a>
            <a href="login_admin.php">Admin</a>
        </div>

        <div class="auth-header">
            <h1>Welcome Back!</h1>
            <p>Login to your Motuna Motion account</p>
        </div>

        <form action="../../proses/login_pengguna.php" method="POST" class="auth-form">

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="auth-button">
                Login
            </button>

        </form>

        <div class="auth-footer">
            Don't have an account?
            <a href="daftar.php">Sign Up</a>
        </div>

    </div>

</body>
</html>
