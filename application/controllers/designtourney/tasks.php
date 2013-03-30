<?php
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

    $this->load->helper('script_auth');
    script_auth();

    ini_set('memory_limit', '256M');
  }

  function contestEnded( $verification = null )
  {
    $this->load->model('project', 'project', true);
    $this->load->model('dt_user', 'user', true);
    $start_time = dbtime(strtotime('-1 hour') );
    $end_time = dbtime();
    $projects = $this->project->get( array('status'=>project::$_STATUS['Open']) );
    $processed_objects = 0;
    foreach( $projects as $project )
    {
      $this->project->clear();
      $this->project = $this->project->load($project);
      if( $this->project->ended() )
      {
        $this->project->changeStatus(project::$_STATUS['Wrap Up'] );
        $this->project->save();
        $this->load->model('notification', 'notification', true);
        $this->notification->contestEnded($this->project);
        $processed_objects++;
      }
    }
    sendCronEmail(__FUNCTION__, $processed_objects);
  }

  /**
   * Process contests in wrapup and set them to complete if everything
   * is complete
   */
  function processComplete($verification = null)
  {
    $this->load->model('project', 'project', true);
    $this->load->model('ProjectWinner', 'projectWinner', true);
    $this->load->model('dt_user', 'user', true);

    $projects = $this->project->get(array('status'=>project::$_STATUS['Wrap Up']));

    $processed_objects = 0;
    foreach ($projects as $project)
    {
      $this->project->load($project);

      // stay in wrapup if not all prizes are given out
      if (count($this->project->prizes(true)))
      {
        continue;
      }

      // get a list of all winners that require rating
      $requires_rating = array();
      foreach ($this->project->winners() as $winner)
      {
        $this->projectWinner->load($winner);
        if ($this->projectWinner->mustConfirm())
        {
          $freelancer_id = $this->projectWinner->entry()->designer()->id;
          if (!isset($requires_rating[$freelancer_id]))
          {
            $requires_rating[$freelancer_id] = array(
              'freelancer_rated' => false,
              'employer_rated' => false
            );
          }

          $requires_rating[$freelancer_id]['freelancer_rated'] |= $this->projectWinner->rating()->ratedBy($this->projectWinner->entry()->designer());
          $requires_rating[$freelancer_id]['employer_rated'] |= $this->projectWinner->rating()->ratedBy($this->project->owner());
        }

      }

      // stay in wrapup until all project winners that must confirm
      // have given feedback AND the project owner has also given
      // feedback
      foreach ($requires_rating as $rated)
      {
        if ((!$rated['freelancer_rated']) || (!$rated['employer_rated']))
        {
          continue 2;
        }
      }

      // Only log completion once per project
      // Logging handled in project->complete()
      // if ($this->project->status == project::$_STATUS['Complete'])
      // {
      //   $this->project->logClassMessage(Project::$_LOG_TYPES['contest_complete']);
      // }

      $this->project->complete();
      $processed_objects++;
    }

    sendCronEmail(__FUNCTION__, $processed_objects);
  }

  /**
   * generateSetsFromContests makes sets for all users in a contest
   *
   */
  function generateSetsFromContests()
  {
    $this->load->model('project', 'project', true);
    $this->load->model_temp('SystemLog', true);

    // find projects completed which don't have a matching set generation log entry

    // TODO fetch only the logs from the last week
    $generated_sets = $this->project->logMessageList(
      SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['set_generated'])
    );

    // extract ids from the objects
    $done_ids = array();
    foreach($generated_sets as $set)
    {
      $done_ids[] = $set->object_key;
    }

    $query = "SELECT `object_key` FROM `system_log` 
      WHERE `successor` IS NULL
      AND `object_type` = 2
      AND `message_type` = 2240";
    
    if (!empty($done_ids))
    {
      $done_ids = '(' . implode($done_ids, ', '). ')';
      $query .= "AND`object_key` NOT IN {$done_ids}";
    }

    $to_gen = $this->db->query($query)->result();

    foreach($to_gen as $id)
    {
      $id = $id->object_key;
      // TODO double check that it doesn't already exist in the porfolio_sets table
      // generate sets!
      $this->project->read($id);
      $this->project->generatePortfolioSets();
    }
  }

  //////////////////////////////////////////////////////////////////////
  //
  //  New Entries Functions
  //
  //////////////////////////////////////////////////////////////////////

  /**
   * Sends an email if there are any new entries on currently running contests
   *
   * @param  int $verification
   */
  function processNewEntries($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['new_entries']));
    $processed_subscriptions = 0;

    foreach( $subscriptions as $subscription )
    {
      $this->Subscription->load($subscription);

      // Check to see whether we need to process the log entries or not ...
      $logEntries = $this->Subscription->getLogEntries( array('object_key' => $this->Subscription->object_key));
      $count = count($logEntries->data);
      if( $this->notification->userWantsEmail($this->Subscription->user_id, 37 ) and $count > 0 )
      {
        $this->HTW_User->read($this->Subscription->user_id);
        $this->project->read($this->Subscription->object_key);

        $data['recipients'] = $this->HTW_User->email_address;
        $data['pending'] = true;
        $data['count'] = $count;
        $data['user'] = $this->HTW_User;
        $data['contest'] = $this->project;

        $data['subject'] = 'You have New Entries in '.$this->project->name.'!';
        $data['email_type'] = 106;
        sendMassEmail('emails/batch-new-entries', $data);
      }
      $this->Subscription->setProcessed(true);
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email for the very first entry for a contest
   *
   * @param  int $verification
   */
  function processFirstEntry($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_entry']));
    $processed_subscriptions = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $logEntries = $this->Subscription->getLogEntries( array('object_key'=> $this->Subscription->object_key) );

      if( count($logEntries->data) && $this->notification->userWantsEmail($this->Subscription->user_id, 37 ))
      {
        $this->project->read($this->Subscription->object_key);
        $this->HTW_User->read($this->Subscription->user_id);

        $data['recipients'] = $this->HTW_User->email_address;
        $data['pending'] = true;
        $data['user'] = $this->HTW_User;
        $data['contest'] = $this->project;
        $data['subject'] = 'First Entry for "' . $this->project->_html->name . '"';
        $data['email_type'] = 107;
        sendMassEmail('emails/batch-first-entry', $data);

        //remove the subscription after we send the email.
        $this->Subscription->remove($this->Subscription->id);
      }
      $this->Subscription->setProcessed(true);
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  //////////////////////////////////////////////////////////////////////
  //
  //  End Entries Functions
  //
  //////////////////////////////////////////////////////////////////////

   /**
   * Sends an email if 24 hours have passed since the contest has received it’s 15th entry and  the holder has not rated or given feedback
   *
   * @param  int $verification
   */
  function processFeedbackReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['feedback_reminder']));
    $processed_subscriptions = 0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->project->read($this->Subscription->object_key);

      if(!$this->project->countUserComments($this->project->owner_id) and !isset($this->project->last_rated))
      {
        if($this->notification->userWantsEmail($this->Subscription->user_id, 20 ))
        {
          $this->HTW_User->read($this->Subscription->user_id);

          $data['recipients'] = $this->HTW_User->email_address;
          $data['pending'] = true;

          $data['subject'] = 'Your Contest Needs Your Feedback!';
          $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
          $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
          $data['reply_to']['email_address']  = 'support@hiretheworld.com';
          $data['reply_to']['name'] = 'HiretheWorld Team';
          $data['signature'] = notification::$_CUSTOM_SIGNATURE;
          $data['exclude_footer'] = true;
          $data['exclude_header'] = true;
          $data['user']= $this->HTW_User;
          $data['project']=$this->project;
          $data['email_type'] = 108;
          sendMassEmail('emails/contest-needs-feedback', $data);
        }
      }
      $this->Subscription->remove($this->Subscription->id);
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email 24 hours before the end of the users first contest
   *
   * @param  int $verification
   */
  function processExtensionReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_project']));
    $processed_subscriptions = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->project->read($this->Subscription->object_key);

      if(!isset($this->project->extended))
      {
        $this->HTW_User->read($this->Subscription->user_id);

        $data['recipients'] = $this->HTW_User->email_address;
        $data['pending'] = true;

        $data['subject'] = 'Your Contest is Nearing Completion';
        $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
        $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['reply_to']['email_address']  = 'support@hiretheworld.com';
        $data['reply_to']['name'] = 'HiretheWorld Team';
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['user']= $this->HTW_User;
        $data['project']=$this->project;
        $data['email_type'] = 109;
        sendMassEmail('emails/contest-near-complete', $data);
      }
      $this->Subscription->remove($this->Subscription->id);
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email 24 hours after the first file's been uploaded and the contest holder hasn't confirmed.
   *
   * @param  int $verification
   */

  function processUploadReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['files_uploaded']));
    $processed_subscriptions = 0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->project->read($this->Subscription->object_key);

      $confirmed = false;

      for($i = 1; $i<=$this->project->numberOfPrizes(); $i++)
      {
        if($this->project->isConfirmed($i))
          $confirmed = true;
      }

      if(!$confirmed)
      {
        if($this->notification->userWantsEmail($this->Subscription->user_id, 20 ))
        {
          $this->HTW_User->read($this->Subscription->user_id);
          $data['recipients'] = $this->HTW_User->email_address;
          $data['pending'] = true;

          $data['subject'] = 'Reminder: Winning Files are Waiting for you!';
          $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
          $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
          $data['reply_to']['email_address']  = 'support@hiretheworld.com';
          $data['reply_to']['name'] = 'HiretheWorld Team';
          $data['signature'] = notification::$_CUSTOM_SIGNATURE;
          $data['exclude_footer'] = true;
          $data['exclude_header'] = true;
          $data['user']= $this->HTW_User;
          $data['project']=$this->project;
          $data['email_type'] = 110;
          sendMassEmail('emails/contest-upload-reminder', $data);
        }

        if(!$this->Subscription->processed())
        {
          $this->Subscription->setProcessed(true);
          $this->Subscription->trigger_time = Subscription::generateTrigger(2);
          $this->Subscription->save();
        }
        else
        {
          $this->Subscription->remove($this->Subscription->id);
        }

      }
      else
      {
        $this->Subscription->remove($this->Subscription->id);
      }
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Goes through all the subscription for hot or not unlock
   *  sends an email if it is unlocked
   *
   */
  function processHotOrNotReminder($verification = null)
  {
    $this->load->helper(array('email', 'date', 'share'));
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['hot_or_not_unlocked']));
    $processed_contests = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->project->read($this->Subscription->object_key);

      // make sure HoN is unlocked and they haven't started it yet.
      if( $this->project->isHoNUnlocked() )
      {
        if( $this->project->hot_or_not_public == null && $this->project->hot_or_not_designers  == null && $this->project->hot_or_not_friends  == null )
        {
          $owner = $this->project->owner();
          $data['recipients'] = $owner->email_address;

          $data['subject'] = 'Congratulations: Design Jury is now unlocked for your design contest!';
          $data['user']= $owner;
          $data['project']=$this->project;
          $data['num_entries'] = $num_entries;
          $data['link'] = share_url($this->project);
          $data['email_type'] = 111;
          sendMassEmail('emails/contest-hon-unlocked', $data);
        }

        $this->Subscription->remove($this->Subscription->id);
        $processed_contests++;
      }
    }

    sendCronEmail(__FUNCTION__, $processed_contests);
  }

  /*
  * createContestMetadata
  *
  * Builds a temporary table of contest metadata including niches, geographic data(countries, states, cities), and contest types
  * This table is used for many of the SEO contest page building functions
  * There is a single column for all the geographic data, the geographic column can be a country, state/province or city
  * The niches here are only niches with the industry type(1)
  *
  */
  private function createContestMetadata()
  {
    $this->db->query('DROP TABLE IF EXISTS contest_metadata');
    // $this->db->query('CREATE TEMPORARY TABLE contest_metadata (
    $this->db->query('CREATE TABLE contest_metadata (
                        `id` INT(11) NOT NULL AUTO_INCREMENT,
                        `contest_id` INT(11) NOT NULL,
                        `geographic` VARCHAR(255) DEFAULT NULL,
                        `niche_id` INT(11) DEFAULT NULL,
                        `contest_type_id` INT(11) DEFAULT NULL,
                        PRIMARY KEY (`id`)
                      )');

    //contest id, country, niche id, contest type id
    $this->db->query('INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
    SELECT DISTINCT dt_projects.id, LOWER(countries.name), mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
    JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
    JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
    JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
    JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
    JOIN addresses ON dt_projects.owner_id = addresses.user_id
    JOIN countries ON addresses.country_id = countries.id
    WHERE dt_projects.id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))
    ');

    //contest id, provinces/states from the provinces table, niche id, contest type id
    $this->db->query('INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
    SELECT DISTINCT dt_projects.id, LOWER(provinces.name), mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
    JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
    JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
    JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
    JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
    JOIN addresses ON dt_projects.owner_id = addresses.user_id
    JOIN provinces ON addresses.state = provinces.code
    WHERE state IS NOT NULL AND state != "--" AND addresses.country_id IN (39, 233)
    AND dt_projects.id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))
    ');

    //contest id, provinces/states NOT from the provinces table, niche id, contest type id
    $this->db->query('INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
    SELECT DISTINCT dt_projects.id, LOWER(addresses.state), mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
    JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
    JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
    JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
    JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
    JOIN addresses ON dt_projects.owner_id = addresses.user_id
    WHERE state IS NOT NULL AND state != "--" AND addresses.country_id NOT IN (39, 233)
    AND dt_projects.id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))
    ');

    //contest id, city, niche id, contest type id
    $this->db->query('INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
    SELECT DISTINCT dt_projects.id, LOWER(addresses.city), mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
    JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
    JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
    JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
    JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
    JOIN addresses ON dt_projects.owner_id = addresses.user_id
    WHERE city IS NOT NULL
    AND dt_projects.id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))
    ');
 }

 /*
 * addNewContestPages
 *
 * Takes any contests in the contest metadata table which are not on a SEO Contest page and adds the contests to existing SEO Contest Pages or generates new ones
 * After new contests are approved for marketing and put into niches, this can be run to add new SEO pages
 * If the seo_contest table is truncated, running this function will regenerate the table data
 *
 */
 public function addNewContestPages($verification =  null)
 {
    $this->createContestMetadata();

    header( 'Content-type: text/html; charset=utf-8' );
    echo '<pre>';
    echo str_pad(' ', 1024)."\n"; // Extra stuff to fill buffer
    echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";
    echo 'Memory Limit:'.ini_get('memory_limit')."\n";
    ini_set('output_buffering', 0);
    ini_set('zlib.output_compression', 0);
    ini_set('default_charset', 'uft-8');

    // select any contests in contest metadata that are not on a seo_contest page
    $contests = $this->db->query('SELECT contest_id, niche_id, niche_url, contest_type_id, type_url, geographic FROM contest_metadata
      JOIN mkt_metadata_niches ON niche_id = mkt_metadata_niches.id
      JOIN dt_project_types ON contest_type_id = dt_project_types.id
      WHERE contest_id NOT IN
            (SELECT c1 AS contest FROM seo_contest WHERE c1 IS NOT NULL
            UNION ALL
            SELECT c2 AS contest FROM seo_contest WHERE c2 IS NOT NULL
            UNION ALL
            SELECT c3 AS contest FROM seo_contest WHERE c3 IS NOT NULL
            UNION ALL
            SELECT c4 AS contest FROM seo_contest WHERE c4 IS NOT NULL
            UNION ALL
            SELECT c5 AS contest FROM seo_contest WHERE c5 IS NOT NULL
            UNION ALL
            SELECT b1 AS contest FROM seo_contest WHERE b1 IS NOT NULL
            UNION ALL
            SELECT b2 AS contest FROM seo_contest WHERE b2 IS NOT NULL
            UNION ALL
            SELECT b3 AS contest FROM seo_contest WHERE b3 IS NOT NULL
            UNION ALL
            SELECT b4 AS contest FROM seo_contest WHERE b4 IS NOT NULL
            UNION ALL
            SELECT b5 AS contest FROM seo_contest WHERE b5 IS NOT NULL)')->result();

    $page_data = array();

    // Create every combination of the metadata for seo pages; geographic + niche + type OR geographic + type OR niche + type
    // Multiple contests can belong to the same combination
    foreach ($contests as $contest) {
      if(!empty($contest->geographic) && !empty($contest->contest_type_id))
      {
        // Geographic niche contest_type
        if(!empty($contest->niche_id))
        {
          $url = str_replace(array(' ', '/'), array('-'), strtolower($contest->geographic)).'_'.$contest->niche_url.'_'.$contest->type_url;
          $page_data[$url]['geographic'] = $contest->geographic;
          $page_data[$url]['niche_id'] = $contest->niche_id;
          $page_data[$url]['contest_type_id'] = $contest->contest_type_id;
          $page_data[$url]['contests'][$contest->contest_id] = $contest->contest_id;
        }

        // Geographic contest_type
        $url = str_replace(array(' ', '/'), array('-'), strtolower($contest->geographic)).'_'.$contest->type_url;
        $page_data[$url]['geographic'] = $contest->geographic;
        $page_data[$url]['contest_type_id'] = $contest->contest_type_id;
        $page_data[$url]['contests'][$contest->contest_id] = $contest->contest_id;
      }

      // Niche contest_type
      if(!empty($contest->niche_id) && !empty($contest->contest_type_id))
      {
        $url = $contest->niche_url.'_'.$contest->type_url;
        $page_data[$url]['niche_id'] = $contest->niche_id;
        $page_data[$url]['contest_type_id'] = $contest->contest_type_id;
        $page_data[$url]['contests'][$contest->contest_id] = $contest->contest_id;
      }
    }

    // For all the above combinations, if a page exists with that combination, add the contest to it, otherwise create a new entry in the seo_contest table
    foreach ($page_data as $url => $page)
    {
      // print_r($page);

      $existing_page = $this->db->where('url_fragment', $url)->get('seo_contest')->row();

      // if the page already exists
      if(!empty($existing_page))
      {
        foreach ($page['contests'] as $contest)
        {
          // for c1 - c5, if it is empty, put a contest from this combination in
          for ($j=1; $j <= 5 ; $j++)
          {
            if(empty($existing_page->{'c'.$j}))
            {
              $this->db->where('id', $existing_page->id)->update('seo_contest', array('c'.$j => $contest));
              break;
            }
          }
        }
      }
      else // If the page does not exist, make a new one
      {
        $data = array('url_fragment' => $url);
        if(!empty($page['geographic']))
          $data['geographic'] = $page['geographic'];
        if(!empty($page['niche_id']))
          $data['niche_id'] = $page['niche_id'];
        if(!empty($page['contest_type_id']))
          $data['contest_type_id'] = $page['contest_type_id'];

        $contests = array_keys($page['contests']);
        // we want at most 5 contests(c1-c5)
        $contest_count = min(count($contests), 5);
        for ($i=0; $i < $contest_count; $i++)
        {
          $data['c'.($i+1)] = $contests[$i];
        }

        $this->db->insert('seo_contest', $data);
      }
    }

    $this->db->query('DROP TABLE IF EXISTS contest_metadata');
 }

 /*
 * backFillNewContestPages
 *
 * This function sets the backfilled contests(columns b1-b5) on all pages in the seo_contest table
 * The algorithm weights all available contests based on the number of pages they appear on and how relevant the contest is to the current page
 * The factors that determine relevance is the same geographic area(city, state, country), the same niches, and the same contest types
 * This should create a relatively even distribution of contests on SEO pages
 *
 */
 public function backfillNewContestPages($verification =  null)
  {
    $this->load->helper('number');

    $i = 0;
    header( 'Content-type: text/html; charset=utf-8' );
    echo '<pre>';
    echo str_pad(' ', 1024)."\n"; // Extra stuff to fill buffer
    echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";
    echo 'Memory Limit:'.ini_get('memory_limit')."\n";
    echo "Setting memory_limit to 1G...\n";
    ini_set('memory_limit', '1G');
    ini_set('output_buffering', 0);
    ini_set('zlib.output_compression', 0);
    ini_set('default_charset', 'uft-8');
    echo 'Memory Limit:'.ini_get('memory_limit')."\n";
    echo "Done setting memory_limit to 1G.\n";
    echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";

    echo "Start createContestMetadata\n";
    $this->createContestMetadata();
    echo "Done createContestMetadata\n";
    echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";

    // get all pages where b1-b5 is null
    $pages = $this->db->select('id')->where('b1 IS NULL AND b2 IS NULL AND b3 IS NULL AND b4 IS NULL AND b5 is NULL')->get('seo_contest')->result();
    echo count($pages)." pages to process:\n";
    echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";

    foreach ($pages as $page) {
      echo 'Processing page #'.str_pad($page->id, 10, ' ', STR_PAD_LEFT).', Mem: '.str_pad(byte_format(memory_get_usage(), 3), 20, ' ', STR_PAD_LEFT).', GC Cycles Collected: '.gc_collect_cycles()."\n";
      // echo '$page: ';
      // print_r($page);
      flush();
      $page = $this->db->where('id', $page->id)->get('seo_contest')->row();

      // create a table of all the contests and a weighting on how desirable the contest is for this page, the higher the weight, the more desirable the contest
      echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";
      $this->db->query('DROP TABLE IF EXISTS tmp_contest_weights');
      // $this->db->query('CREATE TEMPORARY TABLE tmp_contest_weights (
      $this->db->query('CREATE TABLE tmp_contest_weights (
        `contest_id` INT(11) NOT NULL,
        `desireability` FLOAT DEFAULT NULL,
        PRIMARY KEY (`contest_id`)
      ) ENGINE=MEMORY');
      echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";
      // Initial weights are 1/the number of times a contest appears in the seo_contest table, frequently appearing contests are less desirable
      $this->db->query('INSERT INTO tmp_contest_weights (contest_id, desireability)
      SELECT contest, 1/COUNT(*) AS weight FROM
      (SELECT c1 AS contest FROM seo_contest WHERE c1 IS NOT NULL
      UNION ALL
      SELECT c2 AS contest FROM seo_contest WHERE c2 IS NOT NULL
      UNION ALL
      SELECT c3 AS contest FROM seo_contest WHERE c3 IS NOT NULL
      UNION ALL
      SELECT c4 AS contest FROM seo_contest WHERE c4 IS NOT NULL
      UNION ALL
      SELECT c5 AS contest FROM seo_contest WHERE c5 IS NOT NULL
      UNION ALL
      SELECT b1 AS contest FROM seo_contest WHERE b1 IS NOT NULL
      UNION ALL
      SELECT b2 AS contest FROM seo_contest WHERE b2 IS NOT NULL
      UNION ALL
      SELECT b3 AS contest FROM seo_contest WHERE b3 IS NOT NULL
      UNION ALL
      SELECT b4 AS contest FROM seo_contest WHERE b4 IS NOT NULL
      UNION ALL
      SELECT b5 AS contest FROM seo_contest WHERE b5 IS NOT NULL
      UNION ALL
      SELECT DISTINCT contest_id AS contest FROM contest_metadata) AS sc
      GROUP BY 1');
      echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";

      $contests =  array_filter(array($page->c1, $page->c2, $page->c3, $page->c4, $page->c5));
      // if the page has contests on it
      if(!empty($contests))
      {
        // get all the geographic data for the contests on this page(city, state, country)
        $geo_locations = $this->db->select('geographic')->where_in('contest_id', $contests)->get('contest_metadata')->result();
        foreach ( $geo_locations as $location)
        {
          $geographic[] = '"'.$location->geographic.'"';
        }
        unset($geo_locations);
        // remove the contests already on this page from the weighting table to avoid repeats
        $this->db->query('DELETE FROM tmp_contest_weights WHERE contest_id IN ('.implode(',', $contests).')');
      }
      elseif(!empty($page->geographic))
      {
        // if the page has no contests on it but has geographic data, assume the geographic data is a city and attempt to look it up
        // in the seo_cities table to get state and country
        $location = $this->db->where('city', $page->geographic)->get('seo_cities')->row();
        if(!empty($location)) {
          $geographic = array('"'.$location->city.'"', '"'.$location->state.'"', '"'.$location->country.'"');
        }
        unset($location);
      }

      // echo '$geographic: ';
      // print_r($geographic);

      // contests with matching geographic data and niche data are the most desirable so they get the largest weighting multiplier
      if(!empty($page->geographic) && !empty($geographic) && !empty($page->niche_id))
        $this->db->query('UPDATE tmp_contest_weights SET desireability = 1.15*desireability WHERE contest_id IN
          (SELECT contest_id FROM contest_metadata WHERE geographic IN ('.implode(',', $geographic).') AND niche_id = '.$page->niche_id.')');

      // matching niche and contest type are the next most desirable
      elseif(!empty($page->contest_type_id) && !empty($page->niche_id))
        $this->db->query('UPDATE tmp_contest_weights SET desireability = 1.125*desireability WHERE contest_id IN
          (SELECT contest_id FROM contest_metadata WHERE niche_id = '.$page->niche_id.' AND contest_type_id = '.$page->contest_type_id.')');

      // just matching niche is next
      elseif(!empty($page->niche_id))
        $this->db->query('UPDATE tmp_contest_weights SET desireability = 1.10*desireability WHERE contest_id IN
          (SELECT contest_id FROM contest_metadata WHERE niche_id = '.$page->niche_id.')');

      // contest type + geographic data
      elseif(!empty($page->contest_type_id) && !empty($page->geographic))
        $this->db->query('UPDATE tmp_contest_weights SET desireability = 1.075*desireability WHERE contest_id IN
          (SELECT contest_id FROM contest_metadata WHERE geographic IN ('.implode(',', $geographic).') AND contest_type_id = '.$page->contest_type_id.')');

      // just geographic data
      elseif(!empty($page->geographic) && !empty($geographic))
        $this->db->query('UPDATE tmp_contest_weights SET desireability = 1.05*desireability WHERE contest_id IN
          (SELECT contest_id FROM contest_metadata WHERE geographic IN ('.implode(',', $geographic).'))');

      // just contest type
      elseif(!empty($page->contest_type_id))
        $this->db->query('UPDATE tmp_contest_weights SET desireability = 1.025*desireability WHERE contest_id IN
          (SELECT contest_id FROM contest_metadata WHERE contest_type_id = '.$page->contest_type_id.')');


      // select the 5 more desirable contests
      $most_desirable = $this->db->order_by('desireability DESC, contest_id DESC')->limit(5)->get('tmp_contest_weights')->result();
      // echo '$most_desirable: ';
      // print_r($most_desirable);

      // assign the most desirable contests to b1-b5
      foreach ($most_desirable as $index => $contest) {
        $this->db->where('id', $page->id)->update('seo_contest', array('b'.($index+1) => $contest->contest_id));
      }

      unset($most_desirable);
      echo 'Mem: '.byte_format(memory_get_usage(), 3)."\n";

      $this->db->query('DROP TABLE IF EXISTS tmp_contest_weights');
      $i++;
    }
    $this->db->query('DROP TABLE IF EXISTS contest_metadata');
    echo '</pre>';
  }

  /* adds the next $city_count cities from the seo_cities table that do not have contest seo pages in every combination of niche and contest type */
  public function addSEOContestCities($verification =  null, $city_count = 5)
  {
    $this->db->query("INSERT IGNORE INTO seo_contest (url_fragment, geographic, niche_id, contest_type_id)
    SELECT LOWER(CONCAT_WS('_', REPLACE(REPLACE(city, ' ', '-'), '/', '-'), niche_url, type_url)) AS url_fragment,
    LOWER(city) AS geographic, niches.id AS niche_id, dt_project_types.id AS contest_type_id FROM
    (SELECT seo_cities.* FROM seo_cities
    LEFT JOIN seo_contest ON city = geographic
    WHERE geographic IS NULL LIMIT ".$city_count.") AS cities,
    dt_project_types,
    (SELECT id, niche_url FROM mkt_metadata_niches UNION SELECT NULL AS id, NULL AS niche_url) AS niches
    WHERE dt_project_types.category_id != 32");
  }

  /* removes all backfilled contests from seo contest pages and rebackfills to get a better distribution, best to do this locally */
  public function backfillAllContestPages($verification =  null)
  {
    // $this->db->update('seo_contest', array('b1' => NULL, 'b2' => NULL, 'b3' => NULL, 'b4' => NULL, 'b5' => NULL));
    // $this->backfillNewContestPages($verification);
    $this->db->query("call backfillAllContestPages();");
  }

  /**
   *
   * Revvs's the Design Contest SEO Engine, adding new pages to the system.
   *
   * @param  integer  $verification    Sekret code
   * @param  boolean  $complete_update Do you want to completely re-process & re-distribute, or just add new pages?
   *
   */
  public function revDesignContestsSEOEngine($verification =  null, $complete_update = false)
  {
    $this->addNewContestPages($verification);
    print_r($complete_update); echo "\n";

    if ($complete_update) {
      echo 'update: complete';
      $this->db->query("call backfillAllContestPages();");
    } else {
      echo 'update: new pages only';
      $this->db->query("call backfillNewContestPages();");
    }
  }

  /** 
  * Make sure all contests are saved properly
  */
  public function contestStarted($verification = null)
  {
    $this->load->model('project');
    $now = date('Y-m-d H:i:s');
    $ten_ago = date('Y-m-d H:i:s', strtotime('10 minutes ago'));
    $projects = $this->project->get( array('start_date IS NOT NULL' => null, 'start_date <=' => $now, 'start_date >' => $ten_ago) );
    foreach( $projects as $project )
    {
      $this->project->clear();
      $this->project->load( $project );
      $this->project->save();
    }

  }
}
?>
