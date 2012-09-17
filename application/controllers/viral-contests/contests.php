<?php
/**
 * Contests
 *
 * @uses CI_Controller
 * @package Viral-Contests
 */
class Contests extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->config->setSite('viral_contests');
    $this->load->model('vt_contest', 'contest', true);
    $this->load->model('vt_prize', 'prize', true);
    $this->load->model('country', 'country', true);
    $this->load->helper(array('form'));
    $this->_og_img = 'https://s3.amazonaws.com/htw/static/mens-health.jpg';
  }

  public function index()
  {
    $data['view'] = 'contests/list';
    $data['assets'] = get_assets('contests/index');
    $data['page_title'] = 'Browse Viral Contests';
    $data['page_description'] = '';
    $status = $this->contest->status('available');
    $data['contests'] = $this->contest->get( array('status'=>$status, 'start_date <='=>dbdate()) );
    $data['contestObj'] = $this->contest;
    $data['og_img'] = $this->_og_img;
    $this->load->view('includes/main', $data);
  }

  public function validateIdentifier()
  {
    if ( $this->contest->validIdentifier($this->input->post('identifier'), $this->input->post('contest_id')) )
      $data['response'] = true;
    else
      $data['response'] = false;
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  public function newContest()
  {
    if ( $this->auth_user->loggedIn() )
    {
      $data['view'] = 'contests/new';
      $data['assets'] = get_assets('contests/new');
      $data['page_title'] = 'Start a New Contest';
      $data['page_description'] = '';
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before starting a contest.');
      redirect('users/login');
      return;
    }

  }

  public function create($type)
  {
    if ( $this->auth_user->loggedIn() )
    {
      $data['assets'] = get_assets('contests/create');
      if ( $type == 'video')
      {
        // disable video contests for now
        $this->session->set_usermsg(4, 'Invalid Contest Type');
        redirect('viral-contests/contests/new');
        return;

        $data['type'] = vt_contest::$_CONTEST_TYPES[$type];
        $this->load->model('vt_must_have', 'must_have', true);
        $data['must_haves'] = $this->must_have->get( array('default'=>1) );
        $data['page_title'] = 'Start a New Video Contest';
        $data['page_description'] = '';
        $data['view'] = 'contests/create_video';
        if ( $this->auth_user->hasContest($data['type']) )
        {
          $this->contest->load($this->auth_user->contest($data['type']));
          $this->session->set_usermsg(3, 'Please continue filling out your contest brief.');
        }
      }
      elseif ( $type == 'viral' )
      {
        $data['type'] = vt_contest::$_CONTEST_TYPES[$type];
        $this->load->model('vt_must_have', 'must_have', true);
        $data['must_haves'] = $this->must_have->get( array('default'=>1) );
        $data['page_title'] = 'Start a New Viral Contest';
        $data['page_description'] = '';
        $data['view'] = 'contests/create_viral';
        if ( $this->auth_user->hasContest($data['type']) )
        {
          $this->contest->load($this->auth_user->contest($data['type']));
          $this->session->set_usermsg(3, 'Please continue filling out your contest brief.');
        }
      }
      else
      {
        $this->session->set_usermsg(4, 'Invalid Contest Type');
        redirect('viral-contests/contests/new');
        return;
      }

      $this->load->model('file');
      $data['contestObj'] = $this->contest;
      $data['fileObj'] = $this->file;
      // #3333 reverted
      $data['countries'] = prepare_for_dropdown($this->country->all(), 'name', 'id');
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before starting a contest.');
      redirect('users/login');
      return;
    }

  }

  public function add()
  {
    $config['upload_path'] = './application/tmp/';
    $config['max_size'] = '102400';
    $config['encrypt_name'] = true;
    $config['allowed_types'] = '*';
    $this->load->library('upload', $config);
    $this->load->model('file');
    $this->contest->user_id = $this->auth_user->id;
    $this->contest->enable_pitches = 1;
    $this->contest->populate($this->input);
    $days=
      $this->input->post('dl_period')+
      $this->input->post('ul_period')+
      $this->input->post('tracking_period')+
      $this->input->post('prize_period');
    $this->contest->end_date = dbdate(strtotime($this->input->post('start_date').'+'.$days.'days'));
    $this->contest->save();
    $this->contest->savePrizes($this->input->post('choice_prize'), vt_contest::$_PRIZE_TYPES['choice']);
    $this->contest->savePrizes($this->input->post('early_prize'), vt_contest::$_PRIZE_TYPES['early'], $this->input->post('early_prize_date'));
    $this->contest->savePrizes($this->input->post('viral_prize'), vt_contest::$_PRIZE_TYPES['viral']);
    $this->contest->savePrizes($this->input->post('sharing_prize'), vt_contest::$_PRIZE_TYPES['sharing']);
    $this->contest->saveGeoBonuses($this->input->post('country'), $this->input->post('point_multiplier'));
    $this->contest->saveCriterias($this->input->post('criteria'));
    $this->contest->saveTones($this->input->post('tone_and_manner'));
    // Save file if necessary
    if( !empty( $_FILES ) and !empty($_FILES['logo']['name']) )
    {
      $this->load->model('file');
      $ret = $this->file->upload('logo', $this->contest, 'vcbl');
    }
    unset($_FILES['logo']);
    foreach($_FILES as $key=>$val)
      $ret = $this->file->upload($key, $this->contest, 'vcbf');
    $file_formats = explode(', ', $this->input->post('file_formats'));
    $this->contest->saveFileFormats( $file_formats );
    $this->contest->saveMustHaves( $this->input->post('must_have'), $this->input->post('other_must_have') );
    if ($this->input->post('next'))
    {
      redirect('viral-contests/contests/preview/'.$this->contest->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(2, 'Saved');
      redirect('viral-contests/contests/create/'.$this->contest->contestType());
      return;
    }

  }

  public function preview($id)
  {
    $this->contest->read( $id );
    if( $this->auth_user->owns( $this->contest ) )
    {
      $this->load->model('file');
      $data['contest'] = $this->contest;
      $data['fileObj'] = $this->file;
      $data['view'] = 'contests/brief-preview';
      $data['page_title'] = 'Brief Preview';
      $data['page_description'] = '';
      $data['assets'] = get_assets('contests/brief-preview');
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the contest owner first.');
      redirect('users/login');
      return;
    }

  }

  public function removeFile($file_id)
  {
    if ( $this->auth_user->loggedIn() )
    {
      // only allow ajax removal of file
      if ( isset($_SERVER['HTTP_X_REQUESTED_WITH']) and $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' )
      {
        $this->load->model('file');
        $this->file->read( $file_id );
        $this->contest->read($this->file->source_id);
        if ( $this->auth_user->owns($this->contest) )
        {
          $this->file->delete();
          $data['response'] = true;
          $data['data'] = json_encode($data);
          $this->load->view('ajax-response', $data);
        }
        else
        {
          $this->session->set_usermsg(9, 'You do not have permission to delete this file.');
          redirect('viral-contests/contests/create/viral');
          return;
        }

      }
      else
      {
        $this->session->set_usermsg(9, 'Unable to bring up the requested page.');
        redirect('users/login');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before editing contest files.');
      redirect('users/login');
      return;
    }

  }

  public function payment($id)
  {
    $this->contest->read( $id );
    if ( $this->auth_user->owns( $this->contest ) )
    {
      $this->load->model('paymentmethod', 'paymentMethod', true);
      $this->load->model('payment');
      $this->load->model('country');
      $this->load->model('province');

      $data['paypal_form'] = $this->setupPayPal('initial');
      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['years'] = payment_years();

      $data['paymentMethodObject'] = $this->paymentMethod;
      $data['paymentObject'] = $this->payment;

      $data['countries'] = $this->country->countryDropDownList();
      $data['contest'] = $this->contest;
      $data['view'] = 'contests/payment';
      $data['page_title'] = 'Contest Payment';
      $data['page_description'] = '';
      $data['assets'] = get_assets('contests/payment');
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the contest owner first.');
      redirect('users/login');
      return;
    }

  }

  public function pay($id, $type = "credit card", $purpose = 'publish')
  {
    $this->contest->read($id);
    if( $this->auth_user->owns($this->contest) or $type == "paypal" )
    {
      $paymentMethodExists = false;
      $paymentMethodAdded = false;
      $paymentReceived = false;
      $this->load->model('paymentmethod', 'paymentMethod', true);

      switch( $type )
      {
        case 'credit card':
          // recalculate amount from data (and don't trust the browser)
          $amount = $this->input->post('amount');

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
              redirect('designtourney/contests/payment/'.$this->contest->id);
              return;
            }
            else
            {
              $paymentMethodExists = true;
              $paymentMethodAdded = true;
              $this->load->model('notification', 'notification', true);
              // send out a notification about the new payment method that was added
              $this->notification->newPaymentMethod($this->paymentMethod, 'viral_contests');
            }
          }
          if( $paymentMethodExists and $this->paymentMethod->chargeProfile( $amount ) )
          {
            $paymentReceived = true;
          }
        break;
        case 'paypal':
          $this->load->library('paypal_lib');
          if( $this->paypal_lib->validate_ipn() )
          {
            $amount = $this->paypal_lib->ipn_data['mc_gross'];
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
            $amount = $this->project->amount();
            $paymentReceived = true;
          }
        break;
      }
      if( $paymentReceived )
      {
        $this->load->model('payment', 'payment', true);
        $this->load->model('notification', 'notification', true);

        $this->payment->source_id = $this->contest->id;
        $this->payment->site = config_item('sites')->viral_contests;
        $this->payment->amount = $amount;
        $this->payment->date = dbtime();
        $this->payment->type = payment::$_TYPES['viral contest fee'];
        $this->payment->note = 'Credit transfer to HiretheWorld for viral contest "'.$this->contest->name.'"';
        $this->payment->funded = 1;
        $this->payment->save();
        $date = $this->payment->date;
        $this->payment->clear();

        $this->payment->source_id = $this->paymentMethod->id;
        $this->payment->site = config_item('sites')->viral_contests;
        $this->payment->amount = $amount;
        $this->payment->date = dbtime();
        $this->payment->type = payment::$_TYPES['payment method'];
        $this->payment->funded = 1;
        switch( $purpose )
        {
          case 'publish':
            $this->payment->note = 'Payment to start Viral Contest "'.$this->contest->name.'"';
            if( !$this->contest->is('available') and $this->contest->fullyPaid() )
            {
              $this->contest->start_date = dbtime();
              $this->contest->status = $this->contest->status('paid');
              $this->contest->save( $date );
              $this->session->set_usermsg(2, 'Congratulations on starting a new contest! Your contest will be available in the next 15 minutes!');
            }
            elseif( !$this->contest->fullyPaid() )
              $this->session->set_usermsg(2, 'Partial payment received!');
          break;
        }
        $this->payment->save();

        // Read the systemProject based on the child id and the project type
        // In order to understand this bit, you need to know how the project
        // hierarchy works ( or talk to Samson, because he's awesome ).
        $this->load->model('systemproject', 'systemProject');
        $this->systemProject->read_job( config_item('sites')->viral_contests, $this->contest->id )->savePaymentMethod( $this->paymentMethod );

        $this->notification->paymentReceived($this->payment);

        if( ENVIRONMENT == 'production' )
        {
          $this->load->helper('email');
          $data['user']->email_address = 'payments@hiretheworld.com';
          $data['subject'] = 'WALLA';
          $data['view'] = 'emails/admin/payment-received-admin';
          $data['payment'] = $this->payment;
          sendEmail($data);
        }
        if( $this->contest->fullyPaid() )
        {
          redirect('home');
          return;
        }
        else
        {
          redirect('viral-contests/contests/payment/'.$this->contest->id);
          return;
        }

      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, there was a problem with the transaction. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).');
        redirect('viral-contests/contests/payment/'.$this->contest->id);
        return;
      }

    }

  }

  public function brief($id)
  {
    if ( is_numeric($id) )
    {
      $this->contest->read($id);
      if ( $this->contest->exists() )
      {
        if ( $this->contest->is('available') )
        {
          if( $this->input->get('code') )
          {
            $this->load->model('vt_user', 'user', true);
            $this->user->read( $this->input->get('code') );
            if( !$this->session->userdata('voted_for_vc_'.$this->contest->id.'_'.$this->user->id) )
            {
              $this->session->set_userdata('voted_for_vc_'.$this->contest->id.'_'.$this->user->id, '1');
              $this->contest->saveSharingPoints( $this->user );
            }
          }
          $this->load->model('file');
          $this->load->model('vt_user', 'user', true);
          $data['contest'] = $this->contest;
          $data['fileObj'] = $this->file;
          $data['page'] = 'brief';
          $data['assets'] = get_assets('contests/brief');

          // strip_tags because menshealth has a <br /> in its title
          $data['page_title'] = 'Brief for ' . strip_tags($this->contest->name);
          $data['page_description'] = '';
          $data['view'] = 'contests/brief';
          $data['og_img'] = $this->_og_img;
          $this->load->view('includes/main', $data);
        }
        else
        {
          $this->session->set_usermsg(9, "This contest is currently unavailable.  Please check back soon!");
          redirect();
          return;
        }

      }
      else
      {
        $this->session->set_usermsg(9, "Invalid contest.");
        redirect();
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, "Invalid contest.");
      redirect();
      return;
    }

  }

  public function rankAnalytics()
  {
    $this->contest->read( $this->input->get('id') );
    $start_date = $this->contest->date('ul', 'Y-m-d');
    $time = dbdate(strtotime($this->input->get('start')));
    $stats = array();
    if ( !$this->input->get('source') or $this->input->get('source') == 'total' )
      $source = 'total';
    else
      $source = vt_entry::sourceType($this->input->get('source'));
    while( $time < dbdate(strtotime($this->input->get('end'))) )
    {
      $formatted_date = date('M j, Y', strtotime($time));
      $values['num_of_videos'] = $this->contest->numberOfVideos('approved', $start_date, dbdate(strtotime($time.'+1 day')) );
      $values['num_of_participants'] = $this->contest->numberOfParticipants( $start_date, dbdate(strtotime($time.'+1 day')) );
      $stats[$formatted_date] = $values;
      $time = dbdate(strtotime($time.'+1 day'));
    }
    $data['data'] = json_encode($stats);
    $this->load->view('ajax-response', $data);
  }

  /**
   * Gives the share statistics for the logged in user
   * @return ajax
   */
  public function shareAnalytics()
  {
    $this->contest->read( $this->input->get('id') );

    // if not logged in just send an empty array
    if(!$this->auth_user->loggedIn())
    {
      $data['data'] = json_encode(array());
      $this->load->view('ajax-response', $data);
    }
    else
    {
      if($this->contest->exists())
      {
        $time = dbdate(strtotime($this->input->get('start')));
        $stats = array();
        $prev_total = 0;
        while( $time <= dbdate(strtotime($this->input->get('end'))) )
        {
          $formatted_date = date('M j, Y', strtotime($time));
          $values['total'] = $this->contest->shares( $this->auth_user->id, $time, 'total' ) + $prev_total;
          $values['fb'] = $this->contest->shares( $this->auth_user->id, $time, 'facebook.com' );
          $values['tw'] = $this->contest->shares( $this->auth_user->id, $time, 'twitter.com' );
          $values['lin'] = $this->contest->shares( $this->auth_user->id, $time, 'linkedin.com' );
          $values['rank'] = $this->auth_user->getSharingRank($this->contest, $time);
          $values['max_rank'] = count($this->contest->sharesByDate($time, true));

          $stats[$formatted_date] = $values;
          $time = dbdate(strtotime($time.'+1 day'));
          $prev_total = $values['total'];
        }
        $data['data'] = json_encode($stats);
        $this->load->view('ajax-response', $data);
      }
    }
  }

  public function videoAnalytics()
  {
    $this->contest->read( $this->input->get('id') );
    if($this->contest->exists())
    {
      $this->load->model('vt_entry', 'entry', true);
      $entries = $this->auth_user->videos($this->contest);
      $result = array();

      foreach( $entries as $entry )
      {
        $this->entry->load($entry);
        if($this->entry->is('approved'))
        {
          $time = dbdate(strtotime($this->input->get('start')));
          $start_date = $this->entry->date;
          $stats = array();

          while( $time < dbdate(strtotime($this->input->get('end'))) )
          {
            $formatted_date = date('M j, Y', strtotime($time));
            $values['points'] = $this->entry->points("total", $start_date, dbdate(strtotime($time.'+1 day')), "total");
            $values['rank'] = $this->entry->viralRank(dbdate(strtotime($time.'+1 day')), "total", "total");
            $values['max_rank'] = $this->contest->numberOfVideos('approved');
            $stats[$formatted_date] = $values;
            $time = dbdate(strtotime($time.'+1 day'));
          }
          $result[$this->entry->title] = $stats;
        }
      }

      $data['data'] = json_encode($result);
      $this->load->view('ajax-response', $data);
    }
  }

  public function viewAnalytics()
  {
    $this->contest->read( $this->input->get('id') );
    $time = dbdate(strtotime($this->input->get('start')));
    $start_date = $this->contest->date('ul_period', 'Y-m-d');
    $stats = array();
    if ( !$this->input->get('source') or $this->input->get('source') == 'total' )
      $source = 'total';
    else
      $source = vt_entry::sourceType($this->input->get('source'));
    while( $time < dbdate(strtotime($this->input->get('end'))) )
    {
      $formatted_date = date('M j, Y', strtotime($time));
      $values['total'] = $this->contest->views( 'total', $start_date, dbdate(strtotime($time.'+1 day')) );
      $values['yt'] = $this->contest->views( 'youtube', $start_date, dbdate(strtotime($time.'+1 day')) );
      $values['htw'] = $this->contest->views( 'hiretheworld', $start_date, dbdate(strtotime($time.'+1 day')) );
      $values['other'] = $this->contest->views( 'other', $start_date, dbdate(strtotime($time.'+1 day')) );
      $stats[$formatted_date] = $values;
      $time = dbdate(strtotime($time.'+1 day'));
    }
    $data['data'] = json_encode($stats);
    $this->load->view('ajax-response', $data);
  }

  public function entries($id, $page = 1, $bad_identifier = false)
  {
    if ( $bad_identifier )
    {
      $this->session->set_usermsg(9, 'The video you\'re trying to access does not exist.');
      redirect('viral-contests/contests/entries/'.$id);
      return;
    }

    if ( is_numeric($id) )
    {
      $this->contest->read($id);
      if ( $this->contest->exists() )
      {
        if ( $this->contest->is('available') )
        {
          $this->load->model('vt_entry', 'entry', true);
          if ( $this->input->get('code') )
          {
            $this->load->model('vt_user', 'user', true);
            $this->user->read( $this->input->get('code') );
            if ( !$this->session->userdata( 'voted_for_vc_'.$this->contest->id.'_'.$this->user->id ) )
            {
              $this->session->set_userdata( 'voted_for_vc_'.$this->contest->id.'_'.$this->user->id, 1);
              $this->contest->saveSharingPoints( $this->user );
            }
          }
          if ( $this->input->get('share') and $this->input->get('video') )
          {
            $this->entry->readByIdentifier( $this->input->get('video') );
            if( $this->entry->exists() )
            {
              $source = vt_entry::sourceType( $this->input->get('share') );
              $url = $this->entry->buildUrl( $this->input->get('share') );
              $url = $this->db->where( 'url', $url )->get('vt_entries_urls')->row();
              if ( isset( $source->action ) )
                call_user_func_array( array($this->entry, $source->action), array($source, $url) );
            }
            else
            {
              redirect('viral-contests/contests/entries/'.$id.'/no');
              return;
            }

          }
          $this->load->library('pagination');
          $config['base_url'] = site_url('viral-contests/contests/getEntryList/'.$this->contest->id);
          $config['total_rows'] = ceil( $this->contest->numberOfVideos('approved') / 10 );
          $config['per_page'] = 1;
          $config['num_links'] = 1;
          $this->pagination->initialize($config);
          $this->load->model('vt_user', 'user', true);
          $this->load->model('vt_sort', 'sort', true);
          $data['contest'] = $this->contest;
          $data['entries'] = $this->contest->videos('approved', 0, 10);
          $data['entryObject'] = $this->entry;
          $data['sortObject'] = $this->sort;
          $data['page'] = 'entries';
          $data['assets'] = get_assets('contests/entries');
          $data['page_title'] = 'Video Entries for '.$this->contest->name;
          $data['page_description'] = '';
          $data['view'] = 'contests/entries';
          $data['og_img'] = $this->_og_img;
          $this->load->view('includes/main', $data);
        }
        else
        {
          $this->session->set_usermsg(9, 'This contest is currently unavailable. Please check back soon!');
          redirect();
          return;
        }

      }
      else
      {
        $this->session->set_usermsg(9, 'Invalid contest.');
        redirect();
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Invalid contest.');
      redirect();
      return;
    }

  }

  public function getEntryList($id, $page)
  {
    $this->contest->read($id);
    if ( $this->contest->is('available') )
    {
      $this->load->model('vt_entry', 'entry', true);
      $this->load->library('pagination');
      $config['base_url'] = site_url('viral-contests/contests/getEntryList/'.$this->contest->id);
      $config['total_rows'] = ceil( $this->contest->numberOfVideos('approved') / 10 );
      $config['cur_page'] = $page;
      $config['num_links'] = 1;
      $config['per_page'] = 1;
      $start = ($page - 1) * 10;
      $count = 10;
      $this->pagination->initialize($config);
      $data['entries'] = $this->contest->videos('approved', $start, $count);
      $data['entryObject'] = $this->entry;
      $this->load->view('contests/entry-list', $data);
    }
  }

  public function join($id)
  {
    if ( $this->auth_user->loggedIn() )
    {
      $this->contest->read($id);
      if ( $this->contest->is('available') )
      {
        if ( $this->contest->allowJoin() )
        {
          $this->auth_user->joinContest($this->contest);
          $this->auth_user->addInterest();
          $this->session->set_usermsg(2, 'Success. You are now part of this contest.');
          redirect('viral-contests/contests/brief/'.$id.'/');
          return;
        }
        else
        {
          $this->session->set_usermsg(9, 'This contest is no longer accepting entries.');
          redirect('home');
          return;
        }

      }
      else
      {
        $this->session->set_usermsg(9, 'This contest is still a draft.  Please check back later!');
        redirect('home');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, "Please log in before joining the contest");
      redirect('users/login');
      return;
    }

  }

  public function submitPitch($id)
  {
    if ( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before submitting your pitch.');
      redirect('users/login/');
      return;
    }

    $this->contest->read($id);
    if ( $this->auth_user->owns( $this->contest ) )
    {
      $this->session->set_usermsg(9, 'You can\'t submit pitches to your own contest!');
      redirect('viral-contests/contests/brief/'.$id);
      return;
    }

    if ( !$this->contest->is('available') )
    {
      $this->session->set_usermsg(9, 'This contest is currently unavailable.  Please check back soon!');
      redirect();
      return;
    }

    if ( $this->contest->allowPitches() and $this->auth_user->hasJoined($this->contest) and ($this->auth_user->hasCompleted('contact') and $this->auth_user->hasCompleted('email')) )
    {
      $this->load->model('category', 'category', true);
      $this->load->model('videospec', 'spec', true);
      $data['contest'] = $this->contest;
      $data['spec_categories'] = $this->category->get( array('type'=>category::$_TYPES['video_spec']) );
      $data['categoryObject'] = $this->category;
      $data['specObject'] = $this->spec;
      $data['page'] = 'entries';
      $data['assets'] = get_assets('contests/submitPitch');
      $data['page_title'] = 'Submit a Pitch for '.$this->contest->name;
      $data['page_description'] = '';
      $data['view'] = 'contests/pitch-form';
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    else
    {
      if ( !$this->auth_user->hasCompleted('contact') )
      {
        $this->session->set_usermsg(9, 'Please fill out your personal information before submitting your pitch.');
        redirect('settings');
        return;
      }
      elseif ( !$this->auth_user->hasCompleted('email') )
      {
        $this->session->set_usermsg(9, 'Please confirm your email before submitting your pitch.');
        redirect('home');
        return;
      }
      else
      {
        $this->session->set_usermsg(9, 'Please join this contest before submitting your pitch.');
        redirect('viral-contests/contests/brief/'.$id.'/');
        return;
      }

    }

  }

  public function uploadEntry($id)
  {
    if ( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before uploading your entry.');
      redirect('users/login/');
      return;
    }

    $this->contest->read($id);
    if ( $this->auth_user->owns( $this->contest ) )
    {
      $this->session->set_usermsg(9, 'You can\'t submit entries to your own contest!');
      redirect('viral-contests/contests/brief/'.$id);
      return;
    }

    if ( !$this->contest->is('available') )
    {
      $this->session->set_usermsg(9, 'This contest is still a draft.  Please check back later!');
      redirect();
      return;
    }

    if ( !$this->contest->allowEntries() )
    {
      $this->session->set_usermsg(9, 'The contest is not in its upload period.');
      redirect('viral-contests/contests/brief/'.$id);
      return;
    }

    if ( $this->auth_user->hasJoined( $this->contest ) and ($this->auth_user->hasCompleted('contact') and $this->auth_user->hasCompleted('email')) )
    {
      $this->contest->read($id);
      $this->load->model('category', 'category', true);
      $this->load->model('vt_genre', 'genre', true);
      $this->load->model('vt_rating', 'rating', true);
      $data['genres'] = prepare_for_dropdown( $this->genre->all(), 'name', 'id' );
      $data['ratings'] = prepare_for_dropdown( $this->rating->all(), 'rating', 'id' );
      $data['contest'] = $this->contest;
      $data['page'] = 'entries';
      $data['assets'] = get_assets('contests/uploadEntry');
      $data['page_title'] = 'Upload a Video for '.$this->contest->name;
      $data['page_description'] = '';
      $data['view'] = 'contests/video-form';
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    else
    {
     if ( !$this->auth_user->hasCompleted('contact') )
      {
        $this->session->set_usermsg(9, 'Please fill out your personal information before submitting your pitch.');
        $this->history->push();
        redirect('settings');
        return;
      }
      elseif ( !$this->auth_user->hasCompleted('email') )
      {
        $this->session->set_usermsg(9, 'Please confirm your email before submitting your pitch.');
        redirect('home');
        return;
      }
      else
      {
        $this->session->set_usermsg(9, 'Please join this contest before submitting your pitch.');
        redirect('viral-contests/contests/brief/'.$id);
        return;
      }

    }

  }

  public function processPitch()
  {
    $this->contest->read($this->input->post('contest_id'));
    if ( $this->auth_user->hasJoined($this->contest) )
    {
      $config['upload_path'] = './application/tmp/';
      $config['allowed_types'] = '*';
      $config['max_size'] = '4096';
      $config['encrypt_name'] = true;

      $this->load->library('upload');
      $this->upload->initialize($config) ;
      $upload_errors = false;
      $file_data = array();

      $this->load->model('pitch', 'pitch', true);
      $this->load->model('file');
      $this->pitch->populate($this->input);
      $this->pitch->status = $this->pitch->statusId('queued');
      $this->pitch->submit_date = dbtime(strtotime('now'));
      $this->pitch->user_id = $this->auth_user->id;
      $this->pitch->save();
      $this->load->model('notification', 'notification', true);
      $this->notification->pitchSubmitted($this->pitch);

      $video_specs = array();
      if( $specs = $this->input->post('specs') )
      {
        foreach( $specs as $spec )
          $video_specs[]->id = $spec;
      }
      $ret = $this->file->upload('file', $this->pitch, 'vcpf');
      $this->pitch->saveSpecs($video_specs);

      $this->session->set_usermsg(2, 'Your pitch was successfully submitted!');
      redirect('viral-contests/contests/entries/'.$this->contest->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before uploading your pitch.');
      redirect('users/login/');
      return;
    }

  }

  public function approvePitches($id)
  {
    $this->contest->read($id);
    if ($this->auth_user->owns($this->contest) and ($this->auth_user->hasCompleted('contact') and $this->auth_user->hasCompleted('email')))
    {
      $data['page'] = 'approve-pitches';
      $this->load->model('pitch', 'pitch', true);
      $data['contest'] = $this->contest;
      $data['pitches'] = $this->contest->pitches();
      $data['pitchObject'] = $this->pitch;
      $data['assets'] = get_assets('contests/approvePitches');
      $data['page_title'] = 'Queued Pitches for '.$this->contest->name;
      $data['page_description'] = '';
      $data['view'] = 'contests/approve-pitches';
            $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    elseif ( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before approving pitches.');
      redirect('users/login/');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please fill out your contact information before approving pitches.');
      redirect('settings');
      return;
    }

  }

  public function processReply()
  {
    $this->load->model('pitch', 'pitch', true);
    $this->pitch->read( $this->input->post('id') );
    if ($this->auth_user->owns($this->pitch->contest()))
    {
      $this->pitch->populate($this->input);
      $this->pitch->status = $this->pitch->statusId('processed');
      $this->pitch->save();
      $this->load->model('notification', 'notification', true);
      $this->notification->pitchReplied($this->pitch);
      $data['response'] = true;
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before replying to the pitch.');
      redirect('users/login/');
      return;
    }

  }

  public function approveVideos($id)
  {
    $this->contest->read($id);
    if ( $this->auth_user->owns($this->contest) and ($this->auth_user->hasCompleted('contact') and $this->auth_user->hasCompleted('email')) )
    {
      $data['page'] = 'approve-videos';
      $this->load->model('vt_entry', 'entry', true);
      $data['contest'] = $this->contest;
      $data['entries'] = $this->contest->videos();
      $data['entryObject'] = $this->entry;
      $data['assets'] = get_assets('contests/approveVideos');
      $data['page_title'] = 'Queued Videos for '.$this->contest->name;
      $data['page_description'] = '';
      $data['view'] = 'contests/approve-videos';
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    elseif ( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before approving your videos.');
      redirect('users/login/');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please fill out your contact information before approving your videos.');
      redirect('settings');
      return;
    }

  }

  public function leaderboards($id)
  {
    $this->contest->read($id);
    if ( !$this->contest->is('available') )
    {
      $this->session->set_usermsg(9, 'This contest is still a draft.  Please check back later!');
      redirect();
      return;
    }

    $data['page'] = 'leaderboards';
    $this->load->model('vt_user', 'user', true);
    $this->load->model('vt_prize', 'prize', true);
    $this->load->model('vt_entry', 'entry', true);
    $data['contest'] = $this->contest;
    $data['contestShares'] = $this->contest->sharesByDate(dbdate(), true);
    $data['min_share_date'] = $this->contest->getMinimumShareDate();
    $data['entries'] = $this->contest->videos('approved');
    $data['entryObject'] = $this->entry;

    $entryArray = array();
    foreach($data['entries'] as $entry)
    {
      $this->entry->load($entry);
      $entryArray[$this->entry->points('total', $this->contest->date('ul'), date('F j, Y'), "total")] = $entry;
    }
    krsort($entryArray);

    $data['sorted_entries'] = $entryArray;
    $data['assets'] = get_assets('contests/leaderboards');
    $data['page_title'] = 'Leaderboards for '.$this->contest->name;
    $data['page_description'] = '';
    $data['view'] = 'contests/leaderboards';
    $data['og_img'] = $this->_og_img;
    $this->load->view('includes/main', $data);
  }

  public function myPitches($id)
  {
    $this->contest->read($id);
    if ( !$this->contest->is('available') )
    {
      $this->session->set_usermsg(9, 'This contest is still a draft.  Please check back later!');
      redirect();
      return;
    }

    if ( $this->auth_user->owns( $this->contest ) )
    {
      $this->session->set_usermsg(9, 'Approve your videos here.');
      redirect('viral-contests/contests/approve-videos/'.$id);
      return;
    }

    if ( $this->auth_user->loggedIn() )
    {
      $data['page'] = 'my-pitches';
      $this->load->model('vt_user', 'user', true);
      $this->load->model('vt_entry', 'entry', true);
      $this->load->model('pitch', 'pitch', true);
      $data['contest'] = $this->contest;
      $data['pitches'] = $this->auth_user->pitches($this->contest);
      $data['pitchObject'] = $this->pitch;
      $data['entries'] = $this->auth_user->videos($this->contest);
      $data['entryObject'] = $this->entry;
      $data['view_sources'] = prepare_for_dropdown( vt_entry::children('view'), 'source', 'id', 'Total', 'total');
      $data['social_sources'] = prepare_for_dropdown( vt_entry::children('social'), 'source', 'id', 'Total', 'total');
      $data['feedback_sources'] = prepare_for_dropdown( vt_entry::children('feedback'), 'source', 'id', 'Total', 'total');
      $data['assets'] = get_assets('contests/myPitches');
      $data['page_title'] = 'My Entries for '.$this->contest->name;
      $data['page_description'] = '';
      $data['view'] = 'contests/my-pitches-page';
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before viewing your pitches.');
      redirect('users/login/');
      return;
    }

  }

  public function withdrawPitch()
  {
    $this->load->model('pitch', 'pitch', true);
    $this->pitch->read( $this->input->post('id') );
    if ($this->auth_user->hasJoined( $this->pitch->contest() ))
    {
      $this->pitch->populate($this->input);
      $this->pitch->status = $this->pitch->statusId('withdrawn');
      $this->pitch->save();
      redirect($this->input->post('url'));
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before withdrawing your pitch.');
      redirect('users/login/');
      return;
    }

  }

  public function withdrawEntry()
  {
    $this->load->model('vt_entry', 'entry', true);
    $this->entry->read( $this->input->post('id') );
    if ( $this->auth_user->hasJoined( $this->entry->contest() ) )
    {
      $this->entry->populate($this->input);
      $this->entry->status = vt_entry::$_STATUS[3]['id'];
      $this->entry->save();
      redirect($this->input->post('url'));
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before withdrawing your entry.');
      redirect('users/login/');
      return;
    }

  }

  public function clientAnalytics($id)
  {
    $this->contest->read($id);
    if ($this->auth_user->owns($this->contest) and ($this->auth_user->hasCompleted('contact') and $this->auth_user->hasCompleted('email')))
    {
      $data['page'] = 'client-analytics';
      $this->load->model('vt_entry', 'entry', true);
      $data['contest'] = $this->contest;
      $data['entries'] = $this->contest->videos('approved');
      $data['entryObject'] = $this->entry;
      $data['assets'] = get_assets('contests/clientAnalytics');
      $data['page_title'] = 'Analytics for '.$this->contest->name;
      $data['page_description'] = '';
      $data['view'] = 'contests/client-analytics';
      $data['today'] = dbtime(strtotime('Today Midnight'));
      $data['og_img'] = $this->_og_img;
      $this->load->view('includes/main', $data);
    }
    elseif ( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before viewing the contest analytics.');
      redirect('users/login/');
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please fill out your contact information before viewing the contest analytics.');
      redirect('settings');
      return;
    }

  }

  private function setupPayPal($type, $data = null)
  {
    $this->load->library('paypal_lib');
    if( ENVIRONMENT == 'production' )
      $this->paypal_lib->add_field('business', 'paypal@designtourney.com');
    else
      $this->paypal_lib->add_field('business', 'arash@designtourney.com');
    $this->paypal_lib->add_field('return', site_url('viral-contests/brief/'.url_title($this->contest->name).'/'.$this->contest->id) );
    $this->paypal_lib->add_field('cancel_return', site_url('viral-contests/contests/payment/'.$this->contest->id));
    if( $type == 'initial' )
    {
      $this->paypal_lib->add_field('notify_url', site_url('viral-contests/contests/pay/'.$this->contest->id.'/paypal/publish'));// <-- IPN url
      $this->paypal_lib->add_field('custom', '1234567890');// <-- Verify return

      $this->paypal_lib->add_field('item_name', 'Payment for Viral Contest '.$this->contest->name);
      $this->paypal_lib->add_field('item_number', 'HTW-VT:'.$this->contest->id.'.'.$this->contest->name);
      $this->paypal_lib->add_field('amount', number_format($this->contest->cost()->remaining, 2));
    }
    elseif( $type == 'features')
    {
      $this->paypal_lib->add_field('notify_url', site_url('designtourney/projects/pay/'.$this->project->id.'/paypal/features'));// <-- IPN url
      $this->paypal_lib->add_field('custom', $data['addOns']);// <-- Verify return

      $this->paypal_lib->add_field('item_name', 'Payment to Add features or extend '.$this->project->name);
      $this->paypal_lib->add_field('item_number', 'HTW-DT:'.$this->project->id.'.'.$this->project->name.'.features-added');
      $this->paypal_lib->add_field('amount', number_format($data['amount'] + $data['tax'], 2));
    }
    $this->paypal_lib->add_field('noshipping', '1');
    $this->paypal_lib->add_field('nonote', '1');

    return $this->paypal_lib->paypal_form();
  }

}
