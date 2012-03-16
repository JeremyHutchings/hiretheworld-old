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
            
            INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
	    SELECT DISTINCT v_project_id, users_skills.skill_id FROM users_skills 
	    JOIN skills_and_subcategories ON users_skills.skill_id = skills_and_subcategories.id AND skills_and_subcategories.category_id = 25
	    WHERE user_id IN
	   (SELECT provider_id FROM fr_candidates WHERE job_id = v_project_id);

        END LOOP projects_loop;
        CLOSE cur_project;
    END projects;
END$$
CALL assign_skills_to_projects(); $$
DROP PROCEDURE IF EXISTS `assign_skills_to_projects` $$
DELIMITER ;