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



/*
    Jared's Queries
*/


-- Choosing to be an employer (Starting a job or contest)
SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
1 AS "Is Employer",
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 3001

UNION ALL

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
1 AS "Is Employer",
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join dt_projects on system_log.object_key = dt_projects.id
inner join users on dt_projects.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.object_type = 2 AND system_log.message_type = 109
;

-- Choosing to be a Freelancer (Applying to a job or contest)
SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
1 AS "Is Freelancer",
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join users on system_log.object_key = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type IN (12065, 10106)
;

-- Creating a draft project

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.object_type = 3 AND system_log.message_type = 62
;

-- Job Going into Moderation

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.object_type = 3 AND system_log.message_type = 60
;

-- Job Getting Out of Moderation

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.object_type = 3 AND system_log.message_type = 61
;

-- Job Posting going Live on Site

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_jobs on system_log.object_key = fr_jobs.id
inner join users on fr_jobs.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.message_type = 3001
;

-- Creating a draft application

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

-- Submitting an application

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

-- Withdrew an application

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

-- Creating a draft contest

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join dt_projects on system_log.object_key = dt_projects.id
inner join users on dt_projects.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.object_type = 2 AND system_log.message_type = 108
GROUP BY system_log.object_key
;

-- Contest goes live on the site

SELECT
system_log.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(system_log.`modified`, 'America/Vancouver', 'UTC')) AS KM_TIME
FROM system_log
inner join fr_jobs on system_log.object_key = dt_projects.id
inner join users on dt_projects.owner_id = users.id
WHERE
users.exclude_from_analytics = 0 AND
system_log.id > $KM_LAST_RAN_FOR_THIS_QUERY AND
system_log.object_type = 2 AND system_log.message_type = 10
;

-- Message Sent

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

-- Assignment Starts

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

-- Workroom Message Sent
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

-- File Uploaded outside of Workroom by Employer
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

-- File Uploaded In Workroom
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

-- Job Completed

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
system_log.message_type = 31180
;