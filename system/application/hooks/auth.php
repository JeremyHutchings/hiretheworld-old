<?php
function load_user()
{
  $ci = & get_instance();
  $site = $ci->config->getSite();
  if( $site == 2 )
  {
    if (!defined('APPNAME')) define('APPNAME', 'DT');
    $ci->load->model('dt_user','auth_user',true);
  }
  elseif( $site == 3 )
  {
    if (!defined('APPNAME')) define('APPNAME', 'FR');
    $ci->load->model('fr_user','auth_user',true);
  }
  elseif( $site == 4 )
  {
    if (!defined('APPNAME')) define('APPNAME', 'IT');
    $ci->load->model('it_user','auth_user',true);
  }
  elseif( $site == 5 )
  {
    if (!defined('APPNAME')) define('APPNAME', 'VT');
    $ci->load->model('vt_user','auth_user',true);
  }
  else
  {
    if (!defined('APPNAME')) define('APPNAME', 'HTW');
    $ci->load->model('htw_user','auth_user',true);
  }

	if( $id = $ci->session->userdata('auth_user_id') )
  {
		$ci->auth_user->read( $ci->session->userdata('auth_user_id') );
    $ci->auth_user->last_active = date('Y-m-d H:i:s');
    $ci->auth_user->save();
  }
}

?>
