-- MySQL dump 10.13  Distrib 8.0.43, for Win64 (x86_64)
--
-- Host: oliadkuxrl9xdugh.chr7pe7iynqr.eu-west-1.rds.amazonaws.com    Database: jx5lkx19j5ly39me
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

--
-- GTID state at the beginning of the backup 
--

-- /*!80000 SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ '' */ (commenté pour RDS/JawDB compatibility)

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `ip_address` text COLLATE utf8mb4_unicode_ci,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_subject` (`subject_type`,`subject_id`),
  KEY `idx_causer` (`causer_type`,`causer_id`),
  KEY `idx_log_name` (`log_name`)
) ENGINE=InnoDB AUTO_INCREMENT=387 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.34.131',NULL,'success','2026-01-15 18:23:46','2026-01-15 18:23:46'),(2,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barber@barbero.com',NULL,NULL,NULL,NULL,NULL,'10.1.35.202',NULL,'failed','2026-01-15 19:12:21','2026-01-15 19:12:21'),(3,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.35.202',NULL,'success','2026-01-15 19:12:31','2026-01-15 19:12:31'),(4,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barbero@barbero.com',NULL,NULL,NULL,NULL,NULL,'10.1.37.65',NULL,'failed','2026-01-16 17:31:50','2026-01-16 17:31:50'),(5,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.37.65',NULL,'success','2026-01-16 17:32:18','2026-01-16 17:32:18'),(6,'auth','login','Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.23.220',NULL,'success','2026-01-16 21:11:24','2026-01-16 21:11:24'),(7,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.41.89',NULL,'success','2026-01-17 09:10:58','2026-01-17 09:10:58'),(8,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.35.32',NULL,'success','2026-01-17 12:05:15','2026-01-17 12:05:15'),(9,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.9.62',NULL,'success','2026-01-17 20:42:32','2026-01-17 20:42:32'),(10,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.40.214',NULL,'success','2026-01-18 11:26:32','2026-01-18 11:26:32'),(11,NULL,NULL,'Portfolio item created: Dhhdh',NULL,NULL,NULL,NULL,NULL,'10.1.46.34','okhttp/4.12.0','success','2026-01-18 11:38:34','2026-01-18 11:38:34'),(12,NULL,NULL,'Portfolio item created: Hshshh',NULL,NULL,NULL,NULL,NULL,'10.1.5.78','okhttp/4.12.0','success','2026-01-18 11:40:51','2026-01-18 11:40:51'),(13,NULL,NULL,'Portfolio item created: Hdhdhd',NULL,NULL,NULL,NULL,NULL,'10.1.34.131','okhttp/4.12.0','success','2026-01-18 11:53:00','2026-01-18 11:53:00'),(14,NULL,NULL,'Portfolio item created: Ghhs',NULL,NULL,NULL,NULL,NULL,'10.1.47.199','okhttp/4.12.0','success','2026-01-18 12:37:09','2026-01-18 12:37:09'),(15,NULL,NULL,'Portfolio item created: Dhhdh',NULL,NULL,NULL,NULL,NULL,'10.1.40.214','okhttp/4.12.0','success','2026-01-18 12:47:46','2026-01-18 12:47:46'),(16,NULL,NULL,'Portfolio item created: Hdhdh',NULL,NULL,NULL,NULL,NULL,'10.1.5.78','okhttp/4.12.0','success','2026-01-18 12:51:52','2026-01-18 12:51:52'),(17,NULL,NULL,'Portfolio item created: Hhvjbjt',NULL,NULL,NULL,NULL,NULL,'10.1.5.78','okhttp/4.12.0','success','2026-01-18 12:57:22','2026-01-18 12:57:22'),(18,NULL,NULL,'Portfolio item created: Hhvjbjt',NULL,NULL,NULL,NULL,NULL,'10.1.5.204','okhttp/4.12.0','success','2026-01-18 13:19:07','2026-01-18 13:19:07'),(19,NULL,NULL,'Portfolio item created: Hhvjbjt',NULL,NULL,NULL,NULL,NULL,'10.1.5.204','okhttp/4.12.0','success','2026-01-18 13:20:08','2026-01-18 13:20:08'),(20,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.10.202',NULL,'success','2026-01-18 13:45:32','2026-01-18 13:45:32'),(21,NULL,NULL,'Portfolio item created: Zyzhh',NULL,NULL,NULL,NULL,NULL,'10.1.37.65','okhttp/4.12.0','success','2026-01-18 15:49:52','2026-01-18 15:49:52'),(22,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.10.202',NULL,'success','2026-01-18 16:16:45','2026-01-18 16:16:45'),(23,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.23.187',NULL,'success','2026-01-19 11:03:22','2026-01-19 11:03:22'),(24,NULL,NULL,'Portfolio item created: uytre',NULL,NULL,NULL,NULL,NULL,'10.1.8.170','okhttp/4.12.0','success','2026-01-19 11:13:54','2026-01-19 11:13:54'),(25,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 11:54:35','2026-01-19 11:54:35'),(26,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 11:55:11','2026-01-19 11:55:11'),(27,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 11:58:39','2026-01-19 11:58:39'),(28,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 11:59:10','2026-01-19 11:59:10'),(29,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 11:59:55','2026-01-19 11:59:55'),(30,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 12:00:58','2026-01-19 12:00:58'),(31,NULL,'barber.create_holiday','Created holiday from 2026-02-01 to 2026-02-03',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 12:08:06','2026-01-19 12:08:06'),(32,NULL,'barber.create_holiday','Created holiday from 2026-02-01 to 2026-02-03',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 12:21:23','2026-01-19 12:21:23'),(33,NULL,'barber.delete_holiday','Deleted holiday ID: 1',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 12:21:30','2026-01-19 12:21:30'),(34,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 13:10:08','2026-01-19 13:10:08'),(35,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 13:27:44','2026-01-19 13:27:44'),(36,NULL,'barber.create_holiday','Created holiday from 2026-01-19 to 2026-01-22',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 13:41:33','2026-01-19 13:41:33'),(37,NULL,'barber.delete_holiday','Deleted holiday ID: 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 13:43:47','2026-01-19 13:43:47'),(38,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:16:36','2026-01-19 16:16:36'),(39,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:16:56','2026-01-19 16:16:56'),(40,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:19:22','2026-01-19 16:19:22'),(41,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:21:04','2026-01-19 16:21:04'),(42,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:21:06','2026-01-19 16:21:06'),(43,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:21:55','2026-01-19 16:21:55'),(44,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:41:48','2026-01-19 16:41:48'),(45,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:41:56','2026-01-19 16:41:56'),(46,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:41:59','2026-01-19 16:41:59'),(47,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 16:48:38','2026-01-19 16:48:38'),(48,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.39.41',NULL,'success','2026-01-19 19:18:40','2026-01-19 19:18:40'),(49,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.35.202',NULL,'success','2026-01-19 19:21:44','2026-01-19 19:21:44'),(50,NULL,'UPDATE_BOOKING_SETTINGS','Updated booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.35.202',NULL,'success','2026-01-19 19:22:25','2026-01-19 19:22:25'),(51,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'success','2026-01-19 19:23:25','2026-01-19 19:23:25'),(52,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.204',NULL,'success','2026-01-19 19:24:40','2026-01-19 19:24:40'),(53,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.78',NULL,'success','2026-01-19 19:31:32','2026-01-19 19:31:32'),(54,NULL,'barber.update_working_hours','Updated working hours',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 19:32:16','2026-01-19 19:32:16'),(55,NULL,'UPDATE_BOOKING_SETTINGS','Updated booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.8.170',NULL,'success','2026-01-19 19:32:24','2026-01-19 19:32:24'),(56,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.0.237',NULL,'success','2026-01-19 19:35:47','2026-01-19 19:35:47'),(57,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.9.190',NULL,'success','2026-01-19 19:36:32','2026-01-19 19:36:32'),(58,NULL,'barber.update_notification_settings','Updated notification preferences',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'success','2026-01-19 19:37:03','2026-01-19 19:37:03'),(59,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.37.65',NULL,'success','2026-01-19 19:42:46','2026-01-19 19:42:46'),(60,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.204',NULL,'success','2026-01-19 19:44:24','2026-01-19 19:44:24'),(61,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.78',NULL,'success','2026-01-19 19:44:24','2026-01-19 19:44:24'),(62,NULL,'UPDATE_SECURITY_SETTINGS','Updated security settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.187',NULL,'success','2026-01-19 19:45:55','2026-01-19 19:45:55'),(63,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.30.58',NULL,'success','2026-01-19 19:49:47','2026-01-19 19:49:47'),(64,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.35.202',NULL,'success','2026-01-19 19:50:32','2026-01-19 19:50:32'),(65,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.35.202',NULL,'success','2026-01-19 19:50:32','2026-01-19 19:50:32'),(66,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.8.170',NULL,'success','2026-01-19 19:50:32','2026-01-19 19:50:32'),(67,NULL,'CHANGE_PASSWORD','Validation error',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'error','2026-01-19 19:54:52','2026-01-19 19:54:52'),(68,NULL,'CHANGE_PASSWORD','Validation error',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'error','2026-01-19 19:56:19','2026-01-19 19:56:19'),(69,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-19 19:57:03','2026-01-19 19:57:03'),(70,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-19 19:57:04','2026-01-19 19:57:04'),(71,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.250',NULL,'success','2026-01-19 19:57:04','2026-01-19 19:57:04'),(72,NULL,'CHANGE_PASSWORD','Invalid current password',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'error','2026-01-19 19:57:18','2026-01-19 19:57:18'),(73,NULL,'CHANGE_PASSWORD','Password changed successfully',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-19 19:57:41','2026-01-19 19:57:41'),(74,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.27.2',NULL,'success','2026-01-19 20:00:02','2026-01-19 20:00:02'),(75,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.8.170',NULL,'success','2026-01-19 20:00:03','2026-01-19 20:00:03'),(76,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.35.202',NULL,'success','2026-01-19 20:00:03','2026-01-19 20:00:03'),(77,NULL,'CHANGE_PASSWORD','Password changed successfully',NULL,NULL,NULL,NULL,NULL,'10.1.8.170',NULL,'success','2026-01-19 20:00:33','2026-01-19 20:00:33'),(78,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.25.78',NULL,'success','2026-01-19 20:07:19','2026-01-19 20:07:19'),(79,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.187',NULL,'success','2026-01-19 20:07:19','2026-01-19 20:07:19'),(80,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.187',NULL,'success','2026-01-19 20:07:19','2026-01-19 20:07:19'),(81,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barber@barbero.com',NULL,NULL,NULL,NULL,NULL,'10.1.9.190',NULL,'failed','2026-01-19 20:11:12','2026-01-19 20:11:12'),(82,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.9.190',NULL,'success','2026-01-19 20:11:22','2026-01-19 20:11:22'),(83,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.23.220',NULL,'success','2026-01-19 20:14:35','2026-01-19 20:14:35'),(84,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'success','2026-01-19 20:34:37','2026-01-19 20:34:37'),(85,NULL,'DELETE_CURRENT_SESSION','Current session terminated (logout)',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'success','2026-01-19 20:35:00','2026-01-19 20:35:00'),(86,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.10.202',NULL,'success','2026-01-20 09:33:48','2026-01-20 09:33:48'),(87,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.39.41',NULL,'success','2026-01-20 09:33:48','2026-01-20 09:33:48'),(88,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.9.62',NULL,'success','2026-01-20 09:33:48','2026-01-20 09:33:48'),(89,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.78',NULL,'success','2026-01-20 09:38:11','2026-01-20 09:38:11'),(90,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.250',NULL,'success','2026-01-20 09:38:11','2026-01-20 09:38:11'),(91,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.5.78',NULL,'success','2026-01-20 09:38:11','2026-01-20 09:38:11'),(92,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.5.78',NULL,'success','2026-01-20 09:38:32','2026-01-20 09:38:32'),(93,NULL,'UPDATE_SECURITY_SETTINGS','Validation error',NULL,NULL,NULL,NULL,NULL,'10.1.5.78',NULL,'error','2026-01-20 09:38:51','2026-01-20 09:38:51'),(94,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-20 09:40:59','2026-01-20 09:40:59'),(95,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.28.158',NULL,'success','2026-01-20 09:40:59','2026-01-20 09:40:59'),(96,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-20 09:40:59','2026-01-20 09:40:59'),(97,NULL,'UPDATE_SECURITY_SETTINGS','Updated security settings',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-20 09:41:07','2026-01-20 09:41:07'),(98,NULL,'UPDATE_SECURITY_SETTINGS','Updated security settings',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-20 09:41:27','2026-01-20 09:41:27'),(99,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.9.190',NULL,'success','2026-01-20 09:42:51','2026-01-20 09:42:51'),(100,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.10.202',NULL,'success','2026-01-20 09:42:51','2026-01-20 09:42:51'),(101,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.5.250',NULL,'success','2026-01-20 09:42:52','2026-01-20 09:42:52'),(102,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.10.202',NULL,'success','2026-01-20 09:43:10','2026-01-20 09:43:10'),(103,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.10.202',NULL,'success','2026-01-20 09:44:08','2026-01-20 09:44:08'),(104,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.23.220',NULL,'success','2026-01-20 09:44:08','2026-01-20 09:44:08'),(105,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.39.41',NULL,'success','2026-01-20 09:44:08','2026-01-20 09:44:08'),(106,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.9.190',NULL,'success','2026-01-20 09:45:42','2026-01-20 09:45:42'),(107,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.0.237',NULL,'success','2026-01-20 09:45:42','2026-01-20 09:45:42'),(108,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.35.32',NULL,'success','2026-01-20 09:45:42','2026-01-20 09:45:42'),(109,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.0.237',NULL,'success','2026-01-20 09:45:47','2026-01-20 09:45:47'),(110,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.9.190',NULL,'success','2026-01-20 09:45:47','2026-01-20 09:45:47'),(111,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.0.237',NULL,'success','2026-01-20 09:45:47','2026-01-20 09:45:47'),(112,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.9.62',NULL,'success','2026-01-20 09:47:47','2026-01-20 09:47:47'),(113,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.9.62',NULL,'success','2026-01-20 09:47:47','2026-01-20 09:47:47'),(114,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.41.89',NULL,'success','2026-01-20 09:47:47','2026-01-20 09:47:47'),(115,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.9.62',NULL,'success','2026-01-20 09:47:53','2026-01-20 09:47:53'),(116,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.250',NULL,'success','2026-01-20 09:47:53','2026-01-20 09:47:53'),(117,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.9.62',NULL,'success','2026-01-20 09:47:53','2026-01-20 09:47:53'),(118,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.9.190',NULL,'success','2026-01-20 09:49:12','2026-01-20 09:49:12'),(119,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.41.89',NULL,'success','2026-01-20 09:49:12','2026-01-20 09:49:12'),(120,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.9.190',NULL,'success','2026-01-20 09:49:12','2026-01-20 09:49:12'),(121,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.25.78',NULL,'success','2026-01-20 09:49:16','2026-01-20 09:49:16'),(122,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.5.250',NULL,'success','2026-01-20 09:49:16','2026-01-20 09:49:16'),(123,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.41.89',NULL,'success','2026-01-20 09:49:16','2026-01-20 09:49:16'),(124,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.37.65',NULL,'success','2026-01-20 09:50:19','2026-01-20 09:50:19'),(125,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'success','2026-01-20 09:50:19','2026-01-20 09:50:19'),(126,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-20 09:50:19','2026-01-20 09:50:19'),(127,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.47.199',NULL,'success','2026-01-20 09:50:27','2026-01-20 09:50:27'),(128,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.37.65',NULL,'success','2026-01-20 09:50:27','2026-01-20 09:50:27'),(129,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'success','2026-01-20 09:50:27','2026-01-20 09:50:27'),(130,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.47.199',NULL,'success','2026-01-20 09:51:12','2026-01-20 09:51:12'),(131,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-20 09:51:12','2026-01-20 09:51:12'),(132,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.8.170',NULL,'success','2026-01-20 09:51:12','2026-01-20 09:51:12'),(133,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.37.65',NULL,'success','2026-01-20 09:51:17','2026-01-20 09:51:17'),(134,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.40.214',NULL,'success','2026-01-20 09:51:17','2026-01-20 09:51:17'),(135,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'success','2026-01-20 09:51:17','2026-01-20 09:51:17'),(136,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.27.2',NULL,'success','2026-01-20 09:56:25','2026-01-20 09:56:25'),(137,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.28.158',NULL,'success','2026-01-20 09:56:25','2026-01-20 09:56:25'),(138,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.5.204',NULL,'success','2026-01-20 09:56:25','2026-01-20 09:56:25'),(139,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.28.158',NULL,'success','2026-01-20 09:56:32','2026-01-20 09:56:32'),(140,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.220',NULL,'success','2026-01-20 09:56:32','2026-01-20 09:56:32'),(141,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.27.2',NULL,'success','2026-01-20 09:56:32','2026-01-20 09:56:32'),(142,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.28.158',NULL,'success','2026-01-20 09:56:38','2026-01-20 09:56:38'),(143,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.220',NULL,'success','2026-01-20 09:56:38','2026-01-20 09:56:38'),(144,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.5.204',NULL,'success','2026-01-20 09:56:38','2026-01-20 09:56:38'),(145,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.28.158',NULL,'success','2026-01-20 09:59:45','2026-01-20 09:59:45'),(146,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.35.202',NULL,'success','2026-01-20 09:59:45','2026-01-20 09:59:45'),(147,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.27.2',NULL,'success','2026-01-20 09:59:45','2026-01-20 09:59:45'),(148,'auth','login','Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.9.190',NULL,'success','2026-01-20 10:02:59','2026-01-20 10:02:59'),(149,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: barbero.bro.ma@gmail.com',NULL,NULL,NULL,NULL,NULL,'10.1.0.237',NULL,'failed','2026-01-20 11:18:04','2026-01-20 11:18:04'),(150,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.0.237',NULL,'success','2026-01-20 11:18:39','2026-01-20 11:18:39'),(151,'barber','update','Coiffeur modifié: Mohammed Hassan','App\\Models\\Barber',1,'App\\Models\\User',1,NULL,'10.1.0.237','okhttp/4.12.0','success','2026-01-20 11:24:49','2026-01-20 11:24:49'),(152,'auth','logout','Déconnexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.23.122',NULL,'success','2026-01-20 11:33:20','2026-01-20 11:33:20'),(153,'auth','login','Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.27.243',NULL,'success','2026-01-20 11:35:16','2026-01-20 11:35:16'),(154,'auth','logout','Déconnexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.35.32',NULL,'success','2026-01-20 11:36:50','2026-01-20 11:36:50'),(155,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: ali.owner@barbero.compassword123',NULL,NULL,NULL,NULL,NULL,'10.1.23.187',NULL,'failed','2026-01-20 11:50:13','2026-01-20 11:50:13'),(156,'auth','login','Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.23.187',NULL,'success','2026-01-20 11:50:23','2026-01-20 11:50:23'),(157,'auth','logout','Déconnexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.23.187',NULL,'success','2026-01-20 11:50:35','2026-01-20 11:50:35'),(158,'auth','login','Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.27.243',NULL,'success','2026-01-20 11:53:34','2026-01-20 11:53:34'),(159,'auth','logout','Déconnexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.5.204',NULL,'success','2026-01-20 11:58:50','2026-01-20 11:58:50'),(160,'auth','login','Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.5.204',NULL,'success','2026-01-20 11:59:26','2026-01-20 11:59:26'),(161,'auth','login','Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.8.170',NULL,'success','2026-01-20 12:17:41','2026-01-20 12:17:41'),(162,'salon','update','Salon mis à jour: Barbero Premium Paris','App\\Models\\Salon',1,'App\\Models\\User',1,NULL,'10.1.5.250','okhttp/4.12.0','success','2026-01-20 12:53:43','2026-01-20 12:53:43'),(163,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.9.62',NULL,'success','2026-01-20 13:53:57','2026-01-20 13:53:57'),(164,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.39.41',NULL,'success','2026-01-20 13:55:56','2026-01-20 13:55:56'),(165,'salon','update','Salon mis à jour: Barbero Premium Paris','App\\Models\\Salon',1,'App\\Models\\User',1,NULL,'10.1.39.41','okhttp/4.12.0','success','2026-01-20 13:56:00','2026-01-20 13:56:00'),(166,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.39.41',NULL,'success','2026-01-20 13:57:33','2026-01-20 13:57:33'),(167,'salon','update','Salon mis à jour: Barbero Premium Paris','App\\Models\\Salon',1,'App\\Models\\User',1,NULL,'10.1.39.41','okhttp/4.12.0','success','2026-01-20 13:57:40','2026-01-20 13:57:40'),(168,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.23.187',NULL,'success','2026-01-20 13:58:47','2026-01-20 13:58:47'),(169,'auth','login','Connexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.23.220',NULL,'success','2026-01-20 13:59:56','2026-01-20 13:59:56'),(170,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.23.220',NULL,'success','2026-01-20 14:00:09','2026-01-20 14:00:09'),(171,NULL,'SALON_IMAGE_DELETED','Deleted image for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.47.199',NULL,'success','2026-01-20 14:18:03','2026-01-20 14:18:03'),(172,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.5.250',NULL,'success','2026-01-20 14:25:02','2026-01-20 14:25:02'),(173,'salon','update','Salon mis à jour: Barbero Premium Paris','App\\Models\\Salon',1,'App\\Models\\User',1,NULL,'10.1.5.250','okhttp/4.12.0','success','2026-01-20 14:25:08','2026-01-20 14:25:08'),(174,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.37.65',NULL,'success','2026-01-20 14:44:04','2026-01-20 14:44:04'),(175,'salon','update','Salon mis à jour: Barbero Premium Paris','App\\Models\\Salon',1,'App\\Models\\User',1,NULL,'10.1.37.65','okhttp/4.12.0','success','2026-01-20 14:44:13','2026-01-20 14:44:13'),(176,NULL,'SALON_LOGO_UPLOADED','Uploaded and set as logo image for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.25.78',NULL,'success','2026-01-20 14:57:10','2026-01-20 14:57:10'),(177,'salon','update','Salon mis à jour: Barbero Premium Paris','App\\Models\\Salon',1,'App\\Models\\User',1,NULL,'10.1.25.78','okhttp/4.12.0','success','2026-01-20 14:57:15','2026-01-20 14:57:15'),(178,NULL,'SALON_COVER_UPLOADED','Uploaded and set as cover image for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.5.204',NULL,'success','2026-01-20 15:01:03','2026-01-20 15:01:03'),(179,'salon','update','Salon mis à jour: Barbero Premium Paris','App\\Models\\Salon',1,'App\\Models\\User',1,NULL,'10.1.5.204','okhttp/4.12.0','success','2026-01-20 15:01:09','2026-01-20 15:01:09'),(180,NULL,'SALON_IMAGE_DELETED','Deleted image for salon Barbero Premium Paris',NULL,NULL,NULL,NULL,NULL,'10.1.28.158',NULL,'success','2026-01-20 15:05:45','2026-01-20 15:05:45'),(181,'salon','update','Salon mis à jour: Barbero Premium Paris','App\\Models\\Salon',1,'App\\Models\\User',1,NULL,'10.1.28.158','okhttp/4.12.0','success','2026-01-20 15:05:48','2026-01-20 15:05:48'),(182,'service','create','Service créé: tkri3a pour le salon: Barbero Premium Paris','App\\Models\\Service',4,'App\\Models\\User',1,NULL,'10.1.25.78','okhttp/4.12.0','success','2026-01-20 21:32:15','2026-01-20 21:32:15'),(183,'auth','logout','Déconnexion réussie','App\\Models\\User',1,'App\\Models\\User',1,NULL,'10.1.41.89',NULL,'success','2026-01-20 22:14:56','2026-01-20 22:14:56'),(184,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: simoo@test.com',NULL,NULL,NULL,NULL,NULL,'10.1.0.237',NULL,'failed','2026-01-20 22:20:37','2026-01-20 22:20:37'),(185,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barber@barbero.com',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'failed','2026-01-20 22:22:19','2026-01-20 22:22:19'),(186,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.23.122',NULL,'success','2026-01-20 22:22:33','2026-01-20 22:22:33'),(187,'barber','attach_services','Services ajoutés au coiffeur: Mohammed Hassan','App\\Models\\Barber',1,'App\\Models\\User',2,NULL,'10.1.5.78','okhttp/4.12.0','success','2026-01-21 11:28:32','2026-01-21 11:28:32'),(188,'barber','attach_services','Services ajoutés au coiffeur: Mohammed Hassan','App\\Models\\Barber',1,'App\\Models\\User',2,NULL,'10.1.9.190','okhttp/4.12.0','success','2026-01-21 11:31:20','2026-01-21 11:31:20'),(189,'barber','attach_services','Services ajoutés au coiffeur: Mohammed Hassan','App\\Models\\Barber',1,'App\\Models\\User',2,NULL,'10.1.9.190','okhttp/4.12.0','success','2026-01-21 11:32:17','2026-01-21 11:32:17'),(190,'barber','detach_service','Service supprimé du coiffeur: Mohammed Hassan (Service ID: 1)','App\\Models\\Barber',1,'App\\Models\\User',2,NULL,'10.1.8.170','okhttp/4.12.0','success','2026-01-21 11:43:04','2026-01-21 11:43:04'),(191,'barber','attach_services','Services ajoutés au coiffeur: Mohammed Hassan','App\\Models\\Barber',1,'App\\Models\\User',2,NULL,'10.1.8.170','okhttp/4.12.0','success','2026-01-21 11:43:12','2026-01-21 11:43:12'),(192,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.27.2',NULL,'success','2026-01-21 11:53:42','2026-01-21 11:53:42'),(193,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.8.170',NULL,'success','2026-01-21 11:53:42','2026-01-21 11:53:42'),(194,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.187',NULL,'success','2026-01-21 11:53:42','2026-01-21 11:53:42'),(195,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.37.65',NULL,'success','2026-01-22 16:35:29','2026-01-22 16:35:29'),(196,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.8.166',NULL,'success','2026-01-22 17:29:48','2026-01-22 17:29:48'),(197,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.8.166',NULL,'success','2026-01-22 17:29:48','2026-01-22 17:29:48'),(198,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.42.166',NULL,'success','2026-01-22 17:29:49','2026-01-22 17:29:49'),(199,'auth','logout','Déconnexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.34.131',NULL,'success','2026-01-22 18:35:37','2026-01-22 18:35:37'),(200,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barber@barbero.co',NULL,NULL,NULL,NULL,NULL,'10.1.5.78',NULL,'failed','2026-01-22 19:03:09','2026-01-22 19:03:09'),(201,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.39.41',NULL,'success','2026-01-22 19:04:10','2026-01-22 19:04:10'),(202,'auth','logout','Déconnexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.39.41',NULL,'success','2026-01-22 19:08:42','2026-01-22 19:08:42'),(203,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.39.41',NULL,'success','2026-01-22 19:09:09','2026-01-22 19:09:09'),(204,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.37.65',NULL,'success','2026-01-22 21:14:02','2026-01-22 21:14:02'),(205,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.15.137',NULL,'success','2026-01-22 21:14:45','2026-01-22 21:14:45'),(206,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.37.65',NULL,'success','2026-01-22 21:14:45','2026-01-22 21:14:45'),(207,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.15.137',NULL,'success','2026-01-22 21:14:45','2026-01-22 21:14:45'),(208,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.220',NULL,'success','2026-01-22 21:17:15','2026-01-22 21:17:15'),(209,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.37.65',NULL,'success','2026-01-22 21:17:15','2026-01-22 21:17:15'),(210,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.34.131',NULL,'success','2026-01-22 21:17:15','2026-01-22 21:17:15'),(211,'auth','registration','Création initiale du compte client','App\\Models\\User',7,'App\\Models\\User',7,NULL,'10.1.34.131',NULL,'success','2026-01-23 21:49:04','2026-01-23 21:49:04'),(212,'auth','logout','Déconnexion réussie','App\\Models\\User',7,'App\\Models\\User',7,NULL,'10.1.23.187',NULL,'success','2026-01-24 14:32:44','2026-01-24 14:32:44'),(213,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barber@barbero.com',NULL,NULL,NULL,NULL,NULL,'10.1.40.147',NULL,'failed','2026-01-24 19:57:03','2026-01-24 19:57:03'),(214,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.40.147',NULL,'success','2026-01-24 19:57:09','2026-01-24 19:57:09'),(215,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohamed.barber@barbero.com',NULL,NULL,NULL,NULL,NULL,'10.1.35.202',NULL,'failed','2026-01-24 20:22:17','2026-01-24 20:22:17'),(216,'auth','logout','Déconnexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.24.213',NULL,'success','2026-01-24 20:23:10','2026-01-24 20:23:10'),(217,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.35.205',NULL,'success','2026-01-24 20:23:33','2026-01-24 20:23:33'),(218,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barber@barbero.com',NULL,NULL,NULL,NULL,NULL,'10.1.3.151',NULL,'failed','2026-01-25 18:05:42','2026-01-25 18:05:42'),(219,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.3.151',NULL,'success','2026-01-25 18:05:48','2026-01-25 18:05:48'),(220,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.35.245',NULL,'success','2026-01-25 18:09:48','2026-01-25 18:09:48'),(221,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.12.39',NULL,'success','2026-01-25 18:09:48','2026-01-25 18:09:48'),(222,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.32.104',NULL,'success','2026-01-25 18:09:48','2026-01-25 18:09:48'),(223,'auth','logout','Déconnexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.12.39',NULL,'success','2026-01-25 18:14:45','2026-01-25 18:14:45'),(224,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.12.39',NULL,'success','2026-01-25 18:15:24','2026-01-25 18:15:24'),(225,'auth','logout','Déconnexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.29.100',NULL,'success','2026-01-26 15:46:03','2026-01-26 15:46:03'),(226,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.29.100',NULL,'success','2026-01-26 15:46:44','2026-01-26 15:46:44'),(227,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.29.100',NULL,'success','2026-01-26 15:50:20','2026-01-26 15:50:20'),(228,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.29.100',NULL,'success','2026-01-26 15:50:20','2026-01-26 15:50:20'),(229,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.27.222',NULL,'success','2026-01-26 15:50:20','2026-01-26 15:50:20'),(230,'auth','logout','Déconnexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.19.79',NULL,'success','2026-01-26 16:53:50','2026-01-26 16:53:50'),(231,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.19.79',NULL,'success','2026-01-26 16:54:17','2026-01-26 16:54:17'),(232,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.5.152',NULL,'success','2026-01-26 21:45:44','2026-01-26 21:45:44'),(233,'auth','role_added','Rôle de propriétaire de salon ajouté au compte','App\\Models\\SalonOwner',2,'App\\Models\\User',2,NULL,'10.1.29.100','okhttp/4.12.0','success','2026-01-27 20:51:42','2026-01-27 20:51:42'),(234,'salon','create','Erreur lors de la création du salon: SQLSTATE[01000]: Warning: 1265 Data truncated for column \'price_range\' at row 1 (Connection: mysql, SQL: insert into `salons` (`name`, `description`, `address`, `city`, `latitude`, `longitude`, `phone`, `email`, `currency`, `cancellation_window_hours`, `price_range`, `capacity`, `id_owner`, `is_active`, `status`, `rating`, `total_reviews`, `updated_at`, `created_at`) values (wahda, azertyuiop, el madhar, Béni Mellal, 32.341883075717, -6.3429492339492, 0600093437, azerty@gmail.com, MAD, 24, standard, 2, 2, 1, PENDING, 0, 0, 2026-01-27 20:55:20, 2026-01-27 20:55:20))',NULL,NULL,'App\\Models\\User',2,NULL,'10.1.41.123','okhttp/4.12.0','failed','2026-01-27 20:55:20','2026-01-27 20:55:20'),(235,'auth','logout','Déconnexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.3.151',NULL,'success','2026-01-27 21:18:07','2026-01-27 21:18:07'),(236,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barber@gmail.com',NULL,NULL,NULL,NULL,NULL,'10.1.3.151',NULL,'failed','2026-01-27 21:18:44','2026-01-27 21:18:44'),(237,'auth','login_failed','Tentative de connexion échouée - Identifiants invalides - Email/Phone: mohammed.barber@gmail.com',NULL,NULL,NULL,NULL,NULL,'10.1.3.151',NULL,'failed','2026-01-27 21:18:52','2026-01-27 21:18:52'),(238,'auth','login','Connexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.32.104',NULL,'success','2026-01-27 21:20:12','2026-01-27 21:20:12'),(239,'auth','logout','Déconnexion réussie','App\\Models\\User',2,'App\\Models\\User',2,NULL,'10.1.32.104',NULL,'success','2026-01-27 21:20:22','2026-01-27 21:20:22'),(240,'auth','login','Connexion réussie','App\\Models\\User',7,'App\\Models\\User',7,NULL,'10.1.32.104',NULL,'success','2026-01-27 21:21:02','2026-01-27 21:21:02'),(241,'auth','role_added','Rôle de barbier ajouté au compte','App\\Models\\Barber',3,'App\\Models\\User',7,NULL,'10.1.32.104','okhttp/4.12.0','success','2026-01-27 21:23:02','2026-01-27 21:23:02'),(242,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.32.104',NULL,'success','2026-01-27 21:24:07','2026-01-27 21:24:07'),(243,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.29.138',NULL,'success','2026-01-27 21:24:07','2026-01-27 21:24:07'),(244,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.1.219',NULL,'success','2026-01-27 21:24:07','2026-01-27 21:24:07'),(245,'auth','registration','Création initiale du compte client','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.1.134',NULL,'success','2026-01-28 20:03:10','2026-01-28 20:03:10'),(246,'auth','role_added','Rôle de propriétaire de salon ajouté au compte','App\\Models\\SalonOwner',3,'App\\Models\\User',8,NULL,'10.1.19.79','okhttp/4.12.0','success','2026-01-28 20:04:48','2026-01-28 20:04:48'),(247,'salon','create','Salon créé: Wahda','App\\Models\\Salon',2,'App\\Models\\User',8,NULL,'10.1.19.79','okhttp/4.12.0','success','2026-01-28 20:04:49','2026-01-28 20:04:49'),(248,'salon','create','Salon créé: Wahdaaa','App\\Models\\Salon',3,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:49','2026-01-28 20:07:49'),(249,'service','create','Service créé: Coupe homme pour le salon: Wahdaaa','App\\Models\\Service',5,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:50','2026-01-28 20:07:50'),(250,'service','create','Service créé: Coupe + Barbe pour le salon: Wahdaaa','App\\Models\\Service',6,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:51','2026-01-28 20:07:51'),(251,'service','create','Service créé: Taille de barbe pour le salon: Wahdaaa','App\\Models\\Service',7,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:52','2026-01-28 20:07:52'),(252,'salon_availability','create','Disponibilité créée pour le salon: Wahdaaa','App\\Models\\SalonAvailability',8,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:53','2026-01-28 20:07:53'),(253,'salon_availability','create','Disponibilité créée pour le salon: Wahdaaa','App\\Models\\SalonAvailability',9,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:53','2026-01-28 20:07:53'),(254,'salon_availability','create','Disponibilité créée pour le salon: Wahdaaa','App\\Models\\SalonAvailability',10,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:53','2026-01-28 20:07:53'),(255,'salon_availability','create','Disponibilité créée pour le salon: Wahdaaa','App\\Models\\SalonAvailability',11,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:54','2026-01-28 20:07:54'),(256,'salon_availability','create','Disponibilité créée pour le salon: Wahdaaa','App\\Models\\SalonAvailability',12,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:54','2026-01-28 20:07:54'),(257,'salon_availability','create','Disponibilité créée pour le salon: Wahdaaa','App\\Models\\SalonAvailability',13,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:54','2026-01-28 20:07:54'),(258,'salon_availability','create','Disponibilité créée pour le salon: Wahdaaa','App\\Models\\SalonAvailability',14,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:54','2026-01-28 20:07:54'),(259,'salon_closure','create','Fermeture créée pour le salon: Wahdaaa - Raison: holiday','App\\Models\\SalonClosure',1,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:55','2026-01-28 20:07:55'),(260,'salon_closure','create','Fermeture créée pour le salon: Wahdaaa - Raison: holiday','App\\Models\\SalonClosure',2,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:55','2026-01-28 20:07:55'),(261,'salon_closure','create','Fermeture créée pour le salon: Wahdaaa - Raison: holiday','App\\Models\\SalonClosure',3,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:55','2026-01-28 20:07:55'),(262,'salon_closure','create','Fermeture créée pour le salon: Wahdaaa - Raison: holiday','App\\Models\\SalonClosure',4,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:55','2026-01-28 20:07:55'),(263,'salon_closure','create','Fermeture créée pour le salon: Wahdaaa - Raison: holiday','App\\Models\\SalonClosure',5,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:55','2026-01-28 20:07:55'),(264,'salon_closure','create','Fermeture créée pour le salon: Wahdaaa - Raison: holiday','App\\Models\\SalonClosure',6,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:55','2026-01-28 20:07:55'),(265,'salon_closure','create','Fermeture créée pour le salon: Wahdaaa - Raison: holiday','App\\Models\\SalonClosure',7,'App\\Models\\User',8,NULL,'10.1.43.34','okhttp/4.12.0','success','2026-01-28 20:07:55','2026-01-28 20:07:55'),(266,'salon','create','Salon créé: Hsjdjjsjjd','App\\Models\\Salon',4,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:09','2026-01-28 20:53:09'),(267,'service','create','Service créé: Coupe homme pour le salon: Hsjdjjsjjd','App\\Models\\Service',8,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:09','2026-01-28 20:53:09'),(268,'service','create','Service créé: Coupe + Barbe pour le salon: Hsjdjjsjjd','App\\Models\\Service',9,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:09','2026-01-28 20:53:09'),(269,'service','create','Service créé: Taille de barbe pour le salon: Hsjdjjsjjd','App\\Models\\Service',10,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:09','2026-01-28 20:53:09'),(270,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjd','App\\Models\\SalonAvailability',15,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:10','2026-01-28 20:53:10'),(271,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjd','App\\Models\\SalonAvailability',16,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:10','2026-01-28 20:53:10'),(272,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjd','App\\Models\\SalonAvailability',17,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:10','2026-01-28 20:53:10'),(273,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjd','App\\Models\\SalonAvailability',18,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:10','2026-01-28 20:53:10'),(274,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjd','App\\Models\\SalonAvailability',19,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:10','2026-01-28 20:53:10'),(275,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjd','App\\Models\\SalonAvailability',20,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:10','2026-01-28 20:53:10'),(276,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjd','App\\Models\\SalonAvailability',21,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:10','2026-01-28 20:53:10'),(277,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjd - Raison: holiday','App\\Models\\SalonClosure',8,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:11','2026-01-28 20:53:11'),(278,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjd - Raison: holiday','App\\Models\\SalonClosure',9,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:11','2026-01-28 20:53:11'),(279,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjd - Raison: holiday','App\\Models\\SalonClosure',10,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:11','2026-01-28 20:53:11'),(280,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjd - Raison: holiday','App\\Models\\SalonClosure',11,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:11','2026-01-28 20:53:11'),(281,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjd - Raison: holiday','App\\Models\\SalonClosure',12,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:11','2026-01-28 20:53:11'),(282,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjd - Raison: holiday','App\\Models\\SalonClosure',13,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:12','2026-01-28 20:53:12'),(283,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjd - Raison: holiday','App\\Models\\SalonClosure',14,'App\\Models\\User',8,NULL,'10.1.1.134','okhttp/4.12.0','success','2026-01-28 20:53:12','2026-01-28 20:53:12'),(284,'salon','create','Salon créé: Hsjdjjsjjdbb','App\\Models\\Salon',5,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:31','2026-01-28 20:54:31'),(285,'service','create','Service créé: Coupe homme pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',11,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:31','2026-01-28 20:54:31'),(286,'service','create','Service créé: Coupe + Barbe pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',12,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:31','2026-01-28 20:54:31'),(287,'service','create','Service créé: Taille de barbe pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',13,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:31','2026-01-28 20:54:31'),(288,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',22,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:32','2026-01-28 20:54:32'),(289,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',23,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:32','2026-01-28 20:54:32'),(290,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',24,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:32','2026-01-28 20:54:32'),(291,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',25,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:32','2026-01-28 20:54:32'),(292,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',26,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:32','2026-01-28 20:54:32'),(293,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',27,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:32','2026-01-28 20:54:32'),(294,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',28,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:33','2026-01-28 20:54:33'),(295,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',15,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:33','2026-01-28 20:54:33'),(296,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',16,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:33','2026-01-28 20:54:33'),(297,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',17,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:33','2026-01-28 20:54:33'),(298,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',18,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:33','2026-01-28 20:54:33'),(299,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',19,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:33','2026-01-28 20:54:33'),(300,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',20,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:34','2026-01-28 20:54:34'),(301,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',21,'App\\Models\\User',8,NULL,'10.1.18.126','okhttp/4.12.0','success','2026-01-28 20:54:34','2026-01-28 20:54:34'),(302,'salon','create','Salon créé: Hsjdjjsjjdbb','App\\Models\\Salon',6,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:43','2026-01-28 20:55:43'),(303,NULL,'SALON_LOGO_UPLOADED','Uploaded and set as logo image for salon Hsjdjjsjjdbb',NULL,NULL,NULL,NULL,NULL,'10.1.27.222',NULL,'success','2026-01-28 20:55:45','2026-01-28 20:55:45'),(304,NULL,'SALON_COVER_UPLOADED','Uploaded and set as cover image for salon Hsjdjjsjjdbb',NULL,NULL,NULL,NULL,NULL,'10.1.27.222',NULL,'success','2026-01-28 20:55:47','2026-01-28 20:55:47'),(305,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Hsjdjjsjjdbb',NULL,NULL,NULL,NULL,NULL,'10.1.27.222',NULL,'success','2026-01-28 20:55:49','2026-01-28 20:55:49'),(306,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Hsjdjjsjjdbb',NULL,NULL,NULL,NULL,NULL,'10.1.27.222',NULL,'success','2026-01-28 20:55:51','2026-01-28 20:55:51'),(307,'service','create','Service créé: Coupe homme pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',14,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:51','2026-01-28 20:55:51'),(308,'service','create','Service créé: Coupe + Barbe pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',15,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:51','2026-01-28 20:55:51'),(309,'service','create','Service créé: Taille de barbe pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',16,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:51','2026-01-28 20:55:51'),(310,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',29,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:51','2026-01-28 20:55:51'),(311,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',30,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:51','2026-01-28 20:55:51'),(312,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',31,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:52','2026-01-28 20:55:52'),(313,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',32,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:52','2026-01-28 20:55:52'),(314,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',33,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:52','2026-01-28 20:55:52'),(315,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',34,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:52','2026-01-28 20:55:52'),(316,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',35,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:52','2026-01-28 20:55:52'),(317,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',22,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:52','2026-01-28 20:55:52'),(318,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',23,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:53','2026-01-28 20:55:53'),(319,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',24,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:53','2026-01-28 20:55:53'),(320,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',25,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:53','2026-01-28 20:55:53'),(321,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',26,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:53','2026-01-28 20:55:53'),(322,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',27,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:53','2026-01-28 20:55:53'),(323,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',28,'App\\Models\\User',8,NULL,'10.1.27.222','okhttp/4.12.0','success','2026-01-28 20:55:53','2026-01-28 20:55:53'),(324,'salon','create','Salon créé: Hsjdjjsjjdbb','App\\Models\\Salon',7,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:48','2026-01-28 21:01:48'),(325,NULL,'SALON_LOGO_UPLOADED','Uploaded and set as logo image for salon Hsjdjjsjjdbb',NULL,NULL,NULL,NULL,NULL,'10.1.36.236',NULL,'success','2026-01-28 21:01:49','2026-01-28 21:01:49'),(326,NULL,'SALON_COVER_UPLOADED','Uploaded and set as cover image for salon Hsjdjjsjjdbb',NULL,NULL,NULL,NULL,NULL,'10.1.36.236',NULL,'success','2026-01-28 21:01:51','2026-01-28 21:01:51'),(327,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Hsjdjjsjjdbb',NULL,NULL,NULL,NULL,NULL,'10.1.36.236',NULL,'success','2026-01-28 21:01:53','2026-01-28 21:01:53'),(328,NULL,'SALON_IMAGE_UPLOADED_BASE64','Uploaded image (base64) for salon Hsjdjjsjjdbb',NULL,NULL,NULL,NULL,NULL,'10.1.36.236',NULL,'success','2026-01-28 21:01:55','2026-01-28 21:01:55'),(329,'service','create','Service créé: Coupe homme pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',17,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:55','2026-01-28 21:01:55'),(330,'service','create','Service créé: Coupe + Barbe pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',18,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:55','2026-01-28 21:01:55'),(331,'service','create','Service créé: Taille de barbe pour le salon: Hsjdjjsjjdbb','App\\Models\\Service',19,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:55','2026-01-28 21:01:55'),(332,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',36,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:55','2026-01-28 21:01:55'),(333,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',37,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:56','2026-01-28 21:01:56'),(334,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',38,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:56','2026-01-28 21:01:56'),(335,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',39,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:56','2026-01-28 21:01:56'),(336,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',40,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:56','2026-01-28 21:01:56'),(337,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',41,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:56','2026-01-28 21:01:56'),(338,'salon_availability','create','Disponibilité créée pour le salon: Hsjdjjsjjdbb','App\\Models\\SalonAvailability',42,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:56','2026-01-28 21:01:56'),(339,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',29,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:57','2026-01-28 21:01:57'),(340,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',30,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:57','2026-01-28 21:01:57'),(341,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',31,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:57','2026-01-28 21:01:57'),(342,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',32,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:57','2026-01-28 21:01:57'),(343,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',33,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:57','2026-01-28 21:01:57'),(344,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',34,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:57','2026-01-28 21:01:57'),(345,'salon_closure','create','Fermeture créée pour le salon: Hsjdjjsjjdbb - Raison: holiday','App\\Models\\SalonClosure',35,'App\\Models\\User',8,NULL,'10.1.36.236','okhttp/4.12.0','success','2026-01-28 21:01:57','2026-01-28 21:01:57'),(346,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.29.100',NULL,'success','2026-01-28 21:18:05','2026-01-28 21:18:05'),(347,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.29.100',NULL,'success','2026-01-28 21:18:33','2026-01-28 21:18:33'),(348,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.27.222',NULL,'success','2026-01-28 21:21:13','2026-01-28 21:21:13'),(349,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.27.222',NULL,'success','2026-01-28 21:21:27','2026-01-28 21:21:27'),(350,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.27.222',NULL,'success','2026-01-28 21:21:41','2026-01-28 21:21:41'),(351,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.27.222',NULL,'success','2026-01-28 21:21:54','2026-01-28 21:21:54'),(352,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.43.34',NULL,'success','2026-01-28 21:22:37','2026-01-28 21:22:37'),(353,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.29.100',NULL,'success','2026-01-28 21:27:26','2026-01-28 21:27:26'),(354,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.29.100',NULL,'success','2026-01-28 21:27:47','2026-01-28 21:27:47'),(355,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.12.209',NULL,'success','2026-01-28 21:30:46','2026-01-28 21:30:46'),(356,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.12.209',NULL,'success','2026-01-28 21:31:03','2026-01-28 21:31:03'),(357,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.39.210',NULL,'success','2026-01-28 21:34:01','2026-01-28 21:34:01'),(358,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.39.210',NULL,'success','2026-01-28 21:34:19','2026-01-28 21:34:19'),(359,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.36.236',NULL,'success','2026-01-28 21:34:48','2026-01-28 21:34:48'),(360,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.36.236',NULL,'success','2026-01-28 21:35:00','2026-01-28 21:35:00'),(361,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.18.126',NULL,'success','2026-01-28 21:36:35','2026-01-28 21:36:35'),(362,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.33.189',NULL,'success','2026-01-28 21:40:36','2026-01-28 21:40:36'),(363,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.36.236',NULL,'success','2026-01-28 21:41:09','2026-01-28 21:41:09'),(364,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.19.79',NULL,'success','2026-01-28 21:44:39','2026-01-28 21:44:39'),(365,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.15.65',NULL,'success','2026-01-28 21:47:11','2026-01-28 21:47:11'),(366,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.15.65',NULL,'success','2026-01-28 21:47:28','2026-01-28 21:47:28'),(367,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.12.39',NULL,'success','2026-01-28 22:03:26','2026-01-28 22:03:26'),(368,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.12.39',NULL,'success','2026-01-28 22:03:44','2026-01-28 22:03:44'),(369,'auth','logout','Déconnexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.36.236',NULL,'success','2026-01-28 22:07:08','2026-01-28 22:07:08'),(370,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.36.236',NULL,'success','2026-01-28 22:07:23','2026-01-28 22:07:23'),(371,'auth','role_added','Rôle de barbier ajouté au compte','App\\Models\\Barber',4,'App\\Models\\User',8,NULL,'10.1.2.192','okhttp/4.12.0','success','2026-01-28 22:25:57','2026-01-28 22:25:57'),(372,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.29.160',NULL,'success','2026-01-29 13:46:42','2026-01-29 13:46:42'),(373,'reservation','walk_in_created','Réservation walk-in créée pour Ahmed Hassan','App\\Models\\Reservation',17,'App\\Models\\User',8,'{\"guest_name\": \"Ahmed Hassan\", \"guest_phone\": \"+212612345678\", \"guest_client_id\": 6}','10.1.15.206','PostmanRuntime/7.51.0','success','2026-01-29 14:08:39','2026-01-29 14:08:39'),(374,'reservation','walk_in_created','Réservation walk-in créée pour Simooo','App\\Models\\Reservation',18,'App\\Models\\User',8,'{\"guest_name\": \"Simooo\", \"guest_phone\": \"+212600093437\", \"guest_client_id\": 7}','10.1.18.177','okhttp/4.12.0','success','2026-01-29 16:11:36','2026-01-29 16:11:36'),(375,'reservation','create','Réservation créée pour le salon: Barbero Premium Paris','App\\Models\\Reservation',19,'App\\Models\\User',8,NULL,'10.1.22.241','okhttp/4.12.0','success','2026-01-31 18:09:34','2026-01-31 18:09:34'),(376,'reservation','cancel','Réservation annulée - Raison: Hahahaha','App\\Models\\Reservation',19,'App\\Models\\User',8,NULL,'10.1.20.153','okhttp/4.12.0','success','2026-01-31 18:28:27','2026-01-31 18:28:27'),(377,'reservation','walk_in_created','Réservation walk-in créée pour Simo','App\\Models\\Reservation',20,'App\\Models\\User',8,'{\"guest_name\": \"Simo\", \"guest_phone\": \"+212600093437\", \"guest_client_id\": 8}','10.1.20.153','okhttp/4.12.0','success','2026-01-31 18:29:33','2026-01-31 18:29:33'),(378,'reservation','walk_in_created','Réservation walk-in créée pour Ggg','App\\Models\\Reservation',21,'App\\Models\\User',8,'{\"guest_name\": \"Ggg\", \"guest_phone\": \"+212600093738\", \"guest_client_id\": 9}','10.1.20.153','okhttp/4.12.0','success','2026-01-31 18:30:00','2026-01-31 18:30:00'),(379,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.33.37',NULL,'success','2026-01-31 18:58:25','2026-01-31 18:58:25'),(380,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.33.37',NULL,'success','2026-01-31 18:58:25','2026-01-31 18:58:25'),(381,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.33.37',NULL,'success','2026-01-31 18:58:25','2026-01-31 18:58:25'),(382,NULL,'GET_SECURITY_SETTINGS','Retrieved security settings',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'success','2026-01-31 18:59:55','2026-01-31 18:59:55'),(383,NULL,'GET_SESSIONS','Retrieved all sessions',NULL,NULL,NULL,NULL,NULL,'10.1.23.122',NULL,'success','2026-01-31 18:59:55','2026-01-31 18:59:55'),(384,NULL,'GET_BOOKING_SETTINGS','Retrieved booking settings',NULL,NULL,NULL,NULL,NULL,'10.1.46.217',NULL,'success','2026-01-31 18:59:55','2026-01-31 18:59:55'),(385,'auth','login','Connexion réussie','App\\Models\\User',8,'App\\Models\\User',8,NULL,'10.1.28.183',NULL,'success','2026-01-31 23:06:07','2026-01-31 23:06:07'),(386,'reservation','create','Réservation créée pour le salon: Barbero Premium Paris','App\\Models\\Reservation',22,'App\\Models\\User',8,NULL,'10.1.28.183','okhttp/4.12.0','success','2026-01-31 23:06:55','2026-01-31 23:06:55');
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
  `event_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_data` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `version` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform` enum('ios','android','web') COLLATE utf8mb4_unicode_ci NOT NULL,
  `build_number` int NOT NULL,
  `min_supported_version` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `force_update` tinyint(1) DEFAULT '0',
  `release_notes` text COLLATE utf8mb4_unicode_ci,
  `download_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `table_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Table where action occurred',
  `record_id` bigint unsigned DEFAULT NULL COMMENT 'ID of the affected record',
  `action` enum('create','update','delete','restore','export','import') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of action performed',
  `old_values` json DEFAULT NULL COMMENT 'Previous values of the record',
  `new_values` json DEFAULT NULL COMMENT 'New values of the record',
  `description` text COLLATE utf8mb4_unicode_ci COMMENT 'Human-readable description of changes',
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'IP address of the user',
  `user_agent` text COLLATE utf8mb4_unicode_ci COMMENT 'User agent string',
  `change_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reason for the change (if provided)',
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barber_availabilities`
--

LOCK TABLES `barber_availabilities` WRITE;
/*!40000 ALTER TABLE `barber_availabilities` DISABLE KEYS */;
INSERT INTO `barber_availabilities` VALUES (1,1,1,'08:00:00','18:00:00','2026-01-19 11:54:35','2026-01-19 12:00:58'),(2,1,2,'14:07:00','18:00:00','2026-01-19 11:54:35','2026-01-19 13:27:44'),(3,1,3,'09:00:00','18:00:00','2026-01-19 11:54:35','2026-01-19 11:54:35'),(4,1,4,'09:00:00','18:00:00','2026-01-19 11:54:35','2026-01-19 11:54:35'),(5,1,5,'09:00:00','20:00:00','2026-01-19 11:54:35','2026-01-19 11:54:35'),(6,1,6,'13:00:00','18:00:00','2026-01-19 12:00:58','2026-01-19 19:32:16');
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
  `account_holder_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Numéro de compte chiffré',
  `iban` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'IBAN si applicable',
  `swift_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Code SWIFT',
  `account_type` enum('checking','savings','business') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'checking',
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
  `status` enum('pending','paid','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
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
  `reason` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_barber_holiday`),
  KEY `barber_holidays_id_barber_index` (`id_barber`),
  KEY `barber_holidays_start_date_index` (`start_date`),
  KEY `barber_holidays_end_date_index` (`end_date`),
  CONSTRAINT `barber_holidays_id_barber_foreign` FOREIGN KEY (`id_barber`) REFERENCES `barbers` (`id_barber`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barber_holidays`
--

LOCK TABLES `barber_holidays` WRITE;
/*!40000 ALTER TABLE `barber_holidays` DISABLE KEYS */;
INSERT INTO `barber_holidays` VALUES (1,1,'2026-02-01','2026-02-03','Vacation','I will be away for 3 days','pending','2026-01-19 12:21:30','2026-01-19 12:21:23','2026-01-19 12:21:30'),(2,1,'2026-01-19','2026-01-22','Congé maladie','tyukl','pending','2026-01-19 13:43:47','2026-01-19 13:41:33','2026-01-19 13:43:47');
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
  `proficiency_level` enum('junior','regular','senior','expert') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regular',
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
INSERT INTO `barber_services` VALUES (1,1,NULL,0,0,'regular','2026-01-21 11:43:12'),(4,5,NULL,0,0,'regular','2026-01-21 11:32:17'),(4,6,NULL,0,0,'regular','2026-01-21 11:31:20');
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
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de la spécialité',
  `description` text COLLATE utf8mb4_unicode_ci,
  `experience_years` int DEFAULT NULL COMMENT 'Années d''expérience dans cette spécialité',
  `is_certified` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Certification ou formation suivie',
  `certification_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `biography` text COLLATE utf8mb4_unicode_ci,
  `specialization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `average_rating` decimal(3,2) NOT NULL DEFAULT '0.00',
  `number_of_reviews` int NOT NULL DEFAULT '0',
  `status` enum('active','inactive','on_leave') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_owner` tinyint(1) NOT NULL DEFAULT '0',
  `qr_code_url` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barbers`
--

LOCK TABLES `barbers` WRITE;
/*!40000 ALTER TABLE `barbers` DISABLE KEYS */;
INSERT INTO `barbers` VALUES (1,2,1,15,'Expert en coupe classique et barbe traditionnelle. 12 ans d\'expérience.','Coupe Classique, Barbe Traditionnelle, Coupe Classique',4.90,45,'inactive',0,NULL,70.00,12,24,1,2000.00,'2026-01-15 18:16:21','2026-01-20 11:24:49',NULL),(2,3,1,8,'Spécialiste en coupe moderne et design. 8 ans d\'expérience.','Coupe Moderne, Design Créatif',4.70,38,'active',0,NULL,70.00,10,24,0,2000.00,'2026-01-15 18:16:22','2026-01-15 18:16:22',NULL),(3,7,1,5,NULL,NULL,0.00,0,'active',0,NULL,70.00,10,24,0,2000.00,'2026-01-27 21:23:02','2026-01-27 21:23:02',NULL),(4,8,2,2,NULL,NULL,0.00,0,'active',0,NULL,70.00,10,24,0,2000.00,'2026-01-28 22:25:57','2026-01-28 22:25:57',NULL);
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
  `reason` enum('vacation','sick','training','personal','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `metric_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of metric: revenue, bookings, clients, services, ratings, etc.',
  `period` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Period: daily, weekly, monthly, yearly',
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
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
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
INSERT INTO `cache` VALUES ('laravel-cache-013b2d01aa6f674004a37a9fde37fd60','i:1;',1769637812),('laravel-cache-013b2d01aa6f674004a37a9fde37fd60:timer','i:1769637812;',1769637812),('laravel-cache-02f0280ca6185b1684e97102ffc3571c','i:1;',1769637189),('laravel-cache-02f0280ca6185b1684e97102ffc3571c:timer','i:1769637189;',1769637189),('laravel-cache-0902a8194899460537aa77951a1354fa','i:1;',1769204047),('laravel-cache-0902a8194899460537aa77951a1354fa:timer','i:1769204047;',1769204047),('laravel-cache-0953cfa8c4e67e343d6933063cf86970','i:1;',1769634469),('laravel-cache-0953cfa8c4e67e343d6933063cf86970:timer','i:1769634469;',1769634469),('laravel-cache-09fe4c89211b3af0fbce0ca856eafa1a','i:2;',1769287214),('laravel-cache-09fe4c89211b3af0fbce0ca856eafa1a:timer','i:1769287214;',1769287214),('laravel-cache-0b062a8ce58bd7950edef54bd86d59e6','i:1;',1769117566),('laravel-cache-0b062a8ce58bd7950edef54bd86d59e6:timer','i:1769117566;',1769117566),('laravel-cache-0bb343c19811a6659a10a03e94f6f687','i:2;',1769637961),('laravel-cache-0bb343c19811a6659a10a03e94f6f687:timer','i:1769637961;',1769637961),('laravel-cache-0bdd91e326d07c1937f3b2fb71434fa8','i:1;',1769109489),('laravel-cache-0bdd91e326d07c1937f3b2fb71434fa8:timer','i:1769109489;',1769109489),('laravel-cache-0e96edee6f344290a275840243e27048','i:1;',1769642757),('laravel-cache-0e96edee6f344290a275840243e27048:timer','i:1769642757;',1769642757),('laravel-cache-0ee4ceb0d04dbcdc5f6ade51bb431f5b','i:1;',1768741969),('laravel-cache-0ee4ceb0d04dbcdc5f6ade51bb431f5b:timer','i:1768741969;',1768741969),('laravel-cache-1036c6ede926e6942bab7416777edca1','i:1;',1769883628),('laravel-cache-1036c6ede926e6942bab7416777edca1:timer','i:1769883628;',1769883628),('laravel-cache-1130718792342c53977b8afffd9b5f3d','i:1;',1769639151),('laravel-cache-1130718792342c53977b8afffd9b5f3d:timer','i:1769639151;',1769639151),('laravel-cache-12868667fbe85349835b0cadd2297ad9','i:1;',1768918427),('laravel-cache-12868667fbe85349835b0cadd2297ad9:timer','i:1768918427;',1768918427),('laravel-cache-130bf84f07ced6a4d733f481f232bd65','i:1;',1768641958),('laravel-cache-130bf84f07ced6a4d733f481f232bd65:timer','i:1768641958;',1768641958),('laravel-cache-138d2f8cc9b73630329539bbba347720','i:1;',1769636257),('laravel-cache-138d2f8cc9b73630329539bbba347720:timer','i:1769636257;',1769636257),('laravel-cache-14639a6bb9312faf70bdce91303c9f67','i:6;',1769637812),('laravel-cache-14639a6bb9312faf70bdce91303c9f67:timer','i:1769637812;',1769637812),('laravel-cache-1503772932f064a99453f99358767669','i:2;',1769119424),('laravel-cache-1503772932f064a99453f99358767669:timer','i:1769119424;',1769119424),('laravel-cache-15c44718eccdbc9b33ddddbe686d3d97','i:1;',1768995941),('laravel-cache-15c44718eccdbc9b33ddddbe686d3d97:timer','i:1768995941;',1768995941),('laravel-cache-1675b8d88fa46f5275089320ef39ec0c','i:2;',1769285523),('laravel-cache-1675b8d88fa46f5275089320ef39ec0c:timer','i:1769285523;',1769285523),('laravel-cache-188f96a36240b1fbdfa39db5e31a9f79','i:2;',1768995860),('laravel-cache-188f96a36240b1fbdfa39db5e31a9f79:timer','i:1768995860;',1768995860),('laravel-cache-18e1042bea05830c07c8458c0280ce4b','i:2;',1769636013),('laravel-cache-18e1042bea05830c07c8458c0280ce4b:timer','i:1769636013;',1769636013),('laravel-cache-1b63df971dbb54a547cfef8b685bed07','i:1;',1769637336),('laravel-cache-1b63df971dbb54a547cfef8b685bed07:timer','i:1769637336;',1769637336),('laravel-cache-1de4418c8ec271cd2a8f8092e4d03a53','i:1;',1769631080),('laravel-cache-1de4418c8ec271cd2a8f8092e4d03a53:timer','i:1769631080;',1769631080),('laravel-cache-1ec981548ac6c6fe282343dfead097bf','i:5;',1769118185),('laravel-cache-1ec981548ac6c6fe282343dfead097bf:timer','i:1769118185;',1769118185),('laravel-cache-1fe650e54ddfdaf2eff7c265468bd943','i:1;',1768821222),('laravel-cache-1fe650e54ddfdaf2eff7c265468bd943:timer','i:1768821222;',1768821222),('laravel-cache-205263dbbf829389282113220636e315','i:1;',1769287037),('laravel-cache-205263dbbf829389282113220636e315:timer','i:1769287037;',1769287037),('laravel-cache-2115546c56ab41c4e1eae9167278e9f4','i:1;',1769206743),('laravel-cache-2115546c56ab41c4e1eae9167278e9f4:timer','i:1769206743;',1769206743),('laravel-cache-22960cc88449ff0df4bc51d2e4ac3c36','i:3;',1769364409),('laravel-cache-22960cc88449ff0df4bc51d2e4ac3c36:timer','i:1769364409;',1769364409),('laravel-cache-229ba061f23bf7b8f5ec29b415ab38ba','i:1;',1769639214),('laravel-cache-229ba061f23bf7b8f5ec29b415ab38ba:timer','i:1769639214;',1769639214),('laravel-cache-237e9667a0a7a774fe0958bb194939ca','i:1;',1769108846),('laravel-cache-237e9667a0a7a774fe0958bb194939ca:timer','i:1769108846;',1769108846),('laravel-cache-2516acddb6abbcd3a5fe13c91ea6f264','i:2;',1769286219),('laravel-cache-2516acddb6abbcd3a5fe13c91ea6f264:timer','i:1769286219;',1769286219),('laravel-cache-2aaf76d01a1ef0b606feeaa12c1f2a38','i:1;',1768753905),('laravel-cache-2aaf76d01a1ef0b606feeaa12c1f2a38:timer','i:1768753905;',1768753905),('laravel-cache-2dadb19040811327e720e68c0c11e3cd','i:1;',1768910914),('laravel-cache-2dadb19040811327e720e68c0c11e3cd:timer','i:1768910914;',1768910914),('laravel-cache-2e9dfc17e6646510087d639d4dc98b59','i:1;',1769879692),('laravel-cache-2e9dfc17e6646510087d639d4dc98b59:timer','i:1769879692;',1769879692),('laravel-cache-2feb558c480c2441e6037b43eebe58ff','i:4;',1769286273),('laravel-cache-2feb558c480c2441e6037b43eebe58ff:timer','i:1769286273;',1769286273),('laravel-cache-302c3d92d44fc29bd7857dcae4ae051c','i:1;',1769901667),('laravel-cache-302c3d92d44fc29bd7857dcae4ae051c:timer','i:1769901666;',1769901666),('laravel-cache-30713e1449f1b78184e2139c2ec3507b','i:1;',1769639152),('laravel-cache-30713e1449f1b78184e2139c2ec3507b:timer','i:1769639152;',1769639152),('laravel-cache-3406a09128abbe4f32119bd61b8d2023','i:2;',1768734578),('laravel-cache-3406a09128abbe4f32119bd61b8d2023:timer','i:1768734578;',1768734578),('laravel-cache-3714fdfb4bd1873a832f3c83454cf9f6','i:1;',1769630663),('laravel-cache-3714fdfb4bd1873a832f3c83454cf9f6:timer','i:1769630663;',1769630663),('laravel-cache-38bd6eb54b6f179bcb290421db517a9d','i:2;',1769203923),('laravel-cache-38bd6eb54b6f179bcb290421db517a9d:timer','i:1769203923;',1769203923),('laravel-cache-39efe60d1170b9df072d30296162a152','i:1;',1768911265),('laravel-cache-39efe60d1170b9df072d30296162a152:timer','i:1768911265;',1768911265),('laravel-cache-39fc2978d6d9627cf6aeb5e46c561523','i:1;',1769882874),('laravel-cache-39fc2978d6d9627cf6aeb5e46c561523:timer','i:1769882874;',1769882874),('laravel-cache-3ad14b18a62ce7c75e38683a65dfeed8','i:1;',1769879374),('laravel-cache-3ad14b18a62ce7c75e38683a65dfeed8:timer','i:1769879374;',1769879374),('laravel-cache-3d17ffc9edb0ac0a79c612a69306b8c7','i:2;',1769204141),('laravel-cache-3d17ffc9edb0ac0a79c612a69306b8c7:timer','i:1769204141;',1769204141),('laravel-cache-3eb538fcdeac035f3d3b77729f32628c','i:1;',1769887113),('laravel-cache-3eb538fcdeac035f3d3b77729f32628c:timer','i:1769887113;',1769887113),('laravel-cache-402f2b3eb609affbad33f988b8c6a605','i:1;',1769634288),('laravel-cache-402f2b3eb609affbad33f988b8c6a605:timer','i:1769634288;',1769634288),('laravel-cache-46a1ae068435c780d3de2c203ea66cf0','i:6;',1769284690),('laravel-cache-46a1ae068435c780d3de2c203ea66cf0:timer','i:1769284690;',1769284690),('laravel-cache-47be6f438576d4b6ca24f5351d3d126c','i:3;',1769637961),('laravel-cache-47be6f438576d4b6ca24f5351d3d126c:timer','i:1769637961;',1769637961),('laravel-cache-488b0b6792a2f4faa64fbeba98af326a','i:2;',1769636187),('laravel-cache-488b0b6792a2f4faa64fbeba98af326a:timer','i:1769636187;',1769636187),('laravel-cache-4b02385d6d13bd9b35a1aa4671e4a764','i:1;',1769636886),('laravel-cache-4b02385d6d13bd9b35a1aa4671e4a764:timer','i:1769636886;',1769636886),('laravel-cache-4b45f26bd41b1d9b0676bf541f2e36c3','i:3;',1769117717),('laravel-cache-4b45f26bd41b1d9b0676bf541f2e36c3:timer','i:1769117717;',1769117717),('laravel-cache-4eda750dc859aebe55ba84c1405cba30','i:3;',1769876318),('laravel-cache-4eda750dc859aebe55ba84c1405cba30:timer','i:1769876318;',1769876318),('laravel-cache-4f3f3ebadd72f40b0bfa33e204a51292','i:1;',1769639224),('laravel-cache-4f3f3ebadd72f40b0bfa33e204a51292:timer','i:1769639224;',1769639224),('laravel-cache-4ff563f7e0ad0152ce593c813adfe2ed','i:1;',1768742863),('laravel-cache-4ff563f7e0ad0152ce593c813adfe2ed:timer','i:1768742863;',1768742863),('laravel-cache-50ef8c2a5c2afd804bb341ae704362d7','i:1;',1768948537),('laravel-cache-50ef8c2a5c2afd804bb341ae704362d7:timer','i:1768948537;',1768948537),('laravel-cache-538a51484661d9a220d4db24ba9d2375','i:6;',1769900899),('laravel-cache-538a51484661d9a220d4db24ba9d2375:timer','i:1769900899;',1769900899),('laravel-cache-5415ba967be4887eef28262a4f5a4c1a','i:1;',1769550702),('laravel-cache-5415ba967be4887eef28262a4f5a4c1a:timer','i:1769550702;',1769550702),('laravel-cache-54eb4f44d54a8fe4855a3403356ebc66','i:1;',1768996577),('laravel-cache-54eb4f44d54a8fe4855a3403356ebc66:timer','i:1768996577;',1768996577),('laravel-cache-5659fbb57de545907de615277bbf0a76','i:1;',1769631080),('laravel-cache-5659fbb57de545907de615277bbf0a76:timer','i:1769631080;',1769631080),('laravel-cache-5a1955d79f24e7f98d929be92065a73f','i:1;',1769549130),('laravel-cache-5a1955d79f24e7f98d929be92065a73f:timer','i:1769549130;',1769549130),('laravel-cache-5a78b4f71d1d7befdade79fd0cb3caa4','i:1;',1769549257),('laravel-cache-5a78b4f71d1d7befdade79fd0cb3caa4:timer','i:1769549257;',1769549257),('laravel-cache-5b76b81d48ea031d9d8b73a929ae4b61','i:1;',1769879690),('laravel-cache-5b76b81d48ea031d9d8b73a929ae4b61:timer','i:1769879690;',1769879690),('laravel-cache-5c8513636319118f1b99a1cab4178df6','i:1;',1769879690),('laravel-cache-5c8513636319118f1b99a1cab4178df6:timer','i:1769879690;',1769879690),('laravel-cache-5dc00ee332506b870e31798b77083abc','i:1;',1769637748),('laravel-cache-5dc00ee332506b870e31798b77083abc:timer','i:1769637748;',1769637748),('laravel-cache-5e915c4212650a1bf9f293b4e7a7a5b8','i:1;',1768904279),('laravel-cache-5e915c4212650a1bf9f293b4e7a7a5b8:timer','i:1768904279;',1768904279),('laravel-cache-62070ca0f35edafff5c32a570b0bab0d','i:1;',1769108721),('laravel-cache-62070ca0f35edafff5c32a570b0bab0d:timer','i:1769108721;',1769108721),('laravel-cache-666cefb4a2954dabc37bba5daa966903','i:4;',1769638078),('laravel-cache-666cefb4a2954dabc37bba5daa966903:timer','i:1769638078;',1769638078),('laravel-cache-697f2cdfd03e6d424573f8eccafa2be4','i:1;',1769284719),('laravel-cache-697f2cdfd03e6d424573f8eccafa2be4:timer','i:1769284719;',1769284719),('laravel-cache-6997c003e1f412b2a3229d10eef32eb9','i:1;',1768739526),('laravel-cache-6997c003e1f412b2a3229d10eef32eb9:timer','i:1768739526;',1768739526),('laravel-cache-699a164918190289f10f72e7b1ee47d6','i:1;',1769117566),('laravel-cache-699a164918190289f10f72e7b1ee47d6:timer','i:1769117566;',1769117566),('laravel-cache-6a7295cc0fadf5ab24141471195fbefa','i:2;',1769900902),('laravel-cache-6a7295cc0fadf5ab24141471195fbefa:timer','i:1769900902;',1769900902),('laravel-cache-6dea284c441ab4db2d5714001f2b417c','i:5;',1769637668),('laravel-cache-6dea284c441ab4db2d5714001f2b417c:timer','i:1769637668;',1769637668),('laravel-cache-6defcbca05cc5e3130e6ca279429821c','i:2;',1768948639),('laravel-cache-6defcbca05cc5e3130e6ca279429821c:timer','i:1768948639;',1768948639),('laravel-cache-6eebf1615732c8e64172d82db83198a9','i:5;',1769117565),('laravel-cache-6eebf1615732c8e64172d82db83198a9:timer','i:1769117565;',1769117565),('laravel-cache-70477451bafe01c3effedcc305e2b082','i:7;',1769116502),('laravel-cache-70477451bafe01c3effedcc305e2b082:timer','i:1769116502;',1769116502),('laravel-cache-717b107d041ec9b2825faad24a9d3061','i:2;',1768997166),('laravel-cache-717b107d041ec9b2825faad24a9d3061:timer','i:1768997166;',1768997166),('laravel-cache-73ac0d51ad16b2e4b48f61e317e1017c','i:3;',1769873752),('laravel-cache-73ac0d51ad16b2e4b48f61e317e1017c:timer','i:1769873752;',1769873752),('laravel-cache-7476a40daf323b9829908b9cdfa4d2e9','i:2;',1769549037),('laravel-cache-7476a40daf323b9829908b9cdfa4d2e9:timer','i:1769549037;',1769549037),('laravel-cache-74be6966e2ac1758d58e4ebd740c9a33','i:12;',1768996571),('laravel-cache-74be6966e2ac1758d58e4ebd740c9a33:timer','i:1768996571;',1768996571),('laravel-cache-74d7314a06de8bada4b99e13a3e3843c','i:1;',1769882874),('laravel-cache-74d7314a06de8bada4b99e13a3e3843c:timer','i:1769882873;',1769882873),('laravel-cache-75c49d8ca682621e9d32b2ec1ecf94b0','i:1;',1769284718),('laravel-cache-75c49d8ca682621e9d32b2ec1ecf94b0:timer','i:1769284718;',1769284718),('laravel-cache-76dd7fa5e6dbf4a905262d9dc39ac2e5','i:1;',1768918496),('laravel-cache-76dd7fa5e6dbf4a905262d9dc39ac2e5:timer','i:1768918496;',1768918496),('laravel-cache-76ea726c63ac8dff64675c1260fe2e68','i:1;',1768502325),('laravel-cache-76ea726c63ac8dff64675c1260fe2e68:timer','i:1768502325;',1768502325),('laravel-cache-77a319b623bd3c2ce902ca3cf18e3ec6','i:1;',1769886055),('laravel-cache-77a319b623bd3c2ce902ca3cf18e3ec6:timer','i:1769886055;',1769886055),('laravel-cache-77b4fe75d51374e1a5ff5c8b36e487e6','i:1;',1769632389),('laravel-cache-77b4fe75d51374e1a5ff5c8b36e487e6:timer','i:1769632389;',1769632389),('laravel-cache-7b16353483e33a1bc7dd9b81c7b2988a','i:3;',1769446523),('laravel-cache-7b16353483e33a1bc7dd9b81c7b2988a:timer','i:1769446523;',1769446523),('laravel-cache-7b1e6f8af5dfd45b0fb379e38d8d69cd','i:1;',1769884096),('laravel-cache-7b1e6f8af5dfd45b0fb379e38d8d69cd:timer','i:1769884096;',1769884096),('laravel-cache-7b5aacccc0ad688badeb6ffe35351acb','i:4;',1769887522),('laravel-cache-7b5aacccc0ad688badeb6ffe35351acb:timer','i:1769887522;',1769887522),('laravel-cache-7b91b46b1edea1f58d613ab782f403e2','i:4;',1769886044),('laravel-cache-7b91b46b1edea1f58d613ab782f403e2:timer','i:1769886044;',1769886044),('laravel-cache-7bd03ce8041342da0f072d123ce06350','i:2;',1769203684),('laravel-cache-7bd03ce8041342da0f072d123ce06350:timer','i:1769203684;',1769203684),('laravel-cache-7c197290d88d627de18f2a62d3d5dca0','i:1;',1769547380),('laravel-cache-7c197290d88d627de18f2a62d3d5dca0:timer','i:1769547380;',1769547380),('laravel-cache-7d4e9c43a2a115fd4a2361f9a53204ca','i:2;',1769118094),('laravel-cache-7d4e9c43a2a115fd4a2361f9a53204ca:timer','i:1769118094;',1769118094),('laravel-cache-7e283d8e4a4cc7368a5bccd670c8c644','i:6;',1768947928),('laravel-cache-7e283d8e4a4cc7368a5bccd670c8c644:timer','i:1768947928;',1768947928),('laravel-cache-7e4f652971101b094762f0578e8f27b3','i:1;',1769636510),('laravel-cache-7e4f652971101b094762f0578e8f27b3:timer','i:1769636510;',1769636510),('laravel-cache-7e7338213015f01d8d1f5335d3dea2e8','i:3;',1769636135),('laravel-cache-7e7338213015f01d8d1f5335d3dea2e8:timer','i:1769636135;',1769636135),('laravel-cache-7f589b7169f873fcf9688ffea67c332e','i:2;',1769884233),('laravel-cache-7f589b7169f873fcf9688ffea67c332e:timer','i:1769884233;',1769884233),('laravel-cache-813d90e3007fc230c63604996b4258ab','i:1;',1768652415),('laravel-cache-813d90e3007fc230c63604996b4258ab:timer','i:1768652415;',1768652415),('laravel-cache-8210def8b9a133adfa3559bfaa88c52d','i:1;',1769204047),('laravel-cache-8210def8b9a133adfa3559bfaa88c52d:timer','i:1769204047;',1769204047),('laravel-cache-847883d4dd241af6acf9c473896b6be8','i:4;',1769874100),('laravel-cache-847883d4dd241af6acf9c473896b6be8:timer','i:1769874100;',1769874100),('laravel-cache-84b82e592a02142097ccce92040ee58e','i:2;',1769549712),('laravel-cache-84b82e592a02142097ccce92040ee58e:timer','i:1769549712;',1769549712),('laravel-cache-850d0da10a519164490173310af1ce1c','i:1;',1769552582),('laravel-cache-850d0da10a519164490173310af1ce1c:timer','i:1769552582;',1769552582),('laravel-cache-85594e18f14141c63acc1b9b74c9e943','i:4;',1769873258),('laravel-cache-85594e18f14141c63acc1b9b74c9e943:timer','i:1769873258;',1769873258),('laravel-cache-85b3b735a3a4f314bd32a409c56527a4','i:6;',1769203513),('laravel-cache-85b3b735a3a4f314bd32a409c56527a4:timer','i:1769203513;',1769203513),('laravel-cache-863eee37aa7d0848147e32814b22ec47','i:2;',1769116695),('laravel-cache-863eee37aa7d0848147e32814b22ec47:timer','i:1769116695;',1769116695),('laravel-cache-86beee93378fbef12a5376286521116b','i:1;',1769637271),('laravel-cache-86beee93378fbef12a5376286521116b:timer','i:1769637271;',1769637271),('laravel-cache-892897a4135fbbc5bce20411dae2e47c','i:2;',1769873962),('laravel-cache-892897a4135fbbc5bce20411dae2e47c:timer','i:1769873962;',1769873962),('laravel-cache-89476c5527bb128b2aad03914451c45f','i:1;',1768820791),('laravel-cache-89476c5527bb128b2aad03914451c45f:timer','i:1768820791;',1768820791),('laravel-cache-89acbfe027c1e2c367496a61bc1d57ac','i:1;',1769900901),('laravel-cache-89acbfe027c1e2c367496a61bc1d57ac:timer','i:1769900901;',1769900901),('laravel-cache-8d246bb354280664bf5108969998a061','i:1;',1769886877),('laravel-cache-8d246bb354280664bf5108969998a061:timer','i:1769886877;',1769886877),('laravel-cache-8e97eb7add0cbd0631ec4b9463fef054','i:3;',1769116951),('laravel-cache-8e97eb7add0cbd0631ec4b9463fef054:timer','i:1769116951;',1769116951),('laravel-cache-900a0248360453616acc23a9be057005','i:1;',1769638942),('laravel-cache-900a0248360453616acc23a9be057005:timer','i:1769638942;',1769638942),('laravel-cache-908e56aaa0559210cd202ef74efa5109','i:1;',1769869153),('laravel-cache-908e56aaa0559210cd202ef74efa5109:timer','i:1769869153;',1769869153),('laravel-cache-914716bea6ace5c4f01fb5a795f5b058','i:1;',1769884095),('laravel-cache-914716bea6ace5c4f01fb5a795f5b058:timer','i:1769884095;',1769884095),('laravel-cache-938a7bc5a30a35a0f5d84a6d135df1ec','i:1;',1769695302),('laravel-cache-938a7bc5a30a35a0f5d84a6d135df1ec:timer','i:1769695302;',1769695302),('laravel-cache-947c99b40c1ca7a6400ec2b9b12f75ae','i:1;',1769636958),('laravel-cache-947c99b40c1ca7a6400ec2b9b12f75ae:timer','i:1769636958;',1769636958),('laravel-cache-94c6d66708c251f9b7d6137d4fc1444b','i:1;',1769637343),('laravel-cache-94c6d66708c251f9b7d6137d4fc1444b:timer','i:1769637343;',1769637343),('laravel-cache-955fa4b193dd36e5fcf2e4e5c4cc7787','i:2;',1769109550),('laravel-cache-955fa4b193dd36e5fcf2e4e5c4cc7787:timer','i:1769109550;',1769109550),('laravel-cache-971175c5861f21d19086735a80d6bafe','i:7;',1769883759),('laravel-cache-971175c5861f21d19086735a80d6bafe:timer','i:1769883759;',1769883759),('laravel-cache-978adf874b003d161a5701e9d1a8f378','i:2;',1769118185),('laravel-cache-978adf874b003d161a5701e9d1a8f378:timer','i:1769118185;',1769118185),('laravel-cache-9820fecc1bac7e175dc175fa42f0f40e','i:1;',1769886475),('laravel-cache-9820fecc1bac7e175dc175fa42f0f40e:timer','i:1769886475;',1769886475),('laravel-cache-993f79e137b15c028b60c2f4faf387ef','i:2;',1769638078),('laravel-cache-993f79e137b15c028b60c2f4faf387ef:timer','i:1769638078;',1769638078),('laravel-cache-99dc92b2514e9ea79f624bdd06cfba88','i:1;',1769637707),('laravel-cache-99dc92b2514e9ea79f624bdd06cfba88:timer','i:1769637707;',1769637707),('laravel-cache-9acf9bde85ff2a6c2d74e057733122e0','i:1;',1768995779),('laravel-cache-9acf9bde85ff2a6c2d74e057733122e0:timer','i:1768995779;',1768995779),('laravel-cache-9d35c0e1f0bbaf6755bf18fcc1187fa7','i:1;',1768912361),('laravel-cache-9d35c0e1f0bbaf6755bf18fcc1187fa7:timer','i:1768912361;',1768912361),('laravel-cache-9e66595e45517fd06488880518c09a58','i:6;',1769887192),('laravel-cache-9e66595e45517fd06488880518c09a58:timer','i:1769887192;',1769887192),('laravel-cache-a024d929964dbc0cb4bd9137786313ee','i:1;',1769879692),('laravel-cache-a024d929964dbc0cb4bd9137786313ee:timer','i:1769879692;',1769879692),('laravel-cache-a12caa542c9b89acb25941acfb2033c0','i:1;',1769900902),('laravel-cache-a12caa542c9b89acb25941acfb2033c0:timer','i:1769900902;',1769900902),('laravel-cache-a14783313bab0d0f7e5d7cc420dff605','i:12;',1769874171),('laravel-cache-a14783313bab0d0f7e5d7cc420dff605:timer','i:1769874171;',1769874171),('laravel-cache-a23c98efe38ec09beaaff155cae28e3c','i:1;',1768683451),('laravel-cache-a23c98efe38ec09beaaff155cae28e3c:timer','i:1768683451;',1768683451),('laravel-cache-a35dcd70c324151701d94641be2caa43','i:1;',1769287113),('laravel-cache-a35dcd70c324151701d94641be2caa43:timer','i:1769287113;',1769287113),('laravel-cache-a7aba731663e2f0df0670ac4f6ec30ae','i:1;',1768740739),('laravel-cache-a7aba731663e2f0df0670ac4f6ec30ae:timer','i:1768740739;',1768740739),('laravel-cache-ae9f7e610fc2384c08abd0625f979c3d','i:2;',1769203684),('laravel-cache-ae9f7e610fc2384c08abd0625f979c3d:timer','i:1769203684;',1769203684),('laravel-cache-af8da3759d4d7118f79c93385fa20551','i:1;',1768996576),('laravel-cache-af8da3759d4d7118f79c93385fa20551:timer','i:1768996576;',1768996576),('laravel-cache-b1248cbad95027145573ee540a3eca7c','i:1;',1769103011),('laravel-cache-b1248cbad95027145573ee540a3eca7c:timer','i:1769103011;',1769103011),('laravel-cache-b2650e6ca5cdc9460e17923d4b465802','i:1;',1768996576),('laravel-cache-b2650e6ca5cdc9460e17923d4b465802:timer','i:1768996576;',1768996576),('laravel-cache-b68818b493541bf5c1ca9611092d9a83','i:1;',1769108847),('laravel-cache-b68818b493541bf5c1ca9611092d9a83:timer','i:1769108847;',1769108847),('laravel-cache-b901446d11bc525571235b9d62d58530','i:1;',1769636119),('laravel-cache-b901446d11bc525571235b9d62d58530:timer','i:1769636119;',1769636119),('laravel-cache-ba38de5b982d60564cf4bf032e936181','i:1;',1769116462),('laravel-cache-ba38de5b982d60564cf4bf032e936181:timer','i:1769116462;',1769116462),('laravel-cache-bc06076fb8381085d4227b2003c11a58','i:3;',1769116949),('laravel-cache-bc06076fb8381085d4227b2003c11a58:timer','i:1769116949;',1769116949),('laravel-cache-c07c9bd444653bf73ff5cfbd81e78c89','i:1;',1769117341),('laravel-cache-c07c9bd444653bf73ff5cfbd81e78c89:timer','i:1769117341;',1769117341),('laravel-cache-c28b16e55516c22183f62af66d2f0967','i:1;',1769116584),('laravel-cache-c28b16e55516c22183f62af66d2f0967:timer','i:1769116584;',1769116584),('laravel-cache-c42f27e3750d52b5544e51239f91abee','i:20;',1769630929),('laravel-cache-c42f27e3750d52b5544e51239f91abee:timer','i:1769630929;',1769630929),('laravel-cache-c5f777f46a00d9cf5dfd1e7dd131ae7d','i:2;',1769202953),('laravel-cache-c5f777f46a00d9cf5dfd1e7dd131ae7d:timer','i:1769202953;',1769202953),('laravel-cache-c6e5369d4371e3fbe46f7c90d6b86985','i:2;',1769204141),('laravel-cache-c6e5369d4371e3fbe46f7c90d6b86985:timer','i:1769204141;',1769204141),('laravel-cache-c6f945710e1f6ff269dff694b9b5cbb9','i:1;',1769900901),('laravel-cache-c6f945710e1f6ff269dff694b9b5cbb9:timer','i:1769900901;',1769900901),('laravel-cache-c8e207ffc6f4ca86194e47cf54073ef9','i:1;',1769364631),('laravel-cache-c8e207ffc6f4ca86194e47cf54073ef9:timer','i:1769364631;',1769364631),('laravel-cache-c9079311203ac8a0ee91caad2b2f047e','i:1;',1769883628),('laravel-cache-c9079311203ac8a0ee91caad2b2f047e:timer','i:1769883628;',1769883628),('laravel-cache-cb0fd49ae27c06436468e87d3d029256','i:5;',1769885706),('laravel-cache-cb0fd49ae27c06436468e87d3d029256:timer','i:1769885706;',1769885706),('laravel-cache-cb3ae3500a091065301804531f5899ba','i:1;',1769886185),('laravel-cache-cb3ae3500a091065301804531f5899ba:timer','i:1769886185;',1769886185),('laravel-cache-cb69dae74c8ee4b3a6b01738462591f1','i:1;',1769637579),('laravel-cache-cb69dae74c8ee4b3a6b01738462591f1:timer','i:1769637579;',1769637579),('laravel-cache-cc478d42a209b42ede7feb03c7ab0c30','i:1;',1769638724),('laravel-cache-cc478d42a209b42ede7feb03c7ab0c30:timer','i:1769638724;',1769638724),('laravel-cache-ce1cc697a412c4d9d01cef9807d111fb','i:10;',1769639200),('laravel-cache-ce1cc697a412c4d9d01cef9807d111fb:timer','i:1769639200;',1769639200),('laravel-cache-d055cbe2f28721d88b3d39e06d763dcb','i:1;',1769876462),('laravel-cache-d055cbe2f28721d88b3d39e06d763dcb:timer','i:1769876462;',1769876462),('laravel-cache-d14b33414e41b9d0179d300b5db74920','i:1;',1769205054),('laravel-cache-d14b33414e41b9d0179d300b5db74920:timer','i:1769205054;',1769205054),('laravel-cache-d24473efbde9033257a5538dafe9c5ae','i:2;',1769874324),('laravel-cache-d24473efbde9033257a5538dafe9c5ae:timer','i:1769874324;',1769874324),('laravel-cache-d472f951725f3499fce2056603415d49','i:2;',1769108903),('laravel-cache-d472f951725f3499fce2056603415d49:timer','i:1769108903;',1769108903),('laravel-cache-d4989b9a7b2302c5e6ff4ae7920d823d','i:1;',1769637669),('laravel-cache-d4989b9a7b2302c5e6ff4ae7920d823d:timer','i:1769637669;',1769637669),('laravel-cache-d672fce92d3f5d49c80dd22515258a04','i:9;',1769882841),('laravel-cache-d672fce92d3f5d49c80dd22515258a04:timer','i:1769882841;',1769882841),('laravel-cache-d7b75c5834d1c0623975a51dab042d00','i:1;',1769116955),('laravel-cache-d7b75c5834d1c0623975a51dab042d00:timer','i:1769116955;',1769116955),('laravel-cache-da8a0a91b6785f256cb8bca7d1906393','i:1;',1769464844),('laravel-cache-da8a0a91b6785f256cb8bca7d1906393:timer','i:1769464844;',1769464844),('laravel-cache-db287a958444a9d863434185355c178e','i:1;',1768902457),('laravel-cache-db287a958444a9d863434185355c178e:timer','i:1768902457;',1768902457),('laravel-cache-dca9dec7e883e16c1407939ade0534c6','i:1;',1769205054),('laravel-cache-dca9dec7e883e16c1407939ade0534c6:timer','i:1769205054;',1769205054),('laravel-cache-dd541200694a6c93f5eee486fbca4a43','i:1;',1769631079),('laravel-cache-dd541200694a6c93f5eee486fbca4a43:timer','i:1769631079;',1769631079),('laravel-cache-e5591d71ad587b2fb871d5dee292b593','i:1;',1769882875),('laravel-cache-e5591d71ad587b2fb871d5dee292b593:timer','i:1769882875;',1769882875),('laravel-cache-e5b14c4b5bd63ab92499a1d04e85d6a3','i:2;',1769883803),('laravel-cache-e5b14c4b5bd63ab92499a1d04e85d6a3:timer','i:1769883803;',1769883803),('laravel-cache-e6bd5fc20de188570cda8cade1ccf3e7','i:2;',1769637812),('laravel-cache-e6bd5fc20de188570cda8cade1ccf3e7:timer','i:1769637812;',1769637812),('laravel-cache-e942daa454f541ca677f79c736d55a10','i:1;',1769108846),('laravel-cache-e942daa454f541ca677f79c736d55a10:timer','i:1769108846;',1769108846),('laravel-cache-e9df6f4f79ed11f55231a2faf35ecafb','i:1;',1769364495),('laravel-cache-e9df6f4f79ed11f55231a2faf35ecafb:timer','i:1769364495;',1769364495),('laravel-cache-eaeef13b20bff8e19ea3188ef14e7ab8','i:4;',1769109009),('laravel-cache-eaeef13b20bff8e19ea3188ef14e7ab8:timer','i:1769109009;',1769109009),('laravel-cache-eb2676685836230b95bbc7e6e79fabfc','i:2;',1769286246),('laravel-cache-eb2676685836230b95bbc7e6e79fabfc:timer','i:1769286246;',1769286246),('laravel-cache-ebe0167542575974a1108050c4cf44d3','i:2;',1769549624),('laravel-cache-ebe0167542575974a1108050c4cf44d3:timer','i:1769549624;',1769549624),('laravel-cache-ebf5d43eb747985387033ed205df38ca','i:2;',1769546941),('laravel-cache-ebf5d43eb747985387033ed205df38ca:timer','i:1769546941;',1769546941),('laravel-cache-eda18ddaf06e145edd0ea411fca879bc','i:1;',1768995942),('laravel-cache-eda18ddaf06e145edd0ea411fca879bc:timer','i:1768995942;',1768995942),('laravel-cache-eda45fec48c7b1fbffecf4bb83d4c1cd','i:1;',1768736492),('laravel-cache-eda45fec48c7b1fbffecf4bb83d4c1cd:timer','i:1768736492;',1768736492),('laravel-cache-ee780b68632a0b4471cac310259175eb','i:1;',1769364417),('laravel-cache-ee780b68632a0b4471cac310259175eb:timer','i:1769364417;',1769364417),('laravel-cache-efaae123fc9307b57ba05e11bf920593','i:1;',1769630662),('laravel-cache-efaae123fc9307b57ba05e11bf920593:timer','i:1769630662;',1769630662),('laravel-cache-f1abe276aa4d69a119b0fd48f13ec170','i:2;',1769879772),('laravel-cache-f1abe276aa4d69a119b0fd48f13ec170:timer','i:1769879772;',1769879772),('laravel-cache-f1b85558fdfccab06eb95f35761b1d94','i:1;',1769364714),('laravel-cache-f1b85558fdfccab06eb95f35761b1d94:timer','i:1769364714;',1769364714),('laravel-cache-f1df1fe37705d3655a37580e8634bbe6','i:1;',1768751427),('laravel-cache-f1df1fe37705d3655a37580e8634bbe6:timer','i:1768751427;',1768751427),('laravel-cache-f286bdb0d9e030e24148bb683851ac73','i:1;',1769117159),('laravel-cache-f286bdb0d9e030e24148bb683851ac73:timer','i:1769117159;',1769117159),('laravel-cache-f489b1d458786a67400622f6e21a401e','i:2;',1769203923),('laravel-cache-f489b1d458786a67400622f6e21a401e:timer','i:1769203923;',1769203923),('laravel-cache-f49896fc9c9dbf9076e1de6befe282c6','i:6;',1769205176),('laravel-cache-f49896fc9c9dbf9076e1de6befe282c6:timer','i:1769205176;',1769205176),('laravel-cache-f55f30dc428a0a6d12671a0a3916c6ba','i:1;',1769876714),('laravel-cache-f55f30dc428a0a6d12671a0a3916c6ba:timer','i:1769876714;',1769876714),('laravel-cache-f576b39550a96e2b2b714c7e5784798b','i:1;',1769879374),('laravel-cache-f576b39550a96e2b2b714c7e5784798b:timer','i:1769879374;',1769879374),('laravel-cache-f583cfdc44c9f9b1e8c745bc28013fd4','i:1;',1769637304),('laravel-cache-f583cfdc44c9f9b1e8c745bc28013fd4:timer','i:1769637304;',1769637304),('laravel-cache-f5929d116249816f790e4f3971c1a869','i:1;',1769886055),('laravel-cache-f5929d116249816f790e4f3971c1a869:timer','i:1769886055;',1769886055),('laravel-cache-f93553b319f3f2b59d8eec6ccddf8ed2','i:8;',1769884216),('laravel-cache-f93553b319f3f2b59d8eec6ccddf8ed2:timer','i:1769884216;',1769884216),('laravel-cache-fb7471b4a27769f05c314559e88ffa98','i:1;',1769900902),('laravel-cache-fb7471b4a27769f05c314559e88ffa98:timer','i:1769900902;',1769900902),('laravel-cache-fb7b8e6232862fa38dc903e140568aa5','i:6;',1769876432),('laravel-cache-fb7b8e6232862fa38dc903e140568aa5:timer','i:1769876432;',1769876432),('laravel-cache-fcf20253c6efdbd1461ac9febc03123b','i:3;',1769550844),('laravel-cache-fcf20253c6efdbd1461ac9febc03123b:timer','i:1769550844;',1769550844),('laravel-cache-fd11038561220df8a1a235b9c8e43a2e','i:1;',1768996577),('laravel-cache-fd11038561220df8a1a235b9c8e43a2e:timer','i:1768996577;',1768996577),('laravel-cache-fe71e0636a009ae762d61da060bc028e','i:2;',1769634642),('laravel-cache-fe71e0636a009ae762d61da060bc028e:timer','i:1769634642;',1769634642),('laravel-cache-ff2d9d36a86366dac3253d8c64cc22a9','i:1;',1769636762),('laravel-cache-ff2d9d36a86366dac3253d8c64cc22a9:timer','i:1769636762;',1769636762);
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
  `image_url` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_url` varchar(512) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `hair_length` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hair_style` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `beard_style` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `subscription_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of subscription: basic, premium, vip, unlimited',
  `status` enum('active','paused','cancelled','expired','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `price_per_month` decimal(10,2) NOT NULL COMMENT 'Monthly subscription price',
  `included_services` int NOT NULL DEFAULT '0' COMMENT 'Number of included services per month',
  `used_services` int NOT NULL DEFAULT '0' COMMENT 'Number of services used so far',
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Discount percentage applied',
  `start_date` date NOT NULL COMMENT 'Subscription start date',
  `end_date` date DEFAULT NULL COMMENT 'Subscription end date',
  `next_billing_date` date DEFAULT NULL COMMENT 'Next billing date',
  `auto_renew` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Auto-renew subscription',
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `guest_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_created_at` timestamp NULL DEFAULT NULL,
  `hair_type` enum('straight','wavy','curly','coily','kinky') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `beard_type` enum('none','stubble','short','medium','long') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferences` json DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `total_spent` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_vip` tinyint(1) NOT NULL DEFAULT '0',
  `number_of_visits` int NOT NULL DEFAULT '0',
  `last_visit_date` date DEFAULT NULL,
  `referral_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referrals_count` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_clients`),
  UNIQUE KEY `id_clients_UNIQUE` (`id_clients`),
  KEY `fk_clients_users_idx` (`id_user`),
  KEY `idx_is_vip` (`is_vip`),
  KEY `idx_city` (`city`),
  KEY `clients_is_guest_index` (`is_guest`),
  KEY `clients_guest_phone_index` (`guest_phone`),
  CONSTRAINT `fk_clients_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,4,0,NULL,NULL,'straight','short','{\"language\": \"FR\", \"notification\": \"sms\"}','1998-12-20','456 Rue de Rivoli','Paris','France',48.85660000,2.35220000,320.00,1,8,'2026-01-08','KYLIAN001',3),(2,5,0,NULL,NULL,'coily','medium','{\"language\": \"FR\", \"notification\": \"email\"}','1978-01-15','789 Boulevard Saint-Germain','Paris','France',48.85500000,2.33500000,425.00,1,12,'2026-01-10','OMAR001',5),(3,6,0,NULL,NULL,'straight','none','{\"language\": \"FR\", \"notification\": \"both\"}','1972-06-23','321 Rue Mazarine','Paris','France',48.85700000,2.34000000,605.00,0,16,'2026-01-17','ZIDANE001',8),(4,7,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,0,0,NULL,'XUHLR5ES',0),(5,8,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,0,0,NULL,'71HVDIAA',0),(6,NULL,1,'+212612345678','2026-01-29 14:08:39',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,0,0,NULL,'SLEYEJG3',0),(7,NULL,1,'+212600093437','2026-01-29 16:11:36',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,0,0,NULL,'ASXTEPOV',0),(8,NULL,1,'+212600093437','2026-01-31 18:29:33',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,0,0,NULL,'4UMLQYDK',0),(9,NULL,1,'+212600093738','2026-01-31 18:30:00',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,75.00,0,3,'2026-01-31','PHFXOGT6',0);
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
  `entity_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of entity: users, clients, reservations, payments, reviews, logs, etc.',
  `retention_period_days` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Number of days to retain data (null = indefinite)',
  `deletion_method` enum('soft_delete','hard_delete','anonymize','archive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'soft_delete' COMMENT 'How to handle expired data',
  `trigger_event` enum('last_activity','created_date','end_date','manual') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'last_activity' COMMENT 'When to start counting retention period',
  `exception_criteria` json DEFAULT NULL COMMENT 'Conditions where retention does not apply (e.g., legal hold)',
  `anonymization_rules` text COLLATE utf8mb4_unicode_ci COMMENT 'SQL-like rules for anonymization if deletion_method is anonymize',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL COMMENT 'User who created this policy',
  `notes` text COLLATE utf8mb4_unicode_ci COMMENT 'Notes about compliance rationale',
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
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive','expired') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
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
  `status` enum('pending','received','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `invoice_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Numéro de facture',
  `reservation_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `salon_id` bigint unsigned NOT NULL,
  `barber_id` bigint unsigned DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL COMMENT 'Sous-total avant taxes',
  `tax_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL COMMENT 'Montant total',
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('draft','issued','paid','partial','overdue','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `description` text COLLATE utf8mb4_unicode_ci,
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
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
  `transaction_type` enum('earned','redeemed','expired','adjusted') COLLATE utf8mb4_unicode_ci NOT NULL,
  `source_type` enum('PURCHASE','REFERRAL','BIRTHDAY','REGISTRATION','REVIEW','SOCIAL_MEDIA','MANUAL_ADJUST','LOYALTY_TIER','PROMOTION','OTHER') COLLATE utf8mb4_unicode_ci NOT NULL,
  `points` int NOT NULL,
  `current_balance` int NOT NULL,
  `expires_at` date DEFAULT NULL,
  `status` enum('active','used','expired','cancelled','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_loyalty`),
  KEY `fk_loyalty_points_clients_idx` (`id_client`),
  KEY `fk_loyalty_points_reservations_idx` (`id_reservation`),
  KEY `idx_client_balance` (`id_client`,`current_balance` DESC),
  KEY `idx_expires_at` (`expires_at`),
  CONSTRAINT `fk_loyalty_points_clients` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id_clients`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_loyalty_points_reservations` FOREIGN KEY (`id_reservation`) REFERENCES `reservations` (`id_reservation`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loyalty_points`
--

LOCK TABLES `loyalty_points` WRITE;
/*!40000 ALTER TABLE `loyalty_points` DISABLE KEYS */;
INSERT INTO `loyalty_points` VALUES (1,4,NULL,'earned','REGISTRATION',0,0,NULL,'active','Points de bienvenue - Inscription','2026-01-23 21:49:04'),(2,5,NULL,'earned','REGISTRATION',0,0,NULL,'active','Points de bienvenue - Inscription','2026-01-28 20:03:11');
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
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `message_type` enum('text','image','document','system') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `media_url` varchar(512) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_preferences`
--

LOCK TABLES `notification_preferences` WRITE;
/*!40000 ALTER TABLE `notification_preferences` DISABLE KEYS */;
INSERT INTO `notification_preferences` VALUES (1,2,1,1,1,1,1,1,0,1,1,1,1,1,0,0,1,1,1,1,1,1,1,1,1,1,1,'03:00:00','08:00:00',24,'2026-01-19 16:00:45','2026-01-19 19:37:03'),(2,7,1,1,1,1,1,1,0,1,1,1,1,1,0,0,1,1,1,1,1,1,1,1,1,1,0,NULL,NULL,24,'2026-01-27 21:24:07','2026-01-27 21:24:07'),(3,8,1,1,1,1,1,1,0,1,1,1,1,1,0,0,1,1,1,1,1,1,1,1,1,1,0,NULL,NULL,24,'2026-01-31 18:58:25','2026-01-31 18:58:25');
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
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('APPOINTMENT','MARKETING','SYSTEM','MESSAGE','REVIEW','LOYALTY') COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` json DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_notification`),
  KEY `fk_notifications_users_idx` (`id_user`),
  KEY `idx_is_read` (`read_at`),
  KEY `idx_notification_type` (`type`),
  KEY `idx_created_at` (`created_at` DESC),
  CONSTRAINT `fk_notifications_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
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
-- Table structure for table `opening_hours_exceptions`
--

DROP TABLE IF EXISTS `opening_hours_exceptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opening_hours_exceptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `salon_id` bigint unsigned NOT NULL,
  `date` date NOT NULL COMMENT 'Date de l''exception',
  `type` enum('closed','holiday','special_hours','reduced_hours') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type d''exception',
  `opening_time` time DEFAULT NULL COMMENT 'Heure d''ouverture (si spéciale)',
  `closing_time` time DEFAULT NULL COMMENT 'Heure de fermeture (si spéciale)',
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Raison de l''exception (ex: Vacances, Événement)',
  `description` text COLLATE utf8mb4_unicode_ci,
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
-- Table structure for table `payment_methods`
--

DROP TABLE IF EXISTS `payment_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_methods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom du moyen de paiement (Carte, Espèces, etc.)',
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Code unique (card, cash, check, transfer, etc.)',
  `description` text COLLATE utf8mb4_unicode_ci,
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
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('pending','completed','failed','refunded','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID de transaction du prestataire',
  `response_data` text COLLATE utf8mb4_unicode_ci COMMENT 'Réponse brute du prestataire',
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (38,'App\\Models\\User',7,'auth_token','b84969e4942bc26f157b831db4df9a533084c00337559a25e1161c4864d1f05f','[\"*\"]','2026-01-27 21:26:37',NULL,'2026-01-27 21:21:02','2026-01-27 21:26:37'),(52,'App\\Models\\User',8,'auth_token','27a042c0212de64d7303660559e0dc91694f27145d1097bc3f84f232a8f15ba5','[\"*\"]','2026-01-31 19:28:09',NULL,'2026-01-28 22:07:23','2026-01-31 19:28:09'),(53,'App\\Models\\User',8,'auth_token','e887b92b6b36d1cba276b401bae6f75dc0a12fd3113a24e2c33d4c4be24302a8','[\"*\"]','2026-01-31 18:22:45',NULL,'2026-01-29 13:46:42','2026-01-31 18:22:45'),(54,'App\\Models\\User',8,'auth_token','c42b7bdb4fb5653a8bf5855013c7194380a4c36beafe0ab805c4750d4c5601ee','[\"*\"]','2026-01-31 23:07:26',NULL,'2026-01-31 23:06:07','2026-01-31 23:07:26');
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
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `public_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medium_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `width` int DEFAULT NULL,
  `height` int DEFAULT NULL,
  `size` int DEFAULT NULL,
  `format` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_images_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_images_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_images`
--

LOCK TABLES `portfolio_images` WRITE;
/*!40000 ALTER TABLE `portfolio_images` DISABLE KEYS */;
INSERT INTO `portfolio_images` VALUES (5,7,'https://res.cloudinary.com/darvldqfs/image/upload/v1768741041/barbero/portfolios/hxuyedt7p5tliv8y4ykk.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'2026-01-18 12:57:22','2026-01-18 12:57:22'),(6,8,'https://res.cloudinary.com/darvldqfs/image/upload/v1768742346/barbero/portfolios/u5izjk4lte9waxgcgvqh.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'2026-01-18 13:19:07','2026-01-18 13:19:07'),(7,9,'https://res.cloudinary.com/darvldqfs/image/upload/v1768742407/barbero/portfolios/pwrukpyovdcxgdpa18ea.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'2026-01-18 13:20:08','2026-01-18 13:20:08'),(8,10,'https://res.cloudinary.com/darvldqfs/image/upload/v1768751391/barbero/portfolios/trpslqjvtydksymw9mbw.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'2026-01-18 15:49:52','2026-01-18 15:49:52'),(9,11,'https://res.cloudinary.com/darvldqfs/image/upload/v1768821233/barbero/portfolios/ancuw7ofew8xif0tbzvw.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'2026-01-19 11:13:54','2026-01-19 11:13:54');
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
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_products_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_products_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_products`
--

LOCK TABLES `portfolio_products` WRITE;
/*!40000 ALTER TABLE `portfolio_products` DISABLE KEYS */;
INSERT INTO `portfolio_products` VALUES (7,7,'Vhhh','2026-01-18 12:57:22','2026-01-18 12:57:22'),(8,8,'Vhhh','2026-01-18 13:19:07','2026-01-18 13:19:07'),(9,9,'Vhhh','2026-01-18 13:20:08','2026-01-18 13:20:08'),(10,10,'Bb','2026-01-18 15:49:52','2026-01-18 15:49:52'),(11,11,'bbnn','2026-01-19 11:13:54','2026-01-19 11:13:54');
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
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `tag_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_tags_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_tags_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_tags`
--

LOCK TABLES `portfolio_tags` WRITE;
/*!40000 ALTER TABLE `portfolio_tags` DISABLE KEYS */;
INSERT INTO `portfolio_tags` VALUES (13,7,'coupe','2026-01-18 12:57:22','2026-01-18 12:57:22'),(14,7,'moderne','2026-01-18 12:57:22','2026-01-18 12:57:22'),(15,8,'coupe','2026-01-18 13:19:07','2026-01-18 13:19:07'),(16,8,'moderne','2026-01-18 13:19:07','2026-01-18 13:19:07'),(17,9,'coupe','2026-01-18 13:20:08','2026-01-18 13:20:08'),(18,9,'moderne','2026-01-18 13:20:08','2026-01-18 13:20:08'),(19,10,'coupe','2026-01-18 15:49:52','2026-01-18 15:49:52'),(20,10,'moderne','2026-01-18 15:49:52','2026-01-18 15:49:52'),(21,11,'coupe','2026-01-19 11:13:54','2026-01-19 11:13:54'),(22,11,'moderne','2026-01-19 11:13:54','2026-01-19 11:13:54');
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
  `technique_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_techniques_portfolio_id_foreign` (`portfolio_id`),
  CONSTRAINT `portfolio_techniques_portfolio_id_foreign` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolio_techniques`
--

LOCK TABLES `portfolio_techniques` WRITE;
/*!40000 ALTER TABLE `portfolio_techniques` DISABLE KEYS */;
INSERT INTO `portfolio_techniques` VALUES (7,7,'Vb','2026-01-18 12:57:22','2026-01-18 12:57:22'),(8,8,'Vb','2026-01-18 13:19:07','2026-01-18 13:19:07'),(9,9,'Vb','2026-01-18 13:20:08','2026-01-18 13:20:08'),(10,10,'Bb','2026-01-18 15:49:52','2026-01-18 15:49:52'),(11,11,'cvbn','2026-01-19 11:13:54','2026-01-19 11:13:54');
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
  `tool_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `main_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hair_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portfolios`
--

LOCK TABLES `portfolios` WRITE;
/*!40000 ALTER TABLE `portfolios` DISABLE KEYS */;
INSERT INTO `portfolios` VALUES (7,1,'Hhvjbjt','Guhh','Hhvjbjt','https://res.cloudinary.com/darvldqfs/image/upload/v1768741040/barbero/portfolios/bgmef3ttrwhth2ttyrlf.jpg','coupe','Moderne','Courts',NULL,NULL,NULL,1,0,70,50,0,0,0,'2026-01-18 12:57:21','2026-01-18 12:57:21','2026-01-18 12:57:21',NULL),(8,1,'Hhvjbjt','Guhh','Hhvjbjt','https://res.cloudinary.com/darvldqfs/image/upload/v1768742344/barbero/portfolios/dp4kehudc7shrhbwgei0.jpg','coupe','Moderne','Courts',NULL,NULL,NULL,1,0,0,0,0,0,0,'2026-01-18 13:19:05','2026-01-18 13:19:05','2026-01-18 13:19:05',NULL),(9,1,'Hhvjbjt','Guhh','Hhvjbjt','https://res.cloudinary.com/darvldqfs/image/upload/v1768742405/barbero/portfolios/xxesrsrl8ddpkrwdnbq3.jpg','coupe','Moderne','Courts',NULL,NULL,NULL,1,0,0,0,0,0,0,'2026-01-18 13:20:06','2026-01-18 13:20:06','2026-01-18 13:20:06',NULL),(10,1,'Zyzhh','Bhv','Zyzhh','https://res.cloudinary.com/darvldqfs/image/upload/v1768751390/barbero/portfolios/wuipsjgcfdbicxanopnc.jpg','coupe','Moderne','Courts',NULL,NULL,NULL,1,0,0,0,0,0,0,'2026-01-18 15:49:50','2026-01-18 15:49:50','2026-01-18 15:49:50',NULL),(11,1,'uytre','sdfghjkl','uytre','https://res.cloudinary.com/darvldqfs/image/upload/v1768821232/barbero/portfolios/wd6z6gznmuuqxvvestjq.jpg','coupe','Moderne','Courts',NULL,NULL,NULL,1,0,0,0,0,0,0,'2026-01-19 11:13:53','2026-01-19 11:13:53','2026-01-19 11:13:53',NULL);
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
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sku` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum('percentage','fixed_amount') COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('CLIENT','SALON','BARBER','SYSTEM') COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `referral_code_used` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('PENDING','COMPLETED','EXPIRED','CANCELLED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `reward_type` enum('POINTS','DISCOUNT','CREDIT') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'POINTS',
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
  `status` enum('pending','in_progress','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_service_items`
--

LOCK TABLES `reservation_service_items` WRITE;
/*!40000 ALTER TABLE `reservation_service_items` DISABLE KEYS */;
INSERT INTO `reservation_service_items` VALUES (1,1,1,1,NULL,45.00,NULL,45,0,'pending','10:00:00',NULL,'2026-01-15 18:16:25','2026-01-15 18:16:25'),(2,2,2,2,NULL,25.00,NULL,30,0,'pending','14:30:00',NULL,'2026-01-15 18:16:25','2026-01-15 18:16:25'),(3,3,3,1,NULL,65.00,NULL,70,0,'completed','11:00:00',NULL,'2026-01-15 18:16:26','2026-01-15 18:16:26'),(4,4,3,2,NULL,65.00,NULL,70,0,'pending','15:00:00',NULL,'2026-01-15 18:16:29','2026-01-15 18:16:29'),(5,5,1,1,NULL,45.00,NULL,45,0,'completed','10:30:00',NULL,'2026-01-15 18:16:29','2026-01-15 18:16:29'),(6,6,1,2,NULL,45.00,NULL,45,0,'pending','11:30:00',NULL,'2026-01-15 18:16:32','2026-01-15 18:16:32'),(7,7,3,1,NULL,65.00,NULL,70,0,'completed','14:00:00',NULL,'2026-01-15 18:16:33','2026-01-15 18:16:33'),(8,8,1,1,NULL,45.00,NULL,45,0,'pending','09:00:00',NULL,'2026-01-15 18:16:34','2026-01-17 10:13:12'),(9,9,1,1,NULL,45.00,NULL,45,0,'pending','10:00:00',NULL,'2026-01-21 11:58:24','2026-01-21 11:58:24'),(10,10,2,2,NULL,25.00,NULL,30,0,'pending','14:30:00',NULL,'2026-01-21 11:58:25','2026-01-21 11:58:25'),(11,11,3,1,NULL,65.00,NULL,70,0,'completed','11:00:00',NULL,'2026-01-21 11:58:25','2026-01-21 11:58:25'),(12,12,3,2,NULL,65.00,NULL,70,0,'pending','15:00:00',NULL,'2026-01-21 11:58:26','2026-01-21 11:58:26'),(13,13,1,1,NULL,45.00,NULL,45,0,'completed','10:30:00',NULL,'2026-01-21 11:58:27','2026-01-21 11:58:27'),(14,14,1,2,NULL,45.00,NULL,45,0,'pending','11:30:00',NULL,'2026-01-21 11:58:28','2026-01-21 11:58:28'),(15,15,3,1,NULL,65.00,NULL,70,0,'completed','14:00:00',NULL,'2026-01-21 11:58:28','2026-01-21 11:58:28'),(16,16,1,1,NULL,45.00,NULL,45,0,'completed','09:00:00',NULL,'2026-01-21 11:58:29','2026-01-21 11:58:29'),(17,17,5,4,NULL,15.00,NULL,30,0,'pending',NULL,NULL,'2026-01-29 14:08:39','2026-01-29 14:08:39'),(18,17,6,4,NULL,25.00,NULL,45,1,'pending',NULL,NULL,'2026-01-29 14:08:39','2026-01-29 14:08:39'),(19,18,5,4,NULL,15.00,NULL,30,0,'pending',NULL,NULL,'2026-01-29 16:11:36','2026-01-29 16:11:36'),(20,19,1,1,NULL,45.00,NULL,45,0,'pending',NULL,NULL,'2026-01-31 18:09:34','2026-01-31 18:09:34'),(21,20,5,4,NULL,15.00,NULL,30,0,'pending',NULL,NULL,'2026-01-31 18:29:33','2026-01-31 18:29:33'),(22,21,6,4,NULL,25.00,NULL,45,0,'',NULL,NULL,'2026-01-31 18:30:00','2026-01-31 19:12:55'),(23,22,1,1,NULL,45.00,NULL,45,0,'pending',NULL,NULL,'2026-01-31 23:06:55','2026-01-31 23:06:55');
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
  `payment_status` enum('pending','partial','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'Statut de paiement (en attente, partiel, payé)',
  `status` enum('PENDING','CONFIRMED','CANCELLED','REJECTED','COMPLETED','NO_SHOW','RESCHEDULED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `id_reason` int unsigned DEFAULT NULL,
  `status_notes` text COLLATE utf8mb4_unicode_ci,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci COMMENT 'Raison de l''annulation',
  `no_show` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Client absent',
  `is_walk_in` tinyint(1) NOT NULL DEFAULT '0',
  `source` enum('mobile_app','web','phone','walk_in') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mobile_app',
  `google_event_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `outlook_event_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apple_event_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES (1,1,1,'2026-01-15','10:00:00','10:45:00',45.00,0.00,'pending','NO_SHOW',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-15 18:16:24','2026-01-17 11:35:31',NULL),(2,1,1,'2026-01-16','14:30:00','15:15:00',25.00,0.00,'pending','PENDING',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-15 18:16:25','2026-01-15 18:16:25',NULL),(3,1,1,'2026-01-12','11:00:00','12:10:00',65.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-15 18:16:26','2026-01-15 18:16:26',NULL),(4,2,1,'2026-01-15','15:00:00','16:10:00',65.00,0.00,'pending','CONFIRMED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-15 18:16:28','2026-01-15 18:16:28',NULL),(5,2,1,'2026-01-10','10:30:00','11:15:00',45.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,0,'web',NULL,NULL,NULL,NULL,'2026-01-15 18:16:29','2026-01-15 18:16:29',NULL),(6,3,1,'2026-01-15','11:30:00','12:15:00',45.00,0.00,'pending','CONFIRMED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-15 18:16:31','2026-01-15 18:16:31',NULL),(7,3,1,'2026-01-13','14:00:00','15:10:00',65.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-15 18:16:32','2026-01-15 18:16:32',NULL),(8,3,1,'2026-01-17','09:00:00','09:45:00',45.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,0,'web',NULL,NULL,NULL,NULL,'2026-01-15 18:16:34','2026-01-17 11:34:17',NULL),(9,1,1,'2026-01-21','10:00:00','10:45:00',45.00,0.00,'pending','CONFIRMED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-21 11:58:24','2026-01-21 11:58:24',NULL),(10,1,1,'2026-01-22','14:30:00','15:15:00',25.00,0.00,'pending','PENDING',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-21 11:58:25','2026-01-21 11:58:25',NULL),(11,1,1,'2026-01-18','11:00:00','12:10:00',65.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-21 11:58:25','2026-01-21 11:58:25',NULL),(12,2,1,'2026-01-21','15:00:00','16:10:00',65.00,0.00,'pending','CONFIRMED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-21 11:58:26','2026-01-21 11:58:26',NULL),(13,2,1,'2026-01-16','10:30:00','11:15:00',45.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,0,'web',NULL,NULL,NULL,NULL,'2026-01-21 11:58:26','2026-01-21 11:58:26',NULL),(14,3,1,'2026-01-21','11:30:00','12:15:00',45.00,0.00,'pending','CONFIRMED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-21 11:58:27','2026-01-21 11:58:27',NULL),(15,3,1,'2026-01-19','14:00:00','15:10:00',65.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-21 11:58:28','2026-01-21 11:58:28',NULL),(16,3,1,'2026-01-14','09:00:00','09:45:00',45.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,0,'web',NULL,NULL,NULL,NULL,'2026-01-21 11:58:28','2026-01-21 11:58:28',NULL),(17,6,2,'2026-01-30','14:00:00','15:30:00',40.00,0.00,'pending','CONFIRMED',NULL,'Client important',NULL,0,1,'walk_in',NULL,NULL,NULL,NULL,'2026-01-29 14:08:39','2026-01-29 14:08:39',NULL),(18,7,2,'2026-01-30','18:00:00','18:30:00',15.00,0.00,'pending','CONFIRMED',NULL,NULL,NULL,0,1,'walk_in',NULL,NULL,NULL,NULL,'2026-01-29 16:11:36','2026-01-29 16:11:36',NULL),(19,5,1,'2026-02-02','09:00:00','09:45:00',45.00,0.00,'pending','CANCELLED',NULL,'Hahahaha',NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-31 18:09:34','2026-01-31 18:28:27',NULL),(20,8,2,'2026-01-31','09:30:00','10:00:00',15.00,0.00,'pending','CANCELLED',NULL,NULL,NULL,0,1,'walk_in',NULL,NULL,NULL,NULL,'2026-01-31 18:29:33','2026-01-31 19:18:48',NULL),(21,9,2,'2026-01-31','10:30:00','11:00:00',25.00,0.00,'pending','COMPLETED',NULL,NULL,NULL,0,1,'walk_in',NULL,NULL,NULL,NULL,'2026-01-31 18:30:00','2026-01-31 19:28:09',NULL),(22,5,1,'2026-01-31','09:00:00','09:45:00',45.00,0.00,'pending','PENDING',NULL,NULL,NULL,0,0,'mobile_app',NULL,NULL,NULL,NULL,'2026-01-31 23:06:55','2026-01-31 23:06:55',NULL);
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
  `photo_url` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `comment` text COLLATE utf8mb4_unicode_ci,
  `staff_reply` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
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
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom du rôle (admin, salon_owner, barber, client)',
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Slug pour identification en code',
  `description` text COLLATE utf8mb4_unicode_ci COMMENT 'Description du rôle',
  `permissions` json DEFAULT NULL COMMENT 'Permissions associées en JSON',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_role`),
  UNIQUE KEY `roles_name_unique` (`name`),
  UNIQUE KEY `roles_slug_unique` (`slug`),
  KEY `roles_name_index` (`name`),
  KEY `roles_slug_index` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_availabilities`
--

LOCK TABLES `salon_availabilities` WRITE;
/*!40000 ALTER TABLE `salon_availabilities` DISABLE KEYS */;
INSERT INTO `salon_availabilities` VALUES (1,1,1,'09:00:00','19:00:00',0,'2026-01-21 11:58:21','2026-01-21 11:58:21'),(2,1,2,'09:00:00','19:00:00',0,'2026-01-21 11:58:21','2026-01-21 11:58:21'),(3,1,3,'09:00:00','19:00:00',0,'2026-01-21 11:58:21','2026-01-21 11:58:21'),(4,1,4,'09:00:00','19:00:00',0,'2026-01-21 11:58:21','2026-01-21 11:58:21'),(5,1,5,'09:00:00','19:00:00',0,'2026-01-21 11:58:22','2026-01-21 11:58:22'),(6,1,6,'09:00:00','19:00:00',0,'2026-01-21 11:58:22','2026-01-21 11:58:22'),(7,1,0,'00:00:00','00:00:00',1,'2026-01-21 11:58:22','2026-01-21 11:58:22'),(8,2,0,'10:00:00','14:00:00',1,'2026-01-28 20:07:53','2026-01-29 14:03:09'),(9,2,1,'09:00:00','19:00:00',0,'2026-01-28 20:07:53','2026-01-29 14:02:54'),(10,2,2,'09:00:00','19:00:00',0,'2026-01-28 20:07:53','2026-01-29 14:02:55'),(11,2,3,'09:00:00','19:00:00',0,'2026-01-28 20:07:54','2026-01-29 14:02:55'),(12,2,4,'09:00:00','19:00:00',0,'2026-01-28 20:07:54','2026-01-29 14:02:55'),(13,2,5,'09:00:00','19:00:00',0,'2026-01-28 20:07:54','2026-01-29 14:02:55'),(14,2,6,'09:00:00','18:00:00',0,'2026-01-28 20:07:54','2026-01-29 14:02:55'),(15,4,0,'10:00:00','14:00:00',1,'2026-01-28 20:53:10','2026-01-28 20:53:10'),(16,4,1,'09:00:00','19:00:00',0,'2026-01-28 20:53:10','2026-01-28 20:53:10'),(17,4,2,'09:00:00','19:00:00',0,'2026-01-28 20:53:10','2026-01-28 20:53:10'),(18,4,3,'09:00:00','19:00:00',0,'2026-01-28 20:53:10','2026-01-28 20:53:10'),(19,4,4,'09:00:00','19:00:00',0,'2026-01-28 20:53:10','2026-01-28 20:53:10'),(20,4,5,'09:00:00','19:00:00',0,'2026-01-28 20:53:10','2026-01-28 20:53:10'),(21,4,6,'09:00:00','18:00:00',0,'2026-01-28 20:53:10','2026-01-28 20:53:10'),(22,5,0,'10:00:00','14:00:00',1,'2026-01-28 20:54:32','2026-01-28 20:54:32'),(23,5,1,'09:00:00','19:00:00',0,'2026-01-28 20:54:32','2026-01-28 20:54:32'),(24,5,2,'09:00:00','19:00:00',0,'2026-01-28 20:54:32','2026-01-28 20:54:32'),(25,5,3,'09:00:00','19:00:00',0,'2026-01-28 20:54:32','2026-01-28 20:54:32'),(26,5,4,'09:00:00','19:00:00',0,'2026-01-28 20:54:32','2026-01-28 20:54:32'),(27,5,5,'09:00:00','19:00:00',0,'2026-01-28 20:54:32','2026-01-28 20:54:32'),(28,5,6,'09:00:00','18:00:00',0,'2026-01-28 20:54:33','2026-01-28 20:54:33'),(29,6,0,'10:00:00','14:00:00',1,'2026-01-28 20:55:51','2026-01-28 20:55:51'),(30,6,1,'09:00:00','19:00:00',0,'2026-01-28 20:55:51','2026-01-28 20:55:51'),(31,6,2,'09:00:00','19:00:00',0,'2026-01-28 20:55:52','2026-01-28 20:55:52'),(32,6,3,'09:00:00','19:00:00',0,'2026-01-28 20:55:52','2026-01-28 20:55:52'),(33,6,4,'09:00:00','19:00:00',0,'2026-01-28 20:55:52','2026-01-28 20:55:52'),(34,6,5,'09:00:00','19:00:00',0,'2026-01-28 20:55:52','2026-01-28 20:55:52'),(35,6,6,'09:00:00','18:00:00',0,'2026-01-28 20:55:52','2026-01-28 20:55:52'),(36,7,0,'10:00:00','14:00:00',1,'2026-01-28 21:01:55','2026-01-28 21:01:55'),(37,7,1,'09:00:00','19:00:00',0,'2026-01-28 21:01:56','2026-01-28 21:01:56'),(38,7,2,'09:00:00','19:00:00',0,'2026-01-28 21:01:56','2026-01-28 21:01:56'),(39,7,3,'09:00:00','19:00:00',0,'2026-01-28 21:01:56','2026-01-28 21:01:56'),(40,7,4,'09:00:00','19:00:00',0,'2026-01-28 21:01:56','2026-01-28 21:01:56'),(41,7,5,'09:00:00','19:00:00',0,'2026-01-28 21:01:56','2026-01-28 21:01:56'),(42,7,6,'09:00:00','18:00:00',0,'2026-01-28 21:01:56','2026-01-28 21:01:56');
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
  `reason` enum('holiday','maintenance','private_event','emergency','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_closure`),
  UNIQUE KEY `uq_salon_date` (`id_salon`,`closure_date`),
  KEY `fk_salon_closures_salons_idx` (`id_salon`),
  CONSTRAINT `fk_salon_closures_salons` FOREIGN KEY (`id_salon`) REFERENCES `salons` (`id_salon`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_closures`
--

LOCK TABLES `salon_closures` WRITE;
/*!40000 ALTER TABLE `salon_closures` DISABLE KEYS */;
INSERT INTO `salon_closures` VALUES (1,3,'2026-05-01',NULL,NULL,'holiday','Fête du Travail','2026-01-28 20:07:55','2026-01-28 20:07:55'),(2,3,'2026-07-30',NULL,NULL,'holiday','Fête du Trône','2026-01-28 20:07:55','2026-01-28 20:07:55'),(3,3,'2026-08-14',NULL,NULL,'holiday','Oued Ed-Dahab','2026-01-28 20:07:55','2026-01-28 20:07:55'),(4,3,'2026-08-20',NULL,NULL,'holiday','Révolution du Roi et du Peuple','2026-01-28 20:07:55','2026-01-28 20:07:55'),(5,3,'2026-08-21',NULL,NULL,'holiday','Fête de la Jeunesse','2026-01-28 20:07:55','2026-01-28 20:07:55'),(6,3,'2026-11-06',NULL,NULL,'holiday','Marche Verte','2026-01-28 20:07:55','2026-01-28 20:07:55'),(7,3,'2026-11-18',NULL,NULL,'holiday','Fête de l\'Indépendance','2026-01-28 20:07:55','2026-01-28 20:07:55'),(8,4,'2026-05-01',NULL,NULL,'holiday','Fête du Travail','2026-01-28 20:53:11','2026-01-28 20:53:11'),(9,4,'2026-07-30',NULL,NULL,'holiday','Fête du Trône','2026-01-28 20:53:11','2026-01-28 20:53:11'),(10,4,'2026-08-14',NULL,NULL,'holiday','Oued Ed-Dahab','2026-01-28 20:53:11','2026-01-28 20:53:11'),(11,4,'2026-08-20',NULL,NULL,'holiday','Révolution du Roi et du Peuple','2026-01-28 20:53:11','2026-01-28 20:53:11'),(12,4,'2026-08-21',NULL,NULL,'holiday','Fête de la Jeunesse','2026-01-28 20:53:11','2026-01-28 20:53:11'),(13,4,'2026-11-06',NULL,NULL,'holiday','Marche Verte','2026-01-28 20:53:11','2026-01-28 20:53:11'),(14,4,'2026-11-18',NULL,NULL,'holiday','Fête de l\'Indépendance','2026-01-28 20:53:12','2026-01-28 20:53:12'),(15,5,'2026-05-01',NULL,NULL,'holiday','Fête du Travail','2026-01-28 20:54:33','2026-01-28 20:54:33'),(16,5,'2026-07-30',NULL,NULL,'holiday','Fête du Trône','2026-01-28 20:54:33','2026-01-28 20:54:33'),(17,5,'2026-08-14',NULL,NULL,'holiday','Oued Ed-Dahab','2026-01-28 20:54:33','2026-01-28 20:54:33'),(18,5,'2026-08-20',NULL,NULL,'holiday','Révolution du Roi et du Peuple','2026-01-28 20:54:33','2026-01-28 20:54:33'),(19,5,'2026-08-21',NULL,NULL,'holiday','Fête de la Jeunesse','2026-01-28 20:54:33','2026-01-28 20:54:33'),(20,5,'2026-11-06',NULL,NULL,'holiday','Marche Verte','2026-01-28 20:54:34','2026-01-28 20:54:34'),(21,5,'2026-11-18',NULL,NULL,'holiday','Fête de l\'Indépendance','2026-01-28 20:54:34','2026-01-28 20:54:34'),(22,6,'2026-05-01',NULL,NULL,'holiday','Fête du Travail','2026-01-28 20:55:52','2026-01-28 20:55:52'),(23,6,'2026-07-30',NULL,NULL,'holiday','Fête du Trône','2026-01-28 20:55:53','2026-01-28 20:55:53'),(24,6,'2026-08-14',NULL,NULL,'holiday','Oued Ed-Dahab','2026-01-28 20:55:53','2026-01-28 20:55:53'),(25,6,'2026-08-20',NULL,NULL,'holiday','Révolution du Roi et du Peuple','2026-01-28 20:55:53','2026-01-28 20:55:53'),(26,6,'2026-08-21',NULL,NULL,'holiday','Fête de la Jeunesse','2026-01-28 20:55:53','2026-01-28 20:55:53'),(27,6,'2026-11-06',NULL,NULL,'holiday','Marche Verte','2026-01-28 20:55:53','2026-01-28 20:55:53'),(28,6,'2026-11-18',NULL,NULL,'holiday','Fête de l\'Indépendance','2026-01-28 20:55:53','2026-01-28 20:55:53'),(29,7,'2026-05-01',NULL,NULL,'holiday','Fête du Travail','2026-01-28 21:01:57','2026-01-28 21:01:57'),(30,7,'2026-07-30',NULL,NULL,'holiday','Fête du Trône','2026-01-28 21:01:57','2026-01-28 21:01:57'),(31,7,'2026-08-14',NULL,NULL,'holiday','Oued Ed-Dahab','2026-01-28 21:01:57','2026-01-28 21:01:57'),(32,7,'2026-08-20',NULL,NULL,'holiday','Révolution du Roi et du Peuple','2026-01-28 21:01:57','2026-01-28 21:01:57'),(33,7,'2026-08-21',NULL,NULL,'holiday','Fête de la Jeunesse','2026-01-28 21:01:57','2026-01-28 21:01:57'),(34,7,'2026-11-06',NULL,NULL,'holiday','Marche Verte','2026-01-28 21:01:57','2026-01-28 21:01:57'),(35,7,'2026-11-18',NULL,NULL,'holiday','Fête de l\'Indépendance','2026-01-28 21:01:57','2026-01-28 21:01:57');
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
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `public_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_images`
--

LOCK TABLES `salon_images` WRITE;
/*!40000 ALTER TABLE `salon_images` DISABLE KEYS */;
INSERT INTO `salon_images` VALUES (2,1,'https://res.cloudinary.com/darvldqfs/image/upload/v1768917356/barbero/salons/1/hmyinkjvuc6glsxqb3mz.jpg','barbero/salons/1/hmyinkjvuc6glsxqb3mz',NULL,NULL,1,0,0,0,'2026-01-20 13:55:56','2026-01-20 15:01:03'),(4,1,'https://res.cloudinary.com/darvldqfs/image/upload/v1768919102/barbero/salons/1/fnqkd8khakbivian4s2w.jpg','barbero/salons/1/fnqkd8khakbivian4s2w',NULL,NULL,3,0,0,0,'2026-01-20 14:25:02','2026-01-20 15:01:03'),(5,1,'https://res.cloudinary.com/darvldqfs/image/upload/v1768920243/barbero/salons/1/xeuad4yetpxtvdmfszhy.jpg','barbero/salons/1/xeuad4yetpxtvdmfszhy',NULL,NULL,4,0,0,0,'2026-01-20 14:44:04','2026-01-20 15:01:03'),(6,1,'https://res.cloudinary.com/darvldqfs/image/upload/v1768921029/barbero/salons/1/wfo8llesuqovfls4gbyk.jpg','barbero/salons/1/wfo8llesuqovfls4gbyk','Logo du salon','Logo officiel du salon',5,1,0,0,'2026-01-20 14:57:10','2026-01-20 15:01:03'),(7,1,'https://res.cloudinary.com/darvldqfs/image/upload/v1768921262/barbero/salons/1/ygjuv9n2mxcnctahpamu.jpg','barbero/salons/1/ygjuv9n2mxcnctahpamu','Photo de couverture','Photo du salon',6,0,1,0,'2026-01-20 15:01:03','2026-01-20 15:01:03'),(8,6,'https://res.cloudinary.com/darvldqfs/image/upload/v1769633744/barbero/salons/6/l4pzfpl9ysugk1wphp8f.jpg','barbero/salons/6/l4pzfpl9ysugk1wphp8f','Logo du salon','Logo officiel du salon',0,1,0,0,'2026-01-28 20:55:45','2026-01-28 20:55:47'),(9,6,'https://res.cloudinary.com/darvldqfs/image/upload/v1769633746/barbero/salons/6/g088jw7ryqvywbvupxmn.jpg','barbero/salons/6/g088jw7ryqvywbvupxmn','Couverture du salon','Photo de couverture principale',1,0,1,0,'2026-01-28 20:55:47','2026-01-28 20:55:47'),(10,6,'https://res.cloudinary.com/darvldqfs/image/upload/v1769633748/barbero/salons/6/zesvxybmmpvijfxdegi7.jpg','barbero/salons/6/zesvxybmmpvijfxdegi7','Photo galerie 1','Image de galerie 1',2,0,0,0,'2026-01-28 20:55:49','2026-01-28 20:55:49'),(11,6,'https://res.cloudinary.com/darvldqfs/image/upload/v1769633750/barbero/salons/6/beyemsvazn2rqeg9fffz.jpg','barbero/salons/6/beyemsvazn2rqeg9fffz','Photo galerie 2','Image de galerie 2',3,0,0,0,'2026-01-28 20:55:51','2026-01-28 20:55:51'),(12,7,'https://res.cloudinary.com/darvldqfs/image/upload/v1769634108/barbero/salons/7/n6vgvdpom8bar5fjhnwz.jpg','barbero/salons/7/n6vgvdpom8bar5fjhnwz','Logo du salon','Logo officiel du salon',0,1,0,0,'2026-01-28 21:01:49','2026-01-28 21:01:51'),(13,7,'https://res.cloudinary.com/darvldqfs/image/upload/v1769634110/barbero/salons/7/ge8lurdiqirsoeui7q5d.jpg','barbero/salons/7/ge8lurdiqirsoeui7q5d','Couverture du salon','Photo de couverture principale',1,0,1,0,'2026-01-28 21:01:51','2026-01-28 21:01:51'),(14,7,'https://res.cloudinary.com/darvldqfs/image/upload/v1769634112/barbero/salons/7/wrda2mzq0frzuo8j5deo.jpg','barbero/salons/7/wrda2mzq0frzuo8j5deo','Photo galerie 1','Image de galerie 1',2,0,0,0,'2026-01-28 21:01:53','2026-01-28 21:01:53'),(15,7,'https://res.cloudinary.com/darvldqfs/image/upload/v1769634114/barbero/salons/7/vhzapbnveqgs31hxb91b.jpg','barbero/salons/7/vhzapbnveqgs31hxb91b','Photo galerie 2','Image de galerie 2',3,0,0,0,'2026-01-28 21:01:55','2026-01-28 21:01:55');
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
  `business_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT '0',
  `verification_date` timestamp NULL DEFAULT NULL,
  `tax_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_info` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_owner`),
  UNIQUE KEY `id_owner_UNIQUE` (`id_owner`),
  UNIQUE KEY `id_user_UNIQUE` (`id_user`),
  KEY `fk_salon_owners_users_idx` (`id_user`),
  KEY `idx_verified` (`verified`),
  CONSTRAINT `fk_salon_owners_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_owners`
--

LOCK TABLES `salon_owners` WRITE;
/*!40000 ALTER TABLE `salon_owners` DISABLE KEYS */;
INSERT INTO `salon_owners` VALUES (1,1,'Barbero Premium SARL',1,'2026-01-15 18:16:20','FR12345678901','{\"iban\": \"FR1234567890123456789012345\"}','2026-01-15 18:16:20','2026-01-15 18:16:20'),(2,2,'BARB',0,NULL,NULL,NULL,'2026-01-27 20:51:42','2026-01-27 20:51:42'),(3,8,'Pro',0,NULL,NULL,NULL,'2026-01-28 20:04:48','2026-01-28 20:04:48');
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
  `role` enum('manager','barber','receptionist','accountant','admin') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Rôle du personnel dans le salon',
  `status` enum('active','inactive','on_leave','terminated') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `start_date` date NOT NULL COMMENT 'Date d''embauche',
  `end_date` date DEFAULT NULL COMMENT 'Date de fin (si applicable)',
  `commission_percentage` decimal(5,2) DEFAULT NULL COMMENT 'Pourcentage de commission',
  `fixed_salary` decimal(10,2) DEFAULT NULL COMMENT 'Salaire fixe',
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `old_status` enum('PENDING','APPROVED','REJECTED','SUSPENDED') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_status` enum('PENDING','APPROVED','REJECTED','SUSPENDED') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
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
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `logo_url` text COLLATE utf8mb4_unicode_ci,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `timezone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Europe/Paris' COMMENT 'Fuseau horaire du salon (ex: Europe/Paris)',
  `booking_lead_time_hours` int NOT NULL DEFAULT '24' COMMENT 'Délai minimum (heures) avant une réservation',
  `auto_confirm_bookings` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Confirmer automatiquement les réservations',
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `cancellation_window_hours` int NOT NULL DEFAULT '24',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `status` enum('PENDING','APPROVED','REJECTED','SUSPENDED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `rating` decimal(3,2) NOT NULL DEFAULT '0.00',
  `total_reviews` int NOT NULL DEFAULT '0',
  `price_range` enum('budget','mid','premium','luxury') COLLATE utf8mb4_unicode_ci DEFAULT 'mid',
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salons`
--

LOCK TABLES `salons` WRITE;
/*!40000 ALTER TABLE `salons` DISABLE KEYS */;
INSERT INTO `salons` VALUES (1,1,'Barbero Premium Paris','Salon haut de gamme au cœur de Paris avec 3 coiffeurs professionnels','https://res.cloudinary.com/darvldqfs/image/upload/v1768921029/barbero/salons/1/wfo8llesuqovfls4gbyk.jpg','123 Avenue des Champs-Élysées','Paris','75008',48.86990000,2.30770000,'+33123456001','contact.salon1@barbero.com','Europe/Paris',24,0,'https://barbero-paris.com','EUR',24,1,'APPROVED',4.80,25,'premium',8,'2026-01-15 18:16:20','2026-01-20 14:57:10',NULL),(2,3,'Wahda','Dcsvsvvsvs',NULL,'Elmadhar','Béni Mellal',NULL,32.34953969,-6.33927561,'0600093437','medmed.oundir@gmail.com','Europe/Paris',24,0,NULL,'MAD',24,1,'PENDING',0.00,0,'premium',2,'2026-01-28 20:04:48','2026-01-28 20:04:48',NULL),(3,3,'Wahdaaa','Dcsvsvvsvs',NULL,'Elmadhar','Béni Mellal',NULL,32.34908764,-6.33939698,'0600093436','medmed.oudir@gmail.com','Europe/Paris',24,0,NULL,'MAD',24,1,'PENDING',0.00,0,'premium',2,'2026-01-28 20:07:49','2026-01-28 20:07:49',NULL),(4,3,'Hsjdjjsjjd','Hdhdh',NULL,'Hdhdh','Casablanca',NULL,33.58673889,-7.57783290,'0600093437','medm.oundir@gmail.com','Europe/Paris',24,0,NULL,'MAD',24,1,'PENDING',0.00,0,'mid',2,'2026-01-28 20:53:09','2026-01-28 20:53:09',NULL),(5,3,'Hsjdjjsjjdbb','Hdhdbbh',NULL,'Hdhdh','Casablanca',NULL,33.58860097,-7.57580850,'0600093436','medm.oundir@gmail.com','Europe/Paris',24,0,NULL,'MAD',24,1,'PENDING',0.00,0,'mid',2,'2026-01-28 20:54:31','2026-01-28 20:54:31',NULL),(6,3,'Hsjdjjsjjdbb','Hdhdbbh','https://res.cloudinary.com/darvldqfs/image/upload/v1769633744/barbero/salons/6/l4pzfpl9ysugk1wphp8f.jpg','Hdhdh','Casablanca',NULL,33.58860097,-7.57580850,'0600093436','medm.oundir@gmail.com','Europe/Paris',24,0,NULL,'MAD',24,1,'PENDING',0.00,0,'mid',2,'2026-01-28 20:55:43','2026-01-28 20:55:45',NULL),(7,3,'Hsjdjjsjjdbb','Hdhdbbh','https://res.cloudinary.com/darvldqfs/image/upload/v1769634108/barbero/salons/7/n6vgvdpom8bar5fjhnwz.jpg','Hdhdh','Casablanca',NULL,33.58860097,-7.57580850,'0600093436','medm.oundir@gmail.com','Europe/Paris',24,0,NULL,'MAD',24,1,'PENDING',0.00,0,'mid',2,'2026-01-28 21:01:48','2026-01-28 21:01:49',NULL);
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
  `reminder_type` enum('sms','email','push_notification','in_app') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of reminder',
  `trigger_type` enum('fixed_time','before_appointment','custom') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'before_appointment' COMMENT 'When reminder is triggered',
  `minutes_before` int DEFAULT NULL COMMENT 'Minutes before appointment',
  `scheduled_at` timestamp NOT NULL COMMENT 'When reminder should be sent',
  `sent_at` timestamp NULL DEFAULT NULL COMMENT 'When reminder was actually sent',
  `status` enum('pending','sent','failed','skipped','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reminder subject',
  `message` text COLLATE utf8mb4_unicode_ci COMMENT 'Reminder message content',
  `metadata` json DEFAULT NULL COMMENT 'Additional metadata about reminder',
  `retry_count` int NOT NULL DEFAULT '0' COMMENT 'Number of retry attempts',
  `error_message` text COLLATE utf8mb4_unicode_ci COMMENT 'Error message if failed',
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `two_factor_method` enum('sms','email','app') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'email',
  `two_factor_secret` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_settings`
--

LOCK TABLES `security_settings` WRITE;
/*!40000 ALTER TABLE `security_settings` DISABLE KEYS */;
INSERT INTO `security_settings` VALUES (1,2,1,'app',NULL,1,0,0,0,NULL,'2026-01-19 19:42:46','2026-01-20 09:41:27'),(2,7,0,'email',NULL,1,0,0,0,NULL,'2026-01-27 21:24:07','2026-01-27 21:24:07'),(3,8,0,'email',NULL,1,0,0,0,NULL,'2026-01-31 18:58:25','2026-01-31 18:58:25');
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
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_category`),
  UNIQUE KEY `name_UNIQUE` (`name`),
  KEY `idx_display_order` (`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_categories`
--

LOCK TABLES `service_categories` WRITE;
/*!40000 ALTER TABLE `service_categories` DISABLE KEYS */;
INSERT INTO `service_categories` VALUES (1,'Coiffure','Services de coiffure',NULL,1,1,'2026-01-15 18:15:47'),(2,'Barbe','Services de soin de barbe',NULL,2,1,'2026-01-15 18:15:48'),(3,'testt','test teest',NULL,3,1,'2026-01-15 17:20:00');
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
  `feature_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de la fonctionnalité (ex: includes_styling, hot_towel, etc)',
  `feature_value` text COLLATE utf8mb4_unicode_ci COMMENT 'Valeur de la fonctionnalité',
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
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Package name',
  `description` text COLLATE utf8mb4_unicode_ci COMMENT 'Package description',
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
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `change_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reason for price change',
  `notes` text COLLATE utf8mb4_unicode_ci COMMENT 'Additional notes about the change',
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
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de la variante (ex: Coupe seule, Coupe + Barbe)',
  `description` text COLLATE utf8mb4_unicode_ci,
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
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `duration` int NOT NULL COMMENT 'Duration in minutes',
  `price` decimal(10,2) NOT NULL,
  `id_category` int unsigned NOT NULL,
  `gender_target` enum('male','female','unisex') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'male',
  `skill_level_required` enum('junior','regular','senior','expert') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regular',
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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,1,'Coupe Premium','Coupe de cheveux premium avec consultation personnalisée',45,45.00,1,'male','regular',0,0,1,95,'2026-01-15 18:16:22','2026-01-15 18:16:22',NULL),(2,1,'Taille de Barbe','Taille et entretien professionnel de la barbe',30,25.00,2,'male','regular',0,0,1,88,'2026-01-15 18:16:22','2026-01-15 18:16:22',NULL),(3,1,'Coupe + Barbe','Forfait complet coupe et barbe',70,65.00,1,'male','regular',0,0,1,92,'2026-01-15 18:16:23','2026-01-15 18:16:23',NULL),(4,1,'tkri3a','dfgbn',30,50.00,1,'male','regular',0,0,1,0,'2026-01-20 21:32:15','2026-01-20 21:32:15',NULL),(5,2,'Coupe homme','Dcsvsvvsvs',30,15.00,1,'male','regular',5,5,1,0,'2026-01-28 20:07:50','2026-01-29 14:04:07',NULL),(6,2,'Coupe + Barbe','Dcsvsvvsvs',45,25.00,2,'male','regular',5,5,1,0,'2026-01-28 20:07:50','2026-01-29 14:04:07',NULL),(7,2,'Taille de barbe','Dcsvsvvsvs',20,10.00,1,'male','regular',5,5,1,0,'2026-01-28 20:07:52','2026-01-29 14:04:07',NULL),(8,4,'Coupe homme','Hdhdh',30,15.00,1,'male','regular',5,5,1,0,'2026-01-28 20:53:09','2026-01-28 20:53:09',NULL),(9,4,'Coupe + Barbe','Hdhdh',45,25.00,2,'male','regular',5,5,1,0,'2026-01-28 20:53:09','2026-01-28 20:53:09',NULL),(10,4,'Taille de barbe','Hdhdh',20,10.00,1,'male','regular',5,5,1,0,'2026-01-28 20:53:09','2026-01-28 20:53:09',NULL),(11,5,'Coupe homme','Hdhdbbh',30,15.00,1,'male','regular',5,5,1,0,'2026-01-28 20:54:31','2026-01-28 20:54:31',NULL),(12,5,'Coupe + Barbe','Hdhdbbh',45,25.00,2,'male','regular',5,5,1,0,'2026-01-28 20:54:31','2026-01-28 20:54:31',NULL),(13,5,'Taille de barbe','Hdhdbbh',20,10.00,1,'male','regular',5,5,1,0,'2026-01-28 20:54:31','2026-01-28 20:54:31',NULL),(14,6,'Coupe homme','Hdhdbbh',30,15.00,1,'male','regular',5,5,1,0,'2026-01-28 20:55:51','2026-01-28 20:55:51',NULL),(15,6,'Coupe + Barbe','Hdhdbbh',45,25.00,2,'male','regular',5,5,1,0,'2026-01-28 20:55:51','2026-01-28 20:55:51',NULL),(16,6,'Taille de barbe','Hdhdbbh',20,10.00,1,'male','regular',5,5,1,0,'2026-01-28 20:55:51','2026-01-28 20:55:51',NULL),(17,7,'Coupe homme','Hdhdbbh',30,15.00,1,'male','regular',5,5,1,0,'2026-01-28 21:01:55','2026-01-28 21:01:55',NULL),(18,7,'Coupe + Barbe','Hdhdbbh',45,25.00,2,'male','regular',5,5,1,0,'2026-01-28 21:01:55','2026-01-28 21:01:55',NULL),(19,7,'Taille de barbe','Hdhdbbh',20,10.00,1,'male','regular',5,5,1,0,'2026-01-28 21:01:55','2026-01-28 21:01:55',NULL);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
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
  KEY `sessions_last_activity_index` (`last_activity`),
  CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('6LFQVJNxv4nnRLwueKajaVO6naEoC2TedPkYcDhl',NULL,'10.1.35.202','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoibnNZeWI2OHZ0WEk1R0JGdnVUbW44eGRabFlyR2RVYkszSzd4Q1VkUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly9iYXJiZXJvLWFwcC00ZGI1YTQ2NDQ4YTMuaGVyb2t1YXBwLmNvbSI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1768734954),('YUrt0T43vWUN26IcebL732i8buH4GnzoXI1WeBIu',NULL,'10.1.8.170','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTWNocmY3TzFXdWZBd0I0bVo5Vlh5Unl5RXJXeUdNeW5qMGJuUHNzNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly9iYXJiZXJvLWFwcC00ZGI1YTQ2NDQ4YTMuaGVyb2t1YXBwLmNvbSI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1768823663);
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
  `movement_type` enum('SALE','RESTOCK','EXPIRED','DAMAGED','INTERNAL_USE','ADJUSTMENT') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` bigint unsigned DEFAULT NULL,
  `reference_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `reported_at` datetime NOT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `plan_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom du plan (Basic, Pro, Premium, etc.)',
  `billing_cycle` enum('monthly','quarterly','yearly') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `amount` decimal(10,2) NOT NULL COMMENT 'Montant par cycle',
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('active','inactive','paused','cancelled','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `next_billing_date` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `features` text COLLATE utf8mb4_unicode_ci COMMENT 'Features JSON',
  `notes` text COLLATE utf8mb4_unicode_ci,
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
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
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
  `action_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `table_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `record_id` bigint unsigned DEFAULT NULL,
  `old_value` json DEFAULT NULL,
  `new_value` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  KEY `fk_system_logs_users_idx` (`id_user`),
  KEY `idx_action_type` (`action_type`),
  KEY `idx_created_at` (`created_at` DESC),
  KEY `idx_table_record` (`table_name`,`record_id`),
  CONSTRAINT `fk_system_logs_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=166 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_logs`
--

LOCK TABLES `system_logs` WRITE;
/*!40000 ALTER TABLE `system_logs` DISABLE KEYS */;
INSERT INTO `system_logs` VALUES (1,NULL,'login_error','users',NULL,NULL,NULL,'10.1.10.202','PostmanRuntime/7.51.0','2026-01-15 18:19:34'),(2,2,'user_login','users',2,NULL,NULL,'10.1.34.131','PostmanRuntime/7.51.0','2026-01-15 18:23:46'),(3,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.35.202','okhttp/4.12.0','2026-01-15 19:12:21'),(4,2,'user_login','users',2,NULL,NULL,'10.1.35.202','okhttp/4.12.0','2026-01-15 19:12:31'),(5,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.37.65','okhttp/4.12.0','2026-01-16 17:31:51'),(6,2,'user_login','users',2,NULL,NULL,'10.1.37.65','okhttp/4.12.0','2026-01-16 17:32:18'),(7,1,'user_login','users',1,NULL,NULL,'10.1.23.220','okhttp/4.12.0','2026-01-16 21:11:24'),(8,2,'user_login','users',2,NULL,NULL,'10.1.41.89','okhttp/4.12.0','2026-01-17 09:10:58'),(9,2,'user_login','users',2,NULL,NULL,'10.1.35.32','PostmanRuntime/7.51.0','2026-01-17 12:05:15'),(10,2,'user_login','users',2,NULL,NULL,'10.1.9.62','PostmanRuntime/7.51.0','2026-01-17 20:42:32'),(11,2,'user_login','users',2,NULL,NULL,'10.1.40.214','okhttp/4.12.0','2026-01-18 11:26:32'),(12,2,'portfolio_creation_error','portfolios',NULL,NULL,NULL,'10.1.40.214','okhttp/4.12.0','2026-01-18 11:27:09'),(13,2,'portfolio_creation_error','portfolios',NULL,NULL,NULL,'10.1.23.122','okhttp/4.12.0','2026-01-18 11:29:13'),(14,2,'portfolio_creation_error','portfolios',NULL,NULL,NULL,'10.1.41.89','okhttp/4.12.0','2026-01-18 11:57:42'),(15,2,'portfolio_creation_error','portfolios',NULL,NULL,NULL,'10.1.0.237','okhttp/4.12.0','2026-01-18 12:01:19'),(16,2,'portfolio_creation_error','portfolios',NULL,NULL,NULL,'10.1.23.220','okhttp/4.12.0','2026-01-18 12:03:51'),(17,2,'portfolio_creation_error','portfolios',NULL,NULL,NULL,'10.1.25.78','okhttp/4.12.0','2026-01-18 12:31:37'),(18,2,'user_login','users',2,NULL,NULL,'10.1.10.202','PostmanRuntime/7.51.0','2026-01-18 13:45:32'),(19,NULL,'barber.me',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-18 13:50:15'),(20,NULL,'barber.me',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-18 13:51:03'),(21,2,'user_login','users',2,NULL,NULL,'10.1.10.202','PostmanRuntime/7.51.0','2026-01-18 16:16:45'),(22,2,'user_login','users',2,NULL,NULL,'10.1.23.187','okhttp/4.12.0','2026-01-19 11:03:22'),(23,2,'barber.createHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 12:04:39'),(24,2,'barber.deleteHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 12:11:31'),(25,2,'barber.deleteHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 12:13:45'),(26,2,'barber.updateWorkingHours',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 12:44:53'),(27,2,'barber.updateWorkingHours',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 12:45:21'),(28,2,'barber.updateWorkingHours',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 13:07:45'),(29,2,'barber.createHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 13:26:10'),(30,2,'barber.createHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 13:37:36'),(31,2,'barber.createHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 13:38:05'),(32,2,'barber.createHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 13:38:14'),(33,2,'barber.createHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 13:38:37'),(34,2,'barber.createHoliday',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 13:39:03'),(35,2,'barber.getNotificationSettings',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 15:55:08'),(36,2,'barber.updateNotificationSettings',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 19:32:29'),(37,2,'barber.updateNotificationSettings',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 19:32:39'),(38,2,'barber.updateNotificationSettings',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 19:33:41'),(39,2,'barber.updateNotificationSettings',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 19:36:03'),(40,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.9.190','PostmanRuntime/7.51.0','2026-01-19 20:11:12'),(41,2,'user_login','users',2,NULL,NULL,'10.1.9.190','PostmanRuntime/7.51.0','2026-01-19 20:11:22'),(42,2,'user_login','users',2,NULL,NULL,'10.1.23.220','PostmanRuntime/7.51.0','2026-01-19 20:14:35'),(43,2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-19 20:16:16'),(44,1,'user_login','users',1,NULL,NULL,'10.1.9.190','okhttp/4.12.0','2026-01-20 10:02:59'),(45,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.0.237','okhttp/4.12.0','2026-01-20 11:18:04'),(46,2,'user_login','users',2,NULL,NULL,'10.1.0.237','okhttp/4.12.0','2026-01-20 11:18:39'),(47,1,'user_logout','users',1,NULL,NULL,'10.1.23.122','okhttp/4.12.0','2026-01-20 11:33:20'),(48,1,'user_login','users',1,NULL,NULL,'10.1.27.243','okhttp/4.12.0','2026-01-20 11:35:16'),(49,1,'user_logout','users',1,NULL,NULL,'10.1.35.32','okhttp/4.12.0','2026-01-20 11:36:50'),(50,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.23.187','okhttp/4.12.0','2026-01-20 11:50:13'),(51,1,'user_login','users',1,NULL,NULL,'10.1.23.187','okhttp/4.12.0','2026-01-20 11:50:23'),(52,1,'user_logout','users',1,NULL,NULL,'10.1.23.187','okhttp/4.12.0','2026-01-20 11:50:35'),(53,1,'user_login','users',1,NULL,NULL,'10.1.27.243','okhttp/4.12.0','2026-01-20 11:53:34'),(54,1,'user_logout','users',1,NULL,NULL,'10.1.5.204','okhttp/4.12.0','2026-01-20 11:58:50'),(55,1,'user_login','users',1,NULL,NULL,'10.1.5.204','okhttp/4.12.0','2026-01-20 11:59:26'),(56,1,'user_login','users',1,NULL,NULL,'10.1.8.170','okhttp/4.12.0','2026-01-20 12:17:41'),(57,1,'salon_updated','salons',1,NULL,NULL,'10.1.5.250','okhttp/4.12.0','2026-01-20 12:53:43'),(58,1,'salon_updated','salons',1,NULL,NULL,'10.1.39.41','okhttp/4.12.0','2026-01-20 13:56:00'),(59,1,'salon_updated','salons',1,NULL,NULL,'10.1.39.41','okhttp/4.12.0','2026-01-20 13:57:40'),(60,2,'user_login','users',2,NULL,NULL,'10.1.23.187','PostmanRuntime/7.51.0','2026-01-20 13:58:47'),(61,1,'user_login','users',1,NULL,NULL,'10.1.23.220','PostmanRuntime/7.51.0','2026-01-20 13:59:56'),(62,1,'salon_updated','salons',1,NULL,NULL,'10.1.5.250','okhttp/4.12.0','2026-01-20 14:25:08'),(63,1,'salon_updated','salons',1,NULL,NULL,'10.1.37.65','okhttp/4.12.0','2026-01-20 14:44:13'),(64,1,'salon_updated','salons',1,NULL,NULL,'10.1.25.78','okhttp/4.12.0','2026-01-20 14:57:15'),(65,1,'salon_updated','salons',1,NULL,NULL,'10.1.5.204','okhttp/4.12.0','2026-01-20 15:01:09'),(66,1,'salon_updated','salons',1,NULL,NULL,'10.1.28.158','okhttp/4.12.0','2026-01-20 15:05:48'),(67,1,'service_created','services',4,NULL,NULL,'10.1.25.78','okhttp/4.12.0','2026-01-20 21:32:15'),(68,1,'user_logout','users',1,NULL,NULL,'10.1.41.89','okhttp/4.12.0','2026-01-20 22:14:56'),(69,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.0.237','okhttp/4.12.0','2026-01-20 22:20:37'),(70,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.23.122','okhttp/4.12.0','2026-01-20 22:22:19'),(71,2,'user_login','users',2,NULL,NULL,'10.1.23.122','okhttp/4.12.0','2026-01-20 22:22:33'),(72,2,'get_available_barbers_error','barbers',NULL,NULL,NULL,'10.1.5.250','okhttp/4.12.0','2026-01-20 22:30:05'),(73,2,'attach_services_error','barbers',1,NULL,NULL,'10.1.5.78','okhttp/4.12.0','2026-01-21 11:28:32'),(74,2,'attach_services_error','barbers',1,NULL,NULL,'10.1.9.62','okhttp/4.12.0','2026-01-21 11:30:17'),(75,2,'attach_services_error','barbers',1,NULL,NULL,'10.1.9.190','okhttp/4.12.0','2026-01-21 11:31:31'),(76,2,'detach_service_error','barbers',1,NULL,NULL,'10.1.41.89','okhttp/4.12.0','2026-01-21 11:38:58'),(77,2,'detach_service_error','barbers',1,NULL,NULL,'10.1.35.202','okhttp/4.12.0','2026-01-21 11:40:03'),(78,2,'detach_service_error','barbers',1,NULL,NULL,'10.1.35.202','okhttp/4.12.0','2026-01-21 11:40:33'),(79,2,'user_login','users',2,NULL,NULL,'10.1.37.65','okhttp/4.12.0','2026-01-22 16:35:29'),(80,2,'user_logout','users',2,NULL,NULL,'10.1.34.131','okhttp/4.12.0','2026-01-22 18:35:37'),(81,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.5.78','okhttp/4.12.0','2026-01-22 19:03:09'),(82,2,'user_login','users',2,NULL,NULL,'10.1.39.41','okhttp/4.12.0','2026-01-22 19:04:10'),(83,2,'user_logout','users',2,NULL,NULL,'10.1.39.41','okhttp/4.12.0','2026-01-22 19:08:42'),(84,2,'user_login','users',2,NULL,NULL,'10.1.39.41','okhttp/4.12.0','2026-01-22 19:09:09'),(85,2,'user_login','users',2,NULL,NULL,'10.1.37.65','okhttp/4.12.0','2026-01-22 21:14:02'),(86,7,'user_created','users',7,NULL,NULL,'10.1.34.131','okhttp/4.12.0','2026-01-23 21:49:04'),(87,7,'user_logout','users',7,NULL,NULL,'10.1.23.187','okhttp/4.12.0','2026-01-24 14:32:44'),(88,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.40.147','okhttp/4.12.0','2026-01-24 19:57:03'),(89,2,'user_login','users',2,NULL,NULL,'10.1.40.147','okhttp/4.12.0','2026-01-24 19:57:09'),(90,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.35.202','okhttp/4.12.0','2026-01-24 20:22:17'),(91,2,'user_logout','users',2,NULL,NULL,'10.1.24.213','okhttp/4.12.0','2026-01-24 20:23:10'),(92,2,'user_login','users',2,NULL,NULL,'10.1.35.205','okhttp/4.12.0','2026-01-24 20:23:33'),(93,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.3.151','okhttp/4.12.0','2026-01-25 18:05:42'),(94,2,'user_login','users',2,NULL,NULL,'10.1.3.151','okhttp/4.12.0','2026-01-25 18:05:48'),(95,2,'user_logout','users',2,NULL,NULL,'10.1.12.39','okhttp/4.12.0','2026-01-25 18:14:45'),(96,2,'user_login','users',2,NULL,NULL,'10.1.12.39','okhttp/4.12.0','2026-01-25 18:15:24'),(97,2,'user_logout','users',2,NULL,NULL,'10.1.29.100','okhttp/4.12.0','2026-01-26 15:46:03'),(98,2,'user_login','users',2,NULL,NULL,'10.1.29.100','okhttp/4.12.0','2026-01-26 15:46:44'),(99,2,'user_logout','users',2,NULL,NULL,'10.1.19.79','okhttp/4.12.0','2026-01-26 16:53:50'),(100,2,'user_login','users',2,NULL,NULL,'10.1.19.79','okhttp/4.12.0','2026-01-26 16:54:17'),(101,2,'user_login','users',2,NULL,NULL,'10.1.5.152','okhttp/4.12.0','2026-01-26 21:45:44'),(102,2,'salon_owner_role_added','salon_owners',2,NULL,NULL,'10.1.29.100','okhttp/4.12.0','2026-01-27 20:51:42'),(103,2,'salon_creation_error','salons',NULL,NULL,NULL,'10.1.41.123','okhttp/4.12.0','2026-01-27 20:55:20'),(104,2,'user_logout','users',2,NULL,NULL,'10.1.3.151','okhttp/4.12.0','2026-01-27 21:18:07'),(105,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.3.151','okhttp/4.12.0','2026-01-27 21:18:44'),(106,NULL,'login_failed_invalid_credentials','users',NULL,NULL,NULL,'10.1.3.151','okhttp/4.12.0','2026-01-27 21:18:52'),(107,2,'user_login','users',2,NULL,NULL,'10.1.32.104','okhttp/4.12.0','2026-01-27 21:20:12'),(108,2,'user_logout','users',2,NULL,NULL,'10.1.32.104','okhttp/4.12.0','2026-01-27 21:20:22'),(109,7,'user_login','users',7,NULL,NULL,'10.1.32.104','okhttp/4.12.0','2026-01-27 21:21:02'),(110,7,'reservation_create_error','reservations',NULL,NULL,NULL,'10.1.32.104','okhttp/4.12.0','2026-01-27 21:21:53'),(111,7,'barber_role_added','barbers',3,NULL,NULL,'10.1.32.104','okhttp/4.12.0','2026-01-27 21:23:02'),(112,7,'barber.updateWorkingHours',NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-27 21:24:30'),(113,8,'user_created','users',8,NULL,NULL,'10.1.1.134','okhttp/4.12.0','2026-01-28 20:03:10'),(114,8,'salon_owner_role_added','salon_owners',3,NULL,NULL,'10.1.19.79','okhttp/4.12.0','2026-01-28 20:04:48'),(115,8,'salon_created','salons',2,NULL,NULL,'10.1.19.79','okhttp/4.12.0','2026-01-28 20:04:49'),(116,8,'salon_created','salons',3,NULL,NULL,'10.1.43.34','okhttp/4.12.0','2026-01-28 20:07:49'),(117,8,'service_created','services',5,NULL,NULL,'10.1.43.34','okhttp/4.12.0','2026-01-28 20:07:50'),(118,8,'service_created','services',6,NULL,NULL,'10.1.43.34','okhttp/4.12.0','2026-01-28 20:07:51'),(119,8,'service_created','services',7,NULL,NULL,'10.1.43.34','okhttp/4.12.0','2026-01-28 20:07:52'),(120,8,'salon_created','salons',4,NULL,NULL,'10.1.1.134','okhttp/4.12.0','2026-01-28 20:53:09'),(121,8,'service_created','services',8,NULL,NULL,'10.1.1.134','okhttp/4.12.0','2026-01-28 20:53:09'),(122,8,'service_created','services',9,NULL,NULL,'10.1.1.134','okhttp/4.12.0','2026-01-28 20:53:09'),(123,8,'service_created','services',10,NULL,NULL,'10.1.1.134','okhttp/4.12.0','2026-01-28 20:53:09'),(124,8,'salon_created','salons',5,NULL,NULL,'10.1.18.126','okhttp/4.12.0','2026-01-28 20:54:31'),(125,8,'service_created','services',11,NULL,NULL,'10.1.18.126','okhttp/4.12.0','2026-01-28 20:54:31'),(126,8,'service_created','services',12,NULL,NULL,'10.1.18.126','okhttp/4.12.0','2026-01-28 20:54:31'),(127,8,'service_created','services',13,NULL,NULL,'10.1.18.126','okhttp/4.12.0','2026-01-28 20:54:31'),(128,8,'salon_created','salons',6,NULL,NULL,'10.1.27.222','okhttp/4.12.0','2026-01-28 20:55:43'),(129,8,'service_created','services',14,NULL,NULL,'10.1.27.222','okhttp/4.12.0','2026-01-28 20:55:51'),(130,8,'service_created','services',15,NULL,NULL,'10.1.27.222','okhttp/4.12.0','2026-01-28 20:55:51'),(131,8,'service_created','services',16,NULL,NULL,'10.1.27.222','okhttp/4.12.0','2026-01-28 20:55:51'),(132,8,'salon_created','salons',7,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 21:01:48'),(133,8,'service_created','services',17,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 21:01:55'),(134,8,'service_created','services',18,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 21:01:55'),(135,8,'service_created','services',19,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 21:01:55'),(136,8,'user_logout','users',8,NULL,NULL,'10.1.29.100','okhttp/4.12.0','2026-01-28 21:18:05'),(137,8,'user_login','users',8,NULL,NULL,'10.1.29.100','okhttp/4.12.0','2026-01-28 21:18:33'),(138,8,'user_logout','users',8,NULL,NULL,'10.1.27.222','okhttp/4.12.0','2026-01-28 21:21:14'),(139,8,'user_login','users',8,NULL,NULL,'10.1.27.222','okhttp/4.12.0','2026-01-28 21:21:27'),(140,8,'user_logout','users',8,NULL,NULL,'10.1.27.222','okhttp/4.12.0','2026-01-28 21:21:41'),(141,8,'user_login','users',8,NULL,NULL,'10.1.27.222','okhttp/4.12.0','2026-01-28 21:21:54'),(142,8,'user_login','users',8,NULL,NULL,'10.1.43.34','PostmanRuntime/7.51.0','2026-01-28 21:22:37'),(143,8,'user_logout','users',8,NULL,NULL,'10.1.29.100','okhttp/4.12.0','2026-01-28 21:27:26'),(144,8,'user_login','users',8,NULL,NULL,'10.1.29.100','okhttp/4.12.0','2026-01-28 21:27:47'),(145,8,'user_logout','users',8,NULL,NULL,'10.1.12.209','okhttp/4.12.0','2026-01-28 21:30:46'),(146,8,'user_login','users',8,NULL,NULL,'10.1.12.209','okhttp/4.12.0','2026-01-28 21:31:03'),(147,8,'user_logout','users',8,NULL,NULL,'10.1.39.210','okhttp/4.12.0','2026-01-28 21:34:01'),(148,8,'user_login','users',8,NULL,NULL,'10.1.39.210','okhttp/4.12.0','2026-01-28 21:34:19'),(149,8,'user_logout','users',8,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 21:34:48'),(150,8,'user_login','users',8,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 21:35:00'),(151,8,'user_logout','users',8,NULL,NULL,'10.1.18.126','okhttp/4.12.0','2026-01-28 21:36:35'),(152,8,'user_login','users',8,NULL,NULL,'10.1.33.189','okhttp/4.12.0','2026-01-28 21:40:36'),(153,8,'user_logout','users',8,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 21:41:09'),(154,8,'user_login','users',8,NULL,NULL,'10.1.19.79','okhttp/4.12.0','2026-01-28 21:44:39'),(155,8,'user_logout','users',8,NULL,NULL,'10.1.15.65','okhttp/4.12.0','2026-01-28 21:47:11'),(156,8,'user_login','users',8,NULL,NULL,'10.1.15.65','okhttp/4.12.0','2026-01-28 21:47:28'),(157,8,'user_logout','users',8,NULL,NULL,'10.1.12.39','okhttp/4.12.0','2026-01-28 22:03:26'),(158,8,'user_login','users',8,NULL,NULL,'10.1.12.39','okhttp/4.12.0','2026-01-28 22:03:44'),(159,8,'user_logout','users',8,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 22:07:08'),(160,8,'user_login','users',8,NULL,NULL,'10.1.36.236','okhttp/4.12.0','2026-01-28 22:07:23'),(161,8,'barber_role_added','barbers',4,NULL,NULL,'10.1.2.192','okhttp/4.12.0','2026-01-28 22:25:57'),(162,8,'user_login','users',8,NULL,NULL,'10.1.29.160','PostmanRuntime/7.51.0','2026-01-29 13:46:42'),(163,8,'walk_in_creation_error','reservations',NULL,NULL,NULL,'10.1.24.253','PostmanRuntime/7.51.0','2026-01-29 14:04:25'),(164,8,'reservation_create_error','reservations',NULL,NULL,NULL,'10.1.13.183','okhttp/4.12.0','2026-01-31 18:07:12'),(165,8,'user_login','users',8,NULL,NULL,'10.1.28.183','okhttp/4.12.0','2026-01-31 23:06:07');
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
  `consent_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type: marketing, analytics, cookies, data_processing, third_party, sms, email, push_notifications',
  `consent_description` text COLLATE utf8mb4_unicode_ci COMMENT 'Description of what consent covers',
  `status` enum('accepted','declined','revoked','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `consent_date` timestamp NULL DEFAULT NULL COMMENT 'When consent was given/declined',
  `revoked_date` timestamp NULL DEFAULT NULL COMMENT 'When consent was revoked (if applicable)',
  `version` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Version of terms/policy consented to (for audit trail)',
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'IP address when consent was given',
  `user_agent` text COLLATE utf8mb4_unicode_ci COMMENT 'User agent when consent was given',
  `channel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mobile_app' COMMENT 'Channel: mobile_app, web, email, in_person, sms',
  `revocation_reason` text COLLATE utf8mb4_unicode_ci COMMENT 'Reason for revocation if applicable',
  `is_explicit` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Whether this was explicit consent or inferred',
  `metadata` json DEFAULT NULL COMMENT 'Additional metadata (e.g., campaign source, device info)',
  `notes` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_consents`
--

LOCK TABLES `user_consents` WRITE;
/*!40000 ALTER TABLE `user_consents` DISABLE KEYS */;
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
  `expo_push_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_type` enum('ios','android','web') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
INSERT INTO `user_devices` VALUES (1,2,'expo_push_token','android',NULL,'2026-01-20 13:58:47','2026-01-15 18:19:34','2026-01-20 13:58:47'),(2,1,'expo_push_token','android',NULL,'2026-01-20 13:59:56','2026-01-20 13:59:56','2026-01-20 13:59:56'),(3,7,'ExponentPushToken[usCLU-AXJQrb8Ux5K5iVWI]','android',NULL,'2026-01-23 21:49:04','2026-01-23 21:49:04','2026-01-23 21:49:04'),(4,2,'ExponentPushToken[usCLU-AXJQrb8Ux5K5iVWI]','android',NULL,'2026-01-26 16:54:17','2026-01-24 19:57:09','2026-01-26 16:54:17'),(5,2,'ExponentPushToken[lWHsN4B2InPcpl-fK0ei7T]','android',NULL,'2026-01-27 21:20:12','2026-01-24 20:23:33','2026-01-27 21:20:12'),(6,7,'ExponentPushToken[lWHsN4B2InPcpl-fK0ei7T]','android',NULL,'2026-01-27 21:21:02','2026-01-27 21:21:02','2026-01-27 21:21:02'),(7,8,'ExponentPushToken[usCLU-AXJQrb8Ux5K5iVWI]','android',NULL,'2026-01-28 22:07:23','2026-01-28 20:03:10','2026-01-28 22:07:23'),(8,8,'expo_push_token','android',NULL,'2026-01-29 13:46:42','2026-01-28 21:22:37','2026-01-29 13:46:42');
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
  `provider` enum('google','outlook','apple') COLLATE utf8mb4_unicode_ci NOT NULL,
  `external_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `refresh_token` text COLLATE utf8mb4_unicode_ci,
  `expires_at` timestamp NULL DEFAULT NULL,
  `scope` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_favorites`
--

LOCK TABLES `user_favorites` WRITE;
/*!40000 ALTER TABLE `user_favorites` DISABLE KEYS */;
INSERT INTO `user_favorites` VALUES (1,2,1,'FAVORITE',NULL,NULL,0,NULL,1,'2026-01-25 18:07:16','2026-01-25 18:07:16'),(2,8,1,'FAVORITE',NULL,NULL,0,NULL,1,'2026-01-31 23:07:23','2026-01-31 23:07:23');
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
  `theme_mode` enum('light','dark') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light',
  `timezone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Africa/Casablanca',
  `color_scheme` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'blue',
  `date_format` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DD/MM/YYYY',
  `time_format` enum('12h','24h') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '24h',
  `auto_booking_confirmation` tinyint NOT NULL DEFAULT '0',
  `profile_visibility` enum('public','private','friends') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `show_online_status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_preference`),
  UNIQUE KEY `user_preferences_id_user_unique` (`id_user`),
  KEY `user_preferences_id_user_foreign` (`id_user`),
  CONSTRAINT `user_preferences_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_preferences`
--

LOCK TABLES `user_preferences` WRITE;
/*!40000 ALTER TABLE `user_preferences` DISABLE KEYS */;
INSERT INTO `user_preferences` VALUES (1,2,1,1,1,0,'light','Africa/Casablanca','blue','DD/MM/YYYY','24h',0,'public',1,'2026-01-17 10:26:26','2026-01-17 10:26:26'),(2,7,1,1,1,0,'light','Africa/Casablanca','blue','DD/MM/YYYY','24h',0,'public',1,'2026-01-27 21:22:13','2026-01-27 21:22:13'),(3,8,1,1,1,0,'light','Africa/Casablanca','blue','DD/MM/YYYY','24h',0,'public',1,'2026-01-31 14:18:13','2026-01-31 15:10:32');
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
  `recommendation_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type: based_on_history, popular, trending, personalized',
  `reason` text COLLATE utf8mb4_unicode_ci COMMENT 'Why this recommendation was made',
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
  `token_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `device_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `os` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_sessions`
--

LOCK TABLES `user_sessions` WRITE;
/*!40000 ALTER TABLE `user_sessions` DISABLE KEYS */;
INSERT INTO `user_sessions` VALUES (1,2,'c6a49e0e8be2c9f712a9a87d04f983dd534b5cce6da761c281c1b8ebf1895fba','Unknown Device','Unknown Browser','Unknown OS','10.1.23.220','2026-01-19 20:14:28',NULL,1,'2026-01-19 20:14:28','2026-01-19 20:14:28'),(2,2,'a6965720ff428390ed77293069a5255398b6d7bcaf6e244a736f70b840d139c9','Unknown Device','Unknown Browser','Unknown OS','10.1.23.220','2026-01-19 20:35:00',NULL,0,'2026-01-19 20:14:35','2026-01-19 20:35:00'),(3,2,'a34fd8f509dd64a44371c9e1f8fb081f904c845b31283864b76ea547cdb8ef3c','Unknown Device','Unknown Browser','Unknown OS','10.1.39.41','2026-01-20 09:59:45',NULL,1,'2026-01-20 09:33:48','2026-01-20 09:59:45'),(6,1,'430fd941911e89b323a23ca1c5b1897af18e9066ba5b099aae59a641fb54340c','Unknown Device','Unknown Browser','Unknown OS','10.1.9.190','2026-01-20 10:02:59',NULL,0,'2026-01-20 10:02:59','2026-01-20 11:33:20'),(7,2,'dc2d44f2dcd9c5d5ea4f5d0f5f821a80bd90666ec71416912f79c9a30437253f','Unknown Device','Unknown Browser','Unknown OS','10.1.0.237','2026-01-20 11:18:39',NULL,1,'2026-01-20 11:18:39','2026-01-20 11:18:39'),(8,1,'8796ff3407cd4101a8604d32c1b1680a5b5ec780e11ea6f057c8988401e6cc6a','Unknown Device','Unknown Browser','Unknown OS','10.1.27.243','2026-01-20 11:35:15',NULL,0,'2026-01-20 11:35:15','2026-01-20 11:36:50'),(9,1,'d1ddf5df571eb569d5f4743ad4768f79939282dc23a4f4107054bcf69b66f38a','Unknown Device','Unknown Browser','Unknown OS','10.1.23.187','2026-01-20 11:50:23',NULL,0,'2026-01-20 11:50:23','2026-01-20 11:50:35'),(10,1,'9df3712f83f63ea928610a3d13f9d61d41dc182ad17141060fc3728d8d9b1b84','Unknown Device','Unknown Browser','Unknown OS','10.1.27.243','2026-01-20 11:53:34',NULL,0,'2026-01-20 11:53:34','2026-01-20 11:58:50'),(11,1,'5ac6be7bc7c15081c06d0403f5691b52895baf26c3e18aac55888a1e3e3a8d91','Unknown Device','Unknown Browser','Unknown OS','10.1.5.204','2026-01-20 11:59:26',NULL,1,'2026-01-20 11:59:26','2026-01-20 11:59:26'),(12,1,'b83e7de286b1c5004ca3a557d88a81165af451e4d925bcb1d870735354785a45','Unknown Device','Unknown Browser','Unknown OS','10.1.8.170','2026-01-20 12:17:41',NULL,0,'2026-01-20 12:17:41','2026-01-20 22:14:56'),(13,2,'c6100d5c6d6106af161e2c02719b26606a1ae73704ff054eaa361b7ca98c38ba','Unknown Device','Unknown Browser','Unknown OS','10.1.23.187','2026-01-20 13:58:47',NULL,1,'2026-01-20 13:58:47','2026-01-20 13:58:47'),(14,1,'8df03a4e932bd1fb12ca9382bba8128b3911694ab33bfdcc008e21be5b5e87ac','Unknown Device','Unknown Browser','Unknown OS','10.1.23.220','2026-01-20 14:00:09',NULL,1,'2026-01-20 13:59:56','2026-01-20 14:00:09'),(15,2,'19eccfc0fe95781756cb9a85e577a50bfc3cc6dcd5e01a5b423c8fa204a66f10','Unknown Device','Unknown Browser','Unknown OS','10.1.23.122','2026-01-21 11:53:42',NULL,1,'2026-01-20 22:22:33','2026-01-21 11:53:42'),(16,2,'6c905b6a98091ccf5070a4c9fd3d5af28a0b67f6826194c5faa705ec62167b90','Unknown Device','Unknown Browser','Unknown OS','10.1.37.65','2026-01-22 17:29:48',NULL,0,'2026-01-22 16:35:29','2026-01-22 18:35:37'),(17,2,'62b2cd5b7a327a68a28ff58bc51293db125d93dd838f2b962b8f26078adf65f0','Unknown Device','Unknown Browser','Unknown OS','10.1.39.41','2026-01-22 19:04:10',NULL,0,'2026-01-22 19:04:10','2026-01-22 19:08:42'),(18,2,'653a0312d34d2378d12a091e5433c0ea3d30d74a7b1a8d9c3e0ccfe3190a225a','Unknown Device','Unknown Browser','Unknown OS','10.1.39.41','2026-01-22 19:09:09',NULL,1,'2026-01-22 19:09:09','2026-01-22 19:09:09'),(19,2,'cf737fe64ec5b949bbf8d272fe01c867f58a18753dda75bf3bf3353b7bf295bb','Unknown Device','Unknown Browser','Unknown OS','10.1.37.65','2026-01-22 21:17:15',NULL,1,'2026-01-22 21:14:02','2026-01-22 21:17:15'),(20,2,'df91fbac6648f7fe7745cff0933bda9de942255897449a874f5b8f3aa23dc47b','Unknown Device','Unknown Browser','Unknown OS','10.1.40.147','2026-01-24 19:57:09',NULL,0,'2026-01-24 19:57:09','2026-01-24 20:23:10'),(21,2,'a3b3817181c687a10caa1f0a783a517a5146eb97827fb080fc281785567d6006','Unknown Device','Unknown Browser','Unknown OS','10.1.35.205','2026-01-24 20:23:33',NULL,1,'2026-01-24 20:23:33','2026-01-24 20:23:33'),(22,2,'9f7f4df40ad7b1f07181332fa783e6515aea518a7f93f3cdd5d38f93ab2adac4','Unknown Device','Unknown Browser','Unknown OS','10.1.3.151','2026-01-25 18:09:48',NULL,0,'2026-01-25 18:05:48','2026-01-25 18:14:45'),(23,2,'e9f14b5c63cc004d0fc98d7f18522a7883887c9c82eb5c363371af43e2a213c3','Unknown Device','Unknown Browser','Unknown OS','10.1.12.39','2026-01-25 18:15:24',NULL,0,'2026-01-25 18:15:24','2026-01-26 15:46:03'),(24,2,'90f4c4c0e26e73f6bbfc169dba3febe980e4733a554791b67e59f0929e00a4ca','Unknown Device','Unknown Browser','Unknown OS','10.1.29.100','2026-01-26 15:50:20',NULL,0,'2026-01-26 15:46:43','2026-01-26 16:53:50'),(25,2,'f220bfc8a66535b04a3062e69f067573094c26bc69702236c6f7eccbaa7aefe8','Unknown Device','Unknown Browser','Unknown OS','10.1.19.79','2026-01-26 16:54:17',NULL,1,'2026-01-26 16:54:17','2026-01-26 16:54:17'),(26,2,'c6e0b1dbdf97560addef3df26af845604861da572fbe060390f77734daa5fb16','Unknown Device','Unknown Browser','Unknown OS','10.1.5.152','2026-01-26 21:45:44',NULL,0,'2026-01-26 21:45:44','2026-01-27 21:18:07'),(27,2,'c076005ac765ed59feae10a75c8e2d514762d025b5b8fac8578970c41ca48c19','Unknown Device','Unknown Browser','Unknown OS','10.1.32.104','2026-01-27 21:20:12',NULL,0,'2026-01-27 21:20:12','2026-01-27 21:20:22'),(28,7,'bedfd213b18a5f79f3c237f569021364c48acc9419be9935eb247b41ba4d5c61','Unknown Device','Unknown Browser','Unknown OS','10.1.32.104','2026-01-27 21:24:30',NULL,1,'2026-01-27 21:21:02','2026-01-27 21:24:30'),(29,8,'203b88524637ba18465b6e575153a096c181741f374fda1681f7cddbfe11326f','Unknown Device','Unknown Browser','Unknown OS','10.1.29.100','2026-01-28 21:18:33',NULL,0,'2026-01-28 21:18:33','2026-01-28 21:21:13'),(30,8,'82c3dd0895e71f261e4444ff1d76d6caa240e616003ea15c616355eaf9e7ba1b','Unknown Device','Unknown Browser','Unknown OS','10.1.27.222','2026-01-28 21:21:27',NULL,0,'2026-01-28 21:21:27','2026-01-28 21:21:41'),(31,8,'581f51852b78c943b06e5415628fb8e48e91ad194b1357cca931d685dbb3d9d1','Unknown Device','Unknown Browser','Unknown OS','10.1.27.222','2026-01-28 21:21:54',NULL,0,'2026-01-28 21:21:54','2026-01-28 21:27:26'),(32,8,'d923cc5e0d4494b86b714bc2f35f5e955ae9dc8327babb46335ab82cfc2d568b','Unknown Device','Unknown Browser','Unknown OS','10.1.43.34','2026-01-28 21:22:37',NULL,1,'2026-01-28 21:22:37','2026-01-28 21:22:37'),(33,8,'4c765ad0835ccc86a42764671a2d6747584d3b784fb4cc774efb9cca53b04fd7','Unknown Device','Unknown Browser','Unknown OS','10.1.29.100','2026-01-28 21:27:47',NULL,0,'2026-01-28 21:27:47','2026-01-28 21:30:46'),(34,8,'c45704a2c6314f0ac97142de9ebe3de132dae550b8232d804e8aaa3ed216dec8','Unknown Device','Unknown Browser','Unknown OS','10.1.12.209','2026-01-28 21:31:02',NULL,0,'2026-01-28 21:31:02','2026-01-28 21:34:01'),(35,8,'bc7978d70542a561715f815483e54e4f5fffa1a37dbca05699e6ce51e6e5d5af','Unknown Device','Unknown Browser','Unknown OS','10.1.39.210','2026-01-28 21:34:19',NULL,0,'2026-01-28 21:34:19','2026-01-28 21:34:48'),(36,8,'0dd827293b92ae9322ff22d393382882577d06470099eb0571fbfffc24fb8d76','Unknown Device','Unknown Browser','Unknown OS','10.1.36.236','2026-01-28 21:35:00',NULL,0,'2026-01-28 21:35:00','2026-01-28 21:36:35'),(37,8,'6cdeaa09ae543b67b1e38bd2d2ecbaa90540ceb5601ce07e3a3b4ffe1be3f576','Unknown Device','Unknown Browser','Unknown OS','10.1.33.189','2026-01-28 21:40:36',NULL,0,'2026-01-28 21:40:36','2026-01-28 21:41:09'),(38,8,'29f41c4d8896f1d6f1f0fe82069936e29804af05e549b32cf30c4f84941f5259','Unknown Device','Unknown Browser','Unknown OS','10.1.19.79','2026-01-28 21:44:39',NULL,0,'2026-01-28 21:44:39','2026-01-28 21:47:11'),(39,8,'51be50a1256ffc901bbbdb6db29f7685e1516c5b80baa283fbc96983eaaa095d','Unknown Device','Unknown Browser','Unknown OS','10.1.15.65','2026-01-28 21:47:28',NULL,0,'2026-01-28 21:47:28','2026-01-28 22:03:26'),(40,8,'bbe9549118e54bdce7ed1c57be6fcb9ba38b9e74684f4b8f21a93f1412a92b80','Unknown Device','Unknown Browser','Unknown OS','10.1.12.39','2026-01-28 22:03:44',NULL,0,'2026-01-28 22:03:44','2026-01-28 22:07:08'),(41,8,'ff74731436c2dc12fbe6cfac46f1124d0eeb2b2007eda8db86eeeb3914d2850d','Unknown Device','Unknown Browser','Unknown OS','10.1.36.236','2026-01-31 18:59:55',NULL,1,'2026-01-28 22:07:23','2026-01-31 18:59:55'),(42,8,'21739ac73451175cce680b332f3d4f92bad8ab45dbd9e403338ef36fb1b259be','Unknown Device','Unknown Browser','Unknown OS','10.1.29.160','2026-01-29 13:46:42',NULL,1,'2026-01-29 13:46:42','2026-01-29 13:46:42'),(43,8,'b6465d83d46df1ca2f3184324fbc935f2913c9df411c983591120ca66190da3f','Unknown Device','Unknown Browser','Unknown OS','10.1.28.183','2026-01-31 23:06:07',NULL,1,'2026-01-31 23:06:07','2026-01-31 23:06:07');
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
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL COMMENT 'Date de vérification de l''email',
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL COMMENT 'Date de vérification du téléphone',
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_changed_at` timestamp NULL DEFAULT NULL COMMENT 'Date du dernier changement de mot de passe',
  `primary_role` enum('client','barber','salon_owner','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'client',
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_picture_url` varchar(512) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active_roles` json DEFAULT NULL,
  `roles_data` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
  `language` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FR',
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'ali.owner@barbero.com',NULL,'+33612345001',NULL,'$2y$12$leusYOgaLPJPW2YqPUsx/eHAlJ4EkhAaE/jdq4tHB2v1fFVj807w.',NULL,'salon_owner','Ali Mohamed',NULL,'[\"salon_owner\"]',NULL,1,0,'FR','2026-01-15 18:15:48','2026-01-20 13:59:56',NULL,'2026-01-20 13:59:56'),(2,'mohammed.barber@barbero.com',NULL,'+33612345101',NULL,'$2y$12$5yVyIdw01TM.kjUOuzSd9.uvzZ.cqj7M/s8/yVdH/Gay3Be80ye2.',NULL,'barber','Mohammed Hassan',NULL,'[\"barber\", \"salon_owner\"]',NULL,1,0,'FR','2026-01-15 18:16:21','2026-01-27 21:20:12',NULL,'2026-01-27 21:20:12'),(3,'hassan.barber@barbero.com',NULL,'+33612345102',NULL,'$2y$12$JFevo8lNaQerNaFigZzvdeYLie.i.tj.Ka/n3br3amwsoGRdEeh0G',NULL,'barber','Hassan Al-Rashid',NULL,'[\"barber\"]',NULL,1,0,'FR','2026-01-15 18:16:21','2026-01-15 18:16:21',NULL,NULL),(4,'kylian.mbappe@client.com',NULL,'+33612345201',NULL,'$2y$12$S.JI/lwUEGjZcnJ/NodAYOMvxz6BKar7lWeomLmh1s2LATqueznly',NULL,'client','Kylian Mbappé',NULL,'[\"client\"]',NULL,1,0,'FR','2026-01-15 18:16:24','2026-01-15 18:16:24',NULL,NULL),(5,'omar.sy@client.com',NULL,'+33612345202',NULL,'$2y$12$wnGDbISbF0mdNGHK2fQhU.G6zDH.PBLeBr3fPPuck4xK2ly0KeLs6',NULL,'client','Omar Sy',NULL,'[\"client\"]',NULL,1,0,'FR','2026-01-15 18:16:27','2026-01-15 18:16:27',NULL,NULL),(6,'zinedine.zidane@client.com',NULL,'+33612345203',NULL,'$2y$12$jET2EhoaeQY60ENa8Qh7M.fe40YZf2w7Ufo00YALs1k511l4295/.',NULL,'client','Zinedine Zidane',NULL,'[\"client\"]',NULL,1,0,'FR','2026-01-15 18:16:30','2026-01-15 18:16:30',NULL,NULL),(7,'client@gmail.com',NULL,'0600093434',NULL,'$2y$12$CGKYd2posjHpBLPY2JH6iewaHYzTU.llB4jzDIqnYhd6renCF6BaW',NULL,'client','Nanan',NULL,'[\"client\", \"barber\"]',NULL,1,0,'EN','2026-01-23 21:49:04','2026-01-27 21:23:02',NULL,'2026-01-27 21:21:02'),(8,NULL,NULL,'0600093437',NULL,'$2y$12$k/aCHHXQM5bPTcg0QHo8gO91wUtdBa2XGdgBo3dt1IgQgSUpt3yNu',NULL,'client','Simo',NULL,'[\"client\", \"barber\"]',NULL,1,0,'fr','2026-01-28 20:03:10','2026-01-31 23:06:07',NULL,'2026-01-31 23:06:07');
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
  `status` enum('waiting','notified','confirmed','cancelled','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'waiting',
  `notified_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL COMMENT 'Expiration de la notification',
  `notes` text COLLATE utf8mb4_unicode_ci,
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
-- /*!50013 DEFINER=`yabnhl29nfl1d5xs`@`%` SQL SECURITY DEFINER */ (commenté pour RDS/JawDB compatibility)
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
-- /*!50013 DEFINER=`yabnhl29nfl1d5xs`@`%` SQL SECURITY DEFINER */ (commenté pour RDS/JawDB compatibility)
/*!50001 VIEW `todays_reservations` AS select `r`.`id_reservation` AS `id_reservation`,`r`.`id_client` AS `id_client`,`r`.`id_salon` AS `id_salon`,`r`.`reservation_date` AS `reservation_date`,`r`.`start_time` AS `start_time`,`r`.`end_time` AS `end_time`,`r`.`total_price` AS `total_price`,`r`.`status` AS `status`,`c`.`id_user` AS `client_user_id`,`u`.`name` AS `client_name`,`u`.`phone_number` AS `client_phone`,`s`.`name` AS `salon_name`,`ub`.`name` AS `barber_name`,`sv`.`name` AS `service_name`,`rs`.`start_time` AS `service_start_time`,`rs`.`end_time` AS `service_end_time`,`rs`.`status` AS `service_status` from (((((((`reservations` `r` join `clients` `c` on((`r`.`id_client` = `c`.`id_clients`))) join `users` `u` on((`c`.`id_user` = `u`.`id_user`))) join `salons` `s` on((`r`.`id_salon` = `s`.`id_salon`))) join `reservation_service_items` `rs` on((`r`.`id_reservation` = `rs`.`id_reservation`))) join `services` `sv` on((`rs`.`id_service` = `sv`.`id_service`))) join `barbers` `b` on((`rs`.`id_barber` = `b`.`id_barber`))) join `users` `ub` on((`b`.`id_user` = `ub`.`id_user`))) where (cast(`r`.`reservation_date` as date) = curdate()) order by `r`.`start_time`,`rs`.`order_index` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
-- /*!40101 SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN */ (commenté pour RDS/JawDB compatibility)
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
-- Dump completed on 2026-02-01 12:43:27
