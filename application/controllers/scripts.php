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

  function createEntryThumb($entryId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('entry');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $this->entry->read($entryId);
    $this->entry->file()->createThumb(350, './application/files/entry.png');
    $this->entry->file()->createThumb(100, './application/files/entry-small.png', 'small_thumb_bucket');
  }

  function saveJob($jobId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('job');
    $this->job->read($jobId);
    $this->job->save();
  }

  function saveContest($contestId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('project');
    $this->project->read($contestId);
    $this->project->save();
    if( $this->project->status == project::$_STATUS['Complete']
     or $this->project->status == project::$_STATUS['Wrap Up'] )
      $this->project->updateEntriesRanks();
  }

  function generateWorkDiary($assignment_id, $entries, $pass=null)
  {
    if( $pass !== '6810006839' )
      return;

    $workdiary = $this->load->model_temp('workdiary');
    $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus molestie lacinia libero. Aenean sit amet erat et nulla elementum lobortis. Aliquam viverra porta egestas. Maecenas ullamcorper, libero eu molestie porta, urna erat ultrices turpis, id faucibus metus magna ac sapien. Curabitur commodo magna sapien, egestas consequat erat. Quisque dapibus urna vitae est vehicula tincidunt. Sed facilisis ullamcorper consectetur. Ut vehicula ullamcorper lectus, vitae tempor odio tempus ac. Suspendisse fermentum vulputate urna non dignissim. Aliquam adipiscing sem vel neque dignissim cursus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris a dolor non turpis porttitor mollis.';
    $lorem_len = strlen($lorem);

    $next_type = -1;
    $last_end = -1;

    for($i=0;$i<$entries;$i++)
    {
      $add_screenshot = mt_rand(0,1);

      $workdiary->clear();

      $workdiary->assignment_id = $assignment_id;
      $comment_start = mt_rand(0, $lorem_len-140);
      $comment_length = mt_rand(0, 100);

      $workdiary->comment = trim(substr($lorem, $comment_start, $comment_length));

      $rand_timestamp = mt_rand(strtotime('2012-04-02 00:00:00'),strtotime('+2 days'));
      if( $last_end != -1 )
      {
        $j = mt_rand(0,1);
        if($j == 0)
        {
          $start_timestamp = $rand_timestamp;
        }
        else
        {
          $start_timestamp = $last_end;
        }
      }
      else
      {
        $start_timestamp = $rand_timestamp;
      }


      $end_timestamp = $start_timestamp + 600;
      $last_end = $end_timestamp;

      $workdiary->start_timestamp = date('Y-m-d H:i:s', $start_timestamp);
      $workdiary->end_timestamp = date('Y-m-d H:i:s', $end_timestamp);
      $workdiary->timestamp = date('Y-m-d H:i:s', mt_rand($start_timestamp, $end_timestamp));


      $workdiary->percent_complete = mt_rand(0,100);
      $workdiary->status = mt_rand(0,5);
      $workdiary->type = mt_rand(1, 2);
      $workdiary->deleted = mt_rand(0,1);
      $workdiary->interval = 100000;
      $workdiary->pay_period = date('YW', $start_timestamp);

      $workdiary->save();

      if( $add_screenshot )
      {
        $this->db->query("
          INSERT INTO files VALUES(NULL, 'sc51333396483813.png', 'a9fe9bafcefb54ff9f341fb4ef5e55c7.png', 16, '{$workdiary->timestamp}', 0, '{$workdiary->id}',  '/var/www/htw_dev/application/tmp/a9fe9bafcefb54ff9f341fb4ef5e55c7.png', NULL, 2, 'image/png')
        ");
      }
    }

    // Grouped ?
    $grouped = $entries / 6;
    for( $i = 0; $i < $grouped; $i++ )
    {
      $start_time = mt_rand(strtotime('2012-04-02 00:00:00'),strtotime('2012-04-10 23:59:59'));
      $last_end = $start_time + 600;
      $num_updates = mt_rand(2, 6);
      $add_screenshot = mt_rand(0,1);

      for( $j = 0; $j < $num_updates; $j++ )
      {
        $workdiary->clear();

        $workdiary->assignment_id = $assignment_id;
        $workdiary->comment = 'AUTO GENERATED UPDATE';
        $workdiary->start_timestamp = date('Y-m-d H:i:s', $start_time);
        $workdiary->end_timestamp = date('Y-m-d H:i:s', $last_end);
        $workdiary->timestamp = date('Y-m-d H:i:s', mt_rand($start_time, $last_end));
        $workdiary->percent_complete = mt_rand(0,100);
        $workdiary->status = 3;
        $workdiary->type = 2;
        $workdiary->deleted = 0;
        $workdiary->interval = 100000;
        $workdiary->pay_period = date('YW', $start_time);

        $workdiary->save();

        $start_time = $last_end;
        $last_end += 600;

        if( $add_screenshot )
        {
          $this->db->query("
            INSERT INTO files VALUES(NULL, 'sc51333396483813.png', 'a9fe9bafcefb54ff9f341fb4ef5e55c7.png', 16, '{$workdiary->timestamp}', 0, '{$workdiary->id}',  '/var/www/htw_dev/application/tmp/a9fe9bafcefb54ff9f341fb4ef5e55c7.png', NULL, 2, 'image/png')
          ");
        }
      }
    }
  }

  /**
   * patch expiry dates of credit cards
   */
  function patchExpiryDates($pass = null)
  {
    if( $pass !== '6810006839' )
      return;

    $this->load->library('beanstream');
    $this->load->model('paymentmethod', 'paymentMethod', true);

    $results = $this->db->where('expired', null)->get('payment_methods')->result();
    foreach ($results as $data)
    {
      $this->paymentMethod->load($data);
      $response = $this->beanstream->queryProfile($this->paymentMethod->code);

      if (isset($response['trnCardExpiry']))
      {
        $expiryString = $response['trnCardExpiry'];
        if (preg_match('/(\d\d)(\d\d)/', $expiryString, $matches))
        {
          $month = $matches[1];
          $year = $matches[2];

          $this->paymentMethod->expired = date('Y-m-d', strtotime("20{$year}-{$month}-01 first day of next month"));
          $this->paymentMethod->save();
        }
      }
    }
  }

  /**
   * update user badges
   */
  function updateUserBadges($pass = null)
  {
    if( $pass !== '6810006839' )
      return;

    ini_set('memory_limit', '256M');

    $this->load->model('htw_user', 'user', true);
    $this->load->model('paymentmethod', 'paymentMethod', true);

    $users = $this->db->get('users')->result();
    foreach ($users as $data)
    {
      $this->user->load($data);

      if ($this->paymentMethod->readFirstRow(array(
        'user_id = ' => $this->user->id,
        'status = ' => PaymentMethod::$_STATUSES['active'])))
      {
        $this->user->setBadge('has-paid');
      }

      $this->user->updateVerifiedPaymentBadge();
    }
  }

  function fixMensHealth($pass)
  {
    if( $pass !== '6810006839' )
      return;

    // FIX SHARINGS
    $this->db->delete('vt_prizes', array('type'=>4, 'contest_id' => 1));
    $this->db->insert('vt_prizes', array(
      'contest_id' => 1,
      'amount'=>100,
      'type' =>4
      ));

    // EARLY BIRD
    $this->db->insert('vt_prizes', array(
      'contest_id'=> 1,
      'amount'=> 400,
      'type' => 2,
      'award_date' => '2012-03-31 23:59:59'
      ));

    // FIX TITLE
    $this->db->where(array('id'=> 1));
    $this->db->update('vt_contests', array('name', '$5000 Man Up <br />Viral Video Contest'));
  }

  // Run once to update date columns which have not been set on older items
  // Need for lastmod date for sitemap
  function updateDatabaseDates()
  {
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `close_date` WHERE `last_change_date` IS NULL AND `close_date` IS NOT NULL');
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `estimated_end_date` WHERE `last_change_date` IS NULL AND `estimated_end_date` IS NOT NULL');
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `estimated_start_date` WHERE `last_change_date` IS NULL AND `estimated_start_date` IS NOT NULL');

    $this->db->where('`deleted` = 0 AND `draft` = 0 AND `status` IN (2,3,4) AND id NOT IN (SELECT `source_id` FROM `projects_features` WHERE `feature_id` IN (3, 4, 10, 11, 18))');
    $result = $this->db->get('dt_projects');
    foreach ($result->result() as $row)
    {
      $change_date = $row->start_date;
      $rated_date = $row->last_rated;
      $extend_date = $row->extended;

      $this->db->where(array('project_id' => $row->id));
      $this->db->order_by('date', 'desc');
      $result2 = $this->db->get('dt_entries');
      foreach ($result2->result() as $row2)
      {
        $entry_date = $row2->date;
      }

      if($rated_date > $change_date)
        $change_date = $rated_date;

      if($extend_date > $change_date)
        $change_date = $extend_date;

      if($entry_date > $change_date)
        $change_date = $entry_date;

      $this->db->where(array('project_id' => $row->id, 'deleted' => 0, 'withdrawn' => 0, 'date >' => 0));
      $this->db->query('UPDATE `dt_entries` SET `date` = "'.$change_date.'" WHERE `date` IS NULL AND `project_id`='.$row->id);
    }

    $this->db->query('UPDATE `users` SET `last_active` = `registration_date` WHERE registration_date IS NOT NULL AND `last_active` IS NULL ;');

    $this->db->query('UPDATE fr_jobs SET subcategory_id = NULL WHERE subcategory_id NOT IN (SELECT id FROM skills_and_subcategories)');
    echo "done";
    exit;
  }

  /**
   * reverse a list of transaction ids
   *
   * manually populate elements inside $txids
   */
  function reverseTransactions()
  {
    $this->load->model('ledger', 'ledger', true);
    $txids = array(32359);

    if (empty($txids))
    {
      return;
    }

    $count = Ledger::reverseTransactionIds(32359);
    var_dump($count);

    if ($count)
    {
      var_dump($this->db->query('UPDATE ledger AS L INNER JOIN invoices AS I ON L.invoice_id = I.id SET I.action = I.action | 0x00008000, I.status = 2 WHERE L.transaction_id IN ('. join(',', $txids) .')'));
    }

  }


  /**
  * Subscribe already connected users to
  * our three connect actions
  */
  public function connect()
  {
    $this->load->model('htw_user', 'user');
    $this->load->model('subscription');
    $this->load->model('systemlog');
    $this->load->helper('email');
    $fb_users = array();
    $tw_users = array();
    $em_users = array();

    // FACEBOOK USERS
    $users = $this->db->select('user_id')->where('type', 1)->get('users_tokens')->result();
    foreach( $users as $user )
    {
      $this->user->read( $user->user_id );
      if( $this->user->isConnected('facebook') )
      {
        foreach( htw_user::$_SHARE_ACTIONS as $share_action )
        {
          $this->subscription->clear();
          $action = (object) $share_action;

          $today = date('Y-m-d H:i:s', strtotime('today'));
          $this->subscription->add( $this->user->id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES[$action->log_index]), $this->user->id, 1, $today );
        }
        $fb_users[] = $this->user->id;
      }
    }

    // TWITTER USERS
    $users = $this->db->select('user_id')->where('type', 2)->get('users_tokens')->result();
    foreach( $users as $user )
    {
      $this->user->read( $user->user_id );
      if( $this->user->isConnected('twitter') )
      {
        foreach( htw_user::$_SHARE_ACTIONS as $share_action )
        {
          $this->subscription->clear();
          $action = (object) $share_action;

          $today = date('Y-m-d H:i:s', strtotime('today'));
          $this->subscription->add( $this->user->id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES[$action->log_index]), $this->user->id, 1, $today );
        }
        $tw_users[] = $this->user->id;
      }
    }
    foreach( $fb_users as $user_id )
    {
      if( in_array($user_id, $tw_users) )
        $em_users[$user_id] = 'facebook and twitter';
      else
        $em_users[$user_id] = 'facebook';
    }
    foreach( $tw_users as $user_id )
    {
      if( !in_array($user_id, $fb_users) )
        $em_users[$user_id] = 'twitter';
    }

    foreach( $em_users as $key => $value )
    {
      $this->user->read( $key );
      if( !$this->user->exists() )
        continue;
      $em_data['email_address'] = $this->user->email_address;
      $em_data['subject'] = 'Congratulations! You are now connected to '.$value;
      $em_data['accounts'] = $value;
      $em_data['view'] = 'emails/connected';
      //sendEmail( $em_data, false );

      echo 'sending<br />';
    }
  }

}
