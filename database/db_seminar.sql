-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_seminar
CREATE DATABASE `db_seminar` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_seminar`;

-- Dumping structure for table db_seminar.detail_transaksi
CREATE TABLE `detail_transaksi` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_transaksi` int NOT NULL,
  `id_seminar` int NOT NULL,
  `jumlah_tiket` int NOT NULL,
  `harga_satuan` int NOT NULL DEFAULT '0',
  `subtotal` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_detail`),
  KEY `fk_detail_transaksi` (`id_transaksi`),
  KEY `fk_detail_seminar` (`id_seminar`),
  CONSTRAINT `fk_detail_seminar` FOREIGN KEY (`id_seminar`) REFERENCES `seminar` (`id_seminar`),
  CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_seminar.detail_transaksi: ~0 rows (approximately)

-- Dumping structure for table db_seminar.seminar
CREATE TABLE `seminar` (
  `id_seminar` int NOT NULL AUTO_INCREMENT,
  `judul_seminar` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `pemateri` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_seminar` date NOT NULL,
  `waktu` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `lokasi` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `kuota` int NOT NULL,
  `harga` int NOT NULL DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'default-poster.jpg',
  PRIMARY KEY (`id_seminar`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_seminar.seminar: ~3 rows (approximately)
INSERT INTO `seminar` (`id_seminar`, `judul_seminar`, `pemateri`, `tanggal_seminar`, `waktu`, `lokasi`, `kuota`, `harga`, `deskripsi`, `gambar`) VALUES
	(1, 'Mobile Development', 'Fajar Mahardika', '2027-01-14', '09.00 - 12.00 WIB', 'Auditorium', 30, 50000, 'Pengembangan aplikasi mobile menggunakan Flutter.', 'poster-mobile.jpg'),
	(2, 'Web Development', 'Kukuh Muhammad', '2027-01-15', '09.00 - 12.00 WIB', 'Auditorium', 35, 75000, 'Membangun aplikasi web dinamis menggunakan PHP dan MySQL.', 'poster-web.jpg'),
	(3, 'UI/UX Design', 'Abdul Muin', '2027-01-06', '09.00 - 12.00 WIB', 'Auditorium', 40, 0, 'Merancang antarmuka dan prototipe aplikasi mobile.', 'poster-uiux.jpg');

-- Dumping structure for table db_seminar.transaksi
CREATE TABLE `transaksi` (
  `id_transaksi` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `tanggal_transaksi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nama_pendaftar` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `total_bayar` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_transaksi`),
  KEY `fk_transaksi_user` (`id_user`),
  CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_seminar.transaksi: ~0 rows (approximately)

-- Dumping structure for table db_seminar.users
CREATE TABLE `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_seminar.users: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
