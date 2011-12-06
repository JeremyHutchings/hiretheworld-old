select categories.*,
(select count(*) from skills where skills.category_id = categories.id) as skills_in_category
from
categories
group by id, name, type, fr_ready
order by fr_ready desc;

select * from dt_project_types;

select * from subcategories;

select * from skills
where category_id = 5
;

SELECT
skills.id as skill_id,
skills.name as skill_name,
skills.category_id,
count(*) as total_users,
user_id
FROM `htw`.`skills`
inner join users_skills on skills.id = users_skills.skill_id
where name like '%java%'
group by skills.id, skills.name, skills.category_id
order by user_id, total_users desc
;

select
users_skills.*,
skills.name as skill_name
from users_skills
inner join skills on skills.id = users_skills.skill_id
where user_id = 6409;