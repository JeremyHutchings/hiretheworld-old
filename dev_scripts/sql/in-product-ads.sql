DROP TABLE IF EXISTS in_product_ads;
CREATE TABLE `in_product_ads` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `view` VARCHAR(100) DEFAULT NULL,
  `target` SMALLINT(6) NOT NULL,
  `disabled` TINYINT(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_in_product_ads_view` (`view`)
);

DROP TABLE IF EXISTS in_product_ads_interactions;
CREATE TABLE `in_product_ads_interactions` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `ad_id` INT(11) NOT NULL,
  `user_id` INT(11) DEFAULT NULL,
  `type` SMALLINT(6) NOT NULL,
  `location` SMALLINT(6) DEFAULT NULL,
  `date` DATETIME NULL,
  PRIMARY KEY (`id`)
);

INSERT INTO in_product_ads (`view`, target) VALUES ('escrow', 1), ('new-withdrawals', 2);