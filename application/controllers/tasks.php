<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the Task controller
 *
 * Script authentication by script_auth helper in constructor.
 *
 * @package HTW
 */
class Tasks extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->load->library('email');

    $this->load->helper('script_auth');
    script_auth();

    // disable session batch write because we make echo a lot in this
    // controller, this controller isn't meant for normal users
    $ci->session->batch_write = false;

    // bump memory limit for the entire controller
    ini_set('memory_limit', '-1');
  }

  /**
   * session garbage collection
   *
   * Pass $full_scan into sess_gc.  If $full_scan is true, or if it is
   * the verification value, sess_gc will do a full scan across the
   * session table to determine which rows to delete.
   *
   * @param bool
   */
  function sessionGC($full_scan = false, $verification = null)
  {
    // call manual session garbage collection because it won't be done
    // automatically any more
    $this->session->sess_gc($full_scan);
  }

  function sendEmails($verification = null)
  {
    if ( ENVIRONMENT == 'production' )
    {
      $config = array(
        'mailtype' => 'html',
        'newline'  => "\r\n"
      );
    }
    else
    {
      $config = array(
        'protocol' => 'smtp',
        'smtp_host' => 'ssl://edge27.inmotionhosting.com',
        'smtp_port' => 465,
        'smtp_user' => 'sendmail@hiretheworld.com',
        'smtp_pass' => 'i~Vd=d{tJWgS',
        'mailtype' => 'html',
        'newline' => "\r\n"
      );
    }

    $this->email->initialize($config);
    $time = time();

    // Set the in_process time to now for all the queue entries we'll
    // be trying to process.  If we don't end up processing the message,
    // the in_process value will be reset to 0.
    // - limit the number of emails processed per call to this function
    // - disable retries (failed > 0) for now until we sort out the
    //   email problem
    $this->db->update('email_queue', array('in_process' => $time), array('in_process <' => $time - (60 * 60), 'failed' => 0));
    $emails = $this->db->from('email_queue')->where('in_process', $time)->limit(10000)->get()->result();

    $processed_email_ids = array();
    $failed_email_ids = array();

    foreach ($emails as $key => $email)
    {
      if (preg_match('/\.disabled$/', $email->to))
      {
        continue;
      }

      // for every 500 emails, extend the execution time limit by 30
      // seconds
      if ($key % 500 == 0)
      {
        set_time_limit(30);

        // Do database processing in chunks in case we run out of
        // memory before we reach the end of the function.  The rest of
        // this condition body is

        // delete all processed emails
        if (count($processed_email_ids))
        {
          $this->db->where_in('id', $processed_email_ids);
          $this->db->delete('email_queue');

          // reset list
          $processed_email_ids = array();
        }

        // increment fail counter for failed emails
        if (count($failed_email_ids))
        {
          $this->db->where_in('id', $failed_email_ids);
          $this->db->set('failed', 'failed + 1', false);
          $this->db->update('email_queue');

          // reset list
          $failed_email_ids = array();
        }

      }

      $this->email->clear(true);
      $this->email->from($email->from, $email->from_label);
      $this->email->to($email->to, $email->to_label);
      $this->email->reply_to($email->reply_to, $email->reply_to_label);
      $this->email->subject($email->subject);
      $this->email->bcc($email->bcc);
      $this->email->message($email->body);

      if (!is_null($email->attachment))
      {
        $this->email->attach($email->attachment);
      }

      if ($this->email->send())
      {
        // eventually remove all processed emails from the queue
        $processed_email_ids[] = $email->id;
      }
      else
      {
        // log failure
        $failed_email_ids[] = $email->id;
      }

    }

    // delete all processed emails
    if (count($processed_email_ids))
    {
      $this->db->where_in('id', $processed_email_ids);
      $this->db->delete('email_queue');
    }

    // increment fail counter for failed emails
    if (count($failed_email_ids))
    {
      $this->db->where_in('id', $failed_email_ids);
      $this->db->set('failed', 'failed + 1', false);
      $this->db->update('email_queue');
    }

    // reset in_process to 0 for all remaining emails (excluding failed
    // emails
    $this->db->update('email_queue', array('in_process' => 0), array('in_process' => $time, 'failed' => 0));
  }

  /**
   * process subscriptions for new jobs and contests (and email them out)
   *
   * Optionally pass in $user_id to process subscriptions just for that
   * user.
   */
  function processSubscriptions($verification = null, $user_id = null)
  {
    $now = time();
    $one_day_in_seconds = 60 * 60 *24;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'category', 'systemproject', 'userfilter', 'Subscription', 'SystemLog'));

    $options = new stdClass;
    $options->show_name = true;

    $number_of_users = 0;
    $projectTotals = $this->systemproject->getContestTotals();

    $subscriptions = subscription::getPendingSubscriptions($user_id, 100, 50004);
    foreach( $subscriptions as $subscription )
    {
      $process_time = 'regular';

      $user_id = $subscription->user_id;
      if( empty($user_id) ) continue;

      // Get the absolute time difference for the last time the
      // user was online, so we can decide whether to process
      // this user's subscription or not
      $atdf = $this->db->select('atdf_last_online')->from('bp_user_stats')->where('user_id', $user_id)->get();
      if( $atdf->num_rows == 1 )
      {
        $atdf = $atdf->row()->atdf_last_online;
        // If atdf is null, then the user has not been online for a very long time
        // We'll treat them the same as people that haven't logged in the last 28 days
        if( is_null($atdf) || floor( $atdf / $one_day_in_seconds ) >= 28 )
          $process_time = 'monthly';
        elseif( floor( $atdf / $one_day_in_seconds ) >= 14 )
          $process_time = 'bi-weekly';
        elseif( floor( $atdf / $one_day_in_seconds ) >= 7 )
          $process_time = 'weekly';
        else
          $process_time = 'regular';
      }
      // If there are no rows in the bp table for this user
      // then we know that they have registered in the past
      // hour, therefore we'll process their subscriptions regularly
      else
        $process_time = 'regular';

      // Now get the subscription for this user and see if we have to run it
      $last_processed = strtotime($subscription->processed);
      $data['process_frequency'] = false;
      if( $process_time == 'regular' )
        $next_process_time = $now;
      elseif( $process_time == 'weekly' )
      {
        $data['process_frequency'] = 'once a week';
        $next_process_time = $last_processed + ( 7 * 24 * 60 * 60 );
      }
      elseif( $process_time == 'bi-weekly' )
      {
        $data['process_frequency'] = 'once every two weeks';
        $next_process_time = $last_processed + ( 14 * 24 * 60 * 60 );
      }
      elseif( $process_time == 'monthly' )
      {
        $data['process_frequency'] = 'once every four weeks';
        $next_process_time = $last_processed + ( 28 * 24 * 60 * 60 );
      }

      // Only process the subscriptions if the next processed time has passed
      if( $next_process_time <= $now )
      {
        $logEntries = subscription::runPendingSubscriptions($user_id, 100, 50004, $options, $subscription); //This is the object_type and message_type for new jobs/contests subscriptions
        if( count($logEntries) )
        {
          // load each user individually
          $this->HTW_User->read($user_id);

          // emit email through standard email view
          $ci = &get_instance();
          $query = "SELECT d.id AS id, d.name AS name, t.name AS type, SUM(p.amount) AS total, e.entries AS entries FROM dt_projects d JOIN dt_project_types t ON d.project_type_id = t.id JOIN dt_prizes p ON d.id = p.project_id LEFT JOIN (SELECT d.id AS id, COUNT(e.id) AS entries FROM dt_projects d JOIN dt_entries e ON d.id = e.project_id WHERE e.deleted = 0 AND e.withdrawn = 0 GROUP BY d.id) e ON d.id = e.id WHERE d.status = 2 AND d.start_date IS NOT NULL GROUP BY d.id ORDER BY e.entries ASC;";
          $open_contest = $ci->db->query($query)->result();
          $data['contest_array'] = $open_contest;

          $data['subject'] = 'New Projects at HiretheWorld';
          $data['recipients'] = $this->HTW_User->email_address;

          $data['prizeTotal'] = $projectTotals->prize_total;
          $data['categoryObject'] = $this->category;
          $data['userfilter'] = $this->userfilter;
          $data['contestCount'] = $projectTotals->project_count;

          $data['logEntries'] = $logEntries;
          $data['user'] = $this->HTW_User;
          $data['email_type'] = 124;
          sendMassEmail('emails/batch-projects', $data);
          $number_of_users++;

          // increase timeout
          if ($number_of_users % 100 == 0)
          {
            set_time_limit(30);
          }

        }
      }
    }
    sendCronEmail(__FUNCTION__, $number_of_users);
  }

  /**
   * process ledger pending transactions
   */
  function processLedgerPendingTransactions($verification = null)
  {
    $this->load->model_only('Ledger');
    Ledger::completeTransfer();

    $this->load->model_only('Invoice');
    Invoice::refreshPending();

    echo 'done';
  }

  /**
   * sends pending files to S3 storage.
   */
  public function sendFilesToS3($verification = null, $verbose = false)
  {
ini_set('memory_limit', '1024M');
    $this->load->model('file');
    $conditions = array('status' => 0); // Ready files
    $files = $this->file->get($conditions);
    foreach( $files as $file )
    {
      try{ 
      	$this->file->read($file->id);
      	if( $verbose ) echo $this->file->name;
		$res = $this->file->saveToS3();
      		if( $verbose )
      		{
       			if( $res ) echo ' ...OK</br>';
        		else echo ' ...FAILED</br>';
      		}
    	} catch( Exception $e ) {
		continue;
	}
	}
    if( $verbose ) echo 'Done';
  }

  /**
   * checks if all sent files exist on S3
   */
  public function confirmFilesOnS3($verification = null, $verbose = false)
  {
ini_set('memory_limit', '1024M');
    $this->load->model('file');
    $conditions = array('status' => 1); // Sent files
    $this->db->limit(500); // No more than 50 requests at a time.
    $files = $this->file->get($conditions);
    foreach( $files as $file )
    {
      $this->file->read($file->id);
      if( $verbose ) echo $this->file->name;

      if( $this->file->checkOnS3() )
      {
        $this->file->confirm();
        if( $verbose ) echo ' ...OK</br>';
      }
      else
      {
        $this->file->resend();
        if( $verbose ) echo ' ...FAILED</br>';
      }
    }
    if( $verbose ) echo 'Done';
  }

  // Run this script nightly to produce the new sitemap files for search engines
  function generateXMLSitemap($verification = null)
  {
    $newLine = '<br />';

    $base_location = 'sitemaps/';
    $base_url = site_url('sitemaps/');
    $sitemapindex_location = 'sitemaps/';

    $this->load->helper('xml');
    $this->load->helper('file');

    echo 'Generating XML Sitemap'.$newLine;
    $sitemapxml = xml_dom('UTF-8');
    $sitemapindex = xml_add_child($sitemapxml, 'sitemapindex');
    xml_add_attribute($sitemapindex, 'xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

    $sitemap = xml_add_child($sitemapindex, 'sitemap');
    xml_add_child($sitemap, 'loc', $base_url.'sitemap-static.xml');
    xml_add_child($sitemap, 'lastmod', date(DATE_W3C));


    echo 'Setting up reference arrays'.$newLine;
    $this->db->select('id, name');
    $categories_db = $this->db->get('categories');
    $categories = array();
    foreach ($categories_db->result() as $row)
    {
      $categories[$row->id] = $row->name;
    }

    $this->db->where('category_id > 0');
    $this->db->select('id, category_id');

    $this->db->select('id, name');
    $project_types_db = $this->db->get('dt_project_types');
    $project_types = array();
    foreach ($project_types_db->result() as $row)
    {
      $project_types[$row->id] = $row->name;
    }

    echo 'Generating Jobs XML'.$newLine;

    $this->db->where('`deleted` = 0 AND `private` = 0 AND `status` IN (2,4) AND `last_change_date` IS NOT NULL AND category_id IS NOT NULL AND category_id IN (SELECT id FROM categories)');
    $this->db->from('fr_jobs');
    $count = $this->db->count_all_results();

    $perFile = 10000;

    for($i = 0; $i < ceil($count/$perFile); $i++)
    {
      $this->db->where('`deleted` = 0 AND `private` = 0 AND `status` IN (2,4) AND `last_change_date` IS NOT NULL AND category_id IS NOT NULL AND category_id IN (SELECT id FROM categories)');
      $this->db->limit($perFile, $i*$perFile);
      $result = $this->db->get('fr_jobs');

      $xml = xml_dom('UTF-8');
      $urlset = xml_add_child($xml, 'urlset');
      xml_add_attribute($urlset, 'xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

      foreach ($result->result() as $row)
      {
        if( $row->status == 2)
        {
          $changefreq = 'monthly';
          $priority = '0.5';
        }
        else
        {
          $changefreq = 'daily';
          $priority = '0.8';
        }

        $url = xml_add_child($urlset, 'url');
        xml_add_child(
          $url,
          'loc', site_url(
              pre_ci_run_db_routing_helper_url_segment($categories[$row->category_id]).
              '/projects/'.
              pre_ci_run_db_routing_helper_url_segment($row->title).
              '/view/'.$row->id.'/'
            )
        );
        xml_add_child($url, 'lastmod', substr($row->last_change_date, 0, 10));
        xml_add_child($url, 'changefreq', $changefreq);
        xml_add_child($url, 'priority', $priority);
      }
      $data = xml_print($xml, true, false);

      // Write File
      $file = gzopen($base_location.'jobs-'.$i.'.xml.gz', 'w9');
      gzwrite($file, $data);
      gzclose($file);
      echo 'Jobs File-'.$i.' Written!'.$newLine;

      $sitemap = xml_add_child($sitemapindex, 'sitemap');
      xml_add_child($sitemap, 'loc', $base_url.'jobs-'.$i.'.xml.gz');
      xml_add_child($sitemap, 'lastmod', date(DATE_W3C));
    }
    echo 'Finished Generating Jobs XML!'.$newLine;

    echo 'Generating Contests XML'.$newLine;
    $this->db->where('`deleted` = 0 AND start_date IS NOT NULL AND `draft` = 0 AND `status` IN (2,3,4) AND id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))');
    $this->db->from('dt_projects');
    $count = $this->db->count_all_results();

    $perFile = 10000;
    $entry_files = 0;

    for($i = 0; $i < ceil($count/$perFile); $i++)
    {
      $xml = xml_dom('UTF-8');
      $urlset = xml_add_child($xml, 'urlset');
      xml_add_attribute($urlset, 'xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

      $xml_entry = xml_dom('UTF-8');
      $urlset_entry = xml_add_child($xml_entry, 'urlset');
      xml_add_attribute($urlset_entry, 'xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
      $entry_count = 0;

      $this->db->where('`deleted` = 0 AND start_date IS NOT NULL AND `draft` = 0 AND `status` IN (2,3,4) AND id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))');
      $this->db->limit($perFile, $i*$perFile);
      $result = $this->db->get('dt_projects');
      foreach ($result->result() as $row)
      {
        if( $row->status == 2)
        {
          $changefreq = 'daily';
          $priority = '0.8';
        }
        else if( $row->status == 3)
        {
          $changefreq = 'weekly';
          $priority = '0.7';
        }
        {
          $changefreq = 'monthly';
          $priority = '0.5';
        }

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

        $change_date = substr($change_date, 0, 10);

        $url = xml_add_child($urlset, 'url');
        xml_add_child(
          $url,
          'loc', site_url(
              pre_ci_run_db_routing_helper_url_segment($project_types[$row->project_type_id].' Design').
              '/contests/'.
              pre_ci_run_db_routing_helper_url_segment($row->name).
              '/'.$row->id.'/'
            )
        );
        xml_add_child($url, 'lastmod', $change_date);
        xml_add_child($url, 'changefreq', $changefreq);
        xml_add_child($url, 'priority', $priority);

        echo 'Generating sitemap for Contest Entries'.$newLine;
        $this->db->from('dt_entries');
        $this->db->join('users', 'dt_entries.designer_id = users.id');
        $this->db->where(array('project_id' => $row->id, 'deleted' => 0, 'withdrawn' => 0, 'date >' => 0));

        $result2 = $this->db->select('dt_entries.id, users.user_name, dt_entries.date')->get();
        foreach ($result2->result() as $row2)
        {
          $url_entry = xml_add_child($urlset_entry, 'url');
          xml_add_child(
            $url_entry,
            'loc', site_url(
                pre_ci_run_db_routing_helper_url_segment($project_types[$row->project_type_id].' Design').'/'.
                'contests/'.
                pre_ci_run_db_routing_helper_url_segment($row->name).'/'.
                pre_ci_run_db_routing_helper_url_segment($row2->user_name).'/'.
                'entry/'.
                $row2->id.'/'
              )
          );
          xml_add_child($url_entry, 'lastmod', substr($row2->date, 0, 10));
          xml_add_child($url_entry, 'changefreq', 'monthly');
          xml_add_child($url_entry, 'priority', '0.5');

          $entry_count++;
          if($entry_count == $perFile)
          {
            $data_entry = xml_print($xml_entry, true, false);
            $file = gzopen($base_location.'design_contests_entries-'.$entry_files.'.xml.gz', 'w9');
            gzwrite($file, $data_entry);
            gzclose($file);
            echo 'Contests Entries File-'.$entry_files.' Written!'.$newLine;
            $sitemap = xml_add_child($sitemapindex, 'sitemap');
            xml_add_child($sitemap, 'loc', $base_url.'design_contests_entries-'.$entry_files.'.xml.gz');
            xml_add_child($sitemap, 'lastmod', date(DATE_W3C));

            $xml_entry = xml_dom('UTF-8');
            $urlset_entry = xml_add_child($xml_entry, 'urlset');
            xml_add_attribute($urlset_entry, 'xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
            $entry_files++;
            $entry_count = 0;
          }
        }
      }
      $data = xml_print($xml, true, false);

      $file = gzopen($base_location.'design_contests-'.$i.'.xml.gz', 'w9');
      gzwrite($file, $data);
      gzclose($file);
      echo 'Contests File-'.$i.' Written!'.$newLine;
      $sitemap = xml_add_child($sitemapindex, 'sitemap');
      xml_add_child($sitemap, 'loc', $base_url.'design_contests-'.$i.'.xml.gz');
      xml_add_child($sitemap, 'lastmod', date(DATE_W3C));
    }

    $data_entry = xml_print($xml_entry, true, false);
    $file = gzopen($base_location.'design_contests_entries-'.$entry_files.'.xml.gz', 'w9');
    gzwrite($file, $data_entry);
    gzclose($file);
    echo 'Contests Entries File-'.$entry_files.' Written!'.$newLine;
    $sitemap = xml_add_child($sitemapindex, 'sitemap');
    xml_add_child($sitemap, 'loc', $base_url.'design_contests_entries-'.$entry_files.'.xml.gz');
    xml_add_child($sitemap, 'lastmod', date(DATE_W3C));
    echo 'Finished Generating Contests XML!'.$newLine;

    echo 'Generating Profiles XML'.$newLine;
    $this->db->where('`private` = 0 AND `last_active` > 0');
    $this->db->from('users');
    $count = $this->db->count_all_results();

    $perFile = 10000;

    for($i = 0; $i < ceil($count/$perFile); $i++)
    {
      $xml = xml_dom('UTF-8');
      $urlset = xml_add_child($xml, 'urlset');
      xml_add_attribute($urlset, 'xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

      $this->db->where('`private` = 0 AND `last_active` > 0');
      $this->db->limit($perFile, $i*$perFile);
      $result = $this->db->get('users');
      foreach ($result->result() as $row)
      {
        $url = xml_add_child($urlset, 'url');
        xml_add_child($url, 'loc', site_url('profile/'.$row->user_name.'/'));
        xml_add_child($url, 'lastmod', substr($row->last_active, 0, 10));
        xml_add_child($url, 'changefreq', 'weekly');
        xml_add_child($url, 'priority', '0.5');
      }
      $data = xml_print($xml, true, false);

      $file = gzopen($base_location.'profiles-'.$i.'.xml.gz', 'w9');
      gzwrite($file, $data);
      gzclose($file);
      echo 'Profiles File-'.$i.' Written!'.$newLine;
      $sitemap = xml_add_child($sitemapindex, 'sitemap');
      xml_add_child($sitemap, 'loc', $base_url.'profiles-'.$i.'.xml.gz');
      xml_add_child($sitemap, 'lastmod', date(DATE_W3C));
    }
    echo 'Finished Generating Profiles XML!'.$newLine;


    if(!write_file($sitemapindex_location.'sitemap.xml', xml_print($sitemapxml, true)))
      echo 'COULD NOT WRITE XML SITEMAP!'.$newLine;
    else
      echo 'XML Sitemap Written!'.$newLine;

    echo 'Finished Generating XML Sitemap'.$newLine;

    echo 'Exiting'.$newLine;
  }

  // Creates cropped images from winning design contest entries to display on the front page
  function generateMarketingThumbnails($verification = null)
  {
    $this->load->library('image_lib');
    $this->load->library('s3');
    $this->load->model('file');

    // tmp/thumbs must exist
    mkdir_p('application/tmp/thumbs');

    $this->db->select('entry_id, hashed_name, temp_path, status, x1, x2, y1, y2');
    $this->db->from('mkt_metadata_contest_thumbs');
    $this->db->join('files', 'entry_id=source_id');
    $this->db->where('type', $this->file->type('dce')->id);
    $this->db->where('changed', 1);

    $res = $this->db->get();

    foreach($res->result() as $row)
    {
      // Grab File From S3
      if ($row->status == File::$_STATUS['confirmed'])
      {
        $image = $this->s3->getObject($row->hashed_name, 'dt-contest-entries');
        $location = 'application/tmp/'.$row->hashed_name;

        $dirname = dirname($location);
        mkdir_p($dirname);

        file_put_contents($location, $image);
        $cleanup_temp_location = true;
      }
      else
      {
        $location = $row->temp_path;
        $cleanup_temp_location = false;
      }

      // Create Thumbnail
      $thumb = 'application/tmp/' . $this->file->type('dccf')->bucket . '/'.$row->hashed_name;

      unset($crop_config);
      $crop_config['quality'] = 100;
      $crop_config['source_image'] = $location;
      $crop_config['new_image'] = $thumb;
      $crop_config['x_axis'] = $row->x1;
      $crop_config['y_axis'] = $row->y1;
      $crop_config['width'] = $row->x2 - $row->x1;
      $crop_config['height'] = $row->y2 - $row->y1;
      $crop_config['maintain_ratio'] = false;

      unset($resize_config);
      $resize_config['quality'] = 100;
      $resize_config['source_image'] = $thumb;
      $resize_config['new_image'] = $thumb;
      $resize_config['width'] = 250;
      $resize_config['height'] = 250;
      $resize_config['maintain_ratio'] = true;

      // remember that the watermark image size determines the size of
      // the final image!  ($resize_config width and height should be
      // the dimensions of the watermark image)

      unset($watermark_config);
      $watermark_config['quality'] = 100;
      $watermark_config['source_image'] = './mkt/images/contest_entry_crop_overlay.png';
      $watermark_config['wm_overlay_path'] = $thumb;
      $watermark_config['wm_opacity'] = 100;
      $watermark_config['wm_vrt_alignment'] = 'middle';
      $watermark_config['wm_hor_alignment'] = 'center';
      $watermark_config['new_image'] = $thumb;

      $this->image_lib->clear();
      $this->image_lib->initialize($crop_config);

      $dirname = dirname($thumb);
      mkdir_p($dirname);

      if(!$this->image_lib->crop())
      {
        echo 'Error cropping';
        echo $this->image_lib->display_errors();

        if ($cleanup_temp_location)
        {
          rmdir_p($location);
        }

        continue;
      }

      $this->image_lib->clear();
      $this->image_lib->initialize($resize_config);
      if(!$this->image_lib->resize())
      {
        echo 'Error resizing';
        echo $this->image_lib->display_errors();
        unlink($thumb);

        if ($cleanup_temp_location)
        {
          rmdir_p($location);
        }

        continue;
      }

      $this->image_lib->clear();
      $this->image_lib->initialize($watermark_config);
      if(!$this->image_lib->image_overlay())
      {
        echo 'Error overlaying';
        echo $this->image_lib->display_errors();
        unlink($thumb);

        if ($cleanup_temp_location)
        {
          rmdir_p($location);
        }

        continue;
      }

      // done with thumbnail creation
      if ($cleanup_temp_location)
      {
        rmdir_p($location);
      }

      // mark that we've processed the thumbnail
      $this->db->where('entry_id', $row->entry_id);
      $this->db->update('mkt_metadata_contest_thumbs', array('changed' => 0));

      // upload file to s3
      $this->file->read(array('source_id' => $row->entry_id, 'type' => $this->file->type('dce')->id));

      $file_data = array();
      $thumb = realpath($thumb);

      $file_data['file_name'] = $this->file->hashed_name;
      $file_data['orig_name'] = $this->file->name;
      $file_data['full_path'] = $thumb;
      $file_data['file_path'] = dirname($thumb);
      $file_data['raw_name'] = $this->file->name;
      $file_data['no_rename'] = true;

      // read the thumb file (if it exists) so we can retain the record
      // id
      $thumb_file = $this->load->model_temp('file', true);
      $thumb_file->read(array('source_id' => $row->entry_id, 'type' => $this->file->type('dccf')->id));
      $thumb_file->uploadFromServer($file_data, $this->file->source_id, 'dccf');
    }

  }

  // Updates the credibility numbers which are shown on the home page
  function updateCredibilityNumbers($verification = null)
  {
    $this->load->library('s3');
    $this->s3->setContainerBucket('htw-mkt');
    $this->load->model('file');
    $this->load->model('project');

    // Get the last country & entry counts
    $last_entry_count = intval(str_replace(',', '', fgets(fopen('./mkt/static/includes/credibility_numbers/entries.txt', 'r'))));
    $last_country_count = intval(str_replace(',', '', fgets(fopen('./mkt/static/includes/credibility_numbers/countries.txt', 'r'))));

    // Get current entry count
    $res = $this->db->query('SELECT COUNT(*) AS total FROM dt_entries;');
    if($res->num_rows() > 0) {
      $row = $res->row();
      $current_entry_count = $row->total;
    }

    // Get current country count
    $res = $this->db->query('SELECT COUNT(DISTINCT countries.id) AS total FROM users '.
      'INNER JOIN addresses ON users.id = addresses.user_id '.
      'INNER JOIN countries ON countries.id = addresses.country_id '.
      'WHERE country_id IS NOT NULL AND countries.id > 0;');
    if($res->num_rows() > 0) {
      $row = $res->row();
      $current_country_count = $row->total;
    }

    echo '<pre>';
    echo 'Last Entry Count:      '.$last_entry_count."\n";
    echo 'Last Country Count:    '.$last_country_count."\n";
    echo '-----------------------------------'."\n";
    echo 'Current Entry Count:   '.$current_entry_count."\n";
    echo 'Current Country Count: '.$current_country_count."\n";
    echo '</pre>';

    //
    // Only bother doing anything if the counts have changed
    //
    if ($last_entry_count != $current_entry_count) {
      echo 'Updating Entries Count...';
      file_put_contents('./mkt/static/includes/credibility_numbers/entries.txt', number_format($current_entry_count));
      file_put_contents('./mkt/static/includes/credibility_numbers/entries-per-contest.txt', $this->project->averageEntryCount(true));
      file_put_contents('./mkt/static/includes/credibility_numbers/designers-per-contest.txt', $this->project->averageDesignerCount(true));
    }

    if ($last_country_count != $current_country_count) {
      echo 'Updating Countries Count...';
      $res = $this->db->query('SELECT COUNT(*) AS total, countries.code AS country_name FROM users '.
      'INNER JOIN addresses ON users.id = addresses.user_id INNER JOIN countries ON countries.id = addresses.country_id '.
      'WHERE country_id IS NOT NULL AND countries.id > 0 GROUP BY country_name ORDER BY COUNT(*) desc;');
      $country_codes = '';
      $counts = '';

      foreach($res->result() as $row)
      {
        $country_codes .= $row->country_name;
        $counts .= $row->total.',';
      }

      $counts = substr($counts, 0, strlen($counts) - 1);

      $url = 'http://chart.apis.google.com/chart'.
     '?chf=bg,s,FFFFFF'.
     '&chs=270x135'.
     '&cht=t'.
     '&chco=ffffff,e6f1f8,cee4f2,b5d6eb,9dc9e5,84bbde,6baed8,52a0d1,3a93cb,2185c4,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be,0978be'.
     '&chld='.$country_codes.
     '&chd=t:'.$counts.
     '&chtm=world';

      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
      curl_setopt($ch, CURLOPT_HEADER, 0);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      file_put_contents('./mkt/images/home4/htw-users-chart.png', curl_exec($ch));

      // Upload the chart to the S3 marketing bucket

      // increase the memory limit by (n) times the file upload size
      // - n > 1: currently 3 because memory is not handled very
      //   efficiently
      $file_size = filesize('./mkt/images/home4/htw-users-chart.png');
      $memory_limit = ini_get('memory_limit');
      if( preg_match('/(\d+)M/u', $memory_limit, $matches) )
      {
        $memory_limit = $matches[1] * 1024 * 1024;
      }

      $old_memory_limit = $memory_limit;
      $memory_limit += ($file_size * 3);
      ini_set('memory_limit', $memory_limit);

      // buffer file in memory to pass into the s3 library
      $contents = file_get_contents('./mkt/images/home4/htw-users-chart.png');
      $file_type = $this->file->get_mime_by_info('./mkt/images/home4/htw-users-chart.png');
      $this->s3->putObject('htw-users-chart.png', $contents, 'images/home4', 'public-read', $file_type, null, true);

      // restore old memory limit to make sure we don't leak
      ini_set('memory_limit', $old_memory_limit);
      file_put_contents('./mkt/static/includes/credibility_numbers/countries.txt', $current_country_count);
    }
    echo 'Done updating credibility numbers.';
  }

  /**
  * Welcome email to potential employers
  */
  public function welcomeEmail($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 10, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['new_user']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);

      if( $this->dt_user->isClient() )
      {
        $data['subject'] = 'Welcome to HiretheWorld';
        $data['view'] = 'emails/new-employer';
        $data['user_name'] = $this->dt_user->user_name;
        $data['exclude_header'] = true;
        $data['exclude_footer'] = true;
        $data['email_type'] = 132;
        $data['user'] = $this->dt_user;
        $this->project->clear();
        if( $this->dt_user->numberOfContests('client', 'Draft') > 0 )
        {
          $this->project->read( array('owner_id'=>$this->dt_user->id, 'status'=>1, 'start_date IS NULL'=>null) );
          if( $this->project->exists() )
            $data['project'] = $this->project;
        }
      }
      else
      {
        // Send a confirmation email
        $data['user'] = $this->dt_user;
        $data['subject'] = 'HiretheWorld Account Information and Email Confirmation';
        $data['view'] = 'emails/confirmation';
        $data['email_type'] = 100;;
      }
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * An email from the CEO after abotu 4 minutes of saving a draft
  */
  public function ceoEmail($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['ceo_checkin']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      // Personal emails should only go out monday - friday
      // 834am to 5:13pm PST
      if
      (
        date('l') == 'Saturday' ||
        date('l') == 'Sunday' ||
        time() < strtotime('today 8:34 am') ||
        time() > strtotime('today 5:13pm')
      )
      {
        $this->Subscription->trigger_time = dbtime( strtotime('tomorrow 8:34am') );
        $this->Subscription->save();
        continue;
      }

      if( !$this->project->exists() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }

      $data['subject'] = 'Allow me to introduce myself';
      $data['view'] = 'emails/ceo-email';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 133;
      $data['user'] = $this->dt_user;
      $data['from'] = 'terry@hiretheworld.com';
      $data['from_name'] = 'Terry Beech';
      $data['reply_to'] = 'terry@hiretheworld.com';
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_marketing_checkin']), $this->project->id, 1, true, dbtime( strtotime('+57 minutes')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * Welcome email to potential employers
  */
  public function firstContestCheckin($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_marketing_checkin']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      // Personal emails should only go out monday - friday
      // 834am to 5:13pm PST
      if
      (
        date('l') == 'Saturday' ||
        date('l') == 'Sunday' ||
        time() < strtotime('today 8:34 am') ||
        time() > strtotime('today 5:13pm')
      )
      {
        $this->Subscription->trigger_time = dbtime( strtotime('tomorrow 8:34am') );
        $this->Subscription->save();
        continue;
      }

      if( !$this->project->exists() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'Contest check in';
      $data['view'] = 'emails/contest-checkin-1';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 134;
      $data['user'] = $this->dt_user;
      $data['from'] = 'andrew@hiretheworld.com';
      $data['from_name'] = 'Andrew King';
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_reminder']), $this->project->id, 1, true, dbtime( strtotime('+45 hours')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * Welcome email to potential employers
  */
  public function firstContestReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_reminder']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }

      $data['subject'] = 'Only 3 steps to go!';
      $data['view'] = 'emails/contest-reminder-1';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 135;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['second_reminder']), $this->project->id, 1, true, dbtime( strtotime('+72 hours')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * Welcome email to potential employers
  */
  public function secondContestReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['second_reminder']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'A Friendly Reminder: Your design project is minutes away from launching!';
      $data['view'] = 'emails/contest-reminder-2';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 136;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['second_marketing_checkin']), $this->project->id, 1, true, dbtime( strtotime('+45 hours')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * Welcome email to potential employers
  */
  public function secondContestCheckin($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['second_marketing_checkin']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      // Personal emails should only go out monday - friday
      // 834am to 5:13pm PST
      if
      (
        date('l') == 'Saturday' ||
        date('l') == 'Sunday' ||
        time() < strtotime('today 8:34 am') ||
        time() > strtotime('today 5:13pm')
      )
      {
        $this->Subscription->trigger_time = dbtime( strtotime('tomorrow 8:34am') );
        $this->Subscription->save();
        continue;
      }

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'Can I help you with anything?';
      $data['view'] = 'emails/contest-checkin-2';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 137;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['from'] = 'andrew@hiretheworld.com';
      $data['from_name'] = 'Andrew King';
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['third_reminder']), $this->project->id, 1, true, dbtime( strtotime('+10 days')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  public function thirdContestReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['third_reminder']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'We\'re feeling generous - Start and save!';
      $data['view'] = 'emails/contest-reminder-3';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 138;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['fourth_reminder']), $this->project->id, 1, true, dbtime( strtotime('+31 days')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  public function fourthContestReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['fourth_reminder']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'Our generous offer still stands - Start and save!';
      $data['view'] = 'emails/contest-reminder-3';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 139;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);

    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
   * pre-expire credit cards
   *
   * One month before a credit card is supposed to expire, create a
   * system log entry for each expiring payment method.
   *
   * Also create a subscription for the owner of the payment method
   * which is set to trigger two weeks before expiry
   */
  function preExpirePaymentMethods($verification = null)
  {
    $this->load->model_only('systemlog');

    $this->load->model('paymentmethod', 'paymentMethod', true);
    $expiring = PaymentMethod::getExpiringIn();
    foreach ($expiring as $data)
    {
      $this->paymentMethod->load($data);

      // check to see if we have a system log event for this pending
      // expiry
      $last_expiring_log = $this->paymentMethod->logLastClassMessage(PaymentMethod::$_LOG_TYPES['payment_method_expiring']);
      if ($last_expiring_log)
      {
        continue;
      }

      $last_expired_log = $this->paymentMethod->logLastClassMessage(PaymentMethod::$_LOG_TYPES['payment_method_expired']);
      if ($last_expired_log)
      {
        continue;
      }

      // create new log entry
      $expiring_log = $this->paymentMethod->logClassMessage(PaymentMethod::$_LOG_TYPES['payment_method_expiring']);

      // create new subscription
      $subscription = $this->load->model_temp('Subscription');
      $subscription->add($this->paymentMethod->user_id, 'PaymentMethod', SystemLog::getMessageOffset('PaymentMethod', PaymentMethod::$_LOG_TYPES['payment_method_expiring']), $this->paymentMethod->id, 1, false, strtotime('-2 weeks', strtotime($this->paymentMethod->expired)));
    }

  }

  /**
   * Sends email for credit card is about to expire
   *
   * @param  int $verification
   */
  function processPreExpirePaymentMethods($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Notification', 'PaymentMethod', 'Subscription', 'SystemLog'));

    $subscriptions = Subscription::getPendingSubscriptions(null, SystemLog::getObjectType('PaymentMethod'), SystemLog::getMessageOffset('PaymentMethod', PaymentMethod::$_LOG_TYPES['payment_method_expiring']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->HTW_User->read($this->Subscription->user_id);

      $messages = SystemLog::getMatchingObjectKeyMessages(SystemLog::getObjectType('PaymentMethod'), SystemLog::getMessageOffset('PaymentMethod', PaymentMethod::$_LOG_TYPES['payment_method_expiring']), $this->Subscription->object_key);
      if (count($messages) == 0)
      {
        continue;
      }

      $data['user'] = $this->HTW_User;
      $data['paymentMethod'] = $this->PaymentMethod->read($this->Subscription->object_key);

      $data['recipients'] = $this->HTW_User->email_address;

      $data['subject'] = 'Payment Method Expiring';
      $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
      $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
      $data['reply_to']['email_address']  = 'support@hiretheworld.com';
      $data['reply_to']['name'] = 'HiretheWorld Team';
      $data['signature'] = notification::$_CUSTOM_SIGNATURE;
      $data['email_type'] = 126;
      sendMassEmail('emails/payment-method-expiring', $data);

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
    }

    sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
   * expire credit cards
   *
   * If the expired date is >= today's date, expire the payment method
   * by setting the status to 'expired'
   */
  function expirePaymentMethods($verification = null)
  {
    // loop through the expired cards so that we can have the chance to
    // set a new primary payment method and to notify somebody
    $this->load->model('paymentmethod', 'paymentMethod', true);
    $expiring = PaymentMethod::getExpiring();
    foreach ($expiring as $data)
    {
      $this->paymentMethod->load($data);

      // log into system log and supercede expiring messages
      $expiring_log = $this->paymentMethod->logClassMessage(PaymentMethod::$_LOG_TYPES['payment_method_expired']);
      SystemLog::setSuccessor($expiring_log->id, 'PaymentMethod', $this->paymentMethod->id, SystemLog::getMessageOffset('PaymentMethod', PaymentMethod::$_LOG_TYPES['payment_method_expiring']));

      // create new subscription
      $subscription = $this->load->model_temp('Subscription');
      $subscription->add($this->paymentMethod->user_id, 'PaymentMethod', SystemLog::getMessageOffset('PaymentMethod', PaymentMethod::$_LOG_TYPES['payment_method_expired']), $this->paymentMethod->id, 1);

      // close the profile because we can't use this profile anymore,
      // but don't set the deleted flag because we still want to show it
      $user_id = $this->paymentMethod->user_id;
      $this->paymentMethod->close();

      $user = $this->load->model_temp('htw_user', true);
      if ($user->read($user_id))
      {
        $user->updateVerifiedPaymentBadge();
      }

      // re-load after close because close modifies the database
      $pk = $this->paymentMethod->getPK();
      $this->paymentMethod->clear();
      $this->paymentMethod->read($pk);

      $this->paymentMethod->deleted = 0;
      $this->paymentMethod->status = PaymentMethod::$_STATUSES['expired'];

      $this->paymentMethod->save();
    }

  }

  /**
   * Sends email for credit card is about to expire
   *
   * @param  int $verification
   */
  function processExpiredPaymentMethods($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Notification', 'PaymentMethod', 'Subscription', 'SystemLog'));

    $subscriptions = Subscription::getPendingSubscriptions(null, SystemLog::getObjectType('PaymentMethod'), SystemLog::getMessageOffset('PaymentMethod', PaymentMethod::$_LOG_TYPES['payment_method_expired']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->HTW_User->read($this->Subscription->user_id);

      $messages = SystemLog::getMatchingObjectKeyMessages(SystemLog::getObjectType('PaymentMethod'), SystemLog::getMessageOffset('PaymentMethod', PaymentMethod::$_LOG_TYPES['payment_method_expired']), $this->Subscription->object_key);
      if (count($messages) == 0)
      {
        continue;
      }

      $data['user'] = $this->HTW_User;
      $data['paymentMethod'] = $this->PaymentMethod->read($this->Subscription->object_key);

      $data['recipients'] = $this->HTW_User->email_address;

      $data['subject'] = 'Payment Method Expired';
      $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
      $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
      $data['reply_to']['email_address']  = 'support@hiretheworld.com';
      $data['reply_to']['name'] = 'HiretheWorld Team';
      $data['signature'] = notification::$_CUSTOM_SIGNATURE;
      $data['email_type'] = 127;
      sendMassEmail('emails/payment-method-expired', $data);

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
    }

    sendCronEmail(__FUNCTION__, $numProcessed);
  }


  /**
   * processContestReferrals
   *
   * creates proposed invoices for new contest referral activity
   */
  function processContestReferrals($verification = null)
  {
    $this->load->model('htw_user', 'user', true);
    $this->load->model('invoice', 'invoice', true);
    $this->load->library('operation');

    //CONTESTS
    $contestReferrals = $this->db->select('i.id AS invoice_id, i.amt_htw, i.project_id, users_referral_connections.*')
                        ->join('users_referral_connections', 'i.user_id = invitee_id AND deleted = 0')
                        ->join('invoices AS i2', 'i.id = i2.parent_invoice AND (i2.action & ' . (invoice::$_ACTION['enumeration_mask'] | invoice::$_ACTION['referral_payment'] | invoice::$_ACTION['flag_fail'] ) .')= ' . (invoice::$_ACTION['subsystem_referral'] | invoice::$_ACTION['referral_payment']), 'left', false)
                        ->where('i2.parent_invoice IS NULL')->where('i.status', 1)
                        ->where('(i.action & ' . (invoice::$_ACTION['enumeration_mask'] | invoice::$_ACTION['dc_payment'] | invoice::$_ACTION['flag_fail'] ) .')=', invoice::$_ACTION['subsystem_dc'] | invoice::$_ACTION['dc_payment'])
                        ->get('invoices AS i')->result();

    foreach ($contestReferrals as $referral)
    {
      $invitee = $this->user->read($referral->invitee_id);
      if(strtotime("+3 months", strtotime($invitee->registration_date)) < strtotime("now"))
      {
        $this->db->where('invitee_id', $referral->invitee_id)->update('users_referral_connections', array('deleted' => 1));
      }
      else
      {
        $amount = $referral->amt_htw*0.5;
        $this->operation->createReferralPayment($referral->invitee_id, $referral->inviter_id, $referral->project_id, $amount, $referral->invoice_id);
      }
    }
  }

  /**
   * processJobReferrals
   *
   * creates proposed invoices for new job referral activity
   */
  function processJobReferrals($verification = null)
  {
    $this->load->model('htw_user', 'user', true);
    $this->load->model('invoice', 'invoice', true);
    $this->load->library('operation');

    //JOBS
    $jobInvoices = array();
    $jobReferrals = $this->db->select('i.id AS invoice_id, i.amt_htw, i.project_id, i.user_id, i.secondary_user_id, users_referral_connections.*')
                    ->join('users_referral_connections', 'i.user_id = invitee_id OR i.secondary_user_id = invitee_id')
                    ->join('invoices AS i2', 'i.id = i2.parent_invoice AND (i2.action & ' . (invoice::$_ACTION['enumeration_mask'] | invoice::$_ACTION['referral_payment'] | invoice::$_ACTION['flag_fail'] ) .')= ' . (invoice::$_ACTION['subsystem_referral'] | invoice::$_ACTION['referral_payment']), 'left', false)
                    ->where('i2.parent_invoice IS NULL')->where(array('i.status' => 1, 'users_referral_connections.deleted' => 0))
                    ->where('(i.action & ' . (invoice::$_ACTION['enumeration_mask'] | invoice::$_ACTION['fr_payment'] | invoice::$_ACTION['flag_fail'] ) .')=', invoice::$_ACTION['subsystem_fr'] | invoice::$_ACTION['fr_payment'])
                    ->get('invoices AS i')->result();
    foreach ($jobReferrals as $referral) {
      $invitee = $this->user->read($referral->invitee_id);
      if(strtotime("+3 months", strtotime($invitee->registration_date)) < strtotime("now"))
      {
        $this->db->where('invitee_id', $referral->invitee_id)->update('users_referral_connections', array('deleted' => 1));
      }
      else
      {
        $jobInvoices[$referral->project_id]['invoice'] = $referral;
        if($referral->user_id == $referral->invitee_id)
          $jobInvoices[$referral->project_id]['employerInviter'] = $referral->inviter_id;
        if($referral->secondary_user_id == $referral->invitee_id)
          $jobInvoices[$referral->project_id]['freelancerInviter'] = $referral->inviter_id;
      }
    }

    foreach ($jobInvoices as $jobId => $referral)
    {
      if(!empty($referral['employerInviter']) && !empty($referral['freelancerInviter']))
      {
        //case where employer and freelancer are both referred
        $amount = $referral['invoice']->amt_htw*0.25;
        $this->operation->createReferralPayment($referral['invoice']->user_id, $referral['employerInviter'], $jobId, $amount, $referral['invoice']->invoice_id);
        $this->operation->createReferralPayment($referral['invoice']->secondary_user_id, $referral['freelancerInviter'], $jobId, $amount, $referral['invoice']->invoice_id);
      }
      elseif(!empty($referral['employerInviter']))
      {
        //case where employer only is referred
        $amount = $referral['invoice']->amt_htw*0.5;
        $this->operation->createReferralPayment($referral['invoice']->user_id, $referral['employerInviter'], $jobId, $amount, $referral['invoice']->invoice_id);
      }
      elseif(!empty($referral['freelancerInviter']))
      {
        //case where freelancer only is referred
        $amount = $referral['invoice']->amt_htw*0.5;
        $this->operation->createReferralPayment($referral['invoice']->secondary_user_id, $referral['freelancerInviter'], $jobId, $amount, $referral['invoice']->invoice_id);
      }
    }
  }

  /**
   * processReferralPayments
   *
   * Pays out referral payments to invoices that have passed their trigger date
   */
  function processReferralPayments($verification = null)
  {
    $this->load->model(array('ledger', 'invoice'));
    $this->load->library('operation');
    $invoices = $this->db->select('id')->where('(invoices.action & ' . (invoice::$_ACTION['enumeration_mask'] | invoice::$_ACTION['referral_payment'] | invoice::$_ACTION['flag_fail'] ) .')=', invoice::$_ACTION['subsystem_referral'] | invoice::$_ACTION['referral_payment'])->where(array('trigger_date <' => dbtime(), 'status' => Ledger::$_STATUS['proposed']))->get('invoices')->result();
    foreach ($invoices as $invoice)
    {
      $this->operation->completeReferralPayment($invoice->id);
    }

  }

  /**
   * Process social auto sharing
   * subscriptions once a day
   */
  public function processAutoShares( $verification =  null )
  {
    // Process only 5 subscriptions at a time
    $limit = 5;

    $this->load->model( array('subscription', 'systemlog', 'project', 'job', 'entry') );
    $this->load->model('htw_user', 'user');
    $this->load->library('bitly');
    foreach( htw_user::$_SHARE_ACTIONS as $action )
    {
      $action = (object) $action;
      $message_types[] = SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES[$action->log_index]);
    }

    $user_ids = subscription::getSubscribedUsers( $message_types, 'processed ASC' );
    $subs_processed = 0;
    foreach( $user_ids as $user_id )
    {
      // If we've reached our limit then return
      if( $subs_processed >= $limit )
        return;
      // Get all the autoshare subscriptions for this user
      $subscriptions = subscription::getSubscriptions( $user_id, $message_types );

      // Loop over the subscriptions, identify the type and share on the
      // appropriate network, if the user is still connected
      foreach( $subscriptions as $subs )
      {
        // If 24 hours hasn't passed since the last time
        // we shared on behalf of this guy, then skip him
        $eligible_time = empty( $subs->processed ) ? 0 : strtotime( '+24 hours', strtotime($subs->processed) );
        if( $eligible_time > time() )
          continue;
        $auto_share_data = array();
        $this->subscription->clear();
        $this->subscription->load( $subs );

        $this->user->read( $user_id );
        if( !$this->user->exists() )
          break;

        $options['processed'] = $this->subscription->processed;
        $log_entries = $this->subscription->getLogEntries( $options );
        //If there has been activity since the last time we ran this subscription
        if( count($log_entries->data) > 0 )
        {
          $auto_share_data = $this->auth_user->autoShareData( $log_entries, $subs->message_type );

          if( count($auto_share_data) && $this->user->isConnected('facebook') )
          {
            // Publish to facebook and save a social click
            if( $this->facebook->publish($auto_share_data['fb']) !== false )
            {
              $this->user->autoShared('facebook', $auto_share_data['fb']['link']);
            }
          }
          if( count($auto_share_data) && $this->user->isConnected('twitter') )
          {
            if( $this->twitter->tweet($auto_share_data['tw']) !== false )
            {
            // Publish to twitter and save a social click
              $this->user->autoShared('twitter_oauth', $auto_share_data['tw']['link']);
              $this->user->autoShared('twitter_secret', $auto_share_data['tw']['link']);
            }
          }
          if( count($auto_share_data) && $this->user->isConnected('linkedin') )
          {
            if( $this->linkedin->publish($auto_share_data['li']) !== false )
            {
            // Publish to linkedin and save a social click
              $this->user->autoShared('linkedin_oauth', $auto_share_data['li']['link']);
              $this->user->autoShared('linkedin_secret', $auto_share_data['li']['link']);
            }
          }
        }
        // Set the processed time
        $this->subscription->setProcessed(true);
        $subs_processed++;
      }
    }
    $this->load->helper('email');
    sendCronEmail(__FUNCTION__, $subs_processed);
  }

  /**
   * processPaymentVerificationEmail
   *
   * Sends an email to people who have unverified payment methods that haven't verified them after 24 hours.
   */
  function processPaymentVerificationEmail ($verification = null)
  {
    $this->load->helper('email');
    $this->load->model('htw_user', 'user', true);
    $this->load->model('paymentmethod', 'paymentmethod');
    $this->load->model('subscription', 'subscription');
    $this->load->model('notification');
    $this->load->model('systemlog');

    $subscriptions = Subscription::getPendingSubscriptions(null, 10, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']));
    $numProcessed = 0;

    foreach($subscriptions as $subscription)
    {
      $this->subscription->load($subscription);
      $this->user->read($this->subscription->user_id);

      $data['user'] = $this->user;
      $data['recipients'] = $this->user->email_address;
      $data['subject'] = 'Please Verify Your Payment Method!';
      $data['paymentMethod'] = $this->paymentmethod->read($this->subscription->object_key);
      $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
      $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
      $data['reply_to']['email_address']  = 'support@hiretheworld.com';
      $data['reply_to']['name'] = 'HiretheWorld Team';
      $data['signature'] = notification::$_CUSTOM_SIGNATURE;
      $data['email_type'] = 128;
      sendMassEmail('emails/payment-method-added', $data);
      $numProcessed++;
      $this->subscription->remove($this->subscription->id);
    }

    sendCronEmail(__FUNCTION__, $numProcessed);
  }


  function increaseEmailLimit ($verification = null)
  {
    /* up people who are hired or won a contest or hired someone or posted a contest with that had a winner to max limit */
    $this->db->query('UPDATE users
    JOIN fr_candidates ON users.id = fr_candidates.provider_id AND fr_candidates.status >= 9
    SET referral_limit = 200
    WHERE referral_limit < 200');

    $this->db->query('UPDATE users
    JOIN fr_jobs ON users.id = fr_jobs.owner_id
    JOIN fr_candidates ON fr_jobs.id = fr_candidates.job_id AND fr_candidates.status >= 9
    SET referral_limit = 200
    WHERE referral_limit < 200');

    $this->db->query('UPDATE users
    JOIN dt_entries ON users.id = dt_entries.designer_id
    JOIN dt_projects_winners ON dt_projects_winners.entry_id = dt_entries.id
    SET referral_limit = 200
    WHERE referral_limit < 200');

    $this->db->query('UPDATE users
    JOIN dt_projects ON users.id = dt_projects.owner_id
    JOIN dt_projects_winners ON dt_projects_winners.project_id = dt_projects.id
    SET referral_limit = 200
    WHERE referral_limit < 200');

    /* up people who have applied to a job or contest or posted a job to tier 2 */
    $this->db->query('UPDATE users
    JOIN fr_candidates ON users.id = fr_candidates.provider_id AND fr_candidates.status < 9
    JOIN fr_jobs ON fr_candidates.job_id = fr_jobs.id AND fr_jobs.deleted = 0 AND (fr_jobs.status = 4 OR fr_jobs.status = 2)
    SET referral_limit = 50
    WHERE referral_limit = 10');

    $this->db->query('UPDATE users
    JOIN dt_entries ON users.id = dt_entries.designer_id
    SET referral_limit = 50
    WHERE referral_limit = 10');

    $this->db->query('UPDATE users
    JOIN fr_jobs ON users.id = fr_jobs.owner_id AND deleted = 0 AND (fr_jobs.status = 4 OR fr_jobs.status = 2)
    SET referral_limit = 50
    WHERE referral_limit = 10');

  }

  /**
   * Uploads any new jobs from the current day and their corresponding users to zoho
   */
  function updateZoho ($verification = null)
  {
    $this->load->model('job');
    $this->load->model('project');

    //2012-07-25 is the date this was updated to include contests
    $open_projects = $this->db->select('project_job_id, project_type')->where('project_zoho_id IS NULL')->where(array('project_modified >=' =>  '2012-07-25', 'project_deleted' => 0, 'project_global_status' => 4))->limit(50)->get('projects')->result();
    foreach ($open_projects as $project)
    {
      switch ($project->project_type)
      {
        case 3: //freelance
          $this->job->read($project->project_job_id);
          $this->job->createZohoPotential();
          break;
        case 2: //contest
          $this->project->read($project->project_job_id);
          $this->project->createZohoPotential();
          break;
      }
    }
    //2012-06-07 is the date this feature launched
    $closed_projects = $this->db->select('project_job_id, project_type')->where('project_zoho_id IS NOT NULL')->where(array('project_zoho_closed' => 0, 'project_modified >=' =>  '2012-06-07', 'project_deleted' => 0, 'project_global_status >=' => 8))->limit(5)->get('projects')->result();
    foreach ($closed_projects as $project)
    {
      switch ($project->project_type)
      {
        case 3: //freelance
          $this->job->read($project->project_job_id);
          $this->job->updateZohoPotential();
          break;
        case 2: //contest
          $this->project->read($project->project_job_id);
          $this->project->updateZohoPotential();
          break;
      }
    }
  }

  /**
   * check avatars
   *
   * Check external avatars to see if they are non-default.  Recommended
   * check frequency is once every 15 minutes.  If the check period is
   * changed, rate_limit and db_limit should also be changed.
   *
   * Only supports gravatar for now.
   */
  function checkAvatars($verification = null)
  {
    // check users who have been active in the last n days
    $last_active_days = 30;

    // check users who have not been checked in the last n days
    $last_check_days = 3;

    // rate limit requests: sleep for n seconds after request
    $rate_limit = 1;

    // number of users to check per run
    $db_limit = 300;

    $this->load->model('htw_user', 'user', true);

    // get a list of users who we haven't recently checked for the
    // existence of non-default external avatars
    $users = $this->db
      ->where('avatar_type', 1) // only handle gravatar for now
      ->where('avatar_custom', 0)
      ->where('last_active >', dbtime(strtotime("-$last_active_days day")))
      ->where('(avatar_check_time IS NULL OR avatar_check_time < \'' . dbtime(strtotime("-$last_check_days day")) . '\')')
      ->order_by('avatar_check_time') // null will be ordered before times
      ->order_by('last_active', 'DESC')
      ->limit($db_limit)
      ->get('users')->result();

    foreach ($users as $user)
    {
      $this->user->load($user);

      // check the avatar_check_time again to make sure another process
      // isn't trying to check the avatar at the same time
      if ((!empty($this->avatar_check_time)) && ($this->avatar_check_time > dbtime(strtotime("-$last_check_days day"))))
      {
        continue;
      }

      // bump the avatar_check_time to 'lock' this check
      $this->user->avatar_check_time = dbtime();
      $this->user->save();

      $url = 'http://www.gravatar.com/avatar/' . md5(strtolower($this->user->email_address)) . '?d=404';

      $ch = curl_init($url);
      curl_setopt($ch, CURLOPT_HEADER, true);
      curl_setopt($ch, CURLOPT_NOBODY, true);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_exec($ch);

      $error = curl_getinfo($ch, CURLINFO_HTTP_CODE);
      curl_close($ch);

      // if gravatar returns a 200, the user has a valid non-default
      // gravatar; if the user doesn't have a non-default gravatar,
      // gravatar.com will return 404
      if ($error == 200)
      {
        $this->user->avatar_custom = 1;
        $this->user->save();
      }

      // rate limiting to be nice to gravatar
      sleep($rate_limit);

      // reset time limit because this may be a long running task
      set_time_limit(30);
    }

  }



 /**
   * Generates adwords keywords for a list of jobs or contests and inserts them into the database
   *
   * @param  int     $verification
   * @param  string  $site           Type of project to work from: 3 = freelance job| 2 = contest
   *
   */
  public function generateKeywords($verification = null, $site = 3)
  {
    // Which things would you like to generate keywords for?
    // These should be either freelance job ids or contest ids, depending on $site - not a mixture of both.
    $ids = array(1788,1786,1805,1761,1814);

    switch ($site) {
      case 2: // contest
        $this->load->model('project', 'thing', true);
        break;

      case 3: // freelance job
      default:
        $this->load->model('job', 'thing', true);
        break;
    }


    foreach ($ids as $id) {
      $this->thing->read($id);
      $keyword_list = $this->thing->generateKeywords(50);

      foreach ($keyword_list as $keyword) {
        $this->db->query('INSERT IGNORE INTO seo_keywords (text, competition, monthly_search, words) VALUES ("'.$keyword['text'].'",'.$keyword['competition'].','.$keyword['monthly_search'].','.$keyword['words'].')');
        $this->db->where('text', $keyword['text'])->set('fetch_count','fetch_count + 1', false)->set('last_fetched', dbtime())->update('seo_keywords');
        $keyword_id = $this->db->select('id')->where('text', $keyword['text'])->get('seo_keywords')->row()->id;
        $this->db->query('INSERT IGNORE INTO seo_parents (keyword_id, parent_id, parent_type, last_generated) VALUES ("'.$keyword_id.'",'.$this->thing->id.', '.$site.', NOW())');
      }
      $this->thing->clear();
    }
  }

  /**
   * Generates the keywords for manual input into the adwords tool for a job or contest
   *
   * @param  int     $verification
   * @param  string  $site           Type of project to work from: 3 = freelance job| 2 = contest
   * @param  int     $id
   *
   */
  public function generateKeywordList($verification = null, $site = 3, $id = null)
  {
    if($id == null)
    {
      return;
    }

    $this->load->library('keyword_generator');

    switch ($site) {
      case 2: // contest
        $this->load->model('project', 'project', true);
        $this->project->read($id);
        $other_keywords = $this->project->public_description;
        $this->keyword_generator->generateKeywordList($this->project->name, $other_keywords, $this->project->projectType()->name);
        break;

      case 3: // freelance project
      default:
        $this->load->model('job', 'job', true);
        $this->job->read($id);
        $other_keywords = $this->job->description;
        // foreach ($job->skills() as $skill) {
        //   $other_keywords.= ' '.$skill->name;
        // }
        $this->keyword_generator->generateKeywordList($this->job->title, $other_keywords, $this->job->category()->name);
        break;
    }
  }

  /**
   * CRON job for tweeting when a contest has less than 48 hours left.
   *
   */
  public function fourtyEightHourTweet($verification = null)
  {

    $ci = &get_instance();
    $contest = $ci->load->model_temp('project');
    $this->load->library('bitly');
    $this->load->helper('twitter_helper');

    $query = "SELECT *, DATE_ADD(p.start_date, INTERVAL p.length DAY) AS end_date FROM dt_projects p WHERE p.start_date IS NOT NULL AND p.status = 2";
    $result = $ci->db->query($query)->result();
    $now = time();

    foreach ($result as $item)
    {
      $end = strtotime($item->end_date);
      $diff = ($end-$now) / 3600;

      if ($diff >= 40 && $diff < 48)
      {
        $contest->read($item->id);
        if( !$contest->has('nda') && !$contest->has('see') )
        {
          $message = 'Less than 48 Hours Left!  Hurry and submit your entries for ' . $contest->name . '. ' . $this->bitly->shorten(createProjectURL($contest)) .' #contests';
          tweet('design', $message);
        }
      }
    }
  }

  /**
   * Generates the new comment notifications
   *
   * A comment notification is sent to each project_watcher who hasn't
   * seen the comment yet.
   */
  public function processCommentNotifications($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('comment', 'htw_user', 'notification', 'systemproject'));

    // comments for each watching (system_project_id, user_id) pair
    $sql = '
      SELECT
        p.project_id,
        w.user_id,
        p.project_owner_id AS employer_id,
        c.freelancer_id,
        p.project_type AS job_type,
        p.project_job_id AS job_id,
        c.id AS comment_id

      FROM projects_watchers AS w
      INNER JOIN projects AS p ON w.system_project_id = p.project_id
      INNER JOIN comments AS c ON p.project_id = c.project_id
      INNER JOIN users AS u ON c.user_id = u.id AND u.banned = 0 AND u.ninja_ban = 0
      WHERE
        w.user_id != c.user_id AND -- do not notify authors of their own comments
        c.freelancer_id IS NOT NULL AND -- only consider private messaging
        c.feedback = 0 AND
        c.deleted = 0 AND
        c.date > w.last_seen_private AND
        c.date > w.last_emailed AND
        (
          w.user_id = c.freelancer_id OR
          w.user_id = p.project_owner_id
        )

      ORDER BY project_id, user_id;
    ';

    // create an array of project_ids (and comment count) for each user
    $query = $this->db->query($sql);
    $results = array();
    foreach ($query->result() as $row)
    {
      // keep a dataset for each user_id
      if (!isset($results[$row->user_id]))
      {
        $new_r = new stdClass();
        $new_r->projects = array();
        $new_r->count = 0;

        $results[$row->user_id] = $new_r;
      }

      $r = &$results[$row->user_id];
      $r->count++;

      // keep stats on each project (per user)
      if (!isset($r->projects[$row->project_id]))
      {
        $new_p = new stdClass();

        $new_p->project_id = $row->project_id;
        $new_p->employer_id = $row->employer_id;
        $new_p->freelancer_id = $row->freelancer_id;
        $new_p->job_type = $row->job_type;
        $new_p->job_id = $row->job_id;

        $new_p->count = 0;
        $new_p->messages = array();

        $r->projects[$new_p->project_id] = $new_p;
      }

      $p = &$r->projects[$row->project_id];

      $p->count++;
      $p->messages[] = $row->comment_id;

      // cleanup assignment by reference
      unset($r);
      unset($p);
    }

    // generate a notification for each user
    foreach($results as $user => $obj)
    {
      $this->htw_user->read($user);

      // generate a new notification for each project
      foreach ($obj->projects as $project)
      {
        foreach ($project->messages as $message)
        {
          $this->comment->read($message);
          $temp_project = $this->systemproject->project_factory($project->project_id);

          switch ($project->job_type)
          {
            case 2: // contest
              // try to extract entry id from the comment (it'll be the
              // first '#'), or use the latest entry id if we can't
              if (preg_match('/#(\d+)/', $this->comment->body, $matches))
              {
                $entry = $temp_project->getEntryByNumber($matches[1]);
              }
              else
              {
                $entry = $temp_project->latestEntryByDesigner($project->freelancer_id);
              }

              // bail if something is wrong
              if (empty($entry) || (!$entry->exists()))
              {
                continue 2;
              }

              // send appropriate notification to designer or employer
              if ($user == $project->employer_id)
              {
                $this->notification->commentForOwner($entry, $this->comment);
              }
              else
              {
                $this->notification->commentForDesigner($entry, $this->comment);
              }

              break;
            case 3: // job
              $candidate = $temp_project->candidate($project->freelancer_id);
              $assignment = $candidate->assignment();
              if ($assignment->exists())
              {
                $this->notification->commentOnContract($this->comment, $assignment);
              }
              else
              {
                $this->notification->interview($this->comment, $candidate);
              }

              break;
            case 102: // entry
              // send appropriate notification to designer or employer
              if ($user == $project->employer_id)
              {
                $this->notification->wrapupCommentForOwner($temp_project, $this->comment);
              }
              else
              {
                $this->notification->wrapupCommentForDesigner($temp_project, $this->comment);
              }

              break;
          }

        }

      }

      // set last_emailed
      $this->db->where_in('system_project_id', array_keys($obj->projects));
      $this->db->where('user_id', $user);
      $this->db->update('projects_watchers', array('last_emailed' => dbtime()));
    }

  }

  /*
   * Cron job to check that Openfire is running
   * and the HiretheWorld Authentication Plugin is loaded
   *
   * Emails crons@hiretheworld.com if there is a problem
   */
  public function checkOpenfireIsRunning($verification)
  {
    try
    {
      $port = 5222; // The default port
      // If the port hasn't been changed, there will be no entry in the ofProperty table

      $this->db->select('propValue');
      $this->db->where('name', 'xmpp.socket.plain.port');
      $query = $this->db->get('ofProperty');

      foreach($query->result() as $row)
      {
        $port = $row->propValue;
      }

      // Minimum XML to send to get a response
      $startStream = "<?xml version='1.0'?><stream:stream to='chat.hiretheworld.com' xmlns='jabber:client' xmlns:stream='http://etherx.jabber.org/streams' version='1.0'>";
      // XML to send to close the connection
      $closeStream = "</stream:stream>";

      // Try to open the socket
      $sock = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
      if(!socket_connect($sock, "127.0.0.1", $port))
        throw new Exception('Could not connect to Openfire');

      // Write the start XML
      socket_write($sock, $startStream);

      // Set the socket to blocking so we don't have to loop to receive the response
      if (!socket_set_block($sock))
        throw new Exception('Unable to set blocking mode for socket');

      // Read the response into $buf
      $bytes_received = socket_recv($sock, $buf, 65536, 0);

      // If we didn't receive anything, it is probably a PHP error
      if ($bytes_received == -1)
        throw new Exception('An error occured while receiving from the socket');

      // Check if Openfire sent a response
      if ($bytes_received == 0)
        throw new Exception('Openfire did not send a reponse');

      // Close the connection
      socket_write($sock, $closeStream);
      socket_close($sock);

      // This should be the first part of the response we received
      $startOfResponse = '<stream:stream xmlns:stream="http://etherx.jabber.org/streams" xmlns="jabber:client"';
      // This indicates that the domain has been set on the server properly
      $serverString = 'from="chat.hiretheworld.com"';
      // This indicates that the HiretheWorld Authentication plugin is loaded
      $HTWMechanism = '<mechanism>X-HIRETHEWORLD-SESSION</mechanism>';

      if(mb_strpos($buf, $startOfResponse) === false)
        throw new Exception("Openfire not sending start of stream");

      if(mb_strpos($buf, $serverString) === false)
        throw new Exception("Openfire not configured for the chat.Hiretheworld.com domain");

      if(mb_strpos($buf, $HTWMechanism) === false)
        throw new Exception("Openfire not sending X-HIRETHEWORLD-SESSION SASL mechanism");

      print "Openfire is running normally";
    }
    catch(Exception $e)
    {
      print $e->getMessage();

      // Send error email
      $this->load->helper('email');

      $data = array();
      $data['user'] = new stdClass();
      $data['user']->email_address = (ENVIRONMENT == 'production' ? 'arash@hiretheworld.com' : 'htwcrons@mailinator.com');
      $data['error'] = $e->getMessage();
      $data['view'] = 'emails/admin/openfire-error';
      $data['subject'] = 'An Error Has Occurred While Checking Openfire';
      sendEmail($data, false);
    }
  }

  public function oneTimeEmail($verification = null)
  {
	$url = 'https://www.paypal.com/cgi-bin/webscr';
	$url = parse_url($url);
	var_dump($url);
exit;
    $this->load->helper('email');
    $query = "select users.email_address from users join bp_freelancer_stats on users.id = bp_freelancer_stats.user_id where winners_count > 1 and last_active_date > '2014-01-01'";
    $result = $this->db->query($query)->result();
    $recipients = array();
    $recipients[] = 'arash.afrooze@gmail.com';
    foreach( $result as $user ) {
      $recipients[] = $user->email_address;
    }

    $data['from']['email_address'] = 'terry@hiretheworld.com';
    $data['from']['name'] = 'Terry Beech';
    $data['reply_to']['email_address'] = 'terry@hiretheworld.com';
    $data['reply_to']['name'] = 'Terry Beech';
    $data['subject'] = 'A message from Terry - CEO of HiretheWorld';
    $data['exclude_footer'] = true;
    $data['exclude_header'] = true;
    $data['recipients'] = $recipients;
    sendMassEmail('emails/one-time-email', $data);
  }

}
