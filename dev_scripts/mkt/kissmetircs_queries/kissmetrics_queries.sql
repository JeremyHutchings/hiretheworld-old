/* 

    Queries Currently Being Used

*/

-- Event Name: Signed Up
SELECT
id AS KM_LAST_RAN,
user_name AS KM_PERSON,
unix_timestamp(convert_tz(registration_date, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM users
WHERE
id > $KM_LAST_RAN_FOR_THIS_QUERY
AND users.exclude_from_analytics = 0
;

-- Event Name: Employer or Freelancer Chosen
SELECT
id AS KM_LAST_RAN,
user_name AS KM_PERSON,
(select count(*) from contractors where users.id = contractors.user_id) as 'Is Freelancer',
(select count(*) from employers where users.id = employers.user_id) as 'Is Employer',
unix_timestamp(convert_tz(registration_date, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM users
WHERE
id > $KM_LAST_RAN_FOR_THIS_QUERY
AND users.exclude_from_analytics = 0
;

-- Event Name: Entered a Contest
select 
dt_entries.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(dt_entries.`date`, 'America/Vancouver', 'UTC')) as KM_TIME
from dt_entries
inner join users on dt_entries.designer_id = users.id
WHERE
  dt_entries.id > $KM_LAST_RAN_FOR_THIS_QUERY
  AND users.exclude_from_analytics = 0
;

-- Event Name: Applied to a Job
select 
fr_candidates.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(fr_candidates.activity_date, 'America/Vancouver', 'UTC')) as KM_TIME
from fr_candidates
inner join users on fr_candidates.provider_id = users.id
WHERE
  fr_candidates.id > $KM_LAST_RAN_FOR_THIS_QUERY
  AND users.exclude_from_analytics = 0
;


-- Event Name: Created a Draft Contest
select 
dt_projects.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
dt_project_types.name as 'Contest Type',
unix_timestamp(convert_tz(saved, 'America/Vancouver', 'UTC')) as KM_TIME
from dt_projects
inner join users on dt_projects.owner_id = users.id
inner join dt_project_types on dt_projects.project_type_id = dt_project_types.id
where
  start_date is null
  and saved > 0
  and users.exclude_from_analytics = 0
  and dt_projects.id > $KM_LAST_RAN_FOR_THIS_QUERY
-- draft = 1 and status = 1
;


-- Event Name: Created a Draft Project
select 
fr_jobs.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(last_change_date, 'America/Vancouver', 'UTC')) as KM_TIME,
CASE ifnull(hire_me_user_to_invite, -1)
  WHEN -1 THEN 'Post a Project'
  ELSE 'Hire Me'
END as 'Project Creation Method',
categories.name as 'Project Category',
budget_types.name as 'Budget Type',
CASE fr_jobs.type
  WHEN 'f' THEN 'Fixed'
  WHEN 'h' THEN 'Hourly'
  WHEN 'p' THEN 'Per Unit'
  ELSE 'Unknown'
END as 'Payment Type'
from fr_jobs
inner join users on fr_jobs.owner_id = users.id
inner join skills_and_subcategories on fr_jobs.subcategory_id = skills_and_subcategories.id and skills_and_subcategories.is_subcategory = 1
inner join categories on skills_and_subcategories.category_id = categories.id
inner join budget_types on fr_jobs.budget_type_id = budget_types.id
where
  fr_jobs.start_date is null
  and users.exclude_from_analytics = 0
  and fr_jobs.status = 1
  and fr_jobs.deleted = 0
  -- and fr_jobs.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

-- Event Name: Project In Moderation
select 
fr_jobs.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(last_change_date, 'America/Vancouver', 'UTC')) as KM_TIME,
CASE ifnull(hire_me_user_to_invite, -1)
  WHEN -1 THEN 'Post a Project'
  ELSE 'Hire Me'
END as 'Project Creation Method',
categories.name as 'Project Category',
budget_types.name as 'Budget Type',
CASE fr_jobs.type
  WHEN 'f' THEN 'Fixed'
  WHEN 'h' THEN 'Hourly'
  WHEN 'p' THEN 'Per Unit'
  ELSE 'Unknown'
END as 'Payment Type'
from fr_jobs
inner join users on fr_jobs.owner_id = users.id
inner join skills_and_subcategories on fr_jobs.subcategory_id = skills_and_subcategories.id and skills_and_subcategories.is_subcategory = 1
inner join categories on skills_and_subcategories.category_id = categories.id
inner join budget_types on fr_jobs.budget_type_id = budget_types.id
where
  fr_jobs.start_date is null
  and users.exclude_from_analytics = 0
  and fr_jobs.status = 3
  and fr_jobs.deleted = 1
  -- and fr_jobs.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

-- Event Name: Project Published
select 
fr_jobs.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(last_change_date, 'America/Vancouver', 'UTC')) as KM_TIME,
CASE ifnull(hire_me_user_to_invite, -1)
  WHEN -1 THEN 'Post a Project'
  ELSE 'Hire Me'
END as 'Project Creation Method',
categories.name as 'Project Category',
budget_types.name as 'Budget Type',
CASE fr_jobs.type
  WHEN 'f' THEN 'Fixed'
  WHEN 'h' THEN 'Hourly'
  WHEN 'p' THEN 'Per Unit'
  ELSE 'Unknown'
END as 'Payment Type'
from fr_jobs
inner join users on fr_jobs.owner_id = users.id
inner join skills_and_subcategories on fr_jobs.subcategory_id = skills_and_subcategories.id and skills_and_subcategories.is_subcategory = 1
inner join categories on skills_and_subcategories.category_id = categories.id
inner join budget_types on fr_jobs.budget_type_id = budget_types.id
where
  fr_jobs.publish_date is not null
  and users.exclude_from_analytics = 0
  and fr_jobs.status in (2,4)
  and fr_jobs.deleted = 1
  -- and fr_jobs.id > $KM_LAST_RAN_FOR_THIS_QUERY
;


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

select * from invoices
limit 100;





