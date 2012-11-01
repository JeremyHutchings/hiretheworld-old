<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  function sendEmail($data, $bcc = false)
  {
    error_log('emailing ');
    if ( ENVIRONMENT == 'production' )
      $config = array(
        'mailtype'=>'html',
        'newline' => "\r\n"
      );
    else
      $config = array(
        'protocol' => 'smtp',
        'smtp_host' => 'smtp.sendgrid.net',
        'smtp_port' => 587,
        'smtp_user' => 'sendgrid@hiretheworld.com',
        'smtp_pass' => 'Tafad2009',
        'mailtype'=>'html',
        'newline' => "\r\n"
      );
    $ci = &get_instance();
    $ci->load->library('email');
    $ci->email->clear(true);
    $ci->email->initialize($config);

    if( array_key_exists('from', $data) && array_key_exists('from_name', $data) )
      $ci->email->from($data['from'], $data['from_name']);
    else if( array_key_exists('from', $data) )
      $ci->email->from($data['from']);
    else
      $ci->email->from('support@hiretheworld.com','HiretheWorld Team');

    if( $bcc === true )
      $ci->email->bcc('noreply@hiretheworld.com');
    elseif( $bcc )
      $ci->email->bcc( $bcc );

    $email_to = (array_key_exists('email_address', $data)) ? $data['email_address'] : $email_to = $data['user']->email_address;
    $email_to = trim($email_to);

    // Skip cron emails
    if( $email_to == 'crons@hiretheworld.com' )
      return;

    $ci->email->to($email_to);
    $data['email_address'] = $email_to;

    /**
    * Temporarily cc andrew on outgoing emails
    * So he can compile a list of outgoing email
    */
    $ccd_andrew = ( $ci->db->where( array('email_type'=>$data['email_type'], 'ccd_andrew'=>'1') )->get('outgoing_emails')->num_rows() > 0 );
    if( false && !$ccd_andrew && $email_to != 'crons@hiretheworld.com' )
      $ci->email->bcc('winston.langdon@gmail.com');

    // check to see if this is a valid address
    if (preg_match('/\.disabled$/', $email_to))
    {
      return;
    }

    if( array_key_exists('reply_to', $data) )
      $ci->email->reply_to = $data['reply_to'];
    else
      $ci->email->reply_to('support@hiretheworld.com','HiretheWorld Team');

    $ci->email->subject($data['subject']);
    $ci->email->message( $ci->load->view('emails/email',$data,true) );
    if (array_key_exists('attachment', $data))
    {
      $ci->email->attach($data['attachment']);
    }

    $ci->email->send();
    $user = $ci->load->model_temp('htw_user', true);
    $user->read( array('email_address'=>$email_to) );
    if( $user->exists() )
    {
      if( false && !$ccd_andrew )
        $ci->db->set('ccd_andrew', 1);
      $ci->db->insert('outgoing_emails', array('email_type'=>$data['email_type'], 'subject'=>$data['subject'], 'receiver_email'=>$email_to, 'user_id'=>$user->id, 'date_sent'=>dbtime()));
    }
  }

  function sendMassEmail($view, $data)
  {
    $ci = &get_instance();

    $data['view'] = $view;

    $emails = array();

    $email['modified'] = dbtime();
    $email['subject'] = $data['subject'];


    if (isset($data['from']))
    {
      $email['from'] = $data['from']['email_address'];
      $email['from_label'] = $data['from']['name'];
    }
    else
    {
      $email['from'] = 'noreply@hiretheworld.com';
      $email['from_label'] = 'HiretheWorld Team';
    }

    if (isset($data['reply_to']))
    {
      $email['reply_to'] = $data['reply_to']['email_address'];
      $email['reply_to_label'] = $data['reply_to']['name'];
    }
    else
    {
      $email['reply_to'] = 'noreply@hiretheworld.com';
      $email['reply_to_label'] = 'HiretheWorld Team';
    }

    if (isset($data['attachment']))
    {
      $email['attachment'] = $data['attachment'];
    }


    $blank_recipient_count = 0;
    $recipients = (is_array($data['recipients'])) ? $data['recipients'] : explode(',', $data['recipients']);
    $user = $ci->load->model_temp('htw_user', true);

    foreach ($recipients as $email_address)
    {

      /**
      * Temporarily cc andrew on outgoing emails
      * So he can compile a list of outgoing email
      */
      $ccd_andrew = ( $ci->db->where( array('email_type'=>$data['email_type'], 'ccd_andrew'=>'1') )->get('outgoing_emails')->num_rows() > 0 );
      if( false && !$ccd_andrew )
        $email['bcc'] = 'winston.langdon@gmail.com';

      // View has to be loaded for each recipient. This is because the view might be
      // refering to the user or the email addres.
      $email['to'] = trim($email_address);

      // Set the view email_address information to be the same as the one we are
      // sending this email to
      $data['email_address'] = $email['to'];
      $email['body'] = $ci->load->view('emails/email', $data, true);

      if (preg_match('/\.disabled$/', $email['to']))
      {
        // completely ignore disabled email addresses
        continue;
      }
      elseif (empty($email['to']))
      {
        // check for blank emails and log
        $blank_recipient_count++;
        continue;
      }

      $emails[] = $email;

      // Log in the database that this email went out
      $user->clear();
      $user->read( array('email_address'=>$email['to']) );
      if( $user->exists() )
      {
        if( !isset($data['email_type']) )
          $data['email_type'] = '(null)';

        if( false && !$ccd_andrew )
          $ci->db->set('ccd_andrew', 1);

        $ci->db->insert('outgoing_emails', array('email_type'=>$data['email_type'], 'subject'=>$email['subject'], 'receiver_email'=>$email['to'], 'user_id'=>$user->id, 'date_sent'=>dbtime()));
      }
    }

    if (count($emails) && $blank_recipient_count)
    {
      error_log("sendMassEmail had $blank_recipient_count blank recipients");
    }

    if (count($emails))
    {
      $ci->db->insert_batch('email_queue', $emails);
    }

  }

  function sendCronEmail($subject = '', $processed_subscriptions = 1)
  {
    $data['processed_objects'] = $processed_subscriptions;
    $data['user']->email_address = new stdClass;
    $data['user']->email_address = (ENVIRONMENT == 'production' ? 'crons@hiretheworld.com' : 'htwcrons@mailinator.com');
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = $subject.' Cron Completed';
    $data['email_type'] = 129;
    sendEmail($data, false);
  }
?>
