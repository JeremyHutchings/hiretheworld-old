ALTER TABLE mkt_metadata_niches ADD COLUMN niche_url VARCHAR(50);
ALTER TABLE mkt_metadata_niches ADD COLUMN category_id INT(11) NULL;
ALTER TABLE `mkt_metadata_niches` ADD UNIQUE INDEX (`niche_url`); 
INSERT INTO mkt_metadata_niches (niche_name, niche_type) 
VALUES  ('Blog Design', 1),
	('Business Website', 1),
	('Trip Planning', 1), 
	('Personal Tasks', 1), 
	('How It Works Video',1), 
	('Presentation', 1),
	('Classified Postings', 1),
	('Internet Marketing', 1),
	('Sales And Marketing', 1);
UPDATE mkt_metadata_niches SET niche_url = LOWER(REPLACE(TRIM(niche_name), ' ', '-'));
UPDATE mkt_metadata_niches SET niche_url = 'realtors-and-realty' WHERE niche_name = "Realtors &amp; Realty";
UPDATE mkt_metadata_niches SET niche_type = 1 WHERE niche_type IS NULL;

UPDATE mkt_metadata_niches SET category_id = 25 WHERE id IN (1, 3, 5, 8, 10, 11, 12, 13, 14, 18, 19, 20, 24);
UPDATE mkt_metadata_niches SET category_id = 5 WHERE id IN (2, 7, 9, 21, 21, 22, 25);
UPDATE mkt_metadata_niches SET category_id = 8 WHERE id IN (15, 16, 17, 26, 27);
UPDATE mkt_metadata_niches SET category_id = 6 WHERE id IN (23);

/* web development */
UPDATE skills_and_subcategories SET category_id = 1 WHERE id = 2487;

INSERT IGNORE INTO users_skills (user_id, skill_id, LEVEL, featured)
SELECT user_id, 2487, MAX(LEVEL), 0 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
WHERE NAME ="css" OR NAME = "html" OR NAME = "php" OR NAME = "javascript" OR NAME = "web programming"
GROUP BY user_id;

INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
SELECT job_id, 2487 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE NAME ="css" OR NAME = "html" OR NAME = "php" OR NAME = "javascript" OR NAME = "web programming";

/* adwords */
UPDATE skills_and_subcategories SET category_id = 8 WHERE id = 1706;

INSERT IGNORE INTO users_skills (user_id, skill_id, LEVEL, featured)
SELECT user_id, 1706, MAX(LEVEL), 0 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1964
GROUP BY user_id;



/* writing */
UPDATE skills_and_subcategories SET category_id = 4 WHERE id = 1325;

INSERT IGNORE INTO users_skills (user_id, skill_id, LEVEL, featured)
SELECT user_id, 1325, MAX(LEVEL), 0 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1964 OR id = 1927 OR id = 1912 OR id = 1071 OR id = 1911 OR id = 1915 OR id = 1819 OR id = 1927 OR id = 1918
GROUP BY user_id;

INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
SELECT job_id, 1325 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1964 OR id = 1927 OR id = 1912 OR id = 1071 OR id = 1911 OR id = 1915 OR id = 1819 OR id = 1927 OR id = 1918;

SET @blog_design = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'Blog Design');
SET @business_website = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'Business Website');
SET @trip_planning = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'Trip Planning');
SET @personal_tasks = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'Personal Tasks');
SET @how_it_works = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'How It Works Video');
SET @presentation = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'Presentation');
SET @classified_postings = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'Classified Postings');
SET @internet_marketing = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'Internet Marketing');
SET @sales_and_marketing = (SELECT id FROM mkt_metadata_niches WHERE niche_name = 'Sales And Marketing');

/* allow open jobs in niches */
ALTER TABLE `mkt_metadata_job` CHANGE `user_name` `user_name` VARCHAR(255) CHARSET utf8 COLLATE utf8_general_ci DEFAULT NULL NULL, CHANGE `total_earned` `total_earned` INT(11) DEFAULT NULL NULL;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT users_skills.user_id, @blog_design, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
JOIN contractors ON users_skills.user_id = contractors.user_id
JOIN users ON users_skills.user_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0 
WHERE skills_and_subcategories.id = 2487;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs_skills.job_id, @blog_design, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
JOIN fr_jobs ON fr_jobs.id = fr_jobs_skills.job_id AND deleted = 0 AND private = 0
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id 
WHERE skills_and_subcategories.id = 2487;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT users_skills.user_id, @business_website, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
JOIN contractors ON users_skills.user_id = contractors.user_id
JOIN users ON users_skills.user_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0
WHERE skills_and_subcategories.id = 2487;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs_skills.job_id, @business_website, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
JOIN fr_jobs ON fr_jobs.id = fr_jobs_skills.job_id AND deleted = 0 AND private = 0 
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
WHERE skills_and_subcategories.id = 2487;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT users_skills.user_id, @trip_planning, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
JOIN contractors ON users_skills.user_id = contractors.user_id
JOIN users ON users_skills.user_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0
WHERE skills_and_subcategories.id = 1935;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs_skills.job_id, @trip_planning, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
JOIN fr_jobs ON fr_jobs.id = fr_jobs_skills.job_id AND deleted = 0 AND private = 0 
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
WHERE skills_and_subcategories.id = 1935;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT users_skills.user_id, @personal_tasks, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
JOIN contractors ON users_skills.user_id = contractors.user_id
JOIN users ON users_skills.user_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0
WHERE skills_and_subcategories.id = 1935;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs_skills.job_id, @personal_tasks, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
JOIN fr_jobs ON fr_jobs.id = fr_jobs_skills.job_id AND deleted = 0 AND private = 0 
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
WHERE skills_and_subcategories.id = 1935;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT users_skills.user_id, @how_it_works, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
JOIN contractors ON users_skills.user_id = contractors.user_id
JOIN users ON users_skills.user_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0
WHERE skills_and_subcategories.id = 1950 OR skills_and_subcategories.id = 1414;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs_skills.job_id, @how_it_works, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
JOIN fr_jobs ON fr_jobs.id = fr_jobs_skills.job_id AND deleted = 0 AND private = 0 
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
WHERE skills_and_subcategories.id = 1950 OR skills_and_subcategories.id = 1414;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT users_skills.user_id, @presentation, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
JOIN contractors ON users_skills.user_id = contractors.user_id
JOIN users ON users_skills.user_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0
WHERE skills_and_subcategories.id = 1339 OR skills_and_subcategories.id = 1983;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs_skills.job_id, @presentation, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
JOIN fr_jobs ON fr_jobs.id = fr_jobs_skills.job_id AND deleted = 0 AND private = 0 
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
WHERE skills_and_subcategories.id = 1339 OR skills_and_subcategories.id = 1983;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs.id, @classified_postings, 2 FROM fr_jobs 
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
WHERE (STATUS = 2 OR STATUS = 4) AND deleted = 0 AND private = 0 AND (fr_jobs.title LIKE "%craigl%" OR description LIKE "%craigl%");

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT provider_id, @classified_postings, 3 FROM fr_jobs 
JOIN fr_candidates ON fr_jobs.id = fr_candidates.job_id
JOIN users ON fr_candidates.provider_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0
WHERE (fr_jobs.status = 2 OR fr_jobs.status = 4) AND fr_jobs.deleted = 0 AND fr_jobs.private = 0 AND (fr_jobs.title LIKE "%craigl%" OR fr_jobs.description LIKE "%craigl%");

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT users_skills.user_id, @internet_marketing, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
JOIN contractors ON users_skills.user_id = contractors.user_id
JOIN users ON users_skills.user_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0
WHERE skills_and_subcategories.id = 1967 OR skills_and_subcategories.id = 1961 OR skills_and_subcategories.id = 1963 OR skills_and_subcategories.id = 1959 OR skills_and_subcategories.id = 1964;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs_skills.job_id, @internet_marketing, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
JOIN fr_jobs ON fr_jobs.id = fr_jobs_skills.job_id AND deleted = 0 AND private = 0 
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
WHERE skills_and_subcategories.id = 1967 OR skills_and_subcategories.id = 1961 OR skills_and_subcategories.id = 1963 OR skills_and_subcategories.id = 1959 OR skills_and_subcategories.id = 1964;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT users_skills.user_id, @sales_and_marketing, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
JOIN contractors ON users_skills.user_id = contractors.user_id
JOIN users ON users_skills.user_id = users.id AND users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND users.avatar_type = 2 AND users.private = 0
WHERE skills_and_subcategories.id = 1967 OR skills_and_subcategories.id = 1961 OR skills_and_subcategories.id = 1963 OR skills_and_subcategories.id = 1959 OR skills_and_subcategories.id = 1964;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT fr_jobs_skills.job_id, @sales_and_marketing, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id
JOIN fr_jobs ON fr_jobs.id = fr_jobs_skills.job_id AND deleted = 0 AND private = 0 
JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
WHERE skills_and_subcategories.id = 1967 OR skills_and_subcategories.id = 1961 OR skills_and_subcategories.id = 1963 OR skills_and_subcategories.id = 1959 OR skills_and_subcategories.id = 1964;

ALTER TABLE `mkt_metadata_job` DROP INDEX `idx_jobs`, ADD UNIQUE INDEX `idx_jobs` (`job_id`);
ALTER TABLE `mkt_metadata_users` DROP INDEX `idx_users`, ADD UNIQUE INDEX `idx_users` (`user_id`);

INSERT IGNORE INTO mkt_metadata_job (job_id)
SELECT mkt_metadata_source_id FROM mkt_metadata_all_niches WHERE mkt_metadata_type_id = 2;

INSERT IGNORE INTO mkt_metadata_users (user_id, last_checked_date)
SELECT mkt_metadata_source_id, NOW() FROM mkt_metadata_all_niches WHERE mkt_metadata_type_id = 3;

UPDATE fr_jobs SET mkt_material_checked = 1 WHERE id IN (SELECT mkt_metadata_source_id FROM mkt_metadata_all_niches WHERE mkt_metadata_type_id = 2);
UPDATE users SET mkt_material_checked = 1 WHERE id IN (SELECT mkt_metadata_source_id FROM mkt_metadata_all_niches WHERE mkt_metadata_type_id = 3);


/* set candidates for new jobs in mkt_metadata_job */
UPDATE mkt_metadata_job AS t1, 
(
SELECT fr_jobs.id AS job_id,
users.user_name, 
MAX(IFNULL((SELECT SUM(amt_total) FROM invoices 
	JOIN projects ON invoices.project_id= projects.project_id 
	JOIN fr_assignments ON projects.project_job_id = fr_assignments.id 
	WHERE fr_assignments.job_id = fr_jobs.id AND (invoices.action & 0xFF000000) = 0x02000000 AND secondary_user_id IS NOT NULL), 0)) AS total_paid 
FROM (`fr_jobs`) 
JOIN `fr_candidates` ON `fr_candidates`.`job_id` = `fr_jobs`.`id` 
JOIN `users` ON `fr_candidates`.`provider_id` = `users`.`id` 
WHERE `fr_jobs`.`deleted` = 0 AND `fr_jobs`.`private` = 0 AND `fr_candidates`.`status` >= 9 
GROUP BY job_id
) AS t2
SET t1.user_name = t2.user_name, t1.total_earned = t2.total_paid
WHERE t1.job_id = t2.job_id;