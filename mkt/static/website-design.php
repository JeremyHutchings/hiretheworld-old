<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'The World&#8217;s Best Website Design Process';
    $page_description = 'Start a Website design contest in just 5 minutes and get hundreds of designs from thousands of designers to find that one design that&#8217;s perfect for you.';
    $current = 'design';
    $category = 'website';
    $project_type_id = 33;

    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24 center">
          <h1>Hire the World's Best Website Designers</h1>
          <p>Start a website design contest from only $465 and get 50-200+ designs in days!</p>
        </div>

        <div class="span-10 append-1">
          <p class="small">Web presence matters. Good web presence is priceless... but it doesn't have to cost you a fortune. Having a professional website tailormade for you is a piece of cake at HiretheWorld. Start a website contest today for just $465 and see the results tomorrow!</p>
          <h4>Benefits of running a Website Design Contest</h4>
          <ul class="small">
            <li><em>No Risk.</em> Choose from 50-200+ custom website designs compared to the traditional handful a designer offers.</li>
            <li><em>On Budget.</em> You decide what you want to spend.</li>
            <li><em>Affordable.</em> Pay only for results that you keep.</li>
            <li><em>Fast.</em> Rank dozens of site designs in seconds, complete your contest in as little as 3 days.</li>
            <li><em>What you see is what you get.</em> Browse current and past contest to see exactly what you get for your money.</li>
          </ul>
        </div>
        <div class="span-13 last prepend-top center">
          <img src="<?=$img_path?>/how-it-works/design/website-design-contests/website-pics-top.png" alt="" />
          <div class="button-container short"><a href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2" class="action align-right large">Start Your Contest Now</a></div>

          <div class="quiet prepend-top">
            <p class="small">As featured in:<br/>
              <img src="<?=$img_path?>/generic/as-featured-in.png"/>
            </p>
          </div>
        </div>

        <div class="span-24 center">
          <h2>Take a look at some of our Website Design contests!</h2>
        </div>
        <div class="span-24 center screenshots">
          <div class="three">
            <a href="/designtourney/project/Windows-Azure-(Cloud-Computing)-User-Group-Website/entries/111/"><img src="<?=$img_path?>/how-it-works/design/website-design-contests/website-goToAzure.png" alt="Windows Azure (Cloud Computing) User Group Website" class="screenshot" /></a>
            <a href="/designtourney/project/SwarmJam.com-website-facelift/entries/325/"><img src="<?=$img_path?>/how-it-works/design/website-design-contests/website-goToSwarmJam.png" alt="SwarmJam.com website facelift" class="screenshot" /></a>
            <a href="/designtourney/project/Realist-Realty-International-Ltd./entries/177/"><img src="<?=$img_path?>/how-it-works/design/website-design-contests/website-goToRealList.png" alt="Realist Realty International Ltd. Large Website Design Contest" class="screenshot last" /></a>
          </div>
        </div>

        <div class="span-24 center">
          <h4 class="large">This is the best way to have a custom website designed.</h4>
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

