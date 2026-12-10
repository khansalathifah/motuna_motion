-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 04:24 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `motuna_motion`
--

-- --------------------------------------------------------

--
-- Table structure for table `band`
--

CREATE TABLE `band` (
  `id_band` varchar(5) NOT NULL,
  `nama_band` varchar(50) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `no_manager` varchar(15) NOT NULL,
  `jam_tampil` time NOT NULL,
  `id_festival` varchar(5) NOT NULL,
  `id_panitia` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `band`
--

INSERT INTO `band` (`id_band`, `nama_band`, `genre`, `no_manager`, `jam_tampil`, `id_festival`, `id_panitia`) VALUES
('BND01', 'The Changcuters', 'Garage Rock', '0898989898', '21:00:00', 'MTN01', 'P01'),
('BND02', 'FUR', 'Indie Rock', '022124536', '16:30:00', 'MTN01', 'P03'),
('PNTR', 'The Panturas', 'Surf Rock', '0881234578', '14:00:00', 'MTN01', 'P01');

-- --------------------------------------------------------

--
-- Table structure for table `festival`
--

CREATE TABLE `festival` (
  `id_festival` varchar(5) NOT NULL,
  `nama_festival` varchar(50) NOT NULL,
  `tgl_festival` date NOT NULL,
  `lokasi_festival` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `festival`
--

INSERT INTO `festival` (`id_festival`, `nama_festival`, `tgl_festival`, `lokasi_festival`) VALUES
('MTN01', 'Motuna Motion Vol 1', '2026-12-26', 'Laswi Heritage');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_kendaraan`
--

CREATE TABLE `kategori_kendaraan` (
  `id_kategori` varchar(8) NOT NULL,
  `nama_kategori` enum('Roda Dua','Roda Empat','Lainnya','') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori_kendaraan`
--

INSERT INTO `kategori_kendaraan` (`id_kategori`, `nama_kategori`) VALUES
('KAT001', 'Roda Dua'),
('KAT002', 'Roda Empat'),
('KAT003', 'Lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `kode_kendaraan` varchar(8) NOT NULL,
  `nama_kendaraan` varchar(40) NOT NULL,
  `merek` varchar(30) NOT NULL,
  `jenis_kendaraan` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tahun_produksi` int NOT NULL,
  `id_peserta` varchar(8) NOT NULL,
  `id_kategori` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`kode_kendaraan`, `nama_kendaraan`, `merek`, `jenis_kendaraan`, `tahun_produksi`, `id_peserta`, `id_kategori`) VALUES
('KND001', 'Beetle', 'Volkswagen', 'VW Kodok', 1970, 'PP001', 'KAT002'),
('KND002', 'Ford Mustang', 'Ford', 'Sport Car', 1965, 'PP001', 'KAT003');

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `kode_metode` varchar(5) NOT NULL,
  `nama_metode` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`kode_metode`, `nama_metode`) VALUES
('EWL', 'E-Wallet'),
('QR', 'QRIS'),
('TF', 'Transfer'),
('VA', 'Virtual Account');

-- --------------------------------------------------------

--
-- Table structure for table `panitia`
--

CREATE TABLE `panitia` (
  `id_panitia` varchar(5) NOT NULL,
  `nama_panitia` varchar(35) NOT NULL,
  `email` varchar(35) NOT NULL,
  `jabatan` enum('Ketua Pelaksana','Ketua Divisi','Anggota') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `divisi` enum('Acara','Humas','Logistik','PDDD','-') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(8) NOT NULL,
  `id_festival` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `panitia`
--

INSERT INTO `panitia` (`id_panitia`, `nama_panitia`, `email`, `jabatan`, `divisi`, `password`, `id_festival`) VALUES
('P01', 'Ridwan Nur Z', 'ridwanawan@gmail.com', 'Anggota', 'Humas', 'awan123', 'MTN01'),
('P02', 'Khansa Lathifah A', 'khansa@gmail.com', 'Anggota', 'Logistik', 'kkk789', 'MTN01'),
('P03', 'Abyan Zaki N', 'abyn@gmail.com', 'Ketua Divisi', 'PDDD', 'aby321', 'MTN01');

--
-- Triggers `panitia`
--
DELIMITER $$
CREATE TRIGGER `trg_tambah_panitpeserta` AFTER INSERT ON `panitia` FOR EACH ROW BEGIN
    INSERT INTO panitpeserta (id_panitia, id_peserta)
    VALUES (NEW.id_panitia, NULL);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `panitpeserta`
--

CREATE TABLE `panitpeserta` (
  `id_relasi` int NOT NULL,
  `id_panitia` varchar(5) NOT NULL,
  `id_peserta` varchar(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `panitpeserta`
--

INSERT INTO `panitpeserta` (`id_relasi`, `id_panitia`, `id_peserta`) VALUES
(1, 'P01', 'PP001'),
(2, 'P02', NULL),
(3, 'P03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `kode_pendaftaran` varchar(8) NOT NULL,
  `tgl_pendaftaran` date NOT NULL,
  `status_pendaftaran` enum('Gagal','Sukses') NOT NULL,
  `id_peserta` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`kode_pendaftaran`, `tgl_pendaftaran`, `status_pendaftaran`, `id_peserta`) VALUES
('DFT00001', '2026-12-07', 'Sukses', 'PP001'),
('DFT00002', '2026-12-08', 'Sukses', 'PP002'),
('DFT00003', '2026-12-08', 'Sukses', 'PP003');

--
-- Triggers `pendaftaran`
--
DELIMITER $$
CREATE TRIGGER `trg_pendaftaran_transaksi` AFTER INSERT ON `pendaftaran` FOR EACH ROW BEGIN
    DECLARE nomor_baru INT;

    SELECT COALESCE(
        MAX(CAST(SUBSTRING(id_transaksi, 4) AS UNSIGNED)), 0
    ) + 1
    INTO nomor_baru
    FROM transaksi;

    INSERT INTO transaksi (
        id_transaksi,
        tgl_trx,
        status_bayar,
        total_pembayaran,
        kode_pendaftaran,
        kode_metode
    )
    VALUES (
        CONCAT('TRX', LPAD(nomor_baru, 7, '0')),
        CURDATE(),
        'Belum Dibayar',
        0,
        NEW.kode_pendaftaran,
        NULL
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `peserta_pameran`
--

CREATE TABLE `peserta_pameran` (
  `id_peserta` varchar(8) NOT NULL,
  `nama_pj` varchar(25) NOT NULL,
  `nama_komunitas` varchar(20) NOT NULL,
  `no_tlp_peserta` varchar(15) NOT NULL,
  `email` varchar(25) NOT NULL,
  `password` varchar(8) NOT NULL,
  `id_festival` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peserta_pameran`
--

INSERT INTO `peserta_pameran` (`id_peserta`, `nama_pj`, `nama_komunitas`, `no_tlp_peserta`, `email`, `password`, `id_festival`) VALUES
('PP001', 'Andrieanto', 'Brotherhood', '0812323333', 'ndrie@gmail.com', 'nd345', 'MTN01'),
('PP002', 'Burhan', 'Cafe Racer', '089834343', 'burhan@gmail.com', 'bur123', 'MTN01'),
('PP003', 'Peserta3', 'Japstyle', '0856454545', 'peserta@gmail.com', 'p321', 'MTN01');

--
-- Triggers `peserta_pameran`
--
DELIMITER $$
CREATE TRIGGER `trg_peserta_pendaftaran` AFTER INSERT ON `peserta_pameran` FOR EACH ROW BEGIN
    DECLARE nomor_baru INT;

    SELECT COALESCE(
        MAX(CAST(SUBSTRING(kode_pendaftaran, 4) AS UNSIGNED)), 0
    ) + 1
    INTO nomor_baru
    FROM pendaftaran;

    INSERT INTO pendaftaran (
        kode_pendaftaran,
        tgl_pendaftaran,
        status_pendaftaran,
        id_peserta
    )
    VALUES (
        CONCAT('DFT', LPAD(nomor_baru, 5, '0')),
        CURDATE(),
        'Sukses',
        NEW.id_peserta
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tiket`
--

CREATE TABLE `tiket` (
  `id_tiket` int NOT NULL,
  `jenis_tiket` enum('VIP','REG') NOT NULL,
  `harga_tiket` int NOT NULL,
  `id_transaksi` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tiket`
--

INSERT INTO `tiket` (`id_tiket`, `jenis_tiket`, `harga_tiket`, `id_transaksi`) VALUES
(1, 'VIP', 150000, 'TRX0000001'),
(2, 'REG', 80000, 'TRX0000002'),
(3, 'REG', 80000, 'TRX0000003');

--
-- Triggers `tiket`
--
DELIMITER $$
CREATE TRIGGER `trg_harga_tiket_insert` BEFORE INSERT ON `tiket` FOR EACH ROW BEGIN
    IF NEW.jenis_tiket = 'REG' THEN
        SET NEW.harga_tiket = 80000;
    ELSEIF NEW.jenis_tiket = 'VIP' THEN
        SET NEW.harga_tiket = 150000;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_harga_tiket_update` BEFORE UPDATE ON `tiket` FOR EACH ROW BEGIN
    IF NEW.jenis_tiket = 'REG' THEN
        SET NEW.harga_tiket = 80000;
    ELSEIF NEW.jenis_tiket = 'VIP' THEN
        SET NEW.harga_tiket = 150000;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` varchar(10) NOT NULL,
  `tgl_trx` date NOT NULL,
  `status_bayar` enum('Belum Dibayar','Pending','Selesai') NOT NULL,
  `total_pembayaran` int NOT NULL,
  `kode_pendaftaran` varchar(8) NOT NULL,
  `kode_metode` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `tgl_trx`, `status_bayar`, `total_pembayaran`, `kode_pendaftaran`, `kode_metode`) VALUES
('TRX0000001', '2026-12-07', 'Selesai', 150000, 'DFT00001', 'EWL'),
('TRX0000002', '2026-12-08', 'Belum Dibayar', 0, 'DFT00002', NULL),
('TRX0000003', '2026-12-08', 'Belum Dibayar', 0, 'DFT00003', NULL);

--
-- Triggers `transaksi`
--
DELIMITER $$
CREATE TRIGGER `trg_transaksi_tiket` AFTER INSERT ON `transaksi` FOR EACH ROW BEGIN
    INSERT INTO tiket (
        jenis_tiket,
        harga_tiket,
        id_transaksi
    )
    VALUES (
        'REG',
        80000,
        NEW.id_transaksi
    );
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `band`
--
ALTER TABLE `band`
  ADD PRIMARY KEY (`id_band`),
  ADD KEY `fk_band_festival` (`id_festival`),
  ADD KEY `fk_band_panitia` (`id_panitia`);

--
-- Indexes for table `festival`
--
ALTER TABLE `festival`
  ADD PRIMARY KEY (`id_festival`);

--
-- Indexes for table `kategori_kendaraan`
--
ALTER TABLE `kategori_kendaraan`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`kode_kendaraan`),
  ADD KEY `fk_kendaraan_peserta` (`id_peserta`),
  ADD KEY `fk_kendaraan_kategori` (`id_kategori`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`kode_metode`);

--
-- Indexes for table `panitia`
--
ALTER TABLE `panitia`
  ADD PRIMARY KEY (`id_panitia`),
  ADD KEY `fk_panitia_festival` (`id_festival`);

--
-- Indexes for table `panitpeserta`
--
ALTER TABLE `panitpeserta`
  ADD PRIMARY KEY (`id_relasi`),
  ADD UNIQUE KEY `uq_panitia_peserta` (`id_panitia`,`id_peserta`),
  ADD KEY `panitpeserta_ibfk_2` (`id_peserta`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`kode_pendaftaran`),
  ADD UNIQUE KEY `uk_pendaftaran_peserta` (`id_peserta`);

--
-- Indexes for table `peserta_pameran`
--
ALTER TABLE `peserta_pameran`
  ADD PRIMARY KEY (`id_peserta`),
  ADD KEY `fk_peserta_festival` (`id_festival`);

--
-- Indexes for table `tiket`
--
ALTER TABLE `tiket`
  ADD PRIMARY KEY (`id_tiket`),
  ADD UNIQUE KEY `uk_tiket_transaksi` (`id_transaksi`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD UNIQUE KEY `uk_transaksi_pendaftaran` (`kode_pendaftaran`),
  ADD KEY `fk_transaksi_metode` (`kode_metode`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `panitpeserta`
--
ALTER TABLE `panitpeserta`
  MODIFY `id_relasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tiket`
--
ALTER TABLE `tiket`
  MODIFY `id_tiket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `band`
--
ALTER TABLE `band`
  ADD CONSTRAINT `fk_band_festival` FOREIGN KEY (`id_festival`) REFERENCES `festival` (`id_festival`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_band_panitia` FOREIGN KEY (`id_panitia`) REFERENCES `panitia` (`id_panitia`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `fk_kendaraan_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_kendaraan` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kendaraan_peserta` FOREIGN KEY (`id_peserta`) REFERENCES `peserta_pameran` (`id_peserta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `panitia`
--
ALTER TABLE `panitia`
  ADD CONSTRAINT `fk_panitia_festival` FOREIGN KEY (`id_festival`) REFERENCES `festival` (`id_festival`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `panitpeserta`
--
ALTER TABLE `panitpeserta`
  ADD CONSTRAINT `panitpeserta_ibfk_1` FOREIGN KEY (`id_panitia`) REFERENCES `panitia` (`id_panitia`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `panitpeserta_ibfk_2` FOREIGN KEY (`id_peserta`) REFERENCES `peserta_pameran` (`id_peserta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `fk_pendaftaran_peserta` FOREIGN KEY (`id_peserta`) REFERENCES `peserta_pameran` (`id_peserta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `peserta_pameran`
--
ALTER TABLE `peserta_pameran`
  ADD CONSTRAINT `fk_peserta_festival` FOREIGN KEY (`id_festival`) REFERENCES `festival` (`id_festival`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tiket`
--
ALTER TABLE `tiket`
  ADD CONSTRAINT `fk_tiket_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_metode` FOREIGN KEY (`kode_metode`) REFERENCES `metode_pembayaran` (`kode_metode`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_pendaftaran` FOREIGN KEY (`kode_pendaftaran`) REFERENCES `pendaftaran` (`kode_pendaftaran`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
