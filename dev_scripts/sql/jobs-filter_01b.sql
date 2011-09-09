-- populate category id from design and idea contests
UPDATE
`projects` AS p
INNER JOIN
`dt_projects` AS j
ON p.`project_job_id` = j.`id`
SET
p.`project_subcategory_id` = j.project_type_id
WHERE p.`project_type` IN (2, 4);


-- patch visibility flag for jobs

-- update deleted flag
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` as j
ON p.`project_job_id` = j.`id`
SET
p.`project_deleted` = 1
WHERE p.`project_type` = 3 AND j.deleted = 1;

-- update visibility based on global status
UPDATE `projects` SET `project_visible` = 1;
UPDATE `projects` SET `project_visible` = 0 WHERE `project_global_status` IN (0, 1);
UPDATE `projects` SET `project_visible` = 0 WHERE `project_deleted` = 1;

-- private jobs are not visible
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` as j
ON p.`project_job_id` = j.`id`
SET
p.`project_visible` = 0
WHERE p.`project_type` = 3 AND j.private = 1;


-- private contests ARE visible; do NOT unset visibility
