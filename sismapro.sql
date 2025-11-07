-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 17, 2023 at 03:36 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sismapro`
--

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `nip` int(50) NOT NULL,
  `nama_dosen` varchar(70) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`nip`, `nama_dosen`, `email`, `password`, `role`) VALUES
(68407, 'Silvana Rasio Henim, S.S.T., M.T.', 'silvana@pcr.ac.id', 'silvana', 'Kaprodi'),
(78303, 'Ibnu Surya, S.T., M.T.', 'ibnu@pcr.ac.id', 'ibnu', 'Dosen'),
(138703, 'Muhammad Ihsan Zul, S.Pd., M.Eng.', 'ihsan@pcr.ac.id', 'ihsan', 'Dosen'),
(159007, 'Jan Alif Kreshna, S.ST., M.Sc.', 'janalif@pcr.ac.id', 'janalif', 'Dosen'),
(199105, 'Yuliska, S.T., M.Eng.', 'yuliska@pcr.ac.id', 'yuliska', 'Dosen');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_progres`
--

CREATE TABLE `laporan_progres` (
  `id_laporan` int(50) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `tgl_lapor` date DEFAULT NULL,
  `nim` int(11) DEFAULT NULL,
  `id_penugasan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_progres`
--

INSERT INTO `laporan_progres` (`id_laporan`, `deskripsi`, `tgl_lapor`, `nim`, `id_penugasan`) VALUES
(10, 'Sudah\r\n', '2023-07-16', 2222, 52),
(11, 'Ya pak', '2023-07-16', 1111, 53),
(12, 'Sudah\r\n', '2023-07-16', 2222, 55),
(13, 'Ya', '2023-07-16', 1111, 56),
(14, 'Yoi', '2023-07-16', 2222, 58),
(15, 'Magang sudah selesai', '2023-07-16', 1111, 59);

-- --------------------------------------------------------

--
-- Table structure for table `magang`
--

CREATE TABLE `magang` (
  `id_magang` int(50) NOT NULL,
  `judul` varchar(70) DEFAULT NULL,
  `tempat` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `kuota` int(50) DEFAULT NULL,
  `tgl_mulai` date DEFAULT NULL,
  `tgl_akhir` date DEFAULT NULL,
  `TAK` int(50) DEFAULT NULL,
  `nip` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `magang`
--

INSERT INTO `magang` (`id_magang`, `judul`, `tempat`, `status`, `kuota`, `tgl_mulai`, `tgl_akhir`, `TAK`, `nip`) VALUES
(53, 'Menjadi AIL Praktikum SO', 'R.225', 'Approved', 2, '2023-04-01', '2023-04-02', 5, 78303),
(54, 'Membuat Deisgn Web 3', 'PT Pertamina', 'Approved', 1, '2023-07-17', '2023-07-19', 5, 68407),
(55, 'Membeli Ayam Geprek', 'Madani', 'Approved', 2, '2023-07-16', '2023-07-19', 5, 68407),
(56, 'Design Web 4', 'PT PT AN2', 'Approved', 2, '2023-07-25', '2023-07-29', 5, 78303),
(59, 'A', 'T', 'Approved', 1, '2023-07-27', '2023-07-29', 5, 68407),
(60, 'Membuat Kopi', 'sh', 'Not Approved', 2, '2023-07-17', '2023-07-27', 2, 68407),
(61, 'Membuat Kopi 2', 'SH', 'Not Approved', 2, '2023-07-17', '2023-07-19', 5, 68407),
(62, 'Membuat Kopi 3 ', 'SH', 'Not Approved', 2, '2023-07-17', '2023-07-29', 5, 78303),
(63, 'Membuat Kopi 3 ', 'SH', 'Not Approved', 2, '2023-07-17', '2023-07-29', 5, 78303);

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` int(50) NOT NULL,
  `nama_mahasiswa` varchar(70) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `generasi` int(50) DEFAULT NULL,
  `jum_tak` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama_mahasiswa`, `email`, `password`, `generasi`, `jum_tak`) VALUES
(1111, 'Anang Hardanto', 'Anang22ti@mahasiswa.pcr.ac.id', 'anang', 22, 60),
(2222, 'Ikhsan Damasraya', 'Ikhsan22ti@mahasiswa.pcr.ac.id', 'ikhsan', 22, 70),
(3333, 'M.Raenando P. F.', 'Raenando22ti@mahasiswa.pcr.ac.id', 'raenando', 22, 50),
(4444, 'Mohd. Azdnan Nazrien', 'Mohd.22ti@mahasiswa.pcr.ac.id', 'adznan', 22, 60),
(5555, 'Raihan Khairiyah', 'khairiyah22ti@mahasiswa.pcr.ac.id', 'raihan', 22, 45);

-- --------------------------------------------------------

--
-- Table structure for table `penugasan`
--

CREATE TABLE `penugasan` (
  `id_penugasan` int(50) NOT NULL,
  `nip` int(50) DEFAULT NULL,
  `nim` int(50) DEFAULT NULL,
  `id_magang` int(50) DEFAULT NULL,
  `tgl_post` date DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `tak` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penugasan`
--

INSERT INTO `penugasan` (`id_penugasan`, `nip`, `nim`, `id_magang`, `tgl_post`, `keterangan`, `tak`) VALUES
(52, 78303, 2222, 53, '2023-07-17', 'TAK Done', 5),
(53, 78303, 1111, 53, '2023-07-17', 'TAK Done', 5),
(55, 68407, 2222, 54, '2023-07-17', 'TAK Done', 5),
(56, 68407, 1111, 54, '2023-07-17', 'TAK Done', 5),
(58, 68407, 2222, 55, '2023-07-17', 'TAK Done', 5),
(59, 68407, 1111, 55, '2023-07-17', 'TAK Done', 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`nip`);

--
-- Indexes for table `laporan_progres`
--
ALTER TABLE `laporan_progres`
  ADD PRIMARY KEY (`id_laporan`),
  ADD KEY `fk_mahasiswa` (`nim`),
  ADD KEY `fk_laporan_progres_penugasan` (`id_penugasan`);

--
-- Indexes for table `magang`
--
ALTER TABLE `magang`
  ADD PRIMARY KEY (`id_magang`),
  ADD KEY `nip` (`nip`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indexes for table `penugasan`
--
ALTER TABLE `penugasan`
  ADD PRIMARY KEY (`id_penugasan`),
  ADD KEY `nip` (`nip`),
  ADD KEY `nim` (`nim`),
  ADD KEY `id_magang` (`id_magang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `laporan_progres`
--
ALTER TABLE `laporan_progres`
  MODIFY `id_laporan` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `magang`
--
ALTER TABLE `magang`
  MODIFY `id_magang` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `penugasan`
--
ALTER TABLE `penugasan`
  MODIFY `id_penugasan` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `laporan_progres`
--
ALTER TABLE `laporan_progres`
  ADD CONSTRAINT `fk_laporan_progres_penugasan` FOREIGN KEY (`id_penugasan`) REFERENCES `penugasan` (`id_penugasan`),
  ADD CONSTRAINT `fk_mahasiswa` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`);

--
-- Constraints for table `magang`
--
ALTER TABLE `magang`
  ADD CONSTRAINT `magang_ibfk_1` FOREIGN KEY (`nip`) REFERENCES `dosen` (`nip`);

--
-- Constraints for table `penugasan`
--
ALTER TABLE `penugasan`
  ADD CONSTRAINT `penugasan_ibfk_1` FOREIGN KEY (`nip`) REFERENCES `dosen` (`nip`),
  ADD CONSTRAINT `penugasan_ibfk_2` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`),
  ADD CONSTRAINT `penugasan_ibfk_3` FOREIGN KEY (`id_magang`) REFERENCES `magang` (`id_magang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
