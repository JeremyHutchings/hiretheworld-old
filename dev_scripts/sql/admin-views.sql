drop view if exists client_summary;

CREATE OR REPLACE VIEW fr_combined_assignments AS
select fr_assignments.job_id AS job_id,
			 sum(if((fr_assignments.end_date is null),1,0)) AS cnt_in_progress,
			 sum(if((fr_assignments.end_date is not null),1,0)) AS cnt_ended,
			 count(fr_assignments.id) AS cnt_total 
	from fr_assignments 
 group by fr_assignments.job_id;

CREATE OR REPLACE VIEW fr_combined_payments AS 
select a.job_id AS source_id,
			 sum(p.amount) AS amount,
			 count(distinct p.id) AS cnt 
	from (payments p join fr_assignments a) 
 where ((p.type in (1,7)) and (p.source_id = a.id)) 
 group by a.job_id;

CREATE OR REPLACE VIEW fr_combined_jobs AS 
select p.owner_id AS owner_id,
		   sum(p.budget) AS budget,
		   sum(m.amount) AS paid,
		   p.publish_date AS project_date,
			 count(distinct p.id) AS cnt_created,
			 sum(if((p.deleted = 1),1,0)) AS cnt_deleted,
			 sum(if(((p.deleted = 0) and (p.status = 4)),1,0)) AS cnt_open,
			 sum(if(((p.deleted = 0) and (p.status = 2)),1,0)) AS cnt_closed,
			 sum(if(((p.deleted = 0) and (z.cnt_total > 0)),1,0)) AS cnt_hired,
			 sum(if(((p.deleted = 0) and (z.cnt_ended > 0)),1,0)) AS cnt_finished
  from fr_jobs p 
  left join fr_combined_assignments z on z.job_id = p.id
  left join fr_combined_payments m on m.source_id = p.id
 group by p.owner_id;
