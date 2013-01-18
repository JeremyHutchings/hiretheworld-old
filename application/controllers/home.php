<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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
    if ($this->auth_user->loggedIn())
    {
      if($this->auth_user->show_getting_started)
        redirect(site_url('getting-started'));
      else
        redirect(site_url('home/dashboard'));
      return;
    }
    else
    {
      // to support the marketing wrapper, if we're logged out, we
      // should go to '/' if we're currently at /home
      if( preg_match('/\/home\/?$/', $this->uri->uri_string) )
      {
        redirect();
        return;
      }

    }

  }

  function dashboard()
  {
    $this->history->clear();
    $this->history->push('home');
    if ( $this->auth_user->loggedIn() )
    {
      if( $this->auth_user->isAdministrator() )
      {
        redirect('/admin');
        return;
      }

      if( $this->session->userdata('start-designer-funnel') )
      {
        $this->session->unset_userdata('start-designer-funnel');
        redirect('set-profile');
        return;
      }

      $this->session->unset_userdata('action', null);

      $this->load->model('fr_user', 'fr_user', true);
      $this->load->model('dt_user', 'dt_user', true);
      $this->load->model('designerfunnel', 'guy', true);
      $this->fr_user->read($this->auth_user->id);
      $this->dt_user->read($this->auth_user->id);
      $this->guy->read($this->auth_user->id);
      $this->load->model('notification', 'notification', true);
      $this->load->model('job', 'job', true);
      $this->load->model('project', 'project', true);
      $this->load->model('assignment', 'assignment', true);
      $this->load->model('projectWinner', 'projectWinner', true);
      $this->load->model_only('Ledger');
      $this->load->model('ad', 'ad', true);

      $data['jobs'] = array();
      $data['applications'] = array();
      $data['contests'] = array();

      $data['now'] = dbtime(now());

      // Contests
      $data['cl_contests'] = $this->project->get(array('status' => array('Open', 'Wrap Up', 'Moderation', 'Draft'), 'owner_id' => $this->auth_user->id, 'deleted' => 0), array('end_date' => 'DESC'), 5);

      $data['pr_contests'] = $this->project->get(array('status' => array('Open', 'Wrap Up'), 'provider_id' => $this->auth_user->id, 'dt_projects.deleted' => 0), array('end_date' => 'DESC'), 5);

      // Jobs
      $data['cl_jobs'] = array_merge(
        $this->job->get(array('owner_id' => $this->auth_user->id, 'deleted' => 0, 'status' => 'active'), array( 'last_change_date' => 'DESC' ), 5),
        $this->job->get(array('owner_id' => $this->auth_user->id, 'deleted' => 0, 'status' => 'draft'), array( 'last_change_date' => 'DESC' ), 5));

      $data['pr_jobs'] = $this->fr_user->jobsApplied( 'hired', 5 );
      $data['pr_applications'] = $this->fr_user->jobsApplied( 'open', 5 );
      $data['announcements'] = $this->ad->get($this->auth_user);
      $data['ad_location'] = Ad::$_LOCATION['dashboard'];

      $data['htw_user'] = $this->auth_user;
      $data['dt_user'] = $this->dt_user;
      $data['fr_user'] = $this->fr_user;
      $data['guy'] = $this->guy;
      $data['contestObject'] = $this->project;
      $data['winnerObject'] = $this->projectWinner;
      $data['notifications'] = $this->notification->forUser( $this->auth_user, 5, true );
      $data['notificationObject'] = $this->notification;
      $data['jobObject'] = $this->job;
      $data['assignmentObject'] = $this->assignment;

      $data['view'] = 'users/home';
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
        redirect();
        return;
      }

    }

  }

  protected function showFreelanceSubscription()
  {
    $this->load->model('category', 'category', true);
    $this->category->readByName('Graphic Design');
    $skills = $this->db->select('skills_and_subcategories.skill_url, skills_and_subcategories.name, (select count(*) from users_skills where skill_id = skills_and_subcategories.id) as skill_weight')->where('category_id', $this->category->id)->group_by('skills_and_subcategories.id')->order_by('skills_and_subcategories.display_order, skills_and_subcategories.name')->get('skills_and_subcategories')->result();
    $data['view'] = 'users/home-choose';
    $data['assets'] = get_assets('users/home-choose');
    $data['split_point'] = ceil(sizeof($skills) / 3);  //The amount of skills in each column.
    $data['skills'] = array("Graphic Design" => $skills);

    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;

    $data['page_title'] ='My Home';
    $data['page_description'] = '';
    $data['sidebar'] = '';

    $this->load->view('includes/main', $data);
  }

  public function expPage($jobid = null, $application_id = null)
  {
    $data['view'] = '/users/expectations-page';
    $data['assets'] = get_assets('users/expectations-page');
    $data['job_id'] = '';
    $data['application_id'] = '';

    if (!empty($jobid))
    {
      $data['job_id'] = $jobid;
    }

    if (!empty($application_id))
    {
      $data['application_id'] = $application_id;
    }

    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;

    $data['page_title'] ='Expectations of HireTheWorld';
    $data['page_description'] = '';
    $data['sidebar'] = '';

    $this->load->view('includes/main', $data);
  }

  public function freelance()
  {
    $this->history->clear();
    $this->history->push('home');
    if ( $this->auth_user->loggedIn() )
    {
      if ( $this->auth_user->isAdministrator() )
      {
        redirect('/admin');
        return;
      }

      if( $this->auth_user->mustSee('complete_subscription') )
        $this->showFreelanceSubscription();
      else
        $this->dashboard();
    }
    else
    {
      // to support the marketing wrapper, if we're logged out, we
      // should go to '/' if we're currently at /home
      if( preg_match('/\/home\/?$/', $this->uri->uri_string) or preg_match('/\/home\/dashboard\/?$/', $this->uri->uri_string) )
      {
        redirect();
        return;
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
    // Not using captcha for now
    //$this->load->library('recaptcha');
    //$this->lang->load('recaptcha');
    //// If we're on production use the secure connection
    //$data['captcha'] = $this->recaptcha->get_html('en', $this->input->server('HTTPS'));

    $data['view'] = 'home/contact-us';
    $data['assets'] = get_assets('home/contactUs');
    $data['page_title'] ='Contact Us';
    $data['page_description'] = 'Contact us through our community or our helpdesk';

    $interested = preg_split('/,\s*/', 'Question, Idea, Problem, Praise');
    $interested = array_combine($interested, $interested);
    $data['interested'] = prepare_for_dropdown($interested, null, null, null, null);

    $this->load->view('includes/main', $data);
  }

  function contactUsSubmit()
  {
    // don't need to support captcha for now
    //$this->load->library('form_validation');
    //if (!$this->auth_user->loggedIn())
    //{
    //  $this->form_validation->set_rules('recaptcha_response_field', 'lang:recaptcha_field_name', 'required|check_captcha');
    //  $this->input->post();
    //
    //  if ($this->form_validation->run() == FALSE)
    //  {
    //    $this->session->set_usermsg(4, 'reCaptcha entered incorrectly, please try again.');
    //    redirect('contact-us');
    //    return;
    //  }
    //
    //}

    // require 'js_active' to be set to help prevent automated spam
    if (!$this->input->post('js_active'))
    {
      $this->session->set_usermsg(4, 'Please enable javascript in your browser.');
      redirect('contact-us');
      return;
    }

    if( !empty($_FILES) && !empty($_FILES['attachment']['name']) )
    {
      $folder = md5( uniqid() );
      mkdir('./application/tmp/'.$folder);
      $config = array(
        'upload_path'   => './application/tmp/'.$folder.'/',
        'max_size'      => '5120',
        'encrypt_name'  => false,
        'allowed_types' => '*'
      );

      $this->load->library('upload');
      $this->upload->initialize($config);

      // Try to upload the file
      if( !$this->upload->do_upload('attachment') )
      {
        $this->session->set_usermsg(4, 'Unable to upload your file. Please try again');
        redirect('contact-us');
        return;
      }
      $file_data = $this->upload->data();
    }
    $this->load->helper('email');
    $user = new stdClass();
    $user->email_address = 'support@hiretheworld.com';
    $data['user'] = $user;
    $data['subject'] = $this->input->post('question').' : '.$this->input->post('subject');
    $data['category'] = $this->input->post('question');
    $data['message'] = $this->input->post('question_details');
    if( !empty($file_data) )
      $data['attachment'] = $file_data['full_path'];
    $data['name'] = $this->input->post('full_name');
    $data['user_name'] = $this->input->post('user_name');
    $data['email'] = $this->input->post('email_address');
    $data['from'] = $this->input->post('email_address');
    $data['reply_to'] = $this->input->post('email_address');
    $data['view'] = 'emails/contact-us';
    $data['exclude_footer'] = true;
    $data['email_type'] = 95;
    sendEmail($data, false);
    if( !empty($file_data) )
      unlink($file_data['full_path']);
    $this->session->set_usermsg(2, 'Your ticket has been submitted! We\'ll respond within 24 hours.');

    // Clear the data on success
    foreach( $this->input->post() as $field => $value)
      $this->input->unset_post($field);
    redirect('contact-us');
  }

  function startContest()
  {
    $data['view'] = 'home/start-contest';
    $data['assets'] = get_assets('home/startContest');
    $data['page_title'] ='Start a creative contest';
    $data['page_description'] = '';
    $this->load->view('includes/main', $data);
  }

  function blank()
  {
    $data['blank'] = true;
    $data['assets'] = get_assets('home/blank');
    $data['page_description'] = '';
    $data['page_title'] = '';
    $this->load->view('includes/main', $data);
    // This function is supposed to do what it says: produce a blank page
  }

  public function freelancers()
  {
    $this->load->model('job','job',true);
    $this->load->model(array('systemproject','userfilter'));
    $this->load->helper('project_posting');
    $this->userfilter->defaultFilter('FREELANCE');
    $data['projects'] = $this->systemproject->loadJobsByFilter($this->userfilter,10);
    $data['jobObject'] = $this->job;
    $data['view'] = 'home/freelance';
    $data['current'] = 'freelance';
    $data['assets'] = get_assets('home/freelance');
    $data['page_title'] ='Find work &amp; Earn Money';
    $data['page_description'] = 'Sign up as a freelancer on Hiretheworld and start working and earning immediately.';

    $this->load->view('includes/main', $data);
  }

  function quickNoteSubmit()
  {
    $this->load->helper('email');
    $user = new stdClass();
    $user->email_address = 'support@hiretheworld.com';
    $data['user'] = $user;
    $data['subject'] = "A Quick Note from our Learn More page!";
    $data['message'] = $this->input->post('message');
    $data['email'] = $this->input->post('email_address');
    $data['from'] = $this->input->post('email_address');
    $data['reply_to'] = $this->input->post('email_address');
    $data['view'] = 'emails/quick-note';
    $data['exclude_footer'] = true;
    $data['email_type'] = 95;
    sendEmail($data, false);
  }

  function pricing()
  {
    $data['view'] = 'home/pricing';
    $data['current'] = 'pricing';
    $data['assets'] = get_assets('home/pricing');
    $data['page_title'] ='Design Contest Pricing';
    $data['page_description'] = '';

    $options = array(
      'logo' => 'Logo',
      'website' => 'Website',
      'brochure' => 'Brochure',
      'business-card' => 'Business Card',
      'packaging' => 'Packaging Design',
      'book-cover' => 'Book Cover',
      'twitter' => 'Twitter',
      'button-icon' => 'Buttons & Icons',
      'banner' => 'Banners',
      'clothing' => 'Clothing',
      'custom' => 'Custom'
      );
    $data['contest_dropdown'] = form_dropdown('contest_type', $options, 'Logo');

    $this->load->view('includes/main', $data);
  }

}
