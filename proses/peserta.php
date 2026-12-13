<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

if (isset($_POST['simpan_peserta'])) {
    $id_peserta     = mysqli_real_escape_string($conn, $_POST['id_peserta']);
    $id_transaksi   = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
    $nama_komunitas = mysqli_real_escape_string($conn, $_POST['nama_komunitas']);
    $nama_pj        = mysqli_real_escape_string($conn, $_POST['nama_pj']);
    $no_tlp_peserta = mysqli_real_escape_string($conn, $_POST['no_tlp_peserta']);
    $jenis_tiket    = mysqli_real_escape_string($conn, $_POST['jenis_tiket']);

    // Cek status pembayaran peserta di database
    $cek_bayar = mysqli_query($conn, "
        SELECT t.status_bayar 
        FROM pendaftaran p
        JOIN transaksi t ON p.kode_pendaftaran = t.kode_pendaftaran
        WHERE p.id_peserta = '$id_peserta'
    ");
    $row_bayar = mysqli_fetch_assoc($cek_bayar);
    $status_db = $row_bayar['status_bayar'] ?? 'Belum Dibayar';

    // 1. Selalu izinkan update data profil peserta
    mysqli_query($conn, "
        UPDATE peserta_pameran SET
            nama_komunitas = '$nama_komunitas',
            nama_pj        = '$nama_pj',
            no_tlp_peserta = '$no_tlp_peserta'
        WHERE id_peserta = '$id_peserta'
    ");

    // 2. Hanya update jenis tiket & total pembayaran JIKA BELUM DIBAYAR
    if ($status_db !== 'Selesai' && $status_db !== 'Pending') {
        $harga_tiket = ($jenis_tiket === 'VIP') ? 150000 : 80000;

        mysqli_query($conn, "
            UPDATE tiket SET 
                jenis_tiket = '$jenis_tiket', 
                harga_tiket = '$harga_tiket' 
            WHERE id_transaksi = '$id_transaksi'
        ");

        mysqli_query($conn, "
            UPDATE transaksi SET 
                total_pembayaran = '$harga_tiket' 
            WHERE id_transaksi = '$id_transaksi'
        ");
    }
   
   
    // Update data peserta_pameran
    $q_peserta = mysqli_query($conn, "
        UPDATE peserta_pameran SET 
            nama_komunitas = '$nama_komunitas',
            nama_pj = '$nama_pj',
            no_tlp_peserta = '$no_tlp_peserta'
        WHERE id_peserta = '$id_peserta'
    ");

    // Update jenis tiket
    $q_tiket = mysqli_query($conn, "
        UPDATE tiket SET 
            jenis_tiket = '$jenis_tiket'
        WHERE id_transaksi = '$id_transaksi'
    ");

    if ($q_peserta && $q_tiket) {
        $_SESSION['pesan'] = "Data pendaftaran tersimpan. Silakan selesaikan pembayaran pendaftaran.";
        header("Location: ../pages/pengguna/pembayaran.php");
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menyimpan data pendaftaran: " . mysqli_error($conn);
        header("Location: ../pages/pengguna/dashboard.php");
        exit;
    }
}
?>