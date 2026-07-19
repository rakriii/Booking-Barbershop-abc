-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 25, 2025 at 05:18 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `barbershop`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_barang`
--

CREATE TABLE `data_barang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_barang`
--

INSERT INTO `data_barang` (`id_barang`, `nama_barang`, `harga`, `stok`, `gambar`) VALUES
(1, 'Pomade Waterbased', 75000.00, 5, 'pomade.jpg'),
(2, 'Shampoo Anti-Dandruff', 55000.00, 98, 'shampoo.jpg'),
(3, 'Hair Tonic', 65000.00, 4, 'hairtonic.jpg'),
(4, 'Serum Rambut Rontok', 120000.00, 9, 'serum.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `data_booking`
--

CREATE TABLE `data_booking` (
  `id_booking` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `status` enum('pending','confirmed','done','cancel') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_booking`
--

INSERT INTO `data_booking` (`id_booking`, `id_pengguna`, `id_layanan`, `tanggal`, `jam`, `status`, `created_at`) VALUES
(54, 1, 2, '2025-11-24', '08:00:00', 'cancel', '2025-11-24 05:15:51'),
(55, 1, 1, '2025-11-24', '09:00:00', 'cancel', '2025-11-24 06:28:24'),
(56, 1, 2, '2025-11-24', '17:00:00', 'pending', '2025-11-24 06:42:49'),
(57, 1, 2, '2025-11-24', '13:00:00', 'cancel', '2025-11-24 06:49:04');

-- --------------------------------------------------------

--
-- Table structure for table `data_layanan`
--

CREATE TABLE `data_layanan` (
  `id_layanan` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_layanan`
--

INSERT INTO `data_layanan` (`id_layanan`, `nama_layanan`, `harga`, `deskripsi`) VALUES
(1, 'Haircut', 50000.00, 'Potongan rambut rapi dan sesuai gaya Anda'),
(2, 'Hair Coloring', 150000.00, 'Pewarnaan rambut dengan kualitas terbaik'),
(3, 'Keramas', 30000.00, 'Perawatan cuci rambut yang menyegarkan'),
(4, 'Creambath', 100000.00, 'Perawatan rambut agar sehat dan berkilau');

-- --------------------------------------------------------

--
-- Table structure for table `data_pengguna`
--

CREATE TABLE `data_pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_pengguna`
--

INSERT INTO `data_pengguna` (`id_pengguna`, `nama`, `email`, `password`, `role`, `no_hp`, `alamat`) VALUES
(1, 'raka rio', 'rakariooo3@gmail.com', '$2y$10$P9DOEPG/muUxl1ziQ0cBQuYjGTb7r98vEmk6uaMBqbO1PbqwtlQ7W', 'user', NULL, NULL),
(4, 'Administrator', 'admin@barbershop.com', '$2y$10$A1PSJMepIImF7IOkPQb0M.T5i4rlgX7kcWD4mae0bHlStm.i4rXry', 'admin', '081234567890', 'Office Barbershop');

-- --------------------------------------------------------

--
-- Table structure for table `data_transaksi`
--

CREATE TABLE `data_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_booking` int(11) DEFAULT NULL,
  `id_barang` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `metode_bayar` enum('cash','transfer','ewallet') DEFAULT 'cash',
  `status_bayar` enum('belum','lunas') DEFAULT 'belum',
  `tanggal_bayar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_transaksi`
--

INSERT INTO `data_transaksi` (`id_transaksi`, `id_pengguna`, `id_booking`, `id_barang`, `total`, `metode_bayar`, `status_bayar`, `tanggal_bayar`) VALUES
(35, 1, NULL, 2, 110000.00, 'cash', 'belum', '2025-11-24 10:09:17'),
(36, 1, NULL, 4, 120000.00, 'cash', 'belum', '2025-11-24 10:09:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_barang`
--
ALTER TABLE `data_barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `data_booking`
--
ALTER TABLE `data_booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_layanan` (`id_layanan`);

--
-- Indexes for table `data_layanan`
--
ALTER TABLE `data_layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `data_pengguna`
--
ALTER TABLE `data_pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `data_transaksi`
--
ALTER TABLE `data_transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_booking` (`id_booking`),
  ADD KEY `id_barang` (`id_barang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_barang`
--
ALTER TABLE `data_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `data_booking`
--
ALTER TABLE `data_booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `data_layanan`
--
ALTER TABLE `data_layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `data_pengguna`
--
ALTER TABLE `data_pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `data_transaksi`
--
ALTER TABLE `data_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `data_booking`
--
ALTER TABLE `data_booking`
  ADD CONSTRAINT `data_booking_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `data_pengguna` (`id_pengguna`) ON DELETE CASCADE,
  ADD CONSTRAINT `data_booking_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `data_layanan` (`id_layanan`) ON DELETE CASCADE;

--
-- Constraints for table `data_transaksi`
--
ALTER TABLE `data_transaksi`
  ADD CONSTRAINT `data_transaksi_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `data_pengguna` (`id_pengguna`) ON DELETE CASCADE,
  ADD CONSTRAINT `data_transaksi_ibfk_2` FOREIGN KEY (`id_booking`) REFERENCES `data_booking` (`id_booking`) ON DELETE CASCADE,
  ADD CONSTRAINT `data_transaksi_ibfk_3` FOREIGN KEY (`id_barang`) REFERENCES `data_barang` (`id_barang`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
