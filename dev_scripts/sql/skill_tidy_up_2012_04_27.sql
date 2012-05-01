-- /////////////////////////////////////////
--
--  Assign named variables to categories
--
-- /////////////////////////////////////////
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
set @erp_crm = 1907;
set @sugar_crm = 1832;
set @link_building = 2217;
set @linkedin = 1552;
set @editing_and_proofreading = 1917;

set @ms_office = 1033;
set @ms_access = 31;
set @ms_powerpoint = 1339;

set @adobe_premiere = 2288;
set @final_cut = 1000;


 -- Tidy up CRM skills
UPDATE IGNORE users_skills   SET skill_id = @erp_crm WHERE skill_id = 1745;
UPDATE IGNORE fr_jobs_skills SET skill_id = @erp_crm WHERE skill_id = 1745;
DELETE FROM users_skills WHERE   skill_id = 1745;
DELETE FROM fr_jobs_skills WHERE skill_id = 1745;
DELETE FROM skills_and_subcategories WHERE id = 1745;
-- tidy up Powerpoint
UPDATE IGNORE users_skills   SET skill_id = @ms_powerpoint WHERE skill_id in (1251, 1537);
UPDATE IGNORE fr_jobs_skills SET skill_id = @ms_powerpoint WHERE skill_id in (1251, 1537);
DELETE FROM users_skills WHERE   skill_id in (1251, 1537);
DELETE FROM fr_jobs_skills WHERE skill_id in (1251, 1537);
DELETE FROM skills_and_subcategories WHERE id in (1251, 1537);
-- tidy up copyediting
UPDATE IGNORE users_skills   SET skill_id = @editing_and_proofreading WHERE skill_id in (2478, 1701);
UPDATE IGNORE fr_jobs_skills SET skill_id = @editing_and_proofreading WHERE skill_id in (2478, 1701);
DELETE FROM users_skills WHERE   skill_id in (2478, 1701);
DELETE FROM fr_jobs_skills WHERE skill_id in (2478, 1701);
DELETE FROM skills_and_subcategories WHERE id in (2478, 1701);
-- tidy up premiere
UPDATE IGNORE users_skills   SET skill_id = @adobe_premiere WHERE skill_id in (2242);
UPDATE IGNORE fr_jobs_skills SET skill_id = @adobe_premiere WHERE skill_id in (2242);
DELETE FROM users_skills WHERE   skill_id in (2242);
DELETE FROM fr_jobs_skills WHERE skill_id in (2242);
DELETE FROM skills_and_subcategories WHERE id in (2242);
-- tidy up Final Cut
UPDATE IGNORE users_skills   SET skill_id = @final_cut WHERE skill_id in (2225);
UPDATE IGNORE fr_jobs_skills SET skill_id = @final_cut WHERE skill_id in (2225);
DELETE FROM users_skills WHERE   skill_id in (2225);
DELETE FROM fr_jobs_skills WHERE skill_id in (2225);
DELETE FROM skills_and_subcategories WHERE id in (2225);



-- Fix some idividuals
delete from users_skills where user_id = 7667 and skill_id = 2204;
insert ignore into users_skills
(user_id, skill_id, `level`)
values
-- 'MS Office especially MS Access'
(7667, @ms_office, 1),
(7667, @ms_access, 1)
;


-- Bless some skills
update skills_and_subcategories set category_id = @cat_software_and_web where id in (@sugar_crm);
update skills_and_subcategories set category_id = @cat_sales_and_marketing where id in (@link_building, @linkedin);
-- Add a bunch of languages that came from job 2231
update skills_and_subcategories set category_id = @cat_writing where id in (2476, 2468, 2470, 2471, 2467, 2472, 2473, 2474, 2475, 2469, 2477);
