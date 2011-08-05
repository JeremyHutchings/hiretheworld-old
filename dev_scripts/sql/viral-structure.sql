/*
SQLyog Ultimate v8.55 
MySQL - 5.1.49-1ubuntu8.1 : Database - htw
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*Table structure for table `files` */

DROP TABLE IF EXISTS `files`;

CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `hashed_name` varchar(50) NOT NULL,
  `type` smallint(6) NOT NULL,
  `date` datetime NOT NULL,
  `deleted` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Table structure for table `tags` */

DROP TABLE IF EXISTS `tags`;

CREATE TABLE `tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(25) NOT NULL,
  `type` smallint(6) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=36 DEFAULT CHARSET=latin1;

/*Table structure for table `video_specs` */

DROP TABLE IF EXISTS `video_specs`;

CREATE TABLE `video_specs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_client_bonuses` */

DROP TABLE IF EXISTS `vt_client_bonuses`;

CREATE TABLE `vt_client_bonuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  `source` int(11) NOT NULL,
  `multiplier` smallint(6) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `vt_contests` */

DROP TABLE IF EXISTS `vt_contests`;

CREATE TABLE `vt_contests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `contest_type` tinyint(4) NOT NULL,
  `video_type` tinyint(4) NOT NULL,
  `contest_length` int(11) DEFAULT NULL,
  `video_length` int(11) NOT NULL,
  `enable_pitches` tinyint(4) DEFAULT NULL,
  `campaign_subject` varchar(100) DEFAULT NULL,
  `brand_info` varchar(300) DEFAULT NULL,
  `video_theme` varchar(200) DEFAULT NULL,
  `primary_msg` varchar(200) DEFAULT NULL,
  `secondary_msg` varchar(200) DEFAULT NULL,
  `target_market` varchar(500) DEFAULT NULL,
  `desired_action` varchar(200) DEFAULT NULL,
  `desired_reaction` varchar(200) DEFAULT NULL,
  `sexual_content` tinyint(4) DEFAULT NULL,
  `language` tinyint(4) DEFAULT NULL,
  `min_res` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `dl_period` int(11) DEFAULT NULL,
  `ul_period` int(11) DEFAULT NULL,
  `tracking_period` int(11) DEFAULT NULL,
  `prize_period` int(11) DEFAULT NULL,
  `logo_id` int(11) DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

/*Table structure for table `vt_contests_criterias` */

DROP TABLE IF EXISTS `vt_contests_criterias`;

CREATE TABLE `vt_contests_criterias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) NOT NULL,
  `criteria_id` int(11) NOT NULL,
  `value` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_contests_file_formats` */

DROP TABLE IF EXISTS `vt_contests_file_formats`;

CREATE TABLE `vt_contests_file_formats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) NOT NULL,
  `file_format_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_contests_geo_bonuses` */

DROP TABLE IF EXISTS `vt_contests_geo_bonuses`;

CREATE TABLE `vt_contests_geo_bonuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `multiplier` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_contests_must_haves` */

DROP TABLE IF EXISTS `vt_contests_must_haves`;

CREATE TABLE `vt_contests_must_haves` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) NOT NULL,
  `must_have_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_contests_participants` */

DROP TABLE IF EXISTS `vt_contests_participants`;

CREATE TABLE `vt_contests_participants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;

/*Table structure for table `vt_contests_shares` */

DROP TABLE IF EXISTS `vt_contests_shares`;

CREATE TABLE `vt_contests_shares` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ip` varchar(16) NOT NULL,
  `user_agent` varchar(120) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8;

/*Table structure for table `vt_contests_tones` */

DROP TABLE IF EXISTS `vt_contests_tones`;

CREATE TABLE `vt_contests_tones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) NOT NULL,
  `tone_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries` */

DROP TABLE IF EXISTS `vt_entries`;

CREATE TABLE `vt_entries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `contest_id` int(11) DEFAULT NULL,
  `title` char(75) DEFAULT NULL,
  `description` text,
  `image` char(50) DEFAULT NULL,
  `identifier` char(15) DEFAULT NULL,
  `genre_id` int(11) DEFAULT NULL,
  `rating_id` int(11) DEFAULT NULL,
  `status` smallint(6) NOT NULL,
  `response_id` smallint(6) DEFAULT NULL,
  `reason` text,
  `rating` smallint(1) NOT NULL DEFAULT '0',
  `social_cap` int(11) NOT NULL DEFAULT '0',
  `date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_bonuses` */

DROP TABLE IF EXISTS `vt_entries_bonuses`;

CREATE TABLE `vt_entries_bonuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `points` bigint(20) NOT NULL,
  `date` datetime NOT NULL,
  `type` smallint(6) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_comments` */

DROP TABLE IF EXISTS `vt_entries_comments`;

CREATE TABLE `vt_entries_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `comment_id` int(11) NOT NULL,
  `entry_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_demographics` */

DROP TABLE IF EXISTS `vt_entries_demographics`;

CREATE TABLE `vt_entries_demographics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `gender` char(6) NOT NULL,
  `age_group` char(5) NOT NULL,
  `percentage` float NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_ranks` */

DROP TABLE IF EXISTS `vt_entries_ranks`;

CREATE TABLE `vt_entries_ranks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `rank` int(11) NOT NULL,
  `date` date NOT NULL,
  `type` smallint(6) NOT NULL,
  `source` smallint(6) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=901 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_referrers` */

DROP TABLE IF EXISTS `vt_entries_referrers`;

CREATE TABLE `vt_entries_referrers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `type` smallint(6) NOT NULL,
  `source` smallint(6) NOT NULL,
  `views` int(11) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=287 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_tags` */

DROP TABLE IF EXISTS `vt_entries_tags`;

CREATE TABLE `vt_entries_tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_urls` */

DROP TABLE IF EXISTS `vt_entries_urls`;

CREATE TABLE `vt_entries_urls` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `url` varchar(500) NOT NULL,
  `short_url` varchar(100) NOT NULL,
  `type` smallint(6) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_view_types` */

DROP TABLE IF EXISTS `vt_entries_view_types`;

CREATE TABLE `vt_entries_view_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `type` smallint(6) NOT NULL,
  `views` int(11) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=253 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_views` */

DROP TABLE IF EXISTS `vt_entries_views`;

CREATE TABLE `vt_entries_views` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `views` smallint(6) NOT NULL,
  `unique_users` smallint(6) NOT NULL,
  `comments` smallint(6) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=73 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entries_votes` */

DROP TABLE IF EXISTS `vt_entries_votes`;

CREATE TABLE `vt_entries_votes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip` varchar(40) NOT NULL,
  `rating` smallint(6) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `voter_type` smallint(6) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_entry_url_shares` */

DROP TABLE IF EXISTS `vt_entry_url_shares`;

CREATE TABLE `vt_entry_url_shares` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url_id` int(11) NOT NULL,
  `count` int(11) NOT NULL,
  `type` smallint(6) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=35 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_file_formats` */

DROP TABLE IF EXISTS `vt_file_formats`;

CREATE TABLE `vt_file_formats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `default` tinyint(1) NOT NULL DEFAULT '0',
  `contest_type` smallint(6) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_genres` */

DROP TABLE IF EXISTS `vt_genres`;

CREATE TABLE `vt_genres` (
  `id` int(11) DEFAULT NULL,
  `name` varchar(420) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `vt_must_haves` */

DROP TABLE IF EXISTS `vt_must_haves`;

CREATE TABLE `vt_must_haves` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `default` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_pitches` */

DROP TABLE IF EXISTS `vt_pitches`;

CREATE TABLE `vt_pitches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` char(75) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `file` char(50) DEFAULT NULL,
  `additional_info` varchar(1000) DEFAULT NULL,
  `contest_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL,
  `user_id` int(11) NOT NULL,
  `submit_date` datetime NOT NULL,
  `response_id` smallint(6) DEFAULT NULL,
  `reason` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_pitches_specs` */

DROP TABLE IF EXISTS `vt_pitches_specs`;

CREATE TABLE `vt_pitches_specs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pitch_id` int(11) NOT NULL,
  `spec_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_prizes` */

DROP TABLE IF EXISTS `vt_prizes`;

CREATE TABLE `vt_prizes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contest_id` int(11) NOT NULL,
  `amount` float NOT NULL,
  `type` smallint(6) NOT NULL,
  `award_date` date DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

/*Table structure for table `vt_ratings` */

DROP TABLE IF EXISTS `vt_ratings`;

CREATE TABLE `vt_ratings` (
  `id` int(11) NOT NULL DEFAULT '0',
  `rating` varchar(420) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `vt_users` */

DROP TABLE IF EXISTS `vt_users`;

CREATE TABLE `vt_users` (
  `user_id` int(11) NOT NULL,
  `organisation_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
