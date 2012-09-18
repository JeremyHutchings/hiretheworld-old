    <? include('mkt/static/includes/common_variables.php'); ?>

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
    <link rel="stylesheet" type="text/css" href="/application/css/header-footer/list.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/mkt/type/proximanova.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/header-footer/icon.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/header-footer/menu.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/header-footer/navbar.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/header-footer/footer.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/header-footer/dropdown-login-box.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/screen.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/inputs.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/print.css?vers=<?= $version ?>" media="print" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/message-counter.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/bootstrap-buttons.css?vers=<?= $version ?>" media="all" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/mkt.css?vers=<?= $version ?>" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/buttons.css?vers=<?= $version ?>" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/qtip.css?vers=<?= $version ?>" />
    <!--[if IE 7]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/ie7-hacks.css" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/fallr.css" media="all" />
    <link rel="stylesheet" type="text/css" href="/application/css/header-footer/header-ie7.css" media="all"/>
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/ie7-new-browser.css" media="all" /><![endif]-->
    <!--[if IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/ie8-hacks.css" />
    <link rel="stylesheet" type="text/css" href="/application/css/header-footer/footer-ie8.css" media="all"/><![endif]-->

    <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
    <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.19/jquery-ui.js"></script>
    <script type="text/javascript" src="/application/scripts/jquery/form.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/application/scripts/jquery/json2.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/application/scripts/jquery/jquery.validate.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/application/scripts/HTW/validate.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/application/scripts/HTW/login-dropdown.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/application/scripts/HTW/main.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/application/scripts/HTW/navbar.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/mkt/js/jquery.cycle.all.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/mkt/js/cycle-run.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/mkt/js/sample-contests.js?vers=<?= $version ?>"></script>
    <script type="text/javascript" src="/application/scripts/jquery/jquery.qtip.js?vers=<?= $version ?>"></script>
    <!--[if IE 7]>
    <script type="text/javascript" src="/application/scripts/jquery/fallr.js"></script>
    <script type="text/javascript" src="/application/scripts/HTW/ie7-new-browser.js"></script>
    <![endif]-->

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Language" content="en" />
    <title><?= $page_title.' | HiretheWorld' ?></title>
    <meta name="description" content="<?= trim($page_description) ?>" />

    <meta name="author" content="Hire The World Enterprizes Inc." />
    <meta name="copyright" content="&copy; HiretheWorld 2009-2012" />

    <meta http-equiv="imagetoolbar" content="no" />

    <meta property="og:image" content="/application/images/og_logo.png" />
    <meta property="og:title" content="<?= $page_title ?>" />
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="<?= 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; ?>"/>
    <meta property="og:site_name" content="HiretheWorld"/>
    <meta property="og:description" content="<?= $page_description ?>" />
    <meta property="fb:app_id" content="<?= $fb_app_id ?>" />
    <meta property="fb:admins" content="<?= $fb_admin_id ?>" />

    <link rel="shortcut icon" href="/application/images/favicon.ico?vers=3" type="image/x-icon" />
    <link rel="canonical" href="<?= site_url(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)) ?>" />
