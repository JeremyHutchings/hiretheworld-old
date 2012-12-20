UPDATE portfolio_items AS pi
INNER JOIN files AS f ON pi.file_id = f.id
INNER JOIN projects AS p ON pi.spid = p.project_id
SET p.project_date = f.date;

UPDATE projects AS p
INNER JOIN portfolio_sets AS ps ON p.project_id = ps.spid
SET p.project_date = '2012-01-01 00:00:00'
WHERE (p.project_date IS NULL OR p.project_date = '0000-00-00 00:00:00') AND p.project_visible = 1 AND p.project_deleted = 0;

UPDATE projects AS p
INNER JOIN projects AS pp ON p.project_parent_id = pp.project_id
SET p.project_date = pp.project_date
WHERE (p.project_date IS NULL OR p.project_date = '0000-00-00 00:00:00') AND p.project_visible = 1 AND p.project_deleted = 0;

-- track when tags are modified
ALTER TABLE `projects` ADD COLUMN `project_tags_modified` DATETIME  DEFAULT NULL COMMENT 'last tag modification time' AFTER `project_modified`,
 ADD INDEX `project_tags_modified`(`project_tags_modified`);

UPDATE projects SET project_tags_modified = project_modified;

