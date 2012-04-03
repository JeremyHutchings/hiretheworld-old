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

set @coreldraw = 161;
set @corelpainter = 1435;

set @web_design = 1993;
set @django = 1155;
set @ruby = 1011;
set @ruby_on_rails = 1473;
set @wordpress = 23;
set @codeigniter = 2146;

set @actionscript = 2224;

set @facebook = 2297;
set @twitter = 2246;

set @t_shirt_design = 1731;


-- Add new skills where needed
insert into skills_and_subcategories (name, category_id) values ('Python', @cat_software_and_web);
set @python = LAST_INSERT_ID();


-- Put some skills into subcategories
-- Into Design
update skills_and_subcategories set category_id = @cat_design where id in (@coreldraw, @corelpainter, @t_shirt_design);
-- Into Software & Web
update skills_and_subcategories set category_id = @cat_software_and_web where id in (@django, @ruby, @ruby_on_rails, @codeigniter, @actionscript);
-- Into Sales & Marketing
update skills_and_subcategories set category_id = @cat_sales_and_marketing where id in (@facebook, @twitter);

-- Rename some skills
update skills_and_subcategories set name = 'T-Shirt Design' where id = @t_shirt_design;
update skills_and_subcategories set name = 'ActionScript' where id = @actionscript;

-- Consolidate CorelDraw
update ignore users_skills   set skill_id = @coreldraw where skill_id in (1737, 1864, 2183, 2237, 378);
update ignore fr_jobs_skills set skill_id = @coreldraw where skill_id in (1737, 1864, 2183, 2237, 378);
delete from skills_and_subcategories where id in                         (1737, 1864, 2183, 2237, 378);
delete from users_skills where   skill_id in                             (1737, 1864, 2183, 2237, 378);
delete from fr_jobs_skills where skill_id in                             (1737, 1864, 2183, 2237, 378);

-- Consolidate Ruby on Rails
update ignore users_skills   set skill_id = @coreldraw where skill_id in (2219);
update ignore fr_jobs_skills set skill_id = @coreldraw where skill_id in (2219);
delete from skills_and_subcategories where id in                         (2219);
delete from users_skills where   skill_id in                             (2219);
delete from fr_jobs_skills where skill_id in                             (2219);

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
delete from users_skills where skill_id in (1530);
delete from fr_jobs_skills where skill_id in (1530);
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
delete from users_skills where skill_id in (1835);
delete from fr_jobs_skills where skill_id in (1835);
delete from skills_and_subcategories where id in (1835);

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