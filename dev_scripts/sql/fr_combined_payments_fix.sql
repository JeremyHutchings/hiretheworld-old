CREATE  OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `fr_combined_payments` AS
select
if((`a`.`id` is not null),`a`.`job_id`,`p`.`project_job_id`) AS `source_id`,
sum((if((`l`.`attr` = 4),-(1),1) * `l`.`debit`)) AS `amount`,
count(distinct `l`.`transaction_id`) AS `cnt` from
(`ledger` `l` join (`projects` `p` left join `fr_assignments` `a` on((`a`.`id` = `p`.`project_job_id`))))
where ((`l`.`project_id` is not null)
	and (`l`.`credit` = 0)
	and (`l`.`status` = 1)
	and (`p`.`project_id` = `l`.`project_id`)
	and (((`l`.`attr` = 4)
	and (`l`.`project_id` = `l`.`x_project_id`)
	and (`l`.`user_id` = `l`.`x_user_id`)) or ((isnull(`l`.`x_user_id`) or (`l`.`user_id` <> `l`.`x_user_id`))
	and (`l`.`x_project_id` is not null))) and ((`l`.`attr` & 32768) = 0))
group by if((`a`.`id` is not null),`a`.`job_id`,`p`.`project_job_id`);
