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
update skills set name = '3Ds Max' where id = 1292;
update skills set name = 'Infographics' where id = 1196;
update skills set name = 'QuickBooks & Quicken' where id = 1172;
update skills set name = 'Brochure Design' where id = 1207;
update skills set name = 'Google SketchUp' where id = 1280;
update skills set name = 'Packaging Design' where id = 332;

-- Add some new skills
insert into skills (name, category_id) values ('Adobe Premiere', 6);
set @abobe_premier = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Stationery Design', 6);
set @stationery_design = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Visual Effects (VFX)', 13);
set @vfx = LAST_INSERT_ID();
insert into skills (name, category_id) values ('C#', 1);
set @c_sharp = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Vegas Pro', 6);
set @vegas_pro = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Shopify', 1);
set @shopify = LAST_INSERT_ID();
insert into skills (name, category_id) values ('eCommerce', 1);
set @ecommerce = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Zen Cart', 1);
set @zen_cart = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Infosphere Datastage', 11);
set @infosphere = LAST_INSERT_ID();
insert into skills (name, category_id) values ('UNIX', 14);
set @unix = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Linux', 14);
set @linux = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Oracle Database', 11);
set @oracle = LAST_INSERT_ID();
insert into skills (name, category_id) values ('PL/SQL', 11);
set @pl_sql = LAST_INSERT_ID();
insert into skills (name, category_id) values ('Finance', 9);
set @finance = LAST_INSERT_ID();

-- Delete some un-used junk
delete from fr_jobs_skills where skill_id in (select id from skills where name like 'Etc.%');
delete from skills where name like 'Etc.%';

-- Add categories for all skills

-- Put Corel, InDesign, Creative Suite, Logo Design, Branding, Illustration,
-- Infographics, Grphic Design, Web Design, 'Packaging Design'
-- into Design/Graphics
update skills set category_id = 13 where id in (161, 131, 1192, 1049, 1062, 274, 1196, 82, 33, 332);
-- Put '2D Animation', '3D Animation', '3D Modelling', '3Ds Max', Maya
-- into Design/Graphics
update skills set category_id = 13 where id in (216, 1338, 1305, 1292, 1132);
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
-- Consolidate Banner Ad Design
update users_skills   set skill_id = 1283 where skill_id in (1037);
update fr_jobs_skills set skill_id = 1283 where skill_id in (1037);
delete from skills where id in (1037);
-- Consolidate Cover Design
update users_skills   set skill_id = 737 where skill_id in (1191, 1286, 1330);
update fr_jobs_skills set skill_id = 737 where skill_id in (1191, 1286, 1330);
delete from skills where id in (1191, 1286, 1330);
-- Consolidate 'Packaging Design'
update users_skills   set skill_id = 332 where skill_id in (1284);
update fr_jobs_skills set skill_id = 332 where skill_id in (1284);
delete from skills where id in (1284);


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
update users_skills   set skill_id = 27 where skill_id in (1262, 1282);
update fr_jobs_skills set skill_id = 27 where skill_id in (1262, 1282);
delete from skills where id in (1262, 1282);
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

    Consolidate Accounting stuff

//////////////////////////////////////////*/
-- Consolidate Quicken/QuickBooks
update users_skills   set skill_id = 1172 where skill_id in (1182);
update fr_jobs_skills set skill_id = 1172 where skill_id in (1182);
delete from skills where id in (1182);
-- Consolidate Accounts Payable, Accounting/Bookkeeping/Financial Analysis, Account Receivable, Accounting and Bookkeeping, Accounting software & accounts Payable, Accounting Experience - into Accounting
-- Special case - some users using 702 (Accounts Payable) are also using 387 (Accounting), so just delete rows like this
delete from users_skills where user_id in (5059, 5897) and skill_id in (702, 1184);
update users_skills   set skill_id = 387 where skill_id in (702, 1168, 1184, 1337, 1424, 1148);
-- Special case - there's one job using 702 (Accounts Payable) and also using 387 (Accounting), so just delete rows like this
delete from fr_jobs_skills where job_id = 85 and skill_id = 702;
update fr_jobs_skills set skill_id = 387 where skill_id in (702, 1168, 1184, 1337, 1424, 1148);
delete from skills where id in (702, 1168, 1184, 1337, 1424, 1148);
-- Consolidate 'Accounting/Bookkeeping/Financial Analysis', 'Financial Statement', 'Financial Reporting', 'Financial Management' - into 'Finance'
update users_skills   set skill_id = @finance where skill_id in (1168, 1177, 1183, 1316);
update fr_jobs_skills set skill_id = @finance where skill_id in (1168, 1177, 1183, 1316);
delete from skills where id in (1168, 1177, 1183, 1316);


/*//////////////////////////////////////////

    Consolidate 3D skills

//////////////////////////////////////////*/
-- Consolidate '3D Modelling'
update users_skills   set skill_id = 1305 where skill_id in (1281, 1090, 1126);
update fr_jobs_skills set skill_id = 1305 where skill_id in (1281, 1090, 1126);
delete from skills where id in (1281, 1090, 1126);
-- Consolidate '3Ds Max'
update users_skills   set skill_id = 1292 where skill_id in (1185, 1309, 1074, 1260, 1144);
update fr_jobs_skills set skill_id = 1292 where skill_id in (1185, 1309, 1074, 1260, 1144);
delete from skills where id in (1185, 1309, 1074, 1260, 1144);
-- Consolidate 'Maya'
update users_skills   set skill_id = 1132 where skill_id in (1134);
update fr_jobs_skills set skill_id = 1132 where skill_id in (1134);
delete from skills where id in (1134);
-- Consolidate 'Google SketchUp'
update users_skills   set skill_id = 1280 where skill_id in (1299);
update fr_jobs_skills set skill_id = 1280 where skill_id in (1299);
delete from skills where id in (1299);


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
(129, @abobe_premier, 10, 5, 2011, NULL)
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
(2151, @stationery_design, 5, 4, 2011, NULL)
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
(5878, @vfx, 8, 5, 2011, NULL)
;

delete from users_skills where user_id = 5913 and skill_id = 1180;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Asp.net,c#
(5913, 1020, 4, 3, 2011, NULL),
(5878, @c_sharp, 4, 3, 2011, NULL)
;

delete from users_skills where user_id = 5996 and skill_id = 1204;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Adobe Photoshop, Corel Draw, After Effect, Vegas Pro
(5996, 42, 6, 3, 2011, NULL),
(5996, 162, 6, 3, 2011, NULL),
(5996, 1083, 6, 3, 2011, NULL),
(5996, @vegas_pro, 6, 3, 2011, NULL)
;

delete from users_skills where user_id = 6015 and skill_id = 1220;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Shopify,wordpress and e-commerce
(6015, @shopify, 8, 5, 2011, NULL),
(6015, 23, 8, 5, 2011, NULL),
(6015, @ecommerce, 8, 5, 2011, NULL)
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
(6409, @zen_cart, 2, 3, 2011, NULL),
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
(6564, @infosphere, 3, 2, 2011, NULL),
(6564, @unix, 3, 2, 2011, NULL),
(6564, @pl_sql, 3, 2, 2011, NULL),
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

delete from users_skills where user_id = 1989;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Logo and Branding
(1989, 1049, 6, 4, 2011, NULL),
(1989, 1062, 6, 4, 2011, NULL),
-- Infographics and Illustration
(1989, 1196, 2, 5, 2011, NULL),
(1989, 274, 2, 5, 2011, NULL),
-- Graphic Designs and Concept
(1989, 82, 6, 5, 2011, NULL),
-- Print Ads and Stationery Designs
(1989, 1097, 5, 5, 2011, NULL),
(1989, @stationery_design, 5, 5, 2011, NULL),
-- Web Pages Designs
(1989, 33, 2, 5, 2011, NULL)
;

delete from users_skills where user_id = 6047 and skill_id = 1230;
insert into users_skills
(user_id, skill_id, experience, `level`, last_used, description)
values
-- Logo and Branding
(6047, 1049, 4, 5, 2011, NULL),
(6047, 1062, 4, 5, 2011, NULL)
;

/*//////////////////////////////////////


	TODO:
		- remove unused skills that are no longer being used because of the above
		- check to make sure that the above section doesn;t delete users_skills rows where is shouldn't -
			make user where clauses are specific enough in all cases

///////////////////////////////////////*/

