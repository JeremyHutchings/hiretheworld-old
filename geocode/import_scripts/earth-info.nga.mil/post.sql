UPDATE `nga` SET `cc2`=NULL WHERE `cc2`="";
UPDATE `nga` SET `lc`=NULL WHERE `lc`="";
UPDATE `nga` SET `generic`=NULL WHERE `generic`="";
UPDATE `nga` SET `short_form`=NULL WHERE `short_form`="";
UPDATE `nga` SET `note`=NULL WHERE `note`="";

ALTER TABLE `nga`
 ADD INDEX `fc`(`fc`),
 ADD INDEX `dsg`(`dsg`),
 ADD INDEX `cc1`(`cc1`),
 ADD INDEX `nt`(`nt`),
 ADD INDEX `full_name_ro`(`full_name_ro`),
 ADD INDEX `full_name_nd_ro`(`full_name_nd_ro`);

-- optimize
OPTIMIZE TABLE `nga`;

