<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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

  public function index()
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
  protected function checkDeleted()
  {
    if (!$this->project->exists() or ($this->project->isDeleted() and !$this->auth_user->isAdministrator()))
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');

      // need to exit because this method is called from another method
      exit_cleanup();
    }

  }

  /**
   * check if the current project is in moderation, and redirect to home
   * if it is, unless they are owner or admin
   */
  protected function checkModeration()
  {
    if (!$this->project->exists())
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');

      // need to exit because this method is called from another method
      exit_cleanup();
    }

    if (($this->project->status == Project::$_STATUS['Moderation']))
    {
      if ($this->auth_user->exists())
      {
        if ((!$this->auth_user->isAdministrator()) && (!$this->auth_user->owns($this->project)))
        {
          $this->session->set_usermsg(4, 'This contest is in moderation.');
          redirect('home');

          // need to exit because this method is called from another method
          exit_cleanup();
        }

        // falling through the isAdministrator and isOwner checks means
        // that this function will not exit
      }
      else
      {
        redirect('home');

        // need to exit because this method is called from another method
        exit_cleanup();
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

  public function vote($id, $code)
  {
    $this->project->read($id);

    $this->checkDeleted();

    $this->checkType();
    if( $this->project->valid($code) ) {
      $this->session->set_userdata('canVote'.$id, '1');
    }
    redirect(createProjectURL($this->project));
  }

  public function saveBrief()
  {
    $data = array();
    if( $this->input->cookie('htw_design_contest') and $contest_project = pre_ci_decode_decrypt_object( $this->input->cookie('htw_design_contest') ) ) {
      $this->project->read( $contest_project->id );
    }

    if ( $this->project->exists() and $this->project->isDeleted() and !$this->auth_user->isAdministrator())
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      return;
    }

    // First time we are saving a brand new project
    if( !$this->project->exists() and $this->input->post('save-brief') )
    {
      $this->project->saved = dbtime();
      $this->project->project_type_id = $this->input->post('project_type_id');
      $this->project->initializeProject( $this->project->project_type_id );
      $this->project->budget_type_id = $this->project->budgetType('standard')->id;
      $this->project->length = $this->project->budgetType('standard')->max_length;
      $this->project->name = project::$_GENERATED_TITLES[ mt_rand(1, 5) ];
      $this->project->changeStatus(project::$_STATUS['Draft']);
      $this->project->savePrizes( array( round($this->project->budgetType('standard')->prize_multiplier * $this->project->minimumPrize()) ) );
      $budgetType = $this->project->budgetType();
      $this->project->saveFeatures( null, $budgetType['features'] );

      $contest_cookie_name = 'htw_design_contest';
      $contest_cookie_expire = 5 * 365 * 24 * 60 * 60;
      $cookie_object = new stdClass;
      $cookie_object->id = $this->project->id;
      $cookie_object->step = 2;
      $contest_cookie = pre_ci_encode_encrypt_object( $cookie_object );
      setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');
    }

    // saveBrief should only work for draft contests
    if ($this->project->exists() && $this->project->status('Draft'))
    {
      $old_name = '';
      if( $this->input->post('old_organization_name') ) {
        $old_name = $this->input->post('old_organization_name');
      }

      $this->project->initializeProject( $this->project->project_type_id, $this->project->budget_type_id );
      $this->project->populate( $this->input );
      $this->project->saved = dbtime();

      $project_name = str_replace('project_type_name', $this->project->projectType()->name, $this->project->name);

      if( trim( $this->project->organization_name ) != '' ) {
        $project_name = str_replace($old_name === ''?'company_name':$old_name, $this->project->organization_name, $project_name);
      }

      $this->project->name = $project_name;

      $this->project->owner_id = $this->auth_user->id;
      $org_desc = $this->project->getAnswer( $this->project->question('organization_description')->id );
      if( $this->input->post('step') == 2 and isset($org_desc) ) {
        $this->project->public_description = $org_desc;
      }
      $this->project->save();
      $this->project->logMessage(project::$_LOG_TYPES['created_draft_project']);
      if( !$this->auth_user->loggedIn() ) {
        $this->session->set_userdata('project_id', $this->project->id);
      }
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
          if( $this->input->post('features') and in_array($feature['id'], $this->input->post('features')) )
            $free_features[] = $feature['id'];
        }
        foreach( $this->project->features('not-existing') as $feature )
        {
          if( $this->input->post('features') and in_array($feature['id'], $this->input->post('features')) )
            $paid_features[] = $feature['id'];
        }
        $budgetType = (object)$this->project->budgetType();
        if( $budgetType->min_length == $budgetType->max_length and ( $this->project->length > $budgetType->max_length or $this->project->length < $budgetType->min_length ) )
          $paid_features[] = $this->project->feature('tl', true)->id;
        $this->project->saveFeatures( $paid_features, $free_features );
        $this->project->savePrizes($this->input->post('prize'));
        $data['project']['subtotal'] = money( $this->project->amount( false ) );

        $data['step'] = 3;

        // provide an updated feature list
        $feature_data['new_contest'] = true;
        $feature_data['project'] = $this->project;
        $data['features'] = $this->load->view('projects/addons/features', $feature_data, true);
      }

      // create-brief page
      elseif ( $this->input->post('step') == 2 )
      {
        $this->project->saveAnswers();
        $this->project->saveStyles( $this->input->post('style_id') );

        if( $this->input->post('industries') )
          $this->project->saveIndustries($this->input->post('industries'));

        if(empty($this->project->budget_type_id))
          $min_prize = round($this->project->budgetType('standard')->prize_multiplier * $this->project->minimumPrize());
        else
        {
          $budget_type = $this->project->budgetType();
          $min_prize = round($budget_type['prize_multiplier'] * $this->project->minimumPrize());
        }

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

      if ( $this->input->cookie('coupon') )
      {
        $this->load->model('promocode', 'promoCode', true);
        $this->promoCode->readByCode($this->input->cookie('coupon'));
        $this->promoCode->register($this->auth_user, config_item('sites')->designtourney, $this->project);
        $this->input->set_cookie('coupon', '0', '1');
      }
    }
    elseif ($this->project->exists())
    {
      // this must be a stale draft, so include a redirect link to the
      // live contest
      $data['live_contest'] = createProjectURL($this->project);
    }

    view_json_response($data);
  }

  /**
   * Deletes a contest if it is a draft. Intended for normal user deletion of their own drafts
   *
   * @params int
   */
  public function delete($id)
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
  public function adminApprove($id)
  {
    if ($this->auth_user->isAdministrator())
    {
      $this->project->read($id);

      $this->checkType();
      $this->project->approve();
      $this->session->set_usermsg(2, 'This contest brief has been successfully approved.');

      // succeed the 'moderation' message on approve
      $this->load->model(array('Subscription','SystemLog'));
      $logId = SystemLog::getLastMessage('SystemProject', $this->project->project_get_project_id(), 4, true)->id;
      $this->project->logSetClassSuccessor($logId, Project::$_STATUS['Moderation']);

    //send email when users first contest is about to expire
      if($this->auth_user->numberOfActivities(array('type' => 2))==0)
        {
          $this->load->model(array('Subscription','SystemLog'));
          $this->Subscription->add($this->project->owner_id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_project']), $this->project->id, 1, true, Subscription::generateTrigger($this->project->length-1));
          $this->project->logClassMessage(Project::$_LOG_TYPES['first_project']);
        }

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
        $data['email_type'] = 85;
        sendEmail($data);

        if( !$this->project->has('nda') && !$this->project->has('see') )
        {
          // also tweet contest because we didn't do it before
          $message = '#contests ' . money($this->project->combinedPrizeAmounts(), true) . ' up for grabs! ' . $this->project->name .' '. $this->bitly->shorten(createProjectURL($this->project)) .' '. $this->project->projectType()->hash_tag;

          tweet('design', $message);
        }
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

    redirect('admin/designContests');
  }

  /**
   * Moves a contest into moderation (from open).  Intended for
   * administrators.
   *
   * @param int
   */
  public function adminModeration($id)
  {
    if ($this->auth_user->isAdministrator())
    {
      $this->project->read($id);

      $this->checkType();

      // Do not set start date to null because we still need to keep
      // track of it.  Decrease the length by the time that we're going
      // to add back on if we immediately undo moderation with approve.
      $this->project->length -= diff('now', $this->project->start_date)->days + 1;
      $this->project->changeStatus(project::$_STATUS['Moderation']);

      // succeed the 'open' message on moderation
      $logId = $this->project->logClassMessage(Project::$_STATUS['Moderation'])->id;
      SystemLog::setSuccessor($logId, 'SystemProject', $this->project->project_get_project_id(), 4, false, true);

      $this->session->set_usermsg(2, 'This contest has been successfully put into moderation.');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

    redirect('admin/designContests');
  }

  /**
   * Deletes a contest. Intended for administrators
   *
   * @param int
   */
  public function adminDelete($id)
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
      return;
    }

    redirect('admin/designContests');
  }

  /**
   * Refund a contest
   *
   * @param int
   */
  public function adminRefund($id)
  {
    if (!$this->auth_user->isAdministrator())
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

    $this->project->read($id);

    $this->checkType();
    $this->project->refund();
    $this->session->set_usermsg(2, 'This contest has been refunded.');

    // trust the user
    $this->project->owner()->setMinWithdrawableDate(null, 0);

    redirect('admin/designContests');
  }

  /**
   * Changes a status of a wrap-up contest to 'Complete'
   *
   * @param {integer} : contest id
   */
  public function adminComplete($id)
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
      return;
    }

    redirect('admin/designContests');
  }

  /**
   * Changes a status of a completed contest to 'Wrap Up'
   *
   * @param {integer} : contest id
   */
  public function adminWrapUp($id)
  {
    if ($this->auth_user->isAdministrator())
    {
      $this->project->read($id);
      $this->project->changeStatus(project::$_STATUS['Wrap Up']);
      $this->session->set_usermsg(2, 'The contest status was changed to "Wrap Up"');
    }
    else
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

    redirect('admin/designContests');
  }

  /**
   * Restores a deleted a contest. Intended for administrators
   *
   * @param int
   */
  public function adminRestore($id)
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
      return;
    }

    redirect('admin/designContests');
  }

  /**
   * clear old moderation flag
   *
   * @param int
   */
  public function adminClearOldModerationFlag($id)
  {
    if (!$this->auth_user->isAdministrator())
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

    $this->project->read($id);
    $this->project->admin_status &= ~Project::$_ADMIN_STATUS['not_confident'];
    $this->project->save();

    redirect('REFERER');
  }

  public function update()
  {
    $this->project->read( $this->input->post('id') );

    $this->checkDeleted();

    if( $this->auth_user->owns($this->project) )
    {
      $field = $this->input->post('field');
      $this->project->$field = $this->input->post('value');
      $this->project->save();
      $data = $this->project->$field;
      view_raw_response($data);
    }

  }

  public function nda($project_id)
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
    {
      redirect(createProjectURL($this->project));
      return;
    }

  }

  public function viewNDA($project_id)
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

  public function signNDA()
  {
    $this->project->read($this->input->post('id'));

    $this->checkDeleted();
    if( !$this->auth_user->signedNDA($this->project) )
      $this->project->signNDA($this->auth_user);
    redirect('designtourney/entries/add/'.$this->project->id);
  }

  public function entries_ajax($project_id, $filter = 'all', $page_number = 1, $designer_id = null)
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

    $this->session->set_userdata('entries_order_' . $project_id, $order);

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
        if ($this->project->has('ps'))
        {
          $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null, $this->auth_user, $order);
          $data['canViewRatings'] = true;
        }
        else
        {
          $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null, null, $order);
          $data['canViewRatings'] = true;
        }

      }
      else
      {
        $data['entries'] = $this->project->entries($filter, $page_number, $conditions, null, $this->auth_user, $order);
      }

      $data['rating'] = 'no';
    }

    $data['prizes'] = prepare_for_dropdown($this->project->prizes(true), array('Winner $1', 'prize_rank', 'amount'), 'prize_rank');
    $data['entryObject'] = $this->entry;
    $data['project'] = $this->project;
    $data['page_number'] = $page_number;
    $data['order'] = $order;

    $this->load->view('projects/entries_ajax', $data);
  }

  public function closeContest($project_id)
  {
    $this->project->read($project_id);

    $this->checkDeleted();

    if( $this->auth_user->owns($this->project) && $this->project->numberOfEntries(null, array('dt_entries.deleted' => 0)) > 0 )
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

    redirect(createProjectURL($project_id));
  }

  public function view($id, $filter='all', $page_number=1, $rating=false)
  {
    if( $this->input->get('order') == 'unrated' )
      $filter = 'unrated';
    $this->load->model_only('entry');
    $this->project->read( $id );

    // If a redirect from closed has been requested, do that instead
    if
    (
      !empty($this->project->owner_url) &&
      $this->project->owner_url_page_redirect &&
      !$this->auth_user->loggedIn()
    )
    {
      redirect($this->project->owner_url, false, false, 301);
      return;
    }

    $this->checkDeleted();
    $this->checkModeration();

    $this->checkType();
    if( !$this->auth_user->owns($this->project) && $rating )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before rating it\'s entries.');
      redirect('users/login'); // checked message and aware of problems
      return;
    }
    else
    {
      if( !$this->auth_user->canView($this->project) and !$this->auth_user->loggedIn() and !$this->session->userdata('canVote'.$this->project->id) )
      {
        $this->session->set_usermsg(9, 'You must be logged in to view the brief. If you have not signed up, please sign up.');
        redirect('users/login', false, 'location', 301);
        return;
      }
      elseif( $this->project->has('nda') and $this->auth_user->loggedIn() and !$this->auth_user->signedNDA($this->project) and !$this->session->userdata('canVote'.$this->project->id) )
      {
        redirect('designtourney/projects/nda/'.$this->project->id);
        return;
      }
      else
      {
        if( $this->project->ended() and $this->project->status('Open') )
        {
          $this->project->changeStatus(project::$_STATUS['Wrap Up']);
        }

        // administrators should see deleted
        $conditions = ($this->auth_user->isAdministrator()) ? null : array('dt_entries.deleted' => 0);

        $this->load->model('paymentmethod', 'paymentMethod', true);
        $this->load->library('pagination');
        $config['per_page'] = 1;
        $config['uri_segment'] = 6;
        if ($this->input->get('desid'))
        {

          if( $this->project->winnersSelected() )
          {
            $config['base_url'] = createProjectURL($this->project).'?desid='.$this->input->get('desid');
            $config['total_rows'] = ceil($this->project->numberOfEntries($filter, array_merge($conditions, array('dt_entries.designer_id' => $this->input->get('desid')))) / 12);
          }
          else
          {
            $config['total_rows'] = ceil($this->project->numberOfEntries($filter, array_merge($conditions, array('dt_entries.designer_id' => $this->input->get('desid')))) / entry::$_PER_PAGE);
          }
        }
        else
        {
          $config['base_url'] = createProjectURL($this->project).$filter;
          if( $this->project->winnersSelected() )
          {

            $config['total_rows'] = ceil($this->project->numberOfEntries($filter, $conditions) / 12);
          }
          else
          {
            $config['total_rows'] = ceil($this->project->numberOfEntries($filter, $conditions) / entry::$_PER_PAGE);
          }
        }
        $this->pagination->initialize($config);

        $this->load->model('comment', 'comment', true);
        $this->load->model('htw_user', 'designer', true);
        $this->load->model('dt_user', 'author', true);
        $this->load->model('country', 'country', true);
        $this->load->model('entry', 'entry', true);
        $this->load->model('file');

        $this->comment->project_id = $this->project->id;

        $data['entryObject'] = $this->entry;
        $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
        $data['years'] = payment_years();

        $data['paymentMethodObject'] = $this->paymentMethod;
        $data['project_type'] = $this->project->projectType();
        $data['budgetType'] = $this->project->budgetType();

        // #3333 reverted
        $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
        $data['commentObject'] = $this->comment;
        $data['comments'] = $this->project->comments($this->auth_user->isAdministrator());
        $data['budgetType'] = $this->project->budgetType();
        $data['project'] = $this->project;
        $data['fileObj'] = $this->file;
        $data['page_number'] = $page_number;
        if ($this->input->get('desid'))
        {
          $this->designer->read($this->input->get('desid'));
          $data['user_name'] = $this->designer->displayName(false);
          $data['designer'] = $this->designer;
          $data['comments'] = $this->comment->designs( $this->designer, array('comments.date'=>'desc'), $this->auth_user->isAdministrator() );
        }
        $data['user_id'] = ($this->input->get('desid')) ? $this->input->get('desid') : null;
        $data['filter'] = $filter;

        // If there is a ordering saved in the session default to that.
        $session_order = $this->session->userdata('entries_order_' . $this->project->id);
        $session_order = !$session_order ? 'rating' : $session_order;

        $data['order'] = $this->input->get('order') ? $this->input->get('order') : $session_order;
        $data['rating'] = $rating;
        if (!$this->project->published())
        {
          $data['page'] = 'brief';
        }
        elseif( $rating )
        {
          $data['page'] = 'rating';
        }
        elseif( $this->input->get('desid') )
        {
          $data['page'] = 'designer';
        }
        else
        {
          $data['page'] = 'view';
        }

        $data['mktBanner'] = true;
        $this->load->model('project', 'projectObject', true);
        $data['projectObject'] = $this->projectObject;

        $data['view'] = 'projects/view-v2';

        $data['canonical'] = current_page();
        $data['rel_next'] = true;
        $data['rel_prev'] = true;
        $data['IncludeSessionID'] = true;

        $data['assets'] = get_assets('projects/view');
        $this->htw_analytics->body_bottom_code = $this->htw_analytics->get_cc_start_contest_step_2();

        $data['page_title'] = $this->project->projectType()->name.' Design Contests &raquo; '.$this->project->name.' &raquo; Page '.$page_number;
        $data['page_description'] = 'Number of entries: ' . $this->project->numberOfEntries() . '. Contest type: ' . $this->project->projectType()->_html->name . '. Entries page '.$page_number . '. Description: ' . $this->project->_html->public_description;
        set_OG_data($this->project, $data);

        $keywords = $this->db->or_where(array('c1' => $this->project->id, 'c2' => $this->project->id, 'c3' => $this->project->id, 'c4' => $this->project->id, 'c5' => $this->project->id))->limit(20)->get('seo_contest')->result();
        if(count($keywords) < 20)
          $keywords = array_merge($keywords, $this->db->or_where(array('b1' => $this->project->id, 'b2' => $this->project->id, 'b3' => $this->project->id, 'b4' => $this->project->id, 'b5' => $this->project->id))->limit(20 - count($keywords))->get('seo_contest')->result());
        $data['keywords'] = $keywords;
        $data['more_keywords'] = site_url('design-contests/related/'.$this->project->id.'/1');

        if(!$this->project->ended())
        {
          $last_comments = $this->project->commentsSinceLastVisit($this->auth_user);
          $data['last_comments'] = extract_subelements_from_array($last_comments, 'id');

          $numberOfComments = count($last_comments);
          if ($numberOfComments)
          {
            $data['global_message'] = "There are {$numberOfComments} comments since your last visit.";
          }

          // watch the project if viewed
          $this->auth_user->watch($this->project);
        }
        $this->load->view('includes/main', $data);
      }
    }
  }

  public function addOns($id)
  {
    $this->project->read($id);
    redirect( createProjectURL($this->project) );
    return;

    $this->checkDeleted();

    $this->checkType();
    if( $this->auth_user->owns($this->project) )
    {
      $this->load->model('paymentmethod', 'paymentMethod', true);
      $this->load->model('country', 'country', true);
      $this->load->model('province', 'province', true);
      $this->load->model('ledger', 'ledger', true);
      $this->load->model('comment', 'comment', true);

      $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['years'] = payment_years();

      $data['budgetType'] = $this->project->budgetType();
      $data['project'] = $this->project;
      $data['commentObject'] = $this->comment;
      $data['comments'] = $this->project->comments();
      $data['page'] = 'addons';
      $data['content_file'] = 'projects/add-ons';
      $data['view'] = 'projects/view';

      $this->htw_analytics->body_bottom_code = $this->htw_analytics->get_cc_contest_started($this->project);

      $data['assets'] = get_assets('projects/addOns');
      $data['page_title'] = 'Design Contests &raquo; '.$this->project->name.' &raquo; Add-Ons';
      $data['page_description'] = '';
      $this->load->view('includes/main', $data);

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before adding features to it.');
      redirect('users/login');  // checked message and aware of problems
      return;
    }

  }

  public function calculateAddonsPrice($id)
  {
    $this->project->read( $id );

    $this->checkDeleted();

    $this->checkType();
    if( !$this->auth_user->owns($this->project) )
    {
      $data['success'] = false;
    }
    else
    {
      $this->load->model('paymentmethod', 'paymentMethod', true);
      $this->load->model('country', 'country', true);
      $this->load->model('province', 'province', true);
      $this->load->model('ledger', 'ledger', true);

      $balance_credit = Ledger::userBalance($this->auth_user->id);
      if ( $balance_credit <= 0 ) $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.

      $budgetType = $this->project->budgetType();
      $data['features'] = $this->input->post('features');
      $data['extend'] = $this->input->post('extend');
      $data['prizes'] = $this->input->post('prize');

      $amount = 0;
      $tax = 0;
      $subtotalFee = 0;
      $newPrize = 0;
      $prizeFee = 0;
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
            $subtotalFee += $feature['price'];
            $addOns['features'][] = $feature_id;
          }
        }
      }
      if( $data['extend'] )
      {
        $amount += project::$_EXTENSION_FEE;
        $tax += project::$_EXTENSION_FEE * $this->project->taxRate();
        $subtotalFee += project::$_EXTENSION_FEE;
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
        $prizeFee = $newPrize * project::$_TOURNEY_PERCENT;
      }

      $data['addons'] = $addOns;

      $data['amount'] = $amount;
      $data['balance_credit'] = min($balance_credit,$amount);
      $data['tax'] = $tax;
      $data['total'] = max($amount + $tax - $balance_credit, 0);

      $data['subtotalFee'] = $subtotalFee;
      $data['prizeFee'] = $prizeFee;
      $data['newPrize'] = $newPrize;
      $data['custom'] = json_encode($addOns);
      $data['success'] = true;

      $data['paypal_form'] = $this->setupPayPal('features', $data);
    }

    view_json_response($data);
  }

  public function payment($id, $addons = false)
  {
    $this->project->read( $id );

    $this->checkDeleted();

    $this->checkType();
    if( !$this->auth_user->owns($this->project) )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before making a payment for it.');
      redirect('users/login'); // checked message and aware of problems
      return;
    }
    else
    {
      $addOns_exist = $addons;
      $this->load->model('paymentmethod', 'paymentMethod', true);
      $this->load->model('country', 'country', true);
      $this->load->model('province', 'province', true);
      $this->load->model('ledger', 'ledger', true);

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
        $subtotalFee = 0;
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
              $subtotalFee += $feature['price'];
              $addOns['features'][] = $feature_id;
            }
            else
            {
              $free_features[] = $feature_id;
            }
          }
          $this->project->save();
          $this->project->saveFeatures(null, $free_features, dbtime());
        }
        if( $data['extend'] )
        {
          $amount += project::$_EXTENSION_FEE;
          $tax += project::$_EXTENSION_FEE * $this->project->taxRate();
          $subtotalFee += project::$_EXTENSION_FEE;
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
          $prizeFee = $newPrize * project::$_TOURNEY_PERCENT;
        }
        if( $amount > 0 )
        {
          $addOns['amount'] = $amount + $tax;
          $data['amount'] = $amount;
          $data['balance_credit'] = $balance_credit;
          $data['tax'] = $tax;
          $data['subtotalFee'] = $subtotalFee;
          $data['prizeFee'] = $prizeFee;
          $data['newPrize'] = $newPrize;
          $data['custom'] = json_encode($addOns);
          $data['paypal_form'] = $this->setupPayPal('features', $data);
        }
        else
        {
          $this->session->set_usermsg(2, 'Success! Your changes have been applied to your contest.');
          redirect(createProjectURL($this->project));
          return;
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
      $data['years'] = payment_years();

      $data['addOns_exist'] = $addOns_exist;
      $data['balance_credit'] = $balance_credit;
      $data['budgetType'] = $this->project->budgetType();
      $data['paymentMethodObject'] = $this->paymentMethod;
      // #3333 reverted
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

  public function statistics($project_id)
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
   * Processes payments for new contests or contest upgrades. Old, long, convoluted & mission critical: coder beware.
   *
   * @param  integer  $id        Contest ID
   * @param  string   $type      Type of payment method to use.
   * @param  string   $purpose   What is the payment for? Currently supports 'publish' == new contest and 'features' == upgrade/feature purchase
   * @return none
   */
  public function pay($id, $type = "credit card", $purpose = 'publish')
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
    if( $this->auth_user->owns($this->project) || $type == 'paypal')
    {
      $this->load->library('operation');

      $payment_info = null;
      $prizes = false;
      $extended = false;
      $paymentReceived = false;

      $externalFunded = false;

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
          {
            $amount_paid = to_number( $this->paypal_lib->ipn_data['mc_gross'] );

            $this->auth_user->read($this->project->owner()->id);
            $this->paymentMethod = $this->auth_user->paypalPaymentMethod();

            $this->load->model_only('Ledger');
            Ledger::recordFunding($amount_paid, $this->project->owner()->id, $this->paymentMethod->id, null, 'paypal payment');

            $externalFunded = true;
          }
          else
          {
            // paypal validation needs to succeed or else we should stop processing
            return;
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

      $date = dbtime();

      switch( $purpose )
      {
        case 'publish':
        {
          if( !$this->project->published() )
          {
            // Try to pay for a new contest to be published
            $result = $this->operation->startNewDC($this->project, $payment_info);
            if ($result['status'] == true)
            {
              // We have payment
              // Publish the contest
              $paymentReceived = true;
              $this->project->start_date = dbtime();
              $this->project->changeStatus(project::$_STATUS['Open']);
              $this->project->saveFeatures(null, null, $date);
              $this->project->savePrizes(null, $date);
              $paymentConfident = $result['confidence'] | $externalFunded;

              $this->load->model('notification', 'notification', true);
              $this->notification->published($this->project);

              // even if we say that payment is not confident, we will
              // still start the contest (2012/11/14)
              if (!$paymentConfident)
              {
                $this->project->admin_status = Project::$_ADMIN_STATUS['new_contest'] | Project::$_ADMIN_STATUS['not_confident'];
                $this->project->save();

                $paymentConfident = true;
              }

              // additional processing if we're not confident in the
              // payment - do this first so that this message is at the
              // bottom of the stack
              if (!$paymentConfident)
              {
                $this->project->start_date = null;
                $this->project->changeStatus(project::$_STATUS['Moderation']);

                // succeed the 'open' message on moderation
                $logId = $this->project->logClassMessage(Project::$_STATUS['Moderation'])->id;
                SystemLog::setSuccessor($logId, 'SystemProject', $this->project->project_get_project_id(), 4, false, true);

                // More specific contest start message. Not meaningful yet, but if we want
                // A designtourney specific creation message, the type is here already.
                // $this->project->logSetClassSuccessor($logId, project::$_LOG_TYPES['new_project']);

                // also send an email to the user and to admin about the
                // contest being in moderation
                if (ENVIRONMENT == 'production')
                {
                  $this->load->helper('email');

                  $data['user'] = $this->auth_user;
                  $data['subject'] = 'HiretheWorld Contest being held for Payment Verification';
                  $data['view'] = 'emails/contest-moderation';
                  $data['project'] = $this->project;
                  $data['email_type'] = 86;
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
                  $data['email_type'] = 87;
                  sendEmail($data, false);
                }

                // do not tweet this contest: check for !isset
                $noTweet = true;
              }

              $this->session->set_usermsg(2, 'Congratulations on starting a new contest! Be sure to check out some of our <a href="http://hiretheworld.zendesk.com/entries/20646268-running-a-design-contest-step-by-step-guide" target="_blank">best practices</a>!');
            }
          }
          $redirect = createProjectURL($this->project);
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
              $result = $this->operation->addDCFeatures($this->project, $paying_features, $payment_info);
              if ($result['status'] == true)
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
                $result = $this->operation->addDCPrizes($this->project, $prizes, $payment_info);
                if ($result['status'] == true)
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
              $result = $this->operation->extendDC($this->project, $payment_info);
              if ($result['status'] == true)
              {
                // We have payment
                $paymentReceived = true;

                // Store that contest was extended
                $extended = true;
                $this->project->extended = $date;

                // if a project is ended, bring the project up to date
                // with the current time (as close as we can at least)
                if ($this->project->ended())
                {
                  $this->project->length = (int)(((time() - strtotime($this->project->start_date)) / (24 * 60 * 60)) + 1);
                }

                $this->project->length += project::$_EXTENSION_LENGTH;
                $this->project->status = project::$_STATUS['Open'];
              }
            }
          }

          $this->session->set_usermsg(2, 'Your Contest has been upgraded!');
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
        if( !$this->project->has('nda') && !$this->project->has('see') && !isset($noTweet) )
        {
          $this->load->library('bitly');
          $this->load->helper('twitter_helper');
          if ($purpose == 'publish')
          {
            $message = '#contests ' . money($this->project->combinedPrizeAmounts(), true) . ' up for grabs! ' . $this->project->name .' '. $this->bitly->shorten(createProjectURL($this->project)) .' '. $this->project->projectType()->hash_tag;

            tweet('design', $message);
            if( $this->project->has('tp') )
              tweet('main', $message);
          }
          elseif ($purpose == 'features')
          {
            if ($prizes)
            {
              $message = '#contests ' . $this->project->name . ' Upgraded! Now ' . money($this->project->combinedPrizeAmounts(), true). ' in total prizes ' . $this->bitly->shorten(createProjectURL($this->project)) .' '. $this->project->projectType()->hash_tag;
              tweet('design', $message);
              if( $this->project->has('tp') )
                tweet('main', $message);
            }
            elseif ($extended)
            {
              $message = '#contests ' . $this->project->name . ' Extended! '. project::$_EXTENSION_LENGTH . ' more days to win ' . money($this->project->combinedPrizeAmounts(), true) .' '. $this->bitly->shorten(createProjectURL($this->project)) .' '. $this->project->projectType()->hash_tag;
              tweet('design', $message);
              if( $this->project->has('tp') )
                tweet('main', $message);
            }
            else
            {
              $message = '#contests ' . money($this->project->combinedPrizeAmounts(), true) . ' up for grabs! ' . $this->project->name .' '. $this->bitly->shorten(createProjectURL($this->project)) .' '. $this->project->projectType()->hash_tag;
              tweet('design', $message);
              if( $this->project->has('tp') )
                tweet('main', $message);
            }
          }
        }

        //send email if users first contest is about to expire
        if($this->auth_user->numberOfActivities(array('type' => 2))==0)
        {
          $this->load->model(array('Subscription','SystemLog'));
          $this->Subscription->add($this->project->owner_id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_project']), $this->project->id, 1, true, Subscription::generateTrigger($this->project->length-1));
          $this->project->logClassMessage(Project::$_LOG_TYPES['first_project']);
        }

        if( !empty($redirect) )
          redirect( $redirect );
        else
          redirect(createProjectURL($this->project));
        return;
      }
      else
      {
        if ($this->paymentMethod->exists() && ($this->paymentMethod->status != PaymentMethod::$_STATUSES['active']))
        {
          $a = '<a href="' . site_url('/financials/payments/') . '">';
          $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please verify your '.$a.'payment method</a>.');
        }
        elseif (Ledger::$_duplicate_CC)
        {
          $this->session->set_usermsg(4, 'Sorry, we already have this card on file.  If you are sure that this card has never been used on HiretheWorld, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
        }
        else
        {
          $this->session->set_usermsg(4, 'Sorry, there was a problem with the transaction. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
        }

        //Setting failure redirect destinations
        switch ($purpose)
        {
          case 'publish':
            $project_type = $this->project->projectType()->url_name;
            redirect('start-a-design-contest/'.$project_type.'/'.$this->project->id.'/?step=3', true);
            return;

            break;
          case 'features':
            redirect('designtourney/projects/add-ons/'.$this->project->id);
            return;

            break;
        }

      }

    }

  }

  public function refundStart($id)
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
      return;
    }
    else
    {
      redirect('designtourney/projects');
      return;
    }

  }

  public function refundComplete($id)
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

    if( $this->auth_user->isAdministrator() )
    {
      redirect('admin/refunds');
      return;
    }
    else
    {
      redirect('designtourney/projects');
      return;
    }
  }

  public function paid()
  {
    $data['info'] = $_POST;
    $data['view'] = 'projects/paid';
    $this->load->view('includes/main', $data);
  }

  /**
   * admin function to extend a contest by $length days
   *
   * @param int
   * @param int
   */
  public function extend($id, $length = 1)
  {
    if (!($this->auth_user->loggedIn() && $this->auth_user->hasAdmin()))
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect();
      return;
    }

    $this->project->read($id);
    $this->checkDeleted();
    $this->checkType();

    if ($this->project->winnersSelected())
    {
      $this->session->set_usermsg(9, 'This contest may not be extended.');
      redirect($_SERVER['HTTP_REFERER']);
      return;
    }

    $length = ($length < 1) ? 1 : $length;

    // don't use project->changeStatus because we don't want to trigger
    // the side effects in that method
    $this->project->status = Project::$_STATUS['Open'];
    $this->project->length += $length;
    $this->project->save();

    redirect($_SERVER['HTTP_REFERER']);
  }

  /*
    mine:
    get a list of my projects,
    both active and non-active.
   */
  public function mine($user_type = 'client', $tab = 'all')
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before viewing your contests.');
      redirect('users/login');
      return;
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

  public function all($project_type_id = null, $page_number = 1, $status = null)
  {
    // we don't use this any more, but want to 404
    show_404();
    return;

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

  public function watch($project_id)
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log before watching this contest.');
      redirect('users/login');
      return;
    }

    $this->project->read( $project_id );

    $this->checkDeleted();
    $this->checkModeration();

    $this->auth_user->watch($this->project);

    $this->session->set_usermsg(2, 'You are now watching this contest!');
    redirect(createProjectURL($this->project));
  }

  public function addCommentToDesign()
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
    {
      redirect('users/login');
      return;
    }

    $this->load->model('comment', 'comment', true);
    $this->comment->populate( $this->input );
    $this->comment->toDesigns($designer_id, $project_id);

    $this->load->model('notification', 'notification', true);
    if ($designer_id != $this->comment->user_id)
      $this->notification->commentForDesigner($this->entry, $this->comment);
    elseif( $this->project->owner()->id != $this->comment->user_id)
      $this->notification->commentForOwner($this->entry, $this->comment);

    $this->session->set_usermsg(2, 'Your comment has been sent.');
    redirect(createEntryURL($this->entry));
  }

  public function addComment()
  {
    $project_id = $this->input->post('project_id');
    if( !$this->auth_user->loggedIn())
    {
      redirect('users/login');
      return;
    }

    $this->load->model('comment', 'comment', true);

    $this->comment->populate( $this->input );
    $this->project->read($project_id);

    $this->checkDeleted();
    $this->checkModeration();

    $this->comment->toProject($this->project);
    $this->session->set_usermsg(2, 'Your comment has been sent.');
    redirect(createProjectURL($this->project));
  }

  public function addWinnerComment()
  {
    $entry_id = $this->input->post('entry_id');
    $this->load->model('entry', 'entry', true);
    if( !$this->auth_user->loggedIn())
    {
      redirect('users/login');
      return;
    }

    $this->load->model('comment', 'comment', true);

    $this->comment->populate( $this->input );
    $this->entry->read($entry_id);

    if (!$this->entry->project()->exists() or ($this->entry->project()->isDeleted() and !$this->auth_user->isAdministrator()))
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      return;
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

  public function processUpload()
  {
    $this->load->model('entry', 'entry', true);

    $this->entry->read($this->input->post('entry_id'));
    if (!$this->entry->project()->exists() or ($this->entry->project()->isDeleted() and !$this->auth_user->isAdministrator()))
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      return;
    }

    $this->load->helper('path');
    $this->load->model('file');
    $ret = $this->file->upload('file', $this->entry->winner()->id, 'dcwu');

    if ( $ret['success'] )
    {
      $this->load->model('notification', 'notification', true);
      $this->notification->filesUploaded($this->file);

    //send email if the user hasnt confirmed files
      if($this->entry->project()->fileUploaded()==1)
      {
        $this->load->model(array('Subscription','SystemLog'));
        $this->Subscription->add($this->entry->project()->owner_id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['files_uploaded']), $this->entry->project()->id, 1, true, Subscription::generateTrigger(2));
        $this->entry->project()->logClassMessage(Project::$_LOG_TYPES['files_uploaded']);
      }

      $this->session->set_usermsg(2, 'Great! Your file has been uploaded, and the employer has been notified.');
      redirect('designtourney/projects/wrap-up/'.$this->entry->project()->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(4, $this->upload->display_errors('', ''));
      redirect('designtourney/projects/wrap-up/'.$this->entry->project()->id);
      return;
    }

  }

  public function wrapUp($id)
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
        redirect(createProjectURL($this->project));
        return;
      }
      else
      {
        $this->load->model('comment', 'comment', true);
        $this->load->model('rating', 'rating', true);
        $this->load->model('file');
        $data['commentObject'] = $this->comment;

        if( $this->auth_user->owns($this->project) )
          $data['provider_ratings'] = Rating::provider();
        elseif( $this->auth_user->wins($this->project) )
          $data['client_ratings'] = Rating::client();

        $data['site_ratings'] = Rating::site();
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
        $data['IncludeSessionID'] = true;
        $this->load->view('includes/main', $data);
      }
    }
    elseif( $this->auth_user->wins( $this->project ) )
    {
      $this->session->set_usermsg(4, 'You are not required to participate in the wrap up phase. Your prize has already been credited to your account');
      redirect('home');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer or winning designer before continuing to the wrap up.');
      redirect('users/login'); // checked message and aware of problems
      return;
    }

  }

  public function changePrizes($id)
  {
    $this->project->read($id);

    $this->checkDeleted();

    $this->load->model('entry', 'entry', true);
    if( !$this->auth_user->owns($this->project) )
    {
      $this->session->set_usermsg(9, 'Please log in as the employer before modifying your prizes.');
      redirect('users/login');
      return;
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

  public function confirm($id, $prize_rank)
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

      // Move funs from Employer Project account into Client's project account
      $this->load->library('operation');

      if( !$this->projectWinner->requiresRating() )
      {
        $this->projectWinner->logClassMessage(ProjectWinner::$_LOG_TYPES['wrapup_complete_no_feedback'], json_encode(array('contest_id' => $this->project->project_get_project_id())));

        //No feedback is necessary so release the funds from the employer
        $this->operation->payDCWinner($this->projectWinner, false);

        $this->notification->filesConfirmOwner($this->projectWinner);
      }

      // set minimum withdrawal date to the time the employer is happy
      // with the final files
      $this->auth_user->setMinWithdrawableDate();

      // run security checks on this entry
      $this->load->model('security_checks', 'security_checks', true);
      $this->security_checks->run_check(null, $this->projectWinner->entry()->project_get_project_id());
      $this->security_checks->save();

      // only set minimum withdrawable date for the freelancer because
      // we don't want to transfer trust back to the employer
      if ($this->security_checks->is_confident())
      {
        $this->projectWinner->entry()->designer()->setMinWithdrawableDate(null, 0);
      }

      // change the status of the project to complete
      // - this is done in designtourney/tasks/processComplete (not sure
      //   why)
      //$this->project->complete();

      redirect('designtourney/projects/wrap-up/'.$id.'/#prize-'.$prize_rank, true);
      return;
    }
    elseif( $this->project->isConfirmed($prize_rank) )
    {
      $this->session->set_usermsg(4, 'This entry has already been confirmed!');
      redirect('designtourney/projects/wrap-up/'.$id.'/#prize-'.$prize_rank, true);
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the employer before confirming files.');
      redirect('users/login');
      return;
    }

  }

  public function saveRating()
  {
    $this->load->model('projectwinner', 'projectWinner', true);
    $this->projectWinner->read( $this->input->post('project_winner_id') );
    $this->project = $this->projectWinner->project();

    $this->checkDeleted();

    if( $this->auth_user->owns($this->project) or $this->auth_user->wins($this->project) )
    {
      $this->load->model('rating', 'rating', true);

      if( $provider_rating = $this->input->post('provider_rating') )
        $this->projectWinner->rating()->rateFreelancer($provider_rating);
      elseif( $client_rating = $this->input->post('client_rating') )
        $this->projectWinner->rating()->rateEmployer($client_rating);

      if( $site_rating = $this->input->post('site_rating') )
        $this->projectWinner->rating()->rateSite($this->auth_user, $site_rating);

      $this->load->model('comment', 'comment', true);
      if( trim( $this->input->post('comments_for_provider') ) != '' )
      {
        $this->comment->body = trim( $this->input->post('comments_for_provider') );
        $this->comment->date = dbtime();
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toProvider($this->projectWinner);
      }
      elseif( trim( $this->input->post('comments_for_client') ) != '' )
      {
        $this->comment->body = trim( $this->input->post('comments_for_client') );
        $this->comment->date = dbtime();
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toClient($this->projectWinner);
      }
      if( trim( $this->input->post('site_comments') ) != '' )
      {
        $this->comment->clear();
        $this->comment->body = trim( $this->input->post('site_comments') );
        $this->comment->date = dbtime();
        $this->comment->user_id = $this->auth_user->id;
        $this->comment->toSite($this->projectWinner);
      }
      if( $provider_rating )
      {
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
          // release the funds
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

      $this->project->last_rated = dbtime();
      $this->project->save();

      if( $this->auth_user->owns($this->project) )
      {
        redirect('designtourney/projects/congrats/' . $this->project->id );
        return;
      }
      else
      {
        redirect('designtourney/projects/wrap-up/'.$this->project->id.'/#prize-'.$this->projectWinner->prize_rank, true);
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before saving the rating.');
      redirect('users/login');
      return;
    }

  }

  public function congrats($project_id = null)
  {
    $this->project->read($project_id);

    $this->checkDeleted();
    $this->checkType();

    if( $this->auth_user->owns($this->project) )
    {
      $this->load->model('promocode', 'promoCode', true);
      $this->load->helper('email');

      $global_id = $this->project->project_get_project_id();

      $this->promoCode->readByOriginProject($global_id);

      if( !$this->promoCode->exists() )
      {
        $this->promoCode->expiry = dbtime(strtotime('+10 days'));
        $this->promoCode->amount = 10;
        $this->promoCode->type = PromoCode::$_TYPES['percentage'];
        $this->promoCode->randomCode();
        $this->promoCode->description = 'promo code for ending a contest';
        $this->promoCode->project_id = $global_id;
        $this->promoCode->save();

        // Since this the first time we are generating the code
        // send them an email
        $email_data['user'] = $this->project->owner();
        $email_data['recipients'] = $this->project->owner()->email_address;
        $email_data['subject'] = 'Thank you for using HiretheWorld.com';
        $email_data['project'] = $this->project;
        $email_data['promo'] = $this->promoCode;
        $email_data['from']['email_address'] = 'andrew@hiretheworld.com';
        $email_data['from']['name'] = 'Andrew King';
        $email_data['email_type'] = 0;
        sendMassEmail('emails/contest-congrats', $email_data);
      }

      $examples = $this->project->exampleWrapupProjects(3);

      $data['promo'] = $this->promoCode;
      $data['project'] = $this->project;
      $data['examples'] = $examples;

      $data['view'] = 'projects/congrats';
      $data['assets'] = get_assets('projects/congrats');
      $data['page_title'] = 'Congratulations!';
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      redirect('designtourney/projects/wrap-up/'.$this->project->id);
      return;
    }

  }

  // @todo join with the firls controller delete()
  public function removeFile($project_id, $file_id = null)
  {
    $this->project->read($project_id);

    $this->checkDeleted();

    $data = true;
    if( !$this->auth_user->owns($this->project) and is_null($file_id) )
      $data = false;
    elseif( is_numeric($file_id) )
    {
      $this->load->model('file');
      $this->file->read($file_id);
      if( $this->file->exists() and $this->auth_user->owns( $this->file->source()->entry() ) )
      {
        $data = $this->file->delete();
      }
    }
    else
      $data = false;

    view_json_response($data);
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

  /**
  * Only used to redirect to the new
  * funnel
  */
  public function newProject( $id = null )
  {
    $this->project->read( $id );
    if( $this->project->exists() )
    {
      redirect('start-a-design-contest/'.$this->project->projectType()->url_name.'/'.$this->project->id, 'location', 301);
    }
    redirect('start-a-design-contest', 'location', 301);
  }
  private function get_rating_user()
  {
    if($this->auth_user->loggedIn())
      return $this->auth_user->id;
    else
      return $this->session->userdata('original_session_id');
  }

  public function registerView($project_id = null)
  {
    $systemProject = $this->load->model_temp('SystemProject', true);
    $systemProject->read($project_id);
    $project = $systemProject->project_factory();

    $this->load->model_only('project_view');

    if( !empty($project) && $project->exists() )
    {
      $user = $this->get_rating_user();
      Project_View::addView($project_id, $user);

      $views =  Project_View::projectViews($project_id);

      if( count($views) > 0 )
        $data['num_views'] = $views[0]->cnt;
      else
        $data['num_views'] = 0;

      $data['success'] = true;
    }
    else
    {
      $data['success'] = false;
    }

    view_json_response($data);
  }

  public function love($project_id = null, $unlike = false)
  {
    $systemProject = $this->load->model_temp('SystemProject', true);
    $systemProject->read($project_id);
    $project = $systemProject->project_factory();

    $this->load->model('project_love');

    if( !empty($project) && $project->exists() )
    {
      $user = $this->get_rating_user();

      // DEBUGGING user = 0 TO BE REMOVED
      if( empty($user) )
        error_log( json_encode($this->session->all_userdata()) );

      $this->project_love->clear();
      $this->project_love->project_id = $project_id;
      $this->project_love->user = $user;
      $this->project_love->value = $unlike ? -1 : 1;
      $this->project_love->date = dbtime();



      $result = $this->project_love->save();

      $loves =  Project_Love::projectLoves($project_id);

      if( count($loves) > 0 )
        $data['num_loves'] = $loves[0]->cnt;
      else
        $data['num_loves'] = 0;

      $data['success'] = $result;
      $data['unlove'] = $unlike && $result ? 0 : 1;
      $data['project_id'] = $project_id;
    }
    else
    {
      $data['success'] = false;
    }

    view_json_response($data);
  }

  public function exampleSlides($thumbs = false)
  {
    $this->project->read($this->input->post('project_id'));

    if( $this->project->exists() )
    {
      $this->load->model('entry', 'entry', true);
      $data['success'] = true;

      $entries = $this->project->getUniqueEntries();

      foreach($entries as $e)
      {
        $this->entry->load($e);
        if ($thumbs)
        {
          $data['entries'][] = $this->entry->thumbFile();
        }
        else
        {
          $data['entries'][] = $this->entry->file()->link();
        }

      }

    }
    else
    {
      $data['success'] = false;
    }

    view_json_response($data);
  }

  public function exampleContests( $type = 'all', $page_number = 1 )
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

    $projPerPage = 40;

    $config['per_page'] = 1;
    $config['uri_segment'] = 4;
    $config['total_rows'] = ceil($this->project->countExampleProjects($data['filter'])/$projPerPage);
    $config['base_url'] = site_url('graphic-design/examples/'.$type);
    $this->pagination->initialize($config);

    $exampleProjects = $this->project->exampleProjects($data['filter'], $projPerPage, ($page_number-1) * $projPerPage, -1, true, true);
    shuffle($exampleProjects);

    $data['projects'] = $exampleProjects;
    $project_ids = extract_subelements_from_array($data['projects'], 'global_id');

    $this->load->model('project_love');
    $this->load->model_only('project_view');

    $user = $this->get_rating_user();

    $loves = Project_Love::getLove($project_ids, $user);
    $project_love_counts = Project_Love::projectLoves($project_ids);
    $project_view_counts = Project_View::projectViews($project_ids);

    $project_loves = array();
    $project_views = array();
    $user_loves = array();

    foreach($loves as $love)
    {
      $user_loves[$love->project_id] = $love->value;
    }

    foreach($project_love_counts as $love)
    {
      $project_loves[$love->project_id] = $love->cnt;
    }

    foreach($project_view_counts as $view)
    {
      $project_views[$view->project_id] = $view->cnt;
    }

    $data['user_loves'] = $user_loves;
    $data['project_loves'] = $project_loves;
    $data['project_views'] = $project_views;

    $data['rel_next'] = true;
    $data['rel_prev'] = true;

    $data['filters'] = $types;
    $data['page_num']=$page_number;
    $data['projectObject'] = $this->project;
    $data['entryObject'] = $this->entry;
    $data['page'] = 'view';
    $data['view'] = 'projects/examples';
    $data['assets'] = get_assets('projects/exampleContests');
    $data['page_title'] = 'Example Contest Entries';
    $data['page_description'] = 'HiretheWorld’s design gallery shows why we’re #1 in logo design. Compare our results and prices to see for yourself!';
    $data['common_description'] = false;
    set_OG_data('design-gallery', $data);
    $this->load->view('includes/main', $data);
  }

  public function sendNewsletter($target='freelancer', $type = 'email', $emailName = '', $campaignCode = '', $coupon_code = '')
  {
    if( ENVIRONMENT == 'production' )
    {
      redirect('home');
      return;
    }
    else
    {
      $this->load->model('entry', 'entry', true);
      $this->load->model('job', 'job', true);
      $this->load->model('htw_user', 'user', true);
      $this->load->helper('email');

      if($target == 'freelancer') {
        $data['jobs'] = $this->project->newsletterJobs(4);
        $data['view'] = 'emails/newsletters/freelancer-newsletter-april-2012';
        $data['exclude_header'] = true;
      } else {
        // returns the latest 4 open jobs
        $data['jobs'] = $this->job->get(array('status' => 'open', 'private' => 0), null, 4);
        $data['view'] = 'emails/newsletters/coupon-code-november-2012';
        $data['exclude_header'] = true;
        $data['exclude_footer'] = true;
      }

      $data['contests'] = $this->project->exampleProjects(null,2);
      $data['entryObject'] = $this->entry;
      $data['jobObject'] = $this->job;
      $data['newsletter'] = true;
      $data['target'] = $target;
      $data['type'] = $type;


      if ($campaignCode == '') {
        $campaignCode = $target.'_newsletter_'.date('Y_m_d');
      }
      $data['campaignCode'] = $campaignCode;
      $data['coupon_code'] = $coupon_code;

      if ($emailName != '' && $emailName != 'NULL') {
        $data['user']->email_address = $emailName.'@hiretheworld.com';
        $data['subject'] = 'Newsletter';
        sendEmail($data);
      }

      $this->load->view('emails/email', $data);
    }
  }

  /**
  * Function for starting a new design contest
  */
  public function startNewContest( $project_type_name = null, $project_id = null )
  {
    // If we have a project_type_name, then we are
    // looking at the form for a specific design
    // contest. Otherwise, show the first step for
    // choosing the type of contest
    if( !empty($project_type_name) )
    {
      $this->load->model('projecttype', 'pt');
      if( is_numeric($project_type_name) )
      {
        $this->pt->read( $project_type_name );
        if( $this->pt->exists() )
          redirect('start-a-design-contest/'.$this->pt->url_name);
        else
          redirect('start-a-design-contest');
        return;
      }
      else
      {
        $this->pt->read( array('url_name'=>$project_type_name) );

        if( ! $this->pt->exists() )
        {
          redirect('start-a-design-contest');
          return;
        }

      }

      // If there exists a project_id, then we already have
      // a project saved in the database. Let's read it
      if( !empty($project_id) && is_numeric($project_id) )
      {
        $this->project->read( $project_id );
      }

      // Initialize the project features and budget types
      $this->project->initializeProject($this->pt->id);

      // Don't allow other poeple to edit my project
      if( $this->project->exists() && !$this->auth_user->owns($this->project) )
      {
        $this->session->set_usermsg(4, 'You can\'t edit this project');
        redirect();
      }

      $data['project_type_name'] = $this->pt->name;
      $data['project_type_url_name'] = $this->pt->url_name;
      $data['project_type_id'] = $this->pt->id;
      if( !$this->input->get('step') )
      {
        if( $this->project->published() )
        {
          redirect( createProjectURL($this->project) );
          return;
        }
        $this->session->add_event('New Contest Funnel: Step 1b: Organisation Name', array());
        $data['view'] = 'projects/page-one';
        $this->session->set_userdata('user_type_id', 1);
      }
      elseif( $this->input->get('step') == 2 )
      {
        // if we don't have a project, we can't proceed
        // to step two
        if( !$this->project->exists() )
        {
          redirect('start-a-design-contest/'.$this->pt->url_name);
          return;
        }

        // If the contest has ended, don't allow them here
        if( $this->project->ended() )
        {
          redirect( createProjectURL($this->project) );
          return;
        }

        $this->load->model('file');
        $data['fileObj'] = $this->file;
        $data['industries'] = $this->db->where('niche_type', 1)->order_by('niche_name')->get('mkt_metadata_niches')->result();
        $data['sliderQuestions'] = $this->project->questions( false, 'slider' );
        $data['logo_styles'] = $this->getStyles();
        $this->htw_analytics->body_bottom_code = $this->htw_analytics->get_cc_start_contest_step_2();
        $this->session->add_event('New Contest Funnel: Step 2: Design Brief', array());
        $data['view'] = 'projects/page-two';
        if( $this->project->published() )
          $data['editing'] = true;
        else
          $data['editing'] = false;
      }
      elseif( $this->input->get('step') == 3 )
      {
        // if we don't have a project, we can't proceed
        // to step three
        if( !$this->project->exists() )
        {
          redirect('start-a-design-contest/'.$this->pt->url_name);
          return;
        }
        if( $this->project->published() )
        {
          $this->session->set_usermsg(2, 'Your project was successfully updated!');
          redirect( createProjectURL($this->project) );
          return;
        }

        $this->load->model('country');
        $this->load->model('ledger');
        $this->load->model('paymentmethod');
        $this->htw_analytics->body_bottom_code = $this->htw_analytics->get_cc_start_contest_step_3($this->project);
        $this->session->add_event('New Contest Funnel: Step 3: Review and Finalize', array());
        $data['view'] = 'projects/page-three';
        $data['countries'] = prepare_for_dropdown( $this->country->all('object', array('name'=>'ASC')), 'name', 'code', 'Country' );
        $data['exp_months'] = prepare_for_dropdown(paymentMethod::$_MONTHS, null, null, null);
        $data['exp_years'] = payment_years();
        $balance_credit = Ledger::userBalance($this->project->owner()->id);
        if ( $balance_credit <= 0 )
          $balance_credit = 0;
        $data['balance_credit'] = $balance_credit;
        $data['pmObj'] = $this->paymentmethod;
      }

      // If there are information in the session for a design contest
      // and we have a logged in user, let's save those into the database
      if( $this->auth_user->loggedIn() && $this->session->userdata('design-contest-info') )
      {
        $this->project->organization_name = $this->session->userdata('design-contest-info')->organization_name;
        $this->project->project_type_id = $this->pt->id;
        $this->project->owner_id = $this->auth_user->id;
        $this->project->status = project::$_STATUS['Draft'];
        $this->project->saved = dbtime();
        $this->project->save();

        // If this is their first contest ever,
        // then subscribe them to lead nurturing
        if( $this->project->owner()->numberOfContests() == 1 )
        {
          $this->load->model('subscription');
          $this->load->model('systemlog');
          $this->subscription->add($this->project->owner_id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['ceo_checkin']), $this->project->id, 1, true, dbtime( strtotime('+4 minute')));
        }

        if( !empty( $this->session->userdata('design-contest-info')->is_private ) )
        {
          $this->project->saveFeature( $this->project->feature('nda', true)->id, $this->project->featureType('paid')->id );
          $this->project->saveFeature( $this->project->feature('see', true)->id, $this->project->featureType('free')->id );
        }
        $this->session->unset_userdata('design-contest-info');
        if( !empty( $this->project->organization_name) )
        {
          redirect('start-a-design-contest/'.$this->pt->url_name.'/'.$this->project->id.'/?step=2');
          return;
        }
      }
    }

    if( $this->input->get('project_id') )
    {
      $this->project->read( $this->input->get('project_id') );
    }
    $data['project'] = $this->project;
    $data['assets'] = get_assets('projects/startNewContest');
    if( empty($data['view']) ) {
      // We didn't end up displaying any other page, so default
      // to the Choose a Project Type page - the first page in the funnel
      $this->session->add_event('New Contest Funnel: Step 1a: Project Type', array());
      $data['view'] = 'projects/start-new-contest';
    }
    $data['page_description'] = 'Start a new design contest';
    $data['page_title'] = 'Start a new design contest';
    $this->load->view('includes/main', $data);
  }

  /**
  * Save project info into the database as
  * they come in. Used by the new funnel.
  */
  public function saveNewBrief()
  {

    $return = new stdClass();

    // If we have an id coming in through the form
    // then read the project. This could be the case for
    // when we're past step one, or editing an existing
    // project
    if( is_numeric($this->input->post('project_id')) )
      $this->project->read( $this->input->post('project_id') );

    if( $this->project->exists() )
      $this->project->initializeProject($this->project->project_type_id);
    else
      $this->project->initializeProject( $this->input->post('project_type_id') );


    // Don't allow other people to edit my project
    if( $this->project->exists() && !$this->auth_user->owns($this->project) )
    {
      return;
    }

    // If the organization name is any different than what we currently have
    // then let's give this contest a new title
    if( $this->input->post('organization_name') )
    {
      if( $this->project->organization_name != $this->input->post('organization_name')  )
        $this->project->name = str_replace( $this->project->organization_name, $this->input->post('organization_name'), $this->project->name );
    }

    // Save the basic project information first
    $this->project->populate( $this->input->post() );
    if( empty($this->project->owner_id) )
      $this->project->owner_id = $this->auth_user->id;
    if( empty($this->project->status) )
      $this->project->status = project::$_STATUS['Draft'];
    $this->project->saved = dbtime();

    // Is this the first time we're assigning a name to this contest?
    if( empty($this->project->name) )
    {
      $this->load->model('projectType', 'pt');
      $this->pt->read( $this->input->post('project_type_id') );

      $project_name_index = mt_rand( 1, count(project::$_GENERATED_TITLES) );
      $this->project->name = project::$_GENERATED_TITLES[ $project_name_index ];
      $this->project->name = str_replace(array('company_name', 'project_type_name'), array($this->project->organization_name, $this->pt->name), $this->project->name);
    }

    // Deal with step one form submissions
    if( $this->input->post('step') == 1 )
    {
      if( !$this->project->exists() )
        $this->project->save();
      // is this a private contest? if so add the see and nda features
      if( $this->input->post('is_private') )
      {
        $this->project->saveFeature( $this->project->feature('nda', true)->id, $this->project->featureType('paid')->id );
        $this->project->saveFeature( $this->project->feature('see', true)->id, $this->project->featureType('free')->id );
      }
      else
      {
        $this->project->deleteFeature( $this->project->feature('see', true)->id );
        $this->project->deleteFeature( $this->project->feature('nda', true)->id );
      }
    }

    // Deal with second step submissions
    elseif( $this->input->post('step') == 2 )
    {
      // Save the answers
      foreach ($this->project->questions(null, null) as $question)
      {
        if( $answer = $this->input->post('question_'.$question->id) )
        {
          $this->project->saveAnswer( $question->id, $answer );
        }
        else
          $this->project->deleteAnswer( $question->id );
      }

      $org_desc = $this->project->question('organization_description');
      $this->project->public_description = $this->project->getAnswer($org_desc->id);

      // Save the styles
      $this->project->saveStyles( $this->input->post('style_id') );

      // Save the industries
      if( $this->input->post('industries') )
      {
        if( $this->input->post('industries') == 'null' )
          $this->project->deleteIndustries();
        else
          $this->project->saveIndustries($this->input->post('industries'));
      }
    }

    // Deal with third step submission
    elseif( $this->input->post('step') == 3 )
    {
      if( !empty($this->project->budget_type_id) )
      {
        $this->project->initializeProject( $this->project->project_type_id, $this->project->budget_type_id );
        $budgetType = $this->project->budgetType();

        $is_private = ( $this->project->has('see') || $this->project->has('nda') );
        $this->project->length = $budgetType['max_length'];

        // Save all the free features of this package
        $this->project->saveFeatures( null, $budgetType['features'] );

        if( $is_private )
        {
          $this->project->saveFeature( $this->project->feature('nda', true)->id, $this->project->featureType('paid')->id );
          $this->project->saveFeature( $this->project->feature('see', true)->id, $this->project->featureType('free')->id );
        }

        // Save the appropriate prize amount
        $this->project->savePrizes( array( round($budgetType['prize_multiplier'] * $this->project->minimumPrize()) ) );
      }
      else
        $budgetType = false;

      // Promo codes
      if( ($code = $this->input->post('promo_code')) || ($code = $this->input->cookie('coupon')) )
      {
        $this->load->model('promocode', 'promoCode', true);
        $this->promoCode->readByCode($code);
        $this->promoCode->register($this->project->owner(), config_item('sites')->designtourney, $this->project);

        // Expire any coupon cookies
        $this->input->set_cookie( array('name'=>'coupon', 'value'=>null, 'expire'=>0) );
      }
      elseif( $this->project->owner()->promoCode()->exists() )
        $this->project->owner()->promoCode()->register($this->project->owner(), config_item('sites')->designtourney, $this->project);

      // Taxes
      if( $this->input->post('provinceCode') )
        $tax = $this->project->tax( null, $this->input->post('provinceCode') );
      elseif( $this->project->owner()->exists() && $this->project->owner()->address()->exists() )
      {
        $tax = $this->project->tax();
      }
      else
        $tax = 0;

      $this->load->model('ledger');
      $balance_credit = Ledger::userBalance($this->project->owner()->id);
      if ( $balance_credit <= 0 )
        $balance_credit = 0; // if balance_credit is over 0, that means there are credits to be applied.

      $subtotal =  $this->project->combinedPrizeAmounts() + $this->project->adminFee();
      $privacy_fee = $this->project->featuresFee();
      $discount =  $this->project->adjustment();
      $total = $tax +  $subtotal + $discount + $privacy_fee - $balance_credit;
      if( $total < 0 )
        $total = 0;

      if( $budgetType )
      {
        $budgetType = (object) $budgetType;
        $return->package_type = $budgetType->name;
        if( $tax > 0 )
          $return->tax = money( $tax );
        if( $discount < 0 )
          $return->discount = money( $discount );
        $return->subtotal = money( $subtotal, true );
        if( $privacy_fee > 0 )
          $return->privacy = money( $this->project->feature('nda', true)->price, true );
        $return->total = money( $total );
        if( $balance_credit > 0 )
          $return->balance_credit = money( $balance_credit );
      }
    }

    // Generate the code for Design Jury
    if( empty($this->project->code) )
    {
      $this->project->code = mt_rand(100,2000) . mt_rand(100,2000);
      $this->project->hot_or_not_friends = dbtime();
    }
    // Save this son of a gun
    $this->project->save();
    if ($this->project->exists() && $this->project->status('Draft')) {
      $this->project->logMessage(project::$_LOG_TYPES['created_draft_project']);
    }

    // If this is the user's first contest ever, then subscribe them to lead nurturing
    $this->load->model('subscription');
    $this->load->model('systemlog');
    if( $this->project->owner()->numberOfContests() == 1 )
    {
      $this->subscription->readByObjectClass( $this->project->owner_id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['ceo_checkin']) );
      if( !$this->subscription->exists() )
        $this->subscription->add($this->project->owner_id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['ceo_checkin']), $this->project->id, 1, true, dbtime( strtotime('+4 minute')));
    }

    $return->success = true;
    $return->project_id = $this->project->id;
    view_json_response($return);
  }

  /**
  * This function allows editing by redirecting
  * to the second step of the new project funnel
  */
  public function edit( $id )
  {
    $this->project->read( $id );
    if( $this->project->exists() && $this->auth_user->owns( $this->project ) )
    {
      redirect( 'start-a-design-contest/'.$this->project->projectType()->url_name.'/'.$this->project->id.'/?step=2', true);
      return;
    }
    $this->session->set_usermsg(4, 'You cannot edit this project');
    if( $this->project->exists() )
      redirect( createProjectURL( $this->project ) );
    else
      redirect();
  }

  /**
  * Save an incoming file into the database
  * for this file
  */
  public function uploadFile()
  {
    $data['success'] = false;
    if( !empty( $_FILES ) )
    {
      $this->project->read( $this->input->post('project_id') );
      $this->load->model('file');
      foreach($_FILES as $key => $val)
      {
        $ret = $this->file->upload($key, $this->project, 'dcbf');
        if( !$ret['success'] )
          $errors = $ret['message'];
        else
        {
          $data['file'] = $ret['file'];
          $data['success'] = true;
        }

        // we only expect one file to be in the foreach - ever
        break;
      }
    }
    view_json_response($data);
  }

  /**
  * Save initial project info into
  * sessions
  */
  public function saveToSession()
  {
    if( !$this->auth_user->loggedIn() )
    {
      $project = new stdClass();
      $project->organization_name = $this->input->post('organization_name');
      $project->is_private = $this->input->post('is_private');
      $this->session->set_userdata('design-contest-info', $project);
    }
  }

  /**
  * Toggle the privacy of a project
  */
  public function togglePrivacy()
  {
    $data['success'] = false;
    $data['msg'] = '';
    $this->project->read( $this->input->get('project_id') );
    $this->project->initializeProject($this->project->project_type_id);
    if( $this->project->has('nda') || $this->project->has('see') )
    {
      $this->project->deleteFeature( $this->project->feature('see', true)->id );
      $this->project->deleteFeature( $this->project->feature('nda', true)->id );
      $data['success'] = true;
      $data['msg'] = 'Public Project';
    }
    else
    {
      $this->project->saveFeature( $this->project->feature('nda', true)->id, $this->project->featureType('paid')->id );
      $this->project->saveFeature( $this->project->feature('see', true)->id, $this->project->featureType('paid')->id );
      $data['success'] = true;
      $data['msg'] = 'Private Project ( '.money( $this->project->feature('nda', true)->price, true ).' )';
      $data['privacy'] = money( $this->project->feature('nda', true)->price, true );
    }
    view_json_response($data);
  }

  /**
   * get list of designers for a contest in csv format
   *
   * @param int
   */
  public function designerList($project_id)
  {
    if (!$this->auth_user->hasAdmin())
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

    $project_id = (int)$project_id;
    $sql = "
      SELECT user_name, first_name, last_name, email_address FROM users WHERE id IN
        (SELECT DISTINCT designer_id FROM dt_entries WHERE project_id = {$project_id})
    ";

    $data = $this->db->query($sql)->result_array();
    view_csv_response($data, true, "{$project_id}_designer_list.csv");
  }

  /**
  * This function displays the page
  * that designers can use to report
  * copied designs
  */
  public function registerComplaint($project_id)
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(4, 'Log in before registering a complaint');
      redirect('users/login');
      return;
    }
    $this->project->read( $project_id );
    if( !$this->project->exists() )
    {
      redirect('home');
      return;
    }
    $data['assets'] = get_assets('projects/registerComplaint');
    $data['view'] = 'projects/register-complaint';
    $data['page_description'] = 'Register a copyright infringement';
    $data['page_title'] = 'Register a Complaint';
    $data['project_id'] = $project_id;
    $this->load->view('includes/main', $data);
  }

  /**
  * This function saves the complaint
  */
  public function saveComplaint()
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(4, 'Log in before registering a complaint');
      redirect('users/login');
      return;
    }

    $this->project->read( $this->input->post('project_id') );
    if( !$this->project->exists() )
    {
      redirect('home');
      return;
    }
    $this->load->model('entry', 'orig_entry');
    $this->load->model('entry', 'copied_entry');
    $this->copied_entry->read( array('number'=>$this->input->post('copied_entry'), 'project_id'=>$this->project->id) );
    $orig_entry = $this->input->post('orig_entry');
    $orig_entry_url = $this->input->post('orig_entry_url');
    if( !empty($orig_entry) )
      $this->orig_entry->read( array('number'=>$orig_entry, 'project_id'=>$this->project->id) );
    if( (!empty($orig_entry) && !$this->orig_entry->exists()) || (!$this->copied_entry->exists() && empty($orig_entry_url)) )
    {
      $this->session->set_usermsg(4, 'The entry number you specified does not exist');
      redirect('designtourney/projects/registerComplaint/'.$this->project->id);
      return;
    }
    $this->load->model('complaint');
    if( $this->orig_entry->exists() )
      $this->complaint->orig_entry_id = $this->orig_entry->id;
    $this->complaint->copied_entry_id = $this->copied_entry->id;
    if( !empty($orig_entry_url) )
      $this->complaint->orig_entry_url = $orig_entry_url;
    $this->complaint->orig_designer_comment = $this->input->post('comment');
    $this->complaint->orig_comment_date = dbtime();
    $this->complaint->reported_by = $this->auth_user->id;
    $this->complaint->save();

    $this->load->helper('email');
    $em['user'] = $this->auth_user;
    $em['subject'] = 'Your copyright complaint has been received';
    $em['view'] = 'emails/complaint-received';
    $em['email_type'] = 141;
    sendEmail($em);

    $em = array();
    $em['user'] = $this->complaint->copiedEntry()->designer();
    $em['subject'] = 'Your entry has been flagged';
    $em['view'] = 'emails/complaint-against';
    $em['email_type'] = 142;
    $em['complaint'] = $this->complaint;
    sendEmail($em);

    $this->session->set_usermsg(2, 'Your complaint has been logged and will be handled by HiretheWorld');
    redirect( createProjectURL($this->project) );
  }

  /**
  * this function saves the response
  * to a copyright infringment
  * claim
  */
  public function saveComplaintResponse()
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(4, 'Log in before registering a complaint');
      redirect('users/login');
      return;
    }
    $this->load->model('complaint');
    $this->complaint->read( $this->input->post('complaint_id') );
    if( !$this->complaint->exists() )
    {
      redirect('home');
      return;
    }

    $this->complaint->accused_designer_comment = $this->input->post('comment');
    $this->complaint->accused_comment_date = dbtime();
    $this->complaint->save();

    $this->session->set_usermsg(2, 'Thank you for your response. HiretheWorld will review the claim and make a final decision');
    redirect( createProjectURL($this->complaint->copiedEntry()->project()) );
  }

  /**
  * This function displays an existing
  * complaint.
  */
  public function showComplaint( $id )
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(4, 'Log in before viewing this complaint');
      redirect('users/login');
      return;
    }
    $this->load->model('complaint');
    $this->complaint->read( $id );
    if( !$this->complaint->exists() )
    {
      redirect('home');
      return;
    }
    if( !$this->auth_user->canView($this->complaint) )
    {
      $this->load->model('entry');
      $this->entry->read( $this->complaint->orig_entry_id );
      $this->session->set_usermsg(4, 'You are now allowed to view this complaint');
      redirect( createProjectURL($this->entry->project()) );
      return;
    }
    $data['complaint'] = $this->complaint;
    $data['assets'] = get_assets('projects/showComplaint');
    $data['view'] = 'projects/show-complaint';
    $data['page_description'] = 'View a copyright infringement';
    $data['page_title'] = 'Copyright infringement complaint';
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

    $this->paypal_lib->add_field('return', site_url('designtourney/projects/add-ons/'.$this->project->id));
    $this->paypal_lib->add_field('cancel_return', HTW);

    if( $type == 'initial' )
    {
      $this->paypal_lib->add_field('notify_url', site_url('designtourney/projects/pay/'.$this->project->id.'/paypal/publish')); // <-- IPN url

      $this->paypal_lib->add_field('item_name', 'Payment for Design Contest '.$this->project->name);
      $this->paypal_lib->add_field('item_number', 'HTW-DT:'.$this->project->id.'.'.$this->project->name);
      $this->paypal_lib->add_field('amount', number_format($data['amount'], 2));
    }
    elseif( $type == 'features')
    {
      $this->paypal_lib->add_field('notify_url', site_url('designtourney/projects/pay/'.$this->project->id.'/paypal/features')); // <-- IPN url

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
