<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Blog_Integration extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->load->helper( array('form') );
  }

  /**
   * get the common $data array used for the rest of the get* functions
   */
  private function getData($protocol = null, $share_url = null, $share_ref = null, $og_title = null)
  {
    $protocol = (empty($protocol)) ? $this->input->get('protocol') : $protocol;
    $protocol = (empty($protocol)) ? 'http' : $protocol;

    $data['protocol'] = $protocol;

    if ($this->auth_user->loggedIn())
    {
      $this->load->model('fr_user', 'fr_user', true);
      $this->load->model('dt_user', 'dt_user', true);
      $this->fr_user->read($this->auth_user->id);
      $this->dt_user->read($this->auth_user->id);
      $this->load->model('notification', 'notification', true);
      $this->load->model('assignment', 'assignment', true);
      $this->load->model('project', 'project', true);

      $this->load->model('job', 'job', true);

      //set unread blog posts to zero when user visits the blog
      $this->auth_user->unread_blog_posts = 0;
      $this->auth_user->save();

      $data['jobs'] = $this->fr_user->recentJobs('active', true);
      $data['jobObject'] = $this->job;

      $data['now'] = dbtime(now());
      $data['assignments'] = $this->fr_user->recentAssignments();
      $data['contests'] = $this->dt_user->recentProjects();
      $data['htw_user'] = $this->auth_user;
      $data['dt_user'] = $this->dt_user;
      $data['fr_user'] = $this->fr_user;
      $data['contestObject'] = $this->project;
      $data['notifications'] = $this->notification->forUser($this->auth_user, 5);
      $data['notificationObject'] = $this->notification;
      $data['assignmentObject'] = $this->assignment;
      $data['view'] = 'users/home';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='My Home';
      $data['page_description'] = '';

      if ($this->auth_user->hasRole('client') || !$this->auth_user->hasRole('provider'))
      {
        $data['user_type'] = 'none';
      }

      else
      {
        $data['user_type'] = 'designer';
      }

    }
    else
    {
      $data['view'] = 'getHeader';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='Logo Design, Website Design and Other Custom Designs';
      $data['page_description'] = '';
      $data['user_type'] = 'none';
    }

    $data['fb_config'] = config_item('facebook');

    if (!empty($share_ref) && !empty($share_url))
    {
      $this->session->set_userdata('social_ref', $share_ref);
      $data['assets']['share_ref'] = $share_ref;
      $data['assets']['share_link'] =  $share_url;
    }

    if (!empty( $og_title))
    {
      $data['og_title'] = $og_title;
    }

    return $data;
  }

  /**
   * Gets all integration segments in returns the segments in a JSON
   * object.  This saves a few calls to the web server.
   */
  function getIntegrationData()
  {
    $data = $this->getData($this->input->get('protocol'), $this->input->get('share_url'), $this->input->get('share_ref'), $this->input->get('og_title'));

    $json->header = $this->load->view('includes/top', $data, true);
    $json->footer = $this->load->view('includes/bottom', $data, true);
    $json->css = $this->load->view('includes/css', $data, true);
    $json->js = $this->load->view('includes/basic_javascript', $data, true);
    $json->social_js_init = $this->load->view('includes/social-widgets/init', $data, true);
    $json->social_js_render = $this->load->view('includes/social-widgets/render', $data, true);
    $json->social_buttons_vert = $this->load->view('includes/social-widgets/social-widget-vert', $data, true);
    $json->social_buttons_hor = $this->load->view('includes/social-widgets/social-widget-hor', $data, true);
    $json->user_type = $data['user_type'];

    $this->load->view('ajax-response', array('data' => json_encode($json)));
  }

  function getHeader()
  {
    $data = $this->getData($this->input->get('protocol'));
    $output = $this->load->view('includes/top', $data, true);
    $this->load->view('buffer-output', array('data' => $output));
  }

  function getFooter()
  {
    $data = $this->getData($this->input->get('protocol'));
    $output = $this->load->view('includes/bottom', $data, true);
    $this->load->view('buffer-output', array('data' => $output));
  }

  function getCSS()
  {
    $data = $this->getData($this->input->get('protocol'));
    $output = $this->load->view('includes/css', $data, true);
    $this->load->view('buffer-output', array('data' => $output));
  }

  function getJavascript()
  {
    $data = $this->getData($this->input->get('protocol'));
    $output = $this->load->view('includes/basic_javascript', $data, true);
    $this->load->view('buffer-output', array('data' => $output));
  }

}
