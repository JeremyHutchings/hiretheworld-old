<?php
/**
 * the home controller
 *
 * Manages homepage and some secondary public visible pages ('contact us', 'careers', ...)
 *
 * @package HTW
 * @subpackage dashboard
 */
class Home extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper('form');
  }

  function index()
  {
    if ( $this->auth_user->loggedIn() )
      redirect( site_url('home/dashboard') );
    else
    {
      // to support the marketing wrapper, if we're logged out, we
      // should go to '/' if we're currently at /home
      if( preg_match('/\/home\/?$/', $this->uri->uri_string) )
      {
        redirect('/');
      }
    }
  }

  function dashboard()
  {
    $this->history->clear();
    $this->history->push('home');
    if ( $this->auth_user->loggedIn() )
    {
      if ( $this->auth_user->isAdministrator() )
      {
        redirect('/admin');
        exit;
      }

      $this->session->unset_userdata('action', null);

      $this->load->model('fr_user', 'fr_user', true);
      $this->load->model('dt_user', 'dt_user', true);
      $this->fr_user->read($this->auth_user->id);
      $this->dt_user->read($this->auth_user->id);
      $this->load->model('notification', 'notification', true);
      $this->load->model('job', 'job', true);
      $this->load->model('project', 'project', true);
      $this->load->model('assignment', 'assignment', true);
      $this->load->model('projectWinner', 'projectWinner', true);

      $data['jobs'] = array();
      $data['applications'] = array();
      $data['contests'] = array();

      $data['now'] = date('Y-m-d H:i:s', now());
      $data['cl_contests'] = $this->project->get(array('status' => array('Open', 'Wrap Up', 'Moderation', 'Draft'), 'owner_id' => $this->auth_user->id, 'deleted' => 0), array('end_date' => 'DESC'), 5);
      $data['pr_contests'] = $this->project->get(array('status' => array('Open', 'Wrap Up'), 'provider_id' => $this->auth_user->id, 'dt_projects.deleted' => 0), array('end_date' => 'DESC'), 5);
      $data['cl_jobs'] = array_merge($this->job->get(array('owner_id' => $this->auth_user->id, 'deleted' => 0, 'status' => 'active'), array( 'last_change_date' => 'DESC' ), 5), $this->job->get(array('owner_id' => $this->auth_user->id, 'deleted' => 0, 'status' => 'draft'), array( 'last_change_date' => 'DESC' ), 5));
      $data['pr_jobs'] = $this->fr_user->jobsApplied( 'hired', 5 );
      $data['pr_applications'] = $this->fr_user->jobsApplied( 'open', 5 );
      $data['htw_user'] = $this->auth_user;
      $data['dt_user'] = $this->dt_user;
      $data['fr_user'] = $this->fr_user;
      $data['contestObject'] = $this->project;
      $data['winnerObject'] = $this->projectWinner;
      $data['notifications'] = $this->notification->forUser( $this->auth_user, 5, true );
      $data['notificationObject'] = $this->notification;
      $data['jobObject'] = $this->job;
      $data['assignmentObject'] = $this->assignment;

      if( !$this->auth_user->hasRole('provider') and !$this->auth_user->hasRole('client') )
        $data['view'] = 'users/home-choose';
      else
      {
        $data['view'] = 'users/home';

        // Offer the user ti release draft job applications if he has any
        if( $this->auth_user->hasCompleted('email') and $this->auth_user->mustSee('release_drafts') and $this->fr_user->exists() )
        {
          $this->load->model('candidate', 'application');
          $list = $this->application->get(array('provider_id' => $this->auth_user->id, 'status' => 'draft'));
          if( count($list) > 0 )
          {
            $data['applications'] = $list;
            $data['applicationObject'] = $this->application;
            $data['view'] = 'freelance/applications/release-drafts';
          }
          else
            $this->auth_user->recordSystemMessageAction('release_drafts', 'close');
          }
        }

      $data['assets'] = get_assets('users/home');
      $data['page_title'] ='My Home';
      $data['page_description'] = '';
      $data['sidebar'] = '';      

      $this->load->view('includes/main', $data);
    }
    else
    {
      // to support the marketing wrapper, if we're logged out, we
      // should go to '/' if we're currently at /home
      if( preg_match('/\/home\/?$/', $this->uri->uri_string) or preg_match('/\/home\/dashboard\/?$/', $this->uri->uri_string) )
      {
        redirect('/');
      }
    }
  }

  function freelance()
  {
    $this->history->clear();
    $this->history->push('home');
    if ( $this->auth_user->loggedIn() )
    {
      if ( $this->auth_user->isAdministrator() )
      {
        redirect('/admin');
        exit;
      }
      if( $this->auth_user->mustSee('complete_subscription') )
      {
        $this->load->model('Category', 'Category', true);
        $data['job_categories'] = $this->Category->all(1, true);
        $data['frequency'] = array('Once a Day', 'Once a Week', 'Once a month');
        $data['view'] = 'users/home-freelance';
        $data['assets'] = get_assets('users/home-freelance');
        $data['page_title'] ='My Home';
        $data['page_description'] = '';
        $data['sidebar'] = '';      

        $this->load->view('includes/main', $data);
      }
      else 
        $this->dashboard();
    }
    else
    {
      // to support the marketing wrapper, if we're logged out, we
      // should go to '/' if we're currently at /home
      if( preg_match('/\/home\/?$/', $this->uri->uri_string) or preg_match('/\/home\/dashboard\/?$/', $this->uri->uri_string) )
      {
        redirect('/');
      }
    }
  }

  function careers()
  {
    $data['view'] = 'home/careers';
    $data['assets'] = get_assets('home/careers');
    $data['page_title'] ='Career Opportunities at Hiretheworld.com';
    $data['page_description'] = '';
    $this->load->view('includes/main', $data);
  }

  function contactUs()
  {
    $data['view'] = 'home/contact-us';
    $data['assets'] = get_assets('home/contactUs');
    $data['page_title'] ='Contact Us';
    $data['page_description'] = 'Contact us through our community or our helpdesk';
    $this->load->view('includes/main', $data);
  }

  function contactUsSubmit()
  {
    $url = "http://hiretheworld.zendesk.com/requests/embedded/create.json";

    $fields = $this->input->post();
    // These fields are the account information for Zendesk
    $fields['data-email-to']="dropbox@hiretheworld.zendesk.com";
    $fields['data-account-id']="68840";
    $fields['data-metric-modules']="Dropbox";

    //url-ify the data for the POST
    $fields_string = '';
    foreach($fields as $key=>$value) { $fields_string .= $key.'='.$value.'&'; }
    rtrim($fields_string, '&');

    //open connection
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, count($fields));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    //execute post
    $result = curl_exec($ch);
    curl_close($ch);

    $status = json_decode($result);
    if (isset($status->error))
    {
      $this->session->set_usermsg(4, 'Sorry, something went wrong and your question has not been submitted. Please try again.');
      redirect('contact-us');
    }
    else
    {
      $this->session->set_usermsg(2, 'Thank you, your question has been submitted and we will get back to you shortly.');
      redirect('contact-us');
    }
  }

  function startContest()
  {
    $data['view'] = 'home/start-contest';
    $data['assets'] = get_assets('home/startContest');
    $data['page_title'] ='Start a creative contest';
    $data['page_description'] = '';
    $this->load->view('includes/main', $data);
  }

}
