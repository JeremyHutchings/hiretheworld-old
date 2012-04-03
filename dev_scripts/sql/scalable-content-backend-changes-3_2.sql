-- /*
--
--    Create new views that let us look at new skills that need tidying up
--
-- */
create or replace view `new_skills_to_fix` as
select
skills.id as skill_id,
skills.name as skill_name,
(select count(*) from users_skills where users_skills.skill_id = skills.id) as total_users,
(select user_id from users_skills where users_skills.skill_id = skills.id limit 1) as first_or_only_user_id,
(select count(*) from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id) as total_jobs,
(select job_id from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id limit 1) as first_or_only_job_id
from skills
where
((skills.id between (select max(id) - 500 as id from skills) and (select max(id) as id from skills)) and category_id is null)
or ((name like '%\\%' or name like '%,%' or name like '%(%' or name like '%&%' or name like '%/%' or name like '% and %') and category_id is null)
order by total_users desc, total_jobs desc
;

create or replace view `skills_overview` as
select
skills.id as skill_id,
skills.name as skill_name,
skills.category_id,
(select count(*) from users_skills where users_skills.skill_id = skills.id) as total_users,
(select user_id from users_skills where users_skills.skill_id = skills.id limit 1) as first_or_only_user_id,
(select count(*) from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id) as total_jobs,
(select job_id from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id limit 1) as first_or_only_job_id
from skills
order by total_users desc, total_jobs desc
;

-- /////////////////////////////////////////
--
--  Tidy up some skills
--
-- /////////////////////////////////////////

--  Assign named variables to categories
set @cat_software_and_web = 1;
set @cat_writing = 4;
set @cat_office_admin = 5;
set @cat_video_and_multimedia = 6;
set @cat_sales_and_marketing = 8;
set @cat_business = 9;
set @cat_databases = 11;
set @cat_design = 25;
set @cat_system_admin = 14;

-- Assign named variables to some skills_and_subcategories we'll be using

set @illustration = 1984;
set @graphic_design = 1983;

set @coreldraw = 161;
set @corelpainter = 1435;

set @book_design = 1988;

set @adobe_acrobat = 1106;
set @adobe_creative_suite = 1192;
set @adobe_photoshop = 42;
set @adobe_illustrator = 43;
set @adobe_flash = 27;
set @adobe_in_design = 131;
set @adobe_pagemaker = 1293;
set @adobe_fireworks = 349;
set @adobe_dreamweaver = 993;
set @adobe_after_effects = 1083;
set @adobe_soundbooth = 1851;

set @web_design = 1993;

set @web_development = 990;

set @php = 13;
set @django = 1155;
set @ruby = 1011;
set @ruby_on_rails = 1473;
set @wordpress = 23;
set @codeigniter = 2146;
set @asp_net = 1020;

set @cms = 1152;
set @joomla = 1058;

set @css = 6;
set @javascript = 994;

set @sql_azure = 1766;
set @mysql = 33;
set @database_dev = 446;

set @actionscript = 2224;

set @facebook = 2297;
set @twitter = 2246;

set @t_shirt_design = 1731;

set @article_rewriting = 1819;
set @article_writing = 1912;
set @ebook_writing = 1916;
set @blog_writing = 1071;


-- Add new skills where needed
insert into skills_and_subcategories (name, category_id) values ('Python', @cat_software_and_web);
set @python = LAST_INSERT_ID();


-- Put some skills into subcategories
-- Into Design
update skills_and_subcategories set category_id = @cat_design where id in (@coreldraw, @corelpainter, @t_shirt_design);
-- Into Software & Web
update skills_and_subcategories set category_id = @cat_software_and_web where id in (@django, @ruby, @ruby_on_rails, @codeigniter, @actionscript, @asp_net, @sql_azure);
-- Into Sales & Marketing
update skills_and_subcategories set category_id = @cat_sales_and_marketing where id in (@facebook, @twitter);

-- Rename some skills
update skills_and_subcategories set name = 'T-Shirt Design' where id = @t_shirt_design;
update skills_and_subcategories set name = 'ActionScript' where id = @actionscript;
update skills_and_subcategories set name = 'SQL Azure' where id = @sql_azure;
update skills_and_subcategories set name = 'Article Rewriting', category_id = @cat_writing where id = @article_rewriting;
update skills_and_subcategories set name = 'Blog Writing', category_id = @cat_writing where id = @blog_writing;


-- merge 737 Cover Design into 1988 Book Cover Design
update ignore users_skills   set skill_id = @book_design where skill_id in (737);
update ignore fr_jobs_skills set skill_id = @book_design where skill_id in (737);
delete from skills_and_subcategories where id in                           (737);
delete from users_skills where   skill_id in                               (737);
delete from fr_jobs_skills where skill_id in                               (737);

-- Consolidate CorelDraw
update ignore users_skills   set skill_id = @coreldraw where skill_id in (1737, 1864, 2183, 2237, 378);
update ignore fr_jobs_skills set skill_id = @coreldraw where skill_id in (1737, 1864, 2183, 2237, 378);
delete from skills_and_subcategories where id in                         (1737, 1864, 2183, 2237, 378);
delete from users_skills where   skill_id in                             (1737, 1864, 2183, 2237, 378);
delete from fr_jobs_skills where skill_id in                             (1737, 1864, 2183, 2237, 378);

-- Consolidate Ruby on Rails
update ignore users_skills   set skill_id = @ruby_on_rails where skill_id in (2219);
update ignore fr_jobs_skills set skill_id = @ruby_on_rails where skill_id in (2219);
delete from skills_and_subcategories where id in                             (2219);
delete from users_skills where   skill_id in                                 (2219);
delete from fr_jobs_skills where skill_id in                                 (2219);

-- Consolidate Joomla
update ignore users_skills   set skill_id = @joomla where skill_id in (1708);
update ignore fr_jobs_skills set skill_id = @joomla where skill_id in (1708);
delete from skills_and_subcategories where id in                      (1708);
delete from users_skills where   skill_id in                          (1708);
delete from fr_jobs_skills where skill_id in                          (1708);

-- Consolidate PHP
update ignore users_skills   set skill_id = @php where skill_id in (1703, 2270, 1505, 1349);
update ignore fr_jobs_skills set skill_id = @php where skill_id in (1703, 2270, 1505, 1349);
delete from skills_and_subcategories where id in                   (1703, 2270, 1505, 1349);
delete from users_skills where   skill_id in                       (1703, 2270, 1505, 1349);
delete from fr_jobs_skills where skill_id in                       (1703, 2270, 1505, 1349);


-- Consolidate and split 'PHP css' - 910
-- Consolidate and split 'Has good knowledge of PHP / MySQL' - 1404
-- Consolidate and split 'Php HIGH KNOWLEDGE of Joomla' - 1866
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @php, level from users_skills where skill_id in (910, 1404, 1866)
union
select user_id, @css, level from users_skills where skill_id in (910)
union
select user_id, @mysql, level from users_skills where skill_id in (910, 1404)
union
select user_id, @joomla, level from users_skills where skill_id in (1866)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @php from fr_jobs_skills where skill_id in (910, 1404, 1866)
union
select job_id, @css from fr_jobs_skills where skill_id in (910)
union
select job_id, @mysql from fr_jobs_skills where skill_id in (910, 1404)
union
select job_id, @joomla from fr_jobs_skills where skill_id in (1866)
;
delete from users_skills where skill_id in       (910, 1404, 1866);
delete from fr_jobs_skills where skill_id in     (910, 1404, 1866);
delete from skills_and_subcategories where id in (910, 1404, 1866);


-- Consolidate Web Developement
update ignore users_skills   set skill_id = @web_development where skill_id in (1248, 1170, 1493, 1036, 1081, 1905, 1763);
update ignore fr_jobs_skills set skill_id = @web_development where skill_id in (1248, 1170, 1493, 1036, 1081, 1905, 1763);
delete from skills_and_subcategories where id in                               (1248, 1170, 1493, 1036, 1081, 1905, 1763);
delete from users_skills where   skill_id in                                   (1248, 1170, 1493, 1036, 1081, 1905, 1763);
delete from fr_jobs_skills where skill_id in                                   (1248, 1170, 1493, 1036, 1081, 1905, 1763);

-- Consolidate Web Design
update ignore users_skills   set skill_id = @web_design where skill_id in (1857, 882, 2446, 1875, 269);
update ignore fr_jobs_skills set skill_id = @web_design where skill_id in (1857, 882, 2446, 1875, 269);
delete from skills_and_subcategories where id in                          (1857, 882, 2446, 1875, 269);
delete from users_skills where   skill_id in                              (1857, 882, 2446, 1875, 269);
delete from fr_jobs_skills where skill_id in                              (1857, 882, 2446, 1875, 269);

-- Consolidate and split 'web Design and Development' - 1758
-- Consolidate and split ' Web designs & Programming' - 2235
-- Consolidate and split 'WEB PROGRAMMING AND DESIGN FOR SOCIAL NETWORK SITE' - 922
-- Consolidate and split 'WEB DESIGN WEB PROGRAMMING/DEVELOPMENT/ SOCIAL NET' - 930
-- Consolidate and split 'WEB DEVELOPMENT SOCIAL NETWORK SITE' - 933
-- Consolidate and split 'Web/Programming/Design and Development' - 1314
-- Consolidate and split 'WEBSITE' - 1810
-- Consolidate and split 'Other - Web & Programming including create the too' - 2266
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @web_design, level from users_skills where skill_id in (1758, 2235, 922, 930, 933, 1314, 1810, 2266)
union
select user_id, @web_development, level from users_skills where skill_id in (1758, 2235, 922, 930, 933, 1314, 1810, 2266)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @web_design from fr_jobs_skills where skill_id in (1758, 2235, 922, 930, 933, 1314, 1810, 2266)
union
select job_id, @web_development from fr_jobs_skills where skill_id in (1758, 2235, 922, 930, 933, 1314, 1810, 2266)
;
delete from users_skills where skill_id in (1758, 2235, 922, 930, 933, 1314, 1810, 2266);
delete from fr_jobs_skills where skill_id in (1758, 2235, 922, 930, 933, 1314, 1810, 2266);
delete from skills_and_subcategories where id in (1758, 2235, 922, 930, 933, 1314, 1810, 2266);

-- Consolidate and split 'Ruby/Python' - 1530
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @python, level from users_skills where skill_id = 1530
union
select user_id, @ruby, level from users_skills where skill_id = 1530
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @python from fr_jobs_skills where skill_id = 1530
union
select job_id, @ruby from fr_jobs_skills where skill_id = 1530
;
delete from users_skills where skill_id in       (1530);
delete from fr_jobs_skills where skill_id in     (1530);
delete from skills_and_subcategories where id in (1530);

-- Consolidate CodeIgniter
update ignore users_skills   set skill_id = @codeigniter where skill_id in (1887);
update ignore fr_jobs_skills set skill_id = @codeigniter where skill_id in (1887);
delete from skills_and_subcategories where id in                           (1887);
delete from users_skills where   skill_id in                               (1887);
delete from fr_jobs_skills where skill_id in                               (1887);

-- Consolidate Wordpress
update ignore users_skills   set skill_id = @wordpress where skill_id in (1391, 2247, 1781, 2241);
update ignore fr_jobs_skills set skill_id = @wordpress where skill_id in (1391, 2247, 1781, 2241);
delete from skills_and_subcategories where id in                         (1391, 2247, 1781, 2241);
delete from users_skills where   skill_id in                             (1391, 2247, 1781, 2241);
delete from fr_jobs_skills where skill_id in                             (1391, 2247, 1781, 2241);
-- Consolidate and split 'WordPress Design' - 1835
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @wordpress, level from users_skills where skill_id = 1835
union
select user_id, @web_design, level from users_skills where skill_id = 1835
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @wordpress from fr_jobs_skills where skill_id = 1835
union
select job_id, @web_design from fr_jobs_skills where skill_id = 1835
;
delete from users_skills where skill_id in       (1835);
delete from fr_jobs_skills where skill_id in     (1835);
delete from skills_and_subcategories where id in (1835);


-- Consolidate and split 'Graphic Artist /Illustrator' - 1683
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @graphic_design, level from users_skills where skill_id = 1683
union
select user_id, @illustration, level from users_skills where skill_id = 1683
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @graphic_design from fr_jobs_skills where skill_id = 1683
union
select job_id, @illustration from fr_jobs_skills where skill_id = 1683
;
delete from users_skills where skill_id in       (1683);
delete from fr_jobs_skills where skill_id in     (1683);
delete from skills_and_subcategories where id in (1683);


-- Consolidate and split 'JavaScript  database adobe illustrator' - 2186
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @javascript, level from users_skills where skill_id in (2186)
union
select user_id, @adobe_illustrator, level from users_skills where skill_id in (2186)
union
select user_id, @database_dev, level from users_skills where skill_id in (2186)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @javascript from fr_jobs_skills where skill_id in (2186)
union
select job_id, @adobe_illustrator from fr_jobs_skills where skill_id in (2186)
union
select job_id, @database_dev from fr_jobs_skills where skill_id in (2186)
;
delete from users_skills where skill_id in       (2186);
delete from fr_jobs_skills where skill_id in     (2186);
delete from skills_and_subcategories where id in (2186);

-- Consolidate Illustration
update ignore users_skills   set skill_id = @illustration where skill_id in (1022);
update ignore fr_jobs_skills set skill_id = @illustration where skill_id in (1022);
delete from skills_and_subcategories where id in                            (1022);
delete from users_skills where   skill_id in                                (1022);
delete from fr_jobs_skills where skill_id in                                (1022);

-- Consolidate Adobe Illustrator
update ignore users_skills   set skill_id = @adobe_illustrator where skill_id in (287);
update ignore fr_jobs_skills set skill_id = @adobe_illustrator where skill_id in (287);
delete from skills_and_subcategories where id in                                 (287);
delete from users_skills where   skill_id in                                     (287);
delete from fr_jobs_skills where skill_id in                                     (287);

-- Consolidate Adobe Photoshop
update ignore users_skills   set skill_id = @adobe_photoshop where skill_id in (2271);
update ignore fr_jobs_skills set skill_id = @adobe_photoshop where skill_id in (2271);
delete from skills_and_subcategories where id in                               (2271);
delete from users_skills where   skill_id in                                   (2271);
delete from fr_jobs_skills where skill_id in                                   (2271);

-- Consolidate Facebook
update ignore users_skills   set skill_id = @facebook where skill_id in (2250, 1878);
update ignore fr_jobs_skills set skill_id = @facebook where skill_id in (2250, 1878);
delete from skills_and_subcategories where id in                        (2250, 1878);
delete from users_skills where   skill_id in                            (2250, 1878);
delete from fr_jobs_skills where skill_id in                            (2250, 1878);

-- Consolidate Twitter
update ignore users_skills   set skill_id = @twitter where skill_id in (88);
update ignore fr_jobs_skills set skill_id = @twitter where skill_id in (88);
delete from skills_and_subcategories where id in                       (88);
delete from users_skills where   skill_id in                           (88);
delete from fr_jobs_skills where skill_id in                           (88);

-- Consolidate T-Shirts
update ignore users_skills   set skill_id = @t_shirt_design where skill_id in (1222, 2236);
update ignore fr_jobs_skills set skill_id = @t_shirt_design where skill_id in (1222, 2236);
delete from skills_and_subcategories where id in                              (1222, 2236);
delete from users_skills where   skill_id in                                  (1222, 2236);
delete from fr_jobs_skills where skill_id in                                  (1222, 2236);

-- Consolidate and split 'ASP.NET/SQL Azure' - 1766
-- Consolidate and split 'Programming knowledge in ASP.NET' - 1013
-- ** Special case, don't copy. **
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @asp_net, level from users_skills where skill_id in (1766, 1013);
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @asp_net from fr_jobs_skills where skill_id in (1766, 1013);
;
delete from users_skills where skill_id in       (1013);
delete from fr_jobs_skills where skill_id in     (1013);
delete from skills_and_subcategories where id in (1013);

-- Consolidate ReWriting
update ignore users_skills   set skill_id = @article_rewriting where skill_id in (1688);
update ignore fr_jobs_skills set skill_id = @article_rewriting where skill_id in (1688);
delete from skills_and_subcategories where id in                                 (1688);
delete from users_skills where   skill_id in                                     (1688);
delete from fr_jobs_skills where skill_id in                                     (1688);

-- Consolidate Writer-type-stuff into Article Writing
update ignore users_skills   set skill_id = @article_writing where skill_id in (1043, 1820, 1803, 1728);
update ignore fr_jobs_skills set skill_id = @article_writing where skill_id in (1043, 1820, 1803, 1728);
delete from skills_and_subcategories where id in                               (1043, 1820, 1803, 1728);
delete from users_skills where   skill_id in                                   (1043, 1820, 1803, 1728);
delete from fr_jobs_skills where skill_id in                                   (1043, 1820, 1803, 1728);

-- Consolidate Blog
update ignore users_skills   set skill_id = @blog_writing where skill_id in (1755);
update ignore fr_jobs_skills set skill_id = @blog_writing where skill_id in (1755);
delete from skills_and_subcategories where id in                            (1755);
delete from users_skills where   skill_id in                                (1755);
delete from fr_jobs_skills where skill_id in                                (1755);

-- Consolidate eBook Writing
-- ** Special case, don't copy. **
-- Everyone who has @ebook_writing (1916), gets @blog_writing
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @blog_writing, level from users_skills where skill_id in (@ebook_writing);
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @blog_writing from fr_jobs_skills where skill_id in (@ebook_writing);
-- Merge 'eBook Writing' (2248) -> @ebook_writing (1916); remove 2248
update ignore users_skills   set skill_id = @ebook_writing where skill_id in (2248);
update ignore fr_jobs_skills set skill_id = @ebook_writing where skill_id in (2248);
delete from skills_and_subcategories where id in                             (2248);
delete from users_skills where   skill_id in                                 (2248);
delete from fr_jobs_skills where skill_id in                                 (2248);
-- Finally, rename 1916 to 'eBook Writing'
update skills_and_subcategories set name = 'eBook Writing', category_id = @cat_writing where id = @ebook_writing;


  -- Give Josh Persson some skills
insert ignore into users_skills (user_id, skill_id, level, featured) values
  (4922, 1938, 5, 1),
  (4922, 1338, 5, 1),
  (4922, 2289, 5, 1)
;