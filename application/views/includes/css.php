<!-- Styles  -->
    <?
      $base_styles = array(
        'HTW/screen.css',
        'HTW/custom.css',
        'HTW/dropdown.css',
        'HTW/ui.css',
        'HTW/buttons.css',
        'HTW/fallr.css',
        'HTW/qtip.css',
        'HTW/inputs.css'
      );
      if( ENVIRONMENT == 'production' || ENVIRONMENT == 'development' )
      {
        $style_sheets = array_merge($assets['style_sheets'],$base_styles);
        foreach( $style_sheets as $sheet )
          $this->carabiner->css( site_url('application/css/'.$sheet.'?vers='.$this->config->item('version'),true),'all' );
        //$this->carabiner->css( site_url('application/css/print.css?vers='.$this->config->item('version'),true),'print' );
        $this->carabiner->display('css');
      }
      else
      {
        $style_sheets = array_merge($base_styles, $assets['style_sheets']);
        foreach( $style_sheets as $sheet )
        echo '<link rel="stylesheet" type="text/css" href="'.site_url('application/css/'.$sheet).'" media="all" />';
        echo '<link rel="stylesheet" type="text/css" href="'.site_url('application/css/HTW/print.css').'" media="print" />';
      }
    ?>
    <!--[if lt IE 8]><link rel="stylesheet" type="text/css" href="<?= site_url('application/css/HTW/iehacks.css') ?>" /><![endif]-->
    <!--[if gt IE 7]><link rel="stylesheet" type="text/css" href="<?= site_url('application/css/HTW/iehacks8.css') ?>" /><![endif]-->

    <?
      foreach( $assets['style_sheets_conditional'] as $sheet ) {
        echo $sheet;
      }
    ?>
<?
  // if we're not logged in, emit the style sheets specific for marketing as well
  if ( ! $this->auth_user->loggedIn() )
  {
    // marketing css
    include('mkt/static/includes/common_variables.php');

    echo "<link rel=\"stylesheet\" href=\"$css_path/mkt.css\" type=\"text/css\" />";
    echo "<link rel=\"stylesheet\" href=\"" . site_url('application/css/HTW/mkt.css') . "\" type=\"text/css\" />";
  }
?>
