-- patch database to create new field for comments table and populate with appropriate system project id

-- allow new columns project_id to be null
ALTER TABLE `comments`
  ADD COLUMN `project_id` BIGINT  DEFAULT NULL COMMENT 'provides context for comment thread' AFTER `parent_id`,
  ADD COLUMN `freelancer_id` INTEGER  DEFAULT NULL COMMENT 'if null, the comment thread is public, otherwise, the thread is between the owner_id of project_id and freelancer_id' AFTER `project_id`,
  ADD COLUMN `feedback` TINYINT(1)  DEFAULT 0 COMMENT '0: not feedback; 2: employer to site; 3: employer to freelancer; 4: freelancer to site; 5: freelancer to employer' AFTER `date`;

ALTER TABLE `comments`
 ADD INDEX `project_id`(`project_id`),
 ADD INDEX `freelancer_id`(`freelancer_id`),
 ADD INDEX `user_id`(`user_id`);

-- public contest comments (leave freelancer_id null)
UPDATE dt_projects_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN projects AS p ON t.project_id = p.project_job_id AND p.project_type = 2

SET c.project_id = p.project_id, c.date = c.date;

-- private contest comments (set freelancer_id to designer id)
UPDATE dt_designs_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN projects AS p ON t.project_id = p.project_job_id AND p.project_type = 2

SET c.project_id = p.project_id, c.freelancer_id = t.designer_id, c.date = c.date;

-- public job comments (leave freelancer_id null)
UPDATE fr_job_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN projects AS p on t.job_id = p.project_job_id AND p.project_type = 3

SET c.project_id = p.project_id, c.date = c.date;

-- freelance application / assignment comments (set freelancer_id to provider id)
UPDATE fr_candidates_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN projects AS p ON t.job_id = p.project_job_id AND p.project_type = 3

SET c.project_id = p.project_id, c.freelancer_id = t.provider_id, c.date = c.date;

-- handle dt_winners_comments (private discussion on entry id)
UPDATE dt_winners_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN projects AS p ON t.entry_id = p.project_job_id AND p.project_type = 102
INNER JOIN dt_entries AS e ON t.entry_id = e.id

SET c.project_id = p.project_id, c.freelancer_id = e.designer_id, c.date = c.date;

-- handle client_comments (feedback to employers) - contests
UPDATE client_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN dt_projects_winners AS w ON t.source_id = w.id AND t.site = 2
INNER JOIN dt_entries AS e ON w.entry_id = e.id
INNER JOIN projects AS p ON w.entry_id = p.project_job_id AND p.project_type = 102

SET c.project_id = p.project_id, c.freelancer_id = e.designer_id, c.date = c.date, c.feedback = 5;

-- handle client_comments (feedback to employers) - freelance
UPDATE client_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN fr_assignments AS a ON t.source_id = a.id AND t.site = 3
INNER JOIN projects AS p ON a.id = p.project_job_id AND p.project_type = 101

SET c.project_id = p.project_id, c.freelancer_id = a.provider_id, c.date = c.date, c.feedback = 5;

-- handle provider_comments (feedback to freelancers) - contests
UPDATE provider_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN dt_projects_winners AS w ON t.source_id = w.id AND t.site = 2
INNER JOIN dt_entries AS e ON w.entry_id = e.id
INNER JOIN projects AS p ON w.entry_id = p.project_job_id AND p.project_type = 102

SET c.project_id = p.project_id, c.freelancer_id = e.designer_id, c.date = c.date, c.feedback = 3;

-- handle provider_comments (feedback to freelancers) - freelance
UPDATE provider_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN fr_assignments AS a ON t.source_id = a.id AND t.site = 3
INNER JOIN projects AS p ON a.id = p.project_job_id AND p.project_type = 101

SET c.project_id = p.project_id, c.freelancer_id = a.provider_id, c.date = c.date, c.feedback = 3;

-- handle site_comments (feedback to site) - contests
UPDATE site_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN dt_projects_winners AS w ON t.source_id = w.id AND t.site = 2
INNER JOIN dt_entries AS e ON w.entry_id = e.id
INNER JOIN projects AS p ON w.entry_id = p.project_job_id AND p.project_type = 102

SET c.project_id = p.project_id, c.freelancer_id = e.designer_id, c.date = c.date, c.feedback = IF(c.user_id = p.project_owner_id, 2, 4);

-- handle site_comments (feedback to site) - freelance
UPDATE site_comments AS t
INNER JOIN comments AS c ON t.comment_id = c.id
INNER JOIN fr_assignments AS a ON t.source_id = a.id AND t.site = 3
INNER JOIN projects AS p ON a.id = p.project_job_id AND p.project_type = 101

SET c.project_id = p.project_id, c.freelancer_id = a.provider_id, c.date = c.date, c.feedback = IF(c.user_id = p.project_owner_id, 2, 4);

