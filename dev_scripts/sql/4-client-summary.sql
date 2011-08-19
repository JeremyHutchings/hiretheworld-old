/* Anthony, 08/18 */

/* Design contests summary views */
create or replace view dt_combined_prizes as select project_id, sum(amount) amount from dt_prizes group by project_id;
create or replace view dt_combined_payments as select source_id, sum(amount) amount from payments where type in (6,9) group by source_id;

/* Freelance summary views */ 
create or replace view fr_combined_payments as select a.job_id source_id, sum(p.amount) amount from payments p, fr_assignments a where p.type in (1,7) and p.source_id=a.id group by a.job_id;
create or replace view fr_combined_assignments as select job_id, sum(if(end_date is not null, 1, 0)) cnt_ended, count(id) cnt_total from fr_assignments group by job_id;

/* Finally, the client activity summary view */
create or replace view clients_summary as
select 2 site, p.id project_id, p.owner_id, z.amount budget, m.amount paid, c.id campaign_id, c.description campaign,
       g.id category_id, g.name category, t.id subcategory_id, t.name subcategory, p.start_date ddate,
       case p.status when 1 then 'draft' when 2 then 'open' when 3 then 'open' when 4 then 'done' else 'unknown' end status
  from dt_projects p
  left join dt_combined_prizes z on z.project_id=p.id
  left join dt_combined_payments m on m.source_id=p.id 
  join dt_project_types t on t.id=p.project_type_id
  join categories g on g.id=t.category_id
  left join users_campaigns uc on uc.user_id=p.owner_id
  left join campaigns c on c.id=uc.campaign_id
union
select 3 site, p.id project_id, p.owner_id, p.budget, m.amount paid, c.id campaign_id, c.description campaign,
       g.id category_id, g.name category, t.id subcategory_id, t.name subcategory, p.publish_date ddate, 
       if(p.deleted=1, 'deleted', if(z.cnt_ended>0, 'done', if(z.cnt_total>0, 'in progress', case p.status when 3 then 'draft' when 5 then 'draft' else 'open' end))) status
  from fr_jobs p
  left join fr_combined_assignments z on z.job_id=p.id
  left join fr_combined_payments m on m.source_id=p.id 
  join subcategories t on t.id=p.subcategory_id
  join categories g on g.id=t.category_id
  left join users_campaigns uc on uc.user_id=p.owner_id
  left join campaigns c on c.id=uc.campaign_id;
