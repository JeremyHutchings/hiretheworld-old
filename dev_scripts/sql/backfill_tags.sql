insert into tags ( tag_name, tag_type, tag_url )
values ('contest-winner', 3, 'contest-winner');

insert into tag_links ( tag_id, project_id )
select tags.id, pi.spid
from portfolio_items pi
left join files f on f.id = pi.file_id
left join dt_entries e on e.spid = f.source_id
left join tags on 1=1
where e.is_winner = 1
and tags.tag_name = 'contest-winner'
;

insert into tags ( tag_name, tag_type, tag_url )
select niche_url, 2, niche_url
from mkt_metadata_niches;

insert into tag_links ( tag_id, project_id )
select t.id, pi.spid
from portfolio_items pi
join portfolio_sets ps on ps.id = pi.set_id
join mkt_metadata_all_niches n on n.mkt_metadata_source_id = ps.contest_id
join mkt_metadata_niches niches on niches.id = n.mkt_metadata_niche_id
join tags t on t.tag_url = niches.niche_url
;

