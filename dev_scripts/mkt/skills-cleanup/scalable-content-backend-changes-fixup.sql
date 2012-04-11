-- //////////////////////////////////////////
--
--    Fixup skills that were added last time, but removed by the orphan removal stuff at the end.
--
-- //////////////////////////////////////////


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
--  Add some new skills
--
-- /////////////////////////////////////////

ALTER TABLE `skills_and_subcategories`
ADD UNIQUE INDEX `idx_name_category` (`name` ASC, `category_id` ASC, `is_subcategory` ASC);

insert ignore into skills_and_subcategories (name, category_id) values ('Adobe Premiere', @cat_video_and_multimedia);
insert ignore into skills_and_subcategories (name, category_id) values ('Visual Effects (VFX)', @cat_video_and_multimedia);
insert ignore into skills_and_subcategories (name, category_id) values ('Vegas Pro', @cat_video_and_multimedia);

insert ignore into skills_and_subcategories (name, category_id) values ('ZBrush', @cat_video_and_multimedia);
insert ignore into skills_and_subcategories (name, category_id, is_subcategory, fr_ready, display_order) values ('Other Graphic Design Project', @cat_design, 1, 1, 99);

insert ignore into skills_and_subcategories (name, category_id) values ('C#', @cat_software_and_web);
insert ignore into skills_and_subcategories (name, category_id) values ('JSP', @cat_software_and_web);
insert ignore into skills_and_subcategories (name, category_id) values ('Shopify', @cat_software_and_web);
insert ignore into skills_and_subcategories (name, category_id) values ('eCommerce', @cat_software_and_web);
insert ignore into skills_and_subcategories (name, category_id) values ('Facebook', @cat_software_and_web);

insert ignore into skills_and_subcategories (name, category_id) values ('C Programming', @cat_software_and_web);
insert ignore into skills_and_subcategories (name, category_id) values ('Objective C', @cat_software_and_web);
insert ignore into skills_and_subcategories (name, category_id) values ('C# Programming', @cat_software_and_web);

insert ignore into skills_and_subcategories (name, category_id) values ('Unreal Development Kit', @cat_software_and_web);

insert ignore into skills_and_subcategories (name, category_id) values ('Zen Cart', @cat_software_and_web);
insert ignore into skills_and_subcategories (name, category_id) values ('MODx', @cat_software_and_web);
insert ignore into skills_and_subcategories (name, category_id) values ('DotNetNuke', @cat_software_and_web);

insert ignore into skills_and_subcategories (name, category_id) values ('Infosphere Datastage', @cat_databases);
insert ignore into skills_and_subcategories (name, category_id) values ('Oracle Database', @cat_databases);
insert ignore into skills_and_subcategories (name, category_id) values ('PL/SQL', @cat_databases);

insert ignore into skills_and_subcategories (name, category_id) values ('UNIX', @cat_system_admin);
insert ignore into skills_and_subcategories (name, category_id) values ('Linux', @cat_system_admin);
insert ignore into skills_and_subcategories (name, category_id) values ('Apache', @cat_system_admin);
insert ignore into skills_and_subcategories (name, category_id) values ('IIS', @cat_system_admin);

insert ignore into skills_and_subcategories (name, category_id) values ('Finance', @cat_business);
insert ignore into skills_and_subcategories (name, category_id) values ('Business Development', @cat_business);
insert ignore into skills_and_subcategories (name, category_id, is_subcategory, fr_ready, display_order) values ('Other Business, Accounting & Legal Project', @cat_business, 1, 1, 99);

insert ignore into skills_and_subcategories (name, category_id) values ('Audio Capture', @cat_video_and_multimedia);
insert ignore into skills_and_subcategories (name, category_id) values ('Audio Production & Editing', @cat_video_and_multimedia);

-- /////////////////////////////////////////
--
--  Add Langugages
--
-- /////////////////////////////////////////

-- From here: http://en.wikipedia.org/wiki/List_of_languages_by_number_of_native_speakers
-- Added in order until I'd covered our five largest countries by visits

insert ignore into skills_and_subcategories (name, category_id) values ('Mandarin', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Spanish', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('English', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Hindi-Urdu', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Arabic', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Bengali', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Portuguese', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Russian', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Japanese', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Punjabi', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('German', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Javanese', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Wu (Shanghainese)', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Marathi', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Telugu', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Vietnamese', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('French', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Korean', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Tamil', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Yue (Cantonese)', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Turkish', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Pashto', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Italian', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Min Nan (Amoy, Hokkien, Taiwanese)', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Gujarati', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Polish', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Persian', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Bhojpuri', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Awadhi', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Ukrainian', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Malay (Malaysian-Indonesian)', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Indonesian', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Xiang (Hunanese)', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Malayalam', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Kannada', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Maithili', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Sundanese', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Burmese', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Oriya', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Marwari', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Hakka', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Thai', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Tagalog (Filipino)', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Romanian', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Dutch', @cat_writing);

-- Some more added to cover people who'd already added these as ad-hoc skills_and_subcategories
insert ignore into skills_and_subcategories (name, category_id) values ('Hebrew', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Bulgarian', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Hungarian', @cat_writing);
insert ignore into skills_and_subcategories (name, category_id) values ('Serbian', @cat_writing);


ALTER TABLE `skills_and_subcategories`
DROP INDEX `idx_name_category`;