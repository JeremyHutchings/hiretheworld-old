<?php
/**
 * Scripts 
 * 
 * @uses CI_Controller
 * @package Viral-Contests
 */
class Scripts extends CI_Controller
{
	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('viral_contests');
	}
  
  function getYoutubeCreds()
  {
    $tokens = $this->config->item('youtube_tokens');
    $params['key'] = $tokens['consumer_key'];
    $params['secret'] = $tokens['consumer_key_secret'];
    $this->load->library('google_oauth', $params); 
    $service_url = $this->google_oauth->get_request_token(site_url("viral-contests/scripts/printYoutubeCreds"));
    redirect($service_url); 
  }

  function printYoutubeCreds()
  {
    $tokens = $this->config->item('youtube_tokens');
    $params['key'] = $tokens['consumer_key'];
    $params['secret'] = $tokens['consumer_key_secret'];
    $this->load->library('google_oauth', $params);
    $oauth = $this->google_oauth->get_access_token();  
    var_dump($oauth);
  }

  function shortUrls()
  {
    $urls = $this->db->get('vt_entries_urls')->result();
    foreach( $urls as $url )
    {
      $short_url = shorten( $url->url );
      $this->db->update('vt_entries_urls',array('short_url'=>$short_url),array('id'=>$url->id)); 
    }
  }
  
  function killContest($id)
  {
    $this->load->model('vt_contest', 'contest', true);
    $this->contest->read($id);
    echo '<pre>';
    var_dump($this->contest);
    echo '</pre>';
  }
<<<<<<< Updated upstream
}
=======
}
>>>>>>> Stashed changes
