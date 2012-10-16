<!doctype html>
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
<head>
  <?
    $page_title = 'How Contests Work: HiretheWorld provides an easy 4 step process';
    $page_description = "We help you host a creative contest, where thousands of designers compete to create design, naming and video results you'll love, guaranteed.";
    $current = 'contests-employers';
    include('mkt/static/new-wrapper/includes/common-meta-tags.php');
  ?>
  <meta name="viewport" content="width=device-width">

  <link rel="stylesheet" type="text/css" href="<?= site_url('application/css/mkt/how-it-works.css') ?>?vers=<?= $version ?>" />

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
            <h1>Get 50 to 100+ Custom Designs For Your Project In Just A Few Days</h1>
            <p>Our global design community will start showing you concepts that'll knock your socks off!</p>
          </div>
            <div class="row">
              <div class="process span12">
                <div class="row">
                  <div class="pull-left step-1">
                    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/step-1-arrow.png" class="pull-right" />
                    <h2>Fill in the Brief</h2>
                    <p>Quickly tell us what you want.<br/>You'll be done in 3 minutes!</p>
                  </div>
                  <div class="pull-left step-2">
                    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/step-2-arrow.png" class="pull-right" />
                    <h2>Get 100+ Designs</h2>
                    <p>Designers working around the world<br/>&amp; around the clock to get you concepts!</p>
                  </div>
                  <div class="pull-left step-3">
                    <h2>Choose The Best</h2>
                    <p>Pick the best designs without any risk.<br/>You'll always find a winner from our entries.</p>
                  </div>
                </div>
              </div>
              <div class="guarantee"></div>
            </div>
        </div>
        <div class="bottom-overlay"><p><a href="<?=site_url('designtourney/projects/new')?>" class="btn btn-success btn-xlarge">Get Started Now</a></p></div>
      </div>

      <div class="container">
        <div class="row">
          <? include('mkt/static/new-wrapper/includes/design-counter.php'); ?>
        </div>
      </div>

      <div class="redfrog overlay-container">
        <div class="container">
          <div class="row">
            <div class="span12">
              <h2>"I'll Know it When I See It"</h2>
              <p class="sub-heading">HiretheWorld is perfect for when you need something<br />but you aren't <em>quite</em> sure what it should look like yet.</p>
              <div class="row">
                <div class="redfrog-splash span12">&nbsp;</div>
                <div id="mbg" class="row">
                  <div class="span12">
                    <div class="row">
                      <div class="span5"><hr /><p>USE OUR RISK FREE DESIGN PROCESS</p><hr /></div>
                      <img class="mb-guarantee pull-left" src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/how-it-works/money-back-guarantee.png"/>
                      <div class="span5 last"><hr /><p>AREN'T SATISFIED? GET A FULL REFUND</p><hr /></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="faqs overlay-container">
        <div class="container">
          <div class="row">
            <div class="span12">
              <div class="row">
                <div class="span10 offset1 information">

                  <div class="row logos">
                    <div id="world" class="span5 info-span">
                      <div class="info-text">
                        <strong>Worldwide Talent</strong>
                        <p>Access hundreds of global designers</p>
                      </div>
                    </div>
                    <div id="money" class="span5 info-span">
                      <div class="info-text">
                        <strong>Great Value</strong>
                        <p>Affordable contests starting at $265</p>
                      </div>
                    </div>
                  </div>
                   <div class="row logos">
                    <div id="guarantee" class="span5 info-span">
                      <div class="info-text">
                        <strong>Risk-free</strong>
                        <p>We guarantee you'll love the results</p>
                      </div>
                    </div>
                    <div id="paper-clip" class="span5 info-span">
                      <div class="info-text">
                        <strong>Professional Files</strong>
                        <p>Print &amp; web ready file formats</p>
                      </div>
                    </div>
                  </div>
                   <div class="row logos">
                    <div id="clock" class="span5 info-span">
                      <div class="info-text">
                        <strong>Quick Delivery</strong>
                        <p>Get finished results in days</p>
                      </div>
                    </div>
                    <div id="key" class="span5 info-span">
                      <div class="info-text">
                        <strong>Private</strong>
                        <p>Go stealth with our privacy settings</p>
                      </div>
                    </div>
                  </div>
                  <div class="row logos">
                    <div id="idea" class="span5 info-span">
                      <div class="info-text">
                        <strong>Creative Ideas</strong>
                        <p>Diverse minds means unique designs</p>
                      </div>
                    </div>
                    <div id="talk" class="span5 info-span">
                      <div class="info-text">
                        <strong>Great Support</strong>
                        <p>Our team is super friendly &amp; helpful</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="your-ideas overlay-container">
        <div class="container">
          <div class="row">
            <div class="span12">
              <h2>Have Fun Watching <b class="green">Your Ideas</b> Come to Life!</h2>
              <div class="row">
                <div class="span10 offset4">
                  <div class="row cont">
                    <a href="<?=site_url('designtourney/projects/new')?>" class="btn btn-success btn-xlarge pull-left">Get Your Perfect Design</a>
                    <div class="span4 questions pull-left">
                      <strong>Questions?  Call us at 1 888 771 9675</strong>
                      <p>9am to 5pm PST</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <div class="container">
      <footer>
        <div class="row">
          <? include('mkt/static/new-wrapper/includes/footer.php'); ?>
        </div>
      </footer>
    </div>

  </div>

<script src="<?= site_url('application/scripts/bootstrap/bootstrap.min.js') ?>"></script>
<script src="<?= site_url('application/scripts/mkt/common.js') ?>"></script>
<script src="<?= site_url('application/scripts/jquery/jquery.flip.min.js') ?>"></script>
<script src="<?= site_url('application/scripts/mkt/counter.js') ?>"></script>
<script src="<?= site_url('application/scripts/mkt/how-it-works.js') ?>"></script>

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
