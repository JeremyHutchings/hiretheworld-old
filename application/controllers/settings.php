<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the settings controller
 *
 * Manages user's subscription for system notifications
 *
 * @package HTW
 * @subpackage settings
 */
class Settings extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->library('form_validation');
  }

  protected function checkLogged($errorMsg)
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, $errorMsg);
      redirect('users/login');

      // need to exit because this method is called from another method
      exit_cleanup();
    }

  }

  public function index()
  {
    $this->settings();
  }

  public function settings()
  {
    $this->checkLogged('Please log in to change your settings');

    $this->load->model('country', 'country', true);
    $this->load->library( array('facebook', 'twitter') );

    $data['filter_tab'] = 'settings';
    $data['assets'] = get_assets('settings/settings');
    $data['view'] = 'settings/view';
    $data['page_title'] = 'Settings';
    $data['page_description'] = '';
    $data['countries'] = $this->country->countryDropDownList();
    if( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' )
    {
      $this->load->model('province', 'province', true);
      $data['provinces']  = $this->province->getByCountryCode($this->auth_user->address()->country()->code);
      $data['provinces'] = prepare_for_dropdown($data['provinces'], 'name', 'code');
    }
    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;

    $this->load->model('notification', 'notification', true);
    $this->dt_user->read($this->auth_user->id);
    $this->load->view('includes/main', $data);
  }

  public function password()
  {
    $this->checkLogged('Please log in to change your password');
    $data['assets'] = get_assets('settings/password');
    $data['filter_tab'] = 'password';
    $data['view'] = 'settings/view';
    $data['page_title'] = 'Password';
    $data['page_description'] = '';
    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;
    $this->load->view('includes/main', $data);
  }

  public function notifications()
  {
    $this->checkLogged('Please log in to change your email settings');
    $this->load->model('notification', 'notification', true);
    $this->load->model('userfilter', 'userfilter', true);
    $this->load->helper('date_helper');

    $data['notifications'] = array();
    foreach (notification::$_GROUPS as $group => $name)
      $data['notifications'][$group] = array('name' => $name, 'content' => array());

    foreach (notification::$_SUB_GROUPS as $group => $cur)
    {
      if (!key_exists('display', $cur)) continue;
      $data['notifications'][$cur['group']]['content'][$group] = $cur;
    }

    $data['filter_tab'] = 'notifications';
    $data['assets'] = get_assets('settings/notifications');
    $data['view'] = 'settings/view';
    $data['page_title'] = 'Email Notifications';
    $data['page_description'] = '';
    $data['filters'] = $this->auth_user->filters();
    $data['filterObj'] = $this->userfilter;
    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;
    $this->load->view('includes/main', $data);
  }

  public function newEmail()
  {
    $this->checkLogged('Please log in to change your email');
    $data['assets'] = get_assets('users/settings-email');
    $data['page_title'] = 'Change Email';
    $data['page_description'] = '';
    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;
    $this->load->view('settings/email-change', $data);
  }

  public function saveNumber()
  {
    $this->checkLogged('Please log in to save your settings');
   
    $this->load->model('project', 'project', true);
    $this->project->read($this->input->post('project_id'));
    if( !$this->project->exists() ) {
      $data['success'] = false;
      $this->session->set_usermsg(4, "Could not update phone number!");
    } else {
      $this->project->owner()->address()->phone_number = $this->input->post('phone_number');
      $this->project->owner()->address()->save();
      $data['success'] = true;
      $this->session->set_usermsg(2, "Phone number updated!");
    }

    view_json_response($data);

  }

  public function saveSetting()
  {
    $this->checkLogged('Please log in to save your settings');
    // since there is no indicator, let's just update the personal
    // information everytime
    $email = $this->input->post('email_addr');
    $this->changePersonal();

    if( trim($_FILES['image']['name']) != '' )
      $this->changeAvatar();

    redirect('settings');
  }

  public function savePreference()
  {
    $this->checkLogged('Please log in to save your email preferences');

    $this->load->model('htw_user', 'htw_user', true);
    $this->load->model('userfilter', 'userfilter', true);
    $this->load->model('subscription', 'subscription', true);
    $this->load->model('systemlog', 'systemlog', true);

    // @todo: if any of the filters is checked to be emailed,
    // need to make sure one of the days is checked as well
    // $filters = $this->input->post('filters');
    // $notifications = $this->input->post('notifications');

    $this->htw_user->read( $this->auth_user->id );
    $this->htw_user->notifications = '';

    // newsletter
    if( $this->input->post('notifications') and in_array ( '24', $this->input->post('notifications') ) )
    {
      if ( !$this->auth_user->prefers('24') )
      {
        $this->load->library('MCAPI');
        $listID = htw_user::$_MAILING_LIST_ID['htw'];
        $emailAddr = $this->input->post('email_addr');
        $mergevars = array( 'FNAME'=> $this->auth_user->first_name, 'LNAME'=> $this->auth_user->last_name );
        $this->mcapi->listSubscribe( $listID, $emailAddr, $mergevars, 'html', false );
      }
    }
    else
    {
      if ( $this->auth_user->prefers('24') )
      {
        $this->load->library('MCAPI');
        $listID = htw_user::$_MAILING_LIST_ID['htw'];
        $emailAddr = $this->input->post('email_addr');
        $this->mcapi->listUnsubscribe( $listID, $emailAddr );
      }
    }
    foreach ($this->auth_user->filters() as $filter)
    {
      $filter = $this->userfilter->load($filter);
      if( in_array($filter->id, $this->input->post('filters')) and !$this->auth_user->hasSubscribed($filter, 50004) )
        $this->subscription->add($this->auth_user->id, 'UserFilter', '50004', $filter->id);
      elseif ( !in_array($filter->id, $this->input->post('filters')) and $this->auth_user->hasSubscribed($filter, 50004) )
      {
        $this->subscription->readByObjectClass($this->auth_user->id, 'UserFilter', 50004, $filter->id);
        $this->subscription->delete();
      }
    }

    $notifications = $this->input->post('notifications');

    if( $this->input->post('notification_days') )
    {
      foreach( $this->input->post('notification_days') as $key => $value)
        $this->htw_user->notifications .= $value.'|';
      $notifications[] = '26';
    }

    //Reset all the subscription processed times to now,
    //so that the user will only get updates from now on
    // -New Question available
    // -New Clarification made
    if(in_array('33', $this->input->post('notifications')))
    {
      if( !$this->auth_user->prefers('33') )
      {
        $this->load->model_only('job');
        Subscription::setProcessedAll($this->auth_user->id, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity']));
      }
    }

    if(in_array('34', $this->input->post('notifications')))
    {
      if( !$this->auth_user->prefers('34') )
      {
        $this->load->model_only('comment');
        Subscription::setProcessedAll($this->auth_user->id, SystemLog::getMessageOffset('Comment', Comment::$_LOG_TYPES['comment_reply']));
      }
    }

    if(in_array('37', $this->input->post('notifications')))
    {
      if( !$this->auth_user->prefers('37') )
      {
        $this->load->model_only('Subscription');
        $this->load->model_only('project');
        Subscription::setProcessedAll($this->auth_user->id, SystemLog::getMessageOffset('Project', project::$_LOG_TYPES['new_entries']));
        Subscription::setProcessedAll($this->auth_user->id, SystemLog::getMessageOffset('Project', project::$_LOG_TYPES['first_entry']));
      }
    }


    $this->auth_user->updateSetting($notifications);

    $this->htw_user->saveNotifications();
    $this->session->set_usermsg(2, 'Your notifications settings have been saved.');
    redirect('settings/notifications');
  }

  private function changePersonal()
  {
    if ( $this->input->post('id') ) // no input[name=id] should come through and mess around
    {
      $this->auth_user->set_usermsg(4, "Unexpected input parameter");
      redirect();
      return;
    }

    $this->load->model('address', 'address', true);
    $this->address->populate($this->input);
    if ( !$this->auth_user->owns($this->address) ) // guy manually puts in user_id
    {
      $this->session->set_usermsg(4, "Unexpected input parameter");
      redirect();
      return;
    }

    $this->address->save();
    $this->auth_user->changePrivacy($this->input->post('private'));
    $this->auth_user->changeShowName($this->input->post('show_name'));

    // detect username changes
    $oldUsername = $this->auth_user->user_name;
    $this->auth_user->populate($this->input);
    $newUsername = $this->auth_user->user_name;

    if ($oldUsername != $newUsername)
    {
      $this->auth_user->user_name = $oldUsername;
      $this->auth_user->changeUsername($newUsername);
    }

    $this->auth_user->save();
    $this->auth_user->updateProfileCompleteness();
    $this->session->set_usermsg(2, 'Your personal settings have been saved.');
  }

  public function changeEmail()
  {
    $this->load->library('form_validation');

    // Don't let an email change request go through unless we're sure
    // that the person making the change is actually the currently
    // logged on user.
    if( !$this->auth_user->authenticate($this->auth_user->user_name, $this->input->post('passw')) )
    {
      $this->session->set_usermsg(4, 'Invalid password');
      return;
    }

    // Preserve current email address
    $old_email_addr = $this->auth_user->email_address;

    // If the user is trying to change his current email address to the same one - nothing to do here
    $new_email = trim($this->input->post('email_addr'));
    if( $new_email == $old_email_addr ) return;

    // Check if the new email address valid
    if( !$this->form_validation->email($new_email) )
    {
      $this->session->set_usermsg(4, 'Invalid email address.');
      return;
    }

    // Check if the new email address is currently in use
    if( $this->auth_user->checkEmailExists($new_email) )
    {
      $this->session->set_usermsg(4, 'The email address you provided is currently in use. Please try another one.');
      return;
    }

    // validation is handled by the javascript, and if any of the above validation failed, it is the user trying to break things, we don't need to handle those cases

    // temporarily store the posted email into the auth_user object so
    // that sendEmail can use it
    // this email will not be saved
    $this->auth_user->email_address = $new_email;

    // create encyrpted object for confirmNewEmail
    $encrypted_items = pre_ci_encode_encrypt_object(
      array('old_email_address'=>$old_email_addr,
            'email_address'=>$new_email,
            'id'=>$this->auth_user->id));
    $email['url'] = site_url('users/confirmNewEmail/'.$encrypted_items);
    $email['user'] = $this->auth_user;

    // parameter used to differentiate between the registration email and the change email request
    $email['changing'] = true;
    $email['subject'] = 'HiretheWorld Confirmation Email';
    $email['view'] = 'emails/confirmation';
    $this->load->helper('email');
    $email['email_type'] = 97;
    sendEmail($email);

    // Update the user's email on mailchimp
    if ( $this->auth_user->prefers('24') )
    {
      //MailChimp
      $this->load->library('MCAPI');
      //Test List ID
      $listID = htw_user::$_MAILING_LIST_ID['htw'];
      $emailAddr = $this->input->post('email_addr');
      $mergevars = array('FNAME'=> $this->input->post('first_name'), 'LNAME'=> $this->input->post('last_name') );
      $this->mcapi->listUpdateMember($listID, $emailAddr, $mergevars, 'html', false);
    }

  }

  public function saveAvatar()
  {
    if(!isset($_FILES['image']))
      $data['avatarlink'] = '';
    else if(trim($_FILES['image']['name']) != '')
    {
      $this->changeAvatar();
      $data['avatarlink'] = htmlspecialchars_decode($this->auth_user->avatar());
    }
    else
      $data['avatarlink'] = '';

    view_json_response($data, JSON_HEX_AMP);
  }

  private function changeAvatar()
  {
    $this->auth_user->avatarFile()->delete();
    $this->load->model('file');
    $ret = $this->file->upload('image', $this->auth_user, 'avatar', '*', false);
    if($ret['success'])
    {
      if($this->auth_user->avatarFile()->isImage())
      {
        $this->auth_user->avatarFile()->createThumb(120, './application/files/avatar.png');
        $this->file->release();
      }
      else
        $this->auth_user->avatarFile()->delete();

      $this->auth_user->avatar_type = htw_user::$_AVATAR_TYPES['Hiretheworld'];
      $this->auth_user->save();
      $this->auth_user->updateProfileCompleteness();
    }
    else
    {
      $this->session->set_usermsg(4, $this->upload->display_errors('', ''));
      redirect('profile/'.$this->auth_user->user_name);
      return;
    }

  }

  function changePassword()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->auth_user->changePassword( $this->input->post('new_password') );
      $this->session->set_usermsg(2, 'Success! You have changed your password.');
      $this->load->model('notification', 'notification', true);
      $this->notification->passwordChange($this->auth_user, $this->input->post('new_password'));
      redirect('settings');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before changing your password.');
      redirect('users/login');
      return;
    }

  }

  /**
  * Displays the social settings page
  */
  public function social()
  {
    $this->checkLogged('Please log in to setup you social settings');

    $this->load->library( array('facebook', 'twitter', 'linkedin') );
    $this->load->model('users_links');
    $data['filter_tab'] = 'social';
    $data['assets'] = get_assets('settings/social');
    $data['view'] = 'settings/view';
    $data['page_title'] = 'Social Settings - Connect with the world!';
    $data['page_description'] = '';
    $data['url'] = "";

    $u_links = $this->db->where(array('user_id' => $this->auth_user->id, 'link_name' => 'Google+'))->get('users_links')->row();
    if (!empty($u_links))
      $data['url'] = $u_links->url;     // on load: populate url field with google link if in database

    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;

    $this->load->view('includes/main', $data);
  }

  /**
  * Connects a user to facebook and saves
  * The access token for future use
  */
  public function FBConnect()
  {
    if( !$this->auth_user->loggedIn() )
    {
      redirect('home/blank?social_connect=true', true);
      return;
    }

    $this->load->library('facebook');
    // We've got stuff from facebook. let's get a token
    if( $this->input->get('state') && $this->input->get('code') )
    {
      $token = $this->facebook->getAccessToken();
      $this->auth_user->saveToken($token, 'facebook');
      $this->auth_user->fb_id = $this->facebook->id();
      $this->auth_user->save();
      if( count($this->auth_user->autoShares()) > 0 )
        $this->session->set_usermsg(2, 'Awesome! We will begin sharing your work on Facebook.');
      else
        $this->session->set_usermsg(2, 'Connected to Facebook! Don\'t forget to tell us what you want shared' );

      // Record that we don't need to see the connect explanation
      if( $this->auth_user->mustSee('social_connect_help') )
        $this->auth_user->recordSystemMessageAction('social_connect_help', 'relevant_action');
      redirect('home/blank?social_connect=true', true);
      return;
    }
    // Redirect to the authorization url
    else
    {
      redirect( $this->facebook->login_url(current_url()) );
      return;
    }
  }

  /**
  * Connects a user to twitter and saves
  * The access token for future use
  */
  public function TWConnect()
  {
    if( !$this->auth_user->loggedIn() )
    {
      redirect('home/blank?social_connect=true', true);
      return;
    }
    $this->load->library('twitter');
    if( $this->input->get('oauth_verifier') )
    {
      $tokens = $this->twitter->access_token();
      $this->auth_user->tw_id = $tokens['user_id'];
      $this->auth_user->save();
      $this->auth_user->saveToken($tokens['oauth_token'], 'twitter_oauth');
      $this->auth_user->saveToken($tokens['oauth_token_secret'], 'twitter_secret');
      if( count($this->auth_user->autoShares()) > 0 )
        $this->session->set_usermsg(2, 'Awesome! We will begin sharing your work on Twitter.');
      else
        $this->session->set_usermsg(2, 'Connected to Twitter! Don\'t forget to tell us what you want shared' );

      // Record that we don't need to see the connect explanation
      if( $this->auth_user->mustSee('social_connect_help') )
        $this->auth_user->recordSystemMessageAction('social_connect_help', 'relevant_action');
      redirect('home/blank?social_connect=true', true);
      return;
    }
    else
    {
      redirect( $this->twitter->login_url() );
      return;
    }
  }

  /**
  * Connects a user to linkedin and saves
  * the access token for future use
  */
  public function LIConnect()
  {
    if( !$this->auth_user->loggedIn() )
    {
      redirect('home/blank?social_connect=true', true);
      return;
    }

    $config['callback_url'] = current_page();
    $this->load->library('linkedin', $config);

    if( !$this->input->get('oauth_token') )
    {
      $tokens = $this->linkedin->get_request_token();
      $this->session->set_userdata('oauth_request_token', $tokens['oauth_token']);
      $this->session->set_userdata('oauth_request_token_secret', $tokens['oauth_token_secret']);
      $request_link = $this->linkedin->get_authorize_URL($tokens);
      redirect( $request_link );
      return;
    }
    elseif( $this->input->get('oauth_verifier') )
    {
      $config['oauth_token'] = $this->session->userdata('oauth_request_token');
      $config['oauth_token_secret'] = $this->session->userdata('oauth_request_token_secret');
      $this->linkedin->initialize( $config );
      $tokens = $this->linkedin->get_access_token( $this->input->get('oauth_verifier') );
      $this->auth_user->saveToken($tokens['oauth_token'], 'linkedin_oauth');
      $this->auth_user->saveToken($tokens['oauth_token_secret'], 'linkedin_secret');
      if( count($this->auth_user->autoShares()) > 0 )
        $this->session->set_usermsg(2, 'Awesome! We will begin sharing your work on your LinkedIn.');
      else
        $this->session->set_usermsg(2, 'Connected to LinkedIn! Don\'t forget to tell us what you want shared' );

      // Record that we don't need to see the connect explanation
      if( $this->auth_user->mustSee('social_connect_help') )
        $this->auth_user->recordSystemMessageAction('social_connect_help', 'relevant_action');
      redirect('home/blank?social_connect=true', true);
      return;
    }
  }

  /**
  * Save user's social sharing settings
  */
  public function saveSocialSettings()
  {
    $this->checkLogged('Please log in to setup your social settings');

    $this->load->model('subscription');
    $this->load->model('users_links');
    $this->load->model_only('systemlog');
    $input_actions = $this->input->post('share_actions');
    // If they're not sharing anything, set the input actions to an empty array
    if( empty($input_actions) )
      $input_actions = array();

    foreach( htw_user::$_SHARE_ACTIONS as $share_action )
    {
      $this->subscription->clear();
      $action = (object) $share_action;

      if( in_array($action->id, $input_actions) )
      {
        // if subscription doesn't already exist, then write it
        if( !$this->auth_user->isSharing($action) )
        {
          $today = dbtime(strtotime('today'));
          $this->subscription->add( $this->auth_user->id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES[$action->log_index]), $this->auth_user->id, 1, $today );
        }
      }
      else
      {
        // if the subscription exists, delete it
        if( $subscription = $this->auth_user->isSharing($action) )
          $subscription->remove( $subscription->id, $this->auth_user->id );
      }
    }

    if( $this->auth_user->isConnected() ) {
      if( count($this->auth_user->autoShares()) > 0 )
        $this->session->set_usermsg(2, 'Awesome! We will begin sharing your work with the world.');
      else
        $this->session->set_usermsg(2, 'You\'re not sharing anything with the world anymore :(');
    } else {
      $this->session->set_usermsg(3, 'You don\'t seem to be connected to any networks. Make sure you do that, so we can start sharing your work with the world!');
    }

    /**
    *  If user has a Google+ record in users_links table, populate the url field with their profile link on page load and remove record if url field is cleared
    */
    $u_links = $this->db->where(array('user_id' => $this->auth_user->id, 'link_name' => 'Google+'))->get('users_links')->result();

    if (count($u_links) > 0) {
        if (empty($_POST[url])) { // if profile link is removed from field, remove the user's record
           $this->db->delete('users_links', array('user_id' => $this->auth_user->id));
           $this->session->set_usermsg(2, 'Success! Your Google+ account information has been removed');
         }
    }

    /* when new user puts in a correct google link, add record */
    if ((count($u_links) == 0)  && (preg_match('/^https:\/\/plus.google.com\/\d+/', $this->input->post("url"), $matches))) {
        $this->session->set_usermsg(2, 'Success! Your Google+ account information has been updated');
        $this->users_links->user_id = $this->auth_user->id;
        $this->users_links->link_name = "Google+";
        $this->users_links->url = $matches[0];
        $this->users_links->about_me = 1;
        $this->users_links->save();
    }

    redirect('settings/social');
  }

  /**
  * Clear a user's Google+ linked profile
  */
  public function clearGoogle()
  {
    $this->load->model('users_links');

    if ($this->db->where(array('user_id' => $this->auth_user->id, 'link_name' => 'Google+'))->get('users_links')->num_rows() == 1) {
      $this->db->delete('users_links', array('user_id' => $this->auth_user->id, 'link_name' => 'Google+'));
      $this->session->set_usermsg(2, 'Success! Your Google+ account information has been removed');
    }
    redirect('profile/'.$this->auth_user->user_name);
  }

  /**
  * Deactivate a user account
  */
  public function deactivate()
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(4, 'Please log in to continue');
      redirect('users/login');
      return;
    }
    if( $this->auth_user->hasAdmin() )
    {
      $this->session->set_usermsg(4, 'Cannot deactivate an admin account!');
      redirect('home');
      return;
    }
    $this->auth_user->setBanStatus( 1 );
    redirect('home');
  }

}
