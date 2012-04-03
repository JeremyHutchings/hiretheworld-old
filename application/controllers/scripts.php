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

  function convertEntriesToPNG($offset, $limit)
  {
    set_time_limit( 30000000000000 );
    ini_set('memory_limit', '2G');
    $start = time();

    $this->load->model('file');
    $this->load->helper('file');
    $this->load->library('s3');
    $this->load->library('image_lib');
    $this->s3->setContainerBucket('htw');

    $this->db->query('DELETE FROM files WHERE type<>13');
    $this->db->query('DELETE FROM files ORDER BY id ASC LIMIT '.$offset);
    $id = $this->db->query('SELECT id FROM files ORDER BY id ASC LIMIT '.($limit-1).',1');
    $id = $id->row()->id;
    $this->db->query('DELETE FROM files WHERE id > '.$id);
    $res = $this->db->query('SELECT * FROM files ORDER BY id ASC');

    $errors = '';
    $i = 0;
    foreach ($res->result() as $file)
    {
      $i++;
      if( !empty( $file->hashed_name ) )
      {
        $this->file->load( $file );

        $file = 'application/tmp/'.$this->file->hashed_name;
        $new_file_name = substr($this->file->hashed_name, 0, strlen($this->file->hashed_name) - 3).'png';
        $new_file = 'application/tmp/'.$new_file_name;

        $content = $this->s3->getObject( $this->file->hashed_name, $this->file->type()->bucket );
        file_put_contents($file, $content);

        $mime = $this->file->get_mime_by_info($file);
        if(($mime == 'image/jpeg' || $mime == 'image/gif') && get_mime_by_extension($file) != 'image/png')
        {
          $this->image_lib->clear();
          $config['quality'] = 100;
          $config['source_image'] = $file;
          $config['new_image'] = $new_file;

          $this->image_lib->initialize($config);
          $this->image_lib->convert();

          $contents = file_get_contents($new_file);
          $file_type = $this->file->get_mime_by_info($new_file);
          $this->s3->putObject($new_file_name, $contents, $this->file->type()->bucket, 'authenticated-read', $file_type, null, true);

          $this->file->hashed_name = $new_file_name;
          $this->file->save();

          $this->createThumbPNG($new_file, $this->file, 350, './application/files/entry.png');
          $this->createThumbPNG($new_file, $this->file, 100, './application/files/entry-small.png', 'small_thumb_bucket');

          unlink( $file );
          unlink( $new_file );
        }
        else if($mime == 'image/png' && get_mime_by_extension($file) == 'image/png' )
        {
          $this->createThumbPNG($file, $this->file, 350, './application/files/entry.png');
          $this->createThumbPNG($file, $this->file, 100, './application/files/entry-small.png', 'small_thumb_bucket');

          unlink($file);
        }
        else
        {
          echo 'Error: '.$this->file->hashed_name.' : '.$mime.'<br />';
          $errors .= 'Error: '.$this->file->hashed_name.' : '.$mime."\n";
        }
      }
    }
    $end = time();
    echo 'The script took '.($end-$start).' seconds. The average time per item was '.($end-$start)/(double)$i.' seconds';

    exec('mysqldump -u root htw -t files >> '.getcwd().'/application/tmp/entries_png_files_table.sql 2>&1');

    $file = gzopen('application/tmp/entries_png_errors.gz', 'w9');
    gzwrite($file, $errors);
    gzclose($file);
  }

  // Private function for convertEntriesToPNG
  private function createThumbPNG($location, $file, $size = 190, $watermark_image = null, $thumbBucketName = null)
  {
    $thumb = 'application/tmp/thumb_'.$file->hashed_name;
    // Resizes image to 190px max on height or width while maintaining aspect ratio
    unset($image_config);
    $image_config['image_library'] = 'gd2';
    $image_config['quality'] = 100;
    $image_config['source_image'] = $location;
    $image_config['new_image'] = $thumb;
    $image_config['width'] = $size;
    $image_config['height'] = $size;
    $image_config['maintain_ratio'] = true;

    // Overlays the resized image onto a blank background
    if($watermark_image != null)
    {
      unset($watermark_config);
      $watermark_config['quality'] = 100;
      $watermark_config['source_image'] = $watermark_image;
      $watermark_config['wm_overlay_path'] = $thumb;
      $watermark_config['wm_opacity'] = 100;
      $watermark_config['wm_vrt_alignment'] = 'middle';
      $watermark_config['wm_hor_alignment'] = 'center';
      $watermark_config['new_image'] = $thumb;
    }

    if(!empty($thumbBucketName))
      $bucketname = $file->type()->$thumbBucketName;
    else
      $bucketname = $file->type()->thumb_bucket;

    $this->image_lib->clear();
    $this->image_lib->initialize($image_config);
    $success = false;
    if($this->image_lib->resize())
    {
      if($watermark_image != null)
      {
        $this->image_lib->clear();
        $this->image_lib->initialize($watermark_config);
        $this->image_lib->image_overlay();
      }
      $objectdata = file_get_contents($image_config['new_image']);
      $content_type = $file->get_mime_by_info($image_config['new_image']);

      if($this->s3->putObject($file->hashed_name, $objectdata, $bucketname, 'authenticated-read', $content_type, null, true))
        $success = true;
    }

    if($success)
      unlink($thumb);

    return $success;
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

    for($i=0;$i<$entries;$i++)
    {
      $workdiary->clear();

      $workdiary->assignment_id = $assignment_id;
      $workdiary->type = ($next_type != -1) ? $next_type : rand(1, 5);
      $next_type = ($workdiary->type == 4) ? 5 : -1;
      if($workdiary->type == 3)
        continue;
      $workdiary->status = rand(0, 5);
      $start = mt_rand(0, $lorem_len-140);
      $workdiary->comment = substr($lorem, $start, $start+140); 
      $rand_date = mt_rand(strtotime('2012-03-01 00:00:00'),strtotime('2012-03-30 23:59:59'));
      $workdiary->timestamp = date('Y-m-d H:i:s', $rand_date);
      $workdiary->start_timestamp = date('Y-m-d H:i:s', $rand_date);
      $workdiary->end_timestamp = date('Y-m-d H:i:s', $rand_date);

      $workdiary->save();
    }

  function fixContests()
  {
    $this->load->model('project');
    $projects = $this->project->db->where('start_date is not null', null)->where('refunded', 0)->get('dt_projects')->result();

    foreach( $projects as $project )
    {
      $this->project->load( $project );
      $this->project->initializeProject($this->project->project_type_id, $this->project->budget_type_id);
      $gp_id = $this->project->project_get_project_id();
      $invoice = $this->db->where('secondary_user_id is null', null)->where('project_id', $gp_id)->like('note', 'starting')->get('invoices')->row();
      $p_fee = $this->project->tourneyCharge() + $this->project->fees();
      $i_fee = $invoice->amt_htw;
      if( $p_fee > $i_fee )
        $this->db->update('invoices', array('amt_htw'=> $p_fee), array('id'=> $invoice->id) );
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
    exit();
  }
}

