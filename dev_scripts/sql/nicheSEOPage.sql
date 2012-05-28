ALTER TABLE mkt_metadata_niches ADD COLUMN niche_url VARCHAR(50);
ALTER TABLE `htw`.`mkt_metadata_niches` ADD UNIQUE INDEX (`niche_url`); 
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
ALTER TABLE `htw`.`mkt_metadata_job` CHANGE `user_name` `user_name` VARCHAR(255) CHARSET utf8 COLLATE utf8_general_ci DEFAULT NULL NULL, CHANGE `total_earned` `total_earned` INT(11) DEFAULT NULL NULL;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT user_id, @blog_design, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 2487;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT job_id, @blog_design, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 2487;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT user_id, @business_website, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 2487;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT job_id, @business_website, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 2487;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT user_id, @trip_planning, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1935;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT job_id, @trip_planning, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1935;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT user_id, @personal_tasks, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1935;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT job_id, @personal_tasks, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1935;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT user_id, @how_it_works, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1950 OR id = 1414;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT job_id, @how_it_works, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1950 OR id = 1414;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT user_id, @presentation, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1339 OR id = 1983;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT job_id, @presentation, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1339 OR id = 1983;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT id, @classified_postings, 2 FROM fr_jobs 
WHERE (STATUS = 2 OR STATUS = 4) AND (title LIKE "%craigl%" OR description LIKE "%craigl%");

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT provider_id, @classified_postings, 3 FROM fr_jobs 
JOIN fr_candidates ON fr_jobs.id = fr_candidates.job_id
WHERE (fr_jobs.status = 2 OR fr_jobs.status = 4) AND (title LIKE "%craigl%" OR description LIKE "%craigl%");

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT user_id, @internet_marketing, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1967 OR id = 1961 OR id = 1963 OR id = 1959 OR id = 1964;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT job_id, @internet_marketing, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1967 OR id = 1961 OR id = 1963 OR id = 1959 OR id = 1964;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT user_id, @sales_and_marketing, 3 FROM users_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1967 OR id = 1961 OR id = 1963 OR id = 1959 OR id = 1964;

INSERT IGNORE INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
SELECT job_id, @sales_and_marketing, 2 FROM fr_jobs_skills
JOIN skills_and_subcategories ON skill_id = skills_and_subcategories.id 
WHERE id = 1967 OR id = 1961 OR id = 1963 OR id = 1959 OR id = 1964;

ALTER TABLE `htw`.`mkt_metadata_job` DROP INDEX `idx_jobs`, ADD UNIQUE INDEX `idx_jobs` (`job_id`);
ALTER TABLE `htw`.`mkt_metadata_users` DROP INDEX `idx_users`, ADD UNIQUE INDEX `idx_users` (`user_id`);

INSERT IGNORE INTO mkt_metadata_job (job_id)
SELECT mkt_metadata_source_id FROM mkt_metadata_all_niches WHERE mkt_metadata_type_id = 2;

INSERT IGNORE INTO mkt_metadata_users (user_id, last_checked_date)
SELECT mkt_metadata_source_id, NOW() FROM mkt_metadata_all_niches WHERE mkt_metadata_type_id = 3;

UPDATE fr_jobs SET mkt_material_checked = 1 WHERE id IN (SELECT mkt_metadata_source_id FROM mkt_metadata_all_niches WHERE mkt_metadata_type_id = 2);
UPDATE users SET mkt_material_checked = 1 WHERE id IN (SELECT mkt_metadata_source_id FROM mkt_metadata_all_niches WHERE mkt_metadata_type_id = 3);