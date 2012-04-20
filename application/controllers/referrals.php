<?php
/**
 * the referrals controller
 *
 * Manages referral pages
 *
 * @package HTW
 * @subpackage referrals
 */
class Referrals extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper(array('form', 's3_auth'));
    $this->load->library('form_validation');
  }

  public function index()
  {
    $this->inviteYourFriends();
  }

  public function inviteYourFriends()
  {
      $u_agent = $_SERVER['HTTP_USER_AGENT'];
      $platform = 'Unknown';

      if (preg_match('/linux/i', $u_agent)) {
          $platform = 'linux';
      }
      elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
          $platform = 'mac';
      }
      elseif (preg_match('/windows|win32/i', $u_agent)) {
          $platform = 'windows';
      }

      $data['platform'] = $platform;
      $data['view'] = 'referrals/invite-your-friends';
      $data['page_title'] = 'Invite Your Friends';
      $data['page_description'] = '';
      $data['assets'] = get_assets('referrals/invite-your-friends');
      $this->load->view('includes/main', $data);
  }

  public function requestContacts($plugin = null)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->library('cloudsponge');

      $username = $this->input->post('username');
      $password = $this->input->post('password');

      $this->load->view('ajax-response', array('data' => json_encode($this->cloudsponge->login($plugin, $username, $password))));
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
    }
  }

  public function getContacts($import_id = null)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->library('cloudsponge');
      $contactList = $this->cloudsponge->importContacts($import_id);
      if(is_array($contactList))
      {
        foreach ($contactList['contacts'] as $contact) {
            foreach($contact->emails as $email)
            {
              $emailList[] = array('email_address' => $email['value']);
            }
         }
         $invitee_id = $this->auth_user->id;
         if(!empty($emailList) && is_array($emailList) && count($emailList) > 0)
         {
           $this->db->query('DROP TABLE IF EXISTS tmp_emails');
           $this->db->query('CREATE TEMPORARY TABLE tmp_emails (email_address varchar(120)) ENGINE=MEMORY');
           $this->db->insert_batch('tmp_emails', $emailList);
           $data['emails'] = $this->db->select('DISTINCT tmp_emails.email_address, users.id as registered, if(users_email_referrals.id IS NOT NULL, 1, 0) as emailed', false)->join('users', 'tmp_emails.email_address = users.email_address', 'left')->join('users_email_referrals', 'tmp_emails.email_address = users_email_referrals.email_address AND users_email_referrals.user_id = '.$invitee_id, 'left')->order_by('registered, emailed, email_address')->get('tmp_emails')->result();
           $this->db->query('DROP TABLE tmp_emails');
           foreach ($data['emails'] as $user) {
             if($user->registered)
             {
               $this->db->query('INSERT IGNORE INTO users_connections (primary_user_id, secondary_user_id, medium) VALUES('.$this->auth_user->id.', '.$user->registered.', 1)');
             }
           }
         }
      }else {
        if(is_string($contactList))
          $data['error'] = $contactList;
        else
          $data['error'] = 'An error has occured.';
      }

      if(empty($data['emails']))
        $data['emails'] = array();

      $data['page_title'] = 'Invite Your Friends';
      $data['page_description'] = '';
      $this->load->view('referrals/invite-your-friends-email', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
    }
  }

  public function getImportStatus($import_id)
  {
    if( $this->auth_user->loggedIn() )
    {
      if(empty($import_id))
        return false;

      $this->load->library('cloudsponge');
      sleep(3);
      $status = $this->cloudsponge->get_events($import_id);

      if(empty($status))
        return false;

      $gathering = false;
      foreach ($status as $state)
      {
        if($state['status']=='ERROR')
        {
          $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'error'))));
          return true;
        }
        if($state['event_type']=='COMPLETE')
        {
          $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'complete'))));
          return true;
        }
        if($state['event_type']=='GATHERING')
        {
          $gathering = true;
        }
        if($state['event_type']=='INITIALIZING' && $state['status'] == "COMPLETED")
        {
          $gathering = true;
        }
      }
      if($gathering)
        $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'gathering'))));
      else
        $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'initializing'))));
      return true;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
    }
  }

  public function manualReferral() {
    $data['manual'] = true;
    $data['emails'] = array();
    $data['page_title'] = 'Invite Your Friends';
    $data['page_description'] = '';
    $this->load->view('referrals/invite-your-friends-email', $data);
  }

  public function sendReferrals() {
    if( $this->auth_user->loggedIn() )
    {
      $emails = $this->input->post('email');
      $message = $this->input->post('personal-message');
      $user = $this->auth_user;
      $this->load->helper('email');

      $emailsSent = 0;
      if(is_array(($emails)) && !empty($emails))
      {
        foreach ($emails as $email) {
          $this->db->query('INSERT IGNORE INTO users_email_referrals (user_id, email_address) VALUES('.$user->id.', "'.$email.'")');
          $data['recipients'] = $email;
          $data['pending'] = true;
          $data['subject'] = $user->displayName().' Has invited you to HiretheWorld!';
          $data['message'] = $message;
          $data['inviter'] = $user->displayName();
          $data['link'] = site_url('awesomereferral/'.$user->id);

          sendMassEmail('emails/referral', $data);
          $emailsSent++;
        }
      }
      else
      {
        $this->load->view('ajax-response', array('data' => json_encode(array('success' => false, 'emails-sent' => $emailsSent))));
        return;
      }

      $this->load->view('ajax-response', array('data' => json_encode(array('success' => true, 'emails-sent' => $emailsSent))));
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
    }
  }

  function validateReferralEmail()
  {
    $this->load->library('form_validation');
    $data['success'] = false;
    if( !$email = $this->input->get('email_address') ) {
      $email = $this->input->get('email');
      $data['email'] = $email;
    }

    if( !$this->db->where( 'email_address', $email)->from('users')->get()->num_rows() == 0 )
      $data['message'] = $email.' is already a registered user!';
    elseif( !$this->db->where(array('email_address' => $email, 'user_id' => $this->auth_user->id))->from('users_email_referrals')->get()->num_rows() == 0 )
      $data['message'] = 'You have already sent an invite to '.$email.'!';
    elseif( !$this->form_validation->email( $email ) )
      $data['message'] = $email.' is an invalid email address. Make sure the spelling is correct';
    else
      $data['success'] = true;

    $this->load->view('ajax-response', array('data' => json_encode($data)));
  }


}
?>