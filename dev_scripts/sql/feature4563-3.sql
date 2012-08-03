-- change field definition to allow null; default null
ALTER TABLE `projects` MODIFY COLUMN `project_owner_id` INTEGER  DEFAULT NULL COMMENT 'owner of a contest or job; owner of the contest or job a design entry or freelance assignment is attached to';
UPDATE `projects` SET `project_owner_id` = NULL WHERE `project_owner_id` = 0;

-- add new fields: project_freelancer_id and project_parent_id (only applies to assignments and design entries (type 101 and 102))
ALTER TABLE `projects`
ADD COLUMN `project_freelancer_id` INTEGER  DEFAULT NULL COMMENT 'freelancer attached to a design entry or freelance assignment; null for contest or job types' AFTER `project_owner_id`,
ADD COLUMN `project_parent_id` BIGINT(20)  DEFAULT NULL COMMENT 'parent system project id a design entry or freelance assignment is attached to; null for contest or job types' AFTER `project_freelancer_id`;

-- add new indices
ALTER TABLE `projects`
ADD INDEX `project_owner_id`(`project_owner_id`),
ADD INDEX `project_freelancer_id`(`project_freelancer_id`),
ADD INDEX `project_parent_id`(`project_parent_id`);

-- patch freelancer_id and parent_id fields for contest entries
UPDATE projects AS p1
INNER JOIN dt_entries AS e ON p1.project_job_id = e.id AND p1.project_type = 102
INNER JOIN projects AS p2 ON e.project_id = p2.project_job_id AND p2.project_type = 2

SET p1.project_freelancer_id = e.designer_id, p1.project_parent_id = p2.project_id;

-- patch freelancer_id and parent_id fields for freelance assignments
UPDATE projects AS p1
INNER JOIN fr_assignments AS e ON p1.project_job_id = e.id AND p1.project_type = 101
INNER JOIN projects AS p2 ON e.job_id = p2.project_job_id AND p2.project_type = 3

SET p1.project_freelancer_id = e.provider_id, p1.project_parent_id = p2.project_id;

