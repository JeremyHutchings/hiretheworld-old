<!-- Styles  -->
    <?
      $base_styles = array('HTW/screen.css','HTW/custom.css','HTW/dropdown.css','HTW/ui.css');
      if($_SERVER['HTTP_HOST'] == 'www.hiretheworld.com')
      { 
        $style_sheets = array_merge($assets['style_sheets'],$base_styles);
        foreach( $style_sheets as $sheet )
          $this->carabiner->css( site_url('system/application/css/'.$sheet.'?vers='.$this->config->item('version'),true),'all' );
        $this->carabiner->css( site_url('system/application/css/print.css?vers='.$this->config->item('version'),true),'print' );
        $this->carabiner->display('css');
      }
      else
      {
        $style_sheets = array_merge($base_styles, $assets['style_sheets']);
        foreach( $style_sheets as $sheet )
        echo '<link rel="stylesheet" type="text/css" href="'.site_url('system/application/css/'.$sheet).'" media="all" />';
        echo '<link rel="stylesheet" type="text/css" href="'.site_url('system/application/css/HTW/print.css').'" media="print" />';
      }
    ?>
    <!--[if lt IE 8]><link rel="stylesheet" type="text/css" href="<?= site_url('system/application/css/HTW/iehacks.css') ?>" /><![endif]-->
    <!--[if gt IE 7]><link rel="stylesheet" type="text/css" href="<?= site_url('system/application/css/HTW/iehacks8.css') ?>" /><![endif]-->
