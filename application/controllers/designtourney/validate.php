<?
/**
 * Validate 
 * 
 * @uses CI_Controller
 * @package Designtourney
 */
class Validate extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('designtourney');
	}
  
  function promoCode()
  {
    $this->load->model('promocode');
    $code = $this->input->get('promo_code'); 
    $data['data'] = false;
	  if( trim($code) != '' )
    {
      $now = date('Y-m-d H:i:s');
      if( $this->db->where('code', $code)->where('expiry >=', $now)->where('type', promocode::$_TYPES['percentage'])->get('promo_codes')->num_rows() == 1 )
        $data['data'] = true;
    }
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
