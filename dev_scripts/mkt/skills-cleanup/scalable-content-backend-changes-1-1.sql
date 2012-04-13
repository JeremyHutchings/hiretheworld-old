-- //////////////////////////////////////////
--
--    Tidy up skills_and_subcategories
--
-- //////////////////////////////////////////

-- Add some extra info to skills_and_subcategories & categories
ALTER TABLE `skills_and_subcategories`
ADD COLUMN `long_name` TEXT NULL  AFTER `name`,
ADD COLUMN `description` TEXT NULL  AFTER `long_name`,
ADD COLUMN `display_order` INT NOT NULL  DEFAULT 0 AFTER `fr_ready`
;


ALTER TABLE `categories`
ADD COLUMN `long_name` TEXT NULL  AFTER `name`,
ADD COLUMN `description` TEXT NULL  AFTER `long_name`,
ADD COLUMN `display_order` INT NOT NULL  DEFAULT 0 AFTER `fr_ready`
;

CREATE OR REPLACE VIEW `subcategories` AS (
  select
  `skills_and_subcategories`.`id` AS `id`,
  `skills_and_subcategories`.`name` AS `name`,
  `skills_and_subcategories`.`category_id` AS `category_id`,
  `skills_and_subcategories`.`fr_ready` AS `fr_ready`,
  `skills_and_subcategories`.`display_order` AS `display_order`
  from `skills_and_subcategories`
  where (`skills_and_subcategories`.`is_subcategory` = 1)
);

-- Add a default for users_skills.featured
ALTER TABLE `users_skills` CHANGE COLUMN `featured` `featured` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Is this a featured skill for this user?';


-- Assign named variables to some skills_and_subcategories we'll be using a lot.

set @coreldraw = 161;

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

set @quarkxpress = 992;
set @autocad = 995;

set @logo_design = 1986;
set @branding = 1062;
set @illustration = 1984;
set @infographics = 1196;
set @advertising = 1002;

set @brochure_design = 1978;
set @graphic_design = 1983;
set @web_design = 1993;
set @print_design = 1990;
set @packaging_design = 1985;
set @banner_ad_design = 1977;
set @cover_design = 737;
set @page_layout = 1290;
set @drawing = 196;
set @photography = 1231;
set @business_cards = 1788;
set @book_design = 1988;
set @stationery_design = 1991;

set @ms_office = 1033;
set @ms_access = 31;
set @ms_excel = 388;
set @ms_word = 1423;
set @ms_powerpoint = 1339;

set @2d_animation = 216;
set @3d_animation = 1338;
set @3d_modelling = 1938;
set @3ds_max = 1292;
set @maya = 1132;
set @google_sketchup = 1280;
set @cinema_4d = 1320;

set @cms = 1152;
set @joomla = 1058;
set @wordpress = 23;
set @social_media = 592;
set @django = 1155;
set @magento = 1221;
set @drupal = 1784;

set @cakephp = 1474;

set @web_development = 990;
set @html = 292;
set @html5 = 232;
set @ajax = 2;
set @javascript = 994;
set @jquery = 1511;
set @css = 6;

set @seo = 69;

set @php = 13;
set @asp_net = 1020;

set @c_plus_plus = 1005;

set @mysql = 33;
set @ms_sql_server = 1015;

set @windows = 355;
set @java = 98;

set @mobile_development = 1035;

set @game_development = 1896;

set @accounting = 387;
set @accounts_payable = 702;
set @accounts_receivable = 1184;
set @bookkeeping = 1931;
set @quickbooks_quicken = 1172;
set @eforms = 1496;
set @taxes = 1976;

set @cust_service = 389;
set @data_entry = 64;
set @transcription = 1112;

set @database_dev = 446;

set @bus_plans = 1173;
set @bus_writing = 1145;
set @web_management = 1757;

set @article_writing = 644;
set @academic_writing = 642;
set @copywriting = 1063;
set @technical_writing = 1239;
set @creative_writing = 1056;
set @blog_writing = 1071;
set @translation = 1461;
set @editing = 1469;
set @scriptwriting = 1003;
set @resume_writing = 1061;
set @press_release_writing = 1053;
set @proofreading = 1431;
set @comedy_writing = 1726;
set @web_content = 1692;

set @video_production_editing = 1414;
set @video_capture = 1454;

set @final_cut_pro = 1000;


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

-- /////////////////////////////////////////
--
--  Rename Some Categories
--
-- /////////////////////////////////////////

update categories set name = 'Graphic Design', display_order = 1 where id = @cat_design;
update categories set name = 'Websites, IT & Software', display_order = 2 where id = @cat_software_and_web;
update categories set name = 'Writing & Research', display_order = 3 where id = @cat_writing;
update categories set name = 'Office & Admin Support', display_order = 4 where id = @cat_office_admin;
update categories set name = 'Video & Multimedia', display_order = 5 where id = @cat_video_and_multimedia;
update categories set name = 'Sales & Marketing', display_order = 6 where id = @cat_sales_and_marketing;
update categories set name = 'Business, Accounting & Legal', display_order = 7, fr_ready = 1 where id = @cat_business;


-- /////////////////////////////////////////
--
--  Merge some categories
--
-- /////////////////////////////////////////

-- merge 'Legal' into 'Business, Accounting & Legal'
update skills_and_subcategories           set category_id = @cat_business where category_id in (38);
update subcategories    set category_id = @cat_business where category_id in (38);
update dt_project_types set category_id = @cat_business where category_id in (38);
update video_specs      set category_id = @cat_business where category_id in (38);
delete from categories                                  where id          in (38);

-- merge 'Databases', 'Networking and Information Systems' into 'Websites, IT & Software'
update skills_and_subcategories           set category_id = @cat_software_and_web where category_id in (11, 3);
update subcategories    set category_id = @cat_software_and_web where category_id in (11, 3);
update dt_project_types set category_id = @cat_software_and_web where category_id in (11, 3);
update video_specs      set category_id = @cat_software_and_web where category_id in (11, 3);
delete from categories                                          where id          in (11, 3);

-- /////////////////////////////////////////
--
--  Add Other category and subcategory
--
-- /////////////////////////////////////////

INSERT INTO categories (NAME, TYPE, fr_ready, display_order)
VALUES ('Other Custom Project', 1, 1, 8);
SET @cat_other = LAST_INSERT_ID();
INSERT INTO skills_and_subcategories (NAME, category_id, is_subcategory, fr_ready)
VALUES ('Other', @cat_other, 1, 1);


-- /////////////////////////////////////////
--
--    Rename Some skills
--
-- /////////////////////////////////////////

update skills_and_subcategories set name = 'Adobe PageMaker' where id = @adobe_pagemaker;
update skills_and_subcategories set name = 'QuarkXPress' where id = @quarkxpress;
update skills_and_subcategories set name = 'Microsoft Access' where id = @ms_access;
update skills_and_subcategories set name = 'MySQL' where id = @mysql;
update skills_and_subcategories set name = 'Javascript' where id = @javascript;
update skills_and_subcategories set name = '2D Animation' where id = @2d_animation;
update skills_and_subcategories set name = '3D Animation' where id = @3d_animation;
update skills_and_subcategories set name = '3Ds Max' where id = @3ds_max;
update skills_and_subcategories set name = 'Infographics' where id = @infographics;
update skills_and_subcategories set name = 'QuickBooks & Quicken' where id = @quickbooks_quicken;
update skills_and_subcategories set name = 'Brochure Design' where id = @brochure_design;
update skills_and_subcategories set name = 'Google SketchUp' where id = @google_sketchup;
update skills_and_subcategories set name = 'Packaging Design' where id = @packaging_design;
update skills_and_subcategories set name = 'Microsoft SQL Server' where id = @ms_sql_server;
update skills_and_subcategories set name = 'Electronic Forms' where id = @eforms;
update skills_and_subcategories set name = 'Social Networking & Social Media' where id = @social_media;
update skills_and_subcategories set name = 'Creative Writing' where id = @creative_writing;
update skills_and_subcategories set name = 'Editing', long_name = "Editing & Copy Editing" where id = @editing;
update skills_and_subcategories set name = 'Press Releases', long_name = "Press Release Writing" where id = @press_release_writing;
update skills_and_subcategories set name = 'Resumes', long_name = "Resume & Curriculum Vitae Writing" where id = @resume_writing;
update skills_and_subcategories set name = 'Page Formatting & Layout' where id = @page_layout;
update skills_and_subcategories set name = 'Video Production & Editing' where id = @video_production_editing;
update skills_and_subcategories set name = 'Video Capture', long_name = "Video Capture or Filming" where id = @video_capture;
update skills_and_subcategories set name = 'Drawing & Sketching', long_name = "Freehand Drawing & Sketching" where id = @drawing;
update skills_and_subcategories set name = 'SEO - Search Engine Optimization' where id = @seo;
update skills_and_subcategories set name = 'Database Development' where id = @database_dev;
update skills_and_subcategories set name = 'Web Project Management' where id = @web_management;
update skills_and_subcategories set name = 'Comedy Writing' where id = @comedy_writing;
update skills_and_subcategories set name = 'Mobile Development' where id = @mobile_development;
update skills_and_subcategories set name = 'Web Content' where id = @web_content;
update skills_and_subcategories set name = 'Business Cards' where id = @business_cards;
update skills_and_subcategories set name = 'Book Cover Design' where id = @book_design;
update skills_and_subcategories set name = 'Bookkeeping' where id = @bookkeeping;
update skills_and_subcategories set is_subcategory = 1, fr_ready = 1 where id = @2d_animation;
update skills_and_subcategories set name = 'Stationery Design' where id = @stationery_design;


-- /////////////////////////////////////////
--
--  Add some new skills
--
-- /////////////////////////////////////////

insert into skills_and_subcategories (name, category_id) values ('Adobe Premiere', @cat_video_and_multimedia);
set @abobe_premiere = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Visual Effects (VFX)', @cat_video_and_multimedia);
set @vfx = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Vegas Pro', @cat_video_and_multimedia);
set @vegas_pro = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('ZBrush', @cat_video_and_multimedia);
set @zbrush = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id, is_subcategory, fr_ready, display_order) values ('Other Graphic Design Project', @cat_design, 1, 1, 99);
set @other_design = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('C#', @cat_software_and_web);
set @c_sharp = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('JSP', @cat_software_and_web);
set @jsp = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Shopify', @cat_software_and_web);
set @shopify = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('eCommerce', @cat_software_and_web);
set @ecommerce = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Facebook', @cat_software_and_web);
set @facebook = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('C Programming', @cat_software_and_web);
set @c_programming = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Objective C', @cat_software_and_web);
set @objective_c = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('C# Programming', @cat_software_and_web);
set @c_sharp = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('Unreal Development Kit', @cat_software_and_web);
set @udk = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('Zen Cart', @cat_software_and_web);
set @zen_cart = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('MODx', @cat_software_and_web);
set @modx = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('DotNetNuke', @cat_software_and_web);
set @dot_net_nuke = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('Infosphere Datastage', @cat_databases);
set @infosphere = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Oracle Database', @cat_databases);
set @oracle = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('PL/SQL', @cat_databases);
set @pl_sql = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('UNIX', @cat_system_admin);
set @unix = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Linux', @cat_system_admin);
set @linux = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Apache', @cat_system_admin);
set @apache = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('IIS', @cat_system_admin);
set @iis = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('Finance', @cat_business);
set @finance = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Business Development', @cat_business);
set @bus_development = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id, is_subcategory, fr_ready, display_order) values ('Other Business, Accounting & Legal Project', @cat_business, 1, 1, 99);
set @other_business = LAST_INSERT_ID();

insert into skills_and_subcategories (name, category_id) values ('Audio Capture', @cat_video_and_multimedia);
set @audio_capture = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Audio Production & Editing', @cat_video_and_multimedia);
set @audio_production_editing = LAST_INSERT_ID();

-- /////////////////////////////////////////
--
--  Add Langugages
--
-- /////////////////////////////////////////

-- From here: http://en.wikipedia.org/wiki/List_of_languages_by_number_of_native_speakers
-- Added in order until I'd covered our five largest countries by visits

insert into skills_and_subcategories (name, category_id) values ('Mandarin', @cat_writing);
set @lang_mandarin = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Spanish', @cat_writing);
set @lang_spanish = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('English', @cat_writing);
set @lang_english = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Hindi-Urdu', @cat_writing);
set @lang_urdu = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Arabic', @cat_writing);
set @lang_arabic = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Bengali', @cat_writing);
set @lang_bengali = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Portuguese', @cat_writing);
set @lang_portuguese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Russian', @cat_writing);
set @lang_russian = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Japanese', @cat_writing);
set @lang_japanese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Punjabi', @cat_writing);
set @lang_punjabi = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('German', @cat_writing);
set @lang_german = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Javanese', @cat_writing);
set @lang_javanese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Wu (Shanghainese)', @cat_writing);
set @lang_wu = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Marathi', @cat_writing);
set @lang_marathi = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Telugu', @cat_writing);
set @lang_telugu = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Vietnamese', @cat_writing);
set @lang_vietnamese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('French', @cat_writing);
set @lang_french = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Korean', @cat_writing);
set @lang_korean = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Tamil', @cat_writing);
set @lang_tamil = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Yue (Cantonese)', @cat_writing);
set @lang_cantonese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Turkish', @cat_writing);
set @lang_turkish = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Pashto', @cat_writing);
set @lang_pashto = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Italian', @cat_writing);
set @lang_italian = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Min Nan (Amoy, Hokkien, Taiwanese)', @cat_writing);
set @lang_taiwanese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Gujarati', @cat_writing);
set @lang_gujarati = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Polish', @cat_writing);
set @lang_polish = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Persian', @cat_writing);
set @lang_persian = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Bhojpuri', @cat_writing);
set @lang_bhojpuri = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Awadhi', @cat_writing);
set @lang_awadhi = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Ukrainian', @cat_writing);
set @lang_ukrainian = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Malay (Malaysian-Indonesian)', @cat_writing);
set @lang_malay = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Indonesian', @cat_writing);
set @lang_indonesian = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Xiang (Hunanese)', @cat_writing);
set @lang_hunanese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Malayalam', @cat_writing);
set @lang_malayalam = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Kannada', @cat_writing);
set @lang_kannada = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Maithili', @cat_writing);
set @lang_maithili = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Sundanese', @cat_writing);
set @lang_sundanese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Burmese', @cat_writing);
set @lang_burmese = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Oriya', @cat_writing);
set @lang_oriya = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Marwari', @cat_writing);
set @lang_marwari = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Hakka', @cat_writing);
set @lang_hakka = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Thai', @cat_writing);
set @lang_thai = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Tagalog (Filipino)', @cat_writing);
set @lang_filipino = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Romanian', @cat_writing);
set @lang_romanian = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Dutch', @cat_writing);
set @lang_dutch = LAST_INSERT_ID();

-- Some more added to cover people who'd already added these as ad-hoc skills_and_subcategories
insert into skills_and_subcategories (name, category_id) values ('Hebrew', @cat_writing);
set @lang_hebrew = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Bulgarian', @cat_writing);
set @lang_bulgarian = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Hungarian', @cat_writing);
set @lang_hungarian = LAST_INSERT_ID();
insert into skills_and_subcategories (name, category_id) values ('Serbian', @cat_writing);
set @lang_serbian = LAST_INSERT_ID();




-- /////////////////////////////////////////
--
--   Add categories for all skills
--
-- /////////////////////////////////////////

-- Into Design
update skills_and_subcategories set category_id = @cat_design where id in (@adobe_acrobat, @coreldraw, @adobe_in_design, @adobe_creative_suite, @adobe_photoshop, @adobe_dreamweaver, @adobe_illustrator, @adobe_pagemaker, @adobe_flash, @adobe_fireworks, @logo_design, @illustration, @infographics, @graphic_design, @web_design, @packaging_design, @print_design, @cover_design, @page_layout, @drawing, @quarkxpress, @autocad, @django);

-- Into Websites, IT & Software
update skills_and_subcategories set category_id = @cat_software_and_web where id in (@mobile_development, @web_development, @html, @html5, @jquery, @ajax, @javascript, @jquery, @css, @eforms, @seo, @cms, @joomla, @wordpress, @social_media, @php, @asp_net, @mysql, @ms_sql_server, @java, @windows, @magento, @drupal, @cakephp, @c_plus_plus, @database_dev);

-- Into Business, Accounting & Legal
update skills_and_subcategories set category_id = @cat_business where id in (@accounts_payable, @accounts_receivable, @bookkeeping, @web_management, @accounting, @quickbooks_quicken, @bus_development, @bus_writing, @bus_plans);

-- Into Writing & Research
update skills_and_subcategories set category_id = @cat_writing where id in (@web_content, @comedy_writing, @article_writing, @academic_writing, @copywriting, @technical_writing, @creative_writing, @blog_writing, @translation, @editing, @scriptwriting, @resume_writing, @press_release_writing);

-- Into Office & Admin Support
update skills_and_subcategories set category_id = @cat_office_admin where id in (@cust_service, @ms_excel, @ms_access, @ms_office, @ms_word, @ms_powerpoint, @data_entry, @transcription);

-- Into Video & Multimedia
update skills_and_subcategories set category_id = @cat_video_and_multimedia where id in (@photography, @video_production_editing, @video_capture, @adobe_after_effects, @final_cut_pro, @adobe_soundbooth);

update skills_and_subcategories set category_id = @cat_video_and_multimedia where id in (@2d_animation, @3d_animation, @3ds_max, @maya, @google_sketchup, @cinema_4d);

-- Into Sales & Marketing
update skills_and_subcategories set category_id = @cat_sales_and_marketing where id in (@social_media, @advertising, @branding);

-- Into Other ??


-- /////////////////////////////////////////
--
--   Move all users who are using a subcategory as a skill,
--   to a corresponding skill. Ugh.
--
-- /////////////////////////////////////////

-- Migrate 'SEO - Search Engine Optimization'
update ignore users_skills   set skill_id = @seo where skill_id in (1965);
update ignore fr_jobs_skills set skill_id = @seo where skill_id in (1965);
delete from users_skills where   skill_id in                       (1965);
delete from fr_jobs_skills where skill_id in                       (1965);
-- Migrate 'Database Development'
update ignore users_skills   set skill_id = @database_dev where skill_id in (1892);
update ignore fr_jobs_skills set skill_id = @database_dev where skill_id in (1892);
delete from users_skills where   skill_id in                                (1892);
delete from fr_jobs_skills where skill_id in                                (1892);
-- Migrate 'Other - Writing & Translation'
update ignore users_skills   set skill_id = @translation where skill_id in (1921);
update ignore fr_jobs_skills set skill_id = @translation where skill_id in (1921);
delete from users_skills where   skill_id in                               (1921);
delete from fr_jobs_skills where skill_id in                               (1921);

-- /////////////////////////////////////////
--
--   Cleanup by deleting orphans and other junk
--
-- /////////////////////////////////////////

-- Remove junk

delete from fr_jobs_skills where skill_id in (select id from skills_and_subcategories where name like 'Etc.%' or name like 'bazaar)%' or name like 'Familiar with JSON%' or name like '%•%');
delete from users_skills where skill_id in (select id from skills_and_subcategories where name like 'Etc.%' or name like 'bazaar)%' or name like 'Familiar with JSON%' or name like '%•%');
delete from skills_and_subcategories where name like 'Etc.%' or name like 'bazaar)%' or name like 'Familiar with JSON%' or name like '%•%';


-- /////////////////////////////////////////
--
--    Consolidate HTML, CSS, etc
--
-- /////////////////////////////////////////
-- Consolidate HTML
update ignore users_skills   set skill_id = @html where skill_id in (146);
update ignore fr_jobs_skills set skill_id = @html where skill_id in (146);
delete from skills_and_subcategories where id in                    (146);
delete from users_skills where   skill_id in                        (146);
delete from fr_jobs_skills where skill_id in                        (146);

-- Consolidate javascript
update ignore users_skills   set skill_id = @javascript where skill_id in (1502);
update ignore fr_jobs_skills set skill_id = @javascript where skill_id in (1502);
delete from skills_and_subcategories where id in                          (1502);
delete from users_skills where   skill_id in                              (1502);
delete from fr_jobs_skills where skill_id in                              (1502);


-- /////////////////////////////////////////
--
--    Consolidate and split some skills_and_subcategories
--    These are entered as one long string and need
--    splitting up and having individual skills_and_subcategories assigned instead.
--
--    Can be done in one go with the following gnarly SQL ;)
--
-- /////////////////////////////////////////

-- Consolidate and split 'HTML/CSS' - 1107
-- Consolidate and split 'HTML / CSS' - 1845
-- Consolidate and split 'CSS/HTML' - 1775
-- Consolidate and split 'CSS/CSS3' - 1780
-- Consolidate and split 'XHTML/HTML' - 1779
-- Consolidate and split 'XHTML, CSS' - 1733
-- Consolidate and split 'HTML/CSS coding' - 1421
-- Consolidate and split 'HTML/CSS/Javascript' - 1264
-- Consolidate and split 'Javascript/AJAX/jQuery' - 1234
-- Consolidate and split 'JavaScript/jQuery' - 1108
-- Consilidate and split 'HTML, HTML5, CSS2, CSS3, XHTML, Javascript, jQuery' - '1527'
-- Consilidate and split 'JavaScript, JQuery, Ajax and Web Services' - 1744
-- Consilidate and split 'XHTML, CSS' - 1733

insert ignore into users_skills (user_id, skill_id, level)
select user_id, @html, level from users_skills where skill_id in (1107, 1421, 1264, 1527, 1733, 1775, 1779, 1733, 1845)
union
select user_id, @html5, level from users_skills where skill_id in (1527)
union
select user_id, @css, level from users_skills where skill_id in (1107, 1421, 1264, 1527, 1733, 1775, 1780, 1733, 1845)
union
select user_id, @javascript, level from users_skills where skill_id in (1264, 1234, 1108, 1527, 1744)
union
select user_id, @ajax, level from users_skills where skill_id in (1234, 1744)
union
select user_id, @jquery, level from users_skills where skill_id in (1234, 1108, 1527, 1744)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @html from fr_jobs_skills where skill_id in (1107, 1421, 1264, 1527, 1733, 1775, 1779, 1733, 1845)
union
select job_id, @html5 from fr_jobs_skills where skill_id in (1527)
union
select job_id, @css from fr_jobs_skills where skill_id in (1107, 1421, 1264, 1527, 1733, 1775, 1780, 1733, 1845)
union
select job_id, @javascript from fr_jobs_skills where skill_id in (1264, 1234, 1108, 1527, 1744)
union
select job_id, @ajax from fr_jobs_skills where skill_id in (1234)
union
select job_id, @jquery from fr_jobs_skills where skill_id in (1234, 1108, 1527, 1744)
;
delete from users_skills   where skill_id in     (1107, 1421, 1264, 1234, 1108, 1527, 1744, 1775, 1779, 1780, 1733, 1845);
delete from fr_jobs_skills where skill_id in     (1107, 1421, 1264, 1234, 1108, 1527, 1744, 1775, 1779, 1780, 1733, 1845);
delete from skills_and_subcategories where id in (1107, 1421, 1264, 1234, 1108, 1527, 1744, 1775, 1779, 1780, 1733, 1845);


-- Consolidate and split 'PHP/MySQL' - 1190
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @php, level from users_skills where skill_id = 1190
union
select user_id, @mysql, level from users_skills where skill_id = 1190
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @php from fr_jobs_skills where skill_id = 1190
union
select job_id, @mysql from fr_jobs_skills where skill_id = 1190
;
delete from users_skills where skill_id in (1190);
delete from fr_jobs_skills where skill_id in (1190);
delete from skills_and_subcategories where id in (1190);

-- Consolidate and split 'Java/JSP' - 1046
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @java, level from users_skills where skill_id = 1046
union
select user_id, @jsp, level from users_skills where skill_id = 1046
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @java from fr_jobs_skills where skill_id = 1046
union
select job_id, @jsp from fr_jobs_skills where skill_id = 1046
;
delete from users_skills where skill_id in (1046);
delete from fr_jobs_skills where skill_id in (1046);
delete from skills_and_subcategories where id in (1046);


-- Consolidate and split 'PHP/MySQL' - 1190
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @php, level from users_skills where skill_id = 1190
union
select user_id, @mysql, level from users_skills where skill_id = 1190
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @php from fr_jobs_skills where skill_id = 1190
union
select job_id, @mysql from fr_jobs_skills where skill_id = 1190
;
delete from users_skills where skill_id in (1190);
delete from fr_jobs_skills where skill_id in (1190);
delete from skills_and_subcategories where id in (1190);


-- Consolidate and split 'Magento / Joomla / Wordpress / SEO / Facebook' - 1807
-- Consolidate and split 'FaceBook Fan Page' - 1681
-- Consolidate and split 'PHP, Drupal, Joomla, CMS Websites, WordPress' - 1742
-- Consolidate and split 'Magento development' - 1772
-- Consolidate and split 'CMS Experience (Drupal' - 1351
-- Consolidate and split 'Drupal Development' - 1821
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @magento, level from users_skills where skill_id in (1807, 1772)
union
select user_id, @joomla, level from users_skills where skill_id in (1807, 1742)
union
select user_id, @drupal, level from users_skills where skill_id in (1742, 1351, 1821)
union
select user_id, @wordpress, level from users_skills where skill_id in (1807, 1742)
union
select user_id, @cms, level from users_skills where skill_id in (1807, 1742, 1772, 1351)
union
select user_id, @seo, level from users_skills where skill_id in (1807)
union
select user_id, @facebook, level from users_skills where skill_id in (1807, 1681)
union
select user_id, @php, level from users_skills where skill_id in (1742)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @magento from fr_jobs_skills where skill_id in (1807, 1772)
union
select job_id, @joomla from fr_jobs_skills where skill_id in (1807, 1742)
union
select job_id, @drupal from fr_jobs_skills where skill_id in (1742, 1351, 1821)
union
select job_id, @wordpress from fr_jobs_skills where skill_id in (1807, 1742)
union
select job_id, @cms from fr_jobs_skills where skill_id in (1807, 1742, 1772, 1351)
union
select job_id, @seo from fr_jobs_skills where skill_id in (1807)
union
select job_id, @facebook from fr_jobs_skills where skill_id in (1807, 1681)
union
select job_id, @php from fr_jobs_skills where skill_id in (1742)
;
delete from users_skills where skill_id in       (1807, 1681, 1742, 1772, 1351, 1821);
delete from fr_jobs_skills where skill_id in     (1807, 1681, 1742, 1772, 1351, 1821);
delete from skills_and_subcategories where id in (1807, 1681, 1742, 1772, 1351, 1821);



-- Consolidate and split 'Coreldraw,' - 931
-- Consolidate and split 'Maya, 3dx Max ' - 1842
-- Consolidate and split 'Adobe Photoshop, Illustrator, CorelDraw, 3DMax' - 1844
-- Consolidate and split 'Adobe Photoshop, Adobe Illustrator,Adobe Fireworks' - 1849
-- Consolidate and split 'Adobe Illustrator, Corel Draw,  Photoshop' - 1840
-- Consolidate and split 'Maya，3Dmax，ZBrush，photoshop，After Effect，Body pain' - 1131
-- Consolidate and split 'Illustrater Photoshop' - 977
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @maya, level from users_skills where skill_id in (1842, 1131)
union
select user_id, @3ds_max, level from users_skills where skill_id in (1842, 1844, 1131)
union
select user_id, @zbrush, level from users_skills where skill_id in (1131)
union
select user_id, @adobe_photoshop, level from users_skills where skill_id in (1844, 1849, 1840, 1131, 977)
union
select user_id, @adobe_illustrator, level from users_skills where skill_id in (1844, 1849, 1840, 977)
union
select user_id, @adobe_fireworks, level from users_skills where skill_id in (1849)
union
select user_id, @adobe_after_effects, level from users_skills where skill_id in (1131)
union
select user_id, @coreldraw, level from users_skills where skill_id in (1844, 931, 1840)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @maya from fr_jobs_skills where skill_id in (1842, 1131)
union
select job_id, @3ds_max from fr_jobs_skills where skill_id in (1842, 1844, 1131)
union
select job_id, @zbrush from fr_jobs_skills where skill_id in (1131)
union
select job_id, @adobe_photoshop from fr_jobs_skills where skill_id in (1844, 1849, 1840, 1131, 977)
union
select job_id, @adobe_illustrator from fr_jobs_skills where skill_id in (1844, 1849, 1840, 977)
union
select job_id, @adobe_fireworks from fr_jobs_skills where skill_id in (1849)
union
select job_id, @adobe_after_effects from fr_jobs_skills where skill_id in (1131)
union
select job_id, @coreldraw from fr_jobs_skills where skill_id in (1844, 931, 1840)
;
delete from users_skills where skill_id in       (1842, 1844, 931, 1849, 1840, 1131, 977);
delete from fr_jobs_skills where skill_id in     (1842, 1844, 931, 1849, 1840, 1131, 977);
delete from skills_and_subcategories where id in (1842, 1844, 931, 1849, 1840, 1131, 977);

-- Consolidate and split 'objective C, C#, C++' - 1791
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @c_programming, level from users_skills where skill_id = 1790
union
select user_id, @c_sharp, level from users_skills where skill_id = 1790
union
select user_id, @objective_c, level from users_skills where skill_id = 1790
union
select user_id, @c_plus_plus, level from users_skills where skill_id = 1790
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @c_programming from fr_jobs_skills where skill_id = 1790
union
select job_id, @c_sharp from fr_jobs_skills where skill_id = 1790
union
select job_id, @objective_c from fr_jobs_skills where skill_id = 1790
union
select job_id, @c_plus_plus from fr_jobs_skills where skill_id = 1790
;
delete from users_skills where skill_id in       (1790);
delete from fr_jobs_skills where skill_id in     (1790);
delete from skills_and_subcategories where id in (1790);

-- Consolidate SEO
update ignore users_skills   set skill_id = @seo where skill_id in (1444, 1540, 1529, 1533);
update ignore fr_jobs_skills set skill_id = @seo where skill_id in (1444, 1540, 1529, 1533);
delete from skills_and_subcategories where id in                   (1444, 1540, 1529, 1533);
delete from users_skills where   skill_id in                       (1444, 1540, 1529, 1533);
delete from fr_jobs_skills where skill_id in                       (1444, 1540, 1529, 1533);

-- Consolidate Social Networking
update ignore users_skills   set skill_id = @social_media where skill_id in (591, 323, 999, 903, 1399);
update ignore fr_jobs_skills set skill_id = @social_media where skill_id in (591, 323, 999, 903, 1399);
delete from skills_and_subcategories where id in                            (591, 323, 999, 903, 1399);
delete from users_skills where   skill_id in                                (591, 323, 999, 903, 1399);
delete from fr_jobs_skills where skill_id in                                (591, 323, 999, 903, 1399);

-- Consolidate Web Design
update ignore users_skills   set skill_id = @web_design where skill_id in (147, 1149, 1227, 1420);
update ignore fr_jobs_skills set skill_id = @web_design where skill_id in (147, 1149, 1227, 1420);
delete from skills_and_subcategories where id in                          (147, 1149, 1227, 1420);
delete from users_skills where   skill_id in                              (147, 1149, 1227, 1420);
delete from fr_jobs_skills where skill_id in                              (147, 1149, 1227, 1420);


-- /////////////////////////////////////////
--
--    Consolidate * Design/ * Designer type stuff
--
-- /////////////////////////////////////////

-- Consolidate Graphic Design
update ignore users_skills   set skill_id = @graphic_design where skill_id in (82, 1161, 1076, 1334, 1203, 1277, 1304, 1150, 284, 44, 1166, 99, 1119, 1705);
update ignore fr_jobs_skills set skill_id = @graphic_design where skill_id in (82, 1161, 1076, 1334, 1203, 1277, 1304, 1150, 284, 44, 1166, 99, 1119, 1705);
delete from skills_and_subcategories where id in                              (82, 1161, 1076, 1334, 1203, 1277, 1304, 1150, 284, 44, 1166, 99, 1119, 1705);
delete from users_skills where   skill_id in                                  (82, 1161, 1076, 1334, 1203, 1277, 1304, 1150, 284, 44, 1166, 99, 1119, 1705);
delete from fr_jobs_skills where skill_id in                                  (82, 1161, 1076, 1334, 1203, 1277, 1304, 1150, 284, 44, 1166, 99, 1119, 1705);
-- Consolidate Logo Design
update ignore users_skills   set skill_id = @logo_design where skill_id in (1049, 1160, 1075, 1335, 1261, 1340, 1327, 1463,1682);
update ignore fr_jobs_skills set skill_id = @logo_design where skill_id in (1049, 1160, 1075, 1335, 1261, 1340, 1327, 1463,1682);
delete from skills_and_subcategories where id in                           (1049, 1160, 1075, 1335, 1261, 1340, 1327, 1463,1682);
delete from users_skills where   skill_id in                               (1049, 1160, 1075, 1335, 1261, 1340, 1327, 1463,1682);
delete from fr_jobs_skills where skill_id in                               (1049, 1160, 1075, 1335, 1261, 1340, 1327, 1463,1682);
-- Consolidate Branding
update ignore users_skills   set skill_id = @branding where skill_id in (1303);
update ignore fr_jobs_skills set skill_id = @branding where skill_id in (1303);
delete from skills_and_subcategories where id in                        (1303);
delete from users_skills   where skill_id in                            (1303);
delete from fr_jobs_skills where skill_id in                            (1303);
-- Consolidate Brochure Design
update ignore users_skills   set skill_id = @brochure_design where skill_id in (1207);
update ignore fr_jobs_skills set skill_id = @brochure_design where skill_id in (1207);
delete from skills_and_subcategories where id in                               (1207);
delete from users_skills   where skill_id in                                   (1207);
delete from fr_jobs_skills where skill_id in                                   (1207);
-- Consolidate Illustration
update ignore users_skills   set skill_id = @illustration where skill_id in (274, 1226);
update ignore fr_jobs_skills set skill_id = @illustration where skill_id in (274, 1226);
delete from skills_and_subcategories where id in                            (274, 1226);
delete from users_skills where   skill_id in                                (274, 1226);
delete from fr_jobs_skills where skill_id in                                (274, 1226);
-- Consolidate Print Design
update ignore users_skills   set skill_id = @print_design where skill_id in (1097, 1249, 1285, 1162);
update ignore fr_jobs_skills set skill_id = @print_design where skill_id in (1097, 1249, 1285, 1162);
delete from skills_and_subcategories where id in                            (1097, 1249, 1285, 1162);
delete from users_skills where   skill_id in                                (1097, 1249, 1285, 1162);
delete from fr_jobs_skills where skill_id in                                (1097, 1249, 1285, 1162);
-- Consolidate Banner Ad Design
update ignore users_skills   set skill_id = @banner_ad_design where skill_id in (1283, 1037, 1714, 1037, 1732);
update ignore fr_jobs_skills set skill_id = @banner_ad_design where skill_id in (1283, 1037, 1714, 1037, 1732);
delete from skills_and_subcategories where id in                                (1283, 1037, 1714, 1037, 1732);
delete from users_skills where   skill_id in                                    (1283, 1037, 1714, 1037, 1732);
delete from fr_jobs_skills where skill_id in                                    (1283, 1037, 1714, 1037, 1732);
-- Consolidate Cover Design
update ignore users_skills   set skill_id = @cover_design where skill_id in (1191, 1286, 1330);
update ignore fr_jobs_skills set skill_id = @cover_design where skill_id in (1191, 1286, 1330);
delete from skills_and_subcategories where id in                            (1191, 1286, 1330);
delete from users_skills where   skill_id in                                (1191, 1286, 1330);
delete from fr_jobs_skills where skill_id in                                (1191, 1286, 1330);
-- Consolidate 'Packaging Design'
update ignore users_skills   set skill_id = @packaging_design where skill_id in (332, 1284);
update ignore fr_jobs_skills set skill_id = @packaging_design where skill_id in (332, 1284);
delete from skills_and_subcategories where id in                                (332, 1284);
delete from users_skills where   skill_id in                                    (332, 1284);
delete from fr_jobs_skills where skill_id in                                    (332, 1284);
-- Consolidate 'Layout'
update ignore users_skills   set skill_id = @page_layout where skill_id in (1216);
update ignore fr_jobs_skills set skill_id = @page_layout where skill_id in (1216);
delete from skills_and_subcategories where id in                           (1216);
delete from users_skills where   skill_id in                               (1216);
delete from fr_jobs_skills where skill_id in                               (1216);
-- Consolidate 'Drawing'
update ignore users_skills   set skill_id = @drawing where skill_id in (1240, 1442, 1498, 1518);
update ignore fr_jobs_skills set skill_id = @drawing where skill_id in (1240, 1442, 1498, 1518);
delete from skills_and_subcategories where id in                       (1240, 1442, 1498, 1518);
delete from users_skills where   skill_id in                           (1240, 1442, 1498, 1518);
delete from fr_jobs_skills where skill_id in                           (1240, 1442, 1498, 1518);
-- Consolidate 2D animation
update ignore users_skills   set skill_id = @2d_animation where skill_id in (1445);
update ignore fr_jobs_skills set skill_id = @2d_animation where skill_id in (1445);
delete from skills_and_subcategories where id in                            (1445);
delete from users_skills where   skill_id in                                (1445);
delete from fr_jobs_skills where skill_id in                                (1445);

-- Consolidate and split 'Logo, Graphic and Web Designer' - 1841
-- Consolidate and split 'Graphic Designing, Web Services, Web Development' - 1848
-- Consolidate and split 'Web design  and  Development' - 1828
-- Consolidate and split 'Web Development Management' - 1822
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @logo_design, level from users_skills where skill_id = 1841
union
select user_id, @graphic_design, level from users_skills where skill_id in (1841, 1848)
union
select user_id, @web_design, level from users_skills where skill_id in (1841, 1848, 1828)
union
select user_id, @web_development, level from users_skills where skill_id in (1848, 1828)
union
select user_id, @web_management, level from users_skills where skill_id in (1822)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @logo_design from fr_jobs_skills where skill_id = 1841
union
select job_id, @graphic_design from fr_jobs_skills where skill_id in (1841, 1848)
union
select job_id, @web_design from fr_jobs_skills where skill_id in (1841, 1848, 1828)
union
select job_id, @web_development from fr_jobs_skills where skill_id in (1848, 1828)
union
select job_id, @web_management from fr_jobs_skills where skill_id in (1822)
;
delete from users_skills where skill_id in       (1841, 1848, 1828, 1822);
delete from fr_jobs_skills where skill_id in     (1841, 1848, 1828, 1822);
delete from skills_and_subcategories where id in (1841, 1848, 1828, 1822);

-- /////////////////////////////////////////
--
--    Consolidate Creative Suite
--
-- /////////////////////////////////////////
-- Consolidate Acrobat
update ignore users_skills   set skill_id = @adobe_acrobat where skill_id in (2149);
update ignore fr_jobs_skills set skill_id = @adobe_acrobat where skill_id in (2149);
delete from skills_and_subcategories where id in                             (2149);
delete from users_skills where   skill_id in                                 (2149);
delete from fr_jobs_skills where skill_id in                                 (2149);
-- Consolidate Creative Suite
update ignore users_skills   set skill_id = @adobe_creative_suite where skill_id in (1089, 1129, 1441, 738, 1400, 1322, 1396, 1736, 2238);
update ignore fr_jobs_skills set skill_id = @adobe_creative_suite where skill_id in (1089, 1129, 1441, 738, 1400, 1322, 1396, 1736, 2238);
delete from skills_and_subcategories where id in                                    (1089, 1129, 1441, 738, 1400, 1322, 1396, 1736, 2238);
delete from users_skills where   skill_id in                                        (1089, 1129, 1441, 738, 1400, 1322, 1396, 1736, 2238);
delete from fr_jobs_skills where skill_id in                                        (1089, 1129, 1441, 738, 1400, 1322, 1396, 1736, 2238);
-- Consolidate Photoshop
update ignore users_skills   set skill_id = @adobe_photoshop where skill_id in (1140, 998, 1259, 1105, 1499, 2239, 286, 326);
update ignore fr_jobs_skills set skill_id = @adobe_photoshop where skill_id in (1140, 998, 1259, 1105, 1499, 2239, 286, 326);
delete from skills_and_subcategories where id in                               (1140, 998, 1259, 1105, 1499, 2239, 286, 326);
delete from users_skills where   skill_id in                                   (1140, 998, 1259, 1105, 1499, 2239, 286, 326);
delete from fr_jobs_skills where skill_id in                                   (1140, 998, 1259, 1105, 1499, 2239, 286, 326);
-- Consolidate Illustrator
update ignore users_skills   set skill_id = @adobe_illustrator where skill_id in (997, 1257, 1412, 1501, 2240);
update ignore fr_jobs_skills set skill_id = @adobe_illustrator where skill_id in (997, 1257, 1412, 1501, 2240);
delete from skills_and_subcategories where id in                                 (997, 1257, 1412, 1501, 2240);
delete from users_skills where   skill_id in                                     (997, 1257, 1412, 1501, 2240);
delete from fr_jobs_skills where skill_id in                                     (997, 1257, 1412, 1501, 2240);
-- Consolidate InDesign
update ignore users_skills   set skill_id = @adobe_in_design where skill_id in (1099);
update ignore fr_jobs_skills set skill_id = @adobe_in_design where skill_id in (1099);
delete from skills_and_subcategories where id in                               (1099);
delete from users_skills where   skill_id in                                   (1099);
delete from fr_jobs_skills where skill_id in                                   (1099);
-- Consolidate Flash
update ignore users_skills   set skill_id = @adobe_flash where skill_id in (1262, 1282, 1858, 1895, 1759);
update ignore fr_jobs_skills set skill_id = @adobe_flash where skill_id in (1262, 1282, 1858, 1895, 1759);
delete from skills_and_subcategories where id in                           (1262, 1282, 1858, 1895, 1759);
delete from users_skills where   skill_id in                               (1262, 1282, 1858, 1895, 1759);
delete from fr_jobs_skills where skill_id in                               (1262, 1282, 1858, 1895, 1759);
-- Consolidate Dreamweaver
update ignore users_skills   set skill_id = @adobe_dreamweaver where skill_id in (1151, 1308);
update ignore fr_jobs_skills set skill_id = @adobe_dreamweaver where skill_id in (1151, 1308);
delete from skills_and_subcategories where id in                                 (1151, 1308);
delete from users_skills where   skill_id in                                     (1151, 1308);
delete from fr_jobs_skills where skill_id in                                     (1151, 1308);
-- Consolidate PageMaker
update ignore users_skills   set skill_id = @adobe_pagemaker where skill_id in (1437);
update ignore fr_jobs_skills set skill_id = @adobe_pagemaker where skill_id in (1437);
delete from skills_and_subcategories where id in                               (1437);
delete from users_skills where   skill_id in                                   (1437);
delete from fr_jobs_skills where skill_id in                                   (1437);
-- Consolidate After Effects
update ignore users_skills   set skill_id = @adobe_after_effects where skill_id in (1318);
update ignore fr_jobs_skills set skill_id = @adobe_after_effects where skill_id in (1318);
delete from skills_and_subcategories where id in                                   (1318);
delete from users_skills where   skill_id in                                       (1318);
delete from fr_jobs_skills where skill_id in                                       (1318);
-- Consolidate Premiere
update ignore users_skills   set skill_id = @abobe_premiere where skill_id in (1853);
update ignore fr_jobs_skills set skill_id = @abobe_premiere where skill_id in (1853);
delete from skills_and_subcategories where id in                              (1853);
delete from users_skills where   skill_id in                                  (1853);
delete from fr_jobs_skills where skill_id in                                  (1853);

-- Consolidate CorelDraw
update ignore users_skills   set skill_id = @coreldraw where skill_id in (169, 1012, 1436);
update ignore fr_jobs_skills set skill_id = @coreldraw where skill_id in (169, 1012, 1436);
delete from skills_and_subcategories where id in                         (169, 1012, 1436);
delete from users_skills where   skill_id in                             (169, 1012, 1436);
delete from fr_jobs_skills where skill_id in                             (169, 1012, 1436);
-- Consolidate QuarkXPress
update ignore users_skills   set skill_id = @quarkxpress where skill_id in (1069, 1235);
update ignore fr_jobs_skills set skill_id = @quarkxpress where skill_id in (1069, 1235);
delete from skills_and_subcategories where id in                           (1069, 1235);
delete from users_skills where   skill_id in                               (1069, 1235);
delete from fr_jobs_skills where skill_id in                               (1069, 1235);


-- /////////////////////////////////////////
--
--    Consolidate Microsoft Office
--
-- /////////////////////////////////////////
-- Consolidate Office
update ignore users_skills   set skill_id = @ms_office where skill_id in (1128, 1129, 1193, 1163, 1031, 1029);
update ignore fr_jobs_skills set skill_id = @ms_office where skill_id in (1128, 1129, 1193, 1163, 1031, 1029);
delete from skills_and_subcategories where id in                         (1128, 1129, 1193, 1163, 1031, 1029);
delete from users_skills where   skill_id in                             (1128, 1129, 1193, 1163, 1031, 1029);
delete from fr_jobs_skills where skill_id in                             (1128, 1129, 1193, 1163, 1031, 1029);
-- Consolidate Excel
update ignore users_skills   set skill_id = @ms_excel where skill_id in (1344, 1175, 1710, 2148, 84, 222);
update ignore fr_jobs_skills set skill_id = @ms_excel where skill_id in (1344, 1175, 1710, 2148, 84, 222);
delete from skills_and_subcategories where id in                        (1344, 1175, 1710, 2148, 84, 222);
delete from users_skills where   skill_id in                            (1344, 1175, 1710, 2148, 84, 222);
delete from fr_jobs_skills where skill_id in                            (1344, 1175, 1710, 2148, 84, 222);
-- Consolidate Word
update ignore users_skills   set skill_id = @ms_word where skill_id in (1345);
update ignore fr_jobs_skills set skill_id = @ms_word where skill_id in (1345);
delete from skills_and_subcategories where id in                       (1345);
delete from users_skills where   skill_id in                           (1345);
delete from fr_jobs_skills where skill_id in                           (1345);
-- Consolidate Powerpoint
update ignore users_skills   set skill_id = @ms_powerpoint where skill_id in (1346);
update ignore fr_jobs_skills set skill_id = @ms_powerpoint where skill_id in (1346);
delete from skills_and_subcategories where id in                             (1346);
delete from users_skills where   skill_id in                                 (1346);
delete from fr_jobs_skills where skill_id in                                 (1346);
-- Consolidate Access
update ignore users_skills   set skill_id = @ms_access where skill_id in (1347);
update ignore fr_jobs_skills set skill_id = @ms_access where skill_id in (1347);
delete from skills_and_subcategories where id in                         (1347);
delete from users_skills where   skill_id in                             (1347);
delete from fr_jobs_skills where skill_id in                             (1347);

-- /////////////////////////////////////////
--
--    Consolidate Programming stuff
--
-- /////////////////////////////////////////

-- Consolidate Java
update ignore users_skills   set skill_id = @java where skill_id in (1006);
update ignore fr_jobs_skills set skill_id = @java where skill_id in (1006);
delete from skills_and_subcategories where id in                    (1006);
delete from users_skills where   skill_id in                        (1006);
delete from fr_jobs_skills where skill_id in                        (1006);
-- Consolidate DotNetNuke
update ignore users_skills   set skill_id = @dot_net_nuke where skill_id in (1319);
update ignore fr_jobs_skills set skill_id = @dot_net_nuke where skill_id in (1319);
delete from skills_and_subcategories where id in                            (1319);
delete from users_skills where   skill_id in                                (1319);
delete from fr_jobs_skills where skill_id in                                (1319);
-- Consolidate C/C++/Objective C, etc
update ignore users_skills   set skill_id = @c_plus_plus where skill_id in (1004);
update ignore fr_jobs_skills set skill_id = @c_plus_plus where skill_id in (1004);
delete from skills_and_subcategories where id in                           (1004);
delete from users_skills where   skill_id in                               (1004);
delete from fr_jobs_skills where skill_id in                               (1004);

update ignore users_skills   set skill_id = @c_sharp where skill_id in (1014, 2166, 2187);
update ignore fr_jobs_skills set skill_id = @c_sharp where skill_id in (1014, 2166, 2187);
delete from skills_and_subcategories where id in                       (1014, 2166, 2187);
delete from users_skills where   skill_id in                           (1014, 2166, 2187);
delete from fr_jobs_skills where skill_id in                           (1014, 2166, 2187);

update ignore users_skills   set skill_id = @objective_c where skill_id in (1751, 1018, 1265);
update ignore fr_jobs_skills set skill_id = @objective_c where skill_id in (1751, 1018, 1265);
delete from skills_and_subcategories where id in                           (1751, 1018, 1265);
delete from users_skills where   skill_id in                               (1751, 1018, 1265);
delete from fr_jobs_skills where skill_id in                               (1751, 1018, 1265);

-- Consolidate Database stuff
update ignore users_skills   set skill_id = @objective_c where skill_id in (1751, 1018, 1265);
update ignore fr_jobs_skills set skill_id = @objective_c where skill_id in (1751, 1018, 1265);
delete from skills_and_subcategories where id in                           (1751, 1018, 1265);
delete from users_skills where   skill_id in                               (1751, 1018, 1265);
delete from fr_jobs_skills where skill_id in                               (1751, 1018, 1265);

-- Consolidate Mobile Development
update ignore users_skills   set skill_id = @mobile_development where skill_id in (1082, 1783, 1405, 1698, 1735, 2179);
update ignore fr_jobs_skills set skill_id = @mobile_development where skill_id in (1082, 1783, 1405, 1698, 1735, 2179);
delete from skills_and_subcategories where id in                                  (1082, 1783, 1405, 1698, 1735, 2179);
delete from users_skills where   skill_id in                                      (1082, 1783, 1405, 1698, 1735, 2179);
delete from fr_jobs_skills where skill_id in                                      (1082, 1783, 1405, 1698, 1735, 2179);

-- /////////////////////////////////////////
--
--    Consolidate Accounting stuff
--
-- /////////////////////////////////////////
-- Consolidate Quicken/QuickBooks
update ignore users_skills   set skill_id = @quickbooks_quicken where skill_id in (1182);
update ignore fr_jobs_skills set skill_id = @quickbooks_quicken where skill_id in (1182);
delete from skills_and_subcategories where id in                                  (1182);
delete from users_skills where   skill_id in                                      (1182);
delete from fr_jobs_skills where skill_id in                                      (1182);

-- Consolidate:
-- Bookkeping
-- Accounting and Bookkeeping
-- Accounting/Bookkeeping/Financial Analysis
-- Accounting software & accounts Payable
-- US & Canadian Accounting & Taxation
-- Accounting Experience
-- accounting assistant
-- accounting employee
-- Accounting
-- R&D tax credits
-- Financial Statement
-- Financial Reporting
-- Financial Management
-- Banking Finance Graduate
-- Financial Planning
-- Financial Writing
-- Financial Reporting
-- Bookkeeping
-- Book Keeping
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @accounting, level from users_skills where skill_id in (1337, 1168, 1424, 2202, 1148, 1846, 1847, 1968)
union
select user_id, @accounts_payable, level from users_skills where skill_id in (1424, 1317)
union
select user_id, @accounts_receivable, level from users_skills where skill_id in (1317)
union
select user_id, @bookkeeping, level from users_skills where skill_id in (1174, 1337, 1168, 1179, 1176)
union
select user_id, @finance, level from users_skills where skill_id in (1168, 1177, 1183, 1316, 1459, 1970, 2244, 1971)
union
select user_id, @taxes, level from users_skills where skill_id in (2202, 1189)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @accounting from fr_jobs_skills where skill_id in (1337, 1168, 1424, 2202, 1148, 1846, 1847, 1968)
union
select job_id, @accounts_payable from fr_jobs_skills where skill_id in (1424, 1317)
union
select job_id, @accounts_receivable from fr_jobs_skills where skill_id in (1317)
union
select job_id, @bookkeeping from fr_jobs_skills where skill_id in (1174, 1337, 1168, 1179, 1176)
union
select job_id, @finance from fr_jobs_skills where skill_id in (1168, 1177, 1183, 1316, 1459, 1970, 2244, 1971)
union
select job_id, @taxes from fr_jobs_skills where skill_id in (2202, 1189)
;
delete from users_skills where skill_id in       (1174, 1337, 1168, 1424, 2202, 1148, 1846, 1847, 1968, 1189, 1177, 1183, 1316, 1459, 1970, 2244, 1971, 1317, 1179, 1176);
delete from fr_jobs_skills where skill_id in     (1174, 1337, 1168, 1424, 2202, 1148, 1846, 1847, 1968, 1189, 1177, 1183, 1316, 1459, 1970, 2244, 1971, 1317, 1179, 1176);
delete from skills_and_subcategories where id in (1174, 1337, 1168, 1424, 2202, 1148, 1846, 1847, 1968, 1189, 1177, 1183, 1316, 1459, 1970, 2244, 1971, 1317, 1179, 1176);


-- /////////////////////////////////////////
--
--    Consolidate 3D skills_and_subcategories
--
-- /////////////////////////////////////////
-- Consolidate '3D Modelling'
update ignore users_skills   set skill_id = @3d_modelling where skill_id in (1305, 1281, 1090, 1126);
update ignore fr_jobs_skills set skill_id = @3d_modelling where skill_id in (1305, 1281, 1090, 1126);
delete from skills_and_subcategories where id in                            (1305, 1281, 1090, 1126);
delete from users_skills where   skill_id in                                (1305, 1281, 1090, 1126);
delete from fr_jobs_skills where skill_id in                                (1305, 1281, 1090, 1126);
-- Consolidate '3D Animation'
update ignore users_skills   set skill_id = @3d_animation where skill_id in (1126, 1187);
update ignore fr_jobs_skills set skill_id = @3d_animation where skill_id in (1126, 1187);
delete from skills_and_subcategories where id in                            (1126, 1187);
delete from users_skills where   skill_id in                                (1126, 1187);
delete from fr_jobs_skills where skill_id in                                (1126, 1187);
-- Consolidate '3Ds Max'
update ignore users_skills   set skill_id = @3ds_max where skill_id in (1185, 1309, 1074, 1260, 1144);
update ignore fr_jobs_skills set skill_id = @3ds_max where skill_id in (1185, 1309, 1074, 1260, 1144);
delete from skills_and_subcategories where id in                       (1185, 1309, 1074, 1260, 1144);
delete from users_skills where   skill_id in                           (1185, 1309, 1074, 1260, 1144);
delete from fr_jobs_skills where skill_id in                           (1185, 1309, 1074, 1260, 1144);
-- Consolidate 'Maya'
update ignore users_skills   set skill_id = @maya where skill_id in (1134);
update ignore fr_jobs_skills set skill_id = @maya where skill_id in (1134);
delete from skills_and_subcategories where id in                    (1134);
delete from users_skills where   skill_id in                        (1134);
delete from fr_jobs_skills where skill_id in                        (1134);
-- Consolidate 'Google SketchUp'
update ignore users_skills   set skill_id = @google_sketchup where skill_id in (1299);
update ignore fr_jobs_skills set skill_id = @google_sketchup where skill_id in (1299);
delete from skills_and_subcategories where id in                               (1299);
delete from users_skills where   skill_id in                                   (1299);
delete from fr_jobs_skills where skill_id in                                   (1299);


-- /////////////////////////////////////////
--
--    Consolidate Video skills_and_subcategories
--
-- /////////////////////////////////////////
-- Consolidate 'Video Production & Editing'
update ignore users_skills   set skill_id = @video_production_editing where skill_id in (1241, 1245, 1333, 1854);
update ignore fr_jobs_skills set skill_id = @video_production_editing where skill_id in (1241, 1245, 1333, 1854);
delete from skills_and_subcategories where id in                                        (1241, 1245, 1333, 1854);
delete from users_skills where   skill_id in                                            (1241, 1245, 1333, 1854);
delete from fr_jobs_skills where skill_id in                                            (1241, 1245, 1333, 1854);

-- Consolidate photography
update ignore users_skills   set skill_id = @photography where skill_id in (1483, 1524);
update ignore fr_jobs_skills set skill_id = @photography where skill_id in (1483, 1524);
delete from skills_and_subcategories where id in                           (1483, 1524);
delete from users_skills where   skill_id in                               (1483, 1524);
delete from fr_jobs_skills where skill_id in                               (1483, 1524);


-- /////////////////////////////////////////
--
--    Consolidate Audio skills_and_subcategories
--
-- /////////////////////////////////////////
-- Consolidate 'Audio Post Production' - 1429
-- Consolidate 'audio production' - 1447
-- Consolidate 'Audio Files' - 1467
-- Consolidate 'Sound Design' - 1805
update ignore users_skills   set skill_id = @audio_production_editing where skill_id in (1429, 1447, 1467, 1805);
update ignore fr_jobs_skills set skill_id = @audio_production_editing where skill_id in (1429, 1447, 1467, 1805);
delete from skills_and_subcategories where id in                                        (1429, 1447, 1467, 1805);
delete from users_skills where   skill_id in                                            (1429, 1447, 1467, 1805);
delete from fr_jobs_skills where skill_id in                                            (1429, 1447, 1467, 1805);

-- /////////////////////////////////////////
--
--    Consolidate Writing
--
-- /////////////////////////////////////////
-- Consolidate 'Article Writing'
update ignore users_skills   set skill_id = @article_writing where skill_id in (1323, 925);
update ignore fr_jobs_skills set skill_id = @article_writing where skill_id in (1323, 925);
delete from skills_and_subcategories where id in                               (1323, 925);
delete from users_skills where   skill_id in                                   (1323, 925);
delete from fr_jobs_skills where skill_id in                                   (1323, 925);
-- Consolidate 'Academic Writing'
update ignore users_skills   set skill_id = @academic_writing where skill_id in (1491);
update ignore fr_jobs_skills set skill_id = @academic_writing where skill_id in (1491);
delete from skills_and_subcategories where id in                                (1491);
delete from users_skills where   skill_id in                                    (1491);
delete from fr_jobs_skills where skill_id in                                    (1491);
-- Consolidate 'Creative Writing'
update ignore users_skills   set skill_id = @creative_writing where skill_id in (1408, 1438, 1449, 1047, 1048);
update ignore fr_jobs_skills set skill_id = @creative_writing where skill_id in (1408, 1438, 1449, 1047, 1048);
delete from skills_and_subcategories where id in                                (1408, 1438, 1449, 1047, 1048);
delete from users_skills where   skill_id in                                    (1408, 1438, 1449, 1047, 1048);
delete from fr_jobs_skills where skill_id in                                    (1408, 1438, 1449, 1047, 1048);
-- Consolidate 'Blog Writing'
update ignore users_skills   set skill_id = @blog_writing where skill_id in (1522, 1042, 1059, 1057, 1051, 1050, 1064);
update ignore fr_jobs_skills set skill_id = @blog_writing where skill_id in (1522, 1042, 1059, 1057, 1051, 1050, 1064);
delete from skills_and_subcategories where id in                            (1522, 1042, 1059, 1057, 1051, 1050, 1064);
delete from users_skills where   skill_id in                                (1522, 1042, 1059, 1057, 1051, 1050, 1064);
delete from fr_jobs_skills where skill_id in                                (1522, 1042, 1059, 1057, 1051, 1050, 1064);
-- Consolidate 'Editing'
update ignore users_skills   set skill_id = @editing where skill_id in (1521, 1430, 1044);
update ignore fr_jobs_skills set skill_id = @editing where skill_id in (1521, 1430, 1044);
delete from skills_and_subcategories where id in                       (1521, 1430, 1044);
delete from users_skills where   skill_id in                           (1521, 1430, 1044);
delete from fr_jobs_skills where skill_id in                           (1521, 1430, 1044);
-- Consolidate 'web content'
update ignore users_skills   set skill_id = @web_content where skill_id in (1439);
update ignore fr_jobs_skills set skill_id = @web_content where skill_id in (1439);
delete from skills_and_subcategories where id in                           (1439);
delete from users_skills where   skill_id in                               (1439);
delete from fr_jobs_skills where skill_id in                               (1439);



-- /////////////////////////////////////////
--
--    Split up people who've entered multiple skills_and_subcategories
--    like this:
--        'Infosphere Datastage, Unix, PL/SQL, HTML'
--        'Logo/ Branding using Adobe Illustrator'
--        'Logo Design and Branding'
--        'Logo Design(brand identity)'
--        'Logo/ Branding using Adobe Illustrator'
--    into separate skills_and_subcategories.
--
--    Create any new skills_and_subcategories required.
--    Split on: , / and & ( using
--
-- /////////////////////////////////////////


-- /////////////////////////////////////////
--
--    Stuff with commas
--
-- /////////////////////////////////////////

delete from users_skills where user_id = 6222;
insert into users_skills
(user_id, skill_id, `level`)
values
-- AI, PSD, CDR
(6222, @adobe_illustrator, 4),
(6222, @adobe_photoshop, 4),
(6222, @coreldraw, 4)
;

delete from users_skills where user_id = 6815;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Maya, Zbrush, Photoshop, Illustrator
(6815, @maya, 5),
(6815, @zbrush, 5),
(6815, @adobe_photoshop, 5),
(6815, @adobe_illustrator, 5)
;

delete from users_skills where user_id = 129;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Photoshop,Illustrator,dreamweaver,flash,indesign
(129, @adobe_photoshop, 5),
(129, @adobe_illustrator, 5),
(129, @adobe_flash, 5),
(129, @adobe_dreamweaver, 5),
(129, @adobe_in_design, 5),
-- Php, MSQL, Joomla, Wordpress, CSS
(129, @php, 5),
(129, @mysql, 5),
(129, @wordpress, 5),
(129, @css, 5),
(129, @joomla, 5),
-- after effect, adobe premier
(129, @adobe_after_effects, 5),
(129, @abobe_premiere, 5)
;

delete from users_skills where user_id = 6886;
insert into users_skills
(user_id, skill_id, `level`)
values
-- HTML (4-5), xHTML
(6886, @html, 4),
(6886, @html5, 4),
-- Javascript / AJAX
(6886, @javascript, 4),
(6886, @ajax, 4),
-- jQuery
(6886, @jquery, 4)
;

delete from users_skills where user_id = 179 and skill_id = 1393;
insert into users_skills
(user_id, skill_id, `level`)
values
-- html, css
(179, @html, 2),
(179, @css, 2)
;

delete from users_skills where user_id = 2151;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Logo, Stationery designer
(2151, @logo_design, 4),
(2151, @stationery_design, 4)
;

delete from users_skills where user_id = 2959;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Microsoft Office (Excel,Word,PP ..)
(2959, @ms_office, 4),
(2959, @ms_excel, 4),
(2959, @ms_word, 4),
(2959, @ms_powerpoint, 4),
-- Adobe softwares (Photoshop, Illustrator, Indesign
(2959, @adobe_photoshop, 4),
(2959, @adobe_illustrator, 4),
(2959, @adobe_in_design, 4),
-- Javascript, CSS ..
(2959, @javascript, 1),
(2959, @css, 1)
;

delete from users_skills where user_id = 5878;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 3d modeling, Animation and VFX
(5878, @3d_modelling, 5),
(5878, @3d_animation, 5),
(5878, @vfx, 5)
;

delete from users_skills where user_id = 5913 and skill_id = 1180;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Asp.net,c#
(5913, @asp_net, 3),
(5878, @c_sharp, 3)
;

delete from users_skills where user_id = 5996 and skill_id = 1204;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Adobe Photoshop, Corel Draw, After Effect, Vegas Pro
(5996, @adobe_photoshop, 3),
(5996, @coreldraw, 3),
(5996, @adobe_after_effects, 3),
(5996, @vegas_pro, 3)
;

delete from users_skills where user_id = 6015 and skill_id = 1220;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Shopify,wordpress and e-commerce
(6015, @shopify, 5),
(6015, @wordpress, 5),
(6015, @ecommerce, 5)
;

delete from users_skills where user_id = 6243;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Corel draw, adobe illustrator
(6243, @coreldraw, 5),
(6243, @adobe_illustrator, 5)
;

delete from users_skills where user_id = 6272;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Corel Draw, Adobe Photoshop, Flash
(6272, @coreldraw, 1),
(6272, @adobe_photoshop, 1),
(6272, @adobe_flash, 1)
;

delete from users_skills where user_id = 6369;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Adobe Photoshop, Illustrator
(6369, @adobe_photoshop, 3),
(6369, @adobe_illustrator, 3)
;

delete from users_skills where user_id = 6868;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'LAMP'
(6868, @linux, 4),
(6868, @apache, 4),
(6868, @mysql, 4),
-- Windows, IIS, MS SQL SERVER, ASP.NET
(6868, @windows, 4),
(6868, @iis, 4),
(6868, @ms_sql_server, 4),
(6868, @asp_net, 4),
-- CMS [Drupal, Joomla, Wordpress, MODX, DotNet Nuke]
(6868, @cms, 5),
(6868, @drupal, 5),
(6868, @joomla, 5),
(6868, @wordpress, 5),
(6868, @modx, 5),
(6868, @dot_net_nuke, 5)
;

delete from users_skills where user_id = 6409 and skill_id = 1321;
insert into users_skills
(user_id, skill_id, `level`)
values
-- CSS, HTML, PHP, MYSQL, ZENCART, JAVA
(6409, @css, 3),
(6409, @html, 3),
(6409, @php, 3),
(6409, @mysql, 3),
(6409, @zen_cart, 3),
(6409, @java, 3)
;


delete from users_skills where user_id = 6507;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Microsoft Office, Excel, Access, PowerPoint, Word
(6507, @ms_office, 4),
(6507, @ms_excel, 4),
(6507, @ms_access, 4),
(6507, @ms_powerpoint, 4),
(6507, @ms_word, 4),
-- HTML 4.01 / HTML5 / XHTML 1.0 / CSS 2.0 / CSS 3.0
(6507, @html, 3),
(6507, @html5, 3),
(6507, @css, 3)
;

delete from users_skills where user_id = 6564 and skill_id = 1416;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Infosphere Datastage, Unix, PL/SQL, HTML
(6564, @infosphere, 2),
(6564, @unix, 2),
(6564, @pl_sql, 2),
(6564, @html, 2)
;



-- /////////////////////////////////////////
--
--    Stuff with ands
--
-- /////////////////////////////////////////

delete from users_skills where user_id = 1477 and skill_id = 1218;
insert into users_skills
(user_id, skill_id, `level`)
values
-- HTML and CSS
(1477, @html, 4),
(1477, @css, 4)
;

delete from users_skills where user_id = 1989;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Logo and Branding
(1989, @logo_design, 4),
(1989, @branding, 4),
-- Infographics and Illustration
(1989, @infographics, 5),
(1989, @illustration, 5),
-- Graphic Designs and Concept
(1989, @graphic_design, 5),
-- Print Ads and Stationery Designs
(1989, @print_design, 5),
(1989, @stationery_design, 5),
-- Web Pages Designs
(1989, 33, 5)
;

delete from users_skills where user_id = 6047 and skill_id = 1230;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Logo and Branding
(6047, @logo_design, 5),
(6047, @branding, 5)
;



-- /////////////////////////////////////////
--
--    Stuff with /'s
--
-- /////////////////////////////////////////
delete from users_skills where user_id = 570 and skill_id = 1098;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Advertising/graphic design'
(570, @advertising, 5),
(570, @graphic_design, 5)
;

delete from users_skills where user_id = 2315;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Website/graphic design'
(2315, @web_design, 5),
(2315, @graphic_design, 5)
;

delete from users_skills where user_id = 733 and skill_id = 988;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Logo/ Branding using Adobe Illustrator'
(733, @logo_design, 4),
(733, @branding, 4),
(733, @adobe_illustrator, 4)
;

delete from users_skills where user_id = 5841;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Logo Design(brand identity)'
(5841, @branding, 3),
(5841, @logo_design, 3)
;

delete from users_skills where user_id = 6887;
insert into users_skills
(user_id, skill_id, `level`)
values
-- ' Adobe Suite, Javascript, MySQL, .Net/Asp'
(6887, @adobe_creative_suite, 4),
(6887, @javascript, 4),
(6887, @mysql, 4),
(6887, @asp_net, 4),
-- 'JQuery, CSS, Business development'
(6887, @jquery, 4),
(6887, @css, 4),
(6887, @bus_development, 4)
;

-- /////////////////////////////////////////
--
--    Stuff with &'s
--
-- /////////////////////////////////////////

delete from users_skills where user_id = 6306;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Graphics & illustrations'
(6306, @graphic_design, 5),
(6306, @illustration, 5),
(6306, @adobe_illustrator, 5),
(6306, @adobe_photoshop, 5)
;

delete from users_skills where user_id = 6033;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Web development & graphics designer'
(6033, @graphic_design, 4),
(6033, @web_design, 4),
(6033, @web_development, 4)
;

delete from users_skills where user_id = 6928;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Web Designer & Developer'
(6928, @graphic_design, 5),
(6928, @web_design, 5),
(6928, @web_development, 5)
;

delete from users_skills where user_id = 6322;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Web Designer & Developer'
(6322, @graphic_design, 2),
(6322, @web_design, 2),
(6322, @web_development, 2),
-- '3D Architectural Modeling'
(6322, @3d_modelling, 4),
(6322, @3d_animation, 4),
(6322, @3ds_max, 5),
-- 'Audio & Video Productions'
(6322, @video_production_editing, 2),
(6322, @video_capture, 2),
(6322, @audio_production_editing, 2),
(6322, @audio_capture, 2),
-- Adobe
(6322, @adobe_photoshop, 5),
(6322, @adobe_illustrator, 5),
(6322, @adobe_dreamweaver, 5),
(6322, @adobe_flash, 5),
(6322, @adobe_premire, 4),
-- UDK-Unreal Development Kit
(6322, @game_development, 1),
(6322, @udk, 1)
;

delete from users_skills where user_id = 3918;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Audio & Video Productions'
(3918, @video_production_editing, 3),
(3918, @audio_production_editing, 3),
-- 'logo design'
(3918, @logo_design, 4),
-- 'comedy writer'
(3918, @comedy_writing, 4)
;

-- /////////////////////////////////////////
--
--   Cleanup languages and translation
--
-- /////////////////////////////////////////

delete from users_skills where user_id = 3384 and skill_id = 236;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Japanese><English Translation
(3384, @translation, 4),
(3384, @lang_english, 4),
(3384, @lang_japanese, 4)
;

delete from users_skills where user_id = 7373 and skill_id = 1883;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Dutch Translation
(7373, @translation, 4),
(7373, @lang_english, 4),
(7373, @lang_dutch, 4)
;

delete from users_skills where user_id = 7412 and skill_id = 1886;
insert into users_skills
(user_id, skill_id, `level`)
values
-- Translations English-Spanish, Spanish- English
(7412, @translation, 1),
(7412, @lang_english, 1),
(7412, @lang_spanish, 1)
;


delete from users_skills where user_id = 6555;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'translating texts from English into Indonesian and vice versa'
(6555, @article_writing, 4),
(6555, @translation, 4),
(6555, @lang_english, 4),
(6555, @lang_indonesian, 4)
;

delete from users_skills where user_id = 6701 and skill_id = 1461;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'English to Hebrew translation and localization of technical, marketing, UI & website texts.'
(6701, @translation, 5),
(6701, @lang_english, 5),
(6701, @lang_hebrew, 5)
;

delete from users_skills where user_id = 7007 and skill_id = 1707;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'Translation to italian and writing in italian'
(7007, @translation, 4),
(7007, @lang_english, 4),
(7007, @lang_italian, 4)
;

delete from users_skills where user_id = 6880 and skill_id = 1520;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'English, Spanish and Bulgarian written and spoken'
(6880, @translation, 5),
(6880, @lang_english, 5),
(6880, @lang_spanish, 5),
(6880, @lang_bulgarian, 5)
;

delete from users_skills where user_id = 4270 and skill_id = 236;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'from english to arabic '
(4270, @translation, 5),
(4270, @lang_english, 5),
(4270, @lang_arabic, 5)
;

delete from users_skills where user_id = 5120 and skill_id = 337;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'English-Serbian, English-Hunagrian'
(5120, @translation, 4),
(5120, @lang_english, 4),
(5120, @lang_serbian, 4),
(5120, @lang_hungarian, 4)
;


delete from users_skills where user_id = 6991;
insert into users_skills
(user_id, skill_id, `level`)
values
-- 'translator, proofreader, editor, writer/re-writer'
(6991, @translation, 1),
(6991, @lang_english, 1),
(6991, @proofreading, 1),
(6991, @editing, 1)
;

delete from fr_jobs_skills where skill_id = 1712;
insert into fr_jobs_skills
(job_id, skill_id)
values
-- 'Japanese to English translation'
(464, @translation),
(464, @lang_english),
(464, @lang_japanese)
;

-- Add English & Spanish skills for Elena
insert into users_skills
(user_id, skill_id, `level`, featured)
values
(7555, @lang_english, 4, 1),
(7555, @lang_spanish, 5, 1)
;

-- add business cards skill to everyone who entered a business card contest
INSERT INTO users_skills   (skill_id, user_id, LEVEL)
SELECT DISTINCT @business_cards, designer_id, 3 FROM dt_entries WHERE project_id IN
(SELECT id FROM dt_projects WHERE public_description LIKE "%card%" AND STATUS=4 AND project_type_id = 13)
;

-- add book cover design skill to everyone who entered a book cover design contest
INSERT INTO users_skills   (skill_id, user_id, LEVEL)
SELECT DISTINCT @book_design, designer_id, 3 FROM dt_entries WHERE project_id IN
(SELECT id FROM dt_projects WHERE STATUS=4 AND project_type_id = 15)
;


-- /////////////////////////////////////////
--
--   Cleanup by deleting any orphans
--
-- /////////////////////////////////////////

-- Delete skills_and_subcategories that aren't referenced in either user_skills_and_subcategories or fr_jobs_skills
drop table if exists orphans;
create temporary table orphans
select id from skills_and_subcategories where
not exists (select skill_id from users_skills where skill_id = skills_and_subcategories.id)
and
not exists (select skill_id from fr_jobs_skills where skill_id = skills_and_subcategories.id)
and is_subcategory = 0
;
delete from skills_and_subcategories where id in (select id from orphans);

-- Delete user_skills_and_subcategories that don't point to a skills_and_subcategories record.
drop table if exists orphans;
create temporary table orphans
select skill_id from users_skills where
skill_id not in (select id from skills_and_subcategories)
;
delete from users_skills where skill_id in (select skill_id from orphans);

-- Delete fr_jobs_skills that don't point to a skills_and_subcategories record.
drop table if exists orphans;
create temporary table orphans
select skill_id from fr_jobs_skills where
skill_id not in (select id from skills_and_subcategories)
;
delete from fr_jobs_skills where skill_id in (select skill_id from orphans);

-- Delete user_skills_and_subcategories that don't point to a users record.
drop table if exists orphans;
create temporary table orphans
select user_id from users_skills where
user_id not in (select id from users)
;
delete from users_skills where user_id in (select user_id from orphans);

-- select 'All Done';