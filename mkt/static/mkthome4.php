<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
    <?
      // exclude SFU Venture Labs/HTW Office IP address & only output on production
      if ($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production') {
        // output A/B test tracking code
        include('mkt/static/includes/homepage4-google-ab-testing-tracking.html');
      }
      $page_title = 'Logo Design, Website Design and Other Custom Designs';
      $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Submit a free job posting and hire professionals from over 100 countries.';
      $current = 'home3';
      include('mkt/static/includes/common-meta-tags.php');
    ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/home4.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/as-featured-in.css" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/mini-profiles.css" />
    <!--[if lt IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/home2-ie7.css" /><![endif]-->
    <!--[if IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/home2-ie8.css" /><![endif]-->
    <script type="text/javascript">var hv = 4;</script>
  </head>
  <body <?= $corp_microdata ?>>
    <?
      // exclude SFU Venture Labs/HTW Office IP address & only output on production
      if ($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production') {
        // ClickTale Top part
        echo '<script type="text/javascript">var WRInitTime=(new Date()).getTime();</script>';
      }
    ?>
    <? include('mkt/static/includes/header.php'); ?>

    <div id="content" class="<?=$current?> homepage container">
      <div id="slides" class="section border top-box append-bottom">
        <img src="<?=$img_path?>/sliders-left.png" class="hidden slider-left" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/slider/left']);" />
        <img src="<?=$img_path?>/sliders-right.png" class="hidden slider-right" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/slider/right']);" />
        <div class="slideshow">
          <div id="online-pros" class="slide cta first">
            <? include('mkt/static/includes/slides/online-pros.php'); ?>
          </div>
          <div id="escrow-employers" class="slide cta">
            <? include('mkt/static/includes/slides/escrow-employers.php'); ?>
          </div>
          <div id="how-you-want" class="slide cta">
            <? include('mkt/static/includes/slides/like-this-guy.php'); ?>
          </div>
          <div id="escrow-workers" class="slide cta">
            <? include('mkt/static/includes/slides/escrow-workers.php'); ?>
          </div>
          <div id="about-contests" class="slide cta">
            <? include('mkt/static/includes/slides/about-contests.php'); ?>
          </div>
          <div id="virtual-office" class="slide cta">
            <? include('mkt/static/includes/slides/virtual-office.php'); ?>
          </div>
        </div>
        <div id="nav-subsections">
          <strong class="first" id="ns-hire-online">Hire Online</strong>
          <strong id="ns-work-online">Work Online</strong>
          <strong class="final" id="creative-contests">More Information</strong>
        </div>
        <div id="nav">
          <a href="#" class="first" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/slides/online_workers']);">Hire Online Workers</a>
          <a href="#" class="force_two_lines" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/slides/escrow_for_employers']);">Escrow for Employers</a>
          <a href="#" id="work-how-you-want" class="force_two_lines" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/slides/work_how_you_want']);">Work How You Want</a>
          <a href="#" class="force_two_lines" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/slides/escrow_for_workers']);">Escrow for Freelancers</a>
          <a href="#" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/slides/graphic_design_contests']);">Graphic Design Contests</a>
          <a href="#" class="final" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/slides/no_paperwork']);">Hourly<br/>Tracking<br/><div id="new-flag" class="action yellow tiny">NEW!</div></a>
        </div>
      </div>

      <? include('mkt/static/includes/widgets/workers-countries.php'); ?>
      <? include('mkt/static/includes/widgets/category-list.php'); ?>

      <? include('mkt/static/includes/widgets/graphic-designs.php'); ?>
      <? include('mkt/static/includes/widgets/featured-profile.php'); ?>

      <? include('mkt/static/includes/widgets/how-it-works-brief.php'); ?>

      <div id="benefits" class="section long">
        <div class="hire-work">
          <? include('mkt/static/includes/widgets/hire-online.php'); ?>
          <div class="quote">
            "HiretheWorld is a promising global business that is more about customer relationships than technology..."
          </div>
          <div class="quote-by span-3 right">
            <b>-Rick Spence</b><br />
            The Financial Post
          </div>
        </div>

        <div class="hire-work">
          <? include('mkt/static/includes/widgets/work-online.php'); ?>
          <div class="quote">
            "My online workforce continues to save me time and money. I wish I'd known about HiretheWorld years ago."
          </div>
          <div class="quote-by span-3 right">
            <b>-Joyce Smith</b><br />
            JASmith Business <br />
            Solutions Group
          </div>
        </div>

        <div class="register">
          <? include('mkt/static/includes/widgets/register.php'); ?>
          <div class="quote">
            "I created a profile and was earning money from home in less than 24 hours. Thanks HiretheWorld!"
          </div>
          <div class="quote-by span-3 right">
            <b>-Melissa Jackson</b><br />
            Cranberry Blue Websites and logos
          </div>
        </div>
      </div>

      <hr />
      <div class="section long center">
        <? include('mkt/static/includes/as-featured-in-home3.php'); ?>
      </div>

    </div><!-- end container  -->

    <?
      include('mkt/static/includes/footer.php');
      include('mkt/static/includes/homepage3_js_includes.html');
      // exclude SFU Venture Labs/HTW Office IP address & only output on production
      if ($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production') {
        // ClickTale bottom part
        include('mkt/static/includes/clicktale-body-bottom.html');
      }
    ?>
  </body>
</html>
