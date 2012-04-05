DROP TABLE IF EXISTS seo_keywords;
CREATE TABLE `seo_keywords` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `text` VARCHAR(100) DEFAULT NULL,
  `competition` DECIMAL(3,2) DEFAULT NULL,
  `monthly_search` INT(11) DEFAULT NULL,
  `words` INT(2) DEFAULT NULL,
  `fetch_count` INT(11) NOT NULL DEFAULT '10',
  `custom_title` VARCHAR(100) DEFAULT NULL,
  `custom_desc` VARCHAR(100) DEFAULT NULL,
  `custom_content` MEDIUMTEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_seo_keywords_text` (`text`)
) ENGINE=INNODB DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS seo_parents;
CREATE TABLE `seo_parents` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `keyword_id` INT(11) DEFAULT NULL,
  `parent_id` INT(11) DEFAULT NULL,
  `parent_type` TINYINT(4) NOT NULL,
  `last_generated` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_seo_parents_unique` (`keyword_id`,`parent_id`,`parent_type`)
) ENGINE=INNODB DEFAULT CHARSET=utf8
;