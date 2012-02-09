<?php if( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the job application controller
 *
 * Manages job applications. Use this controller's list function for contractor list pages
 *
 * @package Freelance
 * @subpackage Contract
 */
class Applications extends CI_Controller
{
  // minimum amount to fund immediately from payment method without
  // queuing to pending (may be set to 0)
  static $_MIN_IMMEDIATE_AMOUNT = 10;

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->helper( array('form', 's3_auth') );
    $this->load->library('form_validation');
    $this->load->model('job', 'job', true);
    $this->load->model('candidate', 'application', true);
    $this->load->model('fr_user', 'fr_user', true);
    $this->load->model('UserFilter', 'UserFilter', true);
  }

  /**
   * generates a list of current user's job applications
   *
   * @param {string} $tab : optional filter by the application status
   */
  public function mine($tab = '')
  {
    if( $this->auth_user->loggedIn() )
    {
      if( empty($tab) )
      {
        if( $this->auth_user->numberOfJobsApplied('open') > 0 or $this->auth_user->numberOfJobsApplied('archive') == 0)
          $tab = 'open';
        else
          $tab = 'archive';
      }

      $data['jobObject'] = $this->job;
      $data['jobs'] = $this->auth_user->jobsApplied($tab);

      $data['page'] = 'applications';
      $data['view'] = 'applications/list';
      $data['filter_tab'] = $tab;

      $data['page_title'] = 'My Applications';
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/list');
      $data['assets']['category'] = 'browse';
      $data['sidebar'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  /**
   * default controller function
   */
  public function index()
  {
    $this->mine();
  }

  public function view($job_id)
  {
    $this->job->read($job_id);
    $this->application = $this->job->candidate($this->auth_user);

    // Redirect invited contractors to the job view page
    if( $this->application->is('invited') ) return redirect('freelance/jobs/'.$job_id);

    if( $this->application->exists() )
    {
      // Redirect draft applications to the application form
      if( $this->application->is('draft') )
        return redirect('freelance/applications/create/'.$job_id);

      $this->load->model('assignment', 'assignment', true);
      $this->load->model('comment', 'comment', true);
      $this->load->model('contract_terms');
      $this->load->model('file');

      $data['job'] = $this->job;
      $data['application'] = $this->application;
      $data['commentObject'] = $this->comment;
      $data['assignment'] = $this->assignment;
      $data['fileObj'] = $this->file;

      $data['comments'] = $this->comment->application( $this->application );
      $data['deliveries'] = prepare_for_dropdown(contract_terms::$_DELIVERY);

      $data['assets'] = get_assets('freelance/applications/view');
      $data['view'] = 'applications/view';
      $data['page'] = 'application';
      $data['page_title'] = $this->job->title.' &raquo Application';
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as contractor to view your job application.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  /**
   * renders the interview thread for the given job/application combination.
   * This functon is supposed to be called via AJAX, so it will not do anything
   * if the current user doesn't have rights to view this comment thread
   */
  public function interviewThread($job_id, $application_id)
  {
    $this->job->read($job_id);
    if( $this->auth_user->owns($this->job) or $this->auth_user->hasApplied($this->job) )
    {
      $this->application->read($application_id);
      $this->load->model('comment', 'comment', true);
      $this->load->model('file');

      $data['job'] = $this->job;
      $data['application'] = $this->application;
      $data['commentObject'] = $this->comment;
      $data['fileObj'] = $this->file;

      $this->load->view('freelance/chat/comment-thread', $data);
    }
    return;
  }

  public function create($jobID)
  {
    $this->load->library('recaptcha');
    $this->lang->load('recaptcha');

    // check if user has already applied or been rejected
    $this->job->read($jobID);

    if( $this->auth_user->owns($this->job) )
    {
      $this->session->set_usermsg(4, 'You cannot apply to a job you have created.');
      redirect('freelance/jobs/view/'.$jobID);
    }
    elseif( !$this->job->acceptsApplications() )
    {
      $this->session->set_usermsg(4, 'This job doesn\'t accept applications.');
      redirect('freelance/jobs/view/'.$jobID);
    }
    else
    {
      if( !$this->auth_user->loggedIn() )
        $this->session->set_userdata('prelogin_request_uri', $_SERVER['REQUEST_URI']);

      $this->application = $this->job->candidate( $this->auth_user->id );

      // I can apply if I'm invited or I haven't apply before. If withdrawn, can still re-apply
      if( !$this->application->status
        or $this->application->is('withdrawn')
        or $this->application->is('draft')
        or $this->application->is('invited') )
      {
        $this->load->model('contract_terms');
        $this->load->model('file');
        $this->load->model('country', 'country', true);

        $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
        $data['fileObj'] = $this->file;
        $data['deliveries'] = prepare_for_dropdown(contract_terms::$_DELIVERY);
        $data['job'] = $this->job;
        $data['application'] = $this->application;

        if( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' )
        {
          $this->load->model('province', 'province', true);
          $data['provinces']  = $this->province->getByCountryCode($this->auth_user->address()->country()->code);
          $data['provinces'] = prepare_for_dropdown($data['provinces'], 'name', 'code');
        }

        $data['assets'] = get_assets('freelance/applications/form');
        $data['page_title'] ='Apply for '.$this->job->title;
        $data['page_description'] = '';
        $data['view'] = 'applications/form';
        $data['page'] = 'form';

        // If we're on production use the secure connection
        if( ENVIRONMENT == 'production' )
          $data['captcha'] = $this->recaptcha->get_html('en', true);
        else
          $data['captcha'] = $this->recaptcha->get_html('en', false);

        $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(3, 'You\'ve already applied to this job!');
        redirect('freelance/jobs/view/'.$jobID);
      }
    }
  }

  /**
   * saveDraft
   *
   * saves a job application draft.
   * This method is not accessible directly from the front-end
   *
   * @access protected
   * @return void
   */
  protected function saveDraft()
  {
    $this->job->read($this->input->post('job_id'));

    // Ownership check
    if( $this->auth_user->id == $this->job->owner_id )
    {
      $ret = array(
        'success' => false,
        'message' => 'You cannot apply to a job you have created.'
      );
    }
    else
    {
      $terms = array('upfront_payment' => 0);
      if( $this->input->post('upfront_payment') != '')
        $terms['upfront_payment'] = $this->input->post('upfront_payment');
      if( $this->input->post('upfront_percent') !== false )
        $terms['upfront_percent'] = $this->input->post('upfront_percent');
      if( $this->input->post('bid') !== false )
        $terms['bid'] = $this->input->post('bid');
      if( $this->input->post('delivery') !== false )
        $terms['delivery'] = $this->input->post('delivery');
      $coverLetter = ( $this->input->post('cover_letter') !== false ) ? $this->input->post('cover_letter') : '';

      // Save draft application. If the file upload fails, the application will remain draft
      $this->application->createNew( $this->job->id, $this->auth_user->id, $coverLetter, $terms, true );

      $ret = array(
        'success' => true,
        'message' => 'Your application draft has been saved.'
      );

      // Save file if necessary
      if( !empty( $_FILES ) and !empty($_FILES['attachment']['name']) )
      {
        $this->load->model('file');
        $ret = $this->file->upload('attachment', $this->application, 'fjaf');
      }
    }

    return $ret;
  } // saveDraft

  /**
   * ajaxSave
   *
   * AJAX wrapper for the saveDraft method.
   *
   * @access public
   * @return void
   */
  public function ajaxSave()
  {
    $ret = $this->saveDraft();
    $this->load->view('ajax-response', array('data' => json_encode($ret)));
  } // ajaxSave

  /**
   * save
   *
   * Saves a job application.
   *
   * @access public
   * @return void
   */
  public function save()
  {
    $this->job->read($this->input->post('job_id'));

    // Ownership check
    if( $this->auth_user->id == $this->job->owner_id )
    {
      $this->session->set_usermsg(4, 'You cannot apply to a job you have created.');
      redirect('freelance/jobs/view/'.$this->input->post('job_id'));
      return;
    }

    // Captcha check for logged out users
    if( !$this->auth_user->loggedIn() )
    {
      $this->form_validation->set_rules('recaptcha_response_field', 'lang:recaptcha_field_name', 'required|check_captcha');
      if( $this->form_validation->run('check_captcha') == false )
      {
        $this->session->set_usermsg(4, 'reCaptcha entered incorrectly, please try again.');
        redirect('freelance/applications/create/'.$this->job->id);
        return;
      }
    }

    // Saving user's contact info if necessary
    if( $this->input->post('save_user_info') )
    {
      $this->load->helper('user_helper');
      if( !processUserInfo() )
      {
        $this->session->set_usermsg(4, 'This user name or email address is already in use!');
        redirect('freelance/applications/create/'.$this->job->id);
      }
    }

    // Automatically add freelance to your list of candidate's interests
    $this->load->model('fr_user', 'fr_user', true);
    $this->fr_user->read($this->auth_user->id);
    $this->fr_user->addInterest();
    //$this->auth_user->addType('Provider');

    // Saving the application
    $ret = $this->saveDraft();
    if( $ret['success'] )
    {
      // If there were no errors, release the application
      $this->application->apply();
      $this->session->set_usermsg(2, 'Success! You have submitted your application.');
      redirect('freelance/applications/view/'.$this->job->id);
    }
    else
    {
      $this->session->set_usermsg(2, $ret['message']);
      redirect('freelance/applications/create/'.$this->job->id);
    }
  } // save

  public function withdraw($job_id)
  {
    $this->job->read($job_id);
    $application = $this->job->candidate( $this->auth_user->id );
    if( $this->auth_user->owns($application) )
    {
      if( $application->allowWithdraw() )
      {
        $application->withdraw();
        $this->session->set_usermsg(2, 'You have successfully withdrawn your application.');
      }
      else
        $this->session->set_usermsg(9, 'You can\'t withdraw this application.');

      redirect();
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a contractor before withdrawing your application for this job.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function reject($id)
  {
    $this->application->read($id);
    $this->job->read($this->application->job_id);
    if( $this->auth_user->owns($this->job) )
    {
      if( !$this->application->is('hired') ){
        $this->application->reject();

        $this->load->model('notification', 'notification', true);
        $this->notification->rejectApplication($this->application, $this->auth_user);

        $this->session->set_usermsg(2, 'You have successfully rejected the contractor\'s application.');
        redirect('freelance/jobs/view/'.$this->job->id);
      }
      else
      {
        $this->session->set_usermsg(4, 'You can not reject a hired contractor.');
        redirect('freelance/jobs/view/'.$this->job->id);
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before rejecting the contractor\'s application.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function restore($id)
  {
    $this->application->read($id);
    $this->job->read($this->application->job_id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->application->restore();

      $this->load->model('notification', 'notification', true);
      $this->notification->ApplicationRestore($this->application, $this->auth_user);

      $this->session->set_usermsg(2, 'You have successfully restored the contractor\'s application.');
      redirect('freelance/jobs/lists/'.$this->job->id.'/archive');
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before rejecting the contractor\'s application.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  protected function saveComment()
  {
    $jobId = $this->input->post('job_id');
    $applicationId = $this->input->post('application_id');

    $this->job->read($jobId);
    $this->application->read($applicationId);

    $this->load->model('comment', 'comment', true);

    if( $this->auth_user->owns($this->job) or $this->auth_user->hasApplied($this->job) )
    {
      $success = true;

      $this->comment->populate( $this->input );
      $this->comment->user_id = $this->auth_user->id;
      $this->comment->date = date('Y-m-d H:i:s');
      $this->comment->toApplication($this->application);

      if( !empty( $_FILES ) and !empty($_FILES['attachment']['name']) )
      {
        $this->load->model('file');
        if(is_array($_FILES['attachment']['name']))
          $ret = file::bulkUpload('attachment', $this->comment, 'cf');
        else
          $ret = $this->file->upload('attachment', $this->comment, 'cf');
        $success = $ret['success'];
      }

      if(is_array($success))
      {
        $is_success=true;
        $file_list = 's:';
        foreach ($success as $key => $value) {
          if(!$value){
            $is_success=false;
            $file_list=$file_list.' '.$ret['file']['name'][$key];
          }
        }
        $success=$is_success;
      }

      if( $success )
      {
        return array('success' => true);
      }
      else
      {
        return array(
          'success' => false,
          'action' => 'error',
          'message' => 'There was a problem uploading the file'.$file_list
        );
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the employer of this job or a contractor who applied for this job to continue.');
      return array(
        'success' => false,
        'action' => 'login'
      );
    }
  }

  /**
   * Handles AJAX form submission when employer sends a message to a contractor
   */
  public function interview()
  {
    if( trim($this->input->post('body')) != '' or trim($_FILES['attachment']['name']) != '' )
    {
      $ret = $this->saveComment();

      if( $ret['success'] === true )
      {
        // Update last activity date of the application object and change application status to 'interviewing' if necessary
        $this->application->interview();
        $this->load->model('notification', 'notification', true);
        $this->notification->interview($this->comment, $this->application);
      }
    }
    else
      $ret = array('success' => true);

    $this->load->view('ajax-response', array('data' => json_encode($ret)));
    return;
  }

  public function contractCommentSubmit($id)
  {
    //if array, trim array
    if(is_array($_FILES['attachment']['name']))
    {
      foreach ($_FILES['attachment'] as $key => $value) {
        foreach ($value as $key2 => $value2) {
          if(trim($value2) == ''){
            unset($_FILES['attachment'][$key][$key2]);
            $_FILES['attachment'][$key] = array_values($_FILES['attachment'][$key]);
          }
        }
      }
      $empty_files=!empty($_FILES['attachment']['name']);
    }
    else{
      $empty_files= trim($_FILES['attachment']['name']) != '';
    }

    if( trim($this->input->post('body')) != '' or $empty_files)
    {
      $ret = $this->saveComment();

      if( $ret['success'] === true )
      {
        $this->load->model('notification', 'notification', true);
        $this->notification->commentOnContract($this->comment, $this->application->assignment());
      }
    }

    $this->load->view('ajax-response', array('data' => json_encode($ret)));
    return;
  }

  /**
   * interviewReply submit contractor's comments along with new bid/upfront payment/time estimate information
   */
  public function interviewReply()
  {
    if( trim($this->input->post('body')) != '' or trim($_FILES['attachment']['name']) != '' )
      $ret = $this->saveComment();
    else
    {
      $jobId = $this->input->post('job_id');
      $applicationId = $this->input->post('application_id');
      $this->application->read($applicationId);

      $this->job->read($jobId);
      $this->load->model('comment', 'comment', true);

      $ret = array('success' => true);
    }

    if( $ret['success'] and ($this->input->post('bid') != null or $this->input->post('upfront_payment') != null or $this->input->post('delivery') != '') )
    {
      if( $this->auth_user->hasApplied($this->job) )
      {
        if( $this->application->allowBidChange() )
        {
          // sanitize bid amount
          $this->form_validation->set_rules('bid', 'Bid', 'abs|clamp_range[0, 1000000]|round[2]');
          $this->form_validation->set_rules('upfront_payment', 'Upfront Payment', 'abs|clamp_range[0, 1000000]|round[2]|parseNumber');

          if ($this->form_validation->run())
          {
            $terms = array();
            if( $this->input->post('upfront_payment') !== '')
               $terms['upfront_payment'] = $this->input->post('upfront_payment');
            if( $this->input->post('upfront_percent') !== '' )
               $terms['upfront_percent'] = $this->input->post('upfront_percent');
            if( $this->input->post('bid') !== '' )
               $terms['bid'] = $this->input->post('bid');
            if( $this->input->post('delivery') !== '' )
               $terms['delivery'] = $this->input->post('delivery');

            $this->application->changeTerms($terms, $this->comment);

            $ret = array(
              'success' => true,
              'bid' => $this->application->bid(),
              'upfront_payment' => $this->application->upfrontPayment(),
              'delivery' => $this->application->delivery(),
              'payment' => $this->application->terms()->upfront_payment,
              'raw_bid' => $this->application->terms()->bid,
              'raw_upfront_percent' => round(($this->application->terms()->upfront_payment / $this->application->terms()->bid) * 100),
              'raw_upfront_payment' => $this->application->terms()->upfront_payment,
              'raw_delivery' => $this->application->terms()->delivery
            );
          }
          else
            $ret = array(
              'success' => false,
              'action' => 'error',
              'message' => 'You have supplied invalid bid amounts.'
            );
        }
        elseif( $this->input->post('bid') != null )
          $ret = array(
            'success' => false,
            'action' => 'error',
            'message' => 'Sorry, you may not change your bid after a job offer has been made to you.'
          );
      }
      else
      {
        $this->session->set_usermsg(9, 'Please log in as a contractor who applied for this job to continue.');
        $ret = array(
          'success' => false,
          'action' => 'login'
        );
      }
    }

    if( $ret['success'] === true )
    {
      $this->load->model('notification', 'notification', true);
      if( isset($ret['bid']) )
        $this->notification->jobBidChange($this->job, $this->application, $this->comment);
      elseif( $this->comment->exists() )
        $this->notification->interview($this->comment, $this->application);
    }

    $this->load->view('ajax-response', array('data' => json_encode($ret)));
    return;
  }

  public function hireSubmit()
  {
    $job_id = $this->input->post('job_id');
    $this->job->read($job_id);
    $this->application->read($this->input->post('application_id'));
    if( $this->auth_user->owns($this->job) )
    {
      // Allow the client to hire freelancers if he has a verified payment method or has >= 10%
      // of the job budget on his account
      if( $this->auth_user->hasVerifiedPaymentMethod() or $this->auth_user->hasEnoughMoney(round(0.1*$this->application->terms()->bid, 2))
        or (ENVIRONMENT == 'local') )
      {
        $title = $this->input->post('provider_title');

        if( $title ) $this->application->provider_title = $title;
        $this->application->makeJobOffer();

        if( $this->input->post('accept_applications') ) $this->job->openPosting();
        else $this->job->closePosting();

        $this->load->model('notification', 'notification', true);
        $this->notification->jobOffer($this->job, $this->application);

        $this->session->set_usermsg(2, 'You have successfully sent a job offer to '.$this->application->provider()->displayName().'.');
      }
      else
      {
        $a = '<a href="' . site_url('/financials/payments/'). '">';
        $this->session->set_usermsg(9, 'Please add a '.$a.'payment method</a> before hiring the contractor.');
        redirect('freelance/jobs/applicants/'.$job_id);
      }

    }
    redirect('freelance/jobs/applicants/'.$job_id);
  }

  public function declineJobOffer($job_id)
  {
    $this->job->read($job_id);
    $this->application = $this->job->candidate( $this->auth_user->id );
    if( $this->auth_user->owns($this->application) )
    {
      if( $this->application->is('pending') )
      {
        $this->application->declineJobOffer();

        $this->load->model('notification', 'notification', true);
        $this->notification->declineJobOffer($this->application, $this->auth_user);

        $this->session->set_usermsg(2, 'You have declined this job offer.');
      }
      else
        $this->session->set_usermsg(9, 'Invalid application status');

      redirect();
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a contractor before declining this job offer.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  /**
   * break down a raw amount into escrow, fee, and taxes
   *
   * Requires that Ledger model is loaded.
   *
   * Return an object with members: htw amount, escrow amount, tax,
   * total amount, raw amount.
   *
   * @param object
   * @param float
   * @return object
   */
  protected function rawAmountParts($assignment, $raw_amount)
  {
    // split raw amount into:
    // - amount for htw
    // - amount that goes into escrow
    // - tax
    $raw_amount = Ledger::roundExternal($raw_amount);
    $htw_percentage = $assignment->feeRate();
    $tax_rate = $assignment->taxRate();

    $htw_amount = Ledger::roundExternal($htw_percentage * $raw_amount);
    $escrow_amount = Ledger::roundExternal($raw_amount - $htw_amount);
    $tax = Ledger::roundExternal($htw_amount * $tax_rate);
    $total_amount = Ledger::roundExternal($htw_amount + $escrow_amount + $tax);

    // build return object
    return
      (object)array(
        'htw' => $htw_amount,
        'escrow' => $escrow_amount,
        'tax' => $tax,
        'total' => $total_amount,
        'raw' => $raw_amount,
      );
  }

  /**
   * add funds into the user's default account
   *
   * Add funds into the user's default account so that there is at
   * least $amount in it.
   *
   * Return true if there is at least $amount in the user's account.
   *
   * @param integer
   * @param float
   * @return bool
   */
  protected function addUserFunds($user_id, $amount)
  {
    $default_balance = Ledger::balance($user_id, null);
    if (Ledger::gt($amount, $default_balance))
    {
      $diff = $amount - $default_balance;
      return (bool)Ledger::fundUser($diff, $user_id);
    }

    return true;
  }

  /**
   * add funds into escrow
   *
   * $amount is the raw amount (before taxes and fees are calculated)
   *
   * Requires that Ledger model is loaded.
   *
   * Return true if enough funds are available.  By the time we call
   * this method, we should already either have at least the minimum
   * immediate amount in the employer's default account, or not in
   * which case the transfer is pending.  There is no need to attempt
   * to charge the payment method here.
   *
   * @param object
   * @param float
   * @param string
   * @return bool
   */
  protected function addEscrowFunds($assignment, $amount, $note = null, $invoice_id = null, $parent_id = null)
  {
    // get ids
    $employer_id = $assignment->job()->owner_id;
    $project_id = $assignment->project_get_project_id();

    // get amounts breakdown
    $amounts = $this->rawAmountParts($assignment, $amount);
    $default_balance = Ledger::balance($employer_id, null);
    $note .= ' (including estimated fees and taxes)';

    // fund escrow
    if (Ledger::ge($default_balance, $amounts->total))
    {
      Ledger::fundProject($amounts->total, $employer_id, $project_id, null, $note, $invoice_id, $parent_id, true, false);
      return true;
    }
    else
    {
      Ledger::pendingTransfer($amounts->total, $employer_id, null, Ledger::$_TYPE['default'], $employer_id, $project_id, Ledger::$_TYPE['default'], null, $note, $invoice_id, $parent_id, true, true, true);
      return false;
    }

  }

  /**
   * temporary interface with payments to transfer user balance into
   * escrow when the job is first started
   */
  protected function transferToEscrow($assignment, $amount)
  {
    // bill payment method
    $balance = $assignment->client()->balance();
    $amount = ($amount < $balance) ? $amount : $balance;

    /* don't account for payment yet...
    $payment = $this->load->model_temp('payment', true);

    $payment->clear();
    $payment->source_id = $assignment->id;
    $payment->site = config_item('sites')->freelance;
    $payment->amount = $amount;
    $payment->date = date('Y-m-d H:i:s');
    $payment->type = payment::$_TYPES['assignment'];
    $payment->note = 'freelance released payments';
    $payment->funded = 1;

    $payment->save();

    // make sure the payment method is funded...
    $payment->funded = 1;
    $payment->save();
    */

    // transfer into ledger default account
    Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $assignment->client()->id, null);
  }

  public function hireConfirm($job_id)
  {
    $this->job->read($job_id);
    $this->application = $this->job->candidate( $this->auth_user->id );

    if( $this->auth_user->owns($this->application) )
    {
      if( $this->application->is('pending') )
      {
        $this->load->model_only('Ledger');

        $hire_ok = true;
        if( $this->application->terms()->upfront_payment > 0 )
        {

          // $assignment will not exist, but we will pre-initialize if
          // so that the start date will be valid so that we can
          // calculate the fee and tax rates.  Do NOT save $assignment!
          $assignment = $this->application->assignment();
          $assignment->job_id = $this->application->job_id;
          $assignment->provider_id = $this->auth_user->id;
          $assignment->application_id = $this->application->id;
          $assignment->start_date = date('Y-m-d H:i:s');
          $assignment->end_date = null;

          $amount = $this->application->terms()->upfront_payment;
          $amounts = $this->rawAmountParts($assignment, $amount);

          $existing_amount = $assignment->client()->balance();
          $existing_amount = ($existing_amount < $amounts->total) ? $existing_amount : $amounts->total;
          if (Ledger::ge($amount, self::$_MIN_IMMEDIATE_AMOUNT))
          {
            if (!$this->addUserFunds($this->job->owner()->id, $amounts->total - $existing_amount))
            {
              // not enough funds means we shouldn't proceed with creating
              // the assignment record
              $hire_ok = false;
            }

          }

        }

        if ($hire_ok)
        {
          $this->application->acceptJobOffer();

          $this->load->model('notification', 'notification', true);
          $this->notification->assignmentStarted($this->application->assignment());
          $this->notification->assignmentStartedOwner($this->application->assignment());
          if( $this->application->terms()->upfront_payment > 0 )
          {
            $this->load->model_only('Ledger');

            $assignment = $this->application->assignment();
            $amount = $this->application->terms()->upfront_payment;
            $note = null;

            // temporary transfer from old payments to ledger
            $this->transferToEscrow($assignment, $existing_amount);

            $this->load->model('invoice', 'invoice', true);
            $this->invoice->clear();
            $this->invoice->setRawAmount($assignment, $amount);
            $this->invoice->action = Invoice::$_ACTION['fr_f_escrow'];
            $this->invoice->note = $note;
            $this->invoice->status = Ledger::$_STATUS['pending'];
            $this->invoice->save();

            $amounts = $this->rawAmountParts($assignment, $amount);
            $escrow_ok = $this->addEscrowFunds($assignment, $amount, $note, $this->invoice->id);

            // update invoice to reflect escrow status
            $status = ($escrow_ok) ? Ledger::$_STATUS['completed'] : Ledger::$_STATUS['pending'];
            $this->invoice->setStatus($status);
            $this->invoice->save();

            $this->session->set_usermsg(2, 'Escrow has been successfully funded with ' . money($amounts->raw));

            $this->load->model('notification', 'notification', true);
            $this->notification->fundEscrow($assignment, $amounts->total);
          }

          $this->session->set_usermsg(2, 'Success! You are now hired for the job!');
          redirect('freelance/assignments/view/'.$this->application->assignment()->id);
        }
        else
        {
          $this->session->set_usermsg(4, 'Escrow could not be successfully funded at this time.');
          redirect('freelance/jobs/view/'.$job_id);
        }

      }
      else
      {
        $this->session->set_usermsg(9, 'Invalid application status');
        redirect();
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a contractor before accepting this job offer.');
      redirect('users/login');  // checked message and aware of problems
    }
  }
}
