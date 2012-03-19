-- Broad numbers
SELECT 
(SELECT COUNT(*) FROM skills WHERE category_id IS NOT NULL) AS skills_in_categories,
(SELECT COUNT(*) FROM skills WHERE category_id IS NULL) AS skills_not_categories,
COUNT(*) AS total_number_of_skills
FROM skills;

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

SELECT * FROM skills
WHERE id = 1992;

-- New skills
SELECT * FROM skills
WHERE id > (SELECT MAX(id) - 500 FROM skills)
AND category_id IS NULL
;

/*****************************************************

  See all orphanded records.

*****************************************************/

-- Orphan skills, with no matching records in user_skills or fr_jobs_skills (before: 195, after: 37)
SELECT * FROM skills WHERE 
id NOT IN (SELECT skill_id FROM users_skills)
AND
id NOT IN (SELECT skill_id FROM fr_jobs_skills)
;
-- Orphan user_skills, with no matching skills record (before: 588, after: 25)
SELECT * FROM users_skills WHERE 
skill_id NOT IN (SELECT id FROM skills)
;
-- Orphan fr_jobs_skills, with no matching skills record (before: 0, after: 0)
SELECT * FROM fr_jobs_skills WHERE 
skill_id NOT IN (SELECT id FROM skills)
;
-- Orphan user_skills, with no matching users record (before: 6, after: 0)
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
NAME LIKE '%excel%'
-- name like '%web%'
-- name like '%spanish%'
-- or name like '%write%'
ORDER BY total_users DESC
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
WHERE user_id = 7099;

/*

    Assign each selected project all the skills from all it's applicants
    or
    Assign each selected project all the skills from the person hired to do it


*/

DELIMITER $$

DROP PROCEDURE IF EXISTS `assign_skills_to_projects` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `assign_skills_to_projects`()
BEGIN

    DECLARE v_project_id INT(11);

    -- Select all jobs that we want to assign skills to
    -- Currently this selects all freelance design projects
    DECLARE cur_project CURSOR FOR
      SELECT fr_jobs.id AS project_id
      FROM fr_jobs
      INNER JOIN subcategories ON fr_jobs.subcategory_id = subcategories.id
      INNER JOIN categories ON subcategories.category_id = categories.id
      WHERE category_id = 25
      AND fr_jobs.status = 2
      AND fr_jobs.private = 0
      AND fr_jobs.deleted = 0
      AND fr_jobs.publish_date IS NOT NULL
      ;

    projects: BEGIN
        -- Loop through all the projects, fetch the applicants (or hired people) and get their (featured?) skills.
        -- Assign these skills to the current job.

        DECLARE no_more_projects BOOLEAN DEFAULT FALSE;

        DECLARE CONTINUE HANDLER FOR NOT FOUND SET `no_more_projects` = TRUE;
        OPEN cur_project;
        projects_loop: LOOP
            FETCH cur_project
            INTO
                v_project_id;

            IF `no_more_projects` THEN LEAVE projects_loop; END IF;

            -- Fetch the applicants (or hired people) and get their (featured?) skills.
            -- Assign these skills to the current job.            
            
            /* INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
	    SELECT DISTINCT v_project_id, users_skills.skill_id FROM users_skills 
	    JOIN skills_and_subcategories ON users_skills.skill_id = skills_and_subcategories.id AND skills_and_subcategories.category_id = 25
	    WHERE user_id IN
	   (SELECT provider_id FROM fr_candidates WHERE job_id = v_project_id); */

        END LOOP projects_loop;
        CLOSE cur_project;
    END projects;
END$$
CALL assign_skills_to_projects(); $$
DROP PROCEDURE IF EXISTS `assign_skills_to_projects` $$
DELIMITER ;