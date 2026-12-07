<?php
session_start();
require_once '../../koneksi.php';

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../auth/login_pengguna.php");
    exit;
}

$id_peserta = $_SESSION['id_peserta'];

// Ambil data transaksi dan tiket peserta
$query_data = mysqli_query($conn, "
    SELECT 
        pp.id_peserta, pp.nama_pj, pp.nama_komunitas,
        p.kode_pendaftaran,
        t.id_transaksi, t.tgl_trx, t.status_bayar, t.total_pembayaran, t.kode_metode,
        tk.jenis_tiket, tk.harga_tiket
    FROM peserta_pameran pp
    LEFT JOIN pendaftaran p ON pp.id_peserta = p.id_peserta
    LEFT JOIN transaksi t ON p.kode_pendaftaran = t.kode_pendaftaran
    LEFT JOIN tiket tk ON t.id_transaksi = tk.id_transaksi
    WHERE pp.id_peserta = '$id_peserta'
");
$data = mysqli_fetch_assoc($query_data);

// Ambil data metode pembayaran dari tabel metode_pembayaran
$query_metode = mysqli_query($conn, "SELECT * FROM metode_pembayaran");

$harga_tagihan = $data['harga_tiket'] ?? 80000;
$status_bayar  = $data['status_bayar'] ?? 'Belum Dibayar';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Pendaftaran - Motuna Motion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold-bg: #ECC132;
            --royal-blue: #0D47A1;
            --royal-blue-hover: #083378;
            --page-bg: #F8F9FA;
            --white: #FFFFFF;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--page-bg);
            color: var(--royal-blue);
            line-height: 1.5;
        }
        .navbar {
            background-color: var(--gold-bg);
            border-bottom: 3px solid var(--royal-blue);
            padding: 18px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-container {
            max-width: 820px;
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
            gap: 22px;
            align-items: center;
        }
        .nav-links a {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--royal-blue);
            text-decoration: none;
            text-transform: uppercase;
        }
        .nav-links a.active-link {
            text-decoration: underline;
            text-underline-offset: 5px;
            font-weight: 800;
        }
        .main-container {
            max-width: 820px;
            margin: 34px auto 70px;
            padding: 0 20px;
        }
        .page-title {
            font-size: 1.65rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 18px;
        }
        .retro-box {
            background-color: var(--gold-bg);
            border: 3px solid var(--royal-blue);
            padding: 28px 32px;
            margin-bottom: 30px;
        }
        .box-header {
            font-size: 1.15rem;
            font-weight: 800;
            text-transform: uppercase;
            padding-bottom: 14px;
            margin-bottom: 20px;
            border-bottom: 1.5px solid rgba(13, 71, 161, 0.65);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .total-fee-box {
            background-color: var(--white);
            border: 2px solid var(--royal-blue);
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }
        .total-fee-label {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
        }
        .total-fee-amount {
            font-size: 1.35rem;
            font-weight: 800;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            background-color: rgba(255, 255, 255, 0.55);
            border: 2px solid var(--royal-blue);
            padding: 14px 18px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            background-color: var(--white);
            border: 2px solid var(--royal-blue);
            padding: 10px 14px;
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--royal-blue);
            outline: none;
        }
        .btn-primary {
            background-color: var(--royal-blue);
            color: var(--white);
            border: 2px solid var(--royal-blue);
            padding: 11px 22px;
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary:hover { background-color: var(--royal-blue-hover); }
        .btn-outline {
            background-color: var(--white);
            color: var(--royal-blue);
            border: 2px solid var(--royal-blue);
            padding: 11px 20px;
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-block;
            margin-left: 8px;
        }
        .alert-box {
            background-color: var(--royal-blue);
            color: var(--white);
            padding: 12px 18px;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        @media (max-width: 640px) {
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <a href="../../index.php" class="nav-brand">MOTUNA MOTION</a>
            <nav class="nav-links">
                <a href="dashboard.php">DASHBOARD</a>
                <a href="kendaraan.php">KENDARAAN</a>
                <a href="pembayaran.php" class="active-link">PEMBAYARAN</a>
                <a href="../../proses/logout.php">LOGOUT</a>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <h1 class="page-title">PEMBAYARAN PENDAFTARAN</h1>

        <?php if (isset($_SESSION['pesan'])): ?>
            <div class="alert-box">
                <?= htmlspecialchars($_SESSION['pesan']); ?>
            </div>
            <?php unset($_SESSION['pesan']); ?>
        <?php endif; ?>

        <section class="retro-box">
            <h2 class="box-header">
                <span>DETAIL TRANSAKSI (<?= htmlspecialchars($data['id_transaksi']); ?>)</span>
                <span style="font-size: 0.85rem;">STATUS: <?= strtoupper(htmlspecialchars($status_bayar)); ?></span>
            </h2>

            <div class="info-grid">
                <div><strong>Kode Pendaftaran:</strong> <?= htmlspecialchars($data['kode_pendaftaran']); ?></div>
                <div><strong>Kategori Tiket:</strong> <?= htmlspecialchars($data['jenis_tiket']); ?></div>
                <div><strong>Nama Peserta:</strong> <?= htmlspecialchars($data['nama_pj']); ?></div>
                <div><strong>Tanggal Transaksi:</strong> <?= htmlspecialchars($data['tgl_trx']); ?></div>
            </div>

            <div class="total-fee-box">
                <span class="total-fee-label">TAGIHAN TIKET (<?= htmlspecialchars($data['jenis_tiket']); ?>)</span>
                <span class="total-fee-amount">
                    Rp <?= number_format($harga_tagihan, 0, ',', '.'); ?>
                </span>
            </div>

            <?php if ($status_bayar === 'Selesai'): ?>
                <div class="alert-box" style="background-color: #1B5E20;">
                    Pembayaran sudah terverifikasi (Selesai). Tiket Anda sudah aktif dan dapat dilihat di Dashboard.
                </div>
                <a href="dashboard.php" class="btn-primary">LIHAT TIKET DI DASHBOARD</a>
            <?php else: ?>
                <form action="../../proses/pembayaran.php" method="POST">
                    <input type="hidden" name="id_transaksi" value="<?= htmlspecialchars($data['id_transaksi']); ?>">
                    <input type="hidden" name="kode_pendaftaran" value="<?= htmlspecialchars($data['kode_pendaftaran']); ?>">

                    <div class="form-group">
                        <label class="form-label" for="kode_metode">METODE PEMBAYARAN</label>
                        <select id="kode_metode" name="kode_metode" class="form-control" required>
                            <option value="" disabled <?= empty($data['kode_metode']) ? 'selected' : ''; ?>>-- Pilih Metode Pembayaran --</option>
                            <?php while ($metode = mysqli_fetch_assoc($query_metode)): ?>
                                <option value="<?= htmlspecialchars($metode['kode_metode']); ?>"
                                    <?= ($data['kode_metode'] ?? '') === $metode['kode_metode'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($metode['nama_metode']); ?> — 8820-1928-44 (a.n. Motuna Motion)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="total_pembayaran">NOMINAL PEMBAYARAN (RP)</label>
                        <input type="number" id="total_pembayaran" name="total_pembayaran" class="form-control"
                               placeholder="Masukkan nominal sesuai tagihan (Contoh: <?= $harga_tagihan; ?>)"
                               value="<?= ($data['total_pembayaran'] > 0) ? $data['total_pembayaran'] : $harga_tagihan; ?>" required>
                    </div>

                    <button type="submit" name="konfirmasi_bayar" class="btn-primary">KONFIRMASI PEMBAYARAN</button>
                    <a href="dashboard.php" class="btn-outline">KEMBALI</a>
                </form>
            <?php endif; ?>
        </section>
    </main>

</body>
</html>