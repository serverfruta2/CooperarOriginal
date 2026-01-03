CREATE DATABASE  IF NOT EXISTS `Cooperadora` /*!40100 DEFAULT CHARACTER SET latin1 */;
USE `Cooperadora`;
-- MySQL dump 10.13  Distrib 8.0.36, for Linux (x86_64)
--
-- Host: 149.56.47.41    Database: Cooperadora
-- ------------------------------------------------------
-- Server version	5.7.44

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
-- Table structure for table `activities`
--

DROP TABLE IF EXISTS `activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activities` (
  `id_activity` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `id_institution` int(11) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_activity`),
  KEY `id_institution` (`id_institution`),
  CONSTRAINT `activities_ibfk_1` FOREIGN KEY (`id_institution`) REFERENCES `institutions` (`id_institution`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities`
--

LOCK TABLES `activities` WRITE;
/*!40000 ALTER TABLE `activities` DISABLE KEYS */;
INSERT INTO `activities` VALUES (1,'Panaderia','Pasteleria',1,'2025-06-30 02:30:10',1),(2,'Carpinteria','',1,'2025-06-30 02:33:44',1),(3,'Manicura','Uñas acrilicas y semipermanentes..',1,'2025-06-30 02:35:38',1),(4,'Clase de Reposteria 1 (Dulces Clasicos)','Se trata de una experiencia unica en el concepto de trabajar con dulces artesanales de la republica argentina, con sabores unicos , membrillo, zapallo, dulce de leche y ricota',2,'2025-06-30 22:00:05',1),(5,'Huerta','Se abordan temas como la reproducción de plantas, elaboración de abonos naturales, y el manejo de plagas y enfermedades de forma sostenible',1,'2025-07-07 01:45:14',1),(6,'Programacion','consiste en un conjunto de instrucciones para facilitar acciones específicas.',1,'2025-07-07 03:23:38',1),(7,'Taller Soldadura','Taller de Soldadura 1 , creación de herrajes simples',2,'2025-07-07 22:05:59',1),(8,'Taller Artistico de Soldadura Artistica','Modelado de metales y soldadura para la realización de artesanias',2,'2025-07-07 22:07:29',0),(9,'sastrero','Aprenderas a hacer ropa de sastre',1,'2025-07-15 23:21:01',0),(10,'prueba','prueba en clase',1,'2025-10-03 00:27:18',1),(11,'Sastre','',5,'2025-10-21 02:18:45',1),(12,'velomancia','',5,'2025-10-21 03:11:12',0),(13,'techista','techos',1,'2025-10-21 04:23:24',0),(14,'actividad','',5,'2025-10-21 04:53:30',0),(15,'asdasd','adasd',8,'2025-10-21 05:21:22',1),(16,'asdasd','adasd',5,'2025-10-21 05:22:33',0),(17,'adasd','adsasd',6,'2025-10-21 05:23:29',0),(18,'plomeria','plomeria',8,'2025-10-21 05:26:51',1);
/*!40000 ALTER TABLE `activities` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_activity_insert` AFTER INSERT ON `activities` FOR EACH ROW BEGIN
    INSERT INTO activities_audit (id_activity, name, description, id_institution, status, operation)
    VALUES (NEW.id_activity, NEW.name, NEW.description, NEW.id_institution, NEW.status, 'INSERT');
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_activity_update` AFTER UPDATE ON `activities` FOR EACH ROW BEGIN
    INSERT INTO activities_audit (id_activity, name, description, id_institution, status, operation)
    VALUES (NEW.id_activity, NEW.name, NEW.description, NEW.id_institution, NEW.status, 'UPDATE');
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `activities_audit`
--

DROP TABLE IF EXISTS `activities_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activities_audit` (
  `id_activity` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `id_institution` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  `operation` enum('INSERT','UPDATE') NOT NULL,
  `operation_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities_audit`
--

LOCK TABLES `activities_audit` WRITE;
/*!40000 ALTER TABLE `activities_audit` DISABLE KEYS */;
INSERT INTO `activities_audit` VALUES (1,'Panaderia','Pasteleria',1,1,'INSERT','2025-06-30 02:30:10'),(2,'Carpinteria','Identificacion de madera y tipos de muebles.',1,1,'INSERT','2025-06-30 02:33:44'),(3,'Manicura','Uñas acrilicas y semipermanentes.',1,1,'INSERT','2025-06-30 02:35:38'),(4,'Clase de Reposteria 1 (Dulces Clasicos)','Se trata de una experiencia unica en el concepto de trabajar con dulces artesanales de la republica argentina, con sabores unicos , membrillo, zapallo, dulce de leche y ricota',2,1,'INSERT','2025-06-30 22:00:05'),(2,'Carpinteria','Identificacion de madera y diferentes tipos de muebles.',1,1,'UPDATE','2025-07-07 00:37:46'),(3,'Manicura','Uñas acrilicas y semipermanentes..',1,1,'UPDATE','2025-07-07 01:02:08'),(3,'Manicura','Uñas acrilicas y semipermanentes..',1,0,'UPDATE','2025-07-07 01:20:55'),(5,'Huerta','Se abordan temas como la reproducción de plantas, elaboración de abonos naturales, y el manejo de plagas y enfermedades de forma sostenible',1,1,'INSERT','2025-07-07 01:45:14'),(5,'Huerta','Se abordan temas como la reproducción de plantas, elaboración de abonos naturales, y el manejo de plagas y enfermedades de forma sostenible',1,0,'UPDATE','2025-07-07 03:06:10'),(5,'Huerta','Se abordan temas como la reproducción de plantas, elaboración de abonos naturales, y el manejo de plagas y enfermedades de forma sostenible',1,1,'UPDATE','2025-07-07 03:09:49'),(6,'Programacion','consiste en un conjunto de instrucciones para facilitar acciones específicas.',1,0,'INSERT','2025-07-07 03:23:38'),(6,'Programacion','consiste en un conjunto de instrucciones para facilitar acciones específicas.',1,1,'UPDATE','2025-07-07 03:25:07'),(3,'Manicura','Uñas acrilicas y semipermanentes..',1,1,'UPDATE','2025-07-07 03:34:43'),(6,'Programacion','consiste en un conjunto de instrucciones para facilitar acciones específicas.',1,0,'UPDATE','2025-07-07 03:35:13'),(7,'Taller Soldadura','Taller de Soldadura 1 , creación de herrajes simples',2,0,'INSERT','2025-07-07 22:05:59'),(8,'Taller Artistico de Soldadura Artistica','Modelado de metales y soldadura para la realización de artesanias',2,0,'INSERT','2025-07-07 22:07:29'),(7,'Taller Soldadura','Taller de Soldadura 1 , creación de herrajes simples',2,1,'UPDATE','2025-07-07 22:08:31'),(9,'sastrero','Aprenderas a hacer ropa de sastre',1,0,'INSERT','2025-07-15 23:21:01'),(9,'sastrero','Aprenderas a hacer ropa de sastre',1,1,'UPDATE','2025-07-15 23:21:46'),(6,'Programacion','consiste en un conjunto de instrucciones para facilitar acciones específicas.',1,1,'UPDATE','2025-07-17 02:16:21'),(6,'Programacion','consiste en un conjunto de instrucciones para facilitar acciones específicas.',1,0,'UPDATE','2025-07-17 02:17:10'),(5,'Huerta','Se abordan temas como la reproducción de plantas, elaboración de abonos naturales, y el manejo de plagas y enfermedades de forma sostenible',1,0,'UPDATE','2025-07-17 15:16:23'),(5,'Huerta','Se abordan temas como la reproducción de plantas, elaboración de abonos naturales, y el manejo de plagas y enfermedades de forma sostenible',1,1,'UPDATE','2025-07-17 15:16:36'),(5,'Huerta','Se abordan temas como la reproducción de plantas, elaboración de abonos naturales, y el manejo de plagas y enfermedades de forma sostenible',1,1,'UPDATE','2025-07-17 15:18:08'),(2,'Carpinteria','Identificacion de madera y diferentes tipos de muebles.',1,0,'UPDATE','2025-07-17 19:27:41'),(2,'Carpinteria','Identificacion de madera y diferentes tipos de muebles.',1,1,'UPDATE','2025-07-17 19:27:49'),(6,'Programacion','consiste en un conjunto de instrucciones para facilitar acciones específicas.',1,1,'UPDATE','2025-07-17 19:29:13'),(2,'Carpinteria','Identificacion de madera y diferentes tipos de muebles.',1,0,'UPDATE','2025-10-02 23:57:32'),(2,'Carpinteria','Identificacion de madera y diferentes tipos de muebles.',1,1,'UPDATE','2025-10-02 23:58:32'),(2,'Carpinteria 2','Identificacion de madera y diferentes tipos de muebles. aaa',1,1,'UPDATE','2025-10-02 23:58:47'),(2,'a','',1,1,'UPDATE','2025-10-03 00:00:24'),(2,'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','',1,1,'UPDATE','2025-10-03 00:00:38'),(2,'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','',1,1,'UPDATE','2025-10-03 00:01:05'),(2,'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','',1,0,'UPDATE','2025-10-03 00:01:41'),(2,'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','',1,1,'UPDATE','2025-10-03 00:01:55'),(2,'2321321123','',1,1,'UPDATE','2025-10-03 00:02:07'),(2,'Carpinteria','',1,1,'UPDATE','2025-10-03 00:02:36'),(2,'Carpinteria','',1,0,'UPDATE','2025-10-03 00:13:12'),(2,'Carpinteria','',1,1,'UPDATE','2025-10-03 00:13:16'),(2,'Carpinteria','',1,0,'UPDATE','2025-10-03 00:14:19'),(2,'Carpinteria','',1,1,'UPDATE','2025-10-03 00:14:58'),(10,'prueba','prueba en clase',1,0,'INSERT','2025-10-03 00:27:18'),(10,'prueba','prueba en clase',1,1,'UPDATE','2025-10-03 00:27:35'),(9,'sastrero','Aprenderas a hacer ropa de sastre',1,0,'UPDATE','2025-10-09 02:46:28'),(11,'Sastre','',5,0,'INSERT','2025-10-21 02:18:45'),(11,'Sastre','',5,1,'UPDATE','2025-10-21 02:19:05'),(12,'velomancia','',5,0,'INSERT','2025-10-21 03:11:12'),(13,'techista','techos',1,0,'INSERT','2025-10-21 04:23:24'),(14,'actividad','',5,0,'INSERT','2025-10-21 04:53:30'),(15,'asdasd','adasd',8,0,'INSERT','2025-10-21 05:21:22'),(16,'asdasd','adasd',5,0,'INSERT','2025-10-21 05:22:33'),(17,'adasd','adsasd',6,0,'INSERT','2025-10-21 05:23:29'),(18,'plomeria','plomeria',8,0,'INSERT','2025-10-21 05:26:51'),(15,'asdasd','adasd',8,1,'UPDATE','2025-10-21 05:31:14'),(18,'plomeria','plomeria',8,1,'UPDATE','2025-10-21 05:31:17');
/*!40000 ALTER TABLE `activities_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `annex`
--

DROP TABLE IF EXISTS `annex`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `annex` (
  `id_annex` int(11) NOT NULL AUTO_INCREMENT,
  `id_institution` int(11) NOT NULL,
  `street` varchar(100) DEFAULT NULL,
  `number` varchar(10) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `is_main` tinyint(1) DEFAULT '0',
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_annex`),
  KEY `id_institution` (`id_institution`),
  CONSTRAINT `annex_ibfk_1` FOREIGN KEY (`id_institution`) REFERENCES `institutions` (`id_institution`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `annex`
--

LOCK TABLES `annex` WRITE;
/*!40000 ALTER TABLE `annex` DISABLE KEYS */;
INSERT INTO `annex` VALUES (1,2,'San Juan','123',1,0,'Sede Regional Instituto ORG'),(2,2,'Salta 365','364',0,0,'Anexo Chico'),(3,2,'San Jose','124',1,0,'Sede Central'),(4,1,'Av Peron','567',0,0,'Isft 179'),(5,1,'Balbastro','5865',1,0,'Centro de Capacitacion 25'),(6,1,'balbastro','451',1,0,'Escuela 56'),(7,5,'Viendo','123',1,1,'Sede principal'),(8,8,'De Peruca','12223',1,1,'san Rojelio'),(9,8,'caleees','1234',1,0,'San Pedro 2');
/*!40000 ALTER TABLE `annex` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER trg_annex_insert
AFTER INSERT ON annex
FOR EACH ROW
BEGIN
    INSERT INTO annex_audit (
        id_annex,
        id_institution,
        street,
        number,
        status,
        name,
        action_type,
        changed_at
    ) VALUES (
        NEW.id_annex,
        NEW.id_institution,
        NEW.street,
        NEW.number,
        NEW.status,
        NEW.name,
        'INSERT',
        NOW()
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER trg_annex_update
AFTER UPDATE ON annex
FOR EACH ROW
BEGIN
    INSERT INTO annex_audit (
        id_annex,
        id_institution,
        street,
        number,
        status,
        name,
        action_type,
        changed_at
    ) VALUES (
        NEW.id_annex,
        NEW.id_institution,
        NEW.street,
        NEW.number,
        NEW.status,
        NEW.name,
        'UPDATE',
        NOW()
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `annex_audit`
--

DROP TABLE IF EXISTS `annex_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `annex_audit` (
  `id_annex` int(11) DEFAULT NULL,
  `id_institution` int(11) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `number` varchar(10) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `action_type` varchar(10) DEFAULT NULL,
  `changed_at` datetime DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `annex_audit`
--

LOCK TABLES `annex_audit` WRITE;
/*!40000 ALTER TABLE `annex_audit` DISABLE KEYS */;
INSERT INTO `annex_audit` VALUES (1,2,'San Juan','123',0,'INSERT','2025-06-30 22:05:50','Sede Regional Instituto ORG'),(1,2,'San Juan','123',1,'UPDATE','2025-06-30 22:06:02','Sede Regional Instituto ORG'),(1,2,'San Juan','123',0,'UPDATE','2025-06-30 22:06:07','Sede Regional Instituto ORG'),(1,2,'San Juan','123',1,'UPDATE','2025-06-30 22:06:08','Sede Regional Instituto ORG'),(2,2,'Salta 365','364',0,'INSERT','2025-06-30 22:06:35','Anexo Chico'),(2,2,'Salta 365','364',1,'UPDATE','2025-06-30 22:06:58','Anexo Chico'),(3,2,'San Jose','124',0,'INSERT','2025-07-07 22:20:46','Sede Central'),(3,2,'San Jose','124',1,'UPDATE','2025-07-07 22:20:56','Sede Central'),(2,2,'Salta 365','364',0,'UPDATE','2025-07-07 22:24:22','Anexo Chico'),(2,2,'Salta 365','364',1,'UPDATE','2025-07-07 22:24:26','Anexo Chico'),(2,2,'Salta 365','364',1,'UPDATE','2025-07-07 22:26:29','Anexo Chico'),(2,2,'Salta 365','364',0,'UPDATE','2025-07-07 22:26:31','Anexo Chico'),(4,1,'Real','123',0,'INSERT','2025-07-08 00:10:02','Isft 178'),(4,1,'Real','123',1,'UPDATE','2025-07-08 00:10:08','Isft 178'),(4,1,'Real','123',0,'UPDATE','2025-07-08 00:10:14','Isft 178'),(4,1,'Real','123',1,'UPDATE','2025-07-08 17:31:14','Isft 178'),(4,1,'Real','123',1,'UPDATE','2025-07-08 17:50:22','Isft 179'),(4,1,'Av Peron','567',1,'UPDATE','2025-07-08 17:51:00','Isft 179'),(5,1,'Balbastro','5865',1,'INSERT','2025-07-08 17:55:41','Centro de Capacitacion 25'),(4,1,'Av Peron','567',1,'UPDATE','2025-07-08 19:20:41','Isft 179'),(4,1,'Av Peron','567',0,'UPDATE','2025-07-08 19:29:50','Isft 179'),(4,1,'Av Peron','567',1,'UPDATE','2025-07-08 19:29:55','Isft 179'),(4,1,'Av Peron','567',0,'UPDATE','2025-07-09 18:29:04','Isft 179'),(6,1,'balbastro','451',1,'INSERT','2025-07-16 02:30:40','Escuela 56'),(4,1,'Av Peron','567',1,'UPDATE','2025-08-19 00:00:18','Isft 179'),(4,1,'Av Peron','567',1,'UPDATE','2025-09-01 21:57:44','Isft 179'),(4,1,'Av Peron','567',0,'UPDATE','2025-09-01 21:57:55','Isft 179'),(6,1,'balbastro','451',0,'UPDATE','2025-09-01 21:58:03','Escuela 56'),(6,1,'balbastro','451',0,'UPDATE','2025-09-01 21:58:08','Escuela 56'),(5,1,'Balbastro','5865',0,'UPDATE','2025-09-01 21:58:15','Centro de Capacitacion 25'),(4,1,'Av Peron','567',0,'UPDATE','2025-09-01 21:59:35','Isft 179'),(4,1,'Av Peron','567',0,'UPDATE','2025-09-01 22:00:15','Isft 179'),(6,1,'balbastro','451',1,'UPDATE','2025-09-01 22:24:19','Escuela 56'),(5,1,'Balbastro','5865',1,'UPDATE','2025-09-01 22:24:21','Centro de Capacitacion 25'),(7,5,'Viendo','123',1,'INSERT','2025-10-21 02:58:41','Sede principal'),(8,8,'De Peruca','12223',1,'INSERT','2025-10-21 05:32:43','san Rojelio'),(9,8,'caleees','1234',1,'INSERT','2025-10-22 04:59:57','San Pedro 2');
/*!40000 ALTER TABLE `annex_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_type`
--

DROP TABLE IF EXISTS `contact_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_type` (
  `id` int(10) unsigned NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '0.-deleted, 1.-active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_type`
--

LOCK TABLES `contact_type` WRITE;
/*!40000 ALTER TABLE `contact_type` DISABLE KEYS */;
INSERT INTO `contact_type` VALUES (1,'Telefono',1),(2,'Movil',1),(3,'Email',1);
/*!40000 ALTER TABLE `contact_type` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_contact_type_insert` AFTER INSERT ON `contact_type` FOR EACH ROW BEGIN
    INSERT INTO contact_type_audit (
        id, type, status, action_type
    )
    VALUES (
        NEW.id, NEW.type, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_contact_type_update` AFTER UPDATE ON `contact_type` FOR EACH ROW BEGIN
    INSERT INTO contact_type_audit (
        id, type, status, action_type
    )
    VALUES (
        NEW.id, NEW.type, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `contact_type_audit`
--

DROP TABLE IF EXISTS `contact_type_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_type_audit` (
  `audit_id` int(11) NOT NULL AUTO_INCREMENT,
  `action_type` varchar(10) DEFAULT NULL,
  `id` int(10) unsigned DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  `action_timestamp` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`audit_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_type_audit`
--

LOCK TABLES `contact_type_audit` WRITE;
/*!40000 ALTER TABLE `contact_type_audit` DISABLE KEYS */;
INSERT INTO `contact_type_audit` VALUES (1,'INSERT',1,'Telefono',1,'2025-06-30 02:17:12'),(2,'INSERT',2,'Movil',1,'2025-06-30 02:17:13'),(3,'INSERT',3,'Email',1,'2025-06-30 02:17:13');
/*!40000 ALTER TABLE `contact_type_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dues`
--

DROP TABLE IF EXISTS `dues`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dues` (
  `id_dues` int(11) NOT NULL AUTO_INCREMENT,
  `id_subscription` int(11) DEFAULT NULL,
  `id_institutions` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id_dues`),
  KEY `fk_dues_institutions` (`id_institutions`),
  KEY `fk_dues_scheduled_activities` (`id_subscription`),
  CONSTRAINT `fk_dues_institutions` FOREIGN KEY (`id_institutions`) REFERENCES `institutions` (`id_institution`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dues`
--

LOCK TABLES `dues` WRITE;
/*!40000 ALTER TABLE `dues` DISABLE KEYS */;
INSERT INTO `dues` VALUES (1,9,1,4000.00,'2025-10-14','2025-11-14',1),(2,29,1,4000.00,'2025-07-10','2025-08-10',1),(3,31,1,4000.00,'2025-07-10','2025-08-10',1),(4,31,1,4000.00,'2025-08-10','2025-09-10',1),(5,31,1,4000.00,'2025-09-10','2025-10-10',1),(6,31,1,4000.00,'2025-10-10','2025-11-10',1),(7,31,1,4000.00,'2025-11-10','2025-12-10',1),(8,32,1,4000.00,'2025-07-10','2025-08-10',1),(9,32,1,4000.00,'2025-08-10','2025-09-10',1),(10,32,1,4000.00,'2025-09-10','2025-10-10',1),(11,32,1,4000.00,'2025-10-10','2025-11-10',1),(12,32,1,4000.00,'2025-11-10','2025-12-10',1),(13,33,1,4000.00,'2025-09-10','2025-10-10',1),(14,33,1,4000.00,'2025-10-10','2025-11-10',1),(15,34,1,4000.00,'2025-09-10','2025-10-10',1),(16,34,1,4000.00,'2025-10-10','2025-11-10',1),(17,34,1,4000.00,'2025-11-10','2025-12-10',1),(18,34,1,4000.00,'2025-12-10','2026-01-10',1),(19,35,1,4000.00,'2025-09-10','2025-10-10',1),(20,35,1,4000.00,'2025-10-10','2025-11-10',1),(21,35,1,4000.00,'2025-11-10','2025-12-10',1),(22,35,1,4000.00,'2025-12-10','2026-01-10',1),(23,36,1,4000.00,'2025-09-10','2025-10-10',1),(24,36,1,4000.00,'2025-10-10','2025-11-10',1),(25,37,1,4000.00,'2025-11-10','2025-12-10',1),(26,37,1,4000.00,'2025-12-10','2026-01-10',1),(27,37,1,4000.00,'2026-01-10','2026-02-10',1),(28,38,1,4000.00,'2025-07-10','2025-08-10',1),(29,38,1,4000.00,'2025-08-10','2025-09-10',1),(30,38,1,4000.00,'2025-09-10','2025-10-10',1),(31,38,1,4000.00,'2025-10-10','2025-11-10',1),(32,38,1,4000.00,'2025-11-10','2025-12-10',1),(33,39,1,7000.00,'2025-09-10','2025-10-10',0),(34,39,1,7000.00,'2025-10-10','2025-11-10',0),(35,40,1,7000.00,'2025-07-10','2025-08-10',0),(36,40,1,7000.00,'2025-08-10','2025-09-10',0),(37,41,1,7000.00,'2025-08-10','2025-09-10',0),(38,41,1,7000.00,'2025-09-10','2025-10-10',0),(39,42,1,7000.00,'2025-08-10','2025-09-10',0),(40,42,1,7000.00,'2025-09-10','2025-10-10',0),(41,43,1,7000.00,'2025-08-10','2025-09-10',0),(42,43,1,7000.00,'2025-09-10','2025-10-10',0),(43,44,5,233333.00,'2025-11-10','2025-12-10',1),(44,44,5,233333.00,'2025-12-10','2026-01-10',0),(45,45,1,7000.00,'2025-07-10','2025-08-10',0),(46,45,1,7000.00,'2025-08-10','2025-09-10',0),(47,45,1,7000.00,'2025-09-10','2025-10-10',0),(48,45,1,7000.00,'2025-10-10','2025-11-10',0),(49,45,1,7000.00,'2025-11-10','2025-12-10',0),(50,46,1,7000.00,'2025-07-10','2025-08-10',0),(51,46,1,7000.00,'2025-08-10','2025-09-10',0),(52,46,1,7000.00,'2025-09-10','2025-10-10',0),(53,46,1,7000.00,'2025-10-10','2025-11-10',0),(54,46,1,7000.00,'2025-11-10','2025-12-10',0),(55,47,8,5500.00,'2025-11-10','2025-12-10',1),(56,47,8,4500.00,'2025-12-10','2026-01-10',0),(57,48,8,1000.00,'2025-11-10','2025-12-10',1),(58,48,8,4500.00,'2025-12-10','2026-01-10',0);
/*!40000 ALTER TABLE `dues` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `installments`
--

DROP TABLE IF EXISTS `installments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `installments` (
  `id_installment` int(11) NOT NULL AUTO_INCREMENT,
  `id_subscriptions` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `expiry_date` date NOT NULL,
  `id_payment_method` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_installment`),
  KEY `id_subscriptions` (`id_subscriptions`),
  KEY `id_payment_method` (`id_payment_method`),
  CONSTRAINT `installments_ibfk_1` FOREIGN KEY (`id_subscriptions`) REFERENCES `subscriptions` (`id_subscriptions`),
  CONSTRAINT `installments_ibfk_2` FOREIGN KEY (`id_payment_method`) REFERENCES `payment_methods` (`id_payment_method`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `installments`
--

LOCK TABLES `installments` WRITE;
/*!40000 ALTER TABLE `installments` DISABLE KEYS */;
INSERT INTO `installments` VALUES (1,2,1500.00,NULL,'2025-07-15',NULL,0);
/*!40000 ALTER TABLE `installments` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_installment_insert` AFTER INSERT ON `installments` FOR EACH ROW BEGIN
    INSERT INTO installments_audit (
        id_installment, id_subscriptions, amount, payment_date, expiry_date,
        id_payment_method, status, operation
    ) VALUES (
        NEW.id_installment, NEW.id_subscriptions, NEW.amount, NEW.payment_date,
        NEW.expiry_date, NEW.id_payment_method, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_installment_update` AFTER UPDATE ON `installments` FOR EACH ROW BEGIN
    INSERT INTO installments_audit (
        id_installment, id_subscriptions, amount, payment_date, expiry_date, id_payment_method, status, operation
    ) VALUES (
        NEW.id_installment, NEW.id_subscriptions, NEW.amount, NEW.payment_date, NEW.expiry_date, NEW.id_payment_method, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `installments_audit`
--

DROP TABLE IF EXISTS `installments_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `installments_audit` (
  `id_audit` int(11) NOT NULL AUTO_INCREMENT,
  `id_installment` int(11) NOT NULL,
  `id_subscriptions` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `expiry_date` date NOT NULL,
  `id_payment_method` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `operation` varchar(10) NOT NULL,
  `timestamp` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_audit`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `installments_audit`
--

LOCK TABLES `installments_audit` WRITE;
/*!40000 ALTER TABLE `installments_audit` DISABLE KEYS */;
INSERT INTO `installments_audit` VALUES (1,1,2,1500.00,NULL,'2025-07-15',NULL,0,'INSERT','2025-10-06 18:59:04');
/*!40000 ALTER TABLE `installments_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `institution_people`
--

DROP TABLE IF EXISTS `institution_people`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `institution_people` (
  `id_institution_person` int(11) NOT NULL AUTO_INCREMENT,
  `id_person` int(11) NOT NULL,
  `id_institution` int(11) NOT NULL,
  `join_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- inactive; 1.- active',
  PRIMARY KEY (`id_institution_person`),
  UNIQUE KEY `unique_person_institution` (`id_person`,`id_institution`),
  KEY `id_person` (`id_person`),
  KEY `id_institution` (`id_institution`),
  CONSTRAINT `fk_institution_people_institution` FOREIGN KEY (`id_institution`) REFERENCES `institutions` (`id_institution`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_institution_people_person` FOREIGN KEY (`id_person`) REFERENCES `people` (`id_person`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institution_people`
--

LOCK TABLES `institution_people` WRITE;
/*!40000 ALTER TABLE `institution_people` DISABLE KEYS */;
INSERT INTO `institution_people` VALUES (1,40,8,'2025-10-22',1);
/*!40000 ALTER TABLE `institution_people` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER `before_insert_institution_people`
BEFORE INSERT ON `institution_people`
FOR EACH ROW
BEGIN
  IF NEW.join_date IS NULL THEN
    SET NEW.join_date = CURDATE();
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `institutions`
--

DROP TABLE IF EXISTS `institutions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `institutions` (
  `id_institution` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `entity_code` varchar(20) NOT NULL,
  `street` varchar(100) DEFAULT NULL,
  `number` varchar(10) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `floor` varchar(10) DEFAULT NULL,
  `apartment` varchar(10) DEFAULT NULL,
  `creation_date` date NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_institution`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institutions`
--

LOCK TABLES `institutions` WRITE;
/*!40000 ALTER TABLE `institutions` DISABLE KEYS */;
INSERT INTO `institutions` VALUES (1,'San Jose','001','Los Arrieros','234','1722','','','2025-06-29',1),(2,'ISFT org Test ;\"\"','111111111','Salta','1123','1722','1','1','2025-06-30',1),(3,'San Marin','60300200','De Cuba','1234','1232','','','2025-07-04',1),(4,'San Marin','60300200','De Cuba','1234','1232','','','2025-07-04',1),(5,'Centro de Veterano','5687','Bariloche','3138','1716','','','2025-07-09',1),(6,'Los torinos','15876120','Bebedero','1565','1816','','','2025-07-09',1),(7,'Centro de Jubiladoss','2527','balbastro','123','1716','1','','2025-07-09',1),(8,'Club belgrano','4589','Vuelta','1358','1715','','','2025-07-09',1),(9,'sol naciente','2222222','solanet','2358','1716','','','2025-08-31',1),(10,'prueba 2','22222','terrero','2698','1716','','','2025-08-31',1),(11,'prueba 2','22222','terrero','2698','1716','','','2025-08-31',1),(12,'Cebas Nro 29','12345678910','Julian Castro','123','1722','','','2025-10-13',0),(13,'Cebas Nro 29','1234567891011','Julian Castro','123','1722','','','2025-10-13',1),(14,'Prueba de Creacion','123456','viendo','1569','1715','','','2025-10-20',1),(15,'Creacion Forzosa','1234569','devuelta','1234','1865','','','2025-10-20',1);
/*!40000 ALTER TABLE `institutions` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_institution_insert` AFTER INSERT ON `institutions` FOR EACH ROW BEGIN
    INSERT INTO institutions_audit (
        id_institution, name, entity_code, street, number, postal_code,
        floor, apartment, creation_date, status, operation_type
    ) VALUES (
        NEW.id_institution, NEW.name, NEW.entity_code, NEW.street, NEW.number,
        NEW.postal_code, NEW.floor, NEW.apartment, NEW.creation_date, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_institution_update` AFTER UPDATE ON `institutions` FOR EACH ROW BEGIN
    INSERT INTO institutions_audit (
        id_institution, name, entity_code, street, number, postal_code,
        floor, apartment, creation_date, status, operation_type
    ) VALUES (
        NEW.id_institution, NEW.name, NEW.entity_code, NEW.street, NEW.number,
        NEW.postal_code, NEW.floor, NEW.apartment, NEW.creation_date, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `institutions_audit`
--

DROP TABLE IF EXISTS `institutions_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `institutions_audit` (
  `audit_id` int(11) NOT NULL AUTO_INCREMENT,
  `operation_type` varchar(10) DEFAULT NULL,
  `changed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `id_institution` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `entity_code` varchar(20) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `number` varchar(10) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `floor` varchar(10) DEFAULT NULL,
  `apartment` varchar(10) DEFAULT NULL,
  `creation_date` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`audit_id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institutions_audit`
--

LOCK TABLES `institutions_audit` WRITE;
/*!40000 ALTER TABLE `institutions_audit` DISABLE KEYS */;
INSERT INTO `institutions_audit` VALUES (1,'INSERT','2025-06-30 02:23:52',1,'San Jose','001','Los Arrieros','234','1722','','','2025-06-29',1),(2,'INSERT','2025-06-30 21:32:06',2,'ISFT org Test','123456-25412544','Salta 123','123','1722','','','2025-06-30',1),(3,'UPDATE','2025-06-30 21:41:15',2,'ISFT org Test','123456-25412544','Salta 123','123','1722','','','2025-06-30',1),(4,'UPDATE','2025-06-30 21:41:25',2,'ISFT org Test','123456-25412544','Salta 123','123','1722','1','1','2025-06-30',1),(5,'UPDATE','2025-06-30 21:41:34',2,'ISFT org Test','123456','Salta 123','123','1722','1','1','2025-06-30',1),(6,'UPDATE','2025-06-30 21:41:54',2,'ISFT org Test','1234567890','Salta 123','123','1722','1','1','2025-06-30',1),(7,'UPDATE','2025-06-30 21:42:19',2,'ISFT org Test','1234567890','Salta 123','123','1722','1','1','2025-06-30',1),(8,'UPDATE','2025-06-30 21:42:37',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',1),(9,'UPDATE','2025-06-30 21:42:49',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',1),(10,'UPDATE','2025-06-30 21:42:51',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',1),(11,'UPDATE','2025-06-30 21:42:55',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',0),(12,'UPDATE','2025-06-30 21:42:56',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',1),(13,'UPDATE','2025-06-30 21:43:06',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',1),(14,'UPDATE','2025-07-04 22:02:44',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',1),(15,'UPDATE','2025-07-04 22:02:48',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',0),(16,'UPDATE','2025-07-04 22:02:49',2,'ISFT org Test ;\"\"','1234567890','Salta 123','123','1722','1','1','2025-06-30',0),(17,'INSERT','2025-07-05 00:10:37',3,'San Marin','60300200','De Cuba','1234','1232','','','2025-07-04',1),(18,'INSERT','2025-07-05 00:13:26',4,'San Marin','60300200','De Cuba','1234','1232','','','2025-07-04',1),(19,'UPDATE','2025-07-05 03:52:26',2,'ISFT org Test ;\"\"','1234567890','Salta 123','1123','1722','1','1','2025-06-30',0),(20,'UPDATE','2025-07-05 03:56:36',2,'ISFT org Test ;\"\"','','1111111111Salta 123','1123','1722','1','1','2025-06-30',0),(21,'UPDATE','2025-07-05 04:03:13',2,'ISFT org Test ;\"\"','12345678','1111111111Salta 1231111111111111111111','1123','1722','1','1','2025-06-30',0),(22,'UPDATE','2025-07-05 04:03:52',2,'ISFT org Test ;\"\"','111111111','Salta','1123','1722','1','1','2025-06-30',0),(23,'UPDATE','2025-07-05 13:55:08',2,'ISFT org Test ;\"\"','111111111','Salta','1123','1722','1','1','2025-06-30',1),(24,'UPDATE','2025-07-05 13:55:12',2,'ISFT org Test ;\"\"','111111111','Salta','1123','1722','1','1','2025-06-30',0),(25,'UPDATE','2025-07-05 13:55:26',2,'ISFT org Test ;\"\"','111111111','Salta','1123','1722','1','1','2025-06-30',0),(26,'UPDATE','2025-07-05 13:55:29',2,'ISFT org Test ;\"\"','111111111','Salta','1123','1722','1','1','2025-06-30',1),(27,'INSERT','2025-07-09 04:35:03',5,'Centro de Veterano','5687','Bariloche','3138','1716','','','2025-07-09',1),(28,'INSERT','2025-07-09 18:53:57',6,'Los torinos','15876120','Bebedero','1565','1816','','','2025-07-09',1),(29,'INSERT','2025-07-09 19:08:33',7,'Centro de Jubilados','2527','balbastro','123','1716','1','','2025-07-09',1),(30,'INSERT','2025-07-10 00:44:10',8,'Club belgrano','4589','Vuelta','1358','1715','','','2025-07-09',1),(31,'INSERT','2025-08-31 20:26:19',9,'sol naciente','2222222','solanet','2358','1716','','','2025-08-31',1),(32,'INSERT','2025-08-31 22:13:23',10,'prueba 2','22222','terrero','2698','1716','','','2025-08-31',1),(33,'INSERT','2025-08-31 22:16:24',11,'prueba 2','22222','terrero','2698','1716','','','2025-08-31',1),(34,'UPDATE','2025-10-03 00:34:17',7,'Centro de Jubilados','2527','balbastro','123','1716','1','','2025-07-09',1),(35,'UPDATE','2025-10-03 00:34:18',7,'Centro de Jubilados','2527','balbastro','123','1716','1','','2025-07-09',1),(36,'UPDATE','2025-10-09 01:02:31',7,'Centro de Jubiladoss','2527','balbastro','123','1716','1','','2025-07-09',1),(37,'INSERT','2025-10-13 22:16:26',12,'Cebas Nro 29','12345678910','Julian Castro','123','1722','','','2025-10-13',1),(38,'UPDATE','2025-10-13 22:22:08',12,'Cebas Nro 29','12345678910','Julian Castro','123','1722','','','2025-10-13',0),(39,'INSERT','2025-10-13 22:22:45',13,'Cebas Nro 29','1234567891011','Julian Castro','123','1722','','','2025-10-13',1),(40,'INSERT','2025-10-20 16:26:33',14,'Prueba de Creacion','123456','viendo','1569','1715','','','2025-10-20',1),(41,'INSERT','2025-10-20 16:42:39',15,'Creacion Forzosa','1234569','devuelta','1234','1865','','','2025-10-20',1),(42,'INSERT','2025-10-22 00:00:40',16,'bebebe','5987565985','lala','52325','555555555','','','2025-10-21',1);
/*!40000 ALTER TABLE `institutions_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_methods`
--

DROP TABLE IF EXISTS `payment_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_methods` (
  `id_payment_method` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_payment_method`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_methods`
--

LOCK TABLES `payment_methods` WRITE;
/*!40000 ALTER TABLE `payment_methods` DISABLE KEYS */;
INSERT INTO `payment_methods` VALUES (4,'Efectivo',1),(5,'Transferencia Bancaria',1),(6,'QR (compatible con las mayoria de las Billeteras)',1),(7,'Epagos',1),(8,'CPE (Codigo de pago electrónico - Link / PagoMiscu',1);
/*!40000 ALTER TABLE `payment_methods` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER after_payment_methods_update
AFTER UPDATE ON payment_methods
FOR EACH ROW
BEGIN
    INSERT INTO payment_methods_audit (
        id_payment_method, name, status, operation
    )
    VALUES (
        NEW.id_payment_method, NEW.name, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `payment_methods_audit`
--

DROP TABLE IF EXISTS `payment_methods_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_methods_audit` (
  `id_audit` int(11) NOT NULL AUTO_INCREMENT,
  `id_payment_method` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `operation` enum('INSERT','UPDATE') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_audit`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_methods_audit`
--

LOCK TABLES `payment_methods_audit` WRITE;
/*!40000 ALTER TABLE `payment_methods_audit` DISABLE KEYS */;
INSERT INTO `payment_methods_audit` VALUES (1,5,'Transferencia Bancaria','UPDATE','2025-10-06 20:00:23',1),(2,7,'Epagos','UPDATE','2025-10-13 22:14:20',1);
/*!40000 ALTER TABLE `payment_methods_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `people`
--

DROP TABLE IF EXISTS `people`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `people` (
  `id_person` int(11) NOT NULL AUTO_INCREMENT,
  `dni` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `id_contact_type` int(10) unsigned DEFAULT NULL,
  `contact_value` varchar(255) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  `street` varchar(100) DEFAULT NULL,
  `number` int(5) DEFAULT NULL,
  PRIMARY KEY (`id_person`),
  UNIQUE KEY `dni` (`dni`),
  KEY `id_contact_type` (`id_contact_type`),
  CONSTRAINT `people_ibfk_1` FOREIGN KEY (`id_contact_type`) REFERENCES `contact_type` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `people`
--

LOCK TABLES `people` WRITE;
/*!40000 ALTER TABLE `people` DISABLE KEYS */;
INSERT INTO `people` VALUES (1,3355666,'Jose','Hernandez',2,'1198765432','1763',1,'De Peru',12343),(4,987654332,'Jose','Hernandez',2,'1198765433','1763',1,'De Peru',1294),(5,33234987,'Juana aaaa','Hernandez aaaa',2,'1121567892','176333',1,'De Peru',2234),(6,35544556,'gabriel','mollica',2,'1155555555','1722',1,'uanmuno',7885),(7,24123321,'Fabian','Lopez',2,'1122223333','1722',1,'San Juan',123),(8,35544578,'pablo','montoto',2,'1165484845','1722',1,'Walavi',324),(9,41687155,'Ramaaaaaaaaaa','avaalosssss',2,'1154970466','1716',1,'bariloche',3118),(10,44687035,'camilo','alvarez',3,'correo@gmail.com','',1,'',0),(11,35265256,'marta','moto',2,'1145859565','',1,'',0),(12,36353635,'maria','peres',2,'38363536','1522',1,'papari',2343),(13,45987365,'Rodolfo','Perez',2,'12345678','1716',1,'Bariloche',3118),(17,25977885,'bla','bla',2,'1154970466','4575',1,'balbastro',451),(20,36879526,'6987263','sar',3,'correo@gmail.com','1716',1,'asd',123),(22,65488552,'camilo','sar',2,'1189637425','1716',1,'balbastro',63),(23,33455543,'montoto','montanes',1,'778877887788','1177',1,'vaalios',7854),(24,1234556,'cinthia','amelia',3,'asdasdsad@gmail.com','1716',1,'kakak',3639),(25,41687198,'camilo','bla',2,'1189637425','1716',1,'',0),(27,35363536,'Pablo','Morales',1,'114558565','1514',1,'Sarmiento',33665),(28,9876543,'Jose','Se fue',2,'1154441444@gmail.com','1722',1,'fretes',5654),(29,8998545,'pablo','mollica',2,'1165484845','1422',1,'paisa',234234),(30,88955,'marito','pepino',2,'124433322','1222',1,'caleees',111254),(31,123123,'pepito','moto',2,'1195989695','1223d',1,'paisa',2123),(32,42875483,'angel','gomez',2,'1125007679','1716',1,'Juan XXIII',1153),(36,48659444,'cinthia','amelia',2,'1159786226','',1,'',NULL),(37,12345678,'Nombre Test','Apellido Test',3,'fabian.prof.lopez@gmail.com','1716',1,'Habana',1986),(38,59875565,'Vetuña','Rara',2,'1269854557','',1,'',NULL),(39,29656565,'rojelio','funes',2,'1122554455','2244',1,'rawson',2232),(40,35125656,'jose','armani',2,'1122445564','1123',1,'ramon',2332);
/*!40000 ALTER TABLE `people` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `people_audit`
--

DROP TABLE IF EXISTS `people_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `people_audit` (
  `audit_id` int(11) NOT NULL AUTO_INCREMENT,
  `operation` varchar(10) NOT NULL,
  `id_person` int(11) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `id_contact_type` int(11) NOT NULL,
  `contact_value` varchar(255) DEFAULT NULL,
  `postal_code` varchar(10) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `street` varchar(100) DEFAULT NULL,
  `number` varchar(10) DEFAULT NULL,
  `change_date` datetime NOT NULL,
  PRIMARY KEY (`audit_id`)
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `people_audit`
--

LOCK TABLES `people_audit` WRITE;
/*!40000 ALTER TABLE `people_audit` DISABLE KEYS */;
INSERT INTO `people_audit` VALUES (1,'INSERT',1,'98765432','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-07-01 03:19:52'),(2,'INSERT',4,'987654332','Jose','Hernandez',2,'1198765433','1763',1,'De Peru','1234','2025-07-01 03:21:45'),(3,'INSERT',5,'33234987','Juana','Hernandez',2,'1121567892','1763',1,'De Peru','1234','2025-07-01 03:26:47'),(4,'INSERT',6,'35544556','gabriel','mollica',2,'1155555555','1722',1,'uanmuno','7885','2025-07-03 06:01:53'),(5,'INSERT',7,'24123321','Fabian','Lopez',2,'1122223333','1722',1,'San Juan','123','2025-07-07 22:05:02'),(6,'INSERT',8,'35544553','pablo','montoto',2,'1165484845','1722',1,'Walavi','324','2025-07-17 00:32:19'),(7,'INSERT',9,'41687195','cinthia','sierra',2,'1154970466','1716',1,'bariloche','3118','2025-07-17 00:36:15'),(8,'INSERT',10,'44687035','camilo','alvarez',3,'correo@gmail.com','',1,'','','2025-07-17 00:41:23'),(9,'INSERT',11,'35265256','marta','moto',2,'1145859565','',1,'','','2025-07-17 00:46:52'),(10,'INSERT',12,'36353635','maria','peres',2,'38363536','1522',1,'papari','2343','2025-07-22 23:20:45'),(11,'INSERT',13,'45987365','rodolfo','perez',2,'1598735','1716',1,'bariloche','3118','2025-08-13 20:46:08'),(12,'INSERT',17,'25977885','bla','bla',2,'1154970466','4575',1,'balbastro','451','2025-08-14 01:18:06'),(13,'INSERT',20,'36879526','6987263','sar',3,'correo@gmail.com','1716',1,'asd','123','2025-08-18 22:00:20'),(14,'INSERT',22,'65488552','camilo','sar',2,'1189637425','1716',1,'balbastro','63','2025-08-18 22:34:06'),(15,'INSERT',23,'3345554332','montoto','montanes',1,'778877887788','1177',1,'vaalios','7854','2025-08-25 04:43:27'),(16,'INSERT',24,'1234556','cinthia','amelia',3,'asdasdsad@gmail.com','1716',1,'kakak','3639','2025-08-25 22:32:30'),(17,'INSERT',25,'41687198','camilo','bla',2,'1189637425','1716',1,'','123','2025-08-25 22:48:00'),(18,'INSERT',27,'35363536','Pablo','Morales',1,'114558565','1514',1,'Sarmiento','33665','2025-08-26 05:34:55'),(19,'INSERT',28,'098765432algo','Jose','Se fue',2,'1154441444@gmail.com','1722',1,'erronea','sin numero','2025-09-01 22:05:55'),(143,'UPDATE',1,'98765432dd','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-09-02 00:56:04'),(144,'UPDATE',1,'98765432','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-09-02 00:56:04'),(145,'UPDATE',1,'987654aaaa','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-09-02 00:56:15'),(146,'UPDATE',1,'98765432dd','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-09-02 00:56:15'),(147,'UPDATE',1,'987654a','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-09-02 23:04:53'),(148,'UPDATE',1,'987654aaaa','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-09-02 23:04:53'),(149,'UPDATE',1,'987654a','Jose','Hernandez',2,'1198765432','1763',0,'De Peru','1234','2025-09-02 23:04:58'),(150,'UPDATE',1,'987654a','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-09-02 23:04:58'),(151,'UPDATE',1,'987654a','Jose','Hernandez',2,'1198765432','1763',1,'De Peru','1234','2025-09-02 23:05:03'),(152,'UPDATE',1,'987654a','Jose','Hernandez',2,'1198765432','1763',0,'De Peru','1234','2025-09-02 23:05:03'),(153,'INSERT',29,'qweqwe','pablo','mollica',2,'1165484845','1422',1,'paisa','234234','2025-09-02 23:08:07');
/*!40000 ALTER TABLE `people_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quots_value`
--

DROP TABLE IF EXISTS `quots_value`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quots_value` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_institution` int(11) NOT NULL,
  `quots_value` decimal(10,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(4) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `id_institution` (`id_institution`),
  CONSTRAINT `quots_value_ibfk_1` FOREIGN KEY (`id_institution`) REFERENCES `institutions` (`id_institution`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quots_value`
--

LOCK TABLES `quots_value` WRITE;
/*!40000 ALTER TABLE `quots_value` DISABLE KEYS */;
INSERT INTO `quots_value` VALUES (1,1,4000.00,'2025-10-01','2026-01-01',1),(2,5,233333.00,'2025-10-28','2026-01-01',1),(3,1,2500.00,'2025-10-01','2025-10-31',1),(4,8,4500.00,'2025-10-22','2025-12-22',1),(5,1,7000.00,'2025-11-01','2026-03-21',1),(6,1,5000.00,'2025-11-02','2025-12-21',1);
/*!40000 ALTER TABLE `quots_value` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `receipt_details`
--

DROP TABLE IF EXISTS `receipt_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `receipt_details` (
  `id_receipt_detail` int(11) NOT NULL AUTO_INCREMENT,
  `id_receipt` int(11) NOT NULL,
  `id_dues` int(11) NOT NULL,
  `issue_date` date NOT NULL,
  `id_user` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_receipt_detail`),
  KEY `id_receipt` (`id_receipt`),
  KEY `id_installment` (`id_dues`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `receipt_details_ibfk_1` FOREIGN KEY (`id_receipt`) REFERENCES `receipts` (`id_receipt`),
  CONSTRAINT `receipt_details_ibfk_2` FOREIGN KEY (`id_dues`) REFERENCES `dues` (`id_dues`),
  CONSTRAINT `receipt_details_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipt_details`
--

LOCK TABLES `receipt_details` WRITE;
/*!40000 ALTER TABLE `receipt_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `receipt_details` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER after_receipt_details_insert
AFTER INSERT ON receipt_details
FOR EACH ROW
BEGIN
    INSERT INTO receipt_details_audit (
        id_receipt_detail, id_receipt, id_dues,
        issue_date, id_user, status, action_type, changed_at
    )
    VALUES (
        NEW.id_receipt_detail, NEW.id_receipt, NEW.id_dues,
        NEW.issue_date, NEW.id_user, NEW.status, 'INSERT', NOW()
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER after_receipt_details_update
AFTER UPDATE ON receipt_details
FOR EACH ROW
BEGIN
    INSERT INTO receipt_details_audit (
        id_receipt_detail, id_receipt, id_dues,
        issue_date, id_user, status, action_type, changed_at
    )
    VALUES (
        NEW.id_receipt_detail, NEW.id_receipt, NEW.id_dues,
        NEW.issue_date, NEW.id_user, NEW.status, 'UPDATE', NOW()
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `receipt_details_audit`
--

DROP TABLE IF EXISTS `receipt_details_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `receipt_details_audit` (
  `id_audit` int(11) NOT NULL AUTO_INCREMENT,
  `action_type` varchar(10) DEFAULT NULL,
  `id_receipt_detail` int(11) DEFAULT NULL,
  `id_receipt` int(11) DEFAULT NULL,
  `id_installment` int(11) DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `changed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_audit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipt_details_audit`
--

LOCK TABLES `receipt_details_audit` WRITE;
/*!40000 ALTER TABLE `receipt_details_audit` DISABLE KEYS */;
/*!40000 ALTER TABLE `receipt_details_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `receipt_dts`
--

DROP TABLE IF EXISTS `receipt_dts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `receipt_dts` (
  `id_receipt_dts` int(11) NOT NULL AUTO_INCREMENT,
  `id_receipt` int(11) NOT NULL,
  `id_dues` int(11) NOT NULL,
  `issue_date` date NOT NULL,
  `id_user` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  `id_payment_method` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_receipt_dts`),
  KEY `id_receipt` (`id_receipt`),
  KEY `id_dues` (`id_dues`),
  KEY `id_user` (`id_user`),
  KEY `id_payment_method` (`id_payment_method`),
  CONSTRAINT `receipt_dts_ibfk_1` FOREIGN KEY (`id_receipt`) REFERENCES `receipts` (`id_receipt`),
  CONSTRAINT `receipt_dts_ibfk_2` FOREIGN KEY (`id_dues`) REFERENCES `dues` (`id_dues`),
  CONSTRAINT `receipt_dts_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  CONSTRAINT `receipt_dts_ibfk_4` FOREIGN KEY (`id_payment_method`) REFERENCES `payment_methods` (`id_payment_method`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipt_dts`
--

LOCK TABLES `receipt_dts` WRITE;
/*!40000 ALTER TABLE `receipt_dts` DISABLE KEYS */;
INSERT INTO `receipt_dts` VALUES (1,23,19,'2025-10-18',2,1,NULL),(2,24,20,'2025-10-18',2,1,NULL),(3,25,21,'2025-10-18',2,1,NULL),(4,28,24,'2025-10-18',2,1,4),(5,29,25,'2025-10-19',2,1,4),(6,30,26,'2025-10-19',2,1,5),(7,31,27,'2025-10-19',2,1,8),(8,32,28,'2025-10-19',2,1,4),(9,33,29,'2025-10-19',2,1,4),(10,34,30,'2025-10-20',2,1,7),(11,35,31,'2025-10-20',2,1,4),(12,36,8,'2025-10-20',3,1,4),(13,37,32,'2025-10-20',2,1,8),(14,38,9,'2025-10-20',3,1,4),(15,39,10,'2025-10-20',3,1,4),(16,40,11,'2025-10-20',3,1,4),(17,41,12,'2025-10-20',3,1,4),(18,42,22,'2025-10-20',9,1,4),(19,43,43,'2025-10-21',9,1,4),(20,44,55,'2025-10-21',14,1,4),(21,45,57,'2025-10-22',14,1,4);
/*!40000 ALTER TABLE `receipt_dts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `receipts`
--

DROP TABLE IF EXISTS `receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `receipts` (
  `id_receipt` int(11) NOT NULL AUTO_INCREMENT,
  `receipt_number` varchar(50) NOT NULL,
  `id_institution` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_receipt`),
  KEY `id_institution` (`id_institution`),
  CONSTRAINT `receipts_ibfk_1` FOREIGN KEY (`id_institution`) REFERENCES `institutions` (`id_institution`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipts`
--

LOCK TABLES `receipts` WRITE;
/*!40000 ALTER TABLE `receipts` DISABLE KEYS */;
INSERT INTO `receipts` VALUES (1,'R-20251016142447',1,1),(2,'R-20251016142902',1,1),(3,'R-20251016143020',1,1),(4,'R-20251016145245',1,1),(5,'R-20251016145335',1,1),(6,'R-20251016183827',1,1),(7,'R-20251016184500',1,1),(8,'R-20251016185331',1,1),(9,'R-20251016190905',1,1),(10,'R-20251016191432',1,1),(11,'R-20251016191501',1,1),(12,'R-20251016191605',1,1),(13,'R-20251016192406',1,1),(14,'R-20251016192431',1,1),(15,'R-20251016192513',1,1),(16,'R-20251016192632',1,1),(17,'R-20251016193044',1,1),(18,'R-20251016193312',1,1),(19,'R-20251016193332',1,1),(20,'R-20251016193346',1,1),(21,'R-20251016193408',1,1),(22,'R-20251017195430',1,1),(23,'R-20251018093306',1,1),(24,'R-20251018093745',1,1),(25,'R-20251018094814',1,1),(26,'R-20251018100959',1,1),(27,'R-20251018101329',1,1),(28,'R-20251018104022',1,1),(29,'R-20251019145645',1,1),(30,'R-20251019164412',1,1),(31,'R-20251019173351',1,1),(32,'R-20251019202642',1,1),(33,'R-20251019210632',1,1),(34,'R-20251020002156',1,1),(35,'R-20251020004033',1,1),(36,'R-20251020182514',1,1),(37,'R-20251020182953',1,1),(38,'R-20251020183057',1,1),(39,'R-20251020183102',1,1),(40,'R-20251020183107',1,1),(41,'R-20251020183112',1,1),(42,'R-20251020213205',1,1),(43,'R-20251021001349',5,1),(44,'R-20251021023545',8,1),(45,'R-20251022010604',8,1);
/*!40000 ALTER TABLE `receipts` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_receipt_insert` AFTER INSERT ON `receipts` FOR EACH ROW BEGIN
    INSERT INTO receipts_audit (
        id_receipt, receipt_number, id_institution, status, action_type
    )
    VALUES (
        NEW.id_receipt, NEW.receipt_number, NEW.id_institution, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_receipt_update` AFTER UPDATE ON `receipts` FOR EACH ROW BEGIN
    INSERT INTO receipts_audit (
        id_receipt, receipt_number, id_institution, status, action_type
    )
    VALUES (
        NEW.id_receipt, NEW.receipt_number, NEW.id_institution, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `receipts_audit`
--

DROP TABLE IF EXISTS `receipts_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `receipts_audit` (
  `audit_id` int(11) NOT NULL AUTO_INCREMENT,
  `action_type` varchar(10) DEFAULT NULL,
  `id_receipt` int(11) DEFAULT NULL,
  `receipt_number` varchar(50) DEFAULT NULL,
  `id_institution` int(11) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `action_timestamp` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`audit_id`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipts_audit`
--

LOCK TABLES `receipts_audit` WRITE;
/*!40000 ALTER TABLE `receipts_audit` DISABLE KEYS */;
INSERT INTO `receipts_audit` VALUES (1,'INSERT',1,'R-20251016142447',1,1,'2025-10-16 17:24:47'),(2,'INSERT',2,'R-20251016142902',1,1,'2025-10-16 17:29:02'),(3,'INSERT',3,'R-20251016143020',1,1,'2025-10-16 17:30:20'),(4,'INSERT',4,'R-20251016145245',1,1,'2025-10-16 17:52:45'),(5,'INSERT',5,'R-20251016145335',1,1,'2025-10-16 17:53:35'),(6,'INSERT',6,'R-20251016183827',1,1,'2025-10-16 21:38:27'),(7,'INSERT',7,'R-20251016184500',1,1,'2025-10-16 21:44:04'),(8,'INSERT',8,'R-20251016185331',1,1,'2025-10-16 21:53:31'),(9,'INSERT',9,'R-20251016190905',1,1,'2025-10-16 22:09:05'),(10,'INSERT',10,'R-20251016191432',1,1,'2025-10-16 22:14:32'),(11,'INSERT',11,'R-20251016191501',1,1,'2025-10-16 22:15:01'),(12,'INSERT',12,'R-20251016191605',1,1,'2025-10-16 22:16:05'),(13,'INSERT',13,'R-20251016192406',1,1,'2025-10-16 22:24:06'),(14,'INSERT',14,'R-20251016192431',1,1,'2025-10-16 22:24:31'),(15,'INSERT',15,'R-20251016192513',1,1,'2025-10-16 22:25:13'),(16,'INSERT',16,'R-20251016192632',1,1,'2025-10-16 22:26:32'),(17,'INSERT',17,'R-20251016193044',1,1,'2025-10-16 22:30:44'),(18,'INSERT',18,'R-20251016193312',1,1,'2025-10-16 22:33:12'),(19,'INSERT',19,'R-20251016193332',1,1,'2025-10-16 22:33:32'),(20,'INSERT',20,'R-20251016193346',1,1,'2025-10-16 22:33:46'),(21,'INSERT',21,'R-20251016193408',1,1,'2025-10-16 22:34:08'),(22,'INSERT',22,'R-20251017195430',1,1,'2025-10-17 22:54:30'),(23,'INSERT',23,'R-20251018093306',1,1,'2025-10-18 12:33:06'),(24,'INSERT',24,'R-20251018093745',1,1,'2025-10-18 12:37:45'),(25,'INSERT',25,'R-20251018094814',1,1,'2025-10-18 12:48:14'),(26,'INSERT',26,'R-20251018100959',1,1,'2025-10-18 13:09:59'),(27,'INSERT',27,'R-20251018101329',1,1,'2025-10-18 13:13:29'),(28,'INSERT',28,'R-20251018104022',1,1,'2025-10-18 13:40:22'),(29,'INSERT',29,'R-20251019145645',1,1,'2025-10-19 17:56:45'),(30,'INSERT',30,'R-20251019164412',1,1,'2025-10-19 19:44:12'),(31,'INSERT',31,'R-20251019173351',1,1,'2025-10-19 20:33:51'),(32,'INSERT',32,'R-20251019202642',1,1,'2025-10-19 23:26:42'),(33,'INSERT',33,'R-20251019210632',1,1,'2025-10-20 00:06:32'),(34,'INSERT',34,'R-20251020002156',1,1,'2025-10-20 03:21:56'),(35,'INSERT',35,'R-20251020004033',1,1,'2025-10-20 03:40:33'),(36,'INSERT',36,'R-20251020182514',1,1,'2025-10-20 21:25:14'),(37,'INSERT',37,'R-20251020182953',1,1,'2025-10-20 21:29:53'),(38,'INSERT',38,'R-20251020183057',1,1,'2025-10-20 21:30:57'),(39,'INSERT',39,'R-20251020183102',1,1,'2025-10-20 21:31:02'),(40,'INSERT',40,'R-20251020183107',1,1,'2025-10-20 21:31:07'),(41,'INSERT',41,'R-20251020183112',1,1,'2025-10-20 21:31:12'),(42,'INSERT',42,'R-20251020213205',1,1,'2025-10-21 00:32:05'),(43,'INSERT',43,'R-20251021001349',5,1,'2025-10-21 03:13:50'),(44,'INSERT',44,'R-20251021023545',8,1,'2025-10-21 05:35:45'),(45,'INSERT',45,'R-20251022010604',8,1,'2025-10-22 04:06:04');
/*!40000 ALTER TABLE `receipts_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id_rol` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `rol_type` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Superadmin',1),(2,'Adm Institucion',1),(3,'Preceptor',1);
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_roles_insert` AFTER INSERT ON `roles` FOR EACH ROW BEGIN
    INSERT INTO roles_audit (
        id_rol, rol_type, status, action_type
    )
    VALUES (
        NEW.id_rol, NEW.rol_type, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_roles_update` AFTER UPDATE ON `roles` FOR EACH ROW BEGIN
    INSERT INTO roles_audit (
        id_rol, rol_type, status, action_type
    )
    VALUES (
        NEW.id_rol, NEW.rol_type, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `roles_audit`
--

DROP TABLE IF EXISTS `roles_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles_audit` (
  `id_audit` int(11) NOT NULL AUTO_INCREMENT,
  `action_type` enum('INSERT','UPDATE','DELETE') NOT NULL,
  `id_rol` int(11) NOT NULL,
  `rol_type` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL,
  `changed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `changed_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_audit`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles_audit`
--

LOCK TABLES `roles_audit` WRITE;
/*!40000 ALTER TABLE `roles_audit` DISABLE KEYS */;
INSERT INTO `roles_audit` VALUES (1,'INSERT',1,'mañana',1,'2025-06-30 02:15:34',NULL),(2,'UPDATE',1,'rol de root',1,'2025-06-30 02:16:21',NULL),(3,'INSERT',2,'rol de administrador institucion',1,'2025-06-30 02:16:40',NULL),(4,'INSERT',3,'rol de preceptor institucion',1,'2025-06-30 02:17:19',NULL),(5,'UPDATE',1,'Superadmin',1,'2025-10-14 01:10:20',NULL),(6,'UPDATE',2,'Adm Institucion',1,'2025-10-14 01:10:54',NULL),(7,'UPDATE',3,'Preceptor',1,'2025-10-14 01:11:45',NULL);
/*!40000 ALTER TABLE `roles_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scheduled_activities`
--

DROP TABLE IF EXISTS `scheduled_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `scheduled_activities` (
  `id_scheduled_activity` int(11) NOT NULL AUTO_INCREMENT,
  `id_activity` int(11) NOT NULL,
  `id_shift` int(11) NOT NULL,
  `id_annex` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_scheduled_activity`),
  KEY `id_activity` (`id_activity`),
  KEY `id_shift` (`id_shift`),
  KEY `fk_scheduled_annex` (`id_annex`),
  CONSTRAINT `fk_scheduled_annex` FOREIGN KEY (`id_annex`) REFERENCES `annex` (`id_annex`),
  CONSTRAINT `scheduled_activities_ibfk_1` FOREIGN KEY (`id_activity`) REFERENCES `activities` (`id_activity`),
  CONSTRAINT `scheduled_activities_ibfk_2` FOREIGN KEY (`id_shift`) REFERENCES `shifts` (`id_shift`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scheduled_activities`
--

LOCK TABLES `scheduled_activities` WRITE;
/*!40000 ALTER TABLE `scheduled_activities` DISABLE KEYS */;
INSERT INTO `scheduled_activities` VALUES (1,1,3,NULL,'2025-06-30','2025-12-30',20000.00,1),(2,2,2,NULL,'2025-06-30','2025-11-30',20000.00,1),(3,3,1,NULL,'2025-06-30','2025-09-30',15000.00,1),(4,4,1,NULL,'2024-12-02','2025-03-31',65444.00,1),(5,3,1,NULL,'2025-01-01','2025-08-31',0.00,1),(6,3,2,NULL,'2025-01-01','2025-08-31',0.00,1),(7,3,3,NULL,'2025-01-01','2025-08-31',0.00,1),(8,5,1,NULL,'2025-07-01','2025-08-31',0.00,1),(9,5,2,NULL,'2025-07-01','2025-08-31',0.00,1),(10,5,3,NULL,'2025-07-01','2025-08-31',0.00,1),(11,3,1,NULL,'2025-07-07','2025-08-31',0.00,1),(12,7,1,NULL,'2025-05-01','2025-10-31',0.00,1),(13,9,2,NULL,'2025-07-17','2025-07-30',0.00,0),(14,6,1,NULL,'2025-07-30','2025-07-31',0.00,1),(15,6,2,NULL,'2025-07-30','2025-07-31',0.00,1),(16,6,3,NULL,'2025-07-30','2025-07-31',0.00,1),(17,2,2,NULL,'2025-07-22','2025-08-20',0.00,0),(18,2,4,NULL,'2025-07-22','2025-08-20',0.00,0),(19,6,4,NULL,'2025-08-04','2025-09-30',0.00,1),(20,2,2,4,'2025-08-16','2025-10-31',0.00,1),(21,2,3,5,'2025-08-14','2025-10-25',0.00,1),(22,2,4,5,'2025-09-01','2025-10-31',5000.00,1),(23,2,1,6,'2025-09-01','2025-12-31',5000.00,1),(24,2,2,6,'2025-09-01','2025-12-31',5000.00,1),(25,2,1,6,'2025-09-01','2025-12-31',-8000.00,1),(26,2,1,6,'2025-09-01','2026-01-31',12345678.50,1),(27,2,2,6,'2025-09-01','2026-01-31',12345678.50,1),(28,9,1,6,'2025-09-01','2026-02-28',5000.00,0),(29,9,2,6,'2025-09-01','2026-02-28',5000.00,0),(30,9,3,6,'2025-09-01','2026-02-28',5000.00,0),(31,9,4,6,'2025-09-01','2026-02-28',5000.00,0),(32,2,1,5,'2025-10-01','2025-10-02',1000.00,1),(33,2,2,5,'2025-10-01','2025-10-02',1000.00,1),(34,2,3,5,'2025-10-01','2025-10-02',1000.00,1),(35,2,4,5,'2025-10-01','2025-10-02',1000.00,1),(36,5,1,6,'2025-11-04','2026-01-31',0.00,1),(37,11,1,7,'2025-11-04','2025-12-27',50000.00,1),(38,11,2,7,'2025-11-04','2025-12-27',50000.00,1),(39,15,4,8,'2025-10-24','2025-12-25',0.00,1);
/*!40000 ALTER TABLE `scheduled_activities` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = latin1 */ ;
/*!50003 SET character_set_results = latin1 */ ;
/*!50003 SET collation_connection  = latin1_swedish_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER after_scheduled_activities_insert
AFTER INSERT ON scheduled_activities
FOR EACH ROW
BEGIN
    INSERT INTO scheduled_activities_audit (
        id_scheduled_activity, id_activity, id_shift, start_date,
        end_date, value, status, operation
    )
    VALUES (
        NEW.id_scheduled_activity, NEW.id_activity, NEW.id_shift, NEW.start_date,
        NEW.end_date, NEW.value, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = latin1 */ ;
/*!50003 SET character_set_results = latin1 */ ;
/*!50003 SET collation_connection  = latin1_swedish_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER after_scheduled_activities_update
AFTER UPDATE ON scheduled_activities
FOR EACH ROW
BEGIN
    INSERT INTO scheduled_activities_audit (
        id_scheduled_activity,
        id_activity,
        id_shift,
        start_date,
        end_date,
        value,
        status,
        operation
    )
    VALUES (
        NEW.id_scheduled_activity,
        NEW.id_activity,
        NEW.id_shift,
        NEW.start_date,
        NEW.end_date,
        NEW.value,
        NEW.status,
        'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `scheduled_activities_audit`
--

DROP TABLE IF EXISTS `scheduled_activities_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `scheduled_activities_audit` (
  `id_audit` int(11) NOT NULL AUTO_INCREMENT,
  `id_scheduled_activity` int(11) DEFAULT NULL,
  `id_activity` int(11) DEFAULT NULL,
  `id_shift` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `value` decimal(10,2) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `operation` varchar(10) DEFAULT NULL,
  `operation_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_audit`)
) ENGINE=InnoDB AUTO_INCREMENT=159 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scheduled_activities_audit`
--

LOCK TABLES `scheduled_activities_audit` WRITE;
/*!40000 ALTER TABLE `scheduled_activities_audit` DISABLE KEYS */;
INSERT INTO `scheduled_activities_audit` VALUES (1,1,1,3,'2025-06-30','2025-12-30',20000.00,1,'INSERT','2025-06-30 02:30:10'),(2,2,2,2,'2025-06-30','2025-11-30',20000.00,1,'INSERT','2025-06-30 02:33:44'),(3,3,3,1,'2025-06-30','2025-09-30',15000.00,1,'INSERT','2025-06-30 02:35:38'),(4,4,4,1,'2024-12-02','2025-03-31',65444.00,1,'INSERT','2025-06-30 22:00:05'),(5,5,3,1,'2025-01-01','2025-08-31',0.00,1,'INSERT','2025-07-07 01:07:48'),(6,6,3,2,'2025-01-01','2025-08-31',0.00,1,'INSERT','2025-07-07 01:07:48'),(7,7,3,3,'2025-01-01','2025-08-31',0.00,1,'INSERT','2025-07-07 01:07:48'),(8,8,5,1,'2025-07-01','2025-08-31',0.00,1,'INSERT','2025-07-07 01:49:49'),(9,9,5,2,'2025-07-01','2025-08-31',0.00,1,'INSERT','2025-07-07 01:49:49'),(10,10,5,3,'2025-07-01','2025-08-31',0.00,1,'INSERT','2025-07-07 01:49:50'),(11,11,3,1,'2025-07-07','2025-08-31',0.00,1,'INSERT','2025-07-07 03:34:43'),(12,12,7,1,'2025-05-01','2025-10-31',0.00,1,'INSERT','2025-07-07 22:08:31'),(13,13,9,2,'2025-07-17','2025-07-30',0.00,1,'INSERT','2025-07-15 23:21:46'),(14,14,6,1,'2025-07-30','2025-07-31',0.00,1,'INSERT','2025-07-17 02:16:46'),(15,15,6,2,'2025-07-30','2025-07-31',0.00,1,'INSERT','2025-07-17 02:16:47'),(16,16,6,3,'2025-07-30','2025-07-31',0.00,1,'INSERT','2025-07-17 02:16:47'),(17,14,6,1,'2025-07-30','2025-07-31',0.00,0,'UPDATE','2025-07-17 02:17:10'),(18,15,6,2,'2025-07-30','2025-07-31',0.00,0,'UPDATE','2025-07-17 02:17:10'),(19,16,6,3,'2025-07-30','2025-07-31',0.00,0,'UPDATE','2025-07-17 02:17:10'),(20,8,5,1,'2025-07-01','2025-08-31',0.00,0,'UPDATE','2025-07-17 15:16:24'),(21,9,5,2,'2025-07-01','2025-08-31',0.00,0,'UPDATE','2025-07-17 15:16:24'),(22,10,5,3,'2025-07-01','2025-08-31',0.00,0,'UPDATE','2025-07-17 15:16:24'),(23,8,5,1,'2025-07-01','2025-08-31',0.00,1,'UPDATE','2025-07-17 15:18:08'),(24,9,5,2,'2025-07-01','2025-08-31',0.00,1,'UPDATE','2025-07-17 15:18:08'),(25,10,5,3,'2025-07-01','2025-08-31',0.00,1,'UPDATE','2025-07-17 15:18:08'),(26,17,2,2,'2025-07-22','2025-08-20',0.00,1,'INSERT','2025-07-17 15:19:47'),(27,18,2,4,'2025-07-22','2025-08-20',0.00,1,'INSERT','2025-07-17 15:19:47'),(28,2,2,2,'2025-06-30','2025-11-30',20000.00,0,'UPDATE','2025-07-17 19:27:41'),(29,17,2,2,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-07-17 19:27:41'),(30,18,2,4,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-07-17 19:27:41'),(31,2,2,2,'2025-06-30','2025-11-30',20000.00,1,'UPDATE','2025-07-17 19:27:49'),(32,17,2,2,'2025-07-22','2025-08-20',0.00,1,'UPDATE','2025-07-17 19:27:49'),(33,18,2,4,'2025-07-22','2025-08-20',0.00,1,'UPDATE','2025-07-17 19:27:49'),(34,14,6,1,'2025-07-30','2025-07-31',0.00,1,'UPDATE','2025-07-17 19:29:13'),(35,15,6,2,'2025-07-30','2025-07-31',0.00,1,'UPDATE','2025-07-17 19:29:13'),(36,16,6,3,'2025-07-30','2025-07-31',0.00,1,'UPDATE','2025-07-17 19:29:13'),(37,19,6,4,'2025-08-04','2025-09-30',0.00,1,'INSERT','2025-07-17 19:29:34'),(38,20,2,2,'2025-08-16','2025-10-31',0.00,1,'INSERT','2025-08-19 00:13:34'),(39,21,2,3,'2025-08-14','2025-10-25',0.00,1,'INSERT','2025-08-19 01:09:34'),(40,22,2,4,'2025-09-01','2025-10-31',5000.00,1,'INSERT','2025-09-01 22:27:50'),(41,23,2,1,'2025-09-01','2025-12-31',5000.00,1,'INSERT','2025-09-01 22:29:25'),(42,24,2,2,'2025-09-01','2025-12-31',5000.00,1,'INSERT','2025-09-01 22:29:25'),(43,25,2,1,'2025-09-01','2025-12-31',-8000.00,1,'INSERT','2025-09-01 22:31:15'),(44,26,2,1,'2025-09-01','2026-01-31',12345678.50,1,'INSERT','2025-09-01 22:35:09'),(45,27,2,2,'2025-09-01','2026-01-31',12345678.50,1,'INSERT','2025-09-01 22:35:09'),(46,28,9,1,'2025-09-01','2026-02-28',5000.00,1,'INSERT','2025-09-01 22:43:07'),(47,29,9,2,'2025-09-01','2026-02-28',5000.00,1,'INSERT','2025-09-01 22:43:07'),(48,30,9,3,'2025-09-01','2026-02-28',5000.00,1,'INSERT','2025-09-01 22:43:07'),(49,31,9,4,'2025-09-01','2026-02-28',5000.00,1,'INSERT','2025-09-01 22:43:07'),(50,2,2,2,'2025-06-30','2025-11-30',20000.00,0,'UPDATE','2025-10-02 23:57:32'),(51,17,2,2,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-10-02 23:57:32'),(52,18,2,4,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-10-02 23:57:32'),(53,20,2,2,'2025-08-16','2025-10-31',0.00,0,'UPDATE','2025-10-02 23:57:32'),(54,21,2,3,'2025-08-14','2025-10-25',0.00,0,'UPDATE','2025-10-02 23:57:32'),(55,22,2,4,'2025-09-01','2025-10-31',5000.00,0,'UPDATE','2025-10-02 23:57:32'),(56,23,2,1,'2025-09-01','2025-12-31',5000.00,0,'UPDATE','2025-10-02 23:57:32'),(57,24,2,2,'2025-09-01','2025-12-31',5000.00,0,'UPDATE','2025-10-02 23:57:32'),(58,25,2,1,'2025-09-01','2025-12-31',-8000.00,0,'UPDATE','2025-10-02 23:57:32'),(59,26,2,1,'2025-09-01','2026-01-31',12345678.50,0,'UPDATE','2025-10-02 23:57:32'),(60,27,2,2,'2025-09-01','2026-01-31',12345678.50,0,'UPDATE','2025-10-02 23:57:32'),(61,2,2,2,'2025-06-30','2025-11-30',20000.00,1,'UPDATE','2025-10-02 23:58:32'),(62,20,2,2,'2025-08-16','2025-10-31',0.00,1,'UPDATE','2025-10-02 23:58:32'),(63,21,2,3,'2025-08-14','2025-10-25',0.00,1,'UPDATE','2025-10-02 23:58:32'),(64,22,2,4,'2025-09-01','2025-10-31',5000.00,1,'UPDATE','2025-10-02 23:58:32'),(65,23,2,1,'2025-09-01','2025-12-31',5000.00,1,'UPDATE','2025-10-02 23:58:32'),(66,24,2,2,'2025-09-01','2025-12-31',5000.00,1,'UPDATE','2025-10-02 23:58:32'),(67,25,2,1,'2025-09-01','2025-12-31',-8000.00,1,'UPDATE','2025-10-02 23:58:32'),(68,26,2,1,'2025-09-01','2026-01-31',12345678.50,1,'UPDATE','2025-10-02 23:58:32'),(69,27,2,2,'2025-09-01','2026-01-31',12345678.50,1,'UPDATE','2025-10-02 23:58:32'),(70,2,2,2,'2025-06-30','2025-11-30',20000.00,0,'UPDATE','2025-10-03 00:01:41'),(71,17,2,2,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-10-03 00:01:41'),(72,18,2,4,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-10-03 00:01:41'),(73,20,2,2,'2025-08-16','2025-10-31',0.00,0,'UPDATE','2025-10-03 00:01:41'),(74,21,2,3,'2025-08-14','2025-10-25',0.00,0,'UPDATE','2025-10-03 00:01:41'),(75,22,2,4,'2025-09-01','2025-10-31',5000.00,0,'UPDATE','2025-10-03 00:01:41'),(76,23,2,1,'2025-09-01','2025-12-31',5000.00,0,'UPDATE','2025-10-03 00:01:41'),(77,24,2,2,'2025-09-01','2025-12-31',5000.00,0,'UPDATE','2025-10-03 00:01:41'),(78,25,2,1,'2025-09-01','2025-12-31',-8000.00,0,'UPDATE','2025-10-03 00:01:41'),(79,26,2,1,'2025-09-01','2026-01-31',12345678.50,0,'UPDATE','2025-10-03 00:01:41'),(80,27,2,2,'2025-09-01','2026-01-31',12345678.50,0,'UPDATE','2025-10-03 00:01:41'),(81,2,2,2,'2025-06-30','2025-11-30',20000.00,1,'UPDATE','2025-10-03 00:01:55'),(82,20,2,2,'2025-08-16','2025-10-31',0.00,1,'UPDATE','2025-10-03 00:01:55'),(83,21,2,3,'2025-08-14','2025-10-25',0.00,1,'UPDATE','2025-10-03 00:01:55'),(84,22,2,4,'2025-09-01','2025-10-31',5000.00,1,'UPDATE','2025-10-03 00:01:55'),(85,23,2,1,'2025-09-01','2025-12-31',5000.00,1,'UPDATE','2025-10-03 00:01:55'),(86,24,2,2,'2025-09-01','2025-12-31',5000.00,1,'UPDATE','2025-10-03 00:01:55'),(87,25,2,1,'2025-09-01','2025-12-31',-8000.00,1,'UPDATE','2025-10-03 00:01:55'),(88,26,2,1,'2025-09-01','2026-01-31',12345678.50,1,'UPDATE','2025-10-03 00:01:55'),(89,27,2,2,'2025-09-01','2026-01-31',12345678.50,1,'UPDATE','2025-10-03 00:01:55'),(90,32,2,1,'2025-10-01','2025-10-02',1000.00,1,'INSERT','2025-10-03 00:05:10'),(91,33,2,2,'2025-10-01','2025-10-02',1000.00,1,'INSERT','2025-10-03 00:05:10'),(92,34,2,3,'2025-10-01','2025-10-02',1000.00,1,'INSERT','2025-10-03 00:05:10'),(93,35,2,4,'2025-10-01','2025-10-02',1000.00,1,'INSERT','2025-10-03 00:05:10'),(94,2,2,2,'2025-06-30','2025-11-30',20000.00,0,'UPDATE','2025-10-03 00:13:12'),(95,17,2,2,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-10-03 00:13:12'),(96,18,2,4,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-10-03 00:13:12'),(97,20,2,2,'2025-08-16','2025-10-31',0.00,0,'UPDATE','2025-10-03 00:13:12'),(98,21,2,3,'2025-08-14','2025-10-25',0.00,0,'UPDATE','2025-10-03 00:13:12'),(99,22,2,4,'2025-09-01','2025-10-31',5000.00,0,'UPDATE','2025-10-03 00:13:12'),(100,23,2,1,'2025-09-01','2025-12-31',5000.00,0,'UPDATE','2025-10-03 00:13:12'),(101,24,2,2,'2025-09-01','2025-12-31',5000.00,0,'UPDATE','2025-10-03 00:13:12'),(102,25,2,1,'2025-09-01','2025-12-31',-8000.00,0,'UPDATE','2025-10-03 00:13:12'),(103,26,2,1,'2025-09-01','2026-01-31',12345678.50,0,'UPDATE','2025-10-03 00:13:12'),(104,27,2,2,'2025-09-01','2026-01-31',12345678.50,0,'UPDATE','2025-10-03 00:13:12'),(105,32,2,1,'2025-10-01','2025-10-02',1000.00,0,'UPDATE','2025-10-03 00:13:12'),(106,33,2,2,'2025-10-01','2025-10-02',1000.00,0,'UPDATE','2025-10-03 00:13:12'),(107,34,2,3,'2025-10-01','2025-10-02',1000.00,0,'UPDATE','2025-10-03 00:13:12'),(108,35,2,4,'2025-10-01','2025-10-02',1000.00,0,'UPDATE','2025-10-03 00:13:12'),(109,2,2,2,'2025-06-30','2025-11-30',20000.00,1,'UPDATE','2025-10-03 00:13:16'),(110,20,2,2,'2025-08-16','2025-10-31',0.00,1,'UPDATE','2025-10-03 00:13:16'),(111,21,2,3,'2025-08-14','2025-10-25',0.00,1,'UPDATE','2025-10-03 00:13:16'),(112,22,2,4,'2025-09-01','2025-10-31',5000.00,1,'UPDATE','2025-10-03 00:13:16'),(113,23,2,1,'2025-09-01','2025-12-31',5000.00,1,'UPDATE','2025-10-03 00:13:16'),(114,24,2,2,'2025-09-01','2025-12-31',5000.00,1,'UPDATE','2025-10-03 00:13:16'),(115,25,2,1,'2025-09-01','2025-12-31',-8000.00,1,'UPDATE','2025-10-03 00:13:16'),(116,26,2,1,'2025-09-01','2026-01-31',12345678.50,1,'UPDATE','2025-10-03 00:13:16'),(117,27,2,2,'2025-09-01','2026-01-31',12345678.50,1,'UPDATE','2025-10-03 00:13:16'),(118,32,2,1,'2025-10-01','2025-10-02',1000.00,1,'UPDATE','2025-10-03 00:13:16'),(119,33,2,2,'2025-10-01','2025-10-02',1000.00,1,'UPDATE','2025-10-03 00:13:16'),(120,34,2,3,'2025-10-01','2025-10-02',1000.00,1,'UPDATE','2025-10-03 00:13:16'),(121,35,2,4,'2025-10-01','2025-10-02',1000.00,1,'UPDATE','2025-10-03 00:13:16'),(122,2,2,2,'2025-06-30','2025-11-30',20000.00,0,'UPDATE','2025-10-03 00:14:19'),(123,17,2,2,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-10-03 00:14:19'),(124,18,2,4,'2025-07-22','2025-08-20',0.00,0,'UPDATE','2025-10-03 00:14:19'),(125,20,2,2,'2025-08-16','2025-10-31',0.00,0,'UPDATE','2025-10-03 00:14:19'),(126,21,2,3,'2025-08-14','2025-10-25',0.00,0,'UPDATE','2025-10-03 00:14:19'),(127,22,2,4,'2025-09-01','2025-10-31',5000.00,0,'UPDATE','2025-10-03 00:14:19'),(128,23,2,1,'2025-09-01','2025-12-31',5000.00,0,'UPDATE','2025-10-03 00:14:19'),(129,24,2,2,'2025-09-01','2025-12-31',5000.00,0,'UPDATE','2025-10-03 00:14:19'),(130,25,2,1,'2025-09-01','2025-12-31',-8000.00,0,'UPDATE','2025-10-03 00:14:19'),(131,26,2,1,'2025-09-01','2026-01-31',12345678.50,0,'UPDATE','2025-10-03 00:14:19'),(132,27,2,2,'2025-09-01','2026-01-31',12345678.50,0,'UPDATE','2025-10-03 00:14:19'),(133,32,2,1,'2025-10-01','2025-10-02',1000.00,0,'UPDATE','2025-10-03 00:14:19'),(134,33,2,2,'2025-10-01','2025-10-02',1000.00,0,'UPDATE','2025-10-03 00:14:19'),(135,34,2,3,'2025-10-01','2025-10-02',1000.00,0,'UPDATE','2025-10-03 00:14:19'),(136,35,2,4,'2025-10-01','2025-10-02',1000.00,0,'UPDATE','2025-10-03 00:14:19'),(137,2,2,2,'2025-06-30','2025-11-30',20000.00,1,'UPDATE','2025-10-03 00:14:58'),(138,20,2,2,'2025-08-16','2025-10-31',0.00,1,'UPDATE','2025-10-03 00:14:58'),(139,21,2,3,'2025-08-14','2025-10-25',0.00,1,'UPDATE','2025-10-03 00:14:58'),(140,22,2,4,'2025-09-01','2025-10-31',5000.00,1,'UPDATE','2025-10-03 00:14:58'),(141,23,2,1,'2025-09-01','2025-12-31',5000.00,1,'UPDATE','2025-10-03 00:14:58'),(142,24,2,2,'2025-09-01','2025-12-31',5000.00,1,'UPDATE','2025-10-03 00:14:58'),(143,25,2,1,'2025-09-01','2025-12-31',-8000.00,1,'UPDATE','2025-10-03 00:14:58'),(144,26,2,1,'2025-09-01','2026-01-31',12345678.50,1,'UPDATE','2025-10-03 00:14:58'),(145,27,2,2,'2025-09-01','2026-01-31',12345678.50,1,'UPDATE','2025-10-03 00:14:58'),(146,32,2,1,'2025-10-01','2025-10-02',1000.00,1,'UPDATE','2025-10-03 00:14:58'),(147,33,2,2,'2025-10-01','2025-10-02',1000.00,1,'UPDATE','2025-10-03 00:14:58'),(148,34,2,3,'2025-10-01','2025-10-02',1000.00,1,'UPDATE','2025-10-03 00:14:58'),(149,35,2,4,'2025-10-01','2025-10-02',1000.00,1,'UPDATE','2025-10-03 00:14:58'),(150,13,9,2,'2025-07-17','2025-07-30',0.00,0,'UPDATE','2025-10-09 02:46:28'),(151,28,9,1,'2025-09-01','2026-02-28',5000.00,0,'UPDATE','2025-10-09 02:46:28'),(152,29,9,2,'2025-09-01','2026-02-28',5000.00,0,'UPDATE','2025-10-09 02:46:28'),(153,30,9,3,'2025-09-01','2026-02-28',5000.00,0,'UPDATE','2025-10-09 02:46:28'),(154,31,9,4,'2025-09-01','2026-02-28',5000.00,0,'UPDATE','2025-10-09 02:46:28'),(155,36,5,1,'2025-11-04','2026-01-31',0.00,1,'INSERT','2025-10-12 20:15:16'),(156,37,11,1,'2025-11-04','2025-12-27',50000.00,1,'INSERT','2025-10-21 02:59:31'),(157,38,11,2,'2025-11-04','2025-12-27',50000.00,1,'INSERT','2025-10-21 02:59:31'),(158,39,15,4,'2025-10-24','2025-12-25',0.00,1,'INSERT','2025-10-21 05:33:15');
/*!40000 ALTER TABLE `scheduled_activities_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shifts`
--

DROP TABLE IF EXISTS `shifts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shifts` (
  `id_shift` int(11) NOT NULL AUTO_INCREMENT,
  `detail` varchar(50) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_shift`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shifts`
--

LOCK TABLES `shifts` WRITE;
/*!40000 ALTER TABLE `shifts` DISABLE KEYS */;
INSERT INTO `shifts` VALUES (1,'Turno mañana',1),(2,'Turno Tarde',1),(3,'Turno Vespertino',1),(4,'Turno Noche',1);
/*!40000 ALTER TABLE `shifts` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = latin1 */ ;
/*!50003 SET character_set_results = latin1 */ ;
/*!50003 SET collation_connection  = latin1_swedish_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_shifts_insert`
AFTER INSERT ON `shifts`
FOR EACH ROW
BEGIN
    INSERT INTO shifts_audit (
        id_shift, detail, status, action_type
    )
    VALUES (
        NEW.id_shift, NEW.detail, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = latin1 */ ;
/*!50003 SET character_set_results = latin1 */ ;
/*!50003 SET collation_connection  = latin1_swedish_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_shifts_update`
AFTER UPDATE ON `shifts`
FOR EACH ROW
BEGIN
    INSERT INTO shifts_audit (
        id_shift, detail, status, action_type
    )
    VALUES (
        NEW.id_shift, NEW.detail, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `shifts_audit`
--

DROP TABLE IF EXISTS `shifts_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shifts_audit` (
  `audit_id` int(11) NOT NULL AUTO_INCREMENT,
  `action_type` varchar(10) DEFAULT NULL,
  `id_shift` int(11) DEFAULT NULL,
  `detail` varchar(50) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `action_timestamp` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`audit_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shifts_audit`
--

LOCK TABLES `shifts_audit` WRITE;
/*!40000 ALTER TABLE `shifts_audit` DISABLE KEYS */;
INSERT INTO `shifts_audit` VALUES (1,'INSERT',1,'Turno mañana',1,'2025-06-30 02:17:59'),(2,'INSERT',2,'Turno Tarde',1,'2025-06-30 02:17:59'),(3,'INSERT',3,'Turno Vespertino',1,'2025-06-30 02:18:00'),(4,'INSERT',4,'Turno Noche',1,'2025-07-17 04:14:46');
/*!40000 ALTER TABLE `shifts_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscriptions` (
  `id_subscriptions` int(11) NOT NULL AUTO_INCREMENT,
  `id_scheduled_activity` int(11) NOT NULL,
  `id_person` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  `action_type` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_subscriptions`),
  KEY `id_scheduled_activity` (`id_scheduled_activity`),
  KEY `id_person` (`id_person`),
  CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`id_scheduled_activity`) REFERENCES `scheduled_activities` (`id_scheduled_activity`),
  CONSTRAINT `subscriptions_ibfk_2` FOREIGN KEY (`id_person`) REFERENCES `people` (`id_person`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscriptions`
--

LOCK TABLES `subscriptions` WRITE;
/*!40000 ALTER TABLE `subscriptions` DISABLE KEYS */;
INSERT INTO `subscriptions` VALUES (1,2,4,1,NULL),(2,2,5,1,NULL),(3,1,6,1,NULL),(4,5,8,1,NULL),(5,2,17,1,NULL),(6,2,20,1,NULL),(7,17,27,1,NULL),(8,2,30,1,NULL),(9,34,32,1,NULL),(10,22,37,1,NULL),(11,2,32,1,NULL),(12,2,32,1,NULL),(13,2,32,1,NULL),(14,23,32,1,NULL),(15,23,32,1,NULL),(16,2,1,1,NULL),(17,2,1,1,NULL),(18,21,4,1,NULL),(19,2,24,1,NULL),(20,2,24,1,NULL),(21,2,24,1,NULL),(22,2,24,1,NULL),(23,2,24,1,NULL),(24,2,24,1,NULL),(25,2,24,1,NULL),(26,2,24,1,NULL),(27,2,24,1,NULL),(28,2,24,1,NULL),(29,2,24,1,NULL),(30,2,24,1,NULL),(31,2,24,1,NULL),(32,2,32,1,NULL),(33,21,4,1,NULL),(34,24,4,1,NULL),(35,24,4,1,NULL),(36,22,7,1,NULL),(37,36,36,1,NULL),(38,2,8,1,NULL),(39,21,36,1,NULL),(40,9,32,1,NULL),(41,19,32,1,NULL),(42,19,32,1,NULL),(43,19,27,1,NULL),(44,37,38,1,NULL),(45,2,1,1,NULL),(46,2,28,1,NULL),(47,39,39,1,NULL),(48,39,40,1,NULL);
/*!40000 ALTER TABLE `subscriptions` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_subscriptions_insert` AFTER INSERT ON `subscriptions` FOR EACH ROW BEGIN
    INSERT INTO subscriptions_audit (
        id_subscriptions, id_scheduled_activity, id_person, status, action_type
    )
    VALUES (
        NEW.id_subscriptions, NEW.id_scheduled_activity, NEW.id_person, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = latin1 */ ;
/*!50003 SET character_set_results = latin1 */ ;
/*!50003 SET collation_connection  = latin1_swedish_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER subscriptions_ai
AFTER INSERT ON subscriptions
FOR EACH ROW
BEGIN
  INSERT INTO subscriptions_audit
        (id_subscriptions, id_scheduled_activity, id_person, status)
  VALUES (NEW.id_subscriptions, NEW.id_scheduled_activity,
          NEW.id_person, NEW.status);
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_subscriptions_update` AFTER UPDATE ON `subscriptions` FOR EACH ROW BEGIN
    INSERT INTO subscriptions_audit (
        id_subscriptions, id_scheduled_activity, id_person, status, action_type
    )
    VALUES (
        NEW.id_subscriptions, NEW.id_scheduled_activity, NEW.id_person, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `subscriptions_audit`
--

DROP TABLE IF EXISTS `subscriptions_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscriptions_audit` (
  `id_audit` int(11) NOT NULL AUTO_INCREMENT,
  `id_subscriptions` int(11) DEFAULT NULL,
  `id_scheduled_activity` int(11) DEFAULT NULL,
  `id_person` int(11) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `action_type` varchar(50) DEFAULT NULL,
  `operation` varchar(10) DEFAULT NULL,
  `audit_timestamp` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_audit`)
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscriptions_audit`
--

LOCK TABLES `subscriptions_audit` WRITE;
/*!40000 ALTER TABLE `subscriptions_audit` DISABLE KEYS */;
INSERT INTO `subscriptions_audit` VALUES (1,1,2,4,1,'INSERT',NULL,'2025-07-01 03:22:29'),(2,1,2,4,1,NULL,NULL,'2025-07-01 03:22:29'),(3,2,2,5,1,'INSERT',NULL,'2025-07-01 03:26:57'),(4,2,2,5,1,NULL,NULL,'2025-07-01 03:26:57'),(5,3,1,6,1,'INSERT',NULL,'2025-07-03 06:02:14'),(6,3,1,6,1,NULL,NULL,'2025-07-03 06:02:14'),(7,4,5,8,1,'INSERT',NULL,'2025-07-17 00:32:56'),(8,4,5,8,1,NULL,NULL,'2025-07-17 00:32:56'),(9,5,2,17,1,'INSERT',NULL,'2025-08-14 01:29:19'),(10,5,2,17,1,NULL,NULL,'2025-08-14 01:29:19'),(11,6,2,20,1,'INSERT',NULL,'2025-08-18 22:01:13'),(12,6,2,20,1,NULL,NULL,'2025-08-18 22:01:13'),(13,7,17,27,1,'INSERT',NULL,'2025-08-26 05:35:26'),(14,7,17,27,1,NULL,NULL,'2025-08-26 05:35:26'),(15,8,2,30,1,'INSERT',NULL,'2025-09-08 22:49:48'),(16,8,2,30,1,NULL,NULL,'2025-09-08 22:49:48'),(17,9,34,32,1,'INSERT',NULL,'2025-10-07 23:27:56'),(18,9,34,32,1,NULL,NULL,'2025-10-07 23:27:56'),(19,10,22,37,1,'INSERT',NULL,'2025-10-13 22:03:55'),(20,10,22,37,1,NULL,NULL,'2025-10-13 22:03:55'),(21,11,2,32,1,'INSERT',NULL,'2025-10-16 00:54:49'),(22,11,2,32,1,NULL,NULL,'2025-10-16 00:54:49'),(23,12,2,32,1,'INSERT',NULL,'2025-10-16 01:08:42'),(24,12,2,32,1,NULL,NULL,'2025-10-16 01:08:42'),(25,13,2,32,1,'INSERT',NULL,'2025-10-16 01:08:42'),(26,13,2,32,1,NULL,NULL,'2025-10-16 01:08:42'),(27,14,23,32,1,'INSERT',NULL,'2025-10-16 02:24:34'),(28,14,23,32,1,NULL,NULL,'2025-10-16 02:24:34'),(29,15,23,32,1,'INSERT',NULL,'2025-10-16 02:24:34'),(30,15,23,32,1,NULL,NULL,'2025-10-16 02:24:34'),(31,16,2,1,1,'INSERT',NULL,'2025-10-16 02:26:19'),(32,16,2,1,1,NULL,NULL,'2025-10-16 02:26:19'),(33,17,2,1,1,'INSERT',NULL,'2025-10-16 02:26:19'),(34,17,2,1,1,NULL,NULL,'2025-10-16 02:26:19'),(35,18,21,4,1,'INSERT',NULL,'2025-10-16 02:29:59'),(36,18,21,4,1,NULL,NULL,'2025-10-16 02:29:59'),(37,19,2,24,1,'INSERT',NULL,'2025-10-16 02:32:51'),(38,19,2,24,1,NULL,NULL,'2025-10-16 02:32:51'),(39,20,2,24,1,'INSERT',NULL,'2025-10-16 02:33:49'),(40,20,2,24,1,NULL,NULL,'2025-10-16 02:33:49'),(41,21,2,24,1,'INSERT',NULL,'2025-10-16 02:35:49'),(42,21,2,24,1,NULL,NULL,'2025-10-16 02:35:49'),(43,22,2,24,1,'INSERT',NULL,'2025-10-16 02:37:57'),(44,22,2,24,1,NULL,NULL,'2025-10-16 02:37:57'),(45,23,2,24,1,'INSERT',NULL,'2025-10-16 02:39:13'),(46,23,2,24,1,NULL,NULL,'2025-10-16 02:39:13'),(47,24,2,24,1,'INSERT',NULL,'2025-10-16 02:42:51'),(48,24,2,24,1,NULL,NULL,'2025-10-16 02:42:51'),(49,25,2,24,1,'INSERT',NULL,'2025-10-16 02:46:22'),(50,25,2,24,1,NULL,NULL,'2025-10-16 02:46:22'),(51,26,2,24,1,'INSERT',NULL,'2025-10-16 02:48:18'),(52,26,2,24,1,NULL,NULL,'2025-10-16 02:48:18'),(53,27,2,24,1,'INSERT',NULL,'2025-10-16 02:51:19'),(54,27,2,24,1,NULL,NULL,'2025-10-16 02:51:19'),(55,28,2,24,1,'INSERT',NULL,'2025-10-16 02:54:23'),(56,28,2,24,1,NULL,NULL,'2025-10-16 02:54:23'),(57,29,2,24,1,'INSERT',NULL,'2025-10-16 03:00:34'),(58,29,2,24,1,NULL,NULL,'2025-10-16 03:00:34'),(59,30,2,24,1,'INSERT',NULL,'2025-10-16 03:01:27'),(60,30,2,24,1,NULL,NULL,'2025-10-16 03:01:27'),(61,31,2,24,1,'INSERT',NULL,'2025-10-16 03:06:09'),(62,31,2,24,1,NULL,NULL,'2025-10-16 03:06:09'),(63,32,2,32,1,'INSERT',NULL,'2025-10-16 03:12:06'),(64,32,2,32,1,NULL,NULL,'2025-10-16 03:12:06'),(65,33,21,4,1,'INSERT',NULL,'2025-10-16 03:13:42'),(66,33,21,4,1,NULL,NULL,'2025-10-16 03:13:42'),(67,34,24,4,1,'INSERT',NULL,'2025-10-16 03:16:40'),(68,34,24,4,1,NULL,NULL,'2025-10-16 03:16:40'),(69,35,24,4,1,'INSERT',NULL,'2025-10-16 03:17:13'),(70,35,24,4,1,NULL,NULL,'2025-10-16 03:17:13'),(71,36,22,7,1,'INSERT',NULL,'2025-10-18 12:49:56'),(72,36,22,7,1,NULL,NULL,'2025-10-18 12:49:56'),(73,37,36,36,1,'INSERT',NULL,'2025-10-19 17:55:07'),(74,37,36,36,1,NULL,NULL,'2025-10-19 17:55:07'),(75,38,2,8,1,'INSERT',NULL,'2025-10-19 23:13:12'),(76,38,2,8,1,NULL,NULL,'2025-10-19 23:13:12'),(77,39,21,36,1,'INSERT',NULL,'2025-10-20 21:32:14'),(78,39,21,36,1,NULL,NULL,'2025-10-20 21:32:14'),(79,40,9,32,1,'INSERT',NULL,'2025-10-20 22:36:15'),(80,40,9,32,1,NULL,NULL,'2025-10-20 22:36:15'),(81,41,19,32,1,'INSERT',NULL,'2025-10-21 00:11:15'),(82,41,19,32,1,NULL,NULL,'2025-10-21 00:11:15'),(83,42,19,32,1,'INSERT',NULL,'2025-10-21 00:11:15'),(84,42,19,32,1,NULL,NULL,'2025-10-21 00:11:15'),(85,43,19,27,1,'INSERT',NULL,'2025-10-21 00:31:17'),(86,43,19,27,1,NULL,NULL,'2025-10-21 00:31:17'),(87,44,37,38,1,'INSERT',NULL,'2025-10-21 03:00:47'),(88,44,37,38,1,NULL,NULL,'2025-10-21 03:00:47'),(89,45,2,1,1,'INSERT',NULL,'2025-10-21 04:16:30'),(90,45,2,1,1,NULL,NULL,'2025-10-21 04:16:30'),(91,46,2,28,1,'INSERT',NULL,'2025-10-21 04:20:35'),(92,46,2,28,1,NULL,NULL,'2025-10-21 04:20:35'),(93,47,39,39,1,'INSERT',NULL,'2025-10-21 05:33:44'),(94,47,39,39,1,NULL,NULL,'2025-10-21 05:33:44'),(95,48,39,40,1,'INSERT',NULL,'2025-10-22 04:04:54'),(96,48,39,40,1,NULL,NULL,'2025-10-22 04:04:54');
/*!40000 ALTER TABLE `subscriptions_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_institutions`
--

DROP TABLE IF EXISTS `user_institutions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_institutions` (
  `id_user_institutions` int(11) NOT NULL AUTO_INCREMENT,
  `id_institution` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_rol` int(10) unsigned NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  PRIMARY KEY (`id_user_institutions`),
  KEY `id_institution` (`id_institution`),
  KEY `id_user` (`id_user`),
  KEY `id_rol` (`id_rol`),
  CONSTRAINT `user_institutions_ibfk_1` FOREIGN KEY (`id_institution`) REFERENCES `institutions` (`id_institution`),
  CONSTRAINT `user_institutions_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  CONSTRAINT `user_institutions_ibfk_3` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_institutions`
--

LOCK TABLES `user_institutions` WRITE;
/*!40000 ALTER TABLE `user_institutions` DISABLE KEYS */;
INSERT INTO `user_institutions` VALUES (1,1,2,3,1),(2,1,3,3,1),(3,2,4,2,1),(4,2,7,3,1),(5,1,8,3,1),(6,5,9,2,1),(9,6,12,3,1),(10,8,14,2,1),(11,11,15,2,1),(14,14,23,2,1),(15,15,24,2,1);
/*!40000 ALTER TABLE `user_institutions` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_user_institutions_insert` AFTER INSERT ON `user_institutions` FOR EACH ROW BEGIN
    INSERT INTO user_institutions_audit (
        id_user_institutions, id_institution, id_user, id_rol, status, action_type
    )
    VALUES (
        NEW.id_user_institutions, NEW.id_institution, NEW.id_user, NEW.id_rol, NEW.status, 'INSERT'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `after_user_institutions_update` AFTER UPDATE ON `user_institutions` FOR EACH ROW BEGIN
    INSERT INTO user_institutions_audit (
        id_user_institutions, id_institution, id_user, id_rol, status, action_type
    )
    VALUES (
        NEW.id_user_institutions, NEW.id_institution, NEW.id_user, NEW.id_rol, NEW.status, 'UPDATE'
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `user_institutions_audit`
--

DROP TABLE IF EXISTS `user_institutions_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_institutions_audit` (
  `audit_id` int(11) NOT NULL AUTO_INCREMENT,
  `action_type` varchar(10) DEFAULT NULL,
  `id_user_institutions` int(11) DEFAULT NULL,
  `id_institution` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_rol` int(10) unsigned DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `action_timestamp` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`audit_id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_institutions_audit`
--

LOCK TABLES `user_institutions_audit` WRITE;
/*!40000 ALTER TABLE `user_institutions_audit` DISABLE KEYS */;
INSERT INTO `user_institutions_audit` VALUES (1,'INSERT',1,1,2,2,1,'2025-06-30 02:23:52'),(2,'INSERT',2,1,3,3,1,'2025-06-30 02:27:04'),(3,'INSERT',3,2,4,2,1,'2025-06-30 21:32:06'),(4,'INSERT',4,2,7,3,1,'2025-06-30 21:52:30'),(5,'UPDATE',1,1,2,2,1,'2025-07-03 08:52:00'),(6,'UPDATE',1,1,2,2,1,'2025-07-03 08:52:55'),(7,'UPDATE',1,1,2,2,1,'2025-07-03 08:53:04'),(8,'UPDATE',1,1,2,3,1,'2025-07-03 08:54:02'),(9,'UPDATE',1,1,2,3,1,'2025-07-03 08:54:39'),(10,'UPDATE',1,1,2,3,1,'2025-07-03 08:54:45'),(11,'INSERT',5,1,8,3,1,'2025-07-04 17:42:54'),(12,'UPDATE',5,1,8,3,1,'2025-07-04 18:12:21'),(13,'UPDATE',5,1,8,3,1,'2025-07-05 04:54:47'),(14,'UPDATE',4,2,7,3,1,'2025-07-07 22:40:04'),(15,'UPDATE',4,2,7,3,1,'2025-07-07 22:41:06'),(16,'UPDATE',4,2,7,3,1,'2025-07-07 22:41:18'),(17,'UPDATE',1,1,2,3,1,'2025-07-08 18:10:44'),(18,'INSERT',6,5,9,2,1,'2025-07-09 04:35:06'),(19,'INSERT',7,1,10,3,1,'2025-07-09 18:44:41'),(20,'INSERT',9,6,12,3,1,'2025-07-09 18:59:39'),(21,'INSERT',10,8,14,2,1,'2025-07-10 00:44:12'),(22,'INSERT',11,11,15,2,1,'2025-08-31 22:16:27'),(23,'INSERT',12,1,16,1,1,'2025-10-03 00:36:30'),(24,'UPDATE',10,8,14,2,1,'2025-10-09 01:20:27'),(25,'UPDATE',5,1,8,3,1,'2025-10-14 02:08:44'),(26,'UPDATE',3,2,4,2,1,'2025-10-14 02:46:31'),(27,'INSERT',14,14,23,2,1,'2025-10-20 16:26:35'),(28,'INSERT',15,15,24,2,1,'2025-10-20 16:42:39'),(29,'INSERT',16,16,25,2,1,'2025-10-22 00:00:43');
/*!40000 ALTER TABLE `user_institutions_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `creation_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0.- deleted; 1.- active',
  `id_rol` int(11) NOT NULL,
  `must_change_password` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'superadmin@gmail.com','$2y$10$phm1XmzyO.w0gcIv9hmuFeOL03QNzyNHIt4dHMdZ6170HS2S4USR2',NULL,1,1,0),(2,'Cinthia','correoprueba2825@gmail.com','$2y$10$oteKh.Sj.J3f2A7WuZDdPOnL9qx0o1/zw8RH5gIkOniyXXrUZiO/i','2025-06-30',1,2,0),(3,NULL,'preceptor@gmail.com','$2y$10$iAWZ3My55yZLjSw1hRS.W.RMZz1C.Iez56efjyl99.X/eywRka6.a','2025-06-30',1,3,0),(4,'Fabian','prof.fabian.lopez@gmail.com','$2y$10$Jwx11Zv6ZI6/mZ2MGe/YX.9pnmasuc.RjgDltAXkgg8/CtzEK8YXO','2025-06-30',1,2,0),(7,'Fabian el preceptor','cebas29informatica@gmail.com','$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm','2025-06-30',1,3,0),(8,'Micaela','gmezale@gmail.com','$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe','2025-07-04',1,3,0),(9,NULL,'elizabethanahisierra@gmail.com','$2y$10$gXPl5kkJskP.TgOV0MLNsuuV.nwlHAzrp5dNKu7aNuqcTEsgyRwyi','2025-07-09',1,2,0),(12,'Beatriz','bea@gmail.com','$2y$10$AFtwwHG0T.lYQFoJcoFtDuS4PeRfrsYOvEY111o20X7xBG6s4742W','2025-07-09',1,3,0),(14,'Gonzalo','gonzalosierra1309@gmail.com','$2y$10$qfoduUS7MLaMYASnW7TQtuFM/VXypbf2Q4OlgptEuAKhP4mX/B8Mi','2025-07-10',1,2,0),(15,'Sin nombre','prueba2@gmail.com','$2y$10$AuGH5MXedMXufpewCobyr./gsyzyYSQMGNUh7XYPp3rFgc2UO1Vca','2025-08-31',1,2,1),(16,'Mauro Ramírez','mauroaramirez88@gmail.com','$2y$10$P9i1maBmX6SZWZiONflDyOQeUWxNP.Qljd2fX5Dho2bfF7/sygV36','2025-10-03',0,1,0),(22,'super','super@gmail.com','$2y$10$kMKNsLdM5RgbKopH/XwQQuS6zA0UFEWvQPuGn7qEsMSg6SWRlcK1K','2025-10-14',1,1,1),(23,'Sin nombre','prueba3@gmail.com','$2y$10$k6f/TtuUpkZRnJniX/Qq8.sxJOsOnjneWmBws1z78KdjDg/Lts8wm','2025-10-20',1,2,0),(24,'Sin nombre','prueba5@gmail.com','$2y$10$ckZgadqoRpJZepY.wbCg5eISzXS2r276Z1O6rVlcrB9jpPqHRTeT2','2025-10-20',1,2,1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER `before_insert_users` BEFORE INSERT ON `users` FOR EACH ROW BEGIN
    INSERT INTO users_audit (action_type, id_user, name, email, password, creation_date, status)
    VALUES ('INSERT', NEW.id_user, NEW.name, NEW.email, NEW.password, NEW.creation_date, NEW.status);
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER `after_user_insert` AFTER INSERT ON `users` FOR EACH ROW BEGIN
    INSERT INTO users_audit (id_user, name, email, password, creation_date, status, action_type)
    VALUES (NEW.id_user,NEW.name, NEW.email, NEW.password, NEW.creation_date, NEW.status, 'INSERT');
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER `before_update_users` BEFORE UPDATE ON `users` FOR EACH ROW BEGIN
    INSERT INTO users_audit (action_type, id_user, name, email, password, creation_date, status)
    VALUES ('UPDATE', OLD.id_user, OLD.name, OLD.email, OLD.password, OLD.creation_date, OLD.status);
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`copuser`@`%`*/ /*!50003 TRIGGER `after_user_update` AFTER UPDATE ON `users` FOR EACH ROW BEGIN
    INSERT INTO users_audit (id_user, name, email, password, creation_date, status, action_type)
    VALUES (NEW.id_user, NEW.name, NEW.email, NEW.password, NEW.creation_date, NEW.status, 'UPDATE');
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `users_audit`
--

DROP TABLE IF EXISTS `users_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_audit` (
  `audit_id` int(11) NOT NULL AUTO_INCREMENT,
  `action_type` varchar(10) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `name` varchar(45) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `creation_date` datetime DEFAULT NULL,
  `action_timestamp` datetime DEFAULT CURRENT_TIMESTAMP,
  `email` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`audit_id`)
) ENGINE=InnoDB AUTO_INCREMENT=199 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_audit`
--

LOCK TABLES `users_audit` WRITE;
/*!40000 ALTER TABLE `users_audit` DISABLE KEYS */;
INSERT INTO `users_audit` VALUES (1,'INSERT',0,NULL,NULL,'$2y$10$phm1XmzyO.w0gcIv9hmuFeOL03QNzyNHIt4dHMdZ6170HS2S4USR2',NULL,NULL,'2025-06-30 02:14:46','superadmin@gmail.com',1),(2,'INSERT',1,NULL,NULL,'$2y$10$phm1XmzyO.w0gcIv9hmuFeOL03QNzyNHIt4dHMdZ6170HS2S4USR2',NULL,NULL,'2025-06-30 02:14:46','superadmin@gmail.com',1),(3,'INSERT',0,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-06-30 02:23:52','correoprueba2825@gmail.com',1),(4,'INSERT',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-06-30 02:23:52','correoprueba2825@gmail.com',1),(5,'INSERT',0,NULL,NULL,'$2y$10$iAWZ3My55yZLjSw1hRS.W.RMZz1C.Iez56efjyl99.X/eywRka6.a',NULL,'2025-06-30 00:00:00','2025-06-30 02:27:04','preceptor@gmail.com',1),(6,'INSERT',3,NULL,NULL,'$2y$10$iAWZ3My55yZLjSw1hRS.W.RMZz1C.Iez56efjyl99.X/eywRka6.a',NULL,'2025-06-30 00:00:00','2025-06-30 02:27:04','preceptor@gmail.com',1),(7,'INSERT',0,NULL,NULL,'$2y$10$Jwx11Zv6ZI6/mZ2MGe/YX.9pnmasuc.RjgDltAXkgg8/CtzEK8YXO',NULL,'2025-06-30 00:00:00','2025-06-30 21:32:06','prof.fabian.lopez@gmail.com',1),(8,'INSERT',4,NULL,NULL,'$2y$10$Jwx11Zv6ZI6/mZ2MGe/YX.9pnmasuc.RjgDltAXkgg8/CtzEK8YXO',NULL,'2025-06-30 00:00:00','2025-06-30 21:32:06','prof.fabian.lopez@gmail.com',1),(11,'INSERT',0,NULL,NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-06-30 21:52:30','cebas29informatica@gmail.com',1),(12,'INSERT',7,NULL,NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-06-30 21:52:30','cebas29informatica@gmail.com',1),(13,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:51:48','correoprueba2825@gmail.com',1),(14,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:51:48','correoprueba2825@gmail.com',0),(15,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:51:52','correoprueba2825@gmail.com',0),(16,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:51:52','correoprueba2825@gmail.com',1),(17,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:52:00','correoprueba2825@gmail.com',1),(18,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:52:00','correoprueba2825@gmail.co',0),(19,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:52:55','correoprueba2825@gmail.co',0),(20,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:52:55','correoprueba2825@gmail.com',0),(21,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:53:04','correoprueba2825@gmail.com',0),(22,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:53:04','correoprueba2825@gmail.com',0),(23,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:53:07','correoprueba2825@gmail.com',0),(24,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:53:07','correoprueba2825@gmail.com',1),(25,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:53:47','correoprueba2825@gmail.com',1),(26,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:53:47','correoprueba2825@gmail.com',0),(27,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:53:49','correoprueba2825@gmail.com',0),(28,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:53:49','correoprueba2825@gmail.com',1),(29,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:54:02','correoprueba2825@gmail.com',1),(30,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:54:02','correoprueba2825@gmail.co',0),(31,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:54:39','correoprueba2825@gmail.co',0),(32,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:54:39','correoprueba2825@gmail.com',0),(33,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:54:45','correoprueba2825@gmail.com',0),(34,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:54:45','correoprueba2825@gmail.com',0),(35,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:54:48','correoprueba2825@gmail.com',0),(36,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-03 08:54:48','correoprueba2825@gmail.com',1),(37,'INSERT',0,'Micaela',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-04 17:42:54','gmezale@gmail.com',1),(38,'INSERT',8,'Micaela',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-04 17:42:54','gmezale@gmail.com',1),(39,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-04 17:51:57','correoprueba2825@gmail.com',1),(40,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-04 17:51:57','correoprueba2825@gmail.com',0),(41,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-04 17:52:28','correoprueba2825@gmail.com',0),(42,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-04 17:52:28','correoprueba2825@gmail.com',1),(43,'UPDATE',8,'Micaela',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-04 18:12:21','gmezale@gmail.com',1),(44,'UPDATE',8,'Micaela Alejandra',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-04 18:12:21','gmezale@gmail.com',0),(45,'UPDATE',8,'Micaela Alejandra',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-05 04:54:47','gmezale@gmail.com',0),(46,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-05 04:54:47','gmezale@gmail.com',0),(47,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-05 13:52:13','gmezale@gmail.com',0),(48,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-05 13:52:13','gmezale@gmail.com',1),(49,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-05 13:52:43','gmezale@gmail.com',1),(50,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-05 13:52:43','gmezale@gmail.com',0),(51,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-05 13:52:51','gmezale@gmail.com',0),(52,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-05 13:52:51','gmezale@gmail.com',1),(53,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-05 14:16:06','correoprueba2825@gmail.com',1),(54,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-05 14:16:06','correoprueba2825@gmail.com',1),(55,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-07 20:59:46','gmezale@gmail.com',1),(56,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-07 20:59:46','gmezale@gmail.com',0),(57,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-07 20:59:49','gmezale@gmail.com',0),(58,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-07-07 20:59:49','gmezale@gmail.com',1),(59,'UPDATE',7,NULL,NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:40:04','cebas29informatica@gmail.com',1),(60,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:40:04','cebas29informatica@gmail.com',0),(61,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:41:01','cebas29informatica@gmail.com',0),(62,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:41:01','cebas29informatica@gmail.com',1),(63,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:41:06','cebas29informatica@gmail.com',1),(64,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:41:06','cebas29informatica@gmail.com',0),(65,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:41:18','cebas29informatica@gmail.com',0),(66,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:41:18','cebas29informatica@gmail.com',0),(67,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:41:25','cebas29informatica@gmail.com',0),(68,'UPDATE',7,'Fabian el preceptor',NULL,'$2y$10$aZwN.fW.7UWYm.EWgRfyBuPtNZ4X3dPi72xWHVUQoXtZOmftZEOnm',NULL,'2025-06-30 00:00:00','2025-07-07 22:41:25','cebas29informatica@gmail.com',1),(69,'UPDATE',2,NULL,NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-08 18:10:44','correoprueba2825@gmail.com',1),(70,'UPDATE',2,'Cinthia',NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-08 18:10:44','correoprueba2825@gmail.com',0),(71,'UPDATE',2,'Cinthia',NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-08 18:15:25','correoprueba2825@gmail.com',0),(72,'UPDATE',2,'Cinthia',NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-08 18:15:25','correoprueba2825@gmail.com',1),(73,'UPDATE',2,'Cinthia',NULL,'$2y$10$b0OJOp3I5xHTE2WSXxdcDOn1JHzHHqJkYerzeqArQcvx6rdbktPMO',NULL,'2025-06-30 00:00:00','2025-07-08 23:45:53','correoprueba2825@gmail.com',1),(74,'UPDATE',2,'Cinthia',NULL,'$2y$10$ie.v2Ur1HAY0eFpf.Jb3EOGQtEkMu9RakwPP8mqbK9pcOyEgDAk5i',NULL,'2025-06-30 00:00:00','2025-07-08 23:45:53','correoprueba2825@gmail.com',1),(75,'UPDATE',2,'Cinthia',NULL,'$2y$10$ie.v2Ur1HAY0eFpf.Jb3EOGQtEkMu9RakwPP8mqbK9pcOyEgDAk5i',NULL,'2025-06-30 00:00:00','2025-07-08 23:49:21','correoprueba2825@gmail.com',1),(76,'UPDATE',2,'Cinthia',NULL,'$2y$10$pJpK9glSRV19MbQXtr.QzuP2M7bbIgBvUm5dxCk/QsxiV03ml2Fq6',NULL,'2025-06-30 00:00:00','2025-07-08 23:49:21','correoprueba2825@gmail.com',1),(77,'UPDATE',2,'Cinthia',NULL,'$2y$10$pJpK9glSRV19MbQXtr.QzuP2M7bbIgBvUm5dxCk/QsxiV03ml2Fq6',NULL,'2025-06-30 00:00:00','2025-07-09 03:26:12','correoprueba2825@gmail.com',1),(78,'UPDATE',2,'Cinthia',NULL,'$2y$10$E5KOwJu3z5RHvPPbzO8vF.vY1aWkzTA0B3jjkjJ109VRKEwWjq8vG',NULL,'2025-06-30 00:00:00','2025-07-09 03:26:12','correoprueba2825@gmail.com',1),(79,'UPDATE',2,'Cinthia',NULL,'$2y$10$E5KOwJu3z5RHvPPbzO8vF.vY1aWkzTA0B3jjkjJ109VRKEwWjq8vG',NULL,'2025-06-30 00:00:00','2025-07-09 04:10:24','correoprueba2825@gmail.com',1),(80,'UPDATE',2,'Cinthia',NULL,'$2y$10$Ae7q6UEygujYlYzm529Em.t0st.1771/zzFbZn.FI7mLhCXJFc3Z2',NULL,'2025-06-30 00:00:00','2025-07-09 04:10:24','correoprueba2825@gmail.com',1),(81,'UPDATE',2,'Cinthia',NULL,'$2y$10$Ae7q6UEygujYlYzm529Em.t0st.1771/zzFbZn.FI7mLhCXJFc3Z2',NULL,'2025-06-30 00:00:00','2025-07-09 04:10:25','correoprueba2825@gmail.com',1),(82,'UPDATE',2,'Cinthia',NULL,'$2y$10$Ae7q6UEygujYlYzm529Em.t0st.1771/zzFbZn.FI7mLhCXJFc3Z2',NULL,'2025-06-30 00:00:00','2025-07-09 04:10:25','correoprueba2825@gmail.com',1),(83,'UPDATE',2,'Cinthia',NULL,'$2y$10$Ae7q6UEygujYlYzm529Em.t0st.1771/zzFbZn.FI7mLhCXJFc3Z2',NULL,'2025-06-30 00:00:00','2025-07-09 04:15:46','correoprueba2825@gmail.com',1),(84,'UPDATE',2,'Cinthia',NULL,'$2y$10$bKsTnDrwNJNyGejlKpVjtOpIDVp9rYhWA17c9.hqllxD9rC7bD1ii',NULL,'2025-06-30 00:00:00','2025-07-09 04:15:46','correoprueba2825@gmail.com',1),(85,'UPDATE',2,'Cinthia',NULL,'$2y$10$bKsTnDrwNJNyGejlKpVjtOpIDVp9rYhWA17c9.hqllxD9rC7bD1ii',NULL,'2025-06-30 00:00:00','2025-07-09 04:15:47','correoprueba2825@gmail.com',1),(86,'UPDATE',2,'Cinthia',NULL,'$2y$10$bKsTnDrwNJNyGejlKpVjtOpIDVp9rYhWA17c9.hqllxD9rC7bD1ii',NULL,'2025-06-30 00:00:00','2025-07-09 04:15:47','correoprueba2825@gmail.com',1),(87,'UPDATE',2,'Cinthia',NULL,'$2y$10$bKsTnDrwNJNyGejlKpVjtOpIDVp9rYhWA17c9.hqllxD9rC7bD1ii',NULL,'2025-06-30 00:00:00','2025-07-09 04:22:24','correoprueba2825@gmail.com',1),(88,'UPDATE',2,'Cinthia',NULL,'$2y$10$j4nfHuI7QZoh2vWQcSydtukBCCN6oOSraF.ipp.ZYA9q5RRT8AYCa',NULL,'2025-06-30 00:00:00','2025-07-09 04:22:24','correoprueba2825@gmail.com',1),(89,'UPDATE',2,'Cinthia',NULL,'$2y$10$j4nfHuI7QZoh2vWQcSydtukBCCN6oOSraF.ipp.ZYA9q5RRT8AYCa',NULL,'2025-06-30 00:00:00','2025-07-09 04:22:25','correoprueba2825@gmail.com',1),(90,'UPDATE',2,'Cinthia',NULL,'$2y$10$j4nfHuI7QZoh2vWQcSydtukBCCN6oOSraF.ipp.ZYA9q5RRT8AYCa',NULL,'2025-06-30 00:00:00','2025-07-09 04:22:25','correoprueba2825@gmail.com',1),(91,'INSERT',0,NULL,NULL,'$2y$10$VJfqlxfodbttY3426x8Do.Zz0IOgbVBO/tZbNeRLDE2zP1JOZNUy6',NULL,'2025-07-09 00:00:00','2025-07-09 04:35:06','elizabethanahisierra@gmail.com',1),(92,'INSERT',9,NULL,NULL,'$2y$10$VJfqlxfodbttY3426x8Do.Zz0IOgbVBO/tZbNeRLDE2zP1JOZNUy6',NULL,'2025-07-09 00:00:00','2025-07-09 04:35:06','elizabethanahisierra@gmail.com',1),(93,'UPDATE',9,NULL,NULL,'$2y$10$VJfqlxfodbttY3426x8Do.Zz0IOgbVBO/tZbNeRLDE2zP1JOZNUy6',NULL,'2025-07-09 00:00:00','2025-07-09 04:36:58','elizabethanahisierra@gmail.com',1),(94,'UPDATE',9,NULL,NULL,'$2y$10$BqVDxMS7wVAXrTBiBFAkOuUTBP0I72Az7PFJlfhBbZ0BS5LRB4am.',NULL,'2025-07-09 00:00:00','2025-07-09 04:36:58','elizabethanahisierra@gmail.com',1),(95,'UPDATE',9,NULL,NULL,'$2y$10$BqVDxMS7wVAXrTBiBFAkOuUTBP0I72Az7PFJlfhBbZ0BS5LRB4am.',NULL,'2025-07-09 00:00:00','2025-07-09 04:36:59','elizabethanahisierra@gmail.com',1),(96,'UPDATE',9,NULL,NULL,'$2y$10$BqVDxMS7wVAXrTBiBFAkOuUTBP0I72Az7PFJlfhBbZ0BS5LRB4am.',NULL,'2025-07-09 00:00:00','2025-07-09 04:36:59','elizabethanahisierra@gmail.com',1),(97,'UPDATE',9,NULL,NULL,'$2y$10$BqVDxMS7wVAXrTBiBFAkOuUTBP0I72Az7PFJlfhBbZ0BS5LRB4am.',NULL,'2025-07-09 00:00:00','2025-07-09 04:37:29','elizabethanahisierra@gmail.com',1),(98,'UPDATE',9,NULL,NULL,'$2y$10$gXPl5kkJskP.TgOV0MLNsuuV.nwlHAzrp5dNKu7aNuqcTEsgyRwyi',NULL,'2025-07-09 00:00:00','2025-07-09 04:37:29','elizabethanahisierra@gmail.com',1),(99,'UPDATE',9,NULL,NULL,'$2y$10$gXPl5kkJskP.TgOV0MLNsuuV.nwlHAzrp5dNKu7aNuqcTEsgyRwyi',NULL,'2025-07-09 00:00:00','2025-07-09 04:37:30','elizabethanahisierra@gmail.com',1),(100,'UPDATE',9,NULL,NULL,'$2y$10$gXPl5kkJskP.TgOV0MLNsuuV.nwlHAzrp5dNKu7aNuqcTEsgyRwyi',NULL,'2025-07-09 00:00:00','2025-07-09 04:37:30','elizabethanahisierra@gmail.com',1),(101,'UPDATE',2,'Cinthia',NULL,'$2y$10$j4nfHuI7QZoh2vWQcSydtukBCCN6oOSraF.ipp.ZYA9q5RRT8AYCa',NULL,'2025-06-30 00:00:00','2025-07-09 18:27:44','correoprueba2825@gmail.com',1),(102,'UPDATE',2,'Cinthia',NULL,'$2y$10$QJZjVh6P62FYQk0tE2l4L.igDdM09hYZPBnXwmyHNPRGdkJI0ROtu',NULL,'2025-06-30 00:00:00','2025-07-09 18:27:44','correoprueba2825@gmail.com',1),(103,'UPDATE',2,'Cinthia',NULL,'$2y$10$QJZjVh6P62FYQk0tE2l4L.igDdM09hYZPBnXwmyHNPRGdkJI0ROtu',NULL,'2025-06-30 00:00:00','2025-07-09 18:27:45','correoprueba2825@gmail.com',1),(104,'UPDATE',2,'Cinthia',NULL,'$2y$10$QJZjVh6P62FYQk0tE2l4L.igDdM09hYZPBnXwmyHNPRGdkJI0ROtu',NULL,'2025-06-30 00:00:00','2025-07-09 18:27:45','correoprueba2825@gmail.com',1),(105,'UPDATE',2,'Cinthia',NULL,'$2y$10$QJZjVh6P62FYQk0tE2l4L.igDdM09hYZPBnXwmyHNPRGdkJI0ROtu',NULL,'2025-06-30 00:00:00','2025-07-09 18:27:50','correoprueba2825@gmail.com',1),(106,'UPDATE',2,'Cinthia',NULL,'$2y$10$FdDpS.a0em4kTGYQT9q1bO/rI/5LDSMzA/Z45TSfiKxJFPXeNWOlW',NULL,'2025-06-30 00:00:00','2025-07-09 18:27:50','correoprueba2825@gmail.com',1),(107,'UPDATE',2,'Cinthia',NULL,'$2y$10$FdDpS.a0em4kTGYQT9q1bO/rI/5LDSMzA/Z45TSfiKxJFPXeNWOlW',NULL,'2025-06-30 00:00:00','2025-07-09 18:27:51','correoprueba2825@gmail.com',1),(108,'UPDATE',2,'Cinthia',NULL,'$2y$10$FdDpS.a0em4kTGYQT9q1bO/rI/5LDSMzA/Z45TSfiKxJFPXeNWOlW',NULL,'2025-06-30 00:00:00','2025-07-09 18:27:51','correoprueba2825@gmail.com',1),(109,'UPDATE',2,'Cinthia',NULL,'$2y$10$FdDpS.a0em4kTGYQT9q1bO/rI/5LDSMzA/Z45TSfiKxJFPXeNWOlW',NULL,'2025-06-30 00:00:00','2025-07-09 18:28:29','correoprueba2825@gmail.com',1),(110,'UPDATE',2,'Cinthia',NULL,'$2y$10$oteKh.Sj.J3f2A7WuZDdPOnL9qx0o1/zw8RH5gIkOniyXXrUZiO/i',NULL,'2025-06-30 00:00:00','2025-07-09 18:28:29','correoprueba2825@gmail.com',1),(111,'UPDATE',2,'Cinthia',NULL,'$2y$10$oteKh.Sj.J3f2A7WuZDdPOnL9qx0o1/zw8RH5gIkOniyXXrUZiO/i',NULL,'2025-06-30 00:00:00','2025-07-09 18:28:30','correoprueba2825@gmail.com',1),(112,'UPDATE',2,'Cinthia',NULL,'$2y$10$oteKh.Sj.J3f2A7WuZDdPOnL9qx0o1/zw8RH5gIkOniyXXrUZiO/i',NULL,'2025-06-30 00:00:00','2025-07-09 18:28:30','correoprueba2825@gmail.com',1),(113,'INSERT',0,'Beatriz',NULL,'$2y$10$5POauYqY6/AsQs4v7t4l7OvP11bbZY1wSA5GWW97fZ4DzPM4NzQHO',NULL,'2025-07-09 00:00:00','2025-07-09 18:44:41','bea@gmail.com',1),(114,'INSERT',10,'Beatriz',NULL,'$2y$10$5POauYqY6/AsQs4v7t4l7OvP11bbZY1wSA5GWW97fZ4DzPM4NzQHO',NULL,'2025-07-09 00:00:00','2025-07-09 18:44:41','bea@gmail.com',1),(117,'INSERT',0,'Beatriz',NULL,'$2y$10$S2J2LLAnFK3Q4RZ7SnLkhOFbPkC13MdJyoCU6MQRh/rxhzedaKnyq',NULL,'2025-07-09 00:00:00','2025-07-09 18:59:39','bea@gmail.com',1),(118,'INSERT',12,'Beatriz',NULL,'$2y$10$S2J2LLAnFK3Q4RZ7SnLkhOFbPkC13MdJyoCU6MQRh/rxhzedaKnyq',NULL,'2025-07-09 00:00:00','2025-07-09 18:59:39','bea@gmail.com',1),(119,'UPDATE',12,'Beatriz',NULL,'$2y$10$S2J2LLAnFK3Q4RZ7SnLkhOFbPkC13MdJyoCU6MQRh/rxhzedaKnyq',NULL,'2025-07-09 00:00:00','2025-07-09 19:06:41','bea@gmail.com',1),(120,'UPDATE',12,'Beatriz',NULL,'$2y$10$Wwuyt1/ekkJEn8neuBf7aO6kVtp7O7og9sjO8ZHrx8awx1abCuaH2',NULL,'2025-07-09 00:00:00','2025-07-09 19:06:41','bea@gmail.com',1),(121,'UPDATE',12,'Beatriz',NULL,'$2y$10$Wwuyt1/ekkJEn8neuBf7aO6kVtp7O7og9sjO8ZHrx8awx1abCuaH2',NULL,'2025-07-09 00:00:00','2025-07-09 19:06:42','bea@gmail.com',1),(122,'UPDATE',12,'Beatriz',NULL,'$2y$10$Wwuyt1/ekkJEn8neuBf7aO6kVtp7O7og9sjO8ZHrx8awx1abCuaH2',NULL,'2025-07-09 00:00:00','2025-07-09 19:06:42','bea@gmail.com',1),(123,'UPDATE',12,'Beatriz',NULL,'$2y$10$Wwuyt1/ekkJEn8neuBf7aO6kVtp7O7og9sjO8ZHrx8awx1abCuaH2',NULL,'2025-07-09 00:00:00','2025-07-09 19:06:45','bea@gmail.com',1),(124,'UPDATE',12,'Beatriz',NULL,'$2y$10$ifEI8BJaLGhAr3tV3pFg2u1ac4SRgq9UIii/a6RAggTfTEEYOXciO',NULL,'2025-07-09 00:00:00','2025-07-09 19:06:45','bea@gmail.com',1),(125,'UPDATE',12,'Beatriz',NULL,'$2y$10$ifEI8BJaLGhAr3tV3pFg2u1ac4SRgq9UIii/a6RAggTfTEEYOXciO',NULL,'2025-07-09 00:00:00','2025-07-09 19:06:46','bea@gmail.com',1),(126,'UPDATE',12,'Beatriz',NULL,'$2y$10$ifEI8BJaLGhAr3tV3pFg2u1ac4SRgq9UIii/a6RAggTfTEEYOXciO',NULL,'2025-07-09 00:00:00','2025-07-09 19:06:46','bea@gmail.com',1),(128,'INSERT',0,'',NULL,'$2y$10$2rvZ2AilKfBH4JtY2sBV4.K/BGslkNK1vExoM.6yOETsFY5dpw4Ci',NULL,'2025-07-10 00:00:00','2025-07-10 00:44:12','gonzalosierra1309@gmail.com',1),(129,'INSERT',14,'',NULL,'$2y$10$2rvZ2AilKfBH4JtY2sBV4.K/BGslkNK1vExoM.6yOETsFY5dpw4Ci',NULL,'2025-07-10 00:00:00','2025-07-10 00:44:12','gonzalosierra1309@gmail.com',1),(130,'UPDATE',14,'',NULL,'$2y$10$2rvZ2AilKfBH4JtY2sBV4.K/BGslkNK1vExoM.6yOETsFY5dpw4Ci',NULL,'2025-07-10 00:00:00','2025-07-10 00:44:56','gonzalosierra1309@gmail.com',1),(131,'UPDATE',14,'',NULL,'$2y$10$bIlyXcgVtNW/42fRv7og4ON77Vko/4geR3VJEj3jY3BdjRUS.CJta',NULL,'2025-07-10 00:00:00','2025-07-10 00:44:56','gonzalosierra1309@gmail.com',1),(132,'UPDATE',14,'',NULL,'$2y$10$bIlyXcgVtNW/42fRv7og4ON77Vko/4geR3VJEj3jY3BdjRUS.CJta',NULL,'2025-07-10 00:00:00','2025-07-10 00:44:57','gonzalosierra1309@gmail.com',1),(133,'UPDATE',14,'',NULL,'$2y$10$bIlyXcgVtNW/42fRv7og4ON77Vko/4geR3VJEj3jY3BdjRUS.CJta',NULL,'2025-07-10 00:00:00','2025-07-10 00:44:57','gonzalosierra1309@gmail.com',1),(134,'UPDATE',2,'Cinthia',NULL,'$2y$10$oteKh.Sj.J3f2A7WuZDdPOnL9qx0o1/zw8RH5gIkOniyXXrUZiO/i',NULL,'2025-06-30 00:00:00','2025-07-11 00:02:09','correoprueba2825@gmail.com',1),(135,'UPDATE',2,'Cinthia',NULL,'$2y$10$oteKh.Sj.J3f2A7WuZDdPOnL9qx0o1/zw8RH5gIkOniyXXrUZiO/i',NULL,'2025-06-30 00:00:00','2025-07-11 00:02:09','correoprueba2825@gmail.com',0),(136,'UPDATE',2,'Cinthia',NULL,'$2y$10$oteKh.Sj.J3f2A7WuZDdPOnL9qx0o1/zw8RH5gIkOniyXXrUZiO/i',NULL,'2025-06-30 00:00:00','2025-07-11 00:08:01','correoprueba2825@gmail.com',0),(137,'UPDATE',2,'Cinthia',NULL,'$2y$10$oteKh.Sj.J3f2A7WuZDdPOnL9qx0o1/zw8RH5gIkOniyXXrUZiO/i',NULL,'2025-06-30 00:00:00','2025-07-11 00:08:01','correoprueba2825@gmail.com',1),(138,'UPDATE',14,'',NULL,'$2y$10$bIlyXcgVtNW/42fRv7og4ON77Vko/4geR3VJEj3jY3BdjRUS.CJta',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:19','gonzalosierra1309@gmail.com',1),(139,'UPDATE',14,'',NULL,'$2y$10$Vn/yusPF7jNsPrSyM5xjdevr1cCX2HyWLQyWWjb/vsquwpqdeDtRO',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:19','gonzalosierra1309@gmail.com',1),(140,'UPDATE',14,'',NULL,'$2y$10$Vn/yusPF7jNsPrSyM5xjdevr1cCX2HyWLQyWWjb/vsquwpqdeDtRO',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:20','gonzalosierra1309@gmail.com',1),(141,'UPDATE',14,'',NULL,'$2y$10$Vn/yusPF7jNsPrSyM5xjdevr1cCX2HyWLQyWWjb/vsquwpqdeDtRO',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:20','gonzalosierra1309@gmail.com',1),(142,'UPDATE',14,'',NULL,'$2y$10$Vn/yusPF7jNsPrSyM5xjdevr1cCX2HyWLQyWWjb/vsquwpqdeDtRO',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:22','gonzalosierra1309@gmail.com',1),(143,'UPDATE',14,'',NULL,'$2y$10$dPGSpoDFssdZpHq.t.M.AOIueocqokjVMkNdx5fHm7QGfbLRjlrKq',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:22','gonzalosierra1309@gmail.com',1),(144,'UPDATE',14,'',NULL,'$2y$10$dPGSpoDFssdZpHq.t.M.AOIueocqokjVMkNdx5fHm7QGfbLRjlrKq',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:23','gonzalosierra1309@gmail.com',1),(145,'UPDATE',14,'',NULL,'$2y$10$dPGSpoDFssdZpHq.t.M.AOIueocqokjVMkNdx5fHm7QGfbLRjlrKq',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:23','gonzalosierra1309@gmail.com',1),(146,'UPDATE',14,'',NULL,'$2y$10$dPGSpoDFssdZpHq.t.M.AOIueocqokjVMkNdx5fHm7QGfbLRjlrKq',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:45','gonzalosierra1309@gmail.com',1),(147,'UPDATE',14,'',NULL,'$2y$10$qfoduUS7MLaMYASnW7TQtuFM/VXypbf2Q4OlgptEuAKhP4mX/B8Mi',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:45','gonzalosierra1309@gmail.com',1),(148,'UPDATE',14,'',NULL,'$2y$10$qfoduUS7MLaMYASnW7TQtuFM/VXypbf2Q4OlgptEuAKhP4mX/B8Mi',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:46','gonzalosierra1309@gmail.com',1),(149,'UPDATE',14,'',NULL,'$2y$10$qfoduUS7MLaMYASnW7TQtuFM/VXypbf2Q4OlgptEuAKhP4mX/B8Mi',NULL,'2025-07-10 00:00:00','2025-07-17 15:27:46','gonzalosierra1309@gmail.com',1),(150,'INSERT',0,'Sin nombre',NULL,'$2y$10$AuGH5MXedMXufpewCobyr./gsyzyYSQMGNUh7XYPp3rFgc2UO1Vca',NULL,'2025-08-31 00:00:00','2025-08-31 22:16:27','prueba2@gmail.com',1),(151,'INSERT',15,'Sin nombre',NULL,'$2y$10$AuGH5MXedMXufpewCobyr./gsyzyYSQMGNUh7XYPp3rFgc2UO1Vca',NULL,'2025-08-31 00:00:00','2025-08-31 22:16:27','prueba2@gmail.com',1),(152,'INSERT',0,'Mauro Ramírez',NULL,'$2y$10$BE15v0vsQwY2.ahz1/AtJOrxFNNLmMwjLOuHX7IzzqG3YpcHiJCyG',NULL,'2025-10-03 00:00:00','2025-10-03 00:36:30','mauroaramirez88@gmail.com',1),(153,'INSERT',16,'Mauro Ramírez',NULL,'$2y$10$BE15v0vsQwY2.ahz1/AtJOrxFNNLmMwjLOuHX7IzzqG3YpcHiJCyG',NULL,'2025-10-03 00:00:00','2025-10-03 00:36:30','mauroaramirez88@gmail.com',1),(154,'UPDATE',16,'Mauro Ramírez',NULL,'$2y$10$BE15v0vsQwY2.ahz1/AtJOrxFNNLmMwjLOuHX7IzzqG3YpcHiJCyG',NULL,'2025-10-03 00:00:00','2025-10-03 00:38:00','mauroaramirez88@gmail.com',1),(155,'UPDATE',16,'Mauro Ramírez',NULL,'$2y$10$P9i1maBmX6SZWZiONflDyOQeUWxNP.Qljd2fX5Dho2bfF7/sygV36',NULL,'2025-10-03 00:00:00','2025-10-03 00:38:00','mauroaramirez88@gmail.com',1),(156,'UPDATE',16,'Mauro Ramírez',NULL,'$2y$10$P9i1maBmX6SZWZiONflDyOQeUWxNP.Qljd2fX5Dho2bfF7/sygV36',NULL,'2025-10-03 00:00:00','2025-10-03 00:38:00','mauroaramirez88@gmail.com',1),(157,'UPDATE',16,'Mauro Ramírez',NULL,'$2y$10$P9i1maBmX6SZWZiONflDyOQeUWxNP.Qljd2fX5Dho2bfF7/sygV36',NULL,'2025-10-03 00:00:00','2025-10-03 00:38:00','mauroaramirez88@gmail.com',1),(159,'UPDATE',14,'',NULL,'$2y$10$qfoduUS7MLaMYASnW7TQtuFM/VXypbf2Q4OlgptEuAKhP4mX/B8Mi',NULL,'2025-07-10 00:00:00','2025-10-09 01:20:27','gonzalosierra1309@gmail.com',1),(160,'UPDATE',14,'Gonzalo',NULL,'$2y$10$qfoduUS7MLaMYASnW7TQtuFM/VXypbf2Q4OlgptEuAKhP4mX/B8Mi',NULL,'2025-07-10 00:00:00','2025-10-09 01:20:27','gonzalosierra1309@gmail.com',1),(161,'UPDATE',16,'Mauro Ramírez',NULL,'$2y$10$P9i1maBmX6SZWZiONflDyOQeUWxNP.Qljd2fX5Dho2bfF7/sygV36',NULL,'2025-10-03 00:00:00','2025-10-13 21:56:07','mauroaramirez88@gmail.com',1),(162,'UPDATE',16,'Mauro Ramírez',NULL,'$2y$10$P9i1maBmX6SZWZiONflDyOQeUWxNP.Qljd2fX5Dho2bfF7/sygV36',NULL,'2025-10-03 00:00:00','2025-10-13 21:56:07','mauroaramirez88@gmail.com',0),(165,'UPDATE',12,'Beatriz',NULL,'$2y$10$ifEI8BJaLGhAr3tV3pFg2u1ac4SRgq9UIii/a6RAggTfTEEYOXciO',NULL,'2025-07-09 00:00:00','2025-10-13 23:05:57','bea@gmail.com',1),(166,'UPDATE',12,'Beatriz',NULL,'$2y$10$J6.2RdthFqTSFP0ZK6nnjuZ.JQp.tUTNEBYpysMZRxvMgYnEGm.Le',NULL,'2025-07-09 00:00:00','2025-10-13 23:05:57','bea@gmail.com',1),(167,'UPDATE',12,'Beatriz',NULL,'$2y$10$J6.2RdthFqTSFP0ZK6nnjuZ.JQp.tUTNEBYpysMZRxvMgYnEGm.Le',NULL,'2025-07-09 00:00:00','2025-10-13 23:05:58','bea@gmail.com',1),(168,'UPDATE',12,'Beatriz',NULL,'$2y$10$J6.2RdthFqTSFP0ZK6nnjuZ.JQp.tUTNEBYpysMZRxvMgYnEGm.Le',NULL,'2025-07-09 00:00:00','2025-10-13 23:05:58','bea@gmail.com',1),(169,'UPDATE',12,'Beatriz',NULL,'$2y$10$J6.2RdthFqTSFP0ZK6nnjuZ.JQp.tUTNEBYpysMZRxvMgYnEGm.Le',NULL,'2025-07-09 00:00:00','2025-10-13 23:06:00','bea@gmail.com',1),(170,'UPDATE',12,'Beatriz',NULL,'$2y$10$oqusJwAfPZyP7GODWjz7.O81EDcRQJxyLlK59AetWhlIsI6nvKLGe',NULL,'2025-07-09 00:00:00','2025-10-13 23:06:00','bea@gmail.com',1),(171,'UPDATE',12,'Beatriz',NULL,'$2y$10$oqusJwAfPZyP7GODWjz7.O81EDcRQJxyLlK59AetWhlIsI6nvKLGe',NULL,'2025-07-09 00:00:00','2025-10-13 23:06:01','bea@gmail.com',1),(172,'UPDATE',12,'Beatriz',NULL,'$2y$10$oqusJwAfPZyP7GODWjz7.O81EDcRQJxyLlK59AetWhlIsI6nvKLGe',NULL,'2025-07-09 00:00:00','2025-10-13 23:06:01','bea@gmail.com',1),(173,'UPDATE',12,'Beatriz',NULL,'$2y$10$oqusJwAfPZyP7GODWjz7.O81EDcRQJxyLlK59AetWhlIsI6nvKLGe',NULL,'2025-07-09 00:00:00','2025-10-13 23:07:23','bea@gmail.com',1),(174,'UPDATE',12,'Beatriz',NULL,'$2y$10$AFtwwHG0T.lYQFoJcoFtDuS4PeRfrsYOvEY111o20X7xBG6s4742W',NULL,'2025-07-09 00:00:00','2025-10-13 23:07:23','bea@gmail.com',1),(175,'UPDATE',12,'Beatriz',NULL,'$2y$10$AFtwwHG0T.lYQFoJcoFtDuS4PeRfrsYOvEY111o20X7xBG6s4742W',NULL,'2025-07-09 00:00:00','2025-10-13 23:07:24','bea@gmail.com',1),(176,'UPDATE',12,'Beatriz',NULL,'$2y$10$AFtwwHG0T.lYQFoJcoFtDuS4PeRfrsYOvEY111o20X7xBG6s4742W',NULL,'2025-07-09 00:00:00','2025-10-13 23:07:24','bea@gmail.com',1),(177,'UPDATE',8,'Mica',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-10-14 02:08:44','gmezale@gmail.com',1),(178,'UPDATE',8,'Micaela',NULL,'$2y$10$HutZOoK.GFRmDGlCHvPCgOGkScIKHjRMukYvtVuSdEjv7lX.k9ODe',NULL,'2025-07-04 00:00:00','2025-10-14 02:08:44','gmezale@gmail.com',1),(179,'UPDATE',4,NULL,NULL,'$2y$10$Jwx11Zv6ZI6/mZ2MGe/YX.9pnmasuc.RjgDltAXkgg8/CtzEK8YXO',NULL,'2025-06-30 00:00:00','2025-10-14 02:46:31','prof.fabian.lopez@gmail.com',1),(180,'UPDATE',4,'Fabian',NULL,'$2y$10$Jwx11Zv6ZI6/mZ2MGe/YX.9pnmasuc.RjgDltAXkgg8/CtzEK8YXO',NULL,'2025-06-30 00:00:00','2025-10-14 02:46:31','prof.fabian.lopez@gmail.com',1),(187,'INSERT',0,'super',NULL,'$2y$10$kMKNsLdM5RgbKopH/XwQQuS6zA0UFEWvQPuGn7qEsMSg6SWRlcK1K',NULL,'2025-10-14 00:00:00','2025-10-14 21:16:35','super@gmail.com',1),(188,'INSERT',22,'super',NULL,'$2y$10$kMKNsLdM5RgbKopH/XwQQuS6zA0UFEWvQPuGn7qEsMSg6SWRlcK1K',NULL,'2025-10-14 00:00:00','2025-10-14 21:16:35','super@gmail.com',1),(189,'INSERT',0,'Sin nombre',NULL,'$2y$10$CjfNO7nzXf7iQUeYQ0Gzvuych0HhnId6YPznZZCeMRewg/t.1F12.',NULL,'2025-10-20 00:00:00','2025-10-20 16:26:35','prueba3@gmail.com',1),(190,'INSERT',23,'Sin nombre',NULL,'$2y$10$CjfNO7nzXf7iQUeYQ0Gzvuych0HhnId6YPznZZCeMRewg/t.1F12.',NULL,'2025-10-20 00:00:00','2025-10-20 16:26:35','prueba3@gmail.com',1),(191,'UPDATE',23,'Sin nombre',NULL,'$2y$10$CjfNO7nzXf7iQUeYQ0Gzvuych0HhnId6YPznZZCeMRewg/t.1F12.',NULL,'2025-10-20 00:00:00','2025-10-20 16:27:48','prueba3@gmail.com',1),(192,'UPDATE',23,'Sin nombre',NULL,'$2y$10$k6f/TtuUpkZRnJniX/Qq8.sxJOsOnjneWmBws1z78KdjDg/Lts8wm',NULL,'2025-10-20 00:00:00','2025-10-20 16:27:48','prueba3@gmail.com',1),(193,'UPDATE',23,'Sin nombre',NULL,'$2y$10$k6f/TtuUpkZRnJniX/Qq8.sxJOsOnjneWmBws1z78KdjDg/Lts8wm',NULL,'2025-10-20 00:00:00','2025-10-20 16:27:48','prueba3@gmail.com',1),(194,'UPDATE',23,'Sin nombre',NULL,'$2y$10$k6f/TtuUpkZRnJniX/Qq8.sxJOsOnjneWmBws1z78KdjDg/Lts8wm',NULL,'2025-10-20 00:00:00','2025-10-20 16:27:48','prueba3@gmail.com',1),(195,'INSERT',0,'Sin nombre',NULL,'$2y$10$ckZgadqoRpJZepY.wbCg5eISzXS2r276Z1O6rVlcrB9jpPqHRTeT2',NULL,'2025-10-20 00:00:00','2025-10-20 16:42:39','prueba5@gmail.com',1),(196,'INSERT',24,'Sin nombre',NULL,'$2y$10$ckZgadqoRpJZepY.wbCg5eISzXS2r276Z1O6rVlcrB9jpPqHRTeT2',NULL,'2025-10-20 00:00:00','2025-10-20 16:42:39','prueba5@gmail.com',1),(197,'INSERT',0,'Sin nombre',NULL,'$2y$10$WqPVM4/UAG1yTBGqF6ecpO39npi/hB1joA.6TNQJJRm.w2kJjY.bS',NULL,'2025-10-22 00:00:00','2025-10-22 00:00:42','baba@gmail.com',1),(198,'INSERT',25,'Sin nombre',NULL,'$2y$10$WqPVM4/UAG1yTBGqF6ecpO39npi/hB1joA.6TNQJJRm.w2kJjY.bS',NULL,'2025-10-22 00:00:00','2025-10-22 00:00:42','baba@gmail.com',1);
/*!40000 ALTER TABLE `users_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'Cooperadora'
--

--
-- Dumping routines for database 'Cooperadora'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-22  2:05:19
