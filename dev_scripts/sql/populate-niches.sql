-- Create variables for niches
set @niche_retail = 1;
set @niche_health = 2;
set @niche_sports = 3;
set @niche_photography = 5;
set @niche_education = 7;
set @niche_media = 8;
set @niche_energy = 9;
set @niche_baby_care = 10;
set @niche_vehicle = 11;
set @niche_nanaimo = 12;
set @niche_realtors_and_realty = 13;
set @niche_music = 14;
set @niche_marketing = 15;
set @niche_sales = 16;
set @niche_online_services = 17;
set @niche_restaurant = 18;
set @niche_blog_design = 19;
set @niche_business_website = 20;
set @niche_trip_planning = 21;
set @niche_personal_tasks = 22;
set @niche_how_it_works_video = 23;
set @niche_presentation = 24;
set @niche_classified_postings = 25;
set @niche_internet_marketing = 26;
set @niche_sales_and_marketing = 27;
set @niche_wordpress_development = 28;
set @niche_bookkeeping = 29;

-- create variables for each user
set @lbernabel =        (select id from users where user_name = 'lbernabel');
set @nutankumar =       (select id from users where user_name = 'nutankumar');
set @nhey27th =         (select id from users where user_name = 'nhey27th');
set @graxiasnook =      (select id from users where user_name = 'graxiasnook');
set @gurupriya =        (select id from users where user_name = 'gurupriya');
set @harold2022 =       (select id from users where user_name = 'harold2022');
set @mediascape =       (select id from users where user_name = 'mediascape');
set @samic =            (select id from users where user_name = 'samic');
set @zenfreese =        (select id from users where user_name = 'zen.freese');
set @orangesnakevfx =   (select id from users where user_name = 'orangesnakevfx');
set @nathanskillen =    (select id from users where user_name = 'nathanskillen');
set @jrdmedia =         (select id from users where user_name = 'jrdmedia');
set @ck2design =        (select id from users where user_name = 'ck2design');
set @sharonmiki =       (select id from users where user_name = 'sharonmiki');
set @mildred37 =        (select id from users where user_name = 'mildred37');
set @sybeliaventures =  (select id from users where user_name = 'SybeliaVentures');
set @talha_khan06 =     (select id from users where user_name = 'talha_khan06');
set @internetexposure = (select id from users where user_name = 'internetexposure');

-- Flag users as good mkt material
INSERT IGNORE INTO mkt_metadata_users
(`user_id`, `last_checked_date`)
VALUES
(@lbernabel, now()),
(@nutankumar, now()),
(@nhey27th, now()),
(@graxiasnook, now()),
(@gurupriya, now()),
(@harold2022, now()),
(@mediascape, now()),
(@samic, now()),
(@zenfreese, now()),
(@orangesnakevfx, now()),
(@nathanskillen, now()),
(@jrdmedia, now()),
(@ck2design, now()),
(@sharonmiki, now()),
(@mildred37, now()),
(@sybeliaventures, now()),
(@talha_khan06, now()),
(@internetexposure, now())
;


-- Add users to niches
INSERT IGNORE INTO mkt_metadata_all_niches
(`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`)
VALUES
(@lbernabel,     @niche_trip_planning, 3),
(@nutankumar,    @niche_trip_planning, 3),
(@nhey27th,      @niche_trip_planning, 3),
(@graxiasnook,   @niche_trip_planning, 3),
(@gurupriya,     @niche_trip_planning, 3),
(@harold2022,    @niche_trip_planning, 3),
(@talha_khan06,  @niche_trip_planning, 3)
;

-- Add users to niches
INSERT IGNORE INTO mkt_metadata_all_niches
(`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`)
VALUES
(@lbernabel,     @niche_personal_tasks, 3),
(@nutankumar,    @niche_personal_tasks, 3),
(@nhey27th,      @niche_personal_tasks, 3),
(@graxiasnook,   @niche_personal_tasks, 3),
(@gurupriya,     @niche_personal_tasks, 3),
(@harold2022,    @niche_personal_tasks, 3),
(@talha_khan06,  @niche_personal_tasks, 3)
;

-- Add users to niches
INSERT IGNORE INTO mkt_metadata_all_niches
(`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`)
VALUES
(@mediascape,     @niche_how_it_works_video, 3),
(@samic,          @niche_how_it_works_video, 3),
(@zenfreese,      @niche_how_it_works_video, 3),
(@orangesnakevfx, @niche_how_it_works_video, 3),
(@nathanskillen,  @niche_how_it_works_video, 3),
(@jrdmedia,       @niche_how_it_works_video, 3),
(@ck2design,      @niche_how_it_works_video, 3)
;

-- Add users to niches
INSERT IGNORE INTO mkt_metadata_all_niches
(`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`)
VALUES
(@lbernabel,     @niche_classified_postings, 3),
(@nutankumar,    @niche_classified_postings, 3),
(@nhey27th,      @niche_classified_postings, 3),
(@graxiasnook,   @niche_classified_postings, 3),
(@gurupriya,     @niche_classified_postings, 3),
(@harold2022,    @niche_classified_postings, 3),
(@talha_khan06,  @niche_classified_postings, 3)
;

-- Add users to niches
INSERT IGNORE INTO mkt_metadata_all_niches
(`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`)
VALUES
(@sharonmiki,         @niche_internet_marketing, 3),
(@mildred37,          @niche_internet_marketing, 3),
(@sybeliaventures,    @niche_internet_marketing, 3),
(@internetexposure,   @niche_internet_marketing, 3)
;

-- Add users to niches
INSERT IGNORE INTO mkt_metadata_all_niches
(`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`)
VALUES
(@sharonmiki,         @niche_sales_and_marketing, 3),
(@mildred37,          @niche_sales_and_marketing, 3),
(@sybeliaventures,    @niche_sales_and_marketing, 3),
(@internetexposure,   @niche_sales_and_marketing, 3)
;