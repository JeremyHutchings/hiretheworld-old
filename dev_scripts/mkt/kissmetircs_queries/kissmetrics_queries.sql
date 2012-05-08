
SELECT 
  id AS KM_LAST_RAN,
  email AS KM_PERSON, 
  created_at AS KM_TIME
FROM users
WHERE
  id > $KM_LAST_RAN_FOR_THIS_QUERY
;

-- Entered a Contest (from DB)
select 
dt_entries.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(dt_entries.`date`, 'America/Vancouver', 'UTC')) as KM_TIME
from dt_entries
inner join users on dt_entries.designer_id = users.id
WHERE
  dt_entries.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

-- Applied to a Job (from DB)
select 
fr_candidates.id AS KM_LAST_RAN,
users.user_name AS KM_PERSON,
unix_timestamp(convert_tz(fr_candidates.activity_date, 'America/Vancouver', 'UTC')) as KM_TIME
from fr_candidates
inner join users on fr_candidates.provider_id = users.id
WHERE
  fr_candidates.id > $KM_LAST_RAN_FOR_THIS_QUERY
;