ALTER TABLE `projects` ADD COLUMN `project_has_unverified_funds` TINYINT(1)  DEFAULT 0 COMMENT 'does this project use unverified funds?' AFTER `project_fr_workload`;
