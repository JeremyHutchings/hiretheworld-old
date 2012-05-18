/** Sasan - March 22 **/

/* Adding Expiry dates to contracts **/
alter table fr_contract_terms add column `expiry_date` datetime NOT NULL;
/* Who offered the contract */
alter table fr_contract_terms add column `user_id` integer(11) NOT NULL;
/* Job Type can change */
alter table fr_contract_terms add column `job_type` char(1) NOT NULL;
/* Hours per week can change */
alter table fr_contract_terms add column `workload` integer(3);
/* Timeline settings */
/* commenting this out, it has been done in some other branch */
-- alter table fr_contract_terms add column `project_timeline` integer(2) NOT NULL default 0;
/* Estimated end date */
alter table fr_contract_terms add column `estimated_end_date` datetime;
/* Position Title */
alter table fr_contract_terms add column `position_title` varchar(100);
/* Position Title */
alter table fr_contract_terms add column `unit_name` varchar(10);

ALTER TABLE fr_contract_terms DROP COLUMN `comment_id`;

alter table fr_jobs add column `project_timeline` integer(2) NOT NULL default 0;
alter table fr_jobs add column `interval` int NOT NULL default 0;

/* All initial contracts are offered by the candidate */
update fr_contract_terms
   set user_id = (select fr_candidates.provider_id from fr_candidates where fr_candidates.id = fr_contract_terms.application_id);

/* On the first run set all the job types */
update fr_contract_terms
  set fr_contract_terms.job_type =
  (
    select fr_jobs.type from fr_candidates
      join fr_jobs on fr_jobs.id = fr_candidates.job_id
      where fr_candidates.id = fr_contract_terms.application_id
  );

update fr_contract_terms
  set fr_contract_terms.workload =
  (
    select fr_jobs.workload from fr_candidates
      join fr_jobs on fr_jobs.id = fr_candidates.job_id
      where fr_candidates.id = fr_contract_terms.application_id
  );

update fr_contract_terms
  set fr_contract_terms.unit_name =
  (
    select fr_jobs.unit_name from fr_candidates
      join fr_jobs on fr_jobs.id = fr_candidates.job_id
      where fr_candidates.id = fr_contract_terms.application_id
  );

ALTER TABLE `fr_assignments` ADD COLUMN `warn_unverified` TINYINT(1)  NOT NULL DEFAULT 1 AFTER `percent_complete`;

update `fr_candidates` set status = 7 where status = 8;