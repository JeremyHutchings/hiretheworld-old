<?
class Tasks extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('designtourney');
		$this->load->helper('date');	
		$this->load->helper('email');	
	}

  function contestEnded()
  {
    $this->load->model('project','project',true);
    $this->load->model('dt_user','user',true);
    $start_time = date( 'Y-m-d H:i:s', strtotime('-1 hour') );
    $end_time = date( 'Y-m-d H:i:s');
    $projects = $this->project->get( array('status'=>project::$_STATUS['Open']) );
    foreach( $projects as $project )
    {
      $this->project->clear();
      $this->project = $this->project->load($project);
      if( $this->project->ended() )
      {
        $this->project->status = project::$_STATUS['Wrap Up'];
        $this->project->save();
        $this->load->model('notification','notification',true);
        $this->notification->contestEnded($this->project);
      }
    }
  }
  	
	function projectsStartedLastDay($start = 0,$count = NULL)
	{
    $day = date('N');
		$this->load->model('project','project',true);
		$this->load->model('dt_user','user',true);
    if( is_numeric($count) )
      $this->user->db->limit($count,$start);
    $users = $this->user->db
      ->select('users.*')
      ->join('users_types','users_types.user_id = users.id')
      ->where( array('users_types.type'=>htw_user::$_USER_TYPES['Provider']) )
      ->where('users.notifications LIKE \'%37_'.$day.'%\'')
      ->order_by('users.id','asc')
      ->get('users')
      ->result();
    $user_count = 0;
		foreach($users as $user)
		{
      $this->user->clear();
      $this->user->load($user);
      $data['user'] = $this->user;
      $data['projects'] = $this->project->get( array('start_date >='=>$this->user->lastNotified(),'ADDDATE(dt_projects.start_date,dt_projects.length) >'=>date('Y-m-d H:i:s')), array('end_date'=>'asc') );
      $data['projectObject'] = $this->project;
      $data['view'] = 'emails/new-projects';
      $data['subject'] = 'HiretheWorld Has New Design Contests';
      if( count($data['projects']) > 0 )
      {
        sendEmail($data, false);
        $user_count++;
      }
		}
    $data['user_count'] = $user_count;
    $this->user->clear;
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/new-projects-sent';
    $data['subject'] = 'Cron Complete';
    sendEmail($data,false);
	}

  function auto_reminder()
  {
    $this->load->helper('email');
    $this->load->model('project','project',true);
    $twelve_hours_ago = date('Y-m-d H:i:s', strtotime('-12 hours'));
    $twenty_four_hours_ago = date('Y-m-d H:i:s', strtotime('-24 hours'));
    $projects = $this->project->get( array('start_date IS NULL'=>NULL,'status'=>project::$_STATUS['Draft'],'saved >='=>$twenty_four_hours_ago,'saved <'=>$twelve_hours_ago) );

    foreach( $projects as $project )
    {
      $this->project->load( $project );
      $data['user'] = $this->project->owner();
      $data['project'] = $this->project;
      $data['view'] = 'emails/draft-reminder';
      $data['subject'] = 'Draft Project Reminder';
      sendEmail($data);
      echo 'Email sent to '.$this->project->owner()->user_name.'<br />';
    }
  }
}
?>
