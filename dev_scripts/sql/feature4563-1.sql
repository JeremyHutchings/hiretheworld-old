-- patch database to create rows of type 102 for contest entries

DELETE FROM projects WHERE project_type = 102;

INSERT INTO projects (project_visible, project_deleted, project_modified, project_type, project_job_id, project_owner_id, project_name, project_date, project_entries)
SELECT
  0 AS project_visible,
  (e.deleted | e.withdrawn | e.old_withdrawn) AS project_deleted,
  e.date AS project_modified,
  102 AS project_type,
  e.id AS project_job_id,
  p.owner_id AS project_owner_id,
  e.number AS project_name,
  e.date AS project_date,
  1 AS project_entries

FROM dt_entries AS e
INNER JOIN dt_projects AS p ON e.project_id = p.id;

