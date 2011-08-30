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
   * populate $data[] for function update
   *
   * Called by both functions browse and update.  Assumes that both the
   * SystemProject and UsersFilters models are already loaded.
   *
   * @return array
   */
  private function getUpdateData()
  {
    // apply filter to SystemProject list
    $per_page = (int)$this->input->get('per_page');
    $per_page += ($per_page <= 0) ? 0 : -1;

    $data['filters'] = $this->auth_user->filters();

    $data['projects'] = $this->SystemProject->loadJobsByFilter($this->UsersFilters, 10, $per_page * 10);
    $data['system_project'] = $this->SystemProject;
    $data['user_filter'] = $this->UsersFilters;

    $this->load->library('pagination');
    $config['base_url'] = site_url('projects/update');
    $config['total_rows'] = ceil( $this->SystemProject->countJobsByFilter($this->UsersFilters) / 10 );
    $config['num_links'] = 3;
    $config['per_page'] = 1;
    $config['page_query_string'] = true;
    $this->pagination->initialize($config);
    $data['links'] = $this->pagination->create_links();

    return $data;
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

    $data['assets'] = get_assets('projects/browse');
    $data['page_title'] = 'Find Work';
    $data['page_description'] = 'Find Work';
    $data['view'] = 'projects/browse';

    $data['uri'] = $this->uri->uri_string;

    $data['user_filter'] = $this->UsersFilters;
    $data['contest_categories'] = $this->UsersFilters->getContestStates();
    $data['job_categories'] = $this->UsersFilters->getFreelanceStates();

    // clear post data because we don't post to the browse page
    $this->session->set_userdata('current_filter', '');

    // for mkt as indication the user is on the browse page
    $data['current'] = 'browse';
    
    // data for function update
    $data['update_data'] = $this->getUpdateData();
    $data['update_view'] = 'projects/update';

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

    // update loads from last postdata if new postdata isn't available
    $postdata = $this->input->post();
    if (count($postdata))
    {
      $postdata = json_encode($postdata);
      $this->session->set_userdata('current_filter', $postdata);
    }
    else
    {
      $postdata = $this->session->userdata('current_filter');
    }

    $this->UsersFilters->readUserFilter($username, $filter);
    $this->UsersFilters->populateFromJSON($postdata);

    $data = $this->getUpdateData();

    $this->load->view('projects/update', $data);
  }

  /**
   * create a new filter
   *
   * The new filter name comes from the post parameter 'filter_name'.
   * Filter settings are pulled in from the rest of the post parameters.
   */
  public function saveFilter()
  {
    $this->load->model('UsersFilters', 'UsersFilters', true);
    $this->UsersFilters->populateFromJSON($this->input->post());
    $this->UsersFilters->name = $this->input->post('filter_name');
    $this->UsersFilters->user_id = $this->auth_user->id;
    $this->UsersFilters->save();
    redirect('projects/browse/'.$this->auth_user->user_name.'/'.$this->UsersFilters->name);
  }

  /**
   * delete an existing filter
   *
   * Delete an existing filter by id.
   */
  public function deleteFilter()
  {
    $this->load->model('UsersFilters', 'UsersFilters', true);
    $data['data'] = json_encode($this->UsersFilters->delete($this->auth_user->id, $this->input->get('id')));
    $this->load->view('ajax-response', $data);
  }

  /**
   * rename an existing filter
   *
   * Rename an existing filter by id.  If the given filter name is
   * blank, delete the filter.
   */
  public function renameFilter()
  {
    $this->load->model('UsersFilters', 'UsersFilters', true);
    $data['response'] = $this->UsersFilters->rename($this->auth_user->id, $this->input->get('id'), $this->input->get('name'));
    if ( $data['response'] )
      $data['new_url'] = site_url('projects/browse/'.$this->auth_user->user_name.'/'.$this->input->get('name'));
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

}
