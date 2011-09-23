INSERT INTO files (project_id, name, hashed_name, `type`, `date`, `deleted`)
SELECT id AS project_id, `file` AS name, `file` AS hashed_name, 5 AS `type` , IF(publish_date IS NULL, estimated_start_date, publish_date ) AS `date` , 0 AS `deleted` 
FROM fr_jobs
WHERE `file` IS NOT NULL 
