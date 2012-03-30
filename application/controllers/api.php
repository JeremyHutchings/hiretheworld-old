<?php
/**
 * the API controller
 *
 * Manages site API
 *
 * @package HTW
 * @subpackage API
 */
class Api extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
  }

/* DO NOT REFORMAT text output of this function
refer to: http://vanillaforums.org/page/ProxyConnect_SSO */
  function vanillaSSO()
  {
    if( $this->auth_user->loggedIn() ) {
    $data['data'] = 'UniqueID='.$this->auth_user->id.'
Name='.$this->auth_user->user_name.'
Email='.$this->auth_user->email_address;
    }
    else {
      $data['data'] = '';
    }
    $this->load->view('ajax-response', $data);
  }

  /**
   * Sets a user message into session data.
   *
   * $data is a json-encoded object with two members:
   * - code
   * - str
   */
  function set_usermsg($code, $msg)
  {
    $code = intval($code);
    $msg = urldecode($msg);
    $this->session->set_usermsg($code, $msg);
  }

  function avatar($username, $size = 120)
  {
    $this->load->model( 'htw_user', 'user', true );
    $this->user->readFromUsername($username);
    return $this->user->avatar($size);
  }

  function get_link($folder, $file)
  {
    $this->load->helper('s3_auth');
    echo get_link($this->config->item('container_bucket'), $folder.'/'.$file);
  }

  function get_mini_profile($username = null)
  {
    if(empty($username))
      return;
    $this->load->model( 'htw_user', 'user', true );
    $this->user->readFromUsername($username);
    if(empty($this->user->user_name))
      return;
    echo $this->user->getMiniProfile();
  }

  function get_project_posting($job_id)
  {
    if(empty($job_id))
      return;
    $this->load->model( 'job', 'job', true );
    $this->job->read($job_id);
    if(empty($this->job->title))
      return;
    echo $this->job->getPosting();
  }
}
