CREATE  OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `dt_combined_payments` AS select
 p.project_job_id as source_id,
 sum(if(l.attr = 4, -1, 1)*l.debit) amount
 count(distinct l.transaction_id) AS cnt
from ledger l, projects p
where l.project_id IS NOT NULL
 and l.credit = 0
 and l.status = 1
 and p.project_id = l.project_id
 and ((attr = 4 and l.project_id=l.x_project_id and l.user_id=l.x_user_id)
   or ((x_user_id is null or user_id!=x_user_id) and x_project_id is not null))
 and (attr & 32768 = 0)
 and p.project_type in (2,4)
group by p.project_job_id;