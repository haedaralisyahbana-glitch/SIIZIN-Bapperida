-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_moci
-- ------------------------------------------------------
-- Server version	8.0.30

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

--
-- Current Database: `db_moci`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_moci` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_moci`;

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `attribute_changes` json DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES (1,'default','updated','App\\Models\\User',1,'updated','App\\Models\\User',1,'{\"old\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}, \"attributes\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}}','[]','2026-09-10 06:44:34','2026-09-10 06:44:34'),(2,'default','updated','App\\Models\\User',1,'updated','App\\Models\\User',1,'{\"old\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}, \"attributes\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}}','[]','2026-09-10 07:30:36','2026-09-10 07:30:36'),(3,'default','updated','App\\Models\\User',3,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Sekretariat\", \"username\": \"sekretariat\", \"bidang_id\": 2, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Sekretariat\", \"username\": \"sekretariat\", \"bidang_id\": 2, \"is_active\": true}}','[]','2026-09-10 07:41:14','2026-09-10 07:41:14'),(4,'default','updated','App\\Models\\User',4,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang Rendalev\", \"username\": \"rendalev\", \"bidang_id\": 3, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rendalev\", \"username\": \"rendalev\", \"bidang_id\": 3, \"is_active\": true}}','[]','2026-09-10 07:41:15','2026-09-10 07:41:15'),(5,'default','updated','App\\Models\\User',5,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang PPM\", \"username\": \"ppm\", \"bidang_id\": 4, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang PPM\", \"username\": \"ppm\", \"bidang_id\": 4, \"is_active\": true}}','[]','2026-09-10 07:41:16','2026-09-10 07:41:16'),(6,'default','updated','App\\Models\\User',6,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang PSDA\", \"username\": \"psda\", \"bidang_id\": 5, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang PSDA\", \"username\": \"psda\", \"bidang_id\": 5, \"is_active\": true}}','[]','2026-09-10 07:41:17','2026-09-10 07:41:17'),(7,'default','updated','App\\Models\\User',7,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang Infraswill\", \"username\": \"infraswill\", \"bidang_id\": 6, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Infraswill\", \"username\": \"infraswill\", \"bidang_id\": 6, \"is_active\": true}}','[]','2026-09-10 07:41:18','2026-09-10 07:41:18'),(8,'default','updated','App\\Models\\User',8,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}}','[]','2026-09-10 07:41:18','2026-09-10 07:41:18'),(9,'default','updated','App\\Models\\User',3,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Sekretariat\", \"username\": \"sekretariat\", \"bidang_id\": 2, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Sekretariat\", \"username\": \"sekretariat\", \"bidang_id\": 2, \"is_active\": true}}','[]','2026-09-10 15:06:59','2026-09-10 15:06:59'),(10,'default','updated','App\\Models\\User',4,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang Rendalev\", \"username\": \"rendalev\", \"bidang_id\": 3, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rendalev\", \"username\": \"rendalev\", \"bidang_id\": 3, \"is_active\": true}}','[]','2026-09-10 15:07:00','2026-09-10 15:07:00'),(11,'default','updated','App\\Models\\User',5,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang PPM\", \"username\": \"ppm\", \"bidang_id\": 4, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang PPM\", \"username\": \"ppm\", \"bidang_id\": 4, \"is_active\": true}}','[]','2026-09-10 15:07:01','2026-09-10 15:07:01'),(12,'default','updated','App\\Models\\User',6,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang PSDA\", \"username\": \"psda\", \"bidang_id\": 5, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang PSDA\", \"username\": \"psda\", \"bidang_id\": 5, \"is_active\": true}}','[]','2026-09-10 15:07:01','2026-09-10 15:07:01'),(13,'default','updated','App\\Models\\User',7,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang Infraswill\", \"username\": \"infraswill\", \"bidang_id\": 6, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Infraswill\", \"username\": \"infraswill\", \"bidang_id\": 6, \"is_active\": true}}','[]','2026-09-10 15:07:02','2026-09-10 15:07:02'),(14,'default','updated','App\\Models\\User',8,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}}','[]','2026-09-10 15:07:03','2026-09-10 15:07:03'),(15,'default','updated','App\\Models\\User',8,'updated','App\\Models\\User',8,'{\"old\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}}','[]','2026-09-10 15:19:37','2026-09-10 15:19:37'),(16,'default','updated','App\\Models\\User',8,'updated','App\\Models\\User',8,'{\"old\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}}','[]','2026-09-10 15:20:03','2026-09-10 15:20:03'),(17,'default','updated','App\\Models\\User',8,'updated','App\\Models\\User',8,'{\"old\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}}','[]','2026-09-10 15:22:20','2026-09-10 15:22:20'),(18,'default','updated','App\\Models\\User',1,'updated','App\\Models\\User',1,'{\"old\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}, \"attributes\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}}','[]','2026-09-10 17:32:14','2026-09-10 17:32:14'),(19,'default','updated','App\\Models\\User',8,'updated',NULL,NULL,'{\"old\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}}','[]','2026-09-10 17:35:45','2026-09-10 17:35:45'),(20,'default','updated','App\\Models\\User',1,'updated','App\\Models\\User',1,'{\"old\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}, \"attributes\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}}','[]','2026-09-14 21:05:22','2026-09-14 21:05:22'),(21,'default','updated','App\\Models\\User',1,'updated','App\\Models\\User',1,'{\"old\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}, \"attributes\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}}','[]','2026-09-20 21:20:12','2026-09-20 21:20:12'),(22,'default','updated','App\\Models\\User',1,'updated','App\\Models\\User',1,'{\"old\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}, \"attributes\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}}','[]','2026-09-22 19:53:28','2026-09-22 19:53:28'),(23,'default','updated','App\\Models\\User',8,'updated','App\\Models\\User',8,'{\"old\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}}','[]','2026-09-23 20:13:35','2026-09-23 20:13:35'),(24,'default','updated','App\\Models\\User',8,'updated','App\\Models\\User',8,'{\"old\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}, \"attributes\": {\"name\": \"Operator Bidang Rida\", \"username\": \"rida\", \"bidang_id\": 7, \"is_active\": true}}','[]','2026-09-23 20:14:24','2026-09-23 20:14:24'),(25,'default','updated','App\\Models\\User',1,'updated','App\\Models\\User',1,'{\"old\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}, \"attributes\": {\"name\": \"Super Admin 1\", \"username\": \"admin1\", \"bidang_id\": null, \"is_active\": true}}','[]','2026-09-24 01:22:45','2026-09-24 01:22:45');
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bidang`
--

DROP TABLE IF EXISTS `bidang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bidang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bidang`
--

LOCK TABLES `bidang` WRITE;
/*!40000 ALTER TABLE `bidang` DISABLE KEYS */;
INSERT INTO `bidang` VALUES (1,'Kepala Bapperida','KEPALA','Kepala Badan','Pengampu kebijakan umum dan IKU level Kepala Badan','2026-09-09 20:30:09','2026-09-09 20:30:09'),(2,'Sekretariat','SEKRETARIAT','Sekretaris / Kasubbag','Pengampu urusan internal kantor, administrasi umum, kepegawaian, keuangan, dan aset','2026-09-09 20:30:09','2026-09-09 20:30:09'),(3,'Bidang Rendalev','RENDALEV','Bidang','Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah','2026-09-09 20:30:09','2026-09-09 20:30:09'),(4,'Bidang PPM','PPM','Bidang','Pemerintahan dan Pembangunan Manusia','2026-09-09 20:30:09','2026-09-09 20:30:09'),(5,'Bidang PSDA','PSDA','Bidang','Perekonomian dan Sumber Daya Alam','2026-09-09 20:30:09','2026-09-09 20:30:09'),(6,'Bidang Infraswill','INFRASWILL','Bidang','Infrastruktur dan Kewilayahan','2026-09-09 20:30:09','2026-09-09 20:30:09'),(7,'Bidang Rida','RIDA','Bidang','Riset dan Inovasi Daerah / Penelitian dan Pengembangan','2026-09-09 20:30:09','2026-09-09 20:30:09');
/*!40000 ALTER TABLE `bidang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:31:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:18:\"pohon-kinerja.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:20:\"pohon-kinerja.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:18:\"pohon-kinerja.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:20:\"pohon-kinerja.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:17:\"rencana-aksi.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:19:\"rencana-aksi.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:17:\"rencana-aksi.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:19:\"rencana-aksi.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:8:\"iku.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:10:\"iku.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:8:\"iku.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:10:\"iku.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:11:\"target.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:13:\"target.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:11:\"target.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:10:\"monev.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:11:\"monev.input\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:12:\"monev.verify\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:19:\"bukti-dukung.upload\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:19:\"bukti-dukung.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:11:\"period.lock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:14:\"laporan.export\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:18:\"laporan.export-pdf\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:20:\"laporan.export-excel\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:21:\"laporan.approve-final\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:19:\"dashboard.executive\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:27:\"rencana-aksi-perubahan.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:29:\"rencana-aksi-perubahan.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:27:\"rencana-aksi-perubahan.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:29:\"rencana-aksi-perubahan.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:20:\"monev.metadata-input\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:15:\"Admin Perencana\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:15:\"Operator Bidang\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:8:\"Pimpinan\";s:1:\"c\";s:3:\"web\";}}}',1790602404);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `indikator_renstra`
--

DROP TABLE IF EXISTS `indikator_renstra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `indikator_renstra` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_indikator` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` smallint unsigned NOT NULL,
  `tahun_mulai` year NOT NULL,
  `tahun_akhir` year NOT NULL,
  `tingkat` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_rencana` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `indikator` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `definisi_operasional` text COLLATE utf8mb4_unicode_ci,
  `satuan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formula_perhitungan` text COLLATE utf8mb4_unicode_ci,
  `interpretasi_indeks` text COLLATE utf8mb4_unicode_ci,
  `sumber_data` text COLLATE utf8mb4_unicode_ci,
  `penanggung_jawab_data` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `frekuensi_pengukuran` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arah_indikator` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Positif',
  `target_2025` decimal(20,4) DEFAULT NULL,
  `realisasi_2025` decimal(20,4) DEFAULT NULL,
  `keterangan_target_2025` text COLLATE utf8mb4_unicode_ci,
  `keterangan_realisasi_2025` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `formula_key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  PRIMARY KEY (`id`),
  UNIQUE KEY `indikator_renstra_kode_indikator_unique` (`kode_indikator`),
  KEY `indikator_renstra_tahun_mulai_tahun_akhir_index` (`tahun_mulai`,`tahun_akhir`),
  KEY `indikator_renstra_tingkat_urutan_index` (`tingkat`,`urutan`),
  KEY `indikator_renstra_formula_key_index` (`formula_key`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `indikator_renstra`
--

LOCK TABLES `indikator_renstra` WRITE;
/*!40000 ALTER TABLE `indikator_renstra` DISABLE KEYS */;
INSERT INTO `indikator_renstra` VALUES (1,'RENSTRA-2025-01',1,2025,2029,'Tujuan','Meningkatkan Kualitas Perencanaan dan Riset Inovasi','Indeks Perencanaan dan Riset Inovasi','Indeks komposit yang menggambarkan tingkat kualitas perencanaan pembangunan daerah yang terintegrasi dengan pemanfaatan hasil riset dan inovasi dalam proses perencanaan pembangunan daerah.','Poin Indeks (0-100)','Indeks Perencanaan dan Riset Inovasi = (0,6 × Indeks Perencanaan) + (0,4 × Indeks Riset Inovasi)','Semakin tinggi nilai indeks menunjukkan semakin baik integrasi antara proses perencanaan pembangunan dengan pemanfaatan riset dan pengembangan inovasi.','Dokumen RPJMD, RKPD, Renstra PD, Renja PD, laporan kajian/riset inovasi daerah','Bapperida','Tahunan','Positif',90.2000,92.3400,'0,6 × 99 + 0,4 × 82,35 = 90,20',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','weighted_index'),(2,'RENSTRA-2025-02',2,2025,2029,'Sasaran','Meningkatnya Kualitas Perencanaan Pembangunan Daerah','Indeks Perencanaan Pembangunan Daerah','Indeks yang menggambarkan tingkat keselarasan antar dokumen perencanaan pembangunan daerah mulai dari RPJMD, RKPD, Renstra Perangkat Daerah, hingga Renja Perangkat Daerah.','Poin Indeks (0-100)','Indeks Perencanaan = (I1 + I2 + I3 + I4 + I5) / n','Nilai indeks yang tinggi menunjukkan dokumen perencanaan pembangunan daerah semakin selaras dan konsisten.','RPJMD, RKPD, Renstra PD, Renja PD','Bidang Perencanaan Bapperida','Tahunan','Positif',99.0000,99.0000,'Rata-rata I1, I2, I3, I4, dan I5 = 99,00',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','average_i'),(3,'RENSTRA-2025-03',3,2025,2029,'Sasaran','Meningkatnya Kualitas Riset Inovasi dalam Perencanaan Pembangunan Daerah','Indeks Riset Inovasi','Indeks yang digunakan untuk mengukur tingkat pemanfaatan hasil penelitian serta pengembangan inovasi daerah dalam mendukung perencanaan dan pelaksanaan pembangunan daerah.','Poin Indeks (0-100)','Indeks Riset dan Inovasi = (Indeks Riset yang Termanfaatkan + Indeks Inovasi Bapperida) / 2','Indeks Riset yang Termanfaatkan menggambarkan sejauh mana hasil kajian dan penelitian yang dihasilkan dapat dimanfaatkan sebagai bahan perumusan kebijakan atau penyusunan dokumen perencanaan. Indeks Inovasi Bapperida mencerminkan tingkat pengembangan inovasi daerah yang dilakukan oleh Bapperida dalam rangka meningkatkan efektivitas penyelenggaraan pemerintahan dan pelayanan publik. Nilai Indeks Riset dan Inovasi dihitung menggunakan rata-rata dari kedua komponen tersebut, sehingga dapat menggambarkan secara komprehensif kinerja Bapperida dalam mengintegrasikan penelitian dan inovasi dalam pembangunan daerah.','Laporan penelitian, dokumen kebijakan, dokumen perencanaan, SK Indeks Inovasi Daerah Kemendagri, SK Indeks Inovasi Organisasi Daerah Kabupaten Tegal','Bidang Riset dan Inovasi Bapperida','Tahunan','Positif',77.0000,82.3500,'(Indeks Riset yang Termanfaatkan 78 + Indeks Inovasi Bapperida 76) / 2 = 77,00',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','average_two'),(4,'RENSTRA-2025-04',4,2025,2029,'Program','Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah','Persentase Keselarasan RPJMD dan RKPD','Persentase tingkat kesesuaian antara program dan sasaran yang tercantum dalam RKPD dengan arah kebijakan dan program prioritas yang telah ditetapkan dalam RPJMD.','Persentase (%)','Persentase Selaras RPJMD-RKPD = (Jumlah program RKPD yang selaras dengan RPJMD / Jumlah total program RKPD) × 100%','Semakin tinggi nilai persentase menunjukkan semakin baik konsistensi antara perencanaan tahunan dan perencanaan jangka menengah daerah.','Dokumen RPJMD dan RKPD','Bidang Perencanaan Bapperida','Tahunan','Positif',95.0000,95.0000,'Rata-rata keselarasan tujuan, sasaran, program, dan indikator program RPJMD-RKPD = 95,00',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','ratio_percent'),(5,'RENSTRA-2025-05',5,2025,2029,'Program','Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah','Persentase Keselarasan RPJMD dan Renstra PD','Persentase tingkat kesesuaian antara sasaran dan program yang tercantum dalam Renstra Perangkat Daerah dengan sasaran serta program pembangunan yang telah ditetapkan dalam RPJMD.','Persentase (%)','Persentase Selaras RPJMD-Renstra PD = (Jumlah program Renstra PD yang selaras dengan RPJMD / Jumlah total program Renstra PD) × 100%','Semakin tinggi nilai persentase menunjukkan semakin baik keselarasan antara dokumen perencanaan perangkat daerah dengan arah kebijakan pembangunan daerah.','Dokumen RPJMD dan Renstra Perangkat Daerah','Bidang Perencanaan Bapperida','Tahunan','Positif',100.0000,100.0000,'Rata-rata keselarasan tujuan, sasaran, program, dan indikator program RPJMD-Renstra PD = 100,00',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','ratio_percent'),(6,'RENSTRA-2025-06',6,2025,2029,'Program','Program Koordinasi dan Sinkronisasi Perencanaan dan Pembangunan Daerah','Persentase Keselarasan RKPD dengan Renja PD Bidang Pemerintahan dan Pembangunan Manusia','Persentase tingkat kesesuaian antara program dan kegiatan dalam RKPD dengan program dan kegiatan yang tercantum dalam Renja PD pada bidang Pemerintahan dan Pembangunan Manusia.','Persentase (%)','Persentase Selaras RKPD-Renja PD Bidang PPM = (Jumlah program/kegiatan Renja PD yang selaras dengan RKPD pada bidang PPM / jumlah total program/kegiatan Renja PD bidang PPM) × 100%','Nilai yang tinggi menunjukkan sinkronisasi yang baik antara perencanaan tahunan daerah dan perencanaan perangkat daerah pada sektor pemerintahan dan pembangunan manusia.','Dokumen RKPD dan Renja PD','Bidang Pemerintahan dan Pembangunan Manusia','Tahunan','Positif',100.0000,100.0000,'Rata-rata keselarasan program, kegiatan, dan sub kegiatan RKPD-Renja PD = 100,00',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','ratio_percent'),(7,'RENSTRA-2025-07',7,2025,2029,'Program','Program Koordinasi dan Sinkronisasi Perencanaan dan Pembangunan Daerah','Persentase Keselarasan RKPD dengan Renja PD Bidang Perekonomian dan SDA','Persentase tingkat kesesuaian antara program dan kegiatan dalam RKPD dengan program dan kegiatan yang tercantum dalam Renja PD pada bidang Perekonomian dan Sumber Daya Alam.','Persentase (%)','Persentase Selaras RKPD-Renja PD Bidang Eko SDA = (Jumlah program/kegiatan Renja PD yang selaras dengan RKPD pada bidang ekonomi dan SDA / jumlah total program/kegiatan Renja PD bidang ekonomi dan SDA) × 100%','Nilai yang tinggi menunjukkan sinkronisasi yang baik antara perencanaan tahunan daerah dan perencanaan perangkat daerah pada sektor ekonomi dan SDA.','Dokumen RKPD dan Renja PD','Bidang Perekonomian dan SDA','Tahunan','Positif',100.0000,100.0000,'Rata-rata keselarasan program, kegiatan, dan sub kegiatan RKPD-Renja PD = 100,00',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','ratio_percent'),(8,'RENSTRA-2025-08',8,2025,2029,'Program','Program Koordinasi dan Sinkronisasi Perencanaan dan Pembangunan Daerah','Persentase Keselarasan RKPD dengan Renja PD Bidang Infrastruktur dan Kewilayahan','Persentase tingkat kesesuaian antara program dan kegiatan dalam RKPD dengan program dan kegiatan yang tercantum dalam Renja PD pada bidang Infrastruktur dan Kewilayahan.','Persentase (%)','Persentase Selaras RKPD-Renja PD Bidang Infras Wil = (Jumlah program/kegiatan Renja PD yang selaras dengan RKPD pada bidang infrastruktur dan kewilayahan / jumlah total program/kegiatan Renja PD bidang infrastruktur dan kewilayahan) × 100%','Nilai yang tinggi menunjukkan sinkronisasi yang baik antara perencanaan tahunan daerah dan perencanaan perangkat daerah pada sektor infrastruktur dan kewilayahan.','Dokumen RKPD dan Renja PD','Bidang Infrastruktur dan Kewilayahan','Tahunan','Positif',100.0000,100.0000,'Rata-rata keselarasan program, kegiatan, dan sub kegiatan RKPD-Renja PD = 100,00',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','ratio_percent'),(9,'RENSTRA-2025-09',9,2025,2029,'Program','Program Riset dan Inovasi Daerah','Persentase Hasil Riset Inovasi yang dimanfaatkan dalam Perencanaan Pembangunan Daerah','Persentase jumlah hasil kajian/penelitian/inovasi yang dimanfaatkan sebagai bahan perumusan kebijakan atau dokumen perencanaan pembangunan daerah dibandingkan dengan total hasil riset inovasi yang dihasilkan pada tahun berjalan.','Persentase (%)','Persentase Hasil Riset Inovasi = (Jumlah hasil riset yang matang / jumlah total hasil riset yang dihasilkan) × 100%','Semakin tinggi persentase menunjukkan semakin optimal pemanfaatan hasil riset dalam proses perencanaan pembangunan daerah.','Laporan penelitian, dokumen kebijakan, dokumen perencanaan','Bidang Riset dan Inovasi Bapperida','Tahunan','Positif',78.0000,80.0000,'(3,9 / 5) × 100% = 78,00',NULL,'2026-09-23 20:44:38','2026-09-23 22:06:08','ratio_percent');
/*!40000 ALTER TABLE `indikator_renstra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `indikator_renstra_tahun`
--

DROP TABLE IF EXISTS `indikator_renstra_tahun`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `indikator_renstra_tahun` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `indikator_renstra_id` bigint unsigned NOT NULL,
  `tahun` year NOT NULL,
  `target` decimal(20,4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `indikator_renstra_tahun_indikator_renstra_id_tahun_unique` (`indikator_renstra_id`,`tahun`),
  KEY `indikator_renstra_tahun_tahun_index` (`tahun`),
  CONSTRAINT `indikator_renstra_tahun_indikator_renstra_id_foreign` FOREIGN KEY (`indikator_renstra_id`) REFERENCES `indikator_renstra` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `indikator_renstra_tahun`
--

LOCK TABLES `indikator_renstra_tahun` WRITE;
/*!40000 ALTER TABLE `indikator_renstra_tahun` DISABLE KEYS */;
INSERT INTO `indikator_renstra_tahun` VALUES (1,1,2025,90.2000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(2,1,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(3,1,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(4,1,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(5,1,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(6,2,2025,99.0000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(7,2,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(8,2,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(9,2,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(10,2,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(11,3,2025,77.0000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(12,3,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(13,3,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(14,3,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(15,3,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(16,4,2025,95.0000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(17,4,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(18,4,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(19,4,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(20,4,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(21,5,2025,100.0000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(22,5,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(23,5,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(24,5,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(25,5,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(26,6,2025,100.0000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(27,6,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(28,6,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(29,6,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(30,6,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(31,7,2025,100.0000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(32,7,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(33,7,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(34,7,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(35,7,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(36,8,2025,100.0000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(37,8,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(38,8,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(39,8,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(40,8,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(41,9,2025,78.0000,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(42,9,2026,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(43,9,2027,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(44,9,2028,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08'),(45,9,2029,NULL,'2026-09-23 22:06:08','2026-09-23 22:06:08');
/*!40000 ALTER TABLE `indikator_renstra_tahun` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `laporan_approvals`
--

DROP TABLE IF EXISTS `laporan_approvals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `laporan_approvals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `triwulan` tinyint unsigned NOT NULL,
  `status` enum('pending','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `laporan_approvals_tahun_triwulan_unique` (`tahun`,`triwulan`),
  KEY `laporan_approvals_approved_by_foreign` (`approved_by`),
  KEY `laporan_approvals_status_index` (`status`),
  CONSTRAINT `laporan_approvals_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `laporan_approvals`
--

LOCK TABLES `laporan_approvals` WRITE;
/*!40000 ALTER TABLE `laporan_approvals` DISABLE KEYS */;
INSERT INTO `laporan_approvals` VALUES (1,2026,2,'pending',NULL,NULL,NULL,'2026-09-05 18:29:19','2026-09-05 18:29:19');
/*!40000 ALTER TABLE `laporan_approvals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_09_02_030004_create_permission_tables',1),(5,'2026_09_02_030011_create_activity_log_table',1),(6,'2026_09_02_040000_create_bidang_table',1),(7,'2026_09_02_040100_add_bidang_id_to_users_table',1),(8,'2026_09_02_040200_create_pohon_kinerja_table',1),(9,'2026_09_02_040300_create_indikator_kinerja_table',1),(10,'2026_09_02_040400_create_target_kinerja_table',1),(11,'2026_09_02_040500_create_realisasi_kinerja_table',1),(12,'2026_09_02_040600_create_bukti_dukung_table',1),(13,'2026_09_02_040700_create_period_locks_table',1),(14,'2026_09_02_040800_create_laporan_approvals_table',1),(15,'2026_09_05_230000_update_pohon_kinerja_table',1),(16,'2026_09_06_010000_create_iku_bidang_and_update_target_kinerja_table',1),(17,'2026_09_06_080000_add_level_deskripsi_to_bidang_table',1),(18,'2026_09_06_080100_add_output_sumber_pagu_to_pohon_kinerja_table',1),(19,'2026_09_06_080200_add_kode_formula_polaritas_to_indikator_kinerja_table',1),(20,'2026_09_07_045856_create_rencana_aksi_table',1),(21,'2026_09_07_045857_create_rencana_aksi_pengesahan_table',1),(22,'2026_09_07_075857_create_realisasi_rencana_aksi_table',1),(23,'2026_09_07_075859_create_monitoring_rencana_aksi_table',1),(24,'2026_09_09_082250_prune_hierarki_rencana_aksi',1),(25,'2026_09_10_030919_rework_users_auth_username',1),(26,'2026_09_10_075002_add_satuan_to_rencana_aksi_table',2),(27,'2026_09_10_232939_add_bidang_id_to_rencana_aksi_table',3),(28,'2026_09_15_090000_create_tahun_table',4),(29,'2026_09_15_091500_add_rencana_aksi_id_to_pohon_kinerja_table',4),(30,'2026_09_16_010000_create_rencana_aksi_perubahan_tables',5),(31,'2026_09_23_000001_drop_iku_tables',6),(32,'2026_09_24_034205_create_indikator_renstras_table',7),(33,'2026_09_24_045229_create_indikator_renstra_tahuns_table',8),(34,'2026_09_24_045233_create_monitoring_indikator_renstras_table',9),(35,'2026_09_24_045236_add_metadata_mapping_to_rencana_aksi_table',9),(36,'2026_09_24_045239_add_formula_key_to_indikator_renstra_table',9),(37,'2026_09_24_045243_add_2025_to_tahun_table',9),(38,'2026_09_24_045245_fix_monitoring_rencana_aksi_year_uniqueness',10),(39,'2026_09_24_051953_add_unique_metadata_mapping_to_rencana_aksi_table',11),(40,'2026_09_25_143503_add_rencana_aksi_source_to_rencana_aksi_perubahan_table',12),(41,'2026_09_25_143505_add_realisasi_anggaran_to_monitoring_rencana_aksi_table',12);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(1,'App\\Models\\User',2),(2,'App\\Models\\User',3),(2,'App\\Models\\User',4),(2,'App\\Models\\User',5),(2,'App\\Models\\User',6),(2,'App\\Models\\User',7),(2,'App\\Models\\User',8);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `monitoring_indikator_renstra`
--

DROP TABLE IF EXISTS `monitoring_indikator_renstra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `monitoring_indikator_renstra` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rencana_aksi_id` bigint unsigned NOT NULL,
  `indikator_renstra_id` bigint unsigned NOT NULL,
  `tahun` year NOT NULL,
  `triwulan` tinyint unsigned NOT NULL,
  `formula_key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `formula_snapshot` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_nilai` decimal(20,4) DEFAULT NULL,
  `capaian_formula` decimal(20,4) DEFAULT NULL,
  `capaian_terpakai` decimal(20,4) DEFAULT NULL,
  `operand_values` json DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `monitoring_metadata_ra_year_tw_unique` (`rencana_aksi_id`,`tahun`,`triwulan`),
  KEY `monitoring_metadata_indikator_year_tw_index` (`indikator_renstra_id`,`tahun`,`triwulan`),
  CONSTRAINT `monitoring_indikator_renstra_indikator_renstra_id_foreign` FOREIGN KEY (`indikator_renstra_id`) REFERENCES `indikator_renstra` (`id`) ON DELETE CASCADE,
  CONSTRAINT `monitoring_indikator_renstra_rencana_aksi_id_foreign` FOREIGN KEY (`rencana_aksi_id`) REFERENCES `rencana_aksi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `monitoring_indikator_renstra`
--

LOCK TABLES `monitoring_indikator_renstra` WRITE;
/*!40000 ALTER TABLE `monitoring_indikator_renstra` DISABLE KEYS */;
/*!40000 ALTER TABLE `monitoring_indikator_renstra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `monitoring_rencana_aksi`
--

DROP TABLE IF EXISTS `monitoring_rencana_aksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `monitoring_rencana_aksi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rencana_aksi_id` bigint unsigned NOT NULL,
  `tahun` year NOT NULL,
  `triwulan` tinyint unsigned NOT NULL,
  `capaian_kinerja` decimal(5,2) DEFAULT NULL,
  `realisasi_anggaran` decimal(20,2) DEFAULT NULL,
  `catatan_evaluasi` text COLLATE utf8mb4_unicode_ci,
  `rekomendasi` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','menunggu_verifikasi','disetujui','revisi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `catatan_verifikator` text COLLATE utf8mb4_unicode_ci,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `monitoring_ra_year_tw_unique` (`rencana_aksi_id`,`tahun`,`triwulan`),
  KEY `monitoring_rencana_aksi_verified_by_foreign` (`verified_by`),
  KEY `monitoring_rencana_aksi_tahun_triwulan_index` (`tahun`,`triwulan`),
  KEY `monitoring_rencana_aksi_status_triwulan_index` (`status`,`triwulan`),
  KEY `monitoring_ra_node_index` (`rencana_aksi_id`),
  CONSTRAINT `monitoring_rencana_aksi_rencana_aksi_id_foreign` FOREIGN KEY (`rencana_aksi_id`) REFERENCES `rencana_aksi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `monitoring_rencana_aksi_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `monitoring_rencana_aksi`
--

LOCK TABLES `monitoring_rencana_aksi` WRITE;
/*!40000 ALTER TABLE `monitoring_rencana_aksi` DISABLE KEYS */;
/*!40000 ALTER TABLE `monitoring_rencana_aksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `period_locks`
--

DROP TABLE IF EXISTS `period_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `period_locks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `triwulan` tinyint unsigned NOT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT '0',
  `locked_by` bigint unsigned DEFAULT NULL,
  `locked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `period_locks_tahun_triwulan_unique` (`tahun`,`triwulan`),
  KEY `period_locks_locked_by_foreign` (`locked_by`),
  CONSTRAINT `period_locks_locked_by_foreign` FOREIGN KEY (`locked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `period_locks`
--

LOCK TABLES `period_locks` WRITE;
/*!40000 ALTER TABLE `period_locks` DISABLE KEYS */;
INSERT INTO `period_locks` VALUES (1,2026,1,0,NULL,NULL,'2026-09-05 18:29:49','2026-09-05 18:29:49'),(2,2026,2,0,NULL,NULL,'2026-09-05 18:29:49','2026-09-05 18:29:49'),(3,2026,3,0,NULL,NULL,'2026-09-05 18:29:50','2026-09-05 18:29:50'),(4,2026,4,0,NULL,NULL,'2026-09-05 18:29:50','2026-09-05 18:29:50');
/*!40000 ALTER TABLE `period_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'pohon-kinerja.view','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(2,'pohon-kinerja.create','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(3,'pohon-kinerja.edit','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(4,'pohon-kinerja.delete','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(5,'rencana-aksi.view','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(6,'rencana-aksi.create','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(7,'rencana-aksi.edit','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(8,'rencana-aksi.delete','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(9,'iku.view','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(10,'iku.create','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(11,'iku.edit','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(12,'iku.delete','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(13,'target.view','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(14,'target.create','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(15,'target.edit','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(16,'monev.view','web','2026-09-09 20:30:07','2026-09-09 20:30:07'),(17,'monev.input','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(18,'monev.verify','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(19,'bukti-dukung.upload','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(20,'bukti-dukung.delete','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(21,'period.lock','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(22,'laporan.export','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(23,'laporan.export-pdf','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(24,'laporan.export-excel','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(25,'laporan.approve-final','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(26,'dashboard.executive','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(27,'rencana-aksi-perubahan.view','web','2026-09-20 18:57:23','2026-09-20 18:57:23'),(28,'rencana-aksi-perubahan.create','web','2026-09-20 18:57:23','2026-09-20 18:57:23'),(29,'rencana-aksi-perubahan.edit','web','2026-09-20 18:57:23','2026-09-20 18:57:23'),(30,'rencana-aksi-perubahan.delete','web','2026-09-20 18:57:23','2026-09-20 18:57:23'),(31,'monev.metadata-input','web','2026-09-23 22:06:06','2026-09-23 22:06:06');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pohon_kinerja`
--

DROP TABLE IF EXISTS `pohon_kinerja`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pohon_kinerja` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_unik` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `rencana_aksi_id` bigint unsigned DEFAULT NULL,
  `bidang_id` bigint unsigned DEFAULT NULL,
  `penanggung_jawab_teks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_sasaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tujuan',
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_output` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sumber_dana` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pagu_anggaran` decimal(20,2) NOT NULL DEFAULT '0.00',
  `tahun` year NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pohon_kinerja_parent_id_tahun_index` (`parent_id`,`tahun`),
  KEY `pohon_kinerja_bidang_id_tahun_index` (`bidang_id`,`tahun`),
  KEY `pohon_kinerja_kode_unik_index` (`kode_unik`),
  KEY `pohon_kinerja_rencana_aksi_id_foreign` (`rencana_aksi_id`),
  CONSTRAINT `pohon_kinerja_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidang` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pohon_kinerja_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `pohon_kinerja` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pohon_kinerja_rencana_aksi_id_foreign` FOREIGN KEY (`rencana_aksi_id`) REFERENCES `rencana_aksi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=138 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pohon_kinerja`
--

LOCK TABLES `pohon_kinerja` WRITE;
/*!40000 ALTER TABLE `pohon_kinerja` DISABLE KEYS */;
INSERT INTO `pohon_kinerja` VALUES (69,'5.01',NULL,NULL,1,'Kepala Badan','Tujuan','Meningkatkan Kualitas Perencanaan dan Riset Inovasi','90.3',NULL,7108968272.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(70,'5.01.01',69,NULL,1,'Kepala Badan','Sasaran','Meningkatnya Kualitas Perencanaan Pembangunan Daerah','99.16',NULL,5915719272.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(71,'5.01.01.01',70,NULL,2,'Sekretaris','Program','Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota                                                                                                           Meningkatnya Pemenuhan Pelayanan Penunjang Urusan Pemerintahan Perangkat Daerah','100',NULL,5241218272.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(72,'5.01.01.01.2.01',71,NULL,2,'Sekretaris','Kegiatan','Perencanaan, Penganggaran dan Evaluasi Kinerja Perangkat Daerah','100',NULL,159980000.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(73,'5.01.01.01.2.01.0001',72,NULL,2,'Sekretaris','Sub Kegiatan','Penyusunan dokumen perencanaan perangkat daerah','2 Dokumen',NULL,157980000.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(74,'5.01.01.01.2.01.0002',72,NULL,2,'Sekretaris','Sub Kegiatan','Koordinasi dan penyusunan laporan capaian kinerja dan Ikhtisar Realisasi kinerja SKPD','2 Laporan',NULL,2000000.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(75,'5.01.01.01.2.01.0003',72,NULL,2,'Sekretaris Badan','Sub Kegiatan','Melakukan Penyusunan Ranwal Renja','1',NULL,1233.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(76,'5.01.01.01.2.02',71,NULL,2,'Sekretaris','Kegiatan','Administrasi Keuangan Perangkat Daerah','100',NULL,3510342272.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(77,'5.01.01.01.2.02.0001',76,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan Gaji dan Tunjangan PNS','52 orang / 12 bulan',NULL,3427467272.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(78,'5.01.01.01.2.02.0002',76,NULL,2,'Sekretaris','Sub Kegiatan','Pelaksaanaan Penatausahaan dan pengujian/verifikasi keuangan SKPD','5 dok',NULL,82875000.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(79,'5.01.01.01.2.03',71,NULL,2,'Sekretaris','Kegiatan','Administrasi Kepegawaian Perangkat Daerah','100',NULL,25000000.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(80,'5.01.01.01.2.03.0001',79,NULL,2,'Sekretaris','Sub Kegiatan','Pendidikan dan Pelatihan Pegawai berdasarkan tugas dan fungsi','10 orang',NULL,25000000.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(81,'5.01.01.01.2.04',71,NULL,2,'Sekretaris','Kegiatan','Administrasi Umum Perangkat Daerah','100',NULL,208445100.00,2026,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(82,'5.01.01.01.2.04.0001',81,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan komponen instalasi listrik/penerangan bangunan kantor','4 paket',NULL,12000000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(83,'5.01.01.01.2.04.0002',81,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan Jasa peralatan dan perlengkapan kantor','2 paket',NULL,32873700.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(84,'5.01.01.01.2.04.0003',81,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan bahan logistik kantor','3 paket',NULL,16114000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(85,'5.01.01.01.2.04.0004',81,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan barang cetakan dan penggandaan','5 paket',NULL,9842800.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(86,'5.01.01.01.2.04.0005',81,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan bahan bacaan dan peraturan perundang-undangan','489 dok',NULL,4320000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(87,'5.01.01.01.2.04.0006',81,NULL,2,'Sekretaris','Sub Kegiatan','Penyelenggaraan Rapat koordinasi dan konsultasi SKPD','1 Laporan',NULL,133294600.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(88,'5.01.01.01.2.05',71,NULL,2,'Sekretaris','Kegiatan','Pengadaan Barang Milik Daerah Penunjang Urusan Pemerintah Daerah','100',NULL,0.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(89,'5.01.01.01.2.05.0001',88,NULL,2,'Sekretaris','Sub Kegiatan','Pengadaan Kendaraan Perorangan Dinas atau kendaraan dinas Jabatan','0 Unit',NULL,0.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(90,'5.01.01.01.2.05.0002',88,NULL,2,'Sekretaris','Sub Kegiatan','Pengadaan peralatan dan mesin lainnya','0 unit',NULL,0.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(91,'5.01.01.01.2.06',71,NULL,2,'Sekretaris','Kegiatan','Penyediaan Jasa Penunjang Urusan pemerintahan','100',NULL,570386400.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(92,'5.01.01.01.2.06.0001',91,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan jasa surat menyurat','1 laporan',NULL,1000000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(93,'5.01.01.01.2.06.0002',91,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan jasa komunikasi, sumber daya air dan listrik','12 laporan',NULL,190000000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(94,'5.01.01.01.2.06.0003',91,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan jasa pelayanan umum kantor','12 laporan',NULL,379386400.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(95,'5.01.01.01.2.07',71,NULL,2,'Sekretaris','Kegiatan','Pemeliharaan Barang Milik Daerah penunjang urusan pemerintahan','100',NULL,767064500.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(96,'5.01.01.01.2.07.0001',95,NULL,2,'Sekretaris','Sub Kegiatan','Penyediaan jasa pemeliharaan, biaya pemeliharaan dan pajak kendaraan perorangan dinas atau kendaraan dinas jabatan','27 unit',NULL,230063500.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(97,'5.01.01.01.2.07.0002',95,NULL,2,'Sekretaris','Sub Kegiatan','Pemeliharaan mebel','10 unit',NULL,4800000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(98,'5.01.01.01.2.07.0003',95,NULL,2,'Sekretaris','Sub Kegiatan','Pemeliharaan peralatan dan mesin lainnya','90 unit',NULL,90500000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(99,'5.01.01.01.2.07.0004',95,NULL,2,'Sekretaris','Sub Kegiatan','Pemeliharaan/ rehabilitas gedung kantor atau bangunan lainnya','2 unit',NULL,441701000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(100,'5.01.01.02',70,NULL,3,'Kabid Rendalev','Program','Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah','95.8',NULL,364385850.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(101,'5.01.01.02.2.01',100,NULL,3,'Kabid Rendalev','Kegiatan','Penyusunan Perencanaan dan Pendanaan Daerah','100',NULL,250500000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(102,'5.01.01.02.2.01.0001',101,NULL,3,'Kabid Rida','Sub Kegiatan','Pelaksanaan Konsultasi Publik','1 ',NULL,11000000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(103,'5.01.01.02.2.01.0002',101,NULL,3,'Kabid Rendalev','Sub Kegiatan','Pelaksanaan Musrembang Kabupaten/ Kota','1 Berita Acara',NULL,40000000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(104,'5.01.01.02.2.01.0003',101,NULL,3,'Kabid Rendalev','Sub Kegiatan','Koordinasi Penyusunan dan Penetapan Dokumen Perencanaan Pembangunan Daerah Kabupaten/Kota','2 dok',NULL,199500000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(105,'5.01.01.02.2.02',100,NULL,3,'Kabid Rendalev','Kegiatan','Analisis Data dan Informasi Pemerintahan Daerah Bidang Perencanaan Pembangunan Daerah','99',NULL,40667000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(106,'5.01.01.02.2.02.0001',105,NULL,3,'Kabid Rendalev','Sub Kegiatan','Analisis data dan Informasi Pemerintah Daerah Bidang Perencanaan Pembangunan Daerah','1 Dokumen',NULL,28446000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(107,'5.01.01.02.2.02.0002',105,NULL,3,'Kabid Rendalev','Sub Kegiatan','Penyusunan Profil Pembangunan Daerah Kabupaten/ Kota','1 Buku',NULL,12221000.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(108,'5.01.01.02.2.03',100,NULL,3,'Kabid Rendalev','Kegiatan','Pengendalian, Evaluasi dan Pelaporan Bidang Perencanaan Pembangunan Daerah','100',NULL,73218850.00,2026,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(109,'5.01.01.02.2.03.0001',108,NULL,3,'Kabid Rendalev','Sub Kegiatan','Koordinasi Pengendalian Perencanaan dan Pelaksanaan Pembangunan Daerah di Kabupaten/Kota','2 Laporan',NULL,23043300.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(110,'5.01.01.02.2.03.0002',108,NULL,3,'Kabid Rendalev','Sub Kegiatan','Monitoring, Evaluasi dan Penyusunan Laporan berkala Pelaksanaan pembangunan Daerah','2 Laporan',NULL,50175550.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(111,'5.01.01.03',70,NULL,1,'Kepala Badan','Program','Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan Daerah','100',NULL,310115150.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(112,'5.01.01.03.2.01',111,NULL,4,'Kabid PPM','Kegiatan','Koordinasi Perencanaan Bidang Pemerintahan dan Pembangunan Manusia','100',NULL,113954150.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(113,'5.01.01.03.2.01.0001',112,NULL,4,'Kabid PPM','Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Pemerintahan (RPJPD, RPJMD dan RKPD)','1 Dokumen',NULL,33969200.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(114,'5.01.01.03.2.01.0002',112,NULL,4,'Kabid PPM','Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Pemerintahan','1 Laporan',NULL,7231000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(115,'5.01.01.03.2.01.0003',112,NULL,4,'Kabid PPM','Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Pembangunan Manusia (RPJPD, RPJMD dan RKPD)','1 Dokumen',NULL,66592000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(116,'5.01.01.03.2.01.0004',112,NULL,4,'Kabid PPM','Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Pembangunan  Manusia','1 Laporan',NULL,6161950.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(117,'5.01.01.03.2.02',111,NULL,5,'Kabid PSDA','Kegiatan','Koordinasi Perencanaan Bidang Perekonomian dan SDA (Sumber Daya Alam)','100 persen',NULL,95696900.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(118,'5.01.01.03.2.02.0001',117,NULL,5,'Kabid PSDA','Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Perekonomian (RPJPD, RPJMD dan RKPD)','1 Dokumen',NULL,51696900.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(119,'5.01.01.03.2.02.0002',117,NULL,5,'Kabid PSDA','Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Perekonomian','1 Laporan',NULL,5000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(120,'5.01.01.03.2.02.0003',117,NULL,5,'Kabid PSDA','Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang SDA (RPJPD, RPJMD dan RKPD)','1 Dokumen',NULL,34000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(121,'5.01.01.03.2.02.0004',117,NULL,5,'Kabid PSDA','Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang SDA','1 Laporan',NULL,5000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(122,'5.01.01.03.2.03',111,NULL,6,'Kabid IPW','Kegiatan','Koordinasi Perencanaan Bidang Infrastruktur dan Kewilayahan','100',NULL,100464100.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(123,'5.01.01.03.2.03.0001',122,NULL,6,'Kabid IPW','Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Infrastruktur (RPJPD, RPJMD dan RKPD)','1 Dokumen',NULL,62464100.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(124,'5.01.01.03.2.03.0002',122,NULL,6,'Kabid IPW','Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Infrastruktur','1 Laporan',NULL,4000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(125,'5.01.01.03.2.03.0003',122,NULL,6,'Kabid IPW','Sub Kegiatan','Koordinasi penyusunan dokumen perencanaan pembangunan daerah bidang kewilayahan (RPJPD, RPJMD dan RKPD)','1 Dokumen',NULL,30000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(126,'5.01.01.03.2.03.0004',122,NULL,6,'Kabid IPW','Sub Kegiatan','Pelaksanaan Monitoring dan evaluasi penyusnan dpkumen perencanaan pembangunan perangkat daerah rumpun bidang kewilayahan','1 Laporan',NULL,4000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(127,'5.01.01.04',70,NULL,3,'renda','Program','ggg','100',NULL,45566777.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(128,'5.01.02',69,NULL,1,'Kepala Badan','Sasaran','Meningkatnya kualitas Riset Inovasi dalam Perencanaan Pembangunan Daerah','77',NULL,0.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(129,'5.01.02.01',128,NULL,7,'Kabid Rida','Program','Program Riset dan Inovasi Daerah','77.5',NULL,1193249000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(130,'5.01.02.01.2.01',129,NULL,7,'Kabid Rida','Kegiatan','Penelitian, Pengembangan, Pengkajian, dan Penerapan','80',NULL,768000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(131,'5.01.02.01.2.01.0001',130,NULL,7,'Kabid Rida','Sub Kegiatan','Penyusunan kebijakan berbasis hasil riset','5 Naskah',NULL,610000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(132,'5.01.02.01.2.01.0002',130,NULL,7,'Kabid Rida','Sub Kegiatan','Fasilitasi dan pembinaan pelaksanaan penelitian, pengembangan, pengkajian, dan penerapan','1 Laporan',NULL,158000000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(133,'5.01.02.01.2.02',129,NULL,7,'Kabid Rida','Kegiatan','Invensi dan Inovasi','84',NULL,425249000.00,2026,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(134,'5.01.02.01.2.02.0001',133,NULL,7,'Kabid Rida','Sub Kegiatan','Fasilitasi dan pembinaan untuk promosi dan kampanye Inovasi','1 Laporan',NULL,100000000.00,2026,'2026-09-20 22:01:04','2026-09-20 22:01:04'),(135,'5.01.02.01.2.02.0002',133,NULL,7,'Kabid Rida','Sub Kegiatan','Fasilitasi dan pembinaan untuk peningkatan perlindungan dan pemanfaatan kekayaan intelektual','1 Laporan',NULL,15000000.00,2026,'2026-09-20 22:01:04','2026-09-20 22:01:04'),(136,'5.01.02.01.2.02.0003',133,NULL,7,'Kabid Rida','Sub Kegiatan','Koordinasi pelaksanaan penelitian dan pengabdian kepada masyarakat berbasis penelitian, pengembangan, pengkajian, dan penerapan ilmu pengetahuan dan teknologi yang dihasilkan oleh lembaga/pusat/organisasi penelitian lainnya di daerah','2 Kegiatan',NULL,90000000.00,2026,'2026-09-20 22:01:04','2026-09-20 22:01:04'),(137,'5.01.02.01.2.02.0004',133,NULL,7,'Kabid Rida','Sub Kegiatan','Fasilitasi dan pembinaan untuk apresiasi prestasi Inovasi','1 Laporan',NULL,220249000.00,2026,'2026-09-20 22:01:04','2026-09-20 22:01:04');
/*!40000 ALTER TABLE `pohon_kinerja` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pohon_kinerja_bidang`
--

DROP TABLE IF EXISTS `pohon_kinerja_bidang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pohon_kinerja_bidang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pohon_kinerja_id` bigint unsigned NOT NULL,
  `bidang_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pohon_kinerja_bidang_pohon_kinerja_id_bidang_id_unique` (`pohon_kinerja_id`,`bidang_id`),
  KEY `pohon_kinerja_bidang_bidang_id_foreign` (`bidang_id`),
  CONSTRAINT `pohon_kinerja_bidang_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pohon_kinerja_bidang_pohon_kinerja_id_foreign` FOREIGN KEY (`pohon_kinerja_id`) REFERENCES `pohon_kinerja` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=144 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pohon_kinerja_bidang`
--

LOCK TABLES `pohon_kinerja_bidang` WRITE;
/*!40000 ALTER TABLE `pohon_kinerja_bidang` DISABLE KEYS */;
INSERT INTO `pohon_kinerja_bidang` VALUES (74,69,1,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(75,70,1,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(76,71,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(77,72,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(78,73,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(79,74,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(80,75,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(81,76,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(82,77,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(83,78,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(84,79,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(85,80,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(86,81,2,'2026-09-20 22:01:01','2026-09-20 22:01:01'),(87,82,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(88,83,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(89,84,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(90,85,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(91,86,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(92,87,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(93,88,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(94,89,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(95,90,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(96,91,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(97,92,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(98,93,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(99,94,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(100,95,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(101,96,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(102,97,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(103,98,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(104,99,2,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(105,100,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(106,101,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(107,102,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(108,103,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(109,104,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(110,105,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(111,106,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(112,107,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(113,108,3,'2026-09-20 22:01:02','2026-09-20 22:01:02'),(114,109,3,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(115,110,3,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(116,111,1,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(117,112,4,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(118,113,4,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(119,114,4,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(120,115,4,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(121,116,4,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(122,117,5,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(123,118,5,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(124,119,5,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(125,120,5,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(126,121,5,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(127,122,6,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(128,123,6,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(129,124,6,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(130,125,6,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(131,126,6,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(132,127,3,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(133,128,1,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(134,129,7,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(135,130,7,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(136,131,7,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(137,132,7,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(138,133,7,'2026-09-20 22:01:03','2026-09-20 22:01:03'),(139,134,7,'2026-09-20 22:01:04','2026-09-20 22:01:04'),(140,135,7,'2026-09-20 22:01:04','2026-09-20 22:01:04'),(141,136,7,'2026-09-20 22:01:04','2026-09-20 22:01:04'),(142,137,7,'2026-09-20 22:01:04','2026-09-20 22:01:04');
/*!40000 ALTER TABLE `pohon_kinerja_bidang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `realisasi_rencana_aksi`
--

DROP TABLE IF EXISTS `realisasi_rencana_aksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `realisasi_rencana_aksi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rencana_aksi_id` bigint unsigned NOT NULL,
  `tahun` year NOT NULL,
  `realisasi_bulan` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `realisasi_rencana_aksi_rencana_aksi_id_tahun_unique` (`rencana_aksi_id`,`tahun`),
  KEY `realisasi_rencana_aksi_tahun_index` (`tahun`),
  CONSTRAINT `realisasi_rencana_aksi_rencana_aksi_id_foreign` FOREIGN KEY (`rencana_aksi_id`) REFERENCES `rencana_aksi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `realisasi_rencana_aksi`
--

LOCK TABLES `realisasi_rencana_aksi` WRITE;
/*!40000 ALTER TABLE `realisasi_rencana_aksi` DISABLE KEYS */;
/*!40000 ALTER TABLE `realisasi_rencana_aksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rencana_aksi`
--

DROP TABLE IF EXISTS `rencana_aksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rencana_aksi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `tahun` year NOT NULL,
  `jenis` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` text COLLATE utf8mb4_unicode_ci,
  `indikator_kinerja_utama` text COLLATE utf8mb4_unicode_ci,
  `indikator` text COLLATE utf8mb4_unicode_ci,
  `target_indikator` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_tw1` decimal(15,2) DEFAULT NULL,
  `target_tw2` decimal(15,2) DEFAULT NULL,
  `target_tw3` decimal(15,2) DEFAULT NULL,
  `target_tw4` decimal(15,2) DEFAULT NULL,
  `anggaran_rp` decimal(20,2) NOT NULL DEFAULT '0.00',
  `penanggung_jawab` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jadwal_bulan` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bidang_id` bigint unsigned DEFAULT NULL,
  `indikator_renstra_id` bigint unsigned DEFAULT NULL,
  `metadata_mapping_source` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rencana_aksi_metadata_unique` (`indikator_renstra_id`),
  KEY `rencana_aksi_parent_id_tahun_index` (`parent_id`,`tahun`),
  KEY `rencana_aksi_tahun_jenis_index` (`tahun`,`jenis`),
  KEY `rencana_aksi_bidang_id_index` (`bidang_id`),
  KEY `rencana_aksi_indikator_renstra_id_index` (`indikator_renstra_id`),
  CONSTRAINT `rencana_aksi_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidang` (`id`) ON DELETE SET NULL,
  CONSTRAINT `rencana_aksi_indikator_renstra_id_foreign` FOREIGN KEY (`indikator_renstra_id`) REFERENCES `indikator_renstra` (`id`) ON DELETE SET NULL,
  CONSTRAINT `rencana_aksi_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `rencana_aksi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1529 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rencana_aksi`
--

LOCK TABLES `rencana_aksi` WRITE;
/*!40000 ALTER TABLE `rencana_aksi` DISABLE KEYS */;
INSERT INTO `rencana_aksi` VALUES (1252,NULL,2026,'Sub Kegiatan','Penyusunan dokumen perencanaan perangkat daerah',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,157980000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:33','2026-09-27 06:35:33',2,NULL,NULL),(1253,1252,2026,'Rencana Aksi','Menyusun dokumen Renja 2027',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:33','2026-09-27 06:35:33',2,NULL,NULL),(1254,1252,2026,'Rencana Aksi','Perubahan Renja Awal Renja 2027',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:33','2026-09-27 06:35:33',2,NULL,NULL),(1255,1252,2026,'Rencana Aksi','Penyusunan Rancangan Awal RKPD untuk rumpun Pemerintahan',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1256,1252,2026,'Rencana Aksi','Penyusunan Rancangan Akhir RKPD untuk rumpun Pemerintahan',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1257,1252,2026,'Rencana Aksi','Perubahan Rancangan RKPD untuk rumpun Pemerintahan',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1258,1252,2026,'Rencana Aksi','Penetapan Rancangan Akhir RKPD untuk rumpun Pemerintahan',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1259,1252,2026,'Rencana Aksi','Penetapan Perubahan RKPD untuk rumpun Pemerintahan',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1260,1252,2026,'Rencana Aksi','Menyelenggarakan konsultasi publik',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1261,1252,2026,'Rencana Aksi','Musyawarah Perencanaan Pembangunan (Musrenbang)',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1262,1252,2026,'Rencana Aksi','Forum OPD Ranwal',NULL,NULL,'2 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1263,NULL,2026,'Sub Kegiatan','Koordinasi dan penyusunan laporan capaian kinerja dan Ikhtisar Realisasi kinerja SKPD',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,2000000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1264,1263,2026,'Rencana Aksi','Penyusunan dokumen Perencanaan Pembangunan Daerah',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1265,1263,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Pemerintahan',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1266,1263,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Perekonomian',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1267,1263,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Infrastruktur',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1268,1263,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Manusia',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1269,NULL,2026,'Sub Kegiatan','Melakukan Penyusunan Ranwal Renja',NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,1233.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1270,1269,2026,'Rencana Aksi','Menyusunan dokumen Laporan Kinerja (LKJIP)',NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1271,1269,2026,'Rencana Aksi','Laporan Evaluasi Capaian Renia',NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1272,1269,2026,'Rencana Aksi','Laporan Pelayanan Capaian Renia',NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1273,NULL,2026,'Sub Kegiatan','Penyediaan Gaji dan Tunjangan PNS',NULL,NULL,'52 orang / 12 bulan',NULL,NULL,NULL,NULL,NULL,3427467272.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1274,1273,2026,'Rencana Aksi','Melaksanakan pembayaran gaji dan tunjangan ASN',NULL,NULL,'52 orang / 12 bulan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1275,1273,2026,'Rencana Aksi','Gaji PPPK Paruh Waktu',NULL,NULL,'52 orang / 12 bulan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1276,NULL,2026,'Sub Kegiatan','Pelaksaanaan Penatausahaan dan pengujian/verifikasi keuangan SKPD',NULL,NULL,'5 dok',NULL,NULL,NULL,NULL,NULL,82875000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1277,1276,2026,'Rencana Aksi','Menyusun laporan Administrasi Keuangan',NULL,NULL,'5 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1278,1276,2026,'Rencana Aksi','Dokumen Laporan Bulanan APBD',NULL,NULL,'5 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1279,1276,2026,'Rencana Aksi','Dokumen Lap Realisasi Keuangan',NULL,NULL,'5 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1280,1276,2026,'Rencana Aksi','Dokumen Neraca',NULL,NULL,'5 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1281,1276,2026,'Rencana Aksi','Dokumen LO',NULL,NULL,'5 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1282,1276,2026,'Rencana Aksi','Dokumen LPE',NULL,NULL,'5 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1283,NULL,2026,'Sub Kegiatan','Pendidikan dan Pelatihan Pegawai berdasarkan tugas dan fungsi',NULL,NULL,'10 orang',NULL,NULL,NULL,NULL,NULL,25000000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1284,1283,2026,'Rencana Aksi','Mengikuti pendidikan dan pelatihan',NULL,NULL,'10 orang',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1285,1283,2026,'Rencana Aksi','Fasilitas dan pembinaan pelaksanaan penelitian, pengembangan, dan penerapan',NULL,NULL,'10 orang',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1286,1283,2026,'Rencana Aksi','Konsep PRI',NULL,NULL,'10 orang',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1287,1283,2026,'Rencana Aksi','Pelaksanaan PRI',NULL,NULL,'10 orang',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1288,1283,2026,'Rencana Aksi','IDEA',NULL,NULL,'10 orang',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1289,NULL,2026,'Sub Kegiatan','Penyediaan komponen instalasi listrik/penerangan bangunan kantor',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,12000000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1290,1289,2026,'Rencana Aksi','Penyediaan komponen instalasi listrik/penerangan bangunan kantor',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1291,1289,2026,'Rencana Aksi','Peralatan Kantor (alat tulis kantor dll)',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1292,1289,2026,'Rencana Aksi','Bahan Logistik Kantor',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1293,1289,2026,'Rencana Aksi','Natura',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1294,1289,2026,'Rencana Aksi','Pakan',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1295,1289,2026,'Rencana Aksi','Bahan Lainnya',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1296,1289,2026,'Rencana Aksi','Penyediaan Peralatan dan Perlengkapan',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1297,1289,2026,'Rencana Aksi','Perlengkapan Kantor (bahan pembersih dll)',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1298,1289,2026,'Rencana Aksi','Penyediaan Cetak dan Penggandaan',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1299,1289,2026,'Rencana Aksi','Cetak & Penggand Adm Keuangan',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1300,1289,2026,'Rencana Aksi','Cetak & Penggand Adm Peraturan',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1301,1289,2026,'Rencana Aksi','Fotocopy SPJ',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1302,1289,2026,'Rencana Aksi','Fotocopy Adm. Umum',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1303,1289,2026,'Rencana Aksi','Penyediaan Surat kabar/majalah, peraturan perundang-undangan',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1304,1289,2026,'Rencana Aksi','Penyediaan makan minum rapat dan terlaksananya perjalanan dinas',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1305,1289,2026,'Rencana Aksi','Pelaksanaan Pengadaan Kendaraan Dinas atau kendaraan dinas jabatan',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1306,1289,2026,'Rencana Aksi','Pelaksanaan pengadaan peralatan dan mesin lainnya',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1307,1289,2026,'Rencana Aksi','Penyediaan perangko dan materai',NULL,NULL,'4 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1308,NULL,2026,'Sub Kegiatan','Penyediaan Jasa peralatan dan perlengkapan kantor',NULL,NULL,'2 paket',NULL,NULL,NULL,NULL,NULL,32873700.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1309,1308,2026,'Rencana Aksi','Pembayaran tagihan komunikasi, air, dan listrik',NULL,NULL,'2 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1310,NULL,2026,'Sub Kegiatan','Penyediaan bahan logistik kantor',NULL,NULL,'3 paket',NULL,NULL,NULL,NULL,NULL,16114000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1311,1310,2026,'Rencana Aksi','Penyediaan BPJS Ketenagakerjaan dan Kesehatan PPPK Paruh Waktu',NULL,NULL,'3 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1312,1310,2026,'Rencana Aksi','Jasa Tenaga Kebersihan',NULL,NULL,'3 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1313,NULL,2026,'Sub Kegiatan','Penyediaan barang cetakan dan penggandaan',NULL,NULL,'5 paket',NULL,NULL,NULL,NULL,NULL,9842800.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1314,1313,2026,'Rencana Aksi','Penyediaan Jaminan Tamu',NULL,NULL,'5 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1315,1313,2026,'Rencana Aksi','Peringatan Hari Jadi Kabupaten',NULL,NULL,'5 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1316,1313,2026,'Rencana Aksi','Peringatan Hari HUT RI',NULL,NULL,'5 paket',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1317,NULL,2026,'Sub Kegiatan','Penyediaan bahan bacaan dan peraturan perundang-undangan',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,4320000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1318,1317,2026,'Rencana Aksi','Pemeliharaan kendaraan dinas atau kendaraan dinas jabatan',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1319,1317,2026,'Rencana Aksi','Perpanjangan STNK',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1320,1317,2026,'Rencana Aksi','Penyediaan BBM',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1321,1317,2026,'Rencana Aksi','Pemeliharaan BBM',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1322,1317,2026,'Rencana Aksi','Pemeliharaan Motor',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1323,1317,2026,'Rencana Aksi','Pemeliharaan mebeleur',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1324,1317,2026,'Rencana Aksi','Pemeliharaan peralatan dan mesin lainnya',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1325,1317,2026,'Rencana Aksi','Pemeliharaan Akses Internet/Wifi',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1326,1317,2026,'Rencana Aksi','Pemeliharaan Laptop',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1327,1317,2026,'Rencana Aksi','Pemeliharaan Printer',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1328,1317,2026,'Rencana Aksi','Pemeliharaan AC',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1329,1317,2026,'Rencana Aksi','Pemeliharaan gedung Gedung Bappeda',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1330,1317,2026,'Rencana Aksi','Gedung Dadali',NULL,NULL,'489 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1331,NULL,2026,'Sub Kegiatan','Penyelenggaraan Rapat koordinasi dan konsultasi SKPD',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,133294600.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1332,1331,2026,'Rencana Aksi','Penyelenggaraan Evaluasi Kinerja Penyelenggaraan Pemerintahan Daerah',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1333,1331,2026,'Rencana Aksi','Penyelenggaraan Musrenbang Kabupaten',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1334,1331,2026,'Rencana Aksi','Penyelenggaraan Rapat Koordinasi',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1335,1331,2026,'Rencana Aksi','Penyusunan Buku Profil Daerah',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1336,1331,2026,'Rencana Aksi','Rapat Koordinasi',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1337,1331,2026,'Rencana Aksi','Penyelenggaraan Forum Satu Data Indonesia',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1338,1331,2026,'Rencana Aksi','Penyusunan Analisis Data untuk masukan dokumen RKPD dan evaluasi dokumen RKPD dan Pelaksanaan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1339,NULL,2026,'Sub Kegiatan','Pengadaan Kendaraan Perorangan Dinas atau kendaraan dinas Jabatan',NULL,NULL,'0 Unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1340,1339,2026,'Rencana Aksi','Penyusunan Laporan Hasil Pengendalian Pelaksanaan',NULL,NULL,'0 Unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1341,1339,2026,'Rencana Aksi','Menyusun Laporan Monitoring Dan Evaluasi Berkala Pelaksanaan Pembangunan Daerah',NULL,NULL,'0 Unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1342,NULL,2026,'Sub Kegiatan','Pengadaan peralatan dan mesin lainnya',NULL,NULL,'0 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1343,1342,2026,'Rencana Aksi','Pelaksanaan Monitoring dan Evaluasi dalam Penyusunan Renstra/Renja Perangkat Daerah',NULL,NULL,'0 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1344,NULL,2026,'Sub Kegiatan','Penyediaan jasa surat menyurat',NULL,NULL,'1 laporan',NULL,NULL,NULL,NULL,NULL,1000000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1345,1344,2026,'Rencana Aksi','Menyusun naskah kebijakan berbasis hasil riset',NULL,NULL,'1 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1346,1344,2026,'Rencana Aksi','LSI 2',NULL,NULL,'1 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1347,1344,2026,'Rencana Aksi','Kajian Kambing Domba',NULL,NULL,'1 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1348,1344,2026,'Rencana Aksi','IKUB',NULL,NULL,'1 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1349,1344,2026,'Rencana Aksi','Riset Mandiri',NULL,NULL,'1 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1350,1344,2026,'Rencana Aksi','DDDT Guci',NULL,NULL,'1 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1351,1344,2026,'Rencana Aksi','RADD Guci',NULL,NULL,'1 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1352,NULL,2026,'Sub Kegiatan','Penyediaan jasa komunikasi, sumber daya air dan listrik',NULL,NULL,'12 laporan',NULL,NULL,NULL,NULL,NULL,190000000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1353,1352,2026,'Rencana Aksi','Penyusunan dan pembinaan untuk peningkatan perlindungan dan pemanfaatan kekayaan intelektual (pelatihan PIG, IG)',NULL,NULL,'12 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1354,NULL,2026,'Sub Kegiatan','Penyediaan jasa pelayanan umum kantor',NULL,NULL,'12 laporan',NULL,NULL,NULL,NULL,NULL,379386400.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1355,1354,2026,'Rencana Aksi','Kontestasi inovasi bagi Perangkat Daerah dan Penyelenggaraan Penilaian',NULL,NULL,'12 laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1356,NULL,2026,'Sub Kegiatan','Penyediaan jasa pemeliharaan, biaya pemeliharaan dan pajak kendaraan perorangan dinas atau kendaraan dinas jabatan',NULL,NULL,'27 unit',NULL,NULL,NULL,NULL,NULL,230063500.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1357,1356,2026,'Rencana Aksi','Penghargaan Inovasi Bagi Perangkat Daerah dan Fasilitas (Pendampingan Pelaksanaan TLA Award, Wawancara, Gelar Produk dan Presentasi)',NULL,NULL,'27 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1358,NULL,2026,'Sub Kegiatan','Pemeliharaan mebel',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,4800000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1359,1358,2026,'Rencana Aksi','Menyusun dokumen Renja 2027',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1360,1358,2026,'Rencana Aksi','Perubahan Renja Awal Renja 2027',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1361,1358,2026,'Rencana Aksi','Penyusunan Rancangan Awal RKPD untuk rumpun Pemerintahan',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1362,1358,2026,'Rencana Aksi','Penyusunan Rancangan Akhir RKPD untuk rumpun Pemerintahan',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1363,1358,2026,'Rencana Aksi','Perubahan Rancangan RKPD untuk rumpun Pemerintahan',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1364,1358,2026,'Rencana Aksi','Penetapan Rancangan Akhir RKPD untuk rumpun Pemerintahan',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1365,1358,2026,'Rencana Aksi','Penetapan Perubahan RKPD untuk rumpun Pemerintahan',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1366,1358,2026,'Rencana Aksi','Menyelenggarakan konsultasi publik',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1367,1358,2026,'Rencana Aksi','Musyawarah Perencanaan Pembangunan (Musrenbang)',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1368,1358,2026,'Rencana Aksi','Forum OPD Ranwal',NULL,NULL,'10 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1369,NULL,2026,'Sub Kegiatan','Pemeliharaan peralatan dan mesin lainnya',NULL,NULL,'90 unit',NULL,NULL,NULL,NULL,NULL,90500000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1370,1369,2026,'Rencana Aksi','Penyusunan dokumen Perencanaan Pembangunan Daerah',NULL,NULL,'90 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1371,1369,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Pemerintahan',NULL,NULL,'90 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1372,1369,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Perekonomian',NULL,NULL,'90 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1373,1369,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Infrastruktur',NULL,NULL,'90 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1374,1369,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Manusia',NULL,NULL,'90 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1375,NULL,2026,'Sub Kegiatan','Pemeliharaan/ rehabilitas gedung kantor atau bangunan lainnya',NULL,NULL,'2 unit',NULL,NULL,NULL,NULL,NULL,441701000.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1376,1375,2026,'Rencana Aksi','Menyusunan dokumen Laporan Kinerja (LKJIP)',NULL,NULL,'2 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1377,1375,2026,'Rencana Aksi','Laporan Evaluasi Capaian Renia',NULL,NULL,'2 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1378,1375,2026,'Rencana Aksi','Laporan Pelayanan Capaian Renia',NULL,NULL,'2 unit',NULL,NULL,NULL,NULL,NULL,0.00,'Sekretariat','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',2,NULL,NULL),(1379,NULL,2026,'Sub Kegiatan','Pelaksanaan Konsultasi Publik',NULL,NULL,'1 ',NULL,NULL,NULL,NULL,NULL,11000000.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1380,1379,2026,'Rencana Aksi','Melaksanakan pembayaran gaji dan tunjangan ASN',NULL,NULL,'1 ',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1381,1379,2026,'Rencana Aksi','Gaji PPPK Paruh Waktu',NULL,NULL,'1 ',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1382,NULL,2026,'Sub Kegiatan','Pelaksanaan Musrembang Kabupaten/ Kota',NULL,NULL,'1 Berita Acara',NULL,NULL,NULL,NULL,NULL,40000000.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1383,1382,2026,'Rencana Aksi','Menyusun laporan Administrasi Keuangan',NULL,NULL,'1 Berita Acara',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1384,1382,2026,'Rencana Aksi','Dokumen Laporan Bulanan APBD',NULL,NULL,'1 Berita Acara',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1385,1382,2026,'Rencana Aksi','Dokumen Lap Realisasi Keuangan',NULL,NULL,'1 Berita Acara',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1386,1382,2026,'Rencana Aksi','Dokumen Neraca',NULL,NULL,'1 Berita Acara',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1387,1382,2026,'Rencana Aksi','Dokumen LO',NULL,NULL,'1 Berita Acara',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1388,1382,2026,'Rencana Aksi','Dokumen LPE',NULL,NULL,'1 Berita Acara',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1389,NULL,2026,'Sub Kegiatan','Koordinasi Penyusunan dan Penetapan Dokumen Perencanaan Pembangunan Daerah Kabupaten/Kota',NULL,NULL,'2 dok',NULL,NULL,NULL,NULL,NULL,199500000.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1390,1389,2026,'Rencana Aksi','Mengikuti pendidikan dan pelatihan',NULL,NULL,'2 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1391,1389,2026,'Rencana Aksi','Fasilitas dan pembinaan pelaksanaan penelitian, pengembangan, dan penerapan',NULL,NULL,'2 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1392,1389,2026,'Rencana Aksi','Konsep PRI',NULL,NULL,'2 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1393,1389,2026,'Rencana Aksi','Pelaksanaan PRI',NULL,NULL,'2 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1394,1389,2026,'Rencana Aksi','IDEA',NULL,NULL,'2 dok',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1395,NULL,2026,'Sub Kegiatan','Analisis data dan Informasi Pemerintah Daerah Bidang Perencanaan Pembangunan Daerah',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,28446000.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1396,1395,2026,'Rencana Aksi','Penyediaan komponen instalasi listrik/penerangan bangunan kantor',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1397,1395,2026,'Rencana Aksi','Peralatan Kantor (alat tulis kantor dll)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1398,1395,2026,'Rencana Aksi','Bahan Logistik Kantor',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1399,1395,2026,'Rencana Aksi','Natura',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1400,1395,2026,'Rencana Aksi','Pakan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1401,1395,2026,'Rencana Aksi','Bahan Lainnya',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1402,1395,2026,'Rencana Aksi','Penyediaan Peralatan dan Perlengkapan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1403,1395,2026,'Rencana Aksi','Perlengkapan Kantor (bahan pembersih dll)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1404,1395,2026,'Rencana Aksi','Penyediaan Cetak dan Penggandaan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1405,1395,2026,'Rencana Aksi','Cetak & Penggand Adm Keuangan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1406,1395,2026,'Rencana Aksi','Cetak & Penggand Adm Peraturan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1407,1395,2026,'Rencana Aksi','Fotocopy SPJ',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1408,1395,2026,'Rencana Aksi','Fotocopy Adm. Umum',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1409,1395,2026,'Rencana Aksi','Penyediaan Surat kabar/majalah, peraturan perundang-undangan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1410,1395,2026,'Rencana Aksi','Penyediaan makan minum rapat dan terlaksananya perjalanan dinas',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1411,1395,2026,'Rencana Aksi','Pelaksanaan Pengadaan Kendaraan Dinas atau kendaraan dinas jabatan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1412,1395,2026,'Rencana Aksi','Pelaksanaan pengadaan peralatan dan mesin lainnya',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1413,1395,2026,'Rencana Aksi','Penyediaan perangko dan materai',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1414,NULL,2026,'Sub Kegiatan','Penyusunan Profil Pembangunan Daerah Kabupaten/ Kota',NULL,NULL,'1 Buku',NULL,NULL,NULL,NULL,NULL,12221000.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1415,1414,2026,'Rencana Aksi','Pembayaran tagihan komunikasi, air, dan listrik',NULL,NULL,'1 Buku',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1416,NULL,2026,'Sub Kegiatan','Koordinasi Pengendalian Perencanaan dan Pelaksanaan Pembangunan Daerah di Kabupaten/Kota',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,23043300.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1417,1416,2026,'Rencana Aksi','Penyediaan BPJS Ketenagakerjaan dan Kesehatan PPPK Paruh Waktu',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1418,1416,2026,'Rencana Aksi','Jasa Tenaga Kebersihan',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1419,NULL,2026,'Sub Kegiatan','Monitoring, Evaluasi dan Penyusunan Laporan berkala Pelaksanaan pembangunan Daerah',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,50175550.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1420,1419,2026,'Rencana Aksi','Penyediaan Jaminan Tamu',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1421,1419,2026,'Rencana Aksi','Peringatan Hari Jadi Kabupaten',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1422,1419,2026,'Rencana Aksi','Peringatan Hari HUT RI',NULL,NULL,'2 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rendalev','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',3,NULL,NULL),(1423,NULL,2026,'Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Pemerintahan (RPJPD, RPJMD dan RKPD)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,33969200.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1424,1423,2026,'Rencana Aksi','Pemeliharaan kendaraan dinas atau kendaraan dinas jabatan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1425,1423,2026,'Rencana Aksi','Perpanjangan STNK',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1426,1423,2026,'Rencana Aksi','Penyediaan BBM',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1427,1423,2026,'Rencana Aksi','Pemeliharaan BBM',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1428,1423,2026,'Rencana Aksi','Pemeliharaan Motor',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1429,1423,2026,'Rencana Aksi','Pemeliharaan mebeleur',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1430,1423,2026,'Rencana Aksi','Pemeliharaan peralatan dan mesin lainnya',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1431,1423,2026,'Rencana Aksi','Pemeliharaan Akses Internet/Wifi',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1432,1423,2026,'Rencana Aksi','Pemeliharaan Laptop',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1433,1423,2026,'Rencana Aksi','Pemeliharaan Printer',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1434,1423,2026,'Rencana Aksi','Pemeliharaan AC',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1435,1423,2026,'Rencana Aksi','Pemeliharaan gedung Gedung Bappeda',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1436,1423,2026,'Rencana Aksi','Gedung Dadali',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1437,NULL,2026,'Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Pemerintahan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,7231000.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1438,1437,2026,'Rencana Aksi','Penyelenggaraan Evaluasi Kinerja Penyelenggaraan Pemerintahan Daerah',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1439,1437,2026,'Rencana Aksi','Penyelenggaraan Musrenbang Kabupaten',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1440,1437,2026,'Rencana Aksi','Penyelenggaraan Rapat Koordinasi',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1441,1437,2026,'Rencana Aksi','Penyusunan Buku Profil Daerah',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1442,1437,2026,'Rencana Aksi','Rapat Koordinasi',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1443,1437,2026,'Rencana Aksi','Penyelenggaraan Forum Satu Data Indonesia',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1444,1437,2026,'Rencana Aksi','Penyusunan Analisis Data untuk masukan dokumen RKPD dan evaluasi dokumen RKPD dan Pelaksanaan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1445,NULL,2026,'Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Pembangunan Manusia (RPJPD, RPJMD dan RKPD)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,66592000.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1446,1445,2026,'Rencana Aksi','Penyusunan Laporan Hasil Pengendalian Pelaksanaan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1447,1445,2026,'Rencana Aksi','Menyusun Laporan Monitoring Dan Evaluasi Berkala Pelaksanaan Pembangunan Daerah',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1448,NULL,2026,'Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Pembangunan  Manusia',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,6161950.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1449,1448,2026,'Rencana Aksi','Pelaksanaan Monitoring dan Evaluasi dalam Penyusunan Renstra/Renja Perangkat Daerah',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PPM','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',4,NULL,NULL),(1450,NULL,2026,'Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Perekonomian (RPJPD, RPJMD dan RKPD)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,51696900.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1451,1450,2026,'Rencana Aksi','Menyusun naskah kebijakan berbasis hasil riset',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1452,1450,2026,'Rencana Aksi','LSI 2',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1453,1450,2026,'Rencana Aksi','Kajian Kambing Domba',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1454,1450,2026,'Rencana Aksi','IKUB',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1455,1450,2026,'Rencana Aksi','Riset Mandiri',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1456,1450,2026,'Rencana Aksi','DDDT Guci',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1457,1450,2026,'Rencana Aksi','RADD Guci',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1458,NULL,2026,'Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Perekonomian',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,5000000.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1459,1458,2026,'Rencana Aksi','Penyusunan dan pembinaan untuk peningkatan perlindungan dan pemanfaatan kekayaan intelektual (pelatihan PIG, IG)',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1460,NULL,2026,'Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang SDA (RPJPD, RPJMD dan RKPD)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,34000000.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1461,1460,2026,'Rencana Aksi','Kontestasi inovasi bagi Perangkat Daerah dan Penyelenggaraan Penilaian',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1462,NULL,2026,'Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang SDA',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,5000000.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1463,1462,2026,'Rencana Aksi','Penghargaan Inovasi Bagi Perangkat Daerah dan Fasilitas (Pendampingan Pelaksanaan TLA Award, Wawancara, Gelar Produk dan Presentasi)',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang PSDA','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',5,NULL,NULL),(1464,NULL,2026,'Sub Kegiatan','Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Infrastruktur (RPJPD, RPJMD dan RKPD)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,62464100.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1465,1464,2026,'Rencana Aksi','Menyusun dokumen Renja 2027',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1466,1464,2026,'Rencana Aksi','Perubahan Renja Awal Renja 2027',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1467,1464,2026,'Rencana Aksi','Penyusunan Rancangan Awal RKPD untuk rumpun Pemerintahan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1468,1464,2026,'Rencana Aksi','Penyusunan Rancangan Akhir RKPD untuk rumpun Pemerintahan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1469,1464,2026,'Rencana Aksi','Perubahan Rancangan RKPD untuk rumpun Pemerintahan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1470,1464,2026,'Rencana Aksi','Penetapan Rancangan Akhir RKPD untuk rumpun Pemerintahan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1471,1464,2026,'Rencana Aksi','Penetapan Perubahan RKPD untuk rumpun Pemerintahan',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1472,1464,2026,'Rencana Aksi','Menyelenggarakan konsultasi publik',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1473,1464,2026,'Rencana Aksi','Musyawarah Perencanaan Pembangunan (Musrenbang)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1474,1464,2026,'Rencana Aksi','Forum OPD Ranwal',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1475,NULL,2026,'Sub Kegiatan','Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Infrastruktur',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,4000000.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1476,1475,2026,'Rencana Aksi','Penyusunan dokumen Perencanaan Pembangunan Daerah',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1477,1475,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Pemerintahan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1478,1475,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Perekonomian',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1479,1475,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Infrastruktur',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:34','2026-09-27 06:35:34',6,NULL,NULL),(1480,1475,2026,'Rencana Aksi','Perencanaan Pembangunan Daerah Bidang Manusia',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',6,NULL,NULL),(1481,NULL,2026,'Sub Kegiatan','Koordinasi penyusunan dokumen perencanaan pembangunan daerah bidang kewilayahan (RPJPD, RPJMD dan RKPD)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,30000000.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',6,NULL,NULL),(1482,1481,2026,'Rencana Aksi','Menyusunan dokumen Laporan Kinerja (LKJIP)',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',6,NULL,NULL),(1483,1481,2026,'Rencana Aksi','Laporan Evaluasi Capaian Renia',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',6,NULL,NULL),(1484,1481,2026,'Rencana Aksi','Laporan Pelayanan Capaian Renia',NULL,NULL,'1 Dokumen',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',6,NULL,NULL),(1485,NULL,2026,'Sub Kegiatan','Pelaksanaan Monitoring dan evaluasi penyusnan dpkumen perencanaan pembangunan perangkat daerah rumpun bidang kewilayahan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,4000000.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',6,NULL,NULL),(1486,1485,2026,'Rencana Aksi','Melaksanakan pembayaran gaji dan tunjangan ASN',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',6,NULL,NULL),(1487,1485,2026,'Rencana Aksi','Gaji PPPK Paruh Waktu',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Infraswill','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',6,NULL,NULL),(1488,NULL,2026,'Sub Kegiatan','Penyusunan kebijakan berbasis hasil riset',NULL,NULL,'5 Naskah',NULL,NULL,NULL,NULL,NULL,610000000.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1489,1488,2026,'Rencana Aksi','Menyusun laporan Administrasi Keuangan',NULL,NULL,'5 Naskah',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1490,1488,2026,'Rencana Aksi','Dokumen Laporan Bulanan APBD',NULL,NULL,'5 Naskah',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1491,1488,2026,'Rencana Aksi','Dokumen Lap Realisasi Keuangan',NULL,NULL,'5 Naskah',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1492,1488,2026,'Rencana Aksi','Dokumen Neraca',NULL,NULL,'5 Naskah',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1493,1488,2026,'Rencana Aksi','Dokumen LO',NULL,NULL,'5 Naskah',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1494,1488,2026,'Rencana Aksi','Dokumen LPE',NULL,NULL,'5 Naskah',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1495,NULL,2026,'Sub Kegiatan','Fasilitasi dan pembinaan pelaksanaan penelitian, pengembangan, pengkajian, dan penerapan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,158000000.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1496,1495,2026,'Rencana Aksi','Mengikuti pendidikan dan pelatihan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1497,1495,2026,'Rencana Aksi','Fasilitas dan pembinaan pelaksanaan penelitian, pengembangan, dan penerapan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1498,1495,2026,'Rencana Aksi','Konsep PRI',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1499,1495,2026,'Rencana Aksi','Pelaksanaan PRI',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1500,1495,2026,'Rencana Aksi','IDEA',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1501,NULL,2026,'Sub Kegiatan','Fasilitasi dan pembinaan untuk promosi dan kampanye Inovasi',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,100000000.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1502,1501,2026,'Rencana Aksi','Penyediaan komponen instalasi listrik/penerangan bangunan kantor',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1503,1501,2026,'Rencana Aksi','Peralatan Kantor (alat tulis kantor dll)',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1504,1501,2026,'Rencana Aksi','Bahan Logistik Kantor',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1505,1501,2026,'Rencana Aksi','Natura',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1506,1501,2026,'Rencana Aksi','Pakan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1507,1501,2026,'Rencana Aksi','Bahan Lainnya',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1508,1501,2026,'Rencana Aksi','Penyediaan Peralatan dan Perlengkapan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1509,1501,2026,'Rencana Aksi','Perlengkapan Kantor (bahan pembersih dll)',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1510,1501,2026,'Rencana Aksi','Penyediaan Cetak dan Penggandaan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1511,1501,2026,'Rencana Aksi','Cetak & Penggand Adm Keuangan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1512,1501,2026,'Rencana Aksi','Cetak & Penggand Adm Peraturan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1513,1501,2026,'Rencana Aksi','Fotocopy SPJ',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1514,1501,2026,'Rencana Aksi','Fotocopy Adm. Umum',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1515,1501,2026,'Rencana Aksi','Penyediaan Surat kabar/majalah, peraturan perundang-undangan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1516,1501,2026,'Rencana Aksi','Penyediaan makan minum rapat dan terlaksananya perjalanan dinas',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1517,1501,2026,'Rencana Aksi','Pelaksanaan Pengadaan Kendaraan Dinas atau kendaraan dinas jabatan',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1518,1501,2026,'Rencana Aksi','Pelaksanaan pengadaan peralatan dan mesin lainnya',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1519,1501,2026,'Rencana Aksi','Penyediaan perangko dan materai',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1520,NULL,2026,'Sub Kegiatan','Fasilitasi dan pembinaan untuk peningkatan perlindungan dan pemanfaatan kekayaan intelektual',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,15000000.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1521,1520,2026,'Rencana Aksi','Pembayaran tagihan komunikasi, air, dan listrik',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1522,NULL,2026,'Sub Kegiatan','Koordinasi pelaksanaan penelitian dan pengabdian kepada masyarakat berbasis penelitian, pengembangan, pengkajian, dan penerapan ilmu pengetahuan dan teknologi yang dihasilkan oleh lembaga/pusat/organisasi penelitian lainnya di daerah',NULL,NULL,'2 Kegiatan',NULL,NULL,NULL,NULL,NULL,90000000.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1523,1522,2026,'Rencana Aksi','Penyediaan BPJS Ketenagakerjaan dan Kesehatan PPPK Paruh Waktu',NULL,NULL,'2 Kegiatan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1524,1522,2026,'Rencana Aksi','Jasa Tenaga Kebersihan',NULL,NULL,'2 Kegiatan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1525,NULL,2026,'Sub Kegiatan','Fasilitasi dan pembinaan untuk apresiasi prestasi Inovasi',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,220249000.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1526,1525,2026,'Rencana Aksi','Penyediaan Jaminan Tamu',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1527,1525,2026,'Rencana Aksi','Peringatan Hari Jadi Kabupaten',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL),(1528,1525,2026,'Rencana Aksi','Peringatan Hari HUT RI',NULL,NULL,'1 Laporan',NULL,NULL,NULL,NULL,NULL,0.00,'Bidang Rida','[true, true, true, true, true, true, true, true, true, true, true, true]','2026-09-27 06:35:35','2026-09-27 06:35:35',7,NULL,NULL);
/*!40000 ALTER TABLE `rencana_aksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rencana_aksi_pengesahan`
--

DROP TABLE IF EXISTS `rencana_aksi_pengesahan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rencana_aksi_pengesahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `judul_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instansi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rencana_aksi_pengesahan_tahun_unique` (`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rencana_aksi_pengesahan`
--

LOCK TABLES `rencana_aksi_pengesahan` WRITE;
/*!40000 ALTER TABLE `rencana_aksi_pengesahan` DISABLE KEYS */;
INSERT INTO `rencana_aksi_pengesahan` VALUES (1,2026,'RENCANA AKSI TAHUN 2026','BADAN PERENCANAAN PEMBANGUNAN, RISET DAN INOVASI  DAERAH (BAPPERIDA) KABUPATEN TEGAL','Slawi','2026-01-09','Kepala Bapperida Kab. Tegal','MUHAMMAD FARIED WAJDY, S.Sos., M.Si.','19730801 199803 1003','2026-09-06 22:05:20','2026-09-06 22:05:20');
/*!40000 ALTER TABLE `rencana_aksi_pengesahan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rencana_aksi_perubahan`
--

DROP TABLE IF EXISTS `rencana_aksi_perubahan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rencana_aksi_perubahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `rencana_aksi_id` bigint unsigned DEFAULT NULL,
  `tahun` year NOT NULL,
  `jenis` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` text COLLATE utf8mb4_unicode_ci,
  `indikator_kinerja_utama` text COLLATE utf8mb4_unicode_ci,
  `indikator` text COLLATE utf8mb4_unicode_ci,
  `target_indikator` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_tw1` decimal(15,2) DEFAULT NULL,
  `target_tw2` decimal(15,2) DEFAULT NULL,
  `target_tw3` decimal(15,2) DEFAULT NULL,
  `target_tw4` decimal(15,2) DEFAULT NULL,
  `anggaran_rp` decimal(20,2) NOT NULL DEFAULT '0.00',
  `penanggung_jawab` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bidang_id` bigint unsigned DEFAULT NULL,
  `jadwal_bulan` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rencana_aksi_perubahan_bidang_id_foreign` (`bidang_id`),
  KEY `rencana_aksi_perubahan_parent_id_tahun_index` (`parent_id`,`tahun`),
  KEY `rencana_aksi_perubahan_tahun_jenis_index` (`tahun`,`jenis`),
  KEY `rencana_aksi_perubahan_rencana_aksi_id_tahun_index` (`rencana_aksi_id`,`tahun`),
  CONSTRAINT `rencana_aksi_perubahan_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidang` (`id`) ON DELETE SET NULL,
  CONSTRAINT `rencana_aksi_perubahan_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `rencana_aksi_perubahan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rencana_aksi_perubahan_rencana_aksi_id_foreign` FOREIGN KEY (`rencana_aksi_id`) REFERENCES `rencana_aksi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rencana_aksi_perubahan`
--

LOCK TABLES `rencana_aksi_perubahan` WRITE;
/*!40000 ALTER TABLE `rencana_aksi_perubahan` DISABLE KEYS */;
/*!40000 ALTER TABLE `rencana_aksi_perubahan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rencana_aksi_perubahan_pengesahan`
--

DROP TABLE IF EXISTS `rencana_aksi_perubahan_pengesahan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rencana_aksi_perubahan_pengesahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `judul_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instansi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rencana_aksi_perubahan_pengesahan_tahun_unique` (`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rencana_aksi_perubahan_pengesahan`
--

LOCK TABLES `rencana_aksi_perubahan_pengesahan` WRITE;
/*!40000 ALTER TABLE `rencana_aksi_perubahan_pengesahan` DISABLE KEYS */;
INSERT INTO `rencana_aksi_perubahan_pengesahan` VALUES (1,2026,'RENCANA AKSI PERUBAHAN TAHUN 2026','BADAN PERENCANAAN PEMBANGUNAN, RISET DAN INOVASI  DAERAH (BAPPERIDA) KABUPATEN TEGAL','Slawi','2026-01-09','Kepala Bapperida Kab. Tegal','MUHAMMAD FARIED WAJDY, S.Sos., M.Si.','19730801 199803 1003','2026-09-06 22:05:20','2026-09-06 22:05:20');
/*!40000 ALTER TABLE `rencana_aksi_perubahan_pengesahan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(21,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(1,2),(5,2),(16,2),(17,2),(27,2),(31,2),(1,3),(5,3),(16,3),(22,3),(23,3),(24,3),(25,3),(26,3),(27,3);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Admin Perencana','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(2,'Operator Bidang','web','2026-09-09 20:30:08','2026-09-09 20:30:08'),(3,'Pimpinan','web','2026-09-09 20:30:08','2026-09-09 20:30:08');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('7fnleSAvEX3SiRadPIz0B8WywhfLkbhInw7oVSy7',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiJLd3dDSVhRWnZ5a0ZweXloa0ZMaFA4OHJFZ21XWG9mQVZQcGxxVmlWIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790559250),('7y7FcSUI6LKgTA67KNim1rJ8NrIQ1UdrigpCVrG7',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiJvaEMwWnFkRjUzdDVORTNJWnl0eTFlamF5VEl0V2RsbGFxb1VMUUdaIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790559532),('bIgfMhvB6uJBPkBYvHQS0oILep8TRr0mlqj6wYTP',NULL,'127.0.0.1','curl/7.84.0','eyJfdG9rZW4iOiJiZ3BOMjQxTUV2d0p3dkh3MmtFd0xQSVlzSllBd3BoWkRWZzFZYlMyIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1790558282),('cZGxGCn4GXWjrA4JpBiWlDrfVEThdBtqc8XAK7nu',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiJhNkE0OHRiVGpaUXlvVXFrR1RENVlDeFlreUtmRTJjY0JQaE9SZUVKIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1790558655),('dAAGr1A9PrVxVbzc0dsMwO3ZLxkiAdZDvg8obgkd',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI1WnFEMk05bkpodkhiYXBYcVU0ZUpRdGpBVjBjRVJOVU5lTHlRcXVlIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6dHJ1ZX0=',1790560764),('diYBh5mi3ClGQZhLaA9odUeWpKdAfBoFdo4t8q6y',NULL,'127.0.0.1','curl/7.84.0','eyJfdG9rZW4iOiJFQWNnMGhqYkdFT2ZvOFhIQ3RJMFo0dWFzeHdmbmxDakNoNGlqZVg2IiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1790558339),('HeDaXoXFJlJZgq96gJGEO8x8EOl7ASP4IJ5S2odw',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiI0VTRFUEp2NFZvcWxiazZoV2d3cGFUVFk3bFhSbU9yVVNyMmFhRVgyIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790559208),('hRiZUTZsOPE6RW5goHS7jM3DMURrVvRNMtV9yhWU',NULL,'127.0.0.1','curl/7.84.0','eyJfdG9rZW4iOiI5djBRWU9EbzdISEV2N2RQYnh3TktjaVF4SjlZN2pLVWVFdXR1SWtVIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1790558351),('IXsmexGG4edRze5LQhXbzALfJ6ZBcsrUs87G5s10',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiJIdzVOelVmSGRhc1hSSGkzaFdJd1ljSVBnbHJZbjBLZ25RVGczZjY1IiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790558720),('k3axDdApHj3zCG2J0ueNCYNp2XRyzTl5AYY9QMB2',NULL,'127.0.0.1','curl/7.84.0','eyJfdG9rZW4iOiJjU2ZNOWpZdTI5ZFVNZ3FacEplTFFTVkdlU05URmpuTm5nV1lZanRPIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL21vbmV2In19',1790558403),('KdFLfUcjrdFBMMzzHxxA0IQcVv9HhM0rJJkreBdi',NULL,'127.0.0.1','curl/7.84.0','eyJfdG9rZW4iOiJyYVV6MmVxTVhETm50cXl6MUE0UVRLakdZOW9hUElhNmZBODJyUXlPIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1790558364),('KOuXaO62mqJL7kB5uhCt9axIIjaQIPlHrs4S5PzH',NULL,'127.0.0.1','curl/7.84.0','eyJfdG9rZW4iOiJweUltMGdBbTVTU2JPZlpEMXlCNEdxRFJVSmhXNFNUb25ic3lERWQ2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL21vbmV2In0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1790558271),('kydSzFjQV4FeFboTK9qpUe3n3wIdlgSFXKB1S2JS',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiJNWHBsYXZCTEpId0wyOVNQdExiWGlGU2NNTlI0czN6dVMzd25WMWZuIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790559348),('lBV3blqklDdEwUITMiLUaQWH4uWCFhpAvUDHphnK',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiI2ZnkwSjU3RmplSzFxckhONzZtVUVVYnRheUY0NjVzSVB5Y2w3c0JvIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790559081),('mPzo68zsjp7jmaVCO6UKLp5knD5Bzxb3r5rqfO8x',1,'127.0.0.1','curl/7.84.0','eyJfdG9rZW4iOiJqWmFDZnJ4eTRiNUZBYjBaU053ekdRU1IwSkxtaTNtak5raGpjTVdlIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790558454),('MupAwzrdHzh9zBu0K4wNqbxNCYvq8bJgFSEHD5Fl',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiI3cXBVN0g3U1dFZ0JlVUNHZ0p1OEFIN0ltRlhlbzZtVXd4eXZWRHlXIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790559896),('NIv1mr2STmIQXU2So47YzlFjAsU7Sk6JR0Gwaci3',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiJ5N1dkdWJJVnNmaDIyQmFlM3dSVEFycHFQdFJyNnlHVlI4RjdJSlhRIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790559163),('Q7n5WT4AMvXeJy39UcTaWhk0Z27ZaRQk7swP2Cu6',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiJYbnlhWmlSOXlQRmxkMmc2M1RnRHdUbEVOdmpadTU3eE5vMWs1NUFlIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790558808),('t7hrzAMZQcoOLrDAWjcWGpxrGQYWDSGSrj65yljW',NULL,'127.0.0.1','curl/7.84.0','eyJfdG9rZW4iOiJlcVczTzVyWEVDTnNKTFI1WlNPYzV2WDRCdkxPUWpDZkM0MmdqUXhSIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1790558319),('UzOKkphJPhs1UIqtkMOBFUDrjr2bIDTgPzuqLOeb',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/136.0.7103.25 Safari/537.36','eyJfdG9rZW4iOiJuQWNIWlNVbWVWNnN6OGlpdUtrNTdqSEMxdG11bUJDaHJuenVxSTBSIiwidGFodW5fYWt0aWYiOjIwMjYsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsImVkaXRfbW9kZSI6ZmFsc2V9',1790558886),('xBknM4jTT7OkAHH1v2s0qoa626EBt5CMFp0FzN3U',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456','eyJfdG9rZW4iOiJEOW5nTkhzN094WUpYV3gza3RsakhhaHMyamRneWJnb2pISE05ZmVvIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL21vbmV2In0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbW9uZXYiLCJyb3V0ZSI6Im1vbmV2LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1790558257);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tahun`
--

DROP TABLE IF EXISTS `tahun`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tahun` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahun_tahun_unique` (`tahun`),
  KEY `tahun_status_tahun_index` (`status`,`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahun`
--

LOCK TABLES `tahun` WRITE;
/*!40000 ALTER TABLE `tahun` DISABLE KEYS */;
INSERT INTO `tahun` VALUES (1,2026,'aktif',1,'Tahun Anggaran 2026 (Awal)','2026-09-20 18:50:11','2026-09-20 18:50:11'),(2,2027,'aktif',0,'Tahun Anggaran 2027','2026-09-20 18:50:11','2026-09-20 18:50:11'),(3,2028,'aktif',0,'Tahun Anggaran 2028','2026-09-20 18:50:11','2026-09-20 18:50:11'),(4,2029,'aktif',0,'Tahun Anggaran 2029','2026-09-20 18:50:11','2026-09-20 18:50:11'),(5,2030,'aktif',0,'Tahun Anggaran 2030','2026-09-20 18:50:11','2026-09-20 18:50:11'),(6,2025,'aktif',0,'Tahun Anggaran 2025','2026-09-23 22:05:42','2026-09-23 22:05:42');
/*!40000 ALTER TABLE `tahun` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bidang_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  KEY `users_bidang_id_foreign` (`bidang_id`),
  CONSTRAINT `users_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidang` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'Super Admin 1','admin1','$2y$12$9asiUSvvV.uglP0FdW466exhxFQjhcS5Lk6wQsjXoM/YFQIlxvaQy',0,1,'jOyJ8EwPWDWYafu539yL6VlcrzBcV4kDGomhq0l6RUH6xDmNzDYIKMNaobMH','2026-09-09 20:30:10','2026-09-09 20:30:10'),(2,NULL,'Super Admin 2','admin2','$2y$12$RgqeXU8snxpib7d34YNvcuMf3fsTxwcRyi1n3iD9Fzj2m3XUFuz6O',0,1,NULL,'2026-09-09 20:30:11','2026-09-09 20:30:11'),(3,2,'Operator Sekretariat','sekretariat','$2y$12$K/DCD1TzCV3Dm71ceLXJVuvmn2ea/iNtSkHXa5tO568yfaN9FVGMC',1,1,NULL,'2026-09-09 20:30:12','2026-09-10 15:06:59'),(4,3,'Operator Bidang Rendalev','rendalev','$2y$12$x.5oQlXppIwt3VuMmxAYg.skW6/LMw9dAIH87ptJYk6211Y.a1OFe',1,1,NULL,'2026-09-09 20:30:13','2026-09-10 15:07:00'),(5,4,'Operator Bidang PPM','ppm','$2y$12$Ikb9MKieXFm6i2SEkkeyYOajl2HN7yVj7KIjBbJ1cW8KjEPEPUfUS',1,1,NULL,'2026-09-09 20:30:14','2026-09-10 15:07:01'),(6,5,'Operator Bidang PSDA','psda','$2y$12$NLfJoIRwAuD3MBytH8YOkOccXQUeDrWJViWfPKrsJOS.l4WBpVexG',1,1,NULL,'2026-09-09 20:30:16','2026-09-10 15:07:01'),(7,6,'Operator Bidang Infraswill','infraswill','$2y$12$nBrrggE/M8Y3ILBAdZEgoep1zw3PpCP3haveJ.4lHGWnumFm4LrQW',1,1,NULL,'2026-09-09 20:30:17','2026-09-10 15:07:02'),(8,7,'Operator Bidang Rida','rida','$2y$12$/fUSqNsI4R54IkJ1I2HA7easvVipoUs6HD50lgnYC0OdvehGjEIyO',0,1,'fES7gxUKxgFmSMKoAohABhB1uuqtH11aWRayWfFBZwf5dCzsZyjDZOqDsmb2','2026-09-09 20:30:17','2026-09-23 20:13:34');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'db_moci'
--

--
-- Dumping routines for database 'db_moci'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-09-28  9:08:33
