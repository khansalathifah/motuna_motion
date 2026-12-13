<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

$id_panitia = $_GET['id'] ?? '';

if ($id_panitia === '') {
    echo "<script>
        alert('ID panitia tidak ditemukan!');
        window.location.href = '../pages/admin/tambah_panitia.php';
    </script>";
    exit;
}

$stmt = mysqli_prepare($conn, 
"DELETE FROM panitia 
WHERE id_panitia = ?");

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $id_panitia);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Data panitia berhasil dihapus!');
            window.location.href = '../pages/admin/tambah_panitia.php';
        </script>";
        exit;
    }
}

echo "<script>
    alert('Gagal menghapus data panitia! Pastikan panitia ini tidak sedang menjadi PJ di tabel band.');
    window.location.href = '../pages/admin/tambah_panitia.php';
</script>";
exit;