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
ADD COLUMN `keyword_description` VARCHAR(200) NULL COMMENT 'the keyword laden text at the top of portfolio'  AFTER `status` ,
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
COMMENT = 'List of privacy levels';

insert into `privacy_level` (id, name, description) values
(1, 'Only Me', 'Only you will be able to see this item, no-one else.'),
(2, 'People I Work With', 'Only people that you work with on HiretheWorld will be able to see this item.'),
(3, 'HiretheWorld Members', 'Other HiretheWorld members will be able to see this item.'),
(4, 'Everyone', 'Everyone can see this item, including search engines, like Google.');

-- What should the default privacy level be?
-- What does this mean for existing users?
-- does 'Only people I work with' mean 'Everyone I've ever worked with on HTW', or 'Everyone I'm currently working with on HTW'?

CREATE TABLE `skills_and_subcategories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `is_subcategory` tinyint(1) NULL DEFAULT 0,
  `fr_ready` tinyint(1) not null default 0,
  PRIMARY KEY (`id`),
  KEY `id_category` (`id`,`category_id`)
)
COMMENT = 'Merged list of Skills and SubCategories';

CREATE TABLE `portfolio_skills` (
  `skill_id` int(11) NOT NULL,
  `portfolio_item_id` int(11) NOT NULL,
  PRIMARY KEY (`skill_id`,`portfolio_item_id`)
)
COMMENT = 'Link portfolio items to skills_and_subcategories table';

CREATE TABLE `portfolio_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `comment_id` int(11) NOT NULL,
  `portfolio_item_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `portfolio_comment` (`portfolio_item_id`,`comment_id`),
  KEY `comment` (`comment_id`)
);

CREATE  TABLE `portfolio_sets` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `user_id` INT(11) NOT NULL ,
  `cover_item_id` INT(11) NULL ,
  `title` VARCHAR(255) NULL ,
  `sort_order` INT NULL COMMENT 'Sort order of this set within the portfolio.' ,
  `privacy_level_id` INT(11) NULL ,
  PRIMARY KEY (`id`, `user_id`) );


CREATE  TABLE `portfolio_sections` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `title` varchar(100) not null,
  PRIMARY KEY (`id`) )
COMMENT = 'Lists available profile sections';

insert into `portfolio_sections` (id, title) values
(1, 'About'),
(2, 'Skills'),
(3, 'Work Experience'),
(4, 'Education');

CREATE  TABLE `users_portfolio_sections` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `user_id` INT(11) NOT NULL ,
  `portfolio_section_id` TINYINT NOT NULL ,
  `privacy_level_id` INT(11) NULL ,
  `sort_order` INT NULL COMMENT 'Sort order of this section within the profile.' ,
  PRIMARY KEY (`id`, `user_id`) )
COMMENT = 'One row per profile section, per user.';


/**********************************************************

	Migrate existing profiles over to use users_profile_sections
	create default records for each existing users profile, one each for: About, Skills, Work Experience & Education

**********************************************************/


-- About, id == 1
insert into `users_portfolio_sections` (user_id, portfolio_section_id, privacy_level_id, sort_order)
select
id as user_id,
1 as portfolio_section_id,
4 as privacy_level_id,
1 as sort_order
from users;
-- Skills, id == 2
insert into `users_portfolio_sections` (user_id, portfolio_section_id, privacy_level_id, sort_order)
select
id as user_id,
2 as portfolio_section_id,
4 as privacy_level_id,
1 as sort_order
from users;
-- Work Experience, id == 3
insert into `users_portfolio_sections` (user_id, portfolio_section_id, privacy_level_id, sort_order)
select
id as user_id,
3 as portfolio_section_id,
4 as privacy_level_id,
1 as sort_order
from users;
-- Education, id == 4
insert into `users_portfolio_sections` (user_id, portfolio_section_id, privacy_level_id, sort_order)
select
id as user_id,
4 as portfolio_section_id,
4 as privacy_level_id,
1 as sort_order
from users;


/*****************************************************

    Move the skills and subcategories into the new skills_and_subcategories table

*****************************************************/

-- migrate skills over
insert into `skills_and_subcategories`
(id, name, category_id)
select * from skills;

-- migrate subcategories over
insert into `skills_and_subcategories`
(id, name, category_id, is_subcategory, fr_ready)
select id, name, category_id, 1 as subcategory_flag, fr_ready from subcategories;

/*****************************************************

    Drop old tables

*****************************************************/
drop table skills;
drop table subcategories;

/*****************************************************

    Create views so that the application can carry on using skills and subcategories without noticing

*****************************************************/

create or replace view subcategories as
(
    select id, name, category_id, fr_ready from `skills_and_subcategories`
    where is_subcategory = 1
);

create or replace view skills as
(
    select id, name, category_id from `skills_and_subcategories`
    where is_subcategory = 0
);


/*****************************************************

    Migrate the existing portfolio items from categories to skills_and_categories

*****************************************************/

-- TODO