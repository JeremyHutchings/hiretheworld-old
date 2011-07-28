<?

class Home extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('viral_contests');
	}
	
	function index($user=NULL)
	{
    redirect('viral-contests/bassano'); 
	}

  function intro($contest_name, $campaign_code=NULL)
  {
    if( $this->auth_user->loggedIn() )
      redirect('viral-contests/contests/entries/1');
    else
    {
      if( isset($campaign_code) )
      {
        $this->load->model('campaign', 'campaign', true);
        $this->campaign->readByCode($campaign_code);
        $this->session->set_userdata('campaign_id', $this->campaign->id); 
      }
      $data['campaign_code'] = $campaign_code;
      $data['view'] = 'intro/bassano';
      $data['assets'] = get_assets('home/intro');
      $data['page_title'] = '$50, 000 Viral Video Contest for Bassano Hard Soda';
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
  }

}