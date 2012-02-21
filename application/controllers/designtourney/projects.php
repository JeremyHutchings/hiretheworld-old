<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * The design contest projects controller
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

  /**
   * Check if the current project has been deleted, and redirect to home if it is, unless they are an admin
   */
  public function checkDeleted()
  {
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      exit;
    }
  }

  /**
   * check if the current project is in moderation, and redirect to home
   * if it is, unless they are owner or admin
   */
  public function checkModeration()
  {
    if (!$this->project->exists())
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      exit;
    }

    if (($this->project->status == Project::$_STATUS['Moderation']))
    {
      if ($this->auth_user->exists())
      {
        if ((!$this->auth_user->isAdministrator()) && (!$this->auth_user->owns($this->project)))
        {
          $this->session->set_usermsg(4, 'This contest is in moderation.');
          redirect('home');
          exit;
        }

        // falling through the isAdministrator and isOwner checks means
        // that this function will not exit
      }
      else
      {
        redirect('home');
        exit;
      }

    }

  }

  public function checkType()
  {
    if( $this->project->getContestType() != category::$_TYPES['dt_project'] )
    {
      show_404();
    }
  }

  function vote($id, $code)
  {
    $this->project->read($id);

    $this->checkDeleted();

    $this->checkType();
    if( $this->project->valid($code) )
      $this->session->set_userdata('canVote'.$id, '1');
    redirect('designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
  }

  public function saveBrief ()
  {
    $data = array();
    if( $this->input->cookie('htw_design_contest') and $contest_project = pre_ci_decode_decrypt_object( $this->input->cookie('htw_design_contest') ) )
      $this->project->read( $contest_project->id );

    if ( $this->project->exists() and $this->project->isDeleted() and !$this->auth_user->isAdministrator())
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      exit;
    }

    // First time we are saving a brand new project
    if( !$this->project->exists() and $this->input->post('save-brief') )
    {
      $this->project->saved = date('Y-m-d H:i:s');
      $this->project->project_type_id = $this->input->post('project_type_id');
      $this->project->initializeProject( $this->project->project_type_id );
      $this->project->budget_type_id = $this->project->budgetType('standard')->id;
      $this->project->status = project::$_STATUS['Draft'];
      $this->project->length = $this->project->budgetType('standard')->max_length;
      $this->project->name = project::$_GENERATED_TITLES[ mt_rand(1, 5) ];
      $this->project->save();
      $this->project->savePrizes( array( round($this->project->budgetType('standard')->prize_multiplier * $this->project->minimumPrize()) ) );
      $budgetType = $this->project->budgetType();
      $this->project->saveFeatures( null, $budgetType['features'] );

      $contest_cookie_name = 'htw_design_contest';
      $contest_cookie_expire = 5 * 365 * 24 * 60 * 60;
      $cookie_object->id = $this->project->id;
      $cookie_object->step = 2;
      $contest_cookie = pre_ci_encode_encrypt_object( $cookie_object );
      setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');
    }

    if( $this->project->exists() )
    {
      $old_name = '';
      if( $this->input->post('old_organization_name') )
        $old_name = $this->input->post('old_organization_name');

      $this->project->initializeProject( $this->project->project_type_id, $this->project->budget_type_id );
      $this->project->populate( $this->input );
      $this->project->saved = date('Y-m-d H:i:s');
      $project_name = str_replace('project_type_name', $this->project->projectType()->name, $this->project->name);
        if( trim( $this->project->organization_name ) != '' )
      $project_name = str_replace($old_name === ''?'company_name':$old_name, $this->project->organization_name, $project_name);
      $this->project->name = $project_name;
      $this->project->owner_id = $this->auth_user->id;
      $org_desc = $this->project->getAnswer( $this->project->question('organization_description')->id );
      if( $this->input->post('step') == 2 and isset($org_desc) )
        $this->project->public_description = $org_desc;
      $this->project->save();
      if( !$this->auth_user->loggedIn() )
        $this->session->set_userdata('project_id', $this->project->id);
      $data['project']['name'] = $this->project->name;
      $data['project']['public_description'] = $this->project->public_description;

      // payment page
      if( $this->input->post('step') == 4 )
      {
        // Promo codes
        if( $code = $this->input->post('promo_code') )
        {
          $this->load->model('promocode', 'promoCode', true);
          $this->promoCode->readByCode($code);
          $this->promoCode->register($this->auth_user, config_item('sites')->designtourney, $this->project);
        }
        elseif( $this->auth_user->promoCode()->exists() )
          $this->auth_user->promoCode()->register($this->auth_user, config_item('sites')->designtourney, $this->project);

        // Taxes
        if( $this->project->owner()->exists() and $this->project->owner()->address()->exists() )
          $tax = $this->project->tax();
        else
          $tax = $this->project->tax( null, $this->input->post('provinceCode') );

        if( $this->auth_user->loggedIn() )
        {
          //$balance_credit = $this->auth_user->balance(null, true, true);
          $this->load->model('ledger');
          $balance_credit = Ledger::userBalance($this->auth_user->id);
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
      elseif ( $this->input->post('step') == 2 )
      {
        $this->project->saveAnswers();
        $this->project->saveStyles( $this->input->post('style_id') );
        $min_prize = round($this->project->budgetType('standard')->prize_multiplier * $this->project->minimumPrize());
        if( is_null( $this->project->prize(1)->amount ) or $this->project->prize(1)->amount < $min_prize )
          $this->project->savePrizes( array( $min_prize  ) );
        elseif( $this->input->post('prize') )
          $this->project->savePrizes( $this->input->post('prize') );

        // Save file if necessary
        if( !empty( $_FILES ) )
        {
          $this->load->model('file');
          foreach($_FILES as $key => $val)
          {
            $ret = $this->file->upload($key, $this->project, 'dcbf');
            if( !$ret['success'] ) $errors = $ret['message'];
            else $data['file'] = $ret['file'];
          }
        }

        $data['project']['subtotal'] = money( $this->project->amount( false ) );

        $data['step'] = 2;
      }
    }
    $data['data'] = json_encode ( $data );
    $this->load->view('ajax-response', $data);
  }

  /**
   * Deletes a contest if it is a draft. Intended for normal user deletion of their own drafts
   *
   * @params int
   */
  function delete($id)
  {
    $this->project->read($id);

    $this->checkDeleted();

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

    redirect('designtourney/projects/mine/client/all');
  }

  /**
   * Approves a contest in moderation. Intended for administrators
   *
   * @param int
   */
  function adminApprove($id)
  {
    if ($this->auth_user->isAdministrator())
    {
      $this->project->read($id);

      $this->checkType();
      $this->project->approve();
      $this->session->set_usermsg(2, 'This contest brief has been successfully approved.');

      // succeed the 'moderation' message on approve
      $this->load->model('SystemLog', 'systemlog', true);
      $logId = SystemLog::getLastMessage('SystemProject', $this->project->project_get_project_id(), 4, true)->id;
      $this->project->logSetClassSuccessor($logId, Project::$_STATUS['Moderation']);

      // send approved email to contest owner
      if (ENVIRONMENT == 'production')
      {
        $this->load->library('bitly');
        $this->load->helper('twitter_helper');
        $this->load->helper('email');

        $data['user'] = $this->project->owner();
        $data['subject'] = 'HiretheWorld Contest has been Approved';
        $data['view'] = 'emails/contest-approve';
        $data['project'] = $this->project;
        $this->systemlog->log('CI_Email', 0, 0, 0, 998, json_encode(array('message' => $data['view'], 'receiver_id' => $data['user']->id)));
        sendEmail($data);

        if(!$this->project->has('nda'))
        {
          // also tweet contest because we didn't do it before
          $message = '#contests ' . money($this->project->combinedPrizeAmounts(), true) . ' up for grabs! ' . $this->project->name .' '. $this->bitly->shorten(site_url('designtourney/project/' . url_title($this->project->name) . '/brief/' . $this->project->id)) .' '. $this->project->projectType()->hash_tag;

          tweet('design', $message);
        }
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }
    redirect('admin/designContests');
  }

  /**
   * Moves a contest into moderation (from open).  Intended for
   * administrators.
   *
   * @param int
   */
  function adminModeration($id)
  {
    if ($this->auth_user->isAdministrator())
    {
      $this->project->read($id);

      $this->checkType();

      // Do not set start date to null because we still need to keep
      // track of it.  Decrease the length by the time that we're going
      // to add back on if we immediately undo moderation with approve.
      $this->project->length -= diff('now', $this->project->start_date)->days + 1;
      $this->project->status = project::$_STATUS['Moderation'];
      $this->project->save();

      // succeed the 'open' message on moderation
      $logId = $this->project->logClassMessage(Project::$_STATUS['Moderation'])->id;
      SystemLog::setSuccessor($logId, 'SystemProject', $this->project->project_get_project_id(), 4, false, true);

      $this->session->set_usermsg(2, 'This contest has been successfully put into moderation.');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }

    redirect('admin/designContests');
  }

  /**
   * Deletes a contest. Intended for administrators
   *
   * @param int
   */
  function adminDelete($id)
  {
    if ($this->auth_user->isAdministrator())
    {
      $this->project->read($id);

      $this->checkType();
      $this->project->delete();
      $this->session->set_usermsg(2, 'This contest brief has been successfully deleted.');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }
    redirect('admin/designContests');
  }

  /**
   * Changes a status of a wrap-up contest to 'Complete'
   *
   * @param {integer} : contest id
   */
  function adminComplete($id)
  {
    if ($this->auth_user->isAdministrator())
    {
      $this->project->read($id);
      $this->project->complete();
      $this->session->set_usermsg(2, 'The contest status was changed to "Complete"');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }
    redirect('admin/designContests');
  }

  /**
   * Changes a status of a completed contest to 'Wrap Up'
   *
   * @param {integer} : contest id
   */
  function adminWrapUp($id)
  {
    if ($this->auth_user->isAdministrator())
    {
      $this->project->read($id);
      $this->project->status = project::$_STATUS['Wrap Up'];
      $this->project->save();
      $this->session->set_usermsg(2, 'The contest status was changed to "Wrap Up"');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }
    redirect('admin/designContests');
  }

  /**
   * Restores a deleted a contest. Intended for administrators
   *
   * @param int
   */
  function adminRestore($id)
  {
    if($this->auth_user->isAdministrator())
    {
      $this->project->read($id);

      $this->checkType();
      if($this->project->isDeleted())
      {
        $this->project->restore();
        $this->session->set_usermsg(2, 'This contest brief has been successfully restored.');
      }
      else
      {
        $this->session->set_usermsg(9, "This contest brief hasn't been deleted.");
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
    }
    redirect('admin/designContests');
  }

  function update()
  {
    $this->project->read( $this->input->post('id') );

    $this->checkDeleted();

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

    $this->checkDeleted();

    $this->checkType();
    if( $this->project->has('nda') and !$this->auth_user->signedNDA($this->project) )
    {
      $data['view'] = 'projects/nda';
      $data['project']= $this->project;
      $data['assets'] = get_assets('projects/nda');
      $data['page_title'] = 'Contests &raquo; '.$this->project->name.' &raquo; Non-Disclosure Agreement';
      $data['page_description'] = 'This is a professional contest and requires the applicant to sign the Non Disclosure Agreement to compete for the prize.';
      $this->load->view('includes/main', $data);
    }
    else
      redirect('designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
  }

  function viewNDA($project_id)
  {
    $this->project->read($project_id);

    $this->checkDeleted();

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

    $this->checkDeleted();
    if( !$this->auth_user->signedNDA($this->project) )
      $this->project->signNDA($this->auth_user);
    redirect('designtourney/entries/add/'.$this->project->id);
  }

  function entries_ajax($project_id, $filter = 'all', $page_number = 1, $designer_id = null)
  {
    $order = $this->input->get('order');
    $data['canViewRatings'] = false;

    $this->history->exclude();
    $this->load->model('entry', 'entry', true);
    $this->project->read($project_id);

    $this->checkDeleted();
    $this->checkModeration();

    $this->checkType();
    $conditions = array('dt_entries.deleted' => 0);

    if( $page_number == 'null' )
    {
      unset($page_number);
    }

    $data['page'] = 'entries';
    if( !is_null($designer_id) )
    {
      $conditions['dt_entries.designer_id'] = $designer_id;
      $data['page'] = 'designer_entries';
    }

    // administrators need to see deleted entries
    $data['isAdmin'] = false;
    if ($this->auth_user->isAdministrator())
    {
      unset($conditions['dt_entries.deleted']);
      $data['isAdmin'] = true;
    }

    if ( $this->input->get('rating')=='yes' )
    {
      $data['rating'] = 'yes';
    }
    else
    {
      // Force the ordering to be marketing order if the contest winner is selected and
      // the user viewing is not the owner or a winner.
      if( $this->project->winnersSelected() and !$this->auth_user->owns($this->project) and !$this->auth_user->wins($this->project) )
      {
        $order = 'mkt';
      }

      if($this->auth_user->canViewRatings($this->project) || $this->session->userdata('canVote'.$this->project->id))
      {
        $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null, null, $order);
        $data['canViewRatings'] = true;
      }
      else
      {
        $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null, $this->auth_user, $order);
      }

      $data['rating'] = 'no';
    }

    $data['prizes'] = prepare_for_dropdown($this->project->prizes(true), array('Award $1 : $$2', 'prize_rank', 'amount'), 'prize_rank');
    $data['entryObject'] = $this->entry;
    $data['project'] = $this->project;
    $data['page_number'] = $page_number;
    $data['order'] = $order;

    $this->load->view('projects/entries_ajax', $data);
  }

  function closeContest($project_id)
  {
    $this->project->read($project_id);

    $this->checkDeleted();

    if( $this->auth_user->owns($this->project) )
    {
      $this->project->endContest();
      $this->load->model('notification', 'notification', true);
      $this->notification->contestEnded($this->project);
      $all = $this->project->listParticipants();
      $this->load->model('HTW_user', 'user', true);

      $this->project->logClassMessage(Project::$_LOG_TYPES['contest_closed_early']);
      foreach($all as $guy)
      {
        $user = $this->user->load($guy); // @todo: I don't get it... Should we be using $user instead of $guy in the next statement?
        $this->notification->contestEndedEarly($this->project, $guy);
      }
    }
    redirect('designtourney/project/'.url_title($this->project->name).'/'.$project_id);
  }

  function view($id, $filter='all', $page_number=1, $rating=false)
  {
    $this->project->read( $id );

    $this->checkDeleted();
    $this->checkModeration();

    $this->checkType();
    if( !$this->auth_user->owns($this->project) && $rating )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before rating it\'s entries.');
      redirect('users/login'); // checked message and aware of problems
    }
    else
    {
      if( !$this->auth_user->canView($this->project)and !$this->auth_user->loggedIn() and !$this->session->userdata('canVote'.$this->project->id) )
      {
        $this->session->set_usermsg(9, 'You must be logged in to view the brief. If you have not signed up, please sign up.');
        redirect('users/login');  // checked message and aware of problems
      }
      elseif( $this->project->has('nda') and $this->auth_user->loggedIn() and !$this->auth_user->signedNDA($this->project) and !$this->session->userdata('canVote'.$this->project->id) )
        redirect('designtourney/projects/nda/'.$this->project->id);
      else
      {
        if( $this->project->ended() and $this->project->status('Open') )
        {
          $this->project->status = project::$_STATUS['Wrap Up'];
          $this->project->save();
        }

        //If a redirect from closed has been requested, do that instead
        if($this->project->winnersSelected() and !empty($this->project->owner_url) and $this->project->owner_url_page_redirect and !$this->auth_user->isAdministrator())
          redirect($this->project->owner_url, 302);

        // administrators should see deleted
        $conditions = ($this->auth_user->isAdministrator()) ? null : array('dt_entries.deleted' => 0);

        $this->load->model('paymentmethod', 'paymentMethod', true);
        $this->load->library('pagination');
        $config['per_page'] = 1;
        $config['uri_segment'] = 6;
        if( $this->project->winnersSelected() )
        {
          $config['total_rows'] = ceil($this->project->numberOfEntries($filter, $conditions) / 12);
        }
        else
        {
          $config['total_rows'] = ceil($this->project->numberOfEntries($filter, $conditions) / 40);
        }
        $config['base_url'] = HTW.'designtourney/project/'.url_title($this->project->name).'/'.$this->project->id.'/'.$filter;
        $this->pagination->initialize($config);

        $this->load->model('comment', 'comment', true);
        $this->load->model('dt_user', 'author', true);
        $this->load->model('file');
        $this->comment->project_id = $this->project->id;

        $this->load->model('entry', 'entry', true);

        $data['entryObject'] = $this->entry;

        $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
        $data['years'] = array();
        for( $i = 0; $i <= 10; $i++ )
        {
          $year = date('y') + $i;
          $data['years'][$year] = date('Y') + $i;
        }
        $this->load->model('country', 'country', true);
        $data['paymentMethodObject'] = $this->paymentMethod;
        $data['project_type'] = $this->project->projectType();
        $data['budgetType'] = $this->project->budgetType();
        $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
        $data['commentObject'] = $this->comment;
        $data['comments'] = $this->project->comments($this->auth_user->isAdministrator());
        $data['budgetType'] = $this->project->budgetType();
        $data['project'] = $this->project;
        $data['fileObj'] = $this->file;
        $data['page_number'] = $page_number;
        $data['filter'] = $filter;
        $data['order'] = $this->input->get('order') ? $this->input->get('order') : 'rating';
        $data['rating'] = $rating;
        if (!$this->project->published())
          $data['page'] = 'brief';
        elseif( $rating )
          $data['page'] = 'rating';
        else
          $data['page'] = 'view';
/*        $data['content_file'] = 'projects/entriesList';*/
        $data['project_discussion'] = $this->load->view('projects/discussion', $data, true);

        $data['mktBanner'] = true;
        $this->load->model('project', 'projectObject', true);
        $data['projectObject'] = $this->projectObject;

        $data['view'] = 'projects/view';

        $data['assets'] = get_assets('projects/view');
        $data['assets']['code'] .= self::getConversionCode();
        $data['page_title'] = $this->project->projectType()->name.' Design Contests &raquo; '.$this->project->name.' &raquo; Page '.$page_number;
        $data['page_description'] = 'Number of entries: ' . $this->project->numberOfEntries() . '. Contest type: ' . $this->project->projectType()->_html->name . '. Entries page '.$page_number . '. Description: ' . $this->project->_html->public_description;

        if(!$this->project->ended())
        {
          $numberOfComments = count( $this->project->commentsSinceLastVisit($this->auth_user) );
          if( $numberOfComments > 0 )
          {
            $data['global_message'] = 'There are '.$numberOfComments.' comments since your last visit. Please scroll to the bottom of the page to view them!';
          }
          $this->auth_user->setVisit($this->project);
        }
        $this->load->view('includes/main', $data);
      }
    }
  }

  function preview($id)
  {
    $this->project->read( $id );

    $this->checkDeleted();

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

    $this->checkDeleted();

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

    $this->checkDeleted();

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
      $this->load->model('ledger', 'ledger', true);

      //$balance_credit = $this->auth_user->balance(null, true, true);
      $balance_credit = Ledger::userBalance($this->auth_user->id);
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
          foreach( $data['prizes'] as $prize )
          {
            $newPrize += abs($prize); //Prevent negative numbers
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
          redirect('designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
        }
      }
      // if we're paying for a brand new contest to start:
      else
      {
        if( $code = $this->input->post('promo_code') )
        {
          $this->load->model('promocode', 'promoCode', true);
          $this->promoCode->readByCode($code);
          if( $this->promoCode->register($this->auth_user, config_item('sites')->designtourney, $this->project) )
            $this->session->set_usermsg(2, 'Your promo code has been applied successfully. You saved '.$this->promoCode->percentage().'% off the listing fee!');
        }
        elseif( $this->auth_user->promoCode()->exists() )
        {
          if( $this->auth_user->promoCode()->register($this->auth_user, config_item('sites')->designtourney, $this->project) )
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

  function statistics($project_id)
  {
    $this->project->read($project_id);

    $this->checkDeleted();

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
    $data['project_entries'] = $this->project->numberOfEntries(null, array('dt_entries.deleted' => 0));
    $data['average_entries'] = $this->project->averageEntryCount();
    $data['project_designers'] = $this->project->designersCount();
    $data['average_designers'] = $this->project->averageDesignerCount();
    $data['project_awards'] = $this->project->combinedPrizeAmounts();
    $data['average_awards'] = $this->project->averageAwardAmount();
    $this->load->view('projects/statistics', $data);
  }

  /**
   * 
   * @param  [type] $id      [description]
   * @param  string $type    [description]
   * @param  string $purpose [description]
   * @return [type]
   */
  function pay($id, $type = "credit card", $purpose = 'publish')
  {
    $this->project->read($id);

    $this->checkDeleted();

    // If an auth_user exists, then make sure to save the owner for that
    // project. Then clear the project_id in the session and also the cookie.
    if( $this->auth_user->loggedIn() )
    {
      if( !$this->project->owner()->exists() )
      {
        $this->project->owner_id = $this->auth_user->id;
        $this->project->save();
      }
      $this->load->model('promocode', 'promoCode');
      $this->promoCode->readByProject( $this->project );
      if( $this->promoCode->exists() )
        $this->promoCode->register($this->auth_user, config_item('sites')->designtourney, $this->project);

      $this->session->unset_userdata('project_id');
      $contest_cookie_name = 'htw_design_contest';
      $contest_cookie_expire = 0;
      $cookie_object->id = $this->project->id;
      $contest_cookie = pre_ci_encode_encrypt_object( $cookie_object );
      setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');
    }

    if( $this->auth_user->owns($this->project) or $type == 'paypal')
    {
      $this->load->library('operation');

      $payment_info = null;
      $prizes = false;
      $extended = false;
      $paymentReceived = false;

      switch( $type )
      {
        case 'credit card':
        {
          $this->paymentMethod->read($this->input->post('payment_method_id'));
          break;
        } 
        case 'paypal':
        {
          $this->load->library('paypal_lib');
          if( $this->paypal_lib->validate_ipn() )
          //if( true ) # @TODO REMOVE TEST LINE
          {
            $amount = $this->paypal_lib->ipn_data['custom'];
            $amount = json_decode( $amount );
            $amount = to_number( $amount->amount );

            $amount_paid = to_number( $this->paypal_lib->ipn_data['mc_gross'] );
            $balance_credit = $amount - $amount_paid;

            $this->auth_user->read($this->project->owner()->id);

            $this->paymentMethod = $this->auth_user->paypalPaymentMethod();
          }
          break;
        }
        case 'manual':
        {
          // @TODO What to do?
          if( $this->auth_user->isAdministrator() )
          {
            $this->auth_user->read($this->project->owner()->id);
            $this->paymentMethod = $this->auth_user->unknownPaymentMethod();
            //$amount = $this->project->amount()  - $balance_credit;
            //$paymentReceived = true;
          }
          break;
        }
      } #  end case $type
      
      // Do we have a payment method 
      if( !$this->paymentMethod->exists() )
      {
        $payment_info = $this->input->post();
      }
      else
      {
        $payment_info = $this->paymentMethod->id;
      }

      $date = date('Y-m-d H:i:s');

      switch( $purpose )
      {
        case 'publish':
        {
          if( !$this->project->published() )
          {
            // Try to pay for a new contest to be published
            $result = $this->operation->startNewDC($this->project, $payment_info);
            if( $result['status'] == true)
            {
              // We have payment
              // Publish the contest
              $paymentReceived = true;

              $this->project->start_date = date('Y-m-d H:i:s');
              $this->project->status = project::$_STATUS['Open'];
              $this->project->save();
              $this->project->saveFeatures(null, null, $date);
              $this->project->savePrizes(null, $date);
              
              $paymentConfident = $result['confidence'];

              $this->load->model('notification', 'notification', true);
              $this->notification->published($this->project);

              // additional processing if we're not confident in the
              // payment - do this first so that this message is at the
              // bottom of the stack
              if (!$paymentConfident)
              {
                $this->project->start_date = null;
                $this->project->status = project::$_STATUS['Moderation'];
                $this->project->save();

                $contactUrl = site_url('users/settings');
                $this->session->set_usermsg(3, "Thanks for hosting your contest with us at HiretheWorld! Your contest, \"{$this->project->_html->name}\", is currently being held for payment verification. We may contact you at the <a href=\"$contactUrl\">phone number you supplied with your contact information</a> to confirm your payment.  Please make sure that the phone number is correct.");

                // succeed the 'open' message on moderation
                $logId = $this->project->logClassMessage(Project::$_STATUS['Moderation'])->id;
                SystemLog::setSuccessor($logId, 'SystemProject', $this->project->project_get_project_id(), 4, false, true);


          //More specific contest start message. Not meaningful yet, but if we want
          //A designtourney specific creation message, the type is here already.
          //$this->project->logSetClassSuccessor($logId, project::$_LOG_TYPES['new_project']);

                // also send an email to the user and to admin about the
                // contest being in moderation
                if (ENVIRONMENT == 'production')
                {
                  $this->load->helper('email');

                  $data['user'] = $this->auth_user;
                  $data['subject'] = 'HiretheWorld Contest being held for Payment Verification';
                  $data['view'] = 'emails/contest-moderation';
                  $data['project'] = $this->project;
                  sendEmail($data);

                  $usernameLink = url_title($this->auth_user->user_name);
                  $usernameHtml = $this->auth_user->_html->user_name;

                  $data['user']->clear();
                  $data['user']->email_address = 'moderation@hiretheworld.com';
                  $data['subject'] = 'Contest in moderation for Payment Verification';
                  $data['usernameLink'] = $usernameLink;
                  $data['usernameHtml'] = $usernameHtml;

                  $data['view'] = 'emails/admin/contest-moderation';
                  $data['project'] = $this->project;
                  sendEmail($data, false);
                }

                // do not tweet this contest: check for !isset
                $noTweet = true;
              }
              $this->session->set_usermsg(2, 'Congratulations on starting a new contest! Be sure to check out some of our <a href="http://hiretheworld.zendesk.com/entries/20646268-running-a-design-contest-step-by-step-guide" target="_blank">best practices</a>!');
            }
          }
          break;
        }
        case 'features':
        {
          if( $type == 'credit card' )
            $addOns = $this->input->post('addOns');
          elseif( $type == 'paypal' )
            $addOns = $this->paypal_lib->ipn_data['custom'];
          $addOns = json_decode($addOns, true);


          foreach( $addOns as $key => $collection )
          {
            if( $key == 'features' )
            {
              $paying_features = array();

              // Make a list of features we need to pay for.
              foreach($collection as $feature)
              {
                if( !$this->project->has($feature) )
                {
                  $paying_features[] = $feature;
                }
              }

              // Pay for the features
              if( $this->operation->addDCFeatures($this->project, $paying_features, $payment_info) )
              {
                // We have payment
                $paymentReceived = true;

                // Save these features
                $this->project->saveFeatures($collection, null, $date);
              }
            }
            elseif( $key == 'prizes' )
            {
              // Figure out how much more we have to pay
              $old_amount = $this->project->combinedPrizeAmounts();
              $prizes = array();
              $collection_copy = $collection;
              rsort($collection_copy, SORT_NUMERIC);

              foreach( $collection_copy as $prize )
              {
                if( $old_amount > 0 )
                {
                  $old_amount -= $prize;

                  // Add the remainder
                  if( $old_amount < 0 )
                  {
                    $prizes[] = abs($old_amount);
                  }
                }
                else
                {
                  $prizes[] = $prize;
                }
              }

              if( count($prizes) > 0 )
              {
                if( $this->operation->addDCPrizes($this->project, $prizes, $payment_info) )
                {
                  $paymentReceived = true;

                  $this->project->savePrizes($collection, $date);

                  // Store that prizes were upgraded
                  $prizes = true;                
                }
              }
            }
            elseif( $key == 'extend' )
            {
              // Pay for the extension
              if( $this->operation->extendDC($this->project, $payment_info) )
              {
                // We have payment
                $paymentReceived = true;

                // Store that contest was extended
                $extended = true;
                $this->project->extended = $date;
                $this->project->length += project::$_EXTENSION_LENGTH;
              }
            }
          }

          $this->project->save();

          //This will be useful for marking when a feature upgrade happens. If we log every
          //Feature type separately, this will be useful to mark the beginning of a set
          //of features.
          $this->project->logClassMessage(project::$_LOG_TYPES['feature_upgrade']); //2100
          if( $prizes )
          {
            $prizes_log = $this->project->logClassMessage(project::$_LOG_TYPES['higher_total_prizes']); //2102
            $this->project->logSetClassSuccessor($prizes_log->id, project::$_LOG_TYPES['feature_upgrade']);
          }
          if( $extended )
          {
            $extend_log = $this->project->logClassMessage(project::$_LOG_TYPES['paid_extension']); //2101
            $this->project->logSetClassSuccessor($extend_log->id, project::$_LOG_TYPES['feature_upgrade']);
          }
          break;
        }
      } # end case $purpose

      if($paymentReceived)
      {
        if ($this->project->has('tp') && (!$this->project->has('nda')) && (!isset($noTweet)))
        {
          $this->load->library('bitly');
          $this->load->helper('twitter_helper');
          if ($purpose == 'publish')
          {
            $message = '#contests ' . money($this->project->combinedPrizeAmounts(), true) . ' up for grabs! ' . $this->project->name .' '. $this->bitly->shorten(site_url('designtourney/project/' . url_title($this->project->name) . '/brief/' . $this->project->id)) .' '. $this->project->projectType()->hash_tag;

            tweet('design', $message);
          }
          elseif ($purpose == 'features')
          {
            if ($prizes)
            {
              $message = '#contests ' . $this->project->name . ' Upgraded! Now ' . money($this->project->combinedPrizeAmounts(), true). ' in total prizes ' . $this->bitly->shorten(site_url('designtourney/project/' . url_title($this->project->name) . '/brief/' . $this->project->id)) .' '. $this->project->projectType()->hash_tag;
              tweet('design', $message);
            }
            elseif ($extended)
            {
              $message = '#contests ' . $this->project->name . ' Extended! '. project::$_EXTENSION_LENGTH . ' more days to win ' . money($this->project->combinedPrizeAmounts(), true) .' '. $this->bitly->shorten(site_url('designtourney/project/' . url_title($this->project->name) . '/brief/' . $this->project->id)) .' '. $this->project->projectType()->hash_tag;
              tweet('design', $message);
            }
          }
        }

        if (ENVIRONMENT == 'production')
        {
          $users[$this->auth_user->user_name] = array('amount' => $amount, 'method' => $this->payment->source()->cardType(), 'note' => $this->payment->note, 'balance_credit' => $balance_credit);
          $this->load->helper('email');
          $data['user']->email_address = 'payments@hiretheworld.com';
          $data['subject'] = 'WOOT';
          $data['view'] = 'emails/admin/payment-received-admin';
          $data['paying_users'] = $users;
          sendEmail($data);
        }

        redirect('designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
        exit;
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, there was a problem with the transaction. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');

        //Setting failure redirect destinations
        switch ($purpose)
        {
          case 'publish':
            redirect('designtourney/projects/new/'.$this->project->id.'?pti='.$this->project->project_type_id.'&step=4', true);
            break;
          case 'features':
            redirect('designtourney/projects/add-ons/'.$this->project->id);
            break;
        }
        exit;
      }
    }
  }

  function old_pay($id, $type = "credit card", $purpose = 'publish')
  {
    $this->project->read($id);

    $this->checkDeleted();

    // If an auth_user exists, then make sure to save the owner for that
    // project. Then clear the project_id in the session and also the cookie.
    if( $this->auth_user->loggedIn() )
    {
      if( !$this->project->owner()->exists() )
      {
        $this->project->owner_id = $this->auth_user->id;
        $this->project->save();
      }
      $this->load->model('promocode', 'promoCode');
      $this->promoCode->readByProject( $this->project );
      if( $this->promoCode->exists() )
        $this->promoCode->register($this->auth_user, config_item('sites')->designtourney, $this->project);

      $this->session->unset_userdata('project_id');
      $contest_cookie_name = 'htw_design_contest';
      $contest_cookie_expire = 0;
      $cookie_object->id = $this->project->id;
      $contest_cookie = pre_ci_encode_encrypt_object( $cookie_object );
      setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');
    }

    if( $this->auth_user->owns($this->project) or $type == "paypal" )
    {
      $paymentMethodAdded = false;
      $paymentReceived = false;
      $prizes = false;
      $extended = false;

      switch( $type )
      {
        case 'credit card':
          $balance_credit = $this->auth_user->balance(null, true, true);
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
            if( is_numeric($this->input->post('payment_method_id')) )
            {
              $this->paymentMethod->read($this->input->post('payment_method_id'));
              if( $this->paymentMethod->exists() and $this->paymentMethod->chargeProfile( $amount - $balance_credit ) ) // when charging the card, subtract from existing credits first
              {
                $paymentReceived = true;
              }
            }
            else
            {
              if( !$this->paymentMethod = $this->auth_user->addPaymentMethod( $this->input->post(), $amount - $balance_credit ) )
              {
                $this->session->set_usermsg(4, 'Sorry, your card was not accepted. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
                redirect('designtourney/projects/new/'.$this->project->id.'?pti='.$this->project->project_type_id.'&step=4', true);
                exit;
              }
              else
              {
                $paymentMethodAdded = true;
                $paymentReceived = true;
                $this->load->model('notification', 'notification', true);
                // send out a notification about the new payment method that was added
                $this->notification->newPaymentMethod($this->paymentMethod, 'designtourney');
              }
            }
          }
        break;
        case 'paypal':
          $this->load->library('paypal_lib');
          if( $this->paypal_lib->validate_ipn() )
          {
            $amount = $this->paypal_lib->ipn_data['custom'];
            $amount = json_decode( $amount );
            $amount = to_number( $amount->amount );

            $amount_paid = to_number( $this->paypal_lib->ipn_data['mc_gross'] );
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
        $this->payment->funded = 1;
        $this->payment->save();
        $date = $this->payment->date;

        // If there is a paymentMethod that the user paid with( not paypal or existing credits )
        // - log paymentmethod before the payment object is updated
        //   because we get the payment confidence from here
        if ($this->paymentMethod->exists() and $this->paymentMethod->type()->code != 'PP')
        {
          // Read the systemProject based on the child id and the project type
          // In order to understand this bit, you need to know how the project
          // hierarchy works ( or talk to Samson, because he's awesome ).
          $this->load->model('systemproject', 'systemProject');
          $paymentConfidence = $this->systemProject->read_job(config_item('sites')->designtourney, $this->project->id)->savePaymentMethod($this->paymentMethod);
          // confident in the payment if greater than threshold
          $paymentConfident = ($paymentConfidence > 0.80);
        }
        // If we used exising credits, or paypal
        // then the payment is confident
        else
          $paymentConfident = true;

        // Payment for paying for the contest
        $this->payment->clear();
        $this->payment->source_id = $this->paymentMethod->id;
        $this->payment->site = config_item('sites')->designtourney;
        // when paying it off, we pay what our existing credits can't pay off. If credits cover costs, amount is 0
        $this->payment->amount = ($amount - $balance_credit > 0) ? $amount - $balance_credit : 0;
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

        //More specific contest start message. Not meaningful yet, but if we want
        //A designtourney specific creation message, the type is here already.
              //$this->project->logClassMessage(project::$_LOG_TYPES['new_project']); //2000

              // additional processing if we're not confident in the
              // payment - do this first so that this message is at the
              // bottom of the stack
              if (!$paymentConfident)
              {
                $this->project->start_date = null;
                $this->project->status = project::$_STATUS['Moderation'];
                $this->project->save();

                $contactUrl = site_url('users/settings');
                $this->session->set_usermsg(3, "Thanks for hosting your contest with us at HiretheWorld! Your contest, \"{$this->project->_html->name}\", is currently being held for payment verification. We may contact you at the <a href=\"$contactUrl\">phone number you supplied with your contact information</a> to confirm your payment.  Please make sure that the phone number is correct.");

                // succeed the 'open' message on moderation
                $logId = $this->project->logClassMessage(Project::$_STATUS['Moderation'])->id;
                SystemLog::setSuccessor($logId, 'SystemProject', $this->project->project_get_project_id(), 4, false, true);


          //More specific contest start message. Not meaningful yet, but if we want
          //A designtourney specific creation message, the type is here already.
          //$this->project->logSetClassSuccessor($logId, project::$_LOG_TYPES['new_project']);

                // also send an email to the user and to admin about the
                // contest being in moderation
                if (ENVIRONMENT == 'production')
                {
                  $this->load->helper('email');

                  $data['user'] = $this->auth_user;
                  $data['subject'] = 'HiretheWorld Contest being held for Payment Verification';
                  $data['view'] = 'emails/contest-moderation';
                  $data['project'] = $this->project;
                  sendEmail($data);

                  $usernameLink = url_title($this->auth_user->user_name);
                  $usernameHtml = $this->auth_user->_html->user_name;

                  $data['user']->clear();
                  $data['user']->email_address = 'moderation@hiretheworld.com';
                  $data['subject'] = 'Contest in moderation for Payment Verification';
                  $data['usernameLink'] = $usernameLink;
                  $data['usernameHtml'] = $usernameHtml;

                  $data['view'] = 'emails/admin/contest-moderation';
                  $data['project'] = $this->project;
                  sendEmail($data, false);
                }

                // do not tweet this contest: check for !isset
                $noTweet = true;
              }

              $this->session->add_event('Start Design Contest', array('Contest Type' => $this->project->getContestTypeName(), 'Total Value' => $this->project->amount()));
              $this->session->set_usermsg(2, 'Congratulations on starting a new contest! Be sure to check out some of our <a href="http://hiretheworld.zendesk.com/entries/20646268-running-a-design-contest-step-by-step-guide" target="_blank">best practices</a>!');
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
              {
                $oldPrizeAmounts = $this->project->combinedPrizeAmounts();
                $this->project->savePrizes($collection, $date);
                if ( $this->project->combinedPrizeAmounts() > $oldPrizeAmounts)
                {
                  // Store that prizes were upgraded
                  $prizes = true;
                }
              }
              elseif( $key == 'extend' )
              {
                // Store that contest was extended
                $extended = true;
                $this->project->extended = $date;
                $this->project->length += project::$_EXTENSION_LENGTH;
              }
            }
            $this->project->save();

            //This will be useful for marking when a feature upgrade happens. If we log every
            //Feature type separately, this will be useful to mark the beginning of a set
            //of features.
            $this->project->logClassMessage(project::$_LOG_TYPES['feature_upgrade']); //2100
            if ($prizes)
            {
              $prizes_log = $this->project->logClassMessage(project::$_LOG_TYPES['higher_total_prizes']); //2102
              $this->project->logSetClassSuccessor($prizes_log->id, project::$_LOG_TYPES['feature_upgrade']);
            }
            if ($extended)
            {
              $extend_log = $this->project->logClassMessage(project::$_LOG_TYPES['paid_extension']); //2101
              $this->project->logSetClassSuccessor($extend_log->id, project::$_LOG_TYPES['feature_upgrade']);
            }

            $this->session->set_usermsg(2, 'Thank you. Your payment of ' .money($this->payment->amount($this->auth_user) ). ' has been received and the changes have been applied to your contest.');
          break;
        }

        if (($amount - $balance_credit) > 0)
        {
          $this->payment->save();
          $this->notification->paymentReceived($this->payment);
        }

        if ($this->project->has('tp') && (!$this->project->has('nda')) && (!isset($noTweet)))
        {
          $this->load->library('bitly');
          $this->load->helper('twitter_helper');
          if ($purpose == 'publish')
          {
            $message = '#contests ' . money($this->project->combinedPrizeAmounts(), true) . ' up for grabs! ' . $this->project->name .' '. $this->bitly->shorten(site_url('designtourney/project/' . url_title($this->project->name) . '/brief/' . $this->project->id)) .' '. $this->project->projectType()->hash_tag;

            tweet('design', $message);
          }
          elseif ($purpose == 'features')
          {
            if ($prizes)
            {
              $message = '#contests ' . $this->project->name . ' Upgraded! Now ' . money($this->project->combinedPrizeAmounts(), true). ' in total prizes ' . $this->bitly->shorten(site_url('designtourney/project/' . url_title($this->project->name) . '/brief/' . $this->project->id)) .' '. $this->project->projectType()->hash_tag;
              tweet('design', $message);
            }
            elseif ($extended)
            {
              $message = '#contests ' . $this->project->name . ' Extended! '. project::$_EXTENSION_LENGTH . ' more days to win ' . money($this->project->combinedPrizeAmounts(), true) .' '. $this->bitly->shorten(site_url('designtourney/project/' . url_title($this->project->name) . '/brief/' . $this->project->id)) .' '. $this->project->projectType()->hash_tag;
              tweet('design', $message);
            }
          }
        }

        if (ENVIRONMENT == 'production')
        {
          $users[$this->auth_user->user_name] = array('amount' => $amount, 'method' => $this->payment->source()->cardType(), 'note' => $this->payment->note, 'balance_credit' => $balance_credit);
          $this->load->helper('email');
          $data['user']->email_address = 'payments@hiretheworld.com';
          $data['subject'] = 'WOOT';
          $data['view'] = 'emails/admin/payment-received-admin';
          $data['paying_users'] = $users;
          sendEmail($data);
        }

        redirect('designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
        exit;
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, there was a problem with the transaction. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');

        //Setting failure redirect destinations
        switch ($purpose)
        {
          case 'publish':
            redirect('designtourney/projects/new/'.$this->project->id.'?pti='.$this->project->project_type_id.'&step=4', true);
            break;
          case 'features':
            redirect('designtourney/projects/add-ons/'.$this->project->id);
            break;
        }
        exit;
      }
    }
  }


  function refundStart($id)
  {
    $this->project->read($id);

    $this->checkDeleted();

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

    $this->checkDeleted();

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

    $this->checkDeleted();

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
  function mine($user_type = 'client', $tab = 'all')
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before viewing your contests.');
      redirect('users/login');
    }

    if( $user_type == 'client' )
      $data['projects'] = $this->project->get( array('owner_id' => $this->auth_user->id, 'status' => $tab, 'deleted' => 0), array('end_date' => 'desc') );
    else
      $data['projects'] = $this->project->get( array('provider_id' => $this->auth_user->id, 'status' => $tab, 'dt_projects.deleted' => 0), array('end_date' => 'desc') );

    $this->load->model('projectWinner', 'projectWinner');
    $data['projectObject'] = $this->project;
    $data['winnerObject'] = $this->projectWinner;
    $data['view'] = 'projects/mine';
    $data['page'] = 'mine';
    $data['filter_tab'] = $tab;
    $data['user_type'] = $user_type;
    $data['page_title'] = 'My Contests';
    $data['page_description'] = '';
    $data['sidebar'] = '';
    $data['assets'] = get_assets('projects/mine');
    if( $user_type == 'client' )
      $data['assets']['category'] = 'start-a-contest';
    else
      $data['assets']['category'] = 'browse';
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

      $config['base_url'] = site_url('browse/'.url_title($projectType . "Design Contests").'~(c'.$this->projectType->id).')';

      $data['page_title'] .=' &raquo; '.$this->projectType->category()->name.' &raquo; '.$this->projectType->name;
    }
    else
    {
      $config['base_url'] = site_url('browse/Design-Contests~(DESIGN)');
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

    $this->checkDeleted();
    $this->checkModeration();

    $this->auth_user->watch($this->project);

    $this->session->set_usermsg(2, 'You are now watching this contest!');
    redirect('designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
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

    $this->checkDeleted();

    if( !($this->auth_user->owns($this->project) or $this->auth_user->id == $designer_id) )
      redirect('users/login');
    $this->load->model('comment', 'comment', true);
    $this->comment->populate( $this->input );
    $this->comment->toDesigns($designer_id, $project_id);

    $this->load->model('notification', 'notification', true);
    if ($designer_id != $this->comment->user_id)
      $this->notification->commentForDesigner($this->entry, $this->comment);
    elseif( $this->project->owner()->id != $this->comment->user_id)
      $this->notification->commentForOwner($this->entry, $this->comment);

    $this->session->set_usermsg(2, 'Your comment has been sent.');
    redirect('designtourney/entries/view/'.$entry_id);
  }

  function addComment()
  {
    $project_id = $this->input->post('project_id');
    if( !$this->auth_user->loggedIn())
      redirect('users/login');
    $this->load->model('comment', 'comment', true);

    $this->comment->populate( $this->input );
    $this->project->read($project_id);

    $this->checkDeleted();
    $this->checkModeration();

    $this->comment->toProject($this->project);
    $this->session->set_usermsg(2, 'Your comment has been sent.');
    $this->auth_user->setVisit($this->project);
    redirect('designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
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
      $this->notification->wrapupCommentForDesigner($this->entry, $this->comment);
    elseif ($this->comment->user_id != $this->entry->project()->owner()->id)
      $this->notification->wrapupCommentForOwner($this->entry, $this->comment);

    $this->session->set_usermsg(2, 'Your comment has been sent.');
    redirect('designtourney/projects/wrap-up/'.$this->entry->project_id);
  }

  function processUpload()
  {
    $this->load->model('entry', 'entry', true);

    $this->entry->read($this->input->post('entry_id'));
    if (!$this->entry->project()->exists() or ($this->entry->project()->isDeleted() and !$this->auth_user->isAdministrator()))
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      exit;
    }

    $this->load->helper('path');
    $this->load->model('file');
    $ret = $this->file->upload('file', $this->entry->winner()->id, 'dcwu');

    if ( $ret['success'] )
    {
      $this->load->model('notification', 'notification', true);
      $this->notification->filesUploaded($this->file);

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

    $this->checkDeleted();

    $this->checkType();
    $this->load->model('projectWinner', 'projectWinner', true);
    if( $this->auth_user->mustCompleteWrapUp($this->project) )
    {
      if( !$this->auth_user->hasCompleted('email') )
      {
        $this->session->set_usermsg(3, 'Please confirm your email address before continuing to the wrap up.');
        redirect('designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
      }
      else
      {
        $this->load->model('comment', 'comment', true);
        $this->load->model('rating', 'rating', true);
        $this->load->model('file');
        $data['commentObject'] = $this->comment;

        if( $this->auth_user->owns($this->project) )
          $data['provider_ratings'] = $this->rating->provider();
        elseif( $this->auth_user->wins($this->project) )
          $data['client_ratings'] = $this->rating->client();

        $data['site_ratings'] = $this->rating->site();
        $data['project'] = $this->project;
        $data['winners'] = $this->project->winners();
        $data['fileObj'] = $this->file;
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
    elseif( $this->auth_user->wins( $this->project ) )
    {
      $this->session->set_usermsg(4, 'You do not require to participate in the wrap up phase. Your prize has already been credited to your account');
      redirect('home');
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

    $this->checkDeleted();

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

    $this->checkDeleted();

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
        $this->projectWinner->logClassMessage(ProjectWinner::$_LOG_TYPES['wrapup_complete_no_feedback'], json_encode(array('contest_id' => $this->project->project_get_project_id())));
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

    $this->checkDeleted();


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
        // Move funs from Employer Project account into Client's project account
        $this->load->library('operation');

        // Pay but hold the funs
        $this->operation->payDCWinner($this->projectWinner, true);

        $this->projectWinner->logClassMessage(ProjectWinner::$_LOG_TYPES['wrapup_complete_client'], json_encode(array('contest_id' => $this->project->project_get_project_id())));
        $this->load->model('notification', 'notification', true);
        $this->notification->filesConfirmOwner($this->projectWinner);
      }
      elseif( $client_rating )
      {
        // Only pay the winner, if the project has not been refuned
        if( !$this->project->refunded )
        {
          // This winner has provided feedback
          // realease the funs
          $this->load->library('operation');
          $this->operation->payDCWinner($this->projectWinner, false);

          $this->projectWinner->logClassMessage(ProjectWinner::$_LOG_TYPES['wrapup_complete_provider'], json_encode(array('contest_id' => $this->project->project_get_project_id())));
          $this->session->set_usermsg(2, 'The prize has been transferred to your account.');
        }
        else
          $this->session->set_usermsg(2, 'Thanks for taking the time to rate the employer.');

        if (!$this->project->has('see') and !$this->project->has('nda') and !$this->project->refunded)
        {
          foreach( $this->project->winners() as $winner )
          {
            $this->projectWinner->load($winner); // save all of this user's entries into the portfolio
            if ($this->projectWinner->entry()->designer_id == $this->auth_user->id)
              $this->projectWinner->entry()->saveToPortfolio();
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

  // @todo join with the firls controller delete()
  function removeFile($project_id, $file_id = null)
  {
    $this->project->read($project_id);

    $this->checkDeleted();

    $data['data'] = true;
    if( !$this->auth_user->owns($this->project) and is_null($file_id) )
      $data['data'] = false;
    elseif( is_numeric($file_id) )
    {
      $this->load->model('file');
      $this->file->read($file_id);
      if( $this->file->exists() and $this->auth_user->owns( $this->file->source()->entry() ) )
      {
        $data['data'] = $this->file->delete();
      }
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
    if( $this->project->exists() and !$this->project->isDeleted() and !$this->input->get('step') )
    {
      redirect( 'designtourney/projects/new/'.$this->project->id.'/?pti='.$this->project->project_type_id.'&step=2', true );
      exit;
    }
    elseif ($this->project->isDeleted())
    {
      redirect(site_url('designtourney/projects/new/?clear_old_contest=1', true));
      exit;
    }

    if( !$this->project->exists() and !$this->input->get('clear_old_contest') and $this->input->cookie('htw_design_contest') and $contest_cookie = pre_ci_decode_decrypt_object( $this->input->cookie('htw_design_contest') ) )
    {
      $this->project->read( $contest_cookie->id );

      // If the project exists and it's published then let's just
      // delete the cookie
      if( $this->project->exists() and ( $this->project->published() or $this->project->isDeleted() ) )
      {
        redirect('designtourney/projects/new/?clear_old_contest=1');
        exit;
      }
      if( $this->project->exists() and !$this->project->isDeleted() and !$this->input->get('step') )
      {
        $link = '';
        if( $contest_cookie->step <= 2 or !isset( $contest_cookie->step ) )
          $link = site_url('designtourney/projects/new/?pti='.$this->project->project_type_id.'&step=2', true);
        elseif( $contest_cookie->step == 3 )
          $link = site_url('designtourney/projects/new/?pti='.$this->project->project_type_id.'&step=3', true);
        elseif( $contest_cookie->step == 4 )
          $link = site_url('designtourney/projects/new/?pti='.$this->project->project_type_id.'&step=4', true);

        $message = "<strong>We've saved the last project description you were working on. Would you like to continue editing it?</strong>";
        $buttons = json_encode
        (
          array
          (
            'no' => array('text' => 'No thanks!', 'onclick' => 'window.location="'.site_url('designtourney/projects/new/?clear_old_contest=1', true).'"'),
            'yes' => array('text' => 'YES, that\'s awesome!', 'onclick' => 'window.location="'.$link.'"')
          )
        );
        $this->session->set_fallr('info', $message, $buttons);
      }
    }

    if( $this->input->get('pti') and $this->project->project_type_id != $this->input->get('pti') )
    {
      $this->project->project_type_id = $this->input->get('pti');
      $this->project->name = project::$_GENERATED_TITLES[ mt_rand(1, 5) ];
      if( $this->project->exists() and !$this->project->isDeleted() )
      {
        $this->project->save();
        $budgetType = $this->project->budgetType( 'standard' );
        $this->project->savePrizes( array( round($budgetType->prize_multiplier * $this->project->minimumPrize()) ) );
        $this->project->saveFeatures( null, $budgetType->features );
      }
    }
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

    if( $this->input->get('clear_old_contest') )
    {
      redirect('designtourney/projects/new');
      exit;
    }

    $data['project'] = $this->project;
    $data['paymentMethodObject'] = $this->paymentmethod;
    $data['fileObj'] = $this->file;
    $data['categoryObject'] = $this->category;
    $data['categories'] = $this->category->all(category::$_TYPES['dt_project']);
    $data['project_type'] = $this->project->projectType();
    $data['view'] = 'projects/new';
    $data['styles'] = $this->getStyles();
    $data['assets'] = get_assets('projects/newProject');
    $data['page_title'] = 'Start a New Contest';
    $data['page_description'] = 'Start a new design project. You can choose from a variety of categories such as logo design, website design, stationery design, T-shirt design and many more.';

    if( $this->input->get('step') == 2 )
    {
      $data['mandatoryQuestions'] = $this->project->questions('mandatory');
      $data['optionalQuestions'] = $this->project->questions('optional');
      $data['sliderQuestions'] = $this->project->questions( false, 'slider' );
      $data['paymentMethodObject'] = $this->paymentmethod;
    }

    if( $this->input->get('step') == 4 )
    {
      $data['countries'] = prepare_for_dropdown( $this->country->all('object', array('name'=>'ASC')), 'name', 'code' );
      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['years'] = array();
      for( $i = 0; $i <= 10; $i++ )
      {
        $year = date('y') + $i;
        $data['years'][$year] = date('Y') + $i;
      }
      if( $this->auth_user->loggedIn() )
      {
        $this->load->model('ledger');
        //$balance_credit = $this->auth_user->balance(null, true, true);
        $balance_credit = Ledger::userBalance($this->auth_user->id);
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

    $this->load->view('includes/main', $data);
  }

  function exampleContests( $type = 'all', $page_number = 1 )
  {
    $this->load->model('entry', 'entry', true);
    $this->load->library('pagination');

    $filter = array();
    $types=explode('-', $type);
    foreach ($types as $name) {
      switch ($name) {
        case 'logo':
          $filter[]='1';
          break;
        case 'webpage':
          $filter[]='33';
          break;
        case 'stationery':
          $filter[]='13';
          break;
        case 'other':
          $filter = array_merge($filter, array('17','18','9','11','34','7','15','35'));
          break;
      }
    }
    $data['filter']=$filter;

    $projPerPage = 10;

    $config['per_page'] = 1;
    $config['uri_segment'] = 4;
    $config['total_rows'] = ceil($this->project->countExampleProjects($data['filter'])/$projPerPage);
    $config['base_url'] = site_url('graphic-design/examples/'.$type);
    $this->pagination->initialize($config);

    if($page_number>$config['total_rows'])
      $page_number=$config['total_rows'];

    $data['projects'] = $this->project->exampleProjects($data['filter'], $projPerPage, ($page_number-1) * $projPerPage);
    $data['page_num']=$page_number;
    $data['projectObject'] = $this->project;
    $data['entryObject'] = $this->entry;
    $data['page'] = 'view';
    $data['view'] = 'projects/example-design-contests';
    $data['assets'] = get_assets('projects/exampleContests');
    $data['page_title'] = 'Example Contest Entries';
    $data['page_description'] = '';
    $this->load->view('includes/main', $data);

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

  private function setupPayPal($type, $data = null)
  {
    $this->load->library('paypal_lib');
    if( ENVIRONMENT == 'production' )
      $this->paypal_lib->add_field('business', 'paypal@designtourney.com');
    else
      $this->paypal_lib->add_field('business', 'arash@designtourney.com');
    $this->paypal_lib->add_field('return', HTW.'designtourney/project/'.url_title($this->project->name).'/'.$this->project->id);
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

  /**
   * returns the google conversion code to be included in view pages
   */
  private function getConversionCode()
  {
    if
        (
          ENVIRONMENT == 'production' and
          $this->project->published() and
          $this->input->cookie('conversion_cookie') and
          pre_ci_decode_decrypt_object( $this->input->cookie('conversion_cookie') ) and
          pre_ci_decode_decrypt_object( $this->input->cookie('conversion_cookie') )->id === $this->project->id
        )
        {
          if( $this->input->get('p2p') )
          {
            $this->load->helper('cookie');
            expire_conversion_cookie( $this->project );
            //return '
              //<!-- Google Code for Completed Path to Payment (Design Contest) Conversion Page -->
              //<script type="text/javascript">
              ///* <![CDATA[ */
              //var google_conversion_id = 956779500;
              //var google_conversion_language = "en";
              //var google_conversion_format = "3";
              //var google_conversion_color = "ffffff";
              //var google_conversion_label = "Ay5YCMzIgwMQ7JedyAM";
              //var google_conversion_value = 0;
              ///* ]]> */
              //</script>
              //<script type="text/javascript" src="https://www.googleadservices.com/pagead/conversion.js">
              //</script>
              //<noscript>
              //<div style="display:inline;">
              //<img height="1" width="1" style="border-style:none;" alt="" src="https://www.googleadservices.com/pagead/conversion/956779500/?label=Ay5YCMzIgwMQ7JedyAM&amp;guid=ON&amp;script=0"/>
              //</div>
              //</noscript>';
              return '';
          }
          else
          {
            redirect( current_url().'?p2p=success', true );
            exit;
          }
        }
        return '';
  }


}
?>
