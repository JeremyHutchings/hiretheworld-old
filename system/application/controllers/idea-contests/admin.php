<?

class Admin extends Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('idea_contests');
		$this->load->helper(array('date'));
	}
	
	function index()
	{
		if( $this->auth_user->isAdministrator() )
		{
			$data['view'] = 'admin/index';
			$data['assets'] = get_assets('admin/index');
			$data['page_title'] = 'Administrator Panel &raquo; Home';
			$data['page_description'] = '';
			$this->load->view('includes/main',$data);
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}
	}	
	
	function archived($excel = NULL, $clients = false)
	{
		if( $this->auth_user->isAdministrator() )
		{
			$this->load->model('project','project',true);
			$conditions = array('start_date !='=>'NULL');
			if( !( !$this->input->post('year') or !$this->input->post('month') or $this->input->post('all') ))
			{
				$start_date_start = firstDayOfMonth($this->input->post('month'), $this->input->post('year'));
				$start_date_end = lastDayOfMonth($this->input->post('month'), $this->input->post('year'));
				$conditions += array('start_date >='=>$start_date_start,'start_date <='=>$start_date_end);
				$data['start_date_start'] = $start_date_start;
				$data['start_date_end'] = $start_date_end;
			}	
						
			$data['projects'] = $this->project->get($conditions);
			$data['projectObject'] = $this->project;
			$data['page'] = 'archive';
			$data['header'] = $this->load->view('admin/project-header',$data,true);
			$data['main'] = $this->load->view('admin/archive',$data,true);
			$data['view'] = 'admin/projects';
			$data['assets'] = get_assets('admin/archived');
			$data['page_title'] = 'Administrator Panel &raquo; Archived Projects';
			$data['page_description'] = '';
			if( $excel and $clients )
			{
				header("Content-type: application/x-msdownload");
				header("Content-Disposition: attachment; filename=clients.xls");
				$data['data'] = $this->load->view('admin/archive-clients-excel',$data,true);
				$this->load->view('ajax-response',$data);
			}
			elseif( $excel )
			{
				header("Content-type: application/x-msdownload");
				header("Content-Disposition: attachment; filename=projects-archived.xls");
				$data['data'] = $this->load->view('admin/archive-excel',$data,true);
				$this->load->view('ajax-response',$data);
			}
			else
				$this->load->view('includes/main',$data);
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}
	}
	
	function unpaid($excel = NULL)
	{
		if( $this->auth_user->isAdministrator() )
		{
			$this->load->model('project','project',true);
			$data['projects'] = $this->project->future();
			$data['projectObject'] = $this->project;
			$data['page'] = 'unpaid';
			$data['header'] = $this->load->view('admin/project-header',$data,true);
			$data['main'] = $this->load->view('admin/unpaid',$data,true);
			$data['view'] = 'admin/projects';
			$data['assets'] = get_assets('admin/unpaid');
			$data['page_title'] = 'Administrator Panel &raquo; Unpaid Projects';
			$data['page_description'] = '';
			if( $excel )
			{
				header("Content-type: application/x-msdownload");
				header("Content-Disposition: attachment; filename=projects-unpaid.xls");
				$data['data'] = $this->load->view('admin/unpaid-data',$data,true);
				$this->load->view('ajax-response',$data);
			}
			else
				$this->load->view('includes/main',$data);
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}
	}
	function updated()
	{
	}
	
	function designers()
	{
		if( $this->auth_user->isAdministrator() )
		{
			$this->load->model('dt_user','user',true);
			$userTypes = $this->getUserTypes();
			$designers = $this->user->get( array('user_type_id'=>$userTypes['moderator']) );
			$designers = $designers + $this->user->get( array('user_type_id'=>$userTypes['designer']) );
			$data['page'] = 'designers';
			$data['designers'] = $designers;
			$data['userObject'] = $this->user;
			$data['header'] = $this->load->view('admin/user-header',$data,true);
			$data['main'] = $this->load->view('admin/designers',$data,true);
			$data['view'] = 'admin/users';
			$data['assets'] = get_assets('admin/designers');
			$data['page_title'] = 'Administrator Panel &raquo; Designers';
			$data['page_description'] = '';
			$this->load->view('includes/main',$data);
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}
	}
	
	function clients()
	{
		if( $this->auth_user->isAdministrator() )
		{
			$this->load->model('dt_user','user',true);
			$userTypes = $this->getUserTypes();
			$clients = $this->user->get( array('user_type_id'=>$userTypes['client']) );
			$data['page'] = 'clients';
			$data['clients'] = $clients;
			$data['userObject'] = $this->user;
			$data['header'] = $this->load->view('admin/user-header',$data,true);
			$data['main'] = $this->load->view('admin/clients',$data,true);
			$data['view'] = 'admin/users';
			$data['assets'] = get_assets('admin/clients');
			$data['page_title'] = 'Administrator Panel &raquo; Clients';
			$data['page_description'] = '';
			$this->load->view('includes/main',$data);
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}
	}
	
	function affiliates()
	{
		if( $this->auth_user->isAdministrator() )
		{
			$this->load->model('dt_user','user',true);
			$affiliates = $this->user->getAffiliates();
			$data['page'] = 'affiliates';
			$data['affiliates'] = $affiliates;
			$data['userObject'] = $this->user;
			$data['header'] = $this->load->view('admin/user-header',$data,true);
			$data['main'] = $this->load->view('admin/affiliates',$data,true);
			$data['view'] = 'admin/users';
			$data['assets'] = get_assets('admin/affiliates');
			$data['page_title'] = 'Administrator Panel &raquo; Affiliates';
			$data['page_description'] = '';
			$this->load->view('includes/main',$data);
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}
	}
	
	function userDetails($id)
	{
		if( $this->auth_user->isAdministrator() )
		{
			$this->load->model('dt_user','user',true);
			$this->user->read($id);
			$this->load->model('project','project');
			$data['user'] = $this->user;
			$data['project_funds'] = $this->user->getFunds(project::$_PROJECT_CHAR);
			$data['affiliate_funds'] = $this->user->getFunds(project::$_AFFILIATE_CHAR);
			$data['referral_funds'] = $this->user->getFunds(project::$_REFERRAL_CHAR);
			$data['page'] = 'affiliates';
			$data['header'] = $this->load->view('admin/user-header',$data,true);
			$data['main'] = $this->load->view('admin/user-details',$data,true);
			$data['view'] = 'admin/users';
			$data['assets'] = get_assets('admin/userDetails');
			$data['page_title'] = 'Administrator Panel &raquo; User Details &amp; Payment';
			$data['page_description'] = '';
			$this->load->view('includes/main',$data);
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}
	}
	
	function payUser($user_id,$project_id)
	{
		if( $this->auth_user->isAdministrator() )
		{
			$this->load->model('dt_user','user',true);
			$this->load->model('project','project',true);
			$this->project->read($project_id);
			$this->user->read($user_id);
			$this->user->pay($this->project);	
			$this->session->set_usermsg(2,'Payment recorded in the database. Don\'t forget to submit the actual payment in PayPal!');
			redirect('admin/userDetails/'.$this->user->id);	
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}
	}
 
  function surveys($excel = false)
  {
    if( $this->auth_user->isAdministrator() )
		{
			$this->load->model('survey','survey',true);
			$conditions = array('date !='=>'NULL');
			if( !( !$this->input->post('year') or !$this->input->post('month') or $this->input->post('all') ))
			{
				$date_start = firstDayOfMonth($this->input->post('month'), $this->input->post('year'));
				$date_end = lastDayOfMonth($this->input->post('month'), $this->input->post('year'));
				$conditions += array('date >='=>$date_start,'date <='=>$date_end);
				$data['date_start'] = $date_start;
				$data['date_end'] = $date_end;
			}	
						
			$data['surveys'] = $this->survey->get($conditions);
			$data['surveyObject'] = $this->survey;
			$data['page'] = 'survey';
			$data['header'] = $this->load->view('admin/project-header',$data,true);
			$data['main'] = $this->load->view('admin/surveys',$data,true);
			$data['view'] = 'admin/projects';
			$data['assets'] = get_assets('admin/surveys');
			$data['page_title'] = 'Administrator Panel &raquo; Client Information &amp; Feedback';
			$data['page_description'] = '';
			if( $excel )
			{
				header("Content-type: application/x-msdownload");
				header("Content-Disposition: attachment; filename=clients.xls");
				$data['data'] = $this->load->view('admin/archive-clients-excel',$data,true);
				$this->load->view('ajax-response',$data);
			}
			else
				$this->load->view('includes/main',$data);
		}
		else
		{
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect(HTW.'users/login');
		}

  }
	
	
	private function getUserTypes()
	{
		$this->load->model('userType','userType',true);
		$userTypes = $this->userType->all();
		
		foreach($userTypes as $userType)
			$temp[strtolower($userType->name)] = $userType->id;
		
		return $temp;
	}
	
}
?>
