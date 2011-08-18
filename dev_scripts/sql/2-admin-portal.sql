/* Anthony, 08/17 */

/* Adding total_earned and total_spent to the users' activity view */
create or replace ALGORITHM = TEMPTABLE view all_activity as 
select d.owner_id user_id, count(distinct d.id) contests, 0 jobs, 0 in_contests, 0 in_jobs, 0 entries, 0 applications, max(d.start_date) last_record, 0 total_earned, 0 total_spent
  from dt_projects d
 where d.status in (2, 3, 4)
 group by d.owner_id
union 
select j.owner_id user_id, 0 contests, count(distinct j.id) jobs, 0 in_contests, 0 in_jobs, 0 entries, 0 applications, max(j.publish_date) last_record, 0 total_earned, 0 total_spent
  from fr_jobs j 
 where j.status in (1, 2, 4) and j.deleted=0
 group by j.owner_id
union 
select t.designer_id user_id, 0 jobs, 0 contests, count(distinct t.project_id) in_contests, 0 in_jobs, count(distinct t.id) entries, 0 applications, max(t.date) last_record, 0 total_earned, 0 total_spent
  from dt_entries t
 where t.deleted = 0 
 group by t.designer_id
union 
select cd.provider_id user_id, 0 jobs, 0 contests, 0 in_contests, count(distinct cd.job_id) in_jobs, 0 entries, count(distinct cd.id) applications, max(cd.activity_date) last_record, 0 total_earned, 0 total_spent
  from fr_candidates cd
 where cd.status in (1, 2, 3, 5, 7) 
 group by cd.provider_id
union
select d.owner_id user_id, 0 jobs, 0 contests, 0 in_contests, 0 in_jobs, 0 entries, 0 applications, '1900-01-01' last_record, 0 total_earned, sum(p.amount) total_spent
  from payments p, dt_projects d
 where d.id=p.source_id and p.type in (6) 
 group by d.owner_id
union
select j.owner_id user_id, 0 jobs, 0 contests, 0 in_contests, 0 in_jobs, 0 entries, 0 applications, '1900-01-01' last_record, 0 total_earned, sum(p.amount) total_spent
  from payments p, fr_assignments a, fr_jobs j
 where a.id=p.source_id and p.type in (1,7) and a.job_id=j.id
 group by j.owner_id
union
select a.provider_id user_id, 0 jobs, 0 contests, 0 in_contests, 0 in_jobs, 0 entries, 0 applications, '1900-01-01' last_record, sum(p.amount) total_earned, 0 total_spent
  from payments p, fr_assignments a 
 where p.source_id=a.id and p.type in (1,7)
 group by a.provider_id
union
select e.designer_id user_id, 0 jobs, 0 contests, 0 in_contests, 0 in_jobs, 0 entries, 0 applications, '1900-01-01' last_record, sum(p.amount) total_earned, 0 total_spent
  from payments p, dt_projects_winners w, dt_entries e
 where w.id=p.source_id and p.type in (5) and e.id=w.entry_id
 group by e.designer_id;

create or replace ALGORITHM = TEMPTABLE view user_activity as 
select user_id, sum(contests) contests, sum(jobs) jobs, sum(in_contests) in_contests, sum(in_jobs) in_jobs, 
       sum(applications) applications, sum(entries) entries, max(last_record) last_record, sum(total_earned) total_earned, sum(total_spent) total_spent
  from all_activity
 group by user_id;