DROP TABLE IF EXISTS `users_aliases`;
CREATE TABLE `users_aliases` (
  `id` INTEGER  NOT NULL AUTO_INCREMENT,
  `user_id` INTEGER  NOT NULL COMMENT 'user_id of user_name',
  `user_name` VARCHAR(25)  NOT NULL COMMENT '(old) user_name (should be unique)',
  `current` TINYINT(1)  DEFAULT 0 COMMENT 'set if this is the current user_name of user_id',
  PRIMARY KEY (`id`),
  INDEX `user_id`(`user_id`),
  INDEX `user_name`(`user_name`)
)
ENGINE = InnoDB
CHARACTER SET utf8 COLLATE utf8_general_ci
COMMENT = 'record of old user names that have been changed';

INSERT INTO `users_aliases` (`user_id`, `user_name`, `current`)
SELECT `id` AS `user_id`, `user_name`, 1 AS `current` FROM `users` ORDER BY `user_id`;

INSERT INTO `users_aliases` (`user_id`, `user_name`) VALUES (7351,'Independence-Alterna'),(2008,'dvck10');

