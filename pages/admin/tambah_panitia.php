<?php
session_start();
require_once __DIR__ . '/../../koneksi.php';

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

    <style>
        /* Styling tombol aksi & modal edit */
        .aksi-group {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .btn-edit-panitia {
            background-color: #144799;
            color: #ffffff;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: "Poppins", sans-serif;
            transition: background-color 0.2s ease;
        }
        .btn-edit-panitia:hover {
            background-color: #0e3575;
        }        .btn-hapus-panitia {
            background-color: #dc2626;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-hapus-panitia:hover {
            background-color: #b91c1c;
        }

        /* Modal Overlay */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .modal-overlay.show {
            display: flex;
        }
        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .modal-header h3 {
            margin: 0;
            color: #144799;
            font-size: 18px;
        }
        .modal-close {
            background: none;
            border: none;
            font-size: 20px;
            color: #64748b;
            cursor: pointer;
        }
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-batal {
            background: #e2e8f0;
            color: #334155;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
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
                <i class="fas fa-user-plus"></i> Data Peserta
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
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if ($query_panitia && mysqli_num_rows($query_panitia) > 0) : ?>
                                <?php while ($row = mysqli_fetch_assoc($query_panitia)) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['id_panitia']); ?></td>
                                        <td><strong><?= htmlspecialchars($row['nama_panitia']); ?></strong></td>
                                        <td><?= htmlspecialchars($row['email']); ?></td>
                                        <td><?= htmlspecialchars($row['jabatan']); ?></td>
                                        <td><?= htmlspecialchars($row['divisi']); ?></td>
                                        <td>
                                            <div class="aksi-group">
                                                <button type="button"
                                                        class="btn-edit-panitia"
                                                        onclick='openEditModal(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>

                                                <a href="../../proses/hapus_panitia.php?id=<?= urlencode($row['id_panitia']); ?>"
                                                   onclick="return confirm('Yakin ingin menghapus panitia <?= htmlspecialchars($row['nama_panitia'], ENT_QUOTES); ?>?');"
                                                   class="btn-hapus-panitia">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 24px;">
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

<!-- MODAL EDIT PANITIA -->
<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Edit Data Panitia</h3>
            <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>

        <form action="../../proses/edit_panitia.php" method="POST">
            <input type="hidden" name="id_panitia" id="edit_id_panitia">

            <div class="form-group" style="margin-bottom: 14px;">
                <label for="edit_nama_panitia">NAMA PANITIA</label>
                <input type="text" id="edit_nama_panitia" name="nama_panitia" maxlength="35" required>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label for="edit_email">EMAIL</label>
                <input type="email" id="edit_email" name="email" maxlength="35" required>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label for="edit_jabatan">JABATAN</label>
                <select id="edit_jabatan" name="jabatan" required>
                    <option value="Ketua Pelaksana">Ketua Pelaksana</option>
                    <option value="Ketua Divisi">Ketua Divisi</option>
                    <option value="Anggota">Anggota</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label for="edit_divisi">DIVISI</label>
                <select id="edit_divisi" name="divisi" required>
                    <option value="Acara">Acara</option>
                    <option value="Humas">Humas</option>
                    <option value="Logistik">Logistik</option>
                    <option value="PDDD">PDDD</option>
                    <option value="-">-</option>
                </select>
            </div>

            <div class="form-group">
                <label for="edit_password">PASSWORD BARU (Kosongkan jika tidak diubah)</label>
                <input type="password" id="edit_password" name="password" placeholder="Opsional (maks 8 karakter)" maxlength="8">
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="closeEditModal()">Batal</button>
                <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(data) {
    document.getElementById('edit_id_panitia').value = data.id_panitia || '';
    document.getElementById('edit_nama_panitia').value = data.nama_panitia || '';
    document.getElementById('edit_email').value = data.email || '';
    document.getElementById('edit_jabatan').value = data.jabatan || '';
    document.getElementById('edit_divisi').value = data.divisi || '';
    document.getElementById('edit_password').value = '';

    document.getElementById('editModal').classList.add('show');
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('show');
}
</script>

</body>
</html>