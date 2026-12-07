<?php
session_start();
require_once '../koneksi.php';

if (isset($_POST['konfirmasi_bayar'])) {
    $id_transaksi     = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
    $kode_metode      = mysqli_real_escape_string($conn, $_POST['kode_metode']);
    $total_pembayaran = (int) $_POST['total_pembayaran'];

    // Ambil harga tiket yang seharusnya dibayar dari tabel tiket
    $q_tiket = mysqli_query($conn, "SELECT harga_tiket FROM tiket WHERE id_transaksi = '$id_transaksi'");
    $tiket   = mysqli_fetch_assoc($q_tiket);
    $harga_seharusnya = (int) ($tiket['harga_tiket'] ?? 0);

    // Verifikasi nominal pembayaran
    if ($total_pembayaran === $harga_seharusnya && $harga_seharusnya > 0) {
        // Nominal sesuai -> status_bayar otomatis 'Selesai'
        $q_update = mysqli_query($conn, "
            UPDATE transaksi SET 
                tgl_trx = CURDATE(),
                status_bayar = 'Selesai',
                total_pembayaran = '$total_pembayaran',
                kode_metode = '$kode_metode'
            WHERE id_transaksi = '$id_transaksi'
        ");

        if ($q_update) {
            $_SESSION['pesan'] = "Pembayaran terverifikasi! Nominal sesuai, status pembayaran Selesai dan E-Tiket Anda sudah terbit.";
            header("Location: ../pengguna/dashboard.php");
            exit;
        }
    } else {
        // Nominal tidak sesuai -> simpan sebagai 'Pending' atau tolak verifikasi otomatis
        mysqli_query($conn, "
            UPDATE transaksi SET 
                tgl_trx = CURDATE(),
                status_bayar = 'Pending',
                total_pembayaran = '$total_pembayaran',
                kode_metode = '$kode_metode'
            WHERE id_transaksi = '$id_transaksi'
        ");

        $_SESSION['pesan'] = "Nominal pembayaran (Rp " . number_format($total_pembayaran, 0, ',', '.') . ") tidak sesuai dengan tagihan tiket (Rp " . number_format($harga_seharusnya, 0, ',', '.') . "). Status saat ini: Pending.";
        header("Location: ../pengguna/pembayaran.php");
        exit;
    }
}
?>