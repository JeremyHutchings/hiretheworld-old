<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the people filters model
 *
 * This class manages the table of filters for browse people.
 *
 * @package Application
 * @subpackage Models
 */
class ProjectFilter extends BaseModel
{
  // db attributes;
  /** @var integer */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $name;
  /** @var string - json object */
  var $contest_types;
  /** @var string - json object */
  var $categories;
  /** @var string - json object */
  var $skills;
  /** @var string : hourly / fixed budget type */
  var $job_type;
  /** @var integer */
  var $min_budget;
  /** @var integer */
  var $max_budget;
  /** @var string - json object */
  var $status;
  /** @var string */
  var $search_term;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named expenses
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'project_filters';

    // need constants from the SystemProject class
    $ci = &get_instance();
    $ci->load->model_only(array('Category'));
    $ci->load->helper(array('array', 'encoding'));
  }

  /**
  * Creates db where statements based on the current filter
  *
  */
  private function filterDB()
  {
    $ci = &get_instance();

    /*Checks if all categories is checked, and if it is, loads the skills, if any, in the all categories skill box
    * Otherwise, iterates through list of categories selected and if they have skills selected, add the skills to the skill list
    * and if no skills are selected, add the category to the category list. Then do a where category in category list OR skills in skill list.
    * This is so, when you select a category box and pick skills, it no longer adds every user with skills in that category anymore */
    if(!empty($this->categories))
    {
      $job_where = '(projects.project_type = 3';
      $categories = json_decode($this->categories, true);
      if(!empty($this->skills))
      {
        $skills = json_decode($this->skills, true);
      }
      if(!empty($categories['all']) && !empty($skills['all']))
      {
        $skill_ids = array_keys($skills['all']);
        $job_where .= ' AND fr_jobs_skills.skill_id IN ('.implode(',', $skill_ids).')';
      }
      elseif(empty($categories['all']))
      {
        $skill_ids = array();
        foreach($categories as $category_id => $value) {
          if(empty($skills[$category_id]))
            $category_ids[] = $category_id;
          else
            $skill_ids = array_merge($skill_ids, array_keys($skills[$category_id]));
        }
        if(empty($skill_ids))
        {
          $job_where .= ' AND projects.project_subcategory_id IN ('.implode(',', $category_ids).')';
        }
        else
        {
          if(empty($category_ids))
            $job_where .= ' AND fr_jobs_skills.skill_id IN ('.implode(',', $skill_ids).')';
          else
            $job_where .= ' AND (projects.project_subcategory_id IN ('.implode(',', $category_ids).') OR fr_jobs_skills.skill_id IN ('.implode(',', $skill_ids).'))';
        }
      }

      if(!empty($this->job_type))
        $job_where .= ' AND fr_jobs.type = "'.$this->job_type.'"';

      $job_where .= ')';
    }

    if(!empty($this->contest_types))
    {
      $contest_where = '(projects.project_type = 2';
      $types = json_decode($this->contest_types, true);
      //if the design index is set, then we want all contests and don't have to do anything
      if(empty($types['design']))
      {
        $contest_where .= ' AND projects.project_subcategory_id IN ('.implode(',', array_keys($types)).')';
      }
      $contest_where .= ')';
    }

    if(!empty($job_where) && !empty($contest_where))
      $ci->db->where('('.$job_where.' OR '.$contest_where.')');
    elseif(!empty($job_where))
      $ci->db->where($job_where);
    elseif(!empty($contest_where))
      $ci->db->where($contest_where);

    if(!empty($this->min_budget) && $this->min_budget > 1)
      $min_budget = 'project_amount >= '.$this->min_budget;

    if(!empty($this->max_budget) && $this->max_budget < 5000)
      $max_budget = 'project_amount <= '.$this->max_budget;

    if(!empty($min_budget) && !empty($max_budget))
      $ci->db->where('(('.$min_budget.' AND '.$max_budget.') OR project_amount IS NULL)');
    elseif(!empty($min_budget))
      $ci->db->where('('.$min_budget.' OR project_amount IS NULL)');
    elseif(!empty($max_budget))
      $ci->db->where('('.$max_budget.' OR project_amount IS NULL)');

    if(!empty($this->status))
    {
      $status = array_keys(json_decode($this->status, true));
      $ci->db->where_in('projects.project_global_status', $status);
    }
    else
    {
      $ci->db->where_in('projects.project_global_status', array(2, 4, 8, 16));
    }

    if(!empty($this->search_term))
    {
      $ci->db->where('projects.project_name LIKE "%'.preg_replace('/\W/', '', $this->search_term).'%"');
    }

  }

  public function getProjects($offset = 0, $limit = 10)
  {
    $ci = &get_instance();

    $this->filterDB();
    return $ci->db->select('DISTINCT project_id', false)
                    ->join('fr_jobs_skills', 'projects.project_job_id = fr_jobs_skills.job_id AND projects.project_type = 3', 'left')
                    ->join('fr_jobs', 'projects.project_job_id = fr_jobs.id', 'left')
                    ->where(array('project_visible' => 1, 'project_deleted' => 0))->where('project_date IS NOT NULL')
                    ->order_by('project_global_status ASC, project_featured DESC, project_modified DESC')->limit($limit, $offset)->get('projects')->result();
  }

  public function countProjects()
  {
    $ci = &get_instance();

    $this->filterDB();
    return $ci->db->select('count(DISTINCT project_id) AS cnt', false)
                    ->join('fr_jobs_skills', 'projects.project_job_id = fr_jobs_skills.job_id AND projects.project_type = 3', 'left')
                    ->join('fr_jobs', 'projects.project_job_id = fr_jobs.id', 'left')
                    ->where(array('project_visible' => 1, 'project_deleted' => 0))->where('project_date IS NOT NULL')
                    ->get('projects')->row()->cnt;
  }

  /**
   * automatically create a filter based on category, skills
   *
   *
   * @return boolean true if automatic filter was applied
   */
  private function autoFilter($name)
  {
    $this->name = $name;
    $ci = &get_instance();

    $name = html_entity_decode($name);

    $typedName = explode('-', $name, 2);

    switch ($typedName[0]) {
      case 'contest':
        if(empty($typedName[1]))
        {
          $this->contest_types = json_encode(array('design' => 'design'));
          return true;
        }
        $tempContestType = $ci->load->model_temp('projecttype', true);
        $contestType = $tempContestType->get(array('type_url' => $typedName[1]));
        if(!empty($contestType))
        {
          $this->contest_types = json_encode(array($contestType[0]->id => $contestType[0]->id));
          return true;
        }
        break;
      case 'userfilter':
        if(empty($typedName[1]))
          return false;
        $userFilter = explode('-', $typedName[1], 2);
        if(!empty($userFilter))
        {
          $userFilter = $ci->db->join('users', 'users_filters.user_id = users.id')->where(array('users.user_name' => $userFilter[0], 'name' => $userFilter[1]))->get('users_filters')->row();
          if(!empty($userFilter))
          {
            $this->makeFromUserFilter($userFilter);
            return true;
          }
        }
        break;

        case 'search':
        if(empty($typedName[1]))
          return false;
        $this->search_term = $typedName[1];
        $this->categories = json_encode(array('all' => 'all'));
        $this->contest_types = json_encode(array('design' => 'design'));
        return true;
        break;

      case 'freelance':
        if(empty($typedName[1]))
        {
          $this->categories = json_encode(array('all' => 'all'));
          return true;
        }
        $name = $typedName[1];
        break;
    }

    $tempCategory = $ci->load->model_temp('Category', true);
    $category = $tempCategory->get(array('category_url' => $name));
    if(!empty($category))
    {
      $this->categories = json_encode(array($category[0]->id => $category[0]->id));
      return true;
    }

    $tempSkill = $ci->load->model_temp('Skill', true);
    $skill = $tempSkill->get(array('skill_url' => $name));
    if(!empty($skill) && !empty($skill[0]->category_id))
    {
      $this->categories = json_encode(array($skill[0]->category_id => $skill[0]->category_id));
      $this->skills = json_encode(array($skill[0]->category_id => array($skill[0]->id => $skill[0]->id)));
      return true;
    }

    return false;
  }

  /**
   * load default filter settings, attempts to load and autofilter first.
   * If we want to add more default filters, switch off name into names that are all uppercase to distinguish from autofilters
   * returns the resulting filter
   *
   * @param string  name of default setting
   *
   * @return peoplefilter  This filter
   */
  public function defaultFilter($name = null)
  {
    if(!empty($name) && strtoupper($name) != $name && $this->autoFilter($name))
      return $this;

    $this->name = $name;
    switch ($name) {
      case 'DESIGN':
        $this->contest_types = json_encode(array('design' => 'design'));
        break;
      case 'FREELANCE':
        $this->categories = json_encode(array('25' => '25'));
        break;
      case 'OPEN':
        $this->categories = json_encode(array('25' => '25'));
        $this->contest_types = json_encode(array('design' => 'design'));
        $this->status = json_encode(array('2' => '2', '4' => '4'));
        break;
      default:
        $this->name = 'ALL';
        $this->categories = json_encode(array('25' => '25'));
        $this->contest_types = json_encode(array('design' => 'design'));
        break;
    }

    return $this;
  }

  /**
  * Makes a filter based on the post data from the browse projects page
  * Returns the resulting filter
  *
  * @param array  The post data from the browse projects page
  *
  * @return projectfilter  This filter
  */
  public function makeFilterFromPost($post)
  {
    if(!empty($post['all_categories']))
    {
      $this->categories = json_encode(array('25' => '25'));
      if(!empty($post['all_skills']))
      {
        foreach ($post['all_skills'] as $skill_id) {
          $skills['all'][$skill_id] = $skill_id;
        }
      }
    }
    elseif(!empty($post['categories']))
    {
      $this->categories = json_encode($post['categories']);

      if(!empty($post['skills']))
      {
        foreach ($post['categories'] as $category_id => $value) {
          if(!empty($post['skills'][$category_id]))
          {
            foreach ($post['skills'][$category_id] as $skill_id) {
              $skills[$category_id][$skill_id] = $skill_id;
            }
          }
        }
      }
    }

    if(!empty($skills))
    {
      $this->skills = json_encode($skills);
    }

    if(!empty($post['design_contests']))
    {
      if(!empty($post['contest_type']))
      {
        $this->contest_types = json_encode($post['contest_type']);
      }
      else
      {
        $this->contest_types = json_encode(array('design' => 'design'));
      }
    }

    if(!empty($post['job_type']))
      $this->job_type = $post['job_type'];

    if(!empty($post['budget_range']))
    {
      $range = explode(',', $post['budget_range']);
      $this->min_budget = $range[0];
      $this->max_budget = $range[1];
    }

    if(!empty($post['open']) && empty($post['closed']))
    {
      $this->status = json_encode(array(2 => 2, 4 => 4));
    }
    elseif(!empty($post['closed']) && empty($post['open']))
    {
      $this->status = json_encode(array(8 => 8, 16 => 16));
    }

    if(!empty($post['search-term']))
      $this->search_term = $post['search-term'];

    return $this;
  }

  public function makeFilterForUser($user)
  {
    $skill_ids = array();
    $category_ids = array();
    foreach ($user->skills() as $skill) {
      $skill_ids[$skill->category_id][$skill->id] = $skill->id;
      $category_ids[$skill->category_id] = $skill->category_id;
    }

    if(!empty($skill_ids))
    {
      $this->categories = json_encode($category_ids);
      $this->skills = json_encode($skill_ids);
    }

    return $this;
  }

  public function makeFromUserFilter($userFilter)
  {
    $ci = &get_instance();
    $ci->load->model_only(array('UserFilter'));

    if(!empty($userFilter->subcategory_list_contest))
    {
      $contestCategories = json_decode($userFilter->subcategory_list_contest, true);
      if(isset($contestCategories[0]))
      {
        $contest_types = array('design' => 'design');
      }
      else
      {
        $contest_types = array();
        if(!empty($contestCategories[3]))
        {
          if($contestCategories[3] == 3)
          {
            $contest_types = array('design' => 'design');
          }
          else
          {
            foreach ($contestCategories[3] as $typeArray) {
              $contest_types = $contest_types + $typeArray;
            }
          }
        }
      }
      $this->contest_types = json_encode($contest_types);
    }

    if(!empty($userFilter->subcategory_list_freelance))
    {
      $freelanceCategories = json_decode($userFilter->subcategory_list_freelance, true);
      if(isset($freelanceCategories[0]))
      {
        $this->categories = json_encode(array('25' => '25'));
      }
      elseif(!empty($freelanceCategories))
      {
        $this->categories = json_encode($freelanceCategories);
      }
    }

    if(!empty($userFilter->amount_low) && $userFilter->amount_low >= 0)
      $this->min_budget = $userFilter->amount_low;

    if(!empty($userFilter->amount_high) && $userFilter->amount_high >= 0)
      $this->max_budget = $userFilter->amount_high;

    if(!empty($userFilter->global_status_mask))
    {
      if($userFilter->global_status_mask == UserFilter::getStatusGroup('OPEN'))
      {
        $this->status = json_encode(array(2 => 2, 4 => 4));
      }
      elseif($userFilter->global_status_mask == UserFilter::getStatusGroup('CLOSE'))
      {
        $this->status = json_encode(array(8 => 8, 16 => 16));
      }
    }
    return $this;
  }
}