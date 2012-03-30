-- /*
--
--     Tiny bit of skills tidying, just for old times sake ;)
--
-- */
set @graphic_design = 1983;
set @print_design = 1990;
set @stationery_design = 1991;
set @logo_design = 1986;
set @website_design = 1993;
set @book_cover_design = 1988;
set @packaging_design = 1985;
set @banner_ad_design = 1977;

update skills_and_subcategories set name = 'Print Design' where id = @print_design;

insert into `skills_and_subcategories` (`name`, `category_id`, `is_subcategory`, `fr_ready`, `display_order`) values ('Icon Design', 25, 0, 1, 0);
set @icon_design = LAST_INSERT_ID();
insert into `skills_and_subcategories` (`name`, `category_id`, `is_subcategory`, `fr_ready`, `display_order`) values ('Button Design', 25, 0, 1, 0);
set @button_design = LAST_INSERT_ID();

-- /*
--
--     Add a table that holds a list of default skills that go with each contest type.
--
-- */
CREATE  TABLE `dt_project_types_skills` (
  `project_type_id` INT NOT NULL ,
  `skill_id` INT NOT NULL ,
  PRIMARY KEY (`project_type_id`, `skill_id`) )
COMMENT = 'Associates a default list of skills with a contest type.';

-- insert default skills for various contest types:

-- Logo Design
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (1, @graphic_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (1, @logo_design);
-- Web Design
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (33, @graphic_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (33, @website_design);
-- Book Cover
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (15, @graphic_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (15, @book_cover_design);
-- Stationery
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (13, @graphic_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (13, @print_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (13, @stationery_design);
-- Print
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (17, @graphic_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (17, @print_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (17, @stationery_design);
-- Packaging Design
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (18, @graphic_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (18, @packaging_design);
-- Banner Ad Design
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (9, @graphic_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (9, @banner_ad_design);
-- Button & Icon
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (7, @graphic_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (7, @button_design);
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (7, @icon_design);
-- Twitter Background
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (11, @graphic_design);
-- Custom
insert into `dt_project_types_skills` (`project_type_id`, `skill_id`) values (35, @graphic_design);


-- /*
--
--     If a user has won a contest, add the appropriate skill if they don't already have it. Use the dt_project_types_skills table determine the
--     appropriate skills to add. Use the number of contests won to determine skill level
--
--     Eg: If they've won a Web Design Contest, add the Web Design skill if they don't already have it.
--
-- */
insert ignore into `users_skills` (`user_id`, `skill_id`, `level`, `featured`)
select distinct
designer_id,
skill_id,
CASE
    WHEN (select count(*) from dt_projects_winners inner join dt_entries as dte on dt_projects_winners.entry_id = dte.id where dte.designer_id = dt_entries.designer_id) < 2 THEN 3
    WHEN (select count(*) from dt_projects_winners inner join dt_entries as dte on dt_projects_winners.entry_id = dte.id where dte.designer_id = dt_entries.designer_id) < 5 THEN 4
    ELSE 5
END as level,
0 as featured
from dt_projects_winners
inner join dt_entries on dt_projects_winners.entry_id = dt_entries.id
inner join dt_projects on dt_projects_winners.project_id = dt_projects.id
inner join dt_project_types_skills on dt_project_types_skills.project_type_id = dt_projects.project_type_id
where dt_projects_winners.confirmed is not null
and dt_projects.start_date is not null
and dt_projects.status = 4
;

-- /*
--
--     If a user doesn't have any featured skills, auto feature their top 5 skills
--
-- */

DELIMITER $$

DROP PROCEDURE IF EXISTS `create_featured_skills_if_none` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `create_featured_skills_if_none`()
BEGIN

    DECLARE v_user_id int(11);

    -- Select all users who have valid skills, but no featured skills
    DECLARE cur_user CURSOR FOR
      select distinct
      users.id
      from
      `users`
      right outer join users_skills on users.id = users_skills.user_id
      right outer join skills_and_subcategories on users_skills.skill_id = skills_and_subcategories.id
      where users.id is not null
      and (select count(*) from users_skills where user_id = users.id and featured = 1) = 0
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
                  inner join skills_and_subcategories on users_skills.skill_id = skills_and_subcategories.id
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

call `create_featured_skills_if_none`;
DROP PROCEDURE IF EXISTS `create_featured_skills_if_none`;
