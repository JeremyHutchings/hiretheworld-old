<?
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
  var $experience;
  /** @var integer */
  var $category_id;
  /** @var string */
  var $description;
  /** @var string */
  var $last_used;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_LEVELS = array(1=>'Familiar', 2=>'Good', 3=>'Very good', 4=>'Proficient', 5=>'Expert');

  /** skills constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'skills';
  }

  /**
   * Returns the skill with the name $name.
   *
   * @param string $name : The name used to read the skill entry
   *
   * @return @todo
   */
  public function readByName($name)
  {
    $result = $this->db->from($this->_table)->where('name', $name)->get()->row_array();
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
      $CI = & get_instance();
      $CI->load->model('category', $name, true);
      $CI->$name->read($this->category_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
  }

  /**
   * Returns all skill entries where the category id is not null.
   *
   * @return {array} : stdClass (skill)
   */
  public function all()
  {
    return $this->db->where('category_id IS NOT NULL')->group_by('name')->get($this->_table)->result();
  }
  
  public function categorySkills($category_id)
  {
    return $this->db->where('category_id IS NOT NULL')
      ->order_by('category_id = '.$category_id, 'desc')
      ->order_by('name', 'asc')
      ->group_by('name')
      ->get($this->_table)->result();
  }

  /**
   * Returns the number of jobs with this skill.
   *
   * @return integer
   */
  public function numberOfJobs()
  {
    $index = '_jobs_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->join('fr_jobs_skills', 'fr_jobs_skills.job_id=fr_jobs.id')->where('fr_jobs.private = 0 AND fr_jobs.deleted = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND fr_jobs_skills.skill_id = '.$this->id)->group_by('fr_jobs.id')->count_all_results('fr_jobs');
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
    $index = '_jobs_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('job', $name, true);
      $this->$index = $this->db->select('fr_jobs.*')->join('fr_jobs_skills', 'fr_jobs_skills.job_id=fr_jobs.id')->where('fr_jobs.private = 0 AND fr_jobs.deleted = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND fr_jobs_skills.skill_id = '.$this->id)->group_by('fr_jobs.id')->get('fr_jobs')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns the number of contractors with this skill.
   *
   * @return integer
   */
  public function numberOfContractors()
  {
    $index = '_number_of_contractors_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_contractors =
        $this->db->join('users_skills', 'users_skills.user_id=users.id')
        ->join('users_types', 'users_types.user_id=users.id')
        ->where('users_types.type = '.htw_user::$_USER_TYPES['Provider'].' AND users_skills.skill_id = '.$this->id.' AND users.search_accept = 1')
        ->group_by('users.id')
        ->count_all_results('users');
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns contractors with this skill.
   *
   * @return array : stdClass (users)
   */
  public function contractors()
  {
    $index = '_contractors_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_contractors =
        $this->db->select('users.*')
        ->join('users_types', 'users_types.user_id=users.id')
        ->join('users_skills', 'users_skills.user_id=users.id')
        ->where('users_types.type = '.htw_user::$_USER_TYPES['Provider'].' AND users_skills.skill_id = '.$this->id)
        ->group_by('users.id')->get('users')
        ->result();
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
}