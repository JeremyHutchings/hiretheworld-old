ALTER TABLE `skills`
ADD COLUMN `long_name` TEXT NULL  AFTER `name`,
ADD COLUMN `description` TEXT NULL  AFTER `long_name`
;


ALTER TABLE `categories`
ADD COLUMN `long_name` TEXT NULL  AFTER `name`,
ADD COLUMN `description` TEXT NULL  AFTER `long_name`
;

/*//////////////////////////////////////////

    Tidy up skills

//////////////////////////////////////////*/


-- Rename Some Skills
update skills set name = 'Adobe PageMaker' where id = 1293;
update skills set name = 'QuarkXPress' where id = 992;
update skills set name = 'Microsoft Access' where id = 31;
update skills set name = 'MySQL' where id = 31;

-- Add categories for some skills
-- Put Corel, InDesign, Creative Suite into Design/Graphics
update skills set category = 13 where id in (161, 131, 1192);
-- Put Dreamweaver, Joomla into Software & Web Development
update skills set category = 1 where id in (993, 1058);


/*//////////////////////////////////////////

    Consolidate Creative Suite

//////////////////////////////////////////*/
update users_skills set skill_id = 1192 where skill_id in (1089, 1129, 1441, 738, 1400, 1322, 1396);
delete from skills where id in (1089, 1129, 1441, 738, 1400, 1322, 1396);
-- Consolidate Photoshop
update users_skills set skill_id = 42 where skill_id in (1140, 998, 1259);
delete from skills where id in (1140, 998, 1259);
-- Consolidate Illustrator
update users_skills set skill_id = 43 where skill_id in (997, 1257);
delete from skills where id in (997, 1257);
-- Consolidate InDesign
update users_skills set skill_id = 131 where skill_id in (1099);
delete from skills where id in (1099);
-- Consolidate Flash
update users_skills set skill_id = 27 where skill_id in (1262);
delete from skills where id in (1262);
-- Consolidate Dreamweaver
update users_skills set skill_id = 993 where skill_id in (1151, 1308);
delete from skills where id in (1151, 1308);
-- Consolidate PageMaker
update users_skills set skill_id = 1293 where skill_id in (1437);
delete from skills where id in (1437);



-- Consolidate CorelDraw
update users_skills set skill_id = 161 where skill_id in (169, 1012, 1436);
delete from skills where id in (169, 1012, 1436);
-- Consolidate QuarkXPress
update users_skills set skill_id = 992 where skill_id in (1069, 1235);
delete from skills where id in (1069, 1235);


/*//////////////////////////////////////////

    Consolidate Microsoft Office

//////////////////////////////////////////*/
update users_skills set skill_id = 1033 where skill_id in (1128, 1129, 1193, 1163, 1031, 1029);
delete from skills where id in (1128, 1129, 1193, 1163, 1031, 1029);
-- Consolidate Excel
update users_skills set skill_id = 388 where skill_id in (1344, 1175);
delete from skills where id in (1344, 1175);
-- Consolidate Word
update users_skills set skill_id = 1423 where skill_id in (1345);
delete from skills where id in (1345);
-- Consolidate Powerpoint
update users_skills set skill_id = 1339 where skill_id in (1346);
delete from skills where id in (1346);
-- Consolidate Access
update users_skills set skill_id = 31 where skill_id in (1347);
delete from skills where id in (1347);


/*//////////////////////////////////////////

    Split up people who've entered one single skill
    like this:
        'Infosphere Datastage, Unix, PL/SQL, HTML'
    into separate skills. Create any new skills required.

//////////////////////////////////////////*/

delete from users_skills where user_id = 6222;
insert into user_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
(6222, 43, 6, 4, 2011, 'All depends on the project and prize money...I am ready to give the ultimate effort...if paid well..'),
(6222, 42, 6, 4, 2011, 'All depends on the project and prize money...I am ready to give the ultimate effort...if paid well..'),
(6222, 161, 6, 4, 2011, 'All depends on the project and prize money...I am ready to give the ultimate effort...if paid well..')
;

delete from users_skills where user_id = 129;
insert into user_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
(129, 42, 10, 5, 2011, 'All about design graphic, animation, video editing'),
(129, 43, 10, 5, 2011, 'All about design graphic, animation, video editing'),
(129, 27, 10, 5, 2011, 'All about design graphic, animation, video editing'),
(129, 993, 10, 5, 2011, 'All about design graphic, animation, video editing'),
(129, 131, 10, 5, 2011, 'All about design graphic, animation, video editing'),

(129, 13, 10, 5, 2011, 'web design , coding, database'),
(129, 31, 10, 5, 2011, 'web design , coding, database'),
(129, 23, 10, 5, 2011, 'web design , coding, database'),
(129, 6, 10, 5, 2011, 'web design , coding, database'),
(129, 1058, 10, 5, 2011, 'web design , coding, database'),
;



