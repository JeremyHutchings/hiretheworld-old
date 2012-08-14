<?
  $config = pre_ci_load_config();
  $version = $config['version'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
    <?
      $page_title = 'Logo Design, Website Design and Other Custom Designs';
      $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Submit a free job posting and hire professionals from over 100 countries.';
      $current = 'home5';
      include('mkt/static/includes/common-meta-tags.php');
    ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/home5.css?vers=<?= $version ?>" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/as-featured-in.css?vers=<?= $version ?>" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/mini-profiles.css?vers=<?= $version ?>" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/fallr.css?vers=<?= $version ?>" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/credibility-bar.css?vers=<?= $version ?>" />
    <link rel="stylesheet" type="text/css" href="/application/css/HTW/jquery.fancybox-1.3.4.css?vers=<?= $version ?>" />
    <!--[if lt IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/home2-ie7.css" /><![endif]-->
    <!--[if IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/home2-ie8.css" /><![endif]-->
    <script src="//www.youtube.com/player_api"></script>
    <script src="/application/scripts/HTW/how-it-works.js?vers=<?= $version ?>"></script>
    <script src="/application/scripts/jquery/jquery.placeholder.js?vers=<?= $version ?>"></script>
    <script type="text/javascript">var hv = 5;  $(function(){ $('input').placeholder(); }); </script>
  </head>
  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>

    <div id="content" class="<?=$current?> homepage container">

      <div id="people" class="section border top-box append-bottom home6">
        <div class="title-design-background">&nbsp;</div>
        <h1 class="title-design">Find the world's top graphic designers here.</h1>
        <div id="designs" class="clearfix">
          <div class="shadow"></div>
          <div class="thumbs">
            <?
              $dir = './mkt/images/featured-marketing-cropped/contest_entries/';
              $thumbs = array();
              if (is_dir($dir))
              {
                if ($dh = opendir($dir))
                {
                  while (($file = readdir($dh)) !== false)
                  {
                    if(filetype($dir . $file) == 'file')
                    {
                      $ext = pathinfo($file);
                      $ext = $ext['extension'];
                      switch ($ext) {
                        case 'png':
                        case 'jpg':
                        case 'jpeg':
                          $thumbs[] = $file;
                          break;

                        default:
                          // Not a supported image, skip it
                          break;
                      }
                    }
                  }
                  closedir($dh);
                }
              }

              shuffle($thumbs);
              foreach( $thumbs as $thumb )
              {
                echo '<a href="'.site_url('graphic-design/examples/all').'"><img class="design-thumb hidden" src="'.$img_path.'/featured-marketing-cropped/contest_entries/'.$thumb.'" /></a>';
              }
            ?>
          </div>
        </div>
        <ul>
          <li class="blue"><img src="<?=site_url('mkt/images/home5/').'ribbon-left-small.png' ?>" alt="" class="ribbon-left"/><p>Start a Design Contest</p></li>
          <li class="menu"><p class="no-arrow"><a href="<?= site_url('designtourney/projects/new/?pti=1&step=2') ?>">Logo Contest</a></p></li>
          <li class="menu"><p class="no-arrow"><a href="<?= site_url('designtourney/projects/new/?pti=33&step=2') ?>">Website Contest</a></p></li>
          <li class="menu"><p class="no-arrow"><a href="<?= site_url('designtourney/projects/new/?pti=15&step=2') ?>">Book Cover Contest</a></p></li>
          <li class="menu"><p class="no-arrow"><a href="<?= site_url('designtourney/projects/new/?pti=13&step=2') ?>">Business Card Contest</a></p></li>
          <li class="menu"><p class="no-arrow"><a href="<?= site_url('designtourney/projects/new/?pti=33&step=2') ?>">Blog Contest</a></p></li>
          <li class="menu"><p class="no-arrow"><a href="<?= site_url('designtourney/projects/new/?pti=17&step=2') ?>">Print Design</a></p></li>
          <li class="menu"><p class="no-arrow"><a href="<?= site_url('designtourney/projects/new/') ?>">Other</a></p></li>
          <li class="spacer"></li>
          <li class="blue"><img src="<?=site_url('mkt/images/home5/').'ribbon-left-small.png' ?>" alt="" class="ribbon-left"/><p>Or hire a designer directly</p></li>
          <li class="menu last">
            <p class="no-arrow"><a href="<?= site_url('start-a-design-project') ?>">Start a Design Project</a></p>
          </li>
        </ul>
      </div>
      <div id="credibility-bar">
        <? include('mkt/static/includes/widgets/video.php'); ?>
        <? include('mkt/static/includes/widgets/workers-countries-top.php'); ?>
        <? include('mkt/static/includes/widgets/get-started.php'); ?>
      </div>
      <? include('mkt/static/includes/widgets/graphic-designs.php'); ?>
      <? include('mkt/static/includes/widgets/featured-profile.php'); ?>

      <div id="benefits" class="section long">
        <div class="hire-work">
          <? include('mkt/static/includes/widgets/hire-online.php'); ?>
          <div class="quote">
            "HiretheWorld is a promising global business that is more about customer relationships than technology..."
          </div>
          <div class="quote-by span-3 right">
            <b>-Rick Spence</b><br />
            The Financial Post
          </div>
        </div>

        <div class="hire-work">
          <? include('mkt/static/includes/widgets/work-online.php'); ?>
          <div class="quote">
            "My online designer continues to save me time and money. I wish I'd known about HiretheWorld years ago."
          </div>
          <div class="quote-by span-3 right">
            <b>-Joyce Smith</b><br />
            JASmith Business <br />
            Solutions Group
          </div>
        </div>

        <div class="register">
          <? include('mkt/static/includes/widgets/register.php'); ?>
          <div class="quote">
            "I created a profile and was earning money from home in less than 24 hours. Thanks HiretheWorld!"
          </div>
          <div class="quote-by span-3 right">
            <b>-Melissa Jackson</b><br />
            Cranberry Blue Websites and logos
          </div>
        </div>
      </div>

      <hr />
      <div class="section long center">
        <? include('mkt/static/includes/as-featured-in-home3.php'); ?>
      </div>

    </div><!-- end container  -->

    <?
      include('mkt/static/includes/footer.php');
      include('mkt/static/includes/homepage5_js_includes.html');
    ?>
  </body>
</html>
