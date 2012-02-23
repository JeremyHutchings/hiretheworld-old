/* Anthony, 01/19 */
alter table users add column `work_status` integer(11) default 0;
alter table users add column `current_assignment` integer(11) default 0;
alter table users add column `last_checkin` datetime;
alter table fr_contract_terms add column `interval` integer(11) default 0;

alter table fr_candidates add column `employer_id` integer(11) not null default 0;
update fr_candidates set employer_id = (select owner_id from fr_jobs where fr_jobs.id = fr_candidates.job_id);

create table work_diary(
	id int(11) not null AUTO_INCREMENT PRIMARY KEY, 
	type tinyint not null default 0,
	assignment_id int(11),
	provider_id int(11),
	comment varchar(1000),
	timestamp datetime,
	screenshot varchar(30)
);