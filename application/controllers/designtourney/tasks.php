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
      if( $this->user->isProvider() )
      {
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
		}
    $data['processed_objects'] = $processed_objects;
    $this->user->clear();
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'New Projects Cron Complete';
    sendEmail($data, false);
	}
}
?>
