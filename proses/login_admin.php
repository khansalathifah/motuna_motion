
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Motuna Motion</title>

    <link rel="stylesheet" href="../../assets/css/login.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="auth-container">

        <div class="auth-tabs">
            <a href="login_admin.php" class="active">Admin</a>
            <a href="login_pengguna.php">Peserta</a>
        </div>

        <div class="auth-header">
            <h1>Welcome Admin</h1>
            <p>Login to manage Motuna Motion</p>
        </div>

        <form action="../../proses/login_admin.php" method="POST" class="auth-form">

            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="auth-button">
                Login as Admin
            </button>

        </form>

        <div class="auth-footer">
            Motuna Motion Administrator
        </div>

    </div>

</body>
</html>
