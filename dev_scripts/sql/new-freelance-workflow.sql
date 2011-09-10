/* Anthony, 08/30 */

/* Extra dates in fr_jobs */
alter table fr_jobs add last_change_date date;
alter table fr_jobs add start_date date;
update fr_jobs set start_date=(select max(start_date) from fr_assignments where fr_assignments.job_id=fr_jobs.id);
 
/* move provider_title to the application model */
alter table fr_candidates add provider_title varchar(100);
update fr_candidates set provider_title = (select fr_assignments.provider_title from fr_assignments where fr_assignments.application_id = fr_candidates.id);
alter table fr_assignments drop provider_title;

/* fr_candidates status changes */
update fr_candidates set status = 10 where status = 9;
update fr_candidates set status = 9 where status = 7;
update fr_candidates set status = 7 where status = 8;
update fr_candidates set status = 5 where status = 1;
update fr_candidates set status = 1 where status = 2;
update fr_candidates set status = 2 where status = 6;
update fr_candidates set status = 6 where status = 1;
update fr_candidates set status = 1 where status = 10;
update fr_candidates set status = status+1 where status > 1 and status < 9;

/* Getting rid of extra 'pending' statuses */
update fr_jobs set status = 3 where status = 6 and deleted=1;
update fr_jobs set status = 1 where status in (5, 6) and approved=1 and deleted=0;
update fr_jobs set status = 5 where status = 6 and approved=0 and deleted=0;
update fr_jobs set status = 1 where status = 4;

/* fr_jobs status changes
'draft'       3 => 1, 
'canceled'    2 => 2,   
'pending'     5 => 3,  
'open'        1 => 4, 
'interviewing'7 => 4,  
'hired'       8 => 5,  
'ended'       9 => 6
*/
update fr_jobs set status = 4 where status = 1;
update fr_jobs set status = 1 where status = 3;
update fr_jobs set status = 3 where status = 5;
update fr_jobs set status = 4 where status = 7;
update fr_jobs set status = 5 where status = 8;
update fr_jobs set status = 6 where status = 9;
 
/* make the jobs 'ended' if they have finished assignments */
update fr_jobs set status = 6 where id in (select job_id from fr_assignments where end_date is not null and reason_id!=3);
 
/* make the jobs 'hired' if they have started assignments */
update fr_jobs set status = 5 where id in (select job_id from fr_assignments where end_date is null);

/* make the open jobs 'interviewing' if they have candidates in the 'interviewing' status */
update fr_jobs set status = 4 where id in (select job_id from fr_candidates where status>=7) and status=4;

/* update BaseProject's table with new job statuses */
update projects set project_status = 1 where project_id in (select id from fr_jobs where status = 1);
update projects set project_status = 2 where project_id in (select id from fr_jobs where status = 3);
update projects set project_status = 4 where project_id in (select id from fr_jobs where status = 4);
update projects set project_status = 8 where project_id in (select id from fr_jobs where status in (5, 6));
update projects set project_status = 16 where project_id in (select id from fr_jobs where status = 2);

/* make the applications 'hired' if they are related to finished assignments */
update fr_candidates set status=9 where id in (select application_id from fr_assignments where end_date is not null) and status!=9;

/* make the applications 'hired' if they are not pending and are related to started assignments */
update fr_candidates set status=9 where id in (select application_id from fr_assignments where end_date is null ) and status not in (8,9);

/* Related changes in summary views */

/* Design contests summary views */
create or replace view dt_combined_prizes as select project_id, sum(amount) amount from dt_prizes group by project_id;
create or replace view dt_combined_payments as select source_id, sum(amount) amount, count(id) cnt from payments where type in (6,9) group by source_id;
create or replace view dt_combined_projects as
select p.owner_id, 
       sum(z.amount) budget, sum(m.amount) paid, if(p.status=1, p.saved, p.start_date) project_date,
       count(distinct p.id) cnt_created,
       sum(if((p.start_date is not null and p.status=2),1,0)) cnt_open,
       sum(if((p.start_date is not null and p.status=3),1,0)) cnt_wrapup,
       sum(if((p.start_date is not null and p.status=4),1,0)) cnt_finished
  from dt_projects p
  left join dt_combined_prizes z on z.project_id=p.id
  left join dt_combined_payments m on m.source_id=p.id 
 group by p.owner_id;

/* Freelance summary views */ 
create or replace view fr_combined_payments as select a.job_id source_id, p.date, sum(p.amount) amount, count(distinct p.id) cnt from payments p, fr_assignments a where p.type in (1,7) and p.source_id=a.id group by a.job_id, p.date;
create or replace view fr_combined_assignments as select job_id, sum(if(end_date is not null, 1, 0)) cnt_ended, count(id) cnt_total from fr_assignments group by job_id;
create or replace view fr_combined_jobs as
select p.owner_id, 
       sum(p.budget) budget, sum(m.amount) paid, p.publish_date project_date,
       count(distinct p.id) cnt_created,
       sum(if(p.deleted=1,1,0)) cnt_deleted,
       sum(if((p.deleted=0 and p.status=1),1,0)) cnt_open,
       sum(if((p.deleted=0 and p.status=2),1,0)) cnt_closed,
       sum(if((p.deleted=0 and z.cnt_total>0),1,0)) cnt_in_progress, 
       sum(if((p.deleted=0 and z.cnt_ended>0),1,0)) cnt_finished
  from fr_jobs p
  left join fr_combined_assignments z on z.job_id=p.id
  left join fr_combined_payments m on m.source_id=p.id
 group by p.owner_id;

/* Finally, the client activity summary view */
create or replace view clients_summary as
select 'Design Contest' site, p.id project_id, p.owner_id, z.amount budget, m.amount paid, c.id campaign_id, c.description campaign,
       g.id category_id, g.name category, t.id subcategory_id, t.name subcategory, 
       if(p.status=1, p.saved, if(p.status=2, date_add(p.start_date, INTERVAL p.length DAY), p.last_rated)) ddate,
       if(p.start_date is null, 'draft', case p.status when 1 then 'draft' when 2 then 'open' when 3 then 'wrap up' when 4 then 'done' else 'unknown' end) status
  from dt_projects p
  left join dt_combined_prizes z on z.project_id=p.id
  left join dt_combined_payments m on m.source_id=p.id 
  join dt_project_types t on t.id=p.project_type_id
  join categories g on g.id=t.category_id
  left join users_campaigns uc on uc.user_id=p.owner_id
  left join campaigns c on c.id=uc.campaign_id
union
select 'Employment Platform' site, p.id project_id, p.owner_id, p.budget, m.amount paid, c.id campaign_id, c.description campaign,
       g.id category_id, g.name category, t.id subcategory_id, t.name subcategory, m.date ddate, 
       if(p.deleted=1, 'deleted', if(z.cnt_ended>0, 'done', if(z.cnt_total>0, 'in progress', case p.status when 3 then 'draft' when 5 then 'pending' when 1 then 'open' else 'close' end))) status
  from fr_jobs p
  left join fr_combined_assignments z on z.job_id=p.id
  left join fr_combined_payments m on m.source_id=p.id 
  join subcategories t on t.id=p.subcategory_id
  join categories g on g.id=t.category_id
  left join users_campaigns uc on uc.user_id=p.owner_id
  left join campaigns c on c.id=uc.campaign_id;

/* Users activity view */
create or replace algorithm=temptable view all_activity as 
select d.owner_id user_id, count(distinct d.id) contests, 0 jobs, 0 in_contests, 0 in_jobs,
       0 entries, 0 applications, max(d.start_date) last_record, 0 total_earned, 0 total_spent
  from dt_projects d 
 group by d.owner_id
union
select j.owner_id user_id, 0 contests, count(distinct j.id) jobs, 0 in_contests, 0 in_jobs, 0 entries,
       0 applications, max(j.publish_date) last_record, 0 total_earned, 0 total_spent
  from fr_jobs j
 group by j.owner_id
union
select t.designer_id user_id, 0 jobs, 0 contests, count(distinct t.project_id) in_contests, 0 in_jobs,
       count(distinct t.id) entries, 0 applications, max(t.date) last_record, 0 total_earned, 0 total_spent
  from dt_entries t
 where t.deleted = 0
 group by t.designer_id
union
select cd.provider_id user_id, 0 jobs, 0 contests, 0 in_contests, count(distinct cd.job_id) in_jobs, 0 entries,
       count(distinct cd.id) applications, max(cd.activity_date) last_record, 0 total_earned, 0 total_spent
  from fr_candidates cd
 where cd.status in (1,2,3,5,7)
 group by cd.provider_id
union
select d.owner_id user_id, 0 jobs, 0 contests, 0 in_contests, 0 in_jobs, 0 entries, 0 applications,
       '1900-01-01' last_record, 0 total_earned, sum(p.amount) total_spent
  from payments p, dt_projects d
 where d.id = p.source_id and p.type = 6
 group by d.owner_id
union
select j.owner_id user_id, 0 jobs, 0 contests, 0 in_contests, 0 in_jobs, 0 entries, 0 applications,
       '1900-01-01' last_record, 0 total_earned, sum(p.amount) total_spent
  from payments p, fr_assignments a, fr_jobs j
 where a.id = p.source_id and p.type in (1,7) and a.job_id = j.id
 group by j.owner_id
union
select a.provider_id user_id, 0 jobs, 0 contests, 0 in_contests, 0 in_jobs, 0 entries, 0 applications,
       '1900-01-01' last_record, sum(p.amount) total_earned, 0 total_spent
  from payments p, fr_assignments a
 where p.source_id = a.id and p.type in (1,7)
 group by a.provider_id
union
select e.designer_id user_id, 0 jobs, 0 contests, 0 in_contests, 0 in_jobs, 0 entries, 0 applications,
       '1900-01-01' last_record, sum(p.amount) total_earned, 0 total_spent
  from payments p, dt_projects_winners w, dt_entries e
 where w.id = p.source_id and p.type = 5 and e.id = w.entry_id
 group by e.designer_id;

CREATE or replace ALGORITHM=TEMPTABLE  VIEW `user_activity` AS 
select `all_activity`.`user_id` AS `user_id`,sum(`all_activity`.`contests`) AS `contests`,sum(`all_activity`.`jobs`) AS `jobs`,sum(`all_activity`.`in_contests`) AS `in_contests`,
sum(`all_activity`.`in_jobs`) AS `in_jobs`,sum(`all_activity`.`applications`) AS `applications`,sum(`all_activity`.`entries`) AS `entries`,
max(`all_activity`.`last_record`) AS `last_record`,sum(`all_activity`.`total_earned`) AS `total_earned`,sum(`all_activity`.`total_spent`) AS `total_spent` 
from `all_activity` group by `all_activity`.`user_id`;


