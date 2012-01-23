/*
  Create the tables for the mkt metadata system
*/
drop table if exists `mkt_metadata_contest`;
CREATE  TABLE `mkt_metadata_contest` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `contest_id` INT NOT NULL ,
  `entry_id` INT NOT NULL ,
  PRIMARY KEY (`id`) ,
  INDEX `idx_contests_entries` (`contest_id` ASC, `entry_id` ASC) )
COMMENT = 'Marketing metadata for contest entries.' ;

drop table if exists `mkt_metadata_job`;
CREATE TABLE `mkt_metadata_job` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `job_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_jobs` (`job_id` ASC) )
COMMENT = 'Marketing metadata for jobs.';

drop table if exists `mkt_metadata_freelancer`;
CREATE TABLE  `mkt_metadata_freelancer` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `freelancer_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_freelancers` (`freelancer_id` ASC) )
COMMENT = 'Marketing metadata for freelancers';



drop table if exists `mkt_metadata_niches`;
CREATE  TABLE `mkt_metadata_niches` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `niche_name` VARCHAR(255) NOT NULL ,
  `targeted_keywords` TEXT NULL COMMENT 'one keyword phrase per line' ,
  `niche_type` INT NULL,
  PRIMARY KEY (`id`) )
COMMENT = 'List of marketing niches' ;

drop table if exists `mkt_metadata_all_niches`;
CREATE  TABLE `mkt_metadata_all_niches` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `mkt_metadata_source_id` INT NOT NULL ,
  `mkt_metadata_niche_id` INT NOT NULL ,
  `mkt_metadata_type_id` INT NOT NULL,
  PRIMARY KEY (`id`) ,
  INDEX `mkt_metadata_niches_1` (`mkt_metadata_source_id` ASC) ,
  INDEX `mkt_metadata_niches_2` (`mkt_metadata_niche_id` ASC) )
COMMENT = 'Join table linking mkt_metadata_contest to niches' ;

drop table if exists `mkt_metadata_types`;
CREATE TABLE `mkt_metadata_types` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `type` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`) )
COMMENT = 'List of marketing types';

drop table if exists `mkt_metadata_niches_types`;
CREATE TABLE `mkt_metadata_niches_types` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `mkt_metadata_niche_type` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`) )
COMMENT = 'List of marketing niche types';



CREATE OR REPLACE VIEW `mkt_metadata_contest_summary` AS
  SELECT
  mkt_metadata_contest.id,
  mkt_metadata_contest.contest_id,
  dt_projects.name,
  mkt_metadata_contest.entry_id,
  users.user_name,
  dt_projects.owner_id,
  dt_projects.start_date,
  mkt_metadata_niches.niche_name,
  dt_entries.rating,
  SUM(dt_prizes.amount) AS prize_amount,
  dt_projects.project_type_id,
  dt_projects.deleted
  FROM mkt_metadata_contest
  INNER JOIN dt_entries ON dt_entries.id = mkt_metadata_contest.entry_id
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

/*
create or replace view `mkt_metadata_freelancer_summary` as
  select
  mkt_metadata_freelancer.id,
  mkt_metadata_freelancer.freelancer_id,
*/

/*
  Insert data for mkt types table
*/
insert into `mkt_metadata_types` (`id`, `type`) values
(1, 'Design Contest'),
(2, 'Freelance Job'),
(3, 'Freelance Contractor')
;

/*
  Copy over all the existing mkt metadata from the dt_projects table
*/
insert into `mkt_metadata_contest`
(contest_id, entry_id)
  select
  id as contest_id,
  (select entry_id from dt_projects_winners where project_id = dt_projects.id and prize_rank = 1) as entry_id
from dt_projects
where mkt_material = 1;

/*
  Change the old mkt_material flag in dt_projects from a flag to say
  if the contest was good mkt material, to be a flag that just says if we've looked
  at it and decided if it's good mkt material or not.
*/
update `dt_projects` set `mkt_material` = 1 where `mkt_material` is not null;
update `dt_projects` set `mkt_material` = 0 where `mkt_material` is null;
ALTER TABLE `dt_projects` CHANGE COLUMN `mkt_material` `mkt_material_checked` TINYINT(1) NOT NULL DEFAULT 0;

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
ALTER TABLE `users` ADD `mkt_material_last_checked_date` DATE NULL;

/*
  Create the list of niches for which we currently have examples
*/
insert into `mkt_metadata_niches` (id, niche_name) values
  (1, 'Media'),
  (2, 'Retail'),
  (3, 'Health'),
  (4, 'Sports'),
  (5, 'Business'),
  (6, 'Photography'),
  (7, 'Energy'),
  (8, 'Industry'),
  (9, 'Baby Care'),
  (10, 'Education'),
  (11, 'Vehicle'),
  (12, 'Clothing'),
  (13, 'Nanaimo'),
  (14, 'Book Cover'),
  (15, 'Logo Design'),
  (16, 'Website Design'),
  (17, 'Stationery Design'),
  (18, 'Print Design'),
  (19, 'Packaging Design'),
  (20, 'Realtors &amp; Realty')
  (21, 'Music')
;

/*
  Insert the new mkt ready contests from Farzin's spreadsheet, that haven't already been copied over from dt_projects
*/
insert into `mkt_metadata_contest`
(contest_id, entry_id)
select
  id as contest_id,
  (select entry_id from dt_projects_winners where project_id = dt_projects.id and prize_rank = 1) as entry_id
from dt_projects
where id in (101, 138, 160, 169, 184, 195, 221, 249, 265, 290, 333, 377, 406, 420, 429, 433, 48, 51, 530, 536, 538, 55, 601, 66, 77, 80, 98, 1200, 1069, 1092);

/*
  Insert any mkt ready contests that we're currently using in landing pages, that aren't already here somewhere.
*/
insert into `mkt_metadata_contest`
(contest_id, entry_id) values
-- New Viral Media
(506, 29334),
-- Realist Realty
(172, 13138),
-- Elite Gaming
(62, 4563),
-- Tactical Approach: 2 sided print brochure for franchise show
(68, 5203),
-- Dr. Cool Science
(42, 3172)
;

/*
  Assign a niche to all the mkt ready contests
*/
insert into `mkt_metadata_all_niches` (`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`) values
  -- Media
(377, 1, 1),
(601, 1, 1),
(136, 1, 1),
(48, 1, 1),
(55, 1, 1),
(538, 1, 1),
(101, 1, 1),
(77, 1, 1),
  -- Retail
(573, 2, 1),
  -- Health
(433, 3, 1),
(80, 3, 1),
(160, 3, 1),
(290, 3, 1),
  -- Sports
(539, 4, 1),
  -- Business
(536, 5, 1),
(221, 5, 1),
(184, 5, 1),
(169, 5, 1),
(98, 5, 1),
(66, 5, 1),
(51, 5, 1),
  -- Photography
(538, 6, 1),
(101, 6, 1),
(77, 6, 1),
  -- Energy
(530, 7, 1),
(221, 7, 1),
(184, 7, 1),
(169, 7, 1),
(98, 7, 1),
(66, 7, 1),
(51, 7, 1),
  -- Industry
(518, 8, 1),
(406, 8, 1),
(333, 8, 1),
  -- Baby Care
(429, 9, 1),
(420, 9, 1),
  -- Education
(265, 10, 1),
(249, 10, 1),
  -- Vehicle
(226, 11, 1),
(138, 11, 1),
  -- Clothing
(195, 12, 1),
  -- Nanaimo
(506, 13, 1),
(172, 13, 1),
(98, 13, 1),
(62, 13, 1),
-- Book Cover
(355, 14, 1),
(474, 14, 1),
(1200, 14, 1),
-- Logo Design
(434, 15, 1),
(573, 15, 1),
(372, 15, 1),
(386, 15, 1),
(104, 15, 1),
(136, 15, 1),
(205, 15, 1),
(226, 15, 1),
(434, 15, 1),
(451, 15, 1),
(508, 15, 1),
(518, 15, 1),
(539, 15, 1),
(547, 15, 1),
-- Website Design
(111, 16, 1),
(325, 16, 1),
(177, 16, 1),
-- Stationery Design
(192, 17, 1),
(385, 17, 1),
(376, 17, 1),
(516, 17, 1),
(1292, 17, 1),
(1191, 17, 1),
(, 17, 1),
(, 17, 1),
(, 17, 1),
-- Print Design
(, 18, 1),
(, 18, 1),
(, 18, 1),
(, 18, 1),
(, 18, 1),
-- Packaging Design
(, 19, 1),
(, 19, 1),
(, 19, 1),
(, 19, 1),
(, 19, 1),
-- Realtors &amp; Realty
(177, 20, 1),
(192, 20, 1),
(1292, 20, 1),
(1191, 20, 1),
(, 20, 1),
-- Music
(136, 21, 1),

;

/*
  Makes sure the dt_project mkt_material_checked flag is ticked for all contests that exist in the mkt_metadata_contests table
*/
update `dt_projects`
inner join `mkt_metadata_contest` on `dt_projects`.`id` = `mkt_metadata_contest`.`contest_id`
set `mkt_material_checked` = 1
where `mkt_material_checked` = 0;

/*

  Testing SQL Scripts to generate content for newsletter

*/

/*
  Script for returning the 5 most recent mkt material contests highlighting (name, niche, owner, winning entry, prize, number of entries)
*/
SELECT
`contest_id`,
`name`,
`niche_name`,
`user_name` AS winner_name,
`entry_id`,
`owner_id`,
`prize_amount`,
COUNT(`dt_entries`.`project_id`) AS `num_entries`
FROM `mkt_metadata_contest_summary`
INNER JOIN `dt_entries` ON `mkt_metadata_contest_summary`.`contest_id` = `dt_entries`.`project_id`
WHERE `dt_entries`.`deleted` = 0
GROUP BY `dt_entries`.`project_id`
ORDER BY `start_date` desc
LIMIT 5
;

/*
  Script for returning the 5 most recent mkt material jobs highlighting (name, niche budget, type, applicants)
*/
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