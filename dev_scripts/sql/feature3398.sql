DROP TABLE IF EXISTS `unverified_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `unverified_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id necessary for active record, but not used',
  `payment_method_id` int(11) NOT NULL COMMENT 'unverified payment method id',
  `project_id` bigint(20) DEFAULT NULL COMMENT 'project id receiving unverified funds',
  `amount` decimal(9,2) NOT NULL COMMENT 'amount of unverified funds',
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  KEY `payment_method_id` (`payment_method_id`),
  CONSTRAINT `project_id` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='keep track of where unverified payment methods were used';
/*!40101 SET character_set_client = @saved_cs_client */;

