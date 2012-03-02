ALTER TABLE `users_heard_about_us` ADD COLUMN `description` TEXT NULL  AFTER `heard_id` ;
UPDATE `heard_about_us_sources` SET id = 23 WHERE id = 8;
UPDATE `users_heard_about_us` SET heard_id = 23 WHERE heard_id = 8;
UPDATE `heard_about_us_sources` SET name = 'Blog or Forum' WHERE id = 4;
UPDATE `heard_about_us_sources` SET name = 'Newspaper or Magazine' WHERE id = 5;
INSERT INTO `heard_about_us_sources` (`id`, `name`, `show`) VALUES ('8', 'Radio', '1');
