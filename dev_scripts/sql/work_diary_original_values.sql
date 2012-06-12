ALTER TABLE `work_diary` ADD COLUMN `original_timestamp` BIGINT NULL  AFTER `created_date` , ADD COLUMN `original_start_timestamp` BIGINT NULL  AFTER `original_timestamp` , ADD COLUMN 
`original_end_timestamp` BIGINT NULL  AFTER `original_start_timestamp` ;

