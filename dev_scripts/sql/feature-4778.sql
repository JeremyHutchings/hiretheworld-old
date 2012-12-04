UPDATE `features_available` SET `price`='29' WHERE `id`='16';
UPDATE `features_available` SET `price`='19' WHERE `id`='17';
UPDATE `features_available` SET `price`='15' WHERE `id`='14';
UPDATE `features_available` SET `price`='99' WHERE `id`='12';

UPDATE `contest_budget_types_features_project_types` SET `default` = 0, `feature_type_id` = 2 WHERE `budget_type_id` IN ( 10,11,12 ) AND `feature_id` = 14;
UPDATE `contest_budget_types_features_project_types` SET `default` = 0, `feature_type_id` = 2 WHERE `budget_type_id` IN ( 10,11 ) AND `feature_id` = 12;
DELETE FROM `contest_budget_types_features_project_types` WHERE `feature_id` = 15;

UPDATE `budget_types` SET `max_length`='12' WHERE `id`='12';