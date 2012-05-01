<script type="text/javascript">var switchTo5x=false;</script>
<?
  $base_external_scripts = array(
    'https://ajax.googleapis.com/ajax/libs/jquery/1.6.4/jquery.min.js',
    'https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/jquery-ui.js'
  );
  $base_scripts = array(
    'jquery/jquery.ui.widget.js',
    'jquery/jquery.ui.position.js',
    'jquery/jquery.ui.dialog.js',
    'jquery/jquery.validate.js',
    'jquery/jquery.qtip.js',
    'jquery/dropdown.js',
    'jquery/fallr.js',
    'jquery/form.js',
    'jquery/jquery.autoresize.js',
    'jquery/json2.js',
    'jquery/viewport.js',
    'HTW/login-dropdown.js',
    'HTW/main.js',
    'HTW/navbar.js',
    'HTW/validate.js',
    'HTW/analytics.js',
    'HTW/zenhelp.js'
  );

  $scripts = array_merge($base_scripts, $assets['scripts']);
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
<!--[if IE 7]><script type="text/javascript" src="/application/scripts/HTW/ie7-new-browser.js"></script><![endif]-->

