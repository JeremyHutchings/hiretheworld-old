<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
    <?
      $page_title = '21 Things to Outsource Online';
      $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Submit a free job posting and hire professionals from over 100 countries.';
      include('mkt/static/includes/common-meta-tags.php');
    ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/landing-page.css" />
  </head>
  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>

    <div id="content" class="container">

      <style type="text/css">
          .landing-page ul, .landing-page ol { font-size: 150%; }
      </style>

      <div class="landing-page">
        <div class="container">
            <div class="border" style="padding: 1em;">
              <? include('mkt/static/case-studies/21-things-to-outsource_intro.html'); ?>
              <a class="action large">Start a Project</a>
            </div>
        </div>

        <? include('mkt/static/case-studies/spanish-translation_content.html'); ?>
      </div>
    </div>

    <? include('mkt/static/includes/footer.php'); ?>

  </body>
</html>
