--
-- Table structure for table `mkt_metadata_contest_thumbs`
--

DROP TABLE IF EXISTS `mkt_metadata_contest_thumbs`;
CREATE TABLE `mkt_metadata_contest_thumbs` (
  `entry_id` int(11) NOT NULL,
  `x1` int(11) DEFAULT NULL,
  `y1` int(11) DEFAULT NULL,
  `x2` int(11) DEFAULT NULL,
  `y2` int(11) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
);

--
-- Dumping data for table `mkt_metadata_contest_thumbs`
--

INSERT INTO `mkt_metadata_contest_thumbs` VALUES (12172,110,145,410,445),(16698,45,239,445,639),(25648,100,80,400,380),(26221,140,310,450,620),(28889,250,370,580,700),(29929,85,150,335,400),(31239,65,65,275,275),(33149,125,450,455,780);
