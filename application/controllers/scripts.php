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
   * Add all cover letters as the first comment in the application
   */
  public function fixWD()
  {
    $bad_recs = $this->db->query("SELECT `work_diary`.*, `files`.`id` AS has_file FROM `work_diary` LEFT JOIN `files` ON `files`.`source_id` = `work_diary`.`id` AND `files`.`type` = 16 WHERE `work_diary`.`deleted` = 0 and `work_diary`.`type` = 2 ORDER BY has_file ASC")->result();

    $this->load->model('workdiary');
    $this->load->model('file');
    foreach( $bad_recs as $rec )
    {
      if( !is_null($rec->has_file) )
        break;


      $this->workdiary->clear();
      $this->workdiary->load( $rec );

      $valid_wd_ids = "SELECT MAX(`id`) FROM `work_diary` WHERE `assignment_id` = ".$this->workdiary->assignment_id." AND `id` < ". $this->workdiary->id;
      $last_file = "SELECT `files`.* FROM `files` WHERE `type` = 16 AND `source_id` IN (".$valid_wd_ids.") ORDER BY `date` DESC LIMIT 1";

      $last_file = $this->db->query( $last_file );
      echo $this->db->last_query().' : '.$last_file->num_rows.'<br />';

      if( $last_file->num_rows == 1 )
      {
        $this->file->clear();
        $this->file->load( $last_file->row() );
        $this->file->source_id = $this->workdiary->id;
        $this->file->id = null;
        $this->file->save();
      }
      else
        echo 'NO RECORDS FOUND FOR '. $this->workdiary->id.' that belongs to '.$this->workdiary->assignment()->provider()->displayName().'<br />';
    }
  }

  /**
   * populate social_clicks.source_id
   */
  public function populateSCSourceId()
  {
    $ci = &get_instance();
    $sc = $ci->load->model_temp('socialclick', true);

    $data = $this->db->get('social_clicks')->result();
    foreach ($data as $row)
    {
      $sc->load($row);
      if (preg_match('/^http/', $sc->link))
      {
        $sc->source_id = socialclick::getSourceId($sc->link, $sc->page);
        $sc->save();
      }

    }

  }


  /**
   * Move all images in a particular type over to the new naming convention for S3.
   */
  function moveImagesToFolders($start, $end, $in)
  {
    echo('<pre>'); //format output

    $CI = &get_instance();
    $file = $CI->load->model_temp('file');
    $CI->load->library('s3');

    //Input what needs to be changed.
    $dbRes = $this->db->where("type IN ($in)")->where("id > $start AND id < $end")->get('files');

    foreach ($dbRes->result() as $item)
    {
      // init. success variables
      $suc = true; //file write
      $tbsuc = true; //thumbnail write
      $stbsuc = true; //small thumbnail write

      //read the file and record original variables
      $file->read($item->id); //read ID from DB query
      $orig_name = $file->name; //original name
      $orig_hname = $file->hashed_name; //original path (hname)
      $bucketname = $file->type()->bucket; //bucket name
      $ncheck = substr($orig_name, 0, strrpos($orig_name, '.')); //name without extension
      $hncheck = substr($orig_hname, 0, strrpos($orig_hname, '.')); //hname without extension
      $strstr = strstr($orig_hname, '/'); //check if the item is already in a directory

      // if the name (w/o ext) and the hname (w/o ext) are not equal, the name isn't null,
      // and it is not already in a directory...
      if ($ncheck != $hncheck && !is_null($orig_name) && !$strstr)
      {
        $pre = substr($item->hashed_name, 0, strrpos($item->hashed_name, '.')); //hashname
        $post = $ncheck . substr($orig_hname, strpos($orig_hname, '.')); //filename
        $str = $pre.'/'.$post ; //complete directory
        $suc = $file->renameToS3($str); // write the file to the directory

        // if thumbnail is required...
        if ($suc && isset($file->type()->thumb_bucket) && $file->isImage())
        {
          $tbuck1 = $file->type()->thumb_bucket . '/' . $pre . '/'; //destination (thumb_bucket + )
          //create the folder and copy the thumbnail
          $CI->s3->putBucket($tbuck1);
          $tbsuc = $CI->s3->putObjectCopy($file->hashed_name, $orig_hname, $file->type()->thumb_bucket);
        }

        if ($suc && isset($file->type()->small_thumb_bucket) && $file->isImage())
        {
          $tbuck2 = $file->type()->small_thumb_bucket . '/' . $pre . '/'; //destination
          //create the folder and copy the thumbnail
          $CI->s3->putBucket($tbuck2);
          $stbsuc = $CI->s3->putObjectCopy($file->hashed_name, $orig_hname, $file->type()->small_thumb_bucket);
        }
      }

      if (!$suc || !$tbsuc || !$stbsuc) //if doesn't succeed, write out error messages.
      {
        echo("File ID: ".($file->id)."\n");
        echo("Original Name: ".$orig_name."\n");
        echo("Initial Bucket: ".$bucketname."\n");
        echo("Initial Path: ". $orig_hname."\n");
        echo("Final Bucket: ".($file->type()->bucket)."\n");
        echo("Expected Final Path: ".$str."\n");
        echo("Final Path: ".$file->hashed_name."\n");
        var_dump($suc);
        var_dump((bool) $tbsuc);
        var_dump((bool) $stbsuc);
        echo("\n");
      }
    }
  }
}
