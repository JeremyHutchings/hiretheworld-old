<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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
    $this->affiliateProgram();
  }

  /**
  * referralLink
  * Creates a cookie linking the invitee to the inviter, so that when they sign up, those accounts will be linked
  */
  public function referralLink($userId = null, $username = null, $destination = 'signup')
  {
    if(!$this->auth_user->loggedIn() )
    {
      if(!empty($userId) && !empty($username))
      {
        $this->load->model('htw_user', 'user', true);
        $user = $this->user->read($userId);
        //check that userId and username match
        if($this->user->exists() && strcasecmp($user->user_name, $username) == 0)
        {
          if ($destination == 'signup')
          {
            setcookie("referral", $userId, time()+60*60*24*30, '/');
            $this->session->set_usermsg(1, '<img src='.$user->avatar().' class="usermsg left append-quarter" /><p class="tagline">'.$user->displayName().' thinks you should use HiretheWorld to help you work smarter!</p>');
          }

          else if ($destination == 'cc')
          {
            setcookie("contest-referral", $userId, time()+60*60*24*30, '/');
          }
        }
        else
        {
          $this->session->set_usermsg(9, 'Invalid referral!');
          $userId = null;
        }
      }
      else
      {
        $this->session->set_usermsg(9, 'Invalid referral!');
        $userId = null;
      }

      if ($destination == 'signup')
      {
        redirect('users/signup/'.$userId);
        return;
      }

      if ($destination == 'cc')
      {
        redirect('book-cover-contest/'.$userId);
        return;
      }

    }

    else
    {
      redirect('home/dashboard');
      return;
    }

  }

  /**
  * inviteYourFriends
  * The invite your friends page
  *
  */
  public function affiliateProgram()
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

      $this->load->library('bitly');

      $this->session->set_userdata('social_ref', 'invite-your-friends');
      $data['platform'] = $platform;
      $data['referralLink'] = $this->auth_user->getReferralLink();
      $data['shortReferralLink'] = $this->bitly->shorten($data['referralLink']);
      $data['view'] = 'referrals/invite-your-friends';
      $data['page_title'] = 'Affiliate Program';
      $data['page_description'] = '';
      $data['assets'] = get_assets('referrals/invite-your-friends');
      $this->load->view('includes/main', $data);
  }

  /**
  * contestContest
  * The page for the contest contest.
  *
  */
  public function contestContest($userId = null)
  {
    $data['view'] = 'referrals/contest-contest';
    $data['page_title'] = 'Book Cover Contest';
    $data['page_description'] = '';
    $data['assets'] = get_assets('referrals/contest-contest');

    if( $this->auth_user->loggedIn() )
    {
      $data['assets']['share_ref'] = 'contest-contest';
      $data['assets']['share_link'] = $this->auth_user->getReferralLink().'cc/';
      $this->session->set_userdata('social_ref', 'contest-contest');
      $data['share'] = $this->load->view('includes/social-widgets/social-widget-vert', $data, true);
    }

    $this->load->view('includes/main', $data);
  }

  /**
  * requestContacts
  * Starts the process of gathering contacts from cloudsponge, if the plugin requires login information,
  * a username and password must be posted to this function.
  *
  * @param string $plugin The plugin to use(gmail/yahoo/windowslive/aol/plaxo/outlook/addressbook)
  *
  * @return prints out json encoded response from cloudsponge, containing an import-id, applet tag or error message
  **/
  public function requestContacts($plugin = null)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->library('cloudsponge');

      $username = $this->input->post('username');
      $password = $this->input->post('password');

      $this->load->view('ajax-response', array('data' => json_encode($this->cloudsponge->requestContacts($plugin, $username, $password))));
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
      return;
    }

  }

  /**
  * getContacts
  * Retrieve contacts from cloudsponge and goes to the send email page
  *
  * @param int $import_id the import id to use to request contacts from cloudsponge
  *
  **/
  public function getContacts($import_id = null)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->library('cloudsponge');
      $contactList = $this->cloudsponge->importContacts($import_id);
      if(is_array($contactList))
      {
        foreach ($contactList['contacts'] as $contact) {
            $name = $contact->name();
            foreach($contact->emails as $email)
            {
              $emailList[] = array('email_address' => $email['value'], 'name' => trim($name));
            }
        }
        $ownerEmail = array('');
        if(!empty($contactList['contacts_owner']))
        {
          foreach($contactList['contacts_owner']->emails as $email)
          {
            $ownerEmail[] = $email['value'];
          }
        }
        $invitee_id = $this->auth_user->id;
        if(!empty($emailList) && is_array($emailList) && count($emailList) > 0)
        {
          $this->db->query('DROP TABLE IF EXISTS tmp_emails');
          $this->db->query('CREATE TEMPORARY TABLE tmp_emails (email_address varchar(120), name varchar(500) DEFAULT NULL) ENGINE=MEMORY');
          $this->db->insert_batch('tmp_emails', $emailList);
          $data['emails'] = $this->db->select('DISTINCT tmp_emails.email_address, name, users.id as registered, if(users_email_referrals.id IS NOT NULL, 1, 0) as emailed', false)->join('users', 'tmp_emails.email_address = users.email_address', 'left')->join('users_email_referrals', 'tmp_emails.email_address = users_email_referrals.email_address AND users_email_referrals.user_id = '.$invitee_id, 'left')->where_not_in('tmp_emails.email_address', $ownerEmail)->order_by('registered, emailed, name, email_address')->get('tmp_emails')->result();
          $this->db->query('DROP TABLE tmp_emails');
          foreach ($data['emails'] as $user)
          {
            if($user->registered)
            {
              $this->load->model('UserConnection', 'userconnection', true);
              $this->userconnection->primary_user_id = $this->auth_user->id;
              $this->userconnection->secondary_user_id = $user->registered;
              $this->userconnection->medium = UserConnection::$_MEDIA['email_contact'];
              $this->userconnection->setCreated();
              $this->userconnection->save();
            }
          }
        }
      }
      else
      {
        if(is_string($contactList))
          $data['error'] = $contactList;
        else
          $data['error'] = 'An error has occured.';
      }

      if(empty($data['emails']))
        $data['emails'] = array();

      $data['daily_count'] = $this->db->select('count(*) as cnt')->where(array('user_id' => $this->auth_user->id, 'created >' => dbtime(strtotime("-1 day"))))->get('users_email_referrals')->row()->cnt;
      $data['weekly_count'] = $this->db->select('count(*) as cnt')->where(array('user_id' => $this->auth_user->id, 'created >' => dbtime(strtotime("-1 week"))))->get('users_email_referrals')->row()->cnt;
      $data['daily_limit'] = $this->auth_user->referral_limit;
      $data['weekly_limit'] =$this->auth_user->referral_limit*4;
      $data['over_limit'] = ($data['daily_count'] >= $data['daily_limit'] ? ($data['weekly_count'] >= $data['weekly_limit'] ? 'weekly' :'daily') : false);
      $data['page_title'] = 'Invite Your Friends';
      $data['page_description'] = '';
      $this->load->view('referrals/invite-your-friends-email', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
      return;
    }

  }

  /**
  * getImportStatus
  * Returns the current import status from cloudsponge
  *
  * @param int $import_id the import id to use to request contacts from cloudsponge
  *
  * @return prints out json encoded response of the current status from cloudsponge
  **/
  public function getImportStatus($import_id)
  {
    if( $this->auth_user->loggedIn() )
    {
      if(empty($import_id))
      {
        $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'no import id'))));
        return;
      }

      $this->load->library('cloudsponge');
      $status = $this->cloudsponge->get_events($import_id);

      if(empty($status))
      {
        $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'no update'))));
        return;
      }

      $gathering = false;
      foreach ($status as $state)
      {
        if($state['status']=='ERROR')
        {
          $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'error'))));
          return;
        }

        if($state['event_type'] == "COMPLETE" && $state['status'] == "COMPLETED" && $state['value'] == 0)
        {
          $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'complete'))));
          return;
        }
        elseif(($state['event_type']=='GATHERING') || ($state['event_type']=='INITIALIZING' && $state['status'] == "COMPLETED"))
        {
          $gathering = true;
        }
      }
      if($gathering)
        $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'gathering'))));
      else
        $this->load->view('ajax-response', array('data' => json_encode(array('state'=>'initializing'))));
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
      return;
    }

  }

  /**
  * manualRefferal
  * The manual referral page
  *
  **/
  public function manualReferral() {
    $data['manual'] = true;
    $data['emails'] = array();
    $data['page_title'] = 'Invite Your Friends';
    $data['page_description'] = '';
    $data['daily_count'] = $this->db->select('count(*) as cnt')->where(array('user_id' => $this->auth_user->id, 'created >' => dbtime(strtotime("-1 day"))))->get('users_email_referrals')->row()->cnt;
    $data['weekly_count'] = $this->db->select('count(*) as cnt')->where(array('user_id' => $this->auth_user->id, 'created >' => dbtime(strtotime("-1 week"))))->get('users_email_referrals')->row()->cnt;
    $data['daily_limit'] = $this->auth_user->referral_limit;
    $data['weekly_limit'] = $this->auth_user->referral_limit*4;
    $data['over_limit'] = ($data['daily_count'] >= $data['daily_limit'] ? ($data['weekly_count'] >= $data['weekly_limit'] ? 'weekly' :'daily') : false);
    $this->load->view('referrals/invite-your-friends-email', $data);
  }

  /**
  * sendReferrals
  * Adds referral emails to the email queue
  *
  * @return prints out json encoded response indicating if sending emails was successful, and a error message if not
  **/
  public function sendReferrals() {
    if( $this->auth_user->loggedIn() )
    {
      $emails = $this->input->post('email');
      $message = $this->input->post('personal-message');
      $user = $this->auth_user;
      $this->load->helper('email');

      //Remove images and links
      $message = strip_tags($message);

      $emailsSent = 0;
      $dailyEmailCount = $this->db->select('count(*) as cnt')->where(array('user_id' => $this->auth_user->id, 'created >' => dbtime(strtotime("-1 day"))))->get('users_email_referrals')->row()->cnt;
      $weeklyEmailCount = $this->db->select('count(*) as cnt')->where(array('user_id' => $this->auth_user->id, 'created >' => dbtime(strtotime("-1 week"))))->get('users_email_referrals')->row()->cnt;
      $weeklyLimit = $user->referral_limit*4;
      if(is_array(($emails)) && !empty($emails))
      {
        foreach ($emails as $email) {
          if($dailyEmailCount + $emailsSent >= $user->referral_limit)
          {
            $data['user']->email_address = (ENVIRONMENT == 'production') ? 'moderation@hiretheworld.com' : 'htw-moderation@mailinator.com';
            $data['subject'] = $user->user_name.'('.$user->id.') Has reached their daily email limit';
            $data['user_name'] = $user->user_name;
            $data['user_id'] = $user->id;
            $data['daily'] = true;
            $data['view'] = 'emails/referral-limit';
            $data['email_type'] = 96;
            sendEmail($data);

            $this->load->view('ajax-response', array('data' => json_encode(array('success' => false, 'error' => 'You have exceeded your daily email limit.', 'emailsSent' => $emailsSent))));
            return;
          }
          elseif ($weeklyEmailCount + $emailsSent >= $weeklyLimit)
          {
            $data['user']->email_address = (ENVIRONMENT == 'production') ? 'moderation@hiretheworld.com' : 'htw-moderation@mailinator.com';
            $data['subject'] = $user->user_name.'('.$user->id.') Has reached their weekly email limit';
            $data['user_name'] = $user->user_name;
            $data['user_id'] = $user->id;
            $data['daily'] = false;
            $data['view'] = 'emails/referral-limit';
            $data['email_type'] = 96;
            sendEmail($data);

            $this->load->view('ajax-response', array('data' => json_encode(array('success' => false, 'error' => 'You have exceeded your weekly email limit.', 'emailsSent' => $emailsSent))));
            return;
          }

          $this->db->insert('users_referral_messages',array('user_id' => $user->id, 'message' => $message));

          $message_id = $this->db->insert_id();

          $this->db->query('INSERT IGNORE INTO users_email_referrals (user_id, email_address, created, message_id) VALUES('.$user->id.', '.$this->db->escape($email).', NOW(),"'.$message_id.'")');
          $data['recipients'] = $email;
          $data['pending'] = true;
          $data['subject'] = $user->displayName(false).' has invited you to HiretheWorld!';
          $data['message'] = $message;
          $data['inviter'] = $user->displayName(false);
          $data['avatar'] = $user->avatar();
          $data['link'] = $user->getReferralLink();
          $data['email_type'] = 123;
          sendMassEmail('emails/referral', $data);
          $emailsSent++;
        }
      }
      else
      {
        $this->load->view('ajax-response', array('data' => json_encode(array('success' => false, 'emailsSent' => $emailsSent))));
        return;
      }

      $this->load->view('ajax-response', array('data' => json_encode(array('success' => true, 'emailsSent' => $emailsSent))));
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
      return;
    }

  }

  /**
  * validateReferralEmail
  * checks if an input is a valid email address and whether the email is currently used
  * by a user and whether the current user has sent an invite to this email already
  *
  * @return prints out json encoded response, true if the email is valid, it is not currently
  *         in use by a user and the user has not sent an invite to this email before, and an
  *         error message otherwise.
  **/
  function validateReferralEmail()
  {
    $this->load->library('form_validation');
    $data['success'] = false;
    if( !$email = $this->input->get('email_address') ) {
      $email = $this->input->get('email');
      $data['email'] = $email;
    }

    if($this->db->select('count(*) as cnt')->where( 'email_address', $email)->from('users')->get()->row()->cnt > 0 )
      $data['message'] = $email.' is already a registered user!';
    elseif($this->db->select('count(*) as cnt')->where(array('email_address' => $email, 'user_id' => $this->auth_user->id))->from('users_email_referrals')->get()->row()->cnt > 0 )
      $data['message'] = 'You have already sent an invite to '.$email.'!';
    elseif( !$this->form_validation->email( $email ) )
      $data['message'] = $email.' is an invalid email address. Make sure the spelling is correct';
    else
      $data['success'] = true;

    $this->load->view('ajax-response', array('data' => json_encode($data)));
  }

}
