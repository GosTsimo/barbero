-- MySQL dump 10.13  Distrib 8.0.43, for Win64 (x86_64)
--
-- Host: b8rg15mwxwynuk9q.chr7pe7iynqr.eu-west-1.rds.amazonaws.com    Database: khz2t8w7500d3kvr
-- ------------------------------------------------------
-- Server version	8.0.42

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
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

SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ '';

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `causer_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `ip_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_subject` (`subject_type`,`subject_id`),
  KEY `idx_causer` (`causer_type`,`causer_id`),
  KEY `idx_log_name` (`log_name`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,'auth',NULL,'Nouvel utilisateur inscrit','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"register\", \"timestamp\": \"2026-02-01T14:21:00.513997Z\"}','10.1.13.183','PostmanRuntime/7.51.1','success','2026-02-01 14:21:00','2026-02-01 14:21:00'),(2,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T14:21:06.393151Z\"}','10.1.13.183','PostmanRuntime/7.51.1','success','2026-02-01 14:21:06','2026-02-01 14:21:06'),(3,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T14:22:54.939888Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 14:22:54','2026-02-01 14:22:54'),(4,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T14:24:06.185731Z\"}','10.1.28.183','PostmanRuntime/7.51.1','success','2026-02-01 14:24:06','2026-02-01 14:24:06'),(5,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T14:25:24.310947Z\"}','10.1.7.161','PostmanRuntime/7.51.1','success','2026-02-01 14:25:24','2026-02-01 14:25:24'),(6,'auth',NULL,'Déconnexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"logout\", \"timestamp\": \"2026-02-01T14:29:43.451101Z\"}','10.1.6.45','PostmanRuntime/7.51.1','success','2026-02-01 14:29:43','2026-02-01 14:29:43'),(7,'auth',NULL,'Nouvel utilisateur inscrit','App\\Models\\User',2,'App\\Models\\User',2,'{\"action\": \"register\", \"timestamp\": \"2026-02-01T14:38:55.300636Z\"}','10.1.12.243','PostmanRuntime/7.51.1','success','2026-02-01 14:38:55','2026-02-01 14:38:55'),(8,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T16:26:45.641648Z\"}','10.1.4.179','PostmanRuntime/7.51.1','success','2026-02-01 16:26:45','2026-02-01 16:26:45'),(9,'auth',NULL,'Consultation des sessions actives','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_sessions\", \"timestamp\": \"2026-02-01T16:26:59.344042Z\"}','10.1.4.179','PostmanRuntime/7.51.1','success','2026-02-01 16:26:59','2026-02-01 16:26:59'),(10,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T16:29:48.440741Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:29:48','2026-02-01 16:29:48'),(11,'auth',NULL,'Consultation des sessions actives','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_sessions\", \"timestamp\": \"2026-02-01T16:29:53.811633Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:29:53','2026-02-01 16:29:53'),(12,'auth',NULL,'Toutes les autres sessions (1) ont été terminées','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"terminate_all_sessions\", \"timestamp\": \"2026-02-01T16:30:20.408347Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:30:20','2026-02-01 16:30:20'),(13,'auth',NULL,'Consultation des sessions actives','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_sessions\", \"timestamp\": \"2026-02-01T16:30:26.954333Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:30:26','2026-02-01 16:30:26'),(14,'auth',NULL,'Toutes les autres sessions (0) ont été terminées','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"terminate_all_sessions\", \"timestamp\": \"2026-02-01T16:31:00.277901Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:31:00','2026-02-01 16:31:00'),(15,'auth',NULL,'Consultation des sessions actives','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_sessions\", \"timestamp\": \"2026-02-01T16:31:08.548646Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:31:08','2026-02-01 16:31:08'),(16,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T16:31:17.580464Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:31:17','2026-02-01 16:31:17'),(17,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T16:31:18.770515Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:31:18','2026-02-01 16:31:18'),(18,'auth',NULL,'Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T16:31:19.726838Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:31:19','2026-02-01 16:31:19'),(19,'auth',NULL,'Consultation des sessions actives','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_sessions\", \"timestamp\": \"2026-02-01T16:31:22.138708Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:31:22','2026-02-01 16:31:22'),(20,'auth',NULL,'Toutes les autres sessions (3) ont été terminées','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"terminate_all_sessions\", \"timestamp\": \"2026-02-01T16:31:28.785202Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:31:28','2026-02-01 16:31:28'),(21,'auth',NULL,'Consultation des sessions actives','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_sessions\", \"timestamp\": \"2026-02-01T16:31:33.658044Z\"}','10.1.46.217','PostmanRuntime/7.51.1','success','2026-02-01 16:31:33','2026-02-01 16:31:33'),(22,'auth',NULL,'Consultation de la liste des appareils','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_devices\", \"timestamp\": \"2026-02-01T16:41:52.679554Z\"}','10.1.26.126','PostmanRuntime/7.51.1','success','2026-02-01 16:41:52','2026-02-01 16:41:52'),(23,'auth',NULL,'Nouvel appareil enregistré: android','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"register_device\", \"timestamp\": \"2026-02-01T16:44:09.611164Z\"}','10.1.47.177','PostmanRuntime/7.51.1','success','2026-02-01 16:44:09','2026-02-01 16:44:09'),(24,'auth',NULL,'Consultation de la liste des appareils','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_devices\", \"timestamp\": \"2026-02-01T16:44:29.674306Z\"}','10.1.47.177','PostmanRuntime/7.51.1','success','2026-02-01 16:44:29','2026-02-01 16:44:29'),(25,'auth',NULL,'Consultation de la liste des appareils','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_devices\", \"timestamp\": \"2026-02-01T16:49:18.420771Z\"}','10.1.23.122','PostmanRuntime/7.51.1','success','2026-02-01 16:49:18','2026-02-01 16:49:18'),(26,'auth',NULL,'Appareil dés-enregistré: android','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"unregister_device\", \"timestamp\": \"2026-02-01T16:52:53.746348Z\"}','10.1.26.126','PostmanRuntime/7.51.1','success','2026-02-01 16:52:53','2026-02-01 16:52:53'),(27,'auth',NULL,'Consultation de la liste des appareils','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"view_devices\", \"timestamp\": \"2026-02-01T16:53:08.869905Z\"}','10.1.26.126','PostmanRuntime/7.51.1','success','2026-02-01 16:53:08','2026-02-01 16:53:08'),(28,'client',NULL,'Profil mis à jour','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"update_profile\"}','10.1.5.36','PostmanRuntime/7.51.1','success','2026-02-01 17:17:41',NULL),(29,'client',NULL,'Profil mis à jour','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"update_profile\"}','10.1.5.36','PostmanRuntime/7.51.1','success','2026-02-01 17:18:29',NULL),(30,'client',NULL,'Profil mis à jour','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"update_profile\"}','10.1.32.179','PostmanRuntime/7.51.1','success','2026-02-01 17:20:13',NULL),(31,'client',NULL,'Profil mis à jour','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"update_profile\"}','10.1.32.179','PostmanRuntime/7.51.1','success','2026-02-01 17:20:25',NULL),(32,'client',NULL,'Profil mis à jour','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"update_profile\"}','10.1.32.179','PostmanRuntime/7.51.1','success','2026-02-01 17:25:09',NULL),(33,'client',NULL,'Profil de cheveux mis à jour','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"update_hair_profile\"}','10.1.4.179','PostmanRuntime/7.51.1','success','2026-02-01 19:26:48',NULL),(34,'client',NULL,'Paramètres de tondeuse mis à jour','App\\Models\\User',1,'App\\Models\\User',1,'{\"action\": \"update_clipper_settings\"}','10.1.4.179','PostmanRuntime/7.51.1','success','2026-02-01 19:28:17',NULL),(35,'auth',NULL,'Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,'{\"action\": \"login\", \"timestamp\": \"2026-02-01T19:56:21.493814Z\"}','10.1.4.179','PostmanRuntime/7.51.1','success','2026-02-01 19:56:21','2026-02-01 19:56:21');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `analytics_events`
--

DROP TABLE IF EXISTS `analytics_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `analytics_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `event_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_data` json DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_event_name` (`event_name`),
  KEY `idx_user_event` (`user_id`,`event_name`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `fk_analytics_events_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `analytics_events`
--

LOCK TABLES `analytics_events` WRITE;
/*!40000 ALTER TABLE `analytics_events` DISABLE KEYS */;
/*!40000 ALTER TABLE `analytics_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `app_versions`
--

DROP TABLE IF EXISTS `app_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform` enum('ios','android','web') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `build_number` int NOT NULL,
  `min_supported_version` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `force_update` tinyint(1) DEFAULT '0',
  `release_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `download_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `released_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_platform_version` (`platform`,`version`),
  KEY `idx_platform_active` (`platform`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `app_versions`
--

LOCK TABLES `app_versions` WRITE;
/*!40000 ALTER TABLE `app_versions` DISABLE KEYS */;
/*!40000 ALTER TABLE `app_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned DEFAULT NULL COMMENT 'User who performed the action',
  `table_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Table where action occurred',
  `record_id` bigint unsigned DEFAULT NULL COMMENT 'ID of the affected record',
  `action` enum('create','update','delete','restore','export','import') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of action performed',
  `old_values` json DEFAULT NULL COMMENT 'Previous values of the record',
  `new_values` json DEFAULT NULL COMMENT 'New values of the record',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Human-readable description of changes',
  `ip_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'IP address of the user',
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'User agent string',
  `change_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reason for the change (if provided)',
  `additional_metadata` json DEFAULT NULL COMMENT 'Additional context data',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the action occurred',
  PRIMARY KEY (`id`),
  KEY `audit_logs_table_name_record_id_index` (`table_name`,`record_id`),
  KEY `audit_logs_table_name_action_index` (`table_name`,`action`),
  KEY `audit_logs_id_user_created_at_index` (`id_user`,`created_at`),
  KEY `audit_logs_table_name_index` (`table_name`),
  KEY `audit_logs_action_index` (`action`),
  KEY `audit_logs_ip_address_index` (`ip_address`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,NULL,'users',NULL,'update',NULL,NULL,'Failed login attempt','10.1.32.179','PostmanRuntime/7.51.1',NULL,'{\"identifier\": \"user_33612345679_1769952724@barbero.local\", \"ip_address\": \"10.1.32.179\"}','2026-02-01 14:19:23'),(2,NULL,'users',NULL,'update',NULL,NULL,'Failed login attempt','10.1.13.183','PostmanRuntime/7.51.1',NULL,'{\"identifier\": \"+33612345683\", \"ip_address\": \"10.1.13.183\"}','2026-02-01 14:20:34'),(3,NULL,'users',NULL,'update',NULL,NULL,'Failed login attempt','10.1.13.183','PostmanRuntime/7.51.1',NULL,'{\"identifier\": \"+33612345683\", \"ip_address\": \"10.1.13.183\"}','2026-02-01 14:20:36'),(4,NULL,'users',NULL,'update',NULL,NULL,'Failed login attempt','10.1.13.183','PostmanRuntime/7.51.1',NULL,'{\"identifier\": \"+33612345683\", \"ip_address\": \"10.1.13.183\"}','2026-02-01 14:20:54'),(5,1,'users',1,'create',NULL,NULL,'User registration','10.1.13.183','PostmanRuntime/7.51.1',NULL,'{\"email\": \"user_33612345683_1769955660@barbero.local\", \"phone_number\": \"+33612345683\"}','2026-02-01 14:21:00'),(6,1,'users',1,'update',NULL,NULL,'User login successful','10.1.13.183','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 14:21:06'),(7,1,'users',1,'update',NULL,NULL,'User login successful','10.1.46.217','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 14:22:54'),(8,1,'users',1,'update',NULL,NULL,'User login successful','10.1.28.183','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 14:24:06'),(9,1,'users',1,'update',NULL,NULL,'User login successful','10.1.7.161','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 14:25:24'),(10,1,'users',1,'update',NULL,NULL,'User logout','10.1.6.45','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 14:29:43'),(11,2,'users',2,'create',NULL,NULL,'User registration','10.1.12.243','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"phone_number\": \"+33612345682\"}','2026-02-01 14:38:55'),(12,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.29.160','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.29.160\"}','2026-02-01 14:53:13'),(13,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.5.36','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.5.36\"}','2026-02-01 15:00:12'),(14,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.20.153','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.20.153\"}','2026-02-01 15:01:57'),(15,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.34.34','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.34.34\"}','2026-02-01 15:04:28'),(16,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.34.34','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.34.34\"}','2026-02-01 15:04:57'),(17,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.18.177','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.18.177\"}','2026-02-01 15:07:31'),(18,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.18.177','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.18.177\"}','2026-02-01 15:07:51'),(19,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.18.177','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.18.177\"}','2026-02-01 15:08:05'),(20,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.15.206','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.15.206\"}','2026-02-01 15:09:22'),(21,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.39.162','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.39.162\"}','2026-02-01 15:11:07'),(22,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.39.162','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.39.162\"}','2026-02-01 15:11:59'),(23,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.28.183','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.28.183\"}','2026-02-01 15:14:53'),(24,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.39.162','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.39.162\"}','2026-02-01 15:16:00'),(25,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.13.183','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.13.183\"}','2026-02-01 15:18:18'),(26,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.20.153','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.20.153\"}','2026-02-01 15:19:36'),(27,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.5.36','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.5.36\"}','2026-02-01 15:20:50'),(28,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.4.179','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.4.179\"}','2026-02-01 15:24:11'),(29,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.4.179','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.4.179\"}','2026-02-01 15:24:29'),(30,2,'users',2,'create',NULL,NULL,'Password reset requested','10.1.6.45','PostmanRuntime/7.51.1',NULL,'{\"email\": \"medmed.oundir@gmail.com\", \"ip_address\": \"10.1.6.45\"}','2026-02-01 15:26:20'),(31,1,'users',1,'update',NULL,NULL,'User login successful','10.1.4.179','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 16:26:45'),(32,1,'users',1,'update',NULL,NULL,'User login successful','10.1.46.217','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 16:29:48'),(33,1,'users',1,'delete',NULL,NULL,'All other sessions terminated','10.1.46.217','PostmanRuntime/7.51.1',NULL,'{\"ip_address\": \"10.1.46.217\", \"terminated_count\": 1}','2026-02-01 16:30:20'),(34,1,'users',1,'delete',NULL,NULL,'All other sessions terminated','10.1.46.217','PostmanRuntime/7.51.1',NULL,'{\"ip_address\": \"10.1.46.217\", \"terminated_count\": 0}','2026-02-01 16:31:00'),(35,1,'users',1,'update',NULL,NULL,'User login successful','10.1.46.217','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 16:31:17'),(36,1,'users',1,'update',NULL,NULL,'User login successful','10.1.46.217','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 16:31:18'),(37,1,'users',1,'update',NULL,NULL,'User login successful','10.1.46.217','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 16:31:19'),(38,1,'users',1,'delete',NULL,NULL,'All other sessions terminated','10.1.46.217','PostmanRuntime/7.51.1',NULL,'{\"ip_address\": \"10.1.46.217\", \"terminated_count\": 3}','2026-02-01 16:31:28'),(39,1,'users',1,'create',NULL,NULL,'Device registered','10.1.47.177','PostmanRuntime/7.51.1',NULL,'{\"device_id\": \"device-123\", \"ip_address\": \"10.1.47.177\", \"device_type\": \"android\"}','2026-02-01 16:44:09'),(40,1,'users',1,'delete',NULL,NULL,'Device unregistered','10.1.26.126','PostmanRuntime/7.51.1',NULL,'{\"device_id\": \"device-123\", \"ip_address\": \"10.1.26.126\", \"device_type\": \"android\"}','2026-02-01 16:52:53'),(41,1,'users',1,'update',NULL,NULL,'Profile updated','10.1.5.36','PostmanRuntime/7.51.1',NULL,'{\"fields\": [\"name\", \"phone_number\", \"gender\", \"date_of_birth\", \"preferred_service\"], \"ip_address\": \"10.1.5.36\"}','2026-02-01 17:17:41'),(42,1,'users',1,'update',NULL,NULL,'Profile updated','10.1.5.36','PostmanRuntime/7.51.1',NULL,'{\"fields\": [\"name\", \"phone_number\", \"gender\", \"date_of_birth\", \"preferred_service\"], \"ip_address\": \"10.1.5.36\"}','2026-02-01 17:18:29'),(43,1,'users',1,'update',NULL,NULL,'Profile updated','10.1.32.179','PostmanRuntime/7.51.1',NULL,'{\"fields\": [\"name\", \"phone_number\", \"gender\", \"date_of_birth\", \"preferred_service\"], \"ip_address\": \"10.1.32.179\"}','2026-02-01 17:20:13'),(44,1,'users',1,'update',NULL,NULL,'Profile updated','10.1.32.179','PostmanRuntime/7.51.1',NULL,'{\"fields\": [\"name\", \"phone_number\", \"gender\", \"date_of_birth\", \"preferred_service\"], \"ip_address\": \"10.1.32.179\"}','2026-02-01 17:20:25'),(45,1,'users',1,'update',NULL,NULL,'Profile updated','10.1.32.179','PostmanRuntime/7.51.1',NULL,'{\"fields\": [\"name\", \"phone_number\", \"gender\", \"date_of_birth\", \"preferred_service\"], \"ip_address\": \"10.1.32.179\"}','2026-02-01 17:25:09'),(46,1,'users',1,'update',NULL,NULL,'Hair profile updated','10.1.4.179','PostmanRuntime/7.51.1',NULL,'{\"fields\": [\"hair_type\", \"hair_color\", \"hair_texture\", \"hair_density\", \"hair_length\", \"scalp_condition\", \"allergies\", \"preferences\"], \"ip_address\": \"10.1.4.179\"}','2026-02-01 19:26:48'),(47,1,'users',1,'update',NULL,NULL,'Clipper settings updated','10.1.4.179','PostmanRuntime/7.51.1',NULL,'{\"fields\": [\"preferred_clipper_size\", \"clipper_fade_style\", \"beard_style\", \"beard_length\", \"preferred_edge_style\", \"line_up_preference\", \"sensitive_areas\", \"special_instructions\"], \"ip_address\": \"10.1.4.179\"}','2026-02-01 19:28:17'),(48,NULL,'users',NULL,'update',NULL,NULL,'Failed login attempt','10.1.4.179','PostmanRuntime/7.51.1',NULL,'{\"identifier\": \"+33612345683\", \"ip_address\": \"10.1.4.179\"}','2026-02-01 19:56:03'),(49,2,'users',2,'update',NULL,NULL,'User login successful','10.1.4.179','PostmanRuntime/7.51.1',NULL,'[]','2026-02-01 19:56:21');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barber_availabilities`
--

DROP TABLE IF EXISTS `barber_availabilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barber_availabilities` (
  `id_barber_availability` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_barber` bigint unsigned NOT NULL,
  `day_of_week` tinyint unsigned NOT NULL COMMENT '0=Sunday, 1=Monday, ..., 6=Saturday',
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barber_availability`),
  UNIQUE KEY `uq_barber_day` (`id_barber`,`day_of_week`),
  KEY `fk_barber_availabilities_barbers_idx` (`id_barber`),
  CONSTRAINT `fk_barber_availabilities_barbers` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barber_availabilities`
--

LOCK TABLES `barber_availabilities` WRITE;
/*!40000 ALTER TABLE `barber_availabilities` DISABLE KEYS */;
/*!40000 ALTER TABLE `barber_availabilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barber_bank_accounts`
--

DROP TABLE IF EXISTS `barber_bank_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barber_bank_accounts` (
  `id_account` bigint unsigned NOT NULL AUTO_INCREMENT,
  `barber_id` bigint unsigned NOT NULL,
  `account_holder_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Numéro de compte chiffré',
  `iban` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'IBAN si applicable',
  `swift_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Code SWIFT',
  `account_type` enum('checking','savings','business') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'checking',
  `is_primary` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Compte principal pour les virements',
  `is_verified` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Compte vérifié',
  `verified_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_account`),
  KEY `barber_bank_accounts_barber_id_index` (`barber_id`),
  KEY `barber_bank_accounts_is_primary_index` (`is_primary`),
  CONSTRAINT `barber_bank_accounts_barber_id_foreign` FOREIGN KEY (`barber_id`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE,
  CONSTRAINT `chk_barber_bank_accounts_is_primary` CHECK ((`is_primary` in (0,1))),
  CONSTRAINT `chk_barber_bank_accounts_is_verified` CHECK ((`is_verified` in (0,1)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barber_bank_accounts`
--

LOCK TABLES `barber_bank_accounts` WRITE;
/*!40000 ALTER TABLE `barber_bank_accounts` DISABLE KEYS */;
/*!40000 ALTER TABLE `barber_bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barber_earnings`
--

DROP TABLE IF EXISTS `barber_earnings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barber_earnings` (
  `id_earnings` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_barber` bigint unsigned NOT NULL,
  `id_res_service` bigint unsigned NOT NULL,
  `payment_id` bigint unsigned DEFAULT NULL COMMENT 'Lien vers le paiement effectué',
  `commission_rate` decimal(5,2) NOT NULL,
  `amount_earned` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_date` date DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL COMMENT 'Date du traitement du paiement',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_earnings`),
  UNIQUE KEY `id_earnings_UNIQUE` (`id_earnings`),
  KEY `fk_barber_earnings_barbers_idx` (`id_barber`),
  KEY `fk_barber_earnings_reservation_services_idx` (`id_res_service`),
  KEY `idx_status` (`status`),
  KEY `idx_payment_date` (`payment_date`),
  KEY `barber_earnings_payment_id_index` (`payment_id`),
  KEY `barber_earnings_processed_at_index` (`processed_at`),
  CONSTRAINT `barber_earnings_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_barber_earnings_barbers` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_barber_earnings_reservation_services` FOREIGN KEY (`id_res_service`) REFERENCES `reservation_service_items` (`id_res_service`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barber_earnings`
--

LOCK TABLES `barber_earnings` WRITE;
/*!40000 ALTER TABLE `barber_earnings` DISABLE KEYS */;
/*!40000 ALTER TABLE `barber_earnings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barber_holidays`
--

DROP TABLE IF EXISTS `barber_holidays`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barber_holidays` (
  `id_barber_holiday` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_barber` bigint unsigned NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_barber_holiday`),
  KEY `barber_holidays_id_barber_index` (`id_barber`),
  KEY `barber_holidays_start_date_index` (`start_date`),
  KEY `barber_holidays_end_date_index` (`end_date`),
  CONSTRAINT `barber_holidays_id_barber_foreign` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barber_holidays`
--

LOCK TABLES `barber_holidays` WRITE;
/*!40000 ALTER TABLE `barber_holidays` DISABLE KEYS */;
/*!40000 ALTER TABLE `barber_holidays` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barber_services`
--

DROP TABLE IF EXISTS `barber_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barber_services` (
  `id_barber` bigint unsigned NOT NULL,
  `id_service` bigint unsigned NOT NULL,
  `rating` decimal(3,2) DEFAULT NULL,
  `review_count` int unsigned NOT NULL DEFAULT '0',
  `is_preferred` tinyint(1) NOT NULL DEFAULT '0',
  `proficiency_level` enum('junior','regular','senior','expert') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regular',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barber`,`id_service`),
  KEY `fk_barber_services_services_idx` (`id_service`),
  KEY `fk_barber_services_barbers_idx` (`id_barber`),
  KEY `idx_is_preferred` (`is_preferred`),
  CONSTRAINT `fk_barber_services_barbers` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_barber_services_services` FOREIGN KEY (`id_service`) REFERENCES `services` (`id_service`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barber_services`
--

LOCK TABLES `barber_services` WRITE;
/*!40000 ALTER TABLE `barber_services` DISABLE KEYS */;
/*!40000 ALTER TABLE `barber_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barber_specializations`
--

DROP TABLE IF EXISTS `barber_specializations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barber_specializations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `barber_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de la spécialité',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `experience_years` int DEFAULT NULL COMMENT 'Années d''expérience dans cette spécialité',
  `is_certified` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Certification ou formation suivie',
  `certification_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certification_date` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'À afficher en évidence',
  `display_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `barber_specializations_barber_id_index` (`barber_id`),
  KEY `barber_specializations_is_featured_index` (`is_featured`),
  KEY `barber_specializations_is_active_index` (`is_active`),
  CONSTRAINT `barber_specializations_barber_id_foreign` FOREIGN KEY (`barber_id`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barber_specializations`
--

LOCK TABLES `barber_specializations` WRITE;
/*!40000 ALTER TABLE `barber_specializations` DISABLE KEYS */;
/*!40000 ALTER TABLE `barber_specializations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barbers`
--

DROP TABLE IF EXISTS `barbers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barbers` (
  `id_barber` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `id_salon` bigint unsigned NOT NULL,
  `years_of_experience` int DEFAULT NULL,
  `biography` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `specialization` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `average_rating` decimal(3,2) NOT NULL DEFAULT '0.00',
  `number_of_reviews` int NOT NULL DEFAULT '0',
  `status` enum('active','inactive','on_leave') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_owner` tinyint(1) NOT NULL DEFAULT '0',
  `qr_code_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT '70.00',
  `max_daily_appointments` int NOT NULL DEFAULT '10',
  `min_booking_delay_hours` int NOT NULL DEFAULT '24',
  `walk_in_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `daily_objective_amount` decimal(10,2) NOT NULL DEFAULT '2000.00' COMMENT 'Daily revenue objective for the barber',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_barber`),
  UNIQUE KEY `id_barber_UNIQUE` (`id_barber`),
  UNIQUE KEY `id_user_UNIQUE` (`id_user`),
  KEY `fk_barbers_users_idx` (`id_user`),
  KEY `fk_barbers_salons_idx` (`id_salon`),
  KEY `idx_status` (`status`),
  KEY `idx_salon_status` (`id_salon`,`status`),
  CONSTRAINT `fk_barbers_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_barbers_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_barbers_booking_delay` CHECK ((`min_booking_delay_hours` >= 0)),
  CONSTRAINT `chk_barbers_commission` CHECK (((`commission_rate` > 0) and (`commission_rate` <= 100))),
  CONSTRAINT `chk_barbers_daily_objective` CHECK ((`daily_objective_amount` >= 0)),
  CONSTRAINT `chk_barbers_experience` CHECK ((`years_of_experience` >= 0)),
  CONSTRAINT `chk_barbers_max_daily` CHECK ((`max_daily_appointments` > 0)),
  CONSTRAINT `chk_barbers_rating` CHECK (((`average_rating` >= 0) and (`average_rating` <= 5))),
  CONSTRAINT `chk_barbers_reviews` CHECK ((`number_of_reviews` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barbers`
--

LOCK TABLES `barbers` WRITE;
/*!40000 ALTER TABLE `barbers` DISABLE KEYS */;
/*!40000 ALTER TABLE `barbers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blocked_times`
--

DROP TABLE IF EXISTS `blocked_times`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blocked_times` (
  `id_block` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_barber` bigint unsigned NOT NULL,
  `block_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `reason` enum('vacation','sick','training','personal','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_block`),
  UNIQUE KEY `uq_barber_datetime` (`id_barber`,`block_date`,`start_time`),
  KEY `fk_blocked_times_barbers_idx` (`id_barber`),
  KEY `idx_block_date` (`block_date`),
  CONSTRAINT `fk_blocked_times_barbers` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blocked_times`
--

LOCK TABLES `blocked_times` WRITE;
/*!40000 ALTER TABLE `blocked_times` DISABLE KEYS */;
/*!40000 ALTER TABLE `blocked_times` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_metrics`
--

DROP TABLE IF EXISTS `business_metrics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `business_metrics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_salon` bigint unsigned NOT NULL COMMENT 'Reference to salon',
  `metric_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of metric: revenue, bookings, clients, services, ratings, etc.',
  `period` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Period: daily, weekly, monthly, yearly',
  `period_start` date NOT NULL COMMENT 'Start date of the period',
  `period_end` date NOT NULL COMMENT 'End date of the period',
  `metric_value` decimal(15,2) NOT NULL COMMENT 'The metric value',
  `previous_period_value` decimal(15,2) DEFAULT NULL COMMENT 'Value from previous period for comparison',
  `percentage_change` decimal(8,2) DEFAULT NULL COMMENT 'Percentage change from previous period',
  `booking_count` int DEFAULT NULL COMMENT 'Number of bookings',
  `completed_count` int DEFAULT NULL COMMENT 'Number of completed bookings',
  `cancelled_count` int DEFAULT NULL COMMENT 'Number of cancelled bookings',
  `no_show_count` int DEFAULT NULL COMMENT 'Number of no-shows',
  `unique_clients` int DEFAULT NULL COMMENT 'Number of unique clients',
  `average_booking_value` decimal(10,2) DEFAULT NULL COMMENT 'Average booking value',
  `average_rating` decimal(3,2) DEFAULT NULL COMMENT 'Average rating',
  `total_reviews` int DEFAULT NULL COMMENT 'Total reviews count',
  `top_services` json DEFAULT NULL COMMENT 'Top 5 most booked services',
  `top_barbers` json DEFAULT NULL COMMENT 'Top 5 barbers by bookings',
  `additional_metrics` json DEFAULT NULL COMMENT 'Additional custom metrics in JSON format',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `business_metrics_id_salon_metric_type_index` (`id_salon`,`metric_type`),
  KEY `business_metrics_id_salon_period_period_start_index` (`id_salon`,`period`,`period_start`),
  KEY `business_metrics_metric_type_index` (`metric_type`),
  KEY `business_metrics_period_start_index` (`period_start`),
  KEY `business_metrics_created_at_index` (`created_at`),
  CONSTRAINT `business_metrics_id_salon_foreign` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_metrics`
--

LOCK TABLES `business_metrics` WRITE;
/*!40000 ALTER TABLE `business_metrics` DISABLE KEYS */;
/*!40000 ALTER TABLE `business_metrics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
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
-- Table structure for table `client_gallery`
--

DROP TABLE IF EXISTS `client_gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client_gallery` (
  `id_gallery` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_client` bigint unsigned NOT NULL,
  `id_reservation` bigint unsigned DEFAULT NULL,
  `id_barber` bigint unsigned DEFAULT NULL,
  `image_url` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_url` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `hair_length` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hair_style` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `beard_style` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clipper_settings` json DEFAULT NULL,
  `is_shared_with_barbers` tinyint(1) NOT NULL DEFAULT '0',
  `is_favorite` tinyint(1) NOT NULL DEFAULT '0',
  `view_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_gallery`),
  KEY `fk_client_gallery_clients_idx` (`id_client`),
  KEY `fk_client_gallery_reservations_idx` (`id_reservation`),
  KEY `fk_client_gallery_barbers_idx` (`id_barber`),
  KEY `idx_is_shared` (`is_shared_with_barbers`),
  KEY `idx_is_favorite` (`is_favorite`),
  KEY `idx_created_at` (`created_at` DESC),
  CONSTRAINT `fk_client_gallery_barbers` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_client_gallery_clients` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id_clients`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_client_gallery_reservations` FOREIGN KEY (`id_reservation`) REFERENCES `reservations` (`id_reservation`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_gallery`
--

LOCK TABLES `client_gallery` WRITE;
/*!40000 ALTER TABLE `client_gallery` DISABLE KEYS */;
/*!40000 ALTER TABLE `client_gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_subscriptions`
--

DROP TABLE IF EXISTS `client_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client_subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL COMMENT 'Reference to user/client',
  `id_salon` bigint unsigned NOT NULL COMMENT 'Reference to salon',
  `subscription_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of subscription: basic, premium, vip, unlimited',
  `status` enum('active','paused','cancelled','expired','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `price_per_month` decimal(10,2) NOT NULL COMMENT 'Monthly subscription price',
  `included_services` int NOT NULL DEFAULT '0' COMMENT 'Number of included services per month',
  `used_services` int NOT NULL DEFAULT '0' COMMENT 'Number of services used so far',
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Discount percentage applied',
  `start_date` date NOT NULL COMMENT 'Subscription start date',
  `end_date` date DEFAULT NULL COMMENT 'Subscription end date',
  `next_billing_date` date DEFAULT NULL COMMENT 'Next billing date',
  `auto_renew` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Auto-renew subscription',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_subscriptions_id_user_status_index` (`id_user`,`status`),
  KEY `client_subscriptions_id_salon_status_index` (`id_salon`,`status`),
  KEY `client_subscriptions_next_billing_date_index` (`next_billing_date`),
  KEY `client_subscriptions_created_at_index` (`created_at`),
  KEY `client_subscriptions_subscription_type_index` (`subscription_type`),
  KEY `client_subscriptions_status_index` (`status`),
  CONSTRAINT `client_subscriptions_id_salon_foreign` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE,
  CONSTRAINT `client_subscriptions_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_subscriptions`
--

LOCK TABLES `client_subscriptions` WRITE;
/*!40000 ALTER TABLE `client_subscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `client_subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id_clients` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned DEFAULT NULL,
  `is_guest` tinyint(1) NOT NULL DEFAULT '0',
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_created_at` timestamp NULL DEFAULT NULL,
  `hair_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `beard_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferences` json DEFAULT NULL,
  `profile_picture_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `preferred_service` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `total_spent` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_vip` tinyint(1) NOT NULL DEFAULT '0',
  `number_of_visits` int NOT NULL DEFAULT '0',
  `last_visit_date` date DEFAULT NULL,
  `referral_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referrals_count` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_clients`),
  UNIQUE KEY `id_clients_UNIQUE` (`id_clients`),
  KEY `fk_clients_users_idx` (`id_user`),
  KEY `idx_is_vip` (`is_vip`),
  KEY `idx_city` (`city`),
  KEY `clients_is_guest_index` (`is_guest`),
  KEY `clients_guest_phone_index` (`guest_phone`),
  CONSTRAINT `fk_clients_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,1,0,'male',NULL,NULL,'Afro','Full Beard','{\"language\": \"FR\", \"allergies\": \"None\", \"hair_type\": null, \"beard_type\": null, \"hair_color\": \"Black\", \"beard_style\": \"full_beard\", \"hair_length\": \"medium\", \"beard_length\": \"medium\", \"hair_density\": \"thick\", \"hair_texture\": \"coily\", \"scalp_condition\": \"normal\", \"sensitive_areas\": \"Neck and behind ears\", \"hair_preferences\": \"Préfère une coupe courte avec dégradé\", \"clipper_fade_style\": \"skin_fade\", \"line_up_preference\": \"yes\", \"preferred_edge_style\": \"sharp\", \"special_instructions\": \"Garder les côtés courts avec dégradé progressif\", \"preferred_clipper_size\": \"#2\"}',NULL,'1990-01-15','Coupe + barbe',NULL,NULL,NULL,NULL,NULL,0.00,0,0,NULL,'4DFFEFCF',0),(2,2,0,NULL,NULL,NULL,NULL,NULL,'{\"language\": \"FR\", \"hair_type\": null, \"beard_type\": null}',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,0,0,NULL,'6C6D2A59',0);
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conversations`
--

DROP TABLE IF EXISTS `conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `conversations` (
  `id_conversation` bigint unsigned NOT NULL AUTO_INCREMENT,
  `participant_one` bigint unsigned NOT NULL,
  `participant_two` bigint unsigned NOT NULL,
  `last_message_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `unread_count_one` int NOT NULL DEFAULT '0',
  `unread_count_two` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_conversation`),
  UNIQUE KEY `uq_participants` (`participant_one`,`participant_two`),
  KEY `fk_conversations_user_one_idx` (`participant_one`),
  KEY `fk_conversations_user_two_idx` (`participant_two`),
  KEY `idx_last_message` (`last_message_at` DESC),
  CONSTRAINT `fk_conversations_user_one` FOREIGN KEY (`participant_one`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_conversations_user_two` FOREIGN KEY (`participant_two`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conversations`
--

LOCK TABLES `conversations` WRITE;
/*!40000 ALTER TABLE `conversations` DISABLE KEYS */;
/*!40000 ALTER TABLE `conversations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `data_retention_policies`
--

DROP TABLE IF EXISTS `data_retention_policies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `data_retention_policies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_salon` bigint unsigned DEFAULT NULL COMMENT 'Salon this policy applies to (null = global)',
  `entity_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of entity: users, clients, reservations, payments, reviews, logs, etc.',
  `retention_period_days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Number of days to retain data (null = indefinite)',
  `deletion_method` enum('soft_delete','hard_delete','anonymize','archive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'soft_delete' COMMENT 'How to handle expired data',
  `trigger_event` enum('last_activity','created_date','end_date','manual') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'last_activity' COMMENT 'When to start counting retention period',
  `exception_criteria` json DEFAULT NULL COMMENT 'Conditions where retention does not apply (e.g., legal hold)',
  `anonymization_rules` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'SQL-like rules for anonymization if deletion_method is anonymize',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL COMMENT 'User who created this policy',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Notes about compliance rationale',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `data_retention_policies_id_salon_entity_type_unique` (`id_salon`,`entity_type`),
  KEY `data_retention_policies_created_by_foreign` (`created_by`),
  KEY `data_retention_policies_id_salon_entity_type_index` (`id_salon`,`entity_type`),
  KEY `data_retention_policies_is_active_entity_type_index` (`is_active`,`entity_type`),
  KEY `data_retention_policies_entity_type_index` (`entity_type`),
  KEY `data_retention_policies_is_active_index` (`is_active`),
  CONSTRAINT `data_retention_policies_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id_user`) ON DELETE SET NULL,
  CONSTRAINT `data_retention_policies_id_salon_foreign` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `data_retention_policies`
--

LOCK TABLES `data_retention_policies` WRITE;
/*!40000 ALTER TABLE `data_retention_policies` DISABLE KEYS */;
/*!40000 ALTER TABLE `data_retention_policies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flash_promos`
--

DROP TABLE IF EXISTS `flash_promos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flash_promos` (
  `id_flash_promo` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_barber` bigint unsigned NOT NULL,
  `discount_percentage` int NOT NULL,
  `services` json DEFAULT NULL,
  `client_ids` json DEFAULT NULL,
  `is_bulk_promo` tinyint(1) NOT NULL DEFAULT '0',
  `valid_until` date NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive','expired') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_flash_promo`),
  KEY `flash_promos_id_barber_index` (`id_barber`),
  CONSTRAINT `flash_promos_id_barber_foreign` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flash_promos`
--

LOCK TABLES `flash_promos` WRITE;
/*!40000 ALTER TABLE `flash_promos` DISABLE KEYS */;
/*!40000 ALTER TABLE `flash_promos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory` (
  `id_inventory` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_product` bigint unsigned NOT NULL,
  `id_salon` bigint unsigned NOT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `low_stock_threshold` int NOT NULL DEFAULT '5',
  `reorder_quantity` int NOT NULL DEFAULT '10',
  `last_restocked` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_inventory`),
  UNIQUE KEY `uq_product_salon` (`id_product`,`id_salon`),
  KEY `fk_inventory_products_idx` (`id_product`),
  KEY `fk_inventory_salons_idx` (`id_salon`),
  KEY `idx_low_stock` (`quantity`),
  CONSTRAINT `fk_inventory_products` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_inventory_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_orders`
--

DROP TABLE IF EXISTS `inventory_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_orders` (
  `id_order` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_supplier` bigint unsigned NOT NULL,
  `id_salon` bigint unsigned NOT NULL,
  `order_date` datetime NOT NULL,
  `status` enum('pending','received','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_order`),
  KEY `inventory_orders_id_supplier_foreign` (`id_supplier`),
  CONSTRAINT `inventory_orders_id_supplier_foreign` FOREIGN KEY (`id_supplier`) REFERENCES `suppliers` (`id_supplier`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_orders`
--

LOCK TABLES `inventory_orders` WRITE;
/*!40000 ALTER TABLE `inventory_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Numéro de facture',
  `reservation_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `salon_id` bigint unsigned NOT NULL,
  `barber_id` bigint unsigned DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL COMMENT 'Sous-total avant taxes',
  `tax_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL COMMENT 'Montant total',
  `currency` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('draft','issued','paid','partial','overdue','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `issue_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  KEY `invoices_reservation_id_foreign` (`reservation_id`),
  KEY `invoices_barber_id_foreign` (`barber_id`),
  KEY `invoices_salon_id_index` (`salon_id`),
  KEY `invoices_user_id_index` (`user_id`),
  KEY `invoices_status_index` (`status`),
  KEY `invoices_issue_date_index` (`issue_date`),
  CONSTRAINT `invoices_barber_id_foreign` FOREIGN KEY (`barber_id`) REFERENCES `barbers` (`id_barber`) ON DELETE SET NULL,
  CONSTRAINT `invoices_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id_reservation`) ON DELETE SET NULL,
  CONSTRAINT `invoices_salon_id_foreign` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE,
  CONSTRAINT `invoices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `chk_invoices_discount` CHECK ((`discount_amount` >= 0)),
  CONSTRAINT `chk_invoices_subtotal` CHECK ((`subtotal` >= 0)),
  CONSTRAINT `chk_invoices_tax` CHECK ((`tax_amount` >= 0)),
  CONSTRAINT `chk_invoices_total` CHECK ((`total_amount` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lookbook_posts`
--

DROP TABLE IF EXISTS `lookbook_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lookbook_posts` (
  `id_post` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_barber` bigint unsigned NOT NULL,
  `id_service` bigint unsigned NOT NULL,
  `image_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `likes_count` int NOT NULL DEFAULT '0',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_post`),
  KEY `fk_lookbook_posts_barbers_idx` (`id_barber`),
  KEY `fk_lookbook_posts_services_idx` (`id_service`),
  KEY `idx_is_visible` (`is_visible`),
  KEY `idx_created_at` (`created_at` DESC),
  CONSTRAINT `fk_lookbook_posts_barbers` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_lookbook_posts_services` FOREIGN KEY (`id_service`) REFERENCES `services` (`id_service`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lookbook_posts`
--

LOCK TABLES `lookbook_posts` WRITE;
/*!40000 ALTER TABLE `lookbook_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `lookbook_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loyalty_points`
--

DROP TABLE IF EXISTS `loyalty_points`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loyalty_points` (
  `id_loyalty` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_client` bigint unsigned NOT NULL,
  `id_reservation` bigint unsigned DEFAULT NULL,
  `transaction_type` enum('earned','redeemed','expired','adjusted') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `source_type` enum('PURCHASE','REFERRAL','BIRTHDAY','REGISTRATION','REVIEW','SOCIAL_MEDIA','MANUAL_ADJUST','LOYALTY_TIER','PROMOTION','OTHER') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `points` int NOT NULL,
  `current_balance` int NOT NULL,
  `expires_at` date DEFAULT NULL,
  `status` enum('active','used','expired','cancelled','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_loyalty`),
  KEY `fk_loyalty_points_clients_idx` (`id_client`),
  KEY `fk_loyalty_points_reservations_idx` (`id_reservation`),
  KEY `idx_client_balance` (`id_client`,`current_balance` DESC),
  KEY `idx_expires_at` (`expires_at`),
  CONSTRAINT `fk_loyalty_points_clients` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id_clients`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_loyalty_points_reservations` FOREIGN KEY (`id_reservation`) REFERENCES `reservations` (`id_reservation`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loyalty_points`
--

LOCK TABLES `loyalty_points` WRITE;
/*!40000 ALTER TABLE `loyalty_points` DISABLE KEYS */;
/*!40000 ALTER TABLE `loyalty_points` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id_message` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_conversation` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message_type` enum('text','image','document','system') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `media_url` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_message`),
  KEY `fk_messages_conversations_idx` (`id_conversation`),
  KEY `fk_messages_sender_idx` (`sender_id`),
  KEY `idx_created_at` (`created_at` DESC),
  KEY `idx_is_read` (`is_read`),
  CONSTRAINT `fk_messages_conversations` FOREIGN KEY (`id_conversation`) REFERENCES `conversations` (`id_conversation`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026_01_13_000001_create_suppliers_table',1),(2,'2026_01_17_create_portfolio_tables',2),(3,'2026_01_17_add_soft_deletes_to_portfolios',3),(4,'2026_01_17_000000_create_portfolio_tables',4),(5,'2026_01_17_000001_add_soft_deletes_to_portfolios',4),(6,'2026_01_17_000002_create_portfolio_likes_table',5),(7,'2026_01_17_000003_create_portfolio_saves_table',6),(8,'2026_01_17_000004_create_portfolio_style_categories_table',7),(9,'2026_01_18_000000_add_cloudinary_fields_to_portfolio_images',8),(10,'2026_01_19_create_barber_holidays_table',9),(11,'2026_01_19_121504_create_barber_holidays_table',10),(12,'2026_01_19_121505_create_notification_preferences_table',11),(13,'2026_01_19_121506_add_booking_settings_to_barbers',12),(14,'2026_01_19_121507_add_reminder_time_to_notification_preferences',12),(15,'2026_01_19_121508_create_security_settings_table',13),(16,'2026_01_19_121509_create_user_sessions_table',14),(17,'2026_01_19_121510_fix_activity_logs_status_column',15),(18,'2026_01_19_121511_make_system_logs_action_type_nullable',16),(19,'2026_01_20_000001_create_salon_images_table',17),(20,'2026_01_31_195053_add_daily_objective_amount_to_barbers_table',18),(21,'2026_02_01_000001_create_payment_methods_table',19),(22,'2026_02_01_000002_create_payments_table',20),(23,'2026_02_01_000003_create_invoices_table',20),(24,'2026_02_01_000004_create_subscriptions_table',20),(25,'2026_02_01_000005_create_salon_staff_table',20),(26,'2026_02_01_000006_create_service_variants_table',20),(27,'2026_02_01_000007_create_opening_hours_exceptions_table',20),(28,'2026_02_01_000008_create_waitlist_table',20),(29,'2026_02_01_000009_create_barber_specializations_table',20),(30,'2026_02_01_000010_create_roles_table',21),(31,'2026_02_01_000011_create_role_user_table',21),(32,'2026_02_01_000012_create_service_features_table',21),(33,'2026_02_01_000013_create_barber_bank_accounts_table',21),(34,'2026_02_01_000014_rename_reservation_services_table',21),(35,'2026_02_01_000015_add_payment_link_to_barber_earnings',21),(36,'2026_02_01_000016_add_soft_deletes_to_tables',22),(37,'2026_02_01_000017_add_payment_columns_to_reservations',23),(38,'2026_02_01_000018_add_verification_columns_to_users',24),(39,'2026_02_01_000019_add_booking_columns_to_salons',24),(40,'2026_02_01_000020_add_check_constraints',25),(41,'2026_02_01_000021_create_user_recommendations_table',26),(42,'2026_02_01_000022_create_service_price_history_table',26),(46,'2026_02_01_000024_create_service_packages_table',27),(47,'2026_02_01_000025_create_scheduled_reminders_table',28);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_preferences`
--

DROP TABLE IF EXISTS `notification_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_preferences` (
  `id_notification_preference` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `email_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `email_new_booking` tinyint(1) NOT NULL DEFAULT '1',
  `email_booking_cancelled` tinyint(1) NOT NULL DEFAULT '1',
  `email_booking_rescheduled` tinyint(1) NOT NULL DEFAULT '1',
  `email_reminder_before` tinyint(1) NOT NULL DEFAULT '1',
  `email_client_message` tinyint(1) NOT NULL DEFAULT '1',
  `email_promotions` tinyint(1) NOT NULL DEFAULT '0',
  `sms_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `sms_new_booking` tinyint(1) NOT NULL DEFAULT '1',
  `sms_booking_cancelled` tinyint(1) NOT NULL DEFAULT '1',
  `sms_booking_rescheduled` tinyint(1) NOT NULL DEFAULT '1',
  `sms_reminder_before` tinyint(1) NOT NULL DEFAULT '1',
  `sms_client_message` tinyint(1) NOT NULL DEFAULT '0',
  `sms_promotions` tinyint(1) NOT NULL DEFAULT '0',
  `push_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `push_new_booking` tinyint(1) NOT NULL DEFAULT '1',
  `push_booking_cancelled` tinyint(1) NOT NULL DEFAULT '1',
  `push_booking_rescheduled` tinyint(1) NOT NULL DEFAULT '1',
  `push_reminder_before` tinyint(1) NOT NULL DEFAULT '1',
  `push_client_message` tinyint(1) NOT NULL DEFAULT '1',
  `push_promotions` tinyint(1) NOT NULL DEFAULT '1',
  `in_app_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `in_app_sound_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `in_app_vibration_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `quiet_hours_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `quiet_hours_start_time` time DEFAULT NULL,
  `quiet_hours_end_time` time DEFAULT NULL,
  `reminder_time_hours` int NOT NULL DEFAULT '24',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_notification_preference`),
  UNIQUE KEY `notification_preferences_id_user_unique` (`id_user`),
  KEY `notification_preferences_id_user_index` (`id_user`),
  CONSTRAINT `notification_preferences_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_preferences`
--

LOCK TABLES `notification_preferences` WRITE;
/*!40000 ALTER TABLE `notification_preferences` DISABLE KEYS */;
INSERT INTO `notification_preferences` VALUES (1,1,1,1,1,1,1,1,1,0,0,0,0,0,0,0,1,1,1,1,1,1,1,1,1,1,0,NULL,NULL,24,'2026-02-01 19:17:06','2026-02-01 19:17:06');
/*!40000 ALTER TABLE `notification_preferences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id_notification` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` json DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_notification`),
  KEY `fk_notifications_users_idx` (`id_user`),
  KEY `idx_is_read` (`read_at`),
  KEY `idx_notification_type` (`type`),
  KEY `idx_created_at` (`created_at` DESC),
  CONSTRAINT `fk_notifications_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,2,'Test Direct','Test de création directe','SYSTEM',NULL,NULL,NULL,NULL,'2026-02-01 20:37:02','2026-02-01 20:37:02'),(2,2,'Réservation confirmée','Votre réservation est confirmée','reservation',NULL,NULL,NULL,NULL,'2026-02-01 20:41:02','2026-02-01 20:41:02'),(3,2,'Réservation confirmée','Votre réservation est confirmée','reservation',NULL,NULL,NULL,NULL,'2026-02-01 20:42:27','2026-02-01 20:42:27');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `opening_hours_exceptions`
--

DROP TABLE IF EXISTS `opening_hours_exceptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opening_hours_exceptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `salon_id` bigint unsigned NOT NULL,
  `date` date NOT NULL COMMENT 'Date de l''exception',
  `type` enum('closed','holiday','special_hours','reduced_hours') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type d''exception',
  `opening_time` time DEFAULT NULL COMMENT 'Heure d''ouverture (si spéciale)',
  `closing_time` time DEFAULT NULL COMMENT 'Heure de fermeture (si spéciale)',
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Raison de l''exception (ex: Vacances, Événement)',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `affects_all_staff` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opening_hours_exceptions_salon_id_date_unique` (`salon_id`,`date`),
  KEY `opening_hours_exceptions_salon_id_index` (`salon_id`),
  KEY `opening_hours_exceptions_date_index` (`date`),
  KEY `opening_hours_exceptions_type_index` (`type`),
  CONSTRAINT `opening_hours_exceptions_salon_id_foreign` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `opening_hours_exceptions`
--

LOCK TABLES `opening_hours_exceptions` WRITE;
/*!40000 ALTER TABLE `opening_hours_exceptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `opening_hours_exceptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id_order_item` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_order` bigint unsigned NOT NULL,
  `id_product` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_order_item`),
  KEY `id_order` (`id_order`),
  KEY `id_product` (`id_product`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `inventory_orders` (`id_order`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` VALUES ('medmed.oundir@gmail.com','$2y$12$fQcTKB1riwqPSRAtEtH7POLgjuDGe68tkwZ1QlTLjk7xrj.S7npgS','2026-02-01 15:26:19');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_methods`
--

DROP TABLE IF EXISTS `payment_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_methods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom du moyen de paiement (Carte, Espèces, etc.)',
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Code unique (card, cash, check, transfer, etc.)',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `display_order` int NOT NULL DEFAULT '0' COMMENT 'Ordre d''affichage',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_methods_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_methods`
--

LOCK TABLES `payment_methods` WRITE;
/*!40000 ALTER TABLE `payment_methods` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_methods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `salon_id` bigint unsigned NOT NULL,
  `payment_method_id` bigint unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL COMMENT 'Montant du paiement',
  `currency` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('pending','completed','failed','refunded','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `transaction_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID de transaction du prestataire',
  `response_data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Réponse brute du prestataire',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_transaction_id_unique` (`transaction_id`),
  KEY `payments_payment_method_id_foreign` (`payment_method_id`),
  KEY `payments_reservation_id_index` (`reservation_id`),
  KEY `payments_user_id_index` (`user_id`),
  KEY `payments_salon_id_index` (`salon_id`),
  KEY `payments_status_index` (`status`),
  KEY `payments_created_at_index` (`created_at`),
  CONSTRAINT `payments_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `payments_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id_reservation`) ON DELETE SET NULL,
  CONSTRAINT `payments_salon_id_foreign` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE,
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `chk_payments_amount` CHECK ((`amount` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (3,'App\\Models\\User',2,'api_token','092093e341cc448edde2f928d9e109cb612a956e2137ef3c1b11100299f87433','[\"*\"]',NULL,NULL,'2026-02-01 14:38:55','2026-02-01 14:38:55'),(4,'App\\Models\\User',1,'api_token','b015f948b4572c5473d3f2782bcb50e65feca8e8f20daffe36a49f8e16d6f511','[\"*\"]','2026-02-01 19:55:55',NULL,'2026-02-01 16:26:45','2026-02-01 19:55:55'),(5,'App\\Models\\User',1,'api_token','bef2eb0e115e1bff9e62562df769f6a7f3f1d14130c89c5c8f665bc840a334b5','[\"*\"]',NULL,NULL,'2026-02-01 16:29:48','2026-02-01 16:29:48'),(6,'App\\Models\\User',1,'api_token','15322ea5e121c24ce857173948f5b7c55d3362aeb59524bd59237dd2d5dde9ef','[\"*\"]',NULL,NULL,'2026-02-01 16:31:17','2026-02-01 16:31:17'),(7,'App\\Models\\User',1,'api_token','9a6e19bdee0bff462d6f1b4f27f4282e9c0c7fcc516949dec74053670b039915','[\"*\"]',NULL,NULL,'2026-02-01 16:31:18','2026-02-01 16:31:18'),(8,'App\\Models\\User',1,'api_token','67ea54643c2f186cf1ceac2ce3d4aa7c0db215ee965bfba8510527345dc9bb25','[\"*\"]',NULL,NULL,'2026-02-01 16:31:19','2026-02-01 16:31:19'),(9,'App\\Models\\User',2,'api_token','468529b933418ace05d6977d3e0ba9b9357bfb635c38930db93215eb26aa81c7','[\"*\"]','2026-02-01 21:00:05',NULL,'2026-02-01 19:56:21','2026-02-01 21:00:05');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolio_images`
--

DROP TABLE IF EXISTS `portfolio_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolio_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `portfolio_id` bigint unsigned NOT NULL,
  `image_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `public_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medium_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `width` int DEFAULT NULL,
  `height` int DEFAULT NULL,
  `size` int DEFAULT NULL,
  `format` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_images_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_images_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_images`
--

LOCK TABLES `portfolio_images` WRITE;
/*!40000 ALTER TABLE `portfolio_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `portfolio_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolio_likes`
--

DROP TABLE IF EXISTS `portfolio_likes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolio_likes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `portfolio_id` bigint unsigned NOT NULL,
  `id_user` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `portfolio_likes_portfolio_id_id_user_unique` (`portfolio_id`,`id_user`),
  KEY `portfolio_likes_portfolio_id_index` (`portfolio_id`),
  KEY `portfolio_likes_id_user_index` (`id_user`),
  CONSTRAINT `portfolio_likes_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `portfolio_likes_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_likes`
--

LOCK TABLES `portfolio_likes` WRITE;
/*!40000 ALTER TABLE `portfolio_likes` DISABLE KEYS */;
/*!40000 ALTER TABLE `portfolio_likes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolio_products`
--

DROP TABLE IF EXISTS `portfolio_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolio_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `portfolio_id` bigint unsigned NOT NULL,
  `product_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_products_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_products_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_products`
--

LOCK TABLES `portfolio_products` WRITE;
/*!40000 ALTER TABLE `portfolio_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `portfolio_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolio_saves`
--

DROP TABLE IF EXISTS `portfolio_saves`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolio_saves` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `portfolio_id` bigint unsigned NOT NULL,
  `id_user` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `portfolio_saves_portfolio_id_id_user_unique` (`portfolio_id`,`id_user`),
  KEY `portfolio_saves_portfolio_id_index` (`portfolio_id`),
  KEY `portfolio_saves_id_user_index` (`id_user`),
  CONSTRAINT `portfolio_saves_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `portfolio_saves_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_saves`
--

LOCK TABLES `portfolio_saves` WRITE;
/*!40000 ALTER TABLE `portfolio_saves` DISABLE KEYS */;
/*!40000 ALTER TABLE `portfolio_saves` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolio_style_categories`
--

DROP TABLE IF EXISTS `portfolio_style_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolio_style_categories` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_style_categories`
--

LOCK TABLES `portfolio_style_categories` WRITE;
/*!40000 ALTER TABLE `portfolio_style_categories` DISABLE KEYS */;
INSERT INTO `portfolio_style_categories` VALUES ('barbe','Barbes','face-man-shimmer','#FF9800'),('coloration','Colorations','palette','#9C27B0'),('coupe','Coupes','content-cut','#FFC107'),('degrade','Dégradés','blur-linear','#2196F3'),('style','Styles','star','#E91E63');
/*!40000 ALTER TABLE `portfolio_style_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolio_tags`
--

DROP TABLE IF EXISTS `portfolio_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolio_tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `portfolio_id` bigint unsigned NOT NULL,
  `tag_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_tags_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_tags_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_tags`
--

LOCK TABLES `portfolio_tags` WRITE;
/*!40000 ALTER TABLE `portfolio_tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `portfolio_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolio_techniques`
--

DROP TABLE IF EXISTS `portfolio_techniques`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolio_techniques` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `portfolio_id` bigint unsigned NOT NULL,
  `technique_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_techniques_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_techniques_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_techniques`
--

LOCK TABLES `portfolio_techniques` WRITE;
/*!40000 ALTER TABLE `portfolio_techniques` DISABLE KEYS */;
/*!40000 ALTER TABLE `portfolio_techniques` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolio_tools`
--

DROP TABLE IF EXISTS `portfolio_tools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolio_tools` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `portfolio_id` bigint unsigned NOT NULL,
  `tool_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_tools_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_tools_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_tools`
--

LOCK TABLES `portfolio_tools` WRITE;
/*!40000 ALTER TABLE `portfolio_tools` DISABLE KEYS */;
/*!40000 ALTER TABLE `portfolio_tools` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portfolios`
--

DROP TABLE IF EXISTS `portfolios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `portfolios` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_barber` bigint unsigned NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `main_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `style` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hair_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned DEFAULT NULL,
  `duration_minutes` int DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `in_lookbook` tinyint(1) NOT NULL DEFAULT '0',
  `views_count` int NOT NULL DEFAULT '0',
  `likes_count` int NOT NULL DEFAULT '0',
  `saves_count` int NOT NULL DEFAULT '0',
  `shares_count` int NOT NULL DEFAULT '0',
  `average_rating` double NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolios_service_id_foreign` (`service_id`),
  KEY `portfolios_client_id_foreign` (`client_id`),
  KEY `portfolios_id_barber_index` (`id_barber`),
  KEY `portfolios_category_index` (`category`),
  KEY `portfolios_is_public_index` (`is_public`),
  KEY `portfolios_published_at_index` (`published_at`),
  CONSTRAINT `portfolios_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id_clients`) ON DELETE SET NULL,
  CONSTRAINT `portfolios_id_barber_foreign` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE,
  CONSTRAINT `portfolios_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id_service`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolios`
--

LOCK TABLES `portfolios` WRITE;
/*!40000 ALTER TABLE `portfolios` DISABLE KEYS */;
/*!40000 ALTER TABLE `portfolios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pre_registrations`
--

DROP TABLE IF EXISTS `pre_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pre_registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pre_registrations_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_registrations`
--

LOCK TABLES `pre_registrations` WRITE;
/*!40000 ALTER TABLE `pre_registrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `pre_registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id_product` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sku` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_product`),
  UNIQUE KEY `sku_UNIQUE` (`sku`),
  KEY `idx_category` (`category`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `id_promotion` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum('percentage','fixed_amount') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_purchase_amount` decimal(10,2) DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `usage_limit` int DEFAULT NULL,
  `used_count` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `applicable_services` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_promotion`),
  UNIQUE KEY `code_UNIQUE` (`code`),
  KEY `idx_is_active` (`is_active`),
  KEY `idx_dates` (`start_date`,`end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reason_codes`
--

DROP TABLE IF EXISTS `reason_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reason_codes` (
  `id_reason` int unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('CLIENT','SALON','BARBER','SYSTEM') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reason`),
  UNIQUE KEY `label_category_UNIQUE` (`label`,`category`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reason_codes`
--

LOCK TABLES `reason_codes` WRITE;
/*!40000 ALTER TABLE `reason_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `reason_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `referrals`
--

DROP TABLE IF EXISTS `referrals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referrals` (
  `id_referral` bigint unsigned NOT NULL AUTO_INCREMENT,
  `referrer_id` bigint unsigned NOT NULL COMMENT 'Client qui parraine',
  `referred_id` bigint unsigned NOT NULL COMMENT 'Client parrainé',
  `referral_code_used` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('PENDING','COMPLETED','EXPIRED','CANCELLED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `reward_type` enum('POINTS','DISCOUNT','CREDIT') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'POINTS',
  `referrer_reward` decimal(10,2) DEFAULT NULL COMMENT 'Récompense pour le parrain',
  `referred_reward` decimal(10,2) DEFAULT NULL COMMENT 'Récompense pour le parrainé',
  `referrer_points_awarded` int DEFAULT '0',
  `referred_points_awarded` int DEFAULT '0',
  `conditions_met` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Conditions requises remplies (ex: première visite)',
  `completed_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_referral`),
  UNIQUE KEY `uq_referred_client` (`referred_id`),
  KEY `fk_referrals_referrer_idx` (`referrer_id`),
  KEY `fk_referrals_referred_idx` (`referred_id`),
  KEY `idx_status` (`status`),
  KEY `idx_referral_code` (`referral_code_used`),
  CONSTRAINT `fk_referrals_referred` FOREIGN KEY (`referred_id`) REFERENCES `clients` (`id_clients`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_referrals_referrer` FOREIGN KEY (`referrer_id`) REFERENCES `clients` (`id_clients`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `referrals`
--

LOCK TABLES `referrals` WRITE;
/*!40000 ALTER TABLE `referrals` DISABLE KEYS */;
/*!40000 ALTER TABLE `referrals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation_products`
--

DROP TABLE IF EXISTS `reservation_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservation_products` (
  `id_reservation_product` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_product` bigint unsigned NOT NULL,
  `id_res_service` bigint unsigned NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `unit_price` decimal(8,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reservation_product`),
  KEY `fk_reservation_products_products_idx` (`id_product`),
  KEY `fk_reservation_products_reservation_services_idx` (`id_res_service`),
  CONSTRAINT `fk_reservation_products_products` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_products_reservation_services` FOREIGN KEY (`id_res_service`) REFERENCES `reservation_service_items` (`id_res_service`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_products`
--

LOCK TABLES `reservation_products` WRITE;
/*!40000 ALTER TABLE `reservation_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `reservation_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation_service_items`
--

DROP TABLE IF EXISTS `reservation_service_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservation_service_items` (
  `id_res_service` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_reservation` bigint unsigned NOT NULL,
  `id_service` bigint unsigned NOT NULL,
  `id_barber` bigint unsigned NOT NULL,
  `id_promotion` bigint unsigned DEFAULT NULL,
  `price_at_booking` decimal(8,2) NOT NULL,
  `discounted_price` decimal(8,2) DEFAULT NULL,
  `duration_at_booking` int NOT NULL,
  `order_index` tinyint NOT NULL DEFAULT '0',
  `status` enum('pending','in_progress','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_res_service`),
  UNIQUE KEY `id_res_service_UNIQUE` (`id_res_service`),
  KEY `fk_reservation_services_reservations_idx` (`id_reservation`),
  KEY `fk_reservation_services_services_idx` (`id_service`),
  KEY `fk_reservation_services_barbers_idx` (`id_barber`),
  KEY `fk_reservation_services_promotions_idx` (`id_promotion`),
  KEY `idx_order` (`id_reservation`,`order_index`),
  CONSTRAINT `fk_reservation_services_barbers` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_promotions` FOREIGN KEY (`id_promotion`) REFERENCES `promotions` (`id_promotion`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_reservations` FOREIGN KEY (`id_reservation`) REFERENCES `reservations` (`id_reservation`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_services` FOREIGN KEY (`id_service`) REFERENCES `services` (`id_service`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_service_items`
--

LOCK TABLES `reservation_service_items` WRITE;
/*!40000 ALTER TABLE `reservation_service_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `reservation_service_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id_reservation` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_client` bigint unsigned NOT NULL,
  `id_salon` bigint unsigned NOT NULL,
  `reservation_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `deposit_amount` decimal(10,2) DEFAULT '0.00' COMMENT 'Acompte versé',
  `payment_status` enum('pending','partial','paid') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'Statut de paiement (en attente, partiel, payé)',
  `status` enum('PENDING','CONFIRMED','CANCELLED','REJECTED','COMPLETED','NO_SHOW','RESCHEDULED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `id_reason` int unsigned DEFAULT NULL,
  `status_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancellation_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Raison de l''annulation',
  `no_show` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Client absent',
  `is_walk_in` tinyint(1) NOT NULL DEFAULT '0',
  `source` enum('mobile_app','web','phone','walk_in') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mobile_app',
  `google_event_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `outlook_event_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apple_event_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_sync_last_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_reservation`),
  UNIQUE KEY `id_reservation_UNIQUE` (`id_reservation`),
  KEY `fk_reservations_clients_idx` (`id_client`),
  KEY `fk_reservations_salons_idx` (`id_salon`),
  KEY `fk_reservations_reason_codes_idx` (`id_reason`),
  KEY `idx_reservation_datetime` (`reservation_date`,`start_time`),
  KEY `idx_status` (`status`),
  KEY `reservations_payment_status_index` (`payment_status`),
  KEY `reservations_no_show_index` (`no_show`),
  CONSTRAINT `fk_reservations_clients` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id_clients`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reservations_reason_codes` FOREIGN KEY (`id_reason`) REFERENCES `reason_codes` (`id_reason`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_reservations_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_reservations_deposit` CHECK ((`deposit_amount` >= 0)),
  CONSTRAINT `chk_reservations_deposit_vs_total` CHECK ((`deposit_amount` <= `total_price`)),
  CONSTRAINT `chk_reservations_price` CHECK ((`total_price` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `review_photos`
--

DROP TABLE IF EXISTS `review_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `review_photos` (
  `id_photo` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_review` bigint unsigned NOT NULL,
  `photo_url` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_photo`),
  KEY `fk_review_photos_reviews_idx` (`id_review`),
  KEY `idx_display_order` (`id_review`,`display_order`),
  CONSTRAINT `fk_review_photos_reviews` FOREIGN KEY (`id_review`) REFERENCES `reviews` (`id_review`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `review_photos`
--

LOCK TABLES `review_photos` WRITE;
/*!40000 ALTER TABLE `review_photos` DISABLE KEYS */;
/*!40000 ALTER TABLE `review_photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id_review` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_reservation` bigint unsigned NOT NULL,
  `id_client` bigint unsigned NOT NULL,
  `id_barber` bigint unsigned DEFAULT NULL,
  `id_salon` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `service_rating` tinyint unsigned DEFAULT NULL,
  `cleanliness_rating` tinyint unsigned DEFAULT NULL,
  `ambiance_rating` tinyint unsigned DEFAULT NULL,
  `staff_rating` tinyint unsigned DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `staff_reply` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `reply_at` timestamp NULL DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '1',
  `helpful_count` int NOT NULL DEFAULT '0',
  `report_count` int NOT NULL DEFAULT '0',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_review`),
  UNIQUE KEY `uq_reservation_review` (`id_reservation`),
  KEY `fk_reviews_reservations_idx` (`id_reservation`),
  KEY `fk_reviews_clients_idx` (`id_client`),
  KEY `fk_reviews_salons_idx` (`id_salon`),
  KEY `fk_reviews_barbers_idx` (`id_barber`),
  KEY `idx_rating` (`rating` DESC),
  KEY `idx_is_visible` (`is_visible`),
  KEY `idx_created_at` (`created_at` DESC),
  CONSTRAINT `fk_reviews_barbers` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_clients` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id_clients`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_reservations` FOREIGN KEY (`id_reservation`) REFERENCES `reservations` (`id_reservation`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_rating_range` CHECK ((`rating` between 1 and 5))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_user_user_id_role_id_unique` (`user_id`,`role_id`),
  KEY `role_user_user_id_index` (`user_id`),
  KEY `role_user_role_id_index` (`role_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id_role`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES (1,1,1,'2026-02-01 14:21:00','2026-02-01 14:21:00'),(2,2,1,'2026-02-01 14:38:55','2026-02-01 14:38:55');
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id_role` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom du rôle (admin, salon_owner, barber, client)',
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Slug pour identification en code',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Description du rôle',
  `permissions` json DEFAULT NULL COMMENT 'Permissions associées en JSON',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_role`),
  UNIQUE KEY `roles_name_unique` (`name`),
  UNIQUE KEY `roles_slug_unique` (`slug`),
  KEY `roles_name_index` (`name`),
  KEY `roles_slug_index` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Client','client','Application user who books services','[\"view_profile\", \"edit_profile\", \"book_service\", \"cancel_booking\", \"view_bookings\", \"rate_service\", \"manage_favorites\", \"view_barber_profiles\", \"message_barbers\"]','2026-02-01 13:58:55','2026-02-01 13:58:55'),(2,'Barber','barber','Professional barber who provides services','[\"view_profile\", \"edit_profile\", \"manage_availability\", \"view_bookings\", \"confirm_booking\", \"manage_services\", \"view_earnings\", \"manage_portfolio\", \"respond_messages\", \"manage_cancellations\"]','2026-02-01 13:59:04','2026-02-01 13:59:04'),(3,'Salon Owner','salon_owner','Salon owner who manages barbers and operations','[\"view_profile\", \"edit_profile\", \"manage_barbers\", \"manage_services\", \"view_salon_bookings\", \"view_salon_earnings\", \"manage_salon_hours\", \"manage_salon_images\", \"view_reports\", \"manage_staff\", \"manage_promotions\", \"manage_inventory\"]','2026-02-01 13:59:12','2026-02-01 13:59:12'),(4,'Admin','admin','Administrator with full system access','[\"view_all_users\", \"manage_users\", \"manage_roles\", \"view_all_bookings\", \"manage_bookings\", \"view_analytics\", \"manage_system_settings\", \"manage_payments\", \"manage_disputes\", \"view_audit_logs\", \"manage_content\", \"send_notifications\", \"export_reports\", \"manage_database\"]','2026-02-01 13:59:18','2026-02-01 13:59:18');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salon_availabilities`
--

DROP TABLE IF EXISTS `salon_availabilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salon_availabilities` (
  `id_salon_availability` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_salon` bigint unsigned NOT NULL,
  `day_of_week` tinyint unsigned NOT NULL COMMENT '0=Sunday, 1=Monday, ..., 6=Saturday',
  `opening_time` time NOT NULL,
  `closing_time` time NOT NULL,
  `is_closed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_salon_availability`),
  UNIQUE KEY `uq_salon_day` (`id_salon`,`day_of_week`),
  KEY `fk_salon_availabilities_salons_idx` (`id_salon`),
  CONSTRAINT `fk_salon_availabilities_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_availabilities`
--

LOCK TABLES `salon_availabilities` WRITE;
/*!40000 ALTER TABLE `salon_availabilities` DISABLE KEYS */;
/*!40000 ALTER TABLE `salon_availabilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salon_closures`
--

DROP TABLE IF EXISTS `salon_closures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salon_closures` (
  `id_closure` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_salon` bigint unsigned NOT NULL,
  `closure_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `reason` enum('holiday','maintenance','private_event','emergency','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_closure`),
  UNIQUE KEY `uq_salon_date` (`id_salon`,`closure_date`),
  KEY `fk_salon_closures_salons_idx` (`id_salon`),
  CONSTRAINT `fk_salon_closures_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_closures`
--

LOCK TABLES `salon_closures` WRITE;
/*!40000 ALTER TABLE `salon_closures` DISABLE KEYS */;
/*!40000 ALTER TABLE `salon_closures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `salon_dashboard_stats`
--

DROP TABLE IF EXISTS `salon_dashboard_stats`;
/*!50001 DROP VIEW IF EXISTS `salon_dashboard_stats`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `salon_dashboard_stats` AS SELECT 
 1 AS `id_salon`,
 1 AS `name`,
 1 AS `rating`,
 1 AS `total_reviews`,
 1 AS `total_reservations`,
 1 AS `unique_clients`,
 1 AS `total_revenue`,
 1 AS `avg_reservation_value`,
 1 AS `total_barbers`,
 1 AS `first_reservation_date`,
 1 AS `last_reservation_date`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `salon_images`
--

DROP TABLE IF EXISTS `salon_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salon_images` (
  `id_salon_image` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_salon` bigint unsigned NOT NULL,
  `image_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `public_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `display_order` int NOT NULL DEFAULT '0',
  `is_logo` tinyint(1) NOT NULL DEFAULT '0',
  `is_cover` tinyint(1) NOT NULL DEFAULT '0',
  `view_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_salon_image`),
  UNIQUE KEY `salon_images_public_id_unique` (`public_id`),
  KEY `salon_images_id_salon_index` (`id_salon`),
  KEY `salon_images_display_order_index` (`display_order`),
  CONSTRAINT `salon_images_id_salon_foreign` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_images`
--

LOCK TABLES `salon_images` WRITE;
/*!40000 ALTER TABLE `salon_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `salon_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salon_owners`
--

DROP TABLE IF EXISTS `salon_owners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salon_owners` (
  `id_owner` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `business_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT '0',
  `verification_date` timestamp NULL DEFAULT NULL,
  `tax_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_info` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_owner`),
  UNIQUE KEY `id_owner_UNIQUE` (`id_owner`),
  UNIQUE KEY `id_user_UNIQUE` (`id_user`),
  KEY `fk_salon_owners_users_idx` (`id_user`),
  KEY `idx_verified` (`verified`),
  CONSTRAINT `fk_salon_owners_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_owners`
--

LOCK TABLES `salon_owners` WRITE;
/*!40000 ALTER TABLE `salon_owners` DISABLE KEYS */;
/*!40000 ALTER TABLE `salon_owners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salon_staff`
--

DROP TABLE IF EXISTS `salon_staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salon_staff` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `salon_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `role` enum('manager','barber','receptionist','accountant','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Rôle du personnel dans le salon',
  `status` enum('active','inactive','on_leave','terminated') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `start_date` date NOT NULL COMMENT 'Date d''embauche',
  `end_date` date DEFAULT NULL COMMENT 'Date de fin (si applicable)',
  `commission_percentage` decimal(5,2) DEFAULT NULL COMMENT 'Pourcentage de commission',
  `fixed_salary` decimal(10,2) DEFAULT NULL COMMENT 'Salaire fixe',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `salon_staff_salon_id_user_id_unique` (`salon_id`,`user_id`),
  KEY `salon_staff_salon_id_index` (`salon_id`),
  KEY `salon_staff_user_id_index` (`user_id`),
  KEY `salon_staff_role_index` (`role`),
  KEY `salon_staff_status_index` (`status`),
  CONSTRAINT `salon_staff_salon_id_foreign` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE,
  CONSTRAINT `salon_staff_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `chk_salon_staff_commission` CHECK (((`commission_percentage` >= 0) and (`commission_percentage` <= 100)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_staff`
--

LOCK TABLES `salon_staff` WRITE;
/*!40000 ALTER TABLE `salon_staff` DISABLE KEYS */;
/*!40000 ALTER TABLE `salon_staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salon_status_history`
--

DROP TABLE IF EXISTS `salon_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salon_status_history` (
  `id_status_history` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_salon` bigint unsigned NOT NULL,
  `old_status` enum('PENDING','APPROVED','REJECTED','SUSPENDED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_status` enum('PENDING','APPROVED','REJECTED','SUSPENDED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `changed_by_id_user` bigint unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_status_history`),
  UNIQUE KEY `id_status_history_UNIQUE` (`id_status_history`),
  KEY `fk_salon_status_history_salons_idx` (`id_salon`),
  KEY `fk_salon_status_history_users_idx` (`changed_by_id_user`),
  KEY `idx_created_at` (`created_at` DESC),
  CONSTRAINT `fk_salon_status_history_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_salon_status_history_users` FOREIGN KEY (`changed_by_id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_status_history`
--

LOCK TABLES `salon_status_history` WRITE;
/*!40000 ALTER TABLE `salon_status_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `salon_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salons`
--

DROP TABLE IF EXISTS `salons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salons` (
  `id_salon` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_owner` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `logo_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `timezone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Europe/Paris' COMMENT 'Fuseau horaire du salon (ex: Europe/Paris)',
  `booking_lead_time_hours` int NOT NULL DEFAULT '24' COMMENT 'Délai minimum (heures) avant une réservation',
  `auto_confirm_bookings` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Confirmer automatiquement les réservations',
  `website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `cancellation_window_hours` int NOT NULL DEFAULT '24',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `status` enum('PENDING','APPROVED','REJECTED','SUSPENDED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `rating` decimal(3,2) NOT NULL DEFAULT '0.00',
  `total_reviews` int NOT NULL DEFAULT '0',
  `price_range` enum('budget','mid','premium','luxury') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'mid',
  `capacity` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_salon`),
  UNIQUE KEY `id_salon_UNIQUE` (`id_salon`),
  KEY `fk_salons_salon_owners_idx` (`id_owner`),
  KEY `idx_status` (`status`),
  KEY `idx_city` (`city`),
  KEY `idx_location` (`latitude`,`longitude`),
  KEY `idx_rating` (`rating` DESC),
  KEY `salons_timezone_index` (`timezone`),
  KEY `salons_auto_confirm_bookings_index` (`auto_confirm_bookings`),
  CONSTRAINT `fk_salons_salon_owners` FOREIGN KEY (`id_owner`) REFERENCES `salon_owners` (`id_owner`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_salons_booking_lead_time` CHECK ((`booking_lead_time_hours` >= 0)),
  CONSTRAINT `chk_salons_cancellation_window` CHECK ((`cancellation_window_hours` >= 0)),
  CONSTRAINT `chk_salons_capacity` CHECK ((`capacity` > 0)),
  CONSTRAINT `chk_salons_rating` CHECK (((`rating` >= 0) and (`rating` <= 5))),
  CONSTRAINT `chk_salons_reviews` CHECK ((`total_reviews` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salons`
--

LOCK TABLES `salons` WRITE;
/*!40000 ALTER TABLE `salons` DISABLE KEYS */;
/*!40000 ALTER TABLE `salons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scheduled_reminders`
--

DROP TABLE IF EXISTS `scheduled_reminders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `scheduled_reminders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_reservation` bigint unsigned NOT NULL COMMENT 'Reference to reservation',
  `id_user` bigint unsigned NOT NULL COMMENT 'User to receive reminder',
  `reminder_type` enum('sms','email','push_notification','in_app') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of reminder',
  `trigger_type` enum('fixed_time','before_appointment','custom') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'before_appointment' COMMENT 'When reminder is triggered',
  `minutes_before` int DEFAULT NULL COMMENT 'Minutes before appointment',
  `scheduled_at` timestamp NOT NULL COMMENT 'When reminder should be sent',
  `sent_at` timestamp NULL DEFAULT NULL COMMENT 'When reminder was actually sent',
  `status` enum('pending','sent','failed','skipped','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reminder subject',
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Reminder message content',
  `metadata` json DEFAULT NULL COMMENT 'Additional metadata about reminder',
  `retry_count` int NOT NULL DEFAULT '0' COMMENT 'Number of retry attempts',
  `error_message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Error message if failed',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `scheduled_reminders_id_user_foreign` (`id_user`),
  KEY `scheduled_reminders_id_reservation_reminder_type_index` (`id_reservation`,`reminder_type`),
  KEY `scheduled_reminders_status_scheduled_at_index` (`status`,`scheduled_at`),
  KEY `scheduled_reminders_created_at_index` (`created_at`),
  KEY `scheduled_reminders_reminder_type_index` (`reminder_type`),
  KEY `scheduled_reminders_scheduled_at_index` (`scheduled_at`),
  KEY `scheduled_reminders_status_index` (`status`),
  CONSTRAINT `scheduled_reminders_id_reservation_foreign` FOREIGN KEY (`id_reservation`) REFERENCES `reservations` (`id_reservation`) ON DELETE CASCADE,
  CONSTRAINT `scheduled_reminders_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scheduled_reminders`
--

LOCK TABLES `scheduled_reminders` WRITE;
/*!40000 ALTER TABLE `scheduled_reminders` DISABLE KEYS */;
/*!40000 ALTER TABLE `scheduled_reminders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `security_settings`
--

DROP TABLE IF EXISTS `security_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `security_settings` (
  `id_security_setting` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `two_factor_method` enum('sms','email','app') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'email',
  `two_factor_secret` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_notifications` tinyint(1) NOT NULL DEFAULT '1',
  `profile_public` tinyint(1) NOT NULL DEFAULT '0',
  `show_phone` tinyint(1) NOT NULL DEFAULT '0',
  `show_email` tinyint(1) NOT NULL DEFAULT '0',
  `last_2fa_verification` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_security_setting`),
  UNIQUE KEY `security_settings_id_user_unique` (`id_user`),
  CONSTRAINT `security_settings_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_settings`
--

LOCK TABLES `security_settings` WRITE;
/*!40000 ALTER TABLE `security_settings` DISABLE KEYS */;
INSERT INTO `security_settings` VALUES (1,1,0,'email',NULL,1,0,0,0,NULL,'2026-02-01 14:21:00','2026-02-01 14:21:00'),(2,2,0,'email',NULL,1,0,0,0,NULL,'2026-02-01 14:38:55','2026-02-01 14:38:55');
/*!40000 ALTER TABLE `security_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_categories`
--

DROP TABLE IF EXISTS `service_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_categories` (
  `id_category` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_category`),
  UNIQUE KEY `name_UNIQUE` (`name`),
  KEY `idx_display_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_categories`
--

LOCK TABLES `service_categories` WRITE;
/*!40000 ALTER TABLE `service_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_features`
--

DROP TABLE IF EXISTS `service_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_features` (
  `id_feature` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_id` bigint unsigned NOT NULL,
  `feature_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de la fonctionnalité (ex: includes_styling, hot_towel, etc)',
  `feature_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Valeur de la fonctionnalité',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_feature`),
  KEY `service_features_service_id_index` (`service_id`),
  KEY `service_features_feature_name_index` (`feature_name`),
  CONSTRAINT `service_features_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id_service`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_features`
--

LOCK TABLES `service_features` WRITE;
/*!40000 ALTER TABLE `service_features` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_packages`
--

DROP TABLE IF EXISTS `service_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_packages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_salon` bigint unsigned NOT NULL COMMENT 'Reference to salon',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Package name',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Package description',
  `price` decimal(10,2) NOT NULL COMMENT 'Package price',
  `regular_price` decimal(10,2) DEFAULT NULL COMMENT 'Regular price without discount',
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Discount percentage',
  `total_duration_minutes` int NOT NULL DEFAULT '0' COMMENT 'Total duration of all services in minutes',
  `service_count` int NOT NULL DEFAULT '0' COMMENT 'Number of services in package',
  `service_ids` json DEFAULT NULL COMMENT 'Array of included service IDs',
  `service_variants` json DEFAULT NULL COMMENT 'Service variant specifications',
  `validity_days` int DEFAULT NULL COMMENT 'How many days the package is valid for',
  `max_bookings_per_month` int DEFAULT NULL COMMENT 'Maximum bookings per month',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_seasonal` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Is this a seasonal package',
  `season_start` date DEFAULT NULL COMMENT 'Season start date',
  `season_end` date DEFAULT NULL COMMENT 'Season end date',
  `popularity_score` int NOT NULL DEFAULT '0' COMMENT 'Popularity ranking',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_packages_id_salon_is_active_index` (`id_salon`,`is_active`),
  KEY `service_packages_is_seasonal_season_start_season_end_index` (`is_seasonal`,`season_start`,`season_end`),
  KEY `service_packages_popularity_score_index` (`popularity_score`),
  KEY `service_packages_created_at_index` (`created_at`),
  KEY `service_packages_name_index` (`name`),
  KEY `service_packages_is_active_index` (`is_active`),
  CONSTRAINT `service_packages_id_salon_foreign` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_packages`
--

LOCK TABLES `service_packages` WRITE;
/*!40000 ALTER TABLE `service_packages` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_price_history`
--

DROP TABLE IF EXISTS `service_price_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_price_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_service` bigint unsigned NOT NULL COMMENT 'Reference to service',
  `id_salon` bigint unsigned NOT NULL COMMENT 'Reference to salon',
  `old_price` decimal(10,2) DEFAULT NULL COMMENT 'Previous price',
  `new_price` decimal(10,2) NOT NULL COMMENT 'New price',
  `percentage_change` decimal(5,2) DEFAULT NULL COMMENT 'Percentage change from old to new price',
  `changed_by` bigint unsigned DEFAULT NULL COMMENT 'User who made the change',
  `change_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reason for price change',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Additional notes about the change',
  `effective_date` timestamp NOT NULL COMMENT 'When the price change is/was effective',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the record was created',
  PRIMARY KEY (`id`),
  KEY `service_price_history_changed_by_foreign` (`changed_by`),
  KEY `service_price_history_id_service_effective_date_index` (`id_service`,`effective_date`),
  KEY `service_price_history_id_salon_effective_date_index` (`id_salon`,`effective_date`),
  KEY `service_price_history_created_at_index` (`created_at`),
  KEY `service_price_history_effective_date_index` (`effective_date`),
  CONSTRAINT `service_price_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id_user`) ON DELETE SET NULL,
  CONSTRAINT `service_price_history_id_salon_foreign` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE,
  CONSTRAINT `service_price_history_id_service_foreign` FOREIGN KEY (`id_service`) REFERENCES `services` (`id_service`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_price_history`
--

LOCK TABLES `service_price_history` WRITE;
/*!40000 ALTER TABLE `service_price_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_price_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_variants`
--

DROP TABLE IF EXISTS `service_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de la variante (ex: Coupe seule, Coupe + Barbe)',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL COMMENT 'Prix de la variante',
  `duration_minutes` int NOT NULL COMMENT 'Durée en minutes',
  `display_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_variants_service_id_index` (`service_id`),
  KEY `service_variants_is_active_index` (`is_active`),
  CONSTRAINT `service_variants_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id_service`) ON DELETE CASCADE,
  CONSTRAINT `chk_service_variants_price` CHECK ((`price` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_variants`
--

LOCK TABLES `service_variants` WRITE;
/*!40000 ALTER TABLE `service_variants` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id_service` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_salon` bigint unsigned NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `duration` int NOT NULL COMMENT 'Duration in minutes',
  `price` decimal(10,2) NOT NULL,
  `id_category` int unsigned NOT NULL,
  `gender_target` enum('male','female','unisex') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'male',
  `skill_level_required` enum('junior','regular','senior','expert') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regular',
  `buffer_before_minutes` int NOT NULL DEFAULT '0',
  `buffer_after_minutes` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `popularity_score` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_service`),
  UNIQUE KEY `id_service_UNIQUE` (`id_service`),
  KEY `fk_services_salons_idx` (`id_salon`),
  KEY `fk_services_service_categories_idx` (`id_category`),
  KEY `idx_salon_active` (`id_salon`,`is_active`),
  KEY `idx_popularity` (`popularity_score` DESC),
  CONSTRAINT `fk_services_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_services_service_categories` FOREIGN KEY (`id_category`) REFERENCES `service_categories` (`id_category`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_services_buffer_after` CHECK ((`buffer_after_minutes` >= 0)),
  CONSTRAINT `chk_services_buffer_before` CHECK ((`buffer_before_minutes` >= 0)),
  CONSTRAINT `chk_services_duration` CHECK ((`duration` > 0)),
  CONSTRAINT `chk_services_popularity` CHECK ((`popularity_score` >= 0)),
  CONSTRAINT `chk_services_price` CHECK ((`price` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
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
  KEY `sessions_last_activity_index` (`last_activity`),
  CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_movements` (
  `id_movement` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_inventory` bigint unsigned NOT NULL,
  `id_user` bigint unsigned NOT NULL,
  `quantity_change` int NOT NULL,
  `movement_type` enum('SALE','RESTOCK','EXPIRED','DAMAGED','INTERNAL_USE','ADJUSTMENT') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` bigint unsigned DEFAULT NULL,
  `reference_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_movement`),
  UNIQUE KEY `id_movement_UNIQUE` (`id_movement`),
  KEY `fk_stock_movements_inventory_idx` (`id_inventory`),
  KEY `fk_stock_movements_users_idx` (`id_user`),
  KEY `idx_movement_type` (`movement_type`),
  KEY `idx_created_at` (`created_at` DESC),
  CONSTRAINT `fk_stock_movements_inventory` FOREIGN KEY (`id_inventory`) REFERENCES `inventory` (`id_inventory`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_stock_movements_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_reports`
--

DROP TABLE IF EXISTS `stock_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_reports` (
  `id_report` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_product` bigint unsigned NOT NULL,
  `id_salon` bigint unsigned NOT NULL,
  `id_reported_by` bigint unsigned NOT NULL,
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','resolved') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `reported_at` datetime NOT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_report`),
  KEY `id_product` (`id_product`),
  KEY `id_salon` (`id_salon`),
  KEY `id_reported_by` (`id_reported_by`),
  CONSTRAINT `stock_reports_ibfk_1` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE CASCADE,
  CONSTRAINT `stock_reports_ibfk_2` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE,
  CONSTRAINT `stock_reports_ibfk_3` FOREIGN KEY (`id_reported_by`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_reports`
--

LOCK TABLES `stock_reports` WRITE;
/*!40000 ALTER TABLE `stock_reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `salon_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `plan_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom du plan (Basic, Pro, Premium, etc.)',
  `billing_cycle` enum('monthly','quarterly','yearly') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `amount` decimal(10,2) NOT NULL COMMENT 'Montant par cycle',
  `currency` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('active','inactive','paused','cancelled','expired') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `next_billing_date` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `features` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Features JSON',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subscriptions_salon_id_index` (`salon_id`),
  KEY `subscriptions_user_id_index` (`user_id`),
  KEY `subscriptions_status_index` (`status`),
  KEY `subscriptions_next_billing_date_index` (`next_billing_date`),
  CONSTRAINT `subscriptions_salon_id_foreign` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE,
  CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscriptions`
--

LOCK TABLES `subscriptions` WRITE;
/*!40000 ALTER TABLE `subscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id_supplier` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_supplier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `system_logs`
--

DROP TABLE IF EXISTS `system_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_logs` (
  `id_log` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned DEFAULT NULL,
  `action_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `table_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `record_id` bigint unsigned DEFAULT NULL,
  `old_value` json DEFAULT NULL,
  `new_value` json DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  KEY `fk_system_logs_users_idx` (`id_user`),
  KEY `idx_action_type` (`action_type`),
  KEY `idx_created_at` (`created_at` DESC),
  KEY `idx_table_record` (`table_name`,`record_id`),
  CONSTRAINT `fk_system_logs_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_logs`
--

LOCK TABLES `system_logs` WRITE;
/*!40000 ALTER TABLE `system_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `system_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `todays_reservations`
--

DROP TABLE IF EXISTS `todays_reservations`;
/*!50001 DROP VIEW IF EXISTS `todays_reservations`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `todays_reservations` AS SELECT 
 1 AS `id_reservation`,
 1 AS `id_client`,
 1 AS `id_salon`,
 1 AS `reservation_date`,
 1 AS `start_time`,
 1 AS `end_time`,
 1 AS `total_price`,
 1 AS `status`,
 1 AS `client_user_id`,
 1 AS `client_name`,
 1 AS `client_phone`,
 1 AS `salon_name`,
 1 AS `barber_name`,
 1 AS `service_name`,
 1 AS `service_start_time`,
 1 AS `service_end_time`,
 1 AS `service_status`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `user_consents`
--

DROP TABLE IF EXISTS `user_consents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_consents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL COMMENT 'User who gave/revoked consent',
  `id_salon` bigint unsigned DEFAULT NULL COMMENT 'Salon context (if applicable)',
  `consent_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type: marketing, analytics, cookies, data_processing, third_party, sms, email, push_notifications',
  `consent_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Description of what consent covers',
  `status` enum('accepted','declined','revoked','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `consent_date` timestamp NULL DEFAULT NULL COMMENT 'When consent was given/declined',
  `revoked_date` timestamp NULL DEFAULT NULL COMMENT 'When consent was revoked (if applicable)',
  `version` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Version of terms/policy consented to (for audit trail)',
  `ip_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'IP address when consent was given',
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'User agent when consent was given',
  `channel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mobile_app' COMMENT 'Channel: mobile_app, web, email, in_person, sms',
  `revocation_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Reason for revocation if applicable',
  `is_explicit` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Whether this was explicit consent or inferred',
  `metadata` json DEFAULT NULL COMMENT 'Additional metadata (e.g., campaign source, device info)',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_salon_consent` (`id_user`,`id_salon`,`consent_type`),
  KEY `user_consents_id_salon_foreign` (`id_salon`),
  KEY `user_consents_id_user_consent_type_index` (`id_user`,`consent_type`),
  KEY `user_consents_id_user_status_index` (`id_user`,`status`),
  KEY `user_consents_consent_type_status_index` (`consent_type`,`status`),
  KEY `user_consents_consent_date_index` (`consent_date`),
  KEY `user_consents_revoked_date_index` (`revoked_date`),
  KEY `user_consents_consent_type_index` (`consent_type`),
  KEY `user_consents_status_index` (`status`),
  CONSTRAINT `user_consents_id_salon_foreign` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE SET NULL,
  CONSTRAINT `user_consents_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_consents`
--

LOCK TABLES `user_consents` WRITE;
/*!40000 ALTER TABLE `user_consents` DISABLE KEYS */;
INSERT INTO `user_consents` VALUES (1,1,NULL,'data_processing','Consentement data_processing à l\'inscription','accepted','2026-02-01 14:21:00',NULL,'1','10.1.13.183','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:21:00','2026-02-01 14:21:00',NULL),(2,1,NULL,'marketing','Consentement marketing à l\'inscription','declined','2026-02-01 14:21:00',NULL,'1','10.1.13.183','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:21:00','2026-02-01 14:21:00',NULL),(3,1,NULL,'analytics','Consentement analytics à l\'inscription','declined','2026-02-01 14:21:00',NULL,'1','10.1.13.183','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:21:00','2026-02-01 14:21:00',NULL),(4,1,NULL,'cookies','Consentement cookies à l\'inscription','declined','2026-02-01 14:21:00',NULL,'1','10.1.13.183','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:21:00','2026-02-01 14:21:00',NULL),(5,1,NULL,'sms','Consentement sms à l\'inscription','declined','2026-02-01 14:21:00',NULL,'1','10.1.13.183','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:21:00','2026-02-01 14:21:00',NULL),(6,1,NULL,'email','Consentement email à l\'inscription','accepted','2026-02-01 14:21:00',NULL,'1','10.1.13.183','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:21:00','2026-02-01 14:21:00',NULL),(7,2,NULL,'data_processing','Consentement data_processing à l\'inscription','accepted','2026-02-01 14:38:55',NULL,'1','10.1.12.243','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:38:55','2026-02-01 14:38:55',NULL),(8,2,NULL,'marketing','Consentement marketing à l\'inscription','declined','2026-02-01 14:38:55',NULL,'1','10.1.12.243','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:38:55','2026-02-01 14:38:55',NULL),(9,2,NULL,'analytics','Consentement analytics à l\'inscription','declined','2026-02-01 14:38:55',NULL,'1','10.1.12.243','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:38:55','2026-02-01 14:38:55',NULL),(10,2,NULL,'cookies','Consentement cookies à l\'inscription','declined','2026-02-01 14:38:55',NULL,'1','10.1.12.243','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:38:55','2026-02-01 14:38:55',NULL),(11,2,NULL,'sms','Consentement sms à l\'inscription','declined','2026-02-01 14:38:55',NULL,'1','10.1.12.243','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:38:55','2026-02-01 14:38:55',NULL),(12,2,NULL,'email','Consentement email à l\'inscription','accepted','2026-02-01 14:38:55',NULL,'1','10.1.12.243','PostmanRuntime/7.51.1','mobile_app',NULL,1,NULL,NULL,'2026-02-01 14:38:55','2026-02-01 14:38:55',NULL);
/*!40000 ALTER TABLE `user_consents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_devices`
--

DROP TABLE IF EXISTS `user_devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_devices` (
  `id_device` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `expo_push_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_type` enum('ios','android','web') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nom personnalisé de l''appareil',
  `push_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_used_at` timestamp NULL DEFAULT NULL,
  `last_active` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_device`),
  UNIQUE KEY `id_device_UNIQUE` (`id_device`),
  UNIQUE KEY `uq_user_device` (`id_user`,`device_id`),
  KEY `fk_user_devices_users_idx` (`id_user`),
  CONSTRAINT `fk_user_devices_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_devices`
--

LOCK TABLES `user_devices` WRITE;
/*!40000 ALTER TABLE `user_devices` DISABLE KEYS */;
INSERT INTO `user_devices` VALUES (1,1,'expo_push_token_xyz','ios',NULL,NULL,NULL,1,NULL,'2026-02-01 16:26:45','2026-02-01 14:25:24','2026-02-01 16:26:45'),(7,2,'expo_push_token_xyz','ios','e5d2e752-7145-4f7b-b76f-c941a79b2762',NULL,NULL,1,NULL,'2026-02-01 19:56:21','2026-02-01 19:56:21','2026-02-01 19:56:21'),(8,2,NULL,'android',NULL,NULL,NULL,1,NULL,'2026-02-01 19:59:50','2026-02-01 19:59:50','2026-02-01 19:59:50');
/*!40000 ALTER TABLE `user_devices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_external_accounts`
--

DROP TABLE IF EXISTS `user_external_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_external_accounts` (
  `id_account` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `provider` enum('google','outlook','apple') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `external_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `refresh_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `expires_at` timestamp NULL DEFAULT NULL,
  `scope` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_account`),
  UNIQUE KEY `uq_user_provider` (`id_user`,`provider`),
  KEY `fk_external_accounts_users_idx` (`id_user`),
  KEY `idx_provider` (`provider`),
  CONSTRAINT `fk_external_accounts_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_external_accounts`
--

LOCK TABLES `user_external_accounts` WRITE;
/*!40000 ALTER TABLE `user_external_accounts` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_external_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_favorites`
--

DROP TABLE IF EXISTS `user_favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_favorites` (
  `id_favorite` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `salon_id` bigint unsigned NOT NULL,
  `category` varchar(255) DEFAULT 'FAVORITE' COMMENT 'FAVORITE, RECENT, RECOMMENDED',
  `notes` text,
  `rating_personal` int DEFAULT NULL COMMENT '1-5 stars',
  `visit_count` int DEFAULT '0',
  `last_visited` timestamp NULL DEFAULT NULL,
  `is_notified` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_favorite`),
  KEY `user_favorites_user_id_index` (`user_id`),
  KEY `user_favorites_salon_id_index` (`salon_id`),
  KEY `user_favorites_user_id_salon_id_index` (`user_id`,`salon_id`),
  KEY `user_favorites_category_index` (`category`),
  CONSTRAINT `user_favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `user_favorites_ibfk_2` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_favorites`
--

LOCK TABLES `user_favorites` WRITE;
/*!40000 ALTER TABLE `user_favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_preferences`
--

DROP TABLE IF EXISTS `user_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_preferences` (
  `id_preference` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `notifications` tinyint NOT NULL DEFAULT '1',
  `email_updates` tinyint NOT NULL DEFAULT '1',
  `sms_reminders` tinyint NOT NULL DEFAULT '1',
  `promotional_offers` tinyint NOT NULL DEFAULT '0',
  `theme_mode` enum('light','dark') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light',
  `timezone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Africa/Casablanca',
  `color_scheme` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'blue',
  `date_format` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DD/MM/YYYY',
  `time_format` enum('12h','24h') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '24h',
  `auto_booking_confirmation` tinyint NOT NULL DEFAULT '0',
  `profile_visibility` enum('public','private','friends') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `show_online_status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_preference`),
  UNIQUE KEY `user_preferences_id_user_unique` (`id_user`),
  KEY `user_preferences_id_user_foreign` (`id_user`),
  CONSTRAINT `user_preferences_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_preferences`
--

LOCK TABLES `user_preferences` WRITE;
/*!40000 ALTER TABLE `user_preferences` DISABLE KEYS */;
INSERT INTO `user_preferences` VALUES (1,1,1,1,0,1,'light','Africa/Casablanca','blue','DD/MM/YYYY','24h',0,'public',1,'2026-02-01 14:21:00','2026-02-01 14:21:00'),(2,2,1,1,0,1,'light','Africa/Casablanca','blue','DD/MM/YYYY','24h',0,'public',1,'2026-02-01 14:38:55','2026-02-01 14:38:55');
/*!40000 ALTER TABLE `user_preferences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_recommendations`
--

DROP TABLE IF EXISTS `user_recommendations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_recommendations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL COMMENT 'Reference to user',
  `id_service` bigint unsigned DEFAULT NULL COMMENT 'Recommended service',
  `id_barber` bigint unsigned DEFAULT NULL COMMENT 'Recommended barber',
  `recommendation_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type: based_on_history, popular, trending, personalized',
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Why this recommendation was made',
  `score` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Recommendation confidence score 0-100',
  `click_count` int NOT NULL DEFAULT '0' COMMENT 'Number of times user clicked',
  `impression_count` int NOT NULL DEFAULT '0' COMMENT 'Number of times shown to user',
  `clicked_at` timestamp NULL DEFAULT NULL COMMENT 'When user clicked',
  `expires_at` timestamp NULL DEFAULT NULL COMMENT 'When recommendation expires',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_recommendations_id_service_foreign` (`id_service`),
  KEY `user_recommendations_id_barber_foreign` (`id_barber`),
  KEY `user_recommendations_id_user_recommendation_type_index` (`id_user`,`recommendation_type`),
  KEY `user_recommendations_score_index` (`score`),
  KEY `user_recommendations_created_at_index` (`created_at`),
  KEY `user_recommendations_recommendation_type_index` (`recommendation_type`),
  CONSTRAINT `user_recommendations_id_barber_foreign` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE SET NULL,
  CONSTRAINT `user_recommendations_id_service_foreign` FOREIGN KEY (`id_service`) REFERENCES `services` (`id_service`) ON DELETE SET NULL,
  CONSTRAINT `user_recommendations_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_recommendations`
--

LOCK TABLES `user_recommendations` WRITE;
/*!40000 ALTER TABLE `user_recommendations` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_recommendations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_sessions`
--

DROP TABLE IF EXISTS `user_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_sessions` (
  `id_session` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `token_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `device_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `os` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_activity` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_session`),
  UNIQUE KEY `user_sessions_token_hash_unique` (`token_hash`),
  KEY `user_sessions_id_user_index` (`id_user`),
  KEY `user_sessions_token_hash_index` (`token_hash`),
  CONSTRAINT `user_sessions_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_sessions`
--

LOCK TABLES `user_sessions` WRITE;
/*!40000 ALTER TABLE `user_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL COMMENT 'Date de vérification de l''email',
  `phone_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL COMMENT 'Date de vérification du téléphone',
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_changed_at` timestamp NULL DEFAULT NULL COMMENT 'Date du dernier changement de mot de passe',
  `primary_role` enum('client','barber','salon_owner','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'client',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_picture_url` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active_roles` json DEFAULT NULL,
  `roles_data` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
  `language` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FR',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email_UNIQUE` (`email`),
  UNIQUE KEY `phone_number_UNIQUE` (`phone_number`),
  UNIQUE KEY `phone_number` (`phone_number`),
  KEY `idx_is_active` (`is_active`),
  KEY `idx_primary_role` (`primary_role`),
  KEY `users_email_verified_at_index` (`email_verified_at`),
  KEY `users_phone_verified_at_index` (`phone_verified_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'user_33612345683_1769955660@barbero.local',NULL,'+212612345678',NULL,'$2y$12$5cIP04O8O.JJRJOMcyN.geg9.0pB1vFol6A9VjCSFosOPwGKpXIba',NULL,'client','Nouveau Nom',NULL,NULL,NULL,1,0,'FR','2026-02-01 14:21:00','2026-02-01 17:17:41',NULL,'2026-02-01 16:31:19'),(2,'medmed.oundir@gmail.com',NULL,'+33612345682',NULL,'$2y$12$7cq3d2Wy9LDWp0o6.g4KsOME08OrfXOxB/5tU5H.BVx0rcucg7A3W',NULL,'client','Test User',NULL,NULL,NULL,1,0,'FR','2026-02-01 14:38:55','2026-02-01 19:56:21',NULL,'2026-02-01 19:56:21');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `waitlist`
--

DROP TABLE IF EXISTS `waitlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `waitlist` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `salon_id` bigint unsigned NOT NULL,
  `barber_id` bigint unsigned DEFAULT NULL,
  `service_id` bigint unsigned DEFAULT NULL,
  `preferred_datetime` datetime NOT NULL COMMENT 'Horaire préféré souhaité',
  `position` int NOT NULL COMMENT 'Position dans la liste d''attente',
  `status` enum('waiting','notified','confirmed','cancelled','expired') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'waiting',
  `notified_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL COMMENT 'Expiration de la notification',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `waitlist_user_id_index` (`user_id`),
  KEY `waitlist_salon_id_index` (`salon_id`),
  KEY `waitlist_barber_id_index` (`barber_id`),
  KEY `waitlist_service_id_index` (`service_id`),
  KEY `waitlist_status_index` (`status`),
  KEY `waitlist_preferred_datetime_index` (`preferred_datetime`),
  CONSTRAINT `waitlist_barber_id_foreign` FOREIGN KEY (`barber_id`) REFERENCES `barbers` (`id_barber`) ON DELETE SET NULL,
  CONSTRAINT `waitlist_salon_id_foreign` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE,
  CONSTRAINT `waitlist_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id_service`) ON DELETE SET NULL,
  CONSTRAINT `waitlist_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `waitlist`
--

LOCK TABLES `waitlist` WRITE;
/*!40000 ALTER TABLE `waitlist` DISABLE KEYS */;
/*!40000 ALTER TABLE `waitlist` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Final view structure for view `salon_dashboard_stats`
--

/*!50001 DROP VIEW IF EXISTS `salon_dashboard_stats`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`xu2iezts3ucvtwdc`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `salon_dashboard_stats` AS select `s`.`id_salon` AS `id_salon`,`s`.`name` AS `name`,`s`.`rating` AS `rating`,`s`.`total_reviews` AS `total_reviews`,count(distinct `r`.`id_reservation`) AS `total_reservations`,count(distinct `r`.`id_client`) AS `unique_clients`,coalesce(sum((case when (`r`.`status` = 'COMPLETED') then `r`.`total_price` else 0 end)),0) AS `total_revenue`,avg((case when (`r`.`status` = 'COMPLETED') then `r`.`total_price` else NULL end)) AS `avg_reservation_value`,count(distinct `b`.`id_barber`) AS `total_barbers`,min(`r`.`reservation_date`) AS `first_reservation_date`,max(`r`.`reservation_date`) AS `last_reservation_date` from ((`salons` `s` left join `reservations` `r` on((`s`.`id_salon` = `r`.`id_salon`))) left join `barbers` `b` on((`s`.`id_salon` = `b`.`id_salon`))) where (`s`.`is_active` = true) group by `s`.`id_salon`,`s`.`name`,`s`.`rating`,`s`.`total_reviews` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `todays_reservations`
--

/*!50001 DROP VIEW IF EXISTS `todays_reservations`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`xu2iezts3ucvtwdc`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `todays_reservations` AS select `r`.`id_reservation` AS `id_reservation`,`r`.`id_client` AS `id_client`,`r`.`id_salon` AS `id_salon`,`r`.`reservation_date` AS `reservation_date`,`r`.`start_time` AS `start_time`,`r`.`end_time` AS `end_time`,`r`.`total_price` AS `total_price`,`r`.`status` AS `status`,`c`.`id_user` AS `client_user_id`,`u`.`name` AS `client_name`,`u`.`phone_number` AS `client_phone`,`s`.`name` AS `salon_name`,`ub`.`name` AS `barber_name`,`sv`.`name` AS `service_name`,`rs`.`start_time` AS `service_start_time`,`rs`.`end_time` AS `service_end_time`,`rs`.`status` AS `service_status` from (((((((`reservations` `r` join `clients` `c` on((`r`.`id_client` = `c`.`id_clients`))) join `users` `u` on((`c`.`id_user` = `u`.`id_user`))) join `salons` `s` on((`r`.`id_salon` = `s`.`id_salon`))) join `reservation_service_items` `rs` on((`r`.`id_reservation` = `rs`.`id_reservation`))) join `services` `sv` on((`rs`.`id_service` = `sv`.`id_service`))) join `barbers` `b` on((`rs`.`id_barber` = `b`.`id_barber`))) join `users` `ub` on((`b`.`id_user` = `ub`.`id_user`))) where (cast(`r`.`reservation_date` as date) = curdate()) order by `r`.`start_time`,`rs`.`order_index` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-02-01 23:53:20
