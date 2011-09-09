-- populate category id from design and idea contests
UPDATE
`projects` AS p
INNER JOIN
`dt_projects` AS j
ON p.`project_job_id` = j.`id`
SET
p.`project_subcategory_id` = j.project_type_id
WHERE p.`project_type` IN (2, 4);
