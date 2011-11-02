ALTER TABLE `fr_jobs`     CHANGE `approved` `approved` TINYINT(1) DEFAULT '0' NOT NULL;
ALTER TABLE `fr_jobs`     ADD COLUMN `deliverables` TEXT NULL AFTER `description`;
RENAME TABLE `contest_feature_types` TO `feature_types`;
RENAME TABLE `contest_features_available` TO `features_available`;
RENAME TABLE `contest_budget_types` TO `budget_types`;
ALTER TABLE `contest_budget_types_features_project_types`     CHANGE `contest_budget_type_id` `budget_type_id` INT(11) NOT NULL;
ALTER TABLE `contest_budget_types_features_project_types`     CHANGE `feature_included` `feature_type_id` TINYINT(4) NOT NULL COMMENT '1=included, 2=extra';
ALTER TABLE `dt_projects_features`     ADD COLUMN `site` SMALLINT NOT NULL AFTER `source_id`,    CHANGE `project_id` `source_id` INT(11) NOT NULL;
UPDATE `dt_projects_features` SET `site` = 2;
RENAME TABLE `dt_projects_features` TO `projects_features`;
ALTER TABLE `budget_types`     ADD COLUMN `site` SMALLINT NOT NULL AFTER `id`;
UPDATE budget_types SET site = 2;
INSERT INTO `budget_types`(`id`,`site`,`name`,`fee`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'3','Basic','0.0000','0','0','1',NOW(),NULL);
INSERT INTO `budget_types`(`id`,`site`,`name`,`fee`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'3','Verified','0.0000','0','0','1',NOW(),NULL);
INSERT INTO `budget_types`(`id`,`site`,`name`,`fee`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'3','Highlighted','20.0000','0','0','1',NOW(),NULL);
ALTER TABLE `fr_jobs`     ADD COLUMN `budget_type_id` INT NULL AFTER `id`;
INSERT INTO `features_available`(`id`,`code`,`name`,`description`,`price`,`start_date`,`end_date`) VALUES ( NULL,'f','Featured','Add the featured flag in the browse page','10',NOW(),NULL);
INSERT INTO `features_available`(`id`,`code`,`name`,`description`,`price`,`start_date`,`end_date`) VALUES ( NULL,'hl','Highlighted','Highlight the listing in the browse','10',NOW(),NULL);
INSERT INTO `features_available`(`id`,`code`,`name`,`description`,`price`,`start_date`,`end_date`) VALUES ( NULL,'sej','Search Engine exclusion','Exclude the job posting from search engines','0',NOW(),NULL);
DROP TABLE IF EXISTS `job_budget_types_features`;

CREATE TABLE `job_budget_types_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `budget_type_id` int(11) NOT NULL,
  `feature_id` int(11) NOT NULL,
  `feature_type_id` smallint(6) NOT NULL,
  `can_edit` tinyint(1) NOT NULL,
  `default` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;

/*Data for the table `job_budget_types_features` */

insert  into `job_budget_types_features`(`id`,`budget_type_id`,`feature_id`,`feature_type_id`,`can_edit`,`default`) values (1,7,18,1,1,0),(2,7,16,2,0,0),(3,7,17,2,0,0),(4,8,18,1,1,0),(5,8,16,2,0,0),(6,8,17,2,0,0),(7,9,18,1,1,0),(8,9,16,1,0,0),(9,9,17,1,0,0);
ALTER TABLE `budget_types`     ADD COLUMN `deposit` DECIMAL DEFAULT '0' NOT NULL AFTER `fee`;
UPDATE `budget_types` SET `deposit`='10' WHERE `id`='8';
UPDATE `budget_types` SET `deposit`='10' WHERE `id`='9';
UPDATE `job_budget_types_features` SET `default`='1' WHERE `id`='8';
UPDATE `job_budget_types_features` SET `default`='1' WHERE `id`='9';

