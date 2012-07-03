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
   * Run through all jobs and put log entries in for all jobs that will expire
   * within the next 3 days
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
   * Run through all jobs and put log entries in for all jobs that have expired,
   * and expire them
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

      //Set all related "pending expiry" messages with this "has expired" message
      //as their successor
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
   * counts number of comments made on a job from the previous process time of
   * the subscription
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
                  $data['email_type'] = 112;
                  sendMassEmail('emails/batch-job-activity-owner', $data);
                }
                else
                {
                  $data['subject'] = 'New Comments on "' . $this->job->title . '"';
                  $data['email_type'] = 112;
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
   * checks only comments that have been made after the last process time of
   * subscription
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

    // We get the first subscription because the subscriptions are ordered by
    // processed time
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
            $data['email_type'] = 113;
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
        $data['email_type'] = 114;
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
        $data['email_type'] = 115;
        sendMassEmail('emails/job-draft-saved', $data);
      }
      $processed_subscriptions++;
      $this->Subscription->remove($this->Subscription->id);
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email if a new contractor submits their first application and
   * doesnt get hired in 48 hours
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
        $data['email_type'] = 116;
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
            $data['email_type'] = 117;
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
            $data['email_type'] = 118;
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
          $data['email_type'] = 119;
          sendMassEmail('emails/job-expiry-reminder', $data);
        }
        $this->Subscription->remove($this->Subscription->id);
      }
      $processed_subscriptions++;
    }
    sendCronEmail(__FUNCTION__, $processed_subscriptions);
  }

  /**
   * Sends an email After a job has been expired for 7 days and every 7 after
   * that if no action is taken (hasn’t been closed, reposted, or hired)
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
          $data['email_type'] = 120;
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
   * Puts them in to approved if 2 hours has passed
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

    sendCronEmail(__FUNCTION__, $num_processed);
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
  public function autoBillAssignments($verification = null, $assignment_id = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    $this->load->model('assignment');
    $this->load->model('invoice');
    $this->load->model('ledger');
    $this->load->library('operation');

    $period = strtotime( '-1 week ');
    $period = date('YW', $period);

    // Get assignments that have a work diary update for the last pay period
    $this->db->select('fr_assignments.*')
             ->join('work_diary w', 'w.assignment_id = fr_assignments.id')
             ->where('w.pay_period', $period)
             ->order_by('start_date DESC')
             ->group_by('fr_assignments.id');

    // Run for a specific assignment
    if( $assignment_id != null )
      $this->db->where('w.assignment_id', $assignment_id);

    $assignments =  $this->db->get('fr_assignments')->result();

    $processed_objects = 0;

    foreach( $assignments as $assignment )
    {
      $this->assignment->clear();
      $this->assignment->load($assignment);

      if( $this->assignment->application()->terms()->job_type != 'h' )
        continue;

      $billable_time = $this->assignment->timeBillable($period);
      $bill_amount = $this->assignment->amountBillable($period);

      $invoice_time = secondsToString($billable_time->billable, true);
      $overtime_invoice_time = secondsToString($billable_time->overtime, true);

      $note = 'Auto Bill for ' . $invoice_time->string;
      $overtime_note = 'Overtime Auto Bill for ' . $overtime_invoice_time->string;

      if( $bill_amount->sum > 0 )
      {
        // Create an invoice for amount billable and attach all the updates for
        // that amount to the created invoice
        if($bill_amount->billable > 0)
        {
          $invoice_id = $this->operation->createFRAutobill($this->assignment, $bill_amount->billable, $note);

          $this->db->set('invoice_id',  $invoice_id)
                   ->where('assignment_id', $this->assignment->id)
                   ->where('pay_period', $period)
                   ->where('overtime', 0)
                   ->where_in('id', $billable_time->update_ids)
                   ->update('work_diary');
        }

        if($bill_amount->overtime > 0.50)
        {
          $invoice_id = $this->operation->createFRAutobill($this->assignment, $bill_amount->overtime, $overtime_note, true);

          $this->db->set('invoice_id',  $invoice_id)
                   ->where('assignment_id', $this->assignment->id)
                   ->where('pay_period', $period)
                   ->where('overtime', 1)
                   ->where_in('id', $billable_time->update_ids)
                   ->update('work_diary');
        }

        // EMAIL THE EMPLOYER
        $data['recipients'] = $this->assignment->owner()->email_address;
        $data['subject'] = 'You have been auto billed for your job "'. $this->assignment->job()->_html->title.'"';
        $data['assignment'] = $this->assignment;
        $data['bill_amount'] = $bill_amount->billable;
        $data['bill_time'] = $invoice_time;
        $data['email_type'] = 121;
        sendMassEmail('emails/freelance-auto-bill-employer', $data);

        // EMAIL THE FREELANCER
        $data['recipients'] = $this->assignment->provider()->email_address;
        $data['subject'] = 'Review period for job "'. $this->assignment->job()->_html->title.'" has started';
        $data['assignment'] = $this->assignment;
        $data['bill_amount'] = $bill_amount->billable;
        $data['bill_time'] = $invoice_time;
        $data['email_type'] = 122;
        sendMassEmail('emails/freelance-auto-bill-freelancer', $data);

        $processed_objects++;
      }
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
    $invoices = $this->db->where('(action & 0x7F410058) = 0x02400018')
                         ->where('status', Ledger::$_STATUS['proposed'])
                         ->where('trigger_date <=', date('Y-m-d H:i:s'))
                         ->where('trigger_date IS NOT NULL')
                         ->get('invoices')->result();

    $failed_invoices = array();
    $invoice_projects = array();

    $processed_objects = 0;
    foreach( $invoices as $invoice )
    {
      $this->invoice->load($invoice);
      if( $this->operation->transferFRAutobill($this->invoice) )
      {
        $processed_objects++;
      }
      else
      {
        $failed_invoices[] = $this->invoice->id;
      }

      $invoice_projects[] = $this->invoice->project_id;
    }

    ///////////////////////////////////////////////
    //
    // LOCK ALL THE UPDATES FROM PREVIOUS WEEK
    //
    ///////////////////////////////////////////////

    // what assignments to lock?
    if( count($invoice_projects) )
    {
      $assignments =  $this->db->select('project_job_id')
                            ->where_in('project_id', $invoice_projects)
                            ->get('projects')->result();

      $assignment_ids = extract_subelements_from_array($assignments, 'project_job_id');

      $period = strtotime( '-1 week ');
      $period = date('YW', $period);

      if( count($assignment_ids) )
      {
        $this->load->model('workdiary');
        $updates = $this->workdiary->get(array(
          'assignment_id' => $assignment_ids,
          'status != '    => workdiary::$_STATUS['locked'],
          'type'          => array(workdiary::$_TYPES['auto'], workdiary::$_TYPES['manual'], workdiary::$_TYPES['time'],
          'pay_period'    => $period,
          'overtime'      => 0)
        ));

        foreach($updates as $update)
        {
          if( $update->pay_period <= $period )
          {
            $this->workdiary->clear();
            $this->workdiary->load($update);
            $this->workdiary->status = workdiary::$_STATUS['locked'];
            $this->workdiary->save();
          }
        }
      }
    }

    // Failed
    if( count($failed_invoices) )
    {
      $this->load->helper('email');
      $data['user']->email_address = new stdClass;
      $data['user']->email_address = (ENVIRONMENT == 'production') ? 'moderation@hiretheworld.com' : 'htw-moderation@mailinator.com';
      $data['subject'] = 'Ledger Autobill Fund Failed';
      $data['invoices'] = $failed_invoices;
      $data['view'] = 'emails/admin/auto-bill-fail';
      $data['email_type'] = 94;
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
    $invoices = $this->db->where('(action & 0x7F410028) = 0x02400028')
                         ->where('status', Ledger::$_STATUS['proposed'])
                         ->where('trigger_date <=', date('Y-m-d H:i:s'))
                         ->where('trigger_date IS NOT NULL')
                         ->get('invoices')->result();

    $failed_invoices = array();
    $processed_objects = 0;
    foreach( $invoices as $invoice )
    {
      $this->invoice->load($invoice);
      if($this->operation->completeFRAutobill($this->invoice))
      {
        $processed_objects++;
      }
      else
      {
        $failed_invoices[] = $this->invoice->id;
      }
    }

    // Failed
    if( count($failed_invoices) )
    {
      $this->load->helper('email');
      $data['user']->email_address = (ENVIRONMENT == 'production') ? 'moderation@hiretheworld.com' : 'htw-moderation@mailinator.com';
      $data['subject'] = 'Ledger Autobill Fund Transfer Failed';
      $data['invoices'] = $failed_invoices;
      $data['view'] = 'emails/admin/auto-bill-fail';
      $data['email_type'] = 94;
      sendEmail($data);
    }

    sendCronEmail(__FUNCTION__, $processed_objects);
  }
  /**
   * Generates adwords keywords for a list of jobs and inserts them into the
   * database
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
