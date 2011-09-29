-- refs #1490
ALTER TABLE `files` ADD COLUMN `source_id` INT(11) NOT NULL AFTER `deleted`;
UPDATE `files` SET `source_id` = project_id WHERE source_id = 0;
ALTER TABLE `files` DROP COLUMN `project_id`;