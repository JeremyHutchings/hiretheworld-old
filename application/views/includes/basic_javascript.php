<script type="text/javascript">var switchTo5x=false;</script>
<?
  //  NB: If you add new site wide files here, please add it to the comment at the top of asset_helper.php as a reminder.
  $base_external_scripts = array(
    'https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js',
    'https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.19/jquery-ui.min.js'
  );
  $base_scripts = array(
    'jquery/jquery.validate.js',
    'jquery/jquery.qtip.js',
    'jquery/dropdown.js',
    'jquery/fallr.js',
    'jquery/form.js',
    'jquery/singleClickReset.form.js',
    'jquery/jquery.autoresize.js',
    'jquery/json2.js',
    'jquery/viewport.js',
    'jquery/jquery.htw.placeholder.js',
    'HTW/login-dropdown.js',
    'HTW/main.js',
    'HTW/navbar.js',
    'HTW/validate.js',
    'HTW/analytics.js',
    'HTW/zenhelp.js',
  );
  if( (isset($assets['style_version']) && $assets['style_version'] == 2) )
  {
    $base_scripts[] = 'bootstrap/bootstrap.min.js';
    $base_scripts[] = 'respond.min.js';
  }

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

