ALTER TABLE `tag_links` CHANGE COLUMN `source_id` `project_id` INTEGER  NOT NULL COMMENT 'System Project ID of the thing thats been tagged.',
 DROP PRIMARY KEY,
 ADD PRIMARY KEY  USING BTREE(`tag_id`, `project_id`);

ALTER TABLE `tag_links` ADD INDEX `project_id`(`project_id`);

