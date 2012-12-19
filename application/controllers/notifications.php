<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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
    $this->load->helper( array('form', 's3_auth', 'text') );
    $this->load->library('form_validation');
    $this->load->model('notification', 'notification', true);
  }

  protected function checkLogged($errorMsg)
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, $errorMsg);
      redirect('users/login');

      // need to exit because this method is called from another method
      exit_cleanup();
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

    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy']        = $this->guy;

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

  public function showUnread($number = 3, $version = 1)
  {
    $data['notifications']   = $this->notification->inbox($this->auth_user, $number);
    $data['page_title'] = 'Notifications (see all)';
    switch ($version) {
      case 2:
        $this->load->view('notifications/top-list-2', $data);
      break;
      default:
        $this->load->view('notifications/top-list', $data);
      break;
    }
  }

  public function delete($id, $view = "notifications")
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before deleting your notifications.');
      redirect('users/login');
      return;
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

}
