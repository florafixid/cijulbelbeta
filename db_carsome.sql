-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 21, 2026 at 06:41 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_carsome`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pembelian`
--

CREATE TABLE `detail_pembelian` (
  `id_detail` int(11) NOT NULL,
  `id_pembelian` varchar(15) NOT NULL,
  `id_mobil` varchar(15) NOT NULL,
  `jumlah` int(11) DEFAULT 1,
  `harga_beli` float NOT NULL,
  `subtotal` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pemesanan`
--

CREATE TABLE `detail_pemesanan` (
  `id_detail` int(11) NOT NULL,
  `id_pemesanan` varchar(15) NOT NULL,
  `id_mobil` varchar(15) NOT NULL,
  `jumlah` int(11) DEFAULT 1,
  `harga` float NOT NULL,
  `subtotal` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pemesanan`
--

INSERT INTO `detail_pemesanan` (`id_detail`, `id_pemesanan`, `id_mobil`, `jumlah`, `harga`, `subtotal`) VALUES
(8, 'PMS-69E', 'MOB-005', 1, 115000000, 115000000);

-- --------------------------------------------------------

--
-- Table structure for table `detail_penyerahan`
--

CREATE TABLE `detail_penyerahan` (
  `id_detail` int(11) NOT NULL,
  `id_penyerahan` varchar(15) NOT NULL,
  `kondisi_kendaraan` varchar(50) DEFAULT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_pembeli`
--

CREATE TABLE `dokumen_pembeli` (
  `id_dokumen` varchar(15) NOT NULL,
  `id_pembeli` varchar(15) NOT NULL,
  `ktp` varchar(255) DEFAULT NULL,
  `kk` varchar(255) DEFAULT NULL,
  `sim` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokumen_pembeli`
--

INSERT INTO `dokumen_pembeli` (`id_dokumen`, `id_pembeli`, `ktp`, `kk`, `sim`) VALUES
('DOK-001', 'PBL-001', 'ktp_pbl001.jpg', 'kk_pbl001.jpg', 'sim_pbl001.jpg'),
('DOK-002', 'PBL-002', 'ktp_pbl002.jpg', 'kk_pbl002.jpg', 'sim_pbl002.jpg'),
('DOK-003', 'PBL-003', 'ktp_pbl003.jpg', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kategori_mobil`
--

CREATE TABLE `kategori_mobil` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_mobil`
--

INSERT INTO `kategori_mobil` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'SUV', 'ese'),
(2, 'MPV', NULL),
(3, 'Hatchback', NULL),
(4, 'Sedan', NULL),
(5, 'Pick Up', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` varchar(15) NOT NULL,
  `jenis` enum('Penjualan','Pembelian') NOT NULL,
  `periode` varchar(20) DEFAULT NULL,
  `tgl_cetak` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id_laporan`, `jenis`, `periode`, `tgl_cetak`) VALUES
('LAP-001', 'Penjualan', 'Juni 2024', '2024-07-01'),
('LAP-002', 'Pembelian', 'Mei 2024', '2024-06-01'),
('LAP-003', 'Penjualan', 'Juli 2024', '2024-08-01');

-- --------------------------------------------------------

--
-- Table structure for table `mobil`
--

CREATE TABLE `mobil` (
  `id_mobil` varchar(15) NOT NULL,
  `merk` varchar(50) NOT NULL,
  `tipe` varchar(50) DEFAULT NULL,
  `nama_mobil` varchar(100) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `id_penjual` int(11) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `warna` varchar(30) DEFAULT NULL,
  `transmisi` varchar(20) DEFAULT NULL,
  `bahan_bakar` varchar(20) DEFAULT NULL,
  `km_tempuh` int(11) DEFAULT 0,
  `harga` float NOT NULL,
  `status` enum('Tersedia','Dipesan','Terjual') DEFAULT 'Tersedia',
  `stock` int(11) DEFAULT 1,
  `foto` varchar(255) DEFAULT 'noimage.jpg',
  `tgl_masuk` date DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobil`
--

INSERT INTO `mobil` (`id_mobil`, `merk`, `tipe`, `nama_mobil`, `id_kategori`, `id_penjual`, `tahun`, `warna`, `transmisi`, `bahan_bakar`, `km_tempuh`, `harga`, `status`, `stock`, `foto`, `tgl_masuk`, `deskripsi`) VALUES
('MOB-001', 'Toyota', 'Avanza G', NULL, NULL, NULL, 2021, 'Putih', NULL, NULL, 0, 185000000, 'Tersedia', 1, 'car-1.png', NULL, NULL),
('MOB-002', 'Honda', 'HR-V E', NULL, NULL, NULL, 2020, 'Hitam', NULL, NULL, 0, 265000000, 'Tersedia', 1, 'car-2.png', NULL, NULL),
('MOB-003', 'Mitsubishi', 'Xpander Ultimate', NULL, NULL, NULL, 2022, 'Silver', NULL, NULL, 0, 295000000, 'Terjual', 0, 'car-3.png', NULL, NULL),
('MOB-004', 'Suzuki', 'Ertiga GX', NULL, NULL, NULL, 2019, 'Merah', NULL, NULL, 0, 158000000, 'Tersedia', 1, 'car-4.png', NULL, NULL),
('MOB-005', 'Daihatsu', 'Ayla X', NULL, NULL, NULL, 2023, 'Biru', NULL, NULL, 0, 115000000, 'Terjual', 1, 'car.png', NULL, NULL),
('MOB-006', 'Honda', 'Jazz RS', NULL, NULL, NULL, 2021, 'Putih', NULL, NULL, 0, 210000000, 'Tersedia', 1, 'car-1.png', NULL, NULL),
('MOB-007', 'Toyota', 'Fortuner G', NULL, NULL, NULL, 2020, 'Hitam', NULL, NULL, 0, 380000000, 'Tersedia', 1, 'car-2.png', NULL, NULL),
('MOB-008', 'Mitsubishi', 'Pajero Sport', NULL, NULL, NULL, 2022, 'Putih', NULL, NULL, 0, 450000000, 'Dipesan', 1, 'car-3.png', NULL, NULL),
('MOB-009', 'Suzuki', 'Baleno', NULL, NULL, NULL, 2021, 'Abu-abu', NULL, NULL, 0, 175000000, 'Tersedia', 1, 'car-4.png', NULL, NULL),
('MOB-010', 'Daihatsu', 'Terios R', NULL, NULL, NULL, 2023, 'Merah', NULL, NULL, 0, 235000000, 'Tersedia', 1, 'car.png', NULL, NULL),
('MOB-011', 'Honda', 'CR-V Turbo', NULL, NULL, NULL, 2022, 'Silver', NULL, NULL, 0, 420000000, 'Tersedia', 1, 'car-1.png', NULL, NULL),
('MOB-012', 'Toyota', 'Innova Venturer', NULL, NULL, NULL, 2021, 'Hitam', NULL, NULL, 0, 350000000, 'Tersedia', 1, 'car-2.png', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pembatalan`
--

CREATE TABLE `pembatalan` (
  `id_pembatalan` varchar(15) NOT NULL,
  `id_bayar_jual` varchar(15) NOT NULL,
  `tanggal_batal` date NOT NULL,
  `alasan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_pembelian`
--

CREATE TABLE `pembayaran_pembelian` (
  `id_bayar_beli` varchar(15) NOT NULL,
  `id_pembelian` varchar(15) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` float NOT NULL,
  `metode` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_penjual`
--

CREATE TABLE `pembayaran_penjual` (
  `id_bayar_jual` varchar(15) NOT NULL,
  `id_pemesanan` varchar(15) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` float NOT NULL,
  `metode` varchar(50) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status_bayar` enum('Menunggu','Dikonfirmasi','Ditolak') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran_penjual`
--

INSERT INTO `pembayaran_penjual` (`id_bayar_jual`, `id_pemesanan`, `tanggal`, `jumlah`, `metode`, `bukti_bayar`, `status_bayar`) VALUES
('BYR-239', 'PMS-69E', '2026-05-21', 115000000, 'Tunai', NULL, 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `pembeli`
--

CREATE TABLE `pembeli` (
  `id_pembeli` varchar(15) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `tgl_daftar` date DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembeli`
--

INSERT INTO `pembeli` (`id_pembeli`, `username`, `password`, `nama`, `alamat`, `kota`, `tgl_daftar`, `no_hp`, `email`) VALUES
('PBL-001', 'dewilestari', 'e1f5a57e287c196e121954ad1abb05cd', 'Dewi Lestari', 'Jl. Kenanga No.5, Depok', '', NULL, '086789012345', 'eeee@hse.com'),
('PBL-002', 'hendragunawan', 'c0e4d33735202a6c0d34e7a1cf665369', 'Hendra Gunawan', 'Jl. Mawar No.17, Bekasi', NULL, NULL, '087890123456', NULL),
('PBL-003', 'nurulhidayah', 'cefaffe92cad770553903b1f41779bf1', 'Nurul Hidayah', 'Jl. Melati No.23, Tangerang', NULL, NULL, '088901234567', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` varchar(15) NOT NULL,
  `tanggal_batal` date DEFAULT NULL,
  `total` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` varchar(15) NOT NULL,
  `id_pembeli` varchar(15) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Pending','Diproses','Selesai','Batal') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `id_pembeli`, `tanggal`, `status`) VALUES
('PMS-69E', 'PBL-001', '2026-05-21', 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `penjual`
--

CREATE TABLE `penjual` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `tipe` enum('Individu','Dealer') DEFAULT 'Individu',
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `tgl_daftar` date DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjual`
--

INSERT INTO `penjual` (`id`, `nama`, `alamat`, `kota`, `tipe`, `status`, `tgl_daftar`, `no_hp`, `email`) VALUES
(1, 'Ahmad Fauzi', 'Jl. Raya Bogor No.12, Pasar Rebo', 'Jakarta', 'Dealer', 'Nonaktif', '2024-01-15', '081234567890', 'ahmad.fauzi@gmail.com'),
(2, 'Mega Auto Gallery', 'Jl. A. Yani No.45', 'Bandung', 'Dealer', 'Aktif', '2024-02-20', '082198765432', 'mega.autogallery@gmail.com'),
(3, 'Budi Santoso', 'Jl. Kenanga No.7, Ciputat', 'Tangerang', 'Individu', 'Aktif', '2024-03-10', '085678901234', 'budi.santoso@gmail.com'),
(4, 'Sinar Motor', 'Jl. Diponegoro No.88', 'Surabaya', 'Dealer', 'Aktif', '2024-04-05', '081345678901', 'sinarmotor@gmail.com'),
(5, 'Rina Wijaya', 'Perum Graha Indah Blok C3', 'Semarang', 'Individu', 'Aktif', '2024-05-12', '087890123456', 'rina.wijaya@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `penyerahan_kendaraan`
--

CREATE TABLE `penyerahan_kendaraan` (
  `id_penyerahan` varchar(15) NOT NULL,
  `id_bayar_jual` varchar(15) NOT NULL,
  `tgl_penyerahan` date NOT NULL,
  `penerima` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` varchar(10) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `role`, `status`, `created_at`) VALUES
('USR-001', 'admin', '0192023a7bbd73250516f069df18b500', 'admin', 'Aktif', '2026-05-20 22:46:41'),
('USR-002', 'staff1', 'de9bf5643eabf80f4a56fda3bbb84483', 'staff', 'Aktif', '2026-05-20 22:46:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pembelian` (`id_pembelian`),
  ADD KEY `detail_pembelian_ibfk_2` (`id_mobil`);

--
-- Indexes for table `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `detail_pemesanan_ibfk_2` (`id_mobil`),
  ADD KEY `detail_pemesanan_ibfk_1` (`id_pemesanan`);

--
-- Indexes for table `detail_penyerahan`
--
ALTER TABLE `detail_penyerahan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `detail_penyerahan_ibfk_1` (`id_penyerahan`);

--
-- Indexes for table `dokumen_pembeli`
--
ALTER TABLE `dokumen_pembeli`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD KEY `dokumen_pembeli_ibfk_1` (`id_pembeli`);

--
-- Indexes for table `kategori_mobil`
--
ALTER TABLE `kategori_mobil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indexes for table `mobil`
--
ALTER TABLE `mobil`
  ADD PRIMARY KEY (`id_mobil`);

--
-- Indexes for table `pembatalan`
--
ALTER TABLE `pembatalan`
  ADD PRIMARY KEY (`id_pembatalan`),
  ADD KEY `pembatalan_ibfk_1` (`id_bayar_jual`);

--
-- Indexes for table `pembayaran_pembelian`
--
ALTER TABLE `pembayaran_pembelian`
  ADD PRIMARY KEY (`id_bayar_beli`),
  ADD KEY `id_pembelian` (`id_pembelian`);

--
-- Indexes for table `pembayaran_penjual`
--
ALTER TABLE `pembayaran_penjual`
  ADD PRIMARY KEY (`id_bayar_jual`),
  ADD KEY `pembayaran_penjual_ibfk_1` (`id_pemesanan`);

--
-- Indexes for table `pembeli`
--
ALTER TABLE `pembeli`
  ADD PRIMARY KEY (`id_pembeli`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD KEY `pemesanan_ibfk_1` (`id_pembeli`);

--
-- Indexes for table `penjual`
--
ALTER TABLE `penjual`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penyerahan_kendaraan`
--
ALTER TABLE `penyerahan_kendaraan`
  ADD PRIMARY KEY (`id_penyerahan`),
  ADD KEY `penyerahan_kendaraan_ibfk_1` (`id_bayar_jual`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `detail_penyerahan`
--
ALTER TABLE `detail_penyerahan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori_mobil`
--
ALTER TABLE `kategori_mobil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penjual`
--
ALTER TABLE `penjual`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD CONSTRAINT `detail_pembelian_ibfk_1` FOREIGN KEY (`id_pembelian`) REFERENCES `pembelian` (`id_pembelian`),
  ADD CONSTRAINT `detail_pembelian_ibfk_2` FOREIGN KEY (`id_mobil`) REFERENCES `mobil` (`id_mobil`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  ADD CONSTRAINT `detail_pemesanan_ibfk_1` FOREIGN KEY (`id_pemesanan`) REFERENCES `pemesanan` (`id_pemesanan`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pemesanan_ibfk_2` FOREIGN KEY (`id_mobil`) REFERENCES `mobil` (`id_mobil`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `detail_penyerahan`
--
ALTER TABLE `detail_penyerahan`
  ADD CONSTRAINT `detail_penyerahan_ibfk_1` FOREIGN KEY (`id_penyerahan`) REFERENCES `penyerahan_kendaraan` (`id_penyerahan`) ON DELETE CASCADE;

--
-- Constraints for table `dokumen_pembeli`
--
ALTER TABLE `dokumen_pembeli`
  ADD CONSTRAINT `dokumen_pembeli_ibfk_1` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`) ON DELETE CASCADE;

--
-- Constraints for table `pembatalan`
--
ALTER TABLE `pembatalan`
  ADD CONSTRAINT `pembatalan_ibfk_1` FOREIGN KEY (`id_bayar_jual`) REFERENCES `pembayaran_penjual` (`id_bayar_jual`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran_pembelian`
--
ALTER TABLE `pembayaran_pembelian`
  ADD CONSTRAINT `pembayaran_pembelian_ibfk_1` FOREIGN KEY (`id_pembelian`) REFERENCES `pembelian` (`id_pembelian`);

--
-- Constraints for table `pembayaran_penjual`
--
ALTER TABLE `pembayaran_penjual`
  ADD CONSTRAINT `pembayaran_penjual_ibfk_1` FOREIGN KEY (`id_pemesanan`) REFERENCES `pemesanan` (`id_pemesanan`) ON DELETE CASCADE;

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`) ON DELETE CASCADE;

--
-- Constraints for table `penyerahan_kendaraan`
--
ALTER TABLE `penyerahan_kendaraan`
  ADD CONSTRAINT `penyerahan_kendaraan_ibfk_1` FOREIGN KEY (`id_bayar_jual`) REFERENCES `pembayaran_penjual` (`id_bayar_jual`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
