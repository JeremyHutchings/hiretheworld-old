<?
    // load marketing footer
    include_once('mkt/static/includes/common_variables.php');
    $type = (($this->auth_user->hasRole('provider') && !$this->auth_user->hasRole('client')) ? 'designer' : 'none');
    if (isset($light_header_footer) && $light_header_footer == true) {
      include('mkt/static/includes/footer-light.php');
    } else {
      include('mkt/static/includes/footer.php');
    }
?>
