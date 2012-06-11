ALTER TABLE `users` ADD COLUMN `avatar_custom` TINYINT(1) NOT NULL DEFAULT 0 AFTER `avatar_type`;
ALTER TABLE `users` MODIFY COLUMN `avatar_type` TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE `users` ADD COLUMN `avatar_check_time` DATETIME  DEFAULT NULL AFTER `avatar_custom`;
