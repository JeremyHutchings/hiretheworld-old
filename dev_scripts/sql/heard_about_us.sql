ALTER TABLE `htw`.`users_heard_about_us` ADD COLUMN `description` TEXT NULL  AFTER `heard_id` ;
UPDATE htw.heard_about_us_sources SET id = 23 WHERE id = 8;
UPDATE htw.heard_about_us_sources SET name = 'Blog or Forum' WHERE id = 4;
UPDATE htw.heard_about_us_sources SET name = 'Newspaper or Magazine' WHERE id = 5;
INSERT INTO htw.heard_about_us_sources (`id`, `name`, `show`) VALUES ('8', 'Radio', '1');
