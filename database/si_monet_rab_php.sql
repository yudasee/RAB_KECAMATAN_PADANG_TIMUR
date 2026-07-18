-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: si_monet_rab_php
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `si_monet_rab_php`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `si_monet_rab_php` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `si_monet_rab_php`;

--
-- Table structure for table `evaluasi`
--

DROP TABLE IF EXISTS `evaluasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `evaluasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rab_id` bigint(20) unsigned NOT NULL,
  `realisasi_id` bigint(20) unsigned NOT NULL,
  `kode_belanja` varchar(100) NOT NULL,
  `target_volume` decimal(15,2) NOT NULL,
  `realisasi_volume` decimal(15,2) NOT NULL,
  `persentase_realisasi_fisik` decimal(8,2) NOT NULL,
  `persentase_realisasi_keuangan` decimal(8,2) NOT NULL,
  `hasil` enum('Efektif','Efisien','Kurang Efektif') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rab_id` (`rab_id`),
  UNIQUE KEY `realisasi_id` (`realisasi_id`),
  KEY `idx_evaluasi_hasil` (`hasil`),
  CONSTRAINT `fk_evaluasi_rab` FOREIGN KEY (`rab_id`) REFERENCES `rab` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_evaluasi_realisasi` FOREIGN KEY (`realisasi_id`) REFERENCES `realisasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `evaluasi`
--

LOCK TABLES `evaluasi` WRITE;
/*!40000 ALTER TABLE `evaluasi` DISABLE KEYS */;
INSERT INTO `evaluasi` VALUES (1,1,1,'5.1.02.01.01.0001',12.00,11.00,91.67,91.67,'Efektif','2026-07-14 05:19:59','2026-07-14 05:19:59'),(2,2,2,'5.1.02.01.01.0002',10.00,9.50,95.00,95.00,'Efektif','2026-07-14 05:19:59','2026-07-14 05:19:59'),(3,3,3,'5.2.02.01.01.0001',5.00,3.00,60.00,90.00,'Kurang Efektif','2026-07-14 05:19:59','2026-07-14 05:19:59'),(4,4,4,'5.2.02.01.01.0002',8.00,8.00,100.00,100.00,'Efektif','2026-07-14 05:19:59','2026-07-14 05:19:59'),(5,5,5,'5.3.01.01.01.0001',20.00,18.00,90.00,110.00,'Kurang Efektif','2026-07-14 05:19:59','2026-07-14 05:19:59'),(6,6,6,'5.1.02.02.01.0001',12.00,12.00,100.00,97.78,'Efisien','2026-07-14 05:19:59','2026-07-14 05:19:59');
/*!40000 ALTER TABLE `evaluasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `monitoring`
--

DROP TABLE IF EXISTS `monitoring`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `monitoring` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rab_id` bigint(20) unsigned NOT NULL,
  `realisasi_id` bigint(20) unsigned NOT NULL,
  `kode_belanja` varchar(100) NOT NULL,
  `pagu_anggaran` decimal(18,2) NOT NULL,
  `realisasi_anggaran` decimal(18,2) NOT NULL,
  `persentase_realisasi_keuangan` decimal(8,2) NOT NULL,
  `kategori` enum('Baik','Cukup','Kurang') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rab_id` (`rab_id`),
  UNIQUE KEY `realisasi_id` (`realisasi_id`),
  KEY `idx_monitoring_kategori` (`kategori`),
  CONSTRAINT `fk_monitoring_rab` FOREIGN KEY (`rab_id`) REFERENCES `rab` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_monitoring_realisasi` FOREIGN KEY (`realisasi_id`) REFERENCES `realisasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `monitoring`
--

LOCK TABLES `monitoring` WRITE;
/*!40000 ALTER TABLE `monitoring` DISABLE KEYS */;
INSERT INTO `monitoring` VALUES (1,1,1,'5.1.02.01.01.0001',30000000.00,27500000.00,91.67,'Cukup','2026-07-14 05:19:59','2026-07-14 05:19:59'),(2,2,2,'5.1.02.01.01.0002',15000000.00,14250000.00,95.00,'Cukup','2026-07-14 05:19:59','2026-07-14 05:19:59'),(3,3,3,'5.2.02.01.01.0001',40000000.00,36000000.00,90.00,'Cukup','2026-07-14 05:19:59','2026-07-14 05:19:59'),(4,4,4,'5.2.02.01.01.0002',16000000.00,16000000.00,100.00,'Baik','2026-07-14 05:19:59','2026-07-14 05:19:59'),(5,5,5,'5.3.01.01.01.0001',10000000.00,11000000.00,110.00,'Baik','2026-07-14 05:19:59','2026-07-14 05:19:59'),(6,6,6,'5.1.02.02.01.0001',9000000.00,8800000.00,97.78,'Baik','2026-07-14 05:19:59','2026-07-14 05:19:59');
/*!40000 ALTER TABLE `monitoring` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rab`
--

DROP TABLE IF EXISTS `rab`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rab` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_belanja` varchar(100) NOT NULL,
  `program` varchar(255) NOT NULL,
  `kegiatan` varchar(255) NOT NULL,
  `sub_kegiatan` varchar(255) NOT NULL,
  `uraian_belanja` text NOT NULL,
  `target_volume` decimal(15,2) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `pagu_anggaran` decimal(18,2) NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_belanja` (`kode_belanja`),
  KEY `idx_rab_program_kegiatan` (`program`,`kegiatan`),
  KEY `fk_rab_user` (`created_by`),
  CONSTRAINT `fk_rab_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rab`
--

LOCK TABLES `rab` WRITE;
/*!40000 ALTER TABLE `rab` DISABLE KEYS */;
INSERT INTO `rab` VALUES (1,'5.1.02.01.01.0001','Program Penunjang Urusan Pemerintahan Daerah','Administrasi Umum Perangkat Daerah','Penyediaan Peralatan dan Perlengkapan Kantor','Belanja ATK Kantor Camat',12.00,'Paket',2500000.00,30000000.00,1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(2,'5.1.02.01.01.0002','Program Penunjang Urusan Pemerintahan Daerah','Administrasi Umum Perangkat Daerah','Penyediaan Bahan Logistik Kantor','Belanja Bahan Habis Pakai',10.00,'Bulan',1500000.00,15000000.00,1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(3,'5.2.02.01.01.0001','Program Pemberdayaan Masyarakat','Fasilitasi Pemberdayaan Masyarakat','Pembinaan Lembaga Kemasyarakatan','Belanja Jasa Konsultasi',5.00,'Kegiatan',8000000.00,40000000.00,1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(4,'5.2.02.01.01.0002','Program Pemberdayaan Masyarakat','Fasilitasi Pemberdayaan Masyarakat','Pelatihan Kewirausahaan','Belanja Honorarium Narasumber',8.00,'Kali',2000000.00,16000000.00,1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(5,'5.3.01.01.01.0001','Program Pengelolaan Ketentraman dan Ketertiban Umum','Koordinasi Ketentraman dan Ketertiban','Patroli dan Pengawasan','Belanja Perjalanan Dinas',20.00,'OH',500000.00,10000000.00,1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(6,'5.1.02.02.01.0001','Program Penunjang Urusan Pemerintahan Daerah','Penyediaan Jasa Komunikasi','Langganan Internet dan Telepon','Belanja Langganan Internet Kantor',12.00,'Bulan',750000.00,9000000.00,1,'2026-07-14 05:19:59','2026-07-14 05:19:59');
/*!40000 ALTER TABLE `rab` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `realisasi`
--

DROP TABLE IF EXISTS `realisasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `realisasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rab_id` bigint(20) unsigned NOT NULL,
  `kode_belanja` varchar(100) NOT NULL,
  `target_volume` decimal(15,2) NOT NULL,
  `realisasi_volume` decimal(15,2) NOT NULL,
  `pagu_anggaran` decimal(18,2) NOT NULL,
  `realisasi_anggaran` decimal(18,2) NOT NULL,
  `tanggal_realisasi` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rab_id` (`rab_id`),
  KEY `idx_realisasi_kode` (`kode_belanja`),
  KEY `idx_realisasi_tanggal` (`tanggal_realisasi`),
  KEY `fk_realisasi_user` (`created_by`),
  CONSTRAINT `fk_realisasi_rab` FOREIGN KEY (`rab_id`) REFERENCES `rab` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_realisasi_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `realisasi`
--

LOCK TABLES `realisasi` WRITE;
/*!40000 ALTER TABLE `realisasi` DISABLE KEYS */;
INSERT INTO `realisasi` VALUES (1,1,'5.1.02.01.01.0001',12.00,11.00,30000000.00,27500000.00,'2026-07-07','Data seeder awal',1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(2,2,'5.1.02.01.01.0002',10.00,9.50,15000000.00,14250000.00,'2026-06-08','Data seeder awal',1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(3,3,'5.2.02.01.01.0001',5.00,3.00,40000000.00,36000000.00,'2026-07-06','Data seeder awal',1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(4,4,'5.2.02.01.01.0002',8.00,8.00,16000000.00,16000000.00,'2026-07-03','Data seeder awal',1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(5,5,'5.3.01.01.01.0001',20.00,18.00,10000000.00,11000000.00,'2026-06-26','Data seeder awal',1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(6,6,'5.1.02.02.01.0001',12.00,12.00,9000000.00,8800000.00,'2026-05-23','Data seeder awal',1,'2026-07-14 05:19:59','2026-07-14 05:19:59');
/*!40000 ALTER TABLE `realisasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rekomendasi`
--

DROP TABLE IF EXISTS `rekomendasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rekomendasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rab_id` bigint(20) unsigned NOT NULL,
  `realisasi_id` bigint(20) unsigned NOT NULL,
  `kode_belanja` varchar(100) NOT NULL,
  `status_varians` varchar(50) NOT NULL,
  `monitoring` varchar(50) NOT NULL,
  `evaluasi` varchar(50) NOT NULL,
  `rekomendasi` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rab_id` (`rab_id`),
  UNIQUE KEY `realisasi_id` (`realisasi_id`),
  KEY `idx_rekomendasi_hasil` (`rekomendasi`),
  CONSTRAINT `fk_rekomendasi_rab` FOREIGN KEY (`rab_id`) REFERENCES `rab` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rekomendasi_realisasi` FOREIGN KEY (`realisasi_id`) REFERENCES `realisasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rekomendasi`
--

LOCK TABLES `rekomendasi` WRITE;
/*!40000 ALTER TABLE `rekomendasi` DISABLE KEYS */;
INSERT INTO `rekomendasi` VALUES (1,1,1,'5.1.02.01.01.0001','Favorable','Cukup','Efektif','Monitoring Berkala','Berdasarkan Status Varians (Favorable), Monitoring (Cukup), dan Evaluasi (Efektif).','2026-07-14 05:19:59','2026-07-14 05:19:59'),(2,2,2,'5.1.02.01.01.0002','Favorable','Cukup','Efektif','Monitoring Berkala','Berdasarkan Status Varians (Favorable), Monitoring (Cukup), dan Evaluasi (Efektif).','2026-07-14 05:19:59','2026-07-14 05:19:59'),(3,3,3,'5.2.02.01.01.0001','Favorable','Cukup','Kurang Efektif','Evaluasi Lanjutan','Berdasarkan Status Varians (Favorable), Monitoring (Cukup), dan Evaluasi (Kurang Efektif).','2026-07-14 05:19:59','2026-07-14 05:19:59'),(4,4,4,'5.2.02.01.01.0002','Favorable','Baik','Efektif','Dipertahankan','Berdasarkan Status Varians (Favorable), Monitoring (Baik), dan Evaluasi (Efektif).','2026-07-14 05:19:59','2026-07-14 05:19:59'),(5,5,5,'5.3.01.01.01.0001','Unfavorable','Baik','Kurang Efektif','Tindakan Korektif','Berdasarkan Status Varians (Unfavorable), Monitoring (Baik), dan Evaluasi (Kurang Efektif).','2026-07-14 05:19:59','2026-07-14 05:19:59'),(6,6,6,'5.1.02.02.01.0001','Favorable','Baik','Efisien','Dipertahankan','Berdasarkan Status Varians (Favorable), Monitoring (Baik), dan Evaluasi (Efisien).','2026-07-14 05:19:59','2026-07-14 05:19:59');
/*!40000 ALTER TABLE `rekomendasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pegawai','pimpinan') NOT NULL DEFAULT 'pegawai',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Pegawai Camat','pegawai','pegawai@padangtimur.go.id','$2y$10$MaDCXLV7Z2a3udNJppXIae10beL7FdR/YyBjMzAKLhsYlD5sxfnRu','pegawai',1,'2026-07-14 05:19:59','2026-07-14 05:19:59'),(2,'Camat Padang Timur','pimpinan','pimpinan@padangtimur.go.id','$2y$10$Z1pSmzpizgMkwW/42ExQWOfaSxdZpe/WUtAWqgAXyBXG6ZOIWMFSC','pimpinan',1,'2026-07-14 05:19:59','2026-07-14 05:19:59');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `varians`
--

DROP TABLE IF EXISTS `varians`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `varians` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rab_id` bigint(20) unsigned NOT NULL,
  `realisasi_id` bigint(20) unsigned NOT NULL,
  `kode_belanja` varchar(100) NOT NULL,
  `pagu_anggaran` decimal(18,2) NOT NULL,
  `realisasi_anggaran` decimal(18,2) NOT NULL,
  `varians` decimal(18,2) NOT NULL,
  `status` enum('Favorable','Unfavorable') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rab_id` (`rab_id`),
  UNIQUE KEY `realisasi_id` (`realisasi_id`),
  KEY `idx_varians_status` (`status`),
  CONSTRAINT `fk_varians_rab` FOREIGN KEY (`rab_id`) REFERENCES `rab` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_varians_realisasi` FOREIGN KEY (`realisasi_id`) REFERENCES `realisasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `varians`
--

LOCK TABLES `varians` WRITE;
/*!40000 ALTER TABLE `varians` DISABLE KEYS */;
INSERT INTO `varians` VALUES (1,1,1,'5.1.02.01.01.0001',30000000.00,27500000.00,2500000.00,'Favorable','2026-07-14 05:19:59','2026-07-14 05:19:59'),(2,2,2,'5.1.02.01.01.0002',15000000.00,14250000.00,750000.00,'Favorable','2026-07-14 05:19:59','2026-07-14 05:19:59'),(3,3,3,'5.2.02.01.01.0001',40000000.00,36000000.00,4000000.00,'Favorable','2026-07-14 05:19:59','2026-07-14 05:19:59'),(4,4,4,'5.2.02.01.01.0002',16000000.00,16000000.00,0.00,'Favorable','2026-07-14 05:19:59','2026-07-14 05:19:59'),(5,5,5,'5.3.01.01.01.0001',10000000.00,11000000.00,-1000000.00,'Unfavorable','2026-07-14 05:19:59','2026-07-14 05:19:59'),(6,6,6,'5.1.02.02.01.0001',9000000.00,8800000.00,200000.00,'Favorable','2026-07-14 05:19:59','2026-07-14 05:19:59');
/*!40000 ALTER TABLE `varians` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'si_monet_rab_php'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-14 12:20:27
