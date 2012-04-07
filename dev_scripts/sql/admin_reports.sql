ALTER TABLE `ledger` ADD COLUMN `x_user_id` INTEGER  DEFAULT NULL COMMENT 'partially joined user id: the user id of the other half of the transaction' AFTER `project_id`,
 ADD COLUMN `x_project_id` BIGINT(20)  DEFAULT NULL COMMENT 'partially joined project id: the project id of the other half of the transaction' AFTER `x_user_id`,
 ADD CONSTRAINT `ledger_x_project_id` FOREIGN KEY `ledger_x_project_id` (`x_project_id`)
    REFERENCES `projects` (`project_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE;

-- add index on x_user_id column
ALTER TABLE `ledger` ADD INDEX `ledger_x_user_id`(`x_user_id`);

-- patch table
UPDATE `ledger` AS s INNER JOIN `ledger` AS t ON s.transaction_id = t.transaction_id SET s.x_user_id = t.user_id, s.x_project_id = t.project_id WHERE s.id != t.id;

alter table `projects` add column `project_owner_id` int not null default '0' AFTER `project_job_id`;


UPDATE `projects` p set `project_owner_id` = 
  ( SELECT `owner_id` FROM `dt_projects` dt WHERE p.project_job_id = dt.id)
  WHERE `project_type` = 2;

UPDATE `projects` p set `project_owner_id` = 
  ( SELECT `owner_id` FROM `fr_jobs` fr WHERE p.project_job_id = fr.id)
  WHERE `project_type` = 3;

UPDATE `projects` p set `project_owner_id` = 
  ( 
    SELECT owner_id FROM `fr_assignments` a 
    JOIN fr_jobs j ON j.id = a.job_id
    WHERE a.id = p.project_job_id
  )
  WHERE `project_type` = 101;

UPDATE `projects` AS p 
  SET p.project_subcategory_id = 
    (
      SELECT subcategory_id FROM `fr_assignments` a
      JOIN `fr_jobs` j ON a.job_id = j.id
      WHERE a.id = p.project_job_id
    )
  WHERE p.project_subcategory_id  = 0
  AND p.project_type = 101;

-- drop index ledger_report_idx on ledger;
CREATE INDEX ledger_report_idx ON ledger(status, project_id, credit);

CREATE OR REPLACE VIEW `reports_freelancers` AS 
 select `dt_entries`.`designer_id` AS `user_id`,`dt_entries`.`date` AS `date` from `dt_entries` where (`dt_entries`.`date` > '0000-00-00 00:00:00') 
 union select `fr_candidates`.`provider_id` AS `user_id`,`fr_candidates`.`activity_date` AS `date` from `fr_candidates` where (`fr_candidates`.`activity_date` > '0000-00-00 00:00:00') 
 union select `vt_contests_participants`.`user_id` AS `user_id`,`vt_contests_participants`.`date` AS `date` from `vt_contests_participants` where (`vt_contests_participants`.`date` > '0000-00-00 00:00:00');

CREATE OR REPLACE VIEW `reports_employers` AS 
 select `fr_jobs`.`owner_id` AS `user_id`,cast(`fr_jobs`.`publish_date` as date) AS `date` from `fr_jobs` where (`fr_jobs`.`publish_date` > '0000-00-00 00:00:00' and `fr_jobs`.`status` not in (1, 3) ) 
 union select `dt_projects`.`owner_id` AS `user_id`,cast(`dt_projects`.`start_date` as date) AS `date` from `dt_projects` where (`dt_projects`.`start_date` > '0000-00-00 00:00:00') 
 union select `vt_contests`.`user_id` AS `user_id`,cast(`vt_contests`.`start_date` as date) AS `date` from `vt_contests` where (`vt_contests`.`start_date` > '0000-00-00 00:00:00');

create or replace view reports_fr_projects_funnel as
select j.id, 1 stage, j.publish_date date from fr_jobs j where j.status not in (1, 3) and j.publish_date > '0000-00-00 00:00:00'
union all
select a.job_id id, 2 stage, a.activity_date date from fr_candidates a where a.status not in (1, 2, 5, 12)
union all
select i.job_id id, 3 stage, i.activity_date date from fr_candidates i where i.status in (7, 8, 9, 10, 11)
union all
select s.job_id id, 4 stage, s.start_date date from fr_assignments s where s.start_date is not null
union all
select s1.job_id, 5 stage, i1.created date from projects p1, invoices i1, fr_assignments s1
          where i1.project_id = p1.project_id and p1.project_type = 101 and p1.project_job_id = s1.id 
union all
select s.job_id id, 6 stage, s.end_date date from fr_assignments s where s.end_date is not null;