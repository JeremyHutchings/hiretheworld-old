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
  $trace = debug_backtrace();
  $test_function_name = $trace[3]['function']; // get the name of the test function who called this

  $output = '<div style="width: 600px; border: 0.2em solid gray; padding: 1em; margin: 1em; background: #eeeeff;">';
  $output .= 'View: <code>'.$data['view'].'</code><br/>';
  if (array_key_exists('attachment', $data)) $output += 'Attachments: <code>'.$data['attachment'].'</code><br/><br/>';
  $output .= '<strong>Subject: '.$data['subject'].'</strong><br/>';
  $output .= 'To: '.$data['user']->email_address.'<br/><br/>';
  $ci = get_instance();
  $output .= $ci->load->view('emails/email',$data,true);
  $output .= '</div>';

  $path = dirname(__FILE__) . "/../../phpunit_tests/artefacts/notification_model_event_handlers/";
  if(!is_dir($path))
    mkdir($path);
  $file = realpath($path) . "/" . $test_function_name . ".html";
  $fh   = fopen($file, 'w') or die ("cannae open artefact file to write\n");
  fwrite($fh, $output);
  fclose($fh);
}

?>
