ALTER TABLE `projects`
 ADD COLUMN `project_subtype` TINYINT(1) DEFAULT NULL COMMENT 'job-specific project subtype' AFTER `project_type`,
 ADD COLUMN `project_duration` INTEGER DEFAULT 0 COMMENT 'duration of job or contest (in seconds)' AFTER `project_date`,
 ADD COLUMN `project_fr_workload` TINYINT(1) DEFAULT NULL COMMENT '(freelance) estimated workload (this is an enumeration)';

-- set job subtype for contests
UPDATE
`projects` AS p
INNER JOIN
`dt_projects` AS j
ON p.project_id = j.id
SET p.project_subtype = j.budget_type_id
WHERE p.project_type = 2;

-- set job type for freelance only
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.project_id = j.id
SET p.project_subtype = 0
WHERE p.project_type = 3 AND j.type = 'f';

UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.project_id = j.id
SET p.project_subtype = 1
WHERE p.project_type = 3 AND j.type = 'h';

-- set duration for contests
UPDATE
`projects` AS p
INNER JOIN
`dt_projects` AS j
ON p.project_id = j.id
SET p.project_duration = j.length * 24 * 60 * 60
WHERE p.project_type = 2;

-- set duration for jobs

-- less than a week
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.project_id = j.id
SET p.project_duration = (7 * 24 * 60 * 60) - 1
WHERE p.project_type = 3 AND j.type = 'h' AND j.duration = 1;

-- less than a month
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.project_id = j.id
SET p.project_duration = (30 * 24 * 60 * 60) - 1
WHERE p.project_type = 3 AND j.type = 'h' AND j.duration = 2;

-- up to 3 months
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.project_id = j.id
SET p.project_duration = (3 * 30 * 24 * 60 * 60)
WHERE p.project_type = 3 AND j.type = 'h' AND j.duration = 3;

-- up to 6 months
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.project_id = j.id
SET p.project_duration = (6 * 30 * 24 * 60 * 60)
WHERE p.project_type = 3 AND j.type = 'h' AND j.duration = 4;

-- more than 6 months, use 0 for infinite duration

-- set workload for fixed length jobs
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.project_id = j.id
SET p.project_duration = DATEDIFF(j.estimated_end_date, j.estimated_start_date) * (24 * 60 * 60)
WHERE p.project_type = 3 AND j.type = 'f';

-- set workload for jobs
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.project_id = j.id
SET p.project_fr_workload = j.workload
WHERE p.project_type = 3;
