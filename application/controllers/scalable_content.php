<?php
/**
 * the scalable content controller
 *
 * Manages scalable content pages
 *
 * @package HTW
 * @subpackage scalable-content
 */
class Scalable_content extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper( array('form','s3_auth') );
    $this->load->library('form_validation');
  }

  public function index()
  {
    $this->skills();
  }

  /**
  * skills
  * Displays a list of all skills with a category
  */
  public function skills()
  {
    $this->load->model('category', 'category', true);
    $categories = $this->category->all(category::$_TYPES['category'], true);

    foreach ($categories as $category) {
      $skills[$category->name] = $this->db->select('skills_and_subcategories.id, skills_and_subcategories.name')->where('category_id', $category->id)->group_by('skills_and_subcategories.id')->get('skills_and_subcategories')->result();
    }
    $data['skills'] = $skills;
    $data['view'] = 'scalable-content/skills';
    $data['assets'] = get_assets('scalable-content/skills');
    $data['page_title'] = 'Skills';
    $data['page_description'] = 'Skills';
    $data['skillsPerRow'] = 7;
    $this->load->view('includes/main', $data);
  }

  /**
  * createPage
  * creates an landing page for a skill or keyword
  * @param string $type the type of page(keyword/skill)
  * @param int $id the id of the object the page is being generated for
  */
  public function createPage($type = 'keyword', $name = null)
  {
    if($type == null)
      return;
    if($name == null)
      return;

    $this->load->model('htw_user', 'user', true);
    $this->load->model('job', 'job', true);
    $this->load->model('subcategory', 'subcategory', true);
    $this->load->model('category', 'category', true);

    if($type=='keyword')
      $id = $this->db->select('id')->where('text', str_replace('_', '-',str_replace('-', ' ', $name)))->get('seo_keywords')->row()->id;
    elseif($type=='skill')
      $id = $this->db->select('id')->where('name', str_replace('_', '-',str_replace('-', ' ', $name)))->get('skills_and_subcategories')->row()->id;

    if(empty($id))
      return;

    if($type == 'skill')
    {
      $jobs = $this->db->select('DISTINCT fr_jobs.id, fr_jobs.subcategory_id', false)->where('fr_jobs.id IN (SELECT job_id FROM fr_jobs_skills WHERE skill_id = '.$id.')')->where('status NOT IN (1,3)')->where(array('deleted' => 0, 'private' => 0))->order_by('status desc, publish_date desc')->get('fr_jobs')->result();
    }
    else
    {
      $jobs = $this->db->select('DISTINCT fr_jobs.id, fr_jobs.subcategory_id', false)->join('fr_jobs', 'parent_id = fr_jobs.id')->where(array('parent_type' => 3, 'keyword_id' => $id))->where('status NOT IN (1,3)')->where(array('deleted' => 0, 'private' => 0))->order_by('status desc, publish_date desc')->get('seo_parents')->result();
    }

    //if the previous query did not get 10 or more jobs try to get more, first try: same subcategory, second try: same category, third try: any
    $try = 0;
    while(count($jobs) < 10)
    {
      if(empty($jobs[0]->subcategory_id))
        $try=2;

      switch ($try) {
        case 0:
          $jobs = array_merge($jobs, $jobs = $this->db->select('id')->where('start_date IS NOT NULL')->where('subcategory_id IS NOT NULL')->where('status NOT IN (1,3)')->where(array('deleted' => 0, 'private' => 0, 'subcategory_id' => $jobs[0]->subcategory_id))->order_by('status desc, publish_date desc')->get('fr_jobs')->result());
          break;
        case 1:
          $category_id = $this->subcategory->read($jobs[0]->subcategory_id)->category()->id;
          $jobs = array_merge($jobs, $jobs = $this->db->select('id')->where('start_date IS NOT NULL')->where('subcategory_id IS NOT NULL')->where('status NOT IN (1,3)')->where(array('deleted' => 0, 'private' => 0))->where('subcategory_id IN (SELECT id FROM subcategories WHERE category_id = '.$category_id.')')->order_by('status desc, publish_date desc')->get('fr_jobs')->result());
          break;
        case 2:
          $jobs = array_merge($jobs, $this->db->select('id')->where('start_date IS NOT NULL')->where('subcategory_id IS NOT NULL')->where('status NOT IN (1,3)')->where(array('deleted' => 0, 'private' => 0))->order_by('status desc, publish_date desc')->get('fr_jobs')->result());
          break;
        default:
          break 2;
      }
      $try++;
    }

    foreach ($jobs as $job) {
      $jobList[]=$job->id;
    }

    //get keywords related to the keyword for this page(if it is a keyword page), if there is less than 12, get keywords from the jobs
    $keywords = array();
    if($type=='keyword')
    {
      $keywords = $this->db->select('DISTINCT seo_keywords.id, seo_keywords.text', false)->join('seo_keywords', 'seo_keywords.id = seo_parents.keyword_id')->where('parent_id IN (SELECT parent_id FROM seo_parents WHERE keyword_id = '.$id.')')->limit(12)->get('seo_parents')->result();
    }
    if(count($keywords) <12)
    {
      $keywords = array_merge($keywords, $this->db->select('DISTINCT seo_keywords.id, seo_keywords.text', false)->join('seo_keywords', 'seo_keywords.id = seo_parents.keyword_id')->where_in('parent_id',$jobList)->order_by('fetch_count desc, competition asc, monthly_search desc')->limit(12-count($keywords))->get('seo_parents')->result());
    }

    //get users who have this skill(if it is a skill page), if there is less than 6 users, get the users who applied for the jobs on this page.
    $users = array();
    if($type == 'skill')
      $users = $this->db->select('DISTINCT users.id', false)->where('users.id IN (SELECT user_id FROM users_skills WHERE skill_id = '.$id.')')->order_by('users.rating_provider', 'desc')->limit(6)->get('users')->result();

    if(count($users) <6)
      $users = array_merge($users, $this->db->select('DISTINCT users.id', false)->join('users', 'users.id = provider_id')->where_in('job_id',$jobList)->order_by('fr_candidates.status desc, users.rating_provider desc')->limit(6-count($users))->get('fr_candidates')->result());


    $data['jobs'] = array_slice($jobs, 0, 10);
    $data['keywords'] = $keywords;
    $data['users'] = $users;

    $data['view'] = 'scalable-content/seo-keyword-page';

    if($type == 'skill')
    {
      $skill = $this->db->where('id', $id)->get('skills_and_subcategories')->row();
      $keyword->text = $skill->name;
      $keyword->custom_content = $skill->description;
    }
    else
    {
      $keyword = $this->db->where('id', $id)->get('seo_keywords')->row();
    }

    //if there is a custom title or description, use those
    $data['page_title'] = (isset($keyword->custom_title) ? $keyword->custom_title : 'Get '.$keyword->text.' projects done online!');
    $data['page_description'] = (isset($keyword->custom_desc) ? $keyword->custom_desc : 'Get '.ucwords($keyword->text).' projects done online!');
    $data['title'] = (isset($keyword->custom_title) ? $keyword->custom_title : 'Hire the World\'s Best '.ucwords($keyword->text).' Freelancers' );
    $data['content'] = (isset($keyword->custom_content) ? $keyword->custom_content : 'Access top '.ucwords($keyword->text).' Freelancers within your budget <br/>Work tools ensure your projects stay on track <br/>Payments are only released when results are approved');
    $data['assets'] = get_assets('scalable-content/createPage');

    $data['jobObject'] = $this->job;
    $data['userObject'] = $this->user;
    $data['categories'] = $this->categories();
    $data['keyword'] = $keyword->text;
    $data['type'] = $type;


    $this->load->view('includes/main', $data);

  }

  /*****************************************************************
   * PRIVATE FUNCTIONS
   *****************************************************************/
  private function categories()
  {
    $this->load->model('category', 'category', true);
    $categories = $this->category->all(category::$_TYPES['category'], true);
    $return = array(''=>'Select One');
    foreach($categories as $category)
      $return[$category->id] = $category->name;
    return $return;
  }
}
?>