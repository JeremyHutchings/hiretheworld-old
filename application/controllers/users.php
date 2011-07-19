<?
class Users extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper( array('form','date','s3_auth') );
    $this->load->library('form_validation');
    $this->load->model('htw_user','user',true);
  }

  function index()
  {
    $this->login();
  }

  /*
   * All:
   * Get a list of designers and organizations
   * that have registered, grouped by confirmation status.
   */
  function all()
  {
  }

  function toggleName()
  {
    if( $this->auth_user->show_name )
      $this->auth_user->show_name = 0;
    else
      $this->auth_user->show_name = 1;
    $this->auth_user->save();
    redirect($this->history->pop());
  }

  /**
   * wrapper for the function in the model
   *
   * @param mixed $type
   * @access public
   * @return void
   */
  function setType( $type )
  {
    if (isset($_SERVER['HTTP_REFERER']))
      $this->history->push($_SERVER['HTTP_REFERER']);
    $type = ucfirst($type);
    $this->auth_user->setType($type);
    redirect();
  }

  /*
   * Register:
   * is passed a string user_type_id designer or client,
   * it is then turned into an integer and passed to the form page.
   */
  function register()
  {
    // sanity check: the register page should not be shown if the user is already logged in
    if ($this->auth_user->loggedIn())
    {
      redirect('home');
      return;
    }
    $data['user_name'] = '';
    $data['email_address'] = '';
    $this->load->library('facebook');
    $this->load->library('tweet');

    if( $this->input->get('facebook_logout') )
    {
      $this->session->set_usermsg(2,'You have successfully disconnected your Facebook account from your HiretheWorld account.');
      $this->facebook->logout();
    }
    if( $this->input->get('twitter_logout') )
    {
      $this->session->set_usermsg(2,'You have successfully disconnected your Twitter account from your HiretheWorld account.');
      $this->tweet->logout();
    }

    if( $this->facebook->logged_in() )
    {
      $data['user_name'] = $this->facebook->user()->username;
      $data['email_address'] = $this->facebook->user()->email;
    }
    elseif( $this->tweet->logged_in() )
    {
      $data['user_name'] = $this->tweet->user()->screen_name;
    }
    $data['selected_user_type'] = false;
    $data['hide_user_type'] = false;
    $data['selected_product'] = '';

    //$this->history->push('home');

    if ($this->input->get('register_action') == 'start-a-contest')
    {
      $this->history->push('designtourney/projects/new');
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Client'];
      $data['hide_user_type'] = true;
    }
    elseif ($this->input->get('register_action') == 'post-a-job')
    {
      $this->history->push('freelance/jobs/create');
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Client'];
      $data['hide_user_type'] = true;
    }
    elseif ($this->input->get('register_action') == 'find-work')
    {
      $this->history->push('freelance/jobs/browse-by-category');
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Provider'];
      $data['hide_user_type'] = true;
    }
    elseif ($this->input->get('register_action') == 'start-an-idea-contest')
    {
      $this->history->push('idea-contests/projects/new');
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Client'];
      $data['hide_user_type'] = true;
    }
    elseif ($this->input->get('register_action') == 'register-as-freelancer')
    {
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Provider'];
      $data['hide_user_type'] = true;
    }
    if( $this->input->get('video_contest') )
    {
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Provider'];
      $data['selected_product'] = 'video';
    }

    if( $data['selected_user_type'] )
      $this->session->set_userdata('selected_user_type',$data['selected_user_type']); 
    elseif( $this->session->userdata('selected_user_type') )
      $data['selected_user_type'] = $this->session->userdata('selected_user_type');

    $data['view'] = 'users/register';
    $data['assets'] = get_assets('users/register');
    $data['page_title'] = 'Register &raquo; Users';
    $data['page_description'] = 'Register at HiretheWorld to hire contractors from around the world or make money as a contractor';
    $data['page'] = 'register';
    $this->load->view('includes/main',$data);
  }

  /*
   * Add:
   * runs the validation on the form inputs. If it passes, save the user in the
   * database, and send out confirmation email.
   * If validation fails, retrieve the user type from the submitted data and render
   * the registration page again.
   */
  function add()
  {
    $this->load->library('facebook');
    $this->load->library('tweet');
    //echo $this->user->defaultNotifications();exit;
    // load mailchimp api -- we'll need it whether or not the user is subscribing
    $this->load->library('MCAPI');
    $listID = htw_user::$_MAILING_LIST_ID['htw'];
    $emailAddr = $this->input->post('email_address');

    if ( $this->input->post('newsletter') )
    {

      //adds the newsletter notification (55) if the user wants them
      $this->user->notifications = '55|';
      $mergevars = array ('SOURCELOC'=>'HTW', 'HTWUSER'=>'1');
      $subscribed = $this->mcapi->listsForEmail( $this->input->post('email_address') );
      if ( empty( $subscribed ) )
      {
        //set up notification and subscribe the user to our $listID list (from mailchimp account)
        $this->mcapi->listSubscribe($listID, $emailAddr, $mergevars, 'html', false);
      }
      else
      {
        //update the current email address to have the "HTWUSER" field filled
        $this->mcapi->listUpdateMember( $listID, $emailAddr, array ('HTWUSER' => '1') );
      }
    }        
    else
    {
      $subscribed = $this->mcapi->listsForEmail( $this->input->post('email_address') );
      if ( !empty( $subscribed ) )
        $this->mcapi->listUnsubscribe( $listID, $emailAddr );
    }
    // disallow user_type_id = 3 during registration
    $this->form_validation->set_rules('user_type_id', 'User Type', 'in[1,2]');

    if (!$this->form_validation->run())
    {
      // we should log this?
      $this->session->set_usermsg(4,'You have supplied an invalid user type.');
      redirect('users/register');
      return;
    }

    $this->user->populate($this->input);
    foreach( htw_user::$_AVATAR_TYPES as $key => $value )
    {
      if( strtolower($key) == 'gravatar.com')
        $this->user->avatar_type = $value;
    }
    $this->user->registration_date = date('Y-m-j');
    $this->user->password = md5( $this->input->post('password') );
    $this->user->last_active = date('Y-m-d H:i:s');

    if( $this->user->save() )
    {
      $this->user->notifications .= $this->user->defaultNotifications();
      $this->user->saveNotifications();

      $this->session->set_userdata('auth_user_id',$this->user->id);

      $this->user->setType( $this->input->post('user_type_id',TRUE) );
      if( $this->tweet->logged_in() )
      {
        $this->user->saveToken( $this->tweet->oauth_token(),'twitter_oauth' );
        $this->user->saveToken( $this->tweet->oauth_secret(),'twitter_secret' );
      }
      if( $this->facebook->logged_in() )
        $this->user->saveToken( $this->facebook->access_token(),'facebook' );

      $this->load->helper('email');
      $data['user'] = $this->user;
      $data['subject'] = 'HiretheWorld Confirmation Email';
      $data['view'] = 'emails/confirmation';
      sendEmail($data);

      // If a campaign cookie is found then make sure it's not expired. If the campaign is
      // still valid then associate the user with the campaign, and send out any related
      // emails if they exits.
      if( $this->input->cookie('campaign') and $campaign = pre_ci_decode_decrypt_object( $this->input->cookie('campaign') ) )
      {
        $this->load->model('campaign','campaign',true);
        $this->campaign->readByCode($campaign->code);
        if( $this->campaign->exists() and !$this->campaign->expired() )
        {
          $this->campaign->addUser($this->user);
          if( $this->campaign->hasEmail() )
          {
            $data['user'] = $this->user;
            $data['subject'] = $this->campaign->email_subject;
            $data['view'] = campaign::$_EMAIL_FOLDER.$this->campaign->email_file;
            if( isset( $this->campaign->email_attachment ) )
            {
              $this->load->library('s3');
              $attachment = $this->s3->getObject($this->campaign->email_attachment,'static');
              $attachment_name = time().'-'.$this->campaign->email_attachment; 
              file_put_contents('./application/tmp/'.$attachment_name,$attachment);
              $data['attachment'] = './application/tmp/'.$attachment_name;
            }
            sendEmail($data);
            if( isset( $this->campaign->email_attachment ) )
              unlink('./application/tmp/'.$attachment_name);
          }
        }

        //unset the cookie, because they've already been saved into the database now
        $cookie = array('name'=>'campaign','value'=>$ci->campaign->id,'expire'=>'');
        $this->input->set_cookie($cookie);
      }
      redirect();
    }

  }

  function changePassword()
  {
    if( $this->auth_user->loggedIn() )
    {
      $data['view'] = 'users/password';
      $data['assets'] = get_assets('users/changePassword');
      $data['page_title'] = 'Change Your Password';
      $data['page_description'] = '';
      $data['page'] = 'overview';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before changing your password.');
      redirect('users/login');
    }
  }

  function updatePassword()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->auth_user->password = md5($this->input->post('new_password'));
      $this->auth_user->save();
      $this->session->set_usermsg(2,'Success! You have changed your password.');
      $this->load->model('notification','notification',true);
      $this->notification->passwordChange($this->auth_user, $this->input->post('new_password'));
      redirect('profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before changing your password.');
      redirect('users/login');
    }
  }

  function changeAvatar()
  {
    if( $this->auth_user->loggedIn() )
    {
      $data['view'] = 'users/avatar';
      $data['assets'] = get_assets('users/changeAvatar');
      $data['page_title'] = 'Change Your Avatar';
      $data['page_description'] = '';
      $data['page'] = 'overview';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before changing your avatar.');
      redirect('users/login');
    }
  }

  function updateAvatar()
  {
    if( $this->auth_user->loggedIn() )
    {
      if( trim($_FILES['image']['name']) != '' )
      {
        $this->load->library('upload');
        $config['upload_path'] = './application/tmp/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['encrypt_name'] = TRUE;

        $this->upload->initialize($config) ;
        if( $this->upload->do_upload('image') )
        {
          $data = $this->upload->data();
          $this->auth_user->avatar_type = htw_user::$_AVATAR_TYPES['Hiretheworld'];
          $this->auth_user->createAvatar($data['full_path']);
          $this->auth_user->save();
        }
        else
        {
          $this->session->set_usermsg(4,$this->upload->display_errors('',''));
          redirect('profile/'.$this->auth_user->user_name);
        }
      }
      else
      {
        $this->auth_user->avatar_type = htw_user::$_AVATAR_TYPES['Gravatar.com'];
        $this->auth_user->save();
      }
      $this->session->set_usermsg(2,'You have successfully changed your avatar!');
      redirect('profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before changing your avatar.');
      redirect('users/login');
    }
  }

  /*
   * Activate:
   * activates the username, and displays the confirmation page.
   * If activation is not successful, display error message.
   *
   * @todo shouldn't it be checking if activate() is successful?
   */
  function activate($info)
  {
    $this->auth_user->activate($info);
    $this->session->set_flashdata('confirmed',$this->auth_user->confirmed);

    $this->session->set_userdata('auth_user_id',$this->auth_user->id);

    $project_id = $this->auth_user->last_project;
    $site_id = $this->auth_user->last_project_site;

    if( $this->auth_user->hasCompleted('contact') and $this->auth_user->isInterestedIn('freelance') )
    {
      $this->load->model('fr_user','fr_user',true);
      $this->fr_user->read( $this->auth_user->id );
      $this->fr_user->releaseIncompleteApplications();
    }

    if ($project_id) // user has participated as a client somewhere
    {
      if ($site_id == 2) // Design Contests
      {
        $this->session->set_usermsg(2,'Your email address has been confirmed. You may now proceed with your payment information.');
        $this->load->model('project','project',true);
        $this->project->read($project_id);
        $path = 'designtourney/project/' . url_title($this->project->name) . '/preview/' . $project_id;
        $this->history->push($path);
      }
      elseif ($site_id == 3) // Freelance Job Posting
      {
        $this->session->set_usermsg(2,'Your email address has been confirmed. Double check your job posting and publish it when you\'re ready!');
        $path = 'freelance/jobs/edit/'.$project_id;
        $this->history->push($path);
      }
      //$this->auth_user->saveLastProject(); // Clean up
    }
    else
    {
      $this->session->set_usermsg(2,'Congratulations! Your account has been successfully activated.');
    }

    redirect();
  }

  /*
   * Login:
   * displays the log in page.
   */
  function login($error = NULL)
  {
    // sanity check: the login page should not be shown if the user is already logged in
    if ($this->auth_user->loggedIn())
      redirect('home');
    if( $this->input->get('start-a-contest') )
      $this->session->set_userdata('start-a-contest',true);
    if ( $redirect = $this->input->get('redirect') )
    {
      $this->history->push($redirect);
    }
    $data['view'] = 'users/login';
    $data['assets'] = get_assets('users/login');
    $data['page_title'] = 'Login &raquo; Users';
    $data['page_description'] = '';
    $data['error'] = $error;
    $data['page'] = 'login';
    $this->load->view('includes/main',$data);
  }

  /*
   * Logout:
   * displays the log in page.
   */
  function logout()
  {
    $this->session->sess_destroy();
    $this->load->helper('cookie');
    delete_cookie('Vanilla');
    delete_cookie('Vanilla-Volatile');
    delete_cookie('VanillaSessionID');
    redirect('home');
  }

  /*
   * processLogin:
   * logs user in, sticks the user data in the session under
   * if login fails, it'll redirect to the login page.
   */
  function processLogin()
  {
    $user_name = $this->input->post('user_name');
    $password = $this->input->post('password');
    if( $this->auth_user->authenticate($user_name,$password) )
    {
      $prelogin_request_uri = $this->session->userdata('prelogin_request_uri');
      $this->session->unset_userdata('prelogin_request_uri');
      $this->session->set_userdata('auth_user_id',$this->auth_user->id);

      if ($prelogin_request_uri)
      {
        redirect($prelogin_request_uri);
        exit;
      }
      redirect();
      exit;
    }
    else
    {
      $this->login($this->auth_user->_login_error);
    }
  }

  function contactInformation($redirect = 'profile')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('role','role',true);
      $this->load->model('fr_user','fr_user',true);
      $this->load->model('vt_user','vt_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->vt_user->read($this->auth_user->id);
      $this->auth_user = $this->fr_user;

      $this->load->model('location','location',true);
      $data['locations'] = $this->location->all();
      $data['locationObject'] = $this->location;

      $data['countries'] = $this->getCountries();
      $data['roles'] = $this->getRoles();
      $data['user'] = $this->auth_user;
      $data['fr_user'] = $this->fr_user;
      $data['vt_user'] = $this->vt_user;
      $data['view'] = 'users/contact';
      $data['assets'] = get_assets('users/contactInformation');
      $data['page_title'] = 'Complete Your Personal Information';
      $data['page_description'] = '';
      $data['page'] = 'contact';
      if( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' )
      {
        $this->load->model('province','province',true);
        $data['provinces']  = $this->province->getByCountryCode($this->auth_user->address()->country()->code);
        $data['provinces'] = prepare_for_dropdown($data['provinces'],'name','code');
      }
      $data['redirect'] = $redirect;
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in or create an account before entering your personal information.');
      redirect('users/login');
    }
  }

  function processContact()
  {
    if( $this->auth_user->loggedIn() )
    {
      if ( $this->auth_user->prefers('55') )
      {
        //MailChimp
        $this->load->library('MCAPI');
        //Test List ID
        $listID = htw_user::$_MAILING_LIST_ID['htw'];
        $emailAddr = $this->input->post('email_addr');
        $mergevars = array('FNAME'=> $this->input->post('first_name'), 'LNAME'=> $this->input->post('last_name') );
        $this->mcapi->listUpdateMember($listID, $emailAddr, $mergevars, 'html', false);
      }
      if ( $this->input->post('id') ) // no input[name=id] should come through and mess around
      {
        $this->auth_user->set_usermsg(4, "Unexpected input parameter");
        redirect();
      }
      $this->load->model('address','address',true);
      $this->input->set_post('date', date('Y-m-d H:i:s'));
      $this->address->populate($this->input);
      if ( !$this->auth_user->owns($this->address) ) // guy manually puts in user_id
      {
        $this->auth_user->set_usermsg(4, "Unexpected input parameter");
        redirect();
      }

      $this->address->save();

      $this->auth_user->populate($this->input);
      $this->auth_user->save();
      $this->auth_user->searchAcceptance();

      if($this->auth_user->hasCompleted('registration'))
        $this->fr_user->releaseIncompleteApplications();

      if( $this->auth_user->isInterestedIn('video') )
      {
        $this->load->model('vt_user','vt_user',true);
        $this->load->model('organisation','organisation',true);
        $this->vt_user->read( $this->auth_user->id );
        $organisation_id = $this->input->post('organisation_id');

        if( $organisation_id == 'other' )
        {
          $this->organisation->name = $this->input->post('organisation');
          if( trim($this->organisation->name) !== '' )
          {
            $this->organisation->save();
            $this->organisation->id;
          }
        }
        elseif( is_numeric($organisation_id) )
          $this->organisation->read($organisation_id);

        if( $this->organisation->exists() )
        {
          $this->vt_user->saveOrganisation($this->organisation);
        }
      }
      $this->session->set_usermsg(2,'Your personal information has been saved.');

      redirect();
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in to save your personal information.');
      redirect('users/login');
    }
  }

  function editPreferences($redirect = 'profile')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('role','role',true);
      $this->load->model('fr_user','fr_user',true);
      $this->load->model('vt_user','vt_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->vt_user->read($this->auth_user->id);
      $this->auth_user = $this->fr_user;

      $this->load->model('location','location',true);
      $data['locations'] = $this->location->all();
      $data['locationObject'] = $this->location;

      $data['roles'] = $this->getRoles();
      $data['user'] = $this->auth_user;
      $data['fr_user'] = $this->fr_user;
      $data['vt_user'] = $this->vt_user;
      $data['view'] = 'users/preferences';
      $data['assets'] = get_assets('users/contactInformation');
      $data['page_title'] = 'Complete Your Preferences';
      $data['page_description'] = '';
      $data['page'] = 'contact';
      $data['redirect'] = $redirect;
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in or create an account before entering your preferences.');
      redirect('users/login');
    }
  }

  function processPreferences()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->auth_user->english_lvl = $this->input->post('english_lvl');
      if( $email_address = $this->input->post('email_address') )
        $this->auth_user->email_address = $email_address;
      $this->auth_user->populate($this->input);
      $this->auth_user->save();
      $this->auth_user->searchAcceptance();
      $this->session->set_usermsg(2,'Your preferences have been saved.');

      redirect();
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in to save your personal information.');
      redirect('users/login');
    }
  }

  function editCategories()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('category','category',true);
      $this->load->model('subcategory','subcategory',true);
      $this->load->model('fr_user','fr_user',true);
      $this->fr_user->read($this->auth_user->id);

      $this->auth_user = $this->fr_user;

      $data['categories'] = $this->category->all(category::$_TYPES['category'], false);
      $data['categoryObject'] = $this->category;
      $data['subcategoryObject'] = $this->subcategory;

      $data['page_title'] = 'Complete Your HiretheWorld profile';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/interests');
      $data['page'] = 'profile-provider-categories-edit';
      $data['view'] = 'users/profile-provider-categories-edit';

      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before selecting your job categories.');
      redirect('users/login');
    }
  }

  /*
   * Saves user's job categories
   *
   * @todo figure out what to do with categories for search
   */
  function processCategories()
  {
    if($this->auth_user->loggedIn())
    {
      $this->load->model('fr_user','fr_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->fr_user->id = $this->auth_user->id; // If they're not interested in freelance jobs, this adds them to the list

      $this->fr_user->populate($this->input);
      $this->fr_user->addInterest(); // Adds user to the fr_users table if not there
      $this->auth_user->saveSubcategories($this->input->post('subcategory_id'));
      // $this->auth_user->searchAcceptance();
      $this->session->set_usermsg(2,'Success! Your job categories have been saved.');
      if( $this->input->post('redirect') == 'home' )
        redirect('home');
      else
        redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in to save your job categories.');
      redirect('users/login');
    }
  }

  /**
   * Sets a section of the freelancer profile. This is used in the AJAX call to set things on the profile page.
   *
   * @param $section : The section to be setting
   * @param $value : The value to be set; not used for title nor objective (about me); Default null.
   */
  function setFreelancerProfile($section, $value = null)
  {
    if($this->auth_user->loggedIn())
    {
      if (is_numeric($value))
      {
        switch ($section)
        {
          case 'primary_role':
            $this->db->update('users',array('role_id'=>$value),array('id'=>$this->auth_user->id));
            $this->auth_user->searchAcceptance();
          break;
          case 'availability':
            $value = round($value,2);
            $this->db->update('users',array('availability'=>$value),array('id'=>$this->auth_user->id));
            $this->auth_user->searchAcceptance();
          break;
          case 'hourly_rate':
            $value = round($value,2);
            $this->db->update('users',array('hourly_rate'=>$value),array('id'=>$this->auth_user->id));
            $this->auth_user->searchAcceptance();
          break;
          case 'english_proficiency':
            $this->db->update('users',array('english_lvl'=>$value),array('id'=>$this->auth_user->id));
            $this->auth_user->searchAcceptance();
          break;
        }
      }

      $title = $this->input->post('data');
      if( ($section == "title") and ( strlen($title) > 0) )
      {
        $this->db->update('users',array('title'=>$title),array('id'=>$this->auth_user->id));
      }

      $description = $this->input->post('data');
      if( ($section == "objective") and ( strlen($description) > 0) and ( strlen($description) <= 200) )
      {
        $this->db->update('users',array('description'=>$description),array('id'=>$this->auth_user->id));
        $this->auth_user->searchAcceptance();
      }
    }
  }

  function edit_skills($skillId = '')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('skill','skill',true);
      $data['view'] = 'users/skills';
      $data['skills'] = $this->skill->all();
      if ($skillId == '')
      {
        $data['page'] = 'profile-provider-skill-add';
        $data['view'] = 'users/profile-provider-skill-add';
      }
      else
      {
        $data['skillData'] = &$this->auth_user->getSkill($skillId);
        $data['page'] = 'profile-provider-skill-edit';
        $data['view'] = 'users/profile-provider-skill-edit';
      }

      $data['page_title'] = '';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/skills');
      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before editing your skills.');
      redirect('users/login');
    }
  }

  function processSkill()
  {
    if($this->auth_user->loggedIn())
    {
      $this->auth_user->saveSkill(
          $this->input->post('skill'),
          array(
            "experience"  => $this->input->post('experience'),
            "level"       => $this->input->post('level'),
            "last_used"   => $this->input->post('last_used'),
            "description" => $this->input->post('description')
            )
          );
      $this->auth_user->searchAcceptance();
      $data['data'] = true;
      $this->session->set_usermsg(2,'Success! Your skills have been saved.');
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before saving your skills.');
      redirect('users/login');
    }
  }

  function delete_skills($skill_id, $user_id = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
      if( isset($user_id) )
        $this->user->read($user_id);
      else
        $this->user = $this->auth_user;
      $this->load->model('skill','skill',true);
      $this->skill->read($skill_id);
      $this->user->deleteSkill($this->skill);
      $this->auth_user->searchAcceptance();
      $data['data'] = true;
      $this->session->set_usermsg(2,'You have successfully deleted your skill.');
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before deleting your skill.');
      redirect('users/login');
    }
  }

  function edit_employment($id = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('employment','employment',true);
      if( is_numeric($id) )
        $this->employment->read($id);
      $data['employment'] = $this->employment;
      $data['months'] = prepare_for_dropdown(months());
      $data['years'] = prepare_for_dropdown(years(1970));
      $data['page'] = 'profile-provider-employment-edit';
      $data['view'] = 'users/profile-provider-employment-edit';

      $data['page_title'] = '';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/employment');
      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before editing your employment history.');
      redirect('users/login');
    }
  }

  function processEmployment()
  {
    if($this->auth_user->loggedIn())
    {
      $this->load->model('employment','employment',true);
      $this->employment->populate($this->input);
      $error = false;
      $error = time_compare($this->employment->start_date, '>', date("Y-m-d")); // start_date can't happen after today
      if ( !$error and $this->employment->end_date != "(NULL)" ) // Not null; there is end date
      { // start_date can't be bigger than end_date, end_date can't be bigger than today
        if (time_compare($this->employment->start_date, '>', $this->employment->end_date) or time_compare($this->employment->end_date, '>', date("Y-m-d")))
        {
          $error = true;
        }
      } // if error is true, then something is wrong and we don't continue processing the data
      else
        unset($this->employment->end_date);
      if ($error)
      {
        $this->session->set_usermsg(4,'Your employment history failed to save; please make sure the time period entered is correct.');
      }
      else
      {
        $this->employment->user_id = $this->auth_user->id;
        $this->employment->save();
        $this->auth_user->searchAcceptance();
        $data['data'] = true;
        $this->session->set_usermsg(2,'Success! Your employment history has been saved.');
      }

      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before saving your employment history.');
      redirect('users/login');
    }
  }

  function delete_employment($employment_id)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('employment','employment',true);
      $this->employment->read($employment_id);
      $this->employment->delete();
      $this->auth_user->searchAcceptance();
      $data['data'] = true;
      $this->session->set_usermsg(2,'You have successfully deleted your employment history record.');
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before deleting your employment history record.');
      redirect('users/login');
    }
  }

  /**
   * Returns the current date.
   * Used for an AJAX call for date validation used on the employment and education sections in the profile.
   */
  function getDate()
  {
    $data['date'] = date("Y-m-d");
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response',$data);
  }

  function edit_education($id = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('education','education',true);
      if( is_numeric($id) )
        $this->education->read($id);
      $data['education'] = $this->education;
      $data['months'] = prepare_for_dropdown(months());
      $data['years'] = prepare_for_dropdown(years(1970));
      $data['page'] = 'profile-provider-education-edit';
      $data['view'] = 'users/profile-provider-education-edit';

      $data['page_title'] = '';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/employment');
      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before editing your education.');
      redirect('users/login');
    }
  }

  function processEducation()
  {
    if($this->auth_user->loggedIn())
    {
      $this->load->model('education','education',true);
      $this->education->populate($this->input);
      $error = false;
      $error = time_compare($this->education->start_date, '>', date("Y-m-d")); // start_date can't happen after today
      if ( $this->education->end_date != "(NULL)" ) // Not null; there is end date
      { // start_date can't be bigger than end_date
        if (time_compare($this->education->start_date, '>', $this->education->end_date) or time_compare($this->education->end_date, '>', date("Y-m-d")))
        {
          $error = true;
        }
      } // if error is true, then something is wrong and we don't continue processing the data
      else
        unset($this->education->end_date);
      if ($error)
      {
        $this->session->set_usermsg(4,'Your education history failed to save; please make sure the time period entered is correct.');
      }
      else
      {
        $this->education->user_id = $this->auth_user->id;
        $this->education->save();
        $this->auth_user->searchAcceptance();
        $data['data'] = true;
        $this->session->set_usermsg(2,'Success! Your education has been saved.');
      }
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before saving your education.');
      redirect('users/login');
    }
  }

  function delete_education($education_id)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('education','education',true);
      $this->education->read($education_id);
      $this->education->delete();
      $this->auth_user->searchAcceptance();
      $data['data'] = true;
      $this->session->set_usermsg(2,'You have successfully deleted your education record.');
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before deleting your education record.');
      redirect('users/login');
    }
  }

  function editPortfolioItem($id = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('portfolio','portfolio',true);
      if( is_numeric($id) ) $this->portfolio->read($id);
      $data['portfolio'] = $this->portfolio;

      $this->load->model('category','category',true);
      $data['categories'] = prepare_for_dropdown($this->category->all(1, false),'name','id');
      $data['categoryObject'] = $this->category;

      $data['months'] = prepare_for_dropdown(months());
      $data['years'] = prepare_for_dropdown(years(1970));
      $data['page'] = 'profile-provider-portfolio-edit';
      $data['view'] = 'users/profile-provider-portfolio-edit';

      $data['page_title'] = '';
      $data['page_description'] = '';
      $data['assets'] = get_assets('provider/portfolioItem');
      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before editing your portfolio.');
      redirect('users/login');
    }
  }

  function updatePortfolioItem()
  {
    if($this->auth_user->loggedIn())
    {
      $this->load->model('portfolio','portfolio',true);
      $this->portfolio->populate($this->input);
      $this->portfolio->user_id = $this->auth_user->id;
      $this->portfolio->save();
      if ($this->input->post('featured')) $this->portfolio->makeFeatured();

      if( $_FILES['image']['name'] != '' )
      {
        $config['upload_path'] = './application/tmp/';
        $config['max_size'] = '5120';
        $config['encrypt_name'] = TRUE;
        $config['allowed_types'] = '*';
        $this->load->library('upload',$config);
        if( !$this->upload->do_upload('image') )
          $errors = $this->upload->display_errors();
        else
        {
          $data = $this->upload->data();
          if( !$this->portfolio->saveImage($data) )
            $errors = 'Error uploading file. Please try again.';
        }
      }
      $data['data'] = true;
      $this->session->set_usermsg(2,'Success! Your portfolio has been saved.');
      redirect('freelancer-profile/'.$this->auth_user->user_name.'/portfolio');
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before saving your portfolio.');
      redirect('users/login');
    }
  }

  function deletePortfolioItem($id)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('portfolio','portfolio',true);
      $this->portfolio->read($id);
      $this->portfolio->delete();
      $data['data'] = true;
      $this->session->set_usermsg(2,'You have successfully deleted your portfolio item.');
      redirect('freelancer-profile/'.$this->auth_user->user_name.'/portfolio');
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before deleting your portfolio item.');
      redirect('users/login');
    }
  }

  function team($status = 'active')
  {
    if( $this->auth_user->isClient() )
    {
      $this->load->model('candidate','candidate',true);
      $data['members'] = $this->auth_user->team($status);
      $data['memberObject'] = $this->candidate;
      $data['page'] = $status;
      $data['view'] = 'users/team';
      $data['page_title'] = 'My Team';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/team');

      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as an employer before viewing your team.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  function profile($username = '', $page = 'overview', $profile_type = NULL)
  {
    if( !$username and !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9,'Please log in to access your profile.');
      redirect('users/login');
      return;
    }
    if (!$username) $username = $this->auth_user->user_name;
    if ($username === $this->auth_user->user_name)
    {
      $this->history->clear();
      $this->history->push($this->uri->uri_string());
    }
    if( $this->user->readFromUsername($username) )
    {
      if ($this->auth_user->id === $this->user->id)
        $data['edit'] = true;
      else
        $data['edit'] = false;

      $this->load->model('fr_user','fr_user',true);
      $this->load->model('dt_user','dt_user',true);
      $this->fr_user->read($this->user->id);
      $this->dt_user->read($this->user->id);
      $this->load->model('project','project',true);
      $this->load->model('job','job',true);
      $this->load->model('category', 'category', true);
      $this->load->model('rating','rating',true);

      if( isset($profile_type) )
      {
        $this->user->user_type_id = htw_user::$_USER_TYPES[$profile_type];
        $this->fr_user->user_type_id = htw_user::$_USER_TYPES[$profile_type];
        $this->dt_user->user_type_id = htw_user::$_USER_TYPES[$profile_type];
      }

      $data['user'] = $this->user;
      $data['fr_user'] = $this->fr_user;
      $data['dt_user'] = $this->dt_user;
      $data['roles'] = $this->getRoles();
      $data['countries'] = $this->getCountries();

      $this->load->model('assignment','assignment',true);
      $data['assignmentObject'] = $this->assignment;

      $this->load->model('projectwinner','projectwinner',true);
      $data['projectwinnerObject'] = $this->projectwinner;

      $data['projectObject'] = $this->project;
      $data['jobObject'] = $this->job;

      $data['activities'] = $this->user->getActivities($profile_type);

      $data['ratings'] = $this->user->getRatings($profile_type);

      // Providers (Freelancers, Contractors)
      if ($this->user->isProvider())
      {
        $this->load->model('portfolio','portfolio',true);
        $data['portfolioObject'] = $this->portfolio;

        if ($page == 'overview')
        {
          $this->load->model('category','category',true);
          $this->load->model('subcategory','subcategory',true);
          $this->load->model('skill','skill',true);
          $this->load->model('employment','employment',true);
          $this->load->model('education','education',true);

          // Passing models to the view
          $data['categoryObject'] = $this->category;
          $data['subcategoryObject'] = $this->subcategory;
          $data['skillObject'] = $this->skill;
          $data['employmentObject'] = $this->employment;
          $data['educationObject'] = $this->education;
          $data['assets'] = get_assets(($data['edit'])?'provider/profileEdit':'users/profile');
        }
        elseif ($page == 'portfolio')
        {
          $this->load->model('category','category',true);
          $data['categories'] = prepare_for_dropdown($this->category->all(1, false),'name','id');
          $data['portfolio'] = $this->portfolio->all($this->user->id);
          $data['assets'] = get_assets(($data['edit'])?'provider/portfolioEdit':'provider/portfolio');
        }
        else
        {
          $data['assets'] = get_assets(($data['edit'])?'provider/profileEdit':'users/profile');
        }

        // Describing the view
        $data['view'] = 'users/profile-provider-view';
        $data['view_tab'] = "users/profile-provider-$page";
      }
      // Employers
      else
      {
        $this->load->model('fr_user','fr_user',true);
        $this->fr_user->read($this->auth_user->id);
        $data['fr_user'] = $this->fr_user;
        
        $data['view'] = 'users/profile-employer';
        $data['view_tab'] = "users/profile-employer-$page";
        $data['assets'] = get_assets(($data['edit'])?'employer/profileEdit':'users/profile');
      }
      if( $this->auth_user->user_name && $this->auth_user->numberOfJobs('open', true)>0 )
      {
        $openJobs = $this->job->get($this->auth_user,'applicable',null,null,true); // includePrivate set to true
        $data['openJobs'] = prepare_for_dropdown($openJobs,'title','id');
        $data['openRestrictedJobs'] = $this->job->open_restricted($this->auth_user);

      }
      else $data['openJobs'] = array();

      $data['page'] = $page;
      $data['page_title'] = 'Profile of '.$this->user->user_name;

      $data['page_description'] = 'Browse '.$this->user->user_name.'\'s profile and view their logo design, website design, stationery design and other design entries.';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, this username does not exist.');
      redirect('home');
    }
  }

  public function browseCategories()
  {
    $this->load->model('category','category',true);
    $this->load->model('candidate','candidate',true);
    $this->load->model('subcategory','subcategory',true);
    $data['categories'] = $this->category->all(category::$_TYPES['category'], true);
    $data['contractors'] = array();
    $data['searching'] = false;
    $data['filter_parameters']['search'] = NULL;

    $data['categoryObject'] = $this->category;
    $data['subcategoryObject'] = $this->subcategory;
    $data['contractorObject'] = $this->fr_user;

    $data['assets'] = get_assets('users/browse');
    $data['view'] = 'users/browse-view';
    $data['view_tab'] = 'users/browse-provider-category';
    $data['page'] = 'provider-category';
    $data['page_title'] = 'Browse Contractors';
    $data['page_subtitle'] = ' ';
    $data['page_description'] = '';

    $this->load->view('includes/main',$data);
  }

  public function browse($type = NULL, $id = NULL, $page_number = 1, $ajax = NULL)
  {
    $this->load->helper('array');
    $data['filter_parameters']['search'] = NULL;
    if( $this->input->post('page_number') )
      $page_number = $this->input->post('page_number');
    // if there are post content, that means we are using the filters on the page
    if( isNull($id) )
      $id = array();

    // categories_all should override subcategories
    if( $this->input->post('subcategories') and !($this->input->post('categories_all')) )
    {
      $type = 'subcategories';
      foreach( $this->input->post('subcategories') as $subcategory_id )
        $id[] = $subcategory_id;
    }
    elseif( $this->input->post('categories') or $this->input->post('categories_all') )
    {
      $type = 'categories';
      if( $this->input->post('categories') )
      {
        foreach( $this->input->post('categories') as $category_id )
          $id[] = $category_id;
      }
    }

    $conditions = array();
    $subcategories = '';

    if( !is_array($id) )
      $id = array($id);
    switch( $type )
    {
      case 'categories':
        if( count($id) > 0 )
        {
          $id = $id[0];
          $data['filter_parameters']['categories'] = array($id);
          $conditions[] = '`categories`.`id` = '.$id;
        }
        $pagination['base_url'] = site_url('contractors/browse-by-category/categories/'.$id);
        break;
      case 'subcategories':
        $this->load->model('subcategory','subcategory',true);
        $this->subcategory->read(is_array($id)?$id[0]:$id);
        $data['filter_parameters']['categories'] = array($this->subcategory->category_id);
        $data['filter_parameters']['subcategories'] = $id;
        $conditions[] = '`categories`.`id` = '.$this->subcategory->category_id;
        //$conditions[] = '`subcategories`.`id` IN( '.toList($id).' )';
        $subcategories = $id;
        $pagination['base_url'] = site_url('contractors/browse-by-category/subcategories/'.$id[0]);
        break;
    }
    if( !isNull($this->input->post('search'),true) or $type == 'search' )
    {
      $keyword = $this->input->post('search');
      $data['filter_parameters']['search'] = $keyword;
      $conditions[] = '
      (
       users.title like \'%'.$keyword.'%\'
       OR users.user_name like \'%'.$keyword.'%\'
       OR ( users.first_name like \'%'.$keyword.'%\' AND users.show_name = 1 )
       OR ( users.last_name like \'%'.$keyword.'%\' AND users.show_name = 1 )
       OR skills.name like \'%'.$keyword.'%\'
      )';
    }
    if( $ratings = $this->input->post('rate') )
    {
      foreach( $ratings as $rating )
        $ratings_conditions[] = fr_user::optionValue('rate',$rating);
      $data['filter_parameters']['rate'] = $ratings;
      $conditions[] = '( '.implode(' OR ',$ratings_conditions).' )';
    }

    if( count( $conditions ) > 0 )
      $conditions = implode(' AND ',$conditions);

    $data['contractors'] = $this->fr_user->contractors( $conditions, $subcategories, $page_number );
    $data['contractorObject'] = $this->fr_user;

    $pagination['uri_segment'] = 5;
    $pagination['total_rows'] = ceil( $this->fr_user->numberOfContractors($conditions) / 20 );
    $pagination['per_page'] = 1;
    $pagination['cur_page'] = $page_number;
    $this->load->library('pagination',$pagination);
    $data['pagination'] = $this->pagination;

    if( count($data['contractors']) == 0 )
      $data['error'] = 'No contractors matched your search criteria.';

    if( $this->auth_user->numberOfJobs('open', true) > 0 or $this->auth_user->numberOfJobs('filled', true) > 0 )
    {
      $this->load->model('job','job',true);
      $openJobs = $this->job->get($this->auth_user,'applicable',null,null,true); // includePrivate set to true
      $data['openJobs'] = prepare_for_dropdown($openJobs,'title','id');
      $data['openRestrictedJobs'] = $this->job->open_restricted($this->auth_user);
    }

    $data['page_number'] = $page_number;

    $data['assets'] = get_assets('users/browse');
    $data['page_title'] = 'Browse Contractors';
    $data['page_subtitle'] = ' ';
    $data['page_description'] = '';
    $data['view'] = 'users/browse-view';
    $data['view_tab'] = 'users/browse-provider-list';
    $data['page'] = 'provider-category';
    $data['ajax'] = $ajax;

    if( $ajax )
      $this->load->view('users/browse-provider-list',$data);
    else
      $this->load->view('includes/main',$data);
  }


  public function searchContractors($keyword=NULL,$page=1)
  {
    $this->load->model('job','job',true);
    if( is_null($keyword) )
      $keyword = $this->input->post('keyword');
    $data['contractors'] = $this->fr_user->search( $keyword,$page );
    $data['contractorObject'] = $this->fr_user;
    $data['openings'] = prepare_for_dropdown( $this->job->get($this->auth_user,'applicable',null,null,true),'title','id' );

    $data['page_title'] = '';
    $data['page'] = 'Search contractors in '.$keyword;
    $data['keyword'] = $keyword;
    $data['page_description'] = '';
    $data['assets'] = get_assets('users/browse');
    $data['view'] = 'users/search';

    $pagination['base_url'] = site_url('contractors/search/'.$keyword);
    $pagination['uri_segment'] = 4;
    $pagination['total_rows'] = floor($this->fr_user->numberOfContractors($keyword,'search')/ 20 + 1);
    $pagination['per_page'] = 1;
    $this->load->library('pagination',$pagination);
    $data['pagination'] = $this->pagination;
    if( $this->fr_user->numberOfContractors($keyword,'search') == 0 )
      $data['error'] = 'No contractors matched your search keyword';

    $this->load->view('includes/main',$data);
  }

  public function invoice($id)
  {
    $this->load->model('payment','payment',true);
    $this->payment->read($id);
    if( $this->auth_user->owns($this->payment) )
    {
      $this->load->helper('pdf');
      $data['financial'] = $this->payment;
      if( $this->payment->is( payment::$_TYPES['design contest fee']) or $this->payment->is( 'idea contest fee' ) )
      {
        $this->project = $this->payment->source();
        $data['project'] = $this->project;
        $data['listing_fee'] = 0;
        $data['commission'] = 0;
        $data['features'] = array();
        $data['feature_fee'] = 0;
        $data['extension_fee'] = 0;
        $data['prize_amount'] = 0;
        $data['subtotal'] = 0;
        $data['total'] = 0;

        if( $this->project->start_date == $this->payment->date )
          $data['listing_fee'] = $this->project->adminFee();
        foreach( $this->project->prizes( false , true ) as $prize )
        {
          if( $prize->date == $this->payment->date )
          {
            $data['commission'] += $prize->amount * project::$_TOURNEY_PERCENT;
            $data['prize_amount'] += $prize->amount;
          }
        }
        $data['features'] = $this->project->features('paid',$this->payment->date);
        foreach( $data['features'] as $feature )
          $data['feature_fee'] += $feature['price'];
        if( $this->project->extended == $this->payment->date )
          $data['extension_fee'] = project::$_EXTENSION_FEE;
        $data['subtotal'] = $data['listing_fee'] + $data['commission'] + $data['feature_fee'] + $data['extension_fee'];
        $data['total'] = $data['subtotal'] + ( $data['subtotal'] * $this->project->taxRate() ) +$data['prize_amount'] - $data['commission'];
        $html = $this->load->view('users/designtourney-invoice', $data, true);
      }
      elseif( $this->payment->is( payment::$_TYPES['assignment']) or $this->payment->is( payment::$_TYPES['freelance final payment']) )
        $html = $this->load->view('users/freelance-invoice', $data, true);
      pdf_create($html,'invoice-'.$this->payment->id,true);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, you do not have access to this invoice.');
      redirect('financials');
    }
  }

  public function financials()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('notification','notification',true);
      $this->load->model('payment','payment',true);
      if( !$start_date = $this->input->post('start_date') )
      {
        $start_date = date('Y-m-d H:i:s',strtotime('-1 month 12:00 AM'));
        $end_date = date('Y-m-d H:i:s',now());
      }
      else
        $end_date = $this->input->post('end_date');

      $this->load->model('withdrawalmethod','withdrawalMethod',true);
      $withdrawal_methods = $this->auth_user->withdrawalMethods();
      foreach( $withdrawal_methods as &$method)
      {
        $method->name = withdrawalMethod::$_TYPES[$method->type]['name'];
      }
      unset($method);
      $data['withdrawal_methods'] = prepare_for_dropdown($withdrawal_methods,'name','type');
      $data['financials'] = $this->auth_user->financials($start_date,$end_date);
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;
      $data['financialObject'] = $this->payment;
      $data['page_title'] = 'Financials &raquo; Activities';
      $data['page_description'] = '';
      $data['page'] = 'activities';
      $data['assets'] = get_assets('users/financials');
      $data['view'] = 'users/financials';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before viewing your financial activities.');
      redirect('users/login');
    }
  }
  function paymentMethods()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('paymentmethod','paymentMethod',true);
      $this->load->model('country','country',true);
      $data['orderNumber'] = date('YmdHis');
      $data['paymentMethodObject'] = $this->paymentMethod;
      $data['methods'] = $this->auth_user->paymentMethods();

      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['countries'] = prepare_for_dropdown( $this->country->all(),'name','code' );
      $data['years'] = array();
      for( $i = 0; $i <= 10; $i++ )
      {
        $year = date('y') + $i;
        $data['years'][$year] = date('Y') + $i;
      }
      $data['page_title'] = 'Financials &raquo; Payment Methods';
      $data['page_description'] = '';
      $data['page'] = 'payments';
      $data['assets'] = get_assets('users/paymentMethods');
      $data['view'] = 'users/payment-methods';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before viewing your payment methods.');
      redirect('users/login');
    }
  }

  function savePaymentMethod()
  {
    if( $this->auth_user->loggedIn() )
    {
      $params = array();
      foreach( $_POST as $key => $value) $params[$key] = $this->input->post($key);
      $paymentMethod = $this->auth_user->addPaymentMethod($params);
      if ($paymentMethod)
      {
        $this->load->model('notification','notification',true);
        $this->notification->newPaymentMethod($paymentMethod);
        $this->session->set_usermsg(2,'Your payment method was saved. Please verify your payment by following these simple <a href="http://hiretheworld.zendesk.com/entries/504859-how-do-i-verify-my-payment-method" target="_blank">steps</a>.');
        redirect('financials/payments');
      }
      else
      {
        $this->session->set_usermsg(4,'Sorry, your card was not accepted. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
        redirect('financials/payments');
      }
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before saving your payment method.');
      redirect('users/login');
    }
  }

  function sendVerificationAmounts($id)
  {
    $this->load->model('paymentmethod','paymentMethod',true);
    $this->paymentMethod->read($id);
    if( $this->auth_user->owns($this->paymentMethod) )
    {
      $this->paymentMethod->setVerificationAmount();
      if( $this->paymentMethod->chargeProfile( $this->paymentMethod->verification_amount ) )
      {
        $this->paymentMethod->save();
        $this->load->model('notification','notification',true);
        $this->notification->verificationSent($this->paymentMethod);
        $this->session->set_usermsg(2,'Your verification withdrawal was successful. Please refer to the email that was sent to '.$this->auth_user->email_address.'. Check our <a href="http://hiretheworld.zendesk.com/entries/504859-how-do-i-verify-my-payment-method" target="_blank">help center</a> for instructions on how to proceed with verification.');
        redirect('financials/payments');
      }
      else
      {
        $this->session->set_usermsg(4,'We were unable to process your verification withdrawal. You may try again, or contact us by phone (1-888-771-9675) or email (support@hiretheworld.com).');
        redirect('financials/payments');
      }
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in first.');
      redirect('users/login');
    }
  }

  function verifyPaymentMethod()
  {
    $this->load->model('paymentmethod','paymentMethod',true);
    $this->paymentMethod->read($this->input->post('id'));
    if( $this->auth_user->owns($this->paymentMethod) )
    {
      if( $this->paymentMethod->verify($this->input->post('verification_amount')) )
      {
        $this->load->model('payment','payment',true);
        $this->payment->amount = $this->paymentMethod->verification_amount;
        $this->payment->source_id = $this->paymentMethod->id;
        $this->payment->date = $this->paymentMethod->date;
        $this->payment->type = payment::$_TYPES['payment method'];
        $this->payment->site = $this->config->item('sites')->hiretheworld;
        $this->payment->save();

        $this->load->model('notification','notification',true);
        $this->notification->paymentMethodVerified($this->paymentMethod);
        $this->session->set_usermsg(2,'Your payment method has been successfully verified.');
        $data['data'] = true;
      }
      else
      {
        // don't count blank tries
        if ($this->input->post('verification_amount'))
        {
          $this->paymentMethod->tried++;
          $this->paymentMethod->save();
        }
        $data['data'] = false;
      }
      $this->load->view('ajax-response',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in first.');
      redirect('users/login');
    }
  }

  function choosePrimaryPaymentMethod($id)
  {
    $this->load->model('paymentmethod','paymentMethod',true);
    $this->paymentMethod->read($id);
    if( $this->auth_user->owns($this->paymentMethod) )
    {
      $this->paymentMethod->markPrimary();
      $this->load->model('notification','notification',true);
      $this->notification->paymentMethodPrimary($this->paymentMethod);
      $this->session->set_usermsg(2,'Your primary payment method has been saved.');
      redirect('financials/payments');
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before choosing your primary payment method.');
      redirect('users/login');
    }
  }

  function deletePaymentMethod($id,$order_number)
  {
    $this->load->model('paymentmethod','paymentMethod',true);
    $this->paymentMethod->read($id);
    if( $this->auth_user->owns($this->paymentMethod) )
    {
      if( $this->paymentMethod->close() )
      {
        $this->load->model('notification','notification',true);
        $this->notification->paymentMethodRemoved($this->paymentMethod);
        $this->session->set_usermsg(2,'Your payment method has now been removed.');
        redirect('financials/payments');
      }
      else
      {
        $this->session->set_usermsg(4,'Sorry, we were unable to remove this payment method. Please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com ).');
        redirect('financials/payments');
      }
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before removing your payment method.');
      redirect('users/login');
    }
  }

  function withdrawalMethods()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('withdrawalmethod','withdrawalMethod',true);
      $data['withdrawalMethodObject'] = $this->withdrawalMethod;
      $data['methods'] = $this->auth_user->withdrawalMethods();
      $data['page_title'] = 'Financials &raquo; Withdrawal Methods';
      $data['page_description'] = '';
      $data['page'] = 'withdrawals';
      $data['withdrawal_methods'] = prepare_for_dropdown(withdrawalMethod::$_TYPES,'name','type');
      $data['types'] = withdrawalMethod::$_TYPES;
      $data['assets'] = get_assets('users/withdrawalMethods');
      $data['view'] = 'users/withdrawal-methods';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before viewing your withdrawal methods.');
      redirect('users/login');
    }
  }

  function withdrawalMethodForm($typeId)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('withdrawalmethod','withdrawalMethod',true);
      $data['type'] = withdrawalMethod::$_TYPES[$typeId];
      $this->load->view('users/withdrawal-method-form',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in first.');
      redirect('users/login');
    }
  }

  function saveWithdrawalMethods()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('withdrawalmethod','withdrawalMethod',true);
      $this->withdrawalMethod->populate($this->input);
      $this->withdrawalMethod->user_id = $this->auth_user->id;
      $this->withdrawalMethod->date = date('Y-m-d H:i:s');
      $this->withdrawalMethod->save();

      $this->load->model('notification','notification',true);
      $this->notification->withdrawalMethodAdded($this->withdrawalMethod);
      $this->session->set_usermsg(2,'Your withdrawal method has been saved.');
      redirect('financials/withdrawals');
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before saving your withdrawal method.');
      redirect('users/login');
    }
  }

  function withdrawMoney()
  {
    if( $this->auth_user->loggedIn() )
    {
      if( $this->auth_user->balance(NULL,true) >= $this->input->post('amount') )
      {
        $this->load->model('withdrawal','withdrawal',true);
        $this->load->model('payment','payment',true);

        $this->withdrawal->populate($this->input);
        $this->withdrawal->amount = $this->withdrawal->amount - $this->withdrawal->method()->fee();
        $this->withdrawal->user_id = $this->auth_user->id;
        $this->withdrawal->date = date('Y-m-d H:i:s');
        $this->withdrawal->status = withdrawal::$_STATUS['Requested'];
        $this->withdrawal->save();

        $this->payment->populate($this->input);
        $this->payment->date = $this->withdrawal->date;
        $this->payment->source_id = $this->withdrawal->id;
        $this->payment->type = payment::$_TYPES['withdrawal'];
        $this->payment->site = payment::$_SITES['hiretheworld'];
        $this->payment->save();

        $this->load->model('notification','notification',true);
        $this->notification->withdrawRequested($this->withdrawal);
        $this->session->set_usermsg(2,'Your withdrawal request has been successfully submitted.');
        redirect('financials');
      }
      else
      {
        $this->session->set_usermsg(4,'Sorry, you cannot request a withdrawal amount that is more than your balance.');
        redirect('financials');
      }
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before requesting a withdrawal.');
      redirect('users/login');
    }
  }

  function deleteWithdrawalMethod($id)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('withdrawalMethod','withdrawalMethod',true);
      $this->withdrawalMethod->read($id);
      $this->withdrawalMethod->deleted = 1;
      $this->withdrawalMethod->save();

      $this->load->model('notification','notification',true);
      $this->notification->withdrawalMethodRemoved($this->withdrawalMethod);
      $this->session->set_usermsg(2,'Your withdrawal method has been removed.');
      redirect($this->history->pop());
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before removing your withdrawal method.');
      redirect('users/login');
    }
  }

  function forgot()
  {
    $data['view'] = 'users/forgot';
    $data['assets'] = get_assets('users/forgot');
    $data['page_title'] = 'Forgot Password';
    $data['page_description'] = '';
    $this->load->view('includes/main',$data);
  }

  function reset()
  {
    $user = $this->user->get( array('email_address'=>$this->input->post('email_address')) );
    if(count($user) > 0)
    {
      $user = $user[0];
      $this->user->read( $user->id );
      $this->user->_password = rand(100,1000);
      $this->user->password = md5($this->user->_password);
      $this->user->confirmed = 1;
      $this->user->save();
      $this->load->model('notification','notification',true);
      $this->notification->passwordReset($this->user);
      $this->session->set_usermsg(2,'You have successfully reset your password. A notification email with the new password has been sent to your email.');
      redirect('users/login');
    }
  }

  function updateEmail()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->auth_user->email_address = $this->input->post('email_address');
      $this->auth_user->confirmed = 0;
      $this->auth_user->save();
      $this->load->helper('email');
      $data['user'] = $this->auth_user;
      $data['subject'] = 'HiretheWorld Confirmation Email';
      $data['view'] = 'emails/confirmation';
      sendEmail($data);

      $this->session->set_usermsg(2,'A confirmation email was sent to '.$this->auth_user->email_address.'.');
      redirect('home');
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before updating your email.');
      redirect('users/login');
    }
  }

  /**********************************************************
    AJAX SUPPORT
   ***********************************************************/
  function newMessages()
  {
    echo $this->auth_user->newMessages();
  }

  function newNotifications()
  {
    echo $this->auth_user->newNotifications();
  }

  /**********************************************************
    PRIVATE FUNCTIONS
   ***********************************************************/
  private function getCategories()
  {
    $this->load->model('category','category',true);
    $temp = array('Select One'=>'');
    foreach( $this->category->all() as $category )
      $temp[$category->name] = $category->id;
    return $temp;
  }

  private function getRoles()
  {
    $this->load->model('role','role',true);
    $temp = array(''=>'Select One');
    foreach( $this->role->all() as $role)
      $temp[$role->id] = $role->name;
    return $temp;
  }

  /**
   * getCountries:
   *    performs a query of the db to get all countries, then puts
   *    them in a value=>label format for the dropdown function
   *    in the view page.
   */
  private function getCountries()
  {
    $this->load->model('country','country','true');
    $countries = $this->country->all('object',array('name'=>'ASC'));
    $temp[''] = 'Select One';

    foreach($countries as $country)
      $temp[$country->id] = $country->name;

    return $temp;
  }
}
?>
=======
<?
class Users extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper( array('form','date','s3_auth') );
    $this->load->library('form_validation');
    $this->load->model('htw_user','user',true);
  }

  function index()
  {
    $this->login();
  }

  /*
   * All:
   * Get a list of designers and organizations
   * that have registered, grouped by confirmation status.
   */
  function all()
  {
  }

  function toggleName()
  {
    if( $this->auth_user->show_name )
      $this->auth_user->show_name = 0;
    else
      $this->auth_user->show_name = 1;
    $this->auth_user->save();
    redirect($this->history->pop());
  }

  /**
   * wrapper for the function in the model
   *
   * @param mixed $type
   * @access public
   * @return void
   */
  function setType( $type )
  {
    if (isset($_SERVER['HTTP_REFERER']))
      $this->history->push($_SERVER['HTTP_REFERER']);
    $type = ucfirst($type);
    $this->auth_user->setType($type);
    redirect();
  }

  /*
   * Register:
   * is passed a string user_type_id designer or client,
   * it is then turned into an integer and passed to the form page.
   */
  function register()
  {
    // sanity check: the register page should not be shown if the user is already logged in
    if ($this->auth_user->loggedIn())
    {
      redirect('home');
      return;
    }
    $data['user_name'] = '';
    $data['email_address'] = '';
    $this->load->library('facebook');
    $this->load->library('tweet');

    if( $this->input->get('facebook_logout') )
    {
      $this->session->set_usermsg(2,'You have successfully disconnected your Facebook account from your HiretheWorld account.');
      $this->facebook->logout();
    }
    if( $this->input->get('twitter_logout') )
    {
      $this->session->set_usermsg(2,'You have successfully disconnected your Twitter account from your HiretheWorld account.');
      $this->tweet->logout();
    }

    if( $this->facebook->logged_in() )
    {
      $data['user_name'] = $this->facebook->user()->username;
      $data['email_address'] = $this->facebook->user()->email;
    }
    elseif( $this->tweet->logged_in() )
    {
      $data['user_name'] = $this->tweet->user()->screen_name;
    }
    $data['selected_user_type'] = false;
    $data['hide_user_type'] = false;
    $data['selected_product'] = '';

    //$this->history->push('home');

    if ($this->input->get('register_action') == 'start-a-contest')
    {
      $this->history->push('designtourney/projects/new');
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Client'];
      $data['hide_user_type'] = true;
    }
    elseif ($this->input->get('register_action') == 'post-a-job')
    {
      $this->history->push('freelance/jobs/create');
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Client'];
      $data['hide_user_type'] = true;
    }
    elseif ($this->input->get('register_action') == 'find-work')
    {
      $this->history->push('freelance/jobs/browse-by-category');
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Provider'];
      $data['hide_user_type'] = true;
    }
    elseif ($this->input->get('register_action') == 'start-an-idea-contest')
    {
      $this->history->push('idea-contests/projects/new');
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Client'];
      $data['hide_user_type'] = true;
    }
    elseif ($this->input->get('register_action') == 'register-as-freelancer')
    {
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Provider'];
      $data['hide_user_type'] = true;
    }

    if( $this->input->get('video_contest') )
    {
      $data['selected_user_type'] = htw_user::$_USER_TYPES['Provider'];
      $data['selected_product'] = 'video';
    }

    if( $data['selected_user_type'] )
      $this->session->set_userdata('selected_user_type',$data['selected_user_type']); 
    elseif( $this->session->userdata('selected_user_type') )
      $data['selected_user_type'] = $this->session->userdata('selected_user_type');

    $data['view'] = 'users/register';
    $data['assets'] = get_assets('users/register');
    $data['page_title'] = 'Register &raquo; Users';
    $data['page_description'] = 'Register at HiretheWorld to hire contractors from around the world or make money as a contractor';
    $data['page'] = 'register';
    $this->load->view('includes/main',$data);
  }

  /*
   * Add:
   * runs the validation on the form inputs. If it passes, save the user in the
   * database, and send out confirmation email.
   * If validation fails, retrieve the user type from the submitted data and render
   * the registration page again.
   */
  function add()
  {
    $this->load->library('facebook');
    $this->load->library('tweet');
    //echo $this->user->defaultNotifications();exit;
    // load mailchimp api -- we'll need it whether or not the user is subscribing
    $this->load->library('MCAPI');
    $listID = htw_user::$_MAILING_LIST_ID['htw'];
    $emailAddr = $this->input->post('email_address');

    if ( $this->input->post('newsletter') )
    {

      //adds the newsletter notification (55) if the user wants them
      $this->user->notifications = '55|';
      $mergevars = array ('SOURCELOC'=>'HTW', 'HTWUSER'=>'1');
      $subscribed = $this->mcapi->listsForEmail( $this->input->post('email_address') );
      if ( empty( $subscribed ) )
      {
        //set up notification and subscribe the user to our $listID list (from mailchimp account)
        $this->mcapi->listSubscribe($listID, $emailAddr, $mergevars, 'html', false);
      }
      else
      {
        //update the current email address to have the "HTWUSER" field filled
        $this->mcapi->listUpdateMember( $listID, $emailAddr, array ('HTWUSER' => '1') );
      }
    }        
    else
    {
      $subscribed = $this->mcapi->listsForEmail( $this->input->post('email_address') );
      if ( !empty( $subscribed ) )
        $this->mcapi->listUnsubscribe( $listID, $emailAddr );
    }
    // disallow user_type_id = 3 during registration
    $this->form_validation->set_rules('user_type_id', 'User Type', 'in[1,2]');

    if (!$this->form_validation->run())
    {
      // we should log this?
      $this->session->set_usermsg(4,'You have supplied an invalid user type.');
      redirect('users/register');
      return;
    }

    $this->user->populate($this->input);
    foreach( htw_user::$_AVATAR_TYPES as $key => $value )
    {
      if( strtolower($key) == 'gravatar.com')
        $this->user->avatar_type = $value;
    }
    $this->user->registration_date = date('Y-m-j');
    $this->user->password = md5( $this->input->post('password') );
    $this->user->last_active = date('Y-m-d H:i:s');

    if( $this->user->save() )
    {
      $this->user->notifications .= $this->user->defaultNotifications();
      $this->user->saveNotifications();

      $this->session->set_userdata('auth_user_id',$this->user->id);

      $this->user->setType( $this->input->post('user_type_id',TRUE) );
      if( $this->tweet->logged_in() )
      {
        $this->user->saveToken( $this->tweet->oauth_token(),'twitter_oauth' );
        $this->user->saveToken( $this->tweet->oauth_secret(),'twitter_secret' );
      }
      if( $this->facebook->logged_in() )
        $this->user->saveToken( $this->facebook->access_token(),'facebook' );

      $this->load->helper('email');
      $data['user'] = $this->user;
      $data['subject'] = 'HiretheWorld Confirmation Email';
      $data['view'] = 'emails/confirmation';
      sendEmail($data);

      // If a campaign cookie is found then make sure it's not expired. If the campaign is
      // still valid then associate the user with the campaign, and send out any related
      // emails if they exits.
      if( $this->input->cookie('campaign') and $campaign = pre_ci_decode_decrypt_object( $this->input->cookie('campaign') ) )
      {
        $this->load->model('campaign','campaign',true);
        $this->campaign->readByCode($campaign->code);
        if( $this->campaign->exists() and !$this->campaign->expired() )
        {
          $this->campaign->addUser($this->user);
          if( $this->campaign->hasEmail() )
          {
            $data['user'] = $this->user;
            $data['subject'] = $this->campaign->email_subject;
            $data['view'] = campaign::$_EMAIL_FOLDER.$this->campaign->email_file;
            if( isset( $this->campaign->email_attachment ) )
            {
              $this->load->library('s3');
              $attachment = $this->s3->getObject($this->campaign->email_attachment,'static');
              $attachment_name = time().'-'.$this->campaign->email_attachment; 
              file_put_contents('./application/tmp/'.$attachment_name,$attachment);
              $data['attachment'] = './application/tmp/'.$attachment_name;
            }
            sendEmail($data);
            if( isset( $this->campaign->email_attachment ) )
              unlink('./application/tmp/'.$attachment_name);
          }
        }

        //unset the cookie, because they've already been saved into the database now
        $cookie = array('name'=>'campaign','value'=>$ci->campaign->id,'expire'=>'');
        $this->input->set_cookie($cookie);
      }
      redirect();
    }

  }

  function changePassword()
  {
    if( $this->auth_user->loggedIn() )
    {
      $data['view'] = 'users/password';
      $data['assets'] = get_assets('users/changePassword');
      $data['page_title'] = 'Change Your Password';
      $data['page_description'] = '';
      $data['page'] = 'overview';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before changing your password.');
      redirect('users/login');
    }
  }

  function updatePassword()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->auth_user->password = md5($this->input->post('new_password'));
      $this->auth_user->save();
      $this->session->set_usermsg(2,'Success! You have changed your password.');
      $this->load->model('notification','notification',true);
      $this->notification->passwordChange($this->auth_user, $this->input->post('new_password'));
      redirect('profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before changing your password.');
      redirect('users/login');
    }
  }

  function changeAvatar()
  {
    if( $this->auth_user->loggedIn() )
    {
      $data['view'] = 'users/avatar';
      $data['assets'] = get_assets('users/changeAvatar');
      $data['page_title'] = 'Change Your Avatar';
      $data['page_description'] = '';
      $data['page'] = 'overview';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before changing your avatar.');
      redirect('users/login');
    }
  }

  function updateAvatar()
  {
    if( $this->auth_user->loggedIn() )
    {
      if( trim($_FILES['image']['name']) != '' )
      {
        $this->load->library('upload');
        $config['upload_path'] = './application/tmp/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['encrypt_name'] = TRUE;

        $this->upload->initialize($config) ;
        if( $this->upload->do_upload('image') )
        {
          $data = $this->upload->data();
          $this->auth_user->avatar_type = htw_user::$_AVATAR_TYPES['Hiretheworld'];
          $this->auth_user->createAvatar($data['full_path']);
          $this->auth_user->save();
        }
        else
        {
          $this->session->set_usermsg(4,$this->upload->display_errors('',''));
          redirect('profile/'.$this->auth_user->user_name);
        }
      }
      else
      {
        $this->auth_user->avatar_type = htw_user::$_AVATAR_TYPES['Gravatar.com'];
        $this->auth_user->save();
      }
      $this->session->set_usermsg(2,'You have successfully changed your avatar!');
      redirect('profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before changing your avatar.');
      redirect('users/login');
    }
  }

  /*
   * Activate:
   * activates the username, and displays the confirmation page.
   * If activation is not successful, display error message.
   *
   * @todo shouldn't it be checking if activate() is successful?
   */
  function activate($info)
  {
    $this->auth_user->activate($info);
    $this->session->set_flashdata('confirmed',$this->auth_user->confirmed);

    $this->session->set_userdata('auth_user_id',$this->auth_user->id);

    $project_id = $this->auth_user->last_project;
    $site_id = $this->auth_user->last_project_site;

    if( $this->auth_user->hasCompleted('contact') and $this->auth_user->isInterestedIn('freelance') )
    {
      $this->load->model('fr_user','fr_user',true);
      $this->fr_user->read( $this->auth_user->id );
      $this->fr_user->releaseIncompleteApplications();
    }

    if ($project_id) // user has participated as a client somewhere
    {
      if ($site_id == 2) // Design Contests
      {
        $this->session->set_usermsg(2,'Your email address has been confirmed. You may now proceed with your payment information.');
        $this->load->model('project','project',true);
        $this->project->read($project_id);
        $path = 'designtourney/project/' . url_title($this->project->name) . '/preview/' . $project_id;
        $this->history->push($path);
      }
      elseif ($site_id == 3) // Freelance Job Posting
      {
        $this->session->set_usermsg(2,'Your email address has been confirmed. Double check your job posting and publish it when you\'re ready!');
        $path = 'freelance/jobs/edit/'.$project_id;
        $this->history->push($path);
      }
      //$this->auth_user->saveLastProject(); // Clean up
    }
    else
    {
      $this->session->set_usermsg(2,'Congratulations! Your account has been successfully activated.');
    }

    redirect();
  }

  /*
   * Login:
   * displays the log in page.
   */
  function login($error = NULL)
  {
    // sanity check: the login page should not be shown if the user is already logged in
    if ($this->auth_user->loggedIn())
      redirect('home');
    if( $this->input->get('start-a-contest') )
      $this->session->set_userdata('start-a-contest',true);
    if ( $redirect = $this->input->get('redirect') )
    {
      $this->history->push($redirect);
    }
    $data['view'] = 'users/login';
    $data['assets'] = get_assets('users/login');
    $data['page_title'] = 'Login &raquo; Users';
    $data['page_description'] = '';
    $data['error'] = $error;
    $data['page'] = 'login';
    $this->load->view('includes/main',$data);
  }

  /*
   * Logout:
   * displays the log in page.
   */
  function logout()
  {
    $this->session->sess_destroy();
    $this->load->helper('cookie');
    delete_cookie('Vanilla');
    delete_cookie('Vanilla-Volatile');
    delete_cookie('VanillaSessionID');
    redirect('home');
  }

  /*
   * processLogin:
   * logs user in, sticks the user data in the session under
   * if login fails, it'll redirect to the login page.
   */
  function processLogin()
  {
    $user_name = $this->input->post('user_name');
    $password = $this->input->post('password');
    if( $this->auth_user->authenticate($user_name,$password) )
    {
      $prelogin_request_uri = $this->session->userdata('prelogin_request_uri');
      $this->session->unset_userdata('prelogin_request_uri');
      $this->session->set_userdata('auth_user_id',$this->auth_user->id);

      if ($prelogin_request_uri)
      {
        redirect($prelogin_request_uri);
        exit;
      }
      redirect();
      exit;
    }
    else
    {
      $this->login($this->auth_user->_login_error);
    }
  }

  function contactInformation($redirect = 'profile')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('role','role',true);
      $this->load->model('fr_user','fr_user',true);
      $this->load->model('vt_user','vt_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->vt_user->read($this->auth_user->id);
      $this->auth_user = $this->fr_user;

      $this->load->model('location','location',true);
      $data['locations'] = $this->location->all();
      $data['locationObject'] = $this->location;

      $data['countries'] = $this->getCountries();
      $data['roles'] = $this->getRoles();
      $data['user'] = $this->auth_user;
      $data['fr_user'] = $this->fr_user;
      $data['vt_user'] = $this->vt_user;
      $data['view'] = 'users/contact';
      $data['assets'] = get_assets('users/contactInformation');
      $data['page_title'] = 'Complete Your Personal Information';
      $data['page_description'] = '';
      $data['page'] = 'contact';
      if( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' )
      {
        $this->load->model('province','province',true);
        $data['provinces']  = $this->province->getByCountryCode($this->auth_user->address()->country()->code);
        $data['provinces'] = prepare_for_dropdown($data['provinces'],'name','code');
      }
      $data['redirect'] = $redirect;
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in or create an account before entering your personal information.');
      redirect('users/login');
    }
  }

  function processContact()
  {
    if( $this->auth_user->loggedIn() )
    {
      if ( $this->auth_user->prefers('55') )
      {
        //MailChimp
        $this->load->library('MCAPI');
        //Test List ID
        $listID = htw_user::$_MAILING_LIST_ID['htw'];
        $emailAddr = $this->input->post('email_addr');
        $mergevars = array('FNAME'=> $this->input->post('first_name'), 'LNAME'=> $this->input->post('last_name') );
        $this->mcapi->listUpdateMember($listID, $emailAddr, $mergevars, 'html', false);
      }
      if ( $this->input->post('id') ) // no input[name=id] should come through and mess around
      {
        $this->auth_user->set_usermsg(4, "Unexpected input parameter");
        redirect();
      }
      $this->load->model('address','address',true);
      $this->input->set_post('date', date('Y-m-d H:i:s'));
      $this->address->populate($this->input);
      if ( !$this->auth_user->owns($this->address) ) // guy manually puts in user_id
      {
        $this->auth_user->set_usermsg(4, "Unexpected input parameter");
        redirect();
      }

      $this->address->save();

      $this->auth_user->populate($this->input);
      $this->auth_user->save();
      $this->auth_user->searchAcceptance();

      if($this->auth_user->hasCompleted('registration'))
        $this->fr_user->releaseIncompleteApplications();

      if( $this->auth_user->isInterestedIn('video') )
      {
        $this->load->model('vt_user','vt_user',true);
        $this->load->model('organisation','organisation',true);
        $this->vt_user->read( $this->auth_user->id );
        $organisation_id = $this->input->post('organisation_id');

        if( $organisation_id == 'other' )
        {
          $this->organisation->name = $this->input->post('organisation');
          if( trim($this->organisation->name) !== '' )
          {
            $this->organisation->save();
            $this->organisation->id;
          }
        }
        elseif( is_numeric($organisation_id) )
          $this->organisation->read($organisation_id);

        if( $this->organisation->exists() )
        {
          $this->vt_user->saveOrganisation($this->organisation);
        }
      }
      $this->session->set_usermsg(2,'Your personal information has been saved.');

      redirect();
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in to save your personal information.');
      redirect('users/login');
    }
  }

  function editPreferences($redirect = 'profile')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('role','role',true);
      $this->load->model('fr_user','fr_user',true);
      $this->load->model('vt_user','vt_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->vt_user->read($this->auth_user->id);
      $this->auth_user = $this->fr_user;

      $this->load->model('location','location',true);
      $data['locations'] = $this->location->all();
      $data['locationObject'] = $this->location;

      $data['roles'] = $this->getRoles();
      $data['user'] = $this->auth_user;
      $data['fr_user'] = $this->fr_user;
      $data['vt_user'] = $this->vt_user;
      $data['view'] = 'users/preferences';
      $data['assets'] = get_assets('users/contactInformation');
      $data['page_title'] = 'Complete Your Preferences';
      $data['page_description'] = '';
      $data['page'] = 'contact';
      $data['redirect'] = $redirect;
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in or create an account before entering your preferences.');
      redirect('users/login');
    }
  }

  function processPreferences()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->auth_user->english_lvl = $this->input->post('english_lvl');
      if( $email_address = $this->input->post('email_address') )
        $this->auth_user->email_address = $email_address;
      $this->auth_user->populate($this->input);
      $this->auth_user->save();
      $this->auth_user->searchAcceptance();
      $this->session->set_usermsg(2,'Your preferences have been saved.');

      redirect();
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in to save your personal information.');
      redirect('users/login');
    }
  }

  function editCategories()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('category','category',true);
      $this->load->model('subcategory','subcategory',true);
      $this->load->model('fr_user','fr_user',true);
      $this->fr_user->read($this->auth_user->id);

      $this->auth_user = $this->fr_user;

      $data['categories'] = $this->category->all(category::$_TYPES['category'], false);
      $data['categoryObject'] = $this->category;
      $data['subcategoryObject'] = $this->subcategory;

      $data['page_title'] = 'Complete Your HiretheWorld profile';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/interests');
      $data['page'] = 'profile-provider-categories-edit';
      $data['view'] = 'users/profile-provider-categories-edit';

      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before selecting your job categories.');
      redirect('users/login');
    }
  }

  /*
   * Saves user's job categories
   *
   * @todo figure out what to do with categories for search
   */
  function processCategories()
  {
    if($this->auth_user->loggedIn())
    {
      $this->load->model('fr_user','fr_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->fr_user->id = $this->auth_user->id; // If they're not interested in freelance jobs, this adds them to the list

      $this->fr_user->populate($this->input);
      $this->fr_user->addInterest(); // Adds user to the fr_users table if not there
      $this->auth_user->saveSubcategories($this->input->post('subcategory_id'));
      // $this->auth_user->searchAcceptance();
      $this->session->set_usermsg(2,'Success! Your job categories have been saved.');
      if( $this->input->post('redirect') == 'home' )
        redirect('home');
      else
        redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in to save your job categories.');
      redirect('users/login');
    }
  }

  /**
   * Sets a section of the freelancer profile. This is used in the AJAX call to set things on the profile page.
   *
   * @param $section : The section to be setting
   * @param $value : The value to be set; not used for title nor objective (about me); Default null.
   */
  function setFreelancerProfile($section, $value = null)
  {
    if($this->auth_user->loggedIn())
    {
      if (is_numeric($value))
      {
        switch ($section)
        {
          case 'primary_role':
            $this->db->update('users',array('role_id'=>$value),array('id'=>$this->auth_user->id));
            $this->auth_user->searchAcceptance();
          break;
          case 'availability':
            $value = round($value,2);
            $this->db->update('users',array('availability'=>$value),array('id'=>$this->auth_user->id));
            $this->auth_user->searchAcceptance();
          break;
          case 'hourly_rate':
            $value = round($value,2);
            $this->db->update('users',array('hourly_rate'=>$value),array('id'=>$this->auth_user->id));
            $this->auth_user->searchAcceptance();
          break;
          case 'english_proficiency':
            $this->db->update('users',array('english_lvl'=>$value),array('id'=>$this->auth_user->id));
            $this->auth_user->searchAcceptance();
          break;
        }
      }

      $title = $this->input->post('data');
      if( ($section == "title") and ( strlen($title) > 0) )
      {
        $this->db->update('users',array('title'=>$title),array('id'=>$this->auth_user->id));
      }

      $description = $this->input->post('data');
      if( ($section == "objective") and ( strlen($description) > 0) and ( strlen($description) <= 200) )
      {
        $this->db->update('users',array('description'=>$description),array('id'=>$this->auth_user->id));
        $this->auth_user->searchAcceptance();
      }
    }
  }

  function edit_skills($skillId = '')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('skill','skill',true);
      $data['view'] = 'users/skills';
      $data['skills'] = $this->skill->all();
      if ($skillId == '')
      {
        $data['page'] = 'profile-provider-skill-add';
        $data['view'] = 'users/profile-provider-skill-add';
      }
      else
      {
        $data['skillData'] = &$this->auth_user->getSkill($skillId);
        $data['page'] = 'profile-provider-skill-edit';
        $data['view'] = 'users/profile-provider-skill-edit';
      }

      $data['page_title'] = '';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/skills');
      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before editing your skills.');
      redirect('users/login');
    }
  }

  function processSkill()
  {
    if($this->auth_user->loggedIn())
    {
      $this->auth_user->saveSkill(
          $this->input->post('skill'),
          array(
            "experience"  => $this->input->post('experience'),
            "level"       => $this->input->post('level'),
            "last_used"   => $this->input->post('last_used'),
            "description" => $this->input->post('description')
            )
          );
      $this->auth_user->searchAcceptance();
      $data['data'] = true;
      $this->session->set_usermsg(2,'Success! Your skills have been saved.');
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before saving your skills.');
      redirect('users/login');
    }
  }

  function delete_skills($skill_id, $user_id = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
      if( isset($user_id) )
        $this->user->read($user_id);
      else
        $this->user = $this->auth_user;
      $this->load->model('skill','skill',true);
      $this->skill->read($skill_id);
      $this->user->deleteSkill($this->skill);
      $this->auth_user->searchAcceptance();
      $data['data'] = true;
      $this->session->set_usermsg(2,'You have successfully deleted your skill.');
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before deleting your skill.');
      redirect('users/login');
    }
  }

  function edit_employment($id = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('employment','employment',true);
      if( is_numeric($id) )
        $this->employment->read($id);
      $data['employment'] = $this->employment;
      $data['months'] = prepare_for_dropdown(months());
      $data['years'] = prepare_for_dropdown(years(1970));
      $data['page'] = 'profile-provider-employment-edit';
      $data['view'] = 'users/profile-provider-employment-edit';

      $data['page_title'] = '';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/employment');
      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before editing your employment history.');
      redirect('users/login');
    }
  }

  function processEmployment()
  {
    if($this->auth_user->loggedIn())
    {
      $this->load->model('employment','employment',true);
      $this->employment->populate($this->input);
      $error = false;
      $error = time_compare($this->employment->start_date, '>', date("Y-m-d")); // start_date can't happen after today
      if ( !$error and $this->employment->end_date != "(NULL)" ) // Not null; there is end date
      { // start_date can't be bigger than end_date, end_date can't be bigger than today
        if (time_compare($this->employment->start_date, '>', $this->employment->end_date) or time_compare($this->employment->end_date, '>', date("Y-m-d")))
        {
          $error = true;
        }
      } // if error is true, then something is wrong and we don't continue processing the data
      else
        unset($this->employment->end_date);
      if ($error)
      {
        $this->session->set_usermsg(4,'Your employment history failed to save; please make sure the time period entered is correct.');
      }
      else
      {
        $this->employment->user_id = $this->auth_user->id;
        $this->employment->save();
        $this->auth_user->searchAcceptance();
        $data['data'] = true;
        $this->session->set_usermsg(2,'Success! Your employment history has been saved.');
      }

      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before saving your employment history.');
      redirect('users/login');
    }
  }

  function delete_employment($employment_id)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('employment','employment',true);
      $this->employment->read($employment_id);
      $this->employment->delete();
      $this->auth_user->searchAcceptance();
      $data['data'] = true;
      $this->session->set_usermsg(2,'You have successfully deleted your employment history record.');
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before deleting your employment history record.');
      redirect('users/login');
    }
  }

  /**
   * Returns the current date.
   * Used for an AJAX call for date validation used on the employment and education sections in the profile.
   */
  function getDate()
  {
    $data['date'] = date("Y-m-d");
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response',$data);
  }

  function edit_education($id = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('education','education',true);
      if( is_numeric($id) )
        $this->education->read($id);
      $data['education'] = $this->education;
      $data['months'] = prepare_for_dropdown(months());
      $data['years'] = prepare_for_dropdown(years(1970));
      $data['page'] = 'profile-provider-education-edit';
      $data['view'] = 'users/profile-provider-education-edit';

      $data['page_title'] = '';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/employment');
      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before editing your education.');
      redirect('users/login');
    }
  }

  function processEducation()
  {
    if($this->auth_user->loggedIn())
    {
      $this->load->model('education','education',true);
      $this->education->populate($this->input);
      $error = false;
      $error = time_compare($this->education->start_date, '>', date("Y-m-d")); // start_date can't happen after today
      if ( $this->education->end_date != "(NULL)" ) // Not null; there is end date
      { // start_date can't be bigger than end_date
        if (time_compare($this->education->start_date, '>', $this->education->end_date) or time_compare($this->education->end_date, '>', date("Y-m-d")))
        {
          $error = true;
        }
      } // if error is true, then something is wrong and we don't continue processing the data
      else
        unset($this->education->end_date);
      if ($error)
      {
        $this->session->set_usermsg(4,'Your education history failed to save; please make sure the time period entered is correct.');
      }
      else
      {
        $this->education->user_id = $this->auth_user->id;
        $this->education->save();
        $this->auth_user->searchAcceptance();
        $data['data'] = true;
        $this->session->set_usermsg(2,'Success! Your education has been saved.');
      }
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before saving your education.');
      redirect('users/login');
    }
  }

  function delete_education($education_id)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('education','education',true);
      $this->education->read($education_id);
      $this->education->delete();
      $this->auth_user->searchAcceptance();
      $data['data'] = true;
      $this->session->set_usermsg(2,'You have successfully deleted your education record.');
      redirect('freelancer-profile/'.$this->auth_user->user_name);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before deleting your education record.');
      redirect('users/login');
    }
  }

  function editPortfolioItem($id = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('portfolio','portfolio',true);
      if( is_numeric($id) ) $this->portfolio->read($id);
      $data['portfolio'] = $this->portfolio;

      $this->load->model('category','category',true);
      $data['categories'] = prepare_for_dropdown($this->category->all(1, false),'name','id');
      $data['categoryObject'] = $this->category;

      $data['months'] = prepare_for_dropdown(months());
      $data['years'] = prepare_for_dropdown(years(1970));
      $data['page'] = 'profile-provider-portfolio-edit';
      $data['view'] = 'users/profile-provider-portfolio-edit';

      $data['page_title'] = '';
      $data['page_description'] = '';
      $data['assets'] = get_assets('provider/portfolioItem');
      $this->load->view($data['view'],$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before editing your portfolio.');
      redirect('users/login');
    }
  }

  function updatePortfolioItem()
  {
    if($this->auth_user->loggedIn())
    {
      $this->load->model('portfolio','portfolio',true);
      $this->portfolio->populate($this->input);
      $this->portfolio->user_id = $this->auth_user->id;
      $this->portfolio->save();
      if ($this->input->post('featured')) $this->portfolio->makeFeatured();

      if( $_FILES['image']['name'] != '' )
      {
        $config['upload_path'] = './application/tmp/';
        $config['max_size'] = '5120';
        $config['encrypt_name'] = TRUE;
        $config['allowed_types'] = '*';
        $this->load->library('upload',$config);
        if( !$this->upload->do_upload('image') )
          $errors = $this->upload->display_errors();
        else
        {
          $data = $this->upload->data();
          if( !$this->portfolio->saveImage($data) )
            $errors = 'Error uploading file. Please try again.';
        }
      }
      $data['data'] = true;
      $this->session->set_usermsg(2,'Success! Your portfolio has been saved.');
      redirect('freelancer-profile/'.$this->auth_user->user_name.'/portfolio');
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before saving your portfolio.');
      redirect('users/login');
    }
  }

  function deletePortfolioItem($id)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('portfolio','portfolio',true);
      $this->portfolio->read($id);
      $this->portfolio->delete();
      $data['data'] = true;
      $this->session->set_usermsg(2,'You have successfully deleted your portfolio item.');
      redirect('freelancer-profile/'.$this->auth_user->user_name.'/portfolio');
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as a contractor before deleting your portfolio item.');
      redirect('users/login');
    }
  }

  function team($status = 'active')
  {
    if( $this->auth_user->isClient() )
    {
      $this->load->model('candidate','candidate',true);
      $data['members'] = $this->auth_user->team($status);
      $data['memberObject'] = $this->candidate;
      $data['page'] = $status;
      $data['view'] = 'users/team';
      $data['page_title'] = 'My Team';
      $data['page_description'] = '';
      $data['assets'] = get_assets('users/team');

      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Please log in as an employer before viewing your team.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  function profile($username = '', $page = 'overview', $profile_type = NULL)
  {
    if( !$username and !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9,'Please log in to access your profile.');
      redirect('users/login');
      return;
    }
    if (!$username) $username = $this->auth_user->user_name;
    if ($username === $this->auth_user->user_name)
    {
      $this->history->clear();
      $this->history->push($this->uri->uri_string());
    }
    if( $this->user->readFromUsername($username) )
    {
      if ($this->auth_user->id === $this->user->id)
        $data['edit'] = true;
      else
        $data['edit'] = false;

      $this->load->model('fr_user','fr_user',true);
      $this->load->model('dt_user','dt_user',true);
      $this->fr_user->read($this->user->id);
      $this->dt_user->read($this->user->id);
      $this->load->model('project','project',true);
      $this->load->model('job','job',true);
      $this->load->model('category', 'category', true);
      $this->load->model('rating','rating',true);

      if( isset($profile_type) )
      {
        $this->user->user_type_id = htw_user::$_USER_TYPES[$profile_type];
        $this->fr_user->user_type_id = htw_user::$_USER_TYPES[$profile_type];
        $this->dt_user->user_type_id = htw_user::$_USER_TYPES[$profile_type];
      }

      $data['user'] = $this->user;
      $data['fr_user'] = $this->fr_user;
      $data['dt_user'] = $this->dt_user;
      $data['roles'] = $this->getRoles();
      $data['countries'] = $this->getCountries();

      $this->load->model('assignment','assignment',true);
      $data['assignmentObject'] = $this->assignment;

      $this->load->model('projectwinner','projectwinner',true);
      $data['projectwinnerObject'] = $this->projectwinner;

      $data['projectObject'] = $this->project;
      $data['jobObject'] = $this->job;

      $data['activities'] = $this->user->getActivities($profile_type);

      $data['ratings'] = $this->user->getRatings($profile_type);

      // Providers (Freelancers, Contractors)
      if ($this->user->isProvider())
      {
        $this->load->model('portfolio','portfolio',true);
        $data['portfolioObject'] = $this->portfolio;

        if ($page == 'overview')
        {
          $this->load->model('category','category',true);
          $this->load->model('subcategory','subcategory',true);
          $this->load->model('skill','skill',true);
          $this->load->model('employment','employment',true);
          $this->load->model('education','education',true);

          // Passing models to the view
          $data['categoryObject'] = $this->category;
          $data['subcategoryObject'] = $this->subcategory;
          $data['skillObject'] = $this->skill;
          $data['employmentObject'] = $this->employment;
          $data['educationObject'] = $this->education;
          $data['assets'] = get_assets(($data['edit'])?'provider/profileEdit':'users/profile');
        }
        elseif ($page == 'portfolio')
        {
          $this->load->model('category','category',true);
          $data['categories'] = prepare_for_dropdown($this->category->all(1, false),'name','id');
          $data['portfolio'] = $this->portfolio->all($this->user->id);
          $data['assets'] = get_assets(($data['edit'])?'provider/portfolioEdit':'provider/portfolio');
        }
        else
        {
          $data['assets'] = get_assets(($data['edit'])?'provider/profileEdit':'users/profile');
        }

        // Describing the view
        $data['view'] = 'users/profile-provider-view';
        $data['view_tab'] = "users/profile-provider-$page";
      }
      // Employers
      else
      {
        $this->load->model('fr_user','fr_user',true);
        $this->fr_user->read($this->auth_user->id);
        $data['fr_user'] = $this->fr_user;
        
        $data['view'] = 'users/profile-employer';
        $data['view_tab'] = "users/profile-employer-$page";
        $data['assets'] = get_assets(($data['edit'])?'employer/profileEdit':'users/profile');
      }
      if( $this->auth_user->user_name && $this->auth_user->numberOfJobs('open', true)>0 )
      {
        $openJobs = $this->job->get($this->auth_user,'applicable',null,null,true); // includePrivate set to true
        $data['openJobs'] = prepare_for_dropdown($openJobs,'title','id');
        $data['openRestrictedJobs'] = $this->job->open_restricted($this->auth_user);

      }
      else $data['openJobs'] = array();

      $data['page'] = $page;
      $data['page_title'] = 'Profile of '.$this->user->user_name;

      $data['page_description'] = 'Browse '.$this->user->user_name.'\'s profile and view their logo design, website design, stationery design and other design entries.';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, this username does not exist.');
      redirect('home');
    }
  }

  public function browseCategories()
  {
    $this->load->model('category','category',true);
    $this->load->model('candidate','candidate',true);
    $this->load->model('subcategory','subcategory',true);
    $data['categories'] = $this->category->all(category::$_TYPES['category'], true);
    $data['contractors'] = array();
    $data['searching'] = false;
    $data['filter_parameters']['search'] = NULL;

    $data['categoryObject'] = $this->category;
    $data['subcategoryObject'] = $this->subcategory;
    $data['contractorObject'] = $this->fr_user;

    $data['assets'] = get_assets('users/browse');
    $data['view'] = 'users/browse-view';
    $data['view_tab'] = 'users/browse-provider-category';
    $data['page'] = 'provider-category';
    $data['page_title'] = 'Browse Contractors';
    $data['page_subtitle'] = ' ';
    $data['page_description'] = '';

    $this->load->view('includes/main',$data);
  }

  public function browse($type = NULL, $id = NULL, $page_number = 1, $ajax = NULL)
  {
    $this->load->helper('array');
    $data['filter_parameters']['search'] = NULL;
    if( $this->input->post('page_number') )
      $page_number = $this->input->post('page_number');
    // if there are post content, that means we are using the filters on the page
    if( isNull($id) )
      $id = array();

    // categories_all should override subcategories
    if( $this->input->post('subcategories') and !($this->input->post('categories_all')) )
    {
      $type = 'subcategories';
      foreach( $this->input->post('subcategories') as $subcategory_id )
        $id[] = $subcategory_id;
    }
    elseif( $this->input->post('categories') or $this->input->post('categories_all') )
    {
      $type = 'categories';
      if( $this->input->post('categories') )
      {
        foreach( $this->input->post('categories') as $category_id )
          $id[] = $category_id;
      }
    }

    $conditions = array();
    $subcategories = '';

    if( !is_array($id) )
      $id = array($id);
    switch( $type )
    {
      case 'categories':
        if( count($id) > 0 )
        {
          $id = $id[0];
          $data['filter_parameters']['categories'] = array($id);
          $conditions[] = '`categories`.`id` = '.$id;
        }
        $pagination['base_url'] = site_url('contractors/browse-by-category/categories/'.$id);
        break;
      case 'subcategories':
        $this->load->model('subcategory','subcategory',true);
        $this->subcategory->read(is_array($id)?$id[0]:$id);
        $data['filter_parameters']['categories'] = array($this->subcategory->category_id);
        $data['filter_parameters']['subcategories'] = $id;
        $conditions[] = '`categories`.`id` = '.$this->subcategory->category_id;
        //$conditions[] = '`subcategories`.`id` IN( '.toList($id).' )';
        $subcategories = $id;
        $pagination['base_url'] = site_url('contractors/browse-by-category/subcategories/'.$id[0]);
        break;
    }
    if( !isNull($this->input->post('search'),true) or $type == 'search' )
    {
      $keyword = $this->input->post('search');
      $data['filter_parameters']['search'] = $keyword;
      $conditions[] = '
      (
       users.title like \'%'.$keyword.'%\'
       OR users.user_name like \'%'.$keyword.'%\'
       OR ( users.first_name like \'%'.$keyword.'%\' AND users.show_name = 1 )
       OR ( users.last_name like \'%'.$keyword.'%\' AND users.show_name = 1 )
       OR skills.name like \'%'.$keyword.'%\'
      )';
    }
    if( $ratings = $this->input->post('rate') )
    {
      foreach( $ratings as $rating )
        $ratings_conditions[] = fr_user::optionValue('rate',$rating);
      $data['filter_parameters']['rate'] = $ratings;
      $conditions[] = '( '.implode(' OR ',$ratings_conditions).' )';
    }

    if( count( $conditions ) > 0 )
      $conditions = implode(' AND ',$conditions);

    $data['contractors'] = $this->fr_user->contractors( $conditions, $subcategories, $page_number );
    $data['contractorObject'] = $this->fr_user;

    $pagination['uri_segment'] = 5;
    $pagination['total_rows'] = ceil( $this->fr_user->numberOfContractors($conditions) / 20 );
    $pagination['per_page'] = 1;
    $pagination['cur_page'] = $page_number;
    $this->load->library('pagination',$pagination);
    $data['pagination'] = $this->pagination;

    if( count($data['contractors']) == 0 )
      $data['error'] = 'No contractors matched your search criteria.';

    if( $this->auth_user->numberOfJobs('open', true) > 0 )
    {
      $this->load->model('job','job',true);
      $openJobs = $this->job->get($this->auth_user,'applicable',null,null,true); // includePrivate set to true
      $data['openJobs'] = prepare_for_dropdown($openJobs,'title','id');
      $data['openRestrictedJobs'] = $this->job->open_restricted($this->auth_user);
    }

    $data['page_number'] = $page_number;

    $data['assets'] = get_assets('users/browse');
    $data['page_title'] = 'Browse Contractors';
    $data['page_subtitle'] = ' ';
    $data['page_description'] = '';
    $data['view'] = 'users/browse-view';
    $data['view_tab'] = 'users/browse-provider-list';
    $data['page'] = 'provider-category';
    $data['ajax'] = $ajax;

    if( $ajax )
      $this->load->view('users/browse-provider-list',$data);
    else
      $this->load->view('includes/main',$data);
  }


  public function searchContractors($keyword=NULL,$page=1)
  {
    $this->load->model('job','job',true);
    if( is_null($keyword) )
      $keyword = $this->input->post('keyword');
    $data['contractors'] = $this->fr_user->search( $keyword,$page );
    $data['contractorObject'] = $this->fr_user;
    $data['openings'] = prepare_for_dropdown( $this->job->get($this->auth_user,'applicable',null,null,true),'title','id' );

    $data['page_title'] = '';
    $data['page'] = 'Search contractors in '.$keyword;
    $data['keyword'] = $keyword;
    $data['page_description'] = '';
    $data['assets'] = get_assets('users/browse');
    $data['view'] = 'users/search';

    $pagination['base_url'] = site_url('contractors/search/'.$keyword);
    $pagination['uri_segment'] = 4;
    $pagination['total_rows'] = floor($this->fr_user->numberOfContractors($keyword,'search')/ 20 + 1);
    $pagination['per_page'] = 1;
    $this->load->library('pagination',$pagination);
    $data['pagination'] = $this->pagination;
    if( $this->fr_user->numberOfContractors($keyword,'search') == 0 )
      $data['error'] = 'No contractors matched your search keyword';

    $this->load->view('includes/main',$data);
  }

  public function invoice($id)
  {
    $this->load->model('payment','payment',true);
    $this->payment->read($id);
    if( $this->auth_user->owns($this->payment) )
    {
      $this->load->helper('pdf');
      $data['financial'] = $this->payment;
      if( $this->payment->is( payment::$_TYPES['design contest fee']) or $this->payment->is( 'idea contest fee' ) )
      {
        $this->project = $this->payment->source();
        $data['project'] = $this->project;
        $data['listing_fee'] = 0;
        $data['commission'] = 0;
        $data['features'] = array();
        $data['feature_fee'] = 0;
        $data['extension_fee'] = 0;
        $data['prize_amount'] = 0;
        $data['subtotal'] = 0;
        $data['total'] = 0;

        if( $this->project->start_date == $this->payment->date )
          $data['listing_fee'] = $this->project->adminFee();
        foreach( $this->project->prizes( false , true ) as $prize )
        {
          if( $prize->date == $this->payment->date )
          {
            $data['commission'] += $prize->amount * project::$_TOURNEY_PERCENT;
            $data['prize_amount'] += $prize->amount;
          }
        }
        $data['features'] = $this->project->features('paid',$this->payment->date);
        foreach( $data['features'] as $feature )
          $data['feature_fee'] += $feature['price'];
        if( $this->project->extended == $this->payment->date )
          $data['extension_fee'] = project::$_EXTENSION_FEE;
        $data['subtotal'] = $data['listing_fee'] + $data['commission'] + $data['feature_fee'] + $data['extension_fee'];
        $data['total'] = $data['subtotal'] + ( $data['subtotal'] * $this->project->taxRate() ) +$data['prize_amount'] - $data['commission'];
        $html = $this->load->view('users/designtourney-invoice', $data, true);
      }
      elseif( $this->payment->is( payment::$_TYPES['assignment']) or $this->payment->is( payment::$_TYPES['freelance final payment']) )
        $html = $this->load->view('users/freelance-invoice', $data, true);
      pdf_create($html,'invoice-'.$this->payment->id,true);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, you do not have access to this invoice.');
      redirect('financials');
    }
  }

  public function financials()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('notification','notification',true);
      $this->load->model('payment','payment',true);
      if( !$start_date = $this->input->post('start_date') )
      {
        $start_date = date('Y-m-d H:i:s',strtotime('-1 month 12:00 AM'));
        $end_date = date('Y-m-d H:i:s',now());
      }
      else
        $end_date = $this->input->post('end_date');

      $this->load->model('withdrawalmethod','withdrawalMethod',true);
      $withdrawal_methods = $this->auth_user->withdrawalMethods();
      foreach( $withdrawal_methods as &$method)
      {
        $method->name = withdrawalMethod::$_TYPES[$method->type]['name'];
      }
      unset($method);
      $data['withdrawal_methods'] = prepare_for_dropdown($withdrawal_methods,'name','type');
      $data['financials'] = $this->auth_user->financials($start_date,$end_date);
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;
      $data['financialObject'] = $this->payment;
      $data['page_title'] = 'Financials &raquo; Activities';
      $data['page_description'] = '';
      $data['page'] = 'activities';
      $data['assets'] = get_assets('users/financials');
      $data['view'] = 'users/financials';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before viewing your financial activities.');
      redirect('users/login');
    }
  }
  function paymentMethods()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('paymentmethod','paymentMethod',true);
      $this->load->model('country','country',true);
      $data['orderNumber'] = date('YmdHis');
      $data['paymentMethodObject'] = $this->paymentMethod;
      $data['methods'] = $this->auth_user->paymentMethods();

      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['countries'] = prepare_for_dropdown( $this->country->all(),'name','code' );
      $data['years'] = array();
      for( $i = 0; $i <= 10; $i++ )
      {
        $year = date('y') + $i;
        $data['years'][$year] = date('Y') + $i;
      }
      $data['page_title'] = 'Financials &raquo; Payment Methods';
      $data['page_description'] = '';
      $data['page'] = 'payments';
      $data['assets'] = get_assets('users/paymentMethods');
      $data['view'] = 'users/payment-methods';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before viewing your payment methods.');
      redirect('users/login');
    }
  }

  function savePaymentMethod()
  {
    if( $this->auth_user->loggedIn() )
    {
      $params = array();
      foreach( $_POST as $key => $value) $params[$key] = $this->input->post($key);
      $paymentMethod = $this->auth_user->addPaymentMethod($params);
      if ($paymentMethod)
      {
        $this->load->model('notification','notification',true);
        $this->notification->newPaymentMethod($paymentMethod);
        $this->session->set_usermsg(2,'Your payment method was saved. Please verify your payment by following these simple <a href="http://hiretheworld.zendesk.com/entries/504859-how-do-i-verify-my-payment-method" target="_blank">steps</a>.');
        redirect('financials/payments');
      }
      else
      {
        $this->session->set_usermsg(4,'Sorry, your card was not accepted. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
        redirect('financials/payments');
      }
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before saving your payment method.');
      redirect('users/login');
    }
  }

  function sendVerificationAmounts($id)
  {
    $this->load->model('paymentmethod','paymentMethod',true);
    $this->paymentMethod->read($id);
    if( $this->auth_user->owns($this->paymentMethod) )
    {
      $this->paymentMethod->setVerificationAmount();
      if( $this->paymentMethod->chargeProfile( $this->paymentMethod->verification_amount ) )
      {
        $this->paymentMethod->save();
        $this->load->model('notification','notification',true);
        $this->notification->verificationSent($this->paymentMethod);
        $this->session->set_usermsg(2,'Your verification withdrawal was successful. Please refer to the email that was sent to '.$this->auth_user->email_address.'. Check our <a href="http://hiretheworld.zendesk.com/entries/504859-how-do-i-verify-my-payment-method" target="_blank">help center</a> for instructions on how to proceed with verification.');
        redirect('financials/payments');
      }
      else
      {
        $this->session->set_usermsg(4,'We were unable to process your verification withdrawal. You may try again, or contact us by phone (1-888-771-9675) or email (support@hiretheworld.com).');
        redirect('financials/payments');
      }
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in first.');
      redirect('users/login');
    }
  }

  function verifyPaymentMethod()
  {
    $this->load->model('paymentmethod','paymentMethod',true);
    $this->paymentMethod->read($this->input->post('id'));
    if( $this->auth_user->owns($this->paymentMethod) )
    {
      if( $this->paymentMethod->verify($this->input->post('verification_amount')) )
      {
        $this->load->model('payment','payment',true);
        $this->payment->amount = $this->paymentMethod->verification_amount;
        $this->payment->source_id = $this->paymentMethod->id;
        $this->payment->date = $this->paymentMethod->date;
        $this->payment->type = payment::$_TYPES['payment method'];
        $this->payment->site = $this->config->item('sites')->hiretheworld;
        $this->payment->save();

        $this->load->model('notification','notification',true);
        $this->notification->paymentMethodVerified($this->paymentMethod);
        $this->session->set_usermsg(2,'Your payment method has been successfully verified.');
        $data['data'] = true;
      }
      else
      {
        // don't count blank tries
        if ($this->input->post('verification_amount'))
        {
          $this->paymentMethod->tried++;
          $this->paymentMethod->save();
        }
        $data['data'] = false;
      }
      $this->load->view('ajax-response',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in first.');
      redirect('users/login');
    }
  }

  function choosePrimaryPaymentMethod($id)
  {
    $this->load->model('paymentmethod','paymentMethod',true);
    $this->paymentMethod->read($id);
    if( $this->auth_user->owns($this->paymentMethod) )
    {
      $this->paymentMethod->markPrimary();
      $this->load->model('notification','notification',true);
      $this->notification->paymentMethodPrimary($this->paymentMethod);
      $this->session->set_usermsg(2,'Your primary payment method has been saved.');
      redirect('financials/payments');
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before choosing your primary payment method.');
      redirect('users/login');
    }
  }

  function deletePaymentMethod($id,$order_number)
  {
    $this->load->model('paymentmethod','paymentMethod',true);
    $this->paymentMethod->read($id);
    if( $this->auth_user->owns($this->paymentMethod) )
    {
      if( $this->paymentMethod->close() )
      {
        $this->load->model('notification','notification',true);
        $this->notification->paymentMethodRemoved($this->paymentMethod);
        $this->session->set_usermsg(2,'Your payment method has now been removed.');
        redirect('financials/payments');
      }
      else
      {
        $this->session->set_usermsg(4,'Sorry, we were unable to remove this payment method. Please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com ).');
        redirect('financials/payments');
      }
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before removing your payment method.');
      redirect('users/login');
    }
  }

  function withdrawalMethods()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('withdrawalmethod','withdrawalMethod',true);
      $data['withdrawalMethodObject'] = $this->withdrawalMethod;
      $data['methods'] = $this->auth_user->withdrawalMethods();
      $data['page_title'] = 'Financials &raquo; Withdrawal Methods';
      $data['page_description'] = '';
      $data['page'] = 'withdrawals';
      $data['withdrawal_methods'] = prepare_for_dropdown(withdrawalMethod::$_TYPES,'name','type');
      $data['types'] = withdrawalMethod::$_TYPES;
      $data['assets'] = get_assets('users/withdrawalMethods');
      $data['view'] = 'users/withdrawal-methods';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before viewing your withdrawal methods.');
      redirect('users/login');
    }
  }

  function withdrawalMethodForm($typeId)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('withdrawalmethod','withdrawalMethod',true);
      $data['type'] = withdrawalMethod::$_TYPES[$typeId];
      $this->load->view('users/withdrawal-method-form',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in first.');
      redirect('users/login');
    }
  }

  function saveWithdrawalMethods()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('withdrawalmethod','withdrawalMethod',true);
      $this->withdrawalMethod->populate($this->input);
      $this->withdrawalMethod->user_id = $this->auth_user->id;
      $this->withdrawalMethod->date = date('Y-m-d H:i:s');
      $this->withdrawalMethod->save();

      $this->load->model('notification','notification',true);
      $this->notification->withdrawalMethodAdded($this->withdrawalMethod);
      $this->session->set_usermsg(2,'Your withdrawal method has been saved.');
      redirect('financials/withdrawals');
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before saving your withdrawal method.');
      redirect('users/login');
    }
  }

  function withdrawMoney()
  {
    if( $this->auth_user->loggedIn() )
    {
      if( $this->auth_user->balance(NULL,true) >= $this->input->post('amount') )
      {
        $this->load->model('withdrawal','withdrawal',true);
        $this->load->model('payment','payment',true);

        $this->withdrawal->populate($this->input);
        $this->withdrawal->amount = $this->withdrawal->amount - $this->withdrawal->method()->fee();
        $this->withdrawal->user_id = $this->auth_user->id;
        $this->withdrawal->date = date('Y-m-d H:i:s');
        $this->withdrawal->status = withdrawal::$_STATUS['Requested'];
        $this->withdrawal->save();

        $this->payment->populate($this->input);
        $this->payment->date = $this->withdrawal->date;
        $this->payment->source_id = $this->withdrawal->id;
        $this->payment->type = payment::$_TYPES['withdrawal'];
        $this->payment->site = payment::$_SITES['hiretheworld'];
        $this->payment->save();

        $this->load->model('notification','notification',true);
        $this->notification->withdrawRequested($this->withdrawal);
        $this->session->set_usermsg(2,'Your withdrawal request has been successfully submitted.');
        redirect('financials');
      }
      else
      {
        $this->session->set_usermsg(4,'Sorry, you cannot request a withdrawal amount that is more than your balance.');
        redirect('financials');
      }
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before requesting a withdrawal.');
      redirect('users/login');
    }
  }

  function deleteWithdrawalMethod($id)
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('withdrawalMethod','withdrawalMethod',true);
      $this->withdrawalMethod->read($id);
      $this->withdrawalMethod->deleted = 1;
      $this->withdrawalMethod->save();

      $this->load->model('notification','notification',true);
      $this->notification->withdrawalMethodRemoved($this->withdrawalMethod);
      $this->session->set_usermsg(2,'Your withdrawal method has been removed.');
      redirect($this->history->pop());
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before removing your withdrawal method.');
      redirect('users/login');
    }
  }

  function forgot()
  {
    $data['view'] = 'users/forgot';
    $data['assets'] = get_assets('users/forgot');
    $data['page_title'] = 'Forgot Password';
    $data['page_description'] = '';
    $this->load->view('includes/main',$data);
  }

  function reset()
  {
    $user = $this->user->get( array('email_address'=>$this->input->post('email_address')) );
    if(count($user) > 0)
    {
      $user = $user[0];
      $this->user->read( $user->id );
      $this->user->_password = rand(100,1000);
      $this->user->password = md5($this->user->_password);
      $this->user->confirmed = 1;
      $this->user->save();
      $this->load->model('notification','notification',true);
      $this->notification->passwordReset($this->user);
      $this->session->set_usermsg(2,'You have successfully reset your password. A notification email with the new password has been sent to your email.');
      redirect('users/login');
    }
  }

  function updateEmail()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->auth_user->email_address = $this->input->post('email_address');
      $this->auth_user->confirmed = 0;
      $this->auth_user->save();
      $this->load->helper('email');
      $data['user'] = $this->auth_user;
      $data['subject'] = 'HiretheWorld Confirmation Email';
      $data['view'] = 'emails/confirmation';
      sendEmail($data);

      $this->session->set_usermsg(2,'A confirmation email was sent to '.$this->auth_user->email_address.'.');
      redirect('home');
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in before updating your email.');
      redirect('users/login');
    }
  }

  /**********************************************************
    AJAX SUPPORT
   ***********************************************************/
  function newMessages()
  {
    echo $this->auth_user->newMessages();
  }

  function newNotifications()
  {
    echo $this->auth_user->newNotifications();
  }

  /**********************************************************
    PRIVATE FUNCTIONS
   ***********************************************************/
  private function getCategories()
  {
    $this->load->model('category','category',true);
    $temp = array('Select One'=>'');
    foreach( $this->category->all() as $category )
      $temp[$category->name] = $category->id;
    return $temp;
  }

  private function getRoles()
  {
    $this->load->model('role','role',true);
    $temp = array(''=>'Select One');
    foreach( $this->role->all() as $role)
      $temp[$role->id] = $role->name;
    return $temp;
  }

  /**
   * getCountries:
   *    performs a query of the db to get all countries, then puts
   *    them in a value=>label format for the dropdown function
   *    in the view page.
   */
  private function getCountries()
  {
    $this->load->model('country','country','true');
    $countries = $this->country->all('object',array('name'=>'ASC'));
    $temp[''] = 'Select One';

    foreach($countries as $country)
      $temp[$country->id] = $country->name;

    return $temp;
  }
}
?>
>>>>>>> master
