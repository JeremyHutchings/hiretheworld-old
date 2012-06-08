ALTER TABLE `client_software_versions` DROP COLUMN `updater_change` , ADD COLUMN `windows_updater_change` TINYINT(1) NULL  AFTER `force_reinstall` , ADD COLUMN `osx_updater_change` TINYINT(1) 
NULL  AFTER `windows_updater_change` , ADD COLUMN `x11_updater_change` TINYINT(1) NULL  AFTER `osx_updater_change` 
, ADD INDEX `index_windows_updater_change` (`windows_updater_change` ASC) 
, ADD INDEX `index_osx_updater_change` (`osx_updater_change` ASC) 
, ADD INDEX `index_x11_updater_change` (`x11_updater_change` ASC) ;


