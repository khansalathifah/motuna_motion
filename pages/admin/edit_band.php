
<?php
session_start();
require_once __DIR__ . '/../../koneksi.php';

// Ambil ID band
if (!isset($_GET['id'])) {
    header("Location: tambah_band.php");
    exit;
}

$id_band = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data band
$query = mysqli_query($conn, "
    SELECT * FROM band WHERE id_band = '$id_band'
");

$band = mysqli_fetch_assoc($query);

if (!$band) {
    echo "<script>
        alert('Data band tidak ditemukan!');
        window.location.href = 'tambah_band.php';
    </script>";
    exit;
}

// Ambil data panitia
$query_panitia = mysqli_query($conn, "
    SELECT id_panitia, nama_panitia
    FROM panitia
    ORDER BY id_panitia ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Band - Motuna Motion</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../Assets/css/admin.css">
</head>

<body>

<div class="admin-wrapper">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>MOTUNA <span>MOTION</span></h2>
            <p>Admin Panel</p>
        </div>

        <nav class="sidebar-menu">
            <a href="dashboard.php">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>

            <a href="tambah_band.php" class="active">
                <i class="fas fa-music"></i> Tambah Band
            </a>

            <a href="data_peserta.php">
                <i class="fas fa-user-plus"></i> Data Peserta
            </a>

            <a href="tambah_panitia.php">
                <i class="fas fa-users-cog"></i> Tambah Panitia
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a href="../../proses/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Edit Data Band</h2>
                <p>Perbarui informasi band pengisi acara Motuna Motion.</p>
            </div>

            <div class="admin-profile">
                <i class="fas fa-user-circle"></i>
                <div>
                    <strong><?= htmlspecialchars($_SESSION['nama_panitia'] ?? 'Administrator'); ?></strong>
                    <small><?= htmlspecialchars($_SESSION['email'] ?? 'admin@motunamotion.com'); ?></small>
                </div>
            </div>
        </header>

        <div class="dashboard-content">

            <section class="panel-box form-section">

                <h3 class="section-title">EDIT DATA BAND</h3>

                <form action="tambah_band.php" method="POST">

                    <input type="hidden" name="id_band"
                           value="<?= htmlspecialchars($band['id_band']); ?>">

                    <div class="form-grid">

                        <div class="form-group">
                            <label>NAMA BAND</label>
                            <input type="text" name="nama_band"
                                value="<?= htmlspecialchars($band['nama_band']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>GENRE MUSIK</label>
                            <input type="text" name="genre"
                                value="<?= htmlspecialchars($band['genre']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>NO. MANAGER</label>
                            <input type="tel" name="no_manager"
                                value="<?= htmlspecialchars($band['no_manager']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>JAM TAMPIL</label>
                            <input type="time" name="jam_tampil"
                                value="<?= htmlspecialchars($band['jam_tampil']); ?>" required>
                        </div>

                    </div>

                    <div class="form-group">
                        <label>PJ PANITIA</label>

                        <select name="id_panitia" required>
                            <option value="">-- Pilih PJ Panitia --</option>

                            <?php while ($panitia = mysqli_fetch_assoc($query_panitia)) : ?>
                                <option value="<?= htmlspecialchars($panitia['id_panitia']); ?>"
                                    <?= ($panitia['id_panitia'] == $band['id_panitia']) ? 'selected' : ''; ?>>

                                    <?= htmlspecialchars($panitia['nama_panitia']); ?>

                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="form-actions">

                        <button type="submit" name="update" class="btn-submit">
                            <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                        </button>

                        <a href="tambah_band.php" class="btn-edit">
                            BATAL
                        </a>

                    </div>

                </form>

            </section>

        </div>

    </main>

</div>
</body>
</html>
