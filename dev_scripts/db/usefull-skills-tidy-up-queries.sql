-- Broad numbers
select 
(select count(*) from skills where category_id is not null) as skills_in_categories,
(select count(*) from skills where category_id is null) as skills_not_categories,
count(*) as total_number_of_skills
from skills;

select * from skills;

/*****************************************************

  Get an overview of Categories:
    What categories we've got and how many skills
    and peole 'belong' to each category.

*****************************************************/
select categories.*,
(select count(*) from skills where skills.category_id = categories.id) as skills_in_category,
(select count(*) from users_skills where users_skills.skill_id in 
    (select id from skills where skills.category_id = categories.id)
) as users_skills_in_category
from
categories
-- where
-- type = 1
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
where skill_id = 1461
;

-- New skills
select * from skills
where id > (select max(id) - 500 from skills)
and category_id is null
;

/*****************************************************

  See all orphanded records.

*****************************************************/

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

/*****************************************************

  Use this to find skills that need attention.
  It tells you how many people and jobs reference the
  skill, therefore how important it is to fix.

  Try searching for people who've entered multiple skills
  as one skill. These tend to look like this:

    'Infosphere Datastage, Unix, PL/SQL, HTML'
    'Logo/ Branding using Adobe Illustrator'
    'Logo Design and Branding'
    'Logo Design(brand identity)'
    'Logo/ Branding using Adobe Illustrator'

  So try putting these into the where clause:
  , / and & ( using etc

*****************************************************/

/*****************************************************

  Bonus: If you run this without the where clause, 
  it'll give you a really nice overview of skills:
  which ones are/aren't in categories, how many people
  and jobs use each skill, etc...

  NB: Running it without a where clause takes a while,
  but it's worth it ;) If someone wants to rewrite this
  using joins rather than subqueries, be my guest.

*****************************************************/
select
skills.id as skill_id,
skills.name as skill_name,
skills.category_id,
skills.is_subcategory,
(select count(*) from users_skills where users_skills.skill_id = skills.id) as total_users,
(select user_id from users_skills where users_skills.skill_id = skills.id limit 1) as first_or_only_user_id,
(select count(*) from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id) as total_jobs,
(select job_id from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id limit 1) as first_or_only_job_id,
fr_ready
from skills_and_subcategories as skills
where 
is_subcategory = 1
-- name like '%seo%'
-- name like '%web%'
-- or name like '%spanish%'
-- or name like '%write%'
order by total_users desc
;


select *,
(select name from skills where users_skills.skill_id = skills.id) as skill_name
from users_skills
where
description like '%arab%'
;


/*****************************************************

  This returns all of a users users_skills records,
  along with the skill name. If you find a user with a
  bogus skill above, they probably have more like it.

  Use this to see their other skills.

*****************************************************/
select
users_skills.*,
skills.name as skill_name
from users_skills
inner join skills on skills.id = users_skills.skill_id
where user_id = 5791;