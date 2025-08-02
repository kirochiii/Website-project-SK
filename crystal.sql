-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2023 at 07:11 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crystal`
--

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `IDkriteria` int(11) NOT NULL,
  `namaKriteria` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`IDkriteria`, `namaKriteria`) VALUES
(1, 'Pandora'),
(2, 'Oro Italia'),
(3, 'Habib'),
(4, 'Swarovski'),
(6, 'lovisa');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `IDpengguna` int(12) NOT NULL,
  `namaPengguna` varchar(50) DEFAULT NULL,
  `noTel` varchar(14) DEFAULT NULL,
  `kataLaluan` varchar(8) NOT NULL,
  `status` varchar(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`IDpengguna`, `namaPengguna`, `noTel`, `kataLaluan`, `status`) VALUES
(0, 'admin', '', '0', 'ADMIN'),
(1111, '', '012345', '1', 'USER'),
(2108, 'fateh ', '012345', 'comel', 'USER'),
(2404, 'qai', '01164352633', 'comel', 'USER'),
(2424, 'abby ', '013322129', 'louis', 'USER'),
(2505, 'zafry', '213131412', 'haha', 'USER'),
(2911, 'tashi', '0187851449', '29112006', 'USER'),
(2912, 'ghina ', '0126508591', '4444', 'USER');

-- --------------------------------------------------------

--
-- Table structure for table `pilihan`
--

CREATE TABLE `pilihan` (
  `IDpengguna` int(12) DEFAULT NULL,
  `IDproduk` int(11) DEFAULT NULL,
  `tarikh` date DEFAULT NULL,
  `IDkriteria` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pilihan`
--

INSERT INTO `pilihan` (`IDpengguna`, `IDproduk`, `tarikh`, `IDkriteria`) VALUES
(2404, 1004, '0000-00-00', 16),
(2911, 1003, '0000-00-00', 25),
(2404, 1005, '0000-00-00', 27);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `IDproduk` int(11) NOT NULL,
  `namaProduk` varchar(50) NOT NULL,
  `harga` decimal(7,2) NOT NULL,
  `ciri1` varchar(50) DEFAULT NULL,
  `ciri2` varchar(50) DEFAULT NULL,
  `ciri3` varchar(50) DEFAULT NULL,
  `gambar` varchar(100) DEFAULT NULL,
  `IDkriteria` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`IDproduk`, `namaProduk`, `harga`, `ciri1`, `ciri2`, `ciri3`, `gambar`, `IDkriteria`) VALUES
(1001, 'Sparkling Drop Tennis Bracelet', '619.00', '14k Rose Gold', 'Clear', 'Cubic Zirconia', 'sparkling drop tennis bracelet pandora.jpg', 1),
(1002, 'Sparkling Pave Bars Bracelet', '619.00', 'PANDORA Rose', 'Clear', 'Cubic Zirconia', 'Sparkling Pave Bars Bracelet.jpg', 1),
(1003, 'Moore Yellow Gold Bracelet', '995.00', '916 Yellow Gold', 'Gold', 'No Stone', 'habib moore yellow gold bracelet.jpg', 3),
(1004, 'Latisha Bracelet', '695.00', 'Rose Gold-Tone Plated, Crystals, Ceralun', 'Multicolored', 'No Stone', 'Latisha Bracelet.jpeg', 4),
(1005, '916 Yellow And Rose Gold Bangle', '2575.00', '916/22k gold', 'Yellow and Rose Gold', 'No Stone', 'oro italia.jpg', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`IDkriteria`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`IDpengguna`);

--
-- Indexes for table `pilihan`
--
ALTER TABLE `pilihan`
  ADD KEY `IDPengguna` (`IDpengguna`),
  ADD KEY `IDProduk` (`IDproduk`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`IDproduk`),
  ADD KEY `IDKriteria` (`IDkriteria`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `IDkriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `IDproduk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1006;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pilihan`
--
ALTER TABLE `pilihan`
  ADD CONSTRAINT `pilihan_pengguna` FOREIGN KEY (`IDPengguna`) REFERENCES `pengguna` (`IDPengguna`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pilihan_produk` FOREIGN KEY (`IDProduk`) REFERENCES `produk` (`IDProduk`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_kriteria` FOREIGN KEY (`IDKriteria`) REFERENCES `kriteria` (`IDKriteria`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
