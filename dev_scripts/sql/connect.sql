ALTER TABLE `users_settings` DROP COLUMN `wants_sharing`;
ALTER TABLE `users`     ADD COLUMN `tw_id` BIGINT NULL AFTER `li_id`;
ALTER TABLE `users_tokens`     ADD COLUMN `created` DATETIME NOT NULL AFTER `type`,     ADD COLUMN `deleted` TINYINT NOT NULL AFTER `created`,     ADD COLUMN `date_deleted` DATETIME NULL AFTER `deleted`;
ALTER TABLE `users_tokens`     ADD COLUMN `date_last_published` DATETIME NULL AFTER `date_deleted`;
ALTER TABLE `users_tokens`     CHANGE `deleted` `deleted` TINYINT(1) DEFAULT '0' NOT NULL;
UPDATE `users_tokens` SET `created` = NOW();