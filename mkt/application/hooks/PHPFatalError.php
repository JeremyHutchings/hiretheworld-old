<?php

function setHandler()
{
  register_shutdown_function('handleShutdown');
}

function handleShutdown() // fatal errors (i.e. parse error)
{
  if ($error = error_get_last()) {
    $buffer = ob_get_contents();
    ob_clean();

    $host  = $_SERVER['HTTP_HOST'];
    $url = $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'].$_SERVER['QUERY_STRING'];

    $to = "support@hiretheworld.com"; // send to: support@hiretheworld.com
    $subject = "Auto-Generated Error Reporting";
    $body = "Error occured on page: $url \n\nError report:\n\n ".var_export($error, true);
    $headers = "From: noreply@hiretheworld.com"; // set this to who?

    $content = '<title>Uh oh! Something went wrong...</title>';
    $content .= '<script type="text/javascript" src="'.HTW.'system/application/scripts/jquery/jquery.js'.'"></script>';
    $content .= '<script type="text/javascript">$(function(){ $(\'#goBack\').click(function(e){ e.preventDefault(); window.history.back(); });});</script>';

    $content .= '<style type="text/css" media="screen, projection">';
    $content .= '@import url('.HTW.'system/application/css/HTW/screen.css'.');';
    $content .= '@import url('.HTW.'system/application/css/HTW/custom.css'.');';
    $content .= '</style>';

    $content .= '<div id="error-container" class="center">';
    $content .= '<h2 id="error-header">Uh oh! Something went wrong...</h2>';
    $content .= '<div>Our team has been notified and will fix the problem as soon as possible. <br>Thank you for your patience.</div>';
    $content .= '<div class="prepend-top append-bottom"><img src="'.HTW.'/system/application/images/aliens/error-aliens.png'.'" /></div>';
    $content .= '<h2>Click here to <a id="goBack" href="#">go back</a> or go to the <a href="'.HTW.'">homepage</a>.</h2>';
    $content .= '</div>';

    // special handling for localhost only
    if (preg_match('/\.localhost$/', $host))
    {
      $host = 'localhost';
    }

    switch ($host)
    {
    case 'localhost':
    case 'dev.hiretheworld.com':
      echo "<pre>";
      print_r($error);
      print_r('<br/>BACKTRACE<br/>');
      print_r(debug_backtrace());
      echo "</pre>";
      echo $buffer;
      break;
    default:
      mail($to, $subject, $body, $headers); // sends mail
      /*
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
      $ci->email->to($to);
      $ci->email->reply_to('noreply@hiretheworld.com','HiretheWorld Team');
      $ci->email->subject($subject);
      $ci->email->message($body);
      $ci->email->send();
       */
      echo $content;
      break;
    }

    exit;
  }
}
