-- add field for withdrawn
-- withdrawn entries are initialized to 0

ALTER TABLE `dt_entries` MODIFY COLUMN `deleted` TINYINT(1)  DEFAULT 0 COMMENT 'deleted entries should not be counted, but withdrawn entries should be counted',
 ADD COLUMN `withdrawn` TINYINT(1)  DEFAULT 0 COMMENT 'withdrawn entries are not marked as deleted' AFTER `deleted`;

