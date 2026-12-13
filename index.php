<?php
session_start();
require_once 'koneksi.php';

// 1. Ambil data informasi festival (MTN01 atau data terbaru)
$query_festival = mysqli_query($conn, "SELECT * FROM festival LIMIT 1");
$festival = mysqli_fetch_assoc($query_festival);

// Format tanggal acara (contoh: 26 – 27 Desember 2026)
$bulan_indo = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

$tanggal_acara = "26 Desember 2026";
$lokasi_venue = "Laswi Heritage, Bandung";

if ($festival) {
    $tgl_mulai = strtotime($festival['tgl_festival']);
    $tgl_akhir = strtotime('+1 day', $tgl_mulai);
    $hari_1 = date('d', $tgl_mulai);
    $bulan  = $bulan_indo[date('m', $tgl_mulai)];
    $tahun  = date('Y', $tgl_mulai);
    $tanggal_acara = "$hari_1 $bulan $tahun";
    $lokasi_venue  = $festival['lokasi_festival'] . ", Bandung";
}

// 2. Ambil data Jadwal Band diurutkan berdasarkan jam tampil
$query_band = mysqli_query($conn, "SELECT jam_tampil, nama_band, genre FROM band ORDER BY jam_tampil ASC");

// 3. Ambil data Kategori Kendaraan
$query_kendaraan = mysqli_query($conn, "SELECT jenis_kendaraan FROM kendaraan ORDER BY id_kategori ASC");

// 4. Ambil data Peserta Pameran / Booth Partisipan
$query_peserta = mysqli_query($conn, "SELECT id_peserta, nama_komunitas FROM peserta_pameran ORDER BY id_peserta ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motuna Motion Classic Festival</title>
    <!-- Google Fonts: Plus Jakarta Sans / Inter untuk tampilan tegas & modern -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold-bg: #ECC132;
            --royal-blue: #0D47A1;
            --royal-blue-hover: #083378;
            --page-bg: #F8F9FA;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    color: var(--royal-blue);
                    line-height: 1.5;
                    min-height: 100vh;
                    
                    /* Background foto dengan efek redup & gradasi menggelap ke bawah */
                    background-color: #0d1117; /* Fallback jika gambar gagal dimuat */
                    background-image: 
                        linear-gradient(
                            to bottom, 
                            rgba(10, 14, 23, 0.55) 0%, 
                            rgba(10, 14, 23, 0.80) 50%, 
                            rgba(10, 14, 23, 0.95) 100%
                        ),
                        url('klasik.jpg'); /* Sesuaikan path jika foto ada di dalam folder, misal: 'assets/img/klasik.jpg' */
                    background-size: cover;
                    background-position: center;
                    background-attachment: fixed;
                    background-repeat: no-repeat;
                }
        /* Navbar Styling (jika tidak menggunakan Bootstrap/Tailwind) */
        .navbar {
            background-color: var(--gold-bg);
            border-bottom: 3px solid var(--royal-blue);
            padding: 18px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.5px;
            color: var(--royal-blue);
            text-decoration: none;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
        }

        .nav-links a {
            font-weight: 800;
            font-size: 0.9rem;
            color: var(--royal-blue);
            text-decoration: none;
            text-transform: uppercase;
            transition: opacity 0.2s;
        }

        .nav-links a:hover {
            opacity: 0.75;
        }

        /* Main Container */
        .main-container {
            max-width: 960px;
            margin: 36px auto 60px;
            padding: 0 20px;
        }

        /* Box / Card Styling sesuai mockup */
        .retro-box {
            background-color: var(--gold-bg);
            border: 3px solid var(--royal-blue);
        }

        /* Hero Section */
        .hero-box {
            padding: 36px 38px;
            margin-bottom: 34px;
        }

        .hero-title {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            margin-bottom: 16px;
            text-transform: uppercase;
        }

        .hero-desc {
            font-size: 0.95rem;
            font-weight: 500;
            max-width: 92%;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .divider-line {
            border: 0;
            height: 2px;
            background-color: var(--royal-blue);
            margin: 22px 0;
        }

        .event-meta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 4px 0;
        }

        .meta-label {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }

        .meta-value {
            font-size: 0.92rem;
            font-weight: 700;
        }

        .btn-daftar {
            display: inline-block;
            background-color: var(--royal-blue);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 13px 26px;
            text-decoration: none;
            margin-top: 6px;
            transition: background-color 0.2s ease;
        }

        .btn-daftar:hover {
            background-color: var(--royal-blue-hover);
        }

    /* Section Title */
            .section-heading {
                font-size: 1.55rem;
                font-weight: 800;
                text-transform: uppercase;
                margin-bottom: 14px;
                letter-spacing: -0.2px;
                color: var(--gold-bg); /* Atau ganti #FFFFFF jika ingin putih */
                text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
            }
        /* Band Schedule Table */
        .schedule-box {
            margin-bottom: 28px;
            overflow-x: auto;
        }

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .schedule-table thead th {
            padding: 15px 20px;
            font-size: 0.9rem;
            font-weight: 800;
            text-transform: uppercase;
            border-bottom: 2.5px solid var(--royal-blue);
        }

        .schedule-table tbody td {
            padding: 14px 20px;
            font-size: 0.9rem;
            font-weight: 600;
            border-bottom: 1.5px solid rgba(13, 71, 161, 0.55);
        }

        .schedule-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Bottom 2 Columns Grid */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .list-card {
            padding: 26px 28px;
        }

        .list-card-title {
            font-size: 1.15rem;
            font-weight: 800;
            text-transform: uppercase;
            padding-bottom: 14px;
            border-bottom: 1.5px solid rgba(13, 71, 161, 0.65);
        }

        .retro-list {
            list-style: none;
        }

        .retro-list li {
            padding: 13px 0;
            font-size: 0.9rem;
            font-weight: 600;
            border-bottom: 1.5px solid rgba(13, 71, 161, 0.55);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .retro-list li:last-child {
            border-bottom: none;
            padding-bottom: 4px;
        }

        .booth-code {
            font-weight: 700;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 24px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--royal-blue);
            opacity: 0.85;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .event-meta-grid,
            .bottom-grid {
                grid-template-columns: 1fr;
            }
            .hero-box {
                padding: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Include Navbar dari folder layout/navbar.php -->
    <?php include 'layout/navbar.php'; ?>

    <main class="main-container">
        
        <!-- HERO CARD -->
        <section class="retro-box hero-box">
            <h1 class="hero-title">
                <?= htmlspecialchars(strtoupper($festival['nama_festival'] ?? 'MOTUNA MOTION CLASSIC FESTIVAL')); ?>
            </h1>
            <p class="hero-desc">
                Motuna Motion hadir untuk pertama kalinya sebagai ruang temu bagi para pecinta kendaraan klasik dan culture motor kustom. Di edisi perdana ini, kami merangkum pameran koleksi otomotif terbaik, deretan booth brand pilihan, hingga panggung musik lintas genre yang siap memeriahkan suasana dari siang hingga malam.
            </p>

            <hr class="divider-line">

            <div class="event-meta-grid">
                <div>
                    <div class="meta-label">TANGGAL ACARA</div>
                    <div class="meta-value"><?= htmlspecialchars($tanggal_acara); ?></div>
                </div>
                <div>
                    <div class="meta-label">LOKASI VENUE</div>
                    <div class="meta-value"><?= htmlspecialchars($lokasi_venue); ?></div>
                </div>
                <div>
                    <div class="meta-label">BIAYA REGISTRASI</div>
                    <div class="meta-value">Rp 150.000 / VIP</div>
                    <div class="meta-value">Rp 80.000 / REG</div>
                </div>
            </div>

            <hr class="divider-line">

            <!-- Tombol mengarah ke halaman pendaftaran/login peserta -->
            <a href="pages/auth/login_pengguna.php" class="btn-daftar">DAFTAR PAMERAN</a>
        </section>

        <!-- JADWAL BAND & PANGGUNG -->
        <section>
            <h2 class="section-heading">JADWAL BAND & PANGGUNG</h2>
            <div class="retro-box schedule-box">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th style="width: 24%;">JAM TAMPIL</th>
                            <th style="width: 36%;">NAMA BAND</th>
                            <th style="width: 40%;">GENRE MUSIK</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query_band) > 0): ?>
                            <?php while ($band = mysqli_fetch_assoc($query_band)): ?>
                                <tr>
                                    <td><?= date('H:i', strtotime($band['jam_tampil'])) . ' WIB'; ?></td>
                                    <td><?= htmlspecialchars($band['nama_band']); ?></td>
                                    <td><?= htmlspecialchars($band['genre']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center;">Belum ada jadwal band yang ditambahkan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- KATEGORI KENDARAAN & DAFTAR BOOTH PARTISIPAN -->
        <section class="bottom-grid">
            
            <!-- Kolom Kiri: Kategori Kendaraan Klasik -->
            <div class="retro-box list-card">
                <h3 class="list-card-title">JENIS KENDARAAN KLASIK</h3>
                <ul class="retro-list">
                    <?php if (mysqli_num_rows($query_kendaraan) > 0): ?>
                        <?php while ($kat = mysqli_fetch_assoc($query_kendaraan)): ?>
                            <li>
                                <span><?= htmlspecialchars($kat['jenis_kendaraan']); ?></span>
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li><span>Belum ada kategori kendaraan.</span></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Kolom Kanan: Daftar Booth Partisipan -->
            <div class="retro-box list-card">
                <h3 class="list-card-title">DAFTAR BOOTH PARTISIPAN</h3>
                <ul class="retro-list">
                    <?php if (mysqli_num_rows($query_peserta) > 0): ?>
                        <?php while ($peserta = mysqli_fetch_assoc($query_peserta)): ?>
                            <li>
                                <span><?= htmlspecialchars($peserta['nama_komunitas']); ?></span>
                                <span class="booth-code"><?= htmlspecialchars($peserta['id_peserta']); ?></span>
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li><span>Belum ada peserta pameran terdaftar.</span></li>
                    <?php endif; ?>
                </ul>
            </div>

        </section>

    </main>
</body>
</html>