
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

if (isset($_POST['simpan'])) {

    // Ambil data dari form
    $nama_panitia = trim($_POST['nama_panitia']);
    $email        = trim($_POST['email']);
    $jabatan      = trim($_POST['jabatan']);
    $divisi       = trim($_POST['divisi']);
    $password     = trim($_POST['password']);

    // Validasi jabatan
    $daftar_jabatan = [
        'Ketua Pelaksana',
        'Ketua Divisi',
        'Anggota'
    ];
    // Validasi divisi
    $daftar_divisi = ['Acara', 'Humas', 'Logistik', 'PDDD','-'];

    if (!in_array($jabatan, $daftar_jabatan, true) ||
        !in_array($divisi, $daftar_divisi, true)) {

        echo "<script>
            alert('Jabatan atau divisi tidak valid!');
            window.location.href = '../pages/admin/tambah_panitia.php';
        </script>";
        exit;
    }

    // Cek email agar tidak duplikat
    $cek_email = mysqli_prepare(
        $conn,
        "SELECT email FROM panitia WHERE email = ?"
    );

    mysqli_stmt_bind_param($cek_email, "s", $email);
    mysqli_stmt_execute($cek_email);
    mysqli_stmt_store_result($cek_email);

    if (mysqli_stmt_num_rows($cek_email) > 0) {
        mysqli_stmt_close($cek_email);

        echo "<script>
            alert('Email sudah terdaftar!');
            window.location.href = '../pages/admin/tambah_panitia.php';
        </script>";
        exit;
    }

    mysqli_stmt_close($cek_email);

    // 1. Generate ID Panitia otomatis (P01, P02, dst.)
    $q_id = mysqli_query($conn, "
        SELECT MAX(CAST(SUBSTRING(id_panitia, 2) AS UNSIGNED)) AS max_id
        FROM panitia
        WHERE id_panitia REGEXP '^P[0-9]+$'
    ");

    $data_id = mysqli_fetch_assoc($q_id);
    $urutan = (int) $data_id['max_id'] + 1;

    $id_panitia = "P" . str_pad($urutan, 2, "0", STR_PAD_LEFT);

    // 2. Ambil ID Festival otomatis
    $q_fest = mysqli_query(
        $conn,
        "SELECT id_festival 
        FROM festival LIMIT 1"
    );

    $data_fest = mysqli_fetch_assoc($q_fest);
    $id_festival = $data_fest ? $data_fest['id_festival'] : null;

    // 3. Simpan data panitia
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO panitia(id_panitia, nama_panitia, email, jabatan, divisi, password, id_festival)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $id_panitia,
        $nama_panitia,
        $email,
        $jabatan,
        $divisi,
        $password,
        $id_festival
    );

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        header("Location: ../pages/admin/tambah_panitia.php?status=sukses");
        exit;

    } else {

        $error = addslashes(mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);

        echo "<script>
            alert('Gagal menyimpan data panitia: {$error}');
            window.location.href = '../pages/admin/tambah_panitia.php';
        </script>";
        exit;
    }

} else {

    header("Location: ../pages/admin/tambah_panitia.php");
    exit;
}
