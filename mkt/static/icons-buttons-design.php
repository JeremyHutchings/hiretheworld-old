<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'The World&#8217;s Best Icons &amp; Buttons Design process';
    $page_description = 'Start an Icons &amp; Buttons design contest in just 5 minutes and get hundreds of designs from thousands of designers - to find that one design that&#8217;s perfect for you.';
    $current = 'design';
    $category = 'icons-buttons';
    $project_type_id = 7;

    include('mkt/static/includes/common-meta-tags.php');
  ?>
      <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24 center">
          <h1>Hire the World's Best Icons &amp; Buttons Designers</h1>
          <p>Start an Icon &amp; Button design contest from only $265 and get 50-200+ designs in days!</p>
        </div>

        <div class="span-10 append-1">
          <p class="small">You can find icon sets all over the Internet, but are they suited for your website or your app? Curating them is time consuming, and it doesn’t guarantee that you’ll find what you want.</p>
          <p class="small">At HiretheWorld, our community of designers will work with you to build you icons and buttons until you get exactly what you want. And it only takes 5 minutes to get started!</p>
          <h4>Benefits of Running an Icon &amp; Button Design Contest:</h4>
          <ul class="small">
            <li><em>No Risk.</em> Choose from 50-200+ custom designs compared to the traditional handful a designer offers.</li>
            <li><em>On Budget.</em> You decide what you want to spend.</li>
            <li><em>Affordable.</em> Pay only for results that you keep.</li>
            <li><em>Fast.</em> Rank dozens of designs in seconds, complete your contest in as few as 3 days.</li>
            <li><em>What you see is what you get.</em> Browse current and past contest to see exactly what you get for you money.</li>
          </ul>
        </div>
        <div class="span-13 last prepend-top center">
          <img src="<?=$img_path?>/how-it-works/design/icons-and-buttons-contests/icons-and-buttons-pics-top.png" alt="" />
          <div class="button-container short"><a href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2" class="action align-right large long">Start Your Contest Now</a></div>

          <div class="quiet prepend-top">
            <p class="small">As featured in:<br/>
              <img src="<?=$img_path?>/generic/as-featured-in.png"/>
            </p>
          </div>
        </div>

        <div class="span-24 center">
          <h2>Take a look at some of our icons &amp; buttons contests!</h2>
        </div>
        <div class="span-24 center screenshots">
          <div class="two">
            <a href="/designtourney/project/Set-of-4-Values-Icons/entries/357/"><img src="<?=$img_path?>/how-it-works/design/icons-and-buttons-contests/icon-goToValueIcons.png" alt="Set of 4 Values Icons" class="screenshot" /></a>
            <a href="/designtourney/project/icons-and-button-for-android-application/entries/32/"><img src="<?=$img_path?>/how-it-works/design/icons-and-buttons-contests/icon-goToAndriodAp.png" alt="Icons and button for android application" class="screenshot last" /></a>
          </div>
        </div>

        <div class="span-24 center">
          <h4 class="large">This is the best way to have a custom icon or button set designed.</h4>
          <h5 class="large">We eliminate the risk and make the process a lot of fun!</h5>
          <div class="button-container center">
            <a href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2" class="action align-right large long">Start Your Contest Now</a>
          </div>
        </div>

        <? include('mkt/static/includes/did-you-know-design.php'); ?>

      </div> <!-- end container  -->

    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>

