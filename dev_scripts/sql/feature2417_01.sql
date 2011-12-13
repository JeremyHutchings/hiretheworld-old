ALTER TABLE `withdrawal_methods` ADD COLUMN `ip_addr` INTEGER UNSIGNED DEFAULT NULL COMMENT 'ip address at the time the withdrawal method was added' AFTER `credential3`,
 ADD COLUMN `ip_lat` DOUBLE  DEFAULT NULL COMMENT 'ip geolocated latitude' AFTER `ip_addr`,
 ADD COLUMN `ip_long` DOUBLE  DEFAULT NULL COMMENT 'ip geolocated longitude' AFTER `ip_lat`,
 ADD COLUMN `confidence` FLOAT  DEFAULT NULL COMMENT 'confidence between ip address and payment address' AFTER `ip_long`,
 ADD COLUMN `geo_lat` DOUBLE  DEFAULT NULL COMMENT 'geocoded latitude (from payment address)' AFTER `confidence`,
 ADD COLUMN `geo_long` DOUBLE  DEFAULT NULL COMMENT 'geocoded longitude (from payment address)' AFTER `geo_lat`;

