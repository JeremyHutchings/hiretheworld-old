<?
/**
 * Projects
 *
 * @uses CI_Controller
 * @package Idea-Contests
 */
class Projects extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->config->setSite('idea_contests');
    $this->load->helper( array('form', 's3_auth', 'number', 'string') );
    $this->load->library('form_validation');
    $this->load->model('project', 'project', true);
    $this->load->model('paymentmethod', 'paymentMethod', true);
    $this->load->model('category', 'category', true);
  }

  public function checkType()
  {
    if( $this->project->getContestType() != category::$_TYPES['idea_contest'] )
    {
      show_404();
    }
  }

  function index()
  {
   // if( $this->auth_user->loggedIn() )
   // {
      $this->all();
  /*  }
    else
    {
      $this->featured();
    }*/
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
  public function create($project_type_id, $budget_type_id, $project_id = null)
  {
    $this->project->initializeProject($project_type_id, $budget_type_id);
    if (
        is_null($this->project->minimumPrize($project_type_id)) ||
        !$this->project->budgetTypeExists($budget_type_id)
       )
    {
      $this->session->set_usermsg(4, 'You have chosen an invalid contest type.');
      redirect('home');
    }
    elseif( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before starting a contest.');
      redirect('users/login');  // checked message and aware of problems
    }
    else
    {
      if( is_numeric($project_id) )
        $this->project->read($project_id);
      if( $this->project->exists() and !$this->auth_user->owns($this->project) )
      {
        $this->session->set_usermsg(4, 'Sorry, you do not have access to start this contest.');
        redirect('users/login');
      }  
      if ($this->project->exists() and $this->project->isDeleted() and !$this->auth_user->isAdministrator())
      {      
        $this->session->set_usermsg(4, 'This contest does not exist.');
        redirect('home');
		exit;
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
      $data['page_description'] = 'Fill out the idea brief to start a new project and receive designs for your logo, website, stationery or any other design within hours.';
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
    redirect('idea-contests/project/'.url_title($this->project->name).'/entries/'.$this->project->id);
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
    $this->project->read( $this->input->post('id') );
    
    if ($this->project->isDeleted() and !$this->auth_user->isAdministrator())
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->project->initializeProject($this->input->post('project_type_id'), $this->input->post('budget_type_id'));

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
        !is_null($this->project->minimumPrize($this->input->post('project_type_id'))) &&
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
        $this->history->push( 'idea-contests/projects/create/' . $this->project->project_type_id . '/' . $budgetType['id'] . '/' . $this->project->id);
        $this->load->model('notification', 'notification', true);
          $this->notification->savedContestDraft($this->project);
          $ci = &get_instance();
          $ci->load->helper('email');
          $admins = $this->db->query("SELECT * FROM users WHERE user_type_id =".htw_user::$_USER_TYPES['Administrator'])->result();
          foreach( $admins as $admin ) {
            $data['user'] = $admin;
            $data['project'] = $this->project;
            $data['source_id'] = $this->project->id;
            $data['subject'] = 'Saved contest draft';
            $data['view'] = 'emails/admin/contest-draft-lead';
            $data['body'] = $this->project->name.' has been saved as a draft.';
            sendEmail($data);
          }
      }
      else
      {
        $this->history->push( 'idea-contests/project/' . url_title($this->project->name) . '/preview/' . $this->project->id);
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
        redirect('idea-contests/projects/create/' . $this->project->project_type_id . '/' . $budgetType['id'] . '/' . $this->project->id);
      }

    }
    else
    {
      // shouldn't get to here
      $this->session->set_usermsg(4, 'You have supplied an invalid prize amount or contest length.');
      redirect('idea-contests/projects/create/' . $this->project->project_type_id . '/' . $budgetType['id'] . '/' . $this->project->id);
    }
  }

  function delete($id)
  {
    $this->project->read($id);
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
      redirect('idea-contests/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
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

    $this->checkType();
    $this->project->signNDA($this->auth_user);
    redirect('idea-contests/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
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
    $this->load->model('projectWinner', 'projectWinner', true);
    if( !$this->auth_user->owns($this->project) && $rating )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before rating its entries.');
      redirect('users/login'); // checked message and aware of problems
    }
    else
    {
      if( !$this->auth_user->canView($this->project) and !$this->session->userdata('canVote'.$this->project->id) )
      {
        $this->session->set_usermsg(9, 'You must be logged in as a contractor or this contest\'s employer to view the entries. If you have not registered, please sign up.');
        redirect('users/login');  // checked message and aware of problems
      }
      elseif( $this->project->is('nda') and $this->auth_user->loggedIn() and !$this->auth_user->signedNDA($this->project) and !$this->session->userdata('canVote'.$this->project->id) )
        redirect('idea-contests/projects/nda/'.$this->project->id);
      else
      {
        $this->load->model('paymentmethod', 'paymentMethod', true);
        $this->load->library('pagination');
        $config['per_page'] = 1;
        $config['uri_segment'] = 7;
        $config['total_rows'] = floor( $this->project->numberOfEntries($filter) / 40 + 1) ;
        $config['base_url'] = site_url('idea-contests/project/'.url_title($this->project->name).'/entries/'.$this->project->id.'/'.$filter);
        $this->pagination->initialize($config);

        $this->load->model('comment', 'comment', true);
        $data['winners'] = $this->project->winners();
        $data['projectWinnerObject'] = $this->projectWinner;
        $this->comment->project_id = $this->project->id;

        $this->load->model('entry', 'entry', true);
        $this->load->model('rating', 'feedbackRating', true);

        $data['provider_ratings'] = $this->feedbackRating->provider();
        $data['client_ratings'] = $this->feedbackRating->client();
        $data['site_ratings'] = $this->feedbackRating->site();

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
        $data['project'] = $this->project;
        $data['page_number'] = $page_number;
        $data['filter'] = $filter;
        $data['prizes'] = prepare_for_dropdown($this->project->prizes(true), array('Award $1 : $$2', 'prize_rank', 'amount'), 'prize_rank');
        $data['rating'] = $rating;
        if( $rating )
          $data['page'] = 'rating';
        else
          $data['page'] = 'entries';
        $data['content_file'] = 'projects/entries-list';
        $data['project_discussion'] = $this->load->view('projects/discussion', $data, true);
        $data['view'] = 'projects/view';

        $data['assets'] = get_assets('projects/viewEntries');
        $data['page_title'] = 'Idea Contests &raquo; '.$this->project->name.' &raquo; '.$this->project->projectType()->category()->name.' - '.$this->project->projectType()->name.' &raquo; Entries page '.$page_number;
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
      $data['view'] ='projects/default-preview';

      $data['assets'] = get_assets('projects/preview');
      $data['page_title'] = 'Idea Contests &raquo; '.$this->project->name.' &raquo; Preview';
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
      $data['page_title'] = 'Idea Contests &raquo; '.$this->project->name.' &raquo; Add-Ons';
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
          $this->project->saveFeatures(null, $free_features);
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
          redirect('idea-contests/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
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
      $data['page_title'] = 'Idea Contests &raquo; '.$this->project->name.' &raquo; Payment';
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
      $this->session->set_usermsg(9, 'You must be logged in as a contractor or this contest\'s employer to view the brief. If you have not registered, please sign up.');
      redirect('users/login');
    }
    elseif( $this->project->is('nda') and $this->auth_user->loggedIn() and !$this->auth_user->signedNDA($this->project) and !$this->session->userdata('canVote'.$this->project->id) )
    {
      $this->session->set_usermsg(4, 'You must sign the Non-Disclosure Agreement before viewing this contest.');
      redirect('idea-contests/projects/nda/'.$this->project->id);
    }
    else
    {
      $this->load->model('comment', 'comment', true);
      $this->load->model('dt_user', 'author', true);
      $this->comment->project_id = $this->project->id;

      $data['budgetType'] = $this->project->budgetType();
      $data['commentObject'] = $this->comment;
      $data['comments'] = $this->project->comments();
      $data['project'] = $this->project;
      $data['page'] = 'brief';
      $data['content_file'] = 'projects/default-brief';
      $data['view'] = 'projects/view';

      $data['assets'] = get_assets('projects/viewBrief');
      $data['page_title'] = 'Idea Contests &raquo; '.$this->project->name.' &raquo; Idea Brief';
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
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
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
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->checkType();
    if( $this->auth_user->owns($this->project) or $type == "paypal" )
    {
      $paymentMethodExists = false;

      $paymentMethodAdded = false;
      $paymentReceived = false;
      switch( $type )
      {
        case 'credit card':
          // recalculate amount from data (and don't trust the browser)
          $amount = $this->input->post('amount');
          $balance_credit = $this->auth_user->balance(null, null, true);
          if ( $balance_credit <= 0 ) $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.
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
                redirect('idea-contests/projects/payment/'.$this->project->id);
              }
              else
              {
                $paymentMethodExists = true;
                $paymentMethodAdded = true;
                $this->load->model('notification', 'notification', true);
                // send out a notification about the new payment method that was added
                $this->notification->newPaymentMethod($this->paymentMethod, 'idea_contests');
              }
            }
            if( $paymentMethodExists and $this->paymentMethod->chargeProfile( $amount ) )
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

        $this->payment->source_id = $this->project->id;
        $this->payment->site = config_item('sites')->idea_contests;
        $this->payment->amount = $amount;
        $this->payment->date = date('Y-m-d H:i:s');
        $this->payment->type = payment::$_TYPES['idea contest fee'];
        $this->payment->note = 'Credit transfer to HiretheWorld for idea contest "'.$this->project->name.'"';
        $this->funded = 1;
        $this->payment->save();
        $date = $this->payment->date;
        $this->payment->clear();

        $this->payment->source_id = $this->paymentMethod->id;
        $this->payment->site = config_item('sites')->idea_contests;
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
            $this->payment->note = 'Payment to start Idea Contest "'.$this->project->name.'"';
            $this->notification->published($this->project);

            $this->session->set_usermsg(2, 'Congratulations on starting a new contest! Be sure to check out some of our <a href="http://hiretheworld.zendesk.com/entries/471447-how-can-i-ensure-that-my-contest-will-receive-a-lot-of-entries" target="_blank">best practices</a>!');
      }
        break;
        case 'features':
            $this->payment->note = 'Payment to add features, prizes or extend Idea Contest "'.$this->project->name.'"';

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
          $this->session->set_usermsg(2, 'Thank you. Your payment of ' .money( $this->payment->amount($this->auth_user) ) . ' has been received and the changes have been applied to your contest.');
          break;
        }

        // If there is a paymentMethod that the user paid with
        if( $this->paymentMethod->exists() )
        {
          // Read the systemProject based on the child id and the project type
          // In order to understand this bit, you need to know how the project
          // hierarchy works ( or talk to Samson, because he's awesome ).
          $this->load->model('systemproject', 'systemProject');
          $this->systemProject->read_job( config_item('sites')->idea_contests, $this->project->id )->savePaymentMethod( $this->paymentMethod );
        }

        if ( ($amount - $balance_credit) > 0)
        {
          $this->payment->save();
          $this->notification->paymentReceived($this->payment);
        }

        if( $this->project->is('tp') and ENVIORNMENT == 'production' )
        {
          $this->load->library('tweet');
          $this->config->item('tweet_access_token');
          $this->tweet->set_tokens( array('oauth_token'=>$this->config->item('tweet_access_token'), 'oauth_secret'=>$this->config->item('tweet_token_secret')) );
          $this->load->library('bitly');
          $message = money($this->project->combinedPrizeAmounts(), true).' up for grabs! New '.$this->project->projectType()->name.' contest for "'.$this->project->name.'" : '.$this->bitly->shorten(site_url('idea-contests/project/'.url_title($this->project->name).'/brief/'.$this->project->id));
          $this->tweet->call('post', 'statuses/update', array('status' => $message));
          $this->tweet->logout();
        }

        if( ENVIRONMENT == 'production' )
        {
          $this->load->helper('email');
          $data['user']->email_address = 'payments@hiretheworld.com';
          $data['subject'] = 'Eureka';
          $data['view'] = 'emails/admin/payment-received-admin';
          $data['payment'] = $this->payment;
          sendEmail($data);
        }
        redirect('idea-contests/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, there was a problem with the transaction. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
        redirect('idea-contests/projects/payment/'.$this->project->id.'/');
      }
    }
  }

  function refundStart($id)
  {
    $this->project->read($id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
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
      redirect('browse/Idea-Contests:(IDEA)');
    }
  }

  function refundComplete($id)
  {
    # change the refunded flag to true and change the projects status to Completed
    $this->project->read($id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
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
      redirect('browse/Idea-Contests:(IDEA)');
    }
  }

  function paid()
  {
    $data['info'] = $_POST;
    $data['view'] = 'projects/paid';
    $this->load->view('includes/main', $data);
  }

  function extend($id, $type=null)
  {
    $this->project->read( $id );
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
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
        redirect('idea-contests/projects/mine');
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, you are no longer eligible for a free extension.');
        redirect('idea-contests/projects/mine');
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
    $data['projects'] = $this->project->paidProjects( $page_number, $project_type_id, $status, category::$_TYPES['idea_contest'] );
    $data['category_type'] = category::$_TYPES['idea_contest'];
    $data['view'] = 'projects/list';
    $data['page'] = 'list';
    $data['projectObject'] = $this->project;
    $data['assets'] = get_assets('projects/all');
    $data['page_title'] = 'Browse Idea Contests';
    $data['categories'] = $this->category->all(category::$_TYPES['idea_contest']);
    $data['categoryObject'] = $this->category;
    $data['projectTypeObject'] = $this->projectType;
    $data['project_type_id'] = $this->projectType->id;
    $data['status'] = $status;
    if( $this->projectType->exists() )
    {
      $config['uri_segment'] = 7;
      $category = strtolower(url_title($this->projectType->category()->name));
      $projectType = strtolower(url_title($this->projectType->name));

      $config['base_url'] = site_url('browse/'.url_title($projectType."Idea Contests").':(c'.$this->projectType->id.')');

      $data['page_title'] .=' &raquo; '.$this->projectType->category()->name.' &raquo; '.$this->projectType->name;
    }
    else
    {
      $config['base_url'] = site_url('browse/Idea-Contests:(IDEA)');
      $config['uri_segment'] = 5;
    }

    $config['total_rows'] = floor($this->project->numberOfPaidProjects($this->projectType->id, $status, $data['category_type']) / 15 + 1);
    $this->pagination->initialize($config);

    $data['page_description'] = 'World&#8217;s best naming contests. Hire the World for all your idea needs!';

    $this->load->view('includes/main', $data);
  }

  function featured()
  {
    $this->load->model('entry', 'entry', true);
    $data['project']  = $this->project;
    $data['projects'] = $this->project->featured();

    $data['view'] = 'projects/list-featured';
    $data['page'] = 'list';
    $data['projectObject'] = $this->project;
    $data['entryObject'] = $this->entry;
    $data['assets'] = get_assets('projects/featured');
    $data['page_title'] = 'Browse Idea Contests';

    $data['page_description'] = 'World&#8217;s best naming contests. Hire the World for all your idea needs!';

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
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->auth_user->watch($this->project);

    $this->session->set_usermsg(2, 'You are now watching this contest!');
    redirect('idea-contests/project/'.url_title($this->project->name).'/entries/'.$this->project->id);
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
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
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
    redirect('idea-contests/entries/view/'.$entry_id);
  }

  function addComment()
  {
    $project_id = $this->input->post('project_id');

    if( !$this->auth_user->loggedIn())
      redirect('users/login');
    $this->load->model('comment', 'comment', true);

    $this->comment->populate( $this->input );
    $this->project->read($project_id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    
    $this->comment->toProject($this->project);
    $this->session->set_usermsg(2, 'Your comment has been sent.');
    $this->auth_user->setVisit($this->project);
    redirect('idea-contests/project/'.url_title($this->project->name).'/entries/'.$this->project->id);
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
    redirect('idea-contests/projects/wrap-up/'.$this->entry->project_id);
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
    
    if (($this->entry->project->isDeleted() and !$this->auth_user->isAdministrator()) or !$this->entry->project->exists())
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
      redirect('idea-contests/projects/wrap-up/'.$this->entry->project()->id);
    }
    else
    {
      $this->session->set_usermsg(4, $this->upload->display_errors('', ''));
      redirect('idea-contests/projects/wrap-up/'.$this->entry->project()->id);
    }

  }

  function wrapUp($id)
  {
    //deprecated, redirect! cleaning this up later would be good
    $this->project->read($id);
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    
    $this->checkType();
    redirect( 'idea-contests/project/' . url_title($this->project->name) . '/entries/' . $this->project->id);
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
    
    $this->checkType();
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
        $this->project->payWinner($this->projectWinner->prize_rank, 'idea_contests', 'idea contest');
        $this->notification->filesConfirmOwner($this->projectWinner);
      }
      redirect('idea-contests/projects/wrap-up/'.$id.'/#prize-'.$prize_rank, true);
    }
    elseif( $this->project->isConfirmed($prize_rank) )
    {
      $this->session->set_usermsg(4, 'This entry has already been confirmed!');
      redirect('idea-contests/projects/wrap-up/'.$id.'/#prize-'.$prize_rank, true);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the employer before confirming files.');
      redirect('users/login');
    }
  }

  function saveWinner()
  {
    $this->history->exclude();
    $this->load->model('entry', 'entry', true);
    $this->load->model('projectwinner', 'projectWinner', true);
    $this->entry->read($this->input->post('entry_id'));
    
    
    if (!$this->entry->project()->exists() or ($this->entry->project()->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    

    if( !$this->auth_user->owns($this->entry->project()) )
    {
      $this->session->set_usermsg(0, 'You need to log in to pick winners!');
      redirect('users/login');
    }
    else
    {
      $this->project->read($this->entry->project_id);
      $this->entry->setWinner($this->input->post('prize_rank'), 'idea_contests', 'idea contest');
      $this->entry->rating = 5;
      $this->entry->save();
      $this->projectWinner->load( $this->project->winners( $this->input->post('prize_rank') ) );
      $this->projectWinner->confirmed = date('Y-m-d H:i:s');
      $this->projectWinner->save();

      $this->load->model('notification', 'notification', true);
      $this->notification->winner($this->entry, $this->entry->designer());

      $this->saveRating( $this->projectWinner );

      $this->session->set_usermsg(2, 'You have picked a winner!');
      redirect('idea-contests/entries/rate/'.$this->project->id.'/');
    }
  }

  function saveRating( $projectWinner = null)
  {
    if( is_null( $projectWinner) )
    {
      $this->load->model('projectwinner', 'projectWinner', true);
      $this->projectWinner->read( $this->input->post('project_winner_id') );
    }
    else
      $this->projectWinner = $projectWinner;
    $this->project = $this->projectWinner->project();
    
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {      
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
			exit;
    }
    
    $this->load->model('rating', 'rating', true);

    if( $this->auth_user->owns($this->project) or $this->auth_user->wins($this->project) )
    {
      $this->load->model('rating', 'rating', true);
      if( $provider_rating = $this->input->post('provider_rating') )
        $this->rating->rateProvider( $this->projectWinner->id, $this->projectWinner->entry()->designer_id, 4, $provider_rating );
      elseif( $client_rating = $this->input->post('client_rating') )
        $this->rating->rateClient( $this->projectWinner->id, $this->projectWinner->project()->owner_id, 4, $client_rating );
      if( $site_rating = $this->input->post('site_rating') )
        $this->rating->rateSite($this->projectWinner, $site_rating, $this->config->item('sites')->idea_contests);

      $this->load->model('comment', 'comment', true);
      if( trim( $this->input->post('comments_for_provider') ) != '' )
      {
        $this->comment->body = trim( $this->input->post('comments_for_provider') );
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toProvider($this->projectWinner->id, $this->config->item('sites')->idea_contests);
      }
      elseif( trim( $this->input->post('comments_for_client') ) != '' )
      {
        $this->comment->body = trim( $this->input->post('comments_for_client') );
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toClient($this->projectWinner->id, $this->config->item('sites')->idea_contests);
      }
      if( trim( $this->input->post('site_comments') ) != '' )
      {
        $this->comment->clear();
        $this->comment->body = trim( $this->input->post('site_comments') );
        $this->comment->date = date('Y-m-d H:i:s');
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toSite($this->projectWinner->id, $this->config->item('sites')->idea_contests);
      }
      /*
      if( $provider_rating )
      {
        //$this->load->model('notification', 'notification', true);
        //$this->notification->filesConfirmOwner($this->projectWinner);
      }
      else
       */
      if( $client_rating )
      {
        $this->project->payWinner($this->projectWinner->prize_rank, 'idea_contests', 'idea contest');
        $this->session->set_usermsg(2, 'The prize has been transferred to your account.');
      }
      if ($this->project->winnersSelected()) {
        foreach( $this->project->winners() as $winner )
        {
          $this->projectWinner->load($winner);
          if( !( $this->projectWinner->requiresRating() and $this->project->owner()->rated($this->projectWinner, 'user', 'idea_contests') and $this->projectWinner->entry()->designer()->rated($this->projectWinner, 'user', 'idea_contests') or !$this->projectWinner->requiresRating() ) )
          {
            $this->project->status = project::$_STATUS['Wrap Up'];
            break;
          }
          else
          {
            if( !$this->projectWinner->paid() )
              $this->project->payWinner($this->projectWinner->prize_rank, 'idea_contests', 'idea contest');
            $this->project->status = project::$_STATUS['Complete'];
          }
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
        $this->systemProject->read_job( config_item('sites')->idea_contests, $this->project->id );
        $paymentMethod = $this->systemProject->paymentMethod( 'initial', false );

        // Now if the payment method is unverified and the user does not have
        // another verified primary payment methods, then let's mark this one
        // as a primary verified payment method and notify them.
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

      redirect('idea-contests/projects/wrap-up/'.$this->project->id.'/#prize-'.$this->projectWinner->prize_rank, true);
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

  function newProject()
  {
    if( $this->auth_user->loggedIn() )
    {
      $data['project'] = $this->project;
      $this->project->initializeProject(0);
      $this->load->model('category', 'category', true);
      $this->load->model('projectType', 'projectType', true);
      $data['projectTypeObject'] = $this->projectType;
      $data['categoryObject'] = $this->category;
      $data['categories'] = $this->category->all(category::$_TYPES['idea_contest']);
      $data['view'] = 'projects/new';
      $data['assets'] = get_assets('projects/newProject');
      $data['page_title'] = 'Start a New Contest';
      $data['page_description'] = 'Start a new design project. You can choose from a variety of categories such as logo design, website design, stationery design, T-shirt design and many more.';
      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before starting a contest.');
      redirect('users/login'); // checked message and aware of problems
    }
  }

  /*function pdf($project_id)
  {
    $this->project->read($project_id);

    if( !( $this->project->professional and $this->auth_user->owns($this->project) ) )
    {
      $this->session->set_usermsg(4, 'Please log in as the project holder to generate the PDF file.');
      redirect('users/login');
    }
    else
    {
      $this->load->model('paymentmethod', 'paymentMethod', true);
      $this->load->model('comment', 'comment', true);
      $this->comment->project_id = $this->project->id;
      $data['project'] = $this->project;
      $data['comments'] = $this->project->comments();
      $data['commentObject'] = $this->comment;
      $data['firm_logos'] = $this->auth_user->firmLogos();
      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['years'] = array();
      for( $i = 0; $i <= 10; $i++ )
      {
        $year = date('y') + $i;
        $data['years'][$year] = date('Y') + $i;
      }
      $this->load->model('country', 'country', true);
      $data['paymentMethodObject'] = $this->paymentMethod;
      $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
      $data['page'] = 'pdf';
      $data['content_file'] = 'projects/pdf';
      $data['project_discussion'] = $this->load->view('projects/discussion', $data, true);
      $data['view'] = 'projects/view';
      $data['assets'] = get_assets('projects/pdf');
      $data['page_title'] = 'Contests &raquo; '.$this->project->name.' &raquo; '.$this->project->projectType()->category()->name.' - '.$this->project->projectType()->name.' &raquo; Generate PDF';
      $data['page_description'] = '';
      $this->load->view('includes/main', $data);
    }
  }

  function removeLogo($id, $image)
  {
    $this->project->read($id);
    if( !( $this->project->professional and $this->auth_user->owns($this->project) ) )
    {
      $this->session->set_usermsg(4, 'Please log in to remove your firm logo.');
      redirect('users/login');
    }
    $this->auth_user->deleteLogo($image);
    unlink('./application/firmlogos/'.$image);

    $this->session->set_usermsg(2, 'Firm logo deleted!');
    redirect('idea-contests/projects/pdf/'.$this->project->id);
  }*/

  function entries_ajax($project_id, $filter='all', $page_number=1, $designer_id=null)
  {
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
    if($this->input->get('rating')=='yes')
      $data['rating'] = 'yes';
    else
    {
      if( $this->auth_user->canViewRatings($this->project) or $this->session->userdata('canVote'.$this->project->id) )
      {
        $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null);
        $data['canViewRatings'] = true;
      }
      else
        $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null, $this->auth_user);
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
    redirect('idea-contests/project/'.url_title($this->project->name).'/entries/'.$project_id);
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
    $this->paypal_lib->add_field('return', HTW.'idea-contests/project/'.url_title($this->project->name).'/brief/'.$this->project->id);
    $this->paypal_lib->add_field('cancel_return', HTW.'idea-contests/projects/payment/'.$this->project->id);
    if( $type == 'initial' )
    {
      $this->paypal_lib->add_field('notify_url', HTW.'idea-contests/projects/pay/'.$this->project->id.'/paypal/publish'); // <-- IPN url

      $this->paypal_lib->add_field('item_name', 'Payment for Design Contest '.$this->project->name);
      $this->paypal_lib->add_field('item_number', 'HTW-DT:'.$this->project->id.'.'.$this->project->name);
      $this->paypal_lib->add_field('amount', number_format($data['amount'], 2));
    }
    elseif( $type == 'features')
    {
      $this->paypal_lib->add_field('notify_url', HTW.'idea-contests/projects/pay/'.$this->project->id.'/paypal/features'); // <-- IPN url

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
