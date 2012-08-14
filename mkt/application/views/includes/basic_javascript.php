<script type="text/javascript">var switchTo5x=false;</script>
<?
  $base_scripts = array('jquery/jquery.js','jquery/ui.js','jquery/dialog.js','jquery/dropdown.js','users/login.js','HTW/main.js');
  $scripts = array_merge($base_scripts,$assets['scripts']);
  if( ENVIRONMENT == 'production' )
  {
    foreach( $assets['external_scripts'] as $script )
      $this->carabiner->js( $script,true );
    foreach( $scripts as $script )
      $this->carabiner->js( site_url('mkt/application/scripts/'.$script,true) );
    $this->carabiner->display('js');
  }
  else
  {
    foreach( $assets['external_scripts'] as $script )
      echo '<script type="text/javascript" src="'.$script.'"></script>';
    foreach( $scripts as $script )
      echo '<script type="text/javascript" src="'.site_url('mkt/application/scripts/'.$script.'?vers='.$this->config->item('version'),true).'"></script>';
  }
?>

