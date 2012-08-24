<!doctype html>
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

  <title></title>
  <meta name="description" content="">
  <meta name="author" content="">

  <meta name="viewport" content="width=device-width">

  <link rel="stylesheet/less" href="<?= site_url('application/css/mkt/home.less') ?>">
  <script src="<?= site_url('application/scripts/less-1.3.0.min.js') ?>"></script>

  <!-- Use SimpLESS (Win/Linux/Mac) or LESS.app (Mac) to compile your .less files
  to style.css, and replace the 2 lines above by this one:

  <link rel="stylesheet" href="less/style.css">
   -->

  <script src="<?= site_url('application/scripts/modernizr-2.5.3-respond-1.1.0.min.js') ?>"></script>
</head>
<body>
<!--[if lt IE 7]><p class=chromeframe>Your browser is <em>ancient!</em> <a href="http://browsehappy.com/">Upgrade to a different browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">install Google Chrome Frame</a> to experience this site.</p><![endif]-->
    <? include('mkt/static/new-wrapper/includes/header.php'); ?>
    <div id="home" class="container">

      <!-- Main hero unit for a primary marketing message or call to action -->
      <div id="home-hero" class="hero-unit overlay-container">
        <h1 class="right">The Easy Way to<br/>Get Quality<br/>Design.</h1>
        <p class="right">Our design contests crowdsource world-class<br/>designers to create great looking logos, websites and<br/> more! Got a project in mind? Let's get going!</p>
        <p class="right"><a class="btn btn-success btn-xlarge">Start a Design Contest</a><br/><b class="small-font">Don't worry, you'll love the results!</b></p>
        <div class="guarantee" rel="popover" data-content="We guarantee you'll love the design or else get a full refund! See <?=htmlspecialchars('<a href="#">details</a>')?>."></div>
        <div class="bottom-overlay"><p>Freelancers from 132 Countries have completed over <strong class="underlined">55,087 designs</strong> for our contests.</p></div>
      </div>

      <div class="row">
        <div class="span-8 offset2">
          <? include('mkt/static/new-wrapper/includes/featured-in.php'); ?>
        </div>
      </div>

      <div class="row">
        <div class="span12 community overlay-container">
          <h2>What Our Global Community is Working on Right Now</h2>
          <div class="bottom-overlay blue"><p><a class="btn btn-primary btn-xlarge">View More in the Gallery</a></p></div>
        </div>
      </div>

      <div class="row">
        <div class="span12 testimonials background-light-blue">
          <h2>Smart Entrepreneurs &amp; Businesses Love Our Contests:</h2>
          <div class="row">
            <div class="span10 offset1">
              <div class="row">
                <div class="span6">
                  <div class="row">
                    <div class="span6 speech top">
                      <p>“Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                      tempor incididunt ut labore.”</p>
                      <div class="arrow"></div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="span3">
                      <div class="row">
                        <div class="span3 user">
                          <p><a href="#" class="name">Some Guy</a><br/>CEO of <a href="#" class="company">Some Company</a></p>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 facebook">
                          <div class="like">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="span3">
                      <div class="row">
                        <div class="span3 speech bottom">
                          <p>“Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                          tempor incididunt ut labore et dolore magna aliqua.”</p>
                          <div class="arrow"></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user">
                          <p><a href="#" class="name">Some Guy</a><br/>CEO of <a href="#" class="company">Some Company</a></p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="span4">
                  <div class="row">
                    <div class="span4 speech right">
                      <p>“Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                      tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                      quis nostrud exercitation.”</p>
                      <div class="arrow"></div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="span4 user">
                      <p><a href="#" class="name">Some Guy</a><br/>CEO of <a href="#" class="company">Some Company</a></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="span12">
          <h2>Your Imagination is the Only Limit!</h2>
          <p class="sub-heading"><b>A few examples of how to get hundreds of crowdsourced designers on your next big project!</b></p>
          <div class="row contest-examples">
            <div class="span10 offset1">
              <div class="row">
                <a href="#">
                  <div class="span2 contest-example">
                    <div class="row">
                      <div class="span2 print-icon">
                        <p>Print Design Contest</p>
                      </div>
                    </div>
                    <div class="row">
                      <div class="span2 bottom">
                        <p class="small">from</p>
                        <p>$365</p>
                      </div>
                    </div>
                  </div>
                </a>

                <a href="#">
                  <div class="span2 contest-example">
                    <div class="row">
                      <div class="span2 packaging-icon">
                        <p>Packaging Design Contest</p>
                      </div>
                    </div>
                    <div class="row">
                      <div class="span2 bottom">
                        <p class="small">from</p>
                        <p>$465</p>
                      </div>
                    </div>
                  </div>
                </a>

                <a href="#">
                  <div class="span2 contest-example highlight">
                    <p class="popular">MOST POPULAR</p>
                    <div class="row">
                      <div class="span2 logo-icon">
                        <p>Logo Design Contest</p>
                      </div>
                    </div>
                    <div class="row">
                      <div class="span2 bottom">
                        <p class="small">from</p>
                        <p>$265</p>
                      </div>
                    </div>
                  </div>
                </a>

                <a href="#">
                  <div class="span2 contest-example">
                    <div class="row">
                      <div class="span2 website-icon">
                        <p>Website Design Contest</p>
                      </div>
                    </div>
                    <div class="row">
                      <div class="span2 bottom">
                        <p class="small">from</p>
                        <p>$465</p>
                      </div>
                    </div>
                  </div>
                </a>

                <a href="#">
                  <div class="span2 contest-example">
                    <div class="row">
                      <div class="span2 business-card-icon">
                        <p>Business Card Design Contest</p>
                      </div>
                    </div>
                    <div class="row">
                      <div class="span2 bottom">
                        <p class="small">from</p>
                        <p>$265</p>
                      </div>
                    </div>
                  </div>
                </a>

              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="span12 get-started background-light-blue">
          <div class="row">
            <div class="span8 offset4">
              <a class="btn btn-success btn-xlarge">Create Your Contest Now!</a>
              <b>OR <a href="#">Check out How it Works</a></b>
            </div>
          </div>
        </div>
      </div>

      <footer>
        <div class="row">
          <? include('mkt/static/new-wrapper/includes/footer.php'); ?>
        </div>
      </footer>

    </div> <!-- /container -->
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>

<script src="<?= site_url('application/scripts/bootstrap/bootstrap.min.js') ?>"></script>
<script src="<?= site_url('application/scripts/bootstrap/tooltip.js') ?>"></script>
<script src="<?= site_url('application/scripts/bootstrap/popover.js') ?>"></script>
<script src="<?= site_url('application/scripts/mkt/common.js') ?>"></script>

<script>
  var _gaq=[['_setAccount','UA-XXXXX-X'],['_trackPageview']];
  (function(d,t){var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
  g.src=('https:'==location.protocol?'//ssl':'//www')+'.google-analytics.com/ga.js';
  s.parentNode.insertBefore(g,s)}(document,'script'));
</script>

</body>
</html>
