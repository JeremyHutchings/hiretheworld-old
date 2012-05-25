ALTER TABLE `work_diary` ADD COLUMN `created_date` DATETIME NOT NULL  AFTER `pay_period`;
ALTER TABLE `work_diary` ADD COLUMN `old_offset` INT NOT NULL  AFTER `pay_period`;
ALTER TABLE `work_diary` ADD COLUMN `new_offset` INT NOT NULL  AFTER `pay_period`;
ALTER TABLE `work_diary` ADD COLUMN `client_guid` VARCHAR(36) NOT NULL  AFTER `pay_period`;