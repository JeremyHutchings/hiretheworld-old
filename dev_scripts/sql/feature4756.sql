ALTER TABLE `mkt_metadata_contest_thumbs` ADD COLUMN `changed` TINYINT(1)  NOT NULL DEFAULT 1 COMMENT 'set if this thumbnail needs to be regenerated' AFTER `y2`;

