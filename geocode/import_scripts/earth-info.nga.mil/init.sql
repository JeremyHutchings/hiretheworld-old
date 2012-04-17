-- MySQL dump 10.13  Distrib 5.1.54, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: geocode
-- ------------------------------------------------------
-- Server version	5.1.54-1ubuntu4

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `nga`
--

DROP TABLE IF EXISTS `nga`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `nga` (
  `rc` tinyint(1) NOT NULL,
  `ufi` int NOT NULL,
  `uni` int NOT NULL,
  `lat` double NOT NULL,
  `long` double NOT NULL,
  `dms_lat` int NOT NULL,
  `dms_long` int NOT NULL,
  `mgrs` char(15) NOT NULL,
  `jog` char(7) NOT NULL,
  `fc` char(1) NOT NULL,
  `dsg` char(5) NOT NULL,
  `pc` tinyint(1) NOT NULL,
  `cc1` char(2) DEFAULT NULL,
  `adm1` char(2) NOT NULL,
  `pop` bigint NOT NULL,
  `elev` bigint NOT NULL,
  `cc2` char(2) DEFAULT NULL,
  `nt` char(2) NOT NULL,
  `lc` char(3) DEFAULT NULL,
  `short_form` varchar(128) DEFAULT NULL,
  `generic` varchar(128) DEFAULT NULL,
  `sort_name_ro` varchar(255) DEFAULT NULL,
  `full_name_ro` varchar(255) DEFAULT NULL,
  `full_name_nd_ro` varchar(255) DEFAULT NULL,
  `sort_name_rg` varchar(255) DEFAULT NULL,
  `full_name_rg` varchar(255) DEFAULT NULL,
  `full_name_nd_rg` varchar(255) DEFAULT NULL,
  `note` varchar(4000) DEFAULT NULL,
  `mod_date` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='from earth-info.nga.mil geonames';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2011-10-04 14:51:28
