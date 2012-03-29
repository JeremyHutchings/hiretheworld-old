CREATE TABLE `social_clicks`(     `id` INT NOT NULL AUTO_INCREMENT ,     `clicker_id` INT ,     `receiver_id` INT NOT NULL ,     `type` SMALLINT NOT NULL ,     `ref` VARCHAR(25) NOT NULL ,     `link` VARCHAR(500) NOT NULL ,     PRIMARY KEY (`id`)  );
ALTER TABLE `social_clicks`     ADD COLUMN `page` SMALLINT NOT NULL AFTER `link`;
ALTER TABLE `social_clicks`     CHANGE `link` `link` VARCHAR(850) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL;
ALTER TABLE `social_clicks`     ADD COLUMN `deleted` TINYINT DEFAULT '0' NOT NULL AFTER `page`;