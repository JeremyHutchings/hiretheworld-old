<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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
    $this->category->readByName('Graphic Design');
    $skills = $this->db->select('skills_and_subcategories.skill_url, skills_and_subcategories.name, (select count(*) from users_skills where skill_id = skills_and_subcategories.id) as skill_weight')->where('category_id', $this->category->id)->group_by('skills_and_subcategories.id')->order_by('skills_and_subcategories.display_order, skills_and_subcategories.name')->get('skills_and_subcategories')->result();
    $data['current'] = 'freelance';
    $data['split_point'] = ceil(sizeof($skills) / 3);  //The amount of skills in each column.
    $data['skills'] = array("Graphic Design" => $skills);
    $data['view'] = 'scalable-content/skills';
    $data['assets'] = get_assets('scalable-content/skills');
    $data['page_title'] = 'Browse Designers &amp; Projects by Skill';
    $data['page_description'] = 'Browse Design Projects from over 50 categories, including Logo Design, Website Design, Book Cover Design, Business Card Design - and many more.';
    $data['skillsPerRow'] = 7;
    $this->load->view('includes/main', $data);
  }

  /*
  * Shows a hidden index page disguised as a contest gallery
  * Lists every seo_contest page that the contest $id is in and shows a contest from each
  */
  public function relatedContests($id, $page_number = 1)
  {
    $this->load->helper('project_posting');
    $this->load->model('project', 'project', true);
    $this->load->library('pagination');


    $doesnt_exist = !$this->project->read($id);
    // Was going to check for this too, but it seems to return 0 lots, for no reason that I can figure out
    // Try it with http://localhost/design-contests/related/2265/1/
    // die(var_export($this->project->project_get_visible()));
    // $invisible = (bool)!$this->project->project_get_visible();
    $needs_auth   = (bool)$this->project->project_get_auth_required();

    // die('Doesnt exist: '.var_export($doesnt_exist, true).', invisible: '.var_export($is_invisible, true).' auth req: '.var_export($needs_auth, true));
    // if ($doesnt_exist || $invisible || $needs_auth ) {
    if ($doesnt_exist || $needs_auth ) {
      // This contest doesn't exist, is private, redirected, search engine excluded or otherwise not supposed to be part of the seo system
      header('HTTP/1.0 404 Page Not Found');
      return;
    }

    $projPerPage = 20;

    for ($i=1; $i <= 5; $i++) {
      $this->db->or_where(array('c'.$i => $id, 'b'.$i => $id));
    }
    $pages = $this->db->limit($projPerPage, ($page_number-1))->get('seo_contest')->result();

    for ($i=1; $i <= 5; $i++) {
      $this->db->or_where(array('c'.$i => $id, 'b'.$i => $id));
    }
    $page_count = $this->db->select('count(*) as count')->get('seo_contest')->row()->count;

    if ($page_count == 0) {
      // Assume that this contest is private, deleted or has been otherwise removed from the seo system
      header('HTTP/1.0 404 Page Not Found');
      return;
    }

    // For each page we want to pick a contest id that has not been picked for the other pages
    $ids = array();
    $offset = $page_number % 9;
    foreach ($pages as $page) {
      for ($i=$offset; $i <= 10+$offset; $i++) {
        if($i > 10)
          $index = $i-10;
        else
          $index = $i;

        if($index <= 5)
        {
          if(!empty($page->{'c'.$index}) && !in_array($page->{'c'.$index}, $ids))
          {
            $ids[$page->url_fragment] = $page->{'c'.$index};
            break;
          }
        }
        else
        {
          if(!empty($page->{'b'.($index-5)}) && !in_array($page->{'b'.($index-5)}, $ids))
          {
            $ids[$page->url_fragment] = $page->{'b'.($index-5)};
            break;
          }
        }
      }
    }
    $data['ids'] = $ids;

    $config['per_page'] = 1;
    $config['uri_segment'] = 4;
    $config['total_rows'] = ceil($page_count/$projPerPage);
    $config['base_url'] = site_url('design-contests/related/'.$id);
    $this->pagination->initialize($config);

    if($page_number>$config['total_rows'])
      $page_number=$config['total_rows'];

    $data['view'] = 'scalable-content/related-contests';
    $data['assets'] = get_assets('scalable-content/relatedContests');
    $data['page_title'] = 'Related contests';
    $data['page_description'] = 'Related contests';
    $this->load->view('includes/main', $data);
  }

  /**
  * The SEO contest pages, shows the page based on the url fragment in $name
  */
  public function contestPage($name = null)
  {
    $this->load->helper('project_posting');
    $this->load->model('project', 'project', true);
    $this->load->model('entry', 'entry', true);

    $contest_data = $this->db->where('url_fragment', $name)->get('seo_contest')->row();

    if(empty($contest_data))
      show_404();

    if(!empty($contest_data->geographic))
      $data['geographic'] = $contest_data->geographic;
    if(!empty($contest_data->niche_id))
      $data['niche'] = $this->db->select('niche_name')->where('id', $contest_data->niche_id)->get('mkt_metadata_niches')->row()->niche_name;
    if(!empty($contest_data->contest_type_id))
      $data['type'] = $this->db->select('name')->where('id', $contest_data->contest_type_id)->get('dt_project_types')->row()->name;

    for ($i=1; $i <= 5; $i++) {
      if(!empty($contest_data->{'c'.$i}))
        $main_contests[] = intval($contest_data->{'c'.$i});
      if(!empty($contest_data->{'b'.$i}))
        $contests[] = intval($contest_data->{'b'.$i});
    }

    if(!empty($main_contests))
      $data['main_contests'] = $main_contests;

    if(!empty($contests))
      $data['contests'] = $contests;


    if(!empty($contest_data->geographic))
      $filter[] = 'geographic = "'.$contest_data->geographic.'"';
    if(!empty($contest_data->niche_id))
      $filter[] = 'niche_id = '.$contest_data->niche_id;

    /* assuming filter does not need to be escaped. favour pages that have at least 2 matching contests*/
    if(!empty($contest_data->c1))
      $this->db->where('c1 !=', $contest_data->c1);
    $keywords = $this->db->where('id != '.$contest_data->id.( empty($filter) ? '' : ' AND ('.implode(' OR ', $filter).')'))->order_by('c2', 'desc')->limit(20)->get('seo_contest')->result();

    if(count($keywords) < 20)
    {
      if(!empty($contest_data->c1))
        $this->db->where('c1 !=', $contest_data->c1);
      $keywords = array_merge($keywords, $this->db->where(array('id !=' => $contest_data->id, 'contest_type_id' => $contest_data->contest_type_id))->order_by('c2', 'desc')->limit(20-count($keywords))->get('seo_contest')->result());
    }

    $data['keywords'] = $keywords;

    $data['contestObject'] = $this->project;
    $data['entryObject'] = $this->entry;

    $data['category'] = (empty($data['geographic']) ? '' : ' '.ucwords($data['geographic'])).(empty($data['niche']) ? '' : ' '.ucwords($data['niche'])).(empty($data['type']) ? '' : ' '.ucwords($data['type']));

    $data['view'] = 'scalable-content/contest-page';
    $data['assets'] = get_assets('scalable-content/contestPage');
    $data['page_title'] = (empty($data['niche']) ? '' : ucwords($data['niche']).' ').(empty($data['type']) ? '' : ucwords($data['type']).' ').'Design'.(empty($data['geographic']) ? '' : ' in '.ucwords($data['geographic']));
    $data['page_description'] = 'Need a '.(empty($data['niche']) ? '' : ucwords($data['niche']).' ').'logo, website or graphic design? HiretheWorld is the #1 solution for affordable '.$data['page_title'].'! Money back guarantee!';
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
    if($type == null)
    {
      redirect('skills');
      return;
    }
    if($name == null)
    {
      redirect('skills');
      return;
    }

    $this->load->model('htw_user', 'user', true);
    $this->load->model('job', 'job', true);
    $this->load->model('category', 'category', true);
    $this->load->model('skill', 'skill', true);
    $this->load->model('peoplefilter');
    $this->load->helper('miniprofile');
  $this->load->helper('project_posting');

    if($type === 'keyword')
      $keyword = $this->db->select('id')->where('text', str_replace('_', '-',str_replace('-', ' ', $name)))->get('seo_keywords')->row();
    elseif($type === 'skill')
      $keyword = $this->db->select('id, category_id')->where('skill_url', $name)->get('skills_and_subcategories')->row();
    elseif($type === 'niche') {
      $keyword = $this->db->select('id, category_id')->where('niche_url', $name)->get('mkt_metadata_niches')->row();
      $niche_category =  $this->category->read($keyword->category_id);
    }

    if(empty($keyword))
    {
      redirect('skills');
      return;
    }
    else
    {
      $id = $keyword->id;
      //send all non design skill pages to a 404
      if($type === 'skill' && !empty($keyword->category_id) && $keyword->category_id != 25)
      {
        show_404();
        return;
      }

    }

    $jobWhere = 'status NOT IN (1,3) AND deleted = 0 AND private = 0 AND fr_jobs.id NOT IN(SELECT source_id FROM projects_features WHERE site = 3 AND feature_id = 18) AND fr_jobs.category_id = 25';
    $jobOrder = 'status desc, publish_date desc';

    if($type === 'skill') {
      $jobs = $this->db->select('DISTINCT fr_jobs.id, fr_jobs.category_id', false)->where('fr_jobs.id IN (SELECT job_id FROM fr_jobs_skills WHERE skill_id = '.$id.')')->where($jobWhere)->order_by($jobOrder)->get('fr_jobs')->result();
    } elseif($type === 'niche') {
      $jobs = $this->db->select('DISTINCT fr_jobs.id, fr_jobs.category_id', false)->join('fr_jobs', 'mkt_metadata_source_id = fr_jobs.id')->where(array('mkt_metadata_type_id' => 2, 'mkt_metadata_niche_id' => $id))->where($jobWhere)->order_by($jobOrder)->get('mkt_metadata_all_niches')->result();
      if(count($jobs) < 10)
      {
        if(!empty($jobs))
        {
          foreach ($jobs as $job) {
            $jobList[]=$job->id;
          }
          $this->db->where_not_in('fr_jobs.id', $jobList);
        }
        $jobs = array_merge($jobs, $jobs = $this->db->select('fr_jobs.id')->join('categories', 'fr_jobs.category_id = categories.id AND categories.id = '.$niche_category->id)->where($jobWhere)->order_by($jobOrder)->get('fr_jobs')->result());
      }
    } else{
      $jobs = $this->db->select('DISTINCT fr_jobs.id, fr_jobs.category_id', false)->join('fr_jobs', 'parent_id = fr_jobs.id')->where(array('parent_type' => 3, 'keyword_id' => $id))->where($jobWhere)->order_by($jobOrder)->get('seo_parents')->result();
    }

    // if the previous query did not get 10 or more jobs try to get more, first try: same subcategory, second try: same category, third try: any
    $try = 0;
    while(count($jobs) < 10)
    {
      if(empty($jobs[0]->category_id))
        $try=2;

      switch ($try) {
        case 0:
          // do not include jobs from before
          if(!empty($jobs))
          {
            foreach ($jobs as $job) {
              $jobList[]=$job->id;
            }
            $this->db->where_not_in('fr_jobs.id', $jobList);
          }
          $jobs = array_merge($jobs, $jobs = $this->db->select('id')->where('category_id IS NOT NULL')->where($jobWhere)->where('category_id', $jobs[0]->category_id)->order_by($jobOrder)->get('fr_jobs')->result());
          break;
        case 1:
          $category_id = $jobs[0]->category_id;
          if(!empty($jobs))
          {
            foreach ($jobs as $job) {
              $jobList[]=$job->id;
            }
            $this->db->where_not_in('fr_jobs.id', $jobList);
          }
          $jobs = array_merge($jobs, $jobs = $this->db->select('id')->where('category_id IS NOT NULL')->where($jobWhere)->order_by($jobOrder)->get('fr_jobs')->result());
          break;
        case 2:
          if(!empty($jobs))
          {
            foreach ($jobs as $job) {
              $jobList[]=$job->id;
            }
            $this->db->where_not_in('fr_jobs.id', $jobList);
          }
          $jobs = array_merge($jobs, $this->db->select('id')->where('category_id IS NOT NULL')->where($jobWhere)->order_by($jobOrder)->get('fr_jobs')->result());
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
    if ($type === 'skill')
    {
      $users = $this->peoplefilter->defaultFilter($name)->getUsers(0, 9);
      $userCount = $this->peoplefilter->countUsers();

      // if there aren't enough users with that skill, get more with skills in the same category
      if (count($users) < 9)
      {
        $this->skill->readByUrl($name);
        $category_users = $this->peoplefilter->defaultFilter($this->skill->category()->category_url)->getUsers(0, 9);
        $userCount = $this->peoplefilter->countUsers();

        if (empty($users))
        {
          $users = $category_users;
        }
        else
        {
          $users_array = extract_subelements_from_array($users, 'user_id');
          foreach ($category_users as $user)
          {
            if (!in_array($user->user_id, $users_array))
            {
              $users[] = $user;
              if (count($users) >= 9)
              {
                break;
              }

            }

          }

        }

      }

    }

    if ($type === 'niche')
    {
      $this->db->select('DISTINCT users.id AS user_id', false)->join('users', 'mkt_metadata_source_id = users.id')->where(array('mkt_metadata_type_id' => 3, 'mkt_metadata_niche_id' => $id))->where('users.private', 0)->from('mkt_metadata_all_niches');

      $bp_sort = $this->load->model_temp('bp_sort', true);
      $bp_sort->initProfile('overall');
      $users = $bp_sort->runSort(0, 9);
    }
    elseif (count($users) < 9)
    {
      // 'else' part of 'niche' conditional because niche does NOT want
      // to load extra users if there are less than 9.

      // if there still aren't enough users, get more with no filters
      $all_users = $this->peoplefilter->defaultFilter()->getUsers(0, 9);

      if (empty($users))
      {
        $users = $all_users;
      }
      else
      {
        $users_array = extract_subelements_from_array($users, 'user_id');
        foreach ($all_users as $user)
        {
          if (!in_array($user->user_id, $users_array))
          {
            $users[] = $user;
            if (count($users) >= 9)
            {
              break;
            }

          }

        }

      }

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
        $this->db->where_not_in('seo_keywords.id', $keywordList);
      }
      $keywords = array_merge($keywords, $this->db->select('DISTINCT seo_keywords.id, seo_keywords.text', false)->join('seo_keywords', 'seo_keywords.id = seo_parents.keyword_id')->where_in('parent_id',$jobList)->order_by('fetch_count desc, competition asc, monthly_search desc')->limit(12-count($keywords))->get('seo_parents')->result());
    }


    $data['jobs'] = array_slice($jobs, 0, 10);
    $data['keywords'] = $keywords;
    $data['users'] = $users;

    $data['view'] = 'scalable-content/seo-keyword-page';

    $browse_url_suffix = '';
    if($type == 'skill')
    {
      $skill = $this->db->where('id', $id)->get('skills_and_subcategories')->row();
      $keyword->text = $skill->name;
      $keyword->custom_content = $skill->description;
      $data['freelancer_title'] = $skill->freelancer_description;
      $data['skill_id'] = $skill->id;
      $browse_url_suffix = '/search-' . $skill->skill_url;
    }
    elseif($type == 'niche')
    {
      $niche = $this->db->where('id', $id)->get('mkt_metadata_niches')->row();
      $keyword->text = $niche->niche_name;
      $keyword->custom_title = $niche->custom_title;
      $keyword->custom_content = $niche->description;
    }
    else
    {
      $keyword = $this->db->where('id', $id)->get('seo_keywords')->row();
    }

    // If there is a custom title or description, use those
    $freelancer_title = (!empty($data['freelancer_title']) ? $data['freelancer_title'] : ucwords($keyword->text).' Designers');

    // temporarily unset $userCount so that we get the total number of
    // freelancers
    unset($userCount);
    $userCount = (isset($userCount)) ? $userCount : $this->db->select('COUNT(*) as count')->get('bp_freelancers')->row()->count;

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
    $data['userCount'] = $userCount;
    $data['browse_url_suffix'] = $browse_url_suffix;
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

    view_json_response($data);
  }

}
