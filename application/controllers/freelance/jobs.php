<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the job controller
 *
 * Manages freelance job postings. List functions in this controller are used for employer views
 *
 * @package Freelance
 * @subpackage Posting
 */
class Jobs extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->helper( array('form', 's3_auth', 'email', 'cookie') );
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

      $this->load->model('designerfunnel', 'guy', true);
      $this->guy->read($this->auth_user->id);
      $data['guy'] = $this->guy;

      $data['jobObject'] = $this->job;
      $data['assignmentObject'] = $this->assignment;
      $data['jobs'] = $this->job->get(
        array('owner_id' => $this->auth_user, 'status' => $tab, 'deleted' => 0),
        array('start_date' => 'DESC', 'publish_date' => 'DESC')
      );
      $data['view'] = 'jobs/list';
      $data['filter_tab'] = $tab;

      $data['page_title'] = 'My Project Postings';
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/list');
      $data['assets']['category'] = 'my projects';
      $data['sidebar'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
      return;
    }

  }

  public function view($id, $filter = 'description')
  {
    $this->load->model('contract_terms', 'terms', true);

    $this->job->read($id);

    if( $this->job->deleted and !$this->auth_user->isAdministrator() )
    {
      $this->session->set_usermsg(9, 'The project posting you are trying to access has been deleted.');
      redirect();
      return;
    }
    // If the user is trying to view his own draft job posting - redirect him to the job editor page instead
    elseif( $this->auth_user->owns($this->job) and $this->job->is('draft') )
    {
      redirect('freelance/jobs/create/'.$this->job->id.'?step=1', true);
      return;
    }
    elseif( $this->auth_user->isAdministrator() or $this->job->isVisible() )
    {
      if( $this->job->has('sej') and !$this->auth_user->loggedIn() )
      {
        $this->session->set_usermsg(3, 'Please login to view this project posting.');
        redirect('users/login');
        return;
      }

      $this->auth_user->setVisit($this->job);

      $data['keywords'] = $this->job->getKeywords();

      $this->load->model('file');
      $this->load->model('comment', 'comment', true);
      $this->load->model('comment', 'parent', true);
      $this->load->helper('string_helper');
      $this->load->helper('text');

      $cat = ($this->job->category_id == 41) ? 'Other Custom' : $this->job->category()->name;
      $title = $this->job->title;
      $string = $title . ' - Design Projects';

      $data['job'] = $this->job;
      $data['fileObj'] = $this->file;

      $data['canonical'] = current_page();
      $data['assets'] = get_assets('freelance/jobs/view');
      $data['job_comments'] = $this->job->comments($this->auth_user->isModerator());
      $data['job_commentObject'] = $this->comment;
      $data['job_parentObject'] = $this->parent;
      $data['view'] = 'jobs/view';
      $data['page'] = 'description';
      $data['page_title'] = $string;
      $data['common_description'] = false;
      $data['page_description'] = 'HiretheWorld Design Project: '.character_limiter($this->job->description, 125);
      set_OG_data($this->job, $data);

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, you don\'t have permission to access this project posting.');
      redirect();
      return;
    }

  }

  public function load_terms()
  {
    $this->load->model('contract_terms', 'terms', true);
    $this->terms->read($this->input->post('term_id'));

    $data['success'] = false;
    if( $this->terms->exists() && $this->terms->application()->canView($this->auth_user->id) )
    {
      $application = $this->terms->application();
      $data['term_id'] = $this->terms->id;
      $data['icon'] = $this->terms->getTypeIcon();
      $data['job_type'] = $this->terms->job_type;
      $data['upfront'] = $this->terms->upfrontPayment();
      $data['bid'] = money($this->terms->bid(), false);
      $data['workload'] = (isset($this->terms->workload) && $this->terms->workload != 0 ) ? $this->terms->workload : 'Not set';
      $data['unit_name'] = $this->terms->getUnitName();
      $data['interval'] = $this->terms->interval;
      $data['deadline'] = empty($this->terms->estimated_end_date) ? 'Not specified'  : date('M j, Y g:ia', strtotime($this->terms->estimated_end_date));
      $data['timeline'] = contract_terms::$_TIMELINE_SETTINGS[$this->terms->project_timeline];
      $data['side'] = ($this->terms->user_id == $application->employer_id) ? 'employer' : 'designer';
      $data['date'] = date('M j, g:ia', strtotime($this->terms->date));
      $data['success'] = true;
    }

    view_json_response($data);
  }

  public function applicants($id = null)
  {
    $this->job->read($id);

    if( $this->job->exists() )
    {
      if( $this->job->deleted and !$this->auth_user->isAdministrator() )
      {
        $this->session->set_usermsg(9, 'The project posting you are trying to access has been deleted.');
        redirect();
        return;
      }
      elseif( $this->auth_user->isAdministrator() or $this->auth_user->owns($this->job) )
      {
        // If the user is trying to view his own draft job posting - redirect him to the job editor page instead
        if( $this->auth_user->owns($this->job) and $this->job->is('draft') )
        {
          $this->view($id);
          return;
        }

        $this->auth_user->setVisit($this->job);

        $this->load->model('file');
        $this->load->model('comment', 'comment', true);
        $this->load->model('contract', 'application', true);
        $this->load->model('dt_user', 'dt_user', true);
        $data['job'] = $this->job;
        $data['fileObj'] = $this->file;
        $data['dtUserObj'] = $this->dt_user;//for contests won
        $data['commentObject'] = $this->comment;
        $data['application'] = $this->application;
        $data['deliveries'] = $this->durations();
        $data['candidates'] = $this->job->candidates('active');
        $data['invited_candidates'] = $this->job->candidates(array('queued', 'invited', 'invitation_declined', 'invited_draft'));
        $data['rejected_candidates'] = $this->job->candidates(array('rejected', 'withdrawn'));
        // View fileneme, assets and titles
        $data['assets'] = get_assets('freelance/jobs/applicants');
        $data['view'] = 'jobs/applicants';
        $data['page'] = 'applicants';
        $data['page_title'] = $this->job->title;
        $data['page_description'] = '';
        $data['IncludeSessionID'] = true;

        $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(4, 'Please log in as this project\'s employer before viewing it.');
        $this->view($id);
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'The project posting you are trying to access does not exist.');
      redirect('home');
      return;
    }

  }

  public function lists($id, $tab)
  {
    $this->job->read($id);

    if( $this->job->deleted and !$this->auth_user->isAdministrator() )
    {
      $this->session->set_usermsg(9, 'The project posting you are trying to access has been deleted.');
      redirect();
      return;
    }
    elseif( $this->auth_user->isAdministrator() or $this->auth_user->owns($this->job) )
    {
      // If the user is trying to view his own draft job posting - redirect him to the job editor page instead
      if( $this->auth_user->owns($this->job) and $this->job->is('draft') )
      {
        $this->view($id);
        return;
      }

      $this->load->model('contract', 'application', true);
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
      $this->session->set_usermsg(4, 'Please log in as this project\'s employer before viewing it.');
      $this->view($id);
    }
  }

  /**
  * This function does a split to either the
  * create function or the new_job function
  * The purpose is to split test the two
  * different views
  */
  public function startProject()
  {
    redirect('freelance/jobs/new_job');
  }

  /**
   * create
   *
   * opens a new job posting form
   */
  public function create( $id = null, $category_id = null)
  {
    $step = $this->input->get('step');
    $clear_cookie = $this->input->get('clear_old_job');

    // If the id is numeric, then we're editing
    // If current user is undefined, then we are posting a new project
    if( $this->auth_user->exists() and is_numeric( $id ) )
    {
      $this->job->read( $id );
      if( !$this->auth_user->owns($this->job) )
      {
        $this->session->set_usermsg(4, 'Please log in as this project\'s employer before editing it.');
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
      {
        $this->job->clear();
        expire_fr_cookie('htw_freelance_job');
      }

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
    if((!$step) || $clear_cookie)
    {
      $this->job->clear();
      $step = 1;
      if( $clear_cookie )
      {
        expire_fr_cookie('htw_freelance_job');
        redirect('freelance/jobs/create');
        return;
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

    if (
      ($this->budgetType->deposit > $total) &&
      (count($this->auth_user->paymentMethods('active')) === 0) &&
      (count($this->auth_user->paymentMethods('inProgress')) === 0) &&
      !$this->auth_user->canVerifyBalance($total) )
    {
      $total = $this->budgetType->deposit;
    }

    $this->load->model('file');
    $this->load->model('budget_types');
    $this->load->model('paymentmethod');
    $this->load->model_only('contract');
    $this->load->model('country');
    $this->load->model('province');

    if ( is_null($category_id) and is_numeric($this->job->category_id) )
      $category_id = $this->job->category_id;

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
    $data['months'] = prepare_for_dropdown(paymentmethod::$_MONTHS);
    $data['years'] = payment_years();
    $data['years'][''] = 'Select One ...';

    // #3333 reverted
    $data['countries'] = prepare_for_dropdown( $this->country->all('object', array('name'=>'ASC')), 'name', 'code' );
    $data['showOlark'] = true;

    $data['duration_types'] = $this->durations();
    $data['workload_types'] = $this->workloads();
    $data['view'] = 'jobs/form';

    $data['assets'] = get_assets('freelance/jobs/create');
    $data['page_title'] ='Post a New Design Project' ;
    $data['page_description'] = '';

    $this->load->library('recaptcha');
    $this->lang->load('recaptcha');

    // If we're on production use the secure connection
    //$data['captcha'] = $this->recaptcha->get_html('en', $this->input->server('HTTPS'));

    $this->load->view('includes/main', $data);
  }

  function edit($id)
  {
    $this->job->read($id);
    if( $this->auth_user->owns($this->job) )
    {
      redirect('freelance/jobs/create/'.$this->job->id.'?step=1', true);
      return;
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this project\'s employer before editing it.');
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
  public function duplicate($id)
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
      $this->session->set_usermsg(4, 'Please log in as this project\'s employer before reposting it.');
      $this->view($id);
    }
  }

  /**
   * New version of Path to Hired
   *
   * @param  numeric $id           If we're editing a job, this is the job id
   * @param  numeric $skill_id    The id of the skill to prepopulate information from
   *
   */
  public function new_job( $id = null, $skill_id = null)
  {
    redirect('start-a-design-contest');
    return;
    $step = $this->input->get('step');
    $clear_cookie = $this->input->get('clear_old_job');

    if( $id == 0 )
    {
      $id = null;
    }

    // If the id is numeric, then we're editing
    // If current user is undefined, then we are posting a new project
    if( $this->auth_user->exists() and is_numeric( $id ) )
    {
      $this->job->read( $id );
      if( !$this->auth_user->owns($this->job) )
      {
        $this->session->set_usermsg(4, 'Please log in as this project\'s employer before editing it.');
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
      {
        $this->job->clear();
        expire_fr_cookie( 'htw_freelance_job' );
      }

      // If there actually is a job that corresponds to their cookies, then display a message ...
      if( $this->job->exists() and !$step and !$clear_cookie )
      {
        $message = "<strong>We've saved the last project description you were working on. Would you like to continue editing it?</strong>";
        $buttons = json_encode
        (
          array
          (
            'no' => array('text' => 'No thanks!', 'onclick' => 'window.location="'.site_url('freelance/jobs/new_job/0/'.$skill_id.'?clear_old_job=1', true).'"'),
            'yes' => array('text' => 'YES, that\'s awesome!', 'onclick' => 'window.location="'.site_url('freelance/jobs/new_job/'.$this->job->id.'/'.$skill_id.'?step='.$cookie_job->step, true).'"')
          )
        );
        $this->session->set_fallr('info', $message, $buttons);
      }
    }

    // If we're starting with no step get parameter, then assume it's the first step.
    // Also make sure the job object is blank. Also clear the job, if we're clearing
    // an old cookie, and set the expiry of the cookie to 0.
    if((!$step) || $clear_cookie)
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
        redirect('freelance/projects/new/0/'.$skill_id);
        return;
      }

    }

    if(is_numeric($skill_id))
    {
      $skill = $this->load->model_temp('skill', true);
      $skill->read($skill_id);
      $skill_name = $skill->name;
      $category_id = $skill->category_id;
    }
    else
    {
      $skill_name = "";
      if($this->job->exists())
        $category_id = $this->job->category_id;
      else
        $category_id = 0;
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

    if (
      ($this->budgetType->deposit > $total) &&
      (count($this->auth_user->paymentMethods('active')) === 0) &&
      (count($this->auth_user->paymentMethods('inProgress')) === 0) &&
      !$this->auth_user->canVerifyBalance($total) )
    {
      $total = $this->budgetType->deposit;
    }

    $this->load->model('file');
    $this->load->model('budget_types');
    $this->load->model('paymentmethod');
    $this->load->model_only('contract');
    $this->load->model('country');
    $this->load->model('province');

    if ( is_null($category_id) and is_numeric($this->job->category_id) )
      $category_id = $this->job->category_id;

    $data['skill_name'] = $skill_name;
    $data['balance_credits'] = $balance_credit;
    $data['total'] = $total;
    $data['fileObj'] = $this->file;
    $data['paymentMethodObj'] = $this->paymentmethod;
    $data['budgetTypeObj'] = $this->budget_types;
    $data['step'] = $step;
    $data['heard_about_us'] = prepare_for_dropdown( htw_user::heardAboutSources(), 'name', 'id' );
    $data['category_id'] = $category_id;
    $data['durations'] = $this->durations();
    $data['workloads'] = $this->workloads();
    $data['skills'] = $this->skills();
    $data['job'] = $this->job;
    $data['job_types'] = $this->job_types();
    $data['months'] = prepare_for_dropdown(paymentmethod::$_MONTHS);
    $data['years'] = payment_years();
    $data['years'][''] = 'Select One ...';

    $data['countries'] = prepare_for_dropdown( $this->country->all('object', array('name'=>'ASC')), 'name', 'code' );
    $data['showOlark'] = true;

    $data['duration_types'] = $this->durations();
    $data['workload_types'] = $this->workloads();
    $data['view'] = 'jobs/new_job_form';

    $data['assets'] = get_assets('freelance/jobs/new_job');
    $data['page_title'] ='Post a New Project' ;
    $data['page_description'] = '';
    $data['light_header_footer'] = true;

    $this->load->library('recaptcha');
    $this->lang->load('recaptcha');

    // If we're on production use the secure connection
    //$data['captcha'] = $this->recaptcha->get_html('en', $this->input->server('HTTPS'));

    $this->load->view('includes/main', $data);
  }

  public function new_job_account_information($job_id = null)
  {
    // Send them back to the first page if they are not logged or there is no job id
    if(!$this->auth_user->exists())
    {
      $this->session->set_usermsg(4, "You are not logged in.");
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    if(empty($job_id))
    {
      $this->session->set_usermsg(4, "No job specified.");
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    $this->load->model('job');
    $this->load->model_only('ledger');
    $this->load->model('budget_types');
    $this->load->model('country');
    $this->load->model('province');
    $this->load->model('paymentMethod');

    $this->job->read($job_id);

    // If this job doesn't exist or they are not the owner of the job redirect to first page
    if(!$this->job->exists())
    {
      $this->session->set_usermsg(4, "The specified job does not exist.");
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    if(!$this->auth_user->owns($this->job))
    {
      $this->session->set_usermsg(4, "You do not own the specified job.");
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    if($this->job->status != Job::$_STATUS['draft'])
    {
      $this->session->set_usermsg(4, "The job specified is not a draft.");
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    // Does the user have email and country or do we need to ask for them
    $needsEmail = empty($this->auth_user->email_address);
    $needsCountry = empty($this->auth_user->address()->country);

    // Load project budget_type and get the cost
    $this->budget_types->read($this->job->budget_type_id);
    $total = $this->budget_types->amount();

    // Calculate the user's existing credits, if user is logged in
    // A positive balance indicates that the user has credits they could use

    // We can't fund projects using credits. to make sure users are verfied we
    // require them to pay with cash ant not HTW credits.
    $balance_credit = Ledger::userBalance($this->auth_user->id, null, null, ledger::$_ATTR['default']);
    if ( $balance_credit <= 0 ) $balance_credit = 0;

    // How much does the freelancer owe
    $amount = $total - $balance_credit;
    $needsToPay = $amount > 0;

    $hasPaymentMethod = count($this->auth_user->paymentMethods()) > 0;

    // Do we need information from the user. If not let's start the project
    if( !$needsToPay &&
      // Registration Form
      !(empty($this->auth_user->email_address) || !$this->auth_user->address()->country()->exists() || empty($this->auth_user->address()->phone_number) || empty($this->auth_user->first_name) || empty($this->auth_user->last_name)))
    {
      redirect('freelance/jobs/pay/'.$this->job->id);
      return;
    }

    $data['needsEmail'] = $needsEmail;
    $data['needsCountry'] = $needsCountry;
    $data['needsToPay'] = $needsToPay;
    $data['total'] = $total;
    $data['credits'] = $balance_credit;
    $data['fee'] = $this->budget_types->fee;
    $data['deposit'] = $this->budget_types->deposit;
    $data['hasPaymentMethod'] = $hasPaymentMethod;
    $data['job_id'] = $job_id;
    $data['budgetType'] = $this->budget_types;
    $data['job'] = $this->job;

    $data['view'] = 'jobs/new_job_account_information';
    $data['assets'] = get_assets('freelance/jobs/new_job_account_information');
    $data['page_title'] ='Set Your Account Information' ;
    $data['page_description'] = '';
    $data['light_header_footer'] = true;
    $this->load->view('includes/main', $data);
  }

  public function save()
  {
    /*
     * jscheck is generated by javascript on submit, and it's a copy of the project title
     * this check prevents people from submitting the project form, without actually
     * interacting with the form ( clicking on the submit button ).
     */
    if ( $this->input->post('jscheck') !== 'something' )
    {
      view_json_response(array('success' => false, 'response' => false));
      return;
    }

    // Running validation in order to strip ,'s and $'s from budget input
    $this->form_validation->set_rules('budget', 'Fixed Budget', 'parseMoney|clamp_range[5, 50000]|abs');
    $this->form_validation->run();

    // Success is true by default
    $data['response'] = true;

    // Read from the cookie, if there is one
    if( $this->input->post('id') )
      $this->job->read($this->input->post('id'));
    else
    {
      $cookie_name = 'htw_freelance_job';

      if($this->input->post('cookie_name'))
        $cookie_name = $this->input->post('cookie_name');

      $cookie = $this->input->cookie($cookie_name);

      if(!$this->auth_user->isHacked() and !$this->auth_user->isAdministrator() and $cookie and $cookie_job = pre_ci_decode_decrypt_object( $cookie )  )
        $this->job->read( $cookie_job->id );
    }

    $this->job->populate( $this->input );

    // Unset private if the checkbox wasn't submitted and we're on step 1 and we
    // still haven't set the field on the job
    // old P2H uses radio buttons and the new P2H has a checkbox for the private flag

    if( !$this->input->post('private') && empty($this->job->private) )
    {
      $this->job->private = 0;
    }

    if( $this->auth_user->loggedIn() and !$this->job->owner()->exists())
      $this->job->owner_id = $this->auth_user->id;

    // Let's setup the features and budget types for this job
    $this->job->initialize();

    // If start date is set before current date, set to current date
    if( isset($this->job->estimated_start_date) )
    {
      $current_date = time();
      if(strtotime( $this->job->estimated_start_date ) < $current_date)
      {
        $this->job->estimated_start_date = dbdate($current_date);
      }
    }

    //Values for these fields do not update as null when empty on save
    if ( $this->input->post('unit_name') == '')
    {
      $this->job->unit_name = '(null)';
    }

    //
    // COMMENTING THIS BECAUSE WE ARE FORCING AUTOBILLING NOW
    //
    /*If auto bill is not selected disable it
    if ( $this->input->post('project_timeline') )
    {
     if( $this->input->post('autobill') != 1)
       $this->job->project_timeline = 0;
    }*/

    // Only hourly jobs can have project timeline
    if( $this->job->type != 'h' )
    {
      $this->job->project_timeline = 0;
      $this->job->interval = 0;
    }
    else
    {
      // FORCING RANDOM 10 MINS AUTOBILLING FOR HOURLY JOBS
      $this->job->project_timeline = 1;
      $this->job->interval = 10 * 60000;
    }

    //
    // COMMENTING THIS BECAUSE WE ARE FORCING AUTOBILLING NOW
    //
    // Change minutes to miliseconds
    /*if( $this->input->post('interval') )
    {
      // default to 10 minutes if a bad value is sent
      if( !is_numeric($this->job->interval) || $this->job->interval > 1000 )
        $this->job->interval = 10;

      $this->job->interval = $this->job->interval * 60000;
    }*/

    if( !empty($this->job->duration) )
    {

      $this->load->model_only('contract_terms');

      $start = dbdate();

      // if we have a start date set, then use that
      if( !empty($this->job->estimated_start_date) )
        $start = $this->job->estimated_start_date;

      $this->job->estimated_end_date = dbtime(strtotime('+' . contract_terms::$_DELIVERY_DAYS[$this->job->duration] . ' days', strtotime($start)));
    }

    $flexible = $this->input->post('flexible');
    if( $flexible == 'y' )
    {
      $this->job->budget = '(null)';
    }

    // If the job doesn't exist yet, set the budget type
    // to basic

    if( !$this->job->exists() && empty($this->job->budget_type_id))
      $this->job->budget_type_id = $this->job->budgetType('basic')->id;

    // If we successfully save, then set the cookie
    if( $this->job->save() )
    {

      //sends email if the user doesn't do anything with their first draft
      if($this->job->status == Job::$_STATUS['draft'])
      {
        $this->load->model('notification');
        $this->job->logMessage(Job::$_LOG_TYPES['created_draft_job']);
        if( $this->auth_user->numberOfJobs() == 1 )
          $this->notification->savedJobDraft($this->job);
      }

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
        if ($this->job->private)
        {
          $this->job->private = 0;
          $this->job->save();
        }
        foreach( $this->job->features('existing') as $feature )
        {
          if( $this->job->inBudgetType($feature, true) )
            $free_features[] = $feature['id'];
        }
      }

      // If we're past step 1, then
      // add sej, if it's already been selected
      if( $this->input->post('step') > 1  || !$this->input->post('step'))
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
        $this->job->saveFeatures( $paid_features, $free_features, dbtime() );
      else
        $this->job->saveFeatures( $paid_features, $free_features );

      // Upload the file, if there is one, set the limit to 50MB
      if( !empty( $_FILES ) and !empty($_FILES['attachment']['name']) )
      {
        $this->load->model('file');
        $ret = $this->file->upload('attachment', $this->job, 'fjpf');
        if( $ret['success'] ) $data['file'] = $ret['file'];
        else $data['file_error'] = $ret['message'];
      }

      // Set up the cookie that gets stored
      // on the clients browser, if we're not editing the contest
      if( !$this->job->published() )
      {
        $job_cookie_name = 'htw_freelance_job';
        if($this->input->post('cookie_name'))
          $job_cookie_name = $this->input->post('cookie_name');

        $job_cookie_expire = 5 * 365 * 24 * 60 * 60;
        $cookie_object = new stdClass();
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
      $data['id'] = $this->job->id;

      // return the tax and the total for the job posting
      $tax = 0;

      if( $this->auth_user->loggedIn() and $this->auth_user->address()->exists() )
        $tax = $this->job->tax();
      elseif( $this->input->post('provinceCode') )
        $tax = $this->job->tax( null, $this->input->post('provinceCode') );

      if( $this->auth_user->loggedIn() )
      {
        $this->load->model_only('ledger');
        $balance_credit = Ledger::userBalance($this->auth_user->id);

        // if balance_credit is over 0, that means there are credits to be applied.
        if ( $balance_credit <= 0 )
          $balance_credit = 0;
      }
      else
        $balance_credit = 0;

      $total = $this->job->adminFee() + $tax - $balance_credit;
      if( $total < 0 )
        $total = 0;
      // Add the deposit to the total, if we need to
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

      $data['job']['skills'] = extract_subelements_from_array($this->job->skills(), 'name');
    }
    else
    {
      $data['response'] = false;
    }

    // Return the data to the view
    view_json_response($data);
  }

  /**
   * This function posts the job
   * If there is a fee for posting the job
 * it must go through CC validation and payment
   *
   * @param  int $id The job id for which the user is paying
   * @param  boolean $ajax Is this an ajax request
   * @param  boolean $new Are we coming from the new P2H1
   * @return [type]
   */
  public function pay($id, $ajax = 'false', $newP2H1 = 'false')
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
      if($this->input->post('cookie_name'))
        $job_cookie_name = $this->input->post('cookie_name');

      expire_fr_cookie( $job_cookie_name );
    }

    // Saving user's contact info if necessary
    if( $this->input->post('save_user_info') )
    {
      $this->load->helper('user_helper');
      if( !processUserInfo() )
      {
        $this->session->set_usermsg(4, 'There was a problem saving your details!');
        if($newP2H1 == 'false')
        {
          redirect('freelance/jobs/create/'.$this->job->id.'/?step=3', true);
          return;
        }
        else
        {
          redirect('freelance/jobs/new_job_account_information/'.$this->job->id.'/', true);
          return;
        }

      }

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
        $payment_info = false;
      }

      $payment_confidence = false;

      $date = dbtime();

      if( !$this->job->published() )
      {
        // Post the new job
        $result = $this->operation->postNewJob($this->job, $payment_info);
        $payment_confidence = $result['confidence'];

        if( $result['status'] == true )
        {
          $this->job->publish_date = dbtime();
          $moderation = ($this->job->postJob() == job::$_STATUS['pending']);
          $this->job->save();

          //send email if the users job has applicants and they have not communicated or hired anyone
          $this->load->model(array('Subscription','SystemLog'));
          $this->Subscription->add($this->job->owner()->id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['new_job']), $this->job->id, 1, true, Subscription::generateTrigger(2));
          $this->job->logClassMessage(Job::$_LOG_TYPES['new_job']);

          // Send emails for new comments
          $this->auth_user->watch($this->job);

          if( $payment_confidence == false )
          {
            $this->session->set_usermsg(3, 'Your payment was received, but has not been verified. Please visit your <a href="' . site_url('financials/payments') . '">financials</a> page and verify your payment method.');
          }

          if($moderation)
          {
            if ($this->job->deposit() == 0)  //if a basic job
            {
              $this->session->set_usermsg(2, 'Congratulations on posting your new job! We will be reviewing your project over the next little while to ensure it meets our <a href="http://hiretheworld.zendesk.com/entries/20704772-the-job-moderation-process" target="HiretheWorld Help Centre">quality standards</a>. Once it is approved, it will be broadcast to thousands of potential candidates!');
              $this->job->logMessage(Job::$_LOG_TYPES['job_into_moderation']);
            }

            else
            {
              $this->session->set_usermsg(2, 'Congratulations on posting your new job! We will be reviewing your project over the next little while to ensure it meets our <a href="http://hiretheworld.zendesk.com/entries/20704772-the-job-moderation-process" target="HiretheWorld Help Centre">quality standards</a>. Once it is approved, it will be broadcast to thousands of potential candidates! In the meantime, be sure to add a payment method to show candidates you\'re ready to start hiring!');
              $this->job->logMessage(Job::$_LOG_TYPES['job_into_moderation']);
            }
          }

          else
          {
            $this->session->set_usermsg(2, 'Congratulations on posting a new project!');
          }

          $this->session->set_flashdata('body_bottom_code', $this->htw_analytics->get_cc_job_started($this->job));

          $this->session->add_event('Post Project', array('Category' => $this->job->category()->name, 'Job Type' => $this->job->type(), 'Amount' => $this->job->budget ) );
        }
        else
        {
          if($ajax != 'false')
          {
            $data['response'] = false;
            $data['rejected'] = true;

            view_json_response($data);
            return;
          }
          elseif (Ledger::$_duplicate_CC)
          {
            $this->session->set_usermsg(4, 'Sorry, we already have this card on file.  If you are sure that this card has never been used on HiretheWorld, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
          }
          else
          {
            $this->session->set_usermsg(4, 'Sorry, your card was not accepted. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
            if($newP2H1 == 'false')
            {
              redirect('freelance/jobs/create/'.$this->job->id.'/?step=3', true);
              return;
            }
            else
            {
              redirect('freelance/jobs/new_job_account_information/'.$this->job->id.'/', true);
              return;
            }

          }

        }

         // Let moderation know there is a new job
        if( ENVIRONMENT == 'production' )
        {
          $this->load->helper('email');
          $email_data['user']->email_address = 'moderation@hiretheworld.com';
          $email_data['job'] = $this->job;
          // If a payment method with a confidence level lower than 1 is used
          // then include that in the email
          if( !$payment_confidence )
            $email_data['subject'] = 'URGENT: New Project Posted + Unverified payment method';
          else
            $email_data['subject'] = 'New Project Posted';
          $email_data['paymentMethod'] = $this->paymentMethod;
          $email_data['paymentConfident'] = $payment_confidence;
          $email_data['view'] = 'emails/admin/new-job-posted';
          $this->job->logClassMessage($this->job->status, 'No payment method');
          $email_data['email_type'] = 93;
          sendEmail($email_data, false);
        }
      }
      else
      {
        $payment_confidence = true;
        $this->jobChangeNotification($this->job->id);
        $this->session->set_usermsg(2, 'Your changes have been applied to the project posting');
      }

      // Save the date for the features
      $this->job->saveFeatures(null, null, $date);

      $data['response'] = true;
      $data['rejected'] = false;

      if ($ajax != 'false')
      {
        view_json_response($data);
      }
      else
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You must be the owner of this project to edit it');
      redirect('home', true);
      return;
    }

  }

  /**
   * simplified job posting page to support hire-me
   *
   * A currently logged in user is required.
   * There is only one step and no autosave.
   *
   * $freelancer_id is the freelancer to be hired.
   * $project_id is the system project id of the reference we came from:
   * if null, then we're posting a general invite-only job.  If it is a
   * set or portfolio item, or entry id, the employer wants to hire the
   * freelancer to design a logo like the one referenced.
   *
   * @param integer
   * @param integer
   */
  public function hire($freelancer_id, $project_id = null)
  {
    if (empty($freelancer_id))
    {
      // links to this page must specify a freelancer id
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    $this->load->model('htw_user', 'user', true);
    $this->user->readFromUsernameOrEmail($freelancer_id);
    if (!$this->user->exists())
    {
      // fall back to id
      $this->user->read($freelancer_id);
    }

    if (!$this->user->exists())
    {
      // user doesn't exist
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    $freelancer_id = $this->user->id;
    $project_id = (int)$project_id;
    if (!$this->auth_user->exists())
    {
      $this->history->push("freelance/jobs/hire/{$freelancer_id}/{$project_id}");

      // 'hire_id' causes signup to behave slightly differently
      $this->session->set_userdata('hire_id', $freelancer_id);

      $this->session->set_usermsg(9, 'Please sign up or <a href="' . site_url('users/login') . '">log in</a> before hiring a designer.');
      redirect('users/signup');
      return;
    }
    else
    {
      // done with hire_id
      $this->session->unset_userdata('hire_id');
    }

    // try to load a project if it exists
    // todo

    $data['freelancer_id'] = $this->user->id;
    $data['project_id'] = $project_id;

    $data['user'] = $this->user;
    $data['skills'] = $this->skills();

    $data['view'] = 'jobs/hire';

    $data['assets'] = get_assets('freelance/jobs/hire');
    $data['page_title'] ='Hire a Designer' ;
    $data['page_description'] = '';

    $this->load->view('includes/main', $data);
  }

  /**
   * processor for hire
   *
   * Same parameters as hire except that freelancer_id is expected to be
   * an id instead of either an id or user_name.
   */
  public function hire_post($freelancer_id, $project_id = null)
  {
    if (empty($freelancer_id))
    {
      // links to this page must specify a freelancer id
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    $this->load->model('htw_user', 'user', true);
    $this->user->read($freelancer_id);
    if (!$this->user->exists())
    {
      // user doesn't exist
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    if(!$this->auth_user->exists())
    {
      $this->session->set_usermsg(4, "You are not logged in.");
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    // Running validation in order to strip ,'s and $'s from budget input
    $this->form_validation->set_rules('budget', 'Fixed Budget', 'parseMoney|clamp_range[5, 50000]|abs');
    $this->form_validation->run();

    $this->job->initialize();
    $this->job->populate($this->input);
    $this->job->budget_type_id = $this->job->budgetType('basic')->id;
    $this->job->category_id = 25; // we only have graphic design jobs
    $this->job->estimated_start_date = dbdate();
    $this->job->owner_id = $this->auth_user->id;
    $this->job->publish_date = dbdate();
    $this->job->status = Job::$_STATUS['draft'];
    $this->job->private = 1;
    $this->job->hire_me_user_to_invite = $this->user->id;
    $this->job->reviewed = 1;
    $this->job->P2H1_version = 2;

    $flexible = $this->input->post('flexible');
    if( $flexible == 'y' )
    {
      $this->job->budget = '(null)';
    }

    $this->job->postJob();
    if (!$this->job->save())
    {
      // job posting error
      $this->session->set_usermsg(4, "There was an error posting your job.");
      redirect(site_url('freelance/jobs/new_job'));
      return;
    }

    // save skills after job is created
    if ($this->input->post('skills'))
    {
      $this->job->saveSkills($this->input->post('skills'));
    }

    // make the job open
    $this->job->status = Job::$_STATUS['open'];

    // force to 'fixed'
    $this->job->type = 'f';

    // forced to not use timeline
    $this->job->project_timeline = 0;
    $this->job->interval = 0;

    $this->job->save();

    // invite the freelancer to this job
    $this->load->model('contract', 'application', true);
    $this->load->model('notification', 'notification', true);
    $this->load->model('fr_user', 'fr_user', true);

    $message = null;
    $this->application->invite($this->job->id, $this->user->id, $message);

    $this->fr_user->read($this->user->id);
    $this->fr_user->addInterest(); // Adds user to the fr_users table if not there

    $this->notification->jobInvitation($this->job, $this->application);

    // go to applicants view
    redirect('freelance/jobs/applicants/' . $this->job->id);
  }

  public function deleteFile($id, $file_id)
  {
    $this->job->read($job_id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->load->model('file', 'file', true);
      $file = $this->file->read($file_id);
      $file->delete();
      $data = true;
      view_raw_response($data);
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this project\'s employer before deleting files.');
      $this->view($id);
    }
  }

  public function changeVisibility($id)
  {
    $this->job->read($id);
    $budgetType = $this->job->budgetType();

    if( $this->auth_user->owns($this->job) )
    {
      if( $budgetType['name'] == 'Highlighted' )
      {
        $this->session->set_usermsg(4, 'Highlighted postings must remain public.');
        redirect('freelance/jobs/'.$this->job->id);
        return;
      }

      $this->job->private = !$this->job->private;
      $this->job->save();

      if( $this->job->is('pending') )
        $this->session->set_usermsg(2, 'A moderator will look over your project posting and change the visibility for you shortly. Thank you for your patience.');
      else
        $this->session->set_usermsg(2, 'You have successfully changed the visibility of your project posting.');

      redirect('freelance/jobs/'.$this->job->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this project\'s employer before changing the visibility.');
      $this->view($id);
    }

  }

  public function repost($id)
  {
    $this->job->read($id);

    if( $this->auth_user->owns($this->job) )
    {
      $this->job->openPosting();
      $this->session->set_usermsg(2, 'Your have successfully reposted your project.');
      redirect();
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer before reposting it.');
      redirect('users/login');  // checked message and aware of problems
      return;
    }

  }

  public function close($id)
  {
    $this->job->read($id);

    if( $this->auth_user->owns($this->job) )
    {
      $this->job->closePosting();
      $this->session->set_usermsg(2, 'Project posting has been closed.');
      redirect();
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer before reposting it.');
      redirect('users/login');  // checked message and aware of problems
      return;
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
        $this->session->set_usermsg(2, 'You have successfully deleted your project posting.');
      }
      else
        $this->session->set_usermsg(9, 'Posted project can not be deleted!');

      redirect('freelance/jobs/mine/draft');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer before deleting it!');
      redirect('users/login');  // checked message and aware of problems
      return;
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
          $message = '#jobs ' . money($this->job->budget, true) . ' ' . $this->job->title .' '. $this->bitly->shorten(createFreelanceJobURL($this->job)) .' '. '#' . preg_replace('/[^a-z0-9]/i', '', $this->job->category()->name);
        }
        else
        {
          $message = '#jobs ' . $this->job->terms() . ' ' . $this->job->title .' '. $this->bitly->shorten(createFreelanceJobURL($this->job)) .' '. '#' . preg_replace('/[^a-z0-9]/i', '', $this->job->category()->name);
        }

        tweet('design', $message);
      }

      $this->job->approve();
      $this->job->logMessage(Job::$_LOG_TYPES['job_outof_moderation']);
      $this->session->set_usermsg(2, "You have approved ".$this->job->title.".");

      redirect('admin/jobs');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

  }

  public function adminReview($id)
  {
    if( $this->auth_user->isAdministrator())
    {
      $this->job->read($id);

      $this->job->reviewed();
      $this->job->logMessage(Job::$_LOG_TYPES['job_reviewed']);
      $this->session->set_usermsg(2, "You have reviewed ".$this->job->title.".");

      redirect('admin/jobs');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Captain Sisko can use this function.');
      redirect('users/login');
      return;
    }

  }

  public function adminDelete($id)
  {
    $this->job->read($id);
    if( $this->auth_user->isAdministrator())
    {
      //Remove all the subscriptions to this job
      $this->load->model(array('Subscription', 'SystemLog', 'job'));
      $this->Subscription->removeAll('Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity']), $this->job->id);
      $this->Subscription->removeAll('Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_first_comment']), $this->job->id);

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
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

  }

  public function adminRestore($id)
  {
    $this->job->read($id);
    if( $this->auth_user->isAdministrator())
    {
      $this->job->restore();
      $this->session->set_usermsg(2, "You have successfully restored ".$this->job->title.".");
      redirect('admin/jobs');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

  }

  /**
   * put job back into moderation
   *
   * @param integer
   */
  public function adminModeration($id)
  {
    $this->job->read($id);
    if (!$this->auth_user->isAdministrator())
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

    $this->job->status = Job::$_STATUS['pending'];
    $this->job->save();

    $this->job->logMessage(Job::$_LOG_TYPES['job_into_moderation']);

    $this->session->set_usermsg(2, "You have successfully put {$this->job->title} into moderation.");
    redirect('admin/jobs');
  }

  public function invite($candidate_id, $job_id)
  {
    $this->job->read($job_id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->load->model('contract', 'application', true);
      $message = $this->input->get('msg');

      $this->application->invite($job_id, $candidate_id, $message );

      $this->load->model('notification', 'notification', true);
      $this->load->model('fr_user', 'fr_user', true);

      $this->fr_user->read($candidate_id);
      $this->fr_user->id = $candidate_id; // If they're not interested in freelance jobs, this adds them to the list

      $this->fr_user->addInterest(); // Adds user to the fr_users table if not there

      if( $this->job->is('open'))
        $this->notification->jobInvitation($this->job, $this->application);

      $data = true;
    }
    else
      $data = false;

    view_json_response($data);
  }

  public function categorySkills($category_id)
  {
    $this->load->model('skill', 'skill', true);
    $return = $this->skill->categorySkills($category_id);

    view_json_response($return);
  }

  /**
  * Record the chosen social incentive
  * for a job and also apply the reward
  * Users get to pick what they want applied
  * to their project.
  */
  public function addIncentive()
  {
    $this->job->read( $this->input->post('job_id') );
    $this->job->initialize( $this->job->budget_type_id );

    // If the job doesn't exists or I'm not the owner
    // I've already claimed my incentive, then I should not be here
    if( !$this->job->exists() || !$this->auth_user->owns($this->job) || $this->job->hasIncentive() )
    {
      redirect( $this->history->pop() );
      return;
    }

    $this->load->model('socialincentive', 'si');
    $this->si->source_id = $this->job->id;
    $this->si->source_type = socialincentive::sourceType('job')->id;
    $this->si->incentive_id = socialincentive::incentive( $this->input->post('incentive_id') )->id;
    $this->si->created = dbtime();
    $this->si->saveForJob( $this->job );
    $this->session->set_usermsg(2, 'Your project has been upgraded! Thanks for sharing');
    redirect( $this->history->pop() );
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
    return $this->skill->categorySkills(25, false);
  }

  private function job_types()
  {
    $job_types = array(''=>'Select One') + job:: $_TYPES;
    unset($job_types['p']);
    return $job_types;
  }

  /**
   * Notifies the active applicants for a job that the employer has changed the criteria for the job.
   *
   * @param $id : The job id
   */
  private function jobChangeNotification($id)
  {
    $this->load->model('contract', 'application', true);
    $this->load->model('notification', 'notification', true);

    // read the job
    $this->job->read($id);

    $candidates = $this->job->candidates('active');

    //Log should be here and not in notification model, so that it is only processed once per job edit
    $this->job->logClassMessage(Job::$_LOG_TYPES['job_criteria_changed']);

    foreach( $candidates as $candidate )
    {
      $this->application->load($candidate);
      $this->notification->jobCriteriaChange($this->job, $this->application);
    }
  }

}
