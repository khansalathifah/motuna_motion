<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

$id_band = $_GET['id'] ?? '';

if ($id_band === '') {
    echo "<script>
        alert('ID band tidak ditemukan!');
        window.location.href = '../pages/admin/tambah_band.php';
    </script>";
    exit;
}

$stmt = mysqli_prepare($conn, 
    "DELETE FROM band 
    WHERE id_band = ?");

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $id_band);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Data band berhasil dihapus!');
            window.location.href = '../pages/admin/tambah_band.php';
        </script>";
        exit;
    }
}

echo "<script>
    alert('Gagal menghapus data band!');
    window.location.href = '../pages/admin/tambah_band.php';
</script>";
exit;