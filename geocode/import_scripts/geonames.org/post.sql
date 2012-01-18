ALTER TABLE `geonames_main`
 DROP COLUMN `alternatenames`;

ALTER TABLE `geonames_main`
 ADD PRIMARY KEY (`id`),
 ADD INDEX `name`(`name`),
 ADD INDEX `asciiname`(`asciiname`),
 ADD INDEX `fclass`(`fclass`),
 ADD INDEX `fcode`(`fcode`),
 ADD INDEX `country`(`country`);

ALTER TABLE `geonames_alt`
 ADD PRIMARY KEY (`id`),
 ADD INDEX `geonameid`(`geonameid`),
 ADD INDEX `alternateName`(`alternateName`),
 ADD INDEX `isPreferredName`(`isPreferredName`);

UPDATE `geonames_country` SET `fips_code`=NULL WHERE `fips_code`="";
UPDATE `geonames_country` SET `capital`=NULL WHERE `capital`="";
UPDATE `geonames_country` SET `currency`=NULL WHERE `currency`="";
UPDATE `geonames_country` SET `currencyName`=NULL WHERE `currencyName`="";
UPDATE `geonames_country` SET `phone`=NULL WHERE `phone`="";
UPDATE `geonames_country` SET `postalCodeFormat`=NULL WHERE `postalCodeFormat`="";
UPDATE `geonames_country` SET `postalCodeRegex`=NULL WHERE `postalCodeRegex`="";
UPDATE `geonames_country` SET `languages`=NULL WHERE `languages`="";
UPDATE `geonames_country` SET `neighbours`=NULL WHERE `neighbours`="";
UPDATE `geonames_country` SET `equivalentFipsCode`=NULL WHERE `equivalentFipsCode`="";

ALTER TABLE `geonames_country`
 ADD PRIMARY KEY (`iso_alpha2`),
 ADD INDEX `name`(`name`),
 ADD INDEX `geonameid`(`geonameid`);

UPDATE `geonames_admin1Codes` SET `name`=NULL WHERE `name`="";
UPDATE `geonames_admin1Codes` SET `nameAscii`=NULL WHERE `nameAscii`="";

ALTER TABLE `geonames_admin1Codes`
 ADD INDEX `code`(`code`),
 ADD INDEX `name`(`name`),
 ADD INDEX `nameAscii`(`nameAscii`);

UPDATE `geonames_featureCodes` SET `name`=NULL WHERE `name`="";
UPDATE `geonames_featureCodes` SET `description`=NULL WHERE `description`="";

ALTER TABLE `geonames_featureCodes`
 ADD PRIMARY KEY (`code`),
 ADD INDEX `name`(`name`);

ALTER TABLE `geonames_pc`
 ADD INDEX `cc2`(`cc2`),
 ADD INDEX `pc`(`pc`);

-- optimize
OPTIMIZE TABLE `geonames_main`;
OPTIMIZE TABLE `geonames_alt`;
OPTIMIZE TABLE `geonames_country`;
OPTIMIZE TABLE `geonames_admin1Codes`;
OPTIMIZE TABLE `geonames_featureCodes`;
OPTIMIZE TABLE `geonames_pc`;

