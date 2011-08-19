-- add category_id column
ALTER TABLE `projects` ADD COLUMN `project_subcategory_id` INTEGER  NOT NULL DEFAULT 0 COMMENT 'project (sub)category id' AFTER `project_modified`;

-- populate category id from freelance jobs
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.`project_job_id` = j.`id`
SET
p.`project_subcategory_id` = j.subcategory_id
WHERE p.`project_type` = 3;

-- populate category id from design and idea contests
UPDATE
`projects` AS p
INNER JOIN
`dt_projects` AS j
ON p.`project_job_id` = j.`id`
SET
p.`project_subcategory_id` = j.project_type_id
WHERE p.`project_type` IN (2, 4);
