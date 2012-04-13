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
    ini_set('memory_limit', '256M');
	}

  /**
   * Run through all jobs and put log entries in for all jobs that will expire within the next 3 days
   */
  public function processUpcomingJobExpiry($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('job', 'job', true);
    $this->load->model_only('systemlog');

    $jobs = $this->job->soonExpiring();
    $processed_jobs = 0;
    foreach($jobs as $job)
    {
      $this->job->load($job);
      $job_class = get_class($this->job);

	  //send email when users job is about to expire
      $this->load->model('Subscription','Subscription', true);
      $this->Subscription->add($this->job->owner()->id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['pending_expiry_message']), $this->job->id, 1, true, Subscription::generateTrigger(2));

      $messageType = SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['pending_expiry_message']);
      SystemLog::log(1, 0, $job_class, $this->job->id, $messageType);
      $processed_jobs++;
    }
    sendCronEmail(__FUNCTION__, $processed_jobs);
  }

  /**
   * Run through all jobs and put log entries in for all jobs that have expired, and expire them
   */
 public function processJobsExpired($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('job', 'job', true);
    $this->load->model_only('systemlog');

    $jobs = $this->job->hasExpired();
    $processed_jobs = 0;
    foreach($jobs as $job)
    {
      $this->job->clear();
      $this->job->load($job);

      $job_class = get_class($this->job);
      $this->job->initialize( $this->job->budget_type_id );
	  //send weekly email if users job is expired
      $this->load->model('Subscription','Subscription', true);
      $this->Subscription->add($this->job->owner()->id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_has_expired']), $this->job->id, 1, true, Subscription::generateTrigger(2));

      $messageType = SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['job_has_expired']);
      $expired_log = SystemLog::log(1, 0, $job_class, $this->job->id, $messageType);

      //Set all related "pending expiry" messages with this "has expired" message as their successor
      SystemLog::setSuccessor($expired_log->id, $job_class, $this->job->id, SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['pending_expiry_message']));

      $this->job->closePosting();
      $processed_jobs++;
    }
    sendCronEmail(__FUNCTION__, $processed_jobs);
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
 public function processJobActivity($verification = null)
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
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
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
 public function processDirectReply($verification = null)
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

    sendCronEmail(__FUNCTION__, $processed_subscriptions);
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
 public function processFirstComment($verification = null)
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

    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email if a new employer doesn't post thier first draft within 24 hours
   *
   * @param  int $verification
   */
 public function processDraftJobs($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 3, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['first_draft_job']));
    $processed_subscriptions=0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->job->read($this->Subscription->object_key);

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
      $processed_subscriptions++;
      $this->Subscription->remove($this->Subscription->id);
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email if a new contractor submits their first application and doesnt get hired in 48 hours
   *
   * @param  int $verification
   */
 public function processFirstApplication($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'contract', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 30, SystemLog::getMessageOffset('Contract', Contract::$_LOG_TYPES['first_application']));
    $processed_subscriptions=0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->contract->read($this->Subscription->object_key);

      if($this->contract->status < Contract::$_STATUS['hired'])
      {
        $this->HTW_User->read($this->Subscription->user_id);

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
        $data['job'] = $this->contract->job();
        $data['user'] = $this->HTW_User;

        sendMassEmail('emails/how-to-get-hired', $data);
      }
      $this->Subscription->remove($this->Subscription->id);
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email if 2 days after posting, if no messages, assuming they have >=2 applicants
   *
   * @param  int $verification
   */
 public function processApplicationReminder($verification = null)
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

      $this->job->read($this->Subscription->object_key);

      //if no messages and at least 2 applicants
      if(!$this->Subscription->processed())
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
          $this->Subscription->setProcessed(true);
        }
        $this->Subscription->trigger_time = Subscription::generateTrigger(3);
        $this->Subscription->save();
      }
      else
      {
        if($this->job->numberOfCandidates('candidate') == $this->job->numberOfCandidates() && $this->job->numberOfCandidates('candidate') >= 2)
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
        $this->Subscription->remove($this->Subscription->id);
      }
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email after a job has been open for 12 days.
   *
   * @param  int $verification
   */
 public function processExpiryReminder($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 3, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['pending_expiry_message']));
    $processed_subscriptions=0;

    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->job->read($this->Subscription->object_key);

      if($this->job->is('open') && !$this->job->deleted)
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
        $this->Subscription->remove($this->Subscription->id);
      }
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email After a job has been expired for 7 days and every 7 after that if no action is taken (hasn’t been closed, reposted, or hired)
   *
   * @param  int $verification
   */
 public function processExpiredReminder($verification = null)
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

      $this->job->read($this->Subscription->object_key);
      if($this->job->is('closed') && !$this->job->deleted)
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
      }
      $this->Subscription->remove($this->Subscription->id);
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Goes through all the processes that are delayed 
   * Puts them in to pending if 2 hours has passed
   */
  public function processTimelineUpdates($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $now = strtotime(date('Y-m-d H:i:s'));

    // 1 HOUR
    $DELAY = 1*60*60;

    $this->load->model('workdiary');
    $updates = $this->workdiary->get(array(
      'status' => workdiary::$_STATUS['delayed'],
      'type'   => array(workdiary::$_TYPES['auto'], workdiary::$_TYPES['manual'])
    ));

    $num_processed = 0;
    foreach($updates as $update)
    {
      if( ($now - strtotime($update->timestamp)) >= $DELAY )
      {
        $this->workdiary->clear();
        $this->workdiary->load($update);
        $this->workdiary->sendToEmployer();
      }

      $num_processed++;
    }

    $data['processed_objects'] = $num_processed;
    $data['user']->email_address = 'sasan.hezarkhani@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Project Time Line Cron Complete';
    sendEmail($data, false);
  }

  /**********************************************************************
   *                  HOW AUTO BILLING WORKS                            *
   *                                                                    *
   * |<---   7 DAYS  --->|<--- 4 DAYS--->|<---   6 DAYS   --->|         *
   * |                   |               |                    |         *
   * /-------------------+---------------+--------------------\         *
   * |    WORK PERIOD    | REVIEW PEROID |    SECURITY PERIOD |         *
   * \-------------------+---------------+--------------------/         *
   *                     |               |                    |         *
   *          Create   <-/               |                    |         *
   *          invoice                    |                    |         *
   *          for last week              |                    |         *
   *           (autoBillAssigments)      |                    |         *
   *                                     |                    |         *
   *                    Lock Updates   <-/                    |         *
   *                    AND charge the                        |         *
   *                    employer                              |         *
   *                      (processAutoBillInvoices)           |         *
   *                                                          |         *
   *                                        Transfer Funds  <-/         *
   *                                        to freelancer's             *
   *                                        account                     *
   *                                         (releaseAutobillFunds)     *
   *                                                                    *
   **********************************************************************/


  /**
   * Runs at the BEGINNING of Security period
   *  creates invoices with billable amounts
   */
  public function autoBillAssignments($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    $this->load->model('assignment');
    $this->load->model('invoice');
    $this->load->model('ledger');
    $this->load->library('operation');

    $assignments = $this->db->where('end_date IS NULL')
                            ->order_by('start_date DESC')
                            ->group_by('id')
                            ->get('fr_assignments')->result();

    $period = date('YW') - 1;
    $processed_objects = 0;

    foreach( $assignments as $assignment )
    {
      $this->assignment->clear();
      $this->assignment->load($assignment);

      // @TODO uncomment when contract negotiation is merged
      // if( $this->assignment->application()->terms()->job_type != 'h' )
      //  continue;

      $bill_amount = $this->assignment->amountBillable($period);

      if( $bill_amount > 0 )
      {
        echo '<br />' . $assignment->id . ' :: ' . $bill_amount;

        $note = 'Auto Bill';

        $this->invoice->clear();
        $this->invoice->setRawAmount($this->assignment, $bill_amount);
        $this->invoice->origin_user_id = $this->assignment->job()->owner_id;
        $this->invoice->secondary_user_id = null;
        $this->invoice->action = Invoice::$_ACTION['fr_autobill_in_review'];
        $this->invoice->note = $note;
        $this->invoice->status = Ledger::$_STATUS['proposed'];
        $this->invoice->trigger_date = date('Y-m-d 00:00:00', strtotime('+' . Invoice::$_REVIEW_PERIOD_LENGTH . ' days'));
        $this->invoice->save();

        $employer_id = $this->assignment->client()->id;
        $project_id = $this->assignment->project_get_project_id();
        $freelancer_id = $this->assignment->application()->provider_id;

        Ledger::proposeTransfer($this->invoice->amt_total, $employer_id, $project_id, Ledger::$_TYPE['default'], $freelancer_id, $project_id, Ledger::$_TYPE['default'], null, $note, $this->invoice->id);
      }

      $processed_objects++;
    }

    sendCronEmail(__FUNCTION__, $processed_objects);
  }

  /**
   * Runs at the END of Review period
   *  Charnges employers and locks updates
   */
  public function processAutoBillInvoices($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    ///////////////////////////////////////////////
    //
    // CHARGE EMPLOYERS FOR PREVIOUS WEEK's WORK
    // 
    ///////////////////////////////////////////////
    $this->load->model('invoice');
    $this->load->model('ledger');
    $this->load->model('systemproject');
    $this->load->library('operation');

    // Getting auto bill pending invoices
    $invoices = $this->db->where('(action & 0x7F400018) = 0x02400018')
                         ->where('status', Ledger::$_STATUS['proposed'])
                         ->where('trigger_date <=', date('Y-m-d H:i:s'))
                         ->get('invoices')->result();

    $failed_invoices = array();
    $processed_objects = 0;

    foreach( $invoices as $invoice )
    {
      // load the invoice and assignment
      $this->invoice->load($invoice);
      $this->systemproject->project_factory($invoice->project_id, 'assignment');
      
      // Don't process disputed invoices
      if( $this->invoice->isAction('flag_disputed') )
      {
        continue;
      }
       
      // Allow the client to pay only if he has a verified payment method or has enough money on his account
      if( $this->assignment->client()->canVerifyBalance($this->invoice->amt_total, $invoice->project_id) )
      {
        $transaction_ids = array();

        $employer_id = $this->assignment->job()->owner_id;
        $freelancer_id = $this->assignment->provider_id;
        $project_id = $this->assignment->project_get_project_id();

        // direct funding failed, so attempt to charge payment method if
        // $invoice->rawTotal > min_immediate
        if (Ledger::pushTransactions($transaction_ids, Ledger::fundProject($this->invoice->amt_total, $employer_id, $project_id, null, $this->invoice->note, $this->invoice->id, null, true, true)) === false)
        {
          // Charge Failed
          $failed_invoices[] = $this->invoice->id; 
          continue;
        }

        // enough funds in escrow: do a direct transfer
        if (Ledger::pushTransactions($transaction_ids, $this->operation->transferFREscrowFunds($this->assignment, $this->invoice->amountParts(), $this->invoice->note, $this->invoice->id, null)) === false)
        {
          $failed_invoices[] = $this->invoice->id; 
          continue;
        }

        Ledger::markTransferCompleted($this->invoice->proposedTransactionId());

        $this->invoice->status = Ledger::$_STATUS['completed'];
        $this->invoice->save();

        $this->invoice->id = '(null)';
        $this->invoice->user_id = '(null)';
        $this->invoice->secondary_user_id = $this->assignment->provider_id;
        $this->invoice->action = Invoice::$_ACTION['fr_autobill_paid'];
        $this->invoice->status = Ledger::$_STATUS['proposed'];
        $this->invoice->trigger_date = date('Y-m-d 00:00:00', strtotime('+' . Invoice::$_SECURITY_PERIOD_LENGTH . ' days'));

        $this->invoice->save();
      }
      else
      {
        $failed_invoices[] = $this->invoice->id;
      }

      $processed_objects++;
    }

    ///////////////////////////////////////////////
    //
    // LOCK ALL THE UPDATES FROM PREVIOUS WEEK
    // 
    ///////////////////////////////////////////////
    $LOCK_DELAY = 1;
    
    $current_pay_period = date('YW');

    $this->load->model('workdiary');
    $updates = $this->workdiary->get(array(
      'status != ' => workdiary::$_STATUS['locked'],
      'type'   => array(workdiary::$_TYPES['auto'], workdiary::$_TYPES['manual'], workdiary::$_TYPES['time'])
    ));

    foreach($updates as $update)
    {
      if( $update->pay_period <= ($current_pay_period - $LOCK_DELAY) )
      {
        $this->workdiary->clear();
        $this->workdiary->load($update);
        $this->workdiary->status = workdiary::$_STATUS['locked'];
        $this->workdiary->save();
      }
    }

    // Failed
    if( count($failed_invoices) )
    {
      $this->load->helper('email');
      $data['user']->email_address = 'admin@hiretheworld.com';
      $data['subject'] = 'Ledger Autobill Fund Failed';
      $data['invoices'] = $failed_invoices;
      $data['view'] = 'emails/admin/auto-bill-fail';
      sendEmail($data);
    }

    sendCronEmail(__FUNCTION__, $processed_objects);
  }

  /**
   * Runs at the END of Security period
   *  transfers all funds to the freelancers
   */
  public function releaseAutobillFunds($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    $this->load->model('invoice');
    $this->load->model('ledger');
    $this->load->model('systemproject');
    $this->load->library('operation');

    // Getting auto bill pending invoices that are charged
    $invoices = $this->db->where('(action & 0x7F400028) = 0x02400028')
                         ->where('status', Ledger::$_STATUS['proposed'])
                         ->where('trigger_date <=', date('Y-m-d H:i:s'))
                         ->get('invoices')->result();

    $failed_invoices = array();
    $processed_objects = 0;
    foreach( $invoices as $invoice )
    {
      $this->invoice->load($invoice);
      $this->systemproject->project_factory($invoice->project_id, 'assignment');

      $transaction_ids = array();

      $employer_id = $this->assignment->job()->owner_id;
      $freelancer_id = $this->assignment->provider_id;
      $project_id = $this->assignment->project_get_project_id();

      if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($this->invoice->amt_freelancer, $freelancer_id, $project_id, null, $this->invoice->note, $this->invoice->id, null)) === false)
      {
        $failed_invoices[] = $this->invoice->id;
        continue;
      }

      $this->invoice->status = Ledger::$_STATUS['completed'];
      $this->invoice->save();

      $processed_objects++;
    }

    // Failed
    if( count($failed_invoices) )
    {
      $this->load->helper('email');
      $data['user']->email_address = 'admin@hiretheworld.com';
      $data['subject'] = 'Ledger Autobill Fund Transfer Failed';
      $data['invoices'] = $failed_invoices;
      $data['view'] = 'emails/admin/auto-bill-fail';
      sendEmail($data);
    }

    sendCronEmail(__FUNCTION__, $processed_objects);
  }
  /**
   * Generates adwords keywords for a list of jobs and inserts them into the database
   *
   * @param  int $verification
   *
   */
  public function generateJobKeywords($verification = null)
  {
    if($verification != '6810006839')
      return;

    $ids = array(698, 489, 1170, 1588, 662, 704, 1572, 1425, 1410, 668);
    $this->load->model('job', 'job', true);

    foreach ($ids as $id) {
      $job = $this->job->read($id);
      $keyword_list = $job->generateKeywords(50);

      foreach ($keyword_list as $keyword) {
        $this->db->query('INSERT IGNORE INTO seo_keywords (text, competition, monthly_search, words) VALUES ("'.$keyword->text.'",'.$keyword->competition.','.$keyword->monthly_search.','.$keyword->words.')');
        $this->db->where('text', $keyword->text)->set('fetch_count','fetch_count+1', false)->update('seo_keywords');
        $keyword_id = $this->db->select('id')->where('text', $keyword->text)->get('seo_keywords')->row()->id;
        $this->db->query('INSERT IGNORE INTO seo_parents (keyword_id, parent_id, parent_type, last_generated) VALUES ("'.$keyword_id.'",'.$job->id.', 3, NOW())');
      }
    }
  }

  /**
   * Generates the keywords to input into the adwords tool for a job
   *
   * @param  int $verification
   * @param  int $id
   *
   */
  public function generateJobKeywordList($verification = null, $id = null)
  {
    if($verification != '6810006839')
      return;
    if($id==null)
      return;

    $this->load->model('job', 'job', true);

    $job = $this->job->read($id);
    $this->load->library('keyword_generator');

    $other_keywords = $job->description;
    // foreach ($job->skills() as $skill) {
    //   $other_keywords.= ' '.$skill->name;
    // }

    $this->keyword_generator->generateKeywordList($job->title, $other_keywords, $job->subcategory()->name);
  }

}
?>
