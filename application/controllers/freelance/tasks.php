<?php
/**
 * Tasks
 *
 * @uses CI_Controller
 * @package Freelance
 */
class Tasks extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->helper( array('email') );
  }

  /**
   * Run through all jobs and put log entries in for all jobs that will expire within the next 3 days
   */
  function processUpcomingJobExpiry($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('job', 'job', true);
    $this->load->model_only('systemlog');

    $jobs = $this->job->soonExpiring();

    foreach($jobs as $job)
    {
      $this->job->load($job);
      $job_class = get_class($this->job);
	  
	  //send email when users job is about to expire
      $this->load->model('Subscription','Subscription', true);
      $this->Subscription->add($this->job->owner()->id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['pending_expiry_message']), $this->job->id, 1, true);

      $messageType = SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['pending_expiry_message']);
      SystemLog::log(1, 0, $job_class, $this->job->id, $messageType, json_encode( array('time' => time())));
    }
  }

  /**
   * Run through all jobs and put log entries in for all jobs that have expired, and expire them
   */
  function processJobsExpired($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('job', 'job', true);
    $this->load->model_only('systemlog');

    $jobs = $this->job->hasExpired();

    foreach($jobs as $job)
    {
      $this->job->load($job);
      $job_class = get_class($this->job);
	  
	  //send weekly email if users job is expired
      $this->load->model('Subscription','Subscription', true);
      $this->Subscription->add($this->job->owner()->id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_has_expired']), $this->job->id, 1, true);

      $messageType = SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['job_has_expired']);
      $expired_log = SystemLog::log(1, 0, $job_class, $this->job->id, $messageType, json_encode( array('time' => time())));

      //Set all related "pending expiry" messages with this "has expired" message as their successor
      SystemLog::setSuccessor($expired_log->id, $job_class, $this->job->id, SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['pending_expiry_message']));

      $this->job->status = 2;
      $this->job->save();
    }
  }

  /**
   * Process subscriptions for job expiry
   */
  function processSubscriptions($verification = null, $user_id = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog'));

    $number_of_users = 0;

    $user_ids = (is_null($user_id)) ? $this->Subscription->getSubscribedUsers() : array((int)$user_id);
    foreach ($user_ids as $user_id)
    {
      $logEntries = $this->Subscription->runPendingSubscriptions($user_id, 3, 3011); //This is the object_type and message_type for jobs expiring within 3 days subscriptions

      if (count($logEntries))
      {
        // load each user individually
        $this->HTW_User->read($user_id);

        // emit email through expiry email view
        $data['subject'] = 'Some of your jobs are expiring soon!';
        $data['recipients'] = $this->HTW_User->email_address;
        $data['reply-to'] = 'evan@hiretheworld.com';

        $data['pending'] = true;

        $data['logEntries'] = $logEntries;
        $data['user'] = $this->HTW_User;

        sendMassEmail('emails/batch-expiry', $data);
        $number_of_users++;
      }


      //After talking to Evan it seems people won't need "has expired" emails, as "will expire" emails are sent immediately. If "will expire" emails stop
      //always being sent immediately (check getGlobalDeliveryOptions, case 3011 and 3012, in the subscription model) then this block of code may need to be uncommented

      // $logEntries = $this->Subscription->runPendingSubscriptions($user_id, 3, 3012); //This is the object_type and message_type for jobs expired subscriptions

      // if (count($logEntries))
      // {
        // // load each user individually
        // $this->HTW_User->read($user_id);


        // // emit email through expiry email view
        // $data['subject'] = 'Some of your jobs have expired!';
        // $data['recipients'] = $this->HTW_User->email_address;
        // $data['reply-to'] = 'evan@hiretheworld.com';

        // $data['pending'] = false;

        // $data['logEntries'] = $logEntries;
        // $data['user'] = $this->HTW_User;

        // sendMassEmail('emails/batch-expiry', $data);
        // $number_of_users++;
      // }
    }

    $data['processed_objects'] = $number_of_users;
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Batch Subscriptions Cron Complete';
    sendEmail($data, false);
  }


  /**
   * Sends an email if there is any activity on the job discussion board
   *
   * Processes all the users that are subscribed to clarification board for a job
   * checks to see if the user wants emails for clarification board activity
   * counts number of comments made on a job from the previous process time of the subscription
   * sneds an email to each user if there is any activity on the board.
   *
   * @param  int $verification
   * @param  int $user_id
   */
  function processJobActivity($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 3, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity']));
    $processed_subscriptions = 0;

    foreach( $subscriptions as $subscription )
    {
      $this->Subscription->load($subscription);

      // Check to see whether we need to process the log entries or not ...
      $this->job->read( $this->Subscription->object_key );
      if(
          ( $this->job->owner_id == $this->Subscription->user_id and $this->notification->userWantsEmail( $this->Subscription->user_id, 32 ) and $this->job->numberOfQuestions() > 1 )
          or
          ( $this->job->owner_id != $this->Subscription->user_id and $this->notification->userWantsEmail( $this->Subscription->user_id, 33 ) )
        )
      {
        $logEntries = $this->Subscription->getLogEntries( array('object_key'=>$this->Subscription->object_key) );
        $num_messages = array();

        if(count($logEntries->data))
        {
          foreach($logEntries->data as $logEntry)
          {
            $this->SystemLog->load($logEntry);
            $logdata = json_decode($this->SystemLog->message_text);

            if(!array_key_exists($this->Subscription->object_key, $num_messages))
            {
              $num_messages[$this->Subscription->object_key] = 0;
            }

            // Only count others replies. Not our own.
            if($logdata->sender_id != $this->Subscription->user_id)
            {
              $num_messages[$this->Subscription->object_key]++;
            }
          }

          // Make sure there has been an activity
          if(count($num_messages) > 0)
          {
            foreach($num_messages as $job_id => $new_messages)
            {
              // make sure there are new messages to go out
              if( $new_messages > 0 )
              {
                $this->HTW_User->read($this->Subscription->user_id);

                $data['recipients'] = $this->HTW_User->email_address;
                $data['pending'] = true;
                $data['new_messages'] = $new_messages;
                $data['user'] = $this->HTW_User;
                $data['job'] = $this->job;

                if( $this->job->owner_id == $this->Subscription->user_id )
                {
                  $data['subject'] = 'Update for "' . $this->job->title . '"';
                  sendMassEmail('emails/batch-job-activity-owner', $data);
                }
                else
                {
                  $data['subject'] = 'New Comments on "' . $this->job->title . '"';
                  sendMassEmail('emails/batch-job-activity', $data);
                }
              }
            }
          }
        }
      }
      $this->Subscription->setProcessed(true);
      $processed_subscriptions++;
    }

    $data['processed_objects'] = $processed_subscriptions;
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Job activity Cron Complete';
    sendEmail($data, false);

  }

  /**
   * Sends an email if there has been a direct reply to a users comment
   *
   * Goes through all users that are subscribed to a comment
   * For each user goes through all the comments they are subscribed to
   * and sends an email if there has been a reply available.
   *
   * checks only comments that have been made after the last process time of subscription
   *
   * @param  int $verification
   * @param  int $user_id
   */
  function processDirectReply($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'comment', 'notification', 'job'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 70, SystemLog::getMessageOffset('Comment', Comment::$_LOG_TYPES['comment_reply']));

    // Nothing to process
    if( count($subscriptions) <= 0 )
    {
      return;
    }

    // We get the first subscription because the subscriptions are ordered by processed time
    $logEntries = $this->Subscription->load($subscriptions[0])->getLogEntries();
    $logs_array = array();

    //Sort all the logs based on the comment's parent_id
    foreach($logEntries->data as $logEntry)
    {
      $log_data = json_decode($logEntry->message_text);
      $logs_array[$log_data->parent_id][] = $logEntry;
    }

    $processed_subscriptions = 0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      if($this->notification->userWantsEmail($this->Subscription->user_id, 34) and array_key_exists($this->Subscription->object_key, $logs_array))
      {
        $logs = $logs_array[$this->Subscription->object_key];

        $job_id = -1;
        $num_replies = 0;

        // If there are any logs for this comment thread
        if(count($logs))
        {
          foreach($logs as $log)
          {
            $this->SystemLog->load($log);
            $log_data = json_decode($this->SystemLog->message_text);

            //set the job id for this thread if not set
            if($job_id == -1)
            {
              $job_id = $log_data->job_id;
            }

            // Double check the process time and sender id ....
            if(strtotime($this->SystemLog->modified) >= strtotime($this->Subscription->processed) and $log_data->sender_id != $this->Subscription->user_id)
            {
              $num_replies++;
            }
          }

          if($num_replies > 0)
          {
            $this->job->read($job_id);

            $this->HTW_User->read($this->Subscription->user_id);
            $data['recipients'] = $this->HTW_User->email_address;
            $data['pending'] = true;
            $data['num_replies'] = $num_replies;
            $data['user'] = $this->HTW_User;
            $data['job'] = $this->job;
            $data['subject'] = 'Reply to comment for: ' . $this->job->_html->title;

            sendMassEmail('emails/batch-comment-reply', $data);
          }
        }
      }

      $this->Subscription->setProcessed(true);
      $processed_subscriptions++;
    }

    $data['processed_objects'] = $processed_subscriptions;
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Job activity Cron Complete';
    sendEmail($data, false);
  }

  /**
   * Sends an email for the very first comment made on a job
   *
   * Checks to see if the user is owner of the job and is
   * subscribed to the first comment email. When the email is sent
   * user's subscription is deleted.
   *
   * @param  int $verification
   * @param  int $user_id
   */
  function processFirstComment($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification', 'comment'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 3, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_first_comment']));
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

        $this->job->read($this->Subscription->object_key);
        $this->comment->read($logdata->comment_id);
        $this->HTW_User->read($this->Subscription->user_id);

        $data['recipients'] = $this->HTW_User->email_address;
        $data['pending'] = true;
        $data['user'] = $this->HTW_User;
        $data['job'] = $this->job;
        $data['log_data'] = $logdata;
        $data['comment'] = $this->comment;
        $data['subject'] = 'New message in your clarification board for "' . $this->job->_html->title . '"';

        sendMassEmail('emails/batch-job-first-comment', $data);

        //remove the subscription after we send the email.
        $this->Subscription->remove($this->Subscription->id);
      }

      $this->Subscription->setProcessed(true);
      $processed_subscriptions++;
    }

    $data['processed_objects'] = $processed_subscriptions;
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Job activity Cron Complete';
    sendEmail($data, false);
  }

  /*
  * This function closes jobs that have reached their expiry
  *
  *
  */
  function expireJobs($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('job');
    $conditions['status'] = job::$_STATUS['open'];
    $conditions['expiry_date <='] = date('Y-m-d H:i:s');
    $conditions['deleted'] = 0;
    $jobs = $this->job->get($conditions);
    $processed_objects = 0;
    foreach( $jobs as $job )
    {
      $this->job->load($job);
      $this->job->initialize( $this->job->budget_type_id );
      $this->job->closePosting();
      $processed_objects++;
    }
    $data['processed_objects'] = $processed_objects;
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Expire Jobs Cron Complete';
    sendEmail($data, false);
  }


  /**
   * Sends an email if a new employer doesn't post thier first draft within 24 hours
   *
   * @param  int $verification
   */
  function processDraftJobs($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 3, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['first_draft_job']));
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

        $this->job->read($this->Subscription->object_key);
        if($logdata->time <= time() - (24 * 60 * 60) )
        {
          if($this->job->status == Job::$_STATUS['draft'])
          {
            $this->HTW_User->read($this->Subscription->user_id);

            $data['recipients'] = $this->HTW_User->email_address;
            $data['pending'] = true;

            $data['subject'] = 'Reminder: Your Draft Project at HiretheWorld';
            $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
            $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
            $data['reply_to']['email_address']  = 'support@hiretheworld.com';
            $data['reply_to']['name'] = 'HiretheWorld Team';
            $data['signature'] = notification::$_CUSTOM_SIGNATURE;
            $data['exclude_footer'] = true;
            $data['exclude_header'] = true;

            sendMassEmail('emails/job-draft-saved', $data);
          }

          $this->Subscription->setProcessed(true);
          $this->Subscription->remove($this->Subscription->id);
        }
      }
    }
  }

  /**
   * Sends an email if a new contractor submits their first application and doesnt get hired in 48 hours
   *
   * @param  int $verification
   */
  function processFirstApplication($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'candidate', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 30, SystemLog::getMessageOffset('Candidate', Candidate::$_LOG_TYPES['first_application']));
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

        $this->candidate->read($this->Subscription->object_key);

        if($logdata->time <= time() - (2 * 24 * 60 * 60))
        {
          if($this->candidate->status < Candidate::$_STATUS['hired'])
          {
            $this->HTW_User->read($this->Subscription->user_id);
            $this->job->read($logdata->job_id);

            $data['recipients'] = $this->HTW_User->email_address;
            $data['pending'] = true;

            $data['subject'] = 'How to get Hired';
            $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
            $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
            $data['reply_to']['email_address']  = 'support@hiretheworld.com';
            $data['reply_to']['name'] = 'HiretheWorld Team';
            $data['signature'] = notification::$_CUSTOM_SIGNATURE;
            $data['exclude_footer'] = true;
            $data['exclude_header'] = true;
            $data['job'] = $this->job;
            $data['user'] = $this->HTW_User;

            sendMassEmail('emails/how-to-get-hired', $data);
          }

          $this->Subscription->setProcessed(true);
          $this->Subscription->remove($this->Subscription->id);
        }
      }
    }
  }

  /**
   * Sends an email if 2 days after posting, if no messages, assuming they have >=2 applicants
   *
   * @param  int $verification
   */
  function processApplicationReminder($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 3, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['new_job']));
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

        $this->job->read($this->Subscription->object_key);
        if($logdata->time <= time() - ((2+$logdata->count) * 24 * 60 * 60))
        {
          //if no messages and at least 2 applicants
          if($logdata->count==0)
          {
            if($this->job->numberOfCandidates('applied')==$this->job->numberOfCandidates() && $this->job->numberOfCandidates('applied') >= 2)
            {
              if($this->notification->userWantsEmail($this->Subscription->user_id, 40 ))
              {
                $this->HTW_User->read($this->Subscription->user_id);

                $data['recipients'] = $this->HTW_User->email_address;
                $data['pending'] = true;

                $data['subject'] = 'Reminder: '.$this->job->numberOfCandidates('applied').' Applicants for '.$this->job->title;
                $data['numberOfApplicants'] = $this->job->numberOfCandidates('applied');
                $data['job'] = $this->job;
                $data['user'] = $this->HTW_User;

                sendMassEmail('emails/job-applicant-reminder', $data);
              }

              $this->SystemLog->message_text = json_encode(array('count' => 1 , 'time' => time()));
              $this->SystemLog->save();
            }
          }
          else
          {
            if($this->job->numberOfCandidates('application')==$this->job->numberOfCandidates() && $this->job->numberOfCandidates('application') >= 2)
            {
              if($this->notification->userWantsEmail($this->Subscription->user_id, 40 ))
              {
                $this->HTW_User->read($this->Subscription->user_id);

                $data['recipients'] = $this->HTW_User->email_address;
                $data['pending'] = true;

                $data['subject'] = 'Tips for Finding the Right Candidate';
                $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
                $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
                $data['reply_to']['email_address']  = 'support@hiretheworld.com';
                $data['reply_to']['name'] = 'HiretheWorld Team';
                $data['signature'] = notification::$_CUSTOM_SIGNATURE;
                $data['exclude_footer'] = true;
                $data['exclude_header'] = true;
                $data['job'] = $this->job;
                $data['user'] = $this->HTW_User;

                sendMassEmail('emails/candidate-tips', $data);
              }
            }
            $this->Subscription->setProcessed(true);
            $this->Subscription->remove($this->Subscription->id);
          }
        }
      }
    }
  }

  /**
   * Sends an email after a job has been open for 12 days.
   *
   * @param  int $verification
   */
  function processExpiryReminder($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 3, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['pending_expiry_message']));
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

        $this->job->read($this->Subscription->object_key);
        if($logdata->time <= time() - (2 * 24 * 60 * 60) && $this->job->status == Job::$_STATUS['open'])
        {
          if($this->notification->userWantsEmail($this->Subscription->user_id, 40 ))
          {
            $this->HTW_User->read($this->Subscription->user_id);

            $data['recipients'] = $this->HTW_User->email_address;
            $data['pending'] = true;

            $data['subject'] = 'Reminder: '.$this->job->title.' is about to expire';
            $data['numberOfApplicants'] = $this->job->numberOfCandidates('applied');
            $data['job'] = $this->job;
            $data['user'] = $this->HTW_User;

            sendMassEmail('emails/job-expiry-reminder', $data);
          }

          $this->Subscription->setProcessed(true);
          $this->Subscription->remove($this->Subscription->id);
        }
      }
    }
  }

  /**
   * Sends an email After a job has been expired for 7 days and every 7 after that if no action is taken (hasn’t been closed, reposted, or hired)
   *
   * @param  int $verification
   */
  function processExpiredReminder($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 3, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_has_expired']));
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

        $this->job->read($this->Subscription->object_key);
        if($logdata->time <= time() - (7 * 24 * 60 * 60))
        {
          if($this->job->checkExpired())
          {
            if($this->notification->userWantsEmail($this->Subscription->user_id, 40 ))
            {
              $this->HTW_User->read($this->Subscription->user_id);

              $data['recipients'] = $this->HTW_User->email_address;
              $data['pending'] = true;

              $data['subject'] = 'Reminder: Your Job Posting has expired';
              $data['numberOfApplicants'] = $this->job->numberOfCandidates('applied');
              $data['job'] = $this->job;
              $data['user'] = $this->HTW_User;
              $data['expired'] = true;

              sendMassEmail('emails/job-expiry-reminder', $data);
            }

            $this->SystemLog->message_text = json_encode(array('time' => time()));
            $this->SystemLog->save();
          }
          else
          {
            $this->Subscription->setProcessed(true);
            $this->Subscription->remove($this->Subscription->id);
          }
        }
      }
    }
  }

}
?>
