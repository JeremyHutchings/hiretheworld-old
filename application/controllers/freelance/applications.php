<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the job application controller
 *
 * Manages job applications. Use this controller's list function for contractor list pages
 *
 * @package Freelance
 * @subpackage applications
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
  }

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
      $data['sidebar'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function index()
  {
    $this->mine('open');
  }

  public function view($object_id, $provider_id = null)
  {
    if( is_null($provider_id) ) $this->application->read($object_id);
    else $this->application->read( array('provider_id' => $provider_id, 'job_id' => $object_id) );
    
    $job = $this->application->job();
    if( $this->auth_user->id == $this->application->provider_id )
    {
      redirect('freelance/jobs/view/'.$job->id); 
    }
    elseif( $this->auth_user->owns($job) )
    {
      $this->load->model('dt_user', 'dt_user', true);
      $this->load->model('comment', 'comment', true);
      $this->dt_user->read($provider_id);
      $data['application'] = $this->application;
      $data['candidate'] = $this->application->provider();
      $data['dt_user'] = $this->dt_user;
      $data['job'] = $job;
      $data['comments'] = $this->comment->application( $this->application );
      $data['commentObject'] = $this->comment;

      $data['view'] = 'applications/view';
      $data['page'] = 'candidate';
      $data['page_title'] = $job->title.' &raquo Candidates';
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/applications/view');

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before viewing the contractor\'s application.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  function create($jobID)
  {
    if( $this->auth_user->loggedIn() )
    {
      // check if user has already applied or been rejected
      $this->job->read($jobID);
      $this->application = $this->job->candidate( $this->auth_user->id );
      if( !$this->application->status or !$this->application->isApplied() ) // If withdrawn, can still re-apply
      {
        $this->load->model('assignment', 'assignment', true);

        if ($this->auth_user->id != $this->job->owner_id)
        {
          $data['job'] = $this->job;
          $data['deliveries'] = prepare_for_dropdown(candidate::$_DELIVERY);
          $data['assignment'] = $this->assignment;

          $data['assets'] = get_assets('freelance/applications/form');
          $data['page_title'] ='Apply for '.$this->job->title;
          $data['page_description'] = '';
          $data['view'] = 'applications/form';
          $data['page'] = 'form';
          $this->load->view('includes/main', $data);
        }
        else
        {
          $this->session->set_usermsg(4, 'You cannot apply to a job you have created.');
          redirect('freelance/jobs/view/'.$jobID);
        }
      }
      else
      {
        $this->session->set_usermsg(3, 'You\'ve already applied to this job!');
        redirect('freelance/jobs/view/'.$jobID);
      }
    }
    else
    {
      $this->history->push('freelance/applications/create/'.$jobID);
      $this->session->set_usermsg(9, 'Please log in or register a HiretheWorld account to apply to a job.');
      redirect('users/login');
    }

  }

  /**
   * add Submits a new job application.
   *
   * @param string $redirect
   * @access public
   * @return void
   */
  public function add()
  {
    $this->job->read($this->input->post('job_id'));
    if ($this->auth_user->id == $this->job->owner_id)
    {
      $this->session->set_usermsg(4, 'You cannot apply to a job you have created.');
      redirect('freelance/jobs/view/'.$this->input->post('job_id'));
      return;
    }

    $errors = false;

    $msg_addendum = '';
    
    $this->load->model('fr_user', 'fr_user', true);
    $this->fr_user->read($this->auth_user->id);
    $this->fr_user->addInterest(); // Automatically add freelance to your list of interests when you apply to a job
    $this->auth_user->addType('Provider'); // Automatically activate your freelancer account when you apply to a job
    if( !$this->auth_user->hasCompleted('contact') )
    {
      $msg_addendum = ' However, before you can be hired, please fill out your <a href="'.site_url('users/contactInformation').'">contact information</a> so the employer can know who you are.';
      $this->history->push('users/contactInformation');
    }

    $this->form_validation->set_rules('bid', 'Your Bid', 'required|abs|round[2]');
    $this->form_validation->set_rules('upfront_percent', 'Upfront Payment (percent)', 'clamp_range[0, 100]');
    if ($this->form_validation->run())
    {
      $this->load->model('candidate', 'candidate', true);
      $this->load->model('file');
      $invited = $this->job->candidate($this->auth_user->id)->is('invited');
      //TODO: Make the file upload section correspond to P2P logic
      if( $_FILES['attachment']['name'] != '' )
      {
        $config['upload_path'] = './application/tmp/';
        $config['max_size'] = '5120';
        $config['encrypt_name'] = true;
        $config['allowed_types'] = '*';
        $this->load->library('upload', $config);
        if( !$this->upload->do_upload('attachment') )
          $errors = $this->upload->display_errors();
        else
        {
          $data = $this->upload->data();
        }      
      }
      if( !$errors )
      {
        // $this->application->populate( $this->input );
        // $this->application->provider_id = $this->auth_user->id;
        $this->application->createNew( $this->job->id, $this->auth_user->id, $this->input );
        if ( isset($data) ) 
        {
          $this->file->type = $this->file->type('fjaf')->id;
          $this->file->source_id = $this->application->id; 
          $this->file->save($data, true);            
        }
        $this->history->push('freelance/jobs/view/'.$this->job->id.'/');
        $this->load->model('notification', 'notification', true);
        if ($invited)
          $this->notification->invitationAccepted($this->application);
        else
        {
          if ($this->application->provider()->hasCompleted('contact'))
          {
            $this->notification->newCandidate($this->application);
          }
        }
      }
      else
      {
        $this->session->set_usermsg(2, 'There was an error submitting your application.'); //@todo
        redirect('freelance/applications/create/'.$this->job->id);
      }

      $msg = 'Success! You have submitted your application.'.$msg_addendum;
      
      if ( $this->application->is('draft') )
        $this->session->set_usermsg(3, $msg);
      else
        $this->session->set_usermsg(2, $msg);
    }
    else
    {
      // shouldn't get to here
      $this->session->set_usermsg(4, 'You have supplied an invalid budget.');
    }
    redirect();
  }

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
      $this->application->reject();
      
      $this->load->model('notification', 'notification', true);
      $this->notification->rejectApplication($this->application, $this->auth_user);
      
      $this->session->set_usermsg(2, 'You have successfully rejected the contractor\'s application.');
      redirect('freelance/jobs/view/'.$this->job->id);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before rejecting the contractor\'s application.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function interview()
  {
    $redirect_link = $_SERVER['HTTP_REFERER'];
    
    $this->job->read($this->input->post('job_id'));
    if( $this->auth_user->owns($this->job) or $this->auth_user->hasApplied($this->job) )
    {
      $this->application = $this->job->candidate( $this->input->post('provider_id') );
      $this->load->model('comment', 'comment', true);
      $this->load->model('file');
      
      $errors = false;
      if( trim($_FILES['attachment']['name']) !='' )
      {
        $config['upload_path'] = './application/tmp/';
        $config['max_size'] = '5120';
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
        $this->load->model('notification', 'notification', true);
        $this->comment->populate( $this->input );
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->toApplication($this->application);
        if ( isset($data) ) 
        {    
          $this->file->type = $this->file->type('cf')->id;
          $this->file->source_id = $this->comment->id;
          $this->file->save($data, true);
        }
        // Update last activity date of the application object and change application status to 'interviewing' if necessary
        $this->application->interview();

        if( $this->application->is('hired') ) // if the candidate is hired for this job
          $this->notification->commentOnContract($this->comment, $this->application->assignment());
        else
          $this->notification->interview($this->comment, $this->application);

        $this->session->set_usermsg(2, 'Your message has been sent.');
        redirect($redirect_link, true);
      }
      else
      {
        if ( $this->upload->file_size > $config['max_size'] )
        {
          $this->session->set_usermsg(4, 'Sorry, the file you are attempting to upload is larger than the permitted size. <br />Please make sure the file size
          is smaller than 4 MB and <a class="scroll-to-interview-thread" href="#message-form">try again</a>.');
        }
        else 
        {
          $this->session->set_usermsg(4, 'Sorry, we were unable to send your message. There was a problem uploading the file. 
          You may <a class="scroll-to-interview-thread" href="#message-form">try again</a>, or contact us by phone (1-888-771-9675) or email (support@hiretheworld.com).');
        }
        redirect($redirect_link, true);
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the employer of this job or a contractor who applied for this job to continue.');
      redirect('users/login');
    }
  }

  /**
   * changeBidSubmit submit new bid/upfront payment/time estimate information
   *
   * @param $job_id integer
   *
   * @returns
   */
  public function changeBidSubmit($job_id)
  {
    $new_message = false;
    $this->job->read($this->input->post('job_id'));
    $this->application = $this->job->candidate( $this->auth_user->id );
    if( $this->application->exists() )
    {
    /***************************

             Interview

    ****************************/
      if ($this->input->post('body') != NULL and ($this->auth_user->owns($this->job) or $this->auth_user->hasApplied($this->job)))
      {
        
        $this->load->model('comment', 'comment', true);
        $this->load->model('file');

        $errors = false;
        if( trim($_FILES['attachment']['name']) !='' )
        {
          $config['upload_path'] = './application/tmp/';
          $config['max_size'] = '5120';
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
          $this->load->model('notification', 'notification', true);
          $this->comment->populate( $this->input );
          $this->comment->user_id = $this->auth_user->id;
          $this->comment->date = date('Y-m-d H:i:s');
          $this->comment->toApplication($this->application);
          if ( isset($data) ) 
          {    
            $this->file->type = $this->file->type('cf')->id;
            $this->file->source_id = $this->comment->id;
            $this->file->save($data, true);
          }
          // Update last activity date of the application object and change application status to 'interviewing' if necessary
          $this->application->interview();

          if( $this->application->is('hired') ) // if the candidate is hired for this job
            $this->notification->commentOnContract($this->comment, $this->application->assignment());
          else
            $this->notification->interview($this->comment, $this->application);
          
          $this->session->set_usermsg(2, 'Your message has been sent.');
          $new_message = true;
        }
        else
        {
          if ( $this->upload->file_size > $config['max_size'] )
          {
            $this->session->set_usermsg(4, 'Sorry, the file you are attempting to upload is larger than the permitted size. <br />Please make sure the file size
            is smaller than 4 MB and <a class="scroll-to-interview-thread" href="#message-form">try again</a>.');
          }
          else 
          {
            $this->session->set_usermsg(4, 'Sorry, we were unable to send your message. There was a problem uploading the file. 
            You may <a class="scroll-to-interview-thread" href="#message-form">try again</a>, or contact us by phone (1-888-771-9675) or email (support@hiretheworld.com).');
          }
        }
      }
      /***************************

               ChangeBid

      ****************************/
      if( $this->application->allowBidChange() )
      {
        // sanitize bid amount
        $this->form_validation->set_rules('bid', 'Bid', 'required|abs');
        $this->form_validation->set_rules('upfront_percent', 'Upfront Payment (percent)', 'clamp_range[0, 100]');
  
        if ($this->form_validation->run())
        {
          $this->application->createNew($job_id, $this->auth_user->id, $this->input);
          $this->load->model('notification', 'notification', true);
          if ($this->application->is('interviewing'))
          { 
            $this->notification->jobBidChange($this->job, $this->application);
          }
          //$this->notification->updatedCandidate( $this->application );
          /* @todo: send an email to the job owner notififying him/her of bid change
          if( $this->application->job()->owner()->isClient() and $this->application->job()->owner()->prefers(2) )
          {
            $this->application->read($this->application->provider_id, $this->application->job_id);
            $email['user'] = $this->application->job()->owner();
            $email['candidate'] = $this->application;
            $this->send_email('updated-candidate', $email);
          }
           */
          $this->session->set_usermsg(2, 'Success! Your bid has been updated. Your new bid is ' . $this->application->bid('short'));
        }
        else
        {
          if(!$new_message)
            $this->session->set_usermsg(4, 'You have supplied invalid bid amounts.');
        }
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, you may not change your bid after a job offer has been made to you.');
      }
      redirect('freelance/jobs/application/'.$this->application->job()->id);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a contractor who applied for this job to continue.');
      redirect('users/login');
    }
  }

  public function hire($job_id, $provider_id)
  {
    $this->job->read($job_id);
    $this->application = $this->job->candidate( $provider_id );
    if( $this->auth_user->owns($this->job) )
    {
      // Allow the client to hire freelancers if he has a verified payment method or has >= 10%
      // of the job budget on his account
      if( $this->auth_user->hasVerifiedPaymentMethod() or $this->auth_user->hasEnoughMoney(round(0.1*$this->application->bid, 2)) )
      {
        $this->load->model('dt_user', 'dt_user', true);
        $this->load->model('assignment', 'assignment', true);
        $this->load->model('comment', 'comment', true);
        $this->assignment->job_id = $job_id;
  
        $this->dt_user->read($provider_id);
        $data['assignment'] = $this->assignment;
        $data['application'] = $this->application;
        $data['candidate'] = $this->application->provider();
        $data['comments'] = $this->comment->application( $this->application );
        $data['commentObject'] = $this->comment;
        $data['dt_user'] = $this->dt_user;
        $data['job'] = $this->job;
        $data['taxRate'] = $this->assignment->taxRate();
        $data['feeRate'] = $this->assignment->feeRate();
  
        $data['view'] = 'applications/view';
        $data['page'] = 'hire';
        $data['page_title'] = $this->job->title.' &raquo Hire Candidate';
        $data['page_description'] = '';
        $data['assets'] = get_assets('freelance/applications/hire');
  
        $this->load->view('includes/main', $data);
      }
      else
      {
        $a = '<a href="' . HTW . '/financials/payments/">';
        $this->session->set_usermsg(9, 'Please add a '.$a.'payment method</a> and start a '.$a.'payment method verification</a> process before hiring the contractor.');
        redirect('freelance/applications/view/'.$job_id.'/'.$provider_id);
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before hiring the contractor.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function hireSubmit()
  {
    $job_id = $this->input->post('job_id');
    $this->job->read($job_id);

    if( $this->auth_user->owns($this->job) )
    {
      $provider_id = $this->input->post('provider_id');
      $title = $this->input->post('provider_title');

      $this->application = $this->job->candidate( $provider_id );
      $this->load->model('comment', 'comment', true);
      
      $errors = false;
      if( trim($_FILES['attachment']['name']) !='' )
      {
        $config['upload_path'] = './application/tmp/';
        $config['max_size'] = '5120';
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
          if( !$this->comment->saveFile($data) )
            $errors = true;
        }
      }
      
      if( !$errors )
      {
        $this->comment->populate( $this->input );
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->date = date( 'Y-m-d H:i:s' );
        $this->comment->toApplication( $this->application );
      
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
        if ( $this->upload->file_size > $config['max_size'] )
        {
          $this->session->set_usermsg(4, 'Sorry, the file you are attempting to upload is larger than the permitted size. <br />Please make sure the file size
          is smaller than 4 MB and <a class="scroll-to-interview-thread" href="#message-form">try again</a>.');
        }
        else 
        {
          $this->session->set_usermsg(4, 'Sorry, we were unable to send your message. There was a problem uploading the file. 
          You may <a class="scroll-to-interview-thread" href="#message-form">try again</a>, or contact us by phone (1-888-771-9675) or email (support@hiretheworld.com).');
        }
      }
    }

    redirect("freelance/applications/view/$job_id/$provider_id");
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
        
        if( $this->application->upfront_payment > 0 )
        {
          $this->load->model('payment', 'payment', true);
          $this->payment->amount = $this->application->upfront_payment;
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
}
?>
