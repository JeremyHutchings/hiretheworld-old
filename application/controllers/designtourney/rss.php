<?
/**
 * Rss 
 * 
 * @uses CI_Controller
 * @package Designtourney
 */

class Rss extends CI_Controller {

	function Rss()
	{
		parent::__construct();	
    $this->config->setSite('designtourney');
		$this->load->helper(array( 'xml' ));
  }
	
	function index()
	{
		$this->projects();
	}
	
	function projects()
	{
		$this->load->model('project', 'project', true);
		$data['projects'] = $this->project->active(array('end_date'=>'asc'));
		
		$data['encoding'] = 'utf-8';
        $data['feed_name'] = 'Designtourney.com Projects';
        $data['feed_url'] = 'http://www.designtourney.com/rss/projects';
        $data['page_description'] = 'Active projects on Designtourney.com';
        $data['page_language'] = 'en-ca';
        $data['creator_email'] = 'Support(at)designtourney.com';    
		$data['projectObject'] = $this->project;
        header("Content-Type: application/rss+xml");
		$this->load->view('rss/projects', $data);
	}
	
	
}
?>
