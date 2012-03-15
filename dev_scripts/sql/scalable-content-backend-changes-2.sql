/*

    Assign each selected project all the skills from all it's applicants
    or
    Assign each selected project all the skills from the person hired to do it


*/

DELIMITER $$

DROP PROCEDURE IF EXISTS `assign_skills_to_projects` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `assign_skills_to_projects`()
BEGIN

    DECLARE v_project_id int(11);

    -- Select all jobs that we want to assign skills to
    -- Currently this selects all freelance design projects
    DECLARE cur_project CURSOR FOR
      select fr_jobs.id as project_id
      -- , subcategories.name, fr_jobs.title,
      (select count(*) from fr_jobs_skills where job_id = fr_jobs.id) as skill_count
      from fr_jobs
      inner join subcategories on fr_jobs.subcategory_id = subcategories.id
      inner join categories on subcategories.category_id = categories.id
      where category_id = 25
      and fr_jobs.status in (2, 4)
      and fr_jobs.private = 0
      and fr_jobs.deleted = 0
      and fr_jobs.approved = 1
      and fr_jobs.publish_date is not null
      ;

    projects: begin
        -- Loop through all the projects, fetch the applicants (or hired people) and get their (featured?) skills.
        -- Assign these skills to the current job.

        DECLARE no_more_projects BOOLEAN DEFAULT FALSE;

        DECLARE CONTINUE HANDLER FOR NOT FOUND SET `no_more_projects` = true;
        OPEN cur_project;
        projects_loop: LOOP
            FETCH cur_project
            INTO
                v_project_id;

            IF `no_more_projects` THEN LEAVE projects_loop; END IF;

            -- Fetch the applicants (or hired people) and get their (featured?) skills.
            -- Assign these skills to the current job.

            -- update users_skills set featured = 1
            --   where user_id = v_project_id
            --   and skill_id in (
            --     select
            --     skill_id
            --     from
            --     users_skills
            --     inner join skills on users_skills.skill_id = skills.id
            --     where user_id = v_project_id
            --     order by level, experience
            --     limit 5
            --   )
            -- ;

        END LOOP projects_loop;
        CLOSE cur_project;
    end projects;
END$$
DROP PROCEDURE IF EXISTS `create_featured_skills` $$
DELIMITER ;