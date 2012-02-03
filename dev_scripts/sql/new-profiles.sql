/* Anthony, 11/24 */
RENAME TABLE user_activity TO user_activity_summary;

CREATE OR REPLACE VIEW user_activity AS

SELECT d.owner_id AS user_id, start_date AS date, 'cl' AS user_type, d.id AS project_id, d.id AS object_id, 2 AS project_type, d.status AS status, d.deleted AS deleted

  FROM dt_projects d, dt_prizes p

 WHERE d.id = p.project_id
 AND d.deleted = 0

 GROUP BY d.owner_id, d.id



UNION

SELECT j.owner_id AS user_id, publish_date AS date, 'cl' AS user_type, IF(a.id IS NULL, j.id, a.id) AS project_id, j.id AS object_id, IF(a.id IS NULL, 3, 101) AS project_type, j.status AS status, j.deleted AS deleted

  FROM fr_jobs j LEFT JOIN fr_assignments a ON j.id = a.job_id



UNION

SELECT t.designer_id AS user_id, w.confirmed AS date, 'pr' AS user_type, t.project_id AS project_id, t.id AS object_id, 2 AS project_type, p.status AS status, t.deleted AS deleted

  FROM dt_entries t

  INNER JOIN dt_projects_winners w ON w.entry_id = t.id LEFT JOIN dt_projects p ON t.project_id = p.id WHERE p.deleted = 0 GROUP BY t.designer_id, t.project_id



UNION

SELECT a.provider_id AS user_id, IF(end_date IS NULL, start_date, end_date) AS date, 'pr' AS user_type, a.id AS project_id, a.id AS object_id, 101 AS project_type, IF(end_date IS NULL, 0, a.reason_id) AS status, 0 AS deleted

  FROM fr_assignments a;

/*****************************************************

    Alter existing tables and create required new ones

*****************************************************/
ALTER TABLE `portfolio` RENAME TO  `portfolio_item`;

ALTER TABLE `portfolio_item`
ADD COLUMN `set_id` INT(11) NULL COMMENT 'The set that this item belongs to.'  AFTER `user_id`,
ADD COLUMN `allow_comments` TINYINT(1) NOT NULL DEFAULT 1  AFTER `featured`,
ADD COLUMN `sort_order` INT NULL COMMENT 'The order items are displayed inside a set.'  AFTER `allow_comments`,
ADD INDEX `sort` (`set_id` ASC, `sort_order` ASC);


ALTER TABLE `users`
ADD COLUMN `status` VARCHAR(140) NULL COMMENT 'the users status speech bubble at the top of portfolio'  AFTER `reset_password`,
ADD COLUMN `keyword_description` VARCHAR(400) NULL COMMENT 'the keyword laden text at the top of portfolio'  AFTER `status` ,
CHANGE COLUMN `description` `about` MEDIUMTEXT NULL DEFAULT NULL;


ALTER TABLE `users_skills`
DROP COLUMN `description`,
DROP COLUMN `last_used`,
DROP COLUMN `experience`,
ADD COLUMN `featured` TINYINT(1) NOT NULL COMMENT 'Is this a featured skill for this user?'  AFTER `level`;


CREATE  TABLE `privacy_level` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `name` VARCHAR(45) NULL ,
  `description` VARCHAR(255) NULL COMMENT 'What does this level do?',
  PRIMARY KEY (`id`) )
COMMENT = 'List of privacy levels'
ENGINE=INNODB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `privacy_level` (id, NAME, description) VALUES
(1, 'Only Me', 'Only you will be able to see this item, no-one else.'),
(2, 'People I Work With', 'Only people that you work with on HiretheWorld will be able to see this item.'),
(3, 'HiretheWorld Members', 'Other HiretheWorld members will be able to see this item.'),
(4, 'Everyone', 'Everyone can see this item, including search engines, like Google.');

-- What should the default privacy level be?
-- What does this mean for existing users?
-- does 'Only people I work with' mean 'Everyone I've ever worked with on HTW', or 'Everyone I'm currently working with on HTW'?

CREATE TABLE `skills_and_subcategories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `category_id` INT(11) DEFAULT NULL,
  `is_subcategory` TINYINT(1) NULL DEFAULT 0,
  `old_subcategory_id` INT(11) DEFAULT NULL,
  `fr_ready` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `id_category` (`id`,`category_id`)
)
COMMENT = 'Merged list of Skills and SubCategories'
ENGINE=INNODB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE `portfolio_skills` (
  `skill_id` INT(11) NOT NULL,
  `portfolio_item_id` INT(11) NOT NULL,
  PRIMARY KEY (`skill_id`,`portfolio_item_id`)
)
COMMENT = 'Link portfolio items to skills_and_subcategories table'
ENGINE=INNODB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE `portfolio_comments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `comment_id` INT(11) NOT NULL,
  `portfolio_item_id` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_comment` (`portfolio_item_id`,`comment_id`),
  KEY `comment` (`comment_id`)
)
ENGINE=INNODB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE  TABLE `portfolio_sets` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `user_id` INT(11) NOT NULL ,
  `cover_item_id` INT(11) NULL ,
  `title` VARCHAR(255) NULL ,
  `sort_order` INT NULL COMMENT 'Sort order of this set within the portfolio.' ,
  `privacy_level_id` INT(11) NOT NULL DEFAULT 4 COMMENT 'Default privacy level to 4 - Everyone',
  PRIMARY KEY (`id`, `user_id`)
)
ENGINE=INNODB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


CREATE  TABLE `portfolio_sections` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `title` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`) )
COMMENT = 'Lists available profile sections'
ENGINE=INNODB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `portfolio_sections` (id, title) VALUES
(1, 'About'),
(2, 'Skills'),
(3, 'Work Experience'),
(4, 'Education'),
(5, 'Contact Information');

CREATE  TABLE `users_profile_sections` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `user_id` INT(11) NOT NULL ,
  `profile_section_id` TINYINT NOT NULL ,
  `privacy_level_id` INT(11) NOT NULL DEFAULT 4 COMMENT 'Default privacy level to 4 - Everyone',
  `sort_order` INT NULL COMMENT 'Sort order of this section within the profile.' ,
  PRIMARY KEY (`id`, `user_id`) )
COMMENT = 'One row per profile section, per user.'
ENGINE=INNODB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


/**********************************************************

  Migrate existing profiles over to use users_profile_sections

  Create default records for each existing users profile, one each for: About, Skills, Work Experience & Education

  Default the privacy level to Everyone, Zuckerberg style.

**********************************************************/


-- About, id == 1
INSERT INTO `users_profile_sections` (user_id, profile_section_id, privacy_level_id, sort_order)
SELECT
id AS user_id,
1 AS profile_section_id,
4 AS privacy_level_id,
1 AS sort_order
FROM users;
-- Skills, id == 2
INSERT INTO `users_profile_sections` (user_id, profile_section_id, privacy_level_id, sort_order)
SELECT
id AS user_id,
2 AS profile_section_id,
4 AS privacy_level_id,
2 AS sort_order
FROM users;
-- Work Experience, id == 3
INSERT INTO `users_profile_sections` (user_id, profile_section_id, privacy_level_id, sort_order)
SELECT
id AS user_id,
3 AS profile_section_id,
4 AS privacy_level_id,
3 AS sort_order
FROM users;
-- Education, id == 4
INSERT INTO `users_profile_sections` (user_id, profile_section_id, privacy_level_id, sort_order)
SELECT
id AS user_id,
4 AS profile_section_id,
4 AS privacy_level_id,
4 AS sort_order
FROM users;
-- Contact Information, id == 5
INSERT INTO `users_profile_sections` (user_id, profile_section_id, privacy_level_id, sort_order)
SELECT
id AS user_id,
5 AS profile_section_id,
4 AS privacy_level_id,
5 AS sort_order
FROM users;



/*****************************************************

    Move the skills and subcategories into the new skills_and_subcategories table

*****************************************************/

/*

  Migrate skills over
    - Do these first, so that skill records can keep their old ids

*/
INSERT INTO `skills_and_subcategories`
(id, name, category_id)
SELECT * FROM skills;

/*

  Migrate subcategories over:
    - Insert subcategory records into skills_and_services tables, assigning new id's automatically
    - Record the old subcategory_id in old_subcategory_id
    - Go through all the tables that reference the old subcategory_id and change it to point to the new id
    - Drop old_subcategory_id column


*/
-- Insert subcategory records into skills_and_services tables, assigning new id's automatically
-- Record the old subcategory_id in old_subcategory_id
INSERT INTO `skills_and_subcategories`
(name, category_id, is_subcategory, old_subcategory_id, fr_ready)
SELECT name, category_id, 1 AS is_subcategory, id, fr_ready FROM subcategories
ORDER BY category_id, name;

-- Go through all the tables that reference the old subcategory_id and change it to point to the new id
UPDATE `fr_jobs`, `skills_and_subcategories`
SET `fr_jobs`.subcategory_id = `skills_and_subcategories`.id
WHERE `fr_jobs`.subcategory_id = `skills_and_subcategories`.old_subcategory_id;

UPDATE `projects`, `skills_and_subcategories`
SET `projects`.project_subcategory_id = `skills_and_subcategories`.id
WHERE `projects`.project_subcategory_id = `skills_and_subcategories`.old_subcategory_id;

UPDATE `users_subcategories`, `skills_and_subcategories`
SET `users_subcategories`.subcategory_id = `skills_and_subcategories`.id
WHERE `users_subcategories`.subcategory_id = `skills_and_subcategories`.old_subcategory_id;

-- Drop old_subcategory_id column
ALTER TABLE `skills_and_subcategories` DROP COLUMN `old_subcategory_id`;


/*

    Drop old tables

*/
DROP TABLE skills;
DROP TABLE subcategories;

/*

    Create views so that the application can carry on using skills and subcategories without noticing

*/

CREATE OR REPLACE VIEW subcategories AS
(
    SELECT id, name, category_id, fr_ready FROM `skills_and_subcategories`
    WHERE is_subcategory = 1
);

CREATE OR REPLACE VIEW skills AS
(
    SELECT id, name, category_id FROM `skills_and_subcategories`
    WHERE is_subcategory = 0
);



/*

    Auto feature people's top 5 skills, so existing users have some featured skills out of the gate

*/

DELIMITER $$

DROP PROCEDURE IF EXISTS `create_featured_skills` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `create_featured_skills`()
BEGIN

    DECLARE v_user_id int(11);

    -- Select all users who have valid skills
    DECLARE cur_user CURSOR FOR
      select distinct
      users.id from
      `users`
      right outer join users_skills on users.id = users_skills.user_id
      right outer join skills on users_skills.skill_id = skills.id
      where users.id is not null
      order by users.id;

    users: begin
        -- Loop through all those users and update their users_skills records to feature up to five of their best skills

        DECLARE no_more_users BOOLEAN DEFAULT FALSE;

        DECLARE CONTINUE HANDLER FOR NOT FOUND SET `no_more_users` = true;
        OPEN cur_user;
        users_loop: LOOP
            FETCH cur_user
            INTO
                v_user_id;

            IF `no_more_users` THEN LEAVE users_loop; END IF;

            --  update this users users_skills records to feature their best skills
            update users_skills set featured = 1
              where user_id = v_user_id
              and skill_id in (
                select * from (
                  select
                  skill_id
                  from
                  users_skills
                  inner join skills on users_skills.skill_id = skills.id
                  where user_id = v_user_id
                  order by level desc
                  limit 5
                ) alias
              )
            ;

        END LOOP users_loop;
        CLOSE cur_user;
    end users;
END$$
DELIMITER ;

call `create_featured_skills`;
DROP PROCEDURE IF EXISTS `create_featured_skills`;

ALTER TABLE `fr_users_employments`     CHANGE `description` `description` VARCHAR(500) NULL ;
ALTER TABLE `files`     ADD COLUMN `mime_type` VARCHAR(250) NULL AFTER `in_bucket`;
/*****************************************************

    Migrate the existing portfolio items from categories to skills_and_categories

*****************************************************/

-- TODO: map each old category to one or more skill_and_categories records

