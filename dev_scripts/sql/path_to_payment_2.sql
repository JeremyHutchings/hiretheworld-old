DELETE FROM contest_answers WHERE answer = '' OR answer IS NULL ;
DELETE FROM dt_projects WHERE NAME LIKE '%project_type_name%';
DELETE FROM dt_prizes WHERE project_id NOT IN ( SELECT id FROM dt_projects  );
DELETE FROM dt_projects_styles WHERE project_id NOT IN ( SELECT id FROM dt_projects  );
DELETE FROM contest_answers WHERE project_id NOT IN ( SELECT id FROM dt_projects  );
DELETE FROM dt_projects_features WHERE project_id NOT IN ( SELECT id FROM dt_projects  );
DELETE FROM contest_answers WHERE answer = '' OR answer IS NULL;
DELETE FROM projects WHERE project_type = 2 AND project_job_id NOT IN ( SELECT id FROM dt_projects);
