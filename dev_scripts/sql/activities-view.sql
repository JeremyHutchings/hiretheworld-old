/* Anthony, 11/24 */
RENAME TABLE user_activity TO user_activity_summary;

CREATE OR REPLACE VIEW user_activity AS 
SELECT d.owner_id AS user_id, start_date AS DATE, 'cl' AS user_type, d.id AS project_id, d.id AS object_id, 2 AS project_type, d.status AS STATUS, d.deleted AS deleted
  FROM dt_projects d, dt_prizes p
 WHERE d.id = p.project_id
 GROUP BY d.owner_id, d.id
 
UNION 
SELECT j.owner_id AS user_id, publish_date AS DATE, 'cl' AS user_type, IF(a.id IS NULL, j.id, a.id) AS project_id, j.id AS object_id, IF(a.id IS NULL, 3, 101) AS project_type, j.status AS STATUS, j.deleted AS deleted
  FROM fr_jobs j LEFT JOIN fr_assignments a ON j.id = a.job_id
  
UNION 
SELECT t.designer_id AS user_id, w.confirmed as DATE, 'pr' AS user_type, t.project_id AS project_id, t.id AS object_id, 2 AS project_type, 0 AS STATUS, t.deleted AS deleted
  FROM dt_entries t
  INNER JOIN dt_projects_winners w ON w.entry_id = t.id

UNION 
SELECT a.provider_id AS user_id, IF(end_date IS NULL, start_date, end_date) AS DATE, 'pr' AS user_type, a.id AS project_id, a.id AS object_id, 101 AS project_type, IF(end_date IS NULL, 0, a.reason_id) AS STATUS, 0 AS deleted
  FROM fr_assignments a;