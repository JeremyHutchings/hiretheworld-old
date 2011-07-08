<?
/**
 * the category model
 *
 * This class manages the table of categories.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation
 */
class Category extends BaseModel
{
  // db attributes;
  /** @var integer category id */
  var $id;
  /** @var string */
  var $name;
  /** @var integer */
  var $type;
  /** @var integer a flag indicating if the category is ready to be used in the Freelance project or not */
  var $fr_ready;

  /** Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var array */
  static $_TYPES = array('category'=>1,'skill'=>2,'dt_project'=>3,'expense'=>4,'video_spec'=>5,'video_genre'=>6, 'rating'=>7, 'idea_contest'=>8, 'video_contest'=>9);

  /**
   * calls parent constructor to construct a table named categories
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'categories';
  }

  /**
   * returns subcategories based on the category
   *
   * @return array: stdObject
   */
  public function subCategories($freelanceReadyOnly = false)
  {
    $index = '_subcategories_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if ($freelanceReadyOnly)
        $result = $this->db->where( array('category_id'=>$this->id, 'fr_ready' => 1) )->get('subcategories');
      else
        $result = $this->db->where( array('category_id'=>$this->id) )->get('subcategories');
      $this->_custom_vars[$index] = true;
      $this->$index = $result->result();
    }
    return $this->$index;
  }

  /**
   * returns skills based on the category
   *
   * @return array: stdObject
   */
  public function skills()
  {
    if( !isset($this->_custom_vars['_skills']) )
    {
      $this->_skills = $this->db->where( array('category_id'=>$this->id) )->get('skills')->result();
      $this->_custom_vars['_skills'] = true;
    }
    return $this->_skills;
  }

  /**
   * returns an array (of objects by default) of categories with a specified type
   *
   * @param integer $type
   * @return array: stdObject or pure array
   */
  public function all($type, $freelanceReadyOnly = false)
  {
    $condition = array('type'=>$type);
    if ($freelanceReadyOnly)
    {
      $condition['fr_ready'] = 1;
    }

    return parent::get($condition);
  }

  /**
   * returns the number of jobs
   *
   * @return integer
   */
  public function numberOfJobs()
  {
    $index = '_number_of_jobs_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $this->has('subcategory') )
      {
        $this->$index =
          $this->db->select('count(distinct fr_jobs.id) as num')
          ->join('subcategories','fr_jobs.subcategory_id = subcategories.id')
          ->join('categories','categories.id = subcategories.category_id')
          ->where('fr_jobs.private = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND categories.id = '.$this->id)
          ->get('fr_jobs')->row()->num;
      }
      else
      {
        $this->$index =
          $this->db->select('count(distinct fr_jobs.id) as num')
          ->join('fr_jobs_skills','fr_jobs_skills.job_id = fr_jobs.id')
          ->join('skills','skills.id = fr_jobs_skills.skill_id')
          ->where('fr_jobs.private = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND skills.category_id = '.$this->id)
          ->get('fr_jobs')->row()->num;
      }

      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns jobs of a category or subcategory
   *
   * @return array: stdObject
   */
  public function jobs()
  {
    $index = '_jobs_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $this->has('subcategory') )
      {
        $this->$index = $this->db->select('fr_jobs.*')->join('subcategories','fr_jobs.subcategory_id = subcategories.id')->join('categories','categories.id = subcategories.category_id')->where('fr_jobs.private = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND categories.id = '.$this->id)->group_by('fr_jobs.id')->get('fr_jobs')->result();
      }
      else
      {
        $this->$index = $this->db->select('fr_jobs.*')->join('fr_jobs_skills','fr_jobs_skills.job_id = fr_jobs.id')->join('skills','skills.id = fr_jobs_skills.skill_id')->where('fr_jobs.private = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND skills.category_id = '.$this->id)->group_by('fr_jobs.id')->get('fr_jobs')->result();
      }

      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns the number of contractors
   *
   * @return integer
   */
  public function numberOfContractors()
  {
    $index = '_number_of_contractors_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $this->has('subcategory') )
      {
        $this->$index = $this->db->select('count(distinct users.id) as numrows',false)
        ->join('users_subcategories','users_subcategories.user_id=users.id')
        ->join('subcategories','users_subcategories.subcategory_id = subcategories.id')
        ->join('categories','categories.id = subcategories.category_id')
        ->join('users_types','users_types.user_id = users.id')
        ->where('users_types.type ='.htw_user::$_USER_TYPES['Provider'].' AND categories.id = '.$this->id.' AND users.search_accept = 1')
        ->get('users')
        ->row()->numrows;
      }
      else
      {
        $this->$index = $this->db->select('count(distinct users.id) as numrows',false)
        ->join('users_skills','users_skills.user_id = users.id')
        ->join('skills','skills.id = users_skills.skill_id')
        ->join('users_types','users_types.user_id = users.id')
        ->where('users_types.type = '.htw_user::$_USER_TYPES['Provider'].' AND skills.category_id = '.$this->id.' AND users.search_accept = 1')
        ->get('users')
        ->row()->numrows;
      }

      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns contractors of a category or subcategory
   *
   * @return array: stdObject
   */
  public function contractors()
  {
    $index = '_contractors_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $this->has('subcategory') )
      {
        $this->$index =
          $this->db->select('users.*')
          ->join('users_subcategories','users_subcategories.user_id=users.id')
          ->join('subcategories','users_subcategories.subcategory_id = subcategories.id')
          ->join('categories','categories.id = subcategories.category_id')
          ->join('users_types','users_types.user_id = users.id')
          ->where('users_types.type ='.htw_user::$_USER_TYPES['Provider'].' AND categories.id = '.$this->id)
          ->group_by('users.id')->get('users')
          ->result();
      }
      else
      {
        $this->$index =
          $this->db->select('users.*')
          ->join('users_skills','users_skills.user_id = users.id')
          ->join('skills','skills.id = users_skills.skill_id')
          ->join('users_types','users_types.user_id = users.id')
          ->where('users_types.type = '.htw_user::$_USER_TYPES['Provider'].' AND skills.category_id = '.$this->id)
          ->group_by('users.id')->get('users')
          ->result();
      }

      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns if there is a subcategory of a specified type
   *
   * @param string $type
   * @return boolean true if there is at least one subcategory with the id
   */
  public function has($type)
  {
    if( $type == 'subcategory' )
    {
      return $this->db->where('subcategories.category_id = '.$this->id)->get('subcategories')->num_rows() > 0;
    }

    // NEEDS RETURN
  }


  /**
   * returns project types based on the category
   *
   * @return string
   */
  public function projectTypes()
  {
    $index = '_projectTypes_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('projectType',$name,true);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name->get( array('category_id'=>$this->id) );
    }
    return $this->$index;
  }

  public function videoSpecs()
  {
    $index = '_video_specs'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $this->$index = $this->db->where( array('category_id'=>$this->id) )->get('video_specs')->result();
    }
    return $this->$index;
  }

  public function is($type_name)
  {
    return self::$_TYPES[$type_name] == $this->type;
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 50 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->required( $this->type ) )
    {
      $this->session->set_validationmsg('Type is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->type ) )
    {
      $this->session->set_validationmsg('Invalid Type');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->fr_ready ) )
    {
      $this->session->set_validationmsg('Unable to determine if the Category is Freelance-ready');
      $valid = false;
    }
    return $valid;
  }
}