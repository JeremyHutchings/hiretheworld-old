ALTER TABLE `promo_codes`
  ADD COLUMN `project_id` INT NULL  AFTER `domain` ,
  ADD COLUMN `created_date` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP()  AFTER `project_id` ;
