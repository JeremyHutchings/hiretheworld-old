<?php if( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the job application controller
 *
 * Manages job applications. Use this controller's list function for contractor list pages
 *
 * @package Freelance
 * @subpackage Contract
 */
class Applications extends CI_Controller {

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
  public function mine($tab = 'open')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->history->push('freelance/applications/mine/'.$tab.'/');
      
      $data['jobObject'] = $this->job;
      $data['jobs'] = $this->auth_user->jobsApplied($tab);

      $data['page'] = 'applications';
      $data['view'] = 'applications/list';
      $data['filter_tab'] = $tab;

      $data['page_title'] = 'My Work';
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
    $this->mine('open');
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
      if( $this->application->is('draft') or $this->application->is('ready') ) 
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
    
      $this->load->view('freelance/jobs/interview-thread', $data);
    }
    return;
  }

  function create($jobID)
  {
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
        or $this->application->is('ready')
        or $this->application->is('invited') ) 
      {
        $this->load->model('contract_terms');

        $this->load->model('country', 'country', true);
        $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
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
   * save 
   * 
   * Saves a job application.
   *
   * @param string $redirect
   * @access public
   * @return void
   */
  public function save()
  {
    $this->job->read($this->input->post('job_id'));
    if( $this->auth_user->id == $this->job->owner_id )
    {
      $this->session->set_usermsg(4, 'You cannot apply to a job you have created.');
      redirect('freelance/jobs/view/'.$this->input->post('job_id'));
    }
    else
    {
      // Saving user's contact info if necessary
      if( $this->input->post('save_user_info') )
      {
        $this->load->model('country');

        if( !$this->auth_user->loggedIn() )
          $ret = $this->auth_user->createNew($this->input->post('email'), $this->input);

        if( $ret === false )
        {
          $this->session->set_usermsg(4, 'This user name or email address is already in use!');
          redirect('freelance/applications/create/'.$this->job->id);
          return;
        }

        $this->auth_user->first_name = $this->input->post('first_name');
        $this->auth_user->last_name = $this->input->post('last_name');
        $this->auth_user->save();

        if( $this->input->post('countryCode') )
        {
          $this->country->readByCode( $this->input->post('countryCode') );
          $this->auth_user->address()->state = $this->input->post('state');
        }

        $this->auth_user->address()->user_id = $this->auth_user->id;
        $this->auth_user->address()->phone_number = $this->input->post('phone');
        $this->auth_user->address()->country_id = $this->country->id;
        $this->auth_user->address()->date = date('Y-m-d H:i:s');
        $this->auth_user->address()->save();
      }

      // Saving the application
      $this->load->model('fr_user', 'fr_user', true);
      $this->fr_user->read($this->auth_user->id);
      $this->fr_user->addInterest(); // Automatically add freelance to your list of interests when you apply to a job
      $this->auth_user->addType('Provider'); // Automatically activate your freelancer account when you apply to a job

      $saveDraft = $this->input->post('draft');
      
      $this->form_validation->set_rules('bid', 'Your Bid', 'required|abs|round[2]|clamp_range[0, 1000000]');
      $this->form_validation->set_rules('upfront_percent', 'Upfront Payment (percent)', 'clamp_range[0, 100]');
      if($this->input->post('upfront_payment') != '')
        $this->form_validation->set_rules('upfront_payment', 'Your Upfront Payment', 'required|abs|round[2]|clamp_range[0, 1000000]');
      if ($this->form_validation->run())
      {
        $invited = $this->job->candidate($this->auth_user->id)->is('invited');

        //TODO: Make the file upload section correspond to P2P logic
        $this->load->model('file');
        $errors = false;
        if( $_FILES['attachment']['name'] != '' )
        {
          $config['upload_path'] = './application/tmp/';
          $config['max_size'] = 51200; // 50 MB
          $config['encrypt_name'] = true;
          $config['allowed_types'] = '*';
          $this->load->library('upload', $config);
          if( !$this->upload->do_upload('attachment') )
            $errors = $this->upload->display_errors();
        }

        if( !$errors )
        { 
          $terms = array('upfront_payment' => 0);
          if( $this->input->post('upfront_payment') != '') $terms['upfront_payment'] = $this->input->post('upfront_payment');
          if( $this->input->post('upfront_percent') !== false ) $terms['upfront_percent'] = $this->input->post('upfront_percent');
          if( $this->input->post('bid') !== false ) $terms['bid'] = $this->input->post('bid');
          if( $this->input->post('delivery') !== false ) $terms['delivery'] = $this->input->post('delivery');
          $coverLetter = ( $this->input->post('cover_letter') !== false ) ? $this->input->post('cover_letter') : '';

          // Save application
          $this->application->createNew( $this->job->id, $this->auth_user->id, $coverLetter, $terms, $saveDraft );
          
          // Save file if necessary
          if( $_FILES['attachment']['name'] != '' ) $this->application->saveFile( $this->upload->data() );

          if( $this->application->is('draft') or $this->application->is('ready') )
            $this->session->set_usermsg(2, 'Your application draft has been saved.');
          else
          {
            $this->session->set_usermsg(2, 'Success! You have submitted your application.');
            redirect('freelance/applications/view/'.$this->job->id);
            return;
          }
        }
        else
          $this->session->set_usermsg(4, 'Your application was not submitted because ' . strtolower(strip_tags($errors)));
      }
      else
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid bid.');
    }
    
    redirect('freelance/applications/create/'.$this->job->id);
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
      $this->load->model('file');

      $errors = false;
      if( trim($_FILES['attachment']['name']) !='' )
      {
        $config['upload_path'] = './application/tmp/';
        $config['max_size'] = 51200; // 50 MB
        $config['encrypt_name'] = true;
        $config['allowed_types'] = '*';
        $this->load->library('upload', $config);
        if( !$this->upload->do_upload('attachment') )
        {
          $errors = $this->upload->display_errors();
        }
        else
        {
          $data = $this->upload->data();          
        }
      }
      
      if( !$errors )
      {
        $this->comment->populate( $this->input );
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->toApplication($this->application);
        if( isset($data) ) 
        {    
          $this->file->type = $this->file->type('cf')->id;
          $this->file->source_id = $this->comment->id;
          $this->file->save($data, true);
        }

        return array('success' => true);
      }
      else
      {
        if( $this->upload->file_size > $config['max_size'] )
        {
          return array(
            'success' => false, 
            'action' => 'error',
            'message' => 'Sorry, the file you are attempting to upload is larger than the permitted size (4 MB)'
          );
        }
        else 
        {
          return array(
            'success' => false, 
            'action' => 'error',
            'message' => 'There was a problem uploading the file. You may try again, or contact us by phone (1-888-771-9675) or email (support@hiretheworld.com).'
          );
        }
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
    if( trim($this->input->post('body')) != '' or trim($_FILES['attachment']['name']) != '' ) 
    {
      $ret = $this->saveComment();
        
      if( $ret['success'] === true )
      {
        $this->load->model('notification', 'notification', true);
        $this->notification->commentOnContract($this->comment, $this->application->assignment());
      }
    }

    redirect(site_url('freelance/assignments/view/'.$id).'#message-form');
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
              'bid' => $this->application->bid(), true,
              'upfront_payment' => $this->application->upfrontPayment(),
              'delivery' => $this->application->delivery(),
              'payment' => $this->application->terms()->upfront_payment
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
      if( $this->auth_user->hasVerifiedPaymentMethod() or $this->auth_user->hasEnoughMoney(round(0.1*$this->application->terms()->bid, 2)) )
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
        redirect('freelance/applications/view/'.$job_id.'/'.$provider_id);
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

  public function hireConfirm($job_id)
  {
    $this->job->read($job_id);
    $this->application = $this->job->candidate( $this->auth_user->id );

    if( $this->auth_user->owns($this->application) )
    {
      if( $this->application->is('pending') )
      {
        $this->application->acceptJobOffer();

        $this->load->model('notification', 'notification', true);
        $this->notification->assignmentStarted($this->application->assignment());
        $this->notification->assignmentStartedOwner($this->application->assignment());
        if( $this->application->terms()->upfront_payment > 0 )
        {
          $this->load->model('payment', 'payment', true);
          $this->payment->amount = $this->application->terms()->upfront_payment;
          $this->payment->source_id = $this->application->assignment()->id;
          $this->payment->date = date('Y-m-d H:i:s');
          $this->payment->type = payment::$_TYPES['assignment'];
          $this->payment->site = payment::$_SITES['freelance'];
          $this->payment->note = 'Upfront payment to '.$this->application->provider()->displayName().' for '.$this->application->provider_title;
          $this->payment->save();
  
          $this->notification->creditReceived($this->payment);
          $this->notification->creditSent($this->payment);
        }
        
        $this->session->set_usermsg(2, 'Success! You are now hired for the job!');
        redirect('freelance/assignments');
      }
      else
        $this->session->set_usermsg(9, 'Invalid application status');
      
      redirect();
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a contractor before accepting this job offer.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function releaseDrafts($id = null)
  {
    $this->load->model('candidate', 'application');

    if( !is_null($id) )
    {
      $this->application->read($id);
      $this->application->release();
    }
    elseif( $this->auth_user->mustSee('release_drafts') )
    {
      $list = $this->application->get(array('provider_id' => $this->auth_user->id, 'status' => 'ready'));
      foreach( $list as $cur )
      {
        $this->application->read($cur->id);
        $this->application->release();
      }
      $this->auth_user->recordSystemMessageAction('release_drafts', 'confirm');
    }
    redirect('home/dashboard');
  }

  public function keepDrafts()
  {
    if( $this->auth_user->mustSee('release_drafts') )
      $this->auth_user->recordSystemMessageAction('release_drafts', 'close');
    redirect('home/dashboard');
  }
}
?>
