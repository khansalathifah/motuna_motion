<?php
session_start();
require_once '../../koneksi.php';

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../auth/login_pengguna.php");
    exit;
}

$id_peserta = $_SESSION['id_peserta'];

// 1. Ambil daftar kendaraan milik peserta ini
$query_kendaraan = mysqli_query($conn, "
    SELECT k.*, kk.nama_kategori 
    FROM kendaraan k
    LEFT JOIN kategori_kendaraan kk ON k.id_kategori = kk.id_kategori
    WHERE k.id_peserta = '$id_peserta' 
    ORDER BY k.kode_kendaraan ASC
");

// 2. Ambil daftar kategori kendaraan dari database
$query_kategori = mysqli_query($conn, "SELECT * FROM kategori_kendaraan ORDER BY id_kategori ASC");

// 3. Cek mode EDIT KENDARAAN
$edit_kendaraan = null;
if (isset($_GET['edit_kendaraan'])) {
    $kode_edit = mysqli_real_escape_string($conn, $_GET['edit_kendaraan']);
    $q_edit = mysqli_query($conn, "
        SELECT * FROM kendaraan 
        WHERE kode_kendaraan = '$kode_edit' AND id_peserta = '$id_peserta'
    ");
    $edit_kendaraan = mysqli_fetch_assoc($q_edit);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan - Motuna Motion</title>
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
        }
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
        }
        .retro-table td {
            padding: 10px 12px;
            border-bottom: 1.5px solid rgba(13, 71, 161, 0.25);
            font-weight: 600;
            vertical-align: middle;
        }
        .action-btns { display: flex; gap: 6px; }
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-edit {
            background-color: var(--gold-bg);
            color: var(--royal-blue);
            border: 1.5px solid var(--royal-blue);
        }
        .btn-delete {
            background-color: var(--danger-red);
            color: var(--white);
            border: 1.5px solid var(--danger-red);
        }
        .alert-box {
            background-color: var(--royal-blue);
            color: var(--white);
            padding: 12px 18px;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <a href="../../index.php" class="nav-brand">MOTUNA MOTION</a>
            <nav class="nav-links">
                <a href="dashboard.php">DASHBOARD</a>
                <a href="kendaraan.php" class="active-link">KENDARAAN</a>
                <a href="pembayaran.php">PEMBAYARAN</a>
                <a href="../../proses/logout.php">LOGOUT</a>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <h1 class="page-title">MANAJEMEN KENDARAAN PAMERAN</h1>

        <?php if (isset($_SESSION['pesan'])): ?>
            <div class="alert-box">
                <?= htmlspecialchars($_SESSION['pesan']); ?>
            </div>
            <?php unset($_SESSION['pesan']); ?>
        <?php endif; ?>

        <section class="retro-box" id="section-kendaraan">
            <h2 class="box-header">
                <span><?= $edit_kendaraan ? 'EDIT DATA KENDARAAN (' . htmlspecialchars($edit_kendaraan['kode_kendaraan']) . ')' : 'FORM MASUKIN KENDARAAN'; ?></span>
            </h2>

            <form action="../../proses/kendaraan.php" method="POST">
                <input type="hidden" name="id_peserta" value="<?= htmlspecialchars($id_peserta); ?>">
                <?php if ($edit_kendaraan): ?>
                    <input type="hidden" name="kode_kendaraan" value="<?= htmlspecialchars($edit_kendaraan['kode_kendaraan']); ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label" for="nama_kendaraan">NAMA KENDARAAN</label>
                    <input type="text" id="nama_kendaraan" name="nama_kendaraan" class="form-control" 
                           placeholder="Beetle" maxlength="40"
                           value="<?= htmlspecialchars($edit_kendaraan['nama_kendaraan'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="merek">MEREK</label>
                    <input type="text" id="merek" name="merek" class="form-control" 
                           placeholder="Volkswagen" maxlength="30"
                           value="<?= htmlspecialchars($edit_kendaraan['merek'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tahun_produksi">TAHUN PRODUKSI</label>
                    <input type="number" id="tahun_produksi" name="tahun_produksi" class="form-control" 
                           placeholder="1971" min="1900" max="2026" 
                           value="<?= htmlspecialchars($edit_kendaraan['tahun_produksi'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="id_kategori">KATEGORI KENDARAAN</label>
                    <select id="id_kategori" name="id_kategori" class="form-control" required>
                        <?php while ($kat = mysqli_fetch_assoc($query_kategori)): ?>
                            <option value="<?= htmlspecialchars($kat['id_kategori']); ?>"
                                <?= ($edit_kendaraan['id_kategori'] ?? 'KAT002') === $kat['id_kategori'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jenis_kendaraan">JENIS KENDARAAN</label>
                    <input type="text" id="jenis_kendaraan" name="jenis_kendaraan" class="form-control" 
                           placeholder="Contoh: VW Kodok / Roda Empat / Motor Klasik" maxlength="25"
                           value="<?= htmlspecialchars($edit_kendaraan['jenis_kendaraan'] ?? ''); ?>" required>
                </div>

                <div class="btn-group">
                    <?php if ($edit_kendaraan): ?>
                        <button type="submit" name="update_kendaraan" class="btn-primary">UPDATE KENDARAAN</button>
                        <a href="kendaraan.php" class="btn-outline">BATAL EDIT</a>
                    <?php else: ?>
                        <button type="submit" name="simpan_kendaraan" class="btn-primary">SIMPAN KENDARAAN</button>
                    <?php endif; ?>
                </div>
            </form>

            <!-- Tabel Daftar Kendaraan Terdaftar -->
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
                                <th>Kategori</th>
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
                                        <td><?= htmlspecialchars($knd['nama_kategori'] ?? '-'); ?></td>
                                        <td><?= htmlspecialchars($knd['jenis_kendaraan']); ?></td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="kendaraan.php?edit_kendaraan=<?= urlencode($knd['kode_kendaraan']); ?>" 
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
                                    <td colspan="7" style="text-align: center; padding: 14px;">
                                        Belum ada kendaraan yang didaftarkan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

</body>
</html>