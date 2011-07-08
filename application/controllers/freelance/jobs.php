<?
class Jobs extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->helper( array('form','date','s3_auth', 'email') );
    $this->load->library('form_validation');
    $this->load->model('job','job',true);
    $this->load->model('assignment','assignment',true);
  }

  function index($tab = 'open')
  {
    if( $this->auth_user->isProvider() ) // Redirect to the applications tab for freelancers
    {
      redirect('freelance/applications/');
    }
    else if( $this->auth_user->isClient() ) // Redirect to the jobs tab for employers
    {
      $this->history->push('freelance/jobs/'.$tab.'/');

      $data['jobObject'] = $this->job;
      $data['jobs'] = $this->job->get($this->auth_user, $tab);

      $data['view'] = 'list-view';
      $data['view_tab'] = 'jobs/'.$tab;
      $data['view_filter'] = 'jobs/filter';
      $data['page'] = 'jobs';
      $data['filter_tab'] = $tab;

      $data['page_title'] = 'My Job Postings';
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/list');

      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log as an employer before viewing your jobs.');
      redirect('users/login');
    }
  }

  public function all()
  {
    $this->index('all');
  }

  public function open()
  {
    $this->index('open');
  }

  public function closed()
  {
    $this->index('closed');
  }

  public function filled()
  {
    $this->index('filled');
  }

  public function draft()
  {
    $this->index('draft');
  }

  public function view($id)
  {
    $this->job->read($id);
    if (!$this->job->private or $this->auth_user->owns($this->job) or $this->auth_user->hasApplied($this->job))
    {
      if ($this->auth_user->owns($this->job) and $this->job->isDraft()) {$this->create(null); return;}
      
      $this->load->model('candidate','candidate',true);
      $this->load->model('comment','comment',true);
      $this->load->model('assignment','assignment',true);
      $this->candidate->read($this->auth_user->id,$id);
      
      $data['job'] = $this->job;
      $data['candidate'] = $this->candidate;
      $data['comments'] = $this->comment->application( $this->candidate );
      $data['commentObject'] = $this->comment;
      $data['assignment'] = $this->assignment;
      $data['deliveries'] = prepare_for_dropdown(candidate::$_DELIVERY);
      $data['invMsg'] = $this->candidate->_html->inviteMsg();

      $data['assets'] = get_assets('freelance/jobs/view');
      $data['view'] = 'jobs/view';
      $data['page_title'] = $this->job->title;
      $data['job'] = $this->job;
      $data['page_description'] = '';

      $this->load->view('includes/main',$data);
    }
    elseif ($this->auth_user->loggedIn())
    {
      $this->session->set_usermsg(4,'Sorry, you don\'t have permission to access this private job posting.');
      redirect('home');
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in first.');
      redirect('users/login');
    }
  }

  /**
    Create:
    get all the available styles, a blank project
    and load the form.
  */
  function create($error = NULL)
  {
    if( $this->auth_user->loggedIn() )
    {
			$data['categories'] = $this->categories();
			$data['durations'] = $this->durations();
			$data['workloads'] = $this->workloads();
			$data['skills'] = $this->skills();
			$data['job'] = $this->job;
			if(empty($this->job->description))
			{
				$this->job->description = 'This job\'s needs and requirements are:'.chr(13).chr(13);
				$this->job->description .= 'Other scope or requirements that freelancers will need to know include:'.chr(13).chr(13);
				$this->job->description .= 'The specific expertise that I require for this project to be a success is/are:'.chr(13).chr(13);
				$this->job->description .= 'My expected timeframe for delivery is:'.chr(13).chr(13);
				$this->job->description .= 'My preferred communication tools include:'.chr(13);
			}
			$data['error'] = $error;
			$data['view'] = 'jobs/form';

			$data['assets'] = get_assets('freelance/jobs/create');
			$data['page_title'] ='Post a New Job' ;
			$data['page_description'] = '';
			$this->load->view('includes/main',$data);
    }
    else
    {
      $this->history->push('freelance/jobs/create/');
      $this->session->set_usermsg(9,'Please log in before posting a job.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  function edit($id)
  {
    $this->job->read($id);
    $this->create(NULL);
  }

  /**
   * Reads the job by $id and displays the information after setting the
   * id, estimated start and end dates to NULL. Allows the job to be
   * duplicated.
   *
   * @param mixed $id id of job to be duplicated
   * @access public
   * @return void
   */
  function repost($id)
  {
    $this->job->read($id);
    $this->job->id = NULL;
    $this->job->estimated_end_date   = NULL;
    $this->job->estimated_start_date = NULL;
    $this->create(NULL);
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
      $errors = FALSE;

      $edit = false;
      if ( $this->job->exists() )
      {
        $edit = true;
      }
      
      // Automatically activates your employer account when you post a job
      $this->auth_user->addType('Client');
      // sanitize budget amount
			
      $this->form_validation->set_rules('budget', 'Estimated Budget', 'required|parseNumber|clamp_range[5,1000000]|abs|round[2]');

      if ($this->form_validation->run() || $this->input->post('draft') == '1')
      {
        $this->job->populate($this->input);

        if (time_compare($this->job->estimated_start_date,'<',date("Y-m-d")) or 
            time_compare($this->job->estimated_end_date,'<',$this->job->estimated_start_date) or 
            time_compare($this->job->estimated_end_date,'<',date("Y-m-d")))
        {
          $errors = TRUE;
        }
        
        if( $_FILES['attachment']['name'] != '' )
        {
          $config['upload_path'] = './application/tmp/';
          $config['max_size'] = '5120';
          $config['encrypt_name'] = TRUE;
          $config['allowed_types'] = '*';
          $this->load->library('upload',$config);
          if( !$this->upload->do_upload('attachment') )
            $errors = $this->upload->display_errors();
          else
          {
            $data = $this->upload->data();
            if( !$this->job->saveFile($data) )
              $errors = 'Error uploading file. Please try again';
          }
        }
        if( !$errors )
        {
          $this->job->type = job::$_FIXED_BUDGET_TYPE; // forcing type to be fixed budget until hourly is implemented
          if( $this->job->type == job::$_HOURLY_TYPE )
          {
            $this->job->budget = NULL;
            $this->job->estimated_end_date = NULL;
          }
          elseif( $this->job->type == job::$_FIXED_BUDGET_TYPE )
          {
            $this->job->duration = NULL;
            $this->job->workload = NULL;
          }
          if( !$this->input->post('private') ) $this->job->private = 0;
          $this->job->owner_id = $this->auth_user->id;

          $draft = true;
          if ( !isset($this->job->status) or ($this->job->status == job::$_STATUS['draft']) )
          {
            $draft = false;
          }

          // Setting the job status
          if( $this->job->publish_date == '(NULL)')
            $this->job->status = job::$_STATUS['draft'];
          //elseif( !$this->auth_user->hasCompleted('company') )
          //  $this->job->status = job::$_STATUS['awaitingCompany'];
          elseif( !$this->auth_user->hasCompleted('email') )
            $this->job->status = job::$_STATUS['awaitingEmail'];
          /** @todo: set the job to an awaitingModeration stage instead of the open stage */
          else
            $this->job->status = job::$_STATUS['open'];

          if ($this->job->estimated_start_date)
            $this->job->estimated_start_date = date('Y-m-d H:i:s', strtotime($this->job->estimated_start_date));
          if ($this->job->estimated_end_date)
            $this->job->estimated_end_date = date('Y-m-d H:i:s', strtotime($this->job->estimated_end_date));
            
          $this->job->save();
          $this->job->saveSkills($this->input->post('skills'));

          // if it's a draft, contractors should not be notified
          if ($this->job->status == job::$_STATUS['draft'])
          {
            if ($draft)
            { // not allowed to save as a draft
              $this->session->set_usermsg(4,'Your job has been posted and cannot be saved as a draft. Please repost the job if changes must be made.');
              $this->history->push('freelance/jobs/open');
            }
            else
            {
              $this->session->set_usermsg(2,'Your job has been saved as a draft.');
              $this->history->push('freelance/jobs/draft');
            }
          }
          else
          {
            if ($edit)// Notify all active applicants that the job criteria has been changed
            {
              $this->jobChangeNotification($this->job->id);
            }
            if (!$this->auth_user->hasCompleted('email'))
              $this->auth_user->saveLastProject($this->job->id, 3);

            if (!$this->auth_user->hasCompleted('company'))
            {
              $this->session->set_usermsg(1,'Your job posting is looking great! Please fill in your contact info so that applicants can know who you are.');
              $this->history->push('users/contactInformation/');
            }
            else
            {
              $this->history->push('freelance/jobs/'.$this->job->id.'/');
              /** @todo: this method should be invoked from the job model after a successful save if the status == open*/
              if (!$edit)
              {
                $this->session->set_usermsg(2,'Congratulations, your job has now been posted!');
                $this->notifyContractors($this->job->id);
              }
              else
              {
                $this->session->set_usermsg(2,'Your job posting has been saved.');
              }
            }
          }
          redirect();
        }
      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4,'You have supplied an invalid budget.');
				$this->create( $errors );
      }

    }
    else
    {
      $this->session->set_usermsg(9,'Please log in first.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  private function notifyContractors($id)
  {
    $this->load->model('subcategory','subcategory',true);
    $this->load->model('htw_user','contractorObject',true);

    // read the job
    $this->job->read($id);

    // find interested contractors
    $this->subcategory->read($this->job->subcategory_id);
    $this->contractors = $this->subcategory->contractors();

    $data['subcategory'] = $this->subcategory;
    $data['job'] = $this->job;
    $data['subject'] = 'New Jobs at Hiretheworld.com';
    $data['recipients'] = '';
    $br = '';
    // loop through and grab all them emails
    foreach( $this->contractors as $contractor )
    {
      $c = $this->contractorObject->load($contractor);
      if( $c->prefers(34) ) // New Jobs notification
      {
        $data['recipients'] .= $br . $c->email_address;
        $br = ',';
      }
    }
    sendMassEmail('emails/new-job-notification',$data);
  }

  /**
   * Notifies the active applicants for a job that the employer has changed the criteria for the job.
   * 
   * @param $id : The job id
   */
  private function jobChangeNotification($id)
  {
    $this->load->model('candidate','candidate',true);
    $this->load->model('notification','notification',true);
    
    // read the job
    $this->job->read($id);
    
    $candidates = $this->candidate->allForJob($this->job, 'active');
    
    foreach( $candidates as $candidate )
    {
      $this->notification->jobCriteriaChange($this->job, $candidate);
    }
  }

  public function deleteFile($id)
  {
    $this->job->read($id);
    $this->job->deleteFile();
    $data['data'] = true;
    $this->load->view('ajax-response',$data);
  }

  public function changeVisibility($id, $path=null)
  {
    $this->job->read($id);
    $this->job->private = !$this->job->private;
    $this->job->save();
    $this->session->set_usermsg(2,'You have successfully changed the visibility of your job posting.');
    if ( is_null($path) )
      redirect('freelance/jobs/'.$this->job->id);
    else
      redirect('freelance/jobs/'.$path.'/'.$this->job->id);
  }

  public function close($id)
  {
    $this->job->read($id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->job->close();
      $this->session->set_usermsg(2,'Your job has now been closed.');
      redirect('freelance/jobs/closed');
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in as this job\'s employer before closing it.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function delete($id)
  {
    $this->job->read($id);
    if( $this->auth_user->owns($this->job) )
    {
      $tab = array_search($this->job->status, job::$_STATUS);
      $this->job->delete();
      $this->session->set_usermsg(2,'You have successfully deleted your job posting.');
      redirect('freelance/jobs/'.$tab);
    }
    else
    {
      $this->session->set_usermsg(9,'Only this job\'s employer can delete the posting!');
      redirect('users/login');  // checked message and aware of problems
    }
  }
  
  public function adminDelete($id)
  {
    $this->job->read($id);
    if( $this->auth_user->isAdministrator()) 
    {
      $this->job->delete();
      $this->session->set_usermsg(2, "You have successfully deleted ".$this->job->title.".");
      $this->load->model('notification','notification',true);
			$this->notification->adminDelete($this->job, $this->job->owner());
      $all = $this->job->candidates();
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

  public function candidates($id, $filter = 'applied')
  {
    $this->job->read($id);
    if( $this->auth_user->owns($this->job) )
    {
      $this->load->model('candidate','candidate',true);

      $data['candidates'] = $this->job->candidates( $filter );
      $data['job'] = $this->job;
      $data['candidateObject'] = $this->candidate;

      $data['view'] = 'jobs/candidates';
      $data['page'] = 'candidates';
      $data['filter'] = $filter;
      $data['page_title'] = $this->job->title.' &raquo; Candidates';
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/jobs/candidates');

      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(9,'Please log in as this job\'s employer before viewing its applicants.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  public function invite($candidate_id, $job_id)
  {
    $this->job->read($job_id);
    if( $this->auth_user->owns($this->job) )
    {
      $msg = $this->input->get('msg');
      $this->load->model('candidate','candidate',true);
      $this->candidate->job_id = $job_id;
      $this->candidate->provider_id = $candidate_id;
      $this->candidate->activity_date = date('Y-m-d H:i:s');
      $this->candidate->status = candidate::$_APP_STATUS['invited'];
      $this->candidate->invite_msg = $msg;
      $this->candidate->invite();
      $this->candidate->read($candidate_id,$job_id,$msg);
      $this->load->model('notification','notification',true);
      $this->notification->jobInvitation($this->job,$this->candidate);
      $data['data'] = true;
    }
    else
      $data['data'] = false;
      
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response',$data);
  }

  public function bill()
  {
    $this->load->model('assignment','assignment',true);
    $this->assignment->read( $this->input->post('assignment_id') );
    if( $this->auth_user->isAssignedTo($this->assignment) )
    {
      $this->load->model('hour','hour',true);
      $this->hour->populate( $this->input );
      $this->hour->date = date('Y-m-d H:i:s');
      $this->hour->save();
      $data['data'] = true;
      $this->load->view('ajax-response',$data);
    }
    else
      $data['data'] = false;
    $this->load->view('ajax-response',$data);
  }

  public function browseCategories()
  {
    $this->load->model('category','category',true);
    $this->load->model('subcategory','subcategory',true);
    $data['categories'] = $this->category->all(category::$_TYPES['category'], true);

    $data['categoryObject'] = $this->category;
    $data['subcategoryObject'] = $this->subcategory;
    $data['filter_parameters']['search'] = NULL;

    $data['view'] = 'jobs/browse-view';
    $data['view_tab'] = 'jobs/browse-category';
    $data['page'] = 'job-category';
    $data['page_title'] = 'Browse Jobs';
    $data['page_description'] = '';
    $data['assets'] = get_assets('freelance/jobs/browse');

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
    if( !is_array($id) )
      $id = array($id);
    switch( $type )
    {
      case 'categories':
        $conditions = array();
        if( count($id) > 0 )
        {
          $id = $id[0];
          $data['filter_parameters']['categories'] = array($id);
          $conditions[] = '`categories`.`id` = '.$id;
        }
        $pagination['base_url'] = site_url('freelance/jobs/browse-by-category/categories/'.$id);
      break;
      case 'subcategories':
        $this->load->model('subcategory','subcategory',true);
        $subcategories = $this->subcategory->get( array('`id` IN ('.toList($id).')'=>NULL,'fr_ready'=>1) );
        $subcategory_ids = array();
        foreach( $subcategories as $subcategory )
          $subcategory_ids[] = $subcategory->id;
        $data['filter_parameters']['categories'] = array($subcategory->category_id);
        $data['filter_parameters']['subcategories'] = $id;
        $conditions[] = '`subcategories`.`id` IN( '.toList($id).' )';
        $pagination['base_url'] = site_url('freelance/jobs/browse-by-category/subcategories/'.$id[0]);
      break;
    }
    if( !isNull($this->input->post('search'),true) or $type == 'search' )
    {
      $keyword = $this->input->post('search');
      $data['filter_parameters']['search'] = $keyword;
      $conditions[] = '
        (
          fr_jobs.title like \'%'.$keyword.'%\'
          OR fr_jobs.description like \'%'.$keyword.'%\'
          OR skills.name like \'%'.$keyword.'%\'
        )';
    }

    if( count( $conditions ) > 0 )
      $conditions = implode(' AND ',$conditions);
    $data['jobs'] = $this->job->jobs( $conditions, $page_number );
    $data['jobObject'] = $this->job;

    $pagination['uri_segment'] = 5;
    $pagination['total_rows'] = ceil( $this->job->numberOfJobs($conditions) / 20 );
    $pagination['per_page'] = 1;
    $pagination['cur_page'] = $page_number;
    $this->load->library('pagination',$pagination);
    $data['pagination'] = $this->pagination;

    if( count($data['jobs']) == 0 )
      $data['error'] = 'No Jobs matched your search criteria.';

    $data['page_number'] = $page_number;

    $data['assets'] = get_assets('freelance/jobs/browse');
    $data['page_title'] = 'Browse Jobs';
    $data['page_subtitle'] = ' ';
    $data['page_description'] = '';
    $data['view'] = 'jobs/browse-view';
    $data['view_tab'] = 'jobs/browse-jobs-list';
    $data['page'] = 'job-category';
    $data['ajax'] = $ajax;

    if( $ajax )
      $this->load->view('jobs/browse-jobs-list',$data);
    else
      $this->load->view('includes/main',$data);
  }

  public function search($keyword = NULL,$page = 1)
  {
    if( is_null($keyword) )
      $keyword = $this->input->post('keyword');
    $this->load->model('candidate','candidate',true);
    $this->load->model('category','category',true);
    $this->load->model('subcategory','subCategory',true);
    $this->load->model('skill','skill',true);
    $data['skillObject'] = $this->skill;
    $data['categoryObject'] = $this->category;
    $data['subcategoryObject'] = $this->subCategory;
    $data['jobs'] = $this->job->search( $keyword, $page );
    $data['jobObject'] = $this->job;
    $data['deliveries'] = prepare_for_dropdown(candidate::$_DELIVERY);
    $data['numberOfJobs'] = $this->job->numberOfJobs($keyword);

    $data['page_title'] = 'Searching for Jobs in '.$keyword;
    $data['page'] = '';
    $data['keyword'] = $keyword;
    $data['page_description'] = '';
    $data['assets'] = get_assets('freelance/jobs/browse');
    $data['view'] = 'jobs/search';

    $pagination['base_url'] = site_url('freelance/jobs/search/'.$keyword);
    $pagination['uri_segment'] = 4;
    $pagination['total_rows'] = floor( $this->job->numberOfJobs($keyword) / 20 + 1);
    $pagination['per_page'] = 1;
    $this->load->library('pagination',$pagination);
    $data['pagination'] = $this->pagination;
    if( $this->job->numberOfJobs($keyword) == 0 )
      $data['error'] = 'No jobs matched your search keyword';

    $this->load->view('includes/main',$data);
  }

  public function subCategories($category_id)
  {
    $this->load->model('subcategory','subCategory',true);
    $subCategories = $this->subCategory->get( array('category_id'=>$category_id,'fr_ready'=>1) );
    $return = array_merge(array( array('id'=>'','name'=>'Select One','category_id'=>$category_id) ),$subCategories);
    $data['data'] = json_encode($return);
    $this->load->view('ajax-response',$data);
  }

  private function categories()
  {
    $this->load->model('category','category',true);
    $categories = $this->category->all(category::$_TYPES['category'], true);
    $return = array(''=>'Select One');
    foreach($categories as $category)
      $return[$category->id] = $category->name;
    return $return;
  }

  private function durations()
  {
    return array(''=>'Select One') + job:: $_DURATIONS;
  }

  private function workloads()
  {
    return array(''=>'Select One') + job:: $_WORK_LOADS;
  }

  private function skills()
  {
    $this->load->model('skill','skill',true);
    return $this->skill->all();
  }
}
?>
