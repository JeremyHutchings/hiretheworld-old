<?
/**
 * the subcategory model
 *
 * This class manages the table for subcategories.
 *
 * @package application
 * @subpackage models
 */
class SubCategory extends BaseModel
{
  // db attributes;
  /** @var integer subcategories id */
  var $id;
  /** @var string */
  var $name;
  /** @var integer */
  var $category_id;
  /** @var integer a flag indicating if the subcategory is ready to be used in the Freelance project or not */
  var $fr_ready;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** subcategories constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'subcategories';
  }

  /**
   * Returns the category object this subcategory belongs to.
   *
   * @return array : stdClass (category)
   */
  public function category()
  {
    $index = '_category_'.$this->category_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('category',$name,true);
      $CI->$name->read($this->category_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
  }

  /**
   * Returns the number of jobs that are open and has this subcategory.
   *
   * @return integer
   */
  public function numberOfJobs()
  {
    $index = '_number_of_jobs_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index =
        $this->db->select('count(distinct fr_jobs.id) as num')
                 ->where('fr_jobs.private = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND fr_jobs.subcategory_id = '.$this->id)
                 ->get('fr_jobs')->row()->num;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns the jobs that are open and has this subcategory.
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
      $CI->load->model('job',$name,true);
      $this->$index = $this->db->select('fr_jobs.*')->where('fr_jobs.private = 0 AND fr_jobs.status = '.job::$_STATUS['open'].' AND fr_jobs.subcategory_id = '.$this->id)->group_by('fr_jobs.id')->get('fr_jobs')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns the number of contractors and grouped in this subcategory.
   *
   * @return integer
   */
  public function numberOfContractors()
  {
    $index = '_number_of_contractors'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index =
        $this->db->select('count(distinct users.id) as numrows',false)
        ->join('users_subcategories','users_subcategories.user_id=users.id')
        ->join('users_types','users_types.user_id=users.id')
        ->where('users_types.type = '.htw_user::$_USER_TYPES['Provider'].' AND users_subcategories.subcategory_id = '.$this->id.' AND users.search_accept = 1')
        ->get('users')
        ->row()->numrows;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns contractors and grouped in this subcategory.
   *
   * @return array : stdClass (users)
   */
  public function contractors()
  {
    $index = '_contractors'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index =
        $this->db->select('users.*')
        ->join('users_subcategories','users_subcategories.user_id=users.id')
        ->join('users_types','users_types.user_id=users.id')
        ->where('users_types.type = '.htw_user::$_USER_TYPES['Provider'].' AND users_subcategories.subcategory_id = '.$this->id)
        ->group_by('users.id')->get('users')
        ->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

	public function validate()
	{
	
		// add in validation rules
	
		/*$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'ID', 'is_natural_no_zero');
		...
		return ( $this->form_validation->run() );*/
		
		return true; // delete when validation rules exists
	}
}
?>