ALTER TABLE `budget_types`     ADD COLUMN `code` CHAR(15) NOT NULL AFTER `site`;
UPDATE `budget_types` SET `code` = `name`;

UPDATE `budget_types` SET `end_date` = DATE( NOW() ) WHERE `end_date` IS null;

INSERT INTO `htw`.`budget_types`(`id`,`site`,`code`,`name`,`fee`,`deposit`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'2','Budget','Budget','40','0','7','7','1',ADDDATE( DATE(NOW()), INTERVAL 1 DAY ),NULL);
INSERT INTO `htw`.`budget_types`(`id`,`site`,`code`,`name`,`fee`,`deposit`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'2','Standard','Professional','45','0','7','7','1.55556',ADDDATE( DATE(NOW()), INTERVAL 1 DAY ),NULL);
INSERT INTO `htw`.`budget_types`(`id`,`site`,`code`,`name`,`fee`,`deposit`,`min_length`,`max_length`,`prize_multiplier`,`start_date`,`end_date`) VALUES ( NULL,'2','Pro','Elite','95','0','3','11','3.55556',ADDDATE( DATE(NOW()), INTERVAL 1 DAY ),NULL);