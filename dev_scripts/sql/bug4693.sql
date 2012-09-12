ALTER TABLE `projects_watchers` CHANGE COLUMN `last_seen` `last_seen_public` DATETIME  DEFAULT '0000-00-00 00:00:00',
 ADD COLUMN `last_seen_private` DATETIME  DEFAULT '0000-00-00 00:00:00' AFTER `last_seen_public`,
 ADD INDEX `last_seen_public`(`last_seen_public`),
 ADD INDEX `last_seen_private`(`last_seen_private`),
 ADD INDEX `last_emailed`(`last_emailed`);

UPDATE projects_watchers SET last_seen_private = last_seen_public;
