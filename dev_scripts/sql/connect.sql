ALTER TABLE `users_settings` DROP COLUMN `wants_sharing`;
CREATE TABLE `users_auto_shares`(     `id` INT NOT NULL AUTO_INCREMENT ,     `user_id` INT NOT NULL ,     `action_id` SMALLINT NOT NULL ,     `created` DATETIME NOT NULL ,     `deleted` TINYINT(1) NOT NULL DEFAULT '0' ,     PRIMARY KEY (`id`)  );
ALTER TABLE `users`     ADD COLUMN `tw_id` BIGINT NULL AFTER `li_id`;
ALTER TABLE `users_auto_shares`     ADD COLUMN `modified` DATETIME NOT NULL AFTER `created`;