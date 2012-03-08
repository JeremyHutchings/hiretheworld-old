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
   * Process contests in wrapup and set them to complete if everything is complete
   */
  function processComplete($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    $this->load->model('project', 'project', true);
    $this->load->model('ProjectWinner', 'projectWinner', true);
    $this->load->model('dt_user', 'user', true);

    $projects = $this->project->get( array('status'=>project::$_STATUS['Wrap Up']) );
    $processed_objects = 0;
    foreach( $projects as $project )
    {
      $this->project->read($project->id);
      foreach( $this->project->winners() as $winner )
      {

        $this->projectWinner->load($winner);
        if( //If this winner has a prize greater than minimum but one or both parties has not completed wrapup, or not all prizes are given out, stay in wrapup
           ($this->projectWinner->requiresRating()
           and !( $this->project->owner()->rated($this->projectWinner) and $this->projectWinner->entry()->designer()->rated($this->projectWinner)))
           or ( count($this->project->prizes(true)) > 0 ) )
        {
          $this->project->status = project::$_STATUS['Wrap Up'];
          break;
        }
        else
        {
          $this->project->status = project::$_STATUS['Complete'];
          $processed_objects++;
        }
      }
      //Only log completion once per project
      if ($this->project->status == project::$_STATUS['Complete'])
      {
        $this->project->logClassMessage(Project::$_LOG_TYPES['contest_complete']);
      }
      $this->project->save();
    }
    $data['processed_objects'] = $processed_objects;
    $this->user->clear();
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Project Completion Cron Complete';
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

    $user_ids = (is_null($user_id)) ? $this->Subscription->getSubscribedUsers(2101) : array((int)$user_id);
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
          $data['contest_url'] = site_url('designtourney/project/' . url_title($proj->name) . '/' . $proj->id);
          $data['extension_length'] = Project::$_EXTENSION_LENGTH;
          $data['user'] = $this->DT_User;

          sendMassEmail('emails/batch-paid-extension', $data);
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
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['new_entries']));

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
        sendMassEmail('emails/batch-new-entries', $data);
      }
      $this->Subscription->setProcessed(true);
    }
  }

  /**
   * Sends an email for the very first entry for a contest
   *
   * @param  int $verification
   */
  function processFirstEntry($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_entry']));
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

        sendMassEmail('emails/batch-first-entry', $data);

        //remove the subscription after we send the email.
        $this->Subscription->remove($this->Subscription->id);
      }
      $this->Subscription->setProcessed(true);
    }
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
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['feedback_reminder']));
    $processed_subscriptions = 0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $logEntries = $this->Subscription->getLogEntries( array('object_key'=> $this->Subscription->object_key) );

      if( count($logEntries->data) )
      {
        //Load the first log entry to the get the first comment
        $logEntries = $logEntries->data;
        $this->SystemLog->load($logEntries[0]);

        $logdata = json_decode($this->SystemLog->message_text);

        $this->project->read($this->Subscription->object_key);

        if($logdata->time <= time() - (24 * 60 * 60))
        {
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

              sendMassEmail('emails/contest-needs-feedback', $data);
            }
          }

          $this->Subscription->setProcessed(true);
          $this->Subscription->remove($this->Subscription->id);
        }
      }
    }
  }

  /**
   * Sends an email 24 hours before the end of the users first contest
   *
   * @param  int $verification
   */
  function processExtensionReminder($verification = null)
  {
    if($verification != '6810006839')
      return;

    echo '<script type="text/javascript">console.log("'.$this->auth_user->numberOfActivities(array('type' => 2)).'");</script>';

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_project']));
    $processed_subscriptions = 0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $logEntries = $this->Subscription->getLogEntries( array('object_key'=> $this->Subscription->object_key) );

      if( count($logEntries->data) )
      {
        //Load the first log entry to the get the first comment
        $logEntries = $logEntries->data;
        $this->SystemLog->load($logEntries[0]);

        $logdata = json_decode($this->SystemLog->message_text);

        $this->project->read($this->Subscription->object_key);

        $end_date = $dateTime = new DateTime ($this->project->end_date());
        $day_from_end = mktime(0, 0, 0, $end_date->format("m"), $end_date->format("d")-1, $end_date->format("y"));

        if(time() >= $day_from_end && $this->project->status == 2)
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

          sendMassEmail('emails/contest-near-complete', $data);

          $this->Subscription->setProcessed(true);
          $this->Subscription->remove($this->Subscription->id);
        }
      }
    }
  }

  function processUploadReminder($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'project', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['files_uploaded']));
    $processed_subscriptions = 0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $logEntries = $this->Subscription->getLogEntries( array('object_key'=> $this->Subscription->object_key) );

      if( count($logEntries->data) )
      {
        //Load the first log entry to the get the first comment
        $logEntries = $logEntries->data;
        $this->SystemLog->load($logEntries[0]);

        $logdata = json_decode($this->SystemLog->message_text);

        $this->project->read($this->Subscription->object_key);

        if($logdata->time <= time() - (2 * 24 * 60 * 60))
        {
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

              sendMassEmail('emails/contest-upload-reminder', $data);
            }

            if($logdata->count)
            {
              $this->Subscription->setProcessed(true);
              $this->Subscription->remove($this->Subscription->id);
            }
            else
            {
              $this->SystemLog->message_text = json_encode(array('count' => 1 , 'time' => time()));
              $this->SystemLog->save();
            }
          }else{
            $this->Subscription->setProcessed(true);
            $this->Subscription->remove($this->Subscription->id);
          }
        }
      }
    }
  }

}
?>
