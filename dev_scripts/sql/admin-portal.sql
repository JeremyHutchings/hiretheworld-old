/* Anthony, 08/16 */

/* Add a profile completeness cache column to the users table */
alter table users add profile_completeness tinyint(3) default 0;

/* Create users activity views */
create or replace ALGORITHM = TEMPTABLE view all_activity as 
select d.owner_id user_id, count(distinct d.id) contests, 0 jobs, 0 in_contests,
       0 in_jobs, 0 entries, 0 applications, max(d.start_date) last_record
  from dt_projects d
 where d.status in (2, 3, 4)
 group by d.owner_id
union 
select j.owner_id user_id, 0 contests, count(distinct j.id) jobs, 0 in_contests,
       0 in_jobs, 0 entries, 0 applications, max(j.publish_date) last_record
  from fr_jobs j 
 where j.status in (1, 2, 4) and j.deleted=0
 group by j.owner_id
union 
select t.designer_id user_id, 0 jobs, 0 contests, count(distinct t.project_id) in_contests,
       0 in_jobs, count(distinct t.id) entries, 0 applications, max(t.date) last_record
  from dt_entries t
 where t.deleted = 0 
 group by t.designer_id
union 
select cd.provider_id user_id, 0 jobs, 0 contests, 0 in_contests, count(distinct cd.job_id) in_jobs,
       0 entries, count(distinct cd.id) applications, max(cd.activity_date) last_record
  from fr_candidates cd
 where cd.status in (1, 2, 3, 5, 7) 
 group by cd.provider_id;

create or replace ALGORITHM = TEMPTABLE view user_activity as 
select user_id, sum(contests) contests, sum(jobs) jobs, sum(in_contests) in_contests,
       sum(in_jobs) in_jobs, sum(applications) applications, sum(entries) entries,
       max(last_record) last_record
  from all_activity
 group by user_id;