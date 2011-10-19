ALTER TABLE `payment_methods`
 ADD COLUMN `ip_addr` INTEGER UNSIGNED DEFAULT NULL COMMENT 'ip address at the time the payment method was added' AFTER `deleted`,
 ADD COLUMN `ip_lat` DOUBLE  DEFAULT NULL COMMENT 'ip geolocated latitude' AFTER `ip_addr`,
 ADD COLUMN `ip_long` DOUBLE  DEFAULT NULL COMMENT 'ip geolocated longitude' AFTER `ip_lat`,
 ADD COLUMN `confidence` FLOAT  DEFAULT NULL COMMENT 'confidence between ip address and billing address' AFTER `ip_long`,
 ADD COLUMN `geo_lat` DOUBLE  DEFAULT NULL COMMENT 'geocoded latitude (from billing address)' AFTER `confidence`,
 ADD COLUMN `geo_long` DOUBLE  DEFAULT NULL COMMENT 'geocoded longitude (from billing address)' AFTER `geo_lat`;

ALTER TABLE `projects_payment_methods`
 ADD COLUMN `ip_date` DATETIME DEFAULT NULL COMMENT 'date ip geolocation was performed' AFTER `payment_method_id`,
 ADD COLUMN `ip_addr` INTEGER UNSIGNED DEFAULT NULL COMMENT 'ip address at the time of payment' AFTER `ip_date`,
 ADD COLUMN `ip_lat` DOUBLE  DEFAULT NULL COMMENT 'ip geolocated latitude' AFTER `ip_addr`,
 ADD COLUMN `ip_long` DOUBLE  DEFAULT NULL COMMENT 'ip geolocated longitude' AFTER `ip_lat`,
 ADD COLUMN `confidence` FLOAT  DEFAULT NULL COMMENT 'confidence between ip address and billing address' AFTER `ip_long`;
