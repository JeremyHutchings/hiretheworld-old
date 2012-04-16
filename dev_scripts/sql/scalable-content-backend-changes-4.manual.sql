create or replace view `new_skills_to_fix` as
select
skills.id as skill_id,
skills.name as skill_name,
(select count(*) from users_skills where users_skills.skill_id = skills.id) as total_users,
(select count(*) from users_skills where users_skills.skill_id = skills.id and featured = 1) as total_users_featuring_this_skill,
(select user_id from users_skills where users_skills.skill_id = skills.id limit 1) as first_or_only_user_id,
(select count(*) from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id) as total_jobs,
(select job_id from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id limit 1) as first_or_only_job_id
from skills_and_subcategories as skills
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
(select count(*) from users_skills where users_skills.skill_id = skills.id and featured = 1) as total_users_featuring_this_skill,
(select user_id from users_skills where users_skills.skill_id = skills.id limit 1) as first_or_only_user_id,
(select count(*) from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id) as total_jobs,
(select job_id from fr_jobs_skills where fr_jobs_skills.skill_id = skills.id limit 1) as first_or_only_job_id
from skills_and_subcategories as skills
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

set @adobe_after_effects = 1083;
set @adobe_lightroom     = 2445;

-- Languages
set @lang_spanish = 2318;
set @lang_english = 2319;
set @lang_arabic = 2321;
set @lang_japanese = 2325;
set @lang_italian = 2339;
set @lang_indonesian = 2348;
set @lang_dutch = 2361;
set @lang_hebrew = 2362;
set @lang_bulgarian = 2363;
set @lang_hungarian = 2364;
set @lang_serbian = 2365;
set @lang_mandarin = 2396;
set @lang_hindi_urdu = 2399;
set @lang_bengali = 2401;
set @lang_portuguese = 2402;
set @lang_russian = 2403;
set @lang_punjabi = 2405;
set @lang_german = 2406;
set @lang_javanese = 2407;
set @lang_wu_shanghainese = 2408;
set @lang_marathi = 2409;
set @lang_telugu = 2410;
set @lang_vietnamese = 2411;
set @lang_french = 2412;
set @lang_korean = 2413;
set @lang_tamil = 2414;
set @lang_yue_cantonese = 2415;
set @lang_turkish = 2416;
set @lang_pashto = 2417;
set @lang_min_nan_amoy_hokkien_taiwanese = 2419;
set @lang_gujarati = 2420;
set @lang_polish = 2421;
set @lang_persian = 2422;
set @lang_bhojpuri = 2423;
set @lang_awadhi = 2424;
set @lang_ukrainian = 2425;
set @lang_malay_malaysian_indonesian = 2426;
set @lang_xiang_hunanese = 2428;
set @lang_malayalam = 2429;
set @lang_kannada = 2430;
set @lang_maithili = 2431;
set @lang_sundanese = 2432;
set @lang_burmese = 2433;
set @lang_oriya = 2434;
set @lang_marwari = 2435;
set @lang_hakka = 2436;
set @lang_thai = 2437;
set @lang_tagalog_filipino = 2438;
set @lang_romanian = 2439;

-- Put some skills into subcategories
-- Into Design
update skills_and_subcategories set category_id = @cat_design where id in (@adobe_lightroom);

-- Assign Skill URLs
update skills_and_subcategories set skill_url = 'adobe_lightroom' where id = @adobe_lightroom;

-- Consolidate After Effects
update ignore users_skills   set skill_id = @adobe_after_effects where skill_id in (1730);
update ignore fr_jobs_skills set skill_id = @adobe_after_effects where skill_id in (1730);
delete from skills_and_subcategories where id in                                   (1730);
delete from users_skills where   skill_id in                                       (1730);
delete from fr_jobs_skills where skill_id in                                       (1730);

-- Consolidate Lightroom
update ignore users_skills   set skill_id = @adobe_lightroom where skill_id in (390);
update ignore fr_jobs_skills set skill_id = @adobe_lightroom where skill_id in (390);
delete from skills_and_subcategories where id in                               (390);
delete from users_skills where   skill_id in                                   (390);
delete from fr_jobs_skills where skill_id in                                   (390);

-- Languages & Translation stuff

-- Give TransCloud some skills
-- English/Hindi/Marathi/Punjabi
insert ignore into users_skills
(user_id, skill_id, `level`, featured)
values
(7629, @lang_english, 3, 0),
(7629, @lang_hindi_urdu, 3, 0),
(7629, @lang_marathi, 3, 0),
(7629, @lang_punjabi, 3, 0)
;

-- Give Lilly Bernabel some skills
insert ignore into users_skills
(user_id, skill_id, `level`, featured)
values
(4575, @lang_english, 4, 0),
(4575, @lang_spanish, 4, 0)
;

-- Give jla43 some skills
insert ignore into users_skills
(user_id, skill_id, `level`, featured)
values
(7445, @lang_english, 4, 0),
(7445, @lang_spanish, 4, 0)
;

-- Give isaifranklin09 some skills
insert ignore into users_skills
(user_id, skill_id, `level`, featured)
values
(7941, @lang_english, 4, 0),
(7941, @lang_spanish, 4, 0)
;
