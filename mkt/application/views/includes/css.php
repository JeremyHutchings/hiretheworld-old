<!-- Styles  -->
<?
  $base_styles = array(
        'header-footer/menu.css',
        'header-footer/list.css',
        'header-footer/icon.css',
        'header-footer/footer.css',
        'header-footer/navbar.css',
        'HTW/screen.css',
        'HTW/custom.css',
        'HTW/dropdown.css',
        'HTW/ui.css',
        'HTW/message-counter.css');
  if( ENVIRONMENT == 'production' )
  {
    $style_sheets = array_merge($assets['style_sheets'],$base_styles);
    foreach( $style_sheets as $sheet )
      $this->carabiner->css( site_url('mkt/application/css/'.$sheet.'?vers='.$this->config->item('version'),true),'all' );
    //$this->carabiner->css( site_url('mkt/application/css/print.css?vers='.$this->config->item('version'),true),'print' );
    $this->carabiner->display('css');
  }
  else
  {
    $style_sheets = array_merge($base_styles, $assets['style_sheets']);
    foreach( $style_sheets as $sheet )
      echo '<link rel="stylesheet" type="text/css" href="'.site_url('mkt/application/css/'.$sheet).'" media="all" />';
    echo '<link rel="stylesheet" type="text/css" href="'.site_url('mkt/application/css/HTW/print.css').'" media="print" />';
  }
?>
    <!--[if lt IE 8]><link rel="stylesheet" type="text/css" href="<?= site_url('mkt/application/css/HTW/iehacks.css') ?>" /><![endif]-->
    <!--[if gt IE 7]><link rel="stylesheet" type="text/css" href="<?= site_url('mkt/application/css/HTW/iehacks8.css') ?>" />
    <link rel="stylesheet" type="text/css" href=" <?= site_url('application/css/header-footer/footer.css') ?>" media="all" /><![endif]-->
