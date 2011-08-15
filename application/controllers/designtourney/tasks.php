<?
/**
 * Tasks 
 * 
 * @uses CI_Controller
 * @package Designtourney
 */
class Tasks extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('designtourney');	
		$this->load->helper('email');	
	}

  function contestEnded( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('project', 'project', true);
    $this->load->model('dt_user', 'user', true);
    $start_time = date( 'Y-m-d H:i:s', strtotime('-1 hour') );
    $end_time = date( 'Y-m-d H:i:s');
    $projects = $this->project->get( array('status'=>project::$_STATUS['Open']) );
    $processed_objects = 0;
    foreach( $projects as $project )
    {
      $this->project->clear();
      $this->project = $this->project->load($project);
      if( $this->project->ended() and $this->project->isType('dt_project') )
      {
        $this->project->status = project::$_STATUS['Wrap Up'];
        $this->project->save();
        $this->load->model('notification', 'notification', true);
        $this->notification->contestEnded($this->project);
        $processed_objects++;
      }
    }
    $data['processed_objects'] = $processed_objects;
    $this->user->clear();
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Contest Ended Cron Complete';
    sendEmail($data, false);
  }
  	
	function projectsStartedLastDay($verification = null)
	{
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $day = date('N');
		$this->load->model('project', 'project', true);
		$this->load->model('dt_user', 'user', true);
    if( is_numeric($count) )
      $this->user->db->limit($count, $start);
    $users = $this->user->db
      ->select('users.*')
      ->join('users_types', 'users_types.user_id = users.id')
      ->where( array('users_types.type'=>htw_user::$_USER_TYPES['Provider']) )
      ->where('users.notifications LIKE \'%37_'.$day.'%\'')
      ->order_by('users.id', 'asc')
      ->get('users')
      ->result();
    $processed_objects = 0;
		foreach($users as $user)
		{
      $this->user->clear();
      $this->user->load($user);
      $data['user'] = $this->user;
      $data['projects'] = $this->user->newProjects();
      $data['projectObject'] = $this->project;
      $data['view'] = 'emails/new-projects';
      $data['subject'] = 'HiretheWorld Has New Design Contests';
      if( count($data['projects']) > 0 )
      {
        sendEmail($data, false);
        $processed_objects++;
      }
		}
    $data['processed_objects'] = $processed_objects;
    $this->user->clear();
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'New Projects Cron Complete';
    sendEmail($data, false);
	}

  function auto_reminder($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('htw_user', 'user', true);
    $this->load->model('project', 'project', true);
    $twelve_hours_ago = date('Y-m-d H:i:s', strtotime('-12 hours'));
    $twenty_four_hours_ago = date('Y-m-d H:i:s', strtotime('-24 hours'));
    $projects = $this->project->get( array('start_date IS null'=>null, 'status'=>project::$_STATUS['Draft'], 'saved >='=>$twenty_four_hours_ago, 'saved <'=>$twelve_hours_ago) );

    $processed_objects = 0;

    foreach( $projects as $project )
    {
      $this->project->load( $project );
      $data['user'] = $this->project->owner();
      $data['project'] = $this->project;
      $data['view'] = 'emails/draft-reminder';
      $data['subject'] = 'Your contest is almost ready!';
      sendEmail($data, false);
      $processed_objects++;
    }
    $data['processed_objects'] = $processed_objects;
    $this->user->clear();
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Auto Reminder Cron Complete';
    sendEmail($data, false);
  }
}
?>
