<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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
    $this->load->model('SystemProject', 'SystemProject', true);
    $this->load->model('UserFilter', 'UserFilter', true);
    $this->load->helper('form');
    $this->load->helper('xml');
  }

  /**
   * call browse_all by default
   */
  public function index()
  {
    $this->browseContests();
  }

  /**
   * create query filters for browseContests
   *
   * Called by browseContests only.  $this->projectType must already be
   * initialized.
   */
  private function browseContestsQueryFilter($search = '*')
  {
    $this->db
      ->where('project_visible >', 0)
      ->where('project_global_status >', 0)
      ->where('project_deleted', 0)
      ->where('project_type', SystemProject::$_PROJECT_MODEL['designtourney'])
      ->where('project_job_id >', 0)
      ->where('project_date IS NOT NULL', null, true);

    if ($this->projectType->exists())
    {
      $this->db->where('project_subcategory_id', $this->projectType->id);
    }

    if ($search != '*')
    {
      $this->db->like('project_name', $search);
    }

  }

  /**
   * browse contests only - completely rewritten
   *
   * Newer than newBrowse.
   *
   * $category is either null or an element in table dt_project_types,
   * field type_url.  Note that this is a foreign key to the
   * project_subcategory_id field in the projects table.
   *
   * $search is '*' for everything.  Default sort order is 'time'.
   *
   * If $page_number is given, return an ajax array, else render a
   * normal html view.
   *
   * @param string
   * @param string
   * @param string
   * @param integer
   */
  public function browseContests($category = null, $search = null, $sort = null, $direction = null, $page_number = null)
  {
    $per_page = 15;

    $sort_default_direction = array(
      'time' => 'up',
      'entries' => 'down',
      'prize' => 'down',
    );

    $this->load->model('projecttype', 'projectType', true);
    $this->load->model('SystemProject', 'systemProject', true);
    $this->load->model('DT_User', 'dt_user', true);

    // sanitize parameters
    $this->projectType->read(array('type_url' => $category));
    if (!$this->projectType->exists())
    {
      $category = 'all';
    }

    $search = preg_replace('/[^\w-.,:;?!()\s]/', '', $search);
    $search = (empty($search)) ? '*' : $search;

    $sort = (isset($sort_default_direction[$sort])) ? $sort : 'time';
    switch ($direction)
    {
      case 'up' :
      case 'down' :
        break;
      default :
        // use the sort default direction for the selected field
        $direction = $sort_default_direction[$sort];
    }

    $page_number = (int)$page_number;
    $page_number = ($page_number <= 0) ? 1 : $page_number;

    $data['view'] = 'projects/browse-contests';
    $data['assets'] = get_assets('projects/browseContests');
    $data['page_title'] ='Browse Contests';
    $data['page_description'] = 'Browse Contests';

    // for category lookup
    $data['category'] = $category;
    $data['categories'] = prepare_for_dropdown(ProjectType::contestTypes(), 'name', 'id', 'All Categories', -1);
    $data['categories_url'] = prepare_for_dropdown(ProjectType::contestTypes(), 'name', 'type_url', 'All Categories', 'all');

    // search term
    $data['search'] = ($search == '*') ? '' : $search;

    // sort
    $data['sort_default_direction'] = $sort_default_direction;
    $data['sort'] = $sort;
    $data['direction'] = $direction;

    // common project model we'll be loading everything into
    $data['systemProject'] = $this->systemProject;

    // dt user for hot or not support
    if ($this->auth_user->exists())
    {
      $this->dt_user->load($this->auth_user);
    }
    $data['dt_user'] = $this->dt_user;

    // count all results
    $this->browseContestsQueryFilter($search);
    $data['resultCount'] = $this->db->count_all_results('projects');

    // load projects from database
    $this->browseContestsQueryFilter($search);
    $this->db->limit($per_page, ($page_number - 1) * $per_page);

    $this->db->order_by('IF(project_global_status = ' . SystemProject::$_GLOBAL_STATUS['open'] . ', 0, 1)', 'ASC', false);
    $this->db->order_by('project_rank', 'DESC');
    $this->db->order_by('IF(project_global_status = ' . SystemProject::$_GLOBAL_STATUS['open'] . ', project_featured, 0)', 'DESC', false);
    $this->db->order_by('project_display', 'DESC');

    switch ($sort)
    {
      case 'time' :
        $sort_expr = 'ABS(TIMESTAMPDIFF(SECOND, project_date, \''.dbtime().'\'))';
        break;
      case 'entries' :
        $sort_expr = 'project_entries';
        break;
      case 'prize' :
        $sort_expr = 'project_total';
        break;
    }
    $direction_expr = ($direction == 'up') ? 'ASC' : 'DESC';
    $this->db->order_by($sort_expr, $direction_expr);

    $data['projects'] = $this->db->get('projects')->result();
    // paginator
    $this->load->library('pagination');

    $config['base_url'] = site_url("browse/projects/{$category}/{$search}/{$sort}/{$direction}");
    $config['total_rows'] = ceil($data['resultCount'] / $per_page);
    $config['num_links'] = 4;
    $config['per_page'] = 1;
    $config['cur_page'] = $page_number;
    $config['page_query_string'] = false;
    $this->pagination->initialize($config);
    $this->pagination->use_bootstrap();

    $this->load->view('includes/main', $data);
  }

  /**
   * new browse based on original browse
   *
   * Supports project filter.
   */
  public function newBrowse($filter_name = 'ALL', $page_number = 1)
  {
    $this->load->model(array('rating', 'category', 'skill', 'projectfilter', 'ad', 'job'));
    $this->load->helper('array_helper');
    $this->load->helper('project_posting');
    $this->load->library('pagination');

    //assume posted data implies an ajax call
    $ajax = $this->input->post('budget_range');
    $userSkillsFilter = $this->input->post('user-skills');

    if($ajax)
      $filter = $this->projectfilter->makeFilterFromPost($this->input->post());
    elseif(!empty($userSkillsFilter))
      $filter = $this->projectfilter->makeFilterForUser($this->auth_user);
    else
      $filter = $this->projectfilter->defaultFilter($filter_name);

    $contest_types = array();
    foreach ($this->category->all(category::$_TYPES['dt_project']) as $contestCategory) {
      $contestCategory = $this->category->load($contestCategory);
      $contest_types = array_merge($contest_types, $contestCategory->projectTypes());
    }

    //if you post a value in invite, than the hire-me buttons will say invite instead, for the invite freelancers button
    $data['invite'] = $this->input->post('invite');
    $data['filter'] = $filter;
    $data['filter_name'] = $filter_name;
    $data['contest_types'] = $contest_types;

    $data['categories'] = $this->category->all(category::$_TYPES['category'], true);
    // only use graphic design category: graphic design is in the 0 position
    $data['categories'] = array($data['categories'][0]);

    $data['projectObject'] = $this->SystemProject;
    $data['skillObject'] = $this->skill;
    $data['job_types'] = array(''=>'All') + job::$_TYPES;

    // hide option for per-unit type
    unset($data['job_types']['p']);

    $offset = ($page_number-1)*10;
    $data['projects'] = $filter->getProjects(($offset > 0 ? $offset : 0));
    $data['projectCount'] = $filter->countProjects();

    $data['announcements'] = $this->ad->get($this->auth_user);
    $data['ad_location'] = Ad::$_LOCATION['browse-projects'];

    $data['filters'] = $this->auth_user->filters();
    $data['user_filter'] = $this->UserFilter;

    $projPerPage = 10;

    $config['per_page'] = 1;
    $config['num_links'] = 3;
    $config['uri_segment'] = 4;
    $config['total_rows'] = ceil($data['projectCount']/$projPerPage);
    $config['base_url'] = site_url('browse/projects/'.$filter_name);
    $this->pagination->initialize($config);

    if($page_number>$config['total_rows'] && $config['total_rows'] > 0)
      $page_number=$config['total_rows'];

    $data['page_number'] = $page_number;
    $data['assets'] = get_assets('projects/newBrowse');
    $data['page_title'] = 'Find Design Work';
    $data['page_description'] = 'Find Work';
    $data['view'] = 'projects/browse/browse-view';
    $data['ajax'] = $ajax;

    if($ajax)
      $this->load->view($data['view'], $data);
    else
      $this->load->view('includes/main', $data);
  }

  /**
   * populate $data[] for function update
   *
   * Called by both functions browse and update.  Assumes that both the
   * SystemProject and UserFilter models are already loaded.
   *
   * @return array
   */
  private function getUpdateData($page = null, $username, $filter, $search_term = null)
  {
    // apply filter to SystemProject list

    if ($page)
    {
      $per_page = $page;
    }
    else
    {
      // this part allows the 'browse' page to specify a 'per_page'
      // parameter too (normally only used by the 'update' page)
      $thispage = $this->input->post('thispage');
      $per_page = (empty($thispage)) ? $this->input->get('per_page') : $thispage;
    }

    $per_page = (int)$per_page;
    $begin_page = ($per_page <= 0) ? 0 : $per_page - 1;

    // keep track of the page we're on to handle the 'back' button
    $this->session->set_userdata('current_filter_page', $per_page);

    // load data by page, but reset to first page if there are no results
    $data['projects'] = $this->SystemProject->loadJobsByFilter($this->UserFilter, 10, $begin_page * 10, $search_term);
    if (empty($data['projects']) && ($begin_page > 0))
    {
      $per_page = 1;
      $begin_page = 0;
      $data['projects'] = $this->SystemProject->loadJobsByFilter($this->UserFilter, 10, $begin_page * 10, $search_term);
    }

    $data['system_project'] = $this->SystemProject;
    $data['user_filter'] = $this->UserFilter;
    $data['resultCount'] = $this->SystemProject->countJobsByFilter($this->UserFilter, $search_term);

    $this->load->library('pagination');

    if (!empty($filter))
    {
      $config['base_url'] = site_url('projects/update/' . $username . '/' . $filter);
    }
    elseif (!empty($username))
    {
      $config['base_url'] = site_url('projects/update/' . $username);
    }
    else
    {
      $config['base_url'] = site_url('projects/update');
    }

    $config['total_rows'] = ceil( $data['resultCount'] / 10 );
    $config['num_links'] = 3;
    $config['per_page'] = 1;
    $config['cur_page'] = $per_page;
    $config['page_query_string'] = true;
    $this->pagination->initialize($config);

    // keep track of the actual page number so that we can jump back to
    // the 'current' page after the 'back' button is clicked
    $data['thispage'] = $per_page;
    $data['username'] = $username;
    $data['filter'] = $filter;

    return $data;
  }

  /**
   * integrated browse list of all projects in the system
   *
   * see method 'update' for behaviour of $username and $filter
   */
  public function browse($username = null, $filter = null)
  {
    $this->load->model('ad', 'ad', true);
    // If we are searching, then return search results
    if( $username === 'search-projects' )
    {
      // Create an All Filter
      $this->UserFilter->readUserFilter(null, null);
      $search_term = $filter;
    }
    else
    {
      $this->UserFilter->readUserFilter($username, $filter);
      $search_term = null;
    }

    // might have to use the last saved user filter
    $postdata = '';
    $lastpage = null;
    if ($this->input->post('json_data'))
    {
      $this->UserFilter->populateFromJSON($this->input->post('json_data'));
    }
    elseif ($this->session->userdata('current_filter_reload'))
    {
      $this->session->unset_userdata('current_filter_reload');

      $postdata = $this->session->userdata('current_filter');
      $lastpage = $this->session->userdata('current_filter_page');

      $this->UserFilter->populateFromJSON($postdata);
    }

    if( $this->auth_user->loggedIn() )
    {
      //set new_projects to zero when viewing projects
      $this->auth_user->new_projects = 0;
      $this->auth_user->save();
    }

    $data['announcements'] = $this->ad->get($this->auth_user);
    $data['ad_location'] = Ad::$_LOCATION['browse-projects'];

    $data['filters'] = $this->auth_user->filters();
    $data['assets'] = get_assets('projects/browse');
    $data['page_title'] = 'Find Work';
    $data['page_description'] = 'Find Work';
    $data['view'] = 'projects/browse';

    $data['uri'] = $this->uri->uri_string;

    $data['user_filter'] = $this->UserFilter;
    $data['contest_categories'] = $this->UserFilter->getContestStates();
    $data['job_categories'] = $this->UserFilter->getFreelanceStates();
    $data['header_title'] = 'Custom Filter';
    if ($this->UserFilter->name == "ALL" || $this->UserFilter->name == "OPEN")
      $data['header_title'] = 'Browse All';
    elseif ($this->UserFilter->name == "DESIGN")
      $data['header_title'] = 'Browse Design Contests';
    elseif ($this->UserFilter->name == "FREELANCE")
      $data['header_title'] = 'Browse Projects';
    elseif( $username == 'search-projects')
      $data['header_title'] = 'Searching : '.$search_term;
    else
      $data['header_title'] = 'Custom Filter: '.$this->UserFilter->name;

    // clear post data because we don't post to the browse page
    $this->session->set_userdata('current_filter', '');

    // for the top header as indication the user is on the browse page
    $data['current'] = 'browse';

    // data for function update
    $data['update_data'] = $this->getUpdateData($lastpage, $username, $filter, $search_term);
    $data['update_view'] = 'projects/update';
    $data['postdata'] = $postdata;

    $data['rel_next'] = true;
    $data['rel_prev'] = true;
    $data['canonical'] = current_page();

    // Are we searching?
    $data['search_term'] = $search_term;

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
    // unset current_filter_reload userdata to make sure that we don't
    // use it in 'browse'
    $this->session->unset_userdata('current_filter_reload');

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

    $this->UserFilter->readUserFilter($username, $filter);
    $this->UserFilter->populateFromJSON($postdata);

    // If there are no search terms, then set it to null
    if( !$search_term = $this->input->get('search_term') )
      $search_term = null;
    $data = $this->getUpdateData(null, $username, $filter, $search_term);
    $data['postdata'] = $postdata;
    $data['search_term'] = $search_term;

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
    $this->UserFilter->defaultFilter();
    $this->UserFilter->populateFromJSON($this->input->post());
    $this->UserFilter->name = $this->input->post('filter_name');
    $this->UserFilter->user_id = $this->auth_user->id;
    $this->UserFilter->save();
    if ($this->input->post('email') == "checked"){
      $this->load->model('subscription', 'subscription', true);
      $this->subscription->add($this->auth_user->id, 'UserFilter', 50004, $this->UserFilter->id);
    }
    redirect('projects/browse/'.$this->auth_user->user_name.'/'.$this->UserFilter->name);
  }

  /**
   * delete an existing filter
   *
   * Delete an existing filter by id.
   */
  public function deleteFilter()
  {
    view_json_response($this->UserFilter->delete($this->auth_user->id, $this->input->get('id')));
  }

  /**
   * rename an existing filter
   *
   * Rename an existing filter by id.  If the given filter name is
   * blank, delete the filter.
   */
  public function renameFilter()
  {
    $data['response'] = $this->UserFilter->rename($this->auth_user->id, $this->input->get('id'), $this->input->get('name'));
    if ($data['response'])
    {
      $data['new_url'] = site_url('projects/browse/'.$this->auth_user->user_name.'/'.$this->input->get('name'));
    }

    view_json_response($data);
  }

  /**
   * forward a url after flagging to use the saved filter state
   *
   * We need to know when to apply the last saved filter state when the
   * user clicks the 'back' button to reload the page.  We will only
   * apply the filter on the next call to to browse or update after a
   * call to this function.
   */
  public function flagFilter()
  {
    $this->session->set_userdata('current_filter_reload', 1);
  }

  /**
   * rss or atom feed
   *
   * Output rss/atom feeds for a filter
   *
   * @param string
   * @param string
   * @param string
   */
  public function feed($type = 'rss', $username = null, $filter = null)
  {
    // feeds need more memory, especially if we're trying to output all
    // available records
    $memory_limit = ini_get('memory_limit');
    if (preg_match('/(\d+)M/u', $memory_limit, $matches))
    {
      $memory_limit = $matches[1] * 1024 * 1024;
    }

    ini_set('memory_limit', '128M');

    // validate type and default to rss 2
    // - rss is currenly an alias to rss 2
    switch ($type)
    {
      case 'atom' :
      case 'rss2' :
      case 'indeed' :
        break;
      case 'rss' :
      default :
        $type = 'rss2';
        break;
    }

    if(is_null($username) && is_null($filter))
    {
      $username = 'OPEN';
    }
    elseif(($username == 'freelance-jobs' || $username == 'jobs') && is_null($filter))
    {
      $username = 'FREELANCE';
    }
    elseif(($username == 'design-contests' || $username == 'contests') && is_null($filter))
    {
      $username = 'DESIGN';
    }

    $this->UserFilter->readUserFilter($username, $filter);

    $data['system_project'] = $this->SystemProject;
    $data['projects'] = $this->SystemProject->loadJobsByFilter($this->UserFilter);

    $feed_name = "HiretheWorld.com feed for $username";
    $feed_name .= (empty($filter)) ? '' : "/$filter";

    $data['feed_name'] = $feed_name;
    // Set feed url here so it is the same as the url visited so the validator doesn't throw an error
    $data['feed_url'] = current_page();

    if(empty($filter))
      $data['site_url'] = site_url("browse/projects/$username");
    else
      $data['site_url'] = site_url('browse/projects/userfilter-'.$username.'-'.$filter);

    $data['page_description'] = 'Active contests and freelance projects on HiretheWorld.com';
    $data['page_language'] = 'en-ca';
    $data['copyright'] = 'Copyright ' . gmdate("Y", time()) . ' HiretheWorld.com';
    $data['creator_email'] = 'support@hiretheworld.com';

    $view_data = $this->load->view("projects/$type", $data, true);
    $data = $this->cleanEmptyTags($view_data);
    view_raw_response($data);

    // restore memory limit
    ini_set('memory_limit', $memory_limit);
  }

  /**
   * clean up generated xml code to remove empty tags
   *
   * @param string
   * @return string
   */
  private function cleanEmptyTags($str)
  {
    $str = preg_replace('/<!\[CDATA\[\s*\]\]>/', '', $str);
    $str = preg_replace('/\s*<(\S+)>\s*<\/\1>\s*/', '', $str);
    return $str;
  }

}
