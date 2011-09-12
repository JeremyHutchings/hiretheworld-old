/* Update the styles table */


DELETE FROM dt_styles WHERE id = 6;

UPDATE dt_styles SET description = "A Coat of Arms or Family Crest is a symbolic logo that generally reflects the history of an 

organization. This kind of logo is a great way to project to your customers a sense of history and establishment.<br />" WHERE id = 3;

UPDATE dt_styles SET description = "Character logos often use fun, memorable mascots to represent a brand. College sports teams and 

businesses use this type of branding to establish a more personable relationship between their customer and their brand.<br />" WHERE id = 

2;

UPDATE dt_styles SET description = "Abstract marks use a single shape or symbol to represent a brand or product. Their genius is their 

simplicity as customers recognize abstract logos at a single glance.<br />" WHERE id = 1;


UPDATE dt_styles SET description = "An emblem uses a shape or picture to literally or metaphorically represent a company or brand. 

Generally the organization's name will be included in the emblem.<br />" WHERE id = 4;

UPDATE dt_styles SET description = "A letterform mark typically uses 1 to 3 letters from the business name to represent the 

organization.<br />" WHERE id = 5;

UPDATE dt_styles SET description = "A word mark consists of the company’s name in a stylized type.<br />" WHERE id = 7;

ALTER TABLE dt_styles ADD COLUMN image_name VARCHAR(50);
UPDATE dt_styles SET image_name = 'coat_of_arms.png' WHERE id = 3;
UPDATE dt_styles SET image_name = 'abstract_mark.png' WHERE id = 1;
UPDATE dt_styles SET image_name = 'character.png' WHERE id = 2;
UPDATE dt_styles SET image_name = 'emblem.png' WHERE id = 4;
UPDATE dt_styles SET image_name = 'letter_form_mark.png' WHERE id = 5;
UPDATE dt_styles SET image_name = 'word_mark.png' WHERE id = 7;

/* Update the contest_questions table to include types for the sliders */


ALTER TABLE contest_questions ADD COLUMN `type` INT;
DELIMITER $$

DROP PROCEDURE IF EXISTS `contest_question_values` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `contest_question_values`()

BEGIN

DECLARE `new_project_type_id` INT(11);

DECLARE `cur_project_type_id` CURSOR FOR 
SELECT DISTINCT `project_type_id` FROM `contest_questions`;


project_types: BEGIN

    DECLARE `done` BOOLEAN DEFAULT FALSE;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET `done` = TRUE;
    OPEN `cur_project_type_id`;
    project_type_id_loop: LOOP
        FETCH `cur_project_type_id` INTO `new_project_type_id`;
        IF done THEN LEAVE project_type_id_loop; END IF;

        INSERT INTO contest_questions 
            (`project_type_id`,`question_name`,`question_text`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`type`)
            VALUES

                ( `new_project_type_id`, 'feminine', 'Masculine, Feminine', 'feminine-masculine slider', 1, 1, 0, 2 ),
                ( `new_project_type_id`, 'mature', 'Young, Mature', 'young-mature slider', 1, 1, 0, 2 ),
                ( `new_project_type_id`, 'classic', 'Modern, Classic', 'modern-classic slider', 1, 1, 0, 2 ),
                ( `new_project_type_id`, 'reserved', 'Flashy, Reserved', 'flashy-reserved slider', 1, 1, 0, 2 ),
                ( `new_project_type_id`, 'economic', 'Luxurious, Economic', 'luxurious-economic slider', 1, 1, 0, 2 ),
                ( `new_project_type_id`, 'complex', 'Simple, Complex', 'simplex-complex slider', 1, 1, 0, 2 );
    END LOOP project_type_id_loop;
    CLOSE cur_project_type_id;
END project_types;
END$$

delimiter ;

CALL `contest_question_values`;

/* Adding two new categories to the project_types table */


INSERT INTO dt_project_types (`category_id`, `name`, `description`, `minimum_price`)
    VALUES  ('20', 'Web Page', '1-5 uncoded web pages', 400),
        ('22', 'Clothing', 'T-shirt or other clothing design', 200);

/* Fixing name of Ad Banner to Banner Ad */


UPDATE dt_project_types SET NAME = 'Banner Ad' WHERE NAME = 'Ad Banner';

/* Alter dt_projects to add a new column - organization_name */


ALTER TABLE `dt_projects` ADD COLUMN `organization_name` MEDIUMTEXT NOT NULL AFTER `tagline`;

/* Set all question types of NULL to 1 (forgot to when I created the column) */


UPDATE contest_questions SET TYPE = 1 WHERE TYPE IS NULL;
ALTER TABLE `dt_projects` CHANGE `organization_name` `organization_name` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL ;
ALTER TABLE `dt_projects`     CHANGE `name` `name` CHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL ;
ALTER TABLE `dt_projects`     CHANGE `budget_type_id` `budget_type_id` SMALLINT(2) NULL ;
INSERT INTO `contest_feature_types`(`id`,`name`) VALUES ( NULL,'discounted');
ALTER TABLE `contest_features_available`     ADD COLUMN `expiry` DATE NULL AFTER `price`;
ALTER TABLE `contest_features_available` DROP COLUMN `expiry`,    ADD COLUMN `start_date` DATE NOT NULL AFTER `price`,     ADD COLUMN `end_date` DATE NULL AFTER `start_date`;
ALTER TABLE `contest_budget_types_features_project_types`     ADD COLUMN `default` TINYINT(1) DEFAULT '1' NULL AFTER `can_edit`;
ALTER TABLE `contest_budget_types`     ADD COLUMN `start_date` DATE NOT NULL AFTER `prize_multiplier`,     ADD COLUMN `end_date` DATE NULL AFTER `start_date`;
ALTER TABLE `contest_budget_types`     CHANGE `prize_multiplier` `prize_multiplier` FLOAT DEFAULT '1' NOT NULL;
INSERT INTO contest_budget_types ( `name`, fee, min_length, max_length, prize_multiplier, start_date, end_date ) SELECT `name`, fee, min_length, max_length, prize_multiplier, start_date, end_date FROM contest_budget_types;
UPDATE contest_budget_types SET start_date = '2009-09-01', end_date = '2011-08-22';
UPDATE contest_budget_types SET start_date = '2011-08-23', end_date = NULL WHERE id >3;
UPDATE contest_budget_types SET min_length = 3, max_length = 11 WHERE id = 6; 
UPDATE contest_budget_types SET min_length = 7, max_length = 7 WHERE id >3 AND id < 6; 
INSERT INTO contest_features_available(CODE,NAME,description,price) SELECT CODE,NAME,description,price FROM contest_features_available;
INSERT INTO contest_budget_types_features_project_types (contest_budget_type_id,feature_id,project_type_id,feature_included,can_edit) SELECT contest_budget_type_id + 3,feature_id + 7,project_type_id,feature_included,can_edit FROM contest_budget_types_features_project_types;
UPDATE contest_features_available SET start_date = '2009-09-01', end_date = '2011-08-22' WHERE id < 8;
UPDATE contest_features_available SET start_date = '2011-08-23' WHERE id >= 8;
UPDATE contest_budget_types_features_project_types SET `default` = 0 WHERE feature_id = 6 OR feature_id = 13;
DROP TABLE contest_features_project_types;
UPDATE contest_budget_types SET prize_multiplier = 1.75, fee = 125 WHERE id = 5;
UPDATE contest_budget_types SET fee = 85 WHERE id = 4;
UPDATE contest_budget_types SET fee = 165 WHERE id = 6;
UPDATE contest_budget_types SET prize_multiplier = 3 WHERE id = 6;
UPDATE contest_features_available SET price = 0 WHERE id IN ( 8,9,14 );
UPDATE contest_features_available SET price = 39 WHERE id = 10;
UPDATE contest_features_available SET price = 69 WHERE id = 11;
UPDATE contest_features_available SET price = 19 WHERE id = 12;
UPDATE contest_features_available SET price = 149 WHERE id = 13;
UPDATE contest_features_available SET `name` = 'Stealth Mode' WHERE id = 11;
UPDATE contest_features_available SET `name` = 'Blind Mode' WHERE id = 13;
UPDATE contest_budget_types_features_project_types SET feature_included = 1 WHERE feature_id IN ( 8,9 );
UPDATE contest_budget_types_features_project_types SET feature_included = 0 WHERE feature_id IN ( 10,11,12,13,14 );
UPDATE contest_budget_types_features_project_types SET can_edit = 0 WHERE feature_id IN ( 8,9 );
UPDATE contest_budget_types_features_project_types SET feature_included = 1 WHERE feature_id = 12 AND contest_budget_type_id IN ( 5,6 );
INSERT INTO contest_features_available (`code`,`name`,`description`,`price`,`start_date`,`end_date`) VALUES ( 'tl','Flexible Timeline','Ability to have a contest shorter or longer than 7 days','19','2011-08-23',NULL);
INSERT INTO contest_budget_types_features_project_types ( contest_budget_type_id, feature_id, project_type_id, feature_included, can_edit, `default` )
SELECT 6, 15, project_type_id, 1, 0, 1 FROM contest_budget_types_features_project_types GROUP BY project_type_id;
INSERT INTO contest_budget_types_features_project_types ( contest_budget_type_id, feature_id, project_type_id, feature_included, can_edit, `default` )
SELECT 5, 15, project_type_id, 0, 1, 0 FROM contest_budget_types_features_project_types GROUP BY project_type_id;
INSERT INTO contest_budget_types_features_project_types ( contest_budget_type_id, feature_id, project_type_id, feature_included, can_edit, `default` )
SELECT 4, 15, project_type_id, 0, 1, 0 FROM contest_budget_types_features_project_types GROUP BY project_type_id;
UPDATE contest_budget_types SET fee = 169 WHERE id = 6;
UPDATE dt_projects SET project_type_id = 33 WHERE project_type_id IN ( 2,4,5 );
UPDATE contest_budget_types_features_project_types SET project_type_id = 33 WHERE project_type_id = 2;
DELETE FROM contest_budget_types_features_project_types WHERE project_type_id IN ( 4, 5 );
DELETE FROM dt_project_types WHERE id IN ( 2, 4, 5 );
DELETE FROM contest_questions where project_type_id = 33;
UPDATE contest_questions SET project_type_id = 33 WHERE project_type_id = 5;
DELETE FROM contest_questions WHERE project_type_id IN ( 2, 4, 5 );
UPDATE contest_questions SET `type` = 3 WHERE id = 103;
ALTER TABLE `contest_questions`     ADD COLUMN `options` VARCHAR(1000) NULL AFTER `type`;
UPDATE contest_questions SET `options` = '[{"value":1,"text":"1 page concept"},{"value":2,"text":"2 page concept"},{"value":3,"text":"3 page concept"},{"value":4,"text":"4 page concept"},{"value":5,"text":"5 page concept"}]' WHERE id = 103;
UPDATE contest_questions SET question_text = 'Briefly describe what your organization does in one or two sentences' WHERE question_text = 'Concisely describe what your organization does';
INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'33','existing_website','Do you have an existing website?',NULL,'Existing website','0','9','0','200','1',NULL);
INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'33','which_pages','Describe the pages you want designed',NULL,'We want these pages designed','1','9','1','2000','1',NULL);
UPDATE `contest_questions` SET `question_text`='Do you have an existing website? ( Leave blank if you don\'t currently have one )' WHERE `id`='364' AND `project_type_id`='33';
ALTER TABLE `dt_projects`     CHANGE `public_description` `public_description` CHAR(200) CHARACTER SET utf8 COLLATE utf8_general_ci NULL ;
UPDATE `contest_questions` SET `mandatory`='1' WHERE `id`='364' AND `project_type_id`='33';
UPDATE `contest_questions` SET `display_order`='10' WHERE `id`='365' AND `project_type_id`='33';
UPDATE `contest_questions` SET `display_order`='2' WHERE `id`='95' AND `project_type_id`='33';
UPDATE `contest_questions` SET `display_order`='1' WHERE `id`='103' AND `project_type_id`='33';
UPDATE `contest_questions` SET `mandatory`='0' WHERE `id`='97' AND `project_type_id`='33';
UPDATE `contest_questions` SET `mandatory`='0' WHERE `id`='40' AND `project_type_id`='1';
UPDATE `dt_project_types` SET `name`='Clothing Design' WHERE `id`='22';
UPDATE `dt_project_types` SET `name`='Button & Icon' WHERE `id`='7';
UPDATE dt_projects SET project_type_id = 33 WHERE project_type_id = 8;
INSERT INTO `categories`(`id`,`name`,`type`,`fr_ready`) VALUES ( NULL,'Other','3','0');
INSERT INTO `dt_project_types`(`id`,`category_id`,`name`,`description`,`minimum_price`) VALUES ( NULL,'40','Custom','Other Custom',NULL);
INSERT INTO contest_questions ( project_type_id, question_name, question_text, tooltip, brief_statement, mandatory, display_order, display_side, max_length, `type`, `options`)
SELECT 35, question_name, question_text, tooltip, brief_statement, mandatory, display_order, display_side, max_length, `type`, `options`
FROM contest_questions WHERE project_type_id = 15;
UPDATE `contest_questions` SET `mandatory`='0' WHERE `id`='48' AND `project_type_id`='13';
UPDATE contest_questions SET mandatory = 0 WHERE brief_statement = 'What our design should communicate';
UPDATE contest_budget_types_features_project_types SET feature_included = 1 WHERE feature_id = 14;
UPDATE contest_budget_types_features_project_types SET can_edit = 0 WHERE feature_id = 15 OR feature_id = 14 OR feature_id = 9 OR feature_id = 8;
ALTER TABLE `dt_projects`     CHANGE `public_description` `public_description` VARCHAR(300) NULL ;
UPDATE contest_questions SET max_length = 300 WHERE question_name = 'organization_description';
UPDATE dt_projects SET project_type_id = 35 WHERE id IN ( 276, 398, 339, 467);
DELETE FROM dt_project_types WHERE id NOT IN ( 1, 33, 13, 17, 18, 9, 11, 7, 15, 35, 29, 30, 32, 34 );
UPDATE contest_questions SET project_type_id = 34 WHERE project_type_id = 22;
UPDATE contest_budget_types_features_project_types SET project_type_id = 34 WHERE project_type_id = 22;
UPDATE dt_projects SET project_type_id = 33 WHERE project_type_id = 22;
UPDATE contest_budget_types_features_project_types SET feature_included = 2 WHERE feature_included = 0;
DELETE FROM contest_budget_types_features_project_types WHERE feature_id = 15 AND project_type_id IN ( 30, 29, 32 );
 UPDATE contest_budget_types_features_project_types SET can_edit = 1 WHERE feature_id NOT IN ( 8 ) AND project_type_id IN ( 30, 29, 32 );
INSERT INTO contest_budget_types_features_project_types ( contest_budget_type_id, feature_id, project_type_id, feature_included, can_edit, `default` )
SELECT contest_budget_type_id, feature_id, 35, feature_included, can_edit, `default` FROM contest_budget_types_features_project_types WHERE project_type_id = 34;

-- populate category id from design and idea contests
UPDATE
`projects` AS p
INNER JOIN
`dt_projects` AS j
ON p.`project_job_id` = j.`id`
SET
p.`project_subcategory_id` = j.project_type_id
WHERE p.`project_type` IN (2, 4);


-- patch visibility flag for jobs

-- update deleted flag
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` as j
ON p.`project_job_id` = j.`id`
SET
p.`project_deleted` = 1
WHERE p.`project_type` = 3 AND j.deleted = 1;

-- update visibility based on global status
UPDATE `projects` SET `project_visible` = 1;
UPDATE `projects` SET `project_visible` = 0 WHERE `project_global_status` IN (0, 1);
UPDATE `projects` SET `project_visible` = 0 WHERE `project_deleted` = 1;

-- private jobs are not visible
UPDATE
`projects` AS p
INNER JOIN
`fr_jobs` as j
ON p.`project_job_id` = j.`id`
SET
p.`project_visible` = 0
WHERE p.`project_type` = 3 AND j.private = 1;


-- private contests ARE visible; do NOT unset visibility


-- transform project_global_status
DELIMITER //

DROP PROCEDURE IF EXISTS `temp_proc`//
CREATE PROCEDURE temp_proc()
BEGIN
  DECLARE max_global_status INTEGER;
  SELECT MAX(`project_global_status`) INTO max_global_status FROM `projects`;
  IF (max_global_status <= 5) THEN
    UPDATE `projects` SET `project_global_status` = POW(2, `project_global_status` - 1) WHERE `project_global_status` > 0;
  END IF;
END//

DELIMITER ;

CALL temp_proc();

DROP PROCEDURE IF EXISTS `temp_proc`;

-- change comment
ALTER TABLE `projects` MODIFY COLUMN `project_global_status` TINYINT(4)  NOT NULL DEFAULT 0 COMMENT 'global status (globally unified status definition - each state is a flag, but a job can only be in one state at a time.)';

