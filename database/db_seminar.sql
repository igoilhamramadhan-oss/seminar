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
CREATE DATABASE IF NOT EXISTS `db_seminar` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_seminar`;

-- Dumping structure for table db_seminar.detail_transaksi
CREATE TABLE IF NOT EXISTS `detail_transaksi` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_transaksi` int DEFAULT NULL,
  `id_seminar` int NOT NULL,
  `jumlah_tiket` int DEFAULT NULL,
  `harga_satuan` int NOT NULL DEFAULT '0',
  `subtotal` int DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `id_transaksi` (`id_transaksi`),
  KEY `id_seminar` (`id_seminar`),
  CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`),
  CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_seminar`) REFERENCES `seminar` (`id_seminar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_seminar.detail_transaksi: ~0 rows (approximately)

-- Dumping structure for table db_seminar.seminar
CREATE TABLE IF NOT EXISTS `seminar` (
  `id_seminar` int NOT NULL AUTO_INCREMENT,
  `judul_seminar` varchar(150) NOT NULL,
  `pemateri` varchar(150) NOT NULL,
  `tanggal_seminar` date NOT NULL,
  `waktu` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `lokasi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `kuota` int NOT NULL,
  `harga` int NOT NULL DEFAULT '0',
  `deskripsi` text NOT NULL,
  PRIMARY KEY (`id_seminar`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_seminar.seminar: ~3 rows (approximately)
INSERT INTO `seminar` (`id_seminar`, `judul_seminar`, `pemateri`, `tanggal_seminar`, `waktu`, `lokasi`, `kuota`, `harga`, `deskripsi`) VALUES
	(1, 'Mobile Development', 'Fajar Mahardika', '2027-01-14', '09.00', 'Auditorium', 30, 50000, 'Mobile Development using Flutter'),
	(2, 'Web Development', 'Kukuh Muhammad', '2027-01-15', '09.00', 'Auditorium', 35, 75000, 'Fullstack Web Development with Vibe Coding'),
	(3, 'UI/UX Design', 'Abdul Muin', '2027-01-06', '09.00', 'Auditorium', 40, 0, 'Create Prototype of Mobile Design');

-- Dumping structure for table db_seminar.transaksi
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id_transaksi` int NOT NULL AUTO_INCREMENT,
  `id_user` int DEFAULT NULL,
  `tanggal_transaksi` datetime DEFAULT NULL,
  `nama_pendaftar` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `total_bayar` int DEFAULT NULL,
  PRIMARY KEY (`id_transaksi`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_seminar.transaksi: ~0 rows (approximately)

-- Dumping structure for table db_seminar.users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_seminar.users: ~1 rows (approximately)
INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES
	(1, 'Igo Ilham Ramadhan', 'igoo', '$2y$10$IOULSlNO1g7YYpfo8ApwWOUOHIOUt0AuLrVMABohRJv.SI7qeElhy', 'admin');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
