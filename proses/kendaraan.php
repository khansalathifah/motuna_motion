<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Pemetaan input teks bebas ke foreign key id_kategori (KAT001, KAT002, KAT003)
function getKategoriId($jenis) {
    $teks = strtolower(trim($jenis));
    if (strpos($teks, 'dua') !== false || strpos($teks, 'motor') !== false || strpos($teks, 'vespa') !== false) {
        return 'KAT001'; // Roda Dua
    } elseif (strpos($teks, 'empat') !== false || strpos($teks, 'mobil') !== false || strpos($teks, 'vw') !== false || strpos($teks, 'kodok') !== false) {
        return 'KAT002'; // Roda Empat
    }
    return 'KAT003'; // Lainnya
}

// 1. TAMBAH KENDARAAN BARU
if (isset($_POST['simpan_kendaraan'])) {
    $id_peserta      = mysqli_real_escape_string($conn, $_POST['id_peserta']);
    $nama_kendaraan  = mysqli_real_escape_string($conn, substr(trim($_POST['nama_kendaraan']), 0, 40));
    $merek           = mysqli_real_escape_string($conn, substr(trim($_POST['merek']), 0, 30));
    $tahun_produksi  = (int) $_POST['tahun_produksi'];
    $jenis_kendaraan = mysqli_real_escape_string($conn, substr(trim($_POST['jenis_kendaraan']), 0, 25));
    $id_kategori     = getKategoriId($jenis_kendaraan);

    // Generate kode_kendaraan otomatis (melanjutkan dari KND002 -> KND003, dst.)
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

    header("Location: ../pages/pengguna/kendaraan.php#section-kendaraan");
    exit;
}

// 2. UPDATE DATA KENDARAAN
if (isset($_POST['update_kendaraan'])) {
    $kode_kendaraan  = mysqli_real_escape_string($conn, $_POST['kode_kendaraan']);
    $id_peserta      = mysqli_real_escape_string($conn, $_POST['id_peserta']);
    $nama_kendaraan  = mysqli_real_escape_string($conn, substr(trim($_POST['nama_kendaraan']), 0, 40));
    $merek           = mysqli_real_escape_string($conn, substr(trim($_POST['merek']), 0, 30));
    $tahun_produksi  = (int) $_POST['tahun_produksi'];
    $jenis_kendaraan = mysqli_real_escape_string($conn, substr(trim($_POST['jenis_kendaraan']), 0, 25));
    $id_kategori     = getKategoriId($jenis_kendaraan);

    $update = mysqli_query($conn, "
        UPDATE kendaraan 
        SET nama_kendaraan = '$nama_kendaraan',
            merek = '$merek',
            tahun_produksi = $tahun_produksi,
            jenis_kendaraan = '$jenis_kendaraan',
            id_kategori = '$id_kategori'
        WHERE kode_kendaraan = '$kode_kendaraan' AND id_peserta = '$id_peserta'
    ");

    if ($update) {
        $_SESSION['pesan'] = "Data kendaraan ($kode_kendaraan) berhasil diperbarui!";
    } else {
        $_SESSION['pesan'] = "Gagal memperbarui kendaraan: " . mysqli_error($conn);
    }

    header("Location: ../pages/pengguna/dashboard.php#section-kendaraan");
    exit;
}

// 3. HAPUS DATA KENDARAAN
    if (isset($_GET['hapus']) && isset($_SESSION['id_peserta'])) {
        $kode_kendaraan = mysqli_real_escape_string($conn, $_GET['hapus']);
        $id_peserta     = mysqli_real_escape_string($conn, $_SESSION['id_peserta']);

        $delete = mysqli_query($conn, "
            DELETE FROM kendaraan 
            WHERE kode_kendaraan = '$kode_kendaraan' 
            AND id_peserta = '$id_peserta'
        ");

        if ($delete) {
            $_SESSION['pesan'] = "Kendaraan ($kode_kendaraan) berhasil dihapus.";
        } else {
            $_SESSION['pesan'] = "Gagal menghapus kendaraan: " . mysqli_error($conn);
        }

        header("Location: ../pages/pengguna/kendaraan.php");
        exit;
    }

header("Location: ../pages/pengguna/kendaraan.php");
exit;