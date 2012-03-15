USE htw_after;
SET @coreldraw = 161;

SET @adobe_acrobat = 1106;
SET @adobe_creative_suite = 1192;
SET @adobe_photoshop = 42;
SET @adobe_illustrator = 43;
SET @adobe_flash = 27;
SET @adobe_in_design = 131;
SET @adobe_pagemaker = 1293;
SET @adobe_fireworks = 349;
SET @adobe_dreamweaver = 993;
SET @adobe_after_effects = 1083;
SET @adobe_soundbooth = 1851;

SET @quarkxpress = 992;
SET @autocad = 995;

SET @logo_design = 1049;
SET @branding = 1062;
SET @illustration = 274;
SET @infographics = 1196;
SET @advertising = 1002;

SET @brochure_design = 1207;
SET @graphic_design = 82;
SET @web_design = 147;
SET @print_design = 1097;
SET @packaging_design = 332;
SET @banner_ad_design = 1283;
SET @cover_design = 737;
SET @page_layout = 1290;
SET @drawing = 196;
SET @photography = 1231;
SET @business_cards = 1788;
SET @book_design = 1988;

SET @ms_office = 1033;
SET @ms_access = 31;
SET @ms_excel = 388;
SET @ms_word = 1423;
SET @ms_powerpoint = 1339;

SET @2d_animation = 216;
SET @3d_animation = 1338;
SET @3d_modelling = 1305;
SET @3ds_max = 1292;
SET @maya = 1132;
SET @google_sketchup = 1280;
SET @cinema_4d = 1320;

SET @cms = 1152;
SET @joomla = 1058;
SET @wordpress = 23;
SET @social_media = 592;
SET @django = 1155;
SET @magento = 1221;
SET @drupal = 1784;

SET @cakephp = 1474;

SET @web_development = 990;
SET @html = 292;
SET @html5 = 232;
SET @ajax = 2;
SET @javascript = 994;
SET @jquery = 1511;
SET @css = 6;

SET @seo = 69;

SET @php = 13;
SET @asp_net = 1020;

SET @c_plus_plus = 1005;

SET @mysql = 33;
SET @ms_sql_server = 1015;

SET @windows = 355;
SET @java = 98;

SET @mobile_development = 1035;

SET @game_development = 1896;

SET @accounting = 387;
SET @accounts_payable = 702;
SET @accounts_receivable = 1184;
SET @bookkeeping = 1179;
SET @quickbooks_quicken = 1172;
SET @eforms = 1496;
SET @taxes = 1976;

SET @cust_service = 389;
SET @data_entry = 64;
SET @transcription = 1112;

SET @database_dev = 446;

SET @bus_plans = 1173;
SET @bus_writing = 1145;
SET @web_management = 1757;

SET @article_writing = 644;
SET @academic_writing = 642;
SET @copywriting = 1063;
SET @technical_writing = 1239;
SET @creative_writing = 1056;
SET @blog_writing = 1071;
SET @translation = 1461;
SET @editing = 1469;
SET @scriptwriting = 1003;
SET @resume_writing = 1061;
SET @press_release_writing = 1053;
SET @proofreading = 1431;
SET @comedy_writing = 1726;
SET @web_content = 1692;

SET @video_production_editing = 1414;
SET @video_capture = 1454;

SET @final_cut_pro = 1000;


SET @cat_software_and_web = 1;
SET @cat_writing = 4;
SET @cat_office_admin = 5;
SET @cat_video_and_multimedia = 6;
SET @cat_sales_and_marketing = 8;
SET @cat_business = 9;
SET @cat_databases = 11;
SET @cat_design = 25;
SET @cat_system_admin = 14;

SET @abobe_premiere = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Adobe Premiere' AND skills.category_id= @cat_video_and_multimedia);
SET @vfx = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Visual Effects (VFX)' AND skills.category_id= @cat_video_and_multimedia);
SET @vegas_pro = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Vegas Pro' AND skills.category_id= @cat_video_and_multimedia);
SET @stationery_design = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Stationery Design' AND skills.category_id= @cat_design);
SET @zbrush = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='ZBrush' AND skills.category_id= @cat_design);
SET @c_sharp = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='C#' AND skills.category_id= @cat_software_and_web);
SET @jsp = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='JSP' AND skills.category_id= @cat_software_and_web);
SET @shopify = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Shopify' AND skills.category_id= @cat_software_and_web);
SET @ecommerce = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='eCommerce' AND skills.category_id= @cat_software_and_web);
SET @facebook = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Facebook' AND skills.category_id= @cat_software_and_web);
SET @c_programming = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='C Programming' AND skills.category_id= @cat_software_and_web);
SET @objective_c = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Objective C' AND skills.category_id= @cat_software_and_web);
SET @c_sharp = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='C# Programming' AND skills.category_id= @cat_software_and_web);
SET @udk = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Unreal Development Kit' AND skills.category_id= @cat_software_and_web);
SET @zen_cart = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Zen Cart' AND skills.category_id= @cat_software_and_web);
SET @modx = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='MODx' AND skills.category_id= @cat_software_and_web);
SET @dot_net_nuke = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='DotNetNuke' AND skills.category_id= @cat_software_and_web);
SET @infosphere = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Infosphere Datastage' AND skills.category_id= @cat_databases);
SET @oracle = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Oracle Database' AND skills.category_id= @cat_databases);
SET @pl_sql = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='PL/SQL' AND skills.category_id= @cat_databases);
SET @unix = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='UNIX' AND skills.category_id=  @cat_system_admin);
SET @linux = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Linux' AND skills.category_id=  @cat_system_admin);
SET @apache = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Apache' AND skills.category_id=  @cat_system_admin);
SET @iis = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='IIS' AND skills.category_id=  @cat_system_admin);
SET @finance = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Finance' AND skills.category_id= @cat_business);
SET @bus_development = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Business Development' AND skills.category_id= @cat_business);
SET @audio_capture = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Audio Capture' AND skills.category_id= @cat_video_and_multimedia);
SET @audio_production_editing = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Audio Production & Editing' AND skills.category_id= @cat_video_and_multimedia);

SET @lang_mandarin = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Mandarin' AND skills.category_id= @cat_writing);
SET @lang_spanish = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Spanish' AND skills.category_id= @cat_writing);
SET @lang_english =(SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='English' AND skills.category_id= @cat_writing);
SET @lang_urdu = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Hindi-Urdu' AND skills.category_id= @cat_writing);
SET @lang_arabic = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Arabic' AND skills.category_id= @cat_writing);
SET @lang_bengali =(SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Bengali' AND skills.category_id= @cat_writing);
SET @lang_portuguese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Portuguese' AND skills.category_id= @cat_writing);
SET @lang_russian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Russian' AND skills.category_id= @cat_writing);
SET @lang_japanese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Japanese' AND skills.category_id= @cat_writing);
SET @lang_punjabi = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Punjabi' AND skills.category_id= @cat_writing);
SET @lang_german = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='German' AND skills.category_id= @cat_writing);
SET @lang_javanese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Javanese' AND skills.category_id= @cat_writing);
SET @lang_wu = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Wu (Shanghainese)' AND skills.category_id= @cat_writing);
SET @lang_marathi = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Marathi' AND skills.category_id= @cat_writing);
SET @lang_telugu = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Telugu' AND skills.category_id= @cat_writing);
SET @lang_vietnamese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Vietnamese' AND skills.category_id= @cat_writing);
SET @lang_french = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='French' AND skills.category_id= @cat_writing);
SET @lang_korean = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Korean' AND skills.category_id= @cat_writing);
SET @lang_tamil = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Tamil' AND skills.category_id= @cat_writing);
SET @lang_cantonese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Yue (Cantonese)' AND skills.category_id= @cat_writing);
SET @lang_turkish = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Turkish' AND skills.category_id= @cat_writing);
SET @lang_pashto = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Pashto' AND skills.category_id= @cat_writing);
SET @lang_italian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Italian' AND skills.category_id= @cat_writing);
SET @lang_taiwanese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Min Nan (Amoy, Hokkien, Taiwanese)' AND skills.category_id= @cat_writing);
SET @lang_gujarati = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Gujarati' AND skills.category_id= @cat_writing);
SET @lang_polish = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Polish' AND skills.category_id= @cat_writing);
SET @lang_persian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Persian' AND skills.category_id= @cat_writing);
SET @lang_bhojpuri = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Bhojpuri' AND skills.category_id= @cat_writing);
SET @lang_awadhi = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Awadhi' AND skills.category_id= @cat_writing);
SET @lang_ukrainian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Ukrainian' AND skills.category_id= @cat_writing);
SET @lang_malay = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Malay (Malaysian-Indonesian)' AND skills.category_id= @cat_writing);
SET @lang_indonesian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Indonesian' AND skills.category_id= @cat_writing);
SET @lang_hunanese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Xiang (Hunanese)' AND skills.category_id= @cat_writing);
SET @lang_malayalam = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Malayalam' AND skills.category_id= @cat_writing);
SET @lang_kannada = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Kannada' AND skills.category_id= @cat_writing);
SET @lang_maithili = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Maithili' AND skills.category_id= @cat_writing);
SET @lang_sundanese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Sundanese' AND skills.category_id= @cat_writing);
SET @lang_burmese = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Burmese' AND skills.category_id= @cat_writing);
SET @lang_oriya = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Oriya' AND skills.category_id= @cat_writing);
SET @lang_marwari =(SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Marwari' AND skills.category_id= @cat_writing);
SET @lang_hakka = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Hakka' AND skills.category_id= @cat_writing);
SET @lang_thai = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Thai' AND skills.category_id= @cat_writing);
SET @lang_filipino = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Tagalog (Filipino)' AND skills.category_id= @cat_writing);
SET @lang_romanian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Romanian' AND skills.category_id= @cat_writing);
SET @lang_dutch = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Dutch' AND skills.category_id= @cat_writing);
SET @lang_hebrew = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Hebrew' AND skills.category_id= @cat_writing);
SET @lang_bulgarian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Bulgarian' AND skills.category_id= @cat_writing);
SET @lang_hungarian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Hungarian' AND skills.category_id= @cat_writing);
SET @lang_serbian = (SELECT MAX(skills.id) FROM skills_and_subcategories AS skills WHERE BINARY skills.name='Serbian' AND skills.category_id= @cat_writing);
