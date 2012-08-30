<!doctype html>
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
<head>
  <?
    $page_title = 'Logo Design, Website Design and Other Custom Designs';
    $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Submit a free job posting and hire professionals from over 100 countries.';
    $current = 'home5';
    include('mkt/static/new-wrapper/includes/common-meta-tags.php');
  ?>
  <meta name="viewport" content="width=device-width">

  <link rel="stylesheet/less" href="<?= site_url('application/css/mkt/how-it-works.less') ?>?vers=<?= $version ?>">
  <link rel="stylesheet/less" href="<?= site_url('application/css/mkt/how-it-works-jared.less') ?>?vers=<?= $version ?>">
  <script src="<?= site_url('application/scripts/less-1.3.0.min.js') ?>"></script>

  <!-- Use SimpLESS (Win/Linux/Mac) or LESS.app (Mac) to compile your .less files
  to style.css, and replace the 2 lines above by this one:

  <link rel="stylesheet" href="less/style.css">
   -->

  <script src="<?= site_url('application/scripts/modernizr-2.5.3-respond-1.1.0.min.js') ?>"></script>
</head>
<body <?= $corp_microdata ?>>
<!--[if lt IE 7]><p class=chromeframe>Your browser is <em>ancient!</em> <a href="http://browsehappy.com/">Upgrade to a different browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">install Google Chrome Frame</a> to experience this site.</p><![endif]-->
    <? include('mkt/static/new-wrapper/includes/header.php'); ?>

    <div id="how-it-works">

      <!-- Main hero unit for a primary marketing message or call to action -->
      <div class="chalkboard overlay-container">
        <div class="container overlay-container">
          <div class="hero-unit">
            <h1>Start a Contest &amp; Get 100+ Designs</h1>
            <p>Our global design community will start showing you concepts that'll know your socks off!</p>
          </div>
            <div class="row">
              <div class="process span11 offset1">
                <div class="row">
                  <div class="span3">
                    <img src="<?=site_url('mkt/images/new-wrapper/step-1.png') ?>"/>
                    <h2>Fill in the Brief</h2>
                    <p>Quickly tell us what you want.<br/>You'll be done in 3 minutes!</p>
                  </div>
                  <div class="pull-left">
                    <img src="<?=site_url('mkt/images/new-wrapper/step-1-arrow.png') ?>"/>
                  </div>
                  <div class="span3">
                    <img src="<?=site_url('mkt/images/new-wrapper/step-2.png') ?>"/>
                    <h2>Get 100+ Designs</h2>
                    <p>Designers working around the world<br/>and around the clock to get you concepts!</p>
                  </div>
                  <div class="pull-left">
                    <img src="<?=site_url('mkt/images/new-wrapper/step-2-arrow.png') ?>"/>
                  </div>
                  <div class="span3">
                    <img src="<?=site_url('mkt/images/new-wrapper/step-3.png') ?>"/>
                    <h2>Choose The Best</h2>
                    <p>Pick the best designs without any risk.<br/>You'll always find a winner from our entries.</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="guarantee"></div>
        </div>
        <div class="bottom-overlay"><p><a href="<?=site_url('designtourney/projects/new')?>" class="btn btn-success btn-xlarge">Get Started Now</a></p></div>
      </div>

      <? include('mkt/static/new-wrapper/includes/i-will-know.php'); ?>

    </div>

    <div class="container">
      <footer>
        <div class="row">
          <? include('mkt/static/new-wrapper/includes/footer.php'); ?>
        </div>
      </footer>
    </div>

  </div>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>

<script src="<?= site_url('application/scripts/bootstrap/bootstrap.min.js') ?>"></script>
<script src="<?= site_url('application/scripts/mkt/common.js') ?>"></script>

<div id="fb-root"></div>
<script>(function(d, s, id) {
var js, fjs = d.getElementsByTagName(s)[0];
if (d.getElementById(id)) return;
js = d.createElement(s); js.id = id;
js.src = "//connect.facebook.net/en_GB/all.js#xfbml=1&appId=193500527337762";
fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

</body>
</html>
