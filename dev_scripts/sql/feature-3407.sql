CREATE  TABLE `mkt_metadata_niche_landing_pages` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `niche` INT(11) NULL ,
  `ini_file_name` VARCHAR(45) NULL ,
  `url_file_name` VARCHAR(45) NULL ,
  `display_name` VARCHAR(45) NULL,
  PRIMARY KEY (`id`) ,
  UNIQUE INDEX `url_file_name_UNIQUE` (`url_file_name` ASC) ,
  UNIQUE INDEX `ini_file_name_UNIQUE` (`ini_file_name` ASC) );
