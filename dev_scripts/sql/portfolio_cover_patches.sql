
update portfolio_sets ps 
join portfolio_items pi on pi.set_id = ps.id
join users u on u.id = pi.user_id
join files f on f.id = pi.file_id
join dt_entries on dt_entries.id = f.source_id
set ps.contest_id = dt_entries.project_id
;

update portfolio_sets ps
join portfolio_items pi on pi.set_id = ps.id
join files f on f.id = pi.file_id
join dt_entries on dt_entries.id = f.source_id
inner join dt_projects_winners w on w.entry_id = dt_entries.id
set ps.cover_item_id = pi.id
where w.prize_rank <> 0
;

insert into portfolio_sets (
  user_id,
  cover_item_id,
  title,
  description,
  url,
  featured,
  last_modified,
  sort_order
)
select
  user_id,
  id,
  title,
  description,
  url,
  featured,
  ddate,
  1
from `portfolio_items` pi
where pi.set_id is null
and pi.deleted <> 1
and file_id is not null
and (url not like '%hiretheworld%' or url is null)
and description not like 'The winning entry of the contest%'
;

