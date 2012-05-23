/* 

    Queries Currently Being Used

*/

-- Event Name: Users Signed Up (from DB)
SELECT
id AS KM_LAST_RAN,
user_name AS KM_PERSON,
unix_timestamp(convert_tz(registration_date, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM users
WHERE
id > $KM_LAST_RAN_FOR_THIS_QUERY
;

-- Event Name: Entered a Contest (from DB)
select 
dt_entries.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(dt_entries.`date`, 'America/Vancouver', 'UTC')) as KM_TIME
from dt_entries
inner join users on dt_entries.designer_id = users.id
WHERE
  dt_entries.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

-- Event Name: Applied to a Job (from DB)
select 
fr_candidates.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(fr_candidates.activity_date, 'America/Vancouver', 'UTC')) as KM_TIME
from fr_candidates
inner join users on fr_candidates.provider_id = users.id
WHERE
  fr_candidates.id > $KM_LAST_RAN_FOR_THIS_QUERY
;


-- Event Name




/*

    Queries in development

*/

-- money in
select * from ledger
where payment_method_id is not null
and status = 1
and x_user_id is null
and (project_id is null and x_project_id is null)
;

-- contests
select id, transaction_id, modified, user_id, type, debit
from ledger
inner join projects on ledger.project_id = projects.project_id and projects.project_type = 2
where 
user_id is not null
and type in (16, 32, 1024, 1040, 1056)
and attr & 32768 = 0
and status = 1
and x_user_id is null
and debit > 0
and (ledger.project_id is not null and x_project_id is not null)
-- and user_id = 603
-- group by user_id, type
;

-- jobs
select * from ledger
inner join projects on ledger.project_id = projects.project_id and projects.project_type = 101
where
status = 1
and user_id is not null and x_user_id is null
and ledger.project_id is not null and x_project_id is not null
and type in (1024)
-- and project_id = 4111
;
select * from ledger
inner join projects on ledger.project_id = projects.project_id and projects.project_type = 3
where
status = 1
and user_id is not null and x_user_id is null
and ledger.project_id is not null and x_project_id is not null
and type in (1024)
-- and project_id = 4111
;



select * from 
(
SELECT
id AS KM_LAST_RAN,
user_name AS KM_PERSON,
(select count(*) from contractors where users.id = contractors.user_id) as 'Is Freelancer',
(select count(*) from employers where users.id = employers.user_id) as 'Is Employer',
unix_timestamp(convert_tz(registration_date, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM users
) as a
where `Is Freelancer` = 1 and `Is Employer` = 1
-- where goes here
;
