select categories.*,
(select count(*) from skills where skills.category_id = categories.id) as skills_in_category
from
categories
group by id, name, type, fr_ready
order by fr_ready desc;

select * from dt_project_types;

select * from subcategories;

select * from skills
-- where category_id = 25
where name like '%baz%'
;

select * from users_skills
where skill_id = 1355
;

select
skills.id as skill_id,
skills.name as skill_name,
skills.category_id,
(select count(*) from users_skills where users_skills.skill_id = skills.id) as total_users,
(select id from users_skills where users_skills.skill_id = skills.id limit 1) as first_or_only_user_id
from skills
where name like '% and %'
order by total_users desc
;

select
users_skills.*,
skills.name as skill_name
from users_skills
inner join skills on skills.id = users_skills.skill_id
where user_id = 1989;