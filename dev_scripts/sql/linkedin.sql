ALTER TABLE `fr_users_education`     CHANGE `degree` `degree` VARCHAR(250) CHARACTER SET utf8 COLLATE utf8_general_ci NULL ;
ALTER TABLE `fr_users_education`     ADD COLUMN `li_id` BIGINT NULL AFTER `description`;
ALTER TABLE `fr_users_employments`     ADD COLUMN `li_id` BIGINT NULL AFTER `description`;