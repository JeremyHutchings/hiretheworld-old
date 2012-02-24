<?php
class Tasks extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->load->library('email');

    // bump memory limit for the entire controller
    ini_set('memory_limit', '128M');
  }

  function sendEmails( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    if ( ENVIRONMENT == 'production' )
      $config = array(
        'mailtype'=>'html',
        'newline' => "\r\n"
      );
    else
      $config = array(
        'protocol' => 'smtp',
        'smtp_host' => 'ssl://edge27.inmotionhosting.com',
        'smtp_port' => 465,
        'smtp_user' => 'sendmail@hiretheworld.com',
        'smtp_pass' => 'i~Vd=d{tJWgS',
        'mailtype'=>'html',
        'newline' => "\r\n"
      );

    $this->email->initialize($config);
    $time = time();
    $this->db->update('email_queue', array('in_process'=>$time), array('in_process <'=>$time - 60 * 60));
    $emails = $this->db->from('email_queue')->where('in_process', $time)->get()->result();
    $processed_email_ids = array();

    foreach( $emails as $key => $email )
    {
      // for every 500 emails, extend the execution time limit by 30 seconds
      if( $key % 500 == 0 )
        set_time_limit(30);
      $this->email->clear();
      $this->email->from($email->from, $email->from_label);
      $this->email->to($email->to, $email->to_label);
      $this->email->reply_to($email->reply_to, $email->reply_to_label);
      $this->email->subject($email->subject);
      $this->email->message($email->body);
      if( !is_null($email->attachment) )
        $this->email->attach($email->attachment);
      if( $this->email->send() )
        $processed_email_ids[] = $email->id;
    }
    if( count( $processed_email_ids ) )
    {
      $this->db->where_in('id', $processed_email_ids);
      $this->db->delete('email_queue');
    }
    $this->db->update('email_queue', array('in_process'=>0), array('in_process'=>$time));
  }

  /**
   * process subscriptions for new jobs and contests (and email them out)
   *
   * Optionally pass in $user_id to process subscriptions just for that
   * user.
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
      $logEntries = $this->Subscription->runPendingSubscriptions($user_id, 100, 50004); //This is the object_type and message_type for new jobs/contests subscriptions
      if( count($logEntries) )
      {
        // load each user individually
        $this->HTW_User->read($user_id);

        // emit email through standard email view
        $data['subject'] = 'There are some jobs waiting for you!';
        $data['recipients'] = $this->HTW_User->email_address;

        $data['logEntries'] = $logEntries;
        $data['user'] = $this->HTW_User;

        sendMassEmail('emails/batch-projects', $data);
        $number_of_users++;
      }

    }

    $data['processed_objects'] = $number_of_users;
    $data['user']->email_address = 'crons@hiretheworld.com';
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Batch Subscriptions Cron Complete';
    sendEmail($data, false);
  }

  /**
   * process ledger pending transactions
   */
  function processLedgerPendingTransactions($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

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
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    $this->load->model('file');
    $conditions = array('status' => 0); // Ready files
    $files = $this->file->get($conditions);
    foreach( $files as $file )
    {
      $this->file->read($file->id);
      if( $verbose ) echo $this->file->name;
      $res = $this->file->saveToS3();
      if( $verbose )
      {
        if( $res ) echo ' ...OK</br>';
        else echo ' ...FAILED</br>';
      }
    }
    if( $verbose ) echo 'Done';
  }

  /**
   * checks if all sent files exist on S3
   */
  public function confirmFilesOnS3($verification = null, $verbose = false)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;

    $this->load->model('file');
    $conditions = array('status' => 1); // Sent files
    $this->db->limit(50); // No more than 50 requests at a time.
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

  /**
   * Sends an email if 24 hours have passed since the user signed up and they have done no actions
   *
   * @param  int $verification
   */
  function processUserWelcome($verification = null)
  {
    if($verification != '6810006839')
      return;

    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'Subscription', 'SystemLog', 'notification'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 10, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['new_user']));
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

        if($logdata->time <= time() - (24 * 60 * 60))
        {
          $this->HTW_User->read($this->Subscription->user_id);
          if($this->HTW_User->numberOfActivities() == 0)
          {
            $data['recipients'] = $this->HTW_User->email_address;
            $data['pending'] = true;

            $data['subject'] = 'Welcome to HiretheWorld!';
            $data['from']['email_address']  = notification::$_CUSTOM_EMAIL;
            $data['from']['name'] = notification::$_CUSTOM_EMAIL_NAME;
            $data['reply_to']['email_address']  = 'support@hiretheworld.com';
            $data['reply_to']['name'] = 'HiretheWorld Team';
            $data['signature'] = notification::$_CUSTOM_SIGNATURE;
            $data['exclude_footer'] = true;

            sendMassEmail('emails/welcome', $data);
          }

          $this->Subscription->setProcessed(true);
          $this->Subscription->remove($this->Subscription->id);
        }
      }
    }
  }

}
