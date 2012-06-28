DROP TABLE IF EXISTS project_filters;
CREATE TABLE `project_filters` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) DEFAULT NULL,
  `name` VARCHAR(64) DEFAULT NULL,
  `contest_types` TEXT DEFAULT NULL,
  `categories` TEXT DEFAULT NULL,
  `skills` TEXT DEFAULT NULL,
  `job_type` CHAR(1) NULL,
  `min_budget` INT(11) NOT NULL DEFAULT '0',
  `max_budget` INT(11) NOT NULL DEFAULT '5000',
  `status` TEXT DEFAULT NULL,
  `search_term` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
);

ALTER TABLE dt_project_types ADD COLUMN type_url VARCHAR(50) NULL;
UPDATE dt_project_types SET type_url = REPLACE(REPLACE(LOWER(NAME), ' ', '-'), '&', 'and');
ALTER TABLE dt_project_types ADD UNIQUE INDEX (`type_url`); 