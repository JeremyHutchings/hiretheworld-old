-- remove unnecessary columns from users_filters

ALTER TABLE `htw`.`users_filters` DROP COLUMN `view_notification`,
 DROP COLUMN `view_email`,
 DROP COLUMN `view_rss`;

