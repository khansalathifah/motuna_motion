<?php
session_start();
require_once __DIR__ . '/../../koneksi.php';

if (!isset($_SESSION['login_peserta']) || $_SESSION['login_peserta'] !== true) {
    header("Location: ../auth/login_pengguna.php");
    exit();
}

$id_peserta = $_SESSION['id_peserta'];

// Ambil data lengkap peserta, pendaftaran, transaksi, tiket, dan festival
$query_data = mysqli_query($conn, "
    SELECT 
        pp.*,
        f.nama_festival, f.tgl_festival, f.lokasi_festival,
        p.kode_pendaftaran, p.status_pendaftaran,
        t.id_transaksi, t.status_bayar, t.total_pembayaran, t.kode_metode, t.tgl_trx,
        tk.id_tiket, tk.jenis_tiket, tk.harga_tiket
    FROM peserta_pameran pp
    LEFT JOIN festival f ON pp.id_festival = f.id_festival
    LEFT JOIN pendaftaran p ON pp.id_peserta = p.id_peserta
    LEFT JOIN transaksi t ON p.kode_pendaftaran = t.kode_pendaftaran
    LEFT JOIN tiket tk ON t.id_transaksi = tk.id_transaksi
    WHERE pp.id_peserta = '$id_peserta'
");
$data = mysqli_fetch_assoc($query_data);

$status_bayar = $data['status_bayar'] ?? 'Belum Dibayar';
$status_tampil = ($status_bayar === 'Pending') ? 'Menunggu Verifikasi' : $status_bayar;

// Kunci tiket jika sudah dibayar (Selesai atau sedang Menunggu Verifikasi/Pending)
$sudah_bayar = in_array($status_bayar, ['Selesai', 'Pending']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - Motuna Motion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold-bg: #ECC132;
            --royal-blue: #0D47A1;
            --royal-blue-hover: #083378;
            --success-green: #1B5E20;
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
            letter-spacing: -0.3px;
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

        .form-control:disabled {
            background-color: #e2e8f0;
            color: #475569;
            cursor: not-allowed;
            opacity: 0.85;
        }
        .lock-note {
            display: block;
            margin-top: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #b91c1c;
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
        .btn-wide { min-width: 340px; }

        /* Status Grid */
        .status-section { margin-bottom: 30px; }
        .status-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .status-card {
            background-color: var(--gold-bg);
            border: 3px solid var(--royal-blue);
            padding: 20px 24px;
        }
        .status-label {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .slot-number {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.2;
        }
        .payment-status-text {
            font-size: 1.05rem;
            font-weight: 800;
            margin-top: 6px;
        }
        .badge-selesai {
            display: inline-block;
            background-color: var(--success-green);
            color: var(--white);
            padding: 3px 10px;
            font-size: 0.85rem;
        }

        /* E-Tiket Styling */
        .ticket-box {
            background-color: var(--white);
            border: 3px solid var(--royal-blue);
            margin-bottom: 30px;
            position: relative;
        }
        .ticket-header {
            background-color: var(--royal-blue);
            color: var(--white);
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ticket-header h3 {
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .ticket-badge {
            background-color: var(--gold-bg);
            color: var(--royal-blue);
            padding: 4px 12px;
            font-weight: 800;
            font-size: 0.8rem;
        }
        .ticket-body {
            padding: 22px 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            border-bottom: 2px dashed var(--royal-blue);
        }
        .ticket-item span {
            display: block;
            font-size: 0.7rem;
            font-weight: 800;
            opacity: 0.75;
            text-transform: uppercase;
        }
        .ticket-item strong {
            font-size: 0.98rem;
            font-weight: 800;
        }
        .ticket-footer {
            background-color: #eef3fb;
            padding: 12px 24px;
            font-size: 0.78rem;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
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
            .status-grid, .ticket-body { grid-template-columns: 1fr; }
            .btn-wide { width: 100%; min-width: unset; }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <a href="../../index.php" class="nav-brand">MOTUNA MOTION</a>
            <nav class="nav-links">
                <a href="dashboard.php" class="active-link">DASHBOARD</a>
                <a href="kendaraan.php">KENDARAAN</a>
                <a href="pembayaran.php">PEMBAYARAN</a>
                <a href="../../proses/logout.php">LOGOUT</a>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <h1 class="page-title">PORTAL PESERTA PAMERAN</h1>

        <?php if (isset($_SESSION['pesan'])): ?>
            <div class="alert-box">
                <?= htmlspecialchars($_SESSION['pesan']); ?>
            </div>
            <?php unset($_SESSION['pesan']); ?>
        <?php endif; ?>

        <!-- 1. STATUS PESERTA -->
        <section class="status-section">
            <h2 class="page-title" style="font-size: 1.35rem; margin-bottom: 14px;">STATUS PESERTA</h2>
            <div class="status-grid">
                <div class="status-card">
                    <div class="status-label">NOMOR SLOT</div>
                    <div class="slot-number">#<?= htmlspecialchars($data['id_peserta']); ?></div>
                </div>
                <div class="status-card">
                    <div class="status-label">STATUS PEMBAYARAN</div>
                    <div class="payment-status-text">
                        <?php if ($status_bayar === 'Selesai'): ?>
                            <span class="badge-selesai">SELESAI (TERVERIFIKASI)</span>
                        <?php else: ?>
                            <?= htmlspecialchars($status_tampil); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. TIKET PESERTA (MUNCUL JIKA PEMBAYARAN SUDAH SELESAI / TERVERIFIKASI) -->
        <?php if ($status_bayar === 'Selesai'): ?>
            <section class="ticket-box">
                <div class="ticket-header">
                    <h3>E-TIKET PESERTA PAMERAN</h3>
                    <span class="ticket-badge">TIKET #<?= str_pad($data['id_tiket'], 4, '0', STR_PAD_LEFT); ?> — <?= htmlspecialchars($data['jenis_tiket']); ?></span>
                </div>
                <div class="ticket-body">
                    <div class="ticket-item">
                        <span>NAMA PESERTA / PJ</span>
                        <strong><?= htmlspecialchars($data['nama_pj']); ?></strong>
                    </div>
                    <div class="ticket-item">
                        <span>ASAL KOMUNITAS</span>
                        <strong><?= htmlspecialchars($data['nama_komunitas']); ?></strong>
                    </div>
                    <div class="ticket-item">
                        <span>ACARA & LOKASI</span>
                        <strong><?= htmlspecialchars($data['nama_festival'] ?? 'Motuna Motion Vol 1'); ?> (<?= htmlspecialchars($data['lokasi_festival'] ?? 'Laswi Heritage'); ?>)</strong>
                    </div>
                    <div class="ticket-item">
                        <span>TANGGAL ACARA</span>
                        <strong><?= htmlspecialchars($data['tgl_festival'] ?? '2026-12-26'); ?></strong>
                    </div>
                    <div class="ticket-item">
                        <span>KODE PENDAFTARAN / TRANSAKSI</span>
                        <strong><?= htmlspecialchars($data['kode_pendaftaran']); ?> / <?= htmlspecialchars($data['id_transaksi']); ?></strong>
                    </div>
                    <div class="ticket-item">
                        <span>TOTAL LUNAS</span>
                        <strong>Rp <?= number_format($data['total_pembayaran'], 0, ',', '.'); ?></strong>
                    </div>
                </div>
                <div class="ticket-footer">
                    <span>SLOT PARKIR PAMERAN: #<?= htmlspecialchars($data['id_peserta']); ?></span>
                    <span>STATUS: VALID & LUNAS</span>
                </div>
            </section>
        <?php endif; ?>

        <!-- 3. FORM DAFTAR PAMERAN -->
        <section class="retro-box">
            <h2 class="box-header">DAFTAR PAMERAN</h2>
            <form action="../../proses/peserta.php" method="POST">
                <input type="hidden" name="id_peserta" value="<?= htmlspecialchars($data['id_peserta']); ?>">
                <input type="hidden" name="id_transaksi" value="<?= htmlspecialchars($data['id_transaksi']); ?>">

                <div class="form-group">
                    <label class="form-label" for="nama_komunitas">ASAL KOMUNITAS</label>
                    <input type="text" id="nama_komunitas" name="nama_komunitas" class="form-control" 
                           placeholder="Contoh: Bandung Classic Riders"
                           value="<?= htmlspecialchars($data['nama_komunitas'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nama_pj">NAMA PESERTA</label>
                    <input type="text" id="nama_pj" name="nama_pj" class="form-control" 
                           placeholder="Contoh: Raka Pratama"
                           value="<?= htmlspecialchars($data['nama_pj'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="no_tlp_peserta">NO. HP</label>
                    <input type="text" id="no_tlp_peserta" name="no_tlp_peserta" class="form-control" 
                           placeholder="0812-3456-7890"
                           value="<?= htmlspecialchars($data['no_tlp_peserta'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jenis_tiket">VIP/REG</label>
                    <select id="jenis_tiket" name="jenis_tiket" class="form-control" <?= $sudah_bayar ? 'disabled' : 'required'; ?>>
                        <option value="" disabled <?= empty($data['jenis_tiket']) ? 'selected' : ''; ?>>Pilih Satu</option>
                        <option value="REG" <?= ($data['jenis_tiket'] ?? '') === 'REG' ? 'selected' : ''; ?>>REG — Rp 80.000</option>
                        <option value="VIP" <?= ($data['jenis_tiket'] ?? '') === 'VIP' ? 'selected' : ''; ?>>VIP — Rp 150.000</option>
                    </select>

                    <?php if ($sudah_bayar): ?>
                        <!-- Kirim nilai lama agar tidak kosong saat form disubmit -->
                        <input type="hidden" name="jenis_tiket" value="<?= htmlspecialchars($data['jenis_tiket'] ?? ''); ?>">
                        <small class="lock-note">* Jenis tiket tidak dapat diubah karena pembayaran sudah diproses/lunas.</small>
                    <?php endif; ?>
                </div>
                <button type="submit" name="simpan_peserta" class="btn-primary btn-wide">
                    <?= ($status_bayar === 'Selesai') ? 'PERBARUI DATA PESERTA' : 'DAFTAR SEKARANG'; ?>
                </button>
            </form>
        </section>

    </main>

</body>
</html>