<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the country model
 *
 * This class manages the table of countries.
 *
 * @package HTW
 * @todo verification of documentation
 */
class Country extends BaseModel
{
  // db attributes;
  /** @var integer country id */
  var $id;
  /** @var string */
  var $name;
  /** @var string */
  var $code;
  /** @var string */
  var $country_code;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named countries
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'countries';
  }

  /**
   * returns the country flag image file name
   *
   * @return string
   */
  function flag()
  {
    return strtolower($this->code.'_small.png');
  }

  /**
   * Reads the values of the database row in based on the country code or id
   *
   */
  function readByCode($code)
  {
    $ci = &get_instance();

    if(is_numeric($code))
      $ci->db->where(array('id' => $code));
    else
      $ci->db->where(array('code' => $code));
    $this->load( $ci->db->get($this->_table)->row() );
  }

  /**
   * Overwriting the all function to exclude the unkown country
   */
  public function all($return_type = 'object', $order_by = null)
  {
    $ci = &get_instance();

    $ci->db->where(array('code !=' => 'ZZ'));
    return parent::all($return_type, $order_by);
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->code ) )
    {
      $this->session->set_validationmsg('Code is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->code, 2 ) )
    {
      $this->session->set_validationmsg('Code cannot exceed max length of 2');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 60 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 60');
      $valid = false;
    }
    return $valid;
  }

  public function countryDropDownList($selectOne = true)
  {
    $countries = $this->all('object', array('name'=>'ASC'));
    if($selectOne)
      $temp[''] = 'Select One ...';
    /*$temp['0233'] = 'United States';
    $temp['039'] = 'Canada';
    $temp['0247'] = 'United Kingdom';
    $temp['-'] = '&mdash;';*/
    foreach($countries as $country)
      $temp[$country->id] = $country->name;

    return $temp;
  }
}
