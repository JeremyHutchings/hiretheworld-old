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
      $last_year = date('Y-m-d', strtotime('-1 Year'));
			$query = " SELECT count(id) as return_value FROM users_codes WHERE code = '".$code."' AND start_date >= '".$last_year."'";
			$result = $this->db->query($query)->row();
			if( $result->return_value == 1 )
				$data['data'] = true;
      else
        $data['data'] = false;
		}
    else
      $data['data'] = false;
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  function zipFile()
  {
    $file = $this->input->get('file');
    $file = explode('.', $file);
    if( strtolower( end($file) ) == 'zip' )
      $data['data'] = true;
    else
      $data['data'] = false;
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
     
  }

}
  
?>
