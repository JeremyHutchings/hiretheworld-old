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
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Batch Subscriptions Cron Complete';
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
}
?>
