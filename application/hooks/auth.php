<?php
function load_user()
{
  $ci = & get_instance();
  $site = $ci->config->getSite();
  if( $site == 2 )
  {
    $ci->load->model('dt_user', 'auth_user', true);
  }
  elseif( $site == 3 )
  {
    $ci->load->model('fr_user', 'auth_user', true);
  }
  elseif( $site == 4 )
  {
    $ci->load->model('it_user', 'auth_user', true);
  }
  elseif( $site == 5 )
  {
    $ci->load->model('vt_user', 'auth_user', true);
  }
  else
  {
    $ci->load->model('htw_user', 'auth_user', true);
  }

  if( $id = $ci->session->userdata('auth_user_id') )
  {
    $ci->auth_user->read( $ci->session->userdata('auth_user_id') );

    if(!$ci->input->is_ajax_request())
      $ci->session->add_event('Log in', array());
    // If we're logged in as Admin ( admin_id is set in the session ),
    // but we're looking into someone else's account
    // Then do not update the auth_users' last_active date.
    if( !$ci->auth_user->isHacked() )
    {
      $ci->auth_user->recordActivity();
    }

    // Check if the user is not banned
    if ((!$ci->auth_user->isHacked()) && $ci->auth_user->banned)
    {
      redirect('/users/logout/');
    }

  }
}
