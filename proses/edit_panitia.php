<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/admin/tambah_panitia.php");
    exit;
}

$id_panitia   = $_POST['id_panitia'] ?? '';
$nama_panitia = $_POST['nama_panitia'] ?? '';
$email        = $_POST['email'] ?? '';
$jabatan      = $_POST['jabatan'] ?? '';
$divisi       = $_POST['divisi'] ?? '';
$password     = $_POST['password'] ?? '';

if ($id_panitia === '') {
    echo "<script>
        alert('ID panitia tidak ditemukan!');
        window.location.href = '../pages/admin/tambah_panitia.php';
    </script>";
    exit;
}

if ($password !== '') {
    // Jika password baru diisi, update beserta passwordnya
    $stmt = mysqli_prepare($conn, "
        UPDATE panitia 
        SET nama_panitia = ?, email = ?, jabatan = ?, divisi = ?, password = ?
        WHERE id_panitia = ?
    ");
    mysqli_stmt_bind_param($stmt, "ssssss", $nama_panitia, $email, $jabatan, $divisi, $password, $id_panitia);
} else {
    // Jika password kosong, pertahankan password lama
    $stmt = mysqli_prepare($conn, "
        UPDATE panitia 
        SET nama_panitia = ?, email = ?, jabatan = ?, divisi = ?
        WHERE id_panitia = ?
    ");
    mysqli_stmt_bind_param($stmt, "sssss", $nama_panitia, $email, $jabatan, $divisi, $id_panitia);
}

if ($stmt && mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('Data panitia berhasil diperbarui!');
        window.location.href = '../pages/admin/tambah_panitia.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal memperbarui data panitia!');
        window.location.href = '../pages/admin/tambah_panitia.php';
    </script>";
}
exit;