UPDATE `populardata_pc_ca` SET `pc` = replace(`pc`, " ", "");
ALTER TABLE `populardata_pc_ca` MODIFY COLUMN `pc` CHAR(6);

ALTER TABLE `populardata_pc_ca`
 DROP COLUMN `id`,
 DROP COLUMN `province_long`;

ALTER TABLE `populardata_pc_ca`
 ADD INDEX `pc`(`pc`),
 ADD INDEX `city`(`city`),
 ADD INDEX `province`(`province`);

UPDATE `populardata_pc_us` SET `latitude`=NULL, `longitude`=NULL WHERE `latitude`=0 AND `longitude`=0;
UPDATE `populardata_pc_us` SET `region`=NULL WHERE `region`="";
UPDATE `populardata_pc_us` SET `type`=replace(`type`, "\"", "");

ALTER TABLE `populardata_pc_us`
 ADD INDEX `zip`(`zip`),
 ADD INDEX `city`(`city`);

-- optimize
OPTIMIZE TABLE `populardata_pc_ca`;
OPTIMIZE TABLE `populardata_pc_us`;

