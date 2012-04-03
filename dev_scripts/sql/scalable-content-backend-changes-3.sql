 -- merge press release subcategories together
UPDATE IGNORE users_skills   SET skill_id = 1922 WHERE skill_id = 1948;
	    UPDATE IGNORE fr_jobs_skills SET skill_id = 1922 WHERE skill_id = 1948;
	    DELETE FROM users_skills WHERE   skill_id = 1948;
	    DELETE FROM fr_jobs_skills WHERE skill_id = 1948;
	    DELETE FROM skills_and_subcategories WHERE id = 1948;


 -- merge duplicate skills into subcategories
DELIMITER $$

DROP PROCEDURE IF EXISTS `merge_skills_into_subcategories` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `merge_skills_into_subcategories`()
BEGIN

    DECLARE v_target_id INT(11);
    DECLARE v_source_id INT(11);

    -- Select all subcategories and their duplicate skills
    DECLARE cur_skill CURSOR FOR
      SELECT s1.id AS subcategory_id, s2.id AS skill_id FROM skills_and_subcategories AS s1
	JOIN skills_and_subcategories AS s2 ON s1.name = s2.name AND s1.id != s2.id
	WHERE s1.is_subcategory =1;

    skills: BEGIN

        DECLARE no_more_skills BOOLEAN DEFAULT FALSE;

        DECLARE CONTINUE HANDLER FOR NOT FOUND SET `no_more_skills` = TRUE;
        OPEN cur_skill;
        skills_loop: LOOP
            FETCH cur_skill
            INTO
                v_target_id, v_source_id;

            IF `no_more_skills` THEN LEAVE skills_loop; END IF;

            -- merge duplicate skills into subcategories
            UPDATE IGNORE users_skills   SET skill_id = v_target_id WHERE skill_id = v_source_id;
	    UPDATE IGNORE fr_jobs_skills SET skill_id = v_target_id WHERE skill_id = v_source_id;
	    DELETE FROM users_skills WHERE   skill_id = v_source_id;
	    DELETE FROM fr_jobs_skills WHERE skill_id = v_source_id;
	    DELETE FROM skills_and_subcategories WHERE id = v_source_id;


        END LOOP skills_loop;
        CLOSE cur_skill;
    END skills;
END$$
CALL merge_skills_into_subcategories(); $$
DROP PROCEDURE IF EXISTS `merge_skills_into_subcategories` $$
DELIMITER ;

 -- merge the rest of the duplicate skills
DELIMITER $$

DROP PROCEDURE IF EXISTS `merge_duplicate_skills` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `merge_duplicate_skills`()
BEGIN

    DECLARE v_target_id INT(11);
    DECLARE v_source_id INT(11);

    -- selects all skills with a category and their duplicates
    DECLARE cur_skill CURSOR FOR
      SELECT s1.id AS subcategory_id, s2.id AS skill_id FROM skills_and_subcategories AS s1
	JOIN skills_and_subcategories AS s2 ON s1.name = s2.name AND s1.id != s2.id
	WHERE s1.is_subcategory =0 AND s1.category_id IS NOT NULL;

    skills: BEGIN

        DECLARE no_more_skills BOOLEAN DEFAULT FALSE;

        DECLARE CONTINUE HANDLER FOR NOT FOUND SET `no_more_skills` = TRUE;
        OPEN cur_skill;
        skills_loop: LOOP
            FETCH cur_skill
            INTO
                v_target_id, v_source_id;

            IF `no_more_skills` THEN LEAVE skills_loop; END IF;

            -- merge duplicate skills
            UPDATE IGNORE users_skills   SET skill_id = v_target_id WHERE skill_id = v_source_id;
	    UPDATE IGNORE fr_jobs_skills SET skill_id = v_target_id WHERE skill_id = v_source_id;
	    DELETE FROM users_skills WHERE   skill_id = v_source_id;
	    DELETE FROM fr_jobs_skills WHERE skill_id = v_source_id;
	    DELETE FROM skills_and_subcategories WHERE id = v_source_id;


        END LOOP skills_loop;
        CLOSE cur_skill;
    END skills;
END$$
CALL merge_duplicate_skills(); $$
DROP PROCEDURE IF EXISTS `merge_duplicate_skills` $$
DELIMITER ;

-- make skill name unique, if this fails add new query like the above that does not require the target skill have a category
ALTER TABLE `htw`.`skills_and_subcategories` ADD UNIQUE `idx_skills_and_subcategories_name` (`name`);
