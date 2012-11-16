<?
  // send cache control headers to invalidate caches on all dynamic pages
  header('Cache-Control: no-cache, must-revalidate, max-age=0', true);
  header('Pragma: no-cache', true);

  if (isset($jsData)) $this->jsData = $jsData; else $this->jsData = array();

  if ((!isset($assets['style_version']) || $assets['style_version'] == 1))
  {
    $style_version = 1;
    echo '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">'."\n";
    echo '<html xmlns="http://www.w3.org/1999/xhtml"xmlns:og="http://ogp.me/ns#"xml:lang="en" lang="en">'."\n";
  }
  elseif ($assets['style_version'] == 2)
  {
    $style_version = 2;
    echo '<!DOCTYPE html>
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
';
  }
?>

  <head>
    <?= $this->htw_analytics->output_head_top($assets['site'], $assets['path']); ?>
    <? include('css.php');?>
    <?
      if( $page_description == '') $page_description = $page_title.'.';
      $page_title = htmlspecialchars($page_title);
      $page_description = htmlspecialchars($page_description);
    ?>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <?($style_version == 1)?'<meta http-equiv="Content-Language" content="en" />':''?>
    <title><?= $page_title ?> | HiretheWorld</title>
    <meta name="description" content="<?= $page_description ?>" />

    <meta name="author" content="Hire The World Enterprizes Inc." />
    <meta name="copyright" content="&copy; HiretheWorld 2009 - 2012" />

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
      <meta name="robots" content="<?=$robots?>" />
    <? endif ?>

    <!--[if IE 6]>
      <script type="text/javascript">
      /* <![CDATA[ */
      window.top.location = '/get-new-browser';
      /* ]]> */
      </script>
    <![endif]-->

    <link href='https://fonts.googleapis.com/css?family=Covered+By+Your+Grace' rel='stylesheet' type='text/css' />

    <link rel="shortcut icon" href="<?= site_url('application/images/favicon.ico') ?>?vers=3" type="image/x-icon" />
    <?= $this->htw_analytics->output_head_bottom($assets['site'], $assets['path']); ?>
  </head>
  <body class="word-wrap<?=(ENVIRONMENT == 'local' && strpos($_SERVER['QUERY_STRING'], 'debug-css') !== false) ? ' holmes-debug' : '' ;?>" itemscope="itemscope" itemType="http://schema.org/Corporation">
    <? include('social-widgets/init.php'); ?>
    <?= $this->htw_analytics->output_body_top($assets['site'], $assets['path']); ?>
    <? if( empty($blank) ): ?>
<!-- Header Starts -->
      <?
        if ($style_version == 1)
        {
          if( empty($exclude_header) )
            $this->load->view('includes/top');
        }
        elseif ($style_version == 2)
        {
          if( empty($exclude_header) )
            $this->load->view('includes/top-v2');
        }

        echo '<div class="hidden" id="style-version" style="display:none">' . $style_version . '</div>';
      ?>
<!-- Header Ends -->

    <?
      if( $this->htw_analytics->output_analytics )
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

      if( empty($exclude_header) )
      {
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

            echo "<div class=\"hidden\" type=\"notification-class-$notification_message_class\">$notification_message_msg</div>";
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
      }
    ?>

<!-- Middle Content Starts -->

    <div id="ajax-loader" class="noprint hide">
      <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
    </div>
    <div class="modal hide span1" id="working-modal" style="width: 62px;">
      <div class="modal-body">
        <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
      </div>
    </div>
    <div id="start-of-content">
      <? $this->load->view($view); ?>
    </div>

<!-- Middle Content Ends -->

<!-- Footer Starts -->
    <?
      if( empty($exclude_footer) ) {
        $data['assets'] = $assets;
        $this->load->view('includes/bottom', $data);
      }
    ?>
<!-- Footer Ends -->
    <? endif ?>
<!--- JavaScript -->
    <? include('basic_javascript.php'); ?>
    <? include('social-widgets/render.php'); ?>
    <? // HTW JavaScript variables scope ?>
    <script type="text/javascript">
      var HTW = <?= (isset($this->jsData))?json_encode($this->jsData):"{}" ?>;
    </script>
    <?= $this->htw_analytics->output_body_bottom($assets['site'], $assets['path']); ?>
    <? if( ENVIRONMENT !== 'local' && ENVIRONMENT !== 'testing' && ($this->auth_user->isClient() || (!empty($showOlark) && $showOlark)) ): ?>
      <? include('application/views/includes/olark.php'); ?>
    <? endif ?>
  </body>
</html>
