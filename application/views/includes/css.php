<!-- Styles  -->
    <?
      //  NB: If you add new site wide files here, please add it to the comment at the top of asset_helper.php as a reminder.
      $base_styles_v1 = array(
        'header-footer/menu.css',
        'header-footer/list.css',
        'header-footer/icon.css',
        'header-footer/footer.css',
        'header-footer/navbar.css',
        'header-footer/dropdown-login-box.css',
        'HTW/screen.css',
        'HTW/custom.css',
        'HTW/dropdown.css',
        'HTW/ui.css',
        'HTW/buttons.css',
        'HTW/fallr.css',
        'HTW/qtip.css',
        'HTW/inputs.css',
        'HTW/message-counter.css',
        'HTW/social-widgets.css',
        'type/proximanova.css',
        'HTW/bootstrap-buttons.css',
        'HTW/notification-messages.css',
      );
      $base_styles_v2 = array(
        'style.less',
        'HTW/fallr.css',
        'HTW/qtip.css',
        'HTW/ui.css',
        'HTW/social-widgets.css',
        'HTW/notification-messages.less',
      );

      if (ENVIRONMENT == 'local' && strpos($_SERVER['QUERY_STRING'], 'debug-css') !== false) {
        // Output debugging CSS. If you want it in both style pages, add it to both.
        if( (!isset($assets['style_version']) || $assets['style_version'] == 1) ) {
          // Debug CSS for v1 styles
          $base_styles_v1[] = 'debug/holmes.css';
        } else {
          // Debug CSS for v2 styles
          $base_styles_v2[] = 'debug/visible-widths.less';
          $base_styles_v2[] = 'debug/holmes.css';
        }
      }

      if( (!isset($assets['style_version']) || $assets['style_version'] == 1) )
        $style_sheets = array_merge($base_styles_v1, $assets['style_sheets']);
      else
        $style_sheets = array_merge($base_styles_v2, $assets['style_sheets']);

      // Version 2 includes bootstrap
      $base_styles_v2 = array(
        'style.less'
      );

      if( (!isset($assets['style_version']) || $assets['style_version'] == 1) )
        $base_styles = $base_styles_v1;
      else
        $base_styles = $base_styles_v2;

      if( ENVIRONMENT == 'testing' || ENVIRONMENT == 'production' || ENVIRONMENT == 'development' )
      {
        $ci = &get_instance();
        $ci->load->library('lessc', 'lessc');

        $ci->lessc->setFormatter("compressed");

        $version = $this->config->item('version');

        foreach( $style_sheets as $sheet )
        {
          $ci->lessc->addFile($sheet);
        }
        echo '<link rel="stylesheet" type="text/css" href="'.site_url($ci->lessc->compileAll(true, $version)).'" media="all" />';
      }
      else
      {
        $ci = &get_instance();
        $ci->load->library('lessc', 'lessc');
        $ci->lessc->setFormatter("compressed");
        foreach( $style_sheets as $sheet )
        {
          $file = explode('.', $sheet);
          if( end($file) == 'less' )
          {
            $new_name = str_replace(array('.less', '/'), array('.css', '-'), $sheet);
            $ci->lessc->compileFile(APPPATH . 'css/'. $sheet, 'assets_cache/' . $new_name);
            echo '<link rel="stylesheet" type="text/css" href="'.site_url('assets_cache/'.$new_name).'" media="all" />';
          }
          else
          {
            echo '<link rel="stylesheet" type="text/css" href="'.site_url('application/css/'.$sheet).'" media="all" />';
          }
        }
      }
    ?>
    <!--[if IE 7]>
      <link rel="stylesheet" type="text/css" href="<?= site_url('application/css/HTW/iehacks.css') ?>" />
      <link rel="stylesheet" type="text/css" href="<?= site_url('application/css/HTW/ie7-new-browser.css') ?>" />
      <link rel="stylesheet" type="text/css" href="<?= site_url('application/css/header-footer/header-ie7.css') ?>" />
    <![endif]-->
    <!--[if IE 8]>
      <link rel="stylesheet" type="text/css" href="<?= site_url('application/css/HTW/iehacks8.css') ?>" />
      <link rel="stylesheet" type="text/css" href="<?= site_url('application/css/header-footer/footer-ie8.css') ?>" />
    <![endif]-->

    <?
      foreach( $assets['style_sheets_conditional'] as $condition => $sheet )
        echo '<!--['.$condition.']><link rel="stylesheet" type="text/css" href="'.site_url('application/css/'.$sheet).'/><![endif]-->';
    ?>
<?
  // if we're not logged in, emit the style sheets specific for marketing as well
  if ( ! $this->auth_user->loggedIn() && (!isset($assets['style_version']) || $assets['style_version'] == 1) )
  {
    // marketing css
    include('mkt/static/includes/common_variables.php');

    echo "<link rel=\"stylesheet\" href=\"$css_path/mkt.css\" type=\"text/css\" />";
    echo "<link rel=\"stylesheet\" href=\"" . site_url('application/css/HTW/mkt.css') . "\" type=\"text/css\" />";
  }
?>
