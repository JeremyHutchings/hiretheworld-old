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
update skills set name = 'Javascript' where id = 994;
update skills set name = '2D Animation' where id = 216;
update skills set name = '3D Animation' where id = 1338;
update skills set name = '3D Modelling' where id = 1305;
update skills set name = 'Infographics' where id = 1196;

-- Add some new skills
insert into skills (id, name, category_id) values (1500, 'Adobe Premiere', 6);
insert into skills (id, name, category_id) values (1501, 'Stationery Design', 6);
insert into skills (id, name, category_id) values (1502, 'Visual Effects (VFX)', 13);
insert into skills (id, name, category_id) values (1503, 'C#', 1);
insert into skills (id, name, category_id) values (1504, 'Vegas Pro', 6);
insert into skills (id, name, category_id) values (1505, 'Shopify', 1);
insert into skills (id, name, category_id) values (1506, 'eCommerce', 1);
insert into skills (id, name, category_id) values (1507, 'Zen Cart', 1);
insert into skills (id, name, category_id) values (1508, 'Infosphere Datastage', 11);
insert into skills (id, name, category_id) values (1509, 'UNIX', 14);
insert into skills (id, name, category_id) values (1510, 'Linux', 14);
insert into skills (id, name, category_id) values (1511, 'Oracle Database', 11);
insert into skills (id, name, category_id) values (1512, 'PL/SQL', 11);

-- Add categories for all skills

-- Put Corel, InDesign, Creative Suite, Logo Design, Branding, Illustration,
-- Infographics
-- into Design/Graphics
update skills set category_id = 13 where id in (161, 131, 1192, 1049, 1062, 274, 1196);
-- Put Dreamweaver, Joomla, HTML, HTML5 into Software & Web Development
update skills set category_id = 1 where id in (993, 1058, 292, 232);

/*//////////////////////////////////////////

    Consolidate HTML, CSS, etc

//////////////////////////////////////////*/
-- Consolidate HTML
update users_skills   set skill_id = 292 where skill_id in (146);
-- Special case - there's one job using 146 (XHTML) and it's also using 292 (HTML), so just delete rows like this
delete from fr_jobs_skills where job_id = 164 and skill_id = 146;
-- Do the rest
update fr_jobs_skills set skill_id = 292 where skill_id in (146);

delete from skills where id in (146);
-- Consolidate javascript
update users_skills   set skill_id = 292 where skill_id in (146);
update fr_jobs_skills set skill_id = 292 where skill_id in (146);
delete from skills where id in (146);


/*//////////////////////////////////////////

    Consolidate * Design/ * Designer type stuff

//////////////////////////////////////////*/
-- Consolidate Logo Design
update users_skills   set skill_id = 1049 where skill_id in (1160, 1075, 1335, 1261, 1340, 1327, 1463);
update fr_jobs_skills set skill_id = 1049 where skill_id in (1160, 1075, 1335, 1261, 1340, 1327, 1463);
delete from skills where id in (1160, 1075, 1335, 1261, 1340, 1327, 1463);
-- Consolidate Branding
update users_skills   set skill_id = 1062 where skill_id in (1303);
update fr_jobs_skills set skill_id = 1062 where skill_id in (1303);
delete from skills where id in (1303);
-- Consolidate Illustration
update users_skills   set skill_id = 274 where skill_id in (1226);
update fr_jobs_skills set skill_id = 274 where skill_id in (1226);
delete from skills where id in (1226);
-- Consolidate Print Design
update users_skills   set skill_id = 1097 where skill_id in (1249, 1285, 1162);
update fr_jobs_skills set skill_id = 1097 where skill_id in (1249, 1285, 1162);
delete from skills where id in (1249, 1285, 1162);


/*//////////////////////////////////////////

    Consolidate Creative Suite

//////////////////////////////////////////*/
-- Consolidate Creative Suite
update users_skills   set skill_id = 1192 where skill_id in (1089, 1129, 1441, 738, 1400, 1322, 1396);
update fr_jobs_skills set skill_id = 1192 where skill_id in (1089, 1129, 1441, 738, 1400, 1322, 1396);
delete from skills where id in (1089, 1129, 1441, 738, 1400, 1322, 1396);
-- Consolidate Photoshop
update users_skills   set skill_id = 42 where skill_id in (1140, 998, 1259);
update fr_jobs_skills set skill_id = 42 where skill_id in (1140, 998, 1259);
delete from skills where id in (1140, 998, 1259);
-- Consolidate Illustrator
update users_skills   set skill_id = 43 where skill_id in (997, 1257);
update fr_jobs_skills set skill_id = 43 where skill_id in (997, 1257);
delete from skills where id in (997, 1257);
-- Consolidate InDesign
update users_skills   set skill_id = 131 where skill_id in (1099);
update fr_jobs_skills set skill_id = 131 where skill_id in (1099);
delete from skills where id in (1099);
-- Consolidate Flash
update users_skills   set skill_id = 27 where skill_id in (1262);
update fr_jobs_skills set skill_id = 27 where skill_id in (1262);
delete from skills where id in (1262);
-- Consolidate Dreamweaver
update users_skills   set skill_id = 993 where skill_id in (1151, 1308);
update fr_jobs_skills set skill_id = 993 where skill_id in (1151, 1308);
delete from skills where id in (1151, 1308);
-- Consolidate PageMaker
update users_skills   set skill_id = 1293 where skill_id in (1437);
update fr_jobs_skills set skill_id = 1293 where skill_id in (1437);
delete from skills where id in (1437);
-- Consolidate After Effects
update users_skills   set skill_id = 1083 where skill_id in (1318);
update fr_jobs_skills set skill_id = 1083 where skill_id in (1318);
delete from skills where id in (1318);


-- Consolidate CorelDraw
update users_skills   set skill_id = 161 where skill_id in (169, 1012, 1436);
update fr_jobs_skills set skill_id = 161 where skill_id in (169, 1012, 1436);
delete from skills where id in (169, 1012, 1436);
-- Consolidate QuarkXPress
update users_skills   set skill_id = 992 where skill_id in (1069, 1235);
update fr_jobs_skills set skill_id = 992 where skill_id in (1069, 1235);
delete from skills where id in (1069, 1235);


/*//////////////////////////////////////////

    Consolidate Microsoft Office

//////////////////////////////////////////*/
-- Consolidate Office
update users_skills   set skill_id = 1033 where skill_id in (1128, 1129, 1193, 1163, 1031, 1029);
update fr_jobs_skills set skill_id = 1033 where skill_id in (1128, 1129, 1193, 1163, 1031, 1029);
delete from skills where id in (1128, 1129, 1193, 1163, 1031, 1029);
-- Consolidate Excel
update users_skills   set skill_id = 388 where skill_id in (1344, 1175);
update fr_jobs_skills set skill_id = 388 where skill_id in (1344, 1175);
delete from skills where id in (1344, 1175);
-- Consolidate Word
update users_skills   set skill_id = 1423 where skill_id in (1345);
update fr_jobs_skills set skill_id = 1423 where skill_id in (1345);
delete from skills where id in (1345);
-- Consolidate Powerpoint
update users_skills   set skill_id = 1339 where skill_id in (1346);
update fr_jobs_skills set skill_id = 1339 where skill_id in (1346);
delete from skills where id in (1346);
-- Consolidate Access
update users_skills   set skill_id = 31 where skill_id in (1347);
update fr_jobs_skills set skill_id = 31 where skill_id in (1347);
delete from skills where id in (1347);

/*//////////////////////////////////////////

    Consolidate Programming stuff

//////////////////////////////////////////*/
-- Consolidate Java
update users_skills   set skill_id = 98 where skill_id in (1006);
update fr_jobs_skills set skill_id = 98 where skill_id in (1006);
delete from skills where id in (1006);

/*//////////////////////////////////////////

    Split up people who've entered multiple skills
    like this:
        'Infosphere Datastage, Unix, PL/SQL, HTML'
        'Logo/ Branding using Adobe Illustrator'
        'Logo Design and Branding'
        'Logo Design(brand identity)'
        'Logo/ Branding using Adobe Illustrator'
    into separate skills.

    Create any new skills required.
    Split on: , / and & ( using

//////////////////////////////////////////*/

/*//////////////////////////////////////////

    Stuff with commas

//////////////////////////////////////////*/

delete from users_skills where user_id = 6222;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- AI, PSD, CDR
(6222, 43, 6, 4, 2011, NULL),
(6222, 42, 6, 4, 2011, NULL),
(6222, 161, 6, 4, 2011, NULL)
;

delete from users_skills where user_id = 129;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Photoshop,Illustrator,dreamweaver,flash,indesign
(129, 42, 10, 5, 2011, NULL),
(129, 43, 10, 5, 2011, NULL),
(129, 27, 10, 5, 2011, NULL),
(129, 993, 10, 5, 2011, NULL),
(129, 131, 10, 5, 2011, NULL),
-- Php, MSQL, Joomla, Wordpress, CSS
(129, 13, 10, 5, 2011, NULL),
(129, 31, 10, 5, 2011, NULL),
(129, 23, 10, 5, 2011, NULL),
(129, 6, 10, 5, 2011, NULL),
(129, 1058, 10, 5, 2011, NULL),
-- after effect, adobe premier
(129, 1083, 10, 5, 2011, NULL),
(129, 1500, 10, 5, 2011, NULL)
;

delete from users_skills where user_id = 179 and skill_id = 1393;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- html, css
(179, 292, 3, 2, 2011, NULL),
(179, 6, 3, 2, 2011, NULL)
;

delete from users_skills where user_id = 2151;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Logo, Stationery designer
(2151, 1049, 5, 4, 2011, NULL),
(2151, 1501, 5, 4, 2011, NULL)
;

delete from users_skills where user_id = 2959;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Microsoft Office (Excel,Word,PP ..)
(2959, 1033, 10, 4, 2011, NULL),
(2959, 388, 10, 4, 2011, NULL),
(2959, 1423, 10, 4, 2011, NULL),
(2959, 1339, 10, 4, 2011, NULL),
-- Adobe softwares (Photoshop, Illustrator, Indesign
(2959, 42, 6, 4, 2011, NULL),
(2959, 43, 6, 4, 2011, NULL),
(2959, 131, 6, 4, 2011, NULL),
-- Javascript, CSS ..
(2959, 994, 6, 1, 2011, NULL),
(2959, 6, 6, 1, 2011, NULL)
;

delete from users_skills where user_id = 5878;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- 3d modeling, Animation and VFX
(5878, 1305, 8, 5, 2011, NULL),
(5878, 1338, 8, 5, 2011, NULL),
(5878, 1502, 8, 5, 2011, NULL)
;

delete from users_skills where user_id = 5913 and skill_id = 1180;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Asp.net,c#
(5913, 1020, 4, 3, 2011, NULL),
(5878, 1503, 4, 3, 2011, NULL)
;

delete from users_skills where user_id = 5996 and skill_id = 1204;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Adobe Photoshop, Corel Draw, After Effect, Vegas Pro
(5996, 42, 6, 3, 2011, NULL),
(5996, 162, 6, 3, 2011, NULL),
(5996, 1083, 6, 3, 2011, NULL),
(5996, 1504, 6, 3, 2011, NULL)
;

delete from users_skills where user_id = 6015 and skill_id = 1220;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Shopify,wordpress and e-commerce
(6015, 1505, 8, 5, 2011, NULL),
(6015, 23, 8, 5, 2011, NULL),
(6015, 1506, 8, 5, 2011, NULL)
;

delete from users_skills where user_id = 6243;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Corel draw, adobe illustrator
(6243, 161, 8, 5, 2011, NULL),
(6243, 43, 8, 5, 2011, NULL)
;

delete from users_skills where user_id = 6272;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Corel Draw, Adobe Photoshop, Flash
(6272, 161, 10, 1, 2011, NULL),
(6272, 42, 10, 1, 2011, NULL),
(6272, 27, 10, 1, 2011, NULL)
;

delete from users_skills where user_id = 6369;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Adobe Photoshop, Illustrator
(6369, 42, 5, 3, 2011, NULL),
(6369, 43, 5, 3, 2011, NULL)
;



delete from users_skills where user_id = 6409 and skill_id = 1321;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- CSS, HTML, PHP, MYSQL, ZENCART, JAVA
(6409, 6, 2, 3, 2011, NULL),
(6409, 292, 2, 3, 2011, NULL),
(6409, 13, 2, 3, 2011, NULL),
(6409, 33, 2, 3, 2011, NULL),
(6409, 1507, 2, 3, 2011, NULL),
(6409, 98, 2, 3, 2011, NULL)
;


delete from users_skills where user_id = 6507;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Microsoft Office, Excel, Access, PowerPoint, Word
(6507, 1033, 10, 4, 2011, NULL),
(6507, 388, 10, 4, 2011, NULL),
(6507, 31, 10, 4, 2011, NULL),
(6507, 1339, 10, 4, 2011, NULL),
(6507, 1423, 10, 4, 2011, NULL),
-- HTML 4.01 / HTML5 / XHTML 1.0 / CSS 2.0 / CSS 3.0
(6507, 292, 3, 3, 2011, NULL),
(6507, 232, 3, 3, 2011, NULL),
(6507, 6, 3, 3, 2011, NULL)
;

delete from users_skills where user_id = 6564 and skill_id = 1416;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Infosphere Datastage, Unix, PL/SQL, HTML
(6564, 1508, 3, 2, 2011, NULL),
(6564, 1509, 3, 2, 2011, NULL),
(6564, 1512, 3, 2, 2011, NULL),
(6564, 292, 3, 2, 2011, NULL)
;


/*//////////////////////////////////////////

    Stuff with ands

//////////////////////////////////////////*/

delete from users_skills where user_id = 1477 and skill_id = 1218;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- HTML and CSS
(1477, 292, 3, 4, 2011, NULL),
(1477, 6, 3, 4, 2011, NULL)
;

delete from users_skills where user_id = 1989 and skill_id = 1218;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Logo and Branding
(1989, 1049, 6, 4, 2011, NULL),
(1989, 1062, 6, 4, 2011, NULL),
-- Infographics and Illustration
(1989, 1196, 2, 5, 2011, NULL),
(1989, 274, 2, 5, 2011, NULL)
;


/*//////////////////////////////////////


	TODO:
		- remove unused skills that are no longer being used because of the above
		- check to make sure that the above section doesn;t delete users_skills rows where is shouldn't -
			make user where clauses are specific enough in all cases

///////////////////////////////////////*/