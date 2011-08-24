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

  public function browse()
  {
    $this->load->model('category', 'category', true);
    $this->load->model('projecttype', 'projectType', true);
    $dt_sub_cats = $this->category->all(category::$_TYPES['dt_project']);
    $it_sub_cats = $this->category->all(category::$_TYPES['idea_contest']);
    $data['contest_categories'] =
      array(
        (object)array('id'=>0, 'label'=>'All Contests', 'subcategories'=>array()),
        (object)array('id'=>category::$_TYPES['dt_project'], 'label'=>'Design Contests', 'subcategories'=>$dt_sub_cats),
        (object)array('id'=>category::$_TYPES['video_contest'], 'label'=>'Video Contests', 'subcategories'=>array()),
        (object)array('id'=>category::$_TYPES['idea_contest'], 'label'=>'Viral Contests', 'subcategories'=>$it_sub_cats),
      );
    $data['catObj'] = $this->category;
    $data['projectTypeObj'] = $this->projectType;
    $data['assets'] = get_assets('projects/browse');
    $data['page_title'] = 'Find Work';
    $data['page_description'] = 'Find Work';
    $data['view'] = 'projects/browse';
    $this->load->view('includes/main', $data);
  }

  /**
   * integrated browse list of all projects in the system
   *
   * @param string name of browse filter, or use default filter if null
   */
  public function update($filter = null)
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
    $data['list'] = $this->SystemProject->loadJobsByFilter($this->UsersFilters);
    $data['data'] = json_encode($_POST);
    $this->load->view('projects/update', $data);
  }

  public function test()
  {
    $json_str = '{"filters":"1","status":["1"],"contest_category":["3"],"dt_category":["20","21"],"dt_project_type":["4","5","7","18","19","20"],"end_date":"14","budget_range":"150,500","job_category":["1"],"posted_since":"20"}';
    $json_str = '{"filters":"1","status":["1"],"contest_category":["3","8"],"dt_category":["20","21"],"dt_project_type":["4","5","7","18","19","20"],"it_category":["32"],"it_project_type":["30"],"end_date":"14","budget_range":"150,500","job_category":["1"],"posted_since":"30"}';

  $this->load->model('UsersFilters', 'usersfilters');

echo "<pre>";
    print_r(json_decode($json_str));
    $this->usersfilters->populateFromJSON($json_str);
    print_r($this->usersfilters);

  }

}
