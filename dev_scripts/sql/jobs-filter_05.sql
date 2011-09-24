UPDATE
projects
JOIN
fr_jobs
ON
projects.project_job_id=fr_jobs.id AND projects.project_type=3
SET
projects.project_date=fr_jobs.publish_date
WHERE
projects.project_id >= 1000 AND fr_jobs.publish_date IS NOT NULL AND fr_jobs.close_date IS NOT NULL;
