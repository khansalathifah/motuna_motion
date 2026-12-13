<?php
session_start();
require_once __DIR__ . '/../../koneksi.php';

// Proses update data band
if (isset($_POST['update'])) {
    $id_band = mysqli_real_escape_string($conn, $_POST['id_band']);
    $nama_band = mysqli_real_escape_string($conn, $_POST['nama_band']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $no_manager = mysqli_real_escape_string($conn, $_POST['no_manager']);
    $jam_tampil = mysqli_real_escape_string($conn, $_POST['jam_tampil']);
    $id_panitia = mysqli_real_escape_string($conn, $_POST['id_panitia']);

    $update = mysqli_query($conn, "
        UPDATE band SET
            nama_band = '$nama_band',
            genre = '$genre',
            no_manager = '$no_manager',
            jam_tampil = '$jam_tampil',
            id_panitia = '$id_panitia'
        WHERE id_band = '$id_band'
    ");

    if ($update) {
        echo "<script>
            alert('Data band berhasil diperbarui!');
            window.location.href = 'tambah_band.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Gagal memperbarui data band!');
            window.location.href = 'tambah_band.php';
        </script>";
        exit;
    }
}

// Ambil data band dari database
$query_band = mysqli_query($conn, "
    SELECT 
        band.*,
        panitia.nama_panitia
    FROM band
    LEFT JOIN panitia 
        ON band.id_panitia = panitia.id_panitia
    ORDER BY band.jam_tampil ASC
");

// Ambil data panitia untuk pilihan PJ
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
      <title>Kelola Band - Motuna Motion</title>
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
      <link rel="stylesheet" href="../../Assets/css/admin.css">
  </head>
<body>

<div class="admin-wrapper">
  <!-- SIDEBAR (Menyerupai Dashboard) -->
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
        <i class="fas fa-user-plus"></i>
                Data Peserta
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

  <!-- MAIN CONTENT -->
  <main class="main-content">
    <header class="topbar">
      <div>
        <h2>Kelola Band</h2>
        <p>Tambahkan dan atur jadwal penampilan band Motuna Motion.</p>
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
      <section class="panel-box form-section" style="margin-bottom: 0;">
        <h3 class="section-title">TAMBAH BAND</h3>

        <form action="../../proses/band.php" method="POST">
          <div class="form-grid">
            <div class="form-group">
              <label for="nama_band">NAMA BAND</label>
              <input type="text" id="nama_band" name="nama_band" placeholder="Efek Rumah Kaca" required>
            </div>

            <div class="form-group">
              <label for="genre">GENRE MUSIK</label>
              <input type="text" id="genre" name="genre" placeholder="Indie Rock / Indie Pop" required>
            </div>

            <div class="form-group">
              <label for="no_manager">NO. MANAGER</label>
              <input type="tel" id="no_manager" name="no_manager" placeholder="0882-xxxx-xxxx" required>
            </div>

            <div class="form-group">
              <label for="jam_tampil">JAM TAMPIL</label>
              <input type="time" id="jam_tampil" name="jam_tampil" required>
            </div>
          </div>

          <div class="form-group">
            <label for="id_panitia">PJ PANITIA</label>
            <select id="id_panitia" name="id_panitia" required>
                <option value="">-- Pilih PJ Panitia --</option>

                <?php while ($panitia = mysqli_fetch_assoc($query_panitia)) : ?>
                    <option value="<?= htmlspecialchars($panitia['id_panitia']); ?>">
                        <?= htmlspecialchars($panitia['nama_panitia']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

          <div class="form-actions">
            <button type="submit" name="simpan" class="btn-submit">SIMPAN</button>
          </div>
        </form>
      </section>

      <section class="panel-box form-section band-list-section">

          <div class="section-header">
              <div>
                  <h3 class="section-title">DAFTAR BAND</h3>
                  <p>Rekapan band pengisi acara yang telah terdaftar.</p>
              </div>
          </div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID Band</th>
                <th>Nama Band</th>
                <th>Genre</th>
                <th>No Tlp Manager</th>
                <th>Jam Tampil</th>
                <th>Penanggung Jawab</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody>
            <?php if ($query_band && mysqli_num_rows($query_band) > 0) : ?>

                <?php while ($row = mysqli_fetch_assoc($query_band)) : ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id_band']); ?></td>

                        <td>
                            <strong>
                                <?= htmlspecialchars($row['nama_band']); ?>
                            </strong>
                        </td>

                        <td><?= htmlspecialchars($row['genre']); ?></td>

                        <td><?= htmlspecialchars($row['no_manager']); ?></td>

                        <td>
                            <?= date('H:i', strtotime($row['jam_tampil'])) . ' WIB'; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nama_panitia'] ?? '-'); ?>
                        </td>

                        <td>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <a href="edit_band.php?id=<?= urlencode($row['id_band']); ?>"
                                   class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="../../proses/hapus_band.php?id=<?= urlencode($row['id_band']); ?>"
                                   onclick="return confirm('Yakin ingin menghapus band <?= htmlspecialchars($row['nama_band'], ENT_QUOTES); ?>?');"
                                   class="btn-hapus"
                                   style="background-color: #dc2626; color: #fff; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </div>
                        </td>                    
                      </tr>

                <?php endwhile; ?>

            <?php else : ?>

                <tr>
                    <td colspan="7" style="text-align: center; padding: 24px;">
                        Belum ada data band yang ditambahkan.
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