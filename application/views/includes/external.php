<?
  // send cache control headers to invalidate caches on all dynamic pages
  header('Cache-Control: no-cache, must-revalidate, max-age=0', true);
  header('Pragma: no-cache', true);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<? if (isset($jsData)) $this->jsData = $jsData; else $this->jsData = array(); ?>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xml:lang="en" lang="en">
  <head>
    <? include('analytics/head_top.php');?>

    <? include('css.php');?>
    <? if( $page_description == '') $page_description = $page_title.'.'; ?>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Language" content="en" />
    <title><?= $page_title ?> | <?=$external_domain ?> Powered By HiretheWorld</title>
    <meta name="description" content="<?= $page_description ?>" />

    <meta name="author" content="Hire The World Enterprizes Inc." />
    <meta name="copyright" content="&copy; HiretheWorld 2009 - 2012" />

    <meta http-equiv="imagetoolbar" content="no" />
    <? if( !empty( $og_img ) and !is_array($og_img) ): ?>
    <meta property="og:image" content="<?= $og_img ?>" />
    <? elseif( !empty( $og_img) and is_array($og_img) ): ?>
    <? foreach( $og_img as $img ): ?>
    <meta property="og:image" content="<?= $img ?>" />
    <? endforeach ?>
    <? endif ?>
    <meta property="og:title" content="<?= !empty($og_title)? $og_title : $page_title ?>" />
    <? if( !empty( $og_type ) ): ?>
    <meta property="og:type" content="<?= $og_type ?>" />
    <? else: ?>
    <meta property="og:type" content="website" />
    <? endif ?>
    <meta property="og:url" content="<?= current_page() ?>" />
    <meta property="og:site_name" content="HiretheWorld" />
    <meta property="og:description" content="<?= !empty($og_description)? $og_description : $page_description ?>" />
    <? $fb_config = config_item('facebook'); ?>
    <meta property="fb:app_id" content="<?= $fb_config['appId'] ?>" />
    <meta property="fb:admins" content="<?= $fb_config['adminId'] ?>" />
    <? if ( !empty( $canonical ) ) : ?>
      <link rel="canonical" href="<?= canonicalize_url($canonical) ?>" />
    <? endif ?>
    <? if (!empty($this->pagination)): ?>
      <? $rel_links = $this->pagination->prev_next_links() ?>
    <? endif ?>
    <? if(!empty($rel_prev) && !empty($rel_links['prev'])) : ?>
      <link rel="prev" href="<?= $rel_links['prev'] ?>" />
    <? endif ?>
    <? if (!empty($rel_next) && !empty($rel_links['next'])) : ?>
      <link rel="next" href="<?= $rel_links['next'] ?>" />
    <? endif ?>
    <? if ( !empty( $robots ) ) : ?>
      <meta name="robots" content="<?=$robots?>">
    <? endif ?>

    <!--[if IE 6]>
      <script type="text/javascript">
      /* <![CDATA[ */
      window.top.location = '/get-new-browser';
      /* ]]> */
      </script>
    <![endif]-->

    <link rel="shortcut icon" href="<?= site_url('application/images/favicon.ico') ?>?vers=1" type="image/x-icon" />
    <? include('analytics/head_bottom.php');?>
  </head>
  <body class="word-wrap" itemscope="itemscope" itemType="http://schema.org/Corporation">
    <? include('analytics/body_top.php');?>
    <? if( empty($blank) ): ?>
<!-- Header Starts -->
    <? include('mkt/static/includes/header-light.php'); ?>
<!-- Header Ends -->


<!-- Middle Content Starts -->

    <div id="ajax-loader" class="noprint hidden">
      <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
    </div>
    <? $this->load->view($view); ?>

<!-- Middle Content Ends -->

<!-- Footer Starts -->
    <? include('mkt/static/includes/footer-light.php'); ?>
<!-- Footer Ends -->
  <? endif ?>
<!--- JavaScript -->
  <?
    //  NB: If you add new site wide files here, please add it to the comment at the top of asset_helper.php as a reminder.
    $base_external_scripts = array(
      'https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js',
      'https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.19/jquery-ui.min.js'
    );

    $scripts = $assets['scripts'];
    if( ENVIRONMENT == 'testing' || ENVIRONMENT == 'production' || ENVIRONMENT == 'development')
    {
      foreach($base_external_scripts as $script)
        echo '<script type="text/javascript" src="'.$script.'"></script>';
      foreach($assets['external_scripts'] as $script)
        $this->carabiner->js($script, true);
      foreach($scripts as $script)
        $this->carabiner->js(site_url('application/scripts/'.$script, true));

      $this->carabiner->display('js');
    }
    else
    {
      foreach($base_external_scripts as $script)
        echo '<script type="text/javascript" src="'.$script.'"></script>';
      foreach($assets['external_scripts'] as $script)
        echo '<script type="text/javascript" src="'.$script.'"></script>';
      foreach($scripts as $script)
        echo '<script type="text/javascript" src="'.site_url('application/scripts/'.$script.'?vers='.$this->config->item('version'), true).'"></script>';
    }
  ?>
    <? // HTW JavaScript variables scope ?>
    <script type="text/javascript">
      var HTW = <?= (isset($this->jsData))?json_encode($this->jsData):"{}" ?>;
      <? if(!empty($campaign)): ?>
        $('a[href]').attr('href', function(index, href) {

          if(href.match(/\bhiretheworld\.com\b/) == null)
            return href; 

          var param = "c=" + '<?=$campaign ?>';

          if (href.charAt(href.length - 1) === '?') //Very unlikely
              return href + param;
          else if (href.indexOf('?') > 0)
              return href + '&' + param;
          else
              return href + '?' + param;
        });
      <? endif ?>
    </script>
    <? include('analytics/body_bottom.php');?>
  </body>
</html>