ALTER TABLE `fr_jobs` ADD COLUMN `reviewed` TINYINT(1) NULL DEFAULT 0  AFTER `interval` ;
UPDATE `fr_job` SET reviewed = 1;
