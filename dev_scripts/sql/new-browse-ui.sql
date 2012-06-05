DROP TABLE IF EXISTS people_filters;
CREATE TABLE `people_filters` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) DEFAULT NULL,
  `name` VARCHAR(64) DEFAULT NULL,
  `categories` TEXT,
  `skills` TEXT DEFAULT NULL,
  `countries` TEXT DEFAULT NULL,
  `rating` INT(11) DEFAULT NULL,
  `min_hourly` INT(11) NOT NULL DEFAULT 0,
  `max_hourly` INT(11) NOT NULL DEFAULT 200,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
);