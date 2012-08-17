<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
    <?
      $page_title = '20 Projects you can Outsource on HiretheWorld';
      $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Submit a free job posting and hire professionals from over 100 countries.';
      include('mkt/static/includes/common-meta-tags.php');
    ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/landing-page.css" />
    <link href='//fonts.googleapis.com/css?family=Permanent+Marker|PT+Sans:400,700,400italic,700italic|PT+Serif:400,700,400italic,700italic|Gochi+Hand' rel='stylesheet' type='text/css'>
  </head>
  <body <?= $corp_microdata ?>>
    <a name="top" />
    <? include('mkt/static/includes/header.php'); ?>

    <div id="content" class="container">
      <div class="landing-page">
        <div class="intro">
          <h1>Top 20 Projects you can Outsource on HiretheWorld</h1>
          <div class="span-5 last cta-boxout-top">
            <h4>Ready to get started right away? Cool:</h4>
            <a class="action span-4" style="margin-bottom: 5px" href="/start-a-design-project/">Post your Project</a>
            <a class="center" href="/users/signup">Want to work? Become a Freelancer</a>
            <br class="clear" />
          </div>
          <? include('mkt/static/case-studies/20-projects-to-outsource_intro.html'); ?>
        </div>

        <? include('mkt/static/case-studies/20-projects-to-outsource_toc_manual.html'); ?>

        <? include('mkt/static/case-studies/20-projects-to-outsource_content.html'); ?>

        <? include('mkt/static/includes/cta-widget-double.html'); ?>
      </div>
    </div>

    <? include('mkt/static/includes/footer.php'); ?>

  </body>
</html>
