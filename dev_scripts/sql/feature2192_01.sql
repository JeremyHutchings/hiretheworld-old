DELETE FROM projects
WHERE project_type = 101;

INSERT INTO projects
  (project_visible, project_modified, project_type, project_job_id, project_date, project_entries)
SELECT
  '0' AS project_visible, a.start_date as project_modified, '101' AS project_type, a.id AS project_job_id, a.start_date AS project_date, 1 AS project_entries
FROM fr_assignments AS a;

