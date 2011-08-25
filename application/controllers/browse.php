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
   * see method 'update' for behaviour of $username and $filter
   */
  public function browse($username = null, $filter = null)
  {
    $this->load->model('SystemProject', 'SystemProject', true);
    $this->load->model('UsersFilters', 'UsersFilters', true);
    $this->UsersFilters->readUserFilter($username, $filter);

    $this->load->model('category', 'category', true);
    $this->load->model('projecttype', 'projectType', true);
    $this->load->model('subcategory', 'subcategory', true);

    $data['contest_categories'] = $this->UsersFilters->getContestStates();
    $data['job_categories'] = $this->UsersFilters->getFreelanceStates();

    $data['assets'] = get_assets('projects/browse');
    $data['page_title'] = 'Find Work';
    $data['page_description'] = 'Find Work';
    $data['view'] = 'projects/browse';
    $this->load->view('includes/main', $data);
  }

  /**
   * integrated browse list of all projects in the system (callback)
   *
   * If $filter is not provided, $username is searched as a named
   * default filter.  If both $username and $filter are not provided,
   * use the default default filter.
   *
   * @param string
   * @param string
   * @return void
   */
  public function update($username = null, $filter = null)
  {
    $this->load->model('SystemProject', 'SystemProject', true);
    $this->load->model('UsersFilters', 'UsersFilters', true);
    $this->UsersFilters->readUserFilter($username, $filter);

    // apply filter to SystemProject list
    $data['post'] = $_POST;
    $this->UsersFilters->populateFromJSON(json_encode($_POST));
    $data['projects'] = $this->SystemProject->loadJobsByFilter($this->UsersFilters, 10, (int)$this->input->get('per_page'));
    $data['systemProject'] = $this->SystemProject;
    $this->load->library('pagination');
    $config['base_url'] = site_url('projects/update');
    $config['total_rows'] = ceil( $this->SystemProject->countJobsByFilter($this->UsersFilters) / 10 );
    $config['num_links'] = 3;
    $config['per_page'] = 1;
    $config['page_query_string'] = true;
    $this->pagination->initialize($config);
    $data['links'] = $this->pagination->create_links();
    $this->load->view('projects/update', $data);
  }

  public function test()
  {
    $json_str = '{"filters":"1","status":["1"],"contest_category":{"3":{"20":{"5":"5","7":"7"}},"9":"9","8":{"32":"32"}},"end_date":"30","budget_range":"150,500","job_category":{"1":{"147":"147","148":"148"},"6":"6"},"posted_since":"30"}';
    //$json_str = '';

  $this->load->model('UsersFilters', 'usersfilters');

echo "<pre>";
    print_r(json_decode($json_str));
    $this->usersfilters->populateFromJSON($json_str);
    print_r($this->usersfilters);
    print_r($this->usersfilters->getFreelanceStates());
    echo '.';

  }

}
