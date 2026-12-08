<?php
session_start();
    require_once "../../koneksi.php";

    // Mengambil jumlah peserta
    $queryPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran");
    $totalPeserta = $queryPeserta ? mysqli_num_rows($queryPeserta) : 0;

    



?>