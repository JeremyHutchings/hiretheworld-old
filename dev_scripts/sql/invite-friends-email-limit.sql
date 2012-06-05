ALTER TABLE users ADD referral_limit SMALLINT(4) DEFAULT 10;

/* up people who are hired or won a contest or hired someone or posted a contest with that had a winner to max limit */
UPDATE users 
JOIN fr_candidates ON users.id = fr_candidates.provider_id AND fr_candidates.status >= 9
SET referral_limit = 200
WHERE referral_limit < 200;

UPDATE users 
JOIN fr_jobs ON users.id = fr_jobs.owner_id
JOIN fr_candidates ON fr_jobs.id = fr_candidates.job_id AND fr_candidates.status >= 9
SET referral_limit = 200
WHERE referral_limit < 200;

UPDATE users 
JOIN dt_entries ON users.id = dt_entries.designer_id
JOIN dt_projects_winners ON dt_projects_winners.entry_id = dt_entries.id
SET referral_limit = 200
WHERE referral_limit < 200;

UPDATE users 
JOIN dt_projects ON users.id = dt_projects.owner_id
JOIN dt_projects_winners ON dt_projects_winners.project_id = dt_projects.id
SET referral_limit = 200
WHERE referral_limit < 200;

/* up people who have applied to a job or contest or posted a job to tier 2 */
UPDATE users
JOIN fr_candidates ON users.id = fr_candidates.provider_id AND fr_candidates.status < 9
JOIN fr_jobs ON fr_candidates.job_id = fr_jobs.id AND fr_jobs.deleted = 0 AND (fr_jobs.status = 4 OR fr_jobs.status = 2)
SET referral_limit = 50
WHERE referral_limit = 10;

UPDATE users
JOIN dt_entries ON users.id = dt_entries.designer_id
SET referral_limit = 50
WHERE referral_limit = 10;

UPDATE users 
JOIN fr_jobs ON users.id = fr_jobs.owner_id AND deleted = 0 AND (fr_jobs.status = 4 OR fr_jobs.status = 2)
SET referral_limit = 50
WHERE referral_limit = 10;