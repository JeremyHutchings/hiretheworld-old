<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'Realtors: Outsource lead generation projects to increase sales';
    $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Start a project for free and hire professionals from over 100 countries.';
    $current = 'realtor_home';
    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/qtip.css" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/frames.css" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/mini-profiles.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/home3.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/realtors.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/as-featured-in.css" />
    <!--[if lt IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/home2-ie7.css" /><![endif]-->
    <!--[if IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/home2-ie8.css" /><![endif]-->
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>

    <div id="content" class="<?=$current?> homepage container">
      <div id="slides" class="section border top-box append-bottom">
        <div class="slideshow">
          <div id="online-pros" class="slide cta first">
            <? $realtor=true; include('mkt/static/includes/slides/online-pros.php'); ?>
          </div>
          <div id="seo" class="slide cta">
            <? include('mkt/static/includes/slides/seo.php'); ?>
          </div>
          <div id="social-media" class="slide cta">
            <? include('mkt/static/includes/slides/social-media.php'); ?>
          </div>
          <div id="posting-monitoring" class="slide cta">
            <? include('mkt/static/includes/slides/posting-monitoring.php'); ?>
          </div>
          <div id="about-contests" class="slide cta">
            <? include('mkt/static/includes/slides/about-contests.php'); ?>
          </div>
          <div id="no-paperwork" class="slide cta">
            <? include('mkt/static/includes/slides/no-paperwork.php'); ?>
          </div>
        </div>
        <div id="nav-subsections">
          <strong class="final">&nbsp;</strong>
        </div>
        <div id="nav">
          <a href="#" class="first">Hire Online Professionals</a>
          <a href="#">Search Engine Optimization</a>
          <a href="#">Social Media</a>
          <a href="#">Listings Management</a>
          <a href="#">Learn About Design Contests</a>
          <a href="#" class="final">No Paperwork! Safe and Secure</a>
        </div>
      </div>

      <div id="examples" class="section center">
        <h2 class="leaders append-bottom">Leaders in Real Estate Using HiretheWorld:</h2>
        <img src="<?=$img_path?>/realtor/century-21.png" alt="Century 21" />
        <img src="<?=$img_path?>/realtor/remax.png" alt="Remax" />
        <img class="last" src="<?=$img_path?>/realtor/macdonald.png" alt="MacDonald Realty" />
      </div>

      <? include('mkt/static/includes/widgets/how-it-works-brief.php'); ?>

      <div class="span-24 append-top">
        <h2>Top Realtor Virtual Assistants &amp; Freelancers for Hire</h2>
        <div class="span-12">
          <? include('mkt/static/includes/mini-profiles/moonflower.html'); ?>
        </div>
        <div class="span-12 last">
          <? include('mkt/static/includes/mini-profiles/nickkers.html'); ?>
        </div>
        <div class="span-12">
          <? include('mkt/static/includes/mini-profiles/sharonmiki.html'); ?>
        </div>
        <div class="span-12 last">
          <? include('mkt/static/includes/mini-profiles/abanil_rochelle.html'); ?>
        </div>
        <div class="span-12">
          <? include('mkt/static/includes/mini-profiles/azhariqbal73.html'); ?>
        </div>
        <div class="span-12 last">
          <? include('mkt/static/includes/mini-profiles/rify29.html'); ?>
        </div>
      </div>

      <div class="section long center">
        <? include('mkt/static/includes/as-featured-in-home3.php'); ?>
      </div>

    </div><!-- end container  -->

    <? include('mkt/static/includes/footer.php'); ?>
    <? include('mkt/static/includes/realtor_js_includes.html'); ?>
  </body>
</html>
