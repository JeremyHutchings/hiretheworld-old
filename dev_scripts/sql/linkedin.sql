ALTER TABLE `fr_users_education`     CHANGE `degree` `degree` VARCHAR(250) CHARACTER SET utf8 COLLATE utf8_general_ci NULL ;
ALTER TABLE `fr_users_education`     ADD COLUMN `li_id` BIGINT NULL AFTER `description`;
ALTER TABLE `fr_users_employments`     ADD COLUMN `li_id` BIGINT NULL AFTER `description`;
UPDATE `users_skills` SET `LEVEL` = 1 WHERE `LEVEL` = 0;
UPDATE `users_skills` SET `LEVEL` = 2 WHERE `LEVEL` = 3;
UPDATE `users_skills` SET `LEVEL` = 3 WHERE `LEVEL` = 4;
UPDATE `users_skills` SET `LEVEL` = 4 WHERE `LEVEL` = 5;