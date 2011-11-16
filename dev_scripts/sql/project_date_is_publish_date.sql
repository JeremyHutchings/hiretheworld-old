UPDATE projects 
JOIN fr_jobs 
ON project_job_id = fr_jobs.id 
SET project_date = fr_jobs.publish_date
WHERE project_type = 3 