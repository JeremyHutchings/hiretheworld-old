<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
    <?
      $page_title = 'Hiring a Bookkeeper';
      $cta = "Hire a Bookkeeper";
      $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Submit a free job posting and hire professionals from over 100 countries.';
      include('mkt/static/includes/common-meta-tags.php');
    ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/landing-page.css" />
    <link href='http://fonts.googleapis.com/css?family=Permanent+Marker|PT+Sans:400,700,400italic,700italic|PT+Serif:400,700,400italic,700italic|Gochi+Hand' rel='stylesheet' type='text/css'>
  </head>
  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>

    <div id="content" class="container">
      <div class="landing-page">

        <div class="container">
          <div class="case-study">
            <? include('mkt/static/case-studies/hiring-a-bookkeeper-melanie.html'); ?>
            <br class="clear" />
          </div>
        </div>

        <div class="span-24">
          <? include('mkt/static/includes/cta-widget-double.html'); ?>
        </div>

        <? include('mkt/static/case-studies/what-is-hiretheworld.html'); ?>
        <? include('mkt/static/includes/cta-widget-triple.html'); ?>
      </div>
    </div>

    <? include('mkt/static/includes/footer.php'); ?>

  </body>
</html>
