<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
  
	function sendEmail($data, $bcc = TRUE)
	{
    if ( $_SERVER['HTTP_HOST'] == 'www.hiretheworld.com' or $_SERVER['HTTP_HOST'] == 'beta.hiretheworld.com')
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
    if( $bcc )
      $ci->email->bcc('noreply@hiretheworld.com');
		$ci->email->to($data['user']->email_address);
		$ci->email->reply_to('noreply@hiretheworld.com','HiretheWorld Team');
		$ci->email->subject($data['subject']);
  	$ci->email->message( $ci->load->view('emails/email',$data,true) );
    if (array_key_exists('attachment', $data)) $ci->email->attach($data['attachment']);
		$ci->email->send();
	}

  function sendMassEmail($view, $data)
	{
    if ( $_SERVER['HTTP_HOST'] == 'www.hiretheworld.com' or $_SERVER['HTTP_HOST'] == 'beta.hiretheworld.com')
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
    $ci->email->to('noreply@hiretheworld.com');
    $ci->email->bcc($data['recipients']);
		$ci->email->reply_to('noreply@hiretheworld.com','HiretheWorld Team');
    $ci->email->subject($data['subject']);
    $data['view'] = $view;
    $ci->email->message( $ci->load->view('emails/email',$data,true) );
    if (array_key_exists('attachment', $data)) $ci->email->attach($data['attachment']);
    $ci->email->send();
  }  
?>
