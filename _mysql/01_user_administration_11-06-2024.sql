-- MySQL dump 10.13  Distrib 8.0.36, for Linux (x86_64)
--
-- Host: localhost    Database: users_administration
-- ------------------------------------------------------
-- Server version	8.0.36-0ubuntu0.20.04.1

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
-- Table structure for table `user_counter`
--

DROP TABLE IF EXISTS `user_counter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_counter` (
  `id` int NOT NULL AUTO_INCREMENT,
  `liked_user_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_counter_user_id_unique` (`user_id`),
  KEY `user_counter_liked_user_id_index` (`liked_user_id`),
  CONSTRAINT `user_counter_liked_user_id_foreign` FOREIGN KEY (`liked_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_counter_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=146 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_counter`
--

LOCK TABLES `user_counter` WRITE;
/*!40000 ALTER TABLE `user_counter` DISABLE KEYS */;
INSERT INTO `user_counter` VALUES (114,7,4,'2020-12-22 18:06:19'),(118,1,7,'2020-12-29 22:43:51'),(138,1,8,'2020-12-29 23:24:03'),(139,1,1,'2020-12-30 22:25:18'),(145,5,9,'2020-12-31 18:17:11');
/*!40000 ALTER TABLE `user_counter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `firstName` varchar(40) NOT NULL,
  `lastName` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `email_confirmed_at` datetime DEFAULT NULL,
  `logged` varchar(50) DEFAULT NULL,
  `password` varchar(99) NOT NULL,
  `is_admin` tinyint unsigned NOT NULL DEFAULT '0',
  `reset_string` char(64) DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL,
  `confirm_string` char(64) DEFAULT NULL,
  `confirm_expires_at` datetime DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `created_at` varchar(30) DEFAULT NULL,
  `updated_at` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
-- Every demo account has the password demo1234
INSERT INTO `users` VALUES (1,'Admin','Admin','admin@example.com','2020-06-10 13:16:30',NULL,'$2y$10$VrMpLfv0ZmGuWpwL/Pnl/O.nmKVazQOcQ/nil8DId6mBXvABEUWAy',1,NULL,NULL,NULL,NULL,'images/users/administrator.jpg','2020-06-10 13:16:30','2020-12-29 09:07:42'),(4,'Jimmy','Rivera','jimmy@example.com','2020-06-10 13:16:30',NULL,'$2y$10$NcfOi6h/mdS98KQ8RgH4BejriWpifB/Vlq.7j3dN0FDsH9E7r5DtK',0,NULL,NULL,NULL,NULL,'images/users/jimmy.jpg','2020-06-10 13:16:30','2020-06-17 11:35:47'),(5,'Anna','Maria','anna@example.com','2020-06-10 13:16:30',NULL,'$2y$10$tfRq3npzWEtHqNPdFmAMyOAqdv2CeYWZ1bj.X5KrTMGQQXgsvozyO',0,NULL,NULL,NULL,NULL,'images/users/anna.jpg','2020-06-10 13:16:30','2020-06-10 13:16:30'),(7,'Jenna','Smith','jenna@example.com','2020-06-10 13:16:30',NULL,'$2y$10$br1vSGSvTN3IRD3dJJrRzOviZxVlaaj1S3nyQvbu64jt9MYtGGJrG',0,NULL,NULL,NULL,NULL,'images/users/jenna.jpg','2020-07-18 18:16:49','2020-07-18 18:16:49'),(8,'George','Brimas','george@example.com','2020-06-10 13:16:30',NULL,'$2y$10$hiLmlTJ2cPvMjfpn1rDYvuGlj.ERxmjOkqn/Un9EYe1ERQlR9lxoq',0,NULL,NULL,NULL,NULL,'images/users/george.jpg','2020-12-30 01:17:52','2020-12-30 01:57:47'),(9,'Hector','Bronson','hector@example.com','2020-06-10 13:16:30',NULL,'$2y$10$hwwHMScbZnprP7RWce/SPOFwvAM/KO7m/3UBMhRfUhk4LgYG/TTXu',0,NULL,NULL,NULL,NULL,'images/users/hector.jpg','2020-12-31 19:54:18','2020-12-31 08:11:07');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `attempt_key` char(64) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `login_attempts_key_created_index` (`attempt_key`,`created_at`),
  KEY `login_attempts_created_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-06-11 10:08:57
