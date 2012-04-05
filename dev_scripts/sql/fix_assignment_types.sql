UPDATE `projects` AS p 
	SET p.project_subcategory_id = 
		(
			SELECT subcategory_id FROM `fr_assignments` a
			JOIN `fr_jobs` j ON a.job_id = j.id
			WHERE a.id = p.project_job_id
		)
	WHERE p.project_subcategory_id  = 0
	AND p.project_type = 101;