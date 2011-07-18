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
    $this->load->helper('expert_rating');

    $returnURL = site_url('api/response');

    // partner id isn't needed here anymore (except for debug view)
    $data = $this->config->item('expert_rating');
    $partner_id = $data['partner_id'];

    $data = array(
      'partnerId' => $partner_id,
      'ticket' => expert_rating_encode($this->auth_user->id, $testId, $returnURL)
    );

    $this->load->view('expert/test-list',$data);
  }

  function response()
  {
    header ("Content-Type:text/xml");
    echo '<response><info success="1" transcript_id="34234223" /></response>';
    exit;
  }
}
