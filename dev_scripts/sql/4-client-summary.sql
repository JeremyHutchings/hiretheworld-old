/* Anthony, 08/19 */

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
       if(p.deleted=1, 'deleted', if(z.cnt_ended>0, 'done', if(z.cnt_total>0, 'in progress', case p.status when 3 then 'draft' when 5 then 'draft' else 'open' end))) status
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
 where (t.deleted = 0)
 group by t.designer_id
union
select cd.provider_id user_id, 0 jobs, 0 contests, 0 in_contests, count(distinct cd.job_id) in_jobs, 0 entries,
       count(distinct cd.id) applications, max(cd.activity_date) last_record, 0 total_earned, 0 total_spent
  from fr_candidates cd
 where (cd.status in (1,2,3,5,7))
 group by cd.provider_id
union
select d.owner_id `user_id`,0 as `jobs`,0 as `contests`,0 as `in_contests`,0 as `in_jobs`,0 as `entries`,
0 as `applications`,'1900-01-01' as `last_record`,0 as `total_earned`,sum(`p`.`amount`) as `total_spent`
from (`payments` `p` join `dt_projects` `d`) where ((`d`.`id` = `p`.`source_id`) and (`p`.`type` = 6)) group by `d`.`owner_id`
union
select `j`.`owner_id` as `user_id`,0 as `jobs`,0 as `contests`,0 as `in_contests`,0 as `in_jobs`,0 as `entries`,
0 as `applications`,'1900-01-01' as `last_record`,0 as `total_earned`,sum(`p`.`amount`) as `total_spent`
from ((`payments` `p` join `fr_assignments` `a`) join `fr_jobs` `j`)
where ((`a`.`id` = `p`.`source_id`) and (`p`.`type` in (1,7)) and (`a`.`job_id` = `j`.`id`))
group by `j`.`owner_id`
union
select `a`.`provider_id` as `user_id`,0 as `jobs`,0 as `contests`,0 as `in_contests`, 0 as `in_jobs`,0 as `entries`,
0 as `applications`,'1900-01-01' as `last_record`,sum(`p`.`amount`) as `total_earned`,0 as `total_spent`
from (`payments` `p` join `fr_assignments` `a`) where ((`p`.`source_id` = `a`.`id`) and (`p`.`type` in (1,7)))
group by `a`.`provider_id`
union select `e`.`designer_id` as `user_id`,0 as `jobs`,0 as `contests`,0 as `in_contests`,0 as `in_jobs`,
0 as `entries`,0 as `applications`,'1900-01-01' as `last_record`,sum(`p`.`amount`) as `total_earned`,
0 as `total_spent` from ((`payments` `p` join `dt_projects_winners` `w`) join `dt_entries` `e`)
where ((`w`.`id` = `p`.`source_id`) and (`p`.`type` = 5) and (`e`.`id` = `w`.`entry_id`))
group by `e`.`designer_id`;

