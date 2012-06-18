/** Allowing NULL values for project amount and total **/
/** This is for im flexible **/
ALTER TABLE `projects` CHANGE COLUMN `project_amount` `project_amount` DECIMAL(9,2) NULL COMMENT 'price or maximum prize amount'  ;
ALTER TABLE `projects` CHANGE COLUMN `project_total` `project_total` DECIMAL(9,2) NULL COMMENT 'price or total prize amount'  ;
