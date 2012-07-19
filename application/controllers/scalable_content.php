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

  public function createKeywordCount()
  {
    $this->db->query('DROP TABLE IF EXISTS tmp_contest_words;
    $this->db->query(CREATE TABLE tmp_contest_words (
                        `id` INT(11) NOT NULL AUTO_INCREMENT,
                        `contest_id` INT(11) NOT NULL,
                        `word` VARCHAR(255) DEFAULT NULL,
                        `count` INT(5) NOT NULL,
                        PRIMARY KEY (`id`)
                      )');
    $this->load->model('project', 'project', true);
    $this->load->library('keyword_generator');
    $contests = $this->db->select('DISTINCT mkt_metadata_source_id', false)->where('mkt_metadata_type_id', 1)->get('mkt_metadata_all_niches')->result();
    foreach ($contests as $contest) {
      $this->project->read($contest->mkt_metadata_source_id);
      $contest = $this->project;
      $contest_text = $this->db->select('GROUP_CONCAT(answer SEPARATOR \' \') AS text', false)->where('project_id', $contest->id)->get('contest_answers')->row()->text;
      $contest_text = $this->keyword_generator->stopWordFilter($contest_text);
      $contest_text = preg_split('/\s+/',$contest_text);
      $contest_text = array_filter($contest_text);
      $words = array();
      foreach ($contest_text as $text) {
        $text = trim(strtolower(preg_replace('/\W/', '', $text)));
        if(!empty($text))
        {
          if(empty($words[$text]))
            $words[$text] = 1;
          else
            $words[$text]++;
        }
      }
      foreach ($words as $word => $count) {
        $this->db->insert('tmp_contest_words', array('contest_id' => $contest->id, 'word' => $word, 'count' => $count));
      }
    }
  }

  public function backfillAllContestPages()
  {
    $pages = $this->db->select('id')->where('b1 IS NULL AND b2 IS NULL AND b3 IS NULL AND b4 IS NULL AND b5 is NULL')->get('seo_contest')->result();
    foreach ($pages as $page) {
      $this->backfillContestPage($page->id);
    }
  }


  private function backfillContestPage($id)
  {
    $page = $this->db->where('id', $id)->get('seo_contest')->row();
    $this->db->query('DROP TABLE IF EXISTS tmp_contest_weights');
    $this->db->query('CREATE TEMPORARY TABLE tmp_contest_weights (
      `contest_id` INT(11) NOT NULL,
      `desireability` FLOAT DEFAULT NULL,
      PRIMARY KEY (`contest_id`)
    )');

    $this->db->query('INSERT INTO tmp_contest_weights (contest_id, desireability)
    SELECT contest, 1/COUNT(*) AS weight FROM
    (SELECT c1 AS contest FROM seo_contest WHERE c1 IS NOT NULL
    UNION ALL
    SELECT c2 AS contest FROM seo_contest WHERE c2 IS NOT NULL
    UNION ALL
    SELECT c3 AS contest FROM seo_contest WHERE c3 IS NOT NULL
    UNION ALL
    SELECT c4 AS contest FROM seo_contest WHERE c4 IS NOT NULL
    UNION ALL
    SELECT c5 AS contest FROM seo_contest WHERE c5 IS NOT NULL
    UNION ALL
    SELECT b1 AS contest FROM seo_contest WHERE b1 IS NOT NULL
    UNION ALL
    SELECT b2 AS contest FROM seo_contest WHERE b2 IS NOT NULL
    UNION ALL
    SELECT b3 AS contest FROM seo_contest WHERE b3 IS NOT NULL
    UNION ALL
    SELECT b4 AS contest FROM seo_contest WHERE b4 IS NOT NULL
    UNION ALL
    SELECT b5 AS contest FROM seo_contest WHERE b5 IS NOT NULL) AS sc
    GROUP BY 1');

    $contests =  array_filter(array($page->c1, $page->c2, $page->c3, $page->c4, $page->c5));
    $geo_locations = $this->db->select('geographic')->where_in('contest_id', $contests)->get('contest_metadata')->result();
    foreach ( $geo_locations as $location) {
      $geographic[] = '"'.$location->geographic.'"';
    }

    $this->db->query('DELETE FROM tmp_contest_weights WHERE contest_id IN ('.implode(',', $contests).')');;

    if(!empty($page->geographic) && !empty($page->niche_id))
      $this->db->query('UPDATE tmp_contest_weights SET desireability = 7*desireability WHERE contest_id IN 
        (SELECT contest_id FROM contest_metadata WHERE geographic IN ('.implode(',', $geographic).') AND niche_id = '.$page->niche_id.')');
    
    if(!empty($page->contest_type_id) && !empty($page->niche_id))
      $this->db->query('UPDATE tmp_contest_weights SET desireability = 6*desireability WHERE contest_id IN 
        (SELECT contest_id FROM contest_metadata WHERE niche_id = '.$page->niche_id.' AND contest_type_id = '.$page->contest_type_id.')');

    if(!empty($page->niche_id))
      $this->db->query('UPDATE tmp_contest_weights SET desireability = 5*desireability WHERE contest_id IN 
        (SELECT contest_id FROM contest_metadata WHERE niche_id = '.$page->niche_id.')');

    if(!empty($page->contest_type_id) && !empty($page->geographic))
      $this->db->query('UPDATE tmp_contest_weights SET desireability = 4*desireability WHERE contest_id IN 
        (SELECT contest_id FROM contest_metadata WHERE geographic IN ('.implode(',', $geographic).') AND contest_type_id = '.$page->contest_type_id.')');

    if(!empty($page->geographic))
      $this->db->query('UPDATE tmp_contest_weights SET desireability = 3*desireability WHERE contest_id IN 
        (SELECT contest_id FROM contest_metadata WHERE geographic IN ('.implode(',', $geographic).'))');

    if(!empty($page->contest_type_id))
      $this->db->query('UPDATE tmp_contest_weights SET desireability = 2*desireability WHERE contest_id IN 
        (SELECT contest_id FROM contest_metadata WHERE contest_type_id = '.$page->contest_type_id.')');

    $most_desirable = $this->db->select('contest_id')->order_by('desireability', 'DESC')->limit(5)->get('tmp_contest_weights')->result();

    foreach ($most_desirable as $index => $contest) {
      $this->db->where('id', $page->id)->update('seo_contest', array('b'.($index+1) => $contest->contest_id));
    }

    $this->db->query('DROP TABLE IF EXISTS tmp_contest_weights');
  }

  public function contestKeyword()
  {
    $data['urls'] = $this->db->get('seo_contest')->result();
    $data['view'] = 'scalable-content/contestKeyword';
    $data['assets'] = get_assets('scalable-content/contestKeyword');
    $data['page_title'] = 'Browse Designers &amp; Projects by Skill';
    $data['page_description'] = 'Browse Design Projects from over 50 categories, including Logo Design, Website Design, Book Cover Design, Business Card Design - and many more.';
    $this->load->view('includes/main', $data);
  }

  public function contestPage($name = null)
  {
    $this->load->helper('project_posting');
    $this->load->model('project', 'project', true);
    $this->load->model('entry', 'entry', true);

    $contest_data = $this->db->where('url_fragment', $name)->get('seo_contest')->row();
    if(empty($contest_data->c2) || empty($contest_data->c3) || empty($contest_data->c4) || empty($contest_data->c5))
    {
      $this->backfillContestPage($contest_data->id);
      $contest_data = $this->db->where('id', $contest_data->id)->get('seo_contest')->row();
    }

    if(empty($contest_data))
      show_404();

    if(!empty($contest_data->geographic))
      $data['geographic'] = $contest_data->geographic;
    if(!empty($contest_data->niche_id))
      $data['niche'] = $this->db->select('niche_name')->where('id', $contest_data->niche_id)->get('mkt_metadata_niches')->row()->niche_name;
    if(!empty($contest_data->contest_type_id))
      $data['type'] = $this->db->select('name')->where('id', $contest_data->contest_type_id)->get('dt_project_types')->row()->name;

    if(!empty($contest_data->c1))
      $main_contests[] = intval($contest_data->c1);
    if(!empty($contest_data->c2))
      $main_contests[] = intval($contest_data->c2);
    if(!empty($contest_data->c3))
      $main_contests[] = intval($contest_data->c3);
    if(!empty($contest_data->c4))
      $main_contests[] = intval($contest_data->c4);
    if(!empty($contest_data->c5))
      $main_contests[] = intval($contest_data->c5);

    if(!empty($contest_data->b1))
      $contests[] = intval($contest_data->b1);
    if(!empty($contest_data->b2))
      $contests[] = intval($contest_data->b2);
    if(!empty($contest_data->b3))
      $contests[] = intval($contest_data->b3);
    if(!empty($contest_data->b4))
      $contests[] = intval($contest_data->b4);
    if(!empty($contest_data->b5))
      $contests[] = intval($contest_data->b5);

    $data['main_contests'] = $main_contests;
    $data['contests'] = $contests;

    $keywords = $this->db->where('id != '.$contest_data->id.' AND ('.implode(' OR ', array('niche_id = '.$contest_data->niche_id, 'geographic = "'.$contest_data->geographic.'"', 'contest_type_id = '.$contest_data->contest_type_id)).')')->limit(10)->get('seo_contest')->result();
    foreach ($keywords as $word) {
      $niche = $type = null;
      if(!empty($word->niche_id))
        $niche = $this->db->select('niche_name')->where('id', $word->niche_id)->get('mkt_metadata_niches')->row()->niche_name;
      if(!empty($word->contest_type_id))
        $type = $this->db->select('name')->where('id', $word->contest_type_id)->get('dt_project_types')->row()->name;
      $data['keywords'][$word->url_fragment] = (empty($word->geographic) ? '' : ' '.ucwords(strtolower($word->geographic))).(empty($niche) ? '' : ' '.ucwords(strtolower($niche))).(empty($type) ? '' : ' '.ucwords(strtolower($type)));
    }

    $data['contestObject'] = $this->project;
    $data['entryObject'] = $this->entry;

    $data['view'] = 'scalable-content/contest-page';
    $data['assets'] = get_assets('scalable-content/contestPage');
    $data['page_title'] = 'Browse Designers &amp; Projects by Skill';
    $data['page_description'] = 'Browse Design Projects from over 50 categories, including Logo Design, Website Design, Book Cover Design, Business Card Design - and many more.';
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

    if(empty($keyword)) {
      redirect('skills');
      return;
    } else {
      $id = $keyword->id;
      //send all non design skill pages to a 404
      if($type === 'skill' && !empty($keyword->category_id) && $keyword->category_id != 25)
        show_404();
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
          $this->db->where_in('fr_jobs.id NOT', $jobList);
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
            $this->db->where_in('fr_jobs.id NOT', $jobList);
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
            $this->db->where_in('fr_jobs.id NOT', $jobList);
          }
          $jobs = array_merge($jobs, $jobs = $this->db->select('id')->where('category_id IS NOT NULL')->where($jobWhere)->order_by($jobOrder)->get('fr_jobs')->result());
          break;
        case 2:
          if(!empty($jobs))
          {
            foreach ($jobs as $job) {
              $jobList[]=$job->id;
            }
            $this->db->where_in('fr_jobs.id NOT', $jobList);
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
      $this->db->select('DISTINCT users.id AS user_id', false)->join('users', 'mkt_metadata_source_id = users.id')->where(array('mkt_metadata_type_id' => 3, 'mkt_metadata_niche_id' => $id))->where('users.private', 0)->order_by('users.rating_provider desc, profile_completeness desc')->from('mkt_metadata_all_niches');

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
        $this->db->where_in('seo_keywords.id NOT', $keywordList);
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
    $data['data'] = json_encode( $data );
    $this->load->view('ajax-response', $data);
  }
}
?>