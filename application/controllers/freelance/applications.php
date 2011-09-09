<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the job application controller
 *
 * Manages job applications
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
    $this->load->model('candidate', 'candidate', true);
    $this->load->model('fr_user', 'fr_user', true);
  }

  protected function myList($tab = 'all', $description = 'All Applications')
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->history->push('freelance/applications/'.$tab.'/');
      
      $data['applicationObject'] = $this->candidate;
      $data['applications'] = $this->candidate->allForUser( $this->auth_user, $tab );

      $data['page'] = 'applications';
      $data['view'] = 'list-view';
      $data['view_tab'] = 'applications/list';
      $data['filter_tab'] = $tab;

      $data['page_title'] = 'My Job Applications';
      $data['page_description'] = $description;
      $data['assets'] = get_assets('freelance/list');

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  function index($tab = 'all')
  {
    $this->$tab();
  }

  public function all()
  {
    $this->myList();
  }

  public function applied()
  {
    $this->myList('applied', 'Sent Applications');
  }

  public function interviewing()
  {
    $this->myList('interviewing', 'Interview in process');
  }

  public function invited()
  {
    $this->myList('invited', 'Invitations to Interview');
  }

  public function archive()
  {
    $this->myList('archive', 'Archive');
  }

  function create($jobID)
  {
    if( $this->auth_user->loggedIn() )
    {
      if ( $this->auth_user->minProfileCompleteness() )
      {
        // check if user has already applied or been rejected
        $this->candidate->read( $this->auth_user->id, $jobID );

        if( !$this->candidate->status or !$this->candidate->isApplied() ) // If withdrawn, can still re-apply
        {
          $this->load->model('assignment', 'assignment', true);
          $this->job->read($jobID);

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
        $this->session->set_usermsg(3, 'Please complete your profile before applying to a job.');
        redirect('home');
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
      $invited = ($this->job->applicationStatus($this->auth_user->id) == candidate::$_APP_STATUS['invited'] );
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
          if( !$this->candidate->saveFile($data) )
            $errors = 'Error uploading file. Please try again.';
        }
      }
      if( !$errors )
      {
        $this->candidate->populate( $this->input );
        $this->candidate->provider_id = $this->auth_user->id;
        $this->candidate->apply();
        $this->candidate->read($this->candidate->provider_id, $this->candidate->job_id, false);
        $this->history->push('freelance/jobs/view/'.$this->job->id.'/');
        $this->load->model('notification', 'notification', true);
        if ($invited)
          $this->notification->invitationAccepted($this->candidate);
        else
        {
          if ($this->candidate->hasCompleted('contact'))
          {
            $this->notification->newCandidate($this->candidate);
          }
        }
      }
      else
      {
        $this->session->set_usermsg(2, 'There was an error submitting your application.'); //@todo
        redirect('freelance/applications/create/'.$this->job->id);
      }

      $msg = 'Success! You have submitted your application.'.$msg_addendum;
      
      if ( $this->candidate->isDraft() )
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

  /**
   * changeBidSubmit submit new bid/upfront payment/time estimate information
   *
   * @param $job_id integer
   *
   * @returns
   */
  public function changeBidSubmit($job_id)
  {
    $this->job->read($job_id);
    $this->load->model('candidate', 'candidate', true);
    $provider_id = $this->input->post('provider_id');
    $this->candidate->read($provider_id, $job_id);

    if (!$this->candidate->isPending())
    {
      // sanitize bid amount
      $this->form_validation->set_rules('bid', 'Bid', 'required|abs');
      $this->form_validation->set_rules('upfront_percent', 'Upfront Payment (percent)', 'clamp_range[0, 100]');

      if ($this->form_validation->run())
      {
        // recalculate
        $_POST['upfront_payment'] = $_POST['bid'] * ($_POST['upfront_percent'] / 100);

        $this->candidate->load($job_id, $provider_id);
        //@todo how is this correct? shouldn't it be read($provider_id, $job_id)?
        //why does it need to be loaded again?
        $this->candidate->populate($this->input);
        $this->candidate->reapply();
        $this->load->model('notification', 'notification', true);

        //$this->notification->updatedCandidate( $this->candidate );
        /* @todo: send an email to the job owner notififying him/her of bid change
        if( $this->candidate->job()->owner()->isClient() and $this->candidate->job()->owner()->prefers(2) )
        {
          $this->candidate->read($this->candidate->provider_id, $this->candidate->job_id);
          $email['user'] = $this->candidate->job()->owner();
          $email['candidate'] = $this->candidate;
          $this->send_email('updated-candidate', $email);
        }
         */
        $this->session->set_usermsg(2, 'Success! Your bid has been updated. Your new bid is now ' . money($_POST['bid']));
      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied invalid bid amounts.');
      }

      redirect('freelance/jobs/view/'.$this->candidate->job()->id);
    }
    else {
      $this->session->set_usermsg(4, 'Sorry, you may not change your bid after a job offer has been made to you.');
      redirect('freelance/jobs/view/'.$this->candidate->job()->id);
    }
  }

  public function withdraw($job_id)
  {
    $this->job->read($job_id);
    $this->load->model('candidate', 'candidate', true);
    $this->candidate->read( $this->auth_user->id, $this->job->id);
    if( $this->auth_user->owns($this->candidate) )
    {
      $this->load->model('candidate', 'candidate', true);
      $this->candidate->read($this->auth_user->id, $this->job->id);

      if ($this->candidate->status == candidate::$_APP_STATUS['pending'])
      {
        $this->load->model('assignment', 'assignment', true);

        $this->load->model('notification', 'notification', true);
        $this->notification->rejectJobOffer($this->candidate, $this->auth_user);

        $this->assignment->load($this->db->from('fr_assignments')->where( array('job_id'=>$job_id, 'provider_id'=>$this->candidate->id) )->get()->row());
        $this->assignment->reason_id = assignment:: $_STATUS['rejected'];
        $this->assignment->end_date = date('Y-m-d H:i:s');
        $this->assignment->save();

        $this->job->status = job::$_STATUS['open'];
        $this->job->save();
      }
      $this->candidate->delete();
      $this->session->set_usermsg(2, 'You have successfully withdrawn your application.');
      redirect($this->history->pop());
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a contractor before withdrawing your application for this job.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function view($job_id, $provider_id)
  {
    $this->job->read($job_id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->load->model('dt_user', 'dt_user', true);
      $this->load->model('comment', 'comment', true);
      $this->dt_user->read($provider_id);
      $this->candidate->read($provider_id, $job_id);
      $data['candidate'] = $this->candidate;
      $data['dt_user'] = $this->dt_user;
      $data['job'] = $this->job;
      $data['comments'] = $this->comment->application( $this->candidate );
      $data['commentObject'] = $this->comment;

      $data['view'] = 'applications/view';
      $data['page'] = 'candidate';
      $data['page_title'] = $this->job->title.' &raquo Candidates';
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

  public function hire($job_id, $provider_id)
  {
    $this->job->read($job_id);
    $this->candidate->read($provider_id, $job_id);
    if( $this->auth_user->owns($this->job) )
    {
      // Allow the client to hire freelancers if he has a verified payment method or has >= 10%
      // of the job budget on his account
      if ($this->auth_user->hasVerifiedPaymentMethod() or $this->auth_user->hasEnoughMoney(round(0.1*$this->candidate->bid, 2)))
      {
        $this->load->model('dt_user', 'dt_user', true);
        $this->load->model('assignment', 'assignment', true);
        $this->load->model('comment', 'comment', true);
        $this->assignment->job_id = $job_id;
  
        $this->dt_user->read($provider_id);
        $data['candidate'] = $this->candidate;
        $data['dt_user'] = $this->dt_user;
        $data['job'] = $this->job;
        $data['taxRate'] = $this->assignment->taxRate();
        $data['feeRate'] = $this->assignment->feeRate();
        $data['comments'] = $this->comment->application( $this->candidate );
        $data['commentObject'] = $this->comment;
  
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
    $provider_id = $this->input->post('provider_id');
    $this->job->read($job_id);

    if( $this->auth_user->owns($this->job) )
    {
      $this->load->model('assignment', 'assignment', true);
      $this->assignment->populate($this->input);
      $this->assignment->start_date = date('Y-m-d H:i:s');
      $this->assignment->save();

      $this->candidate->read($provider_id, $job_id);
      $this->candidate->status = candidate::$_APP_STATUS['pending'];
      // $this->candidate->save();
      $this->db->update('fr_candidates', array('job_id'=>$job_id, 'provider_id'=>$provider_id, 'cover_letter'=>$this->candidate->cover_letter, 'activity_date'=>$this->candidate->activity_date, 'status'=>$this->candidate->status, 'bid'=>$this->candidate->bid, 'upfront_payment'=>$this->candidate->upfront_payment, 'delivery'=>$this->candidate->delivery, 'file'=>$this->candidate->file), array('job_id'=>$job_id, 'provider_id'=>$provider_id));
      
      $this->load->model('comment', 'comment', true);
      $this->comment->populate( $this->input );
      $this->comment->user_id = $this->auth_user->id;
      $this->comment->date = date('Y-m-d H:i:s');
      $this->comment->toApplication($this->candidate);

      $this->load->model('notification', 'notification', true);
      $this->notification->jobOffer($this->job, $this->candidate);

      $this->job->status = $this->input->post('status');
      if( $this->job->status == job::$_STATUS['closed'] ) {
          $this->job->close_date = date('Y-m-d H:i:s');
      }
      $this->job->save();

      $data['data'] = true;
      $this->session->set_usermsg(2, 'You have successfully sent a job offer to '.$this->candidate->displayName().'.');
    }
    else
      $data['data'] = false;

    redirect("freelance/applications/view/$job_id/$provider_id");
  }

  public function hireConfirm($job_id)
  {
    $this->job->read($job_id);
    $provider_id = $this->auth_user->id;
    $this->candidate->read($provider_id, $job_id);

    if( $this->candidate->status = candidate::$_APP_STATUS['pending'] )
    {
      $this->load->model('assignment', 'assignment', true);
      $this->assignment->load($this->db->from('fr_assignments')->where( array('job_id'=>$job_id, 'provider_id'=>$provider_id, 'reason_id' => null) )->get()->row());
      $this->candidate->read($provider_id, $job_id);
      $this->candidate->status = candidate::$_APP_STATUS['hired'];
      $this->candidate->activity_date = date('Y-m-d H:i:s'); // Updating activity date to the date the job offer is accepted
      // $this->candidate->save();
      $this->db->update('fr_candidates', array('job_id'=>$job_id, 'provider_id'=>$provider_id, 'cover_letter'=>$this->candidate->cover_letter, 'activity_date'=>$this->candidate->activity_date, 'status'=>$this->candidate->status, 'bid'=>$this->candidate->bid, 'upfront_payment'=>$this->candidate->upfront_payment, 'delivery'=>$this->candidate->delivery, 'file'=>$this->candidate->file), array('job_id'=>$job_id, 'provider_id'=>$provider_id));

      $this->load->model('notification', 'notification', true);
      $this->notification->assignmentStarted($this->assignment);

      if( $this->assignment->provider()->upfront_payment > 0 )
      {
        $this->load->model('payment', 'payment', true);
        $this->payment->amount = $this->assignment->provider()->upfront_payment;
        $this->payment->source_id = $this->assignment->id;
        $this->payment->date = date('Y-m-d H:i:s');
        $this->payment->type = payment::$_TYPES['assignment'];
        $this->payment->site = payment::$_SITES['freelance'];
        $this->payment->note = 'Upfront payment to '.$this->assignment->provider()->displayName().' for '.$this->assignment->provider_title;
        $this->payment->save();
        if( $this->assignment->provider()->prefers(8) )
          $this->notification->creditReceived($this->payment);
        if( $this->assignment->job()->owner()->prefers(7) )
          $this->notification->creditSent($this->payment);
      }
      $this->job->save();
      $data['data'] = true;
    }
    else
      $data['data'] = false;
    $this->session->set_usermsg(2, 'Success! You are now hired for the job!');
    redirect('freelance/assignments');
  }

  public function interview()
  {
    $redirect_link = $_SERVER['HTTP_REFERER'];
    
    $this->job->read($this->input->post('job_id'));
    $this->candidate->read($this->input->post('provider_id'), $this->job->id);
    $this->load->model('comment', 'comment', true);
    if( $this->auth_user->owns($this->job) or $this->auth_user->hasApplied($this->job) )
    {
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
        $this->load->model('notification', 'notification', true);
        $this->comment->populate( $this->input );
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->toApplication($this->candidate);
        if (!$this->candidate->isHired($this->job) and !$this->candidate->isPending($this->job) and !$this->candidate->isInterviewing($this->job))
          $this->candidate->interview();
        if( $this->candidate->isHired($this->job) ) // if the candidate is hired for this job
        {
          $this->notification->commentOnContract($this->comment, $this->candidate->assignment());
          $redirect_link = 'freelance/assignments/view/'.$this->candidate->assignment()->id.'/#interview-thread';
        }
        elseif( $this->auth_user->owns($this->job) ) // If the user is the owner of the job
        {
          $this->notification->interview($this->comment, $this->candidate);
          $redirect_link = 'freelance/applications/view/'.$this->job->id.'/'.$this->candidate->id.'/#interview-thread';
        }
        elseif( $this->auth_user->id == $this->candidate->provider_id ) // If the user id matches the candidate's provider id
        {
          $this->notification->interview($this->comment, $this->candidate);
          $redirect_link = 'freelance/jobs/view/'.$this->job->id.'/'.$this->candidate->id.'/#interview-thread';
        }
        $this->session->set_usermsg(2, 'Your message has been sent.');
        redirect($redirect_link, true);
      }
      else
      {
        if ( $this->upload->file_size > $confic['max_size'] )
        {
          $this->session->set_usermsg(4, 'Sorry, the file you are attempting to upload is larger than the permitted size. <br />Please make sure the file size
          is smaller than 4 MB and <a class="scroll-to-interview-thread" href="#interview-thread">try again</a>.');
        }
        else 
        {
          $this->session->set_usermsg(4, 'Sorry, we were unable to send your message. There was a problem uploading the file. 
          You may <a class="scroll-to-interview-thread" href="#interview-thread">try again</a>, or contact us by phone (1-888-771-9675) or email (support@hiretheworld.com).');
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

  public function reject($job_id, $provider_id)
  {
    $this->job->read($job_id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->candidate->read($provider_id, $job_id, false);
      $this->candidate->reject();
      $this->load->model('notification', 'notification', true);
      $this->notification->rejectApplication($this->candidate, $this->auth_user);
      $this->session->set_usermsg(2, 'You have successfully rejected the contractor\'s application.');
      redirect('freelance/jobs/view/'.$this->job->id);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before rejecting the contractor\'s application.');
      redirect('users/login');  // checked message and aware of problems
    }
  }
}
?>
