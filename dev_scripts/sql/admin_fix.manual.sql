CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `fr_combined_payments` AS
select
 if(a.id IS NOT NULL, a.job_id , p.project_job_id) source_id,
 sum( if(l.attr = 4, -1, 1) * l.debit ) amount,
 count(distinct l.transaction_id) as cnt
from
 ledger l
join projects p on p.project_id = l.project_id
join fr_assignments a on a.id = p.project_job_id
where l.project_id IS NOT NULL
 and l.credit = 0
 and l.status = 1
 and ((attr = 4 and l.project_id=l.x_project_id and l.user_id=l.x_user_id)
   or ((x_user_id is null or user_id!=x_user_id) and x_project_id is not null))
 and (attr & 32768 = 0)
 and p.project_type in (3,101)
 group by source_id;


CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `dt_combined_payments` AS
select
 p.project_job_id source_id,
 sum( if(l.attr = 4, -1, 1) * l.debit ) amount,
 count(distinct l.transaction_id) as cnt
from
 ledger l
join projects p on p.project_id = l.project_id
where l.project_id IS NOT NULL
 and l.credit = 0
 and l.status = 1
 and ((attr = 4 and l.project_id=l.x_project_id and l.user_id=l.x_user_id)
   or ((x_user_id is null or user_id!=x_user_id) and x_project_id is not null))
 and (attr & 32768 = 0)
 and p.project_type  = 2
 group by source_id;