<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the job controller
 *
 * Manages freelance job postings. List functions in this controller are used for employer views
 *
 * @package Freelance
 * @subpackage jobs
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

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');
    }
  }

  public function index()
  {
    $this->mine('active');
  }

  public function view($id, $filter = 'description', $tab = 'active')
  {
    $this->job->read($id);
    if( $this->job->deleted and !$this->auth_user->isAdministrator() )
    {
      $this->session->set_usermsg(9, 'The job posting you are trying to access has been deleted.');
      redirect();
    }
    elseif( $this->auth_user->isAdministrator() or $this->auth_user->owns($this->job)
        or $this->auth_user->hasApplied($this->job) or $this->auth_user->isInvitedTo($this->job)
        or (($this->job->is('open') or $this->job->is('hired') or $this->job->is('ended')) and !$this->job->isPrivate()) )
    {
      // If the user is trying to view his own draft job posting - redirect him to the job editor page instead
      if( $this->auth_user->owns($this->job) and $this->job->is('draft') ) 
      { 
        $this->create(null); 
        return; 
      }

      if( $this->auth_user->isAdministrator() or $this->job->allowInterview($this->auth_user) )
      {
        $data['candidates'] = $this->job->candidates($tab);
        $data['page'] = 'candidates';
        $data['tab'] = $tab;
      }
      elseif( $this->auth_user->hasApplied($this->job) ){
      }
      $data['filter'] = $filter;
      $this->load->model('comment', 'comment', true);
      $this->load->model('assignment', 'assignment', true);
      $this->load->model('file');
      $application = $this->job->candidate( $this->auth_user->id );
      $data['job'] = $this->job;
      $data['application'] = $application;
      $data['comments'] = $this->comment->application( $application );
      $data['commentObject'] = $this->comment;
      $data['assignment'] = $this->assignment;
      $data['deliveries'] = prepare_for_dropdown(candidate::$_DELIVERY);
      $data['invMsg'] = $application->_html->inviteMsg();
      $data['assets'] = get_assets('freelance/jobs/view');
      $data['view'] = 'jobs/view';
      $data['page_title'] = $this->job->title;
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    elseif ($this->auth_user->loggedIn())
    {
      $this->session->set_usermsg(4, 'Sorry, you don\'t have permission to access this job posting.');
      redirect();
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in first.');
      redirect('users/login');
    }
  }

  /**
   * create
   *
   * opens a new job posting form
   */
  function create($error = null)
  {
    $step = $this->input->get('step');
    $clear_cookie = $this->input->get('clear_old_job');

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
        $message = 'We have found a saved draft job for you. Would you like to continue editing it? <a href="'.site_url('freelance/jobs/create/?step='.$cookie_job->step, true).'" class="action" >Yes</a>';
        $message .= '<a href="'.site_url('freelance/jobs/create/?clear_old_job=1', true).'" class="action silver">No</a>';
        $this->session->set_usermsg(5, $message);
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

    $this->load->model('file');
    $this->load->model('budget_types');
    
    $data['fileObj'] = $this->file;
    $data['budgetTypeObj'] = $this->budget_types;
    $data['step'] = $step;
    $data['heard_about_us'] = prepare_for_dropdown( htw_user::heardAboutSources(), 'name', 'id' );
    $data['categories'] = $this->categories();
    $data['durations'] = $this->durations();
    $data['workloads'] = $this->workloads();
    $data['skills'] = $this->skills();
    $data['job'] = $this->job;
    $data['error'] = $error;
    $data['job_types'] = job:: $_TYPES;
    $data['workload_types'] = job:: $_WORK_LOADS;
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
    $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
    
    $data['duration_types'] = candidate:: $_DELIVERY;
    $data['view'] = 'jobs/form';

    $data['assets'] = get_assets('freelance/jobs/create');
    $data['page_title'] ='Post a New Job' ;
    $data['page_description'] = '';
    $this->load->view('includes/main', $data);
  }

  function edit($id)
  {
    $this->job->read($id);
    if( $this->auth_user->owns($this->job) )
      $this->create(null);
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
  function repost($id)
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
    // Response is true by default
    $data['response'] = true;

    // Read from the cookie, if there is one
    $cookie = $this->input->cookie('htw_freelance_job');
    if( $cookie and $cookie_job = pre_ci_decode_decrypt_object( $cookie ) )
      $this->job->read( $cookie_job->id );

    $this->job->populate( $this->input );

    // Let's setup the features and budget types for this job 

    $this->job->initialize();

    // If the job doesn't exist yet, set the budget type
    // to basic

    if( !$this->job->exists() )
      $this->job->budget_type_id = $this->job->budgetType('basic')->id;

    // If we successfully save, then set the cookie
    if( $this->job->save() )
    {
      $this->job->saveSkills($this->input->post('skills'));
      
      // setup the paid and the free features
      $paid_features = array();
      $free_features = array();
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
      $this->job->saveFeatures( $paid_features, $free_features );

      // Upload the file, if there is one, set the limit to 50MB
      $config['upload_path'] = './application/tmp/';
      $config['max_size'] = '52428800';
      $config['encrypt_name'] = true;
      $config['allowed_types'] = '*';
      $this->load->library('upload', $config);
      $this->load->model('file');

      if( !empty( $_FILES ) and $_FILES['file_1']['name'] != '' )
      {
        if( !$this->upload->do_upload('file_1') )
        {
          $data['file_error'] = $this->upload->display_errors(); // this gets the standard display error
        }
        else
        {
          $this->load->model('file');
          $this->file->clear();
          $this->file->type = $this->file->type('fjpf')->id;
          $this->file->source_id = $this->job->id;
          $this->file->save( $this->upload->data() );
          $data['file']['link'] = $this->file->link();
          $data['file']['id'] = $this->file->id;
          $data['file']['name'] = $this->file->name;
        }
      } 

      $job_cookie_name = 'htw_freelance_job';
      $job_cookie_expire = 5 * 365 * 24 * 60 * 60;
      $cookie_object->id = $this->job->id;
      $cookie_object->step = 1;
      $job_cookie = pre_ci_encode_encrypt_object( $cookie_object );
      $res = setcookie($job_cookie_name, $job_cookie, time() + $job_cookie_expire, '/'); 

      $data['response'] = true;
    }


    // Return the data to the view
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  /**
   * Takes the inputs from the jobs/create form and saves the job object.
   * Because the parent save() function can insert or update depending on
   * whether the primary key id is defined, this function is actually used
   * for both adding and editing jobs.
   *
   * @access public
   * @return void
   */
  function add()
  {
    if( $this->auth_user->loggedIn() )
    {
      if( is_numeric( $this->input->post('id') ) )
        $this->job->read($this->input->post('id') );
      $errors = false;

      if( $this->job->exists() ) $edit = true;
      else $edit = false;

      // Remember the status of this job before populating from the post data
      $prevStatus = $this->job->status;

      // Automatically activates your employer account when you post a job
      $this->auth_user->addType('Client');

      // sanitize budget amount
      if ($this->input->post('type') == job:: $_FIXED_BUDGET_TYPE)
        $this->form_validation->set_rules('budget', 'Estimated Budget', 'required|parseNumber|clamp_range[5, 1000000]|abs|round[2]');
      if ($this->input->post('type') == job:: $_HOURLY_TYPE)
        $this->form_validation->set_rules('budget', 'Estimated Budget', 'required|parseNumber|clamp_range[1, 1000000]|abs|round[2]');

      if( $this->form_validation->run() or ($this->input->post('draft') == '1') )
      {
        $this->job->populate($this->input);
        if( isNull($this->job->publish_date) ) $this->job->publish_date = null;

        if( $_FILES['attachment']['name'] != '' )
        {
          $config['upload_path'] = './application/tmp/';
          $config['max_size'] = '4096';
          $config['encrypt_name'] = true;
          $config['allowed_types'] = '*';
          $this->load->library('upload', $config);

          if( !$this->upload->do_upload('attachment') )
          {
            $errors = $this->upload->display_errors(); // this gets the standard display error
            if ($_FILES['attachment']['size'] >= $config['max_size']) // if it is a file size error, use this message instead
              $errors = 'There was a problem uploading your file. Please make sure your file is less than 4MB in size and try again.';
          }
        }

        if( !$errors )
        {
          if( !$this->input->post('private') ) $this->job->private = 0;
          // Bug Fix 1499: If the job already has an id, do not update the owner id. If it is not set, then update the owner id.
          if ( !isset($this->job->owner_id) ) $this->job->owner_id = $this->auth_user->id;

          // Set the job status. Direct status change is not allowed
          if( !is_null($prevStatus) and $prevStatus != job::$_STATUS['draft'] )
            $this->job->status = $prevStatus;
          elseif( isNull($this->job->publish_date, true) )
          {
            $this->job->publish_date = null;
            $this->job->status = job::$_STATUS['draft'];
          }
          else
            $this->job->status = job::$_STATUS['pending'];

          // If the employer picks an option from the dropdown
          // we will save their choice into the database.
          // If they specify an 'other' option, then make sure it
          // is not blank, and then save it.
          if( $source = $this->input->post('heard-about-us') )
          {
            $other_source = $this->input->post( 'heard-elsewhere' );

            // We're only saving if the employer filled out the other field ( non empty )
            // or selected a pre-filled option
            if( ( $other_source !== false and trim( $other_source ) !== ''  ) )
              $this->auth_user->saveHeardSource( $other_source );
            elseif( $other_source === false )
              $this->auth_user->saveHeardSource( $source );
          }

          // Save the job
          $this->job->save();
          if( $_FILES['attachment']['name'] != '' )
          {
            $this->load->model('file');
            $this->file->clear();
            $this->file->type = $this->file->type('fjpf')->id;
            $this->file->source_id = $this->job->id;
            $this->file->save( $this->upload->data());
          }
          $this->job->saveSkills($this->input->post('skills'));

          // if it's a draft, contractors should not be notified
          if( $this->job->is('draft') )
          {
            $this->session->set_usermsg(2, 'Your job has been saved as a draft.');
            $this->history->push('freelance/jobs/mine/draft');
          }
          else
          {
            if (!$this->auth_user->hasCompleted('company'))
            {
              $this->session->set_usermsg(1, 'Your job posting is looking great! Please fill in your contact info so that applicants can know who you are.');
              $this->history->push('users/contactInformation/');
            }
            else
              $this->history->push('freelance/jobs/view/'.$this->job->id.'/');

            if (!$this->auth_user->hasCompleted('email'))
              $this->auth_user->saveLastProject($this->job->id, 3);

            elseif ( ENVIRONMENT == 'production')
            {
              $this->load->helper('email');
              $data['user']->email_address = 'moderation@hiretheworld.com';
              $data['job'] = $this->job;
              $data['subject'] = 'New Job Posted';
              $data['view'] = 'emails/admin/new-job-posted';
              sendEmail($data, false);
            }

            if( $edit )// Notify all active applicants that the job criteria has been changed
            {
              $this->jobChangeNotification($this->job->id);
              $this->session->set_usermsg(2, 'Your job posting has been saved.');
            }
            elseif( $this->job->status == job::$_STATUS['open'] )
              $this->session->set_usermsg(2, 'Congratulations, your job has now been posted!');
          }
          redirect();
        }
        else
        {
          $this->session->set_usermsg(4, $errors);
          $this->create( $errors );
        }
      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid budget.');
        $this->create( $errors );
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in first.');
      redirect('users/login');  // checked message and aware of problems
    }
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

    foreach( $candidates as $candidate )
    {
      $this->candidate->load($candidate);
      $this->notification->jobCriteriaChange($this->job, $this->candidate);
    }
  }

  public function deleteFile($id)
  {
    $this->job->read($id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->job->deleteFile();
      $data['data'] = true;
      $this->load->view('ajax-response', $data);
    }
    else
    {
      $this->session->set_usermsg(4, 'Please log in as this job\'s employer before deleteng files.');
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

  public function cancel($id)
  {
    $this->job->read($id);

    if( $this->auth_user->owns($this->job) )
    {
      $this->job->cancel();
      $this->session->set_usermsg(2, 'Your job has now been canceled.');
      redirect();
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before canceling it.');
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
      redirect();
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
      $this->session->set_usermsg(2, "You have successfully restored ".$this->job->title.".");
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
    if( $this->job->allowInvitation($this->auth_user) )
    {
      $msg = $this->input->get('msg');
      $this->load->model('candidate', 'application', true);
      $this->application->invite_msg = $msg;
      $this->application->invite($job_id, $candidate_id);

      $this->load->model('notification', 'notification', true);
      $this->notification->jobInvitation($this->job, $this->application);

      $data['data'] = true;
    }
    else
      $data['data'] = false;

    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  public function bill()
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read( $this->input->post('assignment_id') );
    if( $this->auth_user->isAssignedTo($this->assignment) )
    {
      $this->load->model('hour', 'hour', true);
      $this->hour->populate( $this->input );
      $this->hour->date = date('Y-m-d H:i:s');
      $this->hour->save();
      $data['data'] = true;
      $this->load->view('ajax-response', $data);
    }
    else
      $data['data'] = false;
    $this->load->view('ajax-response', $data);
  }

  public function browseCategories()
  {
    $this->load->model('category', 'category', true);
    $this->load->model('subcategory', 'subcategory', true);
    $data['categories'] = $this->category->all(category::$_TYPES['category'], true);


    $data['categoryObject'] = $this->category;
    $data['subcategoryObject'] = $this->subcategory;
    $data['filter_parameters']['search'] = null;

    $data['view'] = 'jobs/browse-view';
    $data['view_tab'] = 'jobs/browse-category';
    $data['page'] = 'job-category';
    $data['page_title'] = 'Browse Jobs';
    $data['page_description'] = 'World&#8217;s best freelance jobs! Post a job for free and hire professionals from all over the globe.';
    $data['assets'] = get_assets('freelance/jobs/browse');

    $this->load->view('includes/main', $data);
  }

  public function browse($type = null, $id = null, $page_number = 1, $ajax = null)
  {
    $this->load->helper('array');
    $data['filter_parameters']['search'] = null;
    if( $this->input->post('page_number') )
      $page_number = $this->input->post('page_number');

    // if there are post content, that means we are using the filters on the page
    if( isNull($id) ) $id = array();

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
        foreach( $this->input->post('categories') as $category_id )
          $id[] = $category_id;
    }
    else
    {
      $type = '';
    }

    if( !is_array($id) ) $id = array($id);

    $conditions = array(
      'status'   => 'open',
      'private'  => 0,
      'deleted'  => 0
    );

    switch( $type )
    {
      case 'categories':
        if( count($id) > 0 )
        {
          $id = $id[0];
          $data['filter_parameters']['categories'] = array($id);
          $conditions['category_id'] = $id;
        }
        $pagination['base_url'] = site_url('freelance/jobs/browse-by-category/categories/'.$id);
      break;
      case 'subcategories':
        $this->load->model('subcategory', 'subcategory', true);
        $this->subcategory->read($id[0]);
        $data['filter_parameters']['categories'] = array($this->subcategory->category_id);
        $data['filter_parameters']['subcategories'] = $id;
        $conditions['subcategory_id'] = $id;
        $pagination['base_url'] = site_url('freelance/jobs/browse-by-category/subcategories/'.$id[0]);
      break;
      default :
        // need a default base_url (or else it will default to '/')
        $pagination['base_url'] = site_url('freelance/jobs/browse');
    }
    if( !isNull($this->input->post('search'), true) or $type == 'search' )
    {
      $keyword = $this->input->post('search');
      $data['filter_parameters']['search'] = $keyword;
      $conditions['search'] = $keyword;
    }

    if( is_numeric($page_number) )
      $data['jobs'] = $this->job->get( $conditions, null, 20, ($page_number - 1) * 20 );
    else
      $data['jobs'] = $this->job->get( $conditions );
    $data['jobObject'] = $this->job;

    $pagination['base_url'] = preg_replace('/#.*$/', '', $pagination['base_url']);
    $pagination['uri_segment'] = 5;
    $pagination['total_rows'] = ceil( $this->job->count($conditions) / 20 );
    $pagination['per_page'] = 1;
    $pagination['cur_page'] = $page_number;
    $this->load->library('pagination', $pagination);
    $data['pagination'] = $this->pagination;

    if( count($data['jobs']) == 0 )
      $data['error'] = 'No Jobs matched your search criteria.';

    $data['page_number'] = $page_number;

    $data['assets'] = get_assets('freelance/jobs/browse');
    $data['page_title'] = 'Browse Jobs';
    $data['page_subtitle'] = ' ';
    $data['page_description'] = 'World&#8217;s best freelance jobs! Post a job for free and hire professionals from all over the globe.';
    $data['view'] = 'jobs/browse-view';
    $data['view_tab'] = 'jobs/browse-jobs-list';
    $data['page'] = 'job-category';
    $data['ajax'] = $ajax;

    if( $ajax )
      $this->load->view('jobs/browse-jobs-list', $data);
    else
      $this->load->view('includes/main', $data);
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
    $this->load->model_only('candidate');
    return array(''=>'Select One') + candidate:: $_DELIVERY;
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

  public function employer_link()
  {

    $data['view'] = 'freelance/jobs/employer-link';
    $data['page'] = 'mine';
    //$data['filter_tab'] = $tab;
    //$data['user_type'] = $user_type;
    $data['page_title'] = 'My Contests';
    $data['page_description'] = '';
    $data['sidebar'] = '';
    $data['assets'] = get_assets('freelance/employer-link');
    $this->load->view('includes/main', $data);
  }

}
