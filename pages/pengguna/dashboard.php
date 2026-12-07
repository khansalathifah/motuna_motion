<?php
session_start();
require_once '../../koneksi.php';

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../auth/login_pengguna.php");
    exit;
}

$id_peserta = $_SESSION['id_peserta'];

// 1. Ambil data lengkap peserta, pendaftaran, transaksi, dan tiket
$query_data = mysqli_query($conn, "
    SELECT 
        pp.*,
        p.kode_pendaftaran, p.status_pendaftaran,
        t.id_transaksi, t.status_bayar, t.total_pembayaran, t.kode_metode,
        tk.jenis_tiket, tk.harga_tiket
    FROM peserta_pameran pp
    LEFT JOIN pendaftaran p ON pp.id_peserta = p.id_peserta
    LEFT JOIN transaksi t ON p.kode_pendaftaran = t.kode_pendaftaran
    LEFT JOIN tiket tk ON t.id_transaksi = tk.id_transaksi
    WHERE pp.id_peserta = '$id_peserta'
");
$data = mysqli_fetch_assoc($query_data);

// 2. Ambil daftar kendaraan milik peserta ini
$query_kendaraan = mysqli_query($conn, "
    SELECT * FROM kendaraan 
    WHERE id_peserta = '$id_peserta' 
    ORDER BY kode_kendaraan ASC
");

// 3. Cek apakah sedang dalam mode EDIT KENDARAAN
$edit_kendaraan = null;
if (isset($_GET['edit_kendaraan'])) {
    $kode_edit = mysqli_real_escape_string($conn, $_GET['edit_kendaraan']);
    $q_edit = mysqli_query($conn, "
        SELECT * FROM kendaraan 
        WHERE kode_kendaraan = '$kode_edit' AND id_peserta = '$id_peserta'
    ");
    $edit_kendaraan = mysqli_fetch_assoc($q_edit);
}

// 4. Ambil data metode pembayaran
$query_metode = mysqli_query($conn, "SELECT * FROM metode_pembayaran");

// Status pembayaran untuk ditampilkan
$status_tampil = $data['status_bayar'] ?? 'Belum Dibayar';
if ($status_tampil === 'Pending') {
    $status_tampil = 'Menunggu Verifikasi';
}

$total_biaya = $data['harga_tiket'] ?? 80000;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Peserta Pameran - Motuna Motion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold-bg: #ECC132;
            --royal-blue: #0D47A1;
            --royal-blue-hover: #083378;
            --danger-red: #B71C1C;
            --danger-red-hover: #8E1313;
            --page-bg: #F8F9FA;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--page-bg);
            color: var(--royal-blue);
            line-height: 1.5;
        }

        /* Navbar */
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
            gap: 28px;
            align-items: center;
        }

        .nav-links a {
            font-weight: 700;
            font-size: 0.88rem;
            color: var(--royal-blue);
            text-decoration: none;
            text-transform: uppercase;
        }

        .nav-links a.active-bold {
            font-weight: 800;
        }

        .nav-links a:hover {
            opacity: 0.75;
        }

        /* Main Container */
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

        /* Retro Card Box */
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

        /* Form Elements */
        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 0.3px;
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

        .form-control::placeholder {
            color: rgba(13, 71, 161, 0.55);
            font-weight: 500;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(13, 71, 161, 0.25);
        }

        /* Custom File Input Box */
        .file-upload-wrapper {
            background-color: var(--white);
            border: 2px solid var(--royal-blue);
            padding: 8px 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .file-upload-wrapper input[type="file"] {
            font-family: inherit;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--royal-blue);
            width: 100%;
        }

        .file-upload-wrapper input[type="file"]::file-selector-button {
            background-color: var(--royal-blue);
            color: var(--white);
            border: none;
            padding: 6px 14px;
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            margin-right: 12px;
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 6px;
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
            transition: background-color 0.2s;
        }

        .btn-primary:hover {
            background-color: var(--royal-blue-hover);
        }

        .btn-outline {
            background-color: var(--white);
            color: var(--royal-blue);
            border: 2px solid var(--royal-blue);
            padding: 11px 20px;
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline:hover {
            background-color: #eef3fb;
        }

        .btn-wide {
            min-width: 340px;
        }

        /* Vehicle Table Styling */
        .vehicle-list-wrapper {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1.5px solid rgba(13, 71, 161, 0.65);
        }

        .sub-header {
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 12px;
            letter-spacing: 0.4px;
        }

        .table-responsive {
            overflow-x: auto;
            background-color: var(--white);
            border: 2px solid var(--royal-blue);
        }

        .retro-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.85rem;
        }

        .retro-table th {
            background-color: var(--royal-blue);
            color: var(--white);
            padding: 10px 12px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .retro-table td {
            padding: 10px 12px;
            border-bottom: 1.5px solid rgba(13, 71, 161, 0.25);
            font-weight: 600;
            vertical-align: middle;
        }

        .retro-table tr:last-child td {
            border-bottom: none;
        }

        .action-btns {
            display: flex;
            gap: 6px;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-edit {
            background-color: var(--gold-bg);
            color: var(--royal-blue);
            border: 1.5px solid var(--royal-blue);
        }

        .btn-edit:hover {
            background-color: #dfB324;
        }

        .btn-delete {
            background-color: var(--danger-red);
            color: var(--white);
            border: 1.5px solid var(--danger-red);
        }

        .btn-delete:hover {
            background-color: var(--danger-red-hover);
        }

        /* Status Peserta Grid */
        .status-section {
            margin-bottom: 30px;
        }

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
            font-size: 0.98rem;
            font-weight: 700;
            margin-top: 6px;
        }

        /* Total Biaya Box */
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

        /* Alert Notification */
        .alert-box {
            background-color: var(--royal-blue);
            color: var(--white);
            padding: 12px 18px;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        @media (max-width: 640px) {
            .status-grid {
                grid-template-columns: 1fr;
            }
            .btn-wide {
                width: 100%;
                min-width: unset;
            }
            .retro-box {
                padding: 22px 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <div class="nav-container">
            <a href="../../index.php" class="nav-brand">MOTUNA MOTION</a>
            <nav class="nav-links">
                <a href="../../index.php">BERANDA</a>
                <a href="../../proses/logout.php" class="active-bold">LOGOUT</a>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <h1 class="page-title">PORTAL PESERTA PAMERAN</h1>

        <!-- Notifikasi Sukses / Error -->
        <?php if (isset($_SESSION['pesan'])): ?>
            <div class="alert-box">
                <?= htmlspecialchars($_SESSION['pesan']); ?>
            </div>
            <?php unset($_SESSION['pesan']); ?>
        <?php endif; ?>

        <!-- 1. FORM DAFTAR PAMERAN -->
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
                    <select id="jenis_tiket" name="jenis_tiket" class="form-control" required>
                        <option value="" disabled <?= empty($data['jenis_tiket']) ? 'selected' : ''; ?>>Pilih Satu</option>
                        <option value="REG" <?= ($data['jenis_tiket'] ?? '') === 'REG' ? 'selected' : ''; ?>>REG — Rp 80.000</option>
                        <option value="VIP" <?= ($data['jenis_tiket'] ?? '') === 'VIP' ? 'selected' : ''; ?>>VIP — Rp 150.000</option>
                    </select>
                </div>

                <button type="submit" name="simpan_peserta" class="btn-primary btn-wide">DAFTAR SEKARANG</button>
            </form>
        </section>

        <!-- 2. STATUS PESERTA -->
        <section class="status-section">
            <h2 class="page-title" style="font-size: 1.45rem; margin-bottom: 14px;">STATUS PESERTA</h2>
            <div class="status-grid">
                <div class="status-card">
                    <div class="status-label">NOMOR SLOT</div>
                    <div class="slot-number">#<?= htmlspecialchars($data['id_peserta']); ?></div>
                </div>
                <div class="status-card">
                    <div class="status-label">STATUS PEMBAYARAN</div>
                    <div class="payment-status-text"><?= htmlspecialchars($status_tampil); ?></div>
                </div>
            </div>
        </section>

        <!-- 3. FORM MASUKIN / EDIT KENDARAAN & DAFTAR KENDARAAN -->
        <section class="retro-box" id="section-kendaraan">
            <h2 class="box-header">
                <span><?= $edit_kendaraan ? 'EDIT DATA KENDARAAN (' . htmlspecialchars($edit_kendaraan['kode_kendaraan']) . ')' : 'FORM MASUKIN KENDARAAN'; ?></span>
            </h2>

            <form action="../../proses/kendaraan.php" method="POST">
                <input type="hidden" name="id_peserta" value="<?= htmlspecialchars($data['id_peserta']); ?>">
                <?php if ($edit_kendaraan): ?>
                    <input type="hidden" name="kode_kendaraan" value="<?= htmlspecialchars($edit_kendaraan['kode_kendaraan']); ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label" for="nama_kendaraan">NAMA KENDARAAN</label>
                    <input type="text" id="nama_kendaraan" name="nama_kendaraan" class="form-control" 
                           placeholder="Beetle" 
                           value="<?= htmlspecialchars($edit_kendaraan['nama_kendaraan'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="merek">MEREK</label>
                    <input type="text" id="merek" name="merek" class="form-control" 
                           placeholder="Volkswagen" 
                           value="<?= htmlspecialchars($edit_kendaraan['merek'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tahun_produksi">TAHUN PRODUKSI</label>
                    <input type="number" id="tahun_produksi" name="tahun_produksi" class="form-control" 
                           placeholder="1971" min="1900" max="2026" 
                           value="<?= htmlspecialchars($edit_kendaraan['tahun_produksi'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jenis_kendaraan">JENIS KENDARAAN</label>
                    <?php $jenis_terpilih = $edit_kendaraan['jenis_kendaraan'] ?? 'Roda Dua'; ?>
                    <select id="jenis_kendaraan" name="jenis_kendaraan" class="form-control" required>
                        <option value="Roda Dua" <?= $jenis_terpilih === 'Roda Dua' ? 'selected' : ''; ?>>Roda Dua</option>
                        <option value="Roda Empat" <?= $jenis_terpilih === 'Roda Empat' ? 'selected' : ''; ?>>Roda Empat</option>
                        <option value="Lainnya" <?= $jenis_terpilih === 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                    </select>
                </div>

                <div class="btn-group">
                    <?php if ($edit_kendaraan): ?>
                        <button type="submit" name="update_kendaraan" class="btn-primary">UPDATE KENDARAAN</button>
                        <a href="dashboard.php#section-kendaraan" class="btn-outline">BATAL EDIT</a>
                    <?php else: ?>
                        <button type="submit" name="simpan_kendaraan" class="btn-primary">SIMPAN KENDARAAN</button>
                    <?php endif; ?>
                </div>
            </form>

            <!-- Tabel Daftar Kendaraan Terdaftar (Edit & Delete) -->
            <div class="vehicle-list-wrapper">
                <div class="sub-header">DAFTAR KENDARAAN TERDAFTAR</div>
                <div class="table-responsive">
                    <table class="retro-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kendaraan</th>
                                <th>Merek</th>
                                <th>Tahun</th>
                                <th>Jenis</th>
                                <th style="width: 135px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($query_kendaraan) > 0): ?>
                                <?php while ($knd = mysqli_fetch_assoc($query_kendaraan)): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($knd['kode_kendaraan']); ?></strong></td>
                                        <td><?= htmlspecialchars($knd['nama_kendaraan']); ?></td>
                                        <td><?= htmlspecialchars($knd['merek']); ?></td>
                                        <td><?= htmlspecialchars($knd['tahun_produksi']); ?></td>
                                        <td><?= htmlspecialchars($knd['jenis_kendaraan']); ?></td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="dashboard.php?edit_kendaraan=<?= urlencode($knd['kode_kendaraan']); ?>#section-kendaraan" 
                                                   class="btn-sm btn-edit">Edit</a>
                                                <a href="../../proses/kendaraan.php?hapus=<?= urlencode($knd['kode_kendaraan']); ?>" 
                                                   class="btn-sm btn-delete"
                                                   onclick="return confirm('Yakin ingin menghapus kendaraan <?= htmlspecialchars($knd['merek'] . ' ' . $knd['nama_kendaraan']); ?>?');">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 14px;">
                                        Belum ada kendaraan yang didaftarkan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 4. PEMBAYARAN PENDAFTARAN -->
        <section class="retro-box">
            <h2 class="box-header">PEMBAYARAN PENDAFTARAN</h2>
            <form action="../../proses/pembayaran.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_transaksi" value="<?= htmlspecialchars($data['id_transaksi']); ?>">
                <input type="hidden" name="total_pembayaran" id="input_total_pembayaran" value="<?= $total_biaya; ?>">

                <div class="total-fee-box">
                    <span class="total-fee-label">TOTAL BIAYA DAFTAR</span>
                    <span class="total-fee-amount" id="tampil_biaya">
                        Rp <?= number_format($total_biaya, 0, ',', '.'); ?>
                    </span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="kode_metode">PILIHAN REKENING TRANSFER</label>
                    <select id="kode_metode" name="kode_metode" class="form-control" required>
                        <?php while ($metode = mysqli_fetch_assoc($query_metode)): ?>
                            <option value="<?= htmlspecialchars($metode['kode_metode']); ?>"
                                <?= ($data['kode_metode'] ?? '') === $metode['kode_metode'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($metode['nama_metode']); ?> — 8820-1928-44 (a.n. Motuna Motion)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bukti_bayar">UPLOAD BUKTI BAYAR</label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/*,.pdf" required>
                    </div>
                </div>

                <button type="submit" name="konfirmasi_bayar" class="btn-primary">KONFIRMASI BAYAR</button>
            </form>
        </section>

    </main>

    <!-- Script otomatis ubah tampilan Total Biaya saat dropdown VIP/REG diganti -->
    <script>
        const selectTiket = document.getElementById('jenis_tiket');
        const tampilBiaya = document.getElementById('tampil_biaya');
        const inputTotal  = document.getElementById('input_total_pembayaran');

        selectTiket.addEventListener('change', function() {
            let harga = 80000;
            if (this.value === 'VIP') {
                harga = 150000;
            }
            tampilBiaya.textContent = 'Rp ' + harga.toLocaleString('id-ID');
            inputTotal.value = harga;
        });
    </script>

</body>
</html>