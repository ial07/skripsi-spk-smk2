-- MySQL dump 10.13  Distrib 9.5.0, for macos26.1 (arm64)
--
-- Host: localhost    Database: db_spk_smk2
-- ------------------------------------------------------
-- Server version	9.5.0

CREATE DATABASE IF NOT EXISTS `db_spk_smk2`;
USE `db_spk_smk2`;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup 
--


--
-- Table structure for table `tbl_hasil`
--

DROP TABLE IF EXISTS `tbl_hasil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_hasil` (
  `id_hasil` int NOT NULL AUTO_INCREMENT,
  `id_siswa` int NOT NULL,
  `id_jurusan` int NOT NULL,
  `skor_total` decimal(10,4) NOT NULL,
  `peringkat` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_hasil`),
  KEY `id_siswa` (`id_siswa`),
  KEY `id_jurusan` (`id_jurusan`),
  CONSTRAINT `tbl_hasil_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `tbl_siswa` (`id_siswa`) ON DELETE CASCADE,
  CONSTRAINT `tbl_hasil_ibfk_2` FOREIGN KEY (`id_jurusan`) REFERENCES `tbl_jurusan` (`id_jurusan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=451 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_hasil`
--

LOCK TABLES `tbl_hasil` WRITE;
/*!40000 ALTER TABLE `tbl_hasil` DISABLE KEYS */;
INSERT INTO `tbl_hasil` VALUES (401,7,1,83.7500,1,'2026-06-14 07:08:38'),(402,7,2,83.7500,2,'2026-06-14 07:08:38'),(403,7,3,83.7500,3,'2026-06-14 07:08:38'),(404,7,4,83.7500,4,'2026-06-14 07:08:38'),(405,7,5,83.7500,5,'2026-06-14 07:08:38'),(406,6,1,83.5000,1,'2026-06-14 07:08:38'),(407,6,2,83.5000,2,'2026-06-14 07:08:38'),(408,6,3,83.5000,3,'2026-06-14 07:08:38'),(409,6,4,83.5000,4,'2026-06-14 07:08:38'),(410,6,5,83.5000,5,'2026-06-14 07:08:38'),(411,5,1,81.2500,1,'2026-06-14 07:08:38'),(412,5,2,81.2500,2,'2026-06-14 07:08:38'),(413,5,3,81.2500,3,'2026-06-14 07:08:38'),(414,5,4,81.2500,4,'2026-06-14 07:08:38'),(415,5,5,81.2500,5,'2026-06-14 07:08:38'),(416,4,2,78.7500,1,'2026-06-14 07:08:38'),(417,4,3,78.7500,2,'2026-06-14 07:08:38'),(418,4,1,78.7500,3,'2026-06-14 07:08:38'),(419,4,4,78.7500,4,'2026-06-14 07:08:38'),(420,4,5,78.7500,5,'2026-06-14 07:08:38'),(421,8,2,78.0000,1,'2026-06-14 07:08:38'),(422,8,3,78.0000,2,'2026-06-14 07:08:38'),(423,8,4,78.0000,3,'2026-06-14 07:08:38'),(424,8,1,78.0000,4,'2026-06-14 07:08:38'),(425,8,5,78.0000,5,'2026-06-14 07:08:38'),(426,9,3,77.4000,1,'2026-06-14 07:08:38'),(427,9,4,77.4000,2,'2026-06-14 07:08:38'),(428,9,2,77.4000,3,'2026-06-14 07:08:38'),(429,9,5,77.4000,4,'2026-06-14 07:08:38'),(430,9,1,77.4000,5,'2026-06-14 07:08:38'),(431,1,3,77.2500,1,'2026-06-14 07:08:38'),(432,1,4,77.2500,2,'2026-06-14 07:08:38'),(433,1,2,77.2500,3,'2026-06-14 07:08:38'),(434,1,5,77.2500,4,'2026-06-14 07:08:38'),(435,1,1,77.2500,5,'2026-06-14 07:08:38'),(436,2,3,77.2500,1,'2026-06-14 07:08:38'),(437,2,4,77.2500,2,'2026-06-14 07:08:38'),(438,2,2,77.2500,3,'2026-06-14 07:08:38'),(439,2,5,77.2500,4,'2026-06-14 07:08:38'),(440,2,1,77.2500,5,'2026-06-14 07:08:38'),(441,3,5,71.0000,1,'2026-06-14 07:08:38'),(442,3,4,71.0000,2,'2026-06-14 07:08:38'),(443,3,3,71.0000,3,'2026-06-14 07:08:38'),(444,3,2,71.0000,4,'2026-06-14 07:08:38'),(445,3,1,71.0000,5,'2026-06-14 07:08:38'),(446,10,5,70.7500,1,'2026-06-14 07:08:38'),(447,10,4,70.7500,2,'2026-06-14 07:08:38'),(448,10,3,70.7500,3,'2026-06-14 07:08:38'),(449,10,2,70.7500,4,'2026-06-14 07:08:38'),(450,10,1,70.7500,5,'2026-06-14 07:08:38');
/*!40000 ALTER TABLE `tbl_hasil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_jurusan`
--

DROP TABLE IF EXISTS `tbl_jurusan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_jurusan` (
  `id_jurusan` int NOT NULL AUTO_INCREMENT,
  `kode_jurusan` varchar(20) NOT NULL,
  `nama_jurusan` varchar(100) NOT NULL,
  `deskripsi` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jurusan`),
  UNIQUE KEY `kode_jurusan` (`kode_jurusan`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_jurusan`
--

LOCK TABLES `tbl_jurusan` WRITE;
/*!40000 ALTER TABLE `tbl_jurusan` DISABLE KEYS */;
INSERT INTO `tbl_jurusan` VALUES (1,'TKJ','Teknik Komputer dan Jaringan','Jurusan jaringan komputer','2026-06-14 06:33:37'),(2,'DKV','Desain Komunikasi Visual','Jurusan berfokus pada desain grafis dan multimedia','2026-06-14 06:33:37'),(3,'AKL','Akuntansi','Jurusan berfokus pada akuntansi dan administrasi keuangan','2026-06-14 06:33:37'),(4,'MP','Manajemen Perkantoran','Jurusan berfokus pada administrasi dan manajemen perkantoran','2026-06-14 06:33:37'),(5,'KUL','Kuliner','Jurusan berfokus pada seni memasak dan pengolahan makanan','2026-06-14 06:33:37');
/*!40000 ALTER TABLE `tbl_jurusan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_kriteria`
--

DROP TABLE IF EXISTS `tbl_kriteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_kriteria` (
  `id_kriteria` int NOT NULL AUTO_INCREMENT,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `bobot` decimal(5,2) NOT NULL,
  `jenis` enum('benefit','cost') NOT NULL DEFAULT 'benefit',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kriteria`),
  UNIQUE KEY `kode_kriteria` (`kode_kriteria`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_kriteria`
--

LOCK TABLES `tbl_kriteria` WRITE;
/*!40000 ALTER TABLE `tbl_kriteria` DISABLE KEYS */;
INSERT INTO `tbl_kriteria` VALUES (1,'C1','Minat',25.00,'benefit','2026-06-14 06:33:37'),(2,'C2','Nilai Akademik',20.00,'benefit','2026-06-14 06:33:37'),(3,'C3','Tes Bakat',20.00,'benefit','2026-06-14 06:33:37'),(4,'C4','Dukungan Orang Tua',15.00,'benefit','2026-06-14 06:33:37'),(5,'C5','Peluang Kerja',20.00,'benefit','2026-06-14 06:33:37');
/*!40000 ALTER TABLE `tbl_kriteria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_nilai`
--

DROP TABLE IF EXISTS `tbl_nilai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_nilai` (
  `id_nilai` int NOT NULL AUTO_INCREMENT,
  `id_siswa` int NOT NULL,
  `id_kriteria` int NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_nilai`),
  UNIQUE KEY `id_siswa` (`id_siswa`,`id_kriteria`),
  KEY `id_kriteria` (`id_kriteria`),
  CONSTRAINT `tbl_nilai_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `tbl_siswa` (`id_siswa`) ON DELETE CASCADE,
  CONSTRAINT `tbl_nilai_ibfk_2` FOREIGN KEY (`id_kriteria`) REFERENCES `tbl_kriteria` (`id_kriteria`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_nilai`
--

LOCK TABLES `tbl_nilai` WRITE;
/*!40000 ALTER TABLE `tbl_nilai` DISABLE KEYS */;
INSERT INTO `tbl_nilai` VALUES (1,1,1,80.00,'2026-06-14 06:33:37'),(2,1,2,70.00,'2026-06-14 06:33:37'),(3,1,3,80.00,'2026-06-14 06:33:37'),(4,1,4,75.00,'2026-06-14 06:33:37'),(5,1,5,80.00,'2026-06-14 06:33:37'),(6,2,1,75.00,'2026-06-14 06:33:37'),(7,2,2,80.00,'2026-06-14 06:33:37'),(8,2,3,80.00,'2026-06-14 06:33:37'),(9,2,4,70.00,'2026-06-14 06:33:37'),(10,2,5,80.00,'2026-06-14 06:33:37'),(11,3,1,70.00,'2026-06-14 06:33:37'),(12,3,2,70.00,'2026-06-14 06:33:37'),(13,3,3,75.00,'2026-06-14 06:33:37'),(14,3,4,70.00,'2026-06-14 06:33:37'),(15,3,5,70.00,'2026-06-14 06:33:37'),(16,4,1,80.00,'2026-06-14 06:33:37'),(17,4,2,80.00,'2026-06-14 06:33:37'),(18,4,3,70.00,'2026-06-14 06:33:37'),(19,4,4,85.00,'2026-06-14 06:33:37'),(20,4,5,80.00,'2026-06-14 06:33:37'),(21,5,1,85.00,'2026-06-14 06:33:37'),(22,5,2,85.00,'2026-06-14 06:33:37'),(23,5,3,70.00,'2026-06-14 06:33:37'),(24,5,4,80.00,'2026-06-14 06:33:37'),(25,5,5,85.00,'2026-06-14 06:33:37'),(26,6,1,90.00,'2026-06-14 06:33:37'),(27,6,2,80.00,'2026-06-14 06:33:37'),(28,6,3,85.00,'2026-06-14 06:33:37'),(29,6,4,80.00,'2026-06-14 06:33:37'),(30,6,5,80.00,'2026-06-14 06:33:37'),(31,7,1,95.00,'2026-06-14 06:33:37'),(32,7,2,80.00,'2026-06-14 06:33:37'),(33,7,3,80.00,'2026-06-14 06:33:37'),(34,7,4,80.00,'2026-06-14 06:33:37'),(35,7,5,80.00,'2026-06-14 06:33:37'),(36,8,1,80.00,'2026-06-14 06:33:37'),(37,8,2,80.00,'2026-06-14 06:33:37'),(38,8,3,70.00,'2026-06-14 06:33:37'),(39,8,4,80.00,'2026-06-14 06:33:37'),(40,8,5,80.00,'2026-06-14 06:33:37'),(41,9,1,80.00,'2026-06-14 06:33:37'),(42,9,2,85.00,'2026-06-14 06:33:37'),(43,9,3,70.00,'2026-06-14 06:33:37'),(44,9,4,80.00,'2026-06-14 06:33:37'),(45,9,5,72.00,'2026-06-14 06:33:37'),(46,10,1,70.00,'2026-06-14 06:33:37'),(47,10,2,70.00,'2026-06-14 06:33:37'),(48,10,3,70.00,'2026-06-14 06:33:37'),(49,10,4,75.00,'2026-06-14 06:33:37'),(50,10,5,70.00,'2026-06-14 06:33:37');
/*!40000 ALTER TABLE `tbl_nilai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_nilai_jurusan`
--

DROP TABLE IF EXISTS `tbl_nilai_jurusan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_nilai_jurusan` (
  `id_nilai_jurusan` int NOT NULL AUTO_INCREMENT,
  `id_jurusan` int NOT NULL,
  `id_kriteria` int NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id_nilai_jurusan`),
  KEY `id_jurusan` (`id_jurusan`),
  KEY `id_kriteria` (`id_kriteria`),
  CONSTRAINT `tbl_nilai_jurusan_ibfk_1` FOREIGN KEY (`id_jurusan`) REFERENCES `tbl_jurusan` (`id_jurusan`) ON DELETE CASCADE,
  CONSTRAINT `tbl_nilai_jurusan_ibfk_2` FOREIGN KEY (`id_kriteria`) REFERENCES `tbl_kriteria` (`id_kriteria`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_nilai_jurusan`
--

LOCK TABLES `tbl_nilai_jurusan` WRITE;
/*!40000 ALTER TABLE `tbl_nilai_jurusan` DISABLE KEYS */;
INSERT INTO `tbl_nilai_jurusan` VALUES (1,1,1,80.00),(2,1,2,85.00),(3,1,3,85.00),(4,1,4,70.00),(5,1,5,80.00),(6,2,1,80.00),(7,2,2,80.00),(8,2,3,80.00),(9,2,4,70.00),(10,2,5,80.00),(11,3,1,80.00),(12,3,2,80.00),(13,3,3,75.00),(14,3,4,70.00),(15,3,5,80.00),(16,4,1,80.00),(17,4,2,80.00),(18,4,3,70.00),(19,4,4,70.00),(20,4,5,80.00),(21,5,1,75.00),(22,5,2,80.00),(23,5,3,70.00),(24,5,4,70.00),(25,5,5,80.00);
/*!40000 ALTER TABLE `tbl_nilai_jurusan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_pengguna`
--

DROP TABLE IF EXISTS `tbl_pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_pengguna` (
  `id_pengguna` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `level` enum('admin') DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_pengguna`
--

LOCK TABLES `tbl_pengguna` WRITE;
/*!40000 ALTER TABLE `tbl_pengguna` DISABLE KEYS */;
INSERT INTO `tbl_pengguna` VALUES (1,'admin','0192023a7bbd73250516f069df18b500','Administrator','admin','2026-06-14 06:33:37');
/*!40000 ALTER TABLE `tbl_pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_siswa`
--

DROP TABLE IF EXISTS `tbl_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_siswa` (
  `id_siswa` int NOT NULL AUTO_INCREMENT,
  `nisn` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_siswa`),
  UNIQUE KEY `nisn` (`nisn`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_siswa`
--

LOCK TABLES `tbl_siswa` WRITE;
/*!40000 ALTER TABLE `tbl_siswa` DISABLE KEYS */;
INSERT INTO `tbl_siswa` VALUES (1,'0012345671','Aisah','P','Curup','2007-03-15','Curup','2026-06-14 06:33:37'),(2,'0012345672','Cinta Olivia','P','Curup','2007-05-20','Curup Timur','2026-06-14 06:33:37'),(3,'0012345673','Dapa Ardiansyah','L','Rejang Lebong','2006-11-10','Duku Ulu','2026-06-14 06:33:37'),(4,'0012345674','Arif Hidayat','L','Curup','2007-01-25','Curup','2026-06-14 06:33:37'),(5,'0012345675','Izza Humairah','P','Curup','2007-07-08','Curup Tengah','2026-06-14 06:33:37'),(6,'0012345676','Pipit Dara Wangi','P','Bengkulu','2006-09-12','Curup Utara','2026-06-14 06:33:37'),(7,'0012345677','Arum Aryani','P','Curup','2007-02-18','Curup','2026-06-14 06:33:37'),(8,'0012345678','Amelia','P','Rejang Lebong','2007-04-30','Duku Ulu','2026-06-14 06:33:37'),(9,'0012345679','Marsel','L','Curup','2006-12-05','Curup Timur','2026-06-14 06:33:37'),(10,'0012345680','Alfathir Rasya T','L','Curup','2007-08-22','Curup','2026-06-14 06:33:37');
/*!40000 ALTER TABLE `tbl_siswa` ENABLE KEYS */;
UNLOCK TABLES;
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-14 14:11:49
