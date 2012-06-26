ALTER TABLE `people_filters` ADD COLUMN `created` DATETIME  NOT NULL AFTER `user_id`;
ALTER TABLE `people_filters` ADD COLUMN `search_term` TEXT  NOT NULL AFTER `max_hourly`;
