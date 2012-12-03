DROP TABLE IF EXISTS `portfolio_comments`, `portfolio_sections`, `portfolio_skills`, `portfolio_items`;
RENAME TABLE `portfolio_item` TO `portfolio_items`;

ALTER TABLE `portfolio_sets`
  DROP `privacy_level_id`,
  ADD `description` MEDIUMTEXT NULL DEFAULT NULL,
  ADD `url` VARCHAR(256) NULL DEFAULT NULL,
  ADD `featured` TINYINT DEFAULT 0,
  ADD `contest_id` INT(11) NULL DEFAULT NULL,
  ADD `last_modified` DATE NOT NULL,
  ADD `visible` TINYINT DEFAULT 1,
  ADD `deleted` TINYINT DEFAULT 0;

ALTER TABLE `portfolio_items`
  DROP `category`, DROP `allow_comments`,
  CHANGE `sort_order` `sort_order` INT(11) NOT NULL DEFAULT 1,
  ADD `visible` TINYINT DEFAULT 1 ,
  ADD `file_id` INT(11) NULL DEFAULT NULL;

-- modify fields

ALTER TABLE `portfolio_sets` MODIFY COLUMN `last_modified` DATETIME DEFAULT NULL;
ALTER TABLE `portfolio_items` MODIFY COLUMN `ddate` DATETIME DEFAULT NULL;

-- visibility updates

UPDATE projects AS p
  INNER JOIN dt_entries AS e ON p.project_id = e.spid
  SET p.project_visible = IF(e.deleted > 0 OR e.withdrawn > 0 OR e.old_withdrawn > 0, 0, 1);

-- mark not-interested entries as not visible

UPDATE projects AS p
  INNER JOIN dt_entries AS e ON p.project_id = e.spid AND e.id <= 1344 AND e.rating = -1 AND e.withdrawn = 0
  SET p.project_visible = 0;


--
-- Tags System Stuff
--

ALTER TABLE `tags`
CHANGE COLUMN `name` `tag_name` VARCHAR(255) NOT NULL COMMENT 'The tag name',
CHANGE COLUMN `type` `tag_type` SMALLINT(6) NOT NULL COMMENT 'What type of tag is this? See the tags model for definitions',
ADD COLUMN `tag_url` VARCHAR(300) NOT NULL  AFTER `tag_type`,
DROP PRIMARY KEY,
ADD PRIMARY KEY (`id`, `tag_name`),
COMMENT 'Hold system wide tags';

CREATE TABLE `tag_links` (
  `tag_id` INT(11) NOT NULL COMMENT 'ID of the tag' ,
  `source_id` INT(11) NOT NULL COMMENT 'System Project ID of the thing thats been tagged.' ,
  PRIMARY KEY (`tag_id`, `source_id`)
) COMMENT 'Links system_projects and tags together';

INSERT INTO `tags` (`tag_name`, `tag_type`, `tag_url`)
SELECT LCASE(`name`), 4, `type_url` FROM `dt_project_types`;

UPDATE `tags` SET `tag_url`='business-card' WHERE `tag_name`='business card';
