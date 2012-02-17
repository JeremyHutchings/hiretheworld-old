/*
  Create the tables for the mkt metadata system
*/
DROP TABLE IF EXISTS `mkt_metadata_contest`;
CREATE  TABLE `mkt_metadata_contest` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `contest_id` INT NOT NULL ,
  PRIMARY KEY (`id`) ,
  INDEX `idx_contests_entries` (`contest_id` ASC) )
COMMENT = 'Marketing metadata for contest entries.' ;

DROP TABLE IF EXISTS `mkt_metadata_job`;
CREATE TABLE `mkt_metadata_job` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `job_id` INT NOT NULL,
  `user_name` VARCHAR(255) NOT NULL ,
  `total_earned` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_jobs` (`job_id` ASC) )
COMMENT = 'Marketing metadata for jobs.';

DROP TABLE IF EXISTS `mkt_metadata_users`;
CREATE TABLE  `mkt_metadata_users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `last_checked_date` DATE NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_users` (`user_id` ASC) )
COMMENT = 'Marketing metadata for users';



DROP TABLE IF EXISTS `mkt_metadata_niches`;
CREATE  TABLE `mkt_metadata_niches` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `niche_name` VARCHAR(255) NOT NULL ,
  `targeted_keywords` TEXT NULL COMMENT 'one keyword phrase per line' ,
  `niche_type` INT NULL,
  PRIMARY KEY (`id`) )
COMMENT = 'List of marketing niches' ;

DROP TABLE IF EXISTS `mkt_metadata_all_niches`;
CREATE  TABLE `mkt_metadata_all_niches` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `mkt_metadata_source_id` INT NOT NULL ,
  `mkt_metadata_niche_id` INT NOT NULL ,
  `mkt_metadata_type_id` INT NOT NULL,
  PRIMARY KEY (`id`) ,
  INDEX `mkt_metadata_niches_1` (`mkt_metadata_source_id` ASC) ,
  INDEX `mkt_metadata_niches_2` (`mkt_metadata_niche_id` ASC) )
COMMENT = 'Join table linking mkt_metadata_contest to niches' ;

DROP TABLE IF EXISTS `mkt_metadata_types`;
CREATE TABLE `mkt_metadata_types` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `type` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`) )
COMMENT = 'List of marketing types';

DROP TABLE IF EXISTS `mkt_metadata_niches_types`;
CREATE TABLE `mkt_metadata_niches_types` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `mkt_metadata_niche_type` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`) )
COMMENT = 'List of marketing niche types';


/*
CREATE OR REPLACE VIEW `mkt_metadata_contest_summary` AS
  SELECT
  mkt_metadata_contest.id,
  mkt_metadata_contest.contest_id,
  dt_projects.name,
  users.user_name,
  dt_projects.owner_id,
  dt_projects.start_date,
  mkt_metadata_niches.niche_name,
  dt_entries.rating,
  SUM(dt_prizes.amount) AS prize_amount,
  dt_projects.project_type_id,
  dt_projects.deleted
  FROM mkt_metadata_contest
  INNER JOIN dt_entries ON dt_entries.project_id = mkt_metadata_contest.contest_id
  INNER JOIN dt_prizes ON mkt_metadata_contest.contest_id = dt_prizes.project_id
  INNER JOIN users ON dt_entries.designer_id = users.id
  LEFT OUTER JOIN dt_projects ON mkt_metadata_contest.contest_id = dt_projects.id
  LEFT OUTER JOIN mkt_metadata_all_niches ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
  LEFT OUTER JOIN mkt_metadata_niches ON mkt_metadata_all_niches.mkt_metadata_niche_id = mkt_metadata_niches.id
  WHERE dt_prizes.prize_rank = 1
  GROUP BY dt_prizes.project_id
;

CREATE OR REPLACE VIEW `mkt_metadata_job_summary` AS
  SELECT
  mkt_metadata_job.id,
  mkt_metadata_job.job_id,
  fr_jobs.title,
  fr_jobs.publish_date,
  mkt_metadata_niches.niche_name,
  COUNT(fr_candidates.job_id) AS num_applicants,
  fr_jobs.budget,
  fr_jobs.type
  FROM mkt_metadata_job
  INNER JOIN fr_jobs ON fr_jobs.id = mkt_metadata_job.job_id
  INNER JOIN fr_candidates ON fr_candidates.job_id = fr_jobs.id
  LEFT OUTER JOIN mkt_metadata_all_niches ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_job.job_id
  LEFT OUTER JOIN mkt_metadata_niches ON mkt_metadata_all_niches.mkt_metadata_niche_id = mkt_metadata_niches.id
  WHERE fr_candidates.status >= 6
  GROUP BY fr_candidates.job_id
;
*/
/*
create or replace view `mkt_metadata_freelancer_summary` as
  select
  mkt_metadata_freelancer.id,
  mkt_metadata_freelancer.freelancer_id,
*/

/*
  Insert data for mkt types table
*/
INSERT INTO `mkt_metadata_types` (`id`, `type`) VALUES
(1, 'Design Contest'),
(2, 'Freelance Job'),
(3, 'User')
;

/*
  Copy over all the existing mkt metadata from the dt_projects table
*/
INSERT INTO `mkt_metadata_contest`
(contest_id)
  SELECT
  id AS contest_id
FROM dt_projects
WHERE mkt_material = 1;

/*
  Change the old mkt_material flag in dt_projects from a flag to say
  if the contest was good mkt material, to be a flag that just says if we've looked
  at it and decided if it's good mkt material or not.
  Remove old featured flag.
*/
UPDATE `dt_projects` SET `mkt_material` = 1 WHERE `mkt_material` IS NOT NULL;
UPDATE `dt_projects` SET `mkt_material` = 0 WHERE `mkt_material` IS NULL;
ALTER TABLE `dt_projects` CHANGE COLUMN `mkt_material` `mkt_material_checked` TINYINT(1) NOT NULL DEFAULT 0;
ALTER TABLE `dt_projects` DROP COLUMN `featured`;

/*
  Create a mkt material flag in fr_jobs table to say if we've looked at the job
  and decided if it is good mkt material.
*/
ALTER TABLE `fr_jobs` ADD `mkt_material_checked` TINYINT(1) NOT NULL DEFAULT 0;

/*
  Create a mkt material flag in users table to say if we've looked at the user
  and decided if they are good mkt material.
*/
ALTER TABLE `users` ADD `mkt_material_checked` TINYINT(1) NOT NULL DEFAULT 0;

/*
  Create the list of niches for which we currently have examples
*/
INSERT INTO `mkt_metadata_niches` (id, niche_name) VALUES
  (1, 'Retail'),
  (2, 'Health'),
  (3, 'Sports'),
  (4, 'Business'),
  (5, 'Photography'),
  (6, 'Industry'),
  (7, 'Education'),
  (8, 'Media'),
  (9, 'Energy'),
  (10, 'Baby Care'),
  (11, 'Vehicle'),
  (12, 'Nanaimo'),
  (13, 'Realtors &amp; Realty'),
  (14, 'Music')
;

/*
  Insert the new mkt ready contests from Farzin's spreadsheet, that haven't already been copied over from dt_projects
*/
INSERT INTO `mkt_metadata_contest`
(contest_id)
SELECT
  id AS contest_id
FROM dt_projects
WHERE id IN (101, 138, 160, 169, 184, 195, 221, 249, 265, 290, 333, 377, 406, 420, 429, 433, 48, 51, 530, 536, 538, 55, 601, 66, 77, 80, 98, 1200, 1069, 1092);

/*
  Insert any mkt ready contests that we're currently using in landing pages, that aren't already here somewhere.
*/
INSERT INTO `mkt_metadata_contest`
(contest_id) VALUES
-- New Viral Media
(506),
-- Realist Realty
(172),
-- Elite Gaming
(62),
-- Tactical Approach: 2 sided print brochure for franchise show
(68),
-- Dr. Cool Science
(42)
;

/*
  Add some marketable jobs
*/
INSERT INTO `mkt_metadata_job`
(job_id, user_name, total_earned) VALUES
(518, "dwabitadrupal", 600),
(286, "Les-Graphistes", 120),
(252, "NagendraChamalla", 500)
;

/*
  Set flag for added jobs
*/
UPDATE `fr_jobs` SET `mkt_material_checked` = 1 WHERE fr_jobs.id IN (518, 286, 252);

/*
  Assign a niche to all the mkt ready contests
*/
INSERT INTO `mkt_metadata_all_niches` (`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`) VALUES
  -- Retail
(573, 1, 1),
  -- Health
(433, 2, 1),
(80, 2, 1),
(160, 2, 1),
(290, 2, 1),
  -- Sports
(539, 3, 1),
  -- Business
(536, 4, 1),
(221, 4, 1),
(184, 4, 1),
(169, 4, 1),
(98, 4, 1),
(66, 4, 1),
(51, 4, 1),
  -- Photography
(538, 5, 1),
(101, 5, 1),
(77, 5, 1),
  -- Industry
(518, 6, 1),
(406, 6, 1),
(333, 6, 1),
  -- Education
(265, 7, 1),
(249, 7, 1),
  -- Media
(377, 8, 1),
(601, 8, 1),
(136, 8, 1),
(48, 8, 1),
(55, 8, 1),
(538, 8, 1),
(101, 8, 1),
(77, 8, 1),
  -- Energy
(530, 9, 1),
(221, 9, 1),
(184, 9, 1),
(169, 9, 1),
(98, 9, 1),
(66, 9, 1),
(51, 9, 1),
  -- Baby Care
(429, 10, 1),
(420, 10, 1),
  -- Vehicle
(226, 11, 1),
(138, 11, 1),
  -- Nanaimo
(506, 12, 1),
(172, 12, 1),
(98, 12, 1),
(62, 12, 1),
-- Realtors &amp; Realty
(177, 13, 1),
(192, 13, 1),
(1292, 13, 1),
(1191, 13, 1),
-- Music
(136, 14, 1)
;

/*
  Makes sure the dt_project mkt_material_checked flag is ticked for all contests that exist in the mkt_metadata_contests table
*/
UPDATE `dt_projects`
INNER JOIN `mkt_metadata_contest` ON `dt_projects`.`id` = `mkt_metadata_contest`.`contest_id`
SET `mkt_material_checked` = 1
WHERE `mkt_material_checked` = 0;

/*

  Testing SQL Scripts to generate content for newsletter

*/

/*
  Script for returning the 5 most recent mkt material contests highlighting (name, niche, owner, winning entry, prize, number of entries)

SELECT
`contest_id`,
`name`,
`niche_name`,
`user_name` AS winner_name,
`owner_id`,
`prize_amount`,
COUNT(`dt_entries`.`project_id`) AS `num_entries`
FROM `mkt_metadata_contest_summary`
INNER JOIN `dt_entries` ON `mkt_metadata_contest_summary`.`contest_id` = `dt_entries`.`project_id`
WHERE `dt_entries`.`deleted` = 0
GROUP BY `dt_entries`.`project_id`
ORDER BY `start_date` DESC
LIMIT 5
;


  Script for returning the 5 most recent mkt material jobs highlighting (name, niche budget, type, applicants)

SELECT
`job_id`,
`title`,
`publish_date`,
`niche_name`,
`num_applicants`,
`budget`,
`type`
FROM `mkt_metadata_job_summary`
ORDER BY `publish_date` DESC
LIMIT 4
;
*/