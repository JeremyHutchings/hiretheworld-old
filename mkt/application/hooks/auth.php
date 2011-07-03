<?php

// automatically load the history library before the
// controller action is executed and then automatically
// push the page into the history cache after the action
// has executed.

function load_user() {
    $ci = & get_instance();
    if( APPNAME == 'DT' )
      $ci->load->model('dt_user','auth_user',true);
    if( APPNAME == 'IT' )
      $ci->load->model('it_user','auth_user',true);
    elseif( APPNAME == 'FR' )
      $ci->load->model('fr_user','auth_user',true);
    elseif( APPNAME == 'VT' )
      $ci->load->model('vt_user','auth_user',true);
    else
      $ci->load->model('htw_user','auth_user',true);
	if( $id = $ci->session->userdata('auth_user_id') )
  {
		$ci->auth_user->read( $ci->session->userdata('auth_user_id') );
    $ci->auth_user->last_active = date('Y-m-d H:i:s');
    $ci->auth_user->save();
  }
}

?>
