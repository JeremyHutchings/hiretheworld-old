/** Sasan - March 22 **/

/* Adding Expiry dates to contracts **/
alter table fr_contract_terms add column `expiry_date` datetime NOT NULL;
/* Who offered the contract */
alter table fr_contract_terms add column `user_id` integer(11) NOT NULL;
/* Job Type can change */
alter table fr_contract_terms add column `job_type` char(1) NOT NULL;
/* Hours per week can change */
alter table fr_contract_terms add column `workload` integer(3) NOT NULL;
/* Timeline settings */
alter table fr_contract_terms add column `project_timeline` integer(2) NOT NULL;
/* Estimated end date */
alter table fr_contract_terms add column `estimated_end_date` datetime NOT NULL;
/* Position Title */
alter table fr_contract_terms add column `position_title` varchar(100);
/* Position Title */
alter table fr_contract_terms add column `unit_name` varchar(10);

/* All initial contracts are offered by the candidate */
update fr_contract_terms 
	 set user_id = (select fr_candidates.provider_id from fr_candidates where fr_candidates.id = fr_contract_terms.application_id);