ALTER TABLE `fr_jobs`     CHANGE `approved` `approved` TINYINT(1) DEFAULT '0' NOT NULL;
ALTER TABLE `fr_jobs`     ADD COLUMN `deliverables` TEXT NULL AFTER `description`;
RENAME TABLE `contest_feature_types` TO `feature_types`;
RENAME TABLE `contest_features_available` TO `features_available`;
RENAME TABLE `contest_budget_types` TO `budget_types`;
ALTER TABLE `contest_budget_types_features_project_types`     CHANGE `contest_budget_type_id` `budget_type_id` INT(11) NOT NULL;
