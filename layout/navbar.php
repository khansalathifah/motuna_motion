<header class="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-brand">MOTUNA MOTION</a>
        <nav class="nav-links">
            <a href="index.php">BERANDA</a>
            <?php if (isset($_SESSION['id_peserta'])): ?>
                <a href="pages/pengguna/dashboard.php">DASHBOARD</a>
            <?php elseif (isset($_SESSION['id_panitia'])): ?>
                <a href="pages/admin/dashboard.php">DASHBOARD ADMIN</a>
            <?php else: ?>
                <a href="pages/auth/login_pengguna.php">LOGIN</a>
            <?php endif; ?>
        </nav>
    </div>
</header>