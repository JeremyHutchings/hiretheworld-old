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
    $this->name = 'test';
    $this->categories = json_encode(array(1 => 1, 9 => 1));
    $this->skills = json_encode(array(1 => array(2 => 1, 2372 => 1), 9 => array(1969 => 1, 2313 => 1)));
    $this->countries = json_encode(array(3 => 1, 10 => 1));
    $this->rating = 2;
    $this->min_hourly = 50;
    $this->max_hourly = 100;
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
    if(!empty($name))
      return $this->autoFilter($name);
    $this->name = 'ALL';
    $this->categories = json_encode(array('all' => 1));
    $this->min_hourly = 0;
    $this->max_hourly = 200;
  }
}