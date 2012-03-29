/* including origin_user_id.sql */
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

/* original my_freelancers.sql */ 
DROP TABLE IF EXISTS users_my_freelancers;
CREATE TABLE `users_my_freelancers` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `employer_id` INT(11) DEFAULT NULL,
  `freelancer_id` INT(11) DEFAULT NULL,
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