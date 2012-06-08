/** Sasan May 30 **/

/** Add a flag to the work_diary table to keep track of overtime updates **/
ALTER TABLE `work_diary` ADD COLUMN `overtime` TINYINT NOT NULL DEFAULT 0 AFTER `created_date`;
ALTER TABLE `work_diary` ADD COLUMN `invoice_id` INT NULL AFTER `created_date`;

ALTER TABLE `work_diary` ADD COLUMN `overtime` INT NOT NULL DEFAULT 0 AFTER `created_date`;
ALTER TABLE `work_diary` ADD COLUMN `billabletime` INT NOT NULL DEFAULT 0 AFTER `created_date`;