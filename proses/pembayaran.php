<?php
session_start();
require_once '../koneksi.php';

if (isset($_POST['konfirmasi_bayar'])) {
    $id_transaksi     = mysqli_real_escape_string($koneksi, $_POST['id_transaksi']);
    $kode_metode      = mysqli_real_escape_string($koneksi, $_POST['kode_metode']);
    $total_pembayaran = (int) $_POST['total_pembayaran'];

    // Proses upload bukti bayar ke folder Assets/bukti_bayar/
    $folder_upload = '../Assets/bukti_bayar/';
    if (!is_dir($folder_upload)) {
        mkdir($folder_upload, 0777, true);
    }

    if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] === 0) {
        $ext = pathinfo($_FILES['bukti_bayar']['name'], PATHINFO_EXTENSION);
        $nama_file_baru = $id_transaksi . '_' . time() . '.' . $ext;
        $tujuan = $folder_upload . $nama_file_baru;

        if (move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $tujuan)) {
            // Update transaksi menjadi Pending (Menunggu Verifikasi Admin)
            $update_trx = mysqli_query($koneksi, "
                UPDATE transaksi 
                SET tgl_trx = CURDATE(),
                    status_bayar = 'Pending',
                    total_pembayaran = $total_pembayaran,
                    kode_metode = '$kode_metode'
                WHERE id_transaksi = '$id_transaksi'
            ");

            if ($update_trx) {
                $_SESSION['pesan'] = "Bukti pembayaran berhasil diunggah! Status saat ini: Menunggu Verifikasi.";
            } else {
                $_SESSION['pesan'] = "Gagal memperbarui transaksi: " . mysqli_error($koneksi);
            }
        } else {
            $_SESSION['pesan'] = "Gagal mengunggah file bukti pembayaran.";
        }
    } else {
        $_SESSION['pesan'] = "Silakan pilih file bukti bayar terlebih dahulu.";
    }

    header("Location: ../pages/pengguna/dashboard.php");
    exit;
}