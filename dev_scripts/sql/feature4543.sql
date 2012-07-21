CREATE TABLE `bp_iptrack` (
  `id` INTEGER  NOT NULL AUTO_INCREMENT,
  `user_id` INTEGER  NOT NULL,
  `time_begin` DATETIME  NOT NULL,
  `modified` DATETIME  NOT NULL,
  `ip_address` INTEGER UNSIGNED NOT NULL,
  `ipgeo_id` INTEGER  DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `user_id`(`user_id`, `ip_address`),
  INDEX `modified`(`modified`)
)
ENGINE = MyISAM;

CREATE TABLE `bp_ipgeo` (
  `id` INTEGER  NOT NULL AUTO_INCREMENT,
  `modified` DATETIME  NOT NULL,
  `geo_id` INTEGER  NOT NULL,
  PRIMARY KEY (`id`)
)
ENGINE = MyISAM;

CREATE TABLE `bp_geo` (
  `id` INTEGER  NOT NULL AUTO_INCREMENT,
  `modified` DATETIME  NOT NULL,
  `city` VARCHAR(64)  DEFAULT NULL,
  `region` VARCHAR(64)  DEFAULT NULL,
  `country` VARCHAR(64)  DEFAULT NULL,
  `lat` float  DEFAULT NULL,
  `long` float  DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `city`(`city`, `region`, `country`)
)
ENGINE = MyISAM;

