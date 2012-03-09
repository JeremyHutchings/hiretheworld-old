DROP TABLE IF EXISTS users_my_freelancers;
CREATE TABLE `users_my_freelancers` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `employer_id` INT(11) DEFAULT NULL,
  `freelancer_id` INT(11) DEFAULT NULL,
  `projects_completed` INT(11) NOT NULL DEFAULT 0,
  `last_worked` DATETIME DEFAULT NULL,
  `deleted` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`));
  
INSERT INTO users_my_freelancers (employer_id,freelancer_id)
SELECT employer_id, freelancer_id FROM
(SELECT fr_jobs.owner_id AS employer_id, users.id AS freelancer_id FROM users
JOIN fr_candidates ON fr_candidates.provider_id = users.id
JOIN fr_jobs ON fr_candidates.job_id = fr_jobs.id
WHERE fr_candidates.status >= 9

UNION

SELECT dt_projects.owner_id AS employer_id, users.id AS freelancer_id FROM users
JOIN dt_entries ON dt_entries.designer_id = users.id
JOIN dt_projects_winners ON dt_entries.id = dt_projects_winners.entry_id
JOIN dt_projects ON dt_projects_winners.project_id = dt_projects.id) AS projects;

UPDATE users_my_freelancers

SET projects_completed =

(SELECT COUNT(*) FROM fr_assignments
JOIN fr_jobs ON fr_assignments.job_id = fr_jobs.id
WHERE fr_assignments.provider_id = users_my_freelancers.freelancer_id AND fr_jobs.owner_id = users_my_freelancers.employer_id AND fr_assignments.end_date IS NOT NULL AND fr_assignments.reason_id = 1),

last_worked =

(SELECT MAX(last_worked) FROM 
	(SELECT MAX(fr_candidates.activity_date) AS last_worked FROM fr_candidates
	JOIN fr_jobs ON fr_candidates.job_id = fr_jobs.id
	WHERE fr_candidates.provider_id = users_my_freelancers.freelancer_id AND fr_jobs.owner_id = users_my_freelancers.employer_id

	UNION

	SELECT MAX(confirmed) AS last_worked FROM dt_projects_winners
	JOIN dt_projects ON dt_projects_winners.project_id = dt_projects.id
	JOIN dt_entries ON dt_projects_winners.entry_id = dt_entries.id
	WHERE dt_projects.owner_id = users_my_freelancers.employer_id AND dt_entries.designer_id = users_my_freelancers.freelancer_id ) worked_dates);