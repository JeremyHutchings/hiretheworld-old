/* Anthony, 11/24 */
rename table user_activity to user_activity_summary;

create or replace view user_activity as 
select d.owner_id as user_id, 'cl' as user_type, d.id as project_id, d.id as object_id, 2 as site, d.status as status, d.deleted as deleted
  from dt_projects d, dt_prizes p
 where d.id = p.project_id
 group by d.owner_id, d.id
 
union 
select j.owner_id as user_id, 'cl' as user_type, j.id as project_id, j.id as object_id, 3 as site, j.status as status, j.deleted as deleted
  from fr_jobs j

union 
select t.designer_id as user_id, 'pr' as user_type, t.project_id as project_id, t.id as object_id, 2 as site, 0 as status, t.deleted as deleted
  from dt_entries t
  left outer join dt_projects_winners w on w.entry_id = t.id

union 
select a.provider_id as user_id, 'pr' as user_type, a.job_id as project_id, a.id as object_id, 3 as site, if(end_date is null, 0, a.reason_id) as status, 0 as deleted
  from fr_assignments a;