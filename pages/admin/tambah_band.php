<?php
session_start();
require_once '../../koneksi.php';

// Ambil data band dari database untuk ditampilkan di tabel
$query_band = mysqli_query($conn, "SELECT * FROM band ORDER BY id_band ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Band - Motuna Motion</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../Assets/css/admin.css">
</head>
<body>

  <?php 
  // Opsional: aktifkan baris di bawah jika Anda menyimpan navbar admin di folder layout/
  // include '../../layout/navbar_admin.php'; 
  ?>

  <main class="container">
    <h1 class="page-title">KELOLA BAND</h1>

    <!-- Card Form Tambah Band -->
    <section class="panel-box form-section">
      <h2 class="section-title">TAMBAH BAND</h2>

      <form action="../../proses/band.php" method="POST" class="band-form">
        <div class="form-grid">
          <div class="form-group">
            <label for="nama_band">NAMA BAND</label>
            <input 
              type="text" 
              id="nama_band" 
              name="nama_band" 
              placeholder="Efek Rumah Kaca" 
              required
            >
          </div>

          <div class="form-group">
            <label for="genre">GENRE MUSIK</label>
            <input 
              type="text" 
              id="genre" 
              name="genre" 
              placeholder="Indie Rock / Indie Pop" 
              required
            >
          </div>

          <div class="form-group">
            <label for="no_manager">NO. MANAGER</label>
            <input 
              type="tel" 
              id="no_manager" 
              name="no_manager" 
              placeholder="0882-xxxx-xxxx" 
              required
            >
          </div>

          <div class="form-group">
            <label for="jam_tampil">JAM TAMPIL</label>
            <input 
              type="time" 
              id="jam_tampil" 
              name="jam_tampil" 
              required
            >
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" name="simpan" class="btn-submit">SIMPAN</button>
        </div>
      </form>
    </section>

    <!-- Card Tabel Daftar Band -->
    <section class="panel-box table-section">
      <div class="table-responsive">
        <table class="band-table">
          <thead>
            <tr>
              <th>NAMA BAND</th>
              <th>GENRE MUSIK</th>
              <th>NO. MANAGER</th>
              <th>JAM TAMPIL</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($query_band && mysqli_num_rows($query_band) > 0) : ?>
              <?php while ($row = mysqli_fetch_assoc($query_band)) : ?>
                <tr>
                  <td><?= htmlspecialchars($row['nama_band']); ?></td>
                  <td><?= htmlspecialchars($row['genre']); ?></td>
                  <td><?= htmlspecialchars($row['no_manager']); ?></td>
                  <td><?= date('H:i', strtotime($row['jam_tampil'])) . ' WIB'; ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else : ?>
              <tr>
                <td colspan="4" class="empty-row">Belum ada data band yang ditambahkan.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

</body>
</html>