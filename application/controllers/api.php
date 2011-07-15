<?php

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
      Email={$this->auth_user->email_address}";
    }
  }

  function avatar($username)
  {
		$this->user->readFromUsername($username);
		echo $this->user->avatar();
  }
	
	function upload($file, $bucket='forum-files')
	{
		$this->load->library('s3');
		$this->load->helper('file');
		$contents = file_get_contents(HTW.'forum/uploads/'.$file);
		$this->s3->putObject($file, $contents, $bucket, 'authenticated-read', get_mime_by_extension(HTW.'forum/'.$file), NULL, true);
		$link = $this->get_link($bucket, $file);
		echo $link;
	}
	
	function get_link($folder, $file)
	{
		$this->load->helper('s3_auth');
		echo get_link($this->config->item('container_bucket'), $folder.'/'.$file);
	}

  public function generateTestTicket($testId)
  {
    $this->load->library('encrypt');
    
    $this->encrypt->set_cipher(MCRYPT_BLOWFISH);
    $key = '3434333334343333';
    $parentId = '919851';
    
    $returnURL = 'localhost';
    $message = 'a'.$parentId.','.$this->auth_user->id.','.$testId.','.urlencode($returnURL).','.strtotime('now');
    
    $data = array(
      'parentId' => $parentId,
      'ticket' => 'a'.urlencode(base64_encode(rtrim($this->encrypt->encode($message, $key),"\0")))
    );
    
    $this->load->view('expert/test-list',$data);
  }
	
}