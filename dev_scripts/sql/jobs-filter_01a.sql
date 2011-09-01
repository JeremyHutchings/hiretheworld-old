-- need to regenerate projects table because there are duplicates

-- populate the projects table
-- source tables are:
-- - fr_jobs
-- - dt_projects
-- - vt_contests


-- create the projects table
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `project_id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'this will (eventually) be the universal id that all jobs are referenced by',
  `project_visible` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'visible flag (visibility is determined by each project type)',
  `project_deleted` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'deleted flag',
  `project_global_status` tinyint(4) NOT NULL DEFAULT '0' COMMENT 'global status (globally unified status definition)',
  `project_modified` datetime DEFAULT NULL COMMENT 'last modification time',
  `project_subcategory_id` INTEGER  NOT NULL DEFAULT 0 COMMENT 'project (sub)category id',
  `project_type` tinyint(4) NOT NULL COMMENT 'corresponds to config[sites]: 3:freelance job, 2:design or idea contest, or 5:video contest',
  `project_job_id` int(11) NOT NULL COMMENT 'the id of the target table',
  `project_status` tinyint(4) NOT NULL DEFAULT '0' COMMENT 'status of each job (interpretation depends on project_type)',
  `project_name` varchar(75) DEFAULT NULL COMMENT 'name or title',
  `project_date` datetime DEFAULT NULL COMMENT 'date to use for sorting (should be start date for active projects, and end date for completed projects); may be null if no date is available, but then the record should not be visible',
  `project_amount` decimal(9,2) NOT NULL DEFAULT '0.00' COMMENT 'price or maximum prize amount',
  `project_total` decimal(9,2) NOT NULL DEFAULT '0.00' COMMENT 'price or total prize amount',
  `project_entries` int(11) NOT NULL DEFAULT '0' COMMENT 'number of applications for a job, or number of entries in a contest',
  PRIMARY KEY (`project_id`),
  KEY `project_subcategory_id` (`project_subcategory_id`),
  KEY `project_job_id` (`project_job_id`),
  KEY `project_date` (`project_date`),
  KEY `project_amount` (`project_amount`),
  KEY `project_total` (`project_total`),
  KEY `project_entries` (`project_entries`),
  CONSTRAINT `unique_type_job_id` UNIQUE (`project_type`, `project_job_id`)
) ENGINE INNODB DEFAULT CHARSET=utf8 COMMENT='parent table of jobs and contests';
-- add category_id column


-- populate from freelance jobs
-- if close_date is available, the job is closed
-- else if publish_date is available, the job is started
-- else use estimated_start_date which is our best guess at what the start date should be
INSERT INTO `projects` (`project_type`, `project_job_id`, `project_status`, `project_name`, `project_date`, `project_amount`, `project_total`, `project_entries`)

SELECT 3, `id`, `status`, `title`, IFNULL(`close_date`, IFNULL(`publish_date`, `estimated_start_date`)), `budget`, `budget`, 0
FROM `fr_jobs`;

-- update the entries field
UPDATE
`projects` AS p
INNER JOIN
(SELECT `job_id` AS project_job_id, COUNT(`provider_id`) AS `project_entries` FROM `fr_candidates` WHERE status NOT IN (3, 4, 6, 9) GROUP BY `project_job_id`) AS t
ON p.`project_job_id` = t.`project_job_id`
SET p.`project_entries` = t.`project_entries`
WHERE p.`project_type` = 3;

-- update global status
UPDATE `projects` SET `project_global_status` = 0 WHERE `project_type` = 3;
UPDATE `projects` SET `project_global_status` = 3 WHERE `project_type` = 3 AND `project_status` = 1;
UPDATE `projects` SET `project_global_status` = 4 WHERE `project_type` = 3 AND `project_status` = 2;
UPDATE `projects` SET `project_global_status` = 1 WHERE `project_type` = 3 AND `project_status` = 3;
UPDATE `projects` SET `project_global_status` = 3 WHERE `project_type` = 3 AND `project_status` = 4;
UPDATE `projects` SET `project_global_status` = 1 WHERE `project_type` = 3 AND `project_status` = 5;
UPDATE `projects` SET `project_global_status` = 3 WHERE `project_type` = 3 AND `project_status` = 6;

UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` AS j
ON p.`project_job_id` = j.`id`
SET
p.`project_global_status` = 1
WHERE j.`approved` = 0 AND p.`project_type` = 3;


-- populate from design and idea contests
-- if the contest is open, use the start date, otherwise, calculate the end date
INSERT INTO `projects` (`project_type`, `project_job_id`, `project_status`, `project_name`, `project_date`, `project_amount`, `project_total`, `project_entries`)

SELECT 2, `id`, `status`, `name`, IF(`status` IN (1), `start_date`, DATE_ADD(`start_date`, INTERVAL `length` DAY)), 0, 0, 0
FROM `dt_projects`;

-- update amount fields
UPDATE
`projects` AS p
INNER JOIN
(SELECT `project_id` AS `project_job_id`, MAX(amount) AS `project_amount`, SUM(amount) AS `project_total` FROM dt_prizes GROUP BY `project_id`) AS t
ON p.`project_job_id` = t.`project_job_id`
SET p.`project_amount` = t.`project_amount`, p.`project_total` = t.`project_total`
WHERE p.`project_type` = 2;

-- update the entries field
UPDATE
`projects` AS p
INNER JOIN
(SELECT `project_id` AS `project_job_id`, COUNT(`designer_id`) AS `project_entries` FROM `dt_entries` GROUP BY `project_id`) AS t
ON p.`project_job_id` = t.`project_job_id`
SET p.`project_entries` = t.`project_entries`
WHERE p.`project_type` = 2;

-- update global status
UPDATE `projects` SET `project_global_status` = 0 WHERE `project_type` = 2;
UPDATE `projects` SET `project_global_status` = 1 WHERE `project_type` = 2 AND `project_status` = 1;
UPDATE `projects` SET `project_global_status` = 3 WHERE `project_type` = 2 AND `project_status` = 2;
UPDATE `projects` SET `project_global_status` = 4 WHERE `project_type` = 2 AND `project_status` = 3;
UPDATE `projects` SET `project_global_status` = 5 WHERE `project_type` = 2 AND `project_status` = 4;
UPDATE `projects` SET `project_global_status` = 0 WHERE `project_type` = 2 AND `project_status` = 5;


-- populate from video contests
-- INSERT INTO `projects` (`project_type`, `project_job_id`, `project_status`, `project_name`, `project_date`, `project_amount`, `project_total`, `project_entries`)

-- SELECT 5, `id`, 0, `name`, IF(`start_date` < `end_date`, `start_date`, `end_date`), 0, 0, 0
-- FROM `vt_contests`;

-- update amount fields
UPDATE
`projects` AS p
INNER JOIN
(SELECT `contest_id` AS `project_job_id`, MAX(amount) AS `project_amount`, SUM(amount) AS `project_total` FROM vt_prizes GROUP BY `contest_id`) AS t
ON p.`project_job_id` = t.`project_job_id`
SET p.`project_amount` = t.`project_amount`, p.`project_total` = t.`project_total`
WHERE p.`project_type` = 5;

-- update the entries field
UPDATE
`projects` AS p
INNER JOIN
(SELECT `contest_id` AS `project_job_id`, COUNT(`id`) AS `project_entries` FROM `vt_entries` GROUP BY `contest_id`) AS t
ON p.`project_job_id` = t.`project_job_id`
SET p.`project_entries` = t.`project_entries`
WHERE p.`project_type` = 5;

-- update global status
UPDATE `projects` SET `project_global_status` = 0 WHERE `project_type` = 5;
UPDATE `projects` SET `project_global_status` = 1 WHERE `project_type` = 5 AND `project_status` = 1;
UPDATE `projects` SET `project_global_status` = 2 WHERE `project_type` = 5 AND `project_status` = 2;
UPDATE `projects` SET `project_global_status` = 3 WHERE `project_type` = 5 AND `project_status` = 3;
UPDATE `projects` SET `project_global_status` = 5 WHERE `project_type` = 5 AND `project_status` = 4;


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
(SELECT d.id, t.category_id FROM `dt_project_types` AS t INNER JOIN `dt_projects` AS d ON t.id = d.project_type_id) AS j
ON p.`project_job_id` = j.`id`
SET
p.`project_subcategory_id` = j.category_id
WHERE p.`project_type` IN (2, 4);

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

