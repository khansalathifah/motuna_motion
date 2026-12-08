
<?php
session_start();
require_once __DIR__ . '/../../koneksi.php';

// Mengambil jumlah peserta
$queryPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran");
$totalPeserta = $queryPeserta ? mysqli_num_rows($queryPeserta) : 0;

// Mengambil 5 data peserta
$dataPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran LIMIT 5");
?>

<!-- DATA PESERTA -->
<div class="data-card">

    <!-- HEADER -->
    <div class="section-header">
        <div>
            <h3>Data Peserta</h3>
            <p>Rekapan peserta yang telah terdaftar.</p>
        </div>

        <a href="data_peserta.php" class="view-all">
            Lihat Semua →
        </a>
    </div>

    <!-- TABEL -->
    <div class="table-responsive">
        <table class="tabel-peserta">

            <thead>
                <tr>
                    <?php
                    $header = mysqli_query($conn, "SHOW COLUMNS FROM peserta_pameran");

                    while ($kolom = mysqli_fetch_assoc($header)) {
                        echo "<th>" . htmlspecialchars($kolom['Field']) . "</th>";
                    }
                    ?>
                </tr>
            </thead>

            <tbody>
                <?php if ($dataPeserta && mysqli_num_rows($dataPeserta) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($dataPeserta)): ?>
                        <tr>
                            <?php foreach ($row as $nilai): ?>
                                <td>
                                    <?= htmlspecialchars($nilai ?? '-') ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="100%">Belum ada data peserta.</td>
                    </tr>

                <?php endif; ?>
            </tbody>

        </table>
    </div>

</div>

<style>
/* CARD DATA PESERTA */
.data-card {
    background: #FFFFFF;
    width: 100%;
    padding: 24px;
    border-radius: 18px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    box-sizing: border-box;
}

/* HEADER */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    gap: 15px;
}

.section-header h3 {
    color: #144799;
    font-size: 20px;
    font-weight: 700;
    margin: 0 0 8px;
}

.section-header p {
    color: #64748B;
    font-size: 14px;
    margin: 0;
}

.view-all {
    color: #144799;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}

.view-all:hover {
    color: #476FA8;
}

/* TABLE RESPONSIVE */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    border-radius: 6px;
}

/* TABEL */
.tabel-peserta {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
    text-align: left;
}

/* HEADER TABEL */
.tabel-peserta thead {
    background: #F1F5FB;
}

.tabel-peserta th {
    color: #144799;
    font-size: 14px;
    font-weight: 700;
    padding: 16px 14px;
    white-space: nowrap;
}

/* ISI TABEL */
.tabel-peserta td {
    color: #64748B;
    font-size: 14px;
    padding: 17px 14px;
    border-bottom: 1px solid #E5E7EB;
    white-space: nowrap;
}

/* HOVER */
.tabel-peserta tbody tr:hover {
    background: #F8FAFC;
}

/* SCROLLBAR */
.table-responsive::-webkit-scrollbar {
    height: 9px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #E5E7EB;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #929292;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #64748B;
}

/* RESPONSIVE */
@media (max-width: 600px) {
    .data-card {
        padding: 16px;
    }

    .section-header h3 {
        font-size: 18px;
    }

    .section-header p {
        font-size: 12px;
    }
}
</style>
