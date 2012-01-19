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

  function copyFilesPortfolio()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result = $this->db->where('image IS NOT NULL', NULL)->where('image !=', '')->get('portfolio')->result();

    foreach ( $result as $portfolio )
    {
      if ($portfolio->ddate == NULL)
      {
        $portfolio->ddate = time();
        $portfolio->ddate = date('Y-m-d H:i:s');
      }
      $this->db->insert('files', array('name'=>$portfolio->image, 'hashed_name'=>$portfolio->image, 'source_id'=>$portfolio->id, 'date'=>$portfolio->ddate, 'type'=>11, 'deleted'=>0));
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

  //Has been run on live. Remove once we confirm it worked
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

  public function addUserSettings()
  {
    set_time_limit(30000000000000000);
    $this->load->model('notification', 'notification', true);
    $notifications = $this->db->select('notifications')->from('users')->group_by('notifications')->get()->result();

    $temp = array();
    foreach(notification::$_NOTIFICATIONS as $id => $cur)
    {
      $temp[$cur['parent']][] = $id;
    }

    foreach($notifications as $noti)
    {
      $sets = explode('|', $noti->notifications);
      foreach(notification::$_SUB_GROUPS as $id => $event)
      {
        if( !array_key_exists($id, $temp) )
          $wants_email = 0;
        else
        {
          $intersects = array_intersect($temp[$id], $sets);
          $wants_email = (empty($intersects))? 0 : 1;
        }
        $this->db->query(
          "INSERT INTO users_settings (user_id, event_id, wants_email, wants_sharing) SELECT id, $id, $wants_email, 0 from users where notifications = '{$noti->notifications}'"
        );
      }
    }
    echo 'done';
  }

  // make sure addUserSettings is run before this
  public function fixNotifications()
  {
    $notifications = $this->db->select('notifications')->from('users')->group_by('notifications')->get()->result();

    foreach($notifications as $noti)
    {
      $notis = explode('|', $noti->notifications);
      $temp = '';
      foreach($notis as $cur)
      {
        $pos = strpos($cur, '_');
        if($pos !== false)
        {
          $day = explode('_', $cur);
          $temp .= '26_'.$day[1].'|';
        }
      }
      $this->db->update('users', array('notifications'=>$temp), array('notifications'=>$noti->notifications) );
    }
  }

  function subscribeUsersContestExtension()
  {
    $this->load->model('subscription','subscription',true);
    $this->load->model_only('systemlog');
    $this->load->model('project','project',true);
    $this->load->helper('array');
    $project_class = get_class($this->project);
    $message_type = SystemLog::getMessageOffset($project_class, project::$_LOG_TYPES['paid_extension']);

    $subscribed_users_query_result = $this->db->select('user_id')->from('subscriptions')->where('message_type', $message_type)->get()->result();
    $subscribed_users = extract_subelements_from_array($subscribed_users_query_result, 'user_id');
    $this->db->select('id')->from('users');
    if (!empty($subscribed_users))
      $this->db->where_not_in('id', $subscribed_users);
    $users = $this->db->get()->result();
    $i = 0;
    foreach ($users as $user)
    {
      if ($i % 400 == 0)
      {
        set_time_limit( 30 );
      }
      echo $user->id."<br /><br />";
      $this->subscription->add($user->id, $project_class, $message_type);
      $i++;
    }
  }

  function createEntryThumb($entryId)
  {
    $this->load->model('entry');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $this->entry->read($entryId);

    $bucket = $this->entry->project()->bucket();
    $container = $this->config->item('container_bucket');

    $image = $this->s3->getObject($this->entry->name(), $bucket);
    $link = './application/tmp/'.$this->entry->name();
    file_put_contents($link, $image);

    $this->entry->createThumb($link);
    unlink($link);
  }

  function createPortfolioThumb()
  {
    set_time_limit( 30000000000000 );
    $this->load->model('portfolio');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $portfolios = $this->db->get('portfolio_item')->result();

    $bucket = portfolio::$_FILE_BUCKET;
    foreach($portfolios as $portfolio)
    {
      $this->portfolio->read($portfolio->id);
      $image = $this->s3->getObject($this->portfolio->file()->hashed_name, $bucket);
      $link = './application/tmp/'.$portfolio->id.'.png';
      file_put_contents($link, $image);
      $this->portfolio->createThumb($link);
      echo $link;
    }
    echo 'done';
  }

  function saveJob($jobId)
  {
    $this->load->model('job');
    $this->job->read($jobId);
    $this->job->save();
  }

  public function correctSubscription()
  {
    $this->load->model('htw_user');
    $users = $this->db->query('select c.user_id id from contractors c, users u where  not exists (select * from users_system_messages m where c.user_id=m.user_id and m.message_id=5) and u.id=c.user_id and u.last_active>\'2011-08-01\'')->result();
    foreach ($users as $user)
    {
      $this->htw_user->read($user->id);
      $this->htw_user->recordSystemMessageAction('complete_subscription', 'close');
      echo $user->id;
    }
  }

  public function updateUserProfileCompleteness()
  {
    $this->load->model('htw_user');
    $users = $this->htw_user->get('users');
    foreach($users as $user)
    {
      $this->htw_user->read($user->id);
      $this->htw_user->updateProfileCompleteness();
    }
    echo "Done";
    die();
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

  /*function fixNotifications()
  {
    $this->load->model('htw_user', 'user', true);
    $filters = $this->db->where('name', 'Open Jobs & Contests')->get('users_filters')->result();
    $counter = 0;
    foreach( $filters as $filter )
    {
      $this->user->read( $filter->user_id );
      if( $this->user->exists() and !$this->user->prefers(37) and !$this->user->isClient() )
      {
        $this->user->notifications .= '37|';
        $this->user->save();
        $counter++;
      }
    }
    echo $counter;
  }

  function fixFilters()
  {
    $this->db->query("UPDATE users SET notifications = '1|2|3|4|5|6|7|9|10|11|12|13|15|16|17|19|21|22|24|25|26|28|30|31|32|33|36|38|41|51|52|54|56|58|1|3|4|5|6|8|9|10|11|12|13|14|17|18|19|20|21|22|23|27|29|30|31|32|35|37_2|37_4|37_6|38|39|40|50|52|53|54|' WHERE notifications IS NULL AND id > 3209");
    $this->db->query("UPDATE users SET notifications = REPLACE(notifications,'37_3|37_6','37_2|37_4|37_6') WHERE notifications LIKE '%37_3|37_6|%'");

    $subs = $this->db->order_by('id','desc')->get('users_filters')->result();
    $counter = 0;
    foreach( $subs as $sub )
    {
      $this->db->query( "DELETE FROM users_filters WHERE `name` = 'Open Freelance Jobs' AND display_order = 0 AND sort_order = 'time|amount|total|entries|type' AND global_status_mask = 6 AND modified_low = '-1.00' AND modified_high = '-1.00' AND time_low = '-1.00' AND time_high = '-1.00' AND amount_low = '-1.00' AND amount_high = '-1.00' AND total_low = '-1.00' AND total_high = '-1.00' AND entries_low = '-1.00' AND entries_high = '-1.00' AND user_id = ".$sub->user_id);
      $counter++;
    }
    echo 'deleted '.$counter;

    $this->db->query("UPDATE users_filters SET `name` = 'Open Jobs & Contests', subcategory_list_freelance = '{\"0\":0}', subcategory_list_contest = '{\"0\":0}' WHERE `name` = 'Open Design Contests' AND display_order = 0 AND sort_order = 'time|amount|total|entries|type' AND global_status_mask = 6 AND modified_low = '-1.00' AND modified_high = '-1.00' AND subcategory_list_contest = '{\"3\":3}' AND subcategory_list_freelance = '' AND time_low = '-1.00' AND time_high = '-1.00' AND amount_low = '-1.00' AND amount_high = '-1.00' AND total_low = '-1.00' AND total_high = '-1.00' AND entries_low = '-1.00' AND entries_high = '-1.00'");
  }*/
}
