<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the projecttype model
 *
 * This class manages the table for dt_project_types.
 *
 * @package Application
 * @subpackage Models
 */
class ProjectType extends BaseModel
{
  // db attributes;
  /** @var integer dt_project_types id */
  var $id;
  /** @var integer */
  var $category_id;
  /** @var string */
  var $name;
  /** @var string */
  var $url_name;
  /** @var string */
  var $hash_tag;
  /** @var string */
  var $description;
  /** @var float */
  var $minimum_price;
  /** @var string */
  var $type_url;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** dt_project_types constructor */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'dt_project_types';
  }

  /**
   * Returns all contest project types
   */
  public static function contestTypes()
  {
    return self::scache(__METHOD__, function() {
      $ci = &get_instance();
      $ci->db->select('t.*')->from('dt_project_types AS t')->join('categories AS c', 't.category_id = c.id AND c.type = 3');
      return $ci->db->get()->result();
    }, func_get_args());
  }

  /**
   * Returns the category of the project.
   *
   * @return Category object
   */
  public function category()
  {
    return $this->getRelatedModel('category', 'category_id');
  }

  /**
   * Returns the number of projects, filtered by $status if set.
   *
   * @param string $status
   *
   * @return integer
   */
  public function numberOfProjects($status = null)
  {
    $ci = &get_instance();

    $index = '_number_of_projects_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $conditions['deleted'] = 0;
      $conditions['project_type_id'] = $this->id;
      $conditions['start_date !='] = 'null';
      if( $status == 'open' )
        $conditions['ADDDATE(dt_projects.start_date, dt_projects.length) >'] = dbtime();
      $this->$index = $ci->db->from('dt_projects')->where( $conditions )->count_all_results();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns projects, filtered by $status if set.
   *
   * @param string $status
   *
   * @return array : stdClass (fr_projects)
   */
  public function projects($status = null)
  {
    $ci = &get_instance();

    $index = '_projects_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $conditions['deleted'] = 0;
      $conditions['project_type_id'] = $this->id;
      $conditions['start_date !='] = 'null';
      if( $status == 'open' )
        $conditions['ADDDATE(dt_projects.start_date, dt_projects.length) >'] = dbtime();
      $this->$index = $ci->db->from('dt_projects')->where( $conditions )->get()->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns whether the project type is printed
   *
   * @return boolean
   */
  public function isPrintedType()
  {
    return (strtolower($this->name) == 'print' ||
       strtolower($this->name) == 'clothing' ||
       strtolower($this->name) == 'business card' ||
       strtolower($this->name) == 'book cover' ||
       strtolower($this->name) == 'packaging');
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->category_id) )
    {
      $this->session->set_validationmsg('Category ID is required');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 25 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 25');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->description, 100 ) )
    {
      $this->session->set_validationmsg('Description cannot exceed max length of 100');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->minimum_price) )
    {
      $this->session->set_validationmsg('Minimum price is required');
      $valid = false;
    }
    return $valid;
  }
}
