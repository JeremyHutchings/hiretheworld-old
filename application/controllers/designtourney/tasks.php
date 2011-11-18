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


  /**
   * Process subscriptions for contest upgrades
   */
  function processSubscriptions($verification = null, $user_id = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    $this->load->helper('email');
    $this->load->model(array('DT_User', 'Subscription', 'SystemLog', 'Project'));

    $number_of_users = 0;

    $user_ids = (is_null($user_id)) ? $this->Subscription->getSubscribedUsers(array(2101, 2102)) : array((int)$user_id);
    foreach ($user_ids as $user_id)
    {
      $logEntries = $this->Subscription->runPendingSubscriptions($user_id, 2, 2101); //This is the object_type and message_type for contest extension upgrade subscriptions

      foreach($logEntries as $logEntry)
      {
        // load each user individually
        $this->SystemLog->load($logEntry->data, true, true);
        $proj = $this->SystemLog->_logged_object;
        $this->DT_User->read($user_id);

        if($this->DT_User->designedFor($proj))
        {
          // emit email through paid extension email view
          $data['subject'] = 'A contest you are competing in has been extended!';
          $data['recipients'] = $this->DT_User->email_address;
          $data['reply-to'] = 'evan@hiretheworld.com';

          $data['contest_name'] = $proj->name;
          $data['extension_length'] = $Project::$_EXTENSION_LENGTH;
          $data['user'] = $this->DT_User;

          sendMassEmail('emails/batch-paid-extension', $data);
          $number_of_users++;
        }
      }

      $logEntries = $this->Subscription->runPendingSubscriptions($user_id, 2, 2102); //This is the object_type and message_type for contest prize upgrade subscriptions

      foreach($logEntries as $logEntry)
      {
        // load each user individually
        $this->SystemLog->load($logEntry->data, true, true);
        $proj = $this->SystemLog->_logged_object;
        $this->DT_User->read($user_id);

        if($this->DT_User->designedFor($proj))
        {
          // emit email through more prizes email view
          $data['subject'] = 'A contest you are competing in has better prizes!';
          $data['recipients'] = $this->DT_User->email_address;
          $data['reply-to'] = 'evan@hiretheworld.com';

          $data['contest_name'] = $proj->name;
          $data['prize_amount'] = $proj->combinedPrizeAmounts();
          $data['user'] = $this->DT_User;

          sendMassEmail('emails/batch-more-prizes', $data);
          $number_of_users++;
        }
      }
    }

    $data['processed_objects'] = $number_of_users;
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Batch Subscriptions Cron Complete';
    sendEmail($data, false);
  }
}
?>
