/* Anthony, 01/19 */
alter table users add column `work_status` integer(11) default 0;
alter table users add column `current_assignment` integer(11) default 0;
alter table users add column `last_checkin` datetime;
alter table users add column `auto_post` tinyint not null default 0;
alter table fr_contract_terms add column `interval` integer(11) default 0;

alter table fr_candidates add column `employer_id` integer(11) not null default 0;
update fr_candidates set employer_id = (select owner_id from fr_jobs where fr_jobs.id = fr_candidates.job_id);

alter table fr_assignments add column `title` varchar(100);
update fr_assignments 
	 set title = (select fr_candidates.provider_title from fr_candidates where fr_candidates.id = fr_assignments.application_id)
 where fr_assignments.title is null or fr_assignments.title = '';
update fr_assignments 
	 set title = (select fr_jobs.title from fr_jobs where fr_jobs.id = fr_assignments.job_id)
 where fr_assignments.title is null or fr_assignments.title = '';

alter table fr_assignments add column `percent_complete` integer not null default 0;

create table work_diary(
	id int not null AUTO_INCREMENT PRIMARY KEY, 
	type tinyint not null default 0,
	assignment_id int,
	comment varchar(140),
	percent_complete int not null default 0,
	status tinyint not null default 0,
	deleted tinyint not null default 0,
	timestamp datetime,
	start_timestamp datetime,
	end_timestamp datetime,
	`interval` integer default 0,
	pay_period integer not null
);

create index work_diary_idx1 on work_diary(assignment_id, deleted);