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

      $workdiary->start_timestamp = dbtime($start_timestamp);
      $workdiary->end_timestamp = dbtime($end_timestamp);
      $workdiary->timestamp = dbtime(mt_rand($start_timestamp, $end_timestamp));


      $workdiary->percent_complete = mt_rand(0,100);
      $workdiary->status = mt_rand(0,5);
      $workdiary->type = mt_rand(1, 2);
      $workdiary->deleted = mt_rand(0,1);
      $workdiary->interval = 100000;
      $workdiary->pay_period = date('YW', $start_timestamp);
      $workdiary->client_guid = 'SYSTEM';
      $workdiary->new_offset = 0;
      $workdiary->old_offset = 0;
      $workdiary->created_date = dbtime();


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
        $workdiary->start_timestamp = dbtime($start_time);
        $workdiary->end_timestamp = dbtime($last_end);
        $workdiary->timestamp = dbtime(mt_rand($start_time, $last_end));
        $workdiary->percent_complete = mt_rand(0,100);
        $workdiary->status = 3;
        $workdiary->type = 2;
        $workdiary->deleted = 0;
        $workdiary->interval = 100000;
        $workdiary->pay_period = date('YW', $start_time);
        $workdiary->client_guid = 'SYSTEM';
        $workdiary->new_offset = 0;
        $workdiary->old_offset = 0;
        $workdiary->created_date = dbtime();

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

          $this->paymentMethod->expired = dbdate(strtotime("20{$year}-{$month}-01 first day of next month"));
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
   * reverse a list of invoice ids
   *
   * manually populate elements inside $invids
   */
  function reverseInvoices()
  {
    // invoice ids to cancel
    $invids = array(
      3538, 3539
    );

    if (empty($invids))
    {
      return;
    }

    $this->load->model('ledger', 'ledger', true);
    $this->load->model('invoice', 'invoice', true);

    // call Invoice::cancelByTransactionId to cancel
    Invoice::cancelByInvoiceId($invids, true, false);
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
   * Sets all caps to unlimited.
   */
  public function fixHourlyCap()
  {
    $this->db->set('workload', 0)
             ->update('fr_contract_terms');
  }

  /**
  * Go throught all jobs, grab their category_id
  * and save it in the db
  */
  public function addCategoryIds()
  {
    $this->load->model( array('job', 'assignment') );
    $jobs = $this->db->where('subcategory_id IS NOT NULL', null)->get('fr_jobs')->result();
    $upa = 0;
    $upj = 0;
    foreach( $jobs as $job )
    {
      $this->job->clear();
      $this->job->load( $job );
      $cat_id = $this->db->select('subcategories.category_id')->where('subcategories.id', $this->job->subcategory_id)->join('subcategories', 'subcategories.id = fr_jobs.subcategory_id')->group_by('subcategories.category_id')->get('fr_jobs');

      // Do an sql update, because I don't want to update the dates
      // on the job
      if( $cat_id->num_rows == 1 )
      {
        $cat_id = $cat_id->row()->category_id;
        $this->db->update('fr_jobs', array('category_id'=>$cat_id), array('id'=>$job->id) );
        $this->db->update('projects', array('project_subcategory_id'=>$cat_id), array('project_job_id'=>$job->id, 'project_type'=>3) );
        $upj++;
      }
      elseif( empty($job->category_id) )
        echo 'failed for job '.$this->job->id.': '.$this->db->last_query().'<br />';
    }

    // Now do the same for assignments
    $assignments = $this->db->where('project_type', 101)->get('projects')->result();
    foreach( $assignments as $assignment )
    {
      $this->assignment->clear();
      $this->assignment->read( $assignment->project_job_id );
      $job = $this->assignment->job();
      $cat_id = $this->db->select('subcategories.*')->where('subcategories.id', $job->subcategory_id)->join('subcategories', 'subcategories.id = fr_jobs.subcategory_id')->group_by('subcategories.category_id')->get('fr_jobs');

      if( $cat_id->num_rows == 1 )
      {
        $cat_id = $cat_id->row()->category_id;
        $this->db->update('projects', array('project_subcategory_id'=>$cat_id), array('project_job_id'=>$assignment->project_job_id, 'project_type'=>101) );
        $upa++;
      }
      else
        echo 'failed for assignment:'.$this->assignment->id.'<br />';
    }
    echo 'updated '.$upj.' Jobs and '.$upa.' assignments';
  }

  /*
  * Fix user filters to not have subcategory_ids
  * for freelance projects
  */
  function fixUserFilters()
  {
    $ufs = $this->db->where('subcategory_list_freelance !=', '')->where('subcategory_list_freelance IS NOT NULL', null)->where('subcategory_list_freelance !=', '{"0":0}')->get('users_filters')->result();
    foreach( $ufs as $uf )
    {
      $output = array();
      $update = false;
      $uf_ar = (array) json_decode($uf->subcategory_list_freelance);
      foreach( $uf_ar as $cat_id => $value )
      {
        if( !empty($cat_id) )
        {
          $output["$cat_id"] = $cat_id;
        }
        else
          echo 'failed on '.$uf->id.'<br />';
        if( is_object($value) )
        {
          $update = true;
          //echo 'fixing '.$uf->id.'<br />';
        }
      }
      if( $update )
      {
        $output = json_encode($output);
        echo 'changing id '.$uf->id.' from '.$uf->subcategory_list_freelance.' to '.$output.'<br />';
        $this->db->update('users_filters', array('subcategory_list_freelance'=>$output), array('id'=>$uf->id));
      }
    }
  }

  /**
   * Move all images in a particular type over to the new naming convention for S3.
   */
  function moveImagesToFolders($start, $end, $in)
  {
    echo('<pre>'); //format output
    $this->output->enable_profiler(TRUE);

    $start_time = time();
    $CI = &get_instance();
    $file = $CI->load->model_temp('file');
    $this->load->model('entry');
    $CI->load->library('s3');

    //Input what needs to be changed.
    $dbRes = $this->db->where("type IN ($in)")->where("id >= $start AND id < $end")->where('status !=', 0)->get('files');
    $fail_counter = 0;
    $good_counter = 0;
    foreach ($dbRes->result() as $item)
    {
      // init. success variables
      $suc = true; //file write
      $tbsuc = true; //thumbnail write
      $stbsuc = true; //small thumbnail write

      //read the file and record original variables
      $file->clear();
      $file->load( $item );
      $orig_name = $file->name; //original name
      $orig_hname = $file->hashed_name; //original path (hname)
      $bucketname = $file->type()->bucket; //bucket name
      $ncheck = substr($orig_name, 0, strrpos($orig_name, '.')); //name without extension
      $hncheck = substr($orig_hname, 0, strrpos($orig_hname, '.')); //hname without extension
      $strstr = strstr($orig_hname, '/'); //check if the item is already in a directory
      $ext = '.'. preg_replace('/^.*\.([^.]+)$/D', '$1', $orig_hname);

      // for design contest entries, lets have custom names
      if( $file->type == 13 )
      {
        $this->entry->clear();
        $this->entry->read( $file->source_id );
        if( preg_replace('/^(\d+)\/.+$/', '$1', $file->hashed_name) == $this->entry->id )
          continue;
        $contest = $this->entry->project();
        $industries = $contest->industries();
        $name = $this->entry->id.'/';
        $separator = '';
        if( $contest->owner()->address()->country()->exists() )
          $name .= strtolower(url_title($contest->owner()->address()->country()->name)).$separator;
        $separator = '-';
        foreach( $industries as $industry )
          $name .= $separator.$industry->niche_url;
        $name .= $separator.strtolower(url_title($contest->projectType()->name)).'-design';

        $name .= $ext;
        $file->name = $name;
        $str = $name;
        $suc = $file->renameToS3($name, false); // write the file to the directory
        $tbsuc = $CI->s3->putObjectCopy($name, $orig_hname, $file->type()->thumb_bucket, $file->type()->s3_acl);
        $stbsuc = $CI->s3->putObjectCopy($name, $orig_hname, $file->type()->small_thumb_bucket, $file->type()->s3_acl);
      }
      // if the name (w/o ext) and the hname (w/o ext) are not equal, the name isn't null,
      // and it is not already in a directory...
      elseif ($ncheck != $hncheck && !is_null($orig_name) && !$strstr)
      {
        $pre = substr($item->hashed_name, 0, strrpos($item->hashed_name, '.')); //hashname
        $post = $ncheck . $ext; //filename
        $str = $pre.'/'.$post ; //complete directory
        $suc = $file->renameToS3($str, false); // write the file to the directory

        // if thumbnail is required...
        if ($suc && isset($file->type()->thumb_bucket) && $file->isImage())
        {
          $tbuck1 = $file->type()->thumb_bucket . '/' . $pre . '/'; //destination (thumb_bucket + )
          //create the folder and copy the thumbnail
          $CI->s3->putBucket($tbuck1);
          $tbsuc = $CI->s3->putObjectCopy($file->hashed_name, $orig_hname, $file->type()->thumb_bucket, $file->type()->s3_acl);
        }

        if ($suc && isset($file->type()->small_thumb_bucket) && $file->isImage())
        {
          $tbuck2 = $file->type()->small_thumb_bucket . '/' . $pre . '/'; //destination
          //create the folder and copy the thumbnail
          $CI->s3->putBucket($tbuck2);
          $stbsuc = $CI->s3->putObjectCopy($file->hashed_name, $orig_hname, $file->type()->small_thumb_bucket, $file->type()->s3_acl);
        }
      }

      if (!$suc || !$tbsuc || !$stbsuc) //if doesn't succeed, write out error messages.
      {
        $fail_counter++;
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
      else
        $good_counter++;
    }
    $end_time = time();
    $time_count = ($end_time - $start_time);
    $total_count = $fail_counter + $good_counter;
    echo "Took $time_count seconds to loop through $total_count entries<br />";
    echo "Completed $good_counter entries and failed $fail_counter";
  }
}
