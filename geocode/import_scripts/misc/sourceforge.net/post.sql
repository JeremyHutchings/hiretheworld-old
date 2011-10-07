UPDATE `sourceforge_pc_us` SET `city`=NULL WHERE `city`="";

ALTER TABLE `sourceforge_pc_us`
 DROP COLUMN `state_long`;

ALTER TABLE `sourceforge_pc_us`
 ADD INDEX `zip`(`zip`),
 ADD INDEX `city`(`city`);

-- optimize
OPTIMIZE TABLE `sourceforge_pc_us`;

