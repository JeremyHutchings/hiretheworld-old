
update portfolio_sets ps 
join portfolio_items pi on pi.set_id = ps.id
join users u on u.id = pi.user_id
join files f on f.id = pi.file_id
join dt_entries on dt_entries.id = f.source_id
set ps.contest_id = dt_entries.project_id;

update portfolio_sets ps
join portfolio_items pi on pi.set_id = ps.id
join files f on f.id = pi.file_id
join dt_entries on dt_entries.id = f.source_id
inner join dt_projects_winners w on w.entry_id = dt_entries.id
set ps.cover_item_id = pi.id
where w.prize_rank <> 0
;