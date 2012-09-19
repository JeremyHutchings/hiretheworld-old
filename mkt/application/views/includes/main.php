<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<? if (isset($jsData)) $this->jsData = $jsData; else $this->jsData = array(); ?>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">
  <head>
    <? include('css.php');?>
    <? if( $page_description == '') $page_description = $page_title.'.'; ?>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Language" content="en" />
    <title><?= $page_title ?> | HiretheWorld</title>
    <meta name="description" content="<?= $page_description ?>" />

    <meta name="author" content="Hire The World Enterprizes Inc." />
    <meta name="copyright" content="&copy; HiretheWorld 2009 - 2011" />

    <meta http-equiv="imagetoolbar" content="no" />

    <meta property="og:image" content="<?= site_url('mkt/application/images/facebook-share.jpg') ?>" />
    <meta property="og:title" content="<?= $page_title ?>" />
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="<?= base_url() ?>"/>
    <meta property="og:site_name" content="HiretheWorld"/>
    <meta property="og:description" content="<?= $page_description ?>" />

    <link rel="shortcut icon" href="<?= site_url('mkt/application/images/favicon.ico') ?>?vers=3" type="image/x-icon" />
  </head>
  <body class="word-wrap">
<!-- Header Starts -->
    <? $this->load->view('includes/top'); ?>
<!-- Header Ends -->

<!-- Middle Content Starts -->

    <div id="ajax-loader" class="noprint hidden">
      <img src="<?= site_url('mkt/application/images/ajax.gif') ?>" alt="ajax-loader" />
    </div>
    <? $this->load->view($view); ?>

<!-- Middle Content Ends -->

<!-- Footer Starts -->
    <? $this->load->view('includes/bottom'); ?>
<!-- Footer Ends -->
<!--- JavaScript -->
    <!--- THIS IS FOR SHARETHIS WIDGETS -->

  <? include('basic_javascript.php'); ?>

    <? if( ENVIRONMENT == 'production' ): ?>
      <script type="text/javascript">

      var _gaq = _gaq || [];
      _gaq.push(['_setAccount', 'UA-16971460-2']);
      _gaq.push(['_trackPageview']);

      (function() {
      var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
      ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
      var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
      })();
      </script>
    <? endif ?>

    <? // HTW JavaScript variables scope ?>
    <script type="text/javascript">
      var HTW = <?= (isset($this->jsData))?json_encode($this->jsData):"{}" ?>;
    </script>
    <? // Generates the 'request a consultation widget' when not logged in ?>
      <script type="text/javascript" src="//asset0.zendesk.com/external/zenbox/v2.1/zenbox.js"></script>
      <style type="text/css" media="screen, projection">
        @import url(//asset0.zendesk.com/external/zenbox/v2.1/zenbox.css);
        #zenbox_tab { /* Zendesk consultation widget tab size change */
          width: 45px !important;
          height: 108px !important;
          border: none;
        }
      </style>
      <script type="text/javascript">
        if (typeof(Zenbox) !== "undefined") {
          Zenbox.init({
            dropboxID:   "20005233",
            url:         "https://hiretheworld.zendesk.com",
            tabID:       "ask_us",
            tabImageURL: "<?= site_url('mkt/application/images/request-a-consultation-tab.png') ?>",
            tabColor:    "black",
            tabPosition: "Right"
          });
        }
      </script>
    <? if($assets['code'] !='') echo $assets['code']; ?>
    <? // CrazyEgg heatmaps Analytics tracking code ?>
    <? if( ENVIRONMENT == 'production' ): ?>
      <script type="text/javascript">
        setTimeout(function(){var a=document.createElement("script");
        var b=document.getElementsByTagName('script')[0];
        a.src=document.location.protocol+"//dnn506yrbagrg.cloudfront.net/pages/scripts/0011/6865.js";
        a.async=true;a.type="text/javascript";b.parentNode.insertBefore(a,b)}, 1);
      </script>
    <? endif ?>
  </body>
</html>
