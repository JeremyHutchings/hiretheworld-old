<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the subcategory model
 *
 * This class manages the table for subcategories.
 *
 * @package HTW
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
	 * @return {array} : a list of subcategories satisfying given filters
	 */
	public function get($category = null, $freelanceReadyOnly = false)
	{
		$conditions = array('category_id' => $category);
		if ( $freelanceReadyOnly ) $conditions['fr_ready'] = 1;
    return parent::get($conditions, array('display_order' => 'asc', 'name' => 'asc'));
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
	 * works with jobs related to this subcategory
	 *
	 * @return {mixed}
	 */
	protected function queryJobs($function)
	{
    $ci = &get_instance();
    $ci->load->model('job', 'job', true);
    return $ci->job->$function(array(
      'status'         => 'open',
      'deleted'        => 0,
      'private'        => 0,
      'subcategory_id' => $this->id
    ));
	}

  /**
   * Returns the number of jobs that are open and has this subcategory.
   *
   * @return integer
   */
	public function numberOfJobs()
	{
    return $this->queryJobs('count');
	}

  /**
   * Returns the jobs that are open and has this subcategory.
   *
   * @return {array: stdClass} (fr_jobs)
   */
	public function jobs()
	{
    return $this->queryJobs('get');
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
