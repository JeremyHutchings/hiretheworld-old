CREATE  TABLE `client_software_errors` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `ip` VARCHAR(45),
  `user_id` INT(11) NULL ,
  `error` TEXT NOT NULL ,
  `stacktrace` MEDIUMTEXT NULL ,
  `time` BIGINT NULL ,
  `severity` INT(4) NULL ,
  `system_information` MEDIUMTEXT NULL ,
  PRIMARY KEY (`id`) );
