-- Broad numbers
SELECT 
COUNT(*) AS total_number_of_skills,
(SELECT COUNT(*) FROM skills_and_subcategories WHERE category_id IS NOT NULL) AS skills_in_categories,
(SELECT COUNT(*) FROM skills_and_subcategories WHERE category_id IS NULL) AS skills_not_in_categories,
(select avg((select count(*) from users_skills where users_skills.skill_id = skills_and_subcategories.id)) from skills_and_subcategories) as avg_people_per_skill,
(select avg((select count(*) from users_skills where users_skills.user_id = users.id)) from users) as avg_skills_per_person,
(select count(*) from users where id in (select user_id from users_skills)) as people_with_skills,
(select count(*) from users where id not in (select user_id from users_skills)) as people_without_skills,
(((select count(*) from users where id in (select user_id from users_skills)) / (select count(*) from users where id not in (select user_id from users_skills))) * 100) as precent_people_with_skills
FROM skills_and_subcategories;

SELECT * FROM skills;

SELECT * FROM
(
SELECT
id, user_name,
(SELECT COUNT(*) FROM htw.users_skills JOIN htw.skills_and_subcategories AS skills ON htw.users_skills.skill_id = skills.id WHERE htw.users_skills.user_id = htw.users.id) AS skillsBefore,
(SELECT COUNT(*) FROM htw_after.users_skills WHERE htw_after.users_skills.user_id = htw.users.id) AS skillsAfter
FROM htw.users
) AS a
WHERE a.skillsBefore != a.skillsAfter
ORDER BY (a.skillsBefore-a.skillsAfter) DESC;

/*****************************************************

  Get an overview of Categories:
    What categories we've got and how many skills
    and peole 'belong' to each category.

*****************************************************/
SELECT categories.*,
(SELECT COUNT(*) FROM skills WHERE skills.category_id = categories.id) AS skills_in_category,
(SELECT COUNT(*) FROM users_skills WHERE users_skills.skill_id IN 
    (SELECT id FROM skills WHERE skills.category_id = categories.id)
) AS users_skills_in_category
FROM
categories
-- where
-- type = 1
GROUP BY id, NAME, TYPE, fr_ready
ORDER BY TYPE, fr_ready DESC, skills_in_category DESC
;

SELECT * FROM fr_jobs_skills
WHERE skill_id IN (1645)
;

SELECT * FROM subcategories;

SELECT * FROM skills
-- where category_id = 3
WHERE NAME LIKE '%trans%'
;

SELECT * FROM users_skills
WHERE user_id = 7099
;

SELECT * FROM skills_and_subcategories
WHERE id = 1983;

-- New skills
SELECT * FROM skills
WHERE id > (SELECT MAX(id) - 500 FROM skills)
AND category_id IS NULL
;

/*****************************************************

  See all orphanded records.

*****************************************************/

-- Orphan skills, with no matching records in user_skills or fr_jobs_skills - and no category
SELECT * FROM skills_and_subcategories WHERE 
id NOT IN (SELECT skill_id FROM users_skills)
AND
id NOT IN (SELECT skill_id FROM fr_jobs_skills)
AND category_id is NULL
;
-- Orphan user_skills, with no matching skills record
SELECT * FROM users_skills WHERE 
skill_id NOT IN (SELECT id FROM skills_and_subcategories)
;
-- Orphan user_skills summary
SELECT skill_id, count(*) FROM users_skills WHERE 
skill_id NOT IN (SELECT id FROM skills_and_subcategories)
group by skill_id
order by count(*) desc
;
-- Orphan fr_jobs_skills, with no matching skills record
SELECT * FROM fr_jobs_skills WHERE 
skill_id NOT IN (SELECT id FROM skills_and_subcategories)
;
-- Orphan user_skills, with no matching users record
SELECT * FROM users_skills WHERE 
user_id NOT IN (SELECT id FROM users)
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
SELECT
skills.id AS skill_id,
skills.name AS skill_name,
skills.category_id,
skills.is_subcategory,
(SELECT COUNT(*) FROM users_skills WHERE users_skills.skill_id = skills.id) AS total_users,
(SELECT user_id FROM users_skills WHERE users_skills.skill_id = skills.id LIMIT 1) AS first_or_only_user_id,
(SELECT COUNT(*) FROM fr_jobs_skills WHERE fr_jobs_skills.skill_id = skills.id) AS total_jobs,
(SELECT job_id FROM fr_jobs_skills WHERE fr_jobs_skills.skill_id = skills.id LIMIT 1) AS first_or_only_job_id,
fr_ready
FROM skills_and_subcategories AS skills
WHERE 
name LIKE '%now%'
-- or name like '%virt%'
-- name like '%spanish%'
-- name like '%maya%'
-- or name like '%brush%'
-- or name like '%max%'
ORDER BY skill_name
;


SELECT *,
(SELECT NAME FROM skills WHERE users_skills.skill_id = skills.id) AS skill_name
FROM users_skills
WHERE
description LIKE '%arab%'
;


/*****************************************************

  This returns all of a users users_skills records,
  along with the skill name. If you find a user with a
  bogus skill above, they probably have more like it.

  Use this to see their other skills.

*****************************************************/
SELECT
users.user_name,
users_skills.*,
skills.name AS skill_name
FROM users_skills
INNER JOIN skills_and_subcategories AS skills ON skills.id = users_skills.skill_id
JOIN users ON users.id = user_id
WHERE user_id = 4922;