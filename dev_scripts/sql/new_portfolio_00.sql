DROP TABLE IF EXISTS htw.portfolio_comments, htw.portfolio_sections, htw.portfolio_skills, htw.portfolio_items;
RENAME TABLE htw.portfolio_item TO htw.portfolio_items;

ALTER TABLE htw.portfolio_sets
DROP privacy_level_id,
ADD description MEDIUMTEXT NULL DEFAULT NULL,
ADD url VARCHAR(256) NULL DEFAULT NULL,
ADD featured TINYINT DEFAULT 0,
ADD contest_id INT(11) NULL DEFAULT NULL,
ADD last_modified DATE NOT NULL,
ADD visible TINYINT DEFAULT 1,
ADD deleted TINYINT DEFAULT 0;

ALTER TABLE htw.portfolio_items
DROP category, DROP allow_comments,
CHANGE sort_order sort_order INT(11) NOT NULL DEFAULT 1,
ADD visible TINYINT DEFAULT 1,
ADD file_id INT(11) NULL DEFAULT NULL;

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
