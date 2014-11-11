<?
  // load marketing footer
  include_once('mkt/static/includes/common_variables.php');

  $type = (($this->auth_user->hasRole('client') || !$this->auth_user->hasRole('provider')) ? 'none' : 'designer');
  if (isset($light_header_footer) && ($light_header_footer == true))
  {
    include('mkt/static/includes/footer-light.php');
  }
  elseif ( (!isset($assets['style_version']) || $assets['style_version'] == 1) )
  {
    include('mkt/static/includes/footer.php');
  }
  elseif ($assets['style_version'] == 2)
  {
    echo '<div class="container">
      <footer>
        <div class="row">';
          include('mkt/static/new-wrapper/includes/footer.php');
        echo '</div>
      </footer>
    </div>';
  }
?>
