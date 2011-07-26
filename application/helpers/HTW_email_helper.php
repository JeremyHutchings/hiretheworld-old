<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
  
	function sendEmail($data, $bcc = TRUE)
	{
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

    $ci = &get_instance();
    $ci->load->library('email');
		$ci->email->initialize($config);
    $recipients = explode(',',$data['recipients']);
    
    foreach( $recipients as $email_address )
    {
      $ci->email->clear();
      if( !isset($data['from']) )
        $ci->email->from('noreply@hiretheworld.com','HiretheWorld Team');
      else
        $ci->email->from($data['from']['email_address'],$data['from']['name']);
      $ci->email->to($email_address);
      if( !isset($data['reply_to']) )
        $ci->email->reply_to('noreply@hiretheworld.com','HiretheWorld Team');
      else
        $ci->email->reply_to($data['reply_to']['email_address'],$data['reply_to']['name']);
      $ci->email->subject($data['subject']);
      $data['view'] = $view;
      $ci->email->message( $ci->load->view('emails/email',$data,true) );
      if (array_key_exists('attachment', $data)) $ci->email->attach($data['attachment']);
      $ci->email->send();
    }
  }  
?>
