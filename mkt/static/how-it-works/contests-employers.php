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
    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/how-it-works-new.css" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/map.css?vers=<?= $version ?>" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/counter.css?vers=<?= $version ?>" />
    <script src="/application/scripts/jquery/jquery.flip.min.js?vers=<?= $version ?>"></script>
    <script src="/application/scripts/HTW/counter.js?vers=<?= $version ?>"></script>
    <script src="/application/scripts/HTW/map.js?vers=<?= $version ?>"></script>
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="how-it-works" class="container prepend-top">
      <? include('mkt/static/includes/how-it-works/steps.php'); ?>
      <? include('mkt/static/includes/how-it-works/affordable.php'); ?>
      <? include('mkt/static/includes/how-it-works/process.php'); ?>
      <? include('mkt/static/includes/how-it-works/risk-free.php'); ?>
      <? include('mkt/static/includes/how-it-works/map.php'); ?>
      <div class="span-24 center prepend-top">
        <h2>Have Fun Watching <span class="yellow">Your Ideas</span> Come to Life!</h2>
        <a href="<?= site_url('designtourney/projects/new') ?>" class="action large">Get Your Perfect Design Now!</a>
      </div>
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
    <? include('mkt/static/includes/how-it-works-includes.html'); ?>
    <? include('application/views/includes/olark.php'); ?>
  </body>
</html>
