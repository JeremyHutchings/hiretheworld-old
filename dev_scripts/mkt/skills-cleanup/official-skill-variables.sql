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
--  Assign named variables to officially blessed skills
--
-- /////////////////////////////////////////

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

set @coreldraw = 161;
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
set @corelpainter = 1435;
set @web_development = 1905;
set @ruby = 1011;
set @ruby_on_rails = 1473;
set @codeigniter = 2146;
set @dot_net_nuke = 2304;
set @ecommerce = 1894;
set @sql_azure = 1766;
set @git = 1765;
set @actionscript = 2224;
set @facebook = 2297;
set @twitter = 2246;
set @t_shirt_design = 1731;
set @article_rewriting = 1819;
set @article_writing = 1912;
set @ebook_writing = 1916;
set @cinema4d = 1320;
set @zbrush = 2291;
set @3dsmax = 1292;
set @blender = 1753;
set @visual_effects = 2289;
set @media_pitching = 1808;
set @digital_image_editing = 1941;
set @android_dev = 1019;
set @virtual_assistant = 1935;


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