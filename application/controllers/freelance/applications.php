<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the job application controller
 *
 * Manages job applications. Use this controller's list function for contractor list pages
 *
 * @package Freelance
 * @subpackage Posting
 */
class Applications extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->helper( array('form', 's3_auth') );
    $this->load->library('form_validation');
    $this->load->library('operation');
    $this->load->model('job', 'job', true);
    $this->load->model('contract', 'application', true);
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
      return;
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
    if ($this->application->is('invited'))
    {
      redirect('freelance/jobs/'.$job_id);
      return;
    }

    if( $this->application->exists() )
    {
      $this->auth_user->setVisit($this->job);
      // Redirect draft applications to the application form
      if ($this->application->is('draft'))
      {
        redirect('freelance/applications/create/'.$job_id);
        return;
      }

      $this->load->model('assignment', 'assignment', true);
      $this->load->model('comment', 'comment', true);
      $this->load->model('comment', 'job_comment', true);
      $this->load->model('comment', 'parent_comment', true);

      $this->load->model('contract_terms');
      $this->load->model('file');

      $data['job'] = $this->job;
      $data['application'] = $this->application;
      $data['commentObject'] = $this->comment;

      $data['job_comments'] = $this->job->comments($this->auth_user->isAdministrator());
      $data['job_commentObject'] = $this->job_comment;
      $data['job_parentObject'] = $this->parent_comment;

      $data['assignment'] = $this->assignment;
      $data['fileObj'] = $this->file;

      $data['comments'] = $this->comment->application( $this->application );
      $data['deliveries'] = prepare_for_dropdown(contract_terms::$_DELIVERY);

      $data['assets'] = get_assets('freelance/applications/view');
      $data['view'] = 'applications/view';
      $data['page'] = 'application';
      $data['page_title'] = $this->job->title.' &raquo Application';
      $data['page_description'] = '';
      $data['IncludeSessionID'] = true;

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as freelancer to view your job application.');
      redirect('users/login');  // checked message and aware of problems
      return;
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
      $this->session->set_usermsg(4, 'You cannot apply to a project you have created.');
      redirect(createFreelanceJobURL($this->job));
      return;
    }
    elseif( !$this->job->acceptsApplications() )
    {
      $this->session->set_usermsg(4, 'This project doesn\'t accept applications.');
      redirect(createFreelanceJobURL($this->job));
      return;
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
        or $this->application->is('invited')
        or $this->application->is('applied') )
      {
        $this->load->model('contract_terms');
        $this->load->model('file');
        $this->load->model('country', 'country', true);

        // #3333 reverted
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

        $data['captcha'] = $this->recaptcha->get_html('en', $this->input->server('HTTPS'));
        $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(3, 'You\'ve already applied to this project!');
        redirect('freelance/applications/view/'.$jobID);
        return;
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
    if($this->auth_user->id == $this->job->owner_id )
    {
      $ret = array(
        'success' => false,
        'message' => 'You cannot apply to a project you have created.'
      );
    }
    elseif(!$this->job->exists())
    {
      $ret = array(
        'success' => false,
        'message' => 'This project does not exist.'
      );
    }
    elseif( !$this->auth_user->loggedIn() )
    {
      $ret = array( 'success' => false );
    }
    else
    {
      $terms = array('upfront_payment' => 0);
      if($this->input->post('upfront_payment'))
        $terms['upfront_payment'] = $this->input->post('upfront_payment');
      if($this->input->post('upfront_percent'))
        $terms['upfront_percent'] = $this->input->post('upfront_percent');
      if($this->input->post('bid'))
        $terms['bid'] = $this->input->post('bid');
      if($this->input->post('delivery'))
        $terms['delivery'] = $this->input->post('delivery');
      else
        $terms['delivery'] = $this->job->duration;
      $coverLetter = ($this->input->post('cover_letter')) ? $this->input->post('cover_letter') : '';
      $coverLetter = trim($coverLetter);

      // default to 10 years. for user testing (or until Evan gets angry calls)
      $terms['expiry_date']        = ($this->input->post('expiry_date'))        ? $this->input->post('expiry_date') : dbtime(strtotime('+10 years'));
      $terms['job_type']           = ($this->input->post('job_type'))           ? $this->input->post('job_type') : $this->job->type;
      $terms['workload']           = ($this->input->post('workload'))           ? $this->input->post('workload') : $this->job->workload;
      $terms['project_timeline']   = ($this->input->post('project_timeline'))   ? $this->input->post('project_timeline') : $this->job->project_timeline;
      $terms['interval']           = ($this->input->post('interval'))           ? $this->input->post('interval') * 60000 : $this->job->interval;
      $terms['position_title']     = ($this->input->post('provider_title'))     ? $this->input->post('provider_title') : $this->job->title;
      $terms['unit_name']          = ($this->input->post('unit_name'))          ? $this->input->post('unit_name') : $this->job->unit_name;

      // Forcing standard settings
      if($terms['job_type'] == 'h')
      {
        if($this->input->post('auto-billing') == 's')
        {
          $terms['project_timeline'] = 1;
          $terms['interval'] = 10 * 60000;
        }
      }
      else
      {
        $terms['project_timeline'] = 0;
        $terms['interval'] = 0;
      }

      if( isset($terms['delivery']) )
      {
        $start = dbdate();
        if( isset($this->job->estimated_start_date) )
        {
          $start = $this->job->estimated_start_date;
        }

        $this->load->model_only('contract_terms');
        $terms['estimated_end_date'] = dbdate(strtotime('+' . contract_terms::$_DELIVERY_DAYS[$terms['delivery']] . ' days', strtotime($start)));
      }
      else
      {
        $input_estimated_end_date = $this->input->post('estimated_end_date');
        if( !empty($input_estimated_end_date) )
        {
          $estimated_end_date = $this->input->post('estimated_end_date');
          $terms['estimated_end_date'] = ( !empty($estimated_end_date) ) ? $this->input->post('estimated_end_date') : $this->job->estimated_end_date;
        }
        else
        {
          $terms['estimated_end_date'] = dbdate(strtotime($this->input->post('deadline')));
        }
      }

      // Save draft application. If the file upload fails, the application will remain draft
      $this->application = $this->application->saveDraft( $this->job->id, $this->auth_user->id, $coverLetter, $terms );

      if($this->application === false)
      {
        $ret = array( 'success' => false );
      }
      else
      {

        $ret = array(
          'success' => true,
          'message' => 'Your application draft has been saved.',
          'application_id' => $this->application->id
        );

        $this->auth_user->logClassMessage(htw_user::$_LOG_TYPES['draft_application']);

        $this->load->model('comment');

        // Save a comment only if there is something to upload or there is a text
        $save_comment = ( !empty($coverLetter)  || (!empty( $_FILES ) and !empty($_FILES['attachment']['name'])) );

        // Delete existing interview comments
        $this->comment->deleteApplicationComments($this->application);

        // Save new cover letter if there is one
        $this->comment->clear();
        $this->comment->user_id = $this->auth_user->id;

        $this->comment->date = dbtime();
        $this->comment->body = $coverLetter;

        if( $save_comment )
        {
          $this->comment->toApplication($this->application);
          $this->comment->save();
        }

        // Save file if necessary
        if( !empty( $_FILES ) and !empty($_FILES['attachment']['name']) )
        {
          $this->load->model('file');
          $ret = $this->file->upload('attachment', $this->comment, 'cf');
        }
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

    if( !$this->job->exists() )
    {
      $this->session->set_usermsg(4, 'This project does not exist.');
      redirect();
      return;
    }

    // Ownership check
    if( $this->auth_user->id == $this->job->owner_id )
    {
      $this->session->set_usermsg(4, 'You cannot apply to a project you have created.');
      redirect(createFreelanceJobURL($this->job));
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
        return;
      }

    }

    // Automatically add freelance to your list of candidate's interests
    $this->load->model('fr_user', 'fr_user', true);
    $this->fr_user->read($this->auth_user->id);
    $this->fr_user->addInterest();

    // Saving the application
    $ret = $this->saveDraft();

    if( $ret['success'] )
    {
      // If the user hasn't agreed to the expectations page, make them.
      if ($this->auth_user->mustSee('expectations','confirm'))
      {
        if( array_key_exists('application_id', $ret) and !empty($ret['application_id']) )
          $application_id = $ret['application_id'];
        else
          $application_id = null;

        redirect('home/expPage/' . $this->job->id . '/' . $application_id);
        return;
      }

      //if this is the users first application set up email incase they don't get hired
      if($this->fr_user->numberOfJobsApplied('all')==1)
      {
        $this->load->model(array('Subscription','SystemLog'));
        $this->Subscription->add($this->application->provider_id, 'Contract', SystemLog::getMessageOffset('Contract', Contract::$_LOG_TYPES['first_application']), $this->application->id, 1, true, Subscription::generateTrigger(2));
        $this->application->logClassMessage(Contract::$_LOG_TYPES['first_application']);
      }

      //If this is the first applicant of the users first job, send an email
      if($this->job->numberOfCandidates()==0 && $this->job->owner()->numberOfJobs()==1)
      {
        $this->load->model('notification', 'notification', true);
        $this->load->helper('email');
        $data['user'] = $this->job->owner();
        $data['subject'] = 'You’ve Received Your First Applicant!';
        $data['view'] = 'emails/job-first-applicant';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['job'] = $this->job;
        $data['email_type'] = 88;
        sendEmail($data, false);
      }

      // If there were no errors, release the application
      $this->application->apply();
      $this->auth_user->watch($this->job);
      $this->session->set_usermsg(2, 'Success! You have submitted your application.');
      $this->auth_user->logClassMessage(htw_user::$_LOG_TYPES['applied_to_job'], json_encode(array('job_id' => $this->job->id)));
      $this->job->owner()->logClassMessage(htw_user::$_LOG_TYPES['got_an_application'], json_encode(array('job_id' => $this->job->id)));
      redirect('freelance/applications/view/'.$this->job->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(2, $ret['message']);
      redirect('freelance/applications/create/'.$this->job->id);
      return;
    }

  } // save

  // This function just finishes an application after agreeing to terms.  It's the last half of the save function.
  // @todo Make the save function call this function instead of maintaining two copies of the code
  public function finishApplication($applicationid)
  {

      $this->application->clear();
      $this->application->read($applicationid);
      $this->job->clear();
      $this->job->read($this->application->job_id);
      $this->load->model('fr_user', 'fr_user', true);
      $this->fr_user->read($this->auth_user->id);

      //if this is the users first application set up email incase they don't get hired
      if($this->fr_user->numberOfJobsApplied('all')==1)
      {
        $this->load->model(array('Subscription','SystemLog'));
        $this->Subscription->add($this->application->provider_id, 'Contract', SystemLog::getMessageOffset('Contract', Contract::$_LOG_TYPES['first_application']), $this->application->id, 1, true, Subscription::generateTrigger(2));
        $this->application->logClassMessage(Contract::$_LOG_TYPES['first_application']);
      }

      //If this is the first applicant of the users first job, send an email
      if($this->job->numberOfCandidates()==0 && $this->job->owner()->numberOfJobs()==1)
      {
        $this->load->model('notification', 'notification', true);
        $this->load->helper('email');
        $data['user'] = $this->job->owner();
        $data['subject'] = 'You’ve Received Your First Applicant!';
        $data['view'] = 'emails/job-first-applicant';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['job'] = $this->job;
        $data['email_type'] = 88;
        sendEmail($data, false);
      }

      $this->application->apply();
      $this->auth_user->watch($this->job);
      $this->session->set_usermsg(2, 'Success! You have submitted your application.');
      $this->auth_user->logClassMessage(htw_user::$_LOG_TYPES['applied_to_job'], json_encode(array('job_id' => $this->job->id)));
      $this->job->owner()->logClassMessage(htw_user::$_LOG_TYPES['got_an_application'], json_encode(array('job_id' => $this->job->id)));
      redirect('freelance/applications/view/'.$this->job->id);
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
        $this->auth_user->logClassMessage(htw_user::$_LOG_TYPES['withdrew_from_job'], json_encode(array('job_id' => $this->job->id)));
        $this->session->set_usermsg(2, 'You have successfully withdrawn your application.');
      }
      else
        $this->session->set_usermsg(9, 'You can\'t withdraw this application.');

      redirect();
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a freelancer before withdrawing your application for this project.');
      redirect('users/login');  // checked message and aware of problems
      return;
    }

  }

  public function deleteDraft($job_id)
  {
    $this->job->read($job_id);
    $application = $this->job->candidate( $this->auth_user->id );
    if( $this->auth_user->owns($application) )
    {
      if( $application->allowWithdraw() )
      {
        $application->delete();
        $this->session->set_usermsg(2, 'You application draft was deleted.');
      }
      else
        $this->session->set_usermsg(9, 'You can\'t delete this application draft.');

      redirect();
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a freelancer before deleten your draft application.');
      redirect('users/login');  // checked message and aware of problems
      return;
    }

  }

  public function declineInvitation($job_id)
  {
    $this->job->read($job_id);
    $application = $this->job->candidate( $this->auth_user->id );
    if( $this->auth_user->owns($application) )
    {
      if( $application->allowWithdraw() )
      {
        $application->declineInvitation();
        $this->session->set_usermsg(2, 'You have declined the invitation.');
      }
      else
        $this->session->set_usermsg(9, 'You can\'t decline this invitation.');

      redirect();
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a freelancer before declining an invitation for this project.');
      redirect('users/login');  // checked message and aware of problems
      return;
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

        $this->session->set_usermsg(2, 'You have successfully rejected the freelancer\'s application.');
        redirect('freelance/jobs/applicants/' . $this->job->id);
        return;
      }
      else
      {
        $this->session->set_usermsg(4, 'You can not reject a hired freelancer.');
        redirect('freelance/jobs/applicants/' . $this->job->id);
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer before rejecting the freelancer\'s application.');
      redirect('users/login');  // checked message and aware of problems
      return;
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

      $this->session->set_usermsg(2, 'You have successfully restored the freelancer\'s application.');
      redirect('freelance/jobs/applicants/' . $this->job->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer before rejecting the freelancer\'s application.');
      redirect('users/login');  // checked message and aware of problems
      return;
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
      $has_files = false;

      $this->comment->populate( $this->input );
      $this->comment->user_id = $this->auth_user->id;
      $this->comment->date = dbtime();
      $this->comment->toApplication($this->application);

      // Update the activity date.
      $this->application->saveActivity();

      if( !empty( $_FILES ) and !empty($_FILES['attachment']['name']) )
      {
        $has_files = true;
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
        $success = $is_success;
      }

      if( $success and $has_files )
      {
        $this->application->logClassMessage(Contract::$_LOG_TYPES['file_uploaded'],
          json_encode(array(
            'job_id'        => $this->application->job_id,
            'assignment_id' => $this->application->assignment()->id
            )));
      }

      if( $success )
      {
        return array('success' => true);
      }
      else
      {
        $this->comment->delete();
        return array(
          'success' => false,
          'action' => 'error',
          'message' => 'There was a problem uploading the file'.$file_list
        );
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the employer of this project or a freelancer who applied for this project to continue.');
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
    if ((trim($this->input->post('body')) != '') || (isset($_FILES['attachment']['name']) && (trim($_FILES['attachment']['name']) != '')))
    {
      $ret = $this->saveComment();

      if( $ret['success'] === true )
      {
        if (isset($_FILES['attachment']) && trim($_FILES['attachment']['name']) != '')
        {
          $this->comment->logClassMessage(comment::$_LOG_TYPES['file_comment']);
        }
        // Update last activity date of the application object and change application status to 'interviewing' if necessary
        $this->application->interview();
        $this->load->model('notification', 'notification', true);
        $this->notification->interview($this->comment, $this->application);
      }
    }
    else
    {
      $ret = array('success' => false);
    }

    $this->load->view('ajax-response', array('data' => json_encode($ret)));
    return;
  }

  public function contractCommentSubmit($id)
  {
    // If it's an array, we have multiple files.  Otherwise, we probably just have one file.
    if( isset($_FILES['attachment']) && is_array($_FILES['attachment']['name']) )
    {
      //These loops cycle through the files array and removes files without names.
      foreach ($_FILES['attachment'] as $key => $value) {
        foreach ($value as $key2 => $value2) {
          if(trim($value2) == ''){
            unset($_FILES['attachment'][$key][$key2]);
            $_FILES['attachment'][$key] = array_values($_FILES['attachment'][$key]);
          }
        }
      }

      // if still have files left, set to true.  Otherwise, set to false.
      $has_files = !empty($_FILES['attachment']['name']);
    }
    else
    {
      // If we have an array of strings, if the first string of the array isn't blank, set to true.
      // Otherwise false.
      $has_files =  isset($_FILES['attachment']) && trim($_FILES['attachment']['name']) != '';
    }

    if( trim($this->input->post('body')) != '' or $has_files)
    {
      $data = $this->saveComment();

      if ($data['success'] === true)
      {
        $this->load->model('notification', 'notification', true);
        $this->load->model('file', 'file', true);

        if ($has_files)
        {
          $this->comment->logClassMessage(comment::$_LOG_TYPES['file_comment_workroom']);
        }

        $this->notification->commentOnContract($this->comment, $this->application->assignment());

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
      else
      {
        $data['success'] = false;
      }

    }
    else
    {
      $data['success'] = false;
    }

    $this->load->view('ajax-response', array('data' => json_encode($data)));
    return;
  }

  // The AJAX cover letter save function.  Called when editing a cover letter.
  public function ajaxSaveCoverLetter()
  {
    $this->load->model('comment');
    $this->application->read($this->input->post('application_id'));

    $hired = ($this->application->is('hired') or $this->application->is('completed') or $this->application->is('finalized'));

    if ($this->auth_user->exists() && $this->application->exists() && !$hired && ($this->application->provider_id == $this->auth_user->id))
    {
      $coverLetter = ($this->input->post('cover_letter')) ? $this->input->post('cover_letter') : '';
      $coverLetter = trim($coverLetter);
      $this->application->saveCoverLetter($coverLetter);

      $save_comment = ( !empty($coverLetter)  || (!empty( $_FILES ) and !empty($_FILES['attachment']['name'])) );

      // Get latest comment
      $comments = $this->comment->application($this->application, array('comments.date'=>'desc'), array('comments.user_id'=> $this->auth_user->id), 1);
      if(count($comments) > 0)
      {
        $this->comment->load($comments[0]);
        $this->comment->deleted = 1;
        $this->comment->save();
      }

      // Save new cover letter if there is one
      $this->comment->clear();
      $this->comment->user_id = $this->auth_user->id;

      $this->comment->date = dbtime();
      $this->comment->body = $coverLetter;

      if( $save_comment )
      {
        $this->comment->toApplication($this->application);
        $this->comment->save();
      }

      $ret = array('success' => true);

      // Save file if necessary
      if( !empty( $_FILES ) and !empty($_FILES['attachment']['name']) )
      {
        $this->load->model('file');
        $ret = $this->file->upload('attachment', $this->comment, 'cf');
      }

      $this->load->view('ajax-response', array('data' => json_encode($ret)));
    }

    else
    {
      $ret = array('success' => false);
      $this->load->view('ajax-response', array('data' => json_encode($ret)));
    }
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

    $terms = $this->application->terms();

    $bid = $this->input->post('bid');
    $upfront = $this->input->post('upfront_payment');
    $delivery = $this->input->post('delivery');
    if( $ret['success'] and ( !empty($bid) or !empty($upfront) or !empty($delivery) ) and ($this->input->post('bid') != $terms->bid or $this->input->post('upfront_payment') != $terms->upfront_payment or $this->input->post('delivery') != $terms->delivery) )
    {
      if( $this->auth_user->hasApplied($this->job) )
      {
        if( $this->application->allowBidChange() )
        {
          // sanitize bid amount
          $this->form_validation->set_rules('bid', 'Bid', 'abs|clamp_range[0, 50000]|round[2]');
          $this->form_validation->set_rules('upfront_payment', 'Upfront Payment', 'abs|clamp_range[0, 50000]|round[2]|parseNumber');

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


            if($this->application->changeTerms($terms, $this->comment))
            {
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
            'message' => 'Sorry, you may not change your bid after a project offer has been made to you.'
          );
      }
      else
      {
        $this->session->set_usermsg(9, 'Please log in as a freelancer who applied for this project to continue.');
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

  public function hire()
  {
    $job_id = $this->input->post('job_id');
    $this->job->read($job_id);
    $this->application->read($this->input->post('application_id'));

    if( !$this->auth_user->owns($this->job) && !$this->auth_user->owns($this->application) )
    {
      $this->session->set_usermsg(4, 'Please log in as a freelancer or an employer to confirm an application.');
      redirect('freelance/jobs/view/' . $job_id);
      return;
    }

    if($this->input->post('terms_id') != $this->application->terms()->id)
    {
      $this->session->set_usermsg(9, 'The terms has changed. Please review the new terms before confirming.');

    }
    else if( $this->application->terms()->user_id != $this->auth_user->id && !$this->application->terms()->isExpired()
      && !$this->application->is('hired'))
    {
      // Allow the client to hire freelancers if he has a verified payment method or has >= 10%
      // of the job budget on his account
      $this->load->model_only('Ledger');
      $employer = $this->job->owner();

      $this->load->model( 'paymentmethod', 'paymentMethod', true );
      // If there exists a payment_method_id in the post,
      // let's try to read that payment method and use it
      // to pay
      if( is_numeric( $this->input->post('payment_method_id') ) )
      {
        $this->paymentMethod->read( $this->input->post('payment_method_id') );
      }

      // Payment method exists or do we need to create a new one
      if( !$this->paymentMethod->exists() and $this->input->post('cardNumber') )
      {
        $payment_info = $this->input->post();
      }
      elseif( $this->paymentMethod->exists() )
      {
        $payment_info = $this->paymentMethod->id;
      }
      else
      {
        $payment_info = true;
      }

      // Leave the job open
      $this->job->openPosting();

      $hire_ok = true;
      // $assignment will not exist, but we will pre-initialize if
      // so that the start date will be valid so that we can
      // calculate the fee and tax rates.  Do NOT save $assignment!
      $assignment = $this->application->assignment();
      $assignment->job_id = $this->application->job_id;
      $assignment->provider_id = $this->application->provider_id;
      $assignment->application_id = $this->application->id;
      $assignment->start_date = dbtime();
      $assignment->end_date = null;

      // Save the provider title
      $this->application->provider_title = isset($this->application->terms()->position_title) ? $this->application->terms()->position_title : $this->application->job()->title;
      $this->application->save();

      $should_fund = false;
      if( $this->application->terms()->isHourly() )
      {
        // If payment info is an array then charge the verification amount
        $amount = 10;
      }
      else
      {
        $amount = $this->application->terms()->upfront_payment;
        $should_fund = Ledger::ge($amount, Operation::$_MIN_IMMEDIATE_AMOUNT);
      }

      $should_fund = $should_fund || ($amount > 0 && (is_array($payment_info) || $this->auth_user->id != $employer->id));

      $amounts = $this->operation->rawFRAmountParts($assignment, $amount);

      if ( $should_fund && (Ledger::fundUser_toAmt($amounts->total, $employer->id, $payment_info) === false) )
      {
        // Doing this inside for cases when a new payment method is added by fundUser_toAmt(). Could be a timing issue.
        if( (count($employer->getAvailablePaymentMethods()) == 0 && !$employer->canVerifyBalance($amounts->total)) )
        {
          // not enough funds means we shouldn't proceed with creating
          // the assignment record
          $hire_ok = false;
        }
      }

      if( $hire_ok )
      {
        $this->application->acceptJobOffer();

        $this->load->model('notification', 'notification', true);
        $this->notification->assignmentStarted($this->application->assignment());
        $this->notification->assignmentStartedOwner($this->application->assignment());

        if ($this->application->terms()->upfront_payment > 0 && !$this->application->terms()->isHourly())
        {
          $this->load->model_only('Ledger');

          $assignment = $this->application->assignment();
          $amount = $this->application->terms()->upfront_payment;
          $note = null;

          $this->load->model('invoice', 'invoice', true);
          $this->invoice->clear();
          $this->invoice->setRawAmount($assignment, $amount);
          $this->invoice->action = Invoice::$_ACTION['fr_f_escrow'];
          $this->invoice->note = $note;
          $this->invoice->status = Ledger::$_STATUS['pending'];
          $this->invoice->save();

          $amounts = $this->operation->rawFRAmountParts($assignment, $amount);
          $this->operation->addFREscrowFunds($escrow_ok, $assignment, $this->invoice->amountParts(), $note, $this->invoice->id);

          // update invoice to reflect escrow status
          $status = ($escrow_ok) ? Ledger::$_STATUS['completed'] : Ledger::$_STATUS['pending'];
          $this->invoice->setStatus($status);
          $this->invoice->save();

          $this->session->set_usermsg(2, 'Escrow has been successfully funded with ' . money($amounts->raw));

          $this->load->model('notification', 'notification', true);
          $this->notification->fundEscrow($assignment, $amounts->total);
        }

        // Check to see if there are enough available funds in the
        // contract.  Flag the contract if there are not enough
        // funds.
        $systemProject = $this->application->assignment()->systemProject();
        if ($this->application->assignment()->client()->hasUnverifiedPaymentMethods() || (!$this->application->assignment()->client()->canVerifyBalance($amounts->total, $systemProject->project_id)))
        {
          $systemProject->project_has_unverified_funds = $this->application->assignment()->client()->id;

          // calling save_project directly to manually set the
          // project_has_unverified_funds flag
          $systemProject->save_project();
        }

        $this->application->terms_id = $this->application->terms()->id;
        $this->application->save();

        if( $this->auth_user->owns($this->application->job()) )
        {
          $this->session->set_usermsg(2, 'You have successfully hired ' . $this->application->provider()->displayName() . '!');
        }
        else
        {
          $this->session->set_usermsg(2, 'Success! You are now hired for the project!');
        }

        redirect('freelance/assignments/view/'.$this->application->assignment()->id);
        return;
      }
      else
      {
        // If this is the freelancer and payment failed
        if( !$this->auth_user->owns($this->application->job()) )
        {
          // Duplicate the contract terms and send it back to the employer
          $new_terms = $this->application->terms();
          $new_terms->id = '(null)';
          $new_terms->user_id = $this->application->provider_id;
          $new_terms->date = dbtime();
          $new_terms->save();
          $this->session->set_usermsg(2, 'You have successfully accepted the job offer!');
          redirect('freelance/applications/view/' . $this->application->job()->id );
          return;
        }
        else
        {
          $this->session->set_usermsg(4, 'Escrow could not be successfully funded at this time.');
          redirect('freelance/applications/negotiation/' . $this->application->id);
          return;
        }

      }

    }

    // redirect for freelancer and the employer
    if( $this->auth_user->owns($this->application->job()) )
    {
      redirect('freelance/jobs/applicants/' . $job_id);
      return;
    }
    else
    {
      redirect('freelance/applications/view/' . $job_id);
      return;
    }

  }

  public function declineJobOffer($job_id)
  {
    $this->job->read($job_id);
    $this->application = $this->job->candidate( $this->auth_user->id );
    if( $this->auth_user->owns($this->application) )
    {
      if( !$this->application->is('hired') and !$this->application->is('invited') and !$this->application->is('archived') &&
          !$this->application->is('rejected') && !$this->application->is('withdrawn') )
      {
        $this->application->declineJobOffer();

        $this->load->model('notification', 'notification', true);
        $this->notification->declineJobOffer($this->application, $this->auth_user);

        $this->session->set_usermsg(2, 'You have declined this project offer.');
      }
      else
        $this->session->set_usermsg(9, 'Invalid application status');

      redirect();
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a freelancer before declining this project offer.');
      redirect('users/login');  // checked message and aware of problems
      return;
    }

  }

  public function negotiation($application_id, $editting=false)
  {
    $this->application->read($application_id);

    if( $this->auth_user->owns($this->application) || $this->auth_user->owns($this->application->job()) )
    {
      if( !$this->application->is('hired') and !$this->application->is('invited') and !$this->application->is('archived') &&
          !$this->application->is('rejected') && !$this->application->is('withdrawn') )
      {
        $this->load->model('province');
        $this->load->model('country');
        $this->load->model('province');
        $this->load->model('category');
        $this->load->model('paymentmethod');
        $data['countries'] = prepare_for_dropdown( $this->country->all('object', array('name'=>'ASC')), 'name', 'code' );
        $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
        $data['years'] = payment_years();

        $balance_credit = Ledger::userBalance($this->auth_user->id);
        if ( $balance_credit <= 0 )
          $balance_credit = 0;

        $data['balance_credits'] = $balance_credit;
        $amount = $this->application->terms()->upfront_payment;
        $data['total'] = $amount - $balance_credit;

        $data['job'] = $this->application->job();
        $data['application'] = $this->application;
        $freelancer_terms = $this->application->terms(0,'freelancer');
        $employer_terms = $this->application->terms(0,'employer');

        if ( isset($employer_terms) && strtotime($freelancer_terms->date) < strtotime($employer_terms->date) )
        {
          $latest_terms = $employer_terms;
          $prev_terms = $freelancer_terms;
        }
        else
        {
          $latest_terms = $freelancer_terms;
          $prev_terms = $employer_terms;
        }

        $data['freelancer_terms'] = $freelancer_terms;
        $data['employer_terms'] = $employer_terms;
        $data['latest_terms'] = $latest_terms;
        $data['prev_terms'] = $prev_terms;

        $changed = array();
        $no_change = true;
        foreach( contract_terms::$_TERMS_FIELDS as $field )
        {
          if( $prev_terms->$field !== null && $latest_terms->$field !== $prev_terms->$field )
          {
            $changed[$field] = true;

            if($field != 'user_id')
              $no_change = false;
          }
          else
          {
            $changed[$field] = false;
          }
        }

        if( $this->application->terms()->isExpired() )
          $editting = true;
        else if ( $no_change && $prev_terms->exists() )
          $editting = false;

        $data['editting'] = $editting;

        $data['changed'] = $changed;
        $data['no_change'] = $no_change;

        $data['assets'] = get_assets('freelance/applications/negotiation');
        $data['view'] = 'applications/negotiation';
        $data['page'] = 'negotiation';
        $data['page_title'] = $this->application->job()->title;
        $data['page_description'] = '';

        $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Invalid application status');
        redirect();
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a freelancer before viewing this offer.');
      redirect('users/login');  // checked message and aware of problems
      return;
    }

  }

  public function createOffer()
  {
    $this->application->read($this->input->post('application_id'));

    // You have to own the application or the job to be able to make an offer
    if( $this->auth_user->owns($this->application) || $this->auth_user->owns($this->application->job()) )
    {
      // Can we make an offer on this application?
      if( !$this->application->is('hired') and !$this->application->is('invited') and !$this->application->is('archived') and !$this->application->is('completed') and !$this->application->is('finalized') )
      {
        $this->load->model('contract_terms');
        $terms = $this->input->post();

        $last_terms = $this->application->terms();

        // Default to ~10 years if not set.
        $good_for = $this->input->post('good_for');
        $good_for = empty($good_for) || $good_for <= 0 ? '3650' : $good_for;

        $terms['expiry_date'] = dbtime(strtotime('+' . $good_for . ' days'));
        $terms['user_id'] = $this->auth_user->id;
        $terms['estimated_end_date'] = dbtime(strtotime($this->input->post('deadline')));

        // Standard settings
        if( $this->input->post('auto-billing') == 's' )
        {
          $terms['interval'] = 10;
          $terms['project_timeline'] = 1;
        }

        // Force no timeline for fixed/perunit jobs
        if( $this->input->post('job_type')  != 'h' )
        {
          $terms['interval'] = 0;
          $terms['project_timeline'] = 0;
        }

        // If unlimited is selected for the limit to 0
        $workload = (isset($terms['workload'])) ? $terms['workload'] : 0; // '0' will be sanitized by assignment to $workload later
        $workload_setting = $this->input->post('workload_setting');

        // You have to own the job to be able to change the workload
        if( !empty($workload_setting) && $this->auth_user->owns($this->application->job()) )
        {
          $workload = $workload_setting == 'u' ? 0 : $workload;
        }
        elseif ( !empty($workload_setting) )
        {
          $workload = $last_terms->workload;
        }

        // This saves a cover letter if it is included.
        if (!$this->application->allowMessage($this->auth_user))
        {
          $coverLetter = ($this->input->post('cover_letter')) ? $this->input->post('cover_letter') : '';
          $coverLetter = trim($coverLetter);

          $this->load->model('comment');

          // Save a comment only if there is something to upload or there is a text
          $save_comment = ( !empty($coverLetter) );

          // Get latest comment
          $comments = $this->comment->application($this->application, array('comments.date'=>'desc'), array('comments.user_id'=> $this->auth_user->id), 1);
          if(count($comments) > 0)
          {
            $this->comment->load($comments[0]);
            $this->comment->deleted = 1;
            $this->comment->save();
          }

          // Save new cover letter if there is one
          $this->comment->clear();
          $this->comment->user_id = $this->auth_user->id;

          $this->comment->date = dbtime();
          $this->comment->body = $coverLetter;

          if( $save_comment )
          {
            $this->comment->toApplication($this->application);
            $this->comment->save();
          }
        }

        // convert minutes into miliseconds
        $terms['interval'] = (empty($terms['interval']) || !is_numeric($terms['interval']) || $terms['interval'] <= 0 || $terms['interval'] > 1000 ) ? 600000 : $terms['interval'] * 60000;
        $terms['delivery'] = empty($terms['delivery']) ? $this->application->job()->duration : $terms['delivery'];
        $terms['workload'] = ($workload < 0 || empty($workload) || $workload > 168) ? $this->application->job()->workload : $workload;

        $this->contract_terms->set($terms, $this->application->id);
        $this->session->set_usermsg(2, 'You have successfully submitted a new contract offer.');

        $this->load->model('notification', 'notification', true);
        $this->notification->counterOffer($this->application);

        // redirect for freelancer and the employer
        if( $this->auth_user->owns($this->application->job()) )
        {
          redirect('freelance/jobs/applicants/' . $this->application->job()->id);
          return;
        }
        else
        {
          redirect('freelance/applications/view/' . $this->application->job()->id);
          return;
        }

      }

    }
    else
    {
      $this->session->set_usermsg(9, 'You cannot make an offer on this application.');
      redirect('freelace/jobs/' . $this->job->id);  // checked message and aware of problems
      return;
    }

  }

}
