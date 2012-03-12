ALTER TABLE invoices ADD COLUMN origin_user_id INT(11) AFTER user_id;

UPDATE invoices AS i
JOIN projects AS p ON i.project_id = p.project_id
JOIN dt_projects AS d ON p.project_job_id= d.id AND p.project_type=2
SET i.origin_user_id = d.owner_id;

UPDATE invoices AS i
JOIN projects AS p ON i.project_id = p.project_id 
JOIN fr_assignments AS a ON p.project_job_id = a.id AND p.project_type=101
JOIN fr_jobs AS f ON a.job_id = f.id
SET i.origin_user_id = f.owner_id;
