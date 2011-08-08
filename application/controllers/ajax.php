<?
/**
 * the AJAX controller
 *
 * Manages ajax requests (?)
 *
 * @package HTW
 */
class Ajax extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('hiretheworld');
	}
  
  function withdrawalFee($type = null)
  {
    if( isset($type) )
    {
      $this->load->model('withdrawal', 'withdrawal', true);
      $data['data'] = $this->withdrawal->fee($type); 
    }
    else
      $data['data'] = json_encode(false);
    $this->load->view('ajax-response', $data);
  }

  function recipients($type=null)
  {
    if( isset($type) )
    {
      $this->load->model('withdrawalmethod', 'withdrawalMethod', true);
      $result = $this->auth_user->withdrawalMethods($type);
      foreach($result as &$withdrawalMethod)
      {
        $this->withdrawalMethod->load($withdrawalMethod);
        $withdrawalMethod->credentials = $this->withdrawalMethod->credentials();
      }
      $data['data'] = json_encode($result);
    }
    else
      $data['data'] = json_encode(false);
    $this->load->view('ajax-response', $data);
  }

  function provinces($country_code)
  {
    $this->load->model('province', 'province', true);
    if( is_numeric( $country_code ) )
      $data['data'] = json_encode( $this->province->getByCountryId($country_code) );
    else
      $data['data'] = json_encode( $this->province->getByCountryCode($country_code) );
    $this->load->view('ajax-response', $data);
  }

  function featuredEntries($start, $end, $ajax = true)
	{
    $this->load->model('entry', 'entry', true);
    $this->load->helper('s3_auth');
		if( $ajax )
    {
			$container = $this->config->item('container_bucket');
      $entries = $this->entry->featured($start, $end);
      $featured_entries = array();
      foreach($entries as $entry)
      {
        $this->entry = $this->entry->load($entry);
        $bucket = $this->entry->project()->thumbsBucket();
				$rel = get_link($container, $bucket.'/'.$this->entry->name());
        $featured_entry = new stdClass(); 
        $featured_entry->link = HTW.'designtourney/project/'.url_title($this->entry->project()->name).'/entries/'.$this->entry->project()->id;
        $featured_entry->image = $rel;
        $featured_entry->num_entries = $this->entry->project()->numberOfEntries();
        $featured_entry->project_name = $this->entry->project()->name;
        array_push($featured_entries, $featured_entry);
      }
      $data['data'] = json_encode($featured_entries);
      $this->load->view('ajax-response', $data);
    }
	}
  function mailChimpSubscribe()
  {
    $this->load->library('MCAPI');
    $listID = htw_user::$_MAILING_LIST_ID['htw'];
    $email_address = $this->input->post('MERGE0');
    
    $this->mcapi->listSubscribe( $listID, $email_address, array( 'SOURCELOC' => $this->input->post('SOURCELOC') ), true);
    
    if ( $this->mcapi->errorCode )
      $data['response'] = false;
     else
      $data['response'] = true;
     $data['data'] = json_encode($data);
     
     $this->output->set_header('Access-Control-Allow-Origin: *');
     $this->output->set_header('Access-Control-Allow-Methods: POST');
     $this->output->set_header('Access-Control-Allow-Headers: X-Requested-With');

     $this->load->view('ajax-response', $data);
  }
}	
?>
