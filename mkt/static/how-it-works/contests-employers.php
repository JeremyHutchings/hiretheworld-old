<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'How Contests Work: HiretheWorld provides an easy 4 step process';
    $page_description = "We help you host a creative contest, where thousands of designers compete to create design, naming and video results you'll love, guaranteed.";
    $current = 'contests-employers';
    $example_contest_types = array('logo', 'website', 'stationery', 'book Cover');
    $example_contest = $example_contest_types[array_rand($example_contest_types)];
    switch ($example_contest) {
      case 'logo' :
        $example_contest_link = site_url('designtourney/project/The-Big-Game-Show-logo/entries/205');
        $example_contest_winner = "/mkt/images/how-it-works/contests/samples/205.png";
        $example_contest_runner_0 = "/mkt/images/how-it-works/contests/samples/205-2.png";
        $example_contest_runner_1 = "/mkt/images/how-it-works/contests/samples/205-3.png";
        $example_contest_runner_2 = "/mkt/images/how-it-works/contests/samples/205-4.png";
        break;
      case 'website' :
        $example_contest_link = site_url('designtourney/project/SwarmJam.com-website-facelift/entries/325/');
        $example_contest_winner = "/mkt/images/how-it-works/contests/samples/325.png";
        $example_contest_runner_0 = "/mkt/images/how-it-works/contests/samples/325-2.png";
        $example_contest_runner_1 = "/mkt/images/how-it-works/contests/samples/325-3.png";
        $example_contest_runner_2 = "/mkt/images/how-it-works/contests/samples/325-4.png";
        break;
      case 'stationery' :
        $example_contest_link = site_url('designtourney/project/Unique-Stationery-Design-Wanted-for-Shayda-Faris/entries/1191/');
        $example_contest_winner = "/mkt/images/how-it-works/contests/samples/1191.png";
        $example_contest_runner_0 = "/mkt/images/how-it-works/contests/samples/1191-2.png";
        $example_contest_runner_1 = "/mkt/images/how-it-works/contests/samples/1191-3.png";
        $example_contest_runner_2 = "/mkt/images/how-it-works/contests/samples/1191-4.png";
        break;
      case 'book Cover' :
        $example_contest_link = site_url('designtourney/project/Unique-Book-Cover-Design-Wanted-for-The-Legacy-Lawyers-TheLegacyLawyers.com/entries/1200/');
        $example_contest_winner = "/mkt/images/how-it-works/contests/samples/1200.png";
        $example_contest_runner_0 = "/mkt/images/how-it-works/contests/samples/1200-2.png";
        $example_contest_runner_1 = "/mkt/images/how-it-works/contests/samples/1200-3.png";
        $example_contest_runner_2 = "/mkt/images/how-it-works/contests/samples/1200-4.png";
        break;
    }


    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/how-it-works.css" />
    <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="how-it-works-contests-employers" class="container prepend-top">
      <h1 class="left">How It Works:</h1>
      <div id="fake-select">
        <a class="left" href="#"><b class="left">Design Contests</b><img src="/application/images/navigation/nav-arrow-down-white.png"></a>
        <ul class="hidden">
          <li><a href="<?= site_url('how-it-works/projects-employers') ?>"><b>Design Projects</b></a></li>
        </ul>
      </div>
      <!-- <a href="<?= site_url('how-it-works/contractors') ?>" id="earn-money" class="right">Looking to earn money?</a> -->
      <div class="span-24 frame border how-it-works slider prepend-top append-bottom">
        <!-- Whitespacing between li's produces spacing when displayed. http://www.webmasterworld.com/forum83/8262.htm -->
        <ul id="nav" class="center four-elements"><li class="first" ><a href="#" id="list" class="first"><div class="first" >Tell Us What<br />You Need</div></a></li><li><a href="#" id="world"><div>Designs Entered From<br />Around the World</div></a></li><li><a href="#" id="speech-bubble"><div>Give Feedback<br />To Guide Designers</div></a></li><li class="last" ><a href="#" id="ribbon" class="last"><div class="last">Award the<br />Winning Designer</div></a></li></ul>
        <div class="slideshow">
          <? include('mkt/static/includes/slides/how_it_works_contests_employers_slides.php'); ?>
        </div>
      </div>
      <div id="other-logos" class="span-24 prepend-top append-bottom">
        <h2 class="append-bottom">
          Example <?= ucfirst($example_contest) ?> Design Contest
        </h2>
        <div id="primary" class="span-8 last">
          <div class="example-design">
            <a href= <?= $example_contest_link ?> >
              <div class="winner">
                <img src= <?= $example_contest_winner ?> />
              </div>
            </a>
          </div>
        </div>
        <div id="secondary" class="span-16 last">
          <div class="example-design span-16 last">
            <a href= <?= $example_contest_link ?> >
              <div class="runner-up">
                <img class="first" src= <?= $example_contest_runner_0 ?> />
              </div>
            </a>
            <a href= <?= $example_contest_link ?> >
              <div class="runner-up">
                <img src= <?= $example_contest_runner_1 ?> />
              </div>
            </a>
            <a href= <?= $example_contest_link ?> >
              <div class="runner-up">
                <img src= <?= $example_contest_runner_2 ?> />
              </div>
            </a>
          </div>
          <a href="<?= site_url('graphic-design/examples/all') ?>" class="curve-arrow span-16 center">see more example design contests</a>
        </div>
      </div>
      <? include('mkt/static/includes/did-you-know-design.php'); ?>
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
    <? include('mkt/static/includes/how-it-works-includes.html'); ?>
    <? include('application/views/includes/olark.php'); ?>
  </body>
</html>
