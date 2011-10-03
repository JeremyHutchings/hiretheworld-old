<?
/**
 * Rss 
 * 
 * @uses CI_Controller
 * @package Designtourney
 */

class Rss extends CI_Controller {

	function __construct()
	{
		parent::__construct();
    $this->load->helper(array( 'xml' ));
  }
	
	function index()
	{
		$this->projects();
	}
	
	function projects($site = 'designtourney') // set to designtourney or idea-contest for the different types; the filtering is done in the view
	{
		$this->load->model('project');
		$data['projects'] = $this->project->active(array('end_date'=>'asc'));
		
		$data['encoding'] = 'utf-8';
        $data['feed_name'] = 'HiretheWorld.com Contests';
        $data['feed_url'] = 'http://www.hiretheworld.com/rss/projects';
        $data['page_description'] = 'Active contests on HiretheWorld.com';
        $data['page_language'] = 'en-ca';
        $data['creator_email'] = 'Support(at)hiretheworld.com';    
        $data['site'] = $site;
		$data['projectObject'] = $this->project;
        header("Content-Type: application/rss+xml");
		$this->load->view('rss/projects', $data);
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
