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
-- id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0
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

-- Event Name: Applied to a Job (from DB)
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



/*
    Jared's Queries
*/


-- Choosing to be an employer (Starting a job or contest)
select KM_LAST_RAN, KM_PERSON, `Is Employer`, KM_TIME from
(
  SELECT
  system_log.id AS KM_LAST_RAN,
  users.user_name AS KM_PERSON,
  1 AS `Is Employer`,
  unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
  FROM system_log
  inner join fr_jobs on system_log.object_key = fr_jobs.id
  inner join users on fr_jobs.owner_id = users.id
  WHERE
  users.exclude_from_analytics = 0 AND
  -- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
  system_log.message_type = 3001

  UNION ALL

  SELECT
  system_log.id AS KM_LAST_RAN,
  users.user_name AS KM_PERSON,
  1 AS `Is Employer`,
  unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
  FROM system_log
  inner join dt_projects on system_log.object_key = dt_projects.id
  inner join users on dt_projects.owner_id = users.id
  WHERE
  users.exclude_from_analytics = 0 AND
  -- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
  system_log.object_type = 2 AND system_log.message_type = 10
  GROUP BY dt_projects.id
) as a
;

-- Choosing to be a Freelancer (Applying to a job or contest)
SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
1 AS `Is Freelancer`,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type IN (12065, 10106)
;

-- Event Name: Created a Draft Project

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
WHERE
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.object_type = 3 AND system_log.message_type = 62
;

-- Event Name: Job into Moderation

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME,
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
END as 'Payment Type',
fr_jobs.id as 'fr_jobs.id'
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
inner join skills_and_subcategories on fr_jobs.subcategory_id = skills_and_subcategories.id and skills_and_subcategories.is_subcategory = 1
inner join categories on skills_and_subcategories.category_id = categories.id
inner join budget_types on fr_jobs.budget_type_id = budget_types.id
WHERE
-- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.object_type = 3 AND system_log.message_type = 60
;

-- Event Name: Job Passed Moderation

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME,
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
END as 'Payment Type',
fr_jobs.id as 'fr_jobs.id'
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
inner join skills_and_subcategories on fr_jobs.subcategory_id = skills_and_subcategories.id and skills_and_subcategories.is_subcategory = 1
inner join categories on skills_and_subcategories.category_id = categories.id
inner join budget_types on fr_jobs.budget_type_id = budget_types.id
WHERE
-- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.object_type = 3 AND system_log.message_type = 61
;

-- Event Name: Job Posting went Live

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME,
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
END as 'Payment Type',
fr_jobs.id as 'fr_jobs.id'
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
inner join skills_and_subcategories on fr_jobs.subcategory_id = skills_and_subcategories.id and skills_and_subcategories.is_subcategory = 1
inner join categories on skills_and_subcategories.category_id = categories.id
inner join budget_types on fr_jobs.budget_type_id = budget_types.id
WHERE
-- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.message_type = 3001
;

-- Event Name: Created a Draft Application

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 12064
;

-- Event Name: Submitted an Application

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 12065
;

-- Event Name: Withdrew an Application

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 12066
;

-- Event Name: Created a Draft Contest

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME,
dt_project_types.name as 'Contest Type'
FROM system_log
inner join dt_projects on system_log.object_key = dt_projects.id
inner join users on dt_projects.owner_id = users.id
inner join dt_project_types on dt_projects.project_type_id = dt_project_types.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.object_type = 2 AND system_log.message_type = 108
GROUP BY system_log.object_key
;

-- Event Name: Contest Went Live

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME,
dt_project_types.name as 'Contest Type'
FROM system_log
inner join dt_projects on system_log.object_key = dt_projects.id
inner join users on dt_projects.owner_id = users.id
inner join dt_project_types on dt_projects.project_type_id = dt_project_types.id
WHERE
users.exclude_from_analytics = 0 AND
-- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.object_type = 2 AND system_log.message_type = 10
GROUP BY dt_projects.id
;

-- Event Name: Message Sent During Negotiation

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join comments on system_log.object_key = comments.id
inner join users on comments.user_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 70140
;

-- Event Name: Assignment Started

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_assignments on system_log.object_key = fr_assignments.id
inner join fr_candidates on fr_assignments.application_id = fr_candidates.id
inner join users on fr_candidates.provider_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 31160
;

-- Event Name: Workroom Message Sent
SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join comments on system_log.object_key = comments.id
inner join users on comments.user_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 70170
;

-- Event Name: Uploaded File Outside Workroom
SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join comments on system_log.object_key = comments.id
inner join users on comments.user_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 70150
;

-- Event Name: Uploaded File Inside Workroom
SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join comments on system_log.object_key = comments.id
inner join users on comments.user_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 70160
;

-- Event Name: Freelance Project Completed

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_assignments on system_log.object_key = fr_assignments.id
inner join fr_candidates on fr_assignments.application_id = fr_candidates.id
inner join users on fr_candidates.provider_id = users.id
WHERE
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.message_type = 31180
;

-- Event Name: Employer Receives Application

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.message_type = 12067
;

-- Event Name: Employer Hires A Freelancer

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.message_type = 12301
;

-- Event Name: Employer Sends A Counteroffer

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.message_type = 12300
;


-- Event Name: Campaign Code
SELECT
users_campaigns.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
campaigns.code AS Campaign,
unix_timestamp(convert_tz(users_campaigns.date_added, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM users_campaigns
inner join users on users_campaigns.user_id = users.id
inner join campaigns on users_campaigns.campaign_id = campaigns.id
WHERE
-- users_campaigns.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0
;

-- Event Name: Campaign Code: Wordpress
SELECT
users_campaigns.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
campaigns.code AS Campaign,
unix_timestamp(convert_tz(users_campaigns.date_added, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM users_campaigns
inner join users on users_campaigns.user_id = users.id
inner join campaigns on users_campaigns.campaign_id = campaigns.id
WHERE
-- users_campaigns.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
campaigns.code = 'word' AND
users.exclude_from_analytics = 0
;

/*

  Back to Dunc, extra meta events

*/

-- Event Name: Chose their Destiny

-- Doing one of these three things makes you 'Activated'
select KM_LAST_RAN, KM_PERSON, KM_TIME, Destiny from
(
-- Choosing to be an employer (Starting a job or contest)
SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME,
'Employer' as Destiny
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
-- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 3001

UNION ALL

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME,
'Employer' as Destiny
FROM system_log
inner join dt_projects on system_log.object_key = dt_projects.id
inner join users on dt_projects.owner_id = users.id
WHERE
-- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.object_type = 2 AND system_log.message_type = 10
GROUP BY dt_projects.id

UNION ALL

-- Choosing to be a Freelancer (Applying to a job or contest)
SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME,
'Freelancer' as Destiny
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
-- system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
system_log.message_type IN (12065, 10106)
) as a
;



-- Event Name: Social Action: Shared
SELECT
social_clicks.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(social_clicks.created, 'America/Vancouver', 'UTC')) AS KM_TIME,
CASE social_clicks.page
  WHEN 1 THEN 'Profile'
  WHEN 2 THEN 'Design Contest'
  WHEN 3 THEN 'Project'
  WHEN 4 THEN 'Design Contest Entry'
  WHEN 5 THEN 'Blog Article'
  WHEN 6 THEN 'Referral'
  WHEN 7 THEN 'Design Jury'
  ELSE 'Unknown'
END as 'Shared Thing',
social_clicks.ref as 'Shared From',
CASE social_clicks.type
  WHEN 1 THEN 'Facebook'
  WHEN 2 THEN 'Google+'
  WHEN 3 THEN 'Twitter'
  WHEN 4 THEN 'LinkedIn'
  ELSE 'Unknown'
END as 'Shared On'
FROM social_clicks
inner join users on social_clicks.clicker_id = users.id
WHERE
-- social_clicks.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
social_clicks.deleted = 0 AND
social_clicks.clicker_id is not null
;

-- Event Name: Social Action: Google +1
SELECT
social_clicks.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(social_clicks.created, 'America/Vancouver', 'UTC')) AS KM_TIME,
CASE social_clicks.page
  WHEN 1 THEN 'Profile'
  WHEN 2 THEN 'Design Contest'
  WHEN 3 THEN 'Project'
  WHEN 4 THEN 'Design Contest Entry'
  WHEN 5 THEN 'Blog Article'
  WHEN 6 THEN 'Referral'
  WHEN 7 THEN 'Design Jury'
  ELSE 'Unknown'
END as 'Shared Thing',
social_clicks.ref as 'Shared From',
CASE social_clicks.type
  WHEN 1 THEN 'Facebook'
  WHEN 2 THEN 'Google+'
  WHEN 3 THEN 'Twitter'
  WHEN 4 THEN 'LinkedIn'
  ELSE 'Unknown'
END as 'Shared On'
FROM social_clicks
inner join users on social_clicks.clicker_id = users.id
WHERE
-- social_clicks.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
social_clicks.deleted = 0 AND
social_clicks.clicker_id is not null AND
social_clicks.type = 2
;

-- Event Name: Social Action: Facebook Like
SELECT
social_clicks.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(social_clicks.created, 'America/Vancouver', 'UTC')) AS KM_TIME,
CASE social_clicks.page
  WHEN 1 THEN 'Profile'
  WHEN 2 THEN 'Design Contest'
  WHEN 3 THEN 'Project'
  WHEN 4 THEN 'Design Contest Entry'
  WHEN 5 THEN 'Blog Article'
  WHEN 6 THEN 'Referral'
  WHEN 7 THEN 'Design Jury'
  ELSE 'Unknown'
END as 'Shared Thing',
social_clicks.ref as 'Shared From',
CASE social_clicks.type
  WHEN 1 THEN 'Facebook'
  WHEN 2 THEN 'Google+'
  WHEN 3 THEN 'Twitter'
  WHEN 4 THEN 'LinkedIn'
  ELSE 'Unknown'
END as 'Shared On'
FROM social_clicks
inner join users on social_clicks.clicker_id = users.id
WHERE
-- social_clicks.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
social_clicks.deleted = 0 AND
social_clicks.clicker_id is not null AND
social_clicks.type = 1
;

-- Event Name: Social Action: Tweet
SELECT
social_clicks.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(social_clicks.created, 'America/Vancouver', 'UTC')) AS KM_TIME,
CASE social_clicks.page
  WHEN 1 THEN 'Profile'
  WHEN 2 THEN 'Design Contest'
  WHEN 3 THEN 'Project'
  WHEN 4 THEN 'Design Contest Entry'
  WHEN 5 THEN 'Blog Article'
  WHEN 6 THEN 'Referral'
  WHEN 7 THEN 'Design Jury'
  ELSE 'Unknown'
END as 'Shared Thing',
social_clicks.ref as 'Shared From',
CASE social_clicks.type
  WHEN 1 THEN 'Facebook'
  WHEN 2 THEN 'Google+'
  WHEN 3 THEN 'Twitter'
  WHEN 4 THEN 'LinkedIn'
  ELSE 'Unknown'
END as 'Shared On'
FROM social_clicks
inner join users on social_clicks.clicker_id = users.id
WHERE
-- social_clicks.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
social_clicks.deleted = 0 AND
social_clicks.clicker_id is not null AND
social_clicks.type = 3
;

-- Event Name: Social Action: LinkedIn Share
SELECT
social_clicks.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(social_clicks.created, 'America/Vancouver', 'UTC')) AS KM_TIME,
CASE social_clicks.page
  WHEN 1 THEN 'Profile'
  WHEN 2 THEN 'Design Contest'
  WHEN 3 THEN 'Project'
  WHEN 4 THEN 'Design Contest Entry'
  WHEN 5 THEN 'Blog Article'
  WHEN 6 THEN 'Referral'
  WHEN 7 THEN 'Design Jury'
  ELSE 'Unknown'
END as 'Shared Thing',
social_clicks.ref as 'Shared From',
CASE social_clicks.type
  WHEN 1 THEN 'Facebook'
  WHEN 2 THEN 'Google+'
  WHEN 3 THEN 'Twitter'
  WHEN 4 THEN 'LinkedIn'
  ELSE 'Unknown'
END as 'Shared On'
FROM social_clicks
inner join users on social_clicks.clicker_id = users.id
WHERE
-- social_clicks.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
users.exclude_from_analytics = 0 AND
social_clicks.deleted = 0 AND
social_clicks.clicker_id is not null AND
social_clicks.type = 4
;