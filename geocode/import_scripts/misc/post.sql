DELETE FROM `civicspace_pc_us` WHERE `zip`="";

ALTER TABLE `civicspace_pc_us`
 ADD INDEX `zip`(`zip`),
 ADD INDEX `city`(`city`);

ALTER TABLE `fips_10_4`
 ADD INDEX `cc`(`cc`),
 ADD INDEX `code`(`code`),
 ADD INDEX `region`(`region`);

ALTER TABLE `fips_3166_2`
 ADD INDEX `cc`(`cc`),
 ADD INDEX `code`(`code`),
 ADD INDEX `region`(`region`);

-- optimize
OPTIMIZE TABLE `civicspace_pc_us`;
OPTIMIZE TABLE `fips_10_4`;
OPTIMIZE TABLE `fips_3166_2`;
