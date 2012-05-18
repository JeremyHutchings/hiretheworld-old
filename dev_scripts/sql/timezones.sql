ALTER TABLE `htw`.`users` ADD COLUMN `timezone` VARCHAR(45) NULL AFTER `banned`, ADD COLUMN `time_offset` INT(11) NULL AFTER `timezone`;
