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

    //xyzzy - testing
    $json_str = '{"filters":"1","status":["1"],"contest_category":{"3":{"20":{"5":"5","7":"7"}},"9":"9","8":{"32":"32"}},"end_date":"30","budget_range":"150,500","job_category":{"1":{"147":"147","148":"148"},"6":"6"},"posted_since":"30"}';
    $this->UsersFilters->populateFromJSON($json_str);


    $this->load->model('category', 'category', true);
    $this->load->model('projecttype', 'projectType', true);
    $this->load->model('subcategory', 'subcategory', true);
//    $dt_sub_cats = $this->category->all(category::$_TYPES['dt_project']);
//    $it_sub_cats = $this->category->all(category::$_TYPES['idea_contest']);
//    $data['contest_categories'] =
//      array(
//        (object)array('id'=>0, 'label'=>'All Contests', 'subcategories'=>array()),
//        (object)array('id'=>category::$_TYPES['dt_project'], 'label'=>'Design Contests', 'subcategories'=>$dt_sub_cats),
//        (object)array('id'=>category::$_TYPES['video_contest'], 'label'=>'Video Contests', 'subcategories'=>array()),
//        (object)array('id'=>category::$_TYPES['idea_contest'], 'label'=>'Idea Contests', 'subcategories'=>$it_sub_cats),
//      );
//    $data['job_categories'] = $this->category->all(category::$_TYPES['category'], true);
//    array_unshift($data['job_categories'], (object)array('id'=>0, 'name'=>'All Jobs', 'type'=>category::$_TYPES['category'], 'fr_ready'=>1));
//    $data['catObj'] = $this->category;
//    $data['subcatObj'] = $this->subcategory;
//    $data['projectTypeObj'] = $this->projectType;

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
  public function update($username = null, $filter = null, $page = 1)
  {
    json_encode($_POST);
    $this->load->model('SystemProject', 'SystemProject', true);
    $this->load->model('UsersFilters', 'UsersFilters', true);
    $this->UsersFilters->readUserFilter($username, $filter);

    // apply filter to SystemProject list
    var_dump($this->SystemProject->countJobsByFilter($this->UsersFilters));
    var_dump(count($this->SystemProject->loadJobsByFilter($this->UsersFilters)));
    print_r(json_encode($_POST));
    $data['post'] = $_POST;
    $data['list'] = $this->SystemProject->loadJobsByFilter($this->UsersFilters);
    $data['systemProject'] = $this->SystemProject;
    $this->load->library('pagination');
    $config['base_url'] = site_url();
    $config['total_rows'] = 10;
    $config['per_page'] = 3;
    $config['uri_segment'] = 3;
    $config['num_links'] = 2;
    $config['cur_page'] = $page;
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
