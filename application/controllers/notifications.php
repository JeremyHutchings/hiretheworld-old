<?php
/**
 * the notification controller
 *
 * Manages user's subscription for system notifications
 *
 * @package HTW
 * @subpackage notifications
 */
class Notifications extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper( array('form', 's3_auth') );
    $this->load->library('form_validation');
    $this->load->model('notification', 'notification', true);
  }

  protected function checkLogged($errorMsg)
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, $errorMsg);
      redirect('users/login');
      exit;
    }
  }

  function index()
  {
    $this->inbox();
  }

  protected function showList($tab, $pageName, $errorMsg)
  {
    $this->checkLogged($errorMsg);

    $data['notifications'] = $this->notification->$tab( $this->auth_user );
    $data['user']       = $this->auth_user;

    $data['filter_tab'] = $tab;
    $data['view']       = 'notifications/list';
    $data['view_tab']   = "notifications/$tab";
    $data['page_title'] = "Notifications".(($pageName)?" &raquo; $pageName":"");
    $data['page_description'] = '';
    $data['sidebar']    = '';
    $data['assets']     = get_assets('notifications/index');

    $this->load->view('includes/main', $data);
  }

  public function inbox()
  {
    $this->showList('inbox', '', 'Please log in to view your notifications.');
  }

  public function trash()
  {
    $this->showList('trash', 'Trash', 'Please log in to view your notifications.');
  }

  public function showUnread($number = 3)
  {
    $data['notifications']   = $this->notification->inbox($this->auth_user, $number);
    $data['page_title'] = 'Notifications (see all)';
    $this->load->view('notifications/top-list', $data);
  }
 
  public function delete($id, $view = "notifications")
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before deleting your notifications.');
      redirect('users/login');
    }
    $this->notification->read($id);
    $this->notification->deleted = 1;
    $this->notification->save();
    $this->session->set_usermsg(2, 'Your notification(s) have been deleted.');

    redirect($view);
  }

  function read($id)
  {
    $this->checkLogged('Please log in to view your notifications.');
    $this->load->model('notification', 'notification', true);
    $this->notification->read($id);

    // If we're not accessing the user's account through
    // the admin panel, mark the notification as read 
    if( !$this->auth_user->isHacked() )
    {
      $this->notification->read = 1;
      $this->notification->sticky = 0;
      $this->notification->save();
    }
    redirect($this->notification->link());
  }

  public function settings()
  {
    $this->checkLogged('Please log in to change your notifications settings.');

    $this->load->library( array('facebook', 'tweet') );
    $this->auth_user->notifications = $this->auth_user->notifications;
    var_dump($this->input->get());
    exit;
    if( $this->input->get('twitter_logout') )
    {
      $this->tweet->logout();
      $this->auth_user->removeToken('twitter_oauth');
      $this->auth_user->removeToken('twitter_secret');
      $this->session->set_usermsg(2, 'You have successfully disconnected your Twitter account from your HiretheWorld account.');
    }
    if( $this->input->get('facebook_logout') )
    {
      $this->facebook->logout();
      $this->auth_user->removeToken('facebook');
      $this->session->set_usermsg(2, 'You have successfully disconnected your Facebook account from your HiretheWorld account.');
    }
    if( $this->tweet->logged_in() )
    {
      $this->auth_user->saveToken( $this->tweet->oauth_token(), 'twitter_oauth' );
      $this->auth_user->saveToken( $this->tweet->oauth_secret(), 'twitter_secret' );
      $this->session->set_usermsg(2, 'You have successfully connected your HiretheWorld account with your Twitter account.');
    }
    if( $this->facebook->logged_in() )
    {
      $this->auth_user->saveToken( $this->facebook->access_token(), 'facebook' );
      $this->session->set_usermsg(2, 'You have successfully connected your HiretheWorld account with your Facebook account.');
    }
    $data['user'] = $this->auth_user;
    $data['notifications'] = array();
    foreach (notification::$_GROUPS as $code => $name)
      $data['notifications'][$code] = array('name' => $name, 'content' => array());
    foreach (notification::$_NOTIFICATIONS as $code => $cur)
    {
      if (!array_key_exists('email', $cur) or (key_exists('email_forced', $cur) and $cur['email_forced'])) continue;
      $data['notifications'][$cur['code']]['content'][$code] = $cur;
    }

    $data['filter_tab'] = 'settings';
    $data['view']       = 'notifications/list';
    $data['view_tab']   = 'notifications/settings';
    $data['page_title'] = 'Notifications Settings';
    $data['page_description'] = '';
    $data['sidebar'] = '';
    $data['assets']     = get_assets('notifications/settings');

    $this->load->view('includes/main', $data);
  }

  public function saveSettings()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('htw_user', 'htw_user', true);
      $this->htw_user->read( $this->auth_user->id );
      $this->htw_user->notifications = '';

      //keep in mind for now we only have one newsletter
      if( $this->input->post('notifications') and in_array ( '55', $this->input->post('notifications') ) )
      {
        if ( !$this->auth_user->prefers('55') )
        {
          $this->load->library('MCAPI');
          $listID = htw_user::$_MAILING_LIST_ID['htw'];
          $emailAddr = $this->input->post('email_addr');
          $this->mcapi->listSubscribe( $listID, $emailAddr, $mergevars, 'html', false );
        }
      }
      else
      {
        if ( $this->auth_user->prefers('55') )
        {
          $this->load->library('MCAPI');
          $listID = htw_user::$_MAILING_LIST_ID['htw'];
          $emailAddr = $this->input->post('email_addr');
          $this->mcapi->listUnsubscribe( $listID, $emailAddr );
        }
      }

      if( $this->input->post('notifications') )
        foreach ($this->input->post('notifications') as $notification)
          $this->htw_user->notifications .= $notification.'|';

      $this->htw_user->saveNotifications();
      $this->session->set_usermsg(2, 'Your notifications settings have been saved.');
      redirect('notifications/settings');
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before modifying your notifications.');
      redirect('users/login');
    }
  }
}
?>
