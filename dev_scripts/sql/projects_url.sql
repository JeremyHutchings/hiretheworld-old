ALTER TABLE `htw`.`dt_projects` ADD COLUMN `owner_url` TEXT  AFTER `refunded`,
 ADD COLUMN `owner_url_page_redirect` TINYINT(1)  NOT NULL DEFAULT 0 AFTER `owner_url`,
 ADD COLUMN `owner_url_title` MEDIUMTEXT  AFTER `owner_url`;
