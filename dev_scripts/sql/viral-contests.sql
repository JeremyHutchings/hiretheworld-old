/**
 * Make date column into a Date type instead of timestamp
 */
alter table `vt_contests_shares` add column `referer_id` int not null AFTER `date`; 
ALTER TABLE `vt_contests_shares` MODIFY COLUMN `date` date null;

/**
 * Create the table for recording ranks
 */
CREATE TABLE IF NOT EXISTS `vt_contests_share_ranks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `contest_id` int(11) NOT NULL,
  `rank` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='utf8_general_ci';
