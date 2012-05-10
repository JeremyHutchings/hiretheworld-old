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


set @business_cards = 1788;

set @social_media_marketing = 1966;

-- Adobe stuff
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

-- Put skills into categories
update skills_and_subcategories set category_id = @cat_design where id in (@business_cards);


-- /////////////////////////////////////////
--
--    Consolidate Skills
--
-- /////////////////////////////////////////

-- Consolidate Illustrator
update ignore users_skills   set skill_id = @adobe_illustrator where skill_id in (2527);
update ignore fr_jobs_skills set skill_id = @adobe_illustrator where skill_id in (2527);
delete from skills_and_subcategories where id in                                 (2527);
delete from users_skills where   skill_id in                                     (2527);
delete from fr_jobs_skills where skill_id in                                     (2527);

-- Consolidate 'Social Media Marketing'
update ignore users_skills   set skill_id = @social_media_marketing where skill_id in (2548, 2530, 2543, 2549, 592);
update ignore fr_jobs_skills set skill_id = @social_media_marketing where skill_id in (2548, 2530, 2543, 2549, 592);
delete from skills_and_subcategories where id in                                      (2548, 2530, 2543, 2549, 592);
delete from users_skills where   skill_id in                                          (2548, 2530, 2543, 2549, 592);
delete from fr_jobs_skills where skill_id in                                          (2548, 2530, 2543, 2549, 592);


-- /////////////////////////////////////////
--
--    Rename Some skills
--
-- /////////////////////////////////////////

update skills_and_subcategories set name = 'Social Media Marketing', skill_url = 'social-media-marketing-smm', freelancer_description = 'Social Media Marketers' where id = @social_media_marketing;
update skills_and_subcategories set name = 'Business Card Design', skill_url = 'business_card_design', freelancer_description = 'Business Card Designers' where id = @business_cards;