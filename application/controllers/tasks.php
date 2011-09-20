<?
class Tasks extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->load->library('email');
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
    $this->db->update('email_queue', array('in_process'=>$time), array('in_process'=>0));
    $emails = $this->db->from('email_queue')->where('in_process', $time)->get()->result();
    $processed_email_ids = array();

    foreach( $emails as $email )
    {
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

  function processSubscriptions($verification = null)
  {
    echo "<pre>";
    // UPC code of crystal light.
    //if( $verification != '6810006839' )
    //  return;

    $this->load->model(array('Subscription', 'SystemLog'));

    $pendingEntries = $this->Subscription->runPendingSubscriptions();
    if (count($pendingEntries))
    {
      $buf = '';

      // emit email header

      // sort pending entries by log (because we don't have a better way
      // to sort for now TODO:)
      ksort($pendingEntries);
      foreach ($pendingEntries as $entry)
      {
        $this->SystemLog->populate((array)$entry, true, true);
        $data['loggedObject'] = $this->SystemLog->_logged_object;

        // load view
        $buf .= 'a';
      }

      // emit email footer

      echo $buf;
    }


  }

}
