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

  function avatar($username)
  {
    $this->load->model( 'htw_user', 'user', true );
    $this->user->readFromUsername($username);
    echo $this->user->avatar();
  }

  function getFile($fileName)
  {
    $this->load->model( 'htw_user', 'user', true );
    $this->user->readFromUsername($username);
    echo $this->user->avatar();
  }
  
  /*function upload($file, $bucket='forum-files')
  {
    $this->load->library('s3');
    $this->load->helper('file');
    $contents = file_get_contents(HTW.'forum/uploads/'.$file);
    $this->s3->putObject($file, $contents, $bucket, 'authenticated-read', get_mime_by_extension(HTW.'forum/'.$file), null, true);
    $link = $this->get_link($bucket, $file);
    echo $link;
  }*/

  function get_link($folder, $file)
  {
    $this->load->helper('s3_auth');
    echo get_link($this->config->item('container_bucket'), $folder.'/'.$file);
  }

}
