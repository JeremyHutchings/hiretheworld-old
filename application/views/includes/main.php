<?
  // send cache control headers to invalidate caches on all dynamic pages
  header('Cache-Control: no-cache, must-revalidate, max-age=0', true);
  header('Pragma: no-cache', true);
?>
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
    
    <meta property="og:image" content="<?= site_url('application/images/facebook-share.jpg') ?>" />
    <meta property="og:title" content="<?= $page_title ?>" />
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="<?= base_url() ?>"/>
    <meta property="og:site_name" content="HiretheWorld"/>
    <meta property="og:description" content="<?= $page_description ?>" />

    <link rel="shortcut icon" href="<?= site_url('application/images/favicon.ico') ?>?vers=1" type="image/x-icon" />
  </head>
  <body class="word-wrap" itemscope="itemscope" itemType="http://schema.org/Corporation">
    <?
      // stack of "sticky" system messages
      if (isset($system_messages) and count($system_messages))
      {
        echo "<div id=\"system-message\" class=\"\">";
        foreach ($system_messages as $msg)
        {
          echo "<div class=\"\" type=\"sticky-" . $msg['sticky'] . "\">" . $msg['message'] . "</div>";
        }
        echo "</div>";
      }
    ?>
<!-- Header Starts -->
    <? $this->load->view('includes/top'); ?>
<!-- Header Ends -->

    <?
      // stack of notification messages
      $notification_messages = array();

      if (isset($global_message))
      {
        $notification_messages[] = array(0, $global_message);
      }
      if ($session_messages = $this->session->get_usermsg())
      {
        $notification_messages = array_merge($notification_messages, $session_messages);
        $this->session->clear_usermsg();
      }

      if (count($notification_messages))
      {
        echo "<div id=\"global-message\" class=\"hidden\">";

        // process message stack
        foreach ($notification_messages as $msg)
        {
          $notification_message_type = $msg[0];
          $notification_message_msg = $msg[1];

          $notification_message_class = "general";
          switch ($notification_message_type)
          {
            case 1 : $notification_message_class = 'general'; break;
            case 2 : $notification_message_class = 'success'; break;
            case 3 : $notification_message_class = 'warn'; break;
            case 4 : $notification_message_class = 'error'; break;
          }

          echo "<div class=\"hidden\" type=\"notification-class-$notification_message_class\">$notification_message_msg</div>";
        }

        echo "</div>";
      }
    ?>

<!-- Middle Content Starts -->

    <div id="ajax-loader" class="noprint hidden">
      <img src="<?= site_url('application/images/ajax.gif') ?>" alt="ajax-loader" />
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
    <? if (!$this->auth_user->loggedIn()): ?>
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
              tabImageURL: "<?= site_url('application/images/request-a-consultation-tab.png') ?>",
              tabColor:    "black",
              tabPosition: "Right"
            });
          }
        </script>
    <? endif ?>
    <? if($assets['code'] !='') echo $assets['code']; ?>
  </body>
</html>
