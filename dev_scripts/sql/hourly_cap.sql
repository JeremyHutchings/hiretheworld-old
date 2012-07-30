/** Sasan May 30 **/

/** Add a flag to the work_diary table to keep track of overtime updates **/
ALTER TABLE `work_diary` ADD COLUMN `overtime` TINYINT NOT NULL  AFTER `created_date`;
