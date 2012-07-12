ALTER TABLE `seo_keywords` ADD COLUMN `last_fetched` DATETIME NULL  AFTER `fetch_count` , ADD COLUMN `blacklisted` INT(1) NOT NULL DEFAULT 0  AFTER `custom_content` ;

update seo_keywords set last_fetched = '2012-04-02 12:15';

UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='1';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='2';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='3';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='6';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='8';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='9';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='14';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='27';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='351';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='149';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='150';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='148';
UPDATE `seo_keywords` SET `blacklisted`=1 WHERE `id`='147';

