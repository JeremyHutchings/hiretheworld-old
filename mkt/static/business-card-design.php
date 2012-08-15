<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'The World&#8217;s Best Business Card Design Process';
    $page_description = 'Start a Business Card design contest in just 5 minutes and get hundreds of designs from thousands of designers - to find that one design that&#8217;s perfect for you.';
    $current = 'design';
    $category = 'Business Card';
    $project_type_id = 13;

    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24 center">
          <h1>Hire the World's Best Business Card Designers</h1>
          <p>Start a Business Card design contest from only $265 and get 50-200+ designs in days!</p>
        </div>

        <div class="span-10 append-1">
          <p class="small">Looking for a business card design that helps you stand out from the crowd? Something with that subtle off-white colouring, tasteful thickness, and a watermark?</p>
          <p class="small">Quality Business Cards are a piece of cake at HiretheWorld. Our global community of professional designers can create a matching set of beautiful, professional Business Cards for you in a matter of days!</p>
          <h4>Benefits of Running a Business Card Design Contest:</h4>
          <ul class="small">
            <li><em>No Risk.</em> Choose from 50-200+ Business Card designs compared to the traditional handful a designer offers.</li>
            <li><em>On Budget.</em> You decide what you want to spend.</li>
            <li><em>Affordable.</em> Pay only for results that you keep.</li>
            <li><em>Fast.</em> Rank dozens of designs in seconds, complete your contest in as little as 3 days.</li>
            <li><em>What you see is what you get.</em> Browse current and past contest to see exactly what you get for you money.</li>
          </ul>
        </div>
        <div class="span-13 last prepend-top center">
          <img src="<?=$img_path?>/how-it-works/design/stationary-contests/stationaryPics-top.png" alt="" />
          <div class="button-container short"><a href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2" class="action align-right large long">Start Your Contest Now</a></div>

          <div class="quiet prepend-top">
            <p class="small">As featured in:<br/>
            <img src="<?=$img_path?>/generic/as-featured-in.png"/>
            </p>
          </div>
        </div>

        <div class="span-24 center">
          <h2>Take a look at some of our Business Card contests!</h2>
        </div>
        <div class="span-24 center screenshots">
          <a href="/designtourney/project/Realist-Realty-International-Stationary/entries/192/"><img src="<?=site_url('mkt/images') ?>/how-it-works/design/stationary-contests/Stationary-goToRealListStationary.png" alt="realList Stationary" class="screenshot" /></a>
          <a href="/designtourney/project/MIS-Stationary/entries/385/"><img src="<?=$img_path?>/how-it-works/design/stationary-contests/Stationary-goToMIS.png" alt="MIS Stationary" class="screenshot" /></a>
          <a href="/designtourney/project/The-Big-Game-Show-business-cards/entries/376/"><img src="<?=$img_path?>/how-it-works/design/stationary-contests/Stationary-goToBigGameStationary.png" alt="Big Game Show Stationary" class="screenshot" /></a>
          <a href="/designtourney/project/Enervation-Logo-Design/entries/516/"><img src="<?=$img_path?>/how-it-works/design/stationary-contests/Stationary-goToEnervation.png" alt="Envervation Stationary" class="screenshot last" /></a>
        </div>

        <div class="span-24 center">
          <h4 class="large">This is really the best way to have custom Business Cards designed.</h4>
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

