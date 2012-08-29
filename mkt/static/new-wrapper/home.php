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

    <div id="home">

      <!-- Main hero unit for a primary marketing message or call to action -->
      <div class="chalkboard overlay-container">
        <div class="container overlay-container">
          <div id="home-hero" class="hero-unit">
            <h1 class="span5 right">The Easy Way to Get Quality Design.</h1>
            <p class="span5 right">Our design contests crowdsource world-class designers to create great looking logos, websites and more! Got a project in mind? Let's get going!</p>
            <div class="span5 right"><a href="<?=site_url('designtourney/projects/new')?>" class="btn btn-success btn-xlarge">Start a Design Contest</a><br/><b class="small-font">Don't worry, you'll love the results!</b>
              <div class="guarantee" rel="popover" data-content="We guarantee you'll love the design or else get a full refund! See <?=htmlspecialchars('<a href="#">details</a>')?>."></div>
            </div>
          </div>
        </div>
        <div class="bottom-overlay"><p>Freelancers from 132 Countries have completed over <strong class="underlined">55,087 designs</strong> for our contests.</p></div>
      </div>

      <div class="overlay-container">
        <div class="container">
          <div class="row">
            <div class="span-10 offset2">
              <? include('mkt/static/new-wrapper/includes/featured-in.php'); ?>
            </div>
          </div>

          <div class="row">
            <div class="span12 community overlay-container">
              <h2>What Our Global Community is Working on Right Now</h2>
              <div class="row">
                <div class="span4">

                  <div class="row">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="<?=site_url('mkt/images/new-wrapper/').'united-states-health-yoga-logo-design.png' ?>" />
                          <div class="price-tag"><p class="price">$265</p><p class="type">Logo</p></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user testimonial-1">
                          <p><span class="name"><img src="https://s3.amazonaws.com/htw/avatars/thumbs/b25513b56c964be48c96a8260cea979f.png" />Rares Tutuianu</span><br/><span class="country">Romainia</span></p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="<?=site_url('mkt/images/new-wrapper/').'canada-education-it-social-network-print-design.png' ?>" />
                          <div class="price-tag"><p class="price">$340</p><p class="type">Print</p></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user testimonial-1">
                          <p><span class="name"><img src="https://s3.amazonaws.com/htw/avatars/thumbs/3421.png" />Thomas Paul</span><br/><span class="country">India</span></p>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
                <div class="span4">

                  <div class="row">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="<?=site_url('mkt/images/new-wrapper/').'india-web-page-design.png' ?>" />
                          <div class="price-tag"><p class="price">$1370</p><p class="type">Website</p></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user testimonial-1">
                          <p><span class="name"><img src="https://secure.gravatar.com/avatar/c595bddb79dd8f383bea89f5b1d00e51?s=120&d=mm" />Oliver WangHo</span><br/><span class="country">Japan</span></p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="<?=site_url('mkt/images/new-wrapper/').'united-states-media-marketing-corporate-production-logo-design.png' ?>" />
                          <div class="price-tag"><p class="price">$265</p><p class="type">Logo</p></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user testimonial-1">
                          <p><span class="name"><img src="https://s3.amazonaws.com/htw/avatars/thumbs/6468.png" />Muhammad Nasrulhasib</span><br/><span class="country">Indonesia</span></p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row last visible-desktop">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="<?=site_url('mkt/images/new-wrapper/').'canada-marketing-corporate-logo-design.png' ?>" />
                        </div>
                      </div>
                    </div>
                  </div>
                  
                </div>
                <div class="span4">

                  <div class="row">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="<?=site_url('mkt/images/new-wrapper/').'canada-mining-finance-logo-design.png' ?>" />
                          <div class="price-tag"><p class="price">$895</p><p class="type">Logo</p></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user testimonial-1">
                          <p><span class="name"><img src="https://s3.amazonaws.com/htw/avatars/thumbs/77.png" />Number-Eight-Design</span><br/><span class="country">United States</span></p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="<?=site_url('mkt/images/new-wrapper/').'energy-website.png' ?>" />
                          <div class="price-tag"><p class="price">$1535</p><p class="type">Website</p></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user testimonial-1">
                          <p><span class="name"><img src="https://secure.gravatar.com/avatar/8f74814f5d4776892ec98a90871646b7?s=70&d=mm" />Vladimir Koncos</span><br/><span class="country">Serbia</span></p>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="bottom-overlay blue"><p><a href="<?=site_url('graphic-design/examples/all')?>" class="btn btn-primary btn-xlarge">View More in the Gallery</a></p></div>
    </div>

    <div class="background-light-blue">
      <div class="container">
        <div class="row">
          <div class="span12 testimonials">
            <h2>Smart Entrepreneurs &amp; Businesses Love Our Contests:</h2>
            <div class="row">
              <div class="span10 offset1">
                <div class="row">
                  <div class="span6">
                    <div class="row">
                      <div class="span6 speech top">
                        <p>“I created a profile and was earning money from home in less than 24 hours. Thanks HiretheWorld!”</p>
                        <div class="arrow"></div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="span3">
                        <div class="row">
                          <div class="span3 user">
                            <p><span class="name"><img src="https://s3.amazonaws.com/htw/avatars/thumbs/d1ba90cdeb71f8572a78b2e5842e2a99.png" />Melissa Jackson</span><br/>Owner of <span class="company">Cranberry Blue</span></p>
                          </div>
                        </div>
                        <div class="row visible-desktop">
                          <div class="span3 facebook">
                            <div class="like">
                              <div class="fb-like" data-href="https://www.hiretheworld.com" data-send="false" data-layout="button_count" data-width="450" data-show-faces="false"></div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="span3">
                        <div class="row">
                          <div class="span3 speech bottom">
                            <p>“Using a single logo designer was too expensive and time consuming. With a design contest, we had logos we loved in hours.”</p>
                            <div class="arrow"></div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="span3 user">
                            <p><span class="name"><img src="https://ddx0up2kmekjw.cloudfront.net/images/testimonials/nadine.png" />Nadine Shemilt</span><br/>Agent at <span class="company">Realist Realty</span></p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="span4">
                    <div class="row">
                      <div class="span4 speech right">
                        <p>“The whole process was a lot of fun and I got tons of ideas and concepts that I would never have considered on my own. This is one of the best decisions I made for my business.”</p>
                        <div class="arrow"></div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="span4 user">
                        <p><span class="name"><img src="https://ddx0up2kmekjw.cloudfront.net/images/testimonials/bobbie.png" />Bobbie Buckle</span><br/>Owner of <span class="company">Elite Gaming Entertainment</span></p>
                      </div>
                    </div>
                    <div class="row hidden-desktop">
                      <div class="span4 facebook">
                        <div class="like">
                          <div class="fb-like" data-href="https://www.hiretheworld.com" data-send="false" data-layout="button_count" data-width="450" data-show-faces="false"></div>
                        </div>
                      </div>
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
      <div class="row">
        <div class="span12">
          <h2>Your Imagination is the Only Limit!</h2>
          <p class="sub-heading"><b>A few examples of how to get hundreds of crowdsourced designers on your next big project!</b></p>
          <div class="row contest-examples">
            <div class="span10 offset1">
              <div class="row">
                <a href="<?=site_url('designtourney/projects/new').'?pti=17&step=2' ?>">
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

                <a href="<?=site_url('designtourney/projects/new').'?pti=18&step=2' ?>">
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

                <a href="<?=site_url('designtourney/projects/new').'?pti=1&step=2' ?>">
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

                <a href="<?=site_url('designtourney/projects/new').'?pti=33&step=2' ?>">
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

                <a href="<?=site_url('designtourney/projects/new').'?pti=13&step=2' ?>">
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
    </div>

    <div class="background-light-blue">
      <div class="container">
        <div class="row">
          <div class="span12 get-started background-light-blue">
            <div class="row">
              <div class="span8 offset3">
                <a href="<?=site_url('designtourney/projects/new')?>" class="btn btn-success btn-xlarge">Create Your Contest Now!</a><br class="hidden-desktop" />
                <b>OR <a href="<?=site_url('how-it-works/contests-employers')?>">Check out How it Works</a></b>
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
<script src="<?= site_url('application/scripts/bootstrap/tooltip.js') ?>"></script>
<script src="<?= site_url('application/scripts/bootstrap/popover.js') ?>"></script>
<script src="<?= site_url('application/scripts/mkt/common.js') ?>"></script>

<div id="fb-root"></div>
<script>(function(d, s, id) {
var js, fjs = d.getElementsByTagName(s)[0];
if (d.getElementById(id)) return;
js = d.createElement(s); js.id = id;
js.src = "//connect.facebook.net/en_GB/all.js#xfbml=1&appId=193500527337762";
fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

<script>
  var _gaq=[['_setAccount','UA-XXXXX-X'],['_trackPageview']];
  (function(d,t){var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
  g.src=('https:'==location.protocol?'//ssl':'//www')+'.google-analytics.com/ga.js';
  s.parentNode.insertBefore(g,s)}(document,'script'));
</script>

</body>
</html>
