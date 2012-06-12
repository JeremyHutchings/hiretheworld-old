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

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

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

  private function filterDB()
  {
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
          $this->db->where_in('bp_skills.category_id', $category_ids);
        }
        else
        {
          if(empty($category_ids))
            $this->db->where_in('users_skills.skill_id', $skill_ids);
          else
            $this->db->where('(bp_skills.category_id IN ('.implode(',', $category_ids).') OR users_skills.skill_id IN ('.implode(',', $skill_ids).'))');
        }
      }
    }

    if(!empty($this->min_hourly) && $this->min_hourly > 0)
      $this->db->where('hourly_rate >=', $this->min_hourly);

    if(!empty($this->max_hourly) && $this->max_hourly < 200)
      $this->db->where('hourly_rate <=', $this->max_hourly);

    if(!empty($this->countries))
      $this->db->where_in('country_id', array_keys(json_decode($this->countries, true)));
  }

  public function getUsers($offset = null)
  {
    $this->filterDB();    

    return $this->db->select('DISTINCT bp_user_stats.user_id', false)
                    ->join('bp_addresses', 'bp_user_stats.user_id = bp_addresses.user_id', 'left')
                    ->join('bp_skills', 'bp_user_stats.user_id = bp_skills.user_id', 'left')
                    ->join('users_skills', 'bp_user_stats.user_id = users_skills.user_id', 'left')
                    ->where(array('has_avatar' => 1, 'has_blurb' => 1))
                    ->limit(10, $offset)->get('bp_user_stats')->result();
  }

  public function countUsers()
  {
    $this->filterDB();

    return $this->db->select('count(DISTINCT bp_user_stats.user_id) AS cnt', false)
                    ->join('bp_addresses', 'bp_user_stats.user_id = bp_addresses.user_id', 'left')
                    ->join('bp_skills', 'bp_user_stats.user_id = bp_skills.user_id', 'left')
                    ->join('users_skills', 'bp_user_stats.user_id = users_skills.user_id', 'left')
                    ->where(array('has_avatar' => 1, 'has_blurb' => 1))
                    ->get('bp_user_stats')->row()->cnt;
  }

  /**
   * automatically create a filter based on category/skills
   *
   *
   * @return boolean true if automatic filter was applied
   */
  private function autoFilter($name)
  {
    $this->name = $name;
    $ci = &get_instance();

    $tempCategory = $ci->load->model_temp('Category', true);
    $category = $tempCategory->get(array('category_url' => $name));
    if(!empty($category))
    {
      $this->categories = json_encode(array($category[0]->id => 1));
      return true;
    }

    $tempCountry = $ci->load->model_temp('Country', true);
    $country = $tempCountry->get(array('name' => str_replace(array('-', '[', ']'), array(' ', '(', ')'), $name)));
    if(!empty($country))
    {
      $this->categories = json_encode(array('all' => 1));
      $this->countries = json_encode(array($country[0]->id => 1));
      return true;
    }

    $tempSkill = $ci->load->model_temp('Skill', true);
    $skill = $tempSkill->get(array('skill_url' => $name));
    if(!empty($skill) && !empty($skill[0]->category_id))
    {
      $this->categories = json_encode(array($skill[0]->category_id => 1));
      $this->skills = json_encode(array($skill[0]->category_id => array($skill[0]->id => 1)));
      return true;
    }
    else 
    {
      $this->name = 'ALL';
      $this->categories = json_encode(array('all' => 1));
      return false;
    }
  }

  /**
   * load default filter settings
   *
   * Default filters can be embedded inside longer strings.  In that
   * case, the default filter name will be enclosed inside parentheses.
   *
   * @param string name of default setting
   */
  public function defaultFilter($name = null)
  {
    if(!empty($name) && strtoupper($name) != $name)
    {
      $this->autoFilter($name);
    }
    else
    {
      $this->name = 'ALL';
      $this->categories = json_encode(array('all' => 1));
    }
    return $this;
  }

  public function makeFilterFromPost($post)
  {
    if(!empty($post['all_categories']))
    {
      $this->categories = json_encode(array('all' => 1));
      if(!empty($post['all_skills']))
      {
        foreach ($post['all_skills'] as $skill_id) {
          $skills['all'][$skill_id] = 1;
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
              $skills[$category_id][$skill_id] = 1;
            }
          }
        }
      }
    }

    if(!empty($skills))
    {
      $this->skills = json_encode($skills);
    } 

    if(!empty($post['hourly_range']))
    {
      $range = explode(',', $post['hourly_range']);
      $this->min_hourly = $range[0];
      $this->max_hourly = $range[1];
    }

    if(!empty($post['countries']))
    {
      foreach ($post['countries'] as $country_id) {
        $countries[$country_id] = 1;
      }
      $this->countries = json_encode($countries);
    }

    return $this;
  }
}