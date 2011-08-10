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
    VALUES  ('20', 'Web Page', '1-5 uncoded web pages', 250),
        ('22', 'Clothing', 'T-shirt or other clothing design', 250);

/* Fixing name of Ad Banner to Banner Ad */


UPDATE dt_project_types SET NAME = 'Banner Ad' WHERE NAME = 'Ad Banner';

/* Alter dt_projects to add a new column - organization_name */


ALTER TABLE `dt_projects` ADD COLUMN `organization_name` MEDIUMTEXT NOT NULL AFTER `tagline`;

/* creating the new table contest_new_drafts for user logged-out drafts */


CREATE TABLE contest_new_drafts (
    `id` INT(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `project_type_id` SMALLINT(6),
    `name` CHAR(60),
    `public_description` CHAR(160),
    `budget_type_id` SMALLINT(2),
    `organization_name` MEDIUMTEXT,
    `length` SMALLINT(6),
    `saved` DATETIME    
);

/* Add the organization_description column to the contest_new_drafts table */

ALTER TABLE contest_new_drafts ADD COLUMN organization_description MEDIUMTEXT AFTER organization_name;

/* Set all question types of NULL to 1 (forgot to when I created the column) */


UPDATE contest_questions SET TYPE = 1 WHERE TYPE IS NULL;

/* Add flags to the shared dt_project_styles and contest_answers tables for distinguishing dt_project and contest_new_drafts ids */


ALTER TABLE contest_answers ADD COLUMN belongs_to_draft TINYINT(1);
UPDATE contest_answers SET belongs_to_draft = 0;

ALTER TABLE dt_projects_styles ADD COLUMN belongs_to_draft TINYINT(1);
UPDATE dt_projects_styles SET belongs_to_draft = 0;

/* Updates the index of contest_answers and dt_projects_styles (styles PK as well) to include belongs_to_draft */


ALTER TABLE `htw`.`contest_answers` DROP KEY `idx_project_id_question_id`, ADD UNIQUE `idx_project_id_question_id` (`project_id`, `question_id`, `belongs_to_draft`);
ALTER TABLE `htw`.`dt_projects_styles` DROP KEY `project_style`, ADD INDEX `project_style` (`project_id`, `style_id`, `belongs_to_draft`);
ALTER TABLE `htw`.`dt_projects_styles` CHANGE `belongs_to_draft` `belongs_to_draft` TINYINT(1) NOT NULL,    DROP PRIMARY KEY,     ADD PRIMARY KEY(`project_id`, `style_id`, `belongs_to_draft`);

/* add new features available */


INSERT INTO contest_features_available (`code`,`name`,`description`,`price`) VALUES
('sm','Stealth Mode','Want to keep your contest out of the public eye? Stealth mode requires every designer to sign a Non Disclosure Agreement prior to seeing your contest details.  Your contest is also excluded from search engines such as Google and Bing', 69),
('see2','Search Engine Exclusion','Keep your entries out of public search engines suchs as Google and Bing.',39),
('bm','Blind Mode','During the course of the contest individual entries are only viewable by either yourself or the designer who submitted the entry.  This ensures that each of your designs are completely unique, but also makes it harder for the design community to understand your overall preferences.  You should only choose this option if you intend to be very active in the day to day running of your contest.  All entries will be made public at the end of the contest.',149);