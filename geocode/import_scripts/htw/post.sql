ALTER TABLE `countries`
 ADD INDEX `code`(`code`),
 ADD INDEX `name`(`name`);

ALTER TABLE `provinces`
 ADD INDEX `code`(`code`),
 ADD INDEX `name`(`name`);

DROP TABLE IF EXISTS `htw_countries`;
DROP TABLE IF EXISTS `htw_provinces`;

ALTER TABLE `countries` RENAME TO `htw_countries`;
ALTER TABLE `provinces` RENAME TO `htw_provinces`;

