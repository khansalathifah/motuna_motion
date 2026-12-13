<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_band  = trim($_POST['nama_band']);
    $genre      = trim($_POST['genre']);
    $no_manager = trim($_POST['no_manager']);
    $jam_tampil = trim($_POST['jam_tampil']);


    // 1. Generate ID Band otomatis (BND01, BND02, dst.)
    $q_id = mysqli_query($conn, "
        SELECT MAX(CAST(SUBSTRING(id_band, 4) AS UNSIGNED)) AS max_id
        FROM band
    ");

    $data_id = mysqli_fetch_assoc($q_id);
    $urutan = (int) $data_id['max_id'] + 1;

    $id_band = "BND" . str_pad($urutan, 2, "0", STR_PAD_LEFT);

    // 2. Ambil id_festival otomatis dari tabel festival (MTN01)
    $q_fest      = mysqli_query($conn, "SELECT id_festival FROM festival LIMIT 1");
    $data_fest   = mysqli_fetch_assoc($q_fest);
    $id_festival = $data_fest ? $data_fest['id_festival'] : 'MTN01';

    // 3. Ambil id_panitia dari session admin yang login (dengan fallback jika session berbeda)
// BENAR (mengambil dari dropdown yang dipilih di form)
        $id_panitia = mysqli_real_escape_string($conn, $_POST['id_panitia']);    if (!$id_panitia) {
        $q_panitia    = mysqli_query($conn, "SELECT id_panitia FROM panitia LIMIT 1");
        $data_panitia = mysqli_fetch_assoc($q_panitia);
        $id_panitia   = $data_panitia['id_panitia'] ?? '';
    }

    // 4. Simpan ke database menggunakan Prepared Statement
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO band (id_band, nama_band, genre, no_manager, jam_tampil, id_festival, id_panitia) 
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $id_band,
        $nama_band,
        $genre,
        $no_manager,
        $jam_tampil,
        $id_festival,
        $id_panitia
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: ../pages/admin/tambah_band.php?status=sukses");
        exit;
    } else {
        $error = addslashes(mysqli_error($conn));
        mysqli_stmt_close($stmt);
        echo "<script>
                alert('Gagal menyimpan data band: {$error}');
                window.location.href = '../pages/admin/tambah_band.php';
              </script>";
        exit;
    }
} else {
    header("Location: ../pages/admin/tambah_band.php");
    exit;
}