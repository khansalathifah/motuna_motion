
<?php
session_start();
require_once __DIR__ . '/../../koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}

// Mengambil jumlah peserta
$queryPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran");
$totalPeserta = $queryPeserta ? mysqli_num_rows($queryPeserta) : 0;

// Mengambil jumlah band
$queryBand = mysqli_query($conn, "SELECT * FROM band");
$totalBand = $queryBand ? mysqli_num_rows($queryBand) : 0;

// Mengambil data terbaru
$dataPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran LIMIT 5");
$dataBand = mysqli_query($conn, "SELECT * FROM band LIMIT 5");

// Fungsi menampilkan data tabel
function tampilkanData($result) {
    if (!$result) {
        echo "<tr><td>Data belum tersedia atau tabel tidak ditemukan.</td></tr>";
        return;
    }

    if (mysqli_num_rows($result) == 0) {
        echo "<tr><td>Belum ada data.</td></tr>";
        return;
    }

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";

        $jumlah = 0;

        foreach ($row as $key => $value) {
            // Batasi kolom yang ditampilkan
            if ($jumlah >= 5) break;

            echo "<td>" . htmlspecialchars((string)$value) . "</td>";
            $jumlah++;
        }

        echo "</tr>";
    }
}

// Mengambil nama kolom
function tampilkanHeader($conn, $table) {
    $result = mysqli_query($conn, "SELECT * FROM `$table` LIMIT 1");

    if (!$result) return;

    $fields = mysqli_fetch_fields($result);
    $jumlah = 0;

    foreach ($fields as $field) {
        if ($jumlah >= 5) break;

        echo "<th>" . htmlspecialchars($field->name) . "</th>";
        $jumlah++;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Motuna Motion</title>

    <link rel="stylesheet" href="../../Assets/css/admin.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <h2>MOTUNA <span>MOTION</span></h2>
            <p>Admin Panel</p>
        </div>

        <nav class="sidebar-menu">

            <a href="dashboard.php" class="active">
                <i class="fas fa-chart-pie"></i>
                Dashboard
            </a>

            <a href="tambah_band.php">
                <i class="fas fa-music"></i>
                Tambah Band
            </a>

            <a href="data_peserta.php">
                <i class="fas fa-user-plus"></i>
                Data Peserta
            </a>

            <a href="tambah_panitia.php">
                <i class="fas fa-users-gear"></i>
                Tambah Panitia
            </a>

        </nav>

        <div class="sidebar-bottom">
            <a href="../../proses/logout.php">
                <i class="fas fa-right-from-bracket"></i>
                Logout
            </a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">

            <div>
                <h2>Dashboard</h2>
                <p>Selamat datang di halaman administrator Motuna Motion.</p>
            </div>

            <div class="admin-profile">
                <i class="fas fa-circle-user"></i>
                <div>
                    <strong>Administrator</strong>
                    <small><?= htmlspecialchars($_SESSION['email']); ?></small>
                </div>
            </div>

        </header>


        <!-- CONTENT -->
        <section class="dashboard-content">

            <div class="welcome-card">
                <div>
                    <h2>Welcome, Admin!</h2>
                    <p>Kelola data peserta dan band dalam satu halaman.</p>
                </div>

                <i class="fas fa-car-side"></i>
            </div>


            <!-- STATISTICS -->
            <div class="stats-container">

                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>

                    <div>
                        <p>Total Peserta</p>
                        <h2><?= $totalPeserta; ?></h2>
                    </div>
                </div>


                <div class="stat-card">
                    <div class="stat-icon yellow">
                        <i class="fas fa-music"></i>
                    </div>

                    <div>
                        <p>Total Band</p>
                        <h2><?= $totalBand; ?></h2>
                    </div>
                </div>

            </div>


            <!-- DATA PESERTA -->
            <div class="data-card">

                <div class="section-header">
                    <div>
                        <h3>Data Peserta</h3>
                        <p>Rekapan peserta yang telah terdaftar.</p>
                    </div>

                    <a href="data_peserta.php" class="view-all">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <?php tampilkanHeader($conn, 'peserta_pameran'); ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php tampilkanData($dataPeserta); ?>
                        </tbody>
                    </table>
                </div>

            </div>


            <!-- DATA BAND -->
            <div class="data-card">

                <div class="section-header">
                    <div>
                        <h3>Data Band</h3>
                        <p>Rekapan band yang telah terdaftar.</p>
                    </div>

                    <a href="tambah_band.php" class="view-all">
                        Kelola Band <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <?php tampilkanHeader($conn, 'band'); ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php tampilkanData($dataBand); ?>
                        </tbody>
                    </table>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
