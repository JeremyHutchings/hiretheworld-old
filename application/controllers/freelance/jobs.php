<?php if( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the job controller
 *
 * Manages freelance job postings. List functions in this controller are used for employer views
 *
 * @package Freelance
 * @subpackage jobs
 * @subpackage Posting
 */
class Jobs extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->helper( array('form', 's3_auth', 'email') );
    $this->load->library('form_validation');
    $this->load->model('job', 'job', true);
    $this->load->model('assignment', 'assignment', true);
    $this->load->model('UserFilter', 'UserFilter', true);
  }

  public function index()
  {
    $this->mine('active');
  }

  public function mine($tab = 'active')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->history->push('freelance/jobs/');

      $data['jobObject'] = $this->job;
      $data['assignmentObject'] = $this->assignment;
      $data['jobs'] = $this->job->get(
        array('owner_id' => $this->auth_user, 'status' => $tab, 'deleted' => 0),
        array('start_date' => 'DESC', 'publish_date' => 'DESC')
      );
      $data['view'] = 'jobs/list';
      $data['filter_tab'] = $tab;

      $data['page_title'] = 'My Job Postings';
      $data['page_description'] = '';
      $data['sidebar'] = '';
      $data['assets'] = get_assets('freelance/list');
      $data['assets']['category'] = 'my jobs';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
    }
  }

  public function view($id, $filter = 'description')
  {
    $this->job->read($id);

    if( $this->job->deleted and !$this->auth_user->isAdministrator() )
    {
      $this->session->set_usermsg(9, 'The job posting you are trying to access has been deleted.');
      redirect();
    }
    elseif( $this->auth_user->isAdministrator() or $this->job->isVisible() )
    {
      if( $this->job->has('sej') and !$this->auth_user->loggedIn() )
      {
        $this->session->set_usermsg(3, 'Please login to view this job posting.');
        redirect('users/login');
        exit;
      }
      // If the user is trying to view his own draft job posting - redirect him to the job editor page instead
      if( $this->auth_user->owns($this->job) and $this->job->is('draft') )
      {
        redirect('freelance/jobs/create/'.$this->job->id.'?step=1', true);
        return;
      }

      $this->load->model('file');
      $this->load->model('comment', 'comment', true);
      $data['job'] = $this->job;
      $data['fileObj'] = $this->file;

      $data['assets'] = get_assets('freelance/jobs/view');
      $data['view'] = 'jobs/view';
      $data['page'] = 'description';
      $data['page_title'] = $this->job->title;
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, you don\'t have permission to access this job posting.');
      redirect();
    }
  }

  public function applicants($id)
  {
    $this->job->read($id);

    if( $this->job->deleted and !$this->auth_user->isAdministrator() )
    {
      $this->session->set_usermsg(9, 'The job posting you are trying to access has been deleted.');
      redirect();
    }
    elseif( $this->auth_user->isAdministrator() or $this->auth_user->owns($this->job) )
    {
      // If the user is trying to view his own draft job posting - redirect him to the job editor page instead
      if( $this->auth_user->owns($this->job) and $this->job->is('draft') )
      {
        $this->view($id);
        return;
      }

      $this->load->model('file');
      $this->load->model('comment', 'comment', true);
      $this->load->model('candidate', 'application', true);
      $data['job'] = $this->job;
      $data['fileObj'] = $this->file;
      $data['commentObject'] = $this->comment;
      $data['application'] = $this->application;
      $data['deliveries'] = $this->durations();
      $data['candidates'] = $this->job->candidates('active');

      // View fileneme, assets and titles
      $data['assets'] = get_assets('freelance/jobs/applicants');
      $data['view'] = 'jobs/applicants';
      $data['page'] = 'applicants';
      $data['page_title'] = $this->job->title;
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this job\'s employer before viewing it.');
      $this->view($id);
    }
  }


  public function lists($id, $tab)
  {
    $this->job->read($id);

    if( $this->job->deleted and !$this->auth_user->isAdministrator() )
    {
      $this->session->set_usermsg(9, 'The job posting you are trying to access has been deleted.');
      redirect();
    }
    elseif( $this->auth_user->isAdministrator() or $this->auth_user->owns($this->job) )
    {
      // If the user is trying to view his own draft job posting - redirect him to the job editor page instead
      if( $this->auth_user->owns($this->job) and $this->job->is('draft') )
      {
        $this->view($id);
        return;
      }

      $this->load->model('candidate', 'application', true);
      $data['job'] = $this->job;
      $data['application'] = $this->application;
      if( $tab == 'invited')
        $data['candidates'] = $this->job->invitations();
      else
        $data['candidates'] = $this->job->candidates($tab);

      // View fileneme, assets and titles
      $data['assets'] = get_assets('freelance/jobs/applicants');
      $data['view'] = 'jobs/invitations';
      $data['page'] = $tab;
      $data['page_title'] = $this->job->title;
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this job\'s employer before viewing it.');
      $this->view($id);
    }
  }

  /**
   * create
   *
   * opens a new job posting form
   */
  function create( $id = null, $category_id = null)
  {
    $step = $this->input->get('step');
    $clear_cookie = $this->input->get('clear_old_job');

    // If the id is numeric, then we're ediding
    if( is_numeric( $id ) )
    {
      $this->job->read( $id );
      if( !$this->auth_user->owns($this->job) )
      {
        $this->session->set_usermsg(4, 'Please log in as this job\'s employer before editing it.');
        redirect('freelance/jobs/'.$this->job->id, true);
        return;
      }
    }

    // Retrieve cookie information, if you can find it
    $cookie = $this->input->cookie('htw_freelance_job');
    if( !$this->job->exists() and $cookie and $cookie_job = pre_ci_decode_decrypt_object( $cookie ) )
    {
      $this->job->read( $cookie_job->id );

      if( $this->job->deleted )
        $this->job->clear();

      // If there actually is a job that corresponds to their cookies, then display a message ...
      if( $this->job->exists() and !$step and !$clear_cookie )
      {
        $message = "<strong>We've saved the last project description you were working on. Would you like to continue editing it?</strong>";
        $buttons = json_encode
        (
          array
          (
            'no' => array('text' => 'No thanks!', 'onclick' => 'window.location="'.site_url('freelance/jobs/create/?clear_old_job=1', true).'"'),
            'yes' => array('text' => 'YES, that\'s awesome!', 'onclick' => 'window.location="'.site_url('freelance/jobs/create/?step='.$cookie_job->step, true).'"')
          )
        );
        $this->session->set_fallr('info', $message, $buttons);
      }
    }

    // If we're starting with no step get parameter, then assume it's the first step.
    // Also make sure the job object is blank. Also clear the job, if we're clearing
    // an old cookie, and set the expiry of the cookie to 0.
    if( $step === false or $clear_cookie )
    {
      $this->job->clear();
      $step = 1;
      if( $clear_cookie )
      {
        $job_cookie_name = 'htw_freelance_job';
        $job_cookie_expire = 0;
        $cookie_object->id = 0;
        $job_cookie = pre_ci_encode_encrypt_object( $cookie_object );
        $res = setcookie($job_cookie_name, $job_cookie, time() + $job_cookie_expire, '/');
        redirect('freelance/jobs/create');
      }
    }

    // Initialize the budget types and the features
    $this->job->initialize( $this->job->budget_type_id );

    // Calculate the user's existing credits, if user is logged in
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model_only('ledger');
      $balance_credit = Ledger::userBalance($this->auth_user->id);
      if ( $balance_credit <= 0 )
        $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.
    }
    else
      $balance_credit = 0;

    $total = $this->job->amount() - $balance_credit;

    // If we have to also charge for the deposit, then add it
    // to the amount
    $this->load->model('budget_types', 'budgetType', true);
    $this->budgetType->read( $this->job->budget_type_id );
    if( $this->budgetType->amount() > $this->job->adminFee() )
      $total += $this->budgetType->deposit;

    // If the total falls below zero, because we have too
    // many HTW credits, then just set the total to zero
    if( $total < 0 )
      $total = 0;

    $this->load->model('file');
    $this->load->model('budget_types');
    $this->load->model('paymentmethod');

    if ( is_null($category_id) and is_numeric($this->job->subcategory()->category_id) )
      $category_id = $this->job->subcategory()->category_id;

    $data['balance_credits'] = $balance_credit;
    $data['total'] = $total;
    $data['fileObj'] = $this->file;
    $data['paymentMethodObj'] = $this->paymentmethod;
    $data['budgetTypeObj'] = $this->budget_types;
    $data['step'] = $step;
    $data['heard_about_us'] = prepare_for_dropdown( htw_user::heardAboutSources(), 'name', 'id' );
    $data['categories'] = $this->categories();
    $data['category_id'] = $category_id;
    $data['durations'] = $this->durations();
    $data['workloads'] = $this->workloads();
    $data['skills'] = $this->skills();
    $data['job'] = $this->job;
    $data['job_types'] = $this->job_types();
    $this->load->model_only('paymentmethod');
    $data['months'] = prepare_for_dropdown(paymentmethod::$_MONTHS);
    $data['years'] = array();
    $data['years'][''] = 'Select One ...';
    for( $i = 0; $i <= 10; $i++ )
    {
      $year = date('y') + $i;
      $data['years'][$year] = date('Y') + $i;
    }

    $this->load->model_only('candidate');
    $this->load->model('country');
    $data['countries'] = prepare_for_dropdown( $this->country->all('object', array('name'=>'ASC')), 'name', 'code' );

    $data['duration_types'] = $this->durations();
    $data['workload_types'] = $this->workloads();
    $data['view'] = 'jobs/form';

    $data['assets'] = get_assets('freelance/jobs/create');
    $data['page_title'] ='Post a New Job' ;
    $data['page_description'] = '';

    // If we are on step 1, then put the
    // google conversion code in
    if( $step == 1 )
      $data['assets']['head_code'] .= self::getConversionCode('home-to-post-a-job');
    $this->load->view('includes/main', $data);
  }

  function edit($id)
  {
    $this->job->read($id);
    if( $this->auth_user->owns($this->job) )
      redirect('freelance/jobs/create/'.$this->job->id.'?step=1', true);
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this job\'s employer before editing it.');
      $this->view($id);
    }
  }

  /**
   * Reads the job by $id and displays the information after setting the
   * id, estimated start and end dates to null. Allows the job to be
   * duplicated.
   *
   * @param mixed $id id of job to be duplicated
   * @access public
   * @return void
   */
  function duplicate($id)
  {
    $this->job->read($id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->job->id = null;
      $this->job->estimated_end_date   = null;
      $this->job->estimated_start_date = null;
      $this->create(null);
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this job\'s employer before reposting it.');
      $this->view($id);
    }
  }

  function save()
  {
    // Running validation in order to strip ,'s and $'s from budget input
    $this->form_validation->set_rules('budget', 'Fixed Budget', 'parseMoney|clamp_range[5, 1000000]|abs');
    $this->form_validation->run();

    // Response is true by default
    $data['response'] = true;

    // Read from the cookie, if there is one
    if( $this->input->post('id') )
      $this->job->read($this->input->post('id'));
    else
    {
      $cookie = $this->input->cookie('htw_freelance_job');
      if( $cookie and $cookie_job = pre_ci_decode_decrypt_object( $cookie ) )
        $this->job->read( $cookie_job->id );
    }

    $this->job->populate( $this->input );

    if( $this->auth_user->loggedIn() and !$this->job->owner()->exists() )
      $this->job->owner_id = $this->auth_user->id;

    // Let's setup the features and budget types for this job
    $this->job->initialize();

    // If start date is set before current date, set to current date
    if( isset($this->job->estimated_start_date) )
    {
      $current_date = time();
      if(strtotime( $this->job->estimated_start_date ) < $current_date)
      {
        $this->job->estimated_start_date = date('Y-m-d', $current_date);
      }
    }

    //Values for these fields do not update as null when empty on save
    if ( $this->input->post('unit_name') == '')
    {
      $this->job->unit_name = '(null)';
    }

    // If the job doesn't exist yet, set the budget type
    // to basic

    if( !$this->job->exists() )
      $this->job->budget_type_id = $this->job->budgetType('basic')->id;

    // If we successfully save, then set the cookie
    if( $this->job->save() )
    {

      // If there are any skills in the post
      // then save them
      if( $this->input->post('skills') )
        $this->job->saveSkills($this->input->post('skills'));

      // setup the paid and the free features
      $paid_features = array();
      $free_features = array();

      // If the budget type is Highlighted, add the featured
      // and highlighted features by default to the free_features array
      $budgetType = $this->job->budgetType();
      if( $budgetType['name'] == 'Highlighted' )
      {
        foreach( $this->job->features('existing') as $feature )
        {
          if( $this->job->inBudgetType($feature, true) )
            $free_features[] = $feature['id'];
        }
      }

      // If we're past step 1, then
      // add sej, if it's already been selected
      if( $this->input->post('step') > 1 )
      {
        if( $this->job->has('sej') )
          $free_features[] = $this->job->feature('sej', true)->id;
      }

      // Save the features, if there are any in the post
      if( $this->input->post('feature') )
      {
        foreach( $this->job->features('existing') as $feature )
        {
          if( $this->input->post('feature') and in_array($feature['id'], $this->input->post('feature')) )
            $free_features[] = $feature['id'];
        }
        foreach( $this->job->features('not-existing') as $feature )
        {
          if( $this->input->post('feature') and in_array($feature['id'], $this->input->post('feature')) )
            $paid_features[] = $feature['id'];
        }
      }
      // If we're editing a job, let's just confirm the feature as it's being saved
      if( $this->job->published() )
        $this->job->saveFeatures( $paid_features, $free_features, date('Y-m-d H:i:s') );
      else
        $this->job->saveFeatures( $paid_features, $free_features );

      // Upload the file, if there is one, set the limit to 50MB
      if( !empty( $_FILES ) and !empty($_FILES['file_1']['name']) )
      {
        $this->load->model('file');
        $ret = $this->file->upload('file_1', $this->job, 'fjpf');
        if( $ret['success'] ) $data['file'] = $ret['file'];
        else $data['file_error'] = $ret['message'];
      }

      // Set up the cookie that gets stored
      // on the clients browser, if we're not editing the contest
      if( !$this->job->published() )
      {
        $job_cookie_name = 'htw_freelance_job';
        $job_cookie_expire = 5 * 365 * 24 * 60 * 60;
        $cookie_object->id = $this->job->id;
        $cookie_object->step = 1;
        $job_cookie = pre_ci_encode_encrypt_object( $cookie_object );
        $res = setcookie($job_cookie_name, $job_cookie, time() + $job_cookie_expire, '/');
      }

      // If the user is not logged in, then
      // stick a job_id in the session
      if( !$this->auth_user->loggedIn() )
        $this->session->set_userdata('job_id', $this->job->id);

      $data['response'] = true;

      // return the tax and the total for the job posting
      $tax = 0;

      if( $this->auth_user->loggedIn() and $this->auth_user->address()->exists() )
        $tax = $this->job->tax();
      elseif( $this->input->post('provinceCode') )
        $tax = $this->job->tax( null, $this->input->post('provinceCode') );

      if( $this->auth_user->loggedIn() )
      {
        //$balance_credit = $this->auth_user->balance(null, true, true);
        $this->load->model_only('ledger');
        $balance_credit = Ledger::userBalance($this->auth_user->id);

        if ( $balance_credit <= 0 )
          $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.
      }
      else
        $balance_credit = 0;

      $total = $this->job->adminFee() + $tax - $balance_credit;
      // Add teh deposit to the total, if we need to
      $this->load->model('budget_types', 'budgetType', true);
      $this->budgetType->read( $this->job->budget_type_id );
      if( $this->budgetType->amount() > $this->job->adminFee() )
        $total += $this->budgetType->deposit;

      // If total is less than zero, then just set it to zero
      if( $total < 0 )
        $total = 0;
      $data['job']['total'] = money( $total );
      $data['job']['tax'] = money( $tax );
      $data['user']['existing_credits'] = money( - $balance_credit );
    }


    // Return the data to the view
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  /**
   * [pay description]
   * @param  [type] $id [description]
   * @return [type]
   */
  public function pay($id)
  {
    $this->job->read( $id );

    // If an auth_user exists, then make sure to save the owner for that
    // project. Then clear the proejct_id in the session and also the cookie.
    if( $this->auth_user->loggedIn() )
    {
      if(!$this->job->owner()->exists())
        $this->job->owner_id = $this->auth_user->id;
      $this->job->save();
      $this->session->unset_userdata('job_id');
      $job_cookie_name = 'htw_freelance_job';
      $job_cookie_expire = 0;
      $cookie_object->id = 0;
      $job_cookie = pre_ci_encode_encrypt_object( $cookie_object );
      $res = setcookie($job_cookie_name, $job_cookie, time() + $job_cookie_expire, '/');
    }

    // deposit amount is used to determine how much to transfer into
    // the employer's default account
    $deposit_amount = 0;

    if( $this->auth_user->owns( $this->job ) )
    {
      $this->load->model( 'paymentmethod', 'paymentMethod', true );
      $this->load->model('budget_types', 'budgetType', true);
      $this->load->library('operation');

      $paymentReceived = false;

      $editing = $this->job->published();

      // If there exists a payment_method_id in the post,
      // let's try to read that payment method and use it
      // to pay
      if( is_numeric( $this->input->post('payment_method_id') ) )
      {
        $this->paymentMethod->read( $this->input->post('payment_method_id') );
      }

      // Payment method exists or do we need to create a new one
      if( !$this->paymentMethod->exists() )
      {
        $payment_info = $this->input->post();
      }
      else
      {
        $payment_info = $this->paymentMethod->id;
      }

      $payment_confidence = false;

      $date = date('Y-m-d H:i:s');

      if( !$this->job->published() )
      {
        // Post the new job
    
        $result = $this->operation->postNewJob($this->job, $payment_info);
        $payment_confidence = $result['confidence'];

        if( $result['status'] == true )
        {
          $this->job->publish_date = date('Y-m-d H:i:s');
          $this->job->status = job::$_STATUS['pending'];
          $this->job->save();

          if( $payment_confidence == false )
          {
            $this->session->set_usermsg(3, 'Your payment was received, but could not be verified. HiretheWorld staff are investigating the problem and may need to contact you to complete the verification process manually. Please ensure both the <a href="'. site_url('users/contactInformation'). '">email address and the phone number</a> listed in your profile are correct.');
          }

          $this->session->set_usermsg(2, 'Congratulations on posting a new job! Your job posting is currently being reviewed to ensure it meets our <a href="http://hiretheworld.zendesk.com/entries/20704772-the-job-moderation-process" target="HiretheWorld Help Centre">quality standards</a>. Once your job has been approved, it will appear on the <a href="'. site_url('browse/OPEN').'" target="_blank">Find Work</a> page. Should your job require any changes before being approved, we will contact you.');

          $this->session->add_event('Post Project', array('Category' => $this->job->subcategory()->category()->name, 'Subcategory' => $this->job->subcategory()->name, 'Job Type' => $this->job->type(), 'Amount' => $this->job->budget ) );
        }
        else
        {
          $this->session->set_usermsg(4, 'Sorry, your card was not accepted. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
          redirect('freelance/jobs/create/'.$this->job->id.'/?step=3', true);
          exit;
        }
      }
      else
      {
        $payment_confidence = true;
        $this->jobChangeNotification($this->job->id);
        $this->session->set_usermsg(2, 'Your changes have been applied to the job posting');
      }

      // Save the date for the features
      $this->job->saveFeatures(null, null, $date);

      // Let moderation know there is a new job
      if( ENVIRONMENT == 'production' )
      {
        $this->load->helper('email');
        $data['user']->email_address = 'moderation@hiretheworld.com';
        $data['job'] = $this->job;
        // If a payment method with a confidence level lower than 1 is used
        // then include that in the email
        if( !$payment_confidence )
          $data['subject'] = 'URGENT: New Job Posted + Unverified payment method';
        else
          $data['subject'] = 'New Job Posted';
        $data['paymentMethod'] = $this->paymentMethod;
        $data['paymentConfident'] = $payment_confidence;
        $data['view'] = 'emails/admin/new-job-posted';
        $this->job->logClassMessage($this->job->status, 'No payment method');
        sendEmail($data, false);
      }
      redirect('freelance/jobs/view/'.$this->job->id);
    }
    else
    {
      $this->session->set_usermsg(4, 'You must be the owner of this job to edit it');
      redirect( 'home', true);
    }
  }

  /**
   * This function posts the job
   * If there is a fee for posting the job
   * it must go through CC validation and payment
   *
  */
  function old_pay( $id )
  {
    $this->job->read( $id );
    // If an auth_user exists, then make sure to save the owner for that
    // project. Then clear the proejct_id in the session and also the cookie.
    if( $this->auth_user->loggedIn() )
    {
      if(!$this->job->owner()->exists())
        $this->job->owner_id = $this->auth_user->id;
      $this->job->save();
      $this->session->unset_userdata('job_id');
      $job_cookie_name = 'htw_freelance_job';
      $job_cookie_expire = 0;
      $cookie_object->id = 0;
      $job_cookie = pre_ci_encode_encrypt_object( $cookie_object );
      $res = setcookie($job_cookie_name, $job_cookie, time() + $job_cookie_expire, '/');
    }

    // deposit amount is used to determine how much to transfer into
    // the employer's default account
    $deposit_amount = 0;

    if( $this->auth_user->owns( $this->job ) )
    {
      $this->load->model( 'paymentmethod', 'paymentMethod', true );
      $this->load->model('budget_types', 'budgetType', true);
      $this->budgetType->read( $this->job->budget_type_id );
      $paymentReceived = false;
      //$balance_credit = $this->auth_user->balance(null, true, true);
      $this->load->model_only('ledger');
      $balance_credit = Ledger::userBalance($this->auth_user->id);

      // Only calculate the job amount
      // if the job has not been published yet
      if( !$this->job->published() )
      {
        if ( $balance_credit <= 0 )
          $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.

        $amount = $this->job->amount() - $balance_credit;

        // If we have to also charge for the deposit, then add it
        // to the amount
        if( $this->budgetType->amount() > $this->job->adminFee() )
        {
          $amount += $this->budgetType->deposit;
          $deposit_amount += $this->budgetType->deposit;
        }

        // We're not editing a job posting
        $editing = false;
      }
      else
      {
        $amount = 0;
        $editing = true;
      }

      // If there exists a payment_method_id in the post,
      // let's try to read that payment method and use it
      // to pay
      if( is_numeric( $this->input->post('payment_method_id') ) )
      {
        $this->paymentMethod->read( $this->input->post('payment_method_id') );
      }

      // If it's a free job posting, or there is enough credits to cover it
      // then we won't have to do anything for paymentmethods
      if( $amount > 0 )
      {
        if( $this->paymentMethod->exists() and $this->paymentMethod->chargeProfile( $amount ) )
          $paymentReceived = true;

        elseif( !$this->paymentMethod = $this->auth_user->addPaymentMethod( $this->input->post(), $amount ) )
        {
          $this->session->set_usermsg(4, 'Sorry, your card was not accepted. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
          redirect('freelance/jobs/create/'.$this->job->id.'/?step=3', true);
          exit;
        }
        else
        {
          $paymentMethodAdded = true;
          $paymentReceived = true;
          $this->load->model('notification', 'notification', true);
          // send out a notification about the new payment method that was added
          $this->notification->newPaymentMethod($this->paymentMethod, 'hiretheworld');
        }
      }
      else
        $paymentReceived = true;
    }
    else
    {
      $this->session->set_usermsg(4, 'You must be the owner of this job to edit it');
      redirect( 'home', true);
    }
    if( $paymentReceived )
    {
      $this->load->model('payment', 'payment', true);
      $this->load->model('notification', 'notification', true);

      $date = date('Y-m-d H:i:s');
      // Charging the account for the job, if the adminFee is > 0
      // and we're not editing an existing job
      if( $this->job->adminFee() > 0 and !$editing )
      {
        $this->payment->source_id = $this->job->id;
        $this->payment->site = config_item('sites')->freelance;
        $this->payment->amount = $this->job->amount(); // when creating the fee, we don't subtract the credits; this is the cost of the job posting
        $this->payment->date = $date;
        $this->payment->type = payment::$_TYPES['freelance posting fee'];
        $this->payment->note = 'Credit transfer to HiretheWorld for job "'.$this->job->title.'"';
        $this->funded = 1;
        $this->payment->save();
        $date = $this->payment->date;
        $this->payment->clear();
      }
      // If we actually charged a CC
      if( $amount > 0 )
      {
        // Payment for paying for the job
        $this->payment->source_id = $this->paymentMethod->id;
        $this->payment->site = config_item('sites')->freelance;
        $this->payment->amount = $amount; // when paying it off, we pay what our existing credits can't pay off
        $this->payment->date = $date;
        $this->payment->type = payment::$_TYPES['payment method'];
        $this->payment->funded = 1;
        $this->payment->note = 'Credit card payment';
        $this->payment->save();

        if ($deposit_amount > 0)
        {
          // TEMPORARY! create a ledger row for the payment to fund the
          // verification amount into the user's default account
          $this->load->model_only('Ledger');
          Ledger::transfer($deposit_amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $this->job->owner_id, null);
        }

      }

      // If there is a paymentMethod that the user paid with
      // - log paymentmethod before the payment object is updated
      //   because we get the payment confidence from here
      if($this->paymentMethod->exists())
      {
        // Read the systemProject based on the child id and the project type
        // In order to understand this bit, you need to know how the project
        // hierarchy works ( or talk to Samson, because he's awesome ).
        $this->load->model('systemproject', 'systemProject');
        $paymentConfidence = $this->systemProject->read_job(config_item('sites')->freelance, $this->job->id)->savePaymentMethod($this->paymentMethod);

        // confident in the payment if greater than threshold
        $paymentConfident = ($paymentConfidence > 0.80);
      }
      else
        $paymentConfident = true;

      // If we're publishing a new job
      if( !$this->job->published() )
      {
        $this->job->publish_date = $date;
        $this->job->status = job::$_STATUS['pending'];
        $this->job->save();
        if( ( $this->paymentMethod->exists() and $this->paymentMethod->confidence < 1 )
        or !$paymentConfident )
          $this->session->set_usermsg(3, 'Your payment was received, but could not be verified. HiretheWorld staff are investigating the problem and may need to contact you to complete the verification process manually. Please ensure both the <a href="'. site_url('users/contactInformation'). '">email address and the phone number</a> listed in your profile are correct.');

        $this->session->set_usermsg(2, 'Congratulations on posting a new job! Your job posting is currently being reviewed to ensure it meets our <a href="http://hiretheworld.zendesk.com/entries/20704772-the-job-moderation-process" target="HiretheWorld Help Centre">quality standards</a>. Once your job has been approved, it will appear on the <a href="'. site_url('browse/OPEN').'" target="_blank">Find Work</a> page. Should your job require any changes before being approved, we will contact you.');

        $this->session->add_event('Post Project', array('Category' => $this->job->subcategory()->category()->name, 'Subcategory' => $this->job->subcategory()->name, 'Job Type' => $this->job->type(), 'Amount' => $this->job->budget ) );
      }
      else
      {
        $this->jobChangeNotification($this->job->id);
        $this->session->set_usermsg(2, 'Your changes have been applied to the job posting');
      }

      // Save the date for the features
      $this->job->saveFeatures(null, null, $date);

      // Let moderation know there is a new job
      if( ENVIRONMENT == 'production' )
      {
        $this->load->helper('email');
        $data['user']->email_address = 'moderation@hiretheworld.com';
        $data['job'] = $this->job;
        // If a payment method with a confidence level lower than 1 is used
        // then include that in the email
        if( ( $this->paymentMethod->exists() and $this->paymentMethod->confidence < 1 ) or !$paymentConfident)
          $data['subject'] = 'URGENT: New Job Posted + Unverified payment method';
        else
          $data['subject'] = 'New Job Posted';
        $data['paymentMethod'] = $this->paymentMethod;
        $data['paymentConfident'] = $paymentConfident;
        $data['view'] = 'emails/admin/new-job-posted';
        $this->job->logClassMessage($this->job->status, 'No payment method');
        sendEmail($data, false);
      }
      redirect('freelance/jobs/view/'.$this->job->id);
    }
  }

  public function deleteFile($id, $file_id)
  {
    $this->job->read($job_id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->load->model('file', 'file', true);
      $file = $this->file->read($file_id);
      $file->delete();
      $data['data'] = true;
      $this->load->view('ajax-response', $data);
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this job\'s employer before deleting files.');
      $this->view($id);
    }
  }

  public function changeVisibility($id)
  {
    $this->job->read($id);

    if( $this->auth_user->owns($this->job) )
    {
      $this->job->private = !$this->job->private;
      $this->job->save();

      if( $this->job->is('pending') )
        $this->session->set_usermsg(2, 'A moderator will look over your job posting and change the visibility for you shortly. Thank you for your patience.');
      else
        $this->session->set_usermsg(2, 'You have successfully changed the visibility of your job posting.');

      redirect('freelance/jobs/'.$this->job->id);
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this job\'s employer before changing the visibility.');
      $this->view($id);
    }
  }

  public function repost($id)
  {
    $this->job->read($id);

    if( $this->auth_user->owns($this->job) )
    {
      $this->job->openPosting();
      $this->session->set_usermsg(2, 'Your have successfully reposted your job.');
      redirect();
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before reposting it.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function close($id)
  {
    $this->job->read($id);

    if( $this->auth_user->owns($this->job) )
    {
      $this->job->closePosting();
      $this->session->set_usermsg(2, 'Job posting has been closed.');
      redirect();
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before reposting it.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function delete($id)
  {
    $this->job->read($id);

    if( $this->auth_user->owns($this->job) )
    {
      if( $this->job->is('draft') )
      {
        $this->job->delete();
        $this->session->set_usermsg(2, 'You have successfully deleted your job posting.');
      }
      else
        $this->session->set_usermsg(9, 'Posted job can not be deleted!');
      redirect('freelance/jobs/mine/all');
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before deleting it!');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function adminApprove($id)
  {
    if( $this->auth_user->isAdministrator())
    {
      $this->job->read($id);

      if(!$this->job->private){
        $this->load->library('bitly');
        $this->load->helper('twitter_helper');

        if($this->job->isFixed())
        {
          $message = '#jobs ' . money($this->job->budget, true) . ' ' . $this->job->title .' '. $this->bitly->shorten(site_url('freelance/jobs/view/'.$this->job->id)) .' '. '#' . preg_replace('/[^a-z0-9]/i', '', $this->job->subcategory()->name);
        }
        else
        {
          $message = '#jobs ' . $this->job->terms() . ' ' . $this->job->title .' '. $this->bitly->shorten(site_url('freelance/jobs/view/'.$this->job->id)) .' '. '#' . preg_replace('/[^a-z0-9]/i', '', $this->job->subcategory()->name);
        }

        tweet('projects', $message);
      }

      $this->job->approve();
      $this->session->set_usermsg(2, "You have approved ".$this->job->title.".");

      redirect('admin/jobs');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }
  }

  public function adminDelete($id)
  {
    $this->job->read($id);
    if( $this->auth_user->isAdministrator())
    {
      $this->job->delete();
      $this->session->set_usermsg(2, "You have successfully deleted ".$this->job->title.".");
      $this->load->model('notification', 'notification', true);
      $this->notification->adminDelete($this->job, $this->job->owner());
      $all = $this->job->candidates('active');
      $this->load->model('HTW_user', 'user', true);
      foreach($all as $guy)
      {
        $user = $this->user->load($guy);
        $this->notification->adminDelete($this->job, $user, false);
      }
      redirect('admin/jobs');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }
  }

  public function adminRestore($id)
  {
    $this->job->read($id);
    if( $this->auth_user->isAdministrator())
    {
      $this->job->restore();
      $this->session->set_usermsg(2, "You havesuccessfully restored ".$this->job->title.".");
      redirect('admin/jobs');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }
  }

  public function invite($candidate_id, $job_id)
  {
    $this->job->read($job_id);
    if( $this->job->is('open') )
    {
      $this->load->model('candidate', 'application', true);
      $this->application->invite($job_id, $candidate_id, $this->input->get('msg'));

      $this->load->model('notification', 'notification', true);
      $this->load->model('fr_user', 'fr_user', true);

      $this->fr_user->read($candidate_id);
      $this->fr_user->id = $candidate_id; // If they're not interested in freelance jobs, this adds them to the list

      $this->fr_user->addInterest(); // Adds user to the fr_users table if not there

      $this->notification->jobInvitation($this->job, $this->application);
      $data['data'] = true;
    }
    else
      $data['data'] = false;

    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  public function subCategories($category_id)
  {
    $this->load->model('category', 'category', true);
    $this->category->read($category_id);
    $subcategories = $this->category->subcategories(true);
    $return = array_merge(array( array('id'=>'', 'name'=>'Select One', 'category_id'=>$category_id) ), $subcategories);
    $data['data'] = json_encode($return);
    $this->load->view('ajax-response', $data);
  }

  public function categorySkills($category_id)
  {
    $this->load->model('skill', 'skill', true);
    $return = $this->skill->categorySkills($category_id);
    $data['data'] = json_encode($return);
    $this->load->view('ajax-response', $data);
  }

  /*****************************************************************
   * PRIVATE FUNCTIONS
   *****************************************************************/
  private function categories()
  {
    $this->load->model('category', 'category', true);
    $categories = $this->category->all(category::$_TYPES['category'], true);
    $return = array(''=>'Select One');
    foreach($categories as $category)
      $return[$category->id] = $category->name;
    return $return;
  }

  private function durations()
  {
    $this->load->model_only('contract_terms');
    return array(''=>'Select One') + contract_terms::$_DELIVERY;
  }

  private function workloads()
  {
    return array(''=>'Select One') + job:: $_WORK_LOADS;
  }

  private function skills()
  {
    $this->load->model('skill', 'skill', true);
    return $this->skill->all();
  }

  private function job_types()
  {
    return array(''=>'Select One') + job:: $_TYPES;
  }

  /**
   * Notifies the active applicants for a job that the employer has changed the criteria for the job.
   *
   * @param $id : The job id
   */
  private function jobChangeNotification($id)
  {
    $this->load->model('candidate', 'candidate', true);
    $this->load->model('notification', 'notification', true);

    // read the job
    $this->job->read($id);

    $candidates = $this->candidate->get( array('job_id' => $this->job, 'status' => 'active') );

    //Log should be here and not in notification model, so that it is only processed once per job edit
    $this->job->logClassMessage(Job::$_LOG_TYPES['job_criteria_changed']);

    foreach( $candidates as $candidate )
    {
      $this->candidate->load($candidate);
      $this->notification->jobCriteriaChange($this->job, $this->candidate);
    }
  }

  private static function getConversionCode( $type )
  {
    switch( $type )
    {
      case 'home-to-post-a-job':
        return "
        <!-- Google Website Optimizer Tracking Script -->
        <script type=\"text/javascript\">
          var _gaq = _gaq || [];
          _gaq.push(['gwo._setAccount', 'UA-16971460-1']);
          _gaq.push(['gwo._trackPageview', '/3919712099/goal']);
          (function() {
            var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
            ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
            var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
          })();
        </script>
        <!-- End of Google Website Optimizer Tracking Script -->";
      break;
      default:
        return '';
      break;
    }
  }

}
