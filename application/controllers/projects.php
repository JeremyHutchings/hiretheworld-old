<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * unified project controller
 *
 * 
 *
 * @package HTW
 * @subpackage 
 */
class Projects extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->model('htw_user', 'user', true);
  }

  /**
   * call browse_all by default
   */
  public function index()
  {
    $this->browse();
  }

  /**
   * integrated browse list of all projects in the system
   *
   * @param string name of browse filter, or use default filter if null
   */
  public function browse($filter = null)
  {
    $this->load->model('SystemProject', 'SystemProject', true);
    $this->load->model('UsersFilters', 'UsersFilters', true);

    // read user filter
    if( $this->auth_user->loggedIn() )
    {
      $this->UsersFilters->readUserFilter($this->auth_user->id, $filter);
    }
    else
    {
      $this->UsersFilters->defaultFilter($filter);
    }

    // apply filter to SystemProject list
    $job_list = $this->SystemProject->loadJobsByFilter($this->UsersFilters);
    
    $data['list'] = $job_list;
    $data['assets'] = get_assets('projects/browse');
    $data['page_title'] = 'Find Work';
    $data['page_description'] = 'Find Work';
    $data['view'] = 'projects/browse';
    $this->load->view('includes/main', $data);
  }

  public function update()
  {
    $data['data'] = json_encode($_POST);
    $this->load->view('ajax-response', $data);
  }
}
