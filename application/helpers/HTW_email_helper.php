<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
  
	function sendEmail($data, $bcc = TRUE)
	{
    //if ( ENVIRONMENT == 'production' )
    if( false )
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
    $ci = &get_instance();
    $ci->load->library('email');
		$ci->email->clear();
		$ci->email->initialize($config);
		$ci->email->from('noreply@hiretheworld.com','HiretheWorld Team');
    if( $bcc === TRUE )
      $ci->email->bcc('noreply@hiretheworld.com');
    elseif( $bcc )
      $ci->email->bcc( $bcc );
		$ci->email->to($data['user']->email_address);
		$ci->email->reply_to('noreply@hiretheworld.com','HiretheWorld Team');
		$ci->email->subject($data['subject']);
  	$ci->email->message( $ci->load->view('emails/email',$data,true) );
    if (array_key_exists('attachment', $data)) $ci->email->attach($data['attachment']);
		$ci->email->send();
	}

  function sendMassEmail($view, $data)
	{
    $ci = & get_instance();
    $recipients = explode(',',$data['recipients']);

    $emails = array();
    foreach( $recipients as $email_address )
    {
      if( !isset($data['from']) )
      {
        $email['from'] = 'noreply@hiretheworld.com';
        $email['from_label'] = 'HiretheWorld Team';
      }
      else
      {
        $email['from'] = $data['from']['email_address'];
        $email['from_label'] = $data['from']['name'];
      }
      $email['to'] = $email_address;
      if( !isset($data['reply_to']) )
      {
        $email['reply_to'] = 'noreply@hiretheworld.com';
        $email['reply_to_label'] = 'HiretheWorld Team';
      }
      else
      {
        $email['reply_to'] = $data['reply_to']['email_address'];
        $email['reply_to_label'] = $data['reply_to']['name'];
      }
      $email['subject'] = $data['subject'];
      $data['view'] = $view;
      $email['body'] = $ci->load->view('emails/email',$data,true);
      if (array_key_exists('attachment', $data))
        $email['attachment'] = $data['attachment'];
      $emails[] = $email;
    }
    $ci->db->insert_batch('email_queue',$emails);
  }  
?>
