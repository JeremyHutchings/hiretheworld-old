ALTER TABLE `budget_types`     ADD COLUMN `code` CHAR(15) NOT NULL AFTER `site`;
UPDATE `budget_types` SET `code` = `name`;

UPDATE `budget_types` SET `end_date` = DATE( NOW() ) WHERE `end_date` IS null;

INSERT INTO `htw`.`budget_types`(`id`,`site`,`code`,`name`,`fee`,`deposit`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'2','Budget','Budget','40','0','7','7','1',ADDDATE( DATE(NOW()), INTERVAL 1 DAY ),NULL);
INSERT INTO `htw`.`budget_types`(`id`,`site`,`code`,`name`,`fee`,`deposit`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'2','Standard','Professional','45','0','7','7','1.55556',ADDDATE( DATE(NOW()), INTERVAL 1 DAY ),NULL);
INSERT INTO `htw`.`budget_types`(`id`,`site`,`code`,`name`,`fee`,`deposit`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'2','Pro','Elite','95','0','3','11','3.55556',ADDDATE( DATE(NOW()), INTERVAL 1 DAY ),NULL);

CREATE TEMPORARY TABLE tmp_cb SELECT 12 AS budget_type_id, feature_id, project_type_id, feature_type_id, can_edit, `default` FROM contest_budget_types_features_project_types WHERE budget_type_id = 6;
INSERT INTO contest_budget_types_features_project_types(budget_type_id, feature_id, project_type_id, feature_type_id, can_edit, `default`) SELECT * FROM tmp_cb;

DROP TABLE tmp_cb;
CREATE TEMPORARY TABLE tmp_cb SELECT 11 AS budget_type_id, feature_id, project_type_id, feature_type_id, can_edit, `default` FROM contest_budget_types_features_project_types WHERE budget_type_id = 5;
INSERT INTO contest_budget_types_features_project_types(budget_type_id, feature_id, project_type_id, feature_type_id, can_edit, `default`) SELECT * FROM tmp_cb;

DROP TABLE tmp_cb;
CREATE TEMPORARY TABLE tmp_cb SELECT 10 AS budget_type_id, feature_id, project_type_id, feature_type_id, can_edit, `default` FROM contest_budget_types_features_project_types WHERE budget_type_id = 4;
INSERT INTO contest_budget_types_features_project_types(budget_type_id, feature_id, project_type_id, feature_type_id, can_edit, `default`) SELECT * FROM tmp_cb;
DROP TABLE tmp_cb;

UPDATE dt_project_types SET minimum_price = minimum_price + 25;

UPDATE `dt_project_types` SET `minimum_price`='425' WHERE `id`='18';