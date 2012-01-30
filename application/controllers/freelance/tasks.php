<?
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

  function processTransactions($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('fr_user', 'user', true);
    $this->load->library('beanstream');
    $this->load->model('paymentmethod', 'paymentMethod', true);
    $this->load->model('notification', 'notification', true);
    $this->load->model('payment', 'payment', true);
    $payments = $this->payment->get( array('funded'=>0) );
    $processed_users = array();
    $processed_objects = 0;
    $users = array();
    foreach( $payments as $payment )
    {
      $this->payment->load( $payment );
      if( $this->payment->is('assignment') or $this->payment->is('freelance final payment') )
      {
        $user = $this->payment->source()->job()->owner();
        if( $user->balance(null, 1) < 0 and !in_array($user->id, $processed_users) )
        {
          $processed_users[] = $user->id;
          if( $this->paymentMethod->readPrimary( $user->id ) )
          {
            $amount = abs( $user->balance(null, 1) );
            if( $this->paymentMethod->chargeProfile( number_format($amount, 2) ) )
            {
              $this->payment->clear();
              $this->payment->site = config_item('sites')->freelance;
              $this->payment->amount = $amount;
              $this->payment->source_id = $this->paymentMethod->id;
              $this->payment->date = date( 'Y-m-d H:i:s' );
              $this->payment->type = payment::$_TYPES['payment method'];
              $this->payment->note = 'Credit Card payment for freelance contracts';
              $this->payment->save();
              $this->notification->paymentReceived($this->payment);

              $users[$user->user_name] = array('amount' => $amount, 'method' => $this->payment->source()->cardType(), 'note' => $this->payment->note);

              $processed_objects++;
            }
            else
            {
              $this->notification->paymentFailed($this->paymentMethod, $amount);
            }
          }
          if( count( $user->paymentMethods(paymentMethod::$_STATUSES['active'])) == 0 )
          {
            $this->notification->paymentMethodMissing($user);
          }
        }
      }
    }
    if(!empty($users)){
      $data['user']->email_address = 'payments@hiretheworld.com';
      $data['subject'] = 'ChiChing';
      $data['view'] = 'emails/admin/payment-received-admin';
      $data['paying_users'] = $users;
      sendEmail($data);
    }
    $data['processed_objects'] = $processed_objects;
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Process Transaction Cron Complete';
    sendEmail($data, false);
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

      $messageType = SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['pending_expiry_message']);
      SystemLog::log(1, 0, $job_class, $this->job->id, $messageType);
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

      $messageType = SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['job_has_expired']);
      $expired_log = SystemLog::log(1, 0, $job_class, $this->job->id, $messageType);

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
    $data['user']->email_address = 'sasan.hezarkhani@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Batch Subscriptions Cron Complete';
    sendEmail($data, false);
  }

  
  /**
   * Sends an email if there is any activity on the job discussion board
   * @param  [type] $verification [description]
   * @return [type]
   */
  function processJobActivity($verification = null, $user_id = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'job', 'notification'));
    
    $user_ids = (is_null($user_id)) ? $this->Subscription->getSubscribedUsers() : array((int)$user_id);
    
    $number_of_processed_users = 0;

    foreach ($user_ids as $user_id)
    {
      $subscriptions = Subscription::getPendingSubscriptions($user_id, 3, Job::$_SUBSCRIPTION_TYPES['periodic_update']);

      // If the user wants emails for a new question posted or a new clarification posted.
      if($this->notification->userWantsEmail($user_id, '32') || $this->notification->userWantsEmail($user_id, '33'))
      {
        foreach($subscriptions as $subscription)
        {
          $this->Subscription->load($subscription);
          $logEntries = $this->Subscription->getLogEntries();
          $num_messages = array();
        
          if(count($logEntries))
          {
            foreach($logEntries->data as $logEntry)
            {
              if($logEntry->message_type == Job::$_SUBSCRIPTION_TYPES['periodic_update'])
              {
                $this->SystemLog->load($logEntry);
                if($this->SystemLog->object_key == $subscription->object_key)
                {
                  $processed = (empty($this->SystemLog->processed)) ? 0 : strtotime($this->SystemLog->processed);
                  $prev_run = strtotime('-12 hours');

                  //if($processed == 0 ||  $processed >= $prev_run)
                  if($processed == 0)
                  {
                    $logdata = json_decode($this->SystemLog->message_text);
                    
                    if(!array_key_exists($this->SystemLog->object_key, $num_messages))
                    {
                      $num_messages[$this->SystemLog->object_key] = 0;  
                    }

                    // Only count others replies. Not our own.
                    if($logdata->sender_id != $user_id)
                    {
                      $num_messages[$this->SystemLog->object_key]++;
                    }
                    $this->SystemLog->setProcessed(true);
                  }
                }
              }
            }

            // Make sure there has been an activity
            if(count($num_messages) > 0)
            {
              foreach($num_messages as $job_id => $new_messages)
              {
                $this->job->clear();
                $this->job->read($job_id);

                if($this->job->exists() and $this->job->is('active') and $new_messages > 0)
                {
                  $this->HTW_User->read($user_id);

                  $data['recipients'] = $this->HTW_User->email_address;
                  $data['pending'] = true;
                  $data['new_messages'] = $new_messages;
                  $data['user'] = $this->HTW_User;
                  $data['job'] = $this->job;

                  if($user_id == $this->job->owner()->id)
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
      }
      $number_of_processed_users++;
    }


    $data['processed_objects'] = $number_of_processed_users;
    $data['user']->email_address = 'sasan.hezarkhani@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Job activity Cron Complete';
    sendEmail($data, false);
  }

  /**
   * Sends an email if there has been a direct reply to a users comment
   * @param  [type] $verification [description]
   * @return [type]
   */
  function processDirectReply($verification = null, $user_id = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'comment', 'notification'));
    
    $user_ids = (is_null($user_id)) ? $this->Subscription->getSubscribedUsers() : array((int)$user_id);
    
    $number_of_processed_users = 0;

    //$processedLogEntries[]
    foreach ($user_ids as $user_id)
    {
      // Make sure the user wants emails for comment replies
      if($this->notification->userWantsEmail($user_id, '34'))
      {
        $subscriptions = Subscription::getPendingSubscriptions($user_id, 70, SystemLog::getMessageOffset(Comment::$_LOG_TYPES['comment_reply']));
        //var_dump($subscriptions);

        foreach($subscriptions as $subscription)
        {
          $this->Subscription->load($subscription);
          $logEntries = $this->Subscription->getLogEntries();


          $replies = array();
          $logdata = array();

          if(count($logEntries))
          {
            //var_dump($logEntries);
            foreach($logEntries->data as $logEntry)
            {

              $this->SystemLog->load($logEntry);

              $processed = (empty($this->SystemLog->processed)) ? 0 : strtotime($this->SystemLog->processed);
              $prev_run = strtotime('-12 hours');

              if($processed == 0 ||  $processed >= $prev_run)
              {
                // Dont count our own reply
                $this->comment->read($this->SystemLog->object_key);
                $key = ($this->comment->parent_id != null) ? $this->comment->parent_id : $this->SystemLog->object_key;
                $logdata[$key] = json_decode($this->SystemLog->message_text);

                // Make sure we are subscribed to this thread
                if($key == $subscription->object_key && $logdata[$key]->sender_id != $user_id)
                {
                  if(!array_key_exists($key, $replies))
                  {
                    $replies[$key] = 0;  
                  }

                  $replies[$key]++;
                  $this->SystemLog->setProcessed(true);
                }
              }         
            }
          }

          // Make sure there has been an activity
          if(count($replies) > 0)
          {
            foreach($replies as $comment_id => $num_replies)
            {
              $this->comment->clear();
              $this->comment->read($comment_id);

              // Make sure the comment is not deleted!
              if($this->comment->exists() and $this->comment->deleted == 0 and $num_replies > 0)
              {
                $this->HTW_User->read($user_id);
                $data['recipients'] = $this->HTW_User->email_address;
                $data['pending'] = true;
                $data['num_replies'] = $num_replies;
                $data['user'] = $this->HTW_User;
                $data['comment'] = $this->comment;
                $data['logData'] = $logdata[$comment_id];
                $data['subject'] = 'Comment Reply';

                sendMassEmail('emails/batch-comment-reply', $data);
              }
            }
          }
        }
        $number_of_processed_users++;
      }
    }


    $data['processed_objects'] = $number_of_processed_users;
    $data['user']->email_address = 'sasan.hezarkhani@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Job activity Cron Complete';
    sendEmail($data, false);
  }

  /**
   *
   */
  function processFirstComment($verification = null)
  {
    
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
}
?>
