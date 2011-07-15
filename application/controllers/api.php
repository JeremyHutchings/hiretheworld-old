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
      'ticket' => 'a'.urlencode(base64_encode($this->encrypt->encode($message, $key)))
    );
    $data['ticket'] = 'aXoYV8ljHIcnN0fz0YbuciD1yUEzz0555DkrAspZ63Ryky/lW+ZNufDPLf6smMiC1cUtp1+Cr2yLLORNa5SKoNp3OySKLlNJH';

    $test = 'XoYV8ljHIcnN0fz0YbuciD1yUEzz0555DkrAspZ63Ryky/lW+ZNufDPLf6smMiC1cUtp1+Cr2yLLORNa5SKoNp3OySKLlNJH';
    echo "<pre>";
    echo "$test\n";
//    $test = urldecode($test);
//    echo "$test\n";
    $test = base64_decode($test);
    echo "$test\n";

$mode = 'ecb';
$data = $test;
$key = hex2bin($key);
//$key = bin2hex($key);
    $init_size = mcrypt_get_iv_size(MCRYPT_BLOWFISH, $mode);
//    $init_vect = substr($data, 0, $init_size);
//    $data = substr($data, $init_size);
//    $test = rtrim(mcrypt_decrypt(MCRYPT_BLOWFISH, $key, $data, $mode, $init_vect), "\0");
    $test = rtrim(mcrypt_decrypt(MCRYPT_BLOWFISH, $key, $data, $mode), "\0");
    echo "$test\n";
    echo "!!$key!!\n";
exit();


    $this->load->view('expert/test-list',$data);
  }

}

/*
  * hex2bin
  * Convert a hex-string to binary-string (the way back from bin2hex)
  */
function hex2bin($h)
  {
    if (!is_string($h)) return null;
    $r='';
    for ($a=0; $a<strlen($h); $a+=2) {
        $r.=chr(hexdec($h{$a}.$h{($a+1)}));
     }
    return $r;
  }
