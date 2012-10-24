<?
/**
 * Validate
 *
 * @uses CI_Controller
 * @package Idea-Contests
 */
class Validate extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('idea_contests');
  }

  function referralCode()
  {
    $code = $this->input->get('referral_code');
    if( trim($code) != '' )
    {
      $last_year = dbdate(strtotime('-1 Year'));
      $this->db->select('COUNT(id) AS return_value')->where('code', $code)->where('start_date >=', $last_year);
      $result = $this->db->get('users_codes')->row();
      if( $result->return_value == 1 )
        $data = true;
      else
        $data = false;
    }
    else
      $data = false;

    view_json_response($data);
  }

  function zipFile()
  {
    $file = $this->input->get('file');
    $file = explode('.', $file);
    if( strtolower( end($file) ) == 'zip' )
      $data = true;
    else
      $data = false;

    view_json_response($data);
  }

}
