<script type="text/javascript">var switchTo5x=false;</script>
<?
  $base_scripts = array(
    'jquery/jquery.js',
    'jquery/ui.js',
    'jquery/dialog.js',
    'jquery/validate.js',
    'jquery/qtip.js',
    'jquery/dropdown.js',
    'jquery/fallr.js',
    'jquery/form.js',
    'jquery/autoresize.js',
    'HTW/main.js',
    'HTW/validate.js'
  );
  $scripts = array_merge($base_scripts,$assets['scripts']);
  if( ENVIRONMENT == 'production' || ENVIRONMENT == 'development' )
  {
    foreach( $assets['external_scripts'] as $script )
      $this->carabiner->js( $script,true );
    foreach( $scripts as $script )
      $this->carabiner->js( site_url('application/scripts/'.$script,true) );
    $this->carabiner->display('js');
  }
  else
  {
    foreach( $assets['external_scripts'] as $script )
      echo '<script type="text/javascript" src="'.$script.'"></script>';
    foreach( $scripts as $script )
      echo '<script type="text/javascript" src="'.site_url('application/scripts/'.$script.'?vers='.$this->config->item('version'),true).'"></script>';
  }
?>

