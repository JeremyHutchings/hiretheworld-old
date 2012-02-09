/* Anthony, 02/07 */
alter table dt_entries add winner_rank tinyint not null default 0;
alter table dt_entries add is_winner tinyint not null default 0;

drop table if exists tmp_winners2;
create table tmp_winners2 as select project_id, count(distinct designer_id)+1 rank from dt_entries t group by project_id;
create index tw2_idx on tmp_winners2(project_id);
update dt_entries set winner_rank=(select rank from tmp_winners2 where tmp_winners2.project_id=dt_entries.project_id);
drop table tmp_winners2;

drop table if exists tmp_winners;
set @num := 0; set @project_id := 0; 
create table tmp_winners as 
select u.project_id, u.entry_id, u.designer_id, u.rownum from (select project_id, entry_id, designer_id, rank, @num := if(@project_id = project_id, @num+1, 1) rownum, @project_id := project_id nothing from
 (select e1.project_id, e1.designer_id, max(e1.id) entry_id, e1.rating+if(w1.id is null, 0, 5/w1.prize_rank) rank
  from dt_entries e1
  left join dt_projects_winners w1 on w1.entry_id = e1.id and w1.project_id = e1.project_id
 where e1.deleted=0 and e1.withdrawn=0
   and e1.rating+if(w1.id is null, 0, 5/w1.prize_rank) in
      (select max(e2.rating+if(w2.id is null, 0, 5/w2.prize_rank))
   	     from dt_entries e2
      	 left join dt_projects_winners w2 on w2.entry_id = e2.id and w2.project_id = e2.project_id
       	where e1.project_id = e2.project_id and e1.designer_id = e2.designer_id and ifnull(w1.id,0)=ifnull(w2.id, 0) and e2.deleted=0 and e2.withdrawn=0) 

      group by e1.project_id, e1.designer_id, e1.rating+if(w1.id is null, 0, 5/w1.prize_rank) ) f
      order by project_id, rank desc) u;

create index tw_idx on tmp_winners(entry_id);

 update dt_entries 
	  set winner_rank = (select w2.rownum from tmp_winners w2 where dt_entries.id=w2.entry_id)
	where exists (select * from tmp_winners w2 where dt_entries.id=w2.entry_id);

 update dt_entries 
	  set is_winner = 1
	where exists (select * from dt_projects_winners where dt_entries.id=dt_projects_winners.entry_id);

drop table tmp_winners;