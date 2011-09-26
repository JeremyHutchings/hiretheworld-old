-- create new columns in projects table

ALTER TABLE `projects` ADD COLUMN `project_featured` INTEGER  NOT NULL DEFAULT 0 COMMENT 'featured \'flag\': sorts descending so the higher the featured value, the higher up in the sort order this job goes' AFTER `project_deleted`,
 ADD COLUMN `project_rank` INTEGER  NOT NULL DEFAULT 0 COMMENT 'project display ranking (sorts right after featured)' AFTER `project_featured`,
 ADD COLUMN `project_display` INTEGER  NOT NULL DEFAULT 0 COMMENT 'bitfield of display options: one option is \'highlighted\'' AFTER `project_rank`;
