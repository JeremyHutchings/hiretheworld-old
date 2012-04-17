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
-- Table structure for table `geonames_main`
--

DROP TABLE IF EXISTS `geonames_main`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `geonames_main` (
  `id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `asciiname` varchar(200) NOT NULL,
  `alternatenames` varchar(5000) DEFAULT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL,
  `fclass` char(1) NOT NULL,
  `fcode` varchar(10) NOT NULL,
  `country` char(2) NOT NULL,
  `cc2` varchar(60) NOT NULL,
  `admin1` varchar(20) DEFAULT NULL,
  `admin2` varchar(80) DEFAULT NULL,
  `admin3` varchar(20) DEFAULT NULL,
  `admin4` varchar(20) DEFAULT NULL,
  `population` bigint DEFAULT NULL,
  `elevation` int DEFAULT NULL,
  `gtopo30` int DEFAULT NULL,
  `timezone` varchar(32) DEFAULT NULL,
  `moddate` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='from geonames allCountries.txt';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

--
-- Table structure for table `geonames_alt`
--

DROP TABLE IF EXISTS `geonames_alt`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `geonames_alt` (
  `id` int NOT NULL,
  `geonameid` int NOT NULL,
  `isoLanguage` varchar(7) DEFAULT NULL,
  `alternateName` varchar(200) NOT NULL,
  `isPreferredName` tinyint(1) DEFAULT NULL,
  `isShortName` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='from geonames alternateNames.txt';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

--
-- Table structure for table `geonames_country`
--

DROP TABLE IF EXISTS `geonames_country`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `geonames_country` (
  `iso_alpha2` char(2) NOT NULL,
  `iso_alpha3` char(3) NOT NULL,
  `iso_numeric` char(3) NOT NULL,
  `fips_code` char(2) DEFAULT NULL,
  `name` varchar(48) NOT NULL,
  `capital` varchar(32) DEFAULT NULL,
  `areaInSqKm` bigint NOT NULL,
  `population` bigint NOT NULL,
  `continent` char(2) NOT NULL,
  `tld` char(3) NOT NULL,
  `currency` varchar(3) DEFAULT NULL,
  `currencyName` varchar(16) DEFAULT NULL,
  `phone` varchar(16) DEFAULT NULL,
  `postalCodeFormat` varchar(64) DEFAULT NULL,
  `postalCodeRegex` varchar(160) DEFAULT NULL,
  `languages` varchar(96) DEFAULT NULL,
  `geonameid` int NOT NULL,
  `neighbours` varchar(64) DEFAULT NULL,
  `equivalentFipsCode` varchar(2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='from geonames countryInfo.txt';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

--
-- Table structure for table `geonames_admin1Codes`
--

DROP TABLE IF EXISTS `geonames_admin1Codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `geonames_admin1Codes` (
  `code` char(6) DEFAULT NULL,
  `name` varchar(64) DEFAULT NULL,
  `nameAscii` varchar(80) DEFAULT NULL,
  `geonameid` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='from geonames admin1CodesASCII.txt';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

--
-- Table structure for table `geonames_featureCodes`
--

DROP TABLE IF EXISTS `geonames_featureCodes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `geonames_featureCodes` (
  `code` char(7) DEFAULT NULL,
  `name` varchar(48) DEFAULT NULL,
  `description` varchar(240)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='from geonames featureCodes_en.txt';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

--
-- Table structure for table `geonames_pc`
--

DROP TABLE IF EXISTS `geonames_pc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `geonames_pc` (
  `cc2` char(2) NOT NULL COMMENT 'iso country code (2 characters)',
  `pc` varchar(20) NOT NULL,
  `name` varchar(180) NOT NULL,
  `admin1_name` varchar(100) NOT NULL COMMENT 'order subdivision (state)',
  `admin1_code` varchar(20) NOT NULL,
  `admin2_name` varchar(100) NOT NULL COMMENT 'order subdivision (county/province)',
  `admin2_code` varchar(20) NOT NULL,
  `admin3_name` varchar(100) NOT NULL COMMENT 'order subdivision (community)',
  `admin3_code` varchar(20) NOT NULL,
  `latitude` double NOT NULL COMMENT 'estimated latitude (wgs84)',
  `longitude` double NOT NULL COMMENT 'estimated longitude (wgs84)',
  `accuracy` tinyint(4) NOT NULL COMMENT 'accuracy of lat/lng from 1=estimated to 6=centroid'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='from geonames (postal codes) allCountries.txt';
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
