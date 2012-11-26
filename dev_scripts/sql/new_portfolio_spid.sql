-- add a system project id field to all BaseProject derrived classes

ALTER TABLE `dt_projects`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `dt_entries`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `fr_jobs`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `fr_assignments`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `vt_contests`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `portfolio_sets`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `portfolio_items`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `users`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

-- modify fields

ALTER TABLE `portfolio_sets` MODIFY COLUMN `last_modified` DATETIME DEFAULT NULL;
ALTER TABLE `portfolio_items` MODIFY COLUMN `ddate` DATETIME DEFAULT NULL;

-- clear project rows
DELETE FROM projects WHERE project_type IN (81, 82, 99);

-- create new system project rows for new types

INSERT INTO projects
(
  project_visible,
  project_featured,
  project_modified,
  project_type,
  project_job_id,
  project_name,
  project_date
)
SELECT
  IF(visible > 0, 1, 0) AS project_visible,
  featured AS project_featured,
  last_modified AS project_modified,
  81 AS project_type,
  id AS project_job_id,
  title AS project_name,
  last_modified AS project_date
FROM portfolio_sets;

INSERT INTO projects
(
  project_visible,
  project_deleted,
  project_featured,
  project_modified,
  project_type,
  project_job_id,
  project_name,
  project_date
)
SELECT
  IF(visible > 0 AND deleted = 0, 1, 0) AS project_visible,
  deleted AS project_deleted,
  featured AS project_featured,
  ddate AS project_modified,
  82 AS project_type,
  id AS project_job_id,
  title AS project_name,
  ddate AS project_date
FROM portfolio_items;

INSERT INTO projects
(
  project_visible,
  project_modified,
  project_type,
  project_job_id,
  project_name,
  project_date
)
SELECT
  IF(private = 0 && banned = 0, 1, 0) AS project_visible,
  registration_date AS project_modified,
  99 AS project_type,
  id AS project_job_id,
  user_name AS project_name,
  registration_date AS project_date
FROM users;

-- patch all existing projects

UPDATE dt_projects AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 2
SET t.spid = p.project_id;

UPDATE dt_entries AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 102
SET t.spid = p.project_id;

UPDATE fr_jobs AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 3
SET t.spid = p.project_id;

UPDATE fr_assignments AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 101
SET t.spid = p.project_id;

UPDATE vt_contests AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 5
SET t.spid = p.project_id;

UPDATE portfolio_sets AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 81
SET t.spid = p.project_id;

UPDATE portfolio_items AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 82
SET t.spid = p.project_id;

UPDATE users AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 99
SET t.spid = p.project_id;

-- visibility updates

UPDATE projects AS p
INNER JOIN dt_entries AS e ON p.project_id = e.spid
SET p.project_visible = IF(e.deleted > 0 OR e.withdrawn > 0 OR e.old_withdrawn > 0, 0, 1);

-- mark not-interested entries as not visible

UPDATE projects AS p
INNER JOIN dt_entries AS e ON p.project_id = e.spid AND e.id <= 1344 AND e.rating = -1 AND e.withdrawn = 0
SET p.project_visible = 0;

