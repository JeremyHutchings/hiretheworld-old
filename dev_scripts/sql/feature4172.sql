DROP TABLE IF EXISTS `session_length`;
CREATE TABLE `session_length` (
  `id` INTEGER  NOT NULL AUTO_INCREMENT COMMENT 'standard auto-increment primary key',
  `user_id` INTEGER  NOT NULL COMMENT 'user_id',
  `time_begin` DATETIME  NOT NULL COMMENT 'time at the beginning of the session',
  `modified` DATETIME  NOT NULL COMMENT 'modified time of record (used to calculate length)',
  `update_count` INTEGER  NOT NULL DEFAULT 0 COMMENT 'how many updates were made to this session',
  PRIMARY KEY (`id`),
  INDEX `user_id`(`user_id`),
  INDEX `user_time`(`user_id`, `modified`)
)
ENGINE = MyISAM
COMMENT = 'session length per user';

