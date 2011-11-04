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

drop table if exists `mkt_metadata_niches`;
CREATE  TABLE `mkt_metadata_niches` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `niche_name` VARCHAR(255) NOT NULL ,
  `targeted_keywords` TEXT NULL COMMENT 'one keyword phrase per line' ,
  PRIMARY KEY (`id`) )
COMMENT = 'List of marketing niches' ;

drop table if exists `mkt_metadata_contest_niches`;
CREATE  TABLE `mkt_metadata_contest_niches` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `mkt_metadata_contest_id` INT NULL ,
  `mkt_metadata_niche_id` INT NULL ,
  PRIMARY KEY (`id`) ,
  INDEX `fk_mkt_metadata_contest_niches_1` (`mkt_metadata_contest_id` ASC) ,
  INDEX `fk_mkt_metadata_contest_niches_2` (`mkt_metadata_niche_id` ASC) ,
  CONSTRAINT `fk_mkt_metadata_contest_niches_1`
    FOREIGN KEY (`mkt_metadata_contest_id` )
    REFERENCES `htw`.`mkt_metadata_contest` (`id` )
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_mkt_metadata_contest_niches_2`
    FOREIGN KEY (`mkt_metadata_niche_id` )
    REFERENCES `htw`.`mkt_metadata_niches` (`id` )
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
COMMENT = 'Join table linking mkt_metadata_contest to niches' ;

drop table if exists `mkt_metadata_summary`;
create view `mkt_metadata_summary` as
  select
  mkt_metadata_contest.id,
  mkt_metadata_contest.contest_id,
  mkt_metadata_contest.entry_id,
  dt_entries.rating,
  dt_projects_winners.prize_rank
  from mkt_metadata_contest
  inner join dt_entries on dt_entries.id = mkt_metadata_contest.entry_id
  left outer join dt_projects_winners on mkt_metadata_contest.entry_id = dt_projects_winners.entry_id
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
  if the contest was good mkt material, to be a flag that says if we've looked
  at it and decided if it's good mkt material or not.

*/
ALTER TABLE `dt_projects` CHANGE COLUMN `mkt_material` `mkt_material_checked` TINYINT(1) NULL DEFAULT NULL;
update `dt_projects` set `mkt_material_checked` = 1 where `mkt_material_checked` is not null;
update `dt_projects` set `mkt_material_checked` = 0 where `mkt_material_checked` is null;
ALTER TABLE `dt_projects` CHANGE COLUMN `mkt_material_checked` TINYINT(1) NOT NULL DEFAULT 0;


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
  (13, 'Nanaimo')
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
where id in (101, 138, 160, 169, 184, 195, 221, 249, 265, 290, 333, 377, 406, 420, 429, 433, 48, 51, 530, 536, 538, 55, 601, 66, 77, 80, 98);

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
-- Dr. Cool SScience
(42, 3172)
;

/*

  Assign a niche to all the mkt ready contests

*/
insert into `mkt_metadata_contest_niches` (`mkt_metadata_contest_id`, `mkt_metadata_niche_id`) values
  -- Media
(377, 1),
(601, 1),
(136, 1),
(48, 1),
(55, 1),
(538, 1),
(101, 1),
(77, 1),
  -- Retail
(573, 2),
  -- Health
(433, 3),
(80, 3),
(160, 3),
(290, 3),
  -- Sports
(539, 4),
  -- Business
(536, 5),
(221, 5),
(184, 5),
(169, 5),
(98, 5),
(66, 5),
(51, 5),
  -- Photography
(538, 6),
(101, 6),
(77, 6),
  -- Energy
(530, 7),
(221, 7),
(184, 7),
(169, 7),
(98, 7),
(66, 7),
(51, 7),
  -- Industry
(518, 8),
(406, 8),
(333, 8),
  -- Baby Care
(429, 9),
(420, 9),
  -- Education
(265, 10),
(249, 10),
  -- Vehicle
(226, 11),
(138, 11),
  -- Clothing
(195, 12),
  -- Nanaimo
(506, 13),
(172, 13),
(98, 13),
(62, 13)

;
