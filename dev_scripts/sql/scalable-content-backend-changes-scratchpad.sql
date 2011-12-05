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
skills.id,
skills.name,
skills.category_id,
count(*) as total_users,
user_id
FROM `htw`.`skills`
inner join users_skills on skills.id = users_skills.skill_id
where name like '%,%'
group by skills.id, skills.name, skills.category_id
order by total_users desc
;