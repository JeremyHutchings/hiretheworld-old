-- MySQL dump 10.13  Distrib 5.1.49, for debian-linux-gnu (i686)
--
-- Host: localhost    Database: htw_dev
-- ------------------------------------------------------
-- Server version	5.1.49-1ubuntu8.1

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
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `countries` (
  `id` int(11) NOT NULL,
  `code` char(2) NOT NULL,
  `name` varchar(60) NOT NULL,
  `country_code` varchar(16) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `countries`
--

LOCK TABLES `countries` WRITE;
/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
INSERT INTO `countries` VALUES (1,'AF','Afghanistan','93'),(2,'AX','Aland Islands','+358-18'),(3,'AL','Albania','355'),(4,'DZ','Algeria','213'),(5,'AS','American Samoa','+1-684'),(6,'AD','Andorra','376'),(7,'AO','Angola','244'),(8,'AI','Anguilla','+1-264'),(9,'AQ','Antarctica',NULL),(10,'AG','Antigua and Barbuda','+1-268'),(11,'AR','Argentina','54'),(12,'AM','Armenia','374'),(13,'AW','Aruba','297'),(14,'AU','Australia','61'),(15,'AT','Austria','43'),(16,'AZ','Azerbaijan','994'),(17,'BS','Bahamas','+1-242'),(18,'BH','Bahrain','973'),(19,'BD','Bangladesh','880'),(20,'BB','Barbados','+1-246'),(21,'BY','Belarus','375'),(22,'BE','Belgium','32'),(23,'BZ','Belize','501'),(24,'BJ','Benin','229'),(25,'BM','Bermuda','+1-441'),(26,'BT','Bhutan','975'),(27,'BO','Bolivia','591'),(28,'BA','Bosnia and Herzegovina','387'),(29,'BW','Botswana','267'),(30,'BV','Bouvet Island',NULL),(31,'BR','Brazil','55'),(32,'IO','British Indian Ocean Territory','246'),(33,'BN','Brunei Darussalam','673'),(34,'BG','Bulgaria','359'),(35,'BF','Burkina Faso','226'),(36,'BI','Burundi','257'),(37,'KH','Cambodia','855'),(38,'CM','Cameroon','237'),(39,'CA','Canada','1'),(40,'CV','Cape Verde','238'),(41,'KY','Cayman Islands','+1-345'),(42,'CF','Central African Republic','236'),(43,'TD','Chad','235'),(44,'CL','Chile','56'),(45,'CN','China','86'),(46,'CX','Christmas Island','61'),(47,'CC','Cocos (Keeling) Islands','61'),(48,'CO','Colombia','57'),(49,'KM','Comoros','269'),(50,'CG','Congo','242'),(51,'CD','Congo, The Democratic Republic of the','243'),(52,'CK','Cook Islands','682'),(53,'CR','Costa Rica','506'),(54,'CI','CÃ´te D\'Ivoire','225'),(55,'HR','Croatia','385'),(56,'CU','Cuba','53'),(57,'CY','Cyprus','357'),(58,'CZ','Czech Republic','420'),(59,'DK','Denmark','45'),(60,'DJ','Djibouti','253'),(61,'DM','Dominica','+1-767'),(62,'DO','Dominican Republic','+1-809 and 1-829'),(219,'TL','East Timor','670'),(63,'EC','Ecuador','593'),(64,'EG','Egypt','20'),(65,'SV','El Salvador','503'),(66,'GQ','Equatorial Guinea','240'),(67,'ER','Eritrea','291'),(68,'EE','Estonia','372'),(69,'ET','Ethiopia','251'),(70,'FK','Falkland Islands (Malvinas)','500'),(71,'FO','Faroe Islands','298'),(72,'FJ','Fiji','679'),(73,'FI','Finland','358'),(74,'FR','France','33'),(75,'GF','French Guiana','594'),(76,'PF','French Polynesia','689'),(77,'TF','French Southern Territories',NULL),(78,'GA','Gabon','241'),(79,'GM','Gambia','220'),(80,'GE','Georgia','995'),(81,'DE','Germany','49'),(82,'GH','Ghana','233'),(83,'GI','Gibraltar','350'),(232,'GB','Great Britain','44'),(84,'GR','Greece','30'),(85,'GL','Greenland','299'),(86,'GD','Grenada','+1-473'),(87,'GP','Guadeloupe','590'),(88,'GU','Guam','+1-671'),(89,'GT','Guatemala','502'),(91,'GN','Guinea','224'),(92,'GW','Guinea Bissau','245'),(93,'GY','Guyana','592'),(94,'HT','Haiti','509'),(95,'HM','Heard and McDonald Islands',NULL),(97,'HN','Honduras','504'),(98,'HK','Hong Kong','852'),(99,'HU','Hungary','36'),(100,'IS','Iceland','354'),(101,'IN','India','91'),(102,'ID','Indonesia','62'),(103,'IR','Iran, Islamic Republic of','98'),(104,'IQ','Iraq','964'),(105,'IE','Ireland','353'),(107,'IL','Israel','972'),(108,'IT','Italy','39'),(109,'JM','Jamaica','+1-876'),(110,'JP','Japan','81'),(112,'JO','Jordan','962'),(113,'KZ','Kazakhstan','7'),(114,'KE','Kenya','254'),(115,'KI','Kiribati','686'),(116,'KP','Korea, Democratic People\'s Republic of','850'),(117,'KR','Korea, Republic of','82'),(118,'KW','Kuwait','965'),(119,'KG','Kyrgyzstan','996'),(120,'LA','Lao People\'s Democratic Republic','856'),(121,'LV','Latvia','371'),(122,'LB','Lebanon','961'),(123,'LS','Lesotho','266'),(124,'LR','Liberia','231'),(125,'LY','Libyan Arab Jamahiriya','218'),(126,'LI','Liechtenstein','423'),(127,'LT','Lithuania','370'),(128,'LU','Luxembourg','352'),(129,'MO','Macau','853'),(130,'MK','Macedonia, The Former Yugoslav Republic of','389'),(131,'MG','Madagascar','261'),(132,'MW','Malawi','265'),(133,'MY','Malaysia','60'),(134,'MV','Maldives','960'),(135,'ML','Mali','223'),(136,'MT','Malta','356'),(137,'MH','Marshall Islands','692'),(138,'MQ','Martinique','596'),(139,'MR','Mauritania','222'),(140,'MU','Mauritius','230'),(141,'YT','Mayotte','262'),(142,'MX','Mexico','52'),(143,'FM','Micronesia, Federated States of','691'),(144,'MD','Moldova, Republic of','373'),(145,'MC','Monaco','377'),(146,'MN','Mongolia','976'),(147,'ME','Montenegro','382'),(148,'MS','Montserrat','+1-664'),(149,'MA','Morocco','212'),(150,'MZ','Mozambique','258'),(151,'MM','Myanmar','95'),(152,'NA','Namibia','264'),(153,'NR','Nauru','674'),(154,'NP','Nepal','977'),(155,'NL','Netherlands','31'),(156,'AN','Netherlands Antilles','599'),(157,'NC','New Caledonia','687'),(158,'NZ','New Zealand','64'),(159,'NI','Nicaragua','505'),(160,'NE','Niger','227'),(161,'NG','Nigeria','234'),(162,'NU','Niue','683'),(163,'NF','Norfolk Island','672'),(164,'MP','Northern Mariana Islands','+1-670'),(165,'NO','Norway','47'),(166,'OM','Oman','968'),(167,'PK','Pakistan','92'),(168,'PW','Palau','680'),(169,'PS','Palestinian Territory, Occupied','970'),(170,'PA','Panama','507'),(171,'PG','Papua New Guinea','675'),(172,'PY','Paraguay','595'),(173,'PE','Peru','51'),(174,'PH','Philippines','63'),(175,'PN','Pitcairn','870'),(176,'PL','Poland','48'),(177,'PT','Portugal','351'),(178,'PR','Puerto Rico','+1-787 and 1-939'),(179,'QA','Qatar','974'),(180,'RE','Reunion','262'),(181,'RO','Romania','40'),(182,'RU','Russian Federation','7'),(183,'RW','Rwanda','250'),(185,'SH','Saint Helena','290'),(186,'KN','Saint Kitts and Nevis','+1-869'),(187,'LC','Saint Lucia','+1-758'),(189,'PM','Saint Pierre and Miquelon','508'),(190,'VC','Saint Vincent and the Grenadines','+1-784'),(191,'WS','Samoa','685'),(192,'SM','San Marino','378'),(193,'ST','Sao Tome and Principe','239'),(194,'SA','Saudi Arabia','966'),(195,'SN','Senegal','221'),(196,'CS','Serbia','381'),(197,'SC','Seychelles','248'),(198,'SL','Sierra Leone','232'),(199,'SG','Singapore','65'),(200,'SK','Slovakia','421'),(201,'SI','Slovenia','386'),(202,'SB','Solomon Islands','677'),(203,'SO','Somalia','252'),(204,'ZA','South Africa','27'),(205,'GS','South Georgia and the South Sandwich Islands','500'),(206,'ES','Spain','34'),(207,'LK','Sri Lanka','94'),(208,'SD','Sudan','249'),(209,'SR','Suriname','597'),(210,'SJ','Svalbard and Jan Mayen','47'),(211,'SZ','Swaziland','268'),(212,'SE','Sweden','46'),(213,'CH','Switzerland','41'),(214,'SY','Syrian Arab Republic','963'),(215,'TW','Taiwan','886'),(216,'TJ','Tajikistan','992'),(217,'TZ','Tanzania, United Republic of','255'),(218,'TH','Thailand','66'),(220,'TG','Togo','228'),(221,'TK','Tokelau','690'),(222,'TO','Tonga','676'),(223,'TT','Trinidad and Tobago','+1-868'),(224,'TN','Tunisia','216'),(225,'TR','Turkey','90'),(226,'TM','Turkmenistan','993'),(227,'TC','Turks and Caicos Islands','+1-649'),(228,'TV','Tuvalu','688'),(229,'UG','Uganda','256'),(230,'UA','Ukraine','380'),(231,'AE','United Arab Emirates','971'),(233,'US','United States','1'),(234,'UM','United States Minor Outlying Islands','1'),(235,'UY','Uruguay','598'),(236,'UZ','Uzbekistan','998'),(237,'VU','Vanuatu','678'),(106,'VA','Vatican City state','379'),(238,'VE','Venezuela','58'),(239,'VN','Viet Nam','84'),(240,'VG','Virgin Islands (British)','+1-284'),(241,'VI','Virgin Islands (US)','+1-340'),(242,'WF','Wallis and Futuna','681'),(243,'EH','Western Sahara','212'),(244,'YE','Yemen','967'),(245,'ZM','Zambia','260'),(246,'ZW','Zimbabwe','263'),(247,'GB','United Kingdom','44'),(248,'BL','Saint Barthélemy','590'),(249,'BQ','Bonaire, Saint Eustatius and Saba','599'),(250,'CW','Curaçao','599'),(251,'GG','Guernsey','+44-1481'),(252,'IM','Isle of Man','+44-1624'),(253,'JE','Jersey','+44-1534'),(254,'XK','Kosovo','381'),(255,'MF','Saint Martin','590'),(256,'RS','Serbia','381'),(257,'SS','South Sudan','211'),(258,'SX','Sint Maarten','599');
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2011-11-08 16:42:52
