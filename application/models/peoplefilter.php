<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the people filters model
 *
 * This class manages the table of filters for browse people.
 *
 * @package Application
 * @subpackage Models
 */
class PeopleFilter extends BaseModel
{
  // db attributes;
  /** @var integer */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $name;
  /** @var string - json object */
  var $categories;
  /** @var string - json object */
  var $skills;
  /** @var string - json object */
  var $countries;
  /** @var integer */
  var $min_hourly;
  /** @var integer */
  var $max_hourly;
  /** @var string */
  var $search_term;
  /** @var datetime */
  var $created;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  var $_bp_categories;
  var $_bp_skills;

  /**
   * calls parent constructor to construct a table named expenses
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'people_filters';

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
    /*Checks if all categories is checked, and if it is, loads the skills, if any, in the all categories skill box
    * Otherwise, iterates through list of categories selected and if they have skills selected, add the skills to the skill list
    * and if no skills are selected, add the category to the category list. Then do a where category in category list OR skills in skill list.
    * This is so, when you select a category box and pick skills, it no longer adds every user with skills in that category anymore */
    if(!empty($this->categories))
    {
      $categories = json_decode($this->categories, true);
      if(!empty($this->skills))
      {
        $skills = json_decode($this->skills, true);
      }
      if(!empty($categories['all']) && !empty($skills['all']))
      {
        $skill_ids = array_keys($skills['all']);
        $this->db->where_in('users_skills.skill_id', $skill_ids);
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
          $this->db->where_in('bp_categories.category_id', $category_ids);
        }
        else
        {
          if(empty($category_ids))
            $this->db->where_in('users_skills.skill_id', $skill_ids);
          else
            $this->db->where('(bp_categories.category_id IN ('.implode(',', $category_ids).') OR users_skills.skill_id IN ('.implode(',', $skill_ids).'))');
        }
      }
    }

    $this->_bp_categories = (empty($category_ids)) ? null : $category_ids;
    $this->_bp_skills = (empty($skill_ids)) ? null : $skill_ids;

    if(!empty($this->min_hourly) && $this->min_hourly > 1)
      $this->db->where('hourly_rate >=', $this->min_hourly);

    if(!empty($this->max_hourly) && $this->max_hourly < 200)
      $this->db->where('hourly_rate <=', $this->max_hourly);

    if(!empty($this->countries))
      $this->db->where_in('country_id', array_keys(json_decode($this->countries, true)));

    if(!empty($this->search_term))
    {
      $query = array();
      foreach (explode(' ', str_replace('-', ' ', $this->search_term)) as $term) {
        $term = preg_replace('/\W/', '', $term);
        $query[] = 'bp_search_terms.search_terms LIKE "%'.$term.'%"';
      }

      if(!empty($query))
        $this->db->where('('.implode(' AND ', $query).')');
    }

  }

  /**
  * Joins needed for the filterDB function
  *
  * @return Object ci db obj
  **/
  protected function filterJoins()
  {
    return $this->db->join('bp_addresses', 'bp_user_stats.user_id = bp_addresses.user_id', 'left')
      ->join('bp_categories', 'bp_user_stats.user_id = bp_categories.user_id', 'left')
      ->join('users_skills', 'bp_user_stats.user_id = users_skills.user_id', 'left')
      ->join('bp_search_terms', 'bp_user_stats.user_id = bp_search_terms.user_id')
      ->where(array('freelancer' => 1, 'has_avatar' => 1, 'has_blurb' => 1))
      ->from('bp_user_stats');
  }

  /**
  * Gets a list of users based on this filter
  * @param int  the offset of the list for pagination
  * @param int  the limit of the list for pagination
  *
  * @return array  returns an array of user ids
  */
  public function getUsers($offset = null, $limit = 10)
  {
    $ci = &get_instance();
    $bp_sort = $ci->load->model_temp('bp_sort', true);

    // setSearchSkills needs to be called first because it does its own
    // database queries, and we don't want to conflict with filterDB
    $bp_sort->setSearchSkills($this->search_term);

    $this->filterDB();
    $this->filterJoins()->select('DISTINCT bp_user_stats.user_id', false);

    $bp_sort->setCategories($this->_bp_categories);
    $bp_sort->setSkills($this->_bp_skills, true);

    $bp_sort->initProfile('overall');

    $result = $bp_sort->runSort($offset, $limit);
    return $result;
  }

  /**
  * Counts the number of users who fit under this filter
  *
  * @return int  the number of users who are in this filter
  */
  public function countUsers()
  {
    if( ENVIRONMENT == 'testing')
    {
      return $this->db->select('count(*) AS cnt')->get('users')->row()->cnt;
    }

    $this->filterDB();
    return $this->filterJoins()->select('count(DISTINCT bp_user_stats.user_id) AS cnt', false)->get()->row()->cnt;
  }

  /**
   * automatically create a filter based on category, skills or country
   *
   * @return boolean true if automatic filter was applied
   */
  private function autoFilter($name)
  {
    $ci = &get_instance();

    $name = html_entity_decode($name);

    $typedName = explode('-', $name, 2);

    switch ($typedName[0]) {
        case 'search':
        if(empty($typedName[1]))
          return false;
        $this->search_term = str_replace('-', ' ', $typedName[1]);
        $this->categories = json_encode(array('all' => 'all'));
        return true;
        break;
    }

    $tempCountry = $ci->load->model_temp('Country', true);
    $country = $tempCountry->get(array('name' => str_replace('-', ' ', $name)));
    if(!empty($country))
    {
      $this->categories = json_encode(array('all' => 'all'));
      $this->countries = json_encode(array($country[0]->id => $country[0]->id));
      return true;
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
      if($ci->db->select('count(*) AS cnt')->where(array('id' => $skill[0]->category_id, 'fr_ready' => 1))->get('categories')->row()->cnt > 0)
      {
        $this->categories = json_encode(array($skill[0]->category_id => $skill[0]->category_id));
        $this->skills = json_encode(array($skill[0]->category_id => array($skill[0]->id => $skill[0]->id)));
      }
      else
      {
        $this->categories = json_encode(array('all' => 'all'));
        $this->skills = json_encode(array('all' => array($skill[0]->id => $skill[0]->id)));
      }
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
    //add different default fitlers here
    switch ($name) {
      default:
        $this->categories = json_encode(array('all' => 'all'));
        break;
    }

    return $this;
  }

  /**
  * Returns true if this is the default filter
  *
  * @return Bool true if default filter
  **/
  private function isDefault()
  {
    return ($this->categories == json_encode(array('all' => 'all')) && empty($this->skills) && empty($this->countries) && empty($this->search_term) && empty($this->min_hourly) && (empty($this->max_hourly) || $this->max_hourly == 200));
  }

  /**
  * Makes a filter based on the post data from the browse people page
  * Returns the resulting filter
  *
  * @param array  The post data from the browse people page
  *
  * @return peoplefilter  This filter
  */
  public function makeFilterFromPost($post)
  {
    if(!empty($post['all_categories']))
    {
      $this->categories = json_encode(array('all' => 'all'));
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
      $this->skills = json_encode($skills);

    if(!empty($post['hourly_range']))
    {
      $range = explode(',', $post['hourly_range']);
      $this->min_hourly = $range[0];
      $this->max_hourly = $range[1];
    }

    if(!empty($post['countries']))
    {
      foreach ($post['countries'] as $country_id) {
        $countries[$country_id] = $country_id;
      }
      $this->countries = json_encode($countries);
    }

    if(!empty($post['search-term']))
      $this->search_term = str_replace('-', ' ', $post['search-term']);

    if(!empty($post['user_id']))
      $this->user_id = $post['user_id'];

    $this->created = date('Y-m-d H:i:s');

    if(!$this->isDefault())
      $this->save();

    return $this;
  }
}