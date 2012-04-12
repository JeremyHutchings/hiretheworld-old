CREATE  TABLE `htw`.`client_software_versions` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `client_software` VARCHAR(45) NULL ,
  `version` VARCHAR(45) NULL ,
  `updater_change` TINYINT(1) NULL ,
  `force_reinstall` TINYINT(1) NULL ,
  PRIMARY KEY (`id`) );
