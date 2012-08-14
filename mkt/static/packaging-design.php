<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'The World&#8217;s Best Packaging Graphics Design Process';
    $page_description = 'Start a Packaging Graphics design contest in just 5 minutes and get hundreds of designs from thousands of designers - to find that one design that&#8217;s perfect for you.';
    $current = 'design';
    $category = 'packaging';
    $project_type_id = 18;

    include('mkt/static/includes/common-meta-tags.php');
  ?>
      <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24 center">
          <h1>The World's Best Packaging Graphics Design Process</h1>
          <p>Start a Packaging Graphics contest from only $465 and get 50-200+ designs in days!</p>
        </div>

        <div class="span-10 append-1">
          <p class="small">Using the HiretheWorld process means:</p>
          <ul class="small">
            <li><em>No Risk:</em> Choose from 50-200+ custom package designs compared to the traditional handful a designer offers.</li>
            <li><em>On Budget:</em> You decide what you want to spend.</li>
            <li><em>Affordable:</em> Pay only for results that you keep.</li>
            <li><em>Fast:</em> Rank dozens of packaging designs in seconds, complete your contest in as little as 3 days.</li>
            <li><em>What you see is what you get:</em> Browse current and past contest to see exactly what you get for you money.</li>
          </ul>
        </div>
        <div class="span-13 last prepend-top center">
          <img src="<?=$img_path?>/how-it-works/design/packaging-graphics-contests/packaging-pics-top.png" alt="" />
          <div class="button-container short"><a href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2" class="action align-right large">Start Your Contest Now</a></div>

          <div class="quiet prepend-top">
            <p class="small">As featured in:<br/>
              <img src="<?=$img_path?>/generic/as-featured-in.png"/>
            </p>
          </div>
        </div>

        <div class="span-24 center">
          <h2>Take a look at some of our Packaging Graphics contests!</h2>
        </div>
        <div class="span-24 center screenshots">
          <div class="two">
            <a href="/designtourney/project/Frozen-Seafood-Package-Label-Template/entries/526/"><img src="<?=$img_path?>/how-it-works/design/packaging-graphics-contests/package-goToFrozenSeafood.png" alt="Sun Rich Fresh Foods: Frozen Seafood Package Label Template" class="screenshot" /></a>
            <a href="/designtourney/project/Dr-Cool-Science---Packaging---Break-open-real-geodes-kit!/entries/42/"><img src="<?=$img_path?>/how-it-works/design/packaging-graphics-contests/package-goToDrCool.png" alt="Dr Cool Science - Packaging - Break open real geodes kit!" class="screenshot last" /></a>
          </div>
        </div>

        <div class="span-24 center">
          <h4 class="large">This is really the best way to get custom package graphics designed.</h4>
          <h5 class="large">We eliminate the risk and make the process a lot of fun!</h5>
          <div class="button-container center">
            <a href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2" class="action align-right large long">Start Your Packaging Contest Now</a>
          </div>
        </div>

        <? include('mkt/static/includes/did-you-know-design.php'); ?>

      </div> <!-- end container  -->

    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>

