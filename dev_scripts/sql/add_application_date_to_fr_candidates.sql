ALTER TABLE `fr_candidates` ADD COLUMN `application_date` DATETIME NULL  AFTER `cover_letter` ;

update `fr_candidates` set `application_date` = activity_date where `application_date` is null;