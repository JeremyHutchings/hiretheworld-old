<?
/**
 * Rss 
 * 
 * @uses CI_Controller
 * @package Freelance
 */

class Rss extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('freelance');
    $this->load->helper(array( 'xml' ));
  }
	
	function index()
	{
		$this->jobs();
	}
	
	function jobs()
	{
		$this->load->model('job');
		$data['jobs'] = $this->job->get(array('status'=>'open', 'approved'=>'1', 'deleted'=>'0', 'private'=>'0'));
    
		$data['encoding'] = 'utf-8';
        $data['feed_name'] = 'HiretheWorld.com Freelance Jobs';
        $data['feed_url'] = 'http://www.hiretheworld.com/rss/jobs';
        $data['page_description'] = 'Active freelance jobs on HiretheWorld.com';
        $data['page_language'] = 'en-ca';
        $data['creator_email'] = 'Support(at)hiretheworld.com';    
        $data['site'] = 'freelance';
		$data['jobObject'] = $this->job;
        header("Content-Type: application/rss+xml");
		$this->load->view('rss/jobs', $data);
	}

}
?>
