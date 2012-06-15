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
    $this->load->helper(array('form', 's3_auth'));
    $this->load->library('form_validation');
  }

  public function index()
  {
    $this->skills();
  }

  /**
  * Displays a list of all skills with a category
  */
  public function skills()
  {
    $this->load->model('category', 'category', true);
    $categories = $this->category->all(category::$_TYPES['category'], true);

    foreach ($categories as $category) {
      $skills[$category->name] = $this->db->select('skills_and_subcategories.skill_url, skills_and_subcategories.name, (select count(*) from users_skills where skill_id = skills_and_subcategories.id) as skill_weight')->where('category_id', $category->id)->group_by('skills_and_subcategories.id')->order_by('skills_and_subcategories.display_order, skills_and_subcategories.name')->get('skills_and_subcategories')->result();
    }
    $data['current'] = 'freelance';
    $data['skills'] = $skills;
    $data['view'] = 'scalable-content/skills';
    $data['assets'] = get_assets('scalable-content/skills');
    $data['page_title'] = 'Browse Freelancers &amp; Projects by Skill';
    $data['page_description'] = 'Browse Freelance Projects from over 250 categories, including Logo Design, Website Design, Blog Writing, Data Entry - and many more.';
    $data['skillsPerRow'] = 7;
    $this->load->view('includes/main', $data);
  }


  /**
  * Outputs a Landing Page for a Skill or SEO keywords
  *
  * @param  string $type The page type: skill|keyword
  * @param  string $name The name of the Skill or Keyword
  */
  public function createPage($type = 'keyword', $name = null)
  {
    if($type == null) {
      redirect('skills');
      return;
    }
    if($name == null) {
      redirect('skills');
      return;
    }

    $this->load->model('htw_user', 'user', true);
    $this->load->model('job', 'job', true);
    $this->load->model('subcategory', 'subcategory', true);
    $this->load->model('category', 'category', true);
    $this->load->helper('miniprofile');

    if($type === 'keyword')
      $keyword = $this->db->select('id')->where('text', str_replace('_', '-',str_replace('-', ' ', $name)))->get('seo_keywords')->row();
    elseif($type === 'skill')
      $keyword = $this->db->select('id')->where('skill_url', $name)->get('skills_and_subcategories')->row();
    elseif($type === 'niche') {
      $keyword = $this->db->select('id, category_id')->where('niche_url', $name)->get('mkt_metadata_niches')->row();
      $niche_category =  $this->category->read($keyword->category_id);
    }

    if(empty($keyword)) {
      redirect('skills');
      return;
    } else {
      $id = $keyword->id;
    }

    $jobWhere = 'status NOT IN (1,3) AND deleted = 0 AND private = 0 AND fr_jobs.id NOT IN(SELECT source_id FROM projects_features WHERE site = 3 AND feature_id = 18)';
    $jobOrder = 'status desc, publish_date desc';

    if($type === 'skill') {
      $jobs = $this->db->select('DISTINCT fr_jobs.id, fr_jobs.subcategory_id', false)->where('fr_jobs.id IN (SELECT job_id FROM fr_jobs_skills WHERE skill_id = '.$id.')')->where($jobWhere)->order_by($jobOrder)->get('fr_jobs')->result();
    } elseif($type === 'niche') {
      $jobs = $this->db->select('DISTINCT fr_jobs.id, fr_jobs.subcategory_id', false)->join('fr_jobs', 'mkt_metadata_source_id = fr_jobs.id')->where(array('mkt_metadata_type_id' => 2, 'mkt_metadata_niche_id' => $id))->where($jobWhere)->order_by($jobOrder)->get('mkt_metadata_all_niches')->result();
      if(count($jobs) < 10)
      {
        if(!empty($jobs))
        {
          foreach ($jobs as $job) {
            $jobList[]=$job->id;
          }
          $this->db->where_in('fr_jobs.id NOT', $jobList);
        }
        $jobs = array_merge($jobs, $jobs = $this->db->select('fr_jobs.id')->join('subcategories', 'fr_jobs.subcategory_id = subcategories.id AND subcategories.category_id = '.$niche_category->id)->where($jobWhere)->order_by($jobOrder)->get('fr_jobs')->result());
      }
    } else{
      $jobs = $this->db->select('DISTINCT fr_jobs.id, fr_jobs.subcategory_id', false)->join('fr_jobs', 'parent_id = fr_jobs.id')->where(array('parent_type' => 3, 'keyword_id' => $id))->where($jobWhere)->order_by($jobOrder)->get('seo_parents')->result();
    }

    // if the previous query did not get 10 or more jobs try to get more, first try: same subcategory, second try: same category, third try: any
    $try = 0;
    while(count($jobs) < 10)
    {
      if(empty($jobs[0]->subcategory_id))
        $try=2;

      switch ($try) {
        case 0:
          // do not include jobs from before
          if(!empty($jobs))
          {
            foreach ($jobs as $job) {
              $jobList[]=$job->id;
            }
            $this->db->where_in('fr_jobs.id NOT', $jobList);
          }
          $jobs = array_merge($jobs, $jobs = $this->db->select('id')->where('subcategory_id IS NOT NULL')->where($jobWhere)->where('subcategory_id', $jobs[0]->subcategory_id)->order_by($jobOrder)->get('fr_jobs')->result());
          break;
        case 1:
          $category_id = $this->subcategory->read($jobs[0]->subcategory_id)->category()->id;
          if(!empty($jobs))
          {
            foreach ($jobs as $job) {
              $jobList[]=$job->id;
            }
            $this->db->where_in('fr_jobs.id NOT', $jobList);
          }
          $jobs = array_merge($jobs, $jobs = $this->db->select('id')->where('subcategory_id IS NOT NULL')->where($jobWhere)->where('subcategory_id IN (SELECT id FROM subcategories WHERE category_id = '.$category_id.')')->order_by($jobOrder)->get('fr_jobs')->result());
          break;
        case 2:
          if(!empty($jobs))
          {
            foreach ($jobs as $job) {
              $jobList[]=$job->id;
            }
            $this->db->where_in('fr_jobs.id NOT', $jobList);
          }
          $jobs = array_merge($jobs, $this->db->select('id')->where('subcategory_id IS NOT NULL')->where($jobWhere)->order_by($jobOrder)->get('fr_jobs')->result());
          break;
        default:
          break 2;
      }
      $try++;
    }

    $jobList = array();
    foreach ($jobs as $job) {
      $jobList[]=$job->id;
    }

    // get users who have this skill(if it is a skill page), if there is less than 9 users, get the users who applied for the jobs on this page.
    $users = array();
    if($type === 'skill')
    {
      $users = $this->db->select('DISTINCT users.id, users_skills.level', false)
      ->join('users_skills', 'users_skills.user_id = users.id AND skill_id = '.$id)
      ->where('users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND (users.avatar_custom = 1 OR users.avatar_type = 2) AND users.private = 0')->order_by('users.rating_provider desc, users_skills.featured desc, users_skills.level desc, users.profile_completeness desc')->limit(9)->get('users')->result();

      // if there isn't enough users with that skill, get more with skills in the same category
      if(count($users) <9)
      {
        $category_id = $this->db->select('category_id')->where('id', $id)->get('skills_and_subcategories')->row()->category_id;
        // dont get users we already have
        if(!empty($users))
        {
          foreach ($users as $user) {
            $user_ids[] = $user->id;
          }
          $this->db->where_in('users.id NOT', $user_ids);
        }
        if (!empty($category_id)) {
          $users = array_merge($users, $this->db->select('DISTINCT users.id', false)->join('users_skills', 'user_id = users.id')->join('skills_and_subcategories', 'users_skills.skill_id = skills_and_subcategories.id AND skills_and_subcategories.category_id = '.$category_id)->where('users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) != 0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND (users.avatar_custom = 1 OR users.avatar_type = 2) AND users.private = 0')->order_by('users.rating_provider desc, users.profile_completeness desc')->limit(9-count($users))->get('users')->result());
        }
      }
    }
    elseif($type === 'niche')
    {
      $users = array_merge($users, $this->db->select('DISTINCT users.id', false)->join('users', 'mkt_metadata_source_id = users.id')->where(array('mkt_metadata_type_id' => 3, 'mkt_metadata_niche_id' => $id))->where('users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND (users.avatar_custom = 1 OR users.avatar_type = 2) AND users.private = 0')->order_by('users.rating_provider desc, profile_completeness desc')->limit(9-count($users))->get('mkt_metadata_all_niches')->result());
      if(count($users) <9)
      {
        if(!empty($users))
        {
          foreach ($users as $user) {
            $user_ids[] = $user->id;
          }
          $this->db->where_in('users.id NOT', $user_ids);
        }
        $users = array_merge($users, $this->db->select('DISTINCT users.id', false)->join('users_skills', 'user_id = users.id')->join('skills_and_subcategories', 'users_skills.skill_id = skills_and_subcategories.id AND skills_and_subcategories.category_id = '.$niche_category->id)->where('users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) !=0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND (users.avatar_custom = 1 OR users.avatar_type = 2) AND users.private = 0')->order_by('users.rating_provider desc, users.profile_completeness desc')->limit(9-count($users))->get('users')->result());
      }
    }
    // get users from the jobs displayed, order by those who got hired first
    if(count($users) <9)
    {
      if(!empty($users))
      {
        foreach ($users as $user) {
          $user_ids[] = $user->id;
        }
        $this->db->where_in('users.id NOT', $user_ids);
      }
      $users = array_merge($users, $this->db->select('DISTINCT users.id', false)->join('users', 'users.id = provider_id')->where_in('job_id',$jobList)->where('users.rating_provider != 0 AND ((users.about IS NOT NULL AND LENGTH(TRIM(users.about)) != 0) OR (users.keyword_description IS NOT NULL AND LENGTH(TRIM(users.keyword_description)) != 0)) AND (users.avatar_custom = 1 OR users.avatar_type = 2) AND users.private = 0')->order_by('fr_candidates.status desc, users.rating_provider desc, profile_completeness desc')->limit(9-count($users))->get('fr_candidates')->result());
    }

    // get keywords related to the keyword for this page(if it is a keyword page), if there is less than 12, get keywords from the jobs
    $keywords = array();
    if($type=='keyword')
    {
      $keywords = $this->db->select('DISTINCT seo_keywords.id, seo_keywords.text', false)->join('seo_keywords', 'seo_keywords.id = seo_parents.keyword_id')->where('parent_id IN (SELECT parent_id FROM seo_parents WHERE keyword_id = '.$id.')')->limit(12)->get('seo_parents')->result();
    }


    if(count($keywords) <12)
    {
      if(!empty($keywords))
      {
        foreach ($keywords as $word) {
          $keywordList[]=$word->id;
        }
        $this->db->where_in('seo_keywords.id NOT', $keywordList);
      }
      $keywords = array_merge($keywords, $this->db->select('DISTINCT seo_keywords.id, seo_keywords.text', false)->join('seo_keywords', 'seo_keywords.id = seo_parents.keyword_id')->where_in('parent_id',$jobList)->order_by('fetch_count desc, competition asc, monthly_search desc')->limit(12-count($keywords))->get('seo_parents')->result());
    }


    $data['jobs'] = array_slice($jobs, 0, 10);
    $data['keywords'] = $keywords;
    $data['users'] = $users;

    $data['view'] = 'scalable-content/seo-keyword-page';

    if($type == 'skill')
    {
      $skill = $this->db->where('id', $id)->get('skills_and_subcategories')->row();
      $keyword->text = $skill->name;
      $keyword->custom_content = $skill->description;
      $data['freelancer_title'] = $skill->freelancer_description;
    }
    elseif($type == 'niche')
    {
      $niche = $this->db->where('id', $id)->get('mkt_metadata_niches')->row();
      $keyword->text = $niche->niche_name;
    }
    else
    {
      $keyword = $this->db->where('id', $id)->get('seo_keywords')->row();
    }

    // If there is a custom title or description, use those
    $freelancer_title = (!empty($data['freelancer_title']) ? $data['freelancer_title'] : ucwords($keyword->text).' Freelancers');

    $data['current'] = 'freelance';
    $data['title'] = (isset($keyword->custom_title) ? $keyword->custom_title : 'Hire the World\'s Best<br/> '.$freelancer_title);
    $data['content'] = (isset($keyword->custom_content) ? $keyword->custom_content : '');
    $data['assets'] = get_assets('scalable-content/createPage');

    $data['page_title'] = (isset($keyword->custom_title) ? $keyword->custom_title : 'Hire the World\'s Best '.$freelancer_title);
    $data['page_description'] = 'Hire the World\'s Best '.$freelancer_title.', or find '.$keyword->text.' work on HiretheWorld.com.';

    $data['jobObject'] = $this->job;
    $data['userObject'] = $this->user;
    $data['keyword'] = $keyword->text;
    $data['type'] = $type;
    $data['userCount'] = $this->db->select('count(*) as count')->get('users')->row()->count;
    $data['filter_parameters']['search'] = null;

    $this->load->view('includes/main', $data);

  }

  public function makeNichePageURL($name)
  {
    $niche_url = pre_ci_run_db_routing_helper_url_segment($name, true);

    if($this->db->where('niche_url', $niche_url)->get('mkt_metadata_niches')->num_rows() == 0)
    {
      $data['success'] = true;
      $data['name'] = $niche_url;
    }
    else
    {
      $data['success'] = false;
      $data['error'] = 'Niche url already exists!';
    }
    $data['data'] = json_encode( $data );
    $this->load->view('ajax-response', $data);
  }
}
?>