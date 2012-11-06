<?php
function load_user()
{
  $ci = &get_instance();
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
    // but we're looking into someone else's account, then do not update
    // the auth_users' last_active date.  Also don't update the last
    // active date if this is an ajax request.
    if ((!$ci->auth_user->isHacked()) && (!$ci->input->is_ajax_request()))
    {
      $ci->auth_user->recordActivity();
    }

    // Check if the user is not banned
    if ((!$ci->auth_user->isHacked()) && $ci->auth_user->banned)
    {
      redirect('/users/logout');
      return;
    }

  }

}

/**
 * mechanism for automatically verifying emails
 *
 * Function checks if the 'em' and 'ce' fields are available
 * in the query string.  If so, it uses these fields to try and
 * auto-verify the active user's email.
 *
 * @param void
 * @return void
 */
function verifyUserEmail()
{
  $ci = &get_instance();
  $get = $ci->input->get('em');
  $sess = $ci->session->userdata('em');

  if ($ci->auth_user->exists())
  {
    $em = "";

    if (!empty($get))
    {
      $em = $get;
    }
    elseif (!empty($sess))
    {
      $em = $sess;
      $ci->session->unset_userdata('em');
    }

    if (!$ci->auth_user->confirmed && $em === substr(hash_hmac('md5', $ci->auth_user->email_address, 'HireTheWorld'), 0, 6))
    {
      $array = array(md5($ci->auth_user->user_name), $ci->auth_user->id);
      $data = implode('.', $array);
      $ci->auth_user->activate($data);
    }
  }

  elseif (!empty($get))
  {
    $ci->session->set_userdata('em', $get);
  }
}

function checkCouponCode()
{
  $ci = &get_instance();
  global $coupon_check;

  if ($coupon_check)
  {
    $query_string = $_SERVER['QUERY_STRING'];
    $res_array = array();
    parse_str($query_string, $res_array);
    unset( $res_array['coupon'] );
    $query_string = http_build_query($res_array);
    $ci->session->set_flashdata('coupon_applied', true);

    if( empty($query_string) )
      redirect( current_url() );
    else
      redirect( current_url().'?'.$query_string );
    return;
  }
  elseif( $ci->session->flashdata('coupon_applied') )
  {
    $ci->load->model('promocode');
    $coupon_code = $ci->input->cookie('coupon');
    $ci->promocode->readByCode( $coupon_code );
    if( $ci->promocode->exists() && !$ci->promocode->expired() )
      $ci->session->set_usermsg(2, 'Success!  Your coupon code has been activated!  Your discount will be applied at checkout.');
  }
}
