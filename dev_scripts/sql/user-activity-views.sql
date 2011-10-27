/* Anthony, 10/26 */
CREATE OR REPLACE VIEW employers AS 
select owner_id user_id from fr_jobs group by owner_id
union
select owner_id user_id from dt_projects group by owner_id;

CREATE OR REPLACE VIEW contractors AS 
select designer_id user_id from dt_entries group by designer_id
union
select provider_id user_id from fr_candidates group by provider_id;


CREATE OR REPLACE VIEW all_activity AS 
select owner_id user_id, date(publish_date) date, count(distinct id) jobs, 0 contests, 0 applications, 0 entries from fr_jobs group by owner_id, publish_date
union
select owner_id user_id, date(start_date) date, 0 jobs, count(distinct id) contests, 0 applications, 0 entries from dt_projects group by owner_id, start_date
union
select designer_id user_id, date(date) date, 0 jobs, 0 contests, 0 applications, count(distinct id) entries from dt_entries group by designer_id, date
union
select provider_id user_id, date(activity_date) date, 0 jobs, 0 contests, count(distinct id) applications, 0 entries from fr_candidates group by provider_id, activity_date;

CREATE OR REPLACE VIEW user_activity_history AS 
select z.user_id, z.date, sum(jobs) jobs, sum(contests) contests, sum(applications) applications, sum(entries) entries from all_activity z group by z.user_id, z.date;

CREATE OR REPLACE VIEW user_activity AS 
select z.user_id, sum(jobs) jobs, sum(contests) contests, sum(applications) applications, sum(entries) entries, max(date) last_record from all_activity z group by z.user_id;

CREATE OR REPLACE VIEW all_financial_activity AS 
select d.owner_id AS user_id, 0 total_earned, sum(p.amount) AS total_spent 
from (payments p join dt_projects d)
where ((d.id = p.source_id) and (p.type = 6)) 
group by d.owner_id 
union 
select j.owner_id AS user_id, 0 total_earned, sum(p.amount) AS total_spent 
from ((payments p join fr_assignments a) join fr_jobs j) 
where ((a.id = p.source_id) and (p.type in (1,7)) and (a.job_id = j.id)) 
group by j.owner_id 
union 
select a.provider_id user_id, sum(p.amount) AS total_earned, 0 AS total_spent 
from (payments p join fr_assignments a) 
where ((p.source_id = a.id) and (p.type in (1,7))) 
group by a.provider_id 
union 
select e.designer_id user_id, sum(p.amount) AS total_earned, 0 AS total_spent 
from ((payments p join dt_projects_winners w) join dt_entries e) 
where ((w.id = p.source_id) and (p.type = 5) and (e.id = w.entry_id)) 
group by e.designer_id;

CREATE OR REPLACE VIEW user_financial_activity AS 
select user_id, sum(total_earned) total_earned, sum(total_spent) total_spent from all_financial_activity group by user_id;