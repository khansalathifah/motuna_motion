<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/admin/data_peserta.php");
    exit();
}

$pkColumn = $_POST['pk_column'] ?? '';
$pkValue  = $_POST['pk_value'] ?? '';
$fields   = $_POST['fields'] ?? [];

if (empty($pkColumn) || $pkValue === '' || empty($fields)) {
    header("Location: ../pages/admin/data_peserta.php?pesan=gagal");
    exit();
}

$validColumns = [];
$resCols = mysqli_query($conn, "SHOW COLUMNS FROM peserta_pameran");
while ($col = mysqli_fetch_assoc($resCols)) {
    $validColumns[] = $col['Field'];
}

if (!in_array($pkColumn, $validColumns, true)) {
    header("Location: ../pages/admin/data_peserta.php?pesan=gagal");
    exit();
}

$setClauses = [];
$values = [];
$types = '';

foreach ($fields as $colName => $colValue) {
    if (in_array($colName, $validColumns, true) && $colName !== $pkColumn) {
        $setClauses[] = "`$colName` = ?";
        $values[] = $colValue;
        $types .= 's';
    }
}

if (empty($setClauses)) {
    header("Location: ../pages/admin/data_peserta.php?pesan=gagal");
    exit();
}

$sql = "UPDATE peserta_pameran 
        SET " . implode(', ', $setClauses) . " 
        WHERE `$pkColumn` = ?";
        
$values[] = $pkValue;
$types .= 's';

$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, $types, ...$values);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../pages/admin/data_peserta.php?pesan=edit_sukses");
        exit();
    }
}

header("Location: ../pages/admin/data_peserta.php?pesan=gagal");
exit();