ALTER TABLE `campaigns` ADD COLUMN `route_id` BIGINT  DEFAULT NULL COMMENT 'id to an entry in the routes table' AFTER `landing_page`,
 ADD COLUMN `uri` TEXT  DEFAULT NULL COMMENT 'if uri is not null, then an entry in the routes table exists' AFTER `route_id`,
 ADD COLUMN `redirect` TEXT  DEFAULT NULL COMMENT 'page to redirect to, or the root page if null' AFTER `uri`,
 ADD COLUMN `utm_source` TEXT  DEFAULT NULL COMMENT 'utm_source field' AFTER `redirect`,
 ADD COLUMN `utm_medium` TEXT  DEFAULT NULL COMMENT 'utm_medium field' AFTER `utm_source`,
 ADD COLUMN `utm_campaign` TEXT  DEFAULT NULL COMMENT 'utm_campaign field' AFTER `utm_medium`;

