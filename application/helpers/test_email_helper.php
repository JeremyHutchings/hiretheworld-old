<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Mimics the sendEmail() function in HTW_email_helper, but displays the 
 * contents of the email on screen rather than actually send the email.
 * 
 * @param mixed $data 
 * @access public
 * @return void
 */
function sendEmail($data)
{
  echo '<div style="width: 600px; border: 0.2em solid gray; padding: 1em; margin: 1em; background: #eeeeff;">';
  echo 'View: <code>'.$data['view'].'</code><br/>';
  if (array_key_exists('attachment', $data)) echo 'Attachments: <code>'.$data['attachment'].'</code><br/><br/>';
  echo '<strong>Subject: '.$data['subject'].'</strong><br/>';
  echo 'To: '.$data['user']->email_address.'<br/><br/>';
  $ci = get_instance();
  echo $ci->load->view('emails/email',$data,true);
  echo '</div>';
}

?>
