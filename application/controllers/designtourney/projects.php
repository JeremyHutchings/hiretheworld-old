<?
/**
 * Projects
 *
 * @uses CI_Controller
 * @package Designtourney
 */
class Projects extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('designtourney');
    $this->load->helper( array('form', 's3_auth', 'number', 'string') );
    $this->load->library('form_validation');
    $this->load->model('project', 'project', true);
    $this->load->model('paymentmethod', 'paymentMethod', true);
    $this->load->model('category', 'category', true);
  }

  function index()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->all();
    }
    else
    {
      $this->featured();
    }
  }

  /**
   * get all the available styles, a blank project and load the form.
   *
   * @param numeric $project_type_id Project Type Id
   * @param numeric $budget_type_id Budget Type Id
   * @param numeric $project_id Project Id
   * @access public
   * @return null
   */

  public function checkType()
  {
    if( $this->project->getContestType() != category::$_TYPES['dt_project'] )
    {
      show_404();
    }
  }

  public function create($project_type_id, $budget_type_id, $project_id = null)
  {
    $this->project->initializeProject($project_type_id, $budget_type_id);
    if (
        is_null($this->project->projectTypeMinimumPrice($project_type_id)) ||
        !$this->project->budgetTypeExists($budget_type_id)
       )
    {
      $this->session->set_usermsg(4, 'You have chosen an invalid contest type.');
      redirect('home');
    }
#    elseif( !$this->auth_user->loggedIn() )
#    {
#      $this->session->set_usermsg(9, 'Please log in before starting a contest.');
#      redirect('users/login');  // checked message and aware of problems
#    }
    else
    {
      if( is_numeric($project_id) )
        $this->project->read($project_id);
      if( $this->project->exists() and !$this->auth_user->owns($this->project) )
      {
        $this->session->set_usermsg(4, 'Sorry, you do not have access to start this contest.');
        redirect('users/login');
      }
      if( !is_numeric($this->project->owner_id) )
        $this->project->owner_id = $this->auth_user->id;
      $this->project->project_type_id = $project_type_id;
      $this->project->budget_type_id = $budget_type_id;
      $data['budgetType'] = $this->project->budgetType();
      $data['project'] = $this->project;

      $data['mandatory_questions'] = $this->project->questions( 'mandatory' );
      $data['optional_questions'] = $this->project->questions( 'optional' );
      $data['view'] = 'projects/default-form';
      $data['styles'] = $this->getStyles();
      $data['page'] = 'create';

      $data['assets'] = get_assets('projects/create');
      $data['page_title'] ='Contests &raquo; New Contest &raquo; '.$this->project->projectType()->category()->name.' - '.$this->project->projectType()->name;
      $data['page_description'] = 'Fill out the design brief to start a new project and receive designs for your logo, website, stationery or any other design within hours.';
      $this->load->view('includes/main', $data);
    }
  }

  function vote($id, $code)
  {
    $this->project->read($id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( $this->project->valid($code) )
      $this->session->set_userdata('canVote'.$id, '1');
    redirect('designtourney/project/'.url_title($this->project->name).'/entries/'.$this->project->id);
  }


  /*
    process:
    Run the validation, if it passes, then
    save the project in the database, along
    with the styles associated with it. If
    validation fails, go back to the create function.
   */

  function process()
  {
    if( $this->input->post('id') )
      $this->project->read( $this->input->post('id') );
    $this->project->initializeProject($this->input->post('project_type_id'), $this->input->post('budget_type_id'));
    $this->project->project_type_id = $this->input->post('project_type_id');

    $this->load->model('budget_types');
    $budgetType = $this->budget_types->get($this->input->post('budget_type_id'));
    $projectMinPrice = $this->project->minimumPrize() * $budgetType['prize_multiplier'];
    $projectMinLength = $budgetType['min_length'];
    $projectMaxLength = $budgetType['max_length'];

    $this->form_validation->set_rules('name', 'Contest Name', "required");
    $this->form_validation->set_rules('budget_type_id', 'Budget Type', "required");
    $this->form_validation->set_rules('project_type_id', 'Project Type', "required");

    $this->form_validation->set_rules('length', 'Length', "required|abs|clamp_range[$projectMinLength, $projectMaxLength]");
    $this->form_validation->set_rules('prize[]', 'Prizes', 'abs|zeroToNull');
    $this->form_validation->clamp_min($_POST['prize'][1], $projectMinPrice);
    if (
         ($this->input->post('draft') == 1) ||
         (
           $this->form_validation->run() &&
           !is_null($this->project->projectTypeMinimumPrice($this->input->post('project_type_id'))) &&
           $this->project->budgetTypeExists($this->input->post('budget_type_id'))
         )
       )
    {
      $this->project->populate( $this->input );
      $this->_uploaded = array();
      $errors = false;
      $files = $_FILES;
      if($files['file_1']['name'] != '')
      {
        $config['upload_path'] = './application/tmp/';
        $config['max_size'] = '5120';
        $config['encrypt_name'] = true;
        $config['allowed_types'] = '*';
        $this->load->library('upload', $config);
        if( !$this->upload->do_upload('file_1') )
          $errors = $this->upload->display_errors();
        else
          $this->_uploaded = $this->upload->data();
      }
      if( !$errors )
      {
        // Adding client view to the user if it is not activated
        $this->auth_user->addType('Client');

        $paid_features = array();
        $free_features = array();
        foreach( $this->project->features('existing') as $feature )
        {
          if( in_array($feature['id'], $this->input->post('features')) )
            $free_features[] = $feature['id'];
        }
        foreach( $this->project->features('not-existing') as $feature )
        {
          if( in_array($feature['id'], $this->input->post('features')) )
            $paid_features[] = $feature['id'];
        }
        $this->project->code = $this->project->getCode();
        $this->project->saved = date('Y-m-d H:i:s');
        $this->project->status = project::$_STATUS['Draft'];
        $this->project->save();
        $this->project->saveAnswers();
        if( count( $this->_uploaded) > 0 )
          $this->project->saveFiles($this->_uploaded);
        $this->project->saveStyles($this->input->post('style_id'));
        $this->project->savePrizes($this->input->post('prize'));
        $this->project->saveFileFormats($this->input->post('file_formats'));
        $this->project->saveFeatures($paid_features, $free_features);
        $budgetType = $this->project->budgetType();

        if( $this->input->post('draft') )
        {
          $this->session->set_usermsg(2, 'Your contest brief has been successfully saved. Once you\'re ready, go ahead and continue to the next step.');
          $this->history->push('designtourney/projects/new/'.$this->project->id);
          $this->load->model('notification', 'notification', true);
          $this->notification->savedContestDraft($this->project);

          if( ENVIRONMENT == 'production' )
          {
            $this->load->helper('email');
            $data['user']->email_address = 'moderation@hiretheworld.com';
            $data['project'] = $this->project;
            $data['subject'] = 'Saved contest draft';
            $data['view'] = 'emails/admin/contest-draft-lead';
            sendEmail($data, false);
          }
        }
        else
        {
          $this->history->push( 'designtourney/project/' . url_title($this->project->name) . '/preview/' . $this->project->id);
          if (!$this->auth_user->hasCompleted('company'))
          {
            $this->session->set_usermsg(1, 'Your contest brief is looking great! Please fill in your contact info so that you can be notified when applicants enter your contest!');
            $this->history->push( 'users/contactInformation/');
          }
        }
        redirect();
      }
      else
      {
        $this->session->set_usermsg(4, 'There was a problem uploading your file. Please make sure your file is less than 5MB in size and try again.');
        redirect('designtourney/projects/new/'.$this->project->id);
      }

    }
    else
    {
      // shouldn't get to here
      $this->session->set_usermsg(4, 'You have supplied an invalid prize amount or contest length.');
      redirect('designtourney/projects/new/'.$this->project->id);
    }
  }

  public function saveBrief ()
  {
    if( $this->input->cookie('htw_design_contest') and $contest_project = pre_ci_decode_decrypt_object( $this->input->cookie('htw_design_contest') ) )
      $this->project->read( $contest_project->id );
      
      
    if( !$this->project->exists() )
    {
      $this->session->set_usermsg(4, 'Your browser does not seem to allow cookies.');
      redirect('designtourney/projects/new');
      exit;
    }
    if ($this->project->isDeleted() and !$this->auth_user->isAdministrator())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->project->initializeProject( $this->project->project_type_id, $this->project->budget_type_id );
    $this->project->populate( $this->input );
    $this->project->saved = date('Y-m-d H:i:s');
    $project_name = str_replace('project_type_name', $this->project->projectType()->name, $this->project->name); 
    $project_name = str_replace('company_name', $this->project->organization_name, $project_name); 
    $this->project->name = $project_name;
    $this->project->owner_id = $this->auth_user->id;
    $org_desc = $this->project->getAnswer( $this->project->question('organization_description')->id );
    if( !isset( $this->project->public_description ) and isset($org_desc) )
      $this->project->public_description = $org_desc;
    $this->project->save();
    if( !$this->auth_user->loggedIn() )
      $this->session->set_userdata('project_id', $this->project->id);
    $data['project']['name'] = $this->project->_html->name;
    
    // payment page
    if( $this->input->post('step') == 4 )
    {
      if( $code = $this->input->post('promo_code') )
      if( $code = $this->input->post('promo_code') )
      {
        $this->load->model('promocode', 'promoCode', true);
        $this->promoCode->readByCode($code);
        if( $this->promoCode->exists() )
          $this->project->savePromoCode($this->promoCode);
      }
      elseif( $this->auth_user->promoCode()->exists() )
        $this->project->savePromoCode($this->auth_user->promoCode());
      if( $this->project->owner()->exists() and $this->project->owner()->address()->exists() )
        $tax = $this->project->tax();
      else
        $tax = $this->project->tax( null, $this->input->post('provinceCode') );

      if( $this->auth_user->loggedIn() )
      {
        $balance_credit = $this->auth_user->balance(null, null, true);
        if ( $balance_credit <= 0 ) 
          $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.
      }
      else
        $balance_credit = 0;

      $subtotal =  $this->project->amount( false, false );
      $adjustment =  $this->project->adjustment();
      $total = $tax +  $subtotal + $adjustment - $balance_credit;
      if( $total < 0 )
        $total = 0;

      $data['project']['tax'] = money( $tax );
      $data['project']['adjustment'] = money( $adjustment );
      $data['project']['subtotal'] = money( $subtotal );
      $data['project']['total'] = money( $total );
      $data['user']['balance_credit'] = money( $balance_credit );

      $data['step'] = 4;
    }
     
    // contest-details page
    elseif ( $this->input->post('step') == 3 )
    {
      $paid_features = array();
      $free_features = array();
      foreach( $this->project->features('existing') as $feature )
      {
        if( $this->input->post('feature') and in_array($feature['id'], $this->input->post('feature')) )
          $free_features[] = $feature['id'];
      }
      foreach( $this->project->features('not-existing') as $feature )
      {
        if( $this->input->post('feature') and in_array($feature['id'], $this->input->post('feature')) )
          $paid_features[] = $feature['id'];
      }
      $budgetType = (object)$this->project->budgetType();
      if( $budgetType->min_length == $budgetType->max_length and ( $this->project->length > $budgetType->max_length or $this->project->length < $budgetType->min_length ) )
        $paid_features[] = $this->project->feature('tl', true)->id;
      $this->project->saveFeatures( $paid_features, $free_features );
      $this->project->savePrizes($this->input->post('prize'));
      $data['project']['subtotal'] = money( $this->project->amount( false ) );

      $data['step'] = 3;
    }

    // create-brief page
    if ( $this->input->post('step') == 2 )
    {
      $this->project->saveAnswers();
      $this->project->saveStyles( $this->input->post('style_id') );
      $min_prize = round($this->project->budgetType('standard')->prize_multiplier * $this->project->minimumPrize());
      if( is_null( $this->project->prize(1)->amount ) or $this->project->prize(1)->amount < $min_prize )
        $this->project->savePrizes( array( $min_prize  ) ); 
      elseif( $this->input->post('prize') )
        $this->project->savePrizes( $this->input->post('prize') );
      $config['upload_path'] = './application/tmp/';
      $config['max_size'] = '51200';
      $config['encrypt_name'] = true;
      $config['allowed_types'] = '*';
      $this->load->library('upload', $config);
      $this->load->model('file');

      foreach($_FILES as $key=>$val)
      { 
        if( !$this->upload->do_upload($key) )
        {
          $errors = $this->upload->display_errors();
        }
        else
        {
          $this->file->clear();
          $this->file->type = $this->file->type('dcbf')->id;
          $this->file->project_id = $this->project->id;
          $this->file->save( $this->upload->data(), false );
          $data['file']['link'] = $this->file->link();
          $data['file']['name'] = $this->file->name;
          $data['file']['id'] = $this->file->id;
        }
      }
      $data['project']['subtotal'] = money( $this->project->amount( false ) );

      $data['step'] = 2;
    }
    
    $data['data'] = json_encode ( $data );
    $this->load->view('ajax-response', $data);   
  }

  function delete($id)
  {
    $this->project->read($id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( $this->auth_user->owns($this->project) and !$this->project->published() )
    {
      $this->project->delete();
      $this->session->set_usermsg(2, 'Your contest brief has been successfully deleted.');
    }
    elseif( $this->project->published() )
    {
      $this->session->set_usermsg(4, 'Sorry, you cannot delete a contest that has already started.');
    }
    else
      $this->session->set_usermsg(4, 'Only the employer of this contest can delete this posting.');

    if( $this->auth_user->isAdministrator() )
      redirect('admin/unpaidProjects');
    else
      redirect('my-contests');
  }

  function update()
  {
    $this->project->read( $this->input->post('id') );
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    if( $this->auth_user->owns($this->project) )
    {
      $field = $this->input->post('field');
      $this->project->$field = $this->input->post('value');
      $this->project->save();
      $data['data'] = $this->project->$field;
      $this->load->view('ajax-response', $data);
    }
  }

  function nda($project_id)
  {
    $this->project->read($project_id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( $this->project->is('nda') and !$this->auth_user->signedNDA($this->project) )
    {
      $data['view'] = 'projects/nda';
      $data['project']= $this->project;
      $data['assets'] = get_assets('projects/nda');
      $data['page_title'] = 'Contests &raquo; '.$this->project->name.' &raquo; Non-Disclosure Agreement';
      $data['page_description'] = 'This is a professional contest and requires the applicant to sign the Non Disclosure Agreement to compete for the prize.';
      $this->load->view('includes/main', $data);
    }
    else
      redirect('designtourney/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
  }

  function viewNDA($project_id)
  {
    $this->project->read($project_id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    $data['project'] = $this->project;
    $data['designer'] = $this->auth_user;
    $html = $this->load->view('projects/nda-pdf', $data, true);
    $this->load->helper('pdf');
    pdf_create($html, 'nda-'.$this->project->id, true);
  }

  function signNDA()
  {
    $this->project->read($this->input->post('id'));
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->project->signNDA($this->auth_user);
    redirect('designtourney/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
  }

  function viewEntries($id, $filter='all', $page_number=1, $rating=false)
  {
    $this->history->push($this->uri->uri_string());
    $this->project->read( $id );
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( !$this->auth_user->owns($this->project) && $rating )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before rating its entries.');
      redirect('users/login'); // checked message and aware of problems
    }
    else
    {
      if( !$this->auth_user->canView($this->project) and !$this->session->userdata('canVote'.$this->project->id) )
      {
        $this->session->set_usermsg(9, 'You must be logged in to view the brief. If you have not registered, please sign up.');
        redirect('users/login');  // checked message and aware of problems
      }
      elseif( $this->project->is('nda') and $this->auth_user->loggedIn() and !$this->auth_user->signedNDA($this->project) and !$this->session->userdata('canVote'.$this->project->id) )
        redirect('designtourney/projects/nda/'.$this->project->id);
      else
      {
        if( $this->project->ended() and $this->project->status('Open') )
        {
          $this->project->status = project::$_STATUS['Wrap Up'];
          $this->project->save();
        }
        $this->load->model('paymentmethod', 'paymentMethod', true);
        $this->load->library('pagination');
        $config['per_page'] = 1;
        $config['uri_segment'] = 7;
        if( $this->project->winnersSelected() )
        {
          $config['total_rows'] = floor( $this->project->numberOfEntries($filter) / 12 + 1);
        }
        else
        {
          $config['total_rows'] = floor( $this->project->numberOfEntries($filter) / 40 + 1);
        }
        $config['base_url'] = HTW.'designtourney/project/'.url_title($this->project->name).'/entries/'.$this->project->id.'/'.$filter;
        $this->pagination->initialize($config);

        $this->load->model('comment', 'comment', true);
        $this->comment->project_id = $this->project->id;

        $this->load->model('entry', 'entry', true);

        $data['entryObject'] = $this->entry;
        $filterOptions = array("all"=>"Show all", 'rated'=>'Show rated', 'unrated'=>'Show unrated');

        $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
        $data['years'] = array();
        for( $i = 0; $i <= 10; $i++ )
        {
          $year = date('y') + $i;
          $data['years'][$year] = date('Y') + $i;
        }
        $this->load->model('country', 'country', true);
        $data['paymentMethodObject'] = $this->paymentMethod;
        $data['budgetType'] = $this->project->budgetType();
        $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
        $data['commentObject'] = $this->comment;
        $data['comments'] = $this->project->comments();
        $data['budgetType'] = $this->project->budgetType();
        $data['project'] = $this->project;
        $data['page_number'] = $page_number;
        $data['filter'] = $filter;
        $data['order'] = $this->input->get('order') ? $this->input->get('order') : 'rating';
        $data['rating'] = $rating;
        if (!$this->project->published())
          $data['page'] = 'brief';
        elseif( $rating )
          $data['page'] = 'rating';
        else
          $data['page'] = 'entries';
        $data['content_file'] = 'projects/entriesList';
        $data['project_discussion'] = $this->load->view('projects/discussion', $data, true);

        $data['mktBanner'] = true;
        $this->load->model('project', 'projectObject', true);
        $data['projectObject'] = $this->projectObject;
        $data['mkt_logos'] = $this->project->mktProjects( 'logo' );
        $data['featured_logos'] = $this->project->featuredProjects( 'logo' );
        $data['mkt_stationeries'] = $this->project->mktProjects( 'stationery' );
        $data['mkt_prints'] = $this->project->mktProjects( 'print' );
        $data['mkt_bookCovers'] = $this->project->mktProjects( 'book cover' );
        $data['mkt_iconsButtons'] = $this->project->mktProjects( 'icons and buttons' );
        $data['mkt_packages'] = $this->project->mktProjects( 'package graphics' );
        $data['mkt_websites'] = $this->project->mktProjects( 'website' );
        $data['featured_websites'] = $this->project->featuredProjects( 'website' );

        $data['view'] = 'projects/view';

        $data['assets'] = get_assets('projects/viewEntries');
        if
        (   
          ENVIRONMENT == 'production' and
          $this->project->published() and 
          $this->input->cookie('conversion_cookie') and 
          pre_ci_decode_decrypt_object( $this->input->cookie('conversion_cookie') ) and
          pre_ci_decode_decrypt_object( $this->input->cookie('conversion_cookie') )->id === $this->project->id
        ) 
        {
          $data['assets']['code'] .= '
            <!-- Google Code for Completed Path to Payment (Design Contest) Conversion Page -->
            <script type="text/javascript">
            /* <![CDATA[ */
            var google_conversion_id = 956779500;
            var google_conversion_language = "en";
            var google_conversion_format = "3";
            var google_conversion_color = "ffffff";
            var google_conversion_label = "Ay5YCMzIgwMQ7JedyAM";
            var google_conversion_value = 0;
            /* ]]> */
            </script>
            <script type="text/javascript" src="https://www.googleadservices.com/pagead/conversion.js">
            </script>
            <noscript>
            <div style="display:inline;">
            <img height="1" width="1" style="border-style:none;" alt="" src="https://www.googleadservices.com/pagead/conversion/956779500/?label=Ay5YCMzIgwMQ7JedyAM&amp;guid=ON&amp;script=0"/>
            </div>
            </noscript>';
            $this->load->helper('cookie');
            expire_conversion_cookie( $this->project );
        }
        $data['page_title'] = $this->project->projectType()->name.' Design Contests &raquo; '.$this->project->name;
        $data['page_description'] = 'Number of entries: ' . $this->project->numberOfEntries() . '. Contest type: ' . $this->project->projectType()->_html->name . '. Description: ' . $this->project->_html->public_description;

        $numberOfComments = count( $this->project->commentsSinceLastVisit($this->auth_user) );
        if( $numberOfComments > 0 )
        {
          $data['global_message'] = 'There are '.$numberOfComments.' comments since your last visit. Please scroll to the bottom of the page to view them!';
        }
        $this->auth_user->setVisit($this->project);
        $this->load->view('includes/main', $data);
      }
    }
  }

  function preview($id)
  {
    $this->project->read( $id );
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( !$this->auth_user->owns($this->project) )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before previewing it.');
      redirect('users/login'); // checked message and aware of problems
    }
    else
    {
      $data['budgetType'] = $this->project->budgetType();
      $data['project'] = $this->project;
      $data['page'] = 'preview';
      $data['view'] = 'projects/default-preview';

      $data['assets'] = get_assets('projects/preview');
      $data['page_title'] = 'Design Contests &raquo; '.$this->project->name.' &raquo; Preview';
      $data['page_description'] = '';
      $this->load->view('includes/main', $data);
    }
  }

  function addOns($id)
  {
    $this->project->read($id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( $this->auth_user->owns($this->project) )
    {
      $this->load->model('comment', 'comment', true);
      $data['budgetType'] = $this->project->budgetType();
      $data['project'] = $this->project;
      $data['commentObject'] = $this->comment;
      $data['comments'] = $this->project->comments();
      $data['page'] = 'addons';
      $data['content_file'] = 'projects/add-ons';
      $data['view'] = 'projects/view';

      $data['assets'] = get_assets('projects/addOns');
      $data['page_title'] = 'Design Contests &raquo; '.$this->project->name.' &raquo; Add-Ons';
      $data['page_description'] = '';
      $this->load->view('includes/main', $data);

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before adding features to it.');
      redirect('users/login');  // checked message and aware of problems
    }
  }

  function payment($id, $addons = false)
  {
    $this->project->read( $id );
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( !$this->auth_user->owns($this->project) )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before making a payment for it.');
      redirect('users/login'); // checked message and aware of problems
    }
    elseif(!$this->auth_user->hasCompleted('email'))
    {
      $this->auth_user->saveLastProject($project_id, 2);
      $this->session->set_usermsg(4, 'Your contest was saved successfully. Please confirm your email, in order to launch your contest.');
      redirect('designtourney/project/'.url_title($this->project->name).'/preview/'.$id);
    }
    else
    {
      $addOns_exist = $addons;
      $this->load->model('paymentmethod', 'paymentMethod', true);
      $this->load->model('country', 'country', true);

      $balance_credit = $this->auth_user->balance(null, null, true);
      if ( $balance_credit <= 0 ) $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.

      if( $addons )
      {
        $budgetType = $this->project->budgetType();
        $data['features'] = $this->input->post('features');
        $data['extend'] = $this->input->post('extend');
        $data['prizes'] = $this->input->post('prize');

        $amount = 0;
        $tax = 0;
        $newPrize = 0;
        $addOns = '';
        $free_features = array();
        if( $data['features'] )
        {
          foreach( $data['features'] as $feature_id )
          {
            $feature = $this->project->feature($feature_id);
            if( !in_array($feature_id, $budgetType['features']) )
            {
              $amount += $feature['price'];
              $tax += $this->project->taxRate() * $feature['price'];
              $addOns['features'][] = $feature_id;
            }
            else
            {
              $free_features[] = $feature_id;
            }
          }
          $this->project->save();
          $this->project->saveFeatures(null, $free_features, date('Y-m-d H:i:s'));
        }
        if( $data['extend'] )
        {
          $amount += project::$_EXTENSION_FEE;
          $tax += project::$_EXTENSION_FEE * $this->project->taxRate();
          $addOns['extend'] = 1;
        }
        if( $data['prizes'] )
        {
          $prize_amount = 0;
          foreach( $data['prizes'] as $prize )
          {
            $newPrize += $prize;
            $addOns['prizes'][] = $prize;
          }
          $newPrize -= $this->project->combinedPrizeAmounts();
          $amount += $newPrize;
          $tax += $newPrize * project::$_TOURNEY_PERCENT * $this->project->taxRate();
        }
        if( $amount > 0 )
        {
          $addOns['amount'] = $amount + $tax;
          $data['amount'] = $amount;
          $data['balance_credit'] = $balance_credit;
          $data['tax'] = $tax;
          $data['newPrize'] = $newPrize;
          $data['custom'] = json_encode($addOns);
          $data['paypal_form'] = $this->setupPayPal('features', $data);
        }
        else
        {
          $this->session->set_usermsg(2, 'Success! Your changes have been applied to your contest.');
          redirect('designtourney/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
        }
      }
      // if we're paying for a brand new contest to start:
      else
      {
        if( $code = $this->input->post('promo_code') )
        {
          $this->load->model('promocode', 'promoCode', true);
          $this->promoCode->readByCode($code);
          if( $this->project->savePromoCode($this->promoCode) )
            $this->session->set_usermsg(2, 'Your promo code has been applied successfully. You saved '.$this->promoCode->percentage().'% off the listing fee!');
        }
        elseif( $this->auth_user->promoCode()->exists() )
        {
          if( $this->project->savePromoCode($this->auth_user->promoCode()) )
            $this->session->set_usermsg(2, 'Your account qualified for a promo code. You saved '.$this->auth_user->promoCode()->percentage().'% off the listing fee!');
        }
        $amount = $this->project->amount();
        $custom['amount'] = $amount;
        $data['amount'] = $amount - $balance_credit;
        $data['custom'] = json_encode( $custom );
        $data['paypal_form'] = $this->setupPayPal('initial', $data);
      }

      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['years'] = array();
      for( $i = 0; $i <= 10; $i++ )
      {
        $year = date('y') + $i;
        $data['years'][$year] = date('Y') + $i;
      }

      $data['addOns_exist'] = $addOns_exist;
      $data['balance_credit'] = $balance_credit;
      $data['budgetType'] = $this->project->budgetType();
      $data['paymentMethodObject'] = $this->paymentMethod;
      $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
      $data['project'] = $this->project;
      $data['page'] = 'preview';
      $data['view'] = 'projects/payment';

      $data['assets'] = get_assets('projects/payment');
      $data['page_title'] = 'Design Contests &raquo; '.$this->project->name.' &raquo; Payment';
      $data['page_description'] = '';
      $this->load->view('includes/main', $data);
    }
  }

  function viewBrief($id)
  {
    $this->project->read( $id );
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( !$this->auth_user->canView($this->project) )
    {
      $this->session->set_usermsg(9, 'You must be logged in to view the brief. If you have not registered, please sign up.');
      redirect('users/login');
    }
    elseif( $this->project->is('nda') and $this->auth_user->loggedIn() and !$this->auth_user->signedNDA($this->project) and !$this->session->userdata('canVote'.$this->project->id) )
    {
      $this->session->set_usermsg(4, 'You must sign the Non-Disclosure Agreement before viewing this contest.');
      redirect('designtourney/projects/nda/'.$this->project->id);
    }
    else
    {
      $this->load->model('comment', 'comment', true);
      $this->load->model('dt_user', 'author', true);
      $this->load->model('file');
      $this->comment->project_id = $this->project->id;

      $data['project_type'] = $this->project->projectType();
      $data['budgetType'] = $this->project->budgetType();
      $data['commentObject'] = $this->comment;
      $data['comments'] = $this->project->comments();
      $data['project'] = $this->project;
      $data['fileObj'] = $this->file;
      $data['page'] = 'brief';
      $data['content_file'] = 'projects/default-brief';

      $data['mktBanner'] = true;
      $this->load->model('project', 'projectObject', true);
      $data['projectObject'] = $this->projectObject;
      $data['mkt_logos'] = $this->project->mktProjects( 'logo' );
      $data['featured_logos'] = $this->project->featuredProjects( 'logo' );
      $data['mkt_stationeries'] = $this->project->mktProjects( 'stationery' );
      $data['mkt_prints'] = $this->project->mktProjects( 'print' );
      $data['mkt_bookCovers'] = $this->project->mktProjects( 'book cover' );
      $data['mkt_iconsButtons'] = $this->project->mktProjects( 'icons and buttons' );
      $data['mkt_packages'] = $this->project->mktProjects( 'package graphics' );
      $data['mkt_websites'] = $this->project->mktProjects( 'website' );
      $data['featured_websites'] = $this->project->featuredProjects( 'website' );

      $data['view'] = 'projects/view';

      $data['assets'] = get_assets('projects/viewBrief');
      if
      (   
        ENVIRONMENT == 'production' and
        $this->project->published() and 
        $this->input->cookie('conversion_cookie') and 
        pre_ci_decode_decrypt_object( $this->input->cookie('conversion_cookie') ) and
        pre_ci_decode_decrypt_object( $this->input->cookie('conversion_cookie') )->id === $this->project->id
      )
      {
        $data['assets']['code'] .= '
          <!-- Google Code for Completed Path to Payment (Design Contest) Conversion Page -->
          <script type="text/javascript">
          /* <![CDATA[ */
          var google_conversion_id = 956779500;
          var google_conversion_language = "en";
          var google_conversion_format = "3";
          var google_conversion_color = "ffffff";
          var google_conversion_label = "Ay5YCMzIgwMQ7JedyAM";
          var google_conversion_value = 0;
          /* ]]> */
          </script>
          <script type="text/javascript" src="https://www.googleadservices.com/pagead/conversion.js">
          </script>
          <noscript>
          <div style="display:inline;">
          <img height="1" width="1" style="border-style:none;" alt="" src="https://www.googleadservices.com/pagead/conversion/956779500/?label=Ay5YCMzIgwMQ7JedyAM&amp;guid=ON&amp;script=0"/>
          </div>
          </noscript>';
          $this->load->helper('cookie');
          expire_conversion_cookie( $this->project );
      }
      $data['page_title'] = $this->project->projectType()->name.' Design Contests &raquo; '.$this->project->name.' &raquo; Design Brief';
      $data['page_description'] = 'Number of entries: ' . $this->project->numberOfEntries() . '. Contest type: ' . $this->project->projectType()->_html->name . '. Description: ' . $this->project->_html->public_description;
      $numberOfComments = count( $this->project->commentsSinceLastVisit($this->auth_user) );
      if( $numberOfComments > 0 )
      {
        $data['global_message'] = 'There are '.$numberOfComments.' comments since your last visit. Please scroll to the bottom of the page to view them!';
      }
      $this->auth_user->setVisit($this->project);
      $this->load->view('includes/main', $data);
    }
  }
  
  function statistics($project_id)
  {
    $this->project->read($project_id);
      
    if (($this->project()->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->project->exists())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    $data['rated_5'] = $this->project->numberOfEntries(5);
    $data['rated_4'] = $this->project->numberOfEntries(4);
    $data['rated_3'] = $this->project->numberOfEntries(3);
    $data['rated_2'] = $this->project->numberOfEntries(2);
    $data['rated_1'] = $this->project->numberOfEntries(1);
    $data['not_interested_count'] = $this->project->numberOfEntries(-1);
    $data['total_rated'] = $data['rated_5']+$data['rated_4']+$data['rated_3']+$data['rated_2']+$data['rated_1'];
    $data['project_comments'] = $this->project->commentsCount();
    $data['average_comments'] = $this->project->averageComments();
    $data['project_entries'] = $this->project->numberOfEntries();
    $data['average_entries'] = $this->project->averageEntryCount();
    $data['project_designers'] = $this->project->designersCount();
    $data['average_designers'] = $this->project->averageDesignerCount();
    $data['project_awards'] = $this->project->combinedPrizeAmounts();
    $data['average_awards'] = $this->project->averageAwardAmount();
    $this->load->view('projects/statistics', $data);
  }

  function pay($id, $type = "credit card", $purpose = 'publish')
  {
    $this->project->read($id);
      
    if (($this->project()->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->project->exists())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    
    // If an auth_user exists, then make sure to save the owner for that
    // project. Then clear the proejct_id in the session and also the cookie.
    if( $this->auth_user->loggedIn() )
    {
      if( !$this->project->owner()->exists() )
      {  
        $this->project->owner_id = $this->auth_user->id;
        $this->project->save();
      }
      $this->session->unset_userdata('project_id'); 
      $contest_cookie_name = 'htw_design_contest';
      $contest_cookie_expire = 0;
      $cookie_object->id = $this->project->id;
      $contest_cookie = pre_ci_encode_encrypt_object( $cookie_object );
      setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');
    }

    if( $this->auth_user->owns($this->project) or $type == "paypal" )
    {
      $paymentMethodExists = false;

      $paymentMethodAdded = false;
      $paymentReceived = false;

      switch( $type )
      {
        case 'credit card':

          $balance_credit = $this->auth_user->balance(null, null, true);
          if ( $balance_credit <= 0 ) 
            $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.
          // recalculate amount from data (and don't trust the browser)
          if( $purpose == 'publish' )
            $amount = $this->project->amount();
          else
            $amount = $this->input->post('amount');
          if ( $amount <= $balance_credit )
          {
            $paymentReceived = true; // we don't need payment; set it to true
          }
          else
          {
            $this->load->library('beanstream');
            if( is_numeric($this->input->post('payment_method_id')) )
            {
              $this->paymentMethod->read($this->input->post('payment_method_id'));
              $paymentMethodExists = $this->paymentMethod->exists();
            }
            else
            {
              foreach($_POST as $key=>$value)
                $params[$key] = $this->input->post($key);
              if( !$this->paymentMethod = $this->auth_user->addPaymentMethod($params) )
              {
                $this->session->set_usermsg(4, 'Sorry, your card was not accepted. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
                redirect('designtourney/projects/new/'.$this->project->id.'?continue=4#tab-start-contest', true);
                exit;
              }
              else
              {
                $paymentMethodExists = true;
                $paymentMethodAdded = true;
                $this->load->model('notification', 'notification', true);
                // send out a notification about the new payment method that was added
                $this->notification->newPaymentMethod($this->paymentMethod, 'designtourney');
              }
            }
            if( $paymentMethodExists and $this->paymentMethod->chargeProfile( $amount - $balance_credit ) ) // when charging the card, subtract from existing credits first
            {
              $paymentReceived = true;
            }
          }
        break;
        case 'paypal':
          $this->load->library('paypal_lib');
          if( $this->paypal_lib->validate_ipn() )
          {
            $amount = $this->paypal_lib->ipn_data['custom'];
            $amount = json_decode( $amount );
            $amount = $amount->amount;

            $amount_paid = $this->paypal_lib->ipn_data['mc_gross'];
            $balance_credit = $amount - $amount_paid;

            $this->auth_user->read($this->project->owner()->id);

            $this->paymentMethod = $this->auth_user->paypalPaymentMethod();
            $paymentReceived = true;
          }
        break;
        case 'manual':
          if( $this->auth_user->isAdministrator() )
          {
            $this->auth_user->read($this->project->owner()->id);
            $this->paymentMethod = $this->auth_user->unknownPaymentMethod();
            $amount = $this->project->amount()  - $balance_credit;
            $paymentReceived = true;
          }
        break;
      }
      if( $paymentReceived )
      {
        $this->load->model('payment', 'payment', true);
        $this->load->model('notification', 'notification', true);

        // Charging the account for the contest
        $this->payment->source_id = $this->project->id;
        $this->payment->site = config_item('sites')->designtourney;
        $this->payment->amount = $amount; // when creating the fee, we don't subtract the credits; this is the cost of the contest
        $this->payment->date = date('Y-m-d H:i:s');
        $this->payment->type = payment::$_TYPES['design contest fee'];
        $this->payment->note = 'Credit transfer to HiretheWorld for design contest "'.$this->project->name.'"';
        $this->funded = 1;
        $this->payment->save();
        $date = $this->payment->date;
        $this->payment->clear();

        // Payment for paying for the contest
        $this->payment->source_id = $this->paymentMethod->id;
        $this->payment->site = config_item('sites')->designtourney;
        $this->payment->amount = $amount - $balance_credit; // when paying it off, we pay what our existing credits can't pay off
        $this->payment->date = date('Y-m-d H:i:s');
        $this->payment->type = payment::$_TYPES['payment method'];
        $this->payment->funded = 1;
        switch( $purpose )
        {
          case 'publish':
            if( !$this->project->published() )
            {
              $this->project->start_date = date('Y-m-d H:i:s');
              $this->project->status = project::$_STATUS['Open'];
              $this->project->save();
              $this->project->saveFeatures(null, null, $date);
              $this->project->savePrizes(null, $date);
              $this->payment->note = 'Payment to start Design Contest "'.$this->project->name.'"';
              $this->notification->published($this->project);

              $this->session->set_usermsg(2, 'Congratulations on starting a new contest! Be sure to check out some of our <a href="http://hiretheworld.zendesk.com/entries/471447-how-can-i-ensure-that-my-contest-will-receive-a-lot-of-entries" target="_blank">best practices</a>!');
            }
          break;
          case 'features':
            $this->payment->note = 'Payment to add features, prizes or extend Design Contest "'.$this->project->name.'"';

            if( $type == 'credit card' )
              $addOns = $this->input->post('addOns');
            elseif( $type == 'paypal' )
              $addOns = $this->paypal_lib->ipn_data['custom'];
            $addOns = json_decode($addOns, true);

            foreach( $addOns as $key => $collection )
            {
              if( $key == 'features' )
                $this->project->saveFeatures($collection, null, $date);
              elseif( $key == 'prizes' )
                $this->project->savePrizes($collection, $date);
              elseif( $key == 'extend' )
              {
                $this->project->extended = $date;
                $this->project->length += project::$_EXTENSION_LENGTH;
              }
            }
            $this->project->save();

            $this->session->set_usermsg(2, 'Thank you. Your payment of ' .money($this->payment->amount($this->auth_user) ). ' has been received and the changes have been applied to your contest.');
          break;
        }


        // If there is a paymentMethod that the user paid with
        if( $this->paymentMethod->exists() )
        {
          // Read the systemProject based on the child id and the project type
          // In order to understand this bit, you need to know how the project
          // hierarchy works ( or talk to Samson, because he's awesome ).
          $this->load->model('systemproject', 'systemProject');
          $this->systemProject->read_job( config_item('sites')->designtourney, $this->project->id )->savePaymentMethod( $this->paymentMethod );
        }

        if ( ($amount - $balance_credit) > 0)
        {
          $this->payment->save();
          $this->notification->paymentReceived($this->payment);
        }
        if( $this->project->is('tp') and !$this->project->is('nda') and ENVIRONMENT == 'production' )
        {
          $this->load->library('tweet');
          $this->config->item('tweet_access_token');
          $this->tweet->set_tokens( array('oauth_token'=>$this->config->item('tweet_access_token'), 'oauth_token_secret'=>$this->config->item('tweet_token_secret')) );
          $this->load->library('bitly');
          $message = money($this->project->combinedPrizeAmounts(), true).' up for grabs! New '.$this->project->projectType()->name.' contest for "'.$this->project->name.'" : '.$this->bitly->shorten(site_url('designtourney/project/'.url_title($this->project->name).'/brief/'.$this->project->id));
          $this->tweet->call('post', 'statuses/update', array('status' => $message));
          $this->tweet->logout();
        }

        if( ENVIRONMENT == 'production' )
        {
          $users[$user->user_name] = array('amount' => $amount, 'method' => $this->payment->source()->cardType(), 'note' => $this->payment->note, 'balance_credit' => $balance_credit);
          $this->load->helper('email');
          $data['user']->email_address = 'payments@hiretheworld.com';
          $data['subject'] = 'WOOT';
          $data['view'] = 'emails/admin/payment-received-admin';
          $data['paying_users'] = $users;
          sendEmail($data);
        }
        redirect('designtourney/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
        exit;
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, there was a problem with the transaction. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
        redirect('designtourney/projects/new/'.$this->project->id.'?continue=4#tab-start-contest', true);
        exit;
      }
    }
  }


  function refundStart($id)
  {
    $this->project->read($id);
      
    if (($this->project()->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->project->exists())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if(
      $this->auth_user->isAdministrator()
      and $this->project->published()
      and $this->project->status == project::$_STATUS['Open']
      and $this->project->ended()
    )
    {
      $this->project->refundStart();
      $this->session->set_usermsg(2, 'The contest\'s refund process has started.');
    }
    else {
      $this->session->set_usermsg(4, 'Only administrators and Yoda are eligible to refund contests.');
    }

    if( $this->auth_user->isAdministrator() ) {
      redirect('admin/refunds');
    }
    else {
      redirect('designtourney/projects');
    }
  }

  function refundComplete($id)
  {
    # change the refunded flag to true and change the projects status to Completed
    $this->project->read($id);  
    
    if (($this->project()->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->project->exists())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if(
      $this->auth_user->isAdministrator()
      and $this->project->published()
      and $this->project->status == project::$_STATUS['Refund']
      and $this->project->ended()
    )
    {
      $this->project->refundComplete();
      $this->session->show_usermsg( 2, 'The projects refund process has been completed.');
    }

    if( $this->auth_user->isAdministrator() ) {
      redirect('admin/refunds');
    }
    else {
      redirect('designtourney/projects');
    }
  }

  function paid()
  {
    $data['info'] = $_POST;
    $data['view'] = 'projects/paid';
    $this->load->view('includes/main', $data);
  }

  function extend($id, $type = null)
  {
    $this->project->read( $id );  
    
    if (($this->project()->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->project->exists())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    if( is_null($type) )
    {
      if( !$this->auth_user->owns($this->project) )
      {
        $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before extending it.');
        redirect('users/login');
      }
      elseif( $this->project->extendable(project::$_EXTEND_FREE_CHAR) )
      {
        $this->project->length += project::$_EXTEND_FREE_LENGTH;
        $this->project->extend_type .= project::$_EXTEND_FREE_CHAR;

        $this->project->save();
        $this->session->set_usermsg(2, 'Your contest has been extended by 1 day!');
        redirect('designtourney/projects/mine');
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, you are no longer eligible for a free extension.');
        redirect('designtourney/projects/mine');
      }
    }
    elseif( $type == 'paid' )
    {
      $this->load->library('paypal_lib');
      if ($this->paypal_lib->validate_ipn())
      {
        $this->project->read( $id );
        $this->project->extend_type .= project::$_EXTEND_PAID_CHAR;
        $this->project->length +=project::$_EXTEND_PAID_LENGTH;
        $this->project->save();
      }
    }
  }

  /*
    mine:
    get a list of my projects,
    both active and non-active.
   */

  function mine()
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before viewing your contests.');
      redirect('users/login');
    }
    elseif( $this->auth_user->isClient() )
    {
      $data['user'] = $this->auth_user;
      $this->project->setOwner($this->auth_user);
      $data['projects'] = $this->project->get( array(), array('end_date'=>'desc') );
      if( $this->auth_user->isAdministrator() )
        $data['projects'] += $this->project->recent();
    }
    elseif( $this->auth_user->isProvider() )
    {
      $data['user'] = $this->auth_user;
      $this->project->setWatcher($this->auth_user);
      $projects = $this->project->paidProjects();
      $data['projects'] = array();
      foreach( $projects as $project)
      {
        $this->project->load($project);
        $data['projects'][] = $project;
      }
    }
    $data['projectObject'] = $this->project;
    $data['view'] = 'projects/mine';
    $data['page'] = 'mine';
    $data['assets'] = get_assets('projects/mine');
    $data['page_title'] = 'My Contests';
    $data['page_description'] = '';
    $this->load->view('includes/main', $data);
  }

  function all($project_type_id = null, $page_number = 1, $status = null)
  {
    $this->load->library('pagination');
    $config['per_page'] = 1;

    $this->load->model('projecttype', 'projectType', true);
    $this->load->model('category', 'category', true);
    if( is_numeric($project_type_id) )
      $this->projectType->read($project_type_id);
    $data['projects'] = $this->project->paidProjects( $page_number, $project_type_id, $status, category::$_TYPES['dt_project'] );
    $data['category_type'] = category::$_TYPES['dt_project'];
    $data['view'] = 'projects/list';
    $data['page'] = 'list';
    $data['projectObject'] = $this->project;
    $data['assets'] = get_assets('projects/all');
    $data['page_title'] = 'Browse Design Contests';
    $data['categories'] = $this->category->all(category::$_TYPES['dt_project']);
    $data['categoryObject'] = $this->category;
    $data['projectTypeObject'] = $this->projectType;
    $data['project_type_id'] = $this->projectType->id;
    $data['status'] = $status;
    if( $this->projectType->exists() )
    {
      $config['uri_segment'] = 7;
      $category = strtolower(url_title($this->projectType->category()->name));
      $projectType = strtolower(url_title($this->projectType->name));

      $config['base_url'] = site_url('browse/'.url_title($projectType . "Design Contests").':(c'.$this->projectType->id).')';

      $data['page_title'] .=' &raquo; '.$this->projectType->category()->name.' &raquo; '.$this->projectType->name;
    }
    else
    {
      $config['base_url'] = site_url('browse/Design-Contests:(DESIGN)');
      $config['uri_segment'] = 5;
    }

    $config['total_rows'] = floor($this->project->numberOfPaidProjects($this->projectType->id, $status, $data['category_type']) / 15 + 1);
    $this->pagination->initialize($config);

    $data['page_description'] = 'World&#8217;s best logo, website, T-shirt and other creative contests. Hire the World for all your design needs!';

    $this->load->view('includes/main', $data);
  }

  function featured()
  {
    $this->load->model('entry', 'entry', true);
    $data['project']  = $this->project;
    $data['projects'] = $this->project->featured();
    $data['container_bucket'] = $this->config->item('container_bucket');
    $data['view'] = 'projects/list-featured';
    $data['page'] = 'list';
    $data['projectObject'] = $this->project;
    $data['entryObject'] = $this->entry;
    $data['assets'] = get_assets('projects/featured');
    $data['page_title'] = 'Browse Design Contests';
    $data['page_description'] = 'World&#8217;s best logo, website, T-shirt and other creative contests. Hire the World for all your design needs!';
    $this->load->view('includes/main', $data);
  }

  function watch($project_id)
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log before watching this contest.');
      redirect('users/login');
    }
    $this->project->read( $project_id );
      
    if (($this->project()->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->project->exists())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->auth_user->watch($this->project);

    $this->session->set_usermsg(2, 'You are now watching this contest!');
    redirect('designtourney/project/'.url_title($this->project->name).'/entries/'.$this->project->id);
  }

  function addCommentToDesign()
  {
    $designer_id = $this->input->post('designer_id');
    $project_id = $this->input->post('project_id');
    $entry_id = $this->input->post('entry_id');
    $this->load->model('dt_user', 'designer', true);
    $this->load->model('entry', 'entry', true);
    $this->entry->read($entry_id);
    $this->designer->read($designer_id);

    $this->project->read( $project_id );
      
    if (($this->project()->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->project->exists())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    

    if( !($this->auth_user->owns($this->project) or $this->auth_user->id == $designer_id) )
      redirect('users/login');
    $this->load->model('comment', 'comment', true);
    $this->comment->populate( $this->input );
    $this->comment->toDesigns($designer_id, $project_id);

    $this->load->model('notification', 'notification', true);
    if ($designer_id != $this->comment->user_id)
      $this->notification->commentForDesigner($this->entry);
    elseif( $this->project->owner()->id != $this->comment->user_id)
      $this->notification->commentForOwner($this->entry);

    $this->session->set_usermsg(2, 'Your comment has been sent.');
    redirect('designtourney/entries/view/'.$entry_id);
  }

  function addComment()
  {
    $project_id = $this->input->post('project_id');
     
    if (($this->project()->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->project->exists())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    

    if( !$this->auth_user->loggedIn())
      redirect('users/login');
    $this->load->model('comment', 'comment', true);

    $this->comment->populate( $this->input );
    $this->project->read($project_id);
    $this->comment->toProject($this->project);
    $this->session->set_usermsg(2, 'Your comment has been sent.');
    $this->auth_user->setVisit($this->project);
    redirect('designtourney/project/'.url_title($this->project->name).'/entries/'.$this->project->id);
  }

  function addWinnerComment()
  {
    $entry_id = $this->input->post('entry_id');
    $this->load->model('entry', 'entry', true);
    if( !$this->auth_user->loggedIn())
      redirect('users/login');
    $this->load->model('comment', 'comment', true);

    $this->comment->populate( $this->input );
    $this->entry->read($entry_id);
     
    if (!$this->entry->project()->exists() or ($this->entry->project()->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    

    $this->comment->toWinner($this->entry);

    $this->load->model('notification', 'notification', true);
    if ($this->entry->designer_id != $this->comment->user_id)
      $this->notification->wrapupCommentForDesigner($this->entry);
    elseif ($this->comment->user_id != $this->entry->project()->owner()->id)
      $this->notification->wrapupCommentForOwner($this->entry);

    $this->session->set_usermsg(2, 'Your comment has been sent.');
    redirect('designtourney/projects/wrap-up/'.$this->entry->project_id);
  }

  function processUpload()
  {
    $this->load->helper('path');
    $this->load->library('upload');
    $config['upload_path'] = './application/tmp/';
    $config['allowed_types'] = '*';
    $config['max_size'] = '20480';
    $config['encrypt_name'] = true;

    $this->load->model('entry', 'entry', true);
    $this->entry->read($this->input->post('entry_id'));
    
    if (!$this->entry->project()->exists() or ($this->entry->project()->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    

    $this->upload->initialize($config) ;
    if ( $this->upload->do_upload('file') )
    {
      $data = $this->upload->data();

      $this->entry->project()->uploadWinningFile($data, $this->entry);

      $this->load->model('notification', 'notification', true);
      $this->notification->filesUploaded($this->entry);

      $this->session->set_usermsg(2, 'Great! Your file has been uploaded, and the employer has been notified.');
      redirect('designtourney/projects/wrap-up/'.$this->entry->project()->id);
    }
    else
    {
      $this->session->set_usermsg(4, $this->upload->display_errors('', ''));
      redirect('designtourney/projects/wrap-up/'.$this->entry->project()->id);
    }

  }

  function wrapUp($id)
  {
    $this->project->read($id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    $this->load->model('projectWinner', 'projectWinner', true);
    if( $this->auth_user->owns($this->project) or $this->auth_user->wins($this->project))
    {
      if( !$this->auth_user->hasCompleted('contact') )
      {
        $this->session->set_usermsg(4, 'Please complete the required contact information before continuing to the wrap up.');
        redirect('users/contactInformation');
      }
      elseif( !$this->auth_user->hasCompleted('email') )
      {
        $this->session->set_usermsg(4, 'Please confirm your email address before continuing to the wrap up.');
        redirect('home');
      }
      else
      {
        $this->load->model('comment', 'comment', true);
        $this->load->model('rating', 'rating', true);
        $data['commentObject'] = $this->comment;
        if( $this->auth_user->owns($this->project) )
          $data['provider_ratings'] = $this->rating->provider();
        elseif( $this->auth_user->wins($this->project) )
          $data['client_ratings'] = $this->rating->client();
        $data['site_ratings'] = $this->rating->site();
        $data['project'] = $this->project;
        $data['winners'] = $this->project->winners();
        $this->load->model('entry', 'entry', true);
        $data['projectWinnerObject'] = $this->projectWinner;
        $data['page'] = 'wrapup';
        $data['user'] = $this->auth_user;
        $data['view'] = 'projects/wrap-up';
        $data['assets'] = get_assets('projects/wrapUp');
        $data['page_title'] = 'Download Files';
        $data['page_description'] = '';
        $this->load->view('includes/main', $data);
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer or winning contractor before continuing to the wrap up.');
      redirect('users/login'); // checked message and aware of problems
    }
  }

  function changePrizes($id)
  {
    $this->project->read($id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->load->model('entry', 'entry', true);
    if( !$this->auth_user->owns($this->project) )
    {
      $this->session->set_usermsg(9, 'Please log in as the employer before modifying your prizes.');
      redirect('users/login');
    }
    else
    {
      $data['prizes'] = $this->project->prizes();
      $data['entryObject'] = $this->entry;
      $data['user'] = $this->user;
      $data['view'] = 'projects/change_prizes';
      $data['assets'] = get_assets('projects/wrapUp');
      $data['page_title'] = 'Change Prizes';
      $data['page_description'] = '';
      $this->load->view('includes/main', $data);
    }

  }

  function confirm($id, $prize_rank)
  {
    $this->project->read( $id );
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if($this->auth_user->owns($this->project) and !$this->project->isConfirmed($prize_rank))
    {
      $this->project->setConfirmed($prize_rank);
      $winner = $this->project->winners($prize_rank);

      $this->load->model('projectwinner', 'projectWinner', true);
      $this->projectWinner->load($winner);

      $this->dt_user->read($this->projectWinner->entry()->designer()->id);

      $this->load->model('notification', 'notification', true);
      $this->notification->filesConfirmDesigner($this->projectWinner);

      if( !$this->projectWinner->requiresRating() )
      {
        $this->project->payWinner($prize_rank);
        $this->notification->filesConfirmOwner($this->projectWinner);
      }
      redirect('designtourney/projects/wrap-up/'.$id.'/#prize-'.$prize_rank, true);
    }
    elseif( $this->project->isConfirmed($prize_rank) )
    {
      $this->session->set_usermsg(4, 'This entry has already been confirmed!');
      redirect('designtourney/projects/wrap-up/'.$id.'/#prize-'.$prize_rank, true);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the employer before confirming files.');
      redirect('users/login');
    }
  }

  function saveRating()
  {
    $this->load->model('projectwinner', 'projectWinner', true);
    $this->projectWinner->read( $this->input->post('project_winner_id') );
    $this->project = $this->projectWinner->project();
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    

    if( $this->auth_user->owns($this->project) or $this->auth_user->wins($this->project) )
    {
      $this->load->model('rating', 'rating', true);
      if( $provider_rating = $this->input->post('provider_rating') )
        $this->rating->rateProvider( $this->projectWinner->id, $this->projectWinner->entry()->designer_id, 2, $provider_rating );
      elseif( $client_rating = $this->input->post('client_rating') )
        $this->rating->rateClient( $this->projectWinner->id, $this->projectWinner->project()->owner_id, 2, $client_rating );
      if( $site_rating = $this->input->post('site_rating') )
        $this->rating->rateSite($this->projectWinner, $site_rating, $this->config->item('sites')->designtourney);

      $this->load->model('comment', 'comment', true);
      if( trim( $this->input->post('comments_for_provider') ) != '' )
      {
        $this->comment->body = trim( $this->input->post('comments_for_provider') );
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toProvider($this->projectWinner->id, $this->config->item('sites')->designtourney);
      }
      elseif( trim( $this->input->post('comments_for_client') ) != '' )
      {
        $this->comment->body = trim( $this->input->post('comments_for_client') );
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toClient($this->projectWinner->id, $this->config->item('sites')->designtourney);
      }
      if( trim( $this->input->post('site_comments') ) != '' )
      {
        $this->comment->clear();
        $this->comment->body = trim( $this->input->post('site_comments') );
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toSite($this->projectWinner->id, $this->config->item('sites')->designtourney);
      }
      if( $provider_rating )
      {
        $this->load->model('notification', 'notification', true);
        $this->notification->filesConfirmOwner($this->projectWinner);
      }
      elseif( $client_rating )
      {
        $this->project->payWinner($this->projectWinner->prize_rank);
        $this->session->set_usermsg(2, 'The prize has been transferred to your account.');

        if (!$this->project->is('see') and !$this->project->is('nda'))
        {
          foreach( $this->project->winners() as $winner )
          {
            $this->projectWinner->load($winner); // save all of this user's entries into the portfolio
            if ($this->projectWinner->entry()->designer_id == $this->auth_user->id)
              $this->projectWinner->entry()->saveToPortfolio();
          }
        }
      }

      foreach( $this->project->winners() as $winner )
      {
        $this->projectWinner->load($winner);
        if( !( $this->projectWinner->requiresRating() and $this->project->owner()->rated($this->projectWinner) and $this->projectWinner->entry()->designer()->rated($this->projectWinner) or !$this->projectWinner->requiresRating() ) )
        {
          $this->project->status = project::$_STATUS['Wrap Up'];
          break;
        }
        else
        {
          $this->project->status = project::$_STATUS['Complete'];
        }
      }
      $this->project->last_rated = date('Y-m-d H:i:s');
      $this->project->save();

      // Now that the project is saved, let's make sure it's
      // a complete project before we try to auto-verify
      // the payment method that was used to start it.
      if( $this->project->status('Complete') )
      {
        // get the paymentMethod that was used to start this project.
        $this->load->model('systemproject', 'systemProject');
        $this->systemProject->read_job( config_item('sites')->designtourney, $this->project->id );
        $paymentMethod = $this->systemProject->paymentMethod( 'initial', false );

        // Now if the payment method is unverified and the user does not have
        // another verified primary payment methods, then let's mark this one
        // a primary verified payment method and notify them.
        if( $paymentMethod->is('unverified') and !$paymentMethod->owner()->hasVerifiedPaymentMethod() )
        {
          $paymentMethod->markPrimaryVerified();
          $this->load->model('notification', 'notification', true);
          $this->notification->paymentMethodAuto($paymentMethod);
        }

        // If the user does have another verified primary payment method,
        // then let's just mark this as verified ( but not primary ), and let
        // them know that this card's also verified.
        elseif( $paymentMethod->owner()->hasVerifiedPaymentMethod() )
        {
          $paymentMethod->markVerified();
          $this->load->model('notification', 'notification', true);
          $this->notification->paymentMethodVerified($paymentMethod, true);
        }
      }

      redirect('designtourney/projects/wrap-up/'.$this->project->id.'/#prize-'.$this->projectWinner->prize_rank, true);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before saving the rating.');
      redirect('users/login');
    }
  }

  function removeFile($project_id, $file_id = null)
  {
    $this->project->read($project_id);    
   
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
        
    $data['data'] = true;
    if( !$this->auth_user->owns($this->project) and is_null($file_id) )
      $data['data'] = false;
    elseif( $this->auth_user->owns($this->project) )
    {
      if( !$this->project->deleteFile() )
        $data['data'] = false;
    }
    elseif( is_numeric($file_id) and $this->project->file($file_id) and $this->project->file($file_id)->designer_id == $this->auth_user->id )
    {
      if( !$this->project->deleteFile('winning_file', $file_id) )
        $data['data'] = false;
    }
    else
      $data['data'] = false;

    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  /**
   * Renders the appropriate New Contest Budget choice Box, for a given project_type_id and returns the HTML. Intended to be used via AJAX on the new contest page.
   *
   * @param integer new_project_type_id The project_type_id for the new project
   * @access public
   * @return string
   */
  public function getBudgetBox($new_project_type_id)
  {
    $this->project->project_type_id = $new_project_type_id;
    $this->project->initializeProject($new_project_type_id);
    $data['project'] = $this->project;
    $this->load->view('projects/budget_box', $data);
  }

  function newProject( $id = null )
  {
    $this->load->helper( array('encoding', 'form', 'cookie') );
    $this->load->model('file');
    $this->load->model('country');
    $this->load->model('category');
    $this->load->model('paymentmethod');
    
    if( is_numeric( $id ) )
      $this->project->read( $id );
    if( $this->project->exists() and !$this->project->isDeleted() and !$this->input->get('continue') )
    {
      redirect( 'designtourney/projects/new/'.$this->project->id.'/?continue=2#tab-create-brief', true );
      exit;
    }
     
    if( !$this->project->exists() and !$this->input->get('clear_old_contest') and $this->input->cookie('htw_design_contest') and $contest_cookie = pre_ci_decode_decrypt_object( $this->input->cookie('htw_design_contest') ) )
    {
      $this->project->read( $contest_cookie->id ); 
      if( $this->project->exists() and !$this->project->isDeleted() and !$this->input->get('continue') and !$this->input->get('step'))
      {
        $link = '';
        if( $contest_cookie->step == 2 or !isset( $contest_cookie->step ) )
          $link = '<a href="'.site_url('designtourney/projects/new/?continue=2#tab-create-brief', true).'" title="Design Brief" class="action">Yes</a>';
        elseif( $contest_cookie->step == 3 )
          $link = '<a href="'.site_url('designtourney/projects/new/?continue=3#tab-contest-details', true).'" title="Design Contest Details" class="action">Yes</a>';
        elseif( $contest_cookie->step == 4 )
          $link = '<a href="'.site_url('designtourney/projects/new/?continue=4#tab-start-contest', true).'" title="Start Your Contest" class="action">Yes</a>';

        $link .= '<a href="'.site_url('designtourney/projects/new/?clear_old_contest=1', true).'" title="Start all over" class="action silver">No</a>';
        $this->session->set_usermsg(5, 'You have a draft contest saved with us. Would you like to continue with that one? '.$link);
      }
    } 
     
    if ($this->project->deleted) 
    {
      redirect(site_url('designtourney/projects/new/?clear_old_contest=1', true));
      exit;
    }
      
    if( !$this->project->exists() and $this->input->get('step') )
    {
      $this->project->saved = date('Y-m-d H:i:s');
      $this->project->project_type_id = $this->input->get('project_type_id');
      $this->project->initializeProject( $this->project->project_type_id );
      $this->project->budget_type_id = $this->project->budgetType('standard')->id;
      $this->project->status = project::$_STATUS['Draft'];
      $this->project->length = $this->project->budgetType('standard')->max_length;
      $this->project->name = project::$_GENERATED_TITLES[ mt_rand(1, 5) ];
      $this->project->save();
      $this->project->savePrizes( array( round($this->project->budgetType('standard')->prize_multiplier * $this->project->minimumPrize()) ) ); 
      $budgetType = $this->project->budgetType();
      $this->project->saveFeatures( null, $budgetType['features'] );
    }
    elseif( $this->input->get('project_type_id') and $this->project->project_type_id != $this->input->get('project_type_id') )
    {
      $this->project->project_type_id = $this->input->get('project_type_id');
      $this->project->save();
      $budgetType = $this->project->budgetType( 'standard' );
      $this->project->savePrizes( array( round($budgetType->prize_multiplier * $this->project->minimumPrize()) ) ); 
      $this->project->saveFeatures( null, $budgetType->features );
    }
    elseif( $this->project->exists() )
      $this->project->initializeProject( $this->project->project_type_id, $this->project->budget_type_id );

    $contest_cookie_name = 'htw_design_contest';
    if( $this->input->get('clear_old_contest') )
      $contest_cookie_expire = 0;
    else
      $contest_cookie_expire = 5 * 365 * 24 * 60 * 60;
    $cookie_object->id = $this->project->id;
    if( $this->input->get('step') )
      $cookie_object->step = $this->input->get('step');
    elseif( isset( $contest_cookie ) and $contest_cookie !== false )
      $cookie_object->step = $contest_cookie->step;
    else
      $cookie_object->step = 2;
    $contest_cookie = pre_ci_encode_encrypt_object( $cookie_object );
    setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');

    if( $this->input->get('clear_old_contest') ) {
      redirect('designtourney/projects/new');
      exit;
    }

    $data['project'] = $this->project;
    $data['fileObj'] = $this->file;
    $data['categoryObject'] = $this->category;
    $data['categories'] = $this->category->all(category::$_TYPES['dt_project']);
    $data['project_type'] = $this->project->projectType();
    $data['view'] = 'projects/new';
    $data['styles'] = $this->getStyles();
    $data['assets'] = get_assets('projects/newProject');
    $data['page_title'] = 'Start a New Contest';
    $data['page_description'] = 'Start a new design project. You can choose from a variety of categories such as logo design, website design, stationery design, T-shirt design and many more.';
    
    if( $this->input->get('step') >= 2 or $this->input->get('continue') >= 2 )
    {
      $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['years'] = array();
      for( $i = 0; $i <= 10; $i++ )
      {
        $year = date('y') + $i;
        $data['years'][$year] = date('Y') + $i;
      } 
      $data['mandatoryQuestions'] = $this->project->questions('mandatory');
      $data['optionalQuestions'] = $this->project->questions('optional');
      $data['sliderQuestions'] = $this->project->questions( false, 'slider' );
      $data['paymentMethodObject'] = $this->paymentmethod;
    }

    if( $this->input->get('step') == 4 or $this->input->get('continue') == 4 )
    {
      if( $this->auth_user->loggedIn() )
      {
        $balance_credit = $this->auth_user->balance(null, null, true);
        if ( $balance_credit <= 0 ) 
          $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.
      }
      else
        $balance_credit = 0;
      
      if( ENVIRONMENT == 'production' )
        create_conversion_cookie( $this->project );

      $data['balance_credit'] = $balance_credit;
      $data['amount'] = $this->project->amount();
      $custom['amount'] = $data['amount'];
      $data['custom'] = json_encode( $custom );
    }

    if( $this->input->get('step') == 2 )
      $this->load->view('designtourney/projects/create-brief', $data);
    elseif( $this->input->get('step') == 3 )
      $this->load->view('designtourney/projects/contest-details', $data);
    elseif( $this->input->get('step') == 4 )
      $this->load->view('designtourney/projects/start-contest', $data);
    else
      $this->load->view('includes/main', $data);
  }

  function entries_ajax($project_id, $filter = 'all', $page_number = 1, $designer_id = null)
  {
    $order = $this->input->get('order');
    $data['canViewRatings'] = false;
    $this->history->exclude();
    $this->load->model('entry', 'entry', true);
    $this->project->read($project_id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    $conditions = null;
    if( $page_number == 'null' )
    {
      unset($page_number);
      $conditions = array('dt_entries.deleted'=>0);
    }
    $data['page'] ='entries';
    if( !is_null($designer_id) )
    {
      $conditions = array('dt_entries.designer_id'=>$designer_id);
      $data['page'] = 'designer_entries';
    }
    if ( $this->input->get('rating')=='yes' )
      $data['rating'] = 'yes';
    else
    {
      if( $this->auth_user->canViewRatings($this->project) or $this->session->userdata('canVote'.$this->project->id) )
      {
        $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null, null, $order);
        $data['canViewRatings'] = true;
      }
      else
        $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null, $this->auth_user, $order);
      $data['rating'] = 'no';
    }
    $data['prizes'] = prepare_for_dropdown($this->project->prizes(true), array('Award $1 : $$2', 'prize_rank', 'amount'), 'prize_rank');
    $data['entryObject'] = $this->entry;
    $data['project'] = $this->project;

    $this->load->view('projects/entries_ajax', $data);
  }

  function closeContest($project_id)
  {
    $this->project->read($project_id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    if( $this->auth_user->owns($this->project) )
    {
      $this->project->endContest();
      $this->load->model('notification', 'notification', true);
      $this->notification->contestEnded($this->project);
      $all = $this->project->listParticipants();
      $this->load->model('HTW_user', 'user', true);
      foreach($all as $guy)
      {
        $user = $this->user->load($guy);
        $this->notification->contestEndedEarly($this->project, $guy);
      }
    }
    redirect('designtourney/project/'.url_title($this->project->name).'/entries/'.$project_id);
  }



/**********************************************************
      PRIVATE FUNCTIONS
***********************************************************/

  /*
    getStyles:
    performs a query of the db to get all styles, then puts
    them in a value=>label format for the dropdown function
    in the view page.
   */

  private function getStyles()
  {
    $this->load->model('style', 'style', true);
    return $this->style->all();
  }

  private function guaranteeEntries()
  {
    $this->load->library('s3');
    $container = $this->config->item('container_bucket');
    $bucket = $this->project->bucket();

    $this->load->model('entry', 'entryObject', true);
    foreach($this->project->entries(null, null) as $entry)
    {
      $entry = $this->entryObject->load($entry);
      $image = $this->s3->getObject($entry->name(), $bucket);
      file_put_contents('./application/tmp/'.$entry->name(), $image);
      $image = str_replace("\\", "/", realpath('./application/tmp/'.$entry->name()));
      $entry->createThumb($image);
      if( $entry->deleted )
        $entry->waterMark('withdrawn');
      if( file_exists($image) )
        unlink($image);
    }
  }


  private function setDirections($list, $order_by, $direction)
  {
    $directions['active'] = array('start_date'=>'asc', 'end_date'=>'desc', 'number_of_entries'=>'desc', 'category'=>'asc');
    $directions['recent'] = array('start_date'=>'asc', 'end_date'=>'asc', 'number_of_entries'=>'desc', 'category'=>'asc');
    $directions['old'] = array('start_date'=>'asc', 'end_date'=>'asc', 'number_of_entries'=>'desc', 'category'=>'asc');
    if( $order_by == 'start_date')
    {
      if( $direction == 'asc' )
        $directions[$list]['start_date'] = 'desc';
      else
        $directions[$list]['start_date'] = 'asc';
    }

    if( $order_by == 'end_date')
    {
      if( $direction == 'asc' )
        $directions[$list]['end_date'] = 'desc';
      else
        $directions[$list]['end_date'] = 'asc';
    }

    if( $order_by == 'number_of_entries')
    {
      if( $direction == 'asc' )
        $directions[$list]['number_of_entries'] = 'desc';
      else
        $directions[$list]['number_of_entries'] = 'asc';
    }

    if( $order_by == 'category')
    {
      if( $direction == 'asc' )
        $directions[$list]['category'] = 'desc';
      else
        $directions[$list]['category'] = 'asc';
    }

    return $directions;
  }

  private function setupPayPal($type, $data = null)
  {
    $this->load->library('paypal_lib');
    if( ENVIRONMENT == 'production' )
      $this->paypal_lib->add_field('business', 'paypal@designtourney.com');
    else
      $this->paypal_lib->add_field('business', 'arash@designtourney.com');
    $this->paypal_lib->add_field('return', HTW.'designtourney/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
    $this->paypal_lib->add_field('cancel_return', HTW);
    if( $type == 'initial' )
    {
      $this->paypal_lib->add_field('notify_url', HTW.'designtourney/projects/pay/'.$this->project->id.'/paypal/publish'); // <-- IPN url

      $this->paypal_lib->add_field('item_name', 'Payment for Design Contest '.$this->project->name);
      $this->paypal_lib->add_field('item_number', 'HTW-DT:'.$this->project->id.'.'.$this->project->name);
      $this->paypal_lib->add_field('amount', number_format($data['amount'], 2));
    }
    elseif( $type == 'features')
    {
      $this->paypal_lib->add_field('notify_url', HTW.'designtourney/projects/pay/'.$this->project->id.'/paypal/features'); // <-- IPN url

      $this->paypal_lib->add_field('item_name', 'Payment to Add features or extend '.$this->project->name);
      $this->paypal_lib->add_field('item_number', 'HTW-DT:'.$this->project->id.'.'.$this->project->name.'.features-added');
      $this->paypal_lib->add_field('amount', number_format($data['amount'] + $data['tax'] - $data['balance_credit'], 2));
    }
    $this->paypal_lib->add_field('custom', $data['custom']); // <-- Verify return
    $this->paypal_lib->add_field('noshipping', '1');
    $this->paypal_lib->add_field('nonote', '1');

    return $this->paypal_lib->paypal_form();
  }

  private function getReferrals()
  {
    $this->load->model('referral', 'referral', 'true');
    $referrals = $this->referral->all();
    $temp[''] = 'Select One';

    foreach($referrals as $referral)
      $temp[$referral->id] = $referral->name;

    return $temp;
  }
}
?>
