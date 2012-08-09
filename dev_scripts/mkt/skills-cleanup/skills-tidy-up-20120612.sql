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

set @adobe_after_effects   = 1083;
set @adobe_photoshop       = 42;
set @adobe_illustrator     = 43;
set @adobe_lightroom       = 2445;

set @ms_word = 1423;
set @ms_office = 1033;
set @ms_access = 31;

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

set @web_design = 1993;
set @web_research = 1937;
set @seo = 1965;

set @html = 292;
set @css = 6;

set @user_experience = 2637;

-- Put some skills into categories
update skills_and_subcategories set category_id = @cat_software_and_web where id in (@user_experience);
update skills_and_subcategories set skill_url = 'user-experience-ux-design', name = 'User Experience (UX) Design', freelancer_description = 'User Experience (UX) Designer' where id = @user_experience;


-- Consolidate Web Design
update ignore users_skills   set skill_id = @web_design where skill_id in (2480);
update ignore fr_jobs_skills set skill_id = @web_design where skill_id in (2480);
delete from skills_and_subcategories where id in                          (2480);
delete from users_skills where   skill_id in                              (2480);
delete from fr_jobs_skills where skill_id in                              (2480);

-- Update Website Design -> Web Design
update skills_and_subcategories set name = 'Web Design', skill_url = 'web-design', freelancer_description = 'Web Designer' where id = @web_design;


-- Consolidate Web Research
update ignore users_skills   set skill_id = @web_research where skill_id in (1228);
update ignore fr_jobs_skills set skill_id = @web_research where skill_id in (1228);
delete from skills_and_subcategories where id in                            (1228);
delete from users_skills where   skill_id in                                (1228);
delete from fr_jobs_skills where skill_id in                                (1228);

-- Consolidate SEO
update ignore users_skills   set skill_id = @seo where skill_id in (2546);
update ignore fr_jobs_skills set skill_id = @seo where skill_id in (2546);
delete from skills_and_subcategories where id in                   (2546);
delete from users_skills where   skill_id in                       (2546);
delete from fr_jobs_skills where skill_id in                       (2546);


-- Consolidate Photoshop
update ignore users_skills   set skill_id = @adobe_photoshop where skill_id in (2526);
update ignore fr_jobs_skills set skill_id = @adobe_photoshop where skill_id in (2526);
delete from skills_and_subcategories where id in                               (2526);
delete from users_skills where   skill_id in                                   (2526);
delete from fr_jobs_skills where skill_id in                                   (2526);
-- Consolidate Illustrator
update ignore users_skills   set skill_id = @adobe_illustrator where skill_id in (2628);
update ignore fr_jobs_skills set skill_id = @adobe_illustrator where skill_id in (2628);
delete from skills_and_subcategories where id in                                 (2628);
delete from users_skills where   skill_id in                                     (2628);
delete from fr_jobs_skills where skill_id in                                     (2628);

-- Consolidate and split 'HTML + CSS' - 2528
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @html, level from users_skills where skill_id = 2528
union
select user_id, @css, level from users_skills where skill_id = 2528
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @html from fr_jobs_skills where skill_id = 2528
union
select job_id, @css from fr_jobs_skills where skill_id = 2528
;
delete from users_skills where skill_id in (2528);
delete from fr_jobs_skills where skill_id in (2528);
delete from skills_and_subcategories where id in (2528);

-- Consolidate Illustrator
update ignore users_skills   set skill_id = @html where skill_id in (2636);
update ignore fr_jobs_skills set skill_id = @html where skill_id in (2636);
delete from skills_and_subcategories where id in                    (2636);
delete from users_skills where   skill_id in                        (2636);
delete from fr_jobs_skills where skill_id in                        (2636);


-- Consolidate MS Word
update ignore users_skills   set skill_id = @ms_word where skill_id in (2510);
update ignore fr_jobs_skills set skill_id = @ms_word where skill_id in (2510);
delete from skills_and_subcategories where id in                       (2510);
delete from users_skills where   skill_id in                           (2510);
delete from fr_jobs_skills where skill_id in                           (2510);
-- Consolidate MS Office
update ignore users_skills   set skill_id = @ms_office where skill_id in (2493, 2783);
update ignore fr_jobs_skills set skill_id = @ms_office where skill_id in (2493, 2783);
delete from skills_and_subcategories where id in                         (2493, 2783);
delete from users_skills where   skill_id in                             (2493, 2783);
delete from fr_jobs_skills where skill_id in                             (2493, 2783);

-- Consolidate and split 'MS Office especially MS Access' - 2204
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @ms_office, level from users_skills where skill_id = 2204
union
select user_id, @ms_access, level from users_skills where skill_id = 2204
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @ms_office from fr_jobs_skills where skill_id = 2204
union
select job_id, @ms_access from fr_jobs_skills where skill_id = 2204
;
delete from users_skills where skill_id in (2204);
delete from fr_jobs_skills where skill_id in (2204);
delete from skills_and_subcategories where id in (2204);