DROP TABLE IF EXISTS people_filters;
CREATE TABLE `people_filters` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) DEFAULT NULL,
  `name` VARCHAR(64) DEFAULT NULL,
  `categories` TEXT,
  `skills` TEXT DEFAULT NULL,
  `countries` TEXT DEFAULT NULL,
  `min_hourly` INT(11) NOT NULL DEFAULT 0,
  `max_hourly` INT(11) NOT NULL DEFAULT 200,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
);

ALTER TABLE categories ADD COLUMN category_url VARCHAR(50) DEFAULT NULL;
ALTER TABLE categories ADD UNIQUE INDEX `idx_category_url_unique` (`category_url`); 

UPDATE categories SET category_url = 'websites-it-software' WHERE id = 1;
UPDATE categories SET category_url = 'writing-research' WHERE id = 4;
UPDATE categories SET category_url = 'office-admin-support' WHERE id = 5;
UPDATE categories SET category_url = 'video-multimedia' WHERE id = 6;
UPDATE categories SET category_url = 'sales-marketing' WHERE id = 8;
UPDATE categories SET category_url = 'business-accounting-legal' WHERE id = 9;
UPDATE categories SET category_url = 'other' WHERE id = 41;
UPDATE categories SET category_url = 'graphic-design' WHERE id = 25;

DELETE FROM routes WHERE id IN (11827, 11828, 14, 15, 16);
DELETE FROM routes WHERE uri LIKE "%contractor/%";
INSERT INTO routes (`id`,`uri`,`uri_length`,`priority`,`subsystem`,`mode`,`key`,`target`,`access_count`,`access_time`,`auto`) VALUES ( NULL,'contractors/browse-by-category','30','0','0','301','/contractors/browse-by-category/','browse/people','0',NULL,'0');
INSERT INTO routes (`id`,`uri`,`uri_length`,`priority`,`subsystem`,`mode`,`key`,`target`,`access_count`,`access_time`,`auto`) VALUES ( NULL,'contractors/browse-by-category','30','0','0','301','/contractors/browse-by-category/.*/','browse/people','0',NULL,'0');
INSERT INTO routes (`id`,`uri`,`uri_length`,`priority`,`subsystem`,`mode`,`key`,`target`,`access_count`,`access_time`,`auto`) VALUES ( NULL,'contractor','30','0','0','301','/contractor/.*/','browse/people','0',NULL,'0');