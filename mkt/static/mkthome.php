<!DOCTYPE html>
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
<head>
  <?
    $page_title = 'Logo Design, Website Design and Other Custom Designs';
    $page_description = '#1 for logo design, web design and more. Receive 50-100+ custom designs in just a few days.';
    $common_description = false;
    $current = 'home5';
    include('mkt/static/new-wrapper/includes/common-meta-tags.php');
  ?>
  <meta name="viewport" content="width=device-width">
  <!-- aYPf-EdSmyhmdkNQ6PyusmqgYRc -->

  <link rel="stylesheet" type="text/css" href="<?= site_url('application/css/mkt/home.css') ?>?vers=<?= $version ?>" />
  <link rel="stylesheet" type="text/css" href="/application/css/HTW/jquery.fancybox-1.3.4.css?vers=<?= $version ?>" />

  <script src="//www.youtube.com/player_api"></script>
  <script src="<?= site_url('application/scripts/modernizr-2.5.3-respond-1.1.0.min.js') ?>"></script>
</head>
<body <?= isset($corp_microdata) ? $corp_microdata : '' ?>>
<!--[if lt IE 7]><p class=chromeframe>Your browser is <em>ancient!</em> <a href="http://browsehappy.com/">Upgrade to a different browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">install Google Chrome Frame</a> to experience this site.</p><![endif]-->
    <? include('mkt/static/new-wrapper/includes/header.php'); ?>

    <div id="home">

      <!-- Main hero unit for a primary marketing message or call to action -->
      <div class="chalkboard overlay-container">
        <div class="container overlay-container">
          <div id="home-hero" class="hero-unit">
            <h1 class="center"><span class="octothorpe">#</span>1 in Logo, Web &amp; Graphic Design</h1>
            <hr class="invisible"/>
            <p class="center">Don't waste time and money getting design done the old way,<br />see your project come to life within hours.</p>
            <hr class="invisible"/>
            <div class="center">
              <div class="video-container well well-white span6">
                <img class="background-image-left" src="/mkt/images/home/drawing/left.png" />
                <img class="background-image-right" src="/mkt/images/home/drawing/right.png" />
                <a href="#" class="play-video"><img id="video-play-img" src="/mkt/images/home/video-play.png" /></a>
                <a href="#" class="play-video"><img id="homepage-video-img" src="/mkt/images/home/video-preview.jpg" /></a>
              </div>
            </div>
            <hr class="invisible"/>
            <div class="center">
              <a href="<?=site_url('start-a-design-contest')?>" class="btn btn-success btn-xlarge" id="main-cta">Get Started Now</a>
              <br/>
              <b class="small-font">Want More Information? <a href="<?=site_url('graphic-design/examples/all')?>">See Examples</a> or <a href="<?=site_url('how-it-works/contests-employers')?>">Learn More</a></b>
              <div class="guarantee"></div>
            </div>
            <hr class="invisible"/>
          </div>
        </div>
        <div class="bottom-overlay"><p>Designers from <? include('./mkt/static/includes/credibility_numbers/countries.txt') ?> Countries have completed over <strong class="underlined"><? include('./mkt/static/includes/credibility_numbers/entries.txt') ?> designs</strong> for our clients.</p></div>
      </div>

      <div class="overlay-container">
        <div class="container">
          <div class="row">
            <div class="span10 offset2">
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
                          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/united-states-health-yoga-logo-design.png" />
                          <div class="price-tag"><p class="price">$265</p><p class="type">Logo</p></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user testimonial-1">
                          <p><span class="name"><img src="https://s3.amazonaws.com/htw/avatars/thumbs/b25513b56c964be48c96a8260cea979f.png" />Rares Tutuianu</span><br/><span class="country">Romania</span></p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/canada-education-it-social-network-print-design.jpg" />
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
                          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/india-web-page-design.jpg" />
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
                          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/united-states-media-marketing-corporate-production-logo-design.png" />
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
                          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/brewery-logo.png" />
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
                          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/united-states-investor-finance-logo-design.png" />
                          <div class="price-tag"><p class="price">$265</p><p class="type">Logo</p></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 user testimonial-1">
                          <p><span class="name"><img src="https://secure.gravatar.com/avatar/28186e1a76e6edaf5056221e1a607a01?s=120&d=mm" />OriQ</span><br/><span class="country">Indonesia</span></p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="span4">
                      <div class="row">
                        <div class="span4 design-example">
                          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/energy-website.jpg" />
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
        <div class="bottom-overlay blue">
          <p>
            <a href="<?=site_url('graphic-design/examples/all')?>" class="btn btn-primary btn-xlarge">View More in the Gallery</a>
            <br class="hidden-desktop" />
            <b class="font-normal">
              OR <a href="<?=site_url('how-it-works/contests-employers')?>">Check out How it Works</a>
            </b>
          </p>
        </div>
    </div>

    <div class="background-light-blue">
      <div class="container">
        <div class="row">
          <div class="span12 testimonials">
            <h2>What Customers Are Saying About Our Design Process</h2>
            <div class="row">
              <div class="span10 offset1">
                <div class="row">
                  <div class="span6">
                    <div class="row">
                      <div class="span6 speech top">
                        <p>“My online designer continues to save me time and money. I wish I’d know about HiretheWorld years ago.”</p>
                        <div class="arrow"></div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="span3">
                        <div class="row">
                          <div class="span3 user">
                            <p><span class="name"><img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/joyce.png"/>Joyce Smith</span><br/>CEO of <span class="company">J.A. Smith<br/>Business Solutions</span></p>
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

    <div class="background-light-blue">
      <div class="container">
        <div class="row">
          <div class="span12 get-started background-light-blue">
            <div class="row">
              <div class="span8 offset3">
                <a href="<?=site_url('start-a-design-contest')?>" class="btn btn-success btn-xlarge">Get Your Perfect Design</a><br class="hidden-desktop" />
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

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="/application/scripts/jquery/jquery.fancybox-1.3.4.pack.js"></script>
<script type="text/javascript" src="<?= site_url('application/scripts/bootstrap/bootstrap.min.js') ?>"></script>
<script type="text/javascript" src="<?= site_url('application/scripts/mkt/common.js') ?>"></script>
<script type="text/javascript" src="<?= site_url('application/scripts/mkt/home.js') ?>"></script>


<div id="fb-root"></div>
<script>(function(d, s, id) {
var js, fjs = d.getElementsByTagName(s)[0];
if (d.getElementById(id)) return;
js = d.createElement(s); js.id = id;
js.src = "//connect.facebook.net/en_GB/all.js#xfbml=1&appId=212001708841924";
fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

</body>
</html>
