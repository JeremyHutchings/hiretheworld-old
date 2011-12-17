select count(*) from skills;
select * from skills;

select categories.*,
(select count(*) from skills where skills.category_id = categories.id) as skills_in_category,
(select count(*) from users_skills where users_skills.skill_id in 
    (select id from skills where skills.category_id = categories.id)
) as users_skills_in_category
from
categories
where type = 1
group by id, name, type, fr_ready
order by type, fr_ready desc, skills_in_category desc
;

select * from fr_jobs_skills
where skill_id in (1645)
;

select * from subcategories;

select * from skills
-- where category_id = 3
where name like '%trans%'
;

select * from users_skills
where skill_id = 1107
;

select * from skills
where id = 29
;

-- Orphan skills, with no matching records in user_skills or fr_jobs_skills (before: 195, after: 37)
select * from skills where 
id not in (select skill_id from users_skills)
and
id not in (select skill_id from fr_jobs_skills)
;
-- Orphan user_skills, with no matching skills record (before: 588, after: 25)
select * from users_skills where 
skill_id not in (select id from skills)
;
-- Orphan fr_jobs_skills, with no matching skills record (before: 0, after: 0)
select * from fr_jobs_skills where 
skill_id not in (select id from skills)
;
-- Orphan user_skills, with no matching users record (before: 6, after: 0)
select * from users_skills where 
user_id not in (select id from users)
;


select
skills.id as skill_id,
skills.name as skill_name,
skills.category_id,
(select count(*) from users_skills where users_skills.skill_id = skills.id) as total_users,
(select user_id from users_skills where users_skills.skill_id = skills.id limit 1) as first_or_only_user_id,
(select count(*) from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id) as total_jobs,
(select job_id from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id limit 1) as first_or_only_job_id
from skills
where name like '%trans%'
-- or name like '%blog%'
order by total_users desc
;

select
users_skills.*,
skills.name as skill_name
from users_skills
inner join skills on skills.id = users_skills.skill_id
where user_id = 5791;