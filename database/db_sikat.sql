-- =============================================================================
-- Database Dump Lengkap: SiKAT BPS Kabupaten Cirebon (db_sikat.sql)
-- Siap di-import langsung melalui phpMyAdmin pada cPanel (1 File Lengkap)
-- =============================================================================
-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: sikat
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
-- Table structure for table `agenda`
--

DROP TABLE IF EXISTS `agenda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agenda` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `kegiatan_id` bigint unsigned NOT NULL,
  `jenis_kepentingan_id` bigint unsigned NOT NULL,
  `kecamatan_id` bigint unsigned DEFAULT NULL,
  `tujuan_lain` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `no_surat_tugas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `laporan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agenda_user_id_foreign` (`user_id`),
  KEY `agenda_kegiatan_id_foreign` (`kegiatan_id`),
  KEY `agenda_jenis_kepentingan_id_foreign` (`jenis_kepentingan_id`),
  KEY `agenda_kecamatan_id_foreign` (`kecamatan_id`),
  KEY `agenda_created_by_foreign` (`created_by`),
  KEY `agenda_tanggal_mulai_index` (`tanggal_mulai`),
  KEY `agenda_tanggal_selesai_index` (`tanggal_selesai`),
  CONSTRAINT `agenda_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `agenda_jenis_kepentingan_id_foreign` FOREIGN KEY (`jenis_kepentingan_id`) REFERENCES `jenis_kepentingan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `agenda_kecamatan_id_foreign` FOREIGN KEY (`kecamatan_id`) REFERENCES `kecamatan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `agenda_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `agenda_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agenda`
--

LOCK TABLES `agenda` WRITE;
/*!40000 ALTER TABLE `agenda` DISABLE KEYS */;
INSERT INTO `agenda` VALUES (7,50,6,1,34,NULL,'2026-01-01','2026-01-02','X12345678920','Pertemuan 1','Pengarahan Sensus',50,'2026-10-26 03:03:30','2026-10-26 03:03:30'),(8,50,6,1,3,NULL,'2026-10-28','2026-10-28','CX000000000001','jalan-jalan','healing',50,'2026-10-27 19:29:24','2026-10-27 19:29:24');
/*!40000 ALTER TABLE `agenda` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `approval_flow_steps`
--

DROP TABLE IF EXISTS `approval_flow_steps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `approval_flow_steps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `approval_flow_id` bigint unsigned NOT NULL,
  `urutan` smallint unsigned NOT NULL,
  `role_penyetuju` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_tahap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `approval_flow_steps_approval_flow_id_urutan_unique` (`approval_flow_id`,`urutan`),
  CONSTRAINT `approval_flow_steps_approval_flow_id_foreign` FOREIGN KEY (`approval_flow_id`) REFERENCES `approval_flows` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approval_flow_steps`
--

LOCK TABLES `approval_flow_steps` WRITE;
/*!40000 ALTER TABLE `approval_flow_steps` DISABLE KEYS */;
INSERT INTO `approval_flow_steps` VALUES (1,1,1,'verifikator','Verifikasi Kelengkapan Dokumen',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(2,1,2,'pimpinan','Persetujuan Pimpinan',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(3,2,1,'verifikator','Verifikasi Kelengkapan SPPD',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(4,2,2,'pimpinan','Persetujuan Pimpinan',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(5,3,1,'verifikator','Verifikasi Kelengkapan SPJ',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(6,3,2,'admin_keuangan','Pemeriksaan Keuangan',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(7,3,3,'pimpinan','Persetujuan Pimpinan',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(8,4,1,'admin_umum','Verifikasi Administrasi',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(9,4,2,'pimpinan','Persetujuan Pimpinan',1,'2026-10-27 10:43:04','2026-10-27 10:43:04');
/*!40000 ALTER TABLE `approval_flow_steps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `approval_flows`
--

DROP TABLE IF EXISTS `approval_flows`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `approval_flows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `modul` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `approval_flows_modul_is_active_index` (`modul`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approval_flows`
--

LOCK TABLES `approval_flows` WRITE;
/*!40000 ALTER TABLE `approval_flows` DISABLE KEYS */;
INSERT INTO `approval_flows` VALUES (1,'agenda','Persetujuan Agenda Perjalanan Dinas',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(2,'sppd','Persetujuan SPPD',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(3,'spj','Persetujuan SPJ',1,'2026-10-27 10:43:04','2026-10-27 10:43:04'),(4,'surat','Persetujuan Surat',1,'2026-10-27 10:43:04','2026-10-27 10:43:04');
/*!40000 ALTER TABLE `approval_flows` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `approval_histories`
--

DROP TABLE IF EXISTS `approval_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `approval_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `modul` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` bigint unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `acted_by` bigint unsigned DEFAULT NULL,
  `acted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `approval_histories_acted_by_foreign` (`acted_by`),
  KEY `approval_histories_reference_index` (`modul`,`reference_type`,`reference_id`),
  KEY `approval_histories_status_index` (`status`),
  CONSTRAINT `approval_histories_acted_by_foreign` FOREIGN KEY (`acted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approval_histories`
--

LOCK TABLES `approval_histories` WRITE;
/*!40000 ALTER TABLE `approval_histories` DISABLE KEYS */;
INSERT INTO `approval_histories` VALUES (1,'sppd','sppd',1,'diajukan','test',50,'2026-10-27 19:26:48','2026-10-27 19:26:48','2026-10-27 19:26:48'),(2,'sppd','sppd',2,'diajukan','yes',50,'2026-10-27 19:30:29','2026-10-27 19:30:29','2026-10-27 19:30:29'),(3,'sppd','sppd',2,'diperiksa','tdk',49,'2026-10-27 19:37:06','2026-10-27 19:37:06','2026-10-27 19:37:06'),(4,'sppd','sppd',2,'disetujui','ya',49,'2026-10-27 19:37:12','2026-10-27 19:37:12','2026-10-27 19:37:12'),(5,'spj','spj',1,'diajukan','SPJ diajukan oleh pegawai pelaksana.',49,'2026-10-27 19:43:59','2026-10-27 19:43:59','2026-10-27 19:43:59'),(6,'spj','spj',1,'revisi','revisi',49,'2026-10-27 19:44:15','2026-10-27 19:44:15','2026-10-27 19:44:15'),(7,'spj','spj',1,'diajukan','SPJ diajukan oleh pegawai pelaksana.',49,'2026-10-27 19:44:18','2026-10-27 19:44:18','2026-10-27 19:44:18'),(8,'spj','spj',1,'revisi','revii\\si',49,'2026-10-27 19:44:27','2026-10-27 19:44:27','2026-10-27 19:44:27'),(9,'spj','spj',1,'diajukan','SPJ diajukan oleh pegawai pelaksana.',49,'2026-10-27 19:46:38','2026-10-27 19:46:38','2026-10-27 19:46:38'),(10,'spj','spj',1,'diperiksa',NULL,49,'2026-10-27 19:46:39','2026-10-27 19:46:39','2026-10-27 19:46:39'),(11,'spj','spj',1,'disetujui','ya',49,'2026-10-27 19:46:50','2026-10-27 19:46:50','2026-10-27 19:46:50'),(12,'spj','spj',1,'disetujui',NULL,49,'2026-10-27 19:47:02','2026-10-27 19:47:02','2026-10-27 19:47:02'),(13,'spj','spj',1,'selesai','ya',49,'2026-10-27 19:47:09','2026-10-27 19:47:09','2026-10-27 19:47:09'),(14,'spj','spj',1,'disetujui','Dokumen ditandatangani secara digital [SIG-20261028-2Q8VT038].',49,'2026-10-27 19:47:58','2026-10-27 19:47:58','2026-10-27 19:47:58'),(15,'spj','spj',1,'diajukan','SPJ diajukan oleh pegawai pelaksana.',49,'2026-10-27 19:48:45','2026-10-27 19:48:45','2026-10-27 19:48:45');
/*!40000 ALTER TABLE `approval_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `modul` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aksi` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint unsigned DEFAULT NULL,
  `nilai_lama` json DEFAULT NULL,
  `nilai_baru` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_modul_aksi_index` (`modul`,`aksi`),
  KEY `audit_logs_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,NULL,'role_definition','tambah','App\\Models\\RoleDefinition',1,NULL,'{\"id\": 1, \"name\": \"admin\", \"label\": \"Administrator\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Akses penuh sistem dan administrasi role/permission.\"}',NULL,NULL,'2026-10-27 10:43:02'),(2,NULL,'role_definition','tambah','App\\Models\\RoleDefinition',2,NULL,'{\"id\": 2, \"name\": \"admin_umum\", \"label\": \"Administrator Umum\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengelola data pegawai, surat, SPPD, dokumen perjalanan, template, dan laporan umum.\"}',NULL,NULL,'2026-10-27 10:43:02'),(3,NULL,'role_definition','tambah','App\\Models\\RoleDefinition',3,NULL,'{\"id\": 3, \"name\": \"admin_keuangan\", \"label\": \"Administrator Keuangan\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Memeriksa pengeluaran riil, kuitansi, SPJ, dan status pencairan.\"}',NULL,NULL,'2026-10-27 10:43:02'),(4,NULL,'role_definition','tambah','App\\Models\\RoleDefinition',4,NULL,'{\"id\": 4, \"name\": \"pimpinan\", \"label\": \"Pimpinan\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat dashboard serta menyetujui dan menandatangani dokumen.\"}',NULL,NULL,'2026-10-27 10:43:02'),(5,NULL,'role_definition','tambah','App\\Models\\RoleDefinition',5,NULL,'{\"id\": 5, \"name\": \"verifikator\", \"label\": \"Verifikator\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Memeriksa kelengkapan dokumen dan memberikan catatan revisi.\"}',NULL,NULL,'2026-10-27 10:43:02'),(6,NULL,'role_definition','tambah','App\\Models\\RoleDefinition',6,NULL,'{\"id\": 6, \"name\": \"operator_tim\", \"label\": \"Operator Tim\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Membantu input agenda, surat, dan dokumen untuk timnya.\"}',NULL,NULL,'2026-10-27 10:43:02'),(7,NULL,'role_definition','tambah','App\\Models\\RoleDefinition',7,NULL,'{\"id\": 7, \"name\": \"pegawai\", \"label\": \"Pegawai\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengelola agenda dan dokumen pribadi.\"}',NULL,NULL,'2026-10-27 10:43:02'),(8,NULL,'permission','tambah','App\\Models\\Permission',1,NULL,'{\"id\": 1, \"name\": \"master-data.view\", \"label\": \"Melihat master data\", \"modul\": \"Master Data\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat data pegawai, tim, kegiatan, kecamatan, dan jenis kepentingan.\"}',NULL,NULL,'2026-10-27 10:43:02'),(9,NULL,'permission','tambah','App\\Models\\Permission',2,NULL,'{\"id\": 2, \"name\": \"master-data.create\", \"label\": \"Menambah master data\", \"modul\": \"Master Data\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menambah data master.\"}',NULL,NULL,'2026-10-27 10:43:02'),(10,NULL,'permission','tambah','App\\Models\\Permission',3,NULL,'{\"id\": 3, \"name\": \"master-data.update\", \"label\": \"Mengubah master data\", \"modul\": \"Master Data\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengubah data master.\"}',NULL,NULL,'2026-10-27 10:43:02'),(11,NULL,'permission','tambah','App\\Models\\Permission',4,NULL,'{\"id\": 4, \"name\": \"master-data.delete\", \"label\": \"Menghapus master data\", \"modul\": \"Master Data\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menghapus data master yang tidak terpakai.\"}',NULL,NULL,'2026-10-27 10:43:02'),(12,NULL,'permission','tambah','App\\Models\\Permission',5,NULL,'{\"id\": 5, \"name\": \"agenda.view-own\", \"label\": \"Melihat agenda sendiri\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat agenda milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(13,NULL,'permission','tambah','App\\Models\\Permission',6,NULL,'{\"id\": 6, \"name\": \"agenda.view-all\", \"label\": \"Melihat seluruh agenda\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat agenda seluruh pegawai.\"}',NULL,NULL,'2026-10-27 10:43:02'),(14,NULL,'permission','tambah','App\\Models\\Permission',7,NULL,'{\"id\": 7, \"name\": \"agenda.create-own\", \"label\": \"Membuat agenda sendiri\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Membuat agenda untuk diri sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(15,NULL,'permission','tambah','App\\Models\\Permission',8,NULL,'{\"id\": 8, \"name\": \"agenda.create-all\", \"label\": \"Membuat agenda pegawai\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Membuat agenda untuk pegawai lain.\"}',NULL,NULL,'2026-10-27 10:43:02'),(16,NULL,'permission','tambah','App\\Models\\Permission',9,NULL,'{\"id\": 9, \"name\": \"agenda.update-own\", \"label\": \"Mengubah agenda sendiri\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengubah agenda milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(17,NULL,'permission','tambah','App\\Models\\Permission',10,NULL,'{\"id\": 10, \"name\": \"agenda.update-all\", \"label\": \"Mengubah seluruh agenda\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengubah agenda seluruh pegawai.\"}',NULL,NULL,'2026-10-27 10:43:02'),(18,NULL,'permission','tambah','App\\Models\\Permission',11,NULL,'{\"id\": 11, \"name\": \"agenda.delete-own\", \"label\": \"Menghapus agenda sendiri\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menghapus agenda milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(19,NULL,'permission','tambah','App\\Models\\Permission',12,NULL,'{\"id\": 12, \"name\": \"agenda.delete-all\", \"label\": \"Menghapus seluruh agenda\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menghapus agenda seluruh pegawai.\"}',NULL,NULL,'2026-10-27 10:43:02'),(20,NULL,'permission','tambah','App\\Models\\Permission',13,NULL,'{\"id\": 13, \"name\": \"agenda.verify\", \"label\": \"Memverifikasi agenda\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Memeriksa kelengkapan agenda.\"}',NULL,NULL,'2026-10-27 10:43:02'),(21,NULL,'permission','tambah','App\\Models\\Permission',14,NULL,'{\"id\": 14, \"name\": \"agenda.approve\", \"label\": \"Menyetujui agenda\", \"modul\": \"Agenda\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menyetujui agenda yang diajukan.\"}',NULL,NULL,'2026-10-27 10:43:02'),(22,NULL,'permission','tambah','App\\Models\\Permission',15,NULL,'{\"id\": 15, \"name\": \"sppd.create\", \"label\": \"Membuat SPPD\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Membuat dokumen SPPD.\"}',NULL,NULL,'2026-10-27 10:43:02'),(23,NULL,'permission','tambah','App\\Models\\Permission',16,NULL,'{\"id\": 16, \"name\": \"sppd.view-own\", \"label\": \"Melihat SPPD sendiri\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat SPPD milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(24,NULL,'permission','tambah','App\\Models\\Permission',17,NULL,'{\"id\": 17, \"name\": \"sppd.view-all\", \"label\": \"Melihat seluruh SPPD\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat SPPD seluruh pegawai.\"}',NULL,NULL,'2026-10-27 10:43:02'),(25,NULL,'permission','tambah','App\\Models\\Permission',18,NULL,'{\"id\": 18, \"name\": \"sppd.update-own\", \"label\": \"Mengubah SPPD sendiri\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengubah SPPD milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(26,NULL,'permission','tambah','App\\Models\\Permission',19,NULL,'{\"id\": 19, \"name\": \"sppd.update-all\", \"label\": \"Mengubah seluruh SPPD\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengubah SPPD seluruh pegawai.\"}',NULL,NULL,'2026-10-27 10:43:02'),(27,NULL,'permission','tambah','App\\Models\\Permission',20,NULL,'{\"id\": 20, \"name\": \"sppd.submit\", \"label\": \"Mengajukan SPPD\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengajukan SPPD untuk diperiksa.\"}',NULL,NULL,'2026-10-27 10:43:02'),(28,NULL,'permission','tambah','App\\Models\\Permission',21,NULL,'{\"id\": 21, \"name\": \"sppd.verify\", \"label\": \"Memverifikasi SPPD\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Memeriksa kelengkapan SPPD.\"}',NULL,NULL,'2026-10-27 10:43:02'),(29,NULL,'permission','tambah','App\\Models\\Permission',22,NULL,'{\"id\": 22, \"name\": \"sppd.approve\", \"label\": \"Menyetujui SPPD\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menyetujui SPPD.\"}',NULL,NULL,'2026-10-27 10:43:02'),(30,NULL,'permission','tambah','App\\Models\\Permission',23,NULL,'{\"id\": 23, \"name\": \"sppd.reject\", \"label\": \"Menolak SPPD\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menolak SPPD.\"}',NULL,NULL,'2026-10-27 10:43:02'),(31,NULL,'permission','tambah','App\\Models\\Permission',24,NULL,'{\"id\": 24, \"name\": \"sppd.sign\", \"label\": \"Menandatangani SPPD\", \"modul\": \"SPPD\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menandatangani SPPD secara digital.\"}',NULL,NULL,'2026-10-27 10:43:02'),(32,NULL,'permission','tambah','App\\Models\\Permission',25,NULL,'{\"id\": 25, \"name\": \"spj.create\", \"label\": \"Membuat SPJ\", \"modul\": \"SPJ\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Membuat dokumen SPJ.\"}',NULL,NULL,'2026-10-27 10:43:02'),(33,NULL,'permission','tambah','App\\Models\\Permission',26,NULL,'{\"id\": 26, \"name\": \"spj.view-own\", \"label\": \"Melihat SPJ sendiri\", \"modul\": \"SPJ\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat SPJ milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(34,NULL,'permission','tambah','App\\Models\\Permission',27,NULL,'{\"id\": 27, \"name\": \"spj.view-all\", \"label\": \"Melihat seluruh SPJ\", \"modul\": \"SPJ\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat SPJ seluruh pegawai.\"}',NULL,NULL,'2026-10-27 10:43:02'),(35,NULL,'permission','tambah','App\\Models\\Permission',28,NULL,'{\"id\": 28, \"name\": \"spj.submit\", \"label\": \"Mengajukan SPJ\", \"modul\": \"SPJ\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengajukan SPJ untuk diperiksa.\"}',NULL,NULL,'2026-10-27 10:43:02'),(36,NULL,'permission','tambah','App\\Models\\Permission',29,NULL,'{\"id\": 29, \"name\": \"spj.verify\", \"label\": \"Memverifikasi SPJ\", \"modul\": \"SPJ\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Memeriksa kelengkapan SPJ.\"}',NULL,NULL,'2026-10-27 10:43:02'),(37,NULL,'permission','tambah','App\\Models\\Permission',30,NULL,'{\"id\": 30, \"name\": \"spj.approve\", \"label\": \"Menyetujui SPJ\", \"modul\": \"SPJ\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menyetujui SPJ.\"}',NULL,NULL,'2026-10-27 10:43:02'),(38,NULL,'permission','tambah','App\\Models\\Permission',31,NULL,'{\"id\": 31, \"name\": \"spj.mark-paid\", \"label\": \"Menandai SPJ cair\", \"modul\": \"SPJ\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menandai SPJ sudah dicairkan.\"}',NULL,NULL,'2026-10-27 10:43:02'),(39,NULL,'permission','tambah','App\\Models\\Permission',32,NULL,'{\"id\": 32, \"name\": \"spj.return-for-revision\", \"label\": \"Mengembalikan SPJ untuk revisi\", \"modul\": \"SPJ\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengembalikan SPJ kepada pegawai untuk diperbaiki.\"}',NULL,NULL,'2026-10-27 10:43:02'),(40,NULL,'permission','tambah','App\\Models\\Permission',33,NULL,'{\"id\": 33, \"name\": \"surat.create\", \"label\": \"Membuat surat\", \"modul\": \"Surat\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Membuat surat keluar.\"}',NULL,NULL,'2026-10-27 10:43:02'),(41,NULL,'permission','tambah','App\\Models\\Permission',34,NULL,'{\"id\": 34, \"name\": \"surat.view-own\", \"label\": \"Melihat surat sendiri\", \"modul\": \"Surat\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat surat milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(42,NULL,'permission','tambah','App\\Models\\Permission',35,NULL,'{\"id\": 35, \"name\": \"surat.view-all\", \"label\": \"Melihat seluruh surat\", \"modul\": \"Surat\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Melihat seluruh surat.\"}',NULL,NULL,'2026-10-27 10:43:02'),(43,NULL,'permission','tambah','App\\Models\\Permission',36,NULL,'{\"id\": 36, \"name\": \"surat.update\", \"label\": \"Mengubah surat\", \"modul\": \"Surat\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengubah data surat.\"}',NULL,NULL,'2026-10-27 10:43:02'),(44,NULL,'permission','tambah','App\\Models\\Permission',37,NULL,'{\"id\": 37, \"name\": \"surat.disposisi\", \"label\": \"Mendisposisikan surat\", \"modul\": \"Surat\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Membuat disposisi surat.\"}',NULL,NULL,'2026-10-27 10:43:02'),(45,NULL,'permission','tambah','App\\Models\\Permission',38,NULL,'{\"id\": 38, \"name\": \"surat.approve\", \"label\": \"Menyetujui surat\", \"modul\": \"Surat\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menyetujui surat.\"}',NULL,NULL,'2026-10-27 10:43:02'),(46,NULL,'permission','tambah','App\\Models\\Permission',39,NULL,'{\"id\": 39, \"name\": \"surat.sign\", \"label\": \"Menandatangani surat\", \"modul\": \"Surat\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Menandatangani surat secara digital.\"}',NULL,NULL,'2026-10-27 10:43:02'),(47,NULL,'permission','tambah','App\\Models\\Permission',40,NULL,'{\"id\": 40, \"name\": \"pengeluaran.create\", \"label\": \"Membuat pengeluaran\", \"modul\": \"Keuangan\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mencatat pengeluaran riil.\"}',NULL,NULL,'2026-10-27 10:43:02'),(48,NULL,'permission','tambah','App\\Models\\Permission',41,NULL,'{\"id\": 41, \"name\": \"pengeluaran.update-own\", \"label\": \"Mengubah pengeluaran sendiri\", \"modul\": \"Keuangan\", \"created_at\": \"2026-10-27 17:43:02\", \"updated_at\": \"2026-10-27 17:43:02\", \"description\": \"Mengubah pengeluaran milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:02'),(49,NULL,'permission','tambah','App\\Models\\Permission',42,NULL,'{\"id\": 42, \"name\": \"pengeluaran.verify\", \"label\": \"Memverifikasi pengeluaran\", \"modul\": \"Keuangan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Memeriksa pengeluaran.\"}',NULL,NULL,'2026-10-27 10:43:03'),(50,NULL,'permission','tambah','App\\Models\\Permission',43,NULL,'{\"id\": 43, \"name\": \"pengeluaran.approve\", \"label\": \"Menyetujui pengeluaran\", \"modul\": \"Keuangan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Menyetujui pengeluaran.\"}',NULL,NULL,'2026-10-27 10:43:03'),(51,NULL,'permission','tambah','App\\Models\\Permission',44,NULL,'{\"id\": 44, \"name\": \"pengeluaran.view-all\", \"label\": \"Melihat seluruh pengeluaran\", \"modul\": \"Keuangan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Melihat pengeluaran seluruh pegawai.\"}',NULL,NULL,'2026-10-27 10:43:03'),(52,NULL,'permission','tambah','App\\Models\\Permission',45,NULL,'{\"id\": 45, \"name\": \"laporan.download-own\", \"label\": \"Mengunduh laporan sendiri\", \"modul\": \"Laporan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Mengunduh laporan milik sendiri.\"}',NULL,NULL,'2026-10-27 10:43:03'),(53,NULL,'permission','tambah','App\\Models\\Permission',46,NULL,'{\"id\": 46, \"name\": \"laporan.download-all\", \"label\": \"Mengunduh seluruh laporan\", \"modul\": \"Laporan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Mengunduh laporan seluruh pegawai.\"}',NULL,NULL,'2026-10-27 10:43:03'),(54,NULL,'permission','tambah','App\\Models\\Permission',47,NULL,'{\"id\": 47, \"name\": \"rekap.view\", \"label\": \"Melihat rekap\", \"modul\": \"Laporan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Melihat halaman rekap.\"}',NULL,NULL,'2026-10-27 10:43:03'),(55,NULL,'permission','tambah','App\\Models\\Permission',48,NULL,'{\"id\": 48, \"name\": \"rekap.export\", \"label\": \"Mengekspor rekap\", \"modul\": \"Laporan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Mengekspor rekap.\"}',NULL,NULL,'2026-10-27 10:43:03'),(56,NULL,'permission','tambah','App\\Models\\Permission',49,NULL,'{\"id\": 49, \"name\": \"approval.view\", \"label\": \"Melihat persetujuan\", \"modul\": \"Persetujuan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Melihat riwayat dan antrean persetujuan.\"}',NULL,NULL,'2026-10-27 10:43:03'),(57,NULL,'permission','tambah','App\\Models\\Permission',50,NULL,'{\"id\": 50, \"name\": \"approval.configure\", \"label\": \"Mengatur alur persetujuan\", \"modul\": \"Persetujuan\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Mengubah alur persetujuan.\"}',NULL,NULL,'2026-10-27 10:43:03'),(58,NULL,'permission','tambah','App\\Models\\Permission',51,NULL,'{\"id\": 51, \"name\": \"audit.view\", \"label\": \"Melihat audit log\", \"modul\": \"Audit\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Melihat riwayat perubahan data.\"}',NULL,NULL,'2026-10-27 10:43:03'),(59,NULL,'permission','tambah','App\\Models\\Permission',52,NULL,'{\"id\": 52, \"name\": \"role.manage\", \"label\": \"Mengelola role\", \"modul\": \"Akses\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Mengatur role dan permission.\"}',NULL,NULL,'2026-10-27 10:43:03'),(60,NULL,'permission','tambah','App\\Models\\Permission',53,NULL,'{\"id\": 53, \"name\": \"permission.manage\", \"label\": \"Mengelola permission\", \"modul\": \"Akses\", \"created_at\": \"2026-10-27 17:43:03\", \"updated_at\": \"2026-10-27 17:43:03\", \"description\": \"Melihat daftar permission.\"}',NULL,NULL,'2026-10-27 10:43:03'),(61,NULL,'approval_flow','tambah','App\\Models\\ApprovalFlow',1,NULL,'{\"id\": 1, \"nama\": \"Persetujuan Agenda Perjalanan Dinas\", \"modul\": \"agenda\", \"is_active\": true, \"created_at\": \"2026-10-27 17:43:04\", \"updated_at\": \"2026-10-27 17:43:04\"}',NULL,NULL,'2026-10-27 10:43:04'),(62,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',1,NULL,'{\"id\": 1, \"urutan\": 1, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Verifikasi Kelengkapan Dokumen\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"verifikator\", \"approval_flow_id\": 1}',NULL,NULL,'2026-10-27 10:43:04'),(63,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',2,NULL,'{\"id\": 2, \"urutan\": 2, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Persetujuan Pimpinan\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"pimpinan\", \"approval_flow_id\": 1}',NULL,NULL,'2026-10-27 10:43:04'),(64,NULL,'approval_flow','tambah','App\\Models\\ApprovalFlow',2,NULL,'{\"id\": 2, \"nama\": \"Persetujuan SPPD\", \"modul\": \"sppd\", \"is_active\": true, \"created_at\": \"2026-10-27 17:43:04\", \"updated_at\": \"2026-10-27 17:43:04\"}',NULL,NULL,'2026-10-27 10:43:04'),(65,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',3,NULL,'{\"id\": 3, \"urutan\": 1, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Verifikasi Kelengkapan SPPD\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"verifikator\", \"approval_flow_id\": 2}',NULL,NULL,'2026-10-27 10:43:04'),(66,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',4,NULL,'{\"id\": 4, \"urutan\": 2, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Persetujuan Pimpinan\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"pimpinan\", \"approval_flow_id\": 2}',NULL,NULL,'2026-10-27 10:43:04'),(67,NULL,'approval_flow','tambah','App\\Models\\ApprovalFlow',3,NULL,'{\"id\": 3, \"nama\": \"Persetujuan SPJ\", \"modul\": \"spj\", \"is_active\": true, \"created_at\": \"2026-10-27 17:43:04\", \"updated_at\": \"2026-10-27 17:43:04\"}',NULL,NULL,'2026-10-27 10:43:04'),(68,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',5,NULL,'{\"id\": 5, \"urutan\": 1, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Verifikasi Kelengkapan SPJ\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"verifikator\", \"approval_flow_id\": 3}',NULL,NULL,'2026-10-27 10:43:04'),(69,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',6,NULL,'{\"id\": 6, \"urutan\": 2, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Pemeriksaan Keuangan\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"admin_keuangan\", \"approval_flow_id\": 3}',NULL,NULL,'2026-10-27 10:43:04'),(70,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',7,NULL,'{\"id\": 7, \"urutan\": 3, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Persetujuan Pimpinan\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"pimpinan\", \"approval_flow_id\": 3}',NULL,NULL,'2026-10-27 10:43:04'),(71,NULL,'approval_flow','tambah','App\\Models\\ApprovalFlow',4,NULL,'{\"id\": 4, \"nama\": \"Persetujuan Surat\", \"modul\": \"surat\", \"is_active\": true, \"created_at\": \"2026-10-27 17:43:04\", \"updated_at\": \"2026-10-27 17:43:04\"}',NULL,NULL,'2026-10-27 10:43:04'),(72,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',8,NULL,'{\"id\": 8, \"urutan\": 1, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Verifikasi Administrasi\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"admin_umum\", \"approval_flow_id\": 4}',NULL,NULL,'2026-10-27 10:43:04'),(73,NULL,'approval_flow_step','tambah','App\\Models\\ApprovalFlowStep',9,NULL,'{\"id\": 9, \"urutan\": 2, \"created_at\": \"2026-10-27 17:43:04\", \"nama_tahap\": \"Persetujuan Pimpinan\", \"updated_at\": \"2026-10-27 17:43:04\", \"is_required\": true, \"role_penyetuju\": \"pimpinan\", \"approval_flow_id\": 4}',NULL,NULL,'2026-10-27 10:43:04'),(74,NULL,'permission','tambah','App\\Models\\Permission',54,NULL,'{\"id\": 54, \"name\": \"pengeluaran.view-own\", \"label\": \"Melihat pengeluaran sendiri\", \"modul\": \"Keuangan\", \"created_at\": \"2026-10-27 18:35:37\", \"updated_at\": \"2026-10-27 18:35:37\", \"description\": \"Melihat pengeluaran milik sendiri.\"}',NULL,NULL,'2026-10-27 11:35:37'),(75,50,'user','ubah','App\\Models\\User',50,'[]','[]','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:22:27'),(76,50,'sppd','tambah','sppd',1,NULL,'{\"id\": 1, \"status\": \"draft\", \"user_id\": \"50\", \"agenda_id\": \"7\", \"kota_asal\": \"Sumber, Cirebon\", \"created_at\": \"2026-10-28 02:24:52\", \"created_by\": 50, \"nomor_sppd\": null, \"updated_at\": \"2026-10-28 02:24:52\", \"alat_angkut\": \"Kendaraan Dinas / Angkutan Umum\", \"kota_tujuan\": \"ARJAWINANGUN, Kabupaten Cirebon\", \"tingkat_biaya\": \"Tingkat Standar\", \"tanggal_kembali\": \"2026-01-02 00:00:00\", \"maksud_perjalanan\": \"Kehumasan — Pertemuan 1\", \"nomor_surat_tugas\": \"X12345678920\", \"tanggal_berangkat\": \"2026-01-01 00:00:00\", \"pejabat_pemberi_tugas_id\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:24:52'),(77,50,'sppd_biaya','tambah','App\\Models\\SppdBiaya',1,NULL,'{\"id\": 1, \"tarif\": 0, \"jumlah\": 0, \"satuan\": \"PP\", \"volume\": 1, \"sppd_id\": 1, \"created_at\": \"2026-10-28 02:24:53\", \"keterangan\": \"10000000\", \"updated_at\": \"2026-10-28 02:24:53\", \"jenis_biaya\": \"Transport\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:24:53'),(78,50,'sppd_biaya','tambah','App\\Models\\SppdBiaya',2,NULL,'{\"id\": 2, \"tarif\": 0, \"jumlah\": 0, \"satuan\": \"OH\", \"volume\": 1, \"sppd_id\": 1, \"created_at\": \"2026-10-28 02:24:53\", \"keterangan\": \"100005\", \"updated_at\": \"2026-10-28 02:24:53\", \"jenis_biaya\": \"Uang Harian\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:24:53'),(79,50,'sppd_biaya','tambah','App\\Models\\SppdBiaya',3,NULL,'{\"id\": 3, \"tarif\": 1, \"jumlah\": 1, \"satuan\": \"PP\", \"volume\": 1, \"sppd_id\": 1, \"created_at\": \"2026-10-28 02:25:47\", \"keterangan\": \"10000000\", \"updated_at\": \"2026-10-28 02:25:47\", \"jenis_biaya\": \"Transport\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:25:47'),(80,50,'sppd_biaya','tambah','App\\Models\\SppdBiaya',4,NULL,'{\"id\": 4, \"tarif\": 1, \"jumlah\": 1, \"satuan\": \"OH\", \"volume\": 1, \"sppd_id\": 1, \"created_at\": \"2026-10-28 02:25:47\", \"keterangan\": \"100005\", \"updated_at\": \"2026-10-28 02:25:47\", \"jenis_biaya\": \"Uang Harian\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:25:47'),(81,50,'sppd_biaya','tambah','App\\Models\\SppdBiaya',5,NULL,'{\"id\": 5, \"tarif\": 10000000, \"jumlah\": 10000000, \"satuan\": \"PP\", \"volume\": 1, \"sppd_id\": 1, \"created_at\": \"2026-10-28 02:26:23\", \"keterangan\": null, \"updated_at\": \"2026-10-28 02:26:23\", \"jenis_biaya\": \"Transport\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:26:23'),(82,50,'sppd_biaya','tambah','App\\Models\\SppdBiaya',6,NULL,'{\"id\": 6, \"tarif\": 10000000, \"jumlah\": 10000000, \"satuan\": \"OH\", \"volume\": 1, \"sppd_id\": 1, \"created_at\": \"2026-10-28 02:26:23\", \"keterangan\": null, \"updated_at\": \"2026-10-28 02:26:23\", \"jenis_biaya\": \"Uang Harian\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:26:23'),(83,50,'sppd','ubah','sppd',1,'{\"status\": \"draft\", \"submitted_at\": null}','{\"status\": \"diajukan\", \"submitted_at\": \"2026-10-28 02:26:48\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:26:48'),(84,50,'approval','submit','sppd',1,NULL,'{\"modul\": \"sppd\", \"status\": \"diajukan\", \"catatan\": \"test\", \"approval_history_id\": 1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:26:48'),(85,50,'spj','tambah','spj',1,NULL,'{\"id\": 1, \"status\": \"draft\", \"sppd_id\": null, \"agenda_id\": \"7\", \"jenis_spj\": \"SPG / Honorarium\", \"nomor_spj\": null, \"created_at\": \"2026-10-28 02:27:13\", \"created_by\": 50, \"updated_at\": \"2026-10-28 02:27:13\", \"total_diajukan\": \"9999999\", \"current_handler_id\": 50}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:27:13'),(86,50,'spj_dokumen','tambah','App\\Models\\SpjDokumen',1,NULL,'{\"id\": 1, \"spj_id\": 1, \"created_at\": \"2026-10-28 02:27:13\", \"updated_at\": \"2026-10-28 02:27:13\", \"is_required\": true, \"jenis_dokumen\": \"Surat Keputusan / Surat Tugas\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:27:13'),(87,50,'spj_dokumen','tambah','App\\Models\\SpjDokumen',2,NULL,'{\"id\": 2, \"spj_id\": 1, \"created_at\": \"2026-10-28 02:27:13\", \"updated_at\": \"2026-10-28 02:27:13\", \"is_required\": true, \"jenis_dokumen\": \"Daftar Penerima Honorarium & Tanda Tangan\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:27:13'),(88,50,'spj_dokumen','tambah','App\\Models\\SpjDokumen',3,NULL,'{\"id\": 3, \"spj_id\": 1, \"created_at\": \"2026-10-28 02:27:13\", \"updated_at\": \"2026-10-28 02:27:13\", \"is_required\": true, \"jenis_dokumen\": \"Bukti Potong Pajak (PPh 21)\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:27:13'),(89,50,'spj_dokumen','tambah','App\\Models\\SpjDokumen',4,NULL,'{\"id\": 4, \"spj_id\": 1, \"created_at\": \"2026-10-28 02:27:13\", \"updated_at\": \"2026-10-28 02:27:13\", \"is_required\": false, \"jenis_dokumen\": \"Laporan Hasil Pekerjaan / Berita Acara Serah Terima\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:27:13'),(90,50,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',1,NULL,'{\"id\": 1, \"spj_id\": 1, \"status\": \"draft\", \"catatan\": \"SPJ dibuat dalam status draft.\", \"created_at\": \"2026-10-28 02:27:13\", \"updated_at\": \"2026-10-28 02:27:13\", \"processed_at\": \"2026-10-28 02:27:13\", \"diproses_oleh\": 50}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:27:13'),(91,50,'spj','tambah','spj',1,NULL,'{\"id\": 1, \"status\": \"draft\", \"sppd_id\": null, \"agenda_id\": \"7\", \"jenis_spj\": \"SPG / Honorarium\", \"nomor_spj\": null, \"created_at\": \"2026-10-27T19:27:13.000000Z\", \"created_by\": 50, \"updated_at\": \"2026-10-27T19:27:13.000000Z\", \"total_diajukan\": \"9999999.00\", \"current_handler_id\": 50}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:27:13'),(92,50,'agenda','tambah','App\\Models\\Agenda',8,NULL,'{\"id\": 8, \"laporan\": \"healing\", \"user_id\": 50, \"created_at\": \"2026-10-28 02:29:24\", \"created_by\": 50, \"keterangan\": \"jalan-jalan\", \"updated_at\": \"2026-10-28 02:29:24\", \"kegiatan_id\": \"6\", \"tujuan_lain\": null, \"kecamatan_id\": \"3\", \"tanggal_mulai\": \"2026-10-28 00:00:00\", \"no_surat_tugas\": \"CX000000000001\", \"tanggal_selesai\": \"2026-10-28 00:00:00\", \"jenis_kepentingan_id\": \"1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:29:24'),(93,50,'dokumentasi','tambah','App\\Models\\Dokumentasi',4,NULL,'{\"id\": 4, \"path\": \"dokumentasi/8/2f88b840-ee46-46b7-a9d5-2af6f5232f1c.png\", \"ukuran\": 66627, \"agenda_id\": 8, \"nama_file\": \"Jiraiya.png\", \"tipe_file\": \"image/png\", \"created_at\": \"2026-10-28 02:29:40\", \"updated_at\": \"2026-10-28 02:29:40\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:29:40'),(94,50,'sppd','tambah','sppd',2,NULL,'{\"id\": 2, \"status\": \"draft\", \"user_id\": \"50\", \"agenda_id\": \"8\", \"kota_asal\": \"Sumber, Cirebon\", \"created_at\": \"2026-10-28 02:30:21\", \"created_by\": 50, \"nomor_sppd\": null, \"updated_at\": \"2026-10-28 02:30:21\", \"alat_angkut\": \"Kendaraan Dinas / Angkutan Umum\", \"kota_tujuan\": \"CILEDUG, Kabupaten Cirebon\", \"tingkat_biaya\": \"Tingkat Standar\", \"tanggal_kembali\": \"2026-10-28 00:00:00\", \"maksud_perjalanan\": \"Kehumasan — jalan-jalan\", \"nomor_surat_tugas\": \"CX000000000001\", \"tanggal_berangkat\": \"2026-10-28 00:00:00\", \"pejabat_pemberi_tugas_id\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:30:21'),(95,50,'sppd_biaya','tambah','App\\Models\\SppdBiaya',7,NULL,'{\"id\": 7, \"tarif\": 1000000, \"jumlah\": 1000000, \"satuan\": \"PP\", \"volume\": 1, \"sppd_id\": 2, \"created_at\": \"2026-10-28 02:30:21\", \"keterangan\": null, \"updated_at\": \"2026-10-28 02:30:21\", \"jenis_biaya\": \"Transport\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:30:21'),(96,50,'sppd_biaya','tambah','App\\Models\\SppdBiaya',8,NULL,'{\"id\": 8, \"tarif\": 500000, \"jumlah\": 500000, \"satuan\": \"OH\", \"volume\": 1, \"sppd_id\": 2, \"created_at\": \"2026-10-28 02:30:21\", \"keterangan\": null, \"updated_at\": \"2026-10-28 02:30:21\", \"jenis_biaya\": \"Uang Harian\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:30:21'),(97,50,'sppd','ubah','sppd',2,'{\"status\": \"draft\", \"submitted_at\": null}','{\"status\": \"diajukan\", \"submitted_at\": \"2026-10-28 02:30:29\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:30:29'),(98,50,'approval','submit','sppd',2,NULL,'{\"modul\": \"sppd\", \"status\": \"diajukan\", \"catatan\": \"yes\", \"approval_history_id\": 2}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:30:29'),(99,50,'user','ubah','App\\Models\\User',50,'[]','[]','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:36:10'),(100,49,'sppd','ubah','sppd',2,'{\"status\": \"diajukan\"}','{\"status\": \"diperiksa\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:37:06'),(101,49,'approval','verifikasi','sppd',2,NULL,'{\"modul\": \"sppd\", \"status\": \"diperiksa\", \"catatan\": \"tdk\", \"approval_history_id\": 3}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:37:06'),(102,49,'sppd','ubah','sppd',2,'{\"status\": \"diperiksa\", \"approved_at\": null}','{\"status\": \"disetujui\", \"approved_at\": \"2026-10-28 02:37:12\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:37:12'),(103,49,'approval','setujui','sppd',2,NULL,'{\"modul\": \"sppd\", \"status\": \"disetujui\", \"catatan\": \"ya\", \"approval_history_id\": 4}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:37:12'),(104,49,'spj','ubah','spj',1,'{\"status\": \"draft\", \"tanggal_pengajuan\": null, \"current_handler_id\": 50}','{\"status\": \"diajukan\", \"tanggal_pengajuan\": \"2026-10-28 00:00:00\", \"current_handler_id\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:43:59'),(105,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',2,NULL,'{\"id\": 2, \"spj_id\": 1, \"status\": \"diajukan\", \"catatan\": \"SPJ diajukan oleh pegawai pelaksana.\", \"created_at\": \"2026-10-28 02:43:59\", \"updated_at\": \"2026-10-28 02:43:59\", \"processed_at\": \"2026-10-28 02:43:59\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:43:59'),(106,49,'spj','submit','spj',1,'{\"status\": \"draft\"}','{\"status\": \"diajukan\", \"catatan\": \"SPJ diajukan oleh pegawai pelaksana.\", \"total_disetujui\": null, \"tanggal_pencairan\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:43:59'),(107,49,'spj','ubah','spj',1,'{\"status\": \"diajukan\"}','{\"status\": \"perlu_revisi\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:15'),(108,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',3,NULL,'{\"id\": 3, \"spj_id\": 1, \"status\": \"perlu_revisi\", \"catatan\": \"revisi\", \"created_at\": \"2026-10-28 02:44:15\", \"updated_at\": \"2026-10-28 02:44:15\", \"processed_at\": \"2026-10-28 02:44:15\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:15'),(109,49,'spj','revisi','spj',1,'{\"status\": \"diajukan\"}','{\"status\": \"perlu_revisi\", \"catatan\": \"revisi\", \"total_disetujui\": null, \"tanggal_pencairan\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:15'),(110,49,'spj','ubah','spj',1,'{\"status\": \"perlu_revisi\"}','{\"status\": \"diajukan\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:18'),(111,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',4,NULL,'{\"id\": 4, \"spj_id\": 1, \"status\": \"diajukan\", \"catatan\": \"SPJ diajukan oleh pegawai pelaksana.\", \"created_at\": \"2026-10-28 02:44:18\", \"updated_at\": \"2026-10-28 02:44:18\", \"processed_at\": \"2026-10-28 02:44:18\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:18'),(112,49,'spj','submit','spj',1,'{\"status\": \"perlu_revisi\"}','{\"status\": \"diajukan\", \"catatan\": \"SPJ diajukan oleh pegawai pelaksana.\", \"total_disetujui\": null, \"tanggal_pencairan\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:18'),(113,49,'spj','ubah','spj',1,'{\"status\": \"diajukan\"}','{\"status\": \"perlu_revisi\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:27'),(114,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',5,NULL,'{\"id\": 5, \"spj_id\": 1, \"status\": \"perlu_revisi\", \"catatan\": \"revii\\\\si\", \"created_at\": \"2026-10-28 02:44:27\", \"updated_at\": \"2026-10-28 02:44:27\", \"processed_at\": \"2026-10-28 02:44:27\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:27'),(115,49,'spj','revisi','spj',1,'{\"status\": \"diajukan\"}','{\"status\": \"perlu_revisi\", \"catatan\": \"revii\\\\si\", \"total_disetujui\": null, \"tanggal_pencairan\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:27'),(116,50,'spj','ubah','spj',1,'{\"nomor_spj\": null, \"total_diajukan\": \"9999999.00\"}','{\"nomor_spj\": \"1121212212121212\", \"total_diajukan\": \"100000\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:57'),(117,50,'spj','ubah','spj',1,'{\"id\": 1, \"status\": \"perlu_revisi\", \"sppd_id\": null, \"agenda_id\": 7, \"jenis_spj\": \"SPG / Honorarium\", \"nomor_spj\": null, \"created_at\": \"2026-10-27T19:27:13.000000Z\", \"created_by\": 50, \"updated_at\": \"2026-10-27T19:44:27.000000Z\", \"total_diajukan\": \"9999999.00\", \"total_disetujui\": null, \"tanggal_pencairan\": null, \"tanggal_pengajuan\": \"2026-10-27T17:00:00.000000Z\", \"current_handler_id\": 49}','{\"id\": 1, \"status\": \"perlu_revisi\", \"sppd_id\": null, \"agenda_id\": 7, \"jenis_spj\": \"SPG / Honorarium\", \"nomor_spj\": \"1121212212121212\", \"created_at\": \"2026-10-27T19:27:13.000000Z\", \"created_by\": 50, \"updated_at\": \"2026-10-27T19:44:57.000000Z\", \"total_diajukan\": \"100000.00\", \"total_disetujui\": null, \"tanggal_pencairan\": null, \"tanggal_pengajuan\": \"2026-10-27T17:00:00.000000Z\", \"current_handler_id\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:44:57'),(118,50,'spj_dokumen','ubah','App\\Models\\SpjDokumen',4,'{\"path\": null, \"ukuran\": null, \"nama_file\": null, \"tipe_file\": null}','{\"path\": \"spj/1/f300a3db-478f-4845-b427-123db040e73f.png\", \"ukuran\": 66627, \"nama_file\": \"Jiraiya.png\", \"tipe_file\": \"image/png\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:45:07'),(119,50,'spj','upload_dokumen','spj',1,NULL,'{\"file\": \"Jiraiya.png\", \"jenis_dokumen\": \"Laporan Hasil Pekerjaan / Berita Acara Serah Terima\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:45:07'),(120,50,'spj_dokumen','ubah','App\\Models\\SpjDokumen',1,'{\"path\": null, \"ukuran\": null, \"nama_file\": null, \"tipe_file\": null}','{\"path\": \"spj/1/147f85bd-290d-4599-85d8-d30439981e18.png\", \"ukuran\": 66627, \"nama_file\": \"Jiraiya.png\", \"tipe_file\": \"image/png\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:45:18'),(121,50,'spj','upload_dokumen','spj',1,NULL,'{\"file\": \"Jiraiya.png\", \"jenis_dokumen\": \"Surat Keputusan / Surat Tugas\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:45:18'),(122,50,'spj_dokumen','ubah','App\\Models\\SpjDokumen',2,'{\"path\": null, \"ukuran\": null, \"nama_file\": null, \"tipe_file\": null}','{\"path\": \"spj/1/b3239ed7-ff70-48fc-9a61-2ccb8b67afeb.png\", \"ukuran\": 66627, \"nama_file\": \"Jiraiya.png\", \"tipe_file\": \"image/png\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:45:27'),(123,50,'spj','upload_dokumen','spj',1,NULL,'{\"file\": \"Jiraiya.png\", \"jenis_dokumen\": \"Daftar Penerima Honorarium & Tanda Tangan\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:45:27'),(124,50,'spj_dokumen','ubah','App\\Models\\SpjDokumen',3,'{\"path\": null, \"ukuran\": null, \"nama_file\": null, \"tipe_file\": null}','{\"path\": \"spj/1/9dd336d9-e0a6-4d28-941c-48eec3da3919.png\", \"ukuran\": 66627, \"nama_file\": \"Jiraiya.png\", \"tipe_file\": \"image/png\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:45:37'),(125,50,'spj','upload_dokumen','spj',1,NULL,'{\"file\": \"Jiraiya.png\", \"jenis_dokumen\": \"Bukti Potong Pajak (PPh 21)\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:45:37'),(126,49,'spj','ubah','spj',1,'{\"status\": \"perlu_revisi\"}','{\"status\": \"diajukan\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:38'),(127,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',6,NULL,'{\"id\": 6, \"spj_id\": 1, \"status\": \"diajukan\", \"catatan\": \"SPJ diajukan oleh pegawai pelaksana.\", \"created_at\": \"2026-10-28 02:46:38\", \"updated_at\": \"2026-10-28 02:46:38\", \"processed_at\": \"2026-10-28 02:46:38\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:38'),(128,49,'spj','submit','spj',1,'{\"status\": \"perlu_revisi\"}','{\"status\": \"diajukan\", \"catatan\": \"SPJ diajukan oleh pegawai pelaksana.\", \"total_disetujui\": null, \"tanggal_pencairan\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:38'),(129,49,'spj','ubah','spj',1,'{\"status\": \"diajukan\"}','{\"status\": \"diverifikasi\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:39'),(130,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',7,NULL,'{\"id\": 7, \"spj_id\": 1, \"status\": \"diverifikasi\", \"catatan\": null, \"created_at\": \"2026-10-28 02:46:39\", \"updated_at\": \"2026-10-28 02:46:39\", \"processed_at\": \"2026-10-28 02:46:39\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:39'),(131,49,'spj','verifikasi','spj',1,'{\"status\": \"diajukan\"}','{\"status\": \"diverifikasi\", \"catatan\": null, \"total_disetujui\": null, \"tanggal_pencairan\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:39'),(132,49,'spj','ubah','spj',1,'{\"status\": \"diverifikasi\", \"total_disetujui\": null}','{\"status\": \"disetujui\", \"total_disetujui\": 100000}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:50'),(133,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',8,NULL,'{\"id\": 8, \"spj_id\": 1, \"status\": \"disetujui\", \"catatan\": \"ya\", \"created_at\": \"2026-10-28 02:46:50\", \"updated_at\": \"2026-10-28 02:46:50\", \"processed_at\": \"2026-10-28 02:46:50\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:50'),(134,49,'spj','setujui','spj',1,'{\"status\": \"diverifikasi\"}','{\"status\": \"disetujui\", \"catatan\": \"ya\", \"total_disetujui\": \"100000.00\", \"tanggal_pencairan\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:46:50'),(135,49,'spj','ubah','spj',1,'{\"status\": \"disetujui\"}','{\"status\": \"proses_pencairan\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:47:02'),(136,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',9,NULL,'{\"id\": 9, \"spj_id\": 1, \"status\": \"proses_pencairan\", \"catatan\": null, \"created_at\": \"2026-10-28 02:47:02\", \"updated_at\": \"2026-10-28 02:47:02\", \"processed_at\": \"2026-10-28 02:47:02\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:47:02'),(137,49,'spj','proses_pencairan','spj',1,'{\"status\": \"disetujui\"}','{\"status\": \"proses_pencairan\", \"catatan\": null, \"total_disetujui\": \"100000.00\", \"tanggal_pencairan\": null}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:47:02'),(138,49,'spj','ubah','spj',1,'{\"status\": \"proses_pencairan\", \"tanggal_pencairan\": null}','{\"status\": \"dicairkan\", \"tanggal_pencairan\": \"2026-10-28 00:00:00\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:47:09'),(139,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',10,NULL,'{\"id\": 10, \"spj_id\": 1, \"status\": \"dicairkan\", \"catatan\": \"ya\", \"created_at\": \"2026-10-28 02:47:09\", \"updated_at\": \"2026-10-28 02:47:09\", \"processed_at\": \"2026-10-28 02:47:09\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:47:09'),(140,49,'spj','pencairan','spj',1,'{\"status\": \"proses_pencairan\"}','{\"status\": \"dicairkan\", \"catatan\": \"ya\", \"total_disetujui\": \"100000.00\", \"tanggal_pencairan\": \"2026-10-28T00:00:00+07:00\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:47:09'),(141,49,'tanda_tangan_digital','tambah','App\\Models\\TandaTanganDigital',1,NULL,'{\"id\": 1, \"metode\": \"internal\", \"user_id\": 49, \"metadata\": \"{\\\"provider\\\":\\\"internal\\\",\\\"algorithm\\\":\\\"SHA-256\\\",\\\"signed_timestamp\\\":\\\"2026-10-27T19:47:58.616306Z\\\",\\\"disclaimer\\\":\\\"Tanda tangan digital internal sistem SiKAT BPS Kabupaten Cirebon (belum tersertifikasi BSrE\\\\/Kominfo).\\\",\\\"signer_nip\\\":\\\"000000000000000001\\\",\\\"catatan\\\":null,\\\"document_title\\\":\\\"Pertanggungjawaban Perjalanan Dinas (SPJ) - SPG \\\\/ HONORARIUM\\\",\\\"document_number\\\":\\\"1121212212121212\\\"}\", \"signed_at\": \"2026-10-28 02:47:58\", \"created_at\": \"2026-10-28 02:47:58\", \"updated_at\": \"2026-10-28 02:47:58\", \"reference_id\": 1, \"reference_type\": \"spj\", \"signature_hash\": \"c4f8acf8d255186e8ffbde9ff39da4ff8edbe84d1ffc93b61f945cf530b9d53f\", \"verification_code\": \"SIG-20261028-2Q8VT038\", \"nama_penandatangan\": \"Administrator SiKAT\", \"peran_penandatangan\": \"Administrator\", \"signature_image_path\": null, \"jabatan_penandatangan\": \"Administrator Sistem\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:47:58'),(142,49,'tanda_tangan','tandatangani','App\\Models\\TandaTanganDigital',1,NULL,'{\"nip\": \"000000000000000001\", \"metode\": \"internal\", \"document_id\": 1, \"document_type\": \"spj\", \"penandatangan\": \"Administrator SiKAT\", \"verification_code\": \"SIG-20261028-2Q8VT038\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:47:58'),(143,49,'spj','ubah','spj',1,'{\"status\": \"dicairkan\"}','{\"status\": \"diajukan\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:48:45'),(144,49,'spj_status_history','tambah','App\\Models\\SpjStatusHistory',11,NULL,'{\"id\": 11, \"spj_id\": 1, \"status\": \"diajukan\", \"catatan\": \"SPJ diajukan oleh pegawai pelaksana.\", \"created_at\": \"2026-10-28 02:48:45\", \"updated_at\": \"2026-10-28 02:48:45\", \"processed_at\": \"2026-10-28 02:48:45\", \"diproses_oleh\": 49}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:48:45'),(145,49,'spj','submit','spj',1,'{\"status\": \"dicairkan\"}','{\"status\": \"diajukan\", \"catatan\": \"SPJ diajukan oleh pegawai pelaksana.\", \"total_disetujui\": \"100000.00\", \"tanggal_pencairan\": \"2026-10-28T00:00:00+07:00\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:48:45'),(146,49,'cuti','tambah','App\\Models\\Cuti',1,NULL,'{\"id\": 1, \"user_id\": \"50\", \"created_at\": \"2026-10-28 02:50:02\", \"created_by\": 49, \"jenis_cuti\": \"Cuti Melahirkan\", \"keterangan\": \"cuti\", \"updated_at\": \"2026-10-28 02:50:02\", \"tanggal_mulai\": \"2026-10-29 00:00:00\", \"tanggal_selesai\": \"2026-10-31 00:00:00\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 19:50:02'),(147,50,'user','ubah','App\\Models\\User',50,'[]','[]','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 20:54:46'),(148,50,'user','ubah','App\\Models\\User',50,'[]','[]','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 21:51:30'),(149,50,'user','ubah','App\\Models\\User',50,'{\"tema_tampilan\": \"system\"}','{\"tema_tampilan\": \"light\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 21:51:51'),(150,50,'user','ubah','App\\Models\\User',50,'{\"tema_tampilan\": \"light\"}','{\"tema_tampilan\": \"dark\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 21:52:00'),(151,50,'user','ubah','App\\Models\\User',50,'{\"tema_tampilan\": \"dark\"}','{\"tema_tampilan\": \"light\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 21:52:23'),(152,50,'user','ubah','App\\Models\\User',50,'[]','[]','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-27 21:52:28'),(153,50,'user','ubah','App\\Models\\User',50,'[]','[]','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 11:29:13');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bukti_pengeluaran`
--

DROP TABLE IF EXISTS `bukti_pengeluaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bukti_pengeluaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengeluaran_riil_id` bigint unsigned NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_file` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bukti_pengeluaran_pengeluaran_riil_id_index` (`pengeluaran_riil_id`),
  CONSTRAINT `bukti_pengeluaran_pengeluaran_riil_id_foreign` FOREIGN KEY (`pengeluaran_riil_id`) REFERENCES `pengeluaran_riil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bukti_pengeluaran`
--

LOCK TABLES `bukti_pengeluaran` WRITE;
/*!40000 ALTER TABLE `bukti_pengeluaran` DISABLE KEYS */;
/*!40000 ALTER TABLE `bukti_pengeluaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cuti`
--

DROP TABLE IF EXISTS `cuti`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cuti` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `jenis_cuti` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cuti_user_id_foreign` (`user_id`),
  KEY `cuti_created_by_foreign` (`created_by`),
  KEY `cuti_tanggal_mulai_index` (`tanggal_mulai`),
  KEY `cuti_tanggal_selesai_index` (`tanggal_selesai`),
  CONSTRAINT `cuti_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cuti_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuti`
--

LOCK TABLES `cuti` WRITE;
/*!40000 ALTER TABLE `cuti` DISABLE KEYS */;
INSERT INTO `cuti` VALUES (1,50,'2026-10-29','2026-10-31','Cuti Melahirkan','cuti',49,'2026-10-27 19:50:02','2026-10-27 19:50:02');
/*!40000 ALTER TABLE `cuti` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `disposisi`
--

DROP TABLE IF EXISTS `disposisi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `disposisi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `surat_id` bigint unsigned NOT NULL,
  `dari_user_id` bigint unsigned NOT NULL,
  `kepada_user_id` bigint unsigned NOT NULL,
  `instruksi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `batas_waktu` date DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `dibaca_at` timestamp NULL DEFAULT NULL,
  `selesai_at` timestamp NULL DEFAULT NULL,
  `catatan_penyelesaian` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `disposisi_dari_user_id_foreign` (`dari_user_id`),
  KEY `disposisi_kepada_user_id_foreign` (`kepada_user_id`),
  KEY `disposisi_surat_id_kepada_user_id_index` (`surat_id`,`kepada_user_id`),
  KEY `disposisi_status_index` (`status`),
  CONSTRAINT `disposisi_dari_user_id_foreign` FOREIGN KEY (`dari_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `disposisi_kepada_user_id_foreign` FOREIGN KEY (`kepada_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `disposisi_surat_id_foreign` FOREIGN KEY (`surat_id`) REFERENCES `surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `disposisi`
--

LOCK TABLES `disposisi` WRITE;
/*!40000 ALTER TABLE `disposisi` DISABLE KEYS */;
/*!40000 ALTER TABLE `disposisi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokumentasi`
--

DROP TABLE IF EXISTS `dokumentasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokumentasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agenda_id` bigint unsigned NOT NULL,
  `nama_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_file` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumentasi_agenda_id_foreign` (`agenda_id`),
  CONSTRAINT `dokumentasi_agenda_id_foreign` FOREIGN KEY (`agenda_id`) REFERENCES `agenda` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokumentasi`
--

LOCK TABLES `dokumentasi` WRITE;
/*!40000 ALTER TABLE `dokumentasi` DISABLE KEYS */;
INSERT INTO `dokumentasi` VALUES (2,7,'1.jpg','dokumentasi/7/6561d2c2-385a-465b-aa69-523394204daa.jpg','image/jpeg',40612,'2026-10-26 03:03:43','2026-10-26 03:03:43'),(4,8,'Jiraiya.png','dokumentasi/8/2f88b840-ee46-46b7-a9d5-2af6f5232f1c.png','image/png',66627,'2026-10-27 19:29:40','2026-10-27 19:29:40');
/*!40000 ALTER TABLE `dokumentasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jenis_kepentingan`
--

DROP TABLE IF EXISTS `jenis_kepentingan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_kepentingan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jenis_kepentingan_nama_unique` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jenis_kepentingan`
--

LOCK TABLES `jenis_kepentingan` WRITE;
/*!40000 ALTER TABLE `jenis_kepentingan` DISABLE KEYS */;
INSERT INTO `jenis_kepentingan` VALUES (1,'Dalam Kota',1,'2026-10-25 14:53:33','2026-10-25 14:53:33'),(2,'Luar Kota',1,'2026-10-25 14:53:33','2026-10-25 14:53:33'),(3,'Rapat/Pelatihan',1,'2026-10-25 14:53:33','2026-10-25 14:53:33'),(4,'Lainnya',1,'2026-10-25 14:53:33','2026-10-25 14:53:33');
/*!40000 ALTER TABLE `jenis_kepentingan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kecamatan`
--

DROP TABLE IF EXISTS `kecamatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kecamatan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kecamatan_kode_unique` (`kode`),
  UNIQUE KEY `kecamatan_nama_unique` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kecamatan`
--

LOCK TABLES `kecamatan` WRITE;
/*!40000 ALTER TABLE `kecamatan` DISABLE KEYS */;
INSERT INTO `kecamatan` VALUES (1,'010','WALED','2026-10-25 14:53:33','2026-10-25 14:53:33'),(2,'011','PASALEMAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(3,'020','CILEDUG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(4,'021','PABUARAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(5,'030','LOSARI','2026-10-25 14:53:33','2026-10-25 14:53:33'),(6,'031','PABEDILAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(7,'040','BABAKAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(8,'041','GEBANG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(9,'050','KARANGSEMBUNG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(10,'051','KARANGWARENG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(11,'060','LEMAHABANG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(12,'061','SUSUKANLEBAK','2026-10-25 14:53:33','2026-10-25 14:53:33'),(13,'070','SEDONG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(14,'080','ASTANAJAPURA','2026-10-25 14:53:33','2026-10-25 14:53:33'),(15,'081','PANGENAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(16,'090','MUNDU','2026-10-25 14:53:33','2026-10-25 14:53:33'),(17,'100','BEBER','2026-10-25 14:53:33','2026-10-25 14:53:33'),(18,'101','GREGED','2026-10-25 14:53:33','2026-10-25 14:53:33'),(19,'111','TALUN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(20,'120','SUMBER','2026-10-25 14:53:33','2026-10-25 14:53:33'),(21,'121','DUKUPUNTANG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(22,'130','PALIMANAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(23,'140','PLUMBON','2026-10-25 14:53:33','2026-10-25 14:53:33'),(24,'141','DEPOK','2026-10-25 14:53:33','2026-10-25 14:53:33'),(25,'150','WERU','2026-10-25 14:53:33','2026-10-25 14:53:33'),(26,'151','PLERED','2026-10-25 14:53:33','2026-10-25 14:53:33'),(27,'161','TENGAH TANI','2026-10-25 14:53:33','2026-10-25 14:53:33'),(28,'162','KEDAWUNG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(29,'171','GUNUNGJATI','2026-10-25 14:53:33','2026-10-25 14:53:33'),(30,'180','KAPETAKAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(31,'181','SURANENGGALA','2026-10-25 14:53:33','2026-10-25 14:53:33'),(32,'190','KLANGENAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(33,'191','JAMBLANG','2026-10-25 14:53:33','2026-10-25 14:53:33'),(34,'200','ARJAWINANGUN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(35,'201','PANGURAGAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(36,'210','CIWARINGIN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(37,'211','GEMPOL','2026-10-25 14:53:33','2026-10-25 14:53:33'),(38,'220','SUSUKAN','2026-10-25 14:53:33','2026-10-25 14:53:33'),(39,'230','GEGESIK','2026-10-25 14:53:33','2026-10-25 14:53:33'),(40,'231','KALIWEDI','2026-10-25 14:53:33','2026-10-25 14:53:33');
/*!40000 ALTER TABLE `kecamatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kegiatan`
--

DROP TABLE IF EXISTS `kegiatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kegiatan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tim_id` bigint unsigned NOT NULL,
  `ketua_tim_id` bigint unsigned DEFAULT NULL,
  `tahun` year NOT NULL,
  `periode_mulai` date DEFAULT NULL,
  `periode_selesai` date DEFAULT NULL,
  `jadwal_teks` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warna` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kegiatan_tim_id_foreign` (`tim_id`),
  KEY `kegiatan_ketua_tim_id_foreign` (`ketua_tim_id`),
  KEY `kegiatan_tahun_index` (`tahun`),
  KEY `kegiatan_is_active_index` (`is_active`),
  CONSTRAINT `kegiatan_ketua_tim_id_foreign` FOREIGN KEY (`ketua_tim_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kegiatan_tim_id_foreign` FOREIGN KEY (`tim_id`) REFERENCES `tim` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kegiatan`
--

LOCK TABLES `kegiatan` WRITE;
/*!40000 ALTER TABLE `kegiatan` DISABLE KEYS */;
INSERT INTO `kegiatan` VALUES (1,NULL,'Pengolahan SSN September 2026 dan Seruti TW III 2026',1,3,2026,'2026-09-04','2026-09-30','4 s.d. 30 September 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(2,NULL,'Pengolahan Peta dan Titik Bangunan Hasil SE 2026',1,41,2026,'2026-10-01','2026-10-31','1 s.d. 31 Oktober 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(3,NULL,'Penyusunan KCDA 2026',1,28,2026,'2026-01-01','2026-09-22','1 Januari s.d. 22 September 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(4,NULL,'Penyusunan DDA atau Kabupaten Cirebon Dalam Angka 2026',1,4,2026,'2026-01-01','2026-02-25','1 Januari s.d. 25 Februari 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(5,NULL,'SKM atau SKD 2026',1,38,2026,'2026-01-01','2026-12-31','1 Januari s.d. 31 Desember 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(6,NULL,'Kehumasan',1,21,2026,'2026-01-01','2026-12-31','1 Januari s.d. 31 Desember 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(7,NULL,'Pengolahan SSN Maret 2026 dan Seruti TW I 2026',1,3,2026,'2026-04-04','2026-04-30','4 s.d. 30 April 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(8,NULL,'Pemeliharaan atau Pemeriksaan Jaringan Internet Kantor 2026',1,4,2026,'2026-01-01','2026-12-31','1 Januari s.d. 31 Desember 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(9,NULL,'Pengolahan Seruti TW II 2026',1,3,2026,'2026-06-04','2026-06-30','4 s.d. 30 Juni 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(10,NULL,'Pengecekan MFD 2026',1,4,2026,'2026-01-01','2026-12-31','1 Januari s.d. 31 Desember 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(11,NULL,'PSS',1,3,2026,'2026-01-01','2026-12-31','1 Januari s.d. 31 Desember 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(12,NULL,'TPB',1,4,2026,'2026-01-01','2026-12-31','1 Januari s.d. 31 Desember 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(13,NULL,'Pelayanan PST atau Diseminasi Statistik',1,21,2026,'2026-01-01','2026-12-31','1 Januari s.d. 31 Desember 2026','#2563EB',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(14,NULL,'Pelatihan Singkat Sakernas November',2,5,2026,'2026-10-26','2026-11-06','26 Oktober - 6 November 2026','#16A34A',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(15,NULL,'Pendataan Sakernas November',2,5,2026,'2026-11-08','2026-11-27','8 - 27 November 2026','#16A34A',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(16,NULL,'Pengawasan Lapangan Sakernas November',2,5,2026,'2026-11-08','2026-11-30','8 - 30 November 2026','#16A34A',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(17,NULL,'Pelatihan Singkat Seruti Triwulan IV',2,10,2026,'2026-11-02','2026-11-10','2 - 10 November 2026','#16A34A',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(18,NULL,'Pendataan Seruti Triwulan IV',2,10,2026,'2026-11-11','2026-11-30','11 - 30 November 2026','#16A34A',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(19,NULL,'Pengawasan Lapangan Seruti Triwulan IV',2,10,2026,'2026-11-11','2026-11-30','11 - 30 November 2026','#16A34A',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(20,NULL,'Pembinaan Desa Cantik 2026',2,5,2026,'2026-11-02','2026-12-15','2 November - 15 Desember 2026','#16A34A',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(21,NULL,'Survei Kerangka Sampel Area KSA Padi',3,23,2026,'2026-01-01','2026-12-31','25 - 30 setiap bulan, Januari - Desember 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(22,NULL,'Survei Kerangka Sampel Area KSA Jagung',3,16,2026,'2026-01-01','2026-12-31','26 - 30 setiap bulan, Januari - Desember 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(23,NULL,'Survei Ubinan Padi Subround 4',3,6,2026,'2026-09-01','2026-12-31','1 September - 31 Desember 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(24,NULL,'Survei Ubinan Palawija Subround 4',3,39,2026,'2026-09-01','2026-12-31','1 September - 31 Desember 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(25,NULL,'Survei Perikanan Triwulan 3',3,30,2026,'2026-10-01','2026-10-20','1 - 20 Oktober 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(26,NULL,'Survei LPTB',3,25,2026,'2026-01-01','2026-12-31','1 - 15 setiap bulan, Januari - Desember 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(27,NULL,'Survei Pertanian Terintegrasi SITASI',3,23,2026,'2026-10-14','2026-11-14','14 Oktober - 14 November 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(28,NULL,'Survei Konversi Jagung SKJG',3,11,2026,'2026-09-20','2026-11-20','20 September - 20 November 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(29,NULL,'Updating Survei Ubinan Palawija Triwulan 4',3,39,2026,'2026-12-10','2026-12-20','10 - 20 Desember 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(30,NULL,'Survei Tahunan Perusahaan Industri Manufaktur STPIM',3,6,2026,'2026-05-01','2026-11-30','1 Mei - 30 November 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(31,NULL,'Survei Industri Besar Sedang IBS Triwulan 3',3,6,2026,'2026-10-01','2026-12-31','1 Oktober - 31 Desember 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(32,NULL,'Survei Industri Mikro Kecil IMK Triwulan 3',3,30,2026,'2026-10-01','2026-10-20','1 - 20 Oktober 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(33,NULL,'Survei Industri Mikro Kecil Tahunan',3,11,2026,'2026-11-02','2026-11-30','2 - 31 November 2026 (sesuaikan menjadi 2 - 30 November 2026)','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(34,NULL,'Survei Penggalian BH Triwulan 3',3,23,2026,'2026-10-01','2026-10-20','1 - 20 Oktober 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(35,NULL,'Survei Air Bersih Triwulan 3',3,6,2026,'2026-10-01','2026-10-30','1 - 30 Oktober 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(36,NULL,'Survei Konstruksi Triwulan 3',3,11,2026,'2026-10-01','2026-10-30','1 - 30 Oktober 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(37,NULL,'Survei Konstruksi Tahunan',3,6,2026,'2026-05-01','2026-10-30','1 Mei - 30 Oktober 2026','#EA580C',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(38,NULL,'SAKP Triwulanan',4,44,2026,'2026-01-01','2026-10-31','Januari, April, Juli, Oktober','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(39,NULL,'Laporan Keuangan Triwulan I dan III',4,35,2026,'2026-05-01','2026-10-31','Mei, Oktober','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(40,NULL,'Laporan Keuangan Semester II',4,35,2026,'2026-07-01','2026-07-31','Juli','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(41,NULL,'Laporan Keuangan Tahunan',4,35,2026,'2026-01-01','2026-02-28','Januari s.d. Februari','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(42,NULL,'Wasdal',4,35,2026,'2026-01-01','2026-12-31','Jadwal belum dirinci','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(43,NULL,'BMN',4,45,2026,'2026-01-01','2026-12-31','Jadwal belum dirinci','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(44,NULL,'SPIDER',4,45,2026,'2026-01-01','2026-12-31','Setiap bulan','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(45,NULL,'E-Monev Bappenas',4,46,2026,'2026-01-01','2026-12-31','Setiap bulan','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(46,NULL,'Gaji Tukin CKP dan Uang Makan',4,35,2026,'2026-01-01','2026-12-31','Setiap bulan','#7C3AED',1,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(47,NULL,'Input Transfer In dan Out Barang Persediaan',4,45,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(48,NULL,'Revisi Anggaran',4,2,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(49,NULL,'Pemeriksaan SPJ',4,2,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(50,NULL,'Arsip Dokumen',4,46,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(51,NULL,'Surat Masuk Surat Keluar',4,46,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(52,NULL,'Laporan Pertanggungjawaban Bendahara',4,29,2026,'2026-01-01','2026-12-31','Setiap bulan','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(53,NULL,'Realisasi BOS',4,44,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(54,NULL,'Rekap Bendahara di BOS',4,29,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(55,NULL,'Kegiatan di KPPN',4,NULL,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(56,NULL,'Kegiatan di DJPB',4,NULL,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(57,NULL,'Kegiatan Umum Operasional Kantor Hubungan Masyarakat dan Rumah Tangga',4,43,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(58,NULL,'Kepegawaian Fungsional dan Kenaikan Pangkat',4,43,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL),(59,NULL,'Manajemen Risiko',4,43,2026,'2026-01-01','2026-12-31','Januari s.d. Desember','#7C3AED',1,'2026-10-25 14:53:46','2026-10-25 14:53:46',NULL);
/*!40000 ALTER TABLE `kegiatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kuitansi`
--

DROP TABLE IF EXISTS `kuitansi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kuitansi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sppd_id` bigint unsigned NOT NULL,
  `nomor_kuitansi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date NOT NULL,
  `penerima` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `terbilang` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kuitansi_created_by_foreign` (`created_by`),
  KEY `kuitansi_sppd_id_status_index` (`sppd_id`,`status`),
  CONSTRAINT `kuitansi_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `kuitansi_sppd_id_foreign` FOREIGN KEY (`sppd_id`) REFERENCES `sppd` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kuitansi`
--

LOCK TABLES `kuitansi` WRITE;
/*!40000 ALTER TABLE `kuitansi` DISABLE KEYS */;
/*!40000 ALTER TABLE `kuitansi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_25_163741_create_tim_table',1),(5,'2026_10_25_163742_add_master_fields_to_users_table',1),(6,'2026_10_25_163743_create_kecamatan_table',1),(7,'2026_10_25_163744_create_jenis_kepentingan_table',1),(8,'2026_10_25_163745_create_kegiatan_table',1),(9,'2026_10_25_172302_create_cuti_table',1),(10,'2026_10_25_172303_create_agenda_table',1),(11,'2026_10_25_172304_create_dokumentasi_table',1),(12,'2026_10_25_213736_create_pengaturan_laporans_table',1),(13,'2026_10_27_164752_create_roles_permissions_tables',2),(14,'2026_10_27_164753_create_audit_logs_table',2),(15,'2026_10_27_164754_create_approval_tables',2),(16,'2026_10_27_181600_create_sppd_tables',3),(17,'2026_10_27_183500_create_pengeluaran_riil_and_kuitansi_tables',4),(18,'2026_10_27_192114_create_notifications_table',5),(19,'2026_10_27_193000_create_spj_tables',5),(20,'2026_10_27_200000_create_surat_dan_disposisi_tables',6),(21,'2026_10_27_213000_add_email_and_whatsapp_to_users_table',7),(22,'2026_10_27_213100_create_preferensi_notifikasi_table',7),(23,'2026_10_27_220000_create_tanda_tangan_digital_table',8),(24,'2026_10_27_221046_create_personal_access_tokens_table',9);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengaturan_laporan`
--

DROP TABLE IF EXISTS `pengaturan_laporan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan_laporan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_penandatangan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan_penandatangan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_cetak` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaturan_laporan`
--

LOCK TABLES `pengaturan_laporan` WRITE;
/*!40000 ALTER TABLE `pengaturan_laporan` DISABLE KEYS */;
INSERT INTO `pengaturan_laporan` VALUES (1,'Eko Aprianto, SST, M.T.I.','Kepala BPS Kabupaten Cirebon','Cirebon','2026-10-25 14:53:46','2026-10-25 14:53:46');
/*!40000 ALTER TABLE `pengaturan_laporan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengeluaran_riil`
--

DROP TABLE IF EXISTS `pengeluaran_riil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengeluaran_riil` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sppd_id` bigint unsigned NOT NULL,
  `tanggal_pengeluaran` date NOT NULL,
  `jenis_pengeluaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uraian` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_verifikasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `catatan_verifikator` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned NOT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengeluaran_riil_created_by_foreign` (`created_by`),
  KEY `pengeluaran_riil_verified_by_foreign` (`verified_by`),
  KEY `pengeluaran_riil_sppd_id_status_verifikasi_index` (`sppd_id`,`status_verifikasi`),
  KEY `pengeluaran_riil_tanggal_pengeluaran_index` (`tanggal_pengeluaran`),
  CONSTRAINT `pengeluaran_riil_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pengeluaran_riil_sppd_id_foreign` FOREIGN KEY (`sppd_id`) REFERENCES `sppd` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengeluaran_riil_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengeluaran_riil`
--

LOCK TABLES `pengeluaran_riil` WRITE;
/*!40000 ALTER TABLE `pengeluaran_riil` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengeluaran_riil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modul` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`),
  KEY `permissions_modul_index` (`modul`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'master-data.view','Melihat master data','Master Data','Melihat data pegawai, tim, kegiatan, kecamatan, dan jenis kepentingan.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(2,'master-data.create','Menambah master data','Master Data','Menambah data master.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(3,'master-data.update','Mengubah master data','Master Data','Mengubah data master.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(4,'master-data.delete','Menghapus master data','Master Data','Menghapus data master yang tidak terpakai.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(5,'agenda.view-own','Melihat agenda sendiri','Agenda','Melihat agenda milik sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(6,'agenda.view-all','Melihat seluruh agenda','Agenda','Melihat agenda seluruh pegawai.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(7,'agenda.create-own','Membuat agenda sendiri','Agenda','Membuat agenda untuk diri sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(8,'agenda.create-all','Membuat agenda pegawai','Agenda','Membuat agenda untuk pegawai lain.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(9,'agenda.update-own','Mengubah agenda sendiri','Agenda','Mengubah agenda milik sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(10,'agenda.update-all','Mengubah seluruh agenda','Agenda','Mengubah agenda seluruh pegawai.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(11,'agenda.delete-own','Menghapus agenda sendiri','Agenda','Menghapus agenda milik sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(12,'agenda.delete-all','Menghapus seluruh agenda','Agenda','Menghapus agenda seluruh pegawai.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(13,'agenda.verify','Memverifikasi agenda','Agenda','Memeriksa kelengkapan agenda.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(14,'agenda.approve','Menyetujui agenda','Agenda','Menyetujui agenda yang diajukan.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(15,'sppd.create','Membuat SPPD','SPPD','Membuat dokumen SPPD.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(16,'sppd.view-own','Melihat SPPD sendiri','SPPD','Melihat SPPD milik sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(17,'sppd.view-all','Melihat seluruh SPPD','SPPD','Melihat SPPD seluruh pegawai.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(18,'sppd.update-own','Mengubah SPPD sendiri','SPPD','Mengubah SPPD milik sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(19,'sppd.update-all','Mengubah seluruh SPPD','SPPD','Mengubah SPPD seluruh pegawai.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(20,'sppd.submit','Mengajukan SPPD','SPPD','Mengajukan SPPD untuk diperiksa.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(21,'sppd.verify','Memverifikasi SPPD','SPPD','Memeriksa kelengkapan SPPD.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(22,'sppd.approve','Menyetujui SPPD','SPPD','Menyetujui SPPD.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(23,'sppd.reject','Menolak SPPD','SPPD','Menolak SPPD.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(24,'sppd.sign','Menandatangani SPPD','SPPD','Menandatangani SPPD secara digital.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(25,'spj.create','Membuat SPJ','SPJ','Membuat dokumen SPJ.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(26,'spj.view-own','Melihat SPJ sendiri','SPJ','Melihat SPJ milik sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(27,'spj.view-all','Melihat seluruh SPJ','SPJ','Melihat SPJ seluruh pegawai.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(28,'spj.submit','Mengajukan SPJ','SPJ','Mengajukan SPJ untuk diperiksa.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(29,'spj.verify','Memverifikasi SPJ','SPJ','Memeriksa kelengkapan SPJ.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(30,'spj.approve','Menyetujui SPJ','SPJ','Menyetujui SPJ.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(31,'spj.mark-paid','Menandai SPJ cair','SPJ','Menandai SPJ sudah dicairkan.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(32,'spj.return-for-revision','Mengembalikan SPJ untuk revisi','SPJ','Mengembalikan SPJ kepada pegawai untuk diperbaiki.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(33,'surat.create','Membuat surat','Surat','Membuat surat keluar.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(34,'surat.view-own','Melihat surat sendiri','Surat','Melihat surat milik sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(35,'surat.view-all','Melihat seluruh surat','Surat','Melihat seluruh surat.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(36,'surat.update','Mengubah surat','Surat','Mengubah data surat.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(37,'surat.disposisi','Mendisposisikan surat','Surat','Membuat disposisi surat.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(38,'surat.approve','Menyetujui surat','Surat','Menyetujui surat.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(39,'surat.sign','Menandatangani surat','Surat','Menandatangani surat secara digital.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(40,'pengeluaran.create','Membuat pengeluaran','Keuangan','Mencatat pengeluaran riil.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(41,'pengeluaran.update-own','Mengubah pengeluaran sendiri','Keuangan','Mengubah pengeluaran milik sendiri.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(42,'pengeluaran.verify','Memverifikasi pengeluaran','Keuangan','Memeriksa pengeluaran.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(43,'pengeluaran.approve','Menyetujui pengeluaran','Keuangan','Menyetujui pengeluaran.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(44,'pengeluaran.view-all','Melihat seluruh pengeluaran','Keuangan','Melihat pengeluaran seluruh pegawai.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(45,'laporan.download-own','Mengunduh laporan sendiri','Laporan','Mengunduh laporan milik sendiri.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(46,'laporan.download-all','Mengunduh seluruh laporan','Laporan','Mengunduh laporan seluruh pegawai.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(47,'rekap.view','Melihat rekap','Laporan','Melihat halaman rekap.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(48,'rekap.export','Mengekspor rekap','Laporan','Mengekspor rekap.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(49,'approval.view','Melihat persetujuan','Persetujuan','Melihat riwayat dan antrean persetujuan.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(50,'approval.configure','Mengatur alur persetujuan','Persetujuan','Mengubah alur persetujuan.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(51,'audit.view','Melihat audit log','Audit','Melihat riwayat perubahan data.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(52,'role.manage','Mengelola role','Akses','Mengatur role dan permission.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(53,'permission.manage','Mengelola permission','Akses','Melihat daftar permission.','2026-10-27 10:43:03','2026-10-27 10:43:03'),(54,'pengeluaran.view-own','Melihat pengeluaran sendiri','Keuangan','Melihat pengeluaran milik sendiri.','2026-10-27 11:35:37','2026-10-27 11:35:37');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `preferensi_notifikasi`
--

DROP TABLE IF EXISTS `preferensi_notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `preferensi_notifikasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `internal_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `email_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `whatsapp_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `agenda_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `cuti_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `sppd_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `spj_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `surat_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `preferensi_notifikasi_user_id_unique` (`user_id`),
  CONSTRAINT `preferensi_notifikasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `preferensi_notifikasi`
--

LOCK TABLES `preferensi_notifikasi` WRITE;
/*!40000 ALTER TABLE `preferensi_notifikasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `preferensi_notifikasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned NOT NULL,
  `permission_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permissions_role_id_permission_id_unique` (`role_id`,`permission_id`),
  KEY `role_permissions_permission_id_foreign` (`permission_id`),
  CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=155 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` VALUES (1,1,14,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(2,1,8,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(3,1,7,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(4,1,12,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(5,1,11,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(6,1,10,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(7,1,9,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(8,1,13,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(9,1,6,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(10,1,5,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(11,1,50,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(12,1,49,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(13,1,51,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(14,1,46,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(15,1,45,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(16,1,2,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(17,1,4,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(18,1,3,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(19,1,1,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(20,1,43,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(21,1,40,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(22,1,41,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(23,1,42,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(24,1,44,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(25,1,53,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(26,1,48,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(27,1,47,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(28,1,52,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(29,1,30,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(30,1,25,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(31,1,31,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(32,1,32,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(33,1,28,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(34,1,29,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(35,1,27,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(36,1,26,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(37,1,22,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(38,1,15,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(39,1,23,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(40,1,24,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(41,1,20,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(42,1,19,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(43,1,18,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(44,1,21,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(45,1,17,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(46,1,16,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(47,1,38,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(48,1,33,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(49,1,37,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(50,1,39,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(51,1,36,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(52,1,35,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(53,1,34,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(54,2,8,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(55,2,12,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(56,2,10,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(57,2,6,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(58,2,50,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(59,2,49,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(60,2,51,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(61,2,46,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(62,2,2,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(63,2,4,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(64,2,3,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(65,2,1,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(66,2,44,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(67,2,48,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(68,2,47,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(69,2,25,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(70,2,28,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(71,2,29,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(72,2,27,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(73,2,15,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(74,2,20,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(75,2,19,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(76,2,21,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(77,2,17,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(78,2,33,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(79,2,37,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(80,2,36,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(81,2,35,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(82,3,49,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(83,3,46,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(84,3,43,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(85,3,40,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(86,3,41,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(87,3,42,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(88,3,44,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(89,3,48,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(90,3,47,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(91,3,31,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(92,3,29,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(93,3,27,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(94,3,17,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(95,4,14,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(96,4,6,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(97,4,49,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(98,4,46,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(99,4,47,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(100,4,30,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(101,4,27,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(102,4,22,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(103,4,24,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(104,4,17,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(105,4,38,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(106,4,39,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(107,4,35,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(108,5,13,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(109,5,6,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(110,5,49,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(111,5,46,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(112,5,42,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(113,5,47,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(114,5,32,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(115,5,29,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(116,5,27,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(117,5,21,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(118,5,17,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(119,5,35,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(120,6,7,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(121,6,11,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(122,6,9,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(123,6,5,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(124,6,45,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(125,6,25,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(126,6,26,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(127,6,15,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(128,6,16,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(129,6,33,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(130,6,34,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(131,7,7,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(132,7,11,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(133,7,9,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(134,7,5,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(135,7,45,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(136,7,25,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(137,7,26,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(138,7,16,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(139,7,34,'2026-10-27 10:43:03','2026-10-27 10:43:03'),(140,1,54,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(141,2,40,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(142,2,41,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(143,5,44,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(144,6,40,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(145,6,41,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(146,6,54,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(147,6,20,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(148,6,18,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(149,7,40,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(150,7,41,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(151,7,54,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(152,7,15,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(153,7,20,'2026-10-27 11:35:37','2026-10-27 11:35:37'),(154,7,18,'2026-10-27 11:35:37','2026-10-27 11:35:37');
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','Administrator','Akses penuh sistem dan administrasi role/permission.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(2,'admin_umum','Administrator Umum','Mengelola data pegawai, surat, SPPD, dokumen perjalanan, template, dan laporan umum.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(3,'admin_keuangan','Administrator Keuangan','Memeriksa pengeluaran riil, kuitansi, SPJ, dan status pencairan.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(4,'pimpinan','Pimpinan','Melihat dashboard serta menyetujui dan menandatangani dokumen.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(5,'verifikator','Verifikator','Memeriksa kelengkapan dokumen dan memberikan catatan revisi.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(6,'operator_tim','Operator Tim','Membantu input agenda, surat, dan dokumen untuk timnya.','2026-10-27 10:43:02','2026-10-27 10:43:02'),(7,'pegawai','Pegawai','Mengelola agenda dan dokumen pribadi.','2026-10-27 10:43:02','2026-10-27 10:43:02');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spj`
--

DROP TABLE IF EXISTS `spj`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spj` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sppd_id` bigint unsigned DEFAULT NULL,
  `agenda_id` bigint unsigned NOT NULL,
  `nomor_spj` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_spj` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_diajukan` decimal(15,2) NOT NULL,
  `total_disetujui` decimal(15,2) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `tanggal_pengajuan` date DEFAULT NULL,
  `tanggal_pencairan` date DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `current_handler_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `spj_nomor_spj_unique` (`nomor_spj`),
  KEY `spj_sppd_id_foreign` (`sppd_id`),
  KEY `spj_created_by_foreign` (`created_by`),
  KEY `spj_current_handler_id_foreign` (`current_handler_id`),
  KEY `spj_status_created_by_index` (`status`,`created_by`),
  KEY `spj_agenda_id_status_index` (`agenda_id`,`status`),
  KEY `spj_tanggal_pengajuan_index` (`tanggal_pengajuan`),
  KEY `spj_tanggal_pencairan_index` (`tanggal_pencairan`),
  CONSTRAINT `spj_agenda_id_foreign` FOREIGN KEY (`agenda_id`) REFERENCES `agenda` (`id`) ON DELETE CASCADE,
  CONSTRAINT `spj_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `spj_current_handler_id_foreign` FOREIGN KEY (`current_handler_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `spj_sppd_id_foreign` FOREIGN KEY (`sppd_id`) REFERENCES `sppd` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spj`
--

LOCK TABLES `spj` WRITE;
/*!40000 ALTER TABLE `spj` DISABLE KEYS */;
INSERT INTO `spj` VALUES (1,NULL,7,'1121212212121212','SPG / Honorarium',100000.00,100000.00,'diajukan','2026-10-28','2026-10-28',50,49,'2026-10-27 19:27:13','2026-10-27 19:48:45');
/*!40000 ALTER TABLE `spj` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spj_dokumen`
--

DROP TABLE IF EXISTS `spj_dokumen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spj_dokumen` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `spj_id` bigint unsigned NOT NULL,
  `jenis_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_file` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran` bigint unsigned DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `spj_dokumen_spj_id_is_required_index` (`spj_id`,`is_required`),
  CONSTRAINT `spj_dokumen_spj_id_foreign` FOREIGN KEY (`spj_id`) REFERENCES `spj` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spj_dokumen`
--

LOCK TABLES `spj_dokumen` WRITE;
/*!40000 ALTER TABLE `spj_dokumen` DISABLE KEYS */;
INSERT INTO `spj_dokumen` VALUES (1,1,'Surat Keputusan / Surat Tugas','Jiraiya.png','spj/1/147f85bd-290d-4599-85d8-d30439981e18.png','image/png',66627,1,'2026-10-27 19:27:13','2026-10-27 19:45:18'),(2,1,'Daftar Penerima Honorarium & Tanda Tangan','Jiraiya.png','spj/1/b3239ed7-ff70-48fc-9a61-2ccb8b67afeb.png','image/png',66627,1,'2026-10-27 19:27:13','2026-10-27 19:45:27'),(3,1,'Bukti Potong Pajak (PPh 21)','Jiraiya.png','spj/1/9dd336d9-e0a6-4d28-941c-48eec3da3919.png','image/png',66627,1,'2026-10-27 19:27:13','2026-10-27 19:45:37'),(4,1,'Laporan Hasil Pekerjaan / Berita Acara Serah Terima','Jiraiya.png','spj/1/f300a3db-478f-4845-b427-123db040e73f.png','image/png',66627,0,'2026-10-27 19:27:13','2026-10-27 19:45:07');
/*!40000 ALTER TABLE `spj_dokumen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spj_status_histories`
--

DROP TABLE IF EXISTS `spj_status_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spj_status_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `spj_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `diproses_oleh` bigint unsigned DEFAULT NULL,
  `processed_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `spj_status_histories_diproses_oleh_foreign` (`diproses_oleh`),
  KEY `spj_status_histories_spj_id_created_at_index` (`spj_id`,`created_at`),
  CONSTRAINT `spj_status_histories_diproses_oleh_foreign` FOREIGN KEY (`diproses_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `spj_status_histories_spj_id_foreign` FOREIGN KEY (`spj_id`) REFERENCES `spj` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spj_status_histories`
--

LOCK TABLES `spj_status_histories` WRITE;
/*!40000 ALTER TABLE `spj_status_histories` DISABLE KEYS */;
INSERT INTO `spj_status_histories` VALUES (1,1,'draft','SPJ dibuat dalam status draft.',50,'2026-10-27 19:27:13','2026-10-27 19:27:13','2026-10-27 19:27:13'),(2,1,'diajukan','SPJ diajukan oleh pegawai pelaksana.',49,'2026-10-27 19:43:59','2026-10-27 19:43:59','2026-10-27 19:43:59'),(3,1,'perlu_revisi','revisi',49,'2026-10-27 19:44:15','2026-10-27 19:44:15','2026-10-27 19:44:15'),(4,1,'diajukan','SPJ diajukan oleh pegawai pelaksana.',49,'2026-10-27 19:44:18','2026-10-27 19:44:18','2026-10-27 19:44:18'),(5,1,'perlu_revisi','revii\\si',49,'2026-10-27 19:44:27','2026-10-27 19:44:27','2026-10-27 19:44:27'),(6,1,'diajukan','SPJ diajukan oleh pegawai pelaksana.',49,'2026-10-27 19:46:38','2026-10-27 19:46:38','2026-10-27 19:46:38'),(7,1,'diverifikasi',NULL,49,'2026-10-27 19:46:39','2026-10-27 19:46:39','2026-10-27 19:46:39'),(8,1,'disetujui','ya',49,'2026-10-27 19:46:50','2026-10-27 19:46:50','2026-10-27 19:46:50'),(9,1,'proses_pencairan',NULL,49,'2026-10-27 19:47:02','2026-10-27 19:47:02','2026-10-27 19:47:02'),(10,1,'dicairkan','ya',49,'2026-10-27 19:47:09','2026-10-27 19:47:09','2026-10-27 19:47:09'),(11,1,'diajukan','SPJ diajukan oleh pegawai pelaksana.',49,'2026-10-27 19:48:45','2026-10-27 19:48:45','2026-10-27 19:48:45');
/*!40000 ALTER TABLE `spj_status_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sppd`
--

DROP TABLE IF EXISTS `sppd`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sppd` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agenda_id` bigint unsigned NOT NULL,
  `nomor_sppd` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_surat_tugas` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `pejabat_pemberi_tugas_id` bigint unsigned DEFAULT NULL,
  `kota_asal` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota_tujuan` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_berangkat` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `alat_angkut` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maksud_perjalanan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat_biaya` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sppd_agenda_id_unique` (`agenda_id`),
  UNIQUE KEY `sppd_nomor_sppd_unique` (`nomor_sppd`),
  KEY `sppd_pejabat_pemberi_tugas_id_foreign` (`pejabat_pemberi_tugas_id`),
  KEY `sppd_created_by_foreign` (`created_by`),
  KEY `sppd_user_id_index` (`user_id`),
  KEY `sppd_status_index` (`status`),
  KEY `sppd_tanggal_berangkat_tanggal_kembali_index` (`tanggal_berangkat`,`tanggal_kembali`),
  CONSTRAINT `sppd_agenda_id_foreign` FOREIGN KEY (`agenda_id`) REFERENCES `agenda` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sppd_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sppd_pejabat_pemberi_tugas_id_foreign` FOREIGN KEY (`pejabat_pemberi_tugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sppd_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sppd`
--

LOCK TABLES `sppd` WRITE;
/*!40000 ALTER TABLE `sppd` DISABLE KEYS */;
INSERT INTO `sppd` VALUES (1,7,NULL,'X12345678920',50,NULL,'Sumber, Cirebon','ARJAWINANGUN, Kabupaten Cirebon','2026-01-01','2026-01-02','Kendaraan Dinas / Angkutan Umum','Kehumasan — Pertemuan 1','Tingkat Standar','diajukan','2026-10-27 19:26:48',NULL,50,'2026-10-27 19:24:52','2026-10-27 19:26:48'),(2,8,NULL,'CX000000000001',50,NULL,'Sumber, Cirebon','CILEDUG, Kabupaten Cirebon','2026-10-28','2026-10-28','Kendaraan Dinas / Angkutan Umum','Kehumasan — jalan-jalan','Tingkat Standar','disetujui','2026-10-27 19:30:29','2026-10-27 19:37:12',50,'2026-10-27 19:30:21','2026-10-27 19:37:12');
/*!40000 ALTER TABLE `sppd` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sppd_biaya`
--

DROP TABLE IF EXISTS `sppd_biaya`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sppd_biaya` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sppd_id` bigint unsigned NOT NULL,
  `jenis_biaya` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `volume` decimal(10,2) NOT NULL,
  `satuan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tarif` decimal(15,2) NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sppd_biaya_sppd_id_index` (`sppd_id`),
  KEY `sppd_biaya_jenis_biaya_index` (`jenis_biaya`),
  CONSTRAINT `sppd_biaya_sppd_id_foreign` FOREIGN KEY (`sppd_id`) REFERENCES `sppd` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sppd_biaya`
--

LOCK TABLES `sppd_biaya` WRITE;
/*!40000 ALTER TABLE `sppd_biaya` DISABLE KEYS */;
INSERT INTO `sppd_biaya` VALUES (5,1,'Transport',1.00,'PP',10000000.00,10000000.00,NULL,'2026-10-27 19:26:23','2026-10-27 19:26:23'),(6,1,'Uang Harian',1.00,'OH',10000000.00,10000000.00,NULL,'2026-10-27 19:26:23','2026-10-27 19:26:23'),(7,2,'Transport',1.00,'PP',1000000.00,1000000.00,NULL,'2026-10-27 19:30:21','2026-10-27 19:30:21'),(8,2,'Uang Harian',1.00,'OH',500000.00,500000.00,NULL,'2026-10-27 19:30:21','2026-10-27 19:30:21');
/*!40000 ALTER TABLE `sppd_biaya` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surat`
--

DROP TABLE IF EXISTS `surat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jenis` enum('masuk','keluar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'masuk',
  `nomor_surat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_surat` date NOT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `pengirim` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penerima` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perihal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci,
  `klasifikasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sifat` enum('biasa','penting','segera','rahasia') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'biasa',
  `agenda_id` bigint unsigned DEFAULT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `file_surat_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_nomor_surat_unique` (`nomor_surat`),
  KEY `surat_agenda_id_foreign` (`agenda_id`),
  KEY `surat_created_by_foreign` (`created_by`),
  KEY `surat_jenis_index` (`jenis`),
  KEY `surat_sifat_index` (`sifat`),
  KEY `surat_status_index` (`status`),
  CONSTRAINT `surat_agenda_id_foreign` FOREIGN KEY (`agenda_id`) REFERENCES `agenda` (`id`) ON DELETE SET NULL,
  CONSTRAINT `surat_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat`
--

LOCK TABLES `surat` WRITE;
/*!40000 ALTER TABLE `surat` DISABLE KEYS */;
INSERT INTO `surat` VALUES (1,'masuk','0123','2026-10-28','2026-10-28','bpd','bps','sakernas','yes','test','segera',8,'diterima',NULL,50,'2026-10-27 19:33:40','2026-10-27 19:33:40');
/*!40000 ALTER TABLE `surat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surat_lampiran`
--

DROP TABLE IF EXISTS `surat_lampiran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `surat_lampiran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `surat_id` bigint unsigned NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_file` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_lampiran_surat_id_foreign` (`surat_id`),
  CONSTRAINT `surat_lampiran_surat_id_foreign` FOREIGN KEY (`surat_id`) REFERENCES `surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat_lampiran`
--

LOCK TABLES `surat_lampiran` WRITE;
/*!40000 ALTER TABLE `surat_lampiran` DISABLE KEYS */;
/*!40000 ALTER TABLE `surat_lampiran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tanda_tangan_digital`
--

DROP TABLE IF EXISTS `tanda_tangan_digital`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tanda_tangan_digital` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `nama_penandatangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan_penandatangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peran_penandatangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `signed_at` datetime NOT NULL,
  `metode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'internal',
  `signature_hash` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tanda_tangan_digital_verification_code_unique` (`verification_code`),
  KEY `tanda_tangan_digital_user_id_foreign` (`user_id`),
  KEY `idx_ttd_reference` (`reference_type`,`reference_id`),
  CONSTRAINT `tanda_tangan_digital_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tanda_tangan_digital`
--

LOCK TABLES `tanda_tangan_digital` WRITE;
/*!40000 ALTER TABLE `tanda_tangan_digital` DISABLE KEYS */;
INSERT INTO `tanda_tangan_digital` VALUES (1,'spj',1,49,'Administrator SiKAT','Administrator Sistem','Administrator','2026-10-28 02:47:58','internal','c4f8acf8d255186e8ffbde9ff39da4ff8edbe84d1ffc93b61f945cf530b9d53f',NULL,'SIG-20261028-2Q8VT038','{\"catatan\": null, \"provider\": \"internal\", \"algorithm\": \"SHA-256\", \"disclaimer\": \"Tanda tangan digital internal sistem SiKAT BPS Kabupaten Cirebon (belum tersertifikasi BSrE/Kominfo).\", \"signer_nip\": \"000000000000000001\", \"document_title\": \"Pertanggungjawaban Perjalanan Dinas (SPJ) - SPG / HONORARIUM\", \"document_number\": \"1121212212121212\", \"signed_timestamp\": \"2026-10-27T19:47:58.616306Z\"}','2026-10-27 19:47:58','2026-10-27 19:47:58');
/*!40000 ALTER TABLE `tanda_tangan_digital` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tim`
--

DROP TABLE IF EXISTS `tim`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tim` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `warna` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tim_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tim`
--

LOCK TABLES `tim` WRITE;
/*!40000 ALTER TABLE `tim` DISABLE KEYS */;
INSERT INTO `tim` VALUES (1,'ipds','Tim IPDS','#2563EB',NULL,'2026-10-25 14:53:33','2026-10-25 14:53:33'),(2,'sosial','Tim Statistik Sosial','#16A34A',NULL,'2026-10-25 14:53:33','2026-10-25 14:53:33'),(3,'produksi','Tim Statistik Produksi','#EA580C',NULL,'2026-10-25 14:53:33','2026-10-25 14:53:33'),(4,'umum','Subbagian Umum','#7C3AED',NULL,'2026-10-25 14:53:33','2026-10-25 14:53:33');
/*!40000 ALTER TABLE `tim` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nip` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `golongan` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_kepegawaian` enum('PNS','PPPK') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_kerja` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tim_id` bigint unsigned DEFAULT NULL,
  `role` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pegawai',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_nip_unique` (`nip`),
  KEY `users_role_is_active_index` (`role`,`is_active`),
  KEY `users_tim_id_foreign` (`tim_id`),
  CONSTRAINT `users_tim_id_foreign` FOREIGN KEY (`tim_id`) REFERENCES `tim` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'197904142000121003',NULL,NULL,'Eko Aprianto, SST, M.T.I.','Kepala BPS Kabupaten/Kota','IV/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$mAocVnX1c8SnYY.Bi7BJg.XC7doCn5XuaMPfpN/HxT/QVR53OeE0q',NULL,'2026-10-25 14:53:34','2026-10-25 14:53:34',NULL),(2,'198106032011011007',NULL,NULL,'Karno, S.T, M.A.','Fungsional Umum BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$fBoamaIhiN7EL03Ed5NfeeJ7oowWIm.mTHbkEBDy0YoI0aF17zeTy',NULL,'2026-10-25 14:53:34','2026-10-25 14:53:34',NULL),(3,'197003311993121001',NULL,NULL,'Adam Akhmad, S.ST., M.Si','Pranata Komputer Ahli Muda BPS Kabupaten/Kota','IV/a','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$.ajw3ykLtNBhL9WGY3H/luxDshY5jEBeRVHHik23xXVfGv.8DOGTy',NULL,'2026-10-25 14:53:34','2026-10-25 14:53:34',NULL),(4,'198210082006021003',NULL,NULL,'Yahya Ubaid, S.ST., M.Stat.','Statistisi Ahli Muda BPS Kabupaten/Kota','IV/a','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$/dkXfgGugU.iCo4UA2AVseqL8Dgx2h4l6ySy1BtUP6JZLS8NM8/Ti',NULL,'2026-10-25 14:53:34','2026-10-25 14:53:34',NULL),(5,'197906182000122001',NULL,NULL,'Ana Fa\'atin, S.ST., M.Si.','Statistisi Ahli Muda BPS Kabupaten/Kota','IV/a','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$EsTvvG3ZRpyLBN64YxW4BOBPJtXeergvPzK8SrutZzudVfmfeJiXi',NULL,'2026-10-25 14:53:35','2026-10-25 14:53:35',NULL),(6,'198806152010122001',NULL,NULL,'Asri Ardiayuningtyas, S.ST.','Statistisi Ahli Muda BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$VlaPl.GwgV10g3BZ9vfqR.cY2H20KVpmB4i5lDTtJC4mo.dCVmmZq',NULL,'2026-10-25 14:53:35','2026-10-25 14:53:35',NULL),(7,'198701252009122001',NULL,NULL,'Nike Dwi Putri, SST, M.Si.','Statistisi Ahli Muda BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$HX7ZlpwZSc9CFhRm8YDAGOYMiTbJb9NMOQFwH2CDJhoVr/rsJA1cq',NULL,'2026-10-25 14:53:35','2026-10-25 14:53:35',NULL),(8,'198502162008012004',NULL,NULL,'Eka Nuraini, S.ST.','Statistisi Ahli Muda BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$JStP6ACh.x3NQeQ9CRy47.nOEmhdoP1frjNltF/TzuZbHJ5q9Jx.y',NULL,'2026-10-25 14:53:35','2026-10-25 14:53:35',NULL),(9,'198304052006041002',NULL,NULL,'Supriyanto, S.Si','Statistisi Ahli Muda BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$Tg5/Xg7ZvYF5R6YMNZxV5.GOavsvjzbooVqrlVFYNfTQtGs..6pkC',NULL,'2026-10-25 14:53:36','2026-10-25 14:53:36',NULL),(10,'197606172006041003',NULL,NULL,'Setia Budhi, S.E.','Statistisi Ahli Muda BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$xGq7jUxBg6zomUtMzd3HdOgm/NlZK4Yi3ewnzsOn5FyR.hxbt2mUm',NULL,'2026-10-25 14:53:36','2026-10-25 14:53:36',NULL),(11,'198103292003121003',NULL,NULL,'Joko Mulyanto, S.ST.','Statistisi Ahli Muda BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$Pu5BXybTe3ruwkONz9Ulu.86lVX4EwBZxqYeOCWnRaNnqaohBW3fK',NULL,'2026-10-25 14:53:36','2026-10-25 14:53:36',NULL),(12,'197204181994122001',NULL,NULL,'Widjayanti, S.ST.','Statistisi Ahli Muda BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$bGM68TCWinBP2LHGNLEEKONYgSLBEkn63lOWoRQGW.jgxBF6yMrhm',NULL,'2026-10-25 14:53:36','2026-10-25 14:53:36',NULL),(13,'197301121994031004',NULL,NULL,'Iik Muhamad Taufik','Statistisi Penyelia BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$X2FVHhoM3JsBig6SuZa14O6ICnhqg9y44LzXHrpZCFsPexThn41t6',NULL,'2026-10-25 14:53:37','2026-10-25 14:53:37',NULL),(14,'196906221994031004',NULL,NULL,'Wawan Yusmana, S.E.','Statistisi Penyelia BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$YKpTfaneZSb5.zl5UF.2Aug1YzHt5nfL.VbNMog6Mb7wcOIklED2.',NULL,'2026-10-25 14:53:37','2026-10-25 14:53:37',NULL),(15,'197211161994031001',NULL,NULL,'Agah Hanan Tohaga','Statistisi Penyelia BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$TS.oFBIAOnHzSKIboj6ak.ZnwOf/jSVzhVpJVf6KdnDDCUspC2lfO',NULL,'2026-10-25 14:53:37','2026-10-25 14:53:37',NULL),(16,'197011131994031001',NULL,NULL,'Sopwan Mansur, S.E.','Statistisi Penyelia BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$Nrc9zt.m265yTJlrET6n5eVIOnO.ET6IXfBlUzs8G.Q5j.vMVvkYG',NULL,'2026-10-25 14:53:37','2026-10-25 14:53:37',NULL),(17,'197001241992111001',NULL,NULL,'Sujono, S.Si','Statistisi Ahli Muda BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$C57pkQ5Fxw5nA8gdGzMYj.5RPxe4FzCHnXrJoAX.s5AGcCMqW7Xgy',NULL,'2026-10-25 14:53:37','2026-10-25 14:53:37',NULL),(18,'197001021991031004',NULL,NULL,'Endang Sukindar','Statistisi Penyelia BPS Kabupaten/Kota','III/d','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$Ujhvcfh1aRsM6FYshsoTdu/RsdQWkVwSxlYTLpDEVuD2K5Eywh5Em',NULL,'2026-10-25 14:53:38','2026-10-25 14:53:38',NULL),(19,'197605062001121001',NULL,NULL,'Wahyu, S.E.','Statistisi Penyelia BPS Kabupaten/Kota','III/c','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$pe10Z.SF/42oswQlIyZLOuXD7NZlI5pDJN1akTZNqpwuGDh905Qem',NULL,'2026-10-25 14:53:38','2026-10-25 14:53:38',NULL),(20,'198607102008011002',NULL,NULL,'Hartono Budi Darmawan, S.E.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/c','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$hePWmIbvg2ecKLLjq.ZCluz4QcrmhWY21.wKjT6d41PsyXpVXgrgq',NULL,'2026-10-25 14:53:38','2026-10-25 14:53:38',NULL),(21,'198705232011011008',NULL,NULL,'Harri Ramdhani, S.E.','Statistisi Ahli Muda BPS Kabupaten/Kota','III/c','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$mqRZQWV7yIAke.fhA5YZse07O6Vf9xRS/F5wWILM1OxOyETIDaFYy',NULL,'2026-10-25 14:53:38','2026-10-25 14:53:38',NULL),(22,'198601272011012008',NULL,NULL,'Ima Rohimah, S.Si., M.Ec.Dev.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/c','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$7gfA00F6s.LoihvwVyQACOvTMJmeG4YT75HjuOvbHkExCpx4PVkXu',NULL,'2026-10-25 14:53:39','2026-10-25 14:53:39',NULL),(23,'198808032011011007',NULL,NULL,'Muhammad Zamroni, S.Stat.','Statistisi Ahli Muda BPS Kabupaten/Kota','III/c','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$8v6LvASLbfJNW1vsHkoEz.hfDB1tRamlMFFAXGzB753JCoBl1QhrC',NULL,'2026-10-25 14:53:39','2026-10-25 14:53:39',NULL),(24,'197607071995101001',NULL,NULL,'Julio Goncalves, S.Sos.','Statistisi Mahir BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$INMTk7DMPF1u4Q2dlx8GWuf0TJ/z4rlX7Gt.yF1LD65Y7mvWll7B6',NULL,'2026-10-25 14:53:39','2026-10-25 14:53:39',NULL),(25,'197805242001121003',NULL,NULL,'Tata Kurnia Gunawan','Statistisi Mahir BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$AwKUIY4.4bL0fMi0nZnr4OVVqUIJFKTLfgyiJo4GOh.yXi74jx3Jq',NULL,'2026-10-25 14:53:39','2026-10-25 14:53:39',NULL),(26,'198112252002121003',NULL,NULL,'Sunanto','Statistisi Mahir BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$lUuZ2.qNdVnzlG7xInuLkOOV1QuBo8Uu/HybjOjzZuFM/kS5TNh.y',NULL,'2026-10-25 14:53:40','2026-10-25 14:53:40',NULL),(27,'198706122006042002',NULL,NULL,'Anggi Alfrianti, S.E.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$Ze40n/dVSvvKF68wVUpgruXpfS7T9bi4EGavc9gX.2L.iR7SOCko6',NULL,'2026-10-25 14:53:40','2026-10-25 14:53:40',NULL),(28,'198608092010031003',NULL,NULL,'Ahmad Baihaqi, S.M.','Pranata Komputer Ahli Pertama BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$yHdq/ZUB7V5NLB2WMQa.K./U9cCmFZl282xQmtC2So1M9lf/nvl.W',NULL,'2026-10-25 14:53:40','2026-10-25 14:53:40',NULL),(29,'198412302010031001',NULL,NULL,'Oka Ahta Jumena, S.M.','Statistisi Mahir BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$J3ExjAstrvDops/N.anqWuo8.aB0RCEFvkA9IvSdpnG3Sfm.Rw8G6',NULL,'2026-10-25 14:53:40','2026-10-25 14:53:40',NULL),(30,'198201032011012007',NULL,NULL,'Anita Kartika, S.M.','Statistisi Mahir BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$a1/qyBqPO1i5Ji.5jqcS4ODVLacGMu7UHfgCd8s2XBz9dUxH4ihgy',NULL,'2026-10-25 14:53:41','2026-10-25 14:53:41',NULL),(31,'198304162011011010',NULL,NULL,'Ary Widiarto, S.M.','Statistisi Mahir BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$pAuvREHyRky6cu9KT0uyzOMhA1tfS5hcC0MQuy41DinhyifteJBVK',NULL,'2026-10-25 14:53:41','2026-10-25 14:53:41',NULL),(32,'198703212011012022',NULL,NULL,'Mega Rizki Mutmainah, A.Md.','Statistisi Mahir BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$DnAiDqqcoiX/taW1qeZFoecildd5XshQ5d/zP8neuKWX6zzViBu8W',NULL,'2026-10-25 14:53:41','2026-10-25 14:53:41',NULL),(33,'198806252011012010',NULL,NULL,'Yunira Andarini Pradiesti, A.Md.','Statistisi Mahir BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$j3VCWmnkAJgL12CE7T0nlOvp017zZSfKHrwBgopCLhgMYxLLnjGti',NULL,'2026-10-25 14:53:41','2026-10-25 14:53:41',NULL),(34,'198909272012122002',NULL,NULL,'Silvia Rahmi, S.Komp., M.E.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$r.ckTC2f8SzXYU8UyuJcCOFFeNUmxFxDfugP/gjvrOL8AXJGHmtYG',NULL,'2026-10-25 14:53:42','2026-10-25 14:53:42',NULL),(35,'199506292019032001',NULL,NULL,'Ayu Fikriyah Dewi, S.Stat.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/b','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$vnvTOLJuN8gnvXT9fZ/zh.YaYZtjhbbI6UlTQeuN7CQou9bB.oFxG',NULL,'2026-10-25 14:53:42','2026-10-25 14:53:42',NULL),(36,'197203292002121002',NULL,NULL,'Hisyam Mansur, S.E.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/a','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$gGm.lMiGDF979fSHNJ1CXO7n6JeHpj0YcYMggdwovsdqSazjcwgIC',NULL,'2026-10-25 14:53:42','2026-10-25 14:53:42',NULL),(37,'197801142006041004',NULL,NULL,'Arief Rahman, S.E.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/a','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$vza8D0OBp1Ts5A.OZDAPIuC6u62ALglluEx1NVluwlTg3NHDNuFIO',NULL,'2026-10-25 14:53:42','2026-10-25 14:53:42',NULL),(38,'199007072012121003',NULL,NULL,'Wiharto, S.M.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/a','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$RYZ.etqMFtBm3cvdjf4tMeA/zyxD7GONL5IXwWBoMFQek2.toGw0K',NULL,'2026-10-25 14:53:43','2026-10-25 14:53:43',NULL),(39,'199303022022032013',NULL,NULL,'Nurnengsih Panggabean, S.Si.','Statistisi Ahli Pertama BPS Kabupaten/Kota','III/a','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$Jx//7aPnNzLO6CYL5foNUOzzTgAv.oB5ROWuQN.b9TDiuabrWBsym',NULL,'2026-10-25 14:53:43','2026-10-25 14:53:43',NULL),(40,'199309152022031007',NULL,NULL,'Rizki Septiana Husen, A.Md','Statistisi Terampil BPS Kabupaten/Kota','II/c','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$1LLoe7OqSyezTXiLCEGhbO1qs4sm34dR1h/PS/JMCnorZ/y63x3Pu',NULL,'2026-10-25 14:53:43','2026-10-25 14:53:43',NULL),(41,'199308042022031014',NULL,NULL,'Vigano Litado, A.Md','Statistisi Terampil BPS Kabupaten/Kota','II/c','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$D0l6DLkJDLVLNA.4XXCJS.sWkbFCPPoYpJxN.8f6Gzk8aQfRevvKy',NULL,'2026-10-25 14:53:43','2026-10-25 14:53:43',NULL),(42,'198103112008011008',NULL,NULL,'Abdul Qodir','Staf BPS Kabupaten/Kota','III/a','PNS','BPS Kabupaten/Kota',NULL,'pegawai',1,'$2y$12$4fBqaqonL6hloc2sOCduAOeQH4fwKGPohVWQk/vw0O3H/y7TVOWr2',NULL,'2026-10-25 14:53:44','2026-10-25 14:53:44',NULL),(43,'197506162000032005',NULL,NULL,'Raden Candra Ningrum, M.S.E., MPP','Kepala Subbagian Umum','IV/a','PNS','Subbagian Umum',NULL,'pegawai',1,'$2y$12$Oa/SB7BQ4oUICFlTY2q40.3l3nTGDEYXGj5ZNJZW3XOw7T6eDzfFC',NULL,'2026-10-25 14:53:44','2026-10-25 14:53:44',NULL),(44,'198810242012112001',NULL,NULL,'Rini Irfani, SST, M.Si','Statistisi Ahli Pertama Subbagian Umum','III/c','PNS','Subbagian Umum',NULL,'pegawai',1,'$2y$12$mgg2Wu2WN0.obTX6m7F8fuB0nlIGPP1p6cDjgSNmCacCveSYCWjmK',NULL,'2026-10-25 14:53:44','2026-10-25 14:53:44',NULL),(45,'198702052008011003',NULL,NULL,'Ariffudin Febriyanto, S.E.','Statistisi Ahli Pertama Subbagian Umum','III/a','PNS','Subbagian Umum',NULL,'pegawai',1,'$2y$12$xzadTWBESH.kqsG.i9URdu67tdirACq/IltigZHzfprEJoZCehx7G',NULL,'2026-10-25 14:53:44','2026-10-25 14:53:44',NULL),(46,'196905101993032005',NULL,NULL,'Hening Prisawati, S.E.','Staf Subbagian Umum','III/d','PNS','Subbagian Umum',NULL,'pegawai',1,'$2y$12$3F1YSGi5M7S6/zRHzjP5o.mbdfPXwrti/nCgROKUoZUPzWsGJ9fyW',NULL,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(47,'199812272025211017',NULL,NULL,'Fajar Ramadani','Staf Subbagian Umum',NULL,'PPPK','Subbagian Umum',NULL,'pegawai',1,'$2y$12$YhX2SkCiaouMjRg01b/fQONheOQIVFD5GPIt8GJJLoqy/ZGVByMIW',NULL,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(48,'197408302025211017',NULL,NULL,'Muhamad Idrus','Staf Subbagian Umum',NULL,'PPPK','Subbagian Umum',NULL,'pegawai',1,'$2y$12$MQ/6HuGH1KnKn9zVR5Ua0.nk4u9qIF7WGrGLiCUNyrZK97/Lgqc0e',NULL,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(49,'000000000000000001',NULL,NULL,'Administrator SiKAT','Administrator Sistem',NULL,'PNS','BPS Kabupaten Cirebon',NULL,'admin',1,'$2y$12$iIlX8eE8y0PujL8KGadgxehMmureAHENCTR35eSqhkwmRk5W5dcGq',NULL,'2026-10-25 14:53:45','2026-10-25 14:53:45',NULL),(50,'user',NULL,NULL,'User Testing','Tester Fungsional',NULL,'PNS','Tim Pengujian',NULL,'pegawai',1,'$2y$12$CSl7pIHoTo0Zaowo2zGOZeFvet7yPYynZFpc.Tx2ZdXa4A7UAbT.2','bx9FFtDUV0wWXREELXi76a86jYaRzIYsRB5tuAGzKdy1ClOD64SaRL5G0Ipz','2026-10-25 15:26:21','2026-10-27 21:52:23',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-28 18:48:19
