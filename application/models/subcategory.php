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
  /** @var {integer} subcategory id */
  var $id;
  /** @var {string} subcategory name */
  var $name;
  /** @var {integer} id of the parent category */
  var $category_id;
  /** @var {integer} a flag indicating if the subcategory is ready to be used in the Freelance project or not */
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
	 * Returns a list of all subcategories filtered by given parameters
	 *
	 * @param {mixed} $category : parent category object or ID
	 * @param {mixed} $freelanceReadyOnly : a freelance readiness flag
	 *
	 * @return {array} : a list of subcategories satisfying giving filters
	 */
	public function get($category = null, $freelanceReadyOnly = false)
	{
		$filterCategory = $this->prepareFilter( $category );
		$index = 'list_'.(isset($filterCategory)?$filterCategory:'none');
		if ( $freelanceReadyOnly ) $index .= '_ready';

		if ( !isset($this->_custom_vars[$index]) )
		{
			if ( isset($filterCategory) )
			{
				if ( is_numeric($filterCategory) ) $this->db->where( 'subcategories.category_id = '.$filterCategory );
				else $this->db->where( 'subcategories.category_id in ('.$filterCategory.')' );
			}

			if ( $freelanceReadyOnly ) $this->db->where( 'subcategories.fr_ready = 1' );

			$this->_custom_vars[$index] = $this->db->from( $this->_table )->order_by( 'name','ASC' )->get()->result();
		}
		return $this->_custom_vars[$index];
	}

  /**
   * Returns the category object this subcategory belongs to.
   *
   * @return {object} : Category
   */
  public function category()
  {
    return $this->getRelatedModel('category', 'category_id');
  }

  /**
   * Returns the number of jobs that are open and has this subcategory.
   *
   * @return integer
   */
  public function numberOfJobs()
  {
    $CI = &get_instance();
    $CI->load->model('job', 'job', true);
    return $CI->job->count( null, job::$_STATUS['open'], null, $this->id );
  }

  /**
   * Returns the jobs that are open and has this subcategory.
   *
   * @return {array: stdClass} (fr_jobs)
   */
  public function jobs()
  {
    $CI = &get_instance();
    $CI->load->model('job', 'job', true);
    return $CI->job->get( null, 'open', null, $this->id );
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
    if( !$this->_ov->is_natural_no_zero( $this->category_id ) )
    {
      $this->session->set_validationmsg('Invalid category ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->fr_ready ) )
    {
      $this->session->set_validationmsg('Unable to determine if the category is Freelance-ready');
      $valid = false;
    }
    return $valid;
	}
}