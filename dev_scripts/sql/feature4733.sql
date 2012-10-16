UPDATE projects AS p
INNER JOIN dt_projects AS d ON p.project_job_id = d.id AND p.project_type = 2
SET p.project_visible = 0, p.project_global_status = 1, p.project_status = 1, d.status = 1, d.draft = 1
WHERE d.start_date IS NULL AND d.status IN (2,3,4);
