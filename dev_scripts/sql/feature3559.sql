CREATE TABLE `ipgeo_cache` (
  `id` BIGINT  NOT NULL AUTO_INCREMENT COMMENT 'id column isn\'t really used for anything...',
  `ip_addr` INTEGER UNSIGNED NOT NULL COMMENT 'ip address to look up',
  `modified` DATETIME  NOT NULL COMMENT 'retrieval time',
  `city` VARCHAR(128)  DEFAULT NULL COMMENT 'decoded city',
  `region` VARCHAR(16)  DEFAULT NULL COMMENT 'decoded region (state/province code)',
  `country` VARCHAR(2)  DEFAULT NULL COMMENT 'decoded country code',
  `lat` DOUBLE  NOT NULL COMMENT 'decimal degrees latitude',
  `long` DOUBLE  NOT NULL COMMENT 'decimal degrees longitude',
  `raw` TEXT  NOT NULL COMMENT 'raw data from provider',
  `provider` INTEGER  NOT NULL DEFAULT 0 COMMENT 'id of data provider',
  PRIMARY KEY (`id`),
  INDEX `ip_addr`(`ip_addr`),
  INDEX `modified`(`modified`)
)
ENGINE = InnoDB
CHARACTER SET utf8 COLLATE utf8_general_ci
COMMENT = 'cache for ip geolocation data';

-- grant insert
grant insert on ipgeo_cache to 'geocode'@'localhost';

