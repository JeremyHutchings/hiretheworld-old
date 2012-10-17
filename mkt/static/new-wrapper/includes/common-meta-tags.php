    <? include('mkt/static/new-wrapper/includes/common_variables.php'); ?>

    <?
        $config = pre_ci_load_config();
        $version = $config['version'];
        $fb_app_id = $config['facebook']['appId'];
        $fb_admin_id = $config['facebook']['adminId'];
    ?>

    <?
    // exclude SFU Venture Labs/HTW Office IP address & only output on production
    if ($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production') {
      // output kissmetrics analytics code.
      include('mkt/static/includes/kissmetrics-analytics.html');
    }
    ?>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Language" content="en" />
    <title><?= $page_title.' | HiretheWorld' ?></title>
    <meta name="description" content="<?= trim($page_description) ?>" />

    <meta name="author" content="Hire The World Enterprizes Inc." />
    <meta name="copyright" content="&copy; HiretheWorld 2009-2012" />

    <meta http-equiv="imagetoolbar" content="no" />

    <meta property="og:image" content="<?= site_url('application/images/og_logo_2.png') ?>" />
    <meta property="og:title" content="<?= $page_title ?>" />
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="<?= 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; ?>"/>
    <meta property="og:site_name" content="HiretheWorld"/>
    <meta property="og:description" content="<?= $page_description ?>" />
    <meta property="fb:app_id" content="<?= $fb_app_id ?>" />
    <meta property="fb:admins" content="<?= $fb_admin_id ?>" />

    <link rel="shortcut icon" href="/application/images/favicon.ico" type="image/x-icon" />
    <link rel="canonical" href="<?= site_url(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)) ?>" />
    <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>


    <? if(isset($user_data) && $user_data->logged_in): ?>
        <link rel="stylesheet" type="text/css" href="/application/css/header-footer/list.css?vers=<?= $version ?>" media="all" />
        <link rel="stylesheet" type="text/css" href="/application/css/header-footer/icon.css?vers=<?= $version ?>" media="all" />
        <link rel="stylesheet" type="text/css" href="/application/css/header-footer/menu.css?vers=<?= $version ?>" media="all" />
        <link rel="stylesheet" type="text/css" href="/application/css/header-footer/navbar.css?vers=<?= $version ?>" media="all" />
        <link rel="stylesheet" type="text/css" href="/application/css/HTW/screen.css?vers=<?= $version ?>" media="all" />
        <script type="text/javascript" src="/application/scripts/HTW/main.js?vers=<?= $version ?>"></script>
        <script type="text/javascript" src="/application/scripts/HTW/navbar.js?vers=<?= $version ?>"></script>
    <? endif ?>
