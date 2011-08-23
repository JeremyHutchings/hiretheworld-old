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
    $this->load->model( 'htw_user', 'user', true );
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
    $this->user->readFromUsername($username);
    echo $this->user->avatar();
  }

  function upload()
  {
    $data['link'] = false;
    if ( count($_FILES) and isset($_FILES['thing']) and $_FILES['thing']['size'] > 0 )
    {
      $config['upload_path'] = './application/tmp/';
      $config['allowed_types'] = '*';
      $config['encrypt_name'] = true;
      $this->load->library('upload');
      $this->upload->initialize($config);
      $this->upload->do_upload('thing');
      $file = $this->upload->data();
      $this->load->library('s3');
      $this->load->helper('file');
      $contents = file_get_contents($file['full_path']);
      $ext = get_mime_by_extension($file['full_path']);
      $file_name = strtolower( $file['file_name'] );
      $this->s3->putObject($file_name, $contents, 'static', 'public-read', $ext, null, true);
      unlink($file['full_path']);
      $this->load->helper('s3_auth');
      $container = $this->config->item('container_bucket');
      $data['link'] = get_link($container, 'static/'.$file_name, false);
    }
    $this->load->helper('form');
    $this->load->view('api/upload', $data);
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
