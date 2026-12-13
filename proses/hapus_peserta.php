<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

$id = $_GET['id'] ?? '';

if ($id === '') {
    header("Location: ../pages/admin/data_peserta.php?pesan=gagal");
    exit();
}

// Deteksi Primary Key tabel secara otomatis
$primaryKey = 'id_peserta';
$resCols = mysqli_query($conn, "SHOW COLUMNS FROM peserta_pameran");
while ($col = mysqli_fetch_assoc($resCols)) {
    if ($col['Key'] === 'PRI') {
        $primaryKey = $col['Field'];
        break;
    }
}

$sql = "DELETE FROM peserta_pameran 
        WHERE `$primaryKey` = ?";
        
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $id);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../pages/admin/data_peserta.php?pesan=hapus_sukses");
        exit();
    }
}

header("Location: ../pages/admin/data_peserta.php?pesan=gagal");
exit();