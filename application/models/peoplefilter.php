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
  var $rating;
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

  /**
   * automatically create a filter based on category/skills
   *
   *
   * @return boolean true if automatic filter was applied
   */
  private function autoFilter($name)
  {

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
    $this->name = 'ALL';
    $this->categories = json_encode(array('all' => 1));
    $this->min_hourly = 0;
    $this->max_hourly = 200;
  }
}