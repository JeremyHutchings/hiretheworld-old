-- add a system project id field to all BaseProject derrived classes

ALTER TABLE `dt_projects`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD INDEX `spid`(`spid`);

ALTER TABLE `dt_entries`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD INDEX `spid`(`spid`);

ALTER TABLE `fr_jobs`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD INDEX `spid`(`spid`);

ALTER TABLE `fr_assignments`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD INDEX `spid`(`spid`);

ALTER TABLE `vt_contests`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD INDEX `spid`(`spid`);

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

