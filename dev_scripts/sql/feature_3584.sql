alter table `projects` add column `project_owner_id` int not null default '0' AFTER `project_job_id`;


UPDATE `projects` p set `project_owner_id` = 
	( SELECT `owner_id` FROM `dt_projects` dt WHERE p.project_job_id = dt.id)
	WHERE `project_type` = 2;

UPDATE `projects` p set `project_owner_id` = 
	( SELECT `owner_id` FROM `fr_jobs` fr WHERE p.project_job_id = fr.id)
	WHERE `project_type` = 3;

UPDATE `projects` p set `project_owner_id` = 
	( 
		SELECT owner_id FROM `fr_assignments` a 
		JOIN fr_jobs j ON j.id = a.job_id
		WHERE a.id = p.project_job_id
	)
	WHERE `project_type` = 101;