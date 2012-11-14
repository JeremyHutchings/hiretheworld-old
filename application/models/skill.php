<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the skill model
 *
 * This class manages the table for skills.
 *
 * @package Application
 * @subpackage Models
 */
class Skill extends BaseModel
{
  // db attributes;
  /** @var integer skills id */
  var $id;
  /** @var string */
  var $name;
  /** @var integer */
  var $level;
  /** @var integer */
  var $category_id;
  /** @var string */
  var $skill_url;
  /** @var boolean */
  var $in_li;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_LEVELS = array(1=>'Beginner', 2=>'Intermediate', 3=>'Advanced', 4=>'Expert');

  /** skills constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'skills_and_subcategories';
  }

  /**
   * Returns the skill with the name $name.
   *
   * @param string $name : The name used to read the skill entry
   */
  public function readByName($name)
  {
    $ci = &get_instance();

    $result = $ci->db->from($this->_table)->where('name', $name)->get()->row_array();
    $this->populate($result);
  }

  /**
   * Returns the skill with skill_url $name
   *
   * @param string
   */
  public function readByUrl($name)
  {
    $ci = &get_instance();

    $result = $ci->db->from($this->_table)->where('skill_url', $name)->get()->row_array();
    $this->populate($result);
  }

  /**
   * Returns the category object associated with the skill.
   *
   * @return Category object @todo
   */
  public function category()
  {
    $index = '_category_'.$this->category_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('category', $name, true);
      $ci->$name->read($this->category_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->$name;
    }
    return $this->$index;
  }

  /**
   * Returns all skill entries where the category id is not null.
   *
   * @return {array} : stdClass (skill)
   */
  public function all( $for_dc = false )
  {
    $ci = &get_instance();

    if( $for_dc )
      $ci->db->where('dc_ready', 1);
    return $ci->db->where('category_id IS NOT null')->group_by('name')->get($this->_table)->result();
  }

  public function categorySkills($category_id, $includeOthers = true)
  {
    $ci = &get_instance();

    if($includeOthers)
      $ci->db->where('category_id IS NOT null');
    else
      $ci->db->where('category_id', $category_id);

    return $ci->db->order_by('category_id', 'desc')
      ->order_by('name', 'asc')
      ->get($this->_table)->result();
  }

  public function skillsWithUsers($category_id = null, $browse = true)
  {
    $ci = &get_instance();

    if($browse)
      $ci->db->where('avatar_blurb_count >', 0);
    else
      $ci->db->where('count >', 0);

    if(empty($category_id))
      $ci->db->where('category_id IS NOT NULL');
    else
      $ci->db->where('category_id', $category_id);

    return $ci->db->join('bp_skill_user_count', 'bp_skill_user_count.skill_id = skills_and_subcategories.id')
      ->order_by('name', 'asc')
      ->get($this->_table)->result();
  }

  /**
   * Returns the number of jobs with this skill.
   *
   * @return integer
   */
  public function numberOfJobs()
  {
    $ci = &get_instance();

    $index = '_jobs_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $ci->db->join('fr_jobs_skills', 'fr_jobs_skills.job_id=fr_jobs.id')->where('fr_jobs.private = 0 AND fr_jobs.deleted = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND fr_jobs_skills.skill_id = '.$this->id)->group_by('fr_jobs.id')->count_all_results('fr_jobs');
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns jobs with this skill.
   *
   * @return array : stdClass (fr_jobs)
   */
  public function jobs()
  {
    $ci = &get_instance();

    $index = '_jobs_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('job', $name, true);
      $this->$index = $ci->db->select('fr_jobs.*')->join('fr_jobs_skills', 'fr_jobs_skills.job_id=fr_jobs.id')->where('fr_jobs.private = 0 AND fr_jobs.deleted = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND fr_jobs_skills.skill_id = '.$this->id)->group_by('fr_jobs.id')->get('fr_jobs')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->name, 50 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->category_id ) )
    {
      $this->session->set_validationmsg('Invalid category ID');
      $valid = false;
    }
    return $valid;
  }

  public function setSkillURL()
  {
    $this->skill_url = self::generateURL($this->name);
  }

  public static function generateURL($skillName = null)
  {
    if(empty($skillName))
      return '';
    $skill_url = str_replace(array('，','&','#'), array(',','and','-sharp'), $skillName);
    $skill_url = str_replace(array(' etc...', ' etc..', ' etc', '....', '...', '..', ':'), '', $skill_url);
    $skill_url = str_replace(array(',', ' ', '\'', '/', '--', '--', '!', '(', ')', '--'), '-', $skill_url);
    return $skill_url;
  }
}