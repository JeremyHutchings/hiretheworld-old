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
    $this->load->helper('form');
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
    $this->load->model('category', 'category', true);
    $this->load->model('projecttype', 'projectType', true);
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
    $data['list'] = $this->SystemProject->loadJobsByFilter($this->UsersFilters);
    $data['dt_cats'] = $this->category->all(category::$_TYPES['dt_project']);
    $data['it_cats'] = $this->category->all(category::$_TYPES['idea_contest']);
    $data['catObj'] = $this->category;
    $data['projectTypeObj'] = $this->projectType;
    $data['assets'] = get_assets('projects/browse');
    $data['page_title'] = 'Find Work';
    $data['page_description'] = 'Find Work';
    $data['view'] = 'projects/browse';
    $this->load->view('includes/main', $data);
  }

  public function update()
  {
    $status = $this->input->post('status');
    $contest_category = $this->input->post('contest-category');
    $end_date = $this->input->post('end-date');
    $budget_range = $this->input->post('budget-range');
    $data['data'] = json_encode($_POST);
    $this->load->view('ajax-response', $data);
  }
}
