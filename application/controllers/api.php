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

  /**
   * Upload function: uploads a file to the static bucket on s3 
   *
   * Given a file, check to see if it exists on s3
   * if it exists, rename the file and try again
   *
   */
  function upload()
  {
    $data['link'] = false;
    if ( count($_FILES) and isset($_FILES['thing']) and $_FILES['thing']['size'] > 0 )
    {
      $config['upload_path'] = './application/tmp/';
      $config['allowed_types'] = '*';
      $this->load->library('upload');
      $this->load->library('s3');
      $this->load->helper('file');
      $this->load->helper('s3_auth');
      $this->upload->initialize($config);
      if ( !$this->upload->do_upload('thing') )
      {
        $data['link'] = 'the upload failed, might be because tmp folder doesn\'t exist';
      }
      else
      {
        $file = $this->upload->data();
        $contents = file_get_contents($file['full_path']);
        $ext = get_mime_by_extension($file['full_path']);
        $raw_name = strtolower($file['raw_name']);
        $orig_name = strtolower($file['raw_name']);
        $file_ext = $file['file_ext'];
        $count = 1;
        while (true)
        {
          // while the filename is taken on s3
          $file_info_on_s3 = $this->s3->getObjectInfo($raw_name.$file_ext, 'static');
          if ( isset($file_info_on_s3['content-length']) )
          {
            rename($file['file_path'].$raw_name.$file_ext, $file['file_path'].$orig_name.$count.$file_ext);
            $raw_name = $orig_name.$count;
            $count++;
          }
          else
          {
            $contents = file_get_contents($file['file_path'].$raw_name.$file_ext);
            $ext = get_mime_by_extension($file['file_path'].$raw_name.$file_ext);
            $this->s3->putObject($raw_name.$file_ext, $contents, 'static', 'public-read', $ext, null, true);
            unlink($file['file_path'].$raw_name.$file_ext);
            $container = $this->config->item('container_bucket');
            $data['link'] = get_link($container, 'static/'.$raw_name.$file_ext, false);
            break;
          }
        }
      }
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
