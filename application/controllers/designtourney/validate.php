<?
class Validate extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('designtourney');
	}
  
  function promoCode()
  {
    $code = $this->input->get('promo_code'); 
    $data['status'] = false;
	  if( trim($code) != '' )
    {
      if( $this->db->where('code',$code)->where('expiry >=',$now)->get('promo_codes')->num_rows() == 1 )
        $data['status'] = true;
    }
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response',$data);
  }

  function zipFile()
  {
    $file = $this->input->get('file');
    $file = explode('.',$file);
    if( strtolower( end($file) ) == 'zip' )
      $data['data'] = true;
    else
      $data['data'] = false;
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response',$data);
     
  }

}
  
?>
