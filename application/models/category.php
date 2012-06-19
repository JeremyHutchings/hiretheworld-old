<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the category model
 *
 * This class manages the table of categories.
 *
 * @package HTW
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
	/** @var string */
	var $category_url;

	/** Any NON-DB Attribute MUST start with _
	/** @var string table name */
	var $_table;
	/** @var array */
	static $_TYPES = array(
    'category'      =>1,
    'skill'         =>2,
    'dt_project'    =>3,
    'expense'       =>4,
    'video_spec'    =>5,
    'video_genre'   =>6,
    'rating'        =>7,
    'idea_contest'  =>8,
    'video_contest' =>9,
    'viral_contest' =>10
  );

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
    $CI = &get_instance();
    $CI->load->model('subcategory', 'subcategory', true);
    return $CI->subcategory->get( $this->id, $freelanceReadyOnly );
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

  /** Loads the category object based on the name field.
   * @param string $name
   */
  public function readByName($name)
  {
    $this->load( $this->db->where( array('name'=>$name) )->get($this->_table)->row() );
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
    $order_by = array('display_order' => 'ASC');
		if ($freelanceReadyOnly)
		{
			$condition['fr_ready'] = 1;
		}

		return parent::get($condition, $order_by);
	}

	/**
	 * works with jobs related to this category
	 *
	 * @return {mixed}
	 */
	protected function queryJobs($function)
	{
    $CI = &get_instance();
    $CI->load->model('job', 'job', true);
    return $CI->job->$function(array(
      'status'         => 'open',
      'deleted'        => 0,
      'private'        => 0,
      'category_id'    => $this->id
    ));
	}

	/**
	 * returns the number of jobs related to this category
	 *
	 * @return integer
	 */
	public function numberOfJobs()
	{
    return $this->queryJobs('count');
	}

	/**
	 * returns jobs of a category
	 *
	 * @return array: stdObject
	 */
	public function jobs()
	{
    return $this->queryJobs('get');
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
			$CI->load->model('projectType', $name, true);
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

  /**
   * returns a string representation of this object
   */
  function name()
  {
    return $this->name;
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
			$this->session->set_validationmsg('Invalid type');
			$valid = false;
		}
		if( !$this->_ov->is_natural_not_required( $this->fr_ready ) )
		{
			$this->session->set_validationmsg('Unable to determine if the category is Freelance-ready');
			$valid = false;
		}
		return $valid;
	}
}
