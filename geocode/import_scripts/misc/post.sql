DELETE FROM `civicspace_pc_us` WHERE `zip`="";

ALTER TABLE `civicspace_pc_us`
 ADD INDEX `zip`(`zip`),
 ADD INDEX `city`(`city`);

-- optimize
OPTIMIZE TABLE `civicspace_pc_us`;

