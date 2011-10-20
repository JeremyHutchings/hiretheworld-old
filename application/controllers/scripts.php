<?
/**
 * the scripts controller
 *
 * Manages admin/maintanance scripts
 *
 * @package HTW-Admin
 * @subpackage scripts
 */
class Scripts extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    // ini_set('memory_limit', '64M');
  }

  function copyFilesWrapUp()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result =
      $this->db
      ->select('dt_files.*, ADDDATE(dt_projects.start_date, dt_projects.length) as end_date', false)
      ->join('dt_projects_winners', 'dt_projects_winners.id = dt_files.projects_winners_id')
      ->join('dt_projects', 'dt_projects.id = dt_projects_winners.project_id')
      ->where('dt_files.name IS NOT NULL', NULL)->where('dt_files.name !=', '')->get('dt_files')->result();

    foreach( $result as $project )
    {
      if ($project->end_date == NULL)
      {
        $project->end_date = time();
        $project->end_date = date('Y-m-d H:i:s');
      }
      $this->db->insert('files', array('name'=>$project->name, 'hashed_name'=>$project->name, 'source_id'=>$project->projects_winners_id, 'date'=>$project->end_date , 'type'=>6, 'deleted'=>0));
    }
  }

  function copyFilesCandidates()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result = $this->db->where('file IS NOT NULL', NULL)->where('file !=', '')->get('fr_candidates')->result();

    foreach( $result as $candidate )
    {
      $this->db->insert('files', array('name'=>$candidate->file, 'hashed_name'=>$candidate->file, 'source_id'=>$candidate->id, 'date'=>$candidate->activity_date, 'type'=>7, 'deleted'=>0));
    }
  }

  function copyFilesMessages()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result = $this->db->where('file IS NOT NULL', NULL)->where('file !=', '')->get('messages')->result();

    foreach ( $result as $message )
    {
      $this->db->insert('files', array('name'=>$message->file, 'hashed_name'=>$message->file, 'source_id'=>$message->id, 'date'=>$message->date_sent, 'type'=>8, 'deleted'=>0));
    }
  }

  function copyFilesComments()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result = $this->db->where('file IS NOT NULL', NULL)->where('file !=', '')->get('comments')->result();

    foreach ( $result as $comment )
    {
      $this->db->insert('files', array('name'=>$comment->file, 'hashed_name'=>$comment->file, 'source_id'=>$comment->id, 'date'=>$comment->date, 'type'=>9, 'deleted'=>0));
    }
  }
  
  function correctProfileCompleteness()
  {
    $this->load->model('htw_user','user',true);
    $incomplete_users = $this->user->get(array('profile_completeness' => 0));
    foreach ($incomplete_users as $incomplete_user)
    {
      $this->user->read($incomplete_user->id);
      $this->user->searchAcceptance();
    }
  }
  
    function subscribeUsersJobExpiry()
  {
    $this->load->model('subscription','subscription',true);
    $this->load->model_only('systemlog');
    $this->load->model('job','job',true);
    $this->load->helper('array');
    $job_class = get_class($this->job);

    $subscribed_users_query_result = $this->db->select('user_id')->from('subscriptions')->where('message_type', 3011)->get()->result();
    $subscribed_users = extract_subelements_from_array($subscribed_users_query_result, 'user_id');
    $users = $this->db->select('id')->from('users')->where_not_in('id', $subscribed_users)->get()->result();

    $i = 0;
    foreach ($users as $user)
    {
      if ($i % 400 == 0)
      {
        set_time_limit( 30 );
      }
      echo $user->id."<br /><br />";
      $this->subscription->add($user->id, $job_class, SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['pending_expiry_message']));
      $i++;
    }
  }
  
  /*function sendMail()
  {
    $this->load->helper('email');
    $this->load->model('htw_user', 'user', true);
    $users = $this->user->db->query('
      select users.*
      from users
      join users_types on users_types.user_id = users.id
      where users_types.type = 2
      group by users.id')->result();
    $data['recipients'] = '';
    $data['from']['email_address'] = 'sam@hiretheworld.com';
    $data['from']['name'] = 'Sam Chan';
    $data['reply_to']['email_address'] = 'sam@hiretheworld.com';
    $data['reply_to']['name'] = 'Sam Chan';
    $data['subject'] = 'A New Way to Find Work!';
    $data['exclude_footer'] = true;
    $br = '';
    foreach( $users as $user )
    {
      $data['recipients'] .= $br . $user->email_address;
      $br = ',';
    }
    sendMassEmail('emails/tips', $data);
  }*/

}
