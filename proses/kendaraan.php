<?php
session_start();
require_once '../koneksi.php';

if (isset($_POST['simpan_kendaraan'])) {
    $id_peserta      = mysqli_real_escape_string($conn, $_POST['id_peserta']);
    $nama_kendaraan  = mysqli_real_escape_string($conn, $_POST['nama_kendaraan']);
    $merek           = mysqli_real_escape_string($conn, $_POST['merek']);
    $tahun_produksi  = (int) $_POST['tahun_produksi'];
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);

    // Pemetaan id_kategori sesuai tabel kategori_kendaraan
    $id_kategori = 'KAT003';
    if ($jenis_kendaraan === 'Roda Dua') {
        $id_kategori = 'KAT001';
    } elseif ($jenis_kendaraan === 'Roda Empat') {
        $id_kategori = 'KAT002';
    }

    // Generate kode_kendaraan otomatis (KND001, KND002, ...)
    $q_max = mysqli_query($conn, "SELECT MAX(CAST(SUBSTRING(kode_kendaraan, 4) AS UNSIGNED)) AS max_kode FROM kendaraan");
    $row_max = mysqli_fetch_assoc($q_max);
    $urutan = ($row_max['max_kode'] ?? 0) + 1;
    $kode_kendaraan = 'KND' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

    $insert = mysqli_query($conn, "
        INSERT INTO kendaraan (kode_kendaraan, nama_kendaraan, merek, jenis_kendaraan, tahun_produksi, id_peserta, id_kategori)
        VALUES ('$kode_kendaraan', '$nama_kendaraan', '$merek', '$jenis_kendaraan', $tahun_produksi, '$id_peserta', '$id_kategori')
    ");

    if ($insert) {
        $_SESSION['pesan'] = "Kendaraan $merek $nama_kendaraan berhasil ditambahkan ($kode_kendaraan)!";
    } else {
        $_SESSION['pesan'] = "Gagal menyimpan kendaraan: " . mysqli_error($conn);
    }

    header("Location: ../pages/pengguna/dashboard.php");
    exit;
}