/* Anthony, 02/07 */
alter table dt_entries add winner_rank tinyint not null default 0;

create table tmp_winners as 
select e1.rating+if(w1.id is null, 0, 1/w1.prize_rank) integrated_rating, max(e1.id)
  from dt_entries e1
  left join dt_projects_winners w1 on w1.entry_id = e1.id
 where u.id = e1.designer_id and e1.project_id=578 and e1.deleted=0 and e1.withdrawn=0

   and e1.rating+if(w1.id is null, 0, 1/w1.prize_rank) in 
   (select max(e2.rating+if(w2.id is null, 0, 1/w2.prize_rank)) 
      from dt_entries e2
      left join dt_projects_winners w2 on w2.entry_id = e2.id
     where e1.project_id = e2.project_id and e1.designer_id = e2.designer_id)
     
group by e1.rating+if(w1.id is null, 0, 1/w1.prize_rank);