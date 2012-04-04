-- Remove some crappy skills which are gong to cause problems later if they're still around.
DELETE FROM users_skills WHERE       skill_id in (884, 1073, 764, 105, 936, 2253, 2223, 103, 1024, 344, 290, 936, 116, 111, 101, 113, 1676, 1674, 1677, 1675, 1678, 1884, 2174, 2164, 967, 1398, 104, 106);
DELETE FROM fr_jobs_skills WHERE     skill_id in (884, 1073, 764, 105, 936, 2253, 2223, 103, 1024, 344, 290, 936, 116, 111, 101, 113, 1676, 1674, 1677, 1675, 1678, 1884, 2174, 2164, 967, 1398, 104, 106);
DELETE FROM skills_and_subcategories WHERE id in (884, 1073, 764, 105, 936, 2253, 2223, 103, 1024, 344, 290, 936, 116, 111, 101, 113, 1676, 1674, 1677, 1675, 1678, 1884, 2174, 2164, 967, 1398, 104, 106);


ALTER TABLE `skills_and_subcategories`
ADD COLUMN `freelancer_description` VARCHAR(255) NULL COMMENT 'What do you call someone with this skills? Eg: PHP Developer'  AFTER `description`,
ADD COLUMN `skill_url` VARCHAR(255) NULL COMMENT 'The ideal URL fragment for this skills page'  AFTER `freelancer_description`
;

-- Set a freelancer_description, in cases where we can do better than '<skill_name> freelancer'
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Graphic Designers' WHERE `id` = '1983';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Website Designers' WHERE `id` = '1993';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Logo Designers' WHERE `id` = '1986';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Book Cover Designers' WHERE `id` = '1988';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Brochure Designers' WHERE `id` = '1978';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Illustrators' WHERE `id` = '1984';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Print Designers' WHERE `id` = '1990';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Banner Ad Designers' WHERE `id` = '1977';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Packaging Designers' WHERE `id` = '1985';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Fashion Designers' WHERE `id` = '740';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'User Interface Designers' WHERE `id` = '1992';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Stationery Designers' WHERE `id` = '1991';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Menu or Catalogue Designers' WHERE `id` = '1987';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Clothing Designers' WHERE `id` = '1981';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'CD/DVD Cover Designers' WHERE `id` = '1980';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Infographic Designers' WHERE `id` = '1196';
UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Presentation Designers' WHERE `id` = '1989';

UPDATE IGNORE `skills_and_subcategories` SET `freelancer_description` = 'Django Developers', category_id = 1 WHERE `id` = '1155';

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
  WHERE s1.is_subcategory = 0 AND s1.category_id IS NOT NULL;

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
ALTER TABLE `skills_and_subcategories` ADD UNIQUE `idx_skills_and_subcategories_name` (`name`);
ALTER TABLE `skills_and_subcategories` ADD UNIQUE `idx_skill_url` (`skill_url`);

