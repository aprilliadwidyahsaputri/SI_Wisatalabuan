-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2025 at 01:31 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_wisata`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_akomodasi`
--

CREATE TABLE `tb_akomodasi` (
  `id` int(11) NOT NULL,
  `nama_akomodasi` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `harga_permalam` int(255) NOT NULL,
  `fasilitas` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_akomodasi`
--

INSERT INTO `tb_akomodasi` (`id`, `nama_akomodasi`, `lokasi`, `harga_permalam`, `fasilitas`) VALUES
(2, 'Hotel', 'Labuan Bajo', 150000, 'kamar mandi, ac');

-- --------------------------------------------------------

--
-- Table structure for table `tb_destinasi_wisata`
--

CREATE TABLE `tb_destinasi_wisata` (
  `id` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `nama_destinasi` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `harga_tiket` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_destinasi_wisata`
--

INSERT INTO `tb_destinasi_wisata` (`id`, `gambar`, `nama_destinasi`, `lokasi`, `harga_tiket`) VALUES
(3, 'destinasi/QvkshZ6PqMkCfwowhR5HfZzP2JrRtXzcgkSC6yjB.jpg', 'Dwair Lelo Komodo', 'Jln. Transflores Kaper Labuan Bajo, Labuan Bajo', 50000);

-- --------------------------------------------------------

--
-- Table structure for table `tb_event`
--

CREATE TABLE `tb_event` (
  `id` int(11) NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `tanggal_waktu` datetime NOT NULL,
  `lokasi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_event`
--

INSERT INTO `tb_event` (`id`, `nama_event`, `tanggal_waktu`, `lokasi`) VALUES
(2, 'Konser', '2024-12-07 01:00:00', 'Labuan Bajo');

-- --------------------------------------------------------

--
-- Table structure for table `tb_paket_wisata`
--

CREATE TABLE `tb_paket_wisata` (
  `id` int(11) NOT NULL,
  `nama_wisata` varchar(255) NOT NULL,
  `destinasi` varchar(255) NOT NULL,
  `harga` int(255) NOT NULL,
  `fasilitas` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_paket_wisata`
--

INSERT INTO `tb_paket_wisata` (`id`, `nama_wisata`, `destinasi`, `harga`, `fasilitas`) VALUES
(3, 'Wahana', 'Labuan Bajo', 10000, 'kamar mandi');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tanggal_join` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id`, `nama`, `email`, `password`, `tanggal_join`) VALUES
(1, 'Admin 1', 'admin@mail.com', '$2y$12$XkdkQUmytc5Hh6tM796iReXVmHQ9eQBtr5w1b1WyoTwp6kpPaNDxO', '2024-12-07'),
(2, 'april', 'aprillia@gmail.com', '$2y$12$8wPfPuNU9SHgfvCAKr9MkuGE.s8fCru6AEACYQOMVIImQ4jBbooe.', '2024-12-23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_akomodasi`
--
ALTER TABLE `tb_akomodasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_destinasi_wisata`
--
ALTER TABLE `tb_destinasi_wisata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_event`
--
ALTER TABLE `tb_event`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_paket_wisata`
--
ALTER TABLE `tb_paket_wisata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_akomodasi`
--
ALTER TABLE `tb_akomodasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_destinasi_wisata`
--
ALTER TABLE `tb_destinasi_wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_event`
--
ALTER TABLE `tb_event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_paket_wisata`
--
ALTER TABLE `tb_paket_wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
