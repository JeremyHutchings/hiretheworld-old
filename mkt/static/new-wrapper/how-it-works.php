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
              <div class="process span12">
                <div class="row">
                  <div class="pull-left step-1">
                    <img src="<?=site_url('mkt/images/new-wrapper/step-1-arrow.png') ?>" class="pull-right" />
                    <h2>Fill in the Brief</h2>
                    <p>Quickly tell us what you want.<br/>You'll be done in 3 minutes!</p>
                  </div>
                  <div class="pull-left step-2">
                    <img src="<?=site_url('mkt/images/new-wrapper/step-2-arrow.png') ?>" class="pull-right" />
                    <h2>Get 100+ Designs</h2>
                    <p>Designers working around the world<br/>and around the clock to get you concepts!</p>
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
              <p class="sub-heading">Our contests are perfect for when you need something<br />but you aren't sure what it should look like yet.</p>
              <div class="row">
                <div class="redfrog-splash span12">&nbsp;</div>
                <div id="mbg" class="row">
                  <div class="span12">
                    <div class="row">
                      <div class="span5"><hr /><p>USE OUR RISK FREE DESIGN CONTESTS</p><hr /></div>
                      <img class="mb-guarantee pull-left" src="<?=site_url('mkt/images/new-wrapper/how-it-works/money-back-guarantee.png') ?>"/>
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
                <div class="span10 offset1 info">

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
                        <p>Print & web ready file formats</p>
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
                        <p>Our team is super friendly & helpful</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row"><hr /></div>

              <div class="row">
                <h2>FAQs</h2>
                <div class="span10 offset1">
                  <div class="row">
                    <div class="span5">
                      <h3>General Questions</h3>
                        <a href="#">What is HiretheWorld?</a><br />
                        <a href="#">What can I do without signing up?</a><br />
                        <a href="#">How do you sign up as a Designer or Employer?</a><br />
                        <a href="#">I didn't get an activation email. What gives?</a><br />
                        <a href="#">How do I change my email and password?</a><br />
                      <h3>Help for Employers</h3>
                        <a href="#">Why should you use Hiretheworld for your design needs?</a><br />
                        <a href="#">What types of design projects can you post?</a><br />
                        <a href="#">Can you post a project in multiple categories?</a><br />
                        <a href="#">I don't see the category I need for my project.</a><br />
                        <a href="#">Why are web design projects design only (uncoded)?</a><br />
                    </div>
                    <div class="span5">
                      <h3>Payment Questions</h3>
                        <a href="#">What payment methods can I use?</a><br />
                        <a href="#">Will your purchase be secure?</a><br />
                        <a href="#">Why do you have to pay up front?</a><br />
                        <a href="#">What is the HiretheWorld fee?</a><br />
                        <a href="#">Can you get a receipt for your payment?</a><br />
                      <h3>Help for Freelancers</h3>
                        <a href="#">Why should you join HiretheWorld as a freelancer?</a><br />
                        <a href="#">What will it cost you to be a freelancer on Hiretheworld?</a><br />
                        <a href="#">Does HiretheWorld have Standard of Conduct for freelancers?</a><br />
                        <a href="#">How will you find out about new projects on HiretheWorld?</a><br />
                        <a href="#">Can you follow a project without participating in it?</a><br />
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
                <div class="span8 offset2">
                  <div class="row">
                    <div class="span4">
                      <a href="<?=site_url('designtourney/projects/new')?>" class="btn btn-success btn-xlarge">Get Your Perfect Design</a>
                    </div>
                    <div class="span4 questions">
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
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>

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
