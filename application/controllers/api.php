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

  function session_data()
  {
    if( $this->auth_user->loggedIn() )
    {
      echo "UniqueID={$this->auth_user->id}
      Name={$this->auth_user->user_name}
      Email={$this->auth_user->email_address}
      Access={$this->auth_user->forum_flag}";
    }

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
