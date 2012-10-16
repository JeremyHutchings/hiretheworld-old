UPDATE projects AS p
INNER JOIN dt_projects AS d ON p.project_job_id = d.id AND p.project_type = 2
SET p.project_visible = 0, p.project_global_status = 1, p.project_status = 1, d.status = 1, d.draft = 1
WHERE d.start_date IS NULL AND d.status IN (2,3,4);

ALTER TABLE `projects` ADD COLUMN `project_auth_required` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'if set, this project should only be visible to logged in users' AFTER `project_visible`;

UPDATE projects AS p
INNER JOIN projects_features AS f ON p.project_job_id = f.source_id AND p.project_type = 2 AND f.site = 2 AND f.feature_id IN (3,4,10,11,18)
SET p.project_auth_required = 1;

UPDATE projects AS p
INNER JOIN projects_features AS f ON p.project_job_id = f.source_id AND p.project_type = 3 AND f.site = 3 AND f.feature_id IN (3,4,10,11,18)
SET p.project_auth_required = 1;

