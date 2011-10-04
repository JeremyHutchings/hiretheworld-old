ALTER TABLE `fr_jobs`     CHANGE `approved` `approved` TINYINT(1) DEFAULT '0' NOT NULL;
ALTER TABLE `fr_jobs`     ADD COLUMN `deliverables` TEXT NULL AFTER `description`;
