<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'How Design Projects Work: HiretheWorld provides an easy step by step process';
    $page_description = "HiretheWorld provides you with a quick and easy way to connect with top designers to get your design work done!";
    $current = 'projects-employers';

    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/qtip.css" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/frames.css" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/mini-profiles.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/home3.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/how-it-works.css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="how-it-works-projects-employers" class="container prepend-top">
      <h1 class="left">How It Works:</h1>
      <div id="fake-select">
        <a class="left" href="#"><b class="left">Design Projects</b><img src="/application/images/navigation/nav-arrow-down-white.png"></a>
        <ul class="hidden">
          <li><a class="container-block" href="<?= site_url('how-it-works/contests-employers') ?>"><b>Design Contests</b></a></li>
        </ul>
      </div>
      <!-- <a href="<?= site_url('how-it-works/contractors') ?>" id="earn-money" class="right">Looking to earn money?</a> -->
      <div class="span-24 frame border how-it-works slider prepend-top append-bottom">
		<!-- Whitespacing between li's produces spacing when displayed. http://www.webmasterworld.com/forum83/8262.htm -->
        <ul id="nav" class="center five-elements"><li class="first"><a href="#" id="list" class="first"><div class="first">Describe Your Project</div></a></li><li><a href="#" id="time"><div>Receive Proposals<br />Within Hours</div></a></li><li><a href="#" id="handshake"><div>Hire on<br />Your Terms</div></a></li><li><a href="#" id="say-check"><div>Approve<br />Completed Work</div></a></li><li class="last"><a href="#" id="money" class="last"><div class="last">Release Payment<br />to the Designer</div></a></li></ul>
        <div class="slideshow">
          <? include('mkt/static/includes/slides/how_it_works_projects_employers_slides.php'); ?>
        </div>
      </div>
      <div class="span-24 prepend-top append-bottom example-projects prepend-quarter">
        <h2>Example Design Projects That You Can Get Done on HiretheWorld:</h3>
        <div class="example-section span-24 last">
          <a href="<?= site_url('start-a-design-project') ?>">
            <div class="example-logo span-8">
              <span class="example-label">Logo Design</span>
            </div>
          </a>
          <a href="<?= site_url('start-a-design-project/') ?>">
            <div class="example-website span-8">
              <span class="example-label">Website Design</span>
            </div>
          </a>
          <a href="<?= site_url('start-a-design-project/') ?>">
            <div class="example-book span-8 last">
              <span class="example-label">Book Cover Design</span>
            </div>
          </a>
          <a href="<?= site_url('start-a-design-project/') ?>">
            <div class="example-packaging span-8">
              <span class="example-label">Packaging Design</span>
            </div>
          </a>
          <a href="<?= site_url('start-a-design-project/') ?>">
            <div class="example-print span-8">
              <span class="example-label">Print Design</span>
            </div>
          </a>
          <a href="<?= site_url('start-a-design-project/') ?>">
            <div class="example-stationery span-8 last">
              <span class="example-label">Stationery Design</span>
            </div>
          </a>
        </div>
      </div>
      <div class="span-24 append-bottom">
        <h2 class="append-bottom">Featured HiretheWorld Designers</h2>
        <div class="span-8">
          <? echo '<iframe scrolling="no" height="260px" width="320px" src="https://www.hiretheworld.com/api/get_mini_profile/moonflower/true/true/false/"></iframe>';?>
        </div>
        <div class="span-8">
          <? echo '<iframe scrolling="no" height="260px" width="320px" src="https://www.hiretheworld.com/api/get_mini_profile/les-graphistes/true/true/false/"></iframe>';?>
        </div>
        <div class="span-8 last">
          <? echo '<iframe scrolling="no" height="260px" width="320px" src="https://www.hiretheworld.com/api/get_mini_profile/zesthar/true/true/false/"></iframe>';?>
        </div>
      </div>
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
    <? include('mkt/static/includes/how-it-works-includes.html'); ?>
    <? include('application/views/includes/olark.php'); ?>
  </body>
</html>
