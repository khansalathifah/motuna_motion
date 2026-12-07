
<?php
session_start();
require_once '../../koneksi.php';

// Ambil data panitia dari database
$query_panitia = mysqli_query($conn, "
    SELECT * FROM panitia
    ORDER BY id_panitia ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Panitia - Motuna Motion</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../Assets/css/admin.css">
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
            <a href="dashboard.php">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>

            <a href="tambah_band.php">
                <i class="fas fa-music"></i> Tambah Band
            </a>

            <a href="data_peserta.php">
                <i class="fas fa-user-plus"></i>
                Data Peserta
            </a>

            <a href="tambah_panitia.php" class="active">
                <i class="fas fa-users-cog"></i> Tambah Panitia
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a href="../../proses/logout.php"
               onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Kelola Panitia</h2>
                <p>Tambahkan dan atur data panitia Motuna Motion.</p>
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

            <!-- FORM TAMBAH PANITIA -->
            <section class="panel-box form-section" style="margin-bottom: 0;">

                <h3 class="section-title">TAMBAH PANITIA</h3>

                <form action="../../proses/panitia.php" method="POST">

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="nama_panitia">NAMA PANITIA</label>
                            <input type="text"
                                   id="nama_panitia"
                                   name="nama_panitia"
                                   placeholder="Nama Panitia"
                                   maxlength="35"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="email">EMAIL</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   placeholder="nama@email.com"
                                   maxlength="35"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="jabatan">JABATAN</label>
                            <select id="jabatan" name="jabatan" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Ketua Pelaksana">Ketua Pelaksana</option>
                                <option value="Ketua Divisi">Ketua Divisi</option>
                                <option value="Anggota">Anggota</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="divisi">DIVISI</label>
                            <select id="divisi" name="divisi" required>
                                <option value="">-- Pilih Divisi --</option>
                                <option value="Acara">Acara</option>
                                <option value="Humas">Humas</option>
                                <option value="Logistik">Logistik</option>
                                <option value="PDDD">PDDD</option>
                                <option value="-">-</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="password">PASSWORD</label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Masukkan password"
                                   maxlength="8"
                                   required>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit" name="simpan" class="btn-submit">
                            SIMPAN
                        </button>
                    </div>

                </form>
            </section>

            <!-- DAFTAR PANITIA -->
            <section class="panel-box form-section band-list-section">

                <div class="section-header">
                    <div>
                        <h3 class="section-title">DAFTAR PANITIA</h3>
                        <p>Rekapan panitia yang telah terdaftar.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>id_panitia</th>
                                <th>nama_panitia</th>
                                <th>email</th>
                                <th>jabatan</th>
                                <th>divisi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if ($query_panitia && mysqli_num_rows($query_panitia) > 0) : ?>
                                <?php while ($row = mysqli_fetch_assoc($query_panitia)) : ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($row['id_panitia']); ?>
                                        </td>

                                        <td>
                                            <strong><?= htmlspecialchars($row['nama_panitia']); ?></strong>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['email']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['jabatan']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['divisi']); ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>

                            <?php else : ?>

                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 24px;">
                                        Belum ada data panitia yang ditambahkan.
                                    </td>
                                </tr>

                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </section>

        </div>
    </main>
</div>

</body>
</html>
