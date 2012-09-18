<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the AJAX controller
 *
 * Manages ajax requests (?)
 *
 * @package HTW
 */
class Ajax extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
  }

  /**
   * poll user messages
   *
   * Return a JSON encoded response with the following fields:
   * - loggedIn (bool)
   * - newMessages (int)
   * - newNotifications (int)
   */
  public function pollMsgs()
  {
    $data = new stdClass();
    $data->loggedIn = (bool)$this->auth_user->loggedIn();
    if ($data->loggedIn)
    {
      $data->newMessages = (int)$this->auth_user->newMessages();
      $data->newNotifications = (int)$this->auth_user->newNotifications();
    }
    else
    {
      // separated here to save some queries if we're not logged in
      $data->newMessages = 0;
      $data->newNotifications = 0;
    }

    if($this->auth_user->exists() && !$this->auth_user->isHacked())
    {
      $servertime = DateTime::createFromFormat('Y/n/j G:i:s', $this->input->get('time'), new DateTimeZone('UTC'));
      $time_off = $servertime->getTimestamp() - time();
      $this->auth_user->time_offset = $time_off;
      $tz = $this->input->get('timezone');
      $tz /= 60;
      if($tz >= 0)
        $this->auth_user->timezone = 'UTC-'.$tz;
      else
        $this->auth_user->timezone = 'UTC+'.abs($tz);

      $this->auth_user->save();
    }

    if((ENVIRONMENT == 'production' && $this->input->server('HTTPS')) || (ENVIRONMENT != 'production'))
    {
      $data->sessionID = $this->session->userdata('session_id');
    }

    $this->load->view('ajax-response', array('data' => json_encode($data)));
  }

  function withdrawalFee($method_id = null)
  {
    if( isset($method_id) )
    {
      $this->load->model('withdrawalmethod', 'withdrawalmethod', true);
      $this->withdrawalmethod->read( $method_id );
      $data['data'] = $this->withdrawalmethod->fee();
    }
    else
      $data['data'] = json_encode(false);
    $this->load->view('ajax-response', $data);
  }

  function recipients($type=null)
  {
    if( isset($type) )
    {
      $this->load->model('withdrawalmethod', 'withdrawalMethod', true);
      $result = $this->auth_user->withdrawalMethods($type);
      foreach($result as &$withdrawalMethod)
      {
        $this->withdrawalMethod->load($withdrawalMethod);
        $withdrawalMethod->credentials = $this->withdrawalMethod->credentials();
      }
      $data['data'] = json_encode($result);
    }
    else
      $data['data'] = json_encode(false);
    $this->load->view('ajax-response', $data);
  }

  function provinces($country_code)
  {
    $this->load->model('province', 'province', true);
    if( is_numeric( $country_code ) )
      $data['data'] = json_encode( $this->province->getByCountryId($country_code) );
    else
      $data['data'] = json_encode( $this->province->getByCountryCode($country_code) );
    $this->load->view('ajax-response', $data);
  }

  function featuredEntries($start, $end, $ajax = true)
  {
    $this->load->model('entry', 'entry', true);
    $this->load->helper('s3_auth');
    if( $ajax )
    {
      $entries = $this->entry->featured($start, $end);
      $featured_entries = array();
      foreach($entries as $entry)
      {
        $this->entry = $this->entry->load($entry);
        $rel = $this->entry->file()->thumb();
        $featured_entry = new stdClass();
        $featured_entry->link = createProjectURL($this->entry->project());
        $featured_entry->image = $rel;
        $featured_entry->num_entries = $this->entry->project()->numberOfEntries();
        $featured_entry->project_name = $this->entry->project()->name;
        array_push($featured_entries, $featured_entry);
      }
      $data['data'] = json_encode($featured_entries);
      $this->load->view('ajax-response', $data);
    }
  }

  function mailChimpSubscribe()
  {
    $this->load->library('MCAPI');
    $listID = htw_user::$_MAILING_LIST_ID['htw'];
    $email_address = $this->input->post('MERGE0');

    $this->load->library('form_validation');
    if ($this->form_validation->email($email_address))
    {
      $success = $this->mcapi->listSubscribe( $listID, $email_address, array( 'SOURCELOC' => $this->input->post('SOURCELOC') ), true);
      $data['response'] = (!$this->mcapi->errorCode);
    }
    else
    {
      $data['response'] = 0;
    }

    $data['data'] = json_encode($data);

    $this->output->set_header('Access-Control-Allow-Origin: *');
    $this->output->set_header('Access-Control-Allow-Methods: POST');
    $this->output->set_header('Access-Control-Allow-Headers: X-Requested-With');

    $this->load->view('ajax-response', $data);
  }

  /**
   *
   * Creates a new user account based on the form input
   *
   * @param captchaBypass Pass 'A Boy Falls From the Sky' to bypass captacha validation
   *
   * */
  public function autoRegisterCaptcha($captchaBypass = false)
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->load->library('form_validation');

      // Captcha check for logged out users
      if($captchaBypass != 'A Boy Falls From the Sky')
      {
        $this->form_validation->set_rules('recaptcha_response_field', 'lang:recaptcha_field_name', 'required|check_captcha');
        if( $this->form_validation->run('check_captcha') == false )
        {
          $data['message'] = 'reCaptcha entered incorrectly, please try again.';
        }
      }

      if( $this->input->post('email') )
        $email = $this->input->post('email');
      else
        $email = $this->input->post('email_address');

      if( $this->form_validation->email( $email ) && empty($data['message']))
      {
        if( $this->db->where( "email_address = '".$email."'" )->from('users')->get()->num_rows() == 0 )
        {
          $this->auth_user->email_address = $email;
          if( $this->input->post('organization_name') )
            $this->auth_user->company_name = $this->input->post('organization_name');

          $this->auth_user->createNew( $email, $this->input );
        }
        else
          $data['message'] = 'This email address is in use. If you own this address, please <a href="'.site_url('users/login/').'"><strong>log in</strong></a> to continue';
      }
      else if (empty($data['message']))
        $data['message'] = 'Invalid email address. Make sure the spelling is correct';
    }

    // If the user has not completed his contact information,
    // but they've submitted a credit card, let's get that info
    // from their credit card and fill the database with it
    if( $this->auth_user->loggedIn() )
    {
      $this->load->helper('user_helper');
      processUserInfo();
    }

    $data['response'] = $this->auth_user->exists();
    $data['email'] = $this->auth_user->email_address;
    $data['data'] = json_encode( $data, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT );
    $this->load->view('ajax-response', $data);
  }

  public function autoRegister()
  {
    $this->autoRegisterCaptcha('A Boy Falls From the Sky');
  }

  public function paypalForm()
  {
    $this->load->library('paypal_lib');
    $this->load->model('project');
    $this->load->model_only('ledger');
    $this->project->read( $this->input->get('id') );
    if( $this->auth_user->loggedIn() )
    {
      $balance_credit = Ledger::userBalance($this->auth_user->id);
      if ( $balance_credit <= 0 )
        $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.
    }
    else
      $balance_credit = 0;
    $amount = number_format( $this->project->amount() - $balance_credit, 2 );
    if( ENVIRONMENT == 'production' )
      $this->paypal_lib->add_field('business', 'paypal@designtourney.com');
    else
      $this->paypal_lib->add_field('business', 'arash@designtourney.com');

    $this->paypal_lib->add_field('return', createProjectURL($this->project));
    $this->paypal_lib->add_field('cancel_return', site_url('designtourney/projects/new/'.$this->project->id));
    $this->paypal_lib->add_field('notify_url', site_url('designtourney/projects/pay/'.$this->project->id.'/paypal/publish')); // <-- IPN url

    $this->paypal_lib->add_field('item_name', 'Payment for Design Contest '.$this->project->name);
    $this->paypal_lib->add_field('item_number', 'HTW-DT:'.$this->project->id.'.'.$this->project->name);
    $this->paypal_lib->add_field('amount', $amount);
    $amount = number_format( $this->project->amount(), 2 );
    $this->paypal_lib->add_field('custom', json_encode( array('amount'=>$amount) ) ); // <-- Verify return
    $this->paypal_lib->add_field('noshipping', '1');
    $this->paypal_lib->add_field('nonote', '1');

    $data['response'] = true;
    $data['paypal_form'] = $this->paypal_lib->paypal_form();
    $data['data'] = json_encode( $data );
    $this->load->view('ajax-response', $data);

  }

  public function form()
  {
    $this->load->helper('form');
    $formName = $this->input->get('form_name');
    if( empty($formName) ) $formName = $this->input->post('form_name');
    $this->load->view($formName);
  }

  // Remove the file from the files table
  public function removeFile ( $file_id )
  {
    // only allow ajax removal of file
    if ( isset($_SERVER['HTTP_X_REQUESTED_WITH']) and $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' )
    {
      $this->load->model('file');
      $this->file->read( $file_id );
      $this->file->delete();
      $data['response'] = true;
    }
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  // Returns the country code for a country and feeds it to javascript
  public function countryCode($code)
  {
    $this->load->model('country');
    $this->country->readByCode($code);
    $this->country->country_code = preg_replace( "/[^\d-]/", "", $this->country->country_code );
    $data['data'] = json_encode($this->country);
    $this->load->view('ajax-response', $data);
  }

/* DO NOT REFORMAT text output of this function
refer to: http://vanillaforums.org/page/ProxyConnect_SSO */
  public function vanillaSSO()
  {
    if( $this->auth_user->loggedIn() ) {
    $data['data'] = 'UniqueID='.$this->auth_user->id.'
Name='.$this->auth_user->user_name.'
Email='.$this->auth_user->email_address;
    }
    else {
      $data['data'] = '';
    }
    $this->load->view('ajax-response', $data);
  }

  /**
   * Sets a user message into session data.
   */
  public function set_usermsg($code, $msg)
  {
    $code = intval($code);
    $msg = urldecode($msg);
    $this->session->set_usermsg($code, $msg);
  }

  public function get_link($folder, $file)
  {
    $this->load->helper('s3_auth');
    $data = get_link($this->config->item('container_bucket'), $folder.'/'.$file);
    $this->load->view('buffer-output', array('data' => $data));
  }

  public function saveHeardAboutUs()
  {
    if(!isset($this->auth_user->id))
      return;

    $heardID = $this->input->post('heard_id');
    $custom = $this->input->post('custom_response');
    if( !empty($heardID) )
      $this->auth_user->saveHeardSource($heardID, $custom);

  }

  // Verifies the user if "yes" is clicked on the "Have you been
  // receiving our emails" dialogue.
  public function verifyEmail()
  {
    if (!$this->auth_user->exists())
    {
      return;
    }

    $this->auth_user->activate(implode('.', array(md5($this->auth_user->user_name), $this->auth_user->id)));
    $data['success'] = true;
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  // Returns a json object of current location
  // based on the current iplocation of the user
  public function getLocationByIP()
  {
    $this->load->library('ip_validation');
    if( ENVIRONMENT == 'production' )
      $this->ip_validation->ip_geolocate( $this->session->userdata('ip_address') );
    else
      $this->ip_validation->ip_geolocate('24.84.201.210');
    $ip_geo = $this->ip_validation->data_ipgeo();

    $info = array('country_code'=>$ip_geo->country, 'province'=>$ip_geo->region, 'city'=>$ip_geo->city);

    if( $this->input->get('use_id') )
    {
      $this->load->model('country');
      $this->country->readByCode( $ip_geo->country );
      if( $this->country->exists() )
        $info['country_id'] = $this->country->id;
      else
        $info['country_id'] = '';
    }
    $data['data'] = json_encode( $info );
    $this->load->view('ajax-response', $data );
  }

  // Save a social click into the database
  public function saveClicks()
  {
    $data['ret'] = true;
    $type = $this->input->get('type');
    $url = $this->input->get('url');
    $this->load->model('socialclick', 'sc');
    $this->sc->type = socialclick::getType($type)->id;
    $this->sc->clicker_id = $this->auth_user->id;
    if( ($page = socialclick::getPageByUrl( $url )) !== false )
      $this->sc->page = $page->id;
    else
    {
      $data['ret'] = false;
      $data['reason'] = 'Failed on getting page';
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
    }
    if( ($receiver = socialclick::getReceiver( $url, $this->sc->page )) !== false )
    {
      $this->sc->receiver_id = $receiver->id;
      $this->sc->source_id = socialclick::getSourceId($url, $this->sc->page);
    }
    else
    {
      $data['ret'] = false;
      $data['reason'] = 'Failed on getting receiver';
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
    }
    $this->sc->ref = $this->session->userdata('social_ref');
    $this->sc->link = $url;
    $this->sc->created = dbtime();
    $this->sc->save();
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  // Remove a social click from the database
  public function removeClicks()
  {
    $data['ret'] = true;
    $type = $this->input->get('type');
    $url = $this->input->get('url');
    $this->load->model('socialclick', 'sc');
    $conds['type'] = socialclick::getType($type)->id;
    if( ($page = socialclick::getPageByUrl( $url )) !== false )
      $conds['page'] = $page->id;
    else
    {
      $data['ret'] = false;
      $data['reason'] = 'Failed on getting receiver';
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
    }
    if( ($receiver = socialclick::getReceiver( $url, $page->id )) !== false )
      $conds['receiver_id'] = $receiver->id;
    else
    {
      $data['ret'] = false;
      $data['reason'] = 'Failed on getting receiver';
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
    }
    $conds['link'] = $url;
    $conds['deleted'] = '0';
    $this->sc->readFirstRow( $conds, true );
    if( $this->sc->exists() )
      $this->sc->delete();
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  // Estimate the tax that will be charged based on the entered address
  public function estimateTax($fee = 0, $prize = 10, $state = null)
  {
    if($this->input->post('different_billing') && $this->input->post('registration_countryCode') && $this->input->post('registration_countryCode') != 'CA')
    {
      $state = '--';
    }
    else if($this->input->post('countryCode') && $this->input->post('countryCode') != 'CA')
    {
      $state = '--';
    }
    else if(is_null($state))
    {
      if($this->input->post('provinceCode'))
      {
        $state = $this->input->post('provinceCode');
      }

      if($this->input->post('different_billing') && $this->input->post('registration_provinceCode'))
      {
        $state = $this->input->post('registration_provinceCode');
      }

      if($this->auth_user->loggedIn())
      {
        $this->load->model('address');
        $this->address->readForUser($this->auth_user->id);
        if(!empty($this->address->state))
          $state = $this->address->state;
      }
    }

    if(empty($state))
    {
      $data['success'] = false;
    }
    else
    {
      if($state == '--')
      {
        $tax = 0;
      }
      else
      {
        $this->load->model('contract_terms');
        $tax = $prize * $this->contract_terms->feeRate() * $this->contract_terms->taxRate(null, $state) + $fee * $this->contract_terms->taxRate(null, $state);
      }

      $data['tax'] = money($tax);
      $data['total'] = money($fee + $prize + $tax);
      $data['raw_tax'] = $tax;
      $data['raw_total'] = $fee+$prize+$tax;
      $data['success'] = true;
    }

    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  // Deletes the specified cookie
  public function deleteCookie($name)
  {
    $this->load->helper('cookie');
    delete_cookie($name);
  }

  /*
  * Save that a user decided to close
  * the social connect help
  */
  public function closeSocialHelp()
  {
    if( $this->auth_user->mustSee('social_connect_help') )
    {
      $this->auth_user->recordSystemMessageAction('social_connect_help', 'close');
    }
  }

  /**
   * processAdImpression
   *
   * Processes an ad impression for in product ads, requires a posted ad_id
   */
  function processAdImpression()
  {
    $this->load->model('ad', 'ad', true);
    $this->ad->read($this->input->post('ad_id'));
    $this->ad->processInteraction($this->auth_user->id, Ad::$_INTERACTION_TYPES['impression'], $this->input->post('ad_location'));
  }

  /**
   * processAdClick
   *
   * Processes an ad click for in product ads, requires a posted ad_id
   */
  function processAdClick()
  {
    $this->load->model('ad', 'ad', true);
    $this->ad->read($this->input->post('ad_id'));
    $this->ad->processInteraction($this->auth_user->id, Ad::$_INTERACTION_TYPES['click'], $this->input->post('ad_location'));
  }

  /**
  * This function sends back a social widget
  * in html format
  */
  public function getSocialWidget()
  {
    $this->history->exclude();
    $this->load->helper('form');

    // For now, we're only dealing with jobs
    // but the objectType parameter could be
    // entry, project, job or user
    $objectType = $this->input->get('objectType');
    switch( strtolower($objectType) )
    {
      case 'job':
        $this->load->model( 'job' );
        $this->job->read( $this->input->get('objectId') );
        $data['job'] = $this->job;
        $this->load->view('freelance/jobs/social-bar', $data);
      break;
    }
  }

  public function designCount()
  {
    $data['count'] = $this->db->select('count(*) AS count', false)->get('dt_entries')->row()->count;
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  /**
   * When we generate links to comments in the comments digest email, we call this function
   * This function saves the details about the link the user clicked
   * then redirects the user to the page where they can see the comment
   */
  public function commentsRedirect($user_id, $system_project_id, $min_comment_id, $max_comment_id)
  {
    $data = array(
      'time' => dbtime(),
      'user_id' => $user_id,
      'project_id' => $system_project_id,
      'minimum_comment_id' => $min_comment_id,
      'maximum_comment_id' => $max_comment_id
    );
    $this->db->insert('comment_email_links', $data);

    $this->load->model(array('htw_user', 'systemproject'));

    $this->systemproject->read($system_project_id);
    $project = $this->systemproject->project_factory();
    $this->htw_user->read($user_id);

    if($project instanceof Job)
    {
      if($this->htw_user->owns($project))
      {
        redirect(site_url('freelance/jobs/applicants/'.$project->id));
        return;
      }
      else
      {
        redirect(site_url('freelance/applications/view/'.$project->id));
        return;
      }

    }
    elseif($project instanceof Assignment)
    {
      redirect(site_url('freelance/assignments/discussion/'.$project->id));
      return;
    }
    elseif($project instanceof Project || $project instanceof Entry)
    {
      $contest = $project;
      if($project instanceof Entry)
      {
        $contest = $project->project();
      }

      if($contest->status == Project::$_STATUS['Draft'] || $contest->status == Project::$_STATUS['Open'])
      {
        redirect(createProjectURL($contest));
        return;
      }
// we should handle this case too, but user_id currently is not authenticated
//      elseif ($this->htw_user->owns($contest))
//      {
//        redirect('designtourney/projects/wrap-up/'.$contest->id);
//      }
      else
      {
        redirect('designtourney/projects/view/'.$contest->id);
        return;
      }

    }

  }

  /**
   * This function redirects to the user's avatar file
   * If the user doesn't exists, the gravatar mm avatar is used
   *
   * @param $user The user id
   */
  public function avatar($user)
  {
    $this->htw_user->readFromUsername($user);
    if($this->htw_user->exists())
    {
      redirect($this->htw_user->avatar());
      return;
    }
    else
    {
      redirect('http://www.gravatar.com/avatar/?f=y&d=mm');
      return;
    }

  }

  /**
   * Checks if a user exists then returns an a tag linking to the user's profile
   * If the user doesn't exists, we return the original input
   *
   * @param $user The user id
   * @return The a tag which links to the user if the user exists
   */
  public function userProfileLink($user)
  {
    $this->htw_user->readFromUsername($user);
    $data = array();
    if($this->htw_user->exists())
    {
      $data['html'] = '<a href="'.site_url('profile/'.$this->htw_user->user_name).'">@'.$user.'</a>';
    }
    else
    {
      $data['html'] = '@'.$user;
    }

    $this->load->view('ajax-response', array('data' => json_encode($data)));
  }

  /**
   * Generates the html required for the qtip preview of a contest entry
   * If the user can't view the entry or the entry doesn't exists, an empty JSON object is returned
   *
   * @param $user_id The id of the user who is viewing the page
   * @param $contest The system project id of the contest
   * @param $entry_number The entry number in the contest
   * @return The html with the link and the divs required to create the qtip preview of the entry on hover
   */
  public function contestEntry($user, $contest, $entry_number)
  {
    $this->load->model(array('dt_user', 'systemproject', 'entry'));

    $this->systemproject->read($contest);
    $project = $this->systemproject->project_factory();

    $data = array();
    $this->dt_user->readFromUsername($user);

    if($this->dt_user->exists() && $project instanceof Project)
    {
      $entry = $project->getEntryByNumber($entry_number);
      if($entry->exists())
      {
        $data['html'] = entry_urls($entry, $this->dt_user);
      }
    }

    $this->load->view('ajax-response', array('data' => json_encode($data)));
  }

  /**
   * Fallback method for saving a comment.
   * Use AJAX to submit a comment form to this function
   *
   * @return A JSON encoded object with the success of the operation and the commentID if the operation was successful
   */
  public function saveComment()
  {
    $this->load->model(array('systemproject', 'comment', 'file'));
    $freelancer = $this->load->model_temp('htw_user', true);

    $project_id = $this->input->post('system_project_id');
    $freelancer_id = $this->input->post('freelancer_id');

    $this->systemproject->read($project_id);
    $freelancer->read($freelancer_id);

    $data['success'] = false;

    if($this->systemproject->exists() && ($freelancer->exists() || $freelancer_id == 0) && $this->auth_user->exists())
    {
      $this->comment->clear();

      $this->comment->project_id = $this->systemproject->project_id;
      $this->comment->freelancer_id = (empty($freelancer_id)) ? null : $freelancer_id;
      $this->comment->user_id = $this->auth_user->id;
      $this->comment->body = $this->input->post('body');

      if($this->comment->save())
      {
        $commentID = $this->comment->id;

        if (isset($_FILES['attachment']) && is_array($_FILES['attachment']['name']))
        {
          $ret = file::bulkUpload('attachment', $this->comment, 'cf');
        }
        elseif (isset($_FILES['attachment']))
        {
          $ret = $this->file->upload('attachment', $this->comment, 'cf');
        }

        $data['success'] = true;

        // compatibility with xmpp
        $data['commentID'] = $this->comment->id;

        // populate files array for xmpp
        $data['files'] = array();

        $files = $this->comment->files();
        foreach ($files as $file)
        {
          $this->file->load($file);
          $data['files'][$this->file->link()] = $this->file->name;
        }

        // support IE because it can't handle empty arrays?
        $data['files'] = (empty($data['files'])) ? false : $data['files'];
      }

    }

    $this->load->view('ajax-response', array('data' => json_encode($data)));
  }

}
