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
    ini_set('memory_limit', '512M');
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


  function creatreEntryThumb($entryId)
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

  function nonzeroledger()
  {
    $this->load->model('htw_user', 'user');
    $this->load->model('ledger');
    $users = $this->user->all();
    foreach( $users as $user )
    {
      $this->user->load( $user );
      if( ledger::userBalance($this->user->id) != 0 )
        echo '<a href="'.site_url('admin/loginAs/'.$this->user->id).'">'.$this->user->user_name.'</a> : '. ledger::userBalance($this->user->id).'<br />'; 
    }
  }

  function nonzeros()
  {
    $this->load->model('htw_user', 'user');
    $users = $this->user->all();
    foreach( $users as $user )
    {
      $this->user->load( $user );
      if( $this->user->balance() != 0 )
        echo '<a href="'.site_url('admin/loginAs/'.$this->user->id).'">'.$this->user->user_name.'</a> : '. $this->user->balance().'<br />'; 
    }
  }

  /*
  * Read all the design contests and make transfers
  * for every item
  *
  */
  function c2l()
  {
    $this->load->model('project');
    $this->load->model('projectwinner', 'winner');
    $this->load->library('operation');
    $contests = $this->project->db->where('start_date IS NOT NULL', null)->where('refunded',0)->get('dt_projects')->result();
    $p_index = 0; 
    $w_index = 0;
    $wp_index = 0;
    $wt_index = 0;
    foreach( $contests as $contest )
    {
      $this->project->load( $contest );
      $this->project->initializeProject($this->project->project_type_id, $this->project->budget_type_id);
      $payment_method = $this->project->owner()->primaryPaymentMethod();
      if( !$payment_method->exists() )
      {
        $this->load->model('paymentmethod','payment_method');
        $payment_method = $this->db->where('user_id', $this->project->owner_id)->get('payment_methods');
        if( $payment_method->num_rows > 0 )
          $this->payment_method->load($payment_method->row());
        else
          $this->payment_method->makeExternal($this->project->owner()); 

        $payment_method = $this->payment_method;
      }
      if( $this->operation->startNewDC( $this->project, $payment_method->id ) )
        $p_index++;
      else
        echo 'Project id '.$this->project->id.' Was not Recorded. <br />';
      foreach( $this->project->winners() as $winner )
      {
        $wt_index++;
        $this->winner->load($winner); 
        if( $this->operation->payDCWinner( $this->winner ) )
          $w_index++;
        else
          echo 'Winner id '.$this->winner->id.' Was not recorded in the held status<br />';
        if( $this->db->where('source_id', $this->winner->id)->where('type',5)->where('funded',1)->get('payments')->num_rows == 1 )
        {
          if( $this->operation->payDCWinner( $this->winner, false ) )
            $wp_index++;
          else
            echo 'Winner id '.$this->winner->id. ' was not recorded in the released status<br />';
        }
        else
          echo 'Winner id '.$this->winner->id. ' was not released, because it wasnt found in the payments table.<br />';
      }
    }
    echo $p_index .' out of '.count($contests).' projects were recorded<br />';
    echo $w_index.' out of '.$wt_index.' winners were queued<br />';
    echo $wp_index.' out of '.$wt_index.' winners were released';
  }

  /*
  * Read all the job postings and make records in the 
  * ledger table
  */
  function j2l()
  {
    $this->load->model('job');
    $this->load->library('operation');
    $jobs = $this->job->db->where('publish_date IS NOT NULL', null)->where('budget_type_id > ',7)->get('fr_jobs')->result();
    
    $j_index = 0;
    $j_total = 0;
    foreach( $jobs as $job )
    {
      $this->job->load( $job );
      $this->job->initialize( $this->job->budget_type_id ); 
      $payment_method = $this->job->owner()->primaryPaymentMethod();
      if( !$payment_method->exists() )
      {
        $this->load->model('paymentmethod','payment_method');
        $payment_method = $this->db->where('user_id', $this->job->owner_id)->get('payment_methods');
        if( $payment_method->num_rows > 0 )
          $this->payment_method->load($payment_method->row());
        else
          $this->payment_method->makeExternal($this->job->owner()); 

        $payment_method = $this->payment_method;
      }
      if( $this->operation->postNewJob( $this->job, $payment_method->id ) )
        $j_index++;
      else
        echo 'job id '.$this->job->id.' was not recorded<br />';
    }
    echo $j_index .' out of '.count($jobs).' jobs were recoreded.';
  }

  /*
  * Transfer all assignment payments to the ledger model
  *
  */
  function a2l()
  {
    $this->load->model('assignment');
    $this->load->library('operation');
    //$assignments = $this->assignment->get( array('id'=>42) );
    $assignments = $this->assignment->all();
    $a_index = 0;
    $p_index = 0;
    foreach( $assignments as $assignment )
    {
      $this->assignment->load( $assignment );
      $payment_method = $this->assignment->job()->owner()->primaryPaymentMethod();
      if( !$payment_method->exists() )
      {
        $this->load->model('paymentmethod','payment_method');
        $payment_method = $this->db->where('user_id', $this->assignment->job()->owner_id)->get('payment_methods');
        if( $payment_method->num_rows > 0 )
          $this->payment_method->load($payment_method->row());
        else
          $this->payment_method->makeExternal($this->assignment->job()->owner()); 

        $payment_method = $this->payment_method;
      }
      foreach( $this->assignment->payments() as $payment )
      {
        $p_index++;
        if( $this->operation->payFRContractor( $this->assignment, $payment->amount, $payment->date, $payment_method->id ) )
          $a_index++;
        else
          echo 'Assignmetn id '.$this->assignment->id.' for payment '.$payment->amount.' was not recorded<br />';
      }
    }
    if( ledger::completeTransfer() )
      echo $a_index. ' out of '.$p_index.' were recorded';
    else
      echo 'Couldnt complete transfers';
  }

  function fixWithdrawals()
  {
    $this->load->model('withdrawal');
    $this->load->model('withdrawalmethod', 'method');
    $withdrawals = $this->withdrawal->db->where('method_id is null', null)->get('withdrawals')->result();
    $i = 0;
    foreach( $withdrawals as $with )
    {
      $this->withdrawal->load( $with );
      $method = $this->db->where('user_id', $this->withdrawal->user_id)->where('deleted', 0)->get('withdrawal_methods');
      if( $method->num_rows > 0 )
      {
        $method = $method->row();
      }
      else
      {
        $this->method->id = null;
        $this->method->user_id = $this->withdrawal->user_id;
        $this->method->type = 1;
        $this->method->date = $this->withdrawal->date;
        $this->method->deleted = 1;
        $this->method->save();
        $method = $this->method;
      }
      $this->withdrawal->method_id = $method->id;
      $this->withdrawal->save();
      $i++;
    }
    echo $i.' out of '.count($withdrawals).' were fixed';
  }

  /*
  * Transfer all withdrawals to the ledger model
  * 
  */
  function w2l()
  {
    $this->load->model('withdrawal');
    $this->load->library('operation');
    $this->load->model_only('ledger');
    //$withdrawals = $this->withdrawal->get( array('id'=>180) );
    $withdrawals = $this->withdrawal->all();
    $t_index = count( $withdrawals );
    $w_index = 0;
    foreach( $withdrawals as $withdrawal )
    {
      $this->withdrawal->load( $withdrawal );
      $payment_rec = $this->db->where('source_id', $this->withdrawal->id)->where('type',4)->get('payments');
      if( $payment_rec->num_rows > 0 )
      {
        $payment_rec = $payment_rec->row();
        if( $payment_rec->amount != $this->withdrawal->amount + $this->withdrawal->fee( $this->withdrawal->method()->type, $this->withdrawal->date ) )
          echo 'Withdrawal id '.$this->withdrawal->id.' says '.( $this->withdrawal->amount + $this->withdrawal->fee( $this->withdrawal->method()->type, $this->withdrawal->date ) ) .' But payment id '. $payment_rec->id.' says '.$payment_rec->amount.'<br />';
        if( $this->operation->requestWithdrawal( $this->withdrawal ) )
          $w_index++;
        else
        {
          echo 'Withdrawal id '.$this->withdrawal->id.' was not recorded.<strong> <a href="'.site_url('admin/loginAs/'.$this->withdrawal->user_id).'">User Id</a>: '. $this->withdrawal->user_id. '</strong> and <strong> Balance: '.ledger::balance($this->withdrawal->user_id).'</strong> and tried to withdraw <strong>'.$this->withdrawal->amount.'</strong><br />';
        }
      }
      else
      {
        $this->withdrawal->delete();
        echo '<strong>Deleted id '.$this->withdrawal->id.' from database</strong><br /><br />';
        $t_index--;
      }
    }
    echo $w_index .' out of '.$t_index.' was recorded';
  }

  /* 
  * Add credit to accounts to balance things like refunded contests
  *
  *
  */
  function fixCredits()
  {
    $this->load->model('ledger');
    $credits = array( 
      array('amount'=>180, 'user_id'=>2008, 'note'=>'Prize for refunded contest Holistic Hount'),
      array('amount'=>20, 'user_id'=>2078, 'note'=>'Prize for refunded contest SqueezeEase Therapy'),
      array('amount'=>1.05,'user_id'=>2743, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>2.12,'user_id'=>2594, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>1.48,'user_id'=>2471, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>1.98,'user_id'=>2369, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>2.63,'user_id'=>1703, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>1.82,'user_id'=>70, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>2,'user_id'=>2, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>2,'user_id'=>2, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>248.72,'user_id'=>5874, 'note'=>'Extra payment submitted with the web design contest. Will be used towards freelance work'),
      array('amount'=>1,'user_id'=>6433, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6541, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6658, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6871, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6909, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6936, 'note'=>'Credit card payment to verify payment method'),
    );
    $index = 0;
    foreach( $credits as $credit )
    {
      if( ledger::transfer( $credit['amount'], null, null, ledger::$_TYPE['default'], null, $credit['user_id'], null, ledger::$_TYPE['default'], null, null, $credit['note'] ) )
        $index++;
      else
        echo 'failed to record '.$credit['amount'].' for '.$credit['user_id'].'<br />';
    }
    echo 'Fixed '.$index.' crdits';
  }

  function balance($user_id)
  {
    $this->load->model_only('ledger');
    echo ledger::balance($user_id);
  }

  function completeTransfer()
  {
    $this->load->model_only('ledger');
    if( ledger::completeTransfer() )
      echo 'done';
    else
      echo 'error'; 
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
