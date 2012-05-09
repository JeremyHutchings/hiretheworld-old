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

/**
 * mechinism for automatically verifying emails
 *
 * Function checks if the 'em' and 'ce' fields are available
 * in the query string.  If so, it uses these fields to try and
 * auto-verify the active user's email.  It then redirects to the
 * same page without the query string.
 *
 * @param void
 * @return string
 */
function verifyUserEmail()
{
  $ci = & get_instance();

  if ($ci->input->get('em') && $ci->input->get('ce'))
  {
    if ($ci->input->get('em') === md5($ci->auth_user->email_address) && !$ci->auth_user->confirmed)
    {
      $array = array(md5($ci->auth_user->user_name), $ci->auth_user->id);
      $data = implode('.', $array);
      $ci->auth_user->activate($data);
    }

    $url = $ci->input->server('PHP_SELF');  //get url without query string
    $redir = substr($url, 10, strlen($url) - 10);  //get rid of index.php on front of address
    redirect($redir);

  }
}
