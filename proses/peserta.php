<?php
session_start();
require_once '../koneksi.php';

if (isset($_POST['simpan_peserta'])) {
    $id_peserta     = mysqli_real_escape_string($conn, $_POST['id_peserta']);
    $id_transaksi   = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
    $nama_komunitas = mysqli_real_escape_string($conn, $_POST['nama_komunitas']);
    $nama_pj        = mysqli_real_escape_string($conn, $_POST['nama_pj']);
    $no_tlp_peserta = mysqli_real_escape_string($conn, $_POST['no_tlp_peserta']);
    $jenis_tiket    = mysqli_real_escape_string($conn, $_POST['jenis_tiket']);

    // Update data peserta_pameran
    $q_peserta = mysqli_query($conn, "
        UPDATE peserta_pameran SET 
            nama_komunitas = '$nama_komunitas',
            nama_pj = '$nama_pj',
            no_tlp_peserta = '$no_tlp_peserta'
        WHERE id_peserta = '$id_peserta'
    ");

    // Update jenis tiket (trigger trg_harga_tiket_update otomatis ubah harga_tiket jadi 80000 / 150000)
    $q_tiket = mysqli_query($conn, "
        UPDATE tiket SET 
            jenis_tiket = '$jenis_tiket'
        WHERE id_transaksi = '$id_transaksi'
    ");

    if ($q_peserta && $q_tiket) {
        $_SESSION['pesan'] = "Data pendaftaran tersimpan. Silakan selesaikan pembayaran pendaftaran.";
        header("Location: ../pengguna/pembayaran.php");
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menyimpan data pendaftaran: " . mysqli_error($conn);
        header("Location: ../pengguna/dashboard.php");
        exit;
    }
}
?>