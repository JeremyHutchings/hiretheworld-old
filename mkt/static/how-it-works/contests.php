<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'How Contests Work: HiretheWorld provides an easy 3 step process';
    $page_description = "We help you host a creative contest, where thousands of designers compete to create design, naming and video results you'll love, guaranteed.";
    $current = 'contests';
    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/how-it-works.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/as-featured-in.css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24 center">
          <h1>HiretheWorld provides an easy 3 step process</h1>
          <p>We help you host a creative contest, where thousands of designers compete to create <strong>design</strong>, <strong>naming</strong> and <strong>video</strong> results you'll love, guaranteed. <strong><a href="/designtourney/projects/new/">Start your contest now.</a></strong></p>
        </div>
        <div class="span-24 middle-box">
          <div class="span-7 append-1">
            <img src="<?=$img_path?>/how-it-works/contests/step1.png" alt="" />
            <h2>Launch a Creative Contest</h2>
            <p>Create a clear outline that states exactly what you need. You can create a design, naming or video project. Simply choose your budget and deadline.</p>
          </div>
          <div class="span-7 append-1">
            <img src="<?=$img_path?>/how-it-works/contests/step2.png" alt="" />
            <h2>Professionals submit their ideas</h2>
            <p>Professionals then submit completed concepts to compete for your prize. It's a lot of fun to see work submitted from all over the world! You can give feedback through the entire process to make sure you receive amazing results!</p>
          </div>
          <div class="span-7">
            <img src="<?=$img_path?>/how-it-works/contests/step3.png" alt="" />
            <h2>Choose your favorite work</h2>
            <p>Once your contest ends you need to pick winners and award prizes. You will receive the original source files - along with the copyright to the original creative work.</p>
          </div>
        </div>

        <div class="span-24 ">
          <div class="button-container silver center">
            <p class="action">It's a lot of fun! Try it yourself &gt;</p>
            <a class="action align-right large" href="/designtourney/projects/new/">start your contest now</a>
          </div>
        </div>
        <div class="span-24 append-bottom  center">
          <? include('mkt/static/includes/as-featured-in-home3.php'); ?>
        </div>
      </div> <!-- end container  -->
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>

