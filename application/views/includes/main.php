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
    <?= $assets['head_code'] ?>
    <? if($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production' ): ?>
      <script type="text/javascript">
      //<![CDATA[
        var _kmq = _kmq || [];
        function _kms(u){
          setTimeout(function(){
            var s = document.createElement('script'); var f = document.getElementsByTagName('script')[0]; s.type = 'text/javascript'; s.async = true;
            s.src = u; f.parentNode.insertBefore(s, f);
          }, 1);
        }
        _kms('//i.kissmetrics.com/i.js');_kms('//doug1izaerwt3.cloudfront.net/25170061b584ceb062312fb5ad65df875c30e62f.1.js');
        <? if ($this->auth_user->loggedIn()): ?>
        _kmq.push(['identify', '<?= $this->auth_user->user_name?>']);
        <? endif ?>
      //]]>
      </script>
    <? endif ?>

    <? include('css.php');?>
    <? if( $page_description == '') $page_description = $page_title.'.'; ?>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Language" content="en" />
    <title><?= $page_title ?> | HiretheWorld</title>
    <meta name="description" content="<?= $page_description ?>" />

    <meta name="author" content="Hire The World Enterprizes Inc." />
    <meta name="copyright" content="&copy; HiretheWorld 2009 - 2011" />

    <meta http-equiv="imagetoolbar" content="no" />

    <? if( isset( $fb_img ) ): ?>
    <meta property="og:image" content="<?= $fb_img ?>" />
    <? endif ?>
    <meta property="og:title" content="<?= $page_title ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?= current_url() ?>" />
    <meta property="og:site_name" content="HiretheWorld" />
    <meta property="og:description" content="<?= $page_description ?>" />

    <!--[if IE 6]>
      <script type="text/javascript">
      /* <![CDATA[ */
      window.top.location = '/get-new-browser';
      /* ]]> */
      </script>
    <![endif]-->

    <link rel="shortcut icon" href="<?= site_url('application/images/favicon.ico') ?>?vers=1" type="image/x-icon" />
  </head>
  <body class="word-wrap" itemscope="itemscope" itemType="http://schema.org/Corporation">
  <? if( empty($blank) ): ?>
<!-- Header Starts -->
    <? $this->load->view('includes/top'); ?>
<!-- Header Ends -->

    <?
      if($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production' )
      {
        // stack of events
        $events = array();

        if (isset($user_events))
        {
          $events[] = array(0, $user_events);
        }
        if ($session_messages = $this->session->get_events())
        {
          $events = array_merge($events, $session_messages);
          $this->session->clear_events();
        }
        if (count($events) > 0)
        {
          echo "<div id=\"user-events\" class=\"hidden\">";

          // process message stack
          foreach ($events as $e)
          {
            echo '<div class="hidden">'.json_encode($e).'</div>';
          }

          echo "</div>";
        }
      }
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
      if (count($notification_messages) > 0)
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

          if(is_array($notification_message_msg))
            echo '<div id="'.$notification_message_msg['id'].'" class="hidden system_user_message" type="notification-class-'.$notification_message_class.'">'.$notification_message_msg['message'].'</div>';
          else
            echo '<div class="hidden" type="notification-class-'.$notification_message_class.'">'.$notification_message_msg.'</div>';
        }

        echo "</div>";
      }

      $fallr = $this->session->get_fallr();
      if (count($fallr) > 0)
      {
        echo "<div id=\"fallr-message\" class=\"hidden\">";
          echo json_encode($fallr, JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP);
        echo "</div>";
      }
    ?>

<!-- Middle Content Starts -->

    <div id="ajax-loader" class="noprint hidden">
      <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
    </div>
    <? $this->load->view($view); ?>

<!-- Middle Content Ends -->

<!-- Footer Starts -->
    <? $this->load->view('includes/bottom'); ?>
<!-- Footer Ends -->
<!--- JavaScript -->
    <!--- THIS IS FOR SHARETHIS WIDGETS -->
  <? endif ?>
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
    <? if($assets['code'] !='') echo $assets['code']; ?>
  </body>
</html>
