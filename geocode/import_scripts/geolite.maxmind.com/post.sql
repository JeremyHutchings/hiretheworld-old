UPDATE `maxmind_cities` SET `city`=NULL WHERE `city`="";
UPDATE `maxmind_cities` SET `accent_city`=NULL WHERE `accent_city`="";
UPDATE `maxmind_cities` SET `region`=NULL WHERE `region`="";

ALTER TABLE `maxmind_cities`
 ADD INDEX `country`(`country`),
 ADD INDEX `city`(`city`),
 ADD INDEX `accent_city`(`accent_city`);

-- optimize
OPTIMIZE TABLE `maxmind_cities`;

