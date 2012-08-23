<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the location model
 *
 * This class manages the table for locations.
 *
 * @package Application
 * @subpackage Models
 */
class Location extends BaseModel
{
  // db attributes;
  /** @var integer locations id */
  var $id;
  /** @var string */
  var $name;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** locations constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'locations';
  }

  /**
   * Returns a list of organisations at this location.
   *
   * @return array : stdClass (organisations)
   */
  function organisations()
  {
    $ci = &get_instance();

    $index = '_organisations_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->db->where( array('location_id'=>$this->id, 'default'=>1) )->order_by('name', 'asc')->get('organisations')->result();
    }
    return $this->$index;
  }

  /**
   * Returns the number of organisations.
   *
   * @return integer
   */
  function numberOfOrganisations()
  {
    $ci = &get_instance();

    $index = '_number_of_organisations_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->db->where( array('location_id'=>$this->id, 'default'=>1) )->count_all_results('organisations');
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
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 250 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 250');
      $valid = false;
    }
    return $valid;
  }
}