<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the organisation model
 *
 * This class manages the table for organisations.
 *
 * @package Application
 * @subpackage Models
 */
class Organisation extends BaseModel
{
  // db attributes;
  /** @var integer organisations id */
  var $id;
  /** @var string */
  var $name;
  /** @var integer */
  var $location_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** organisation constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'organisations';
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
    if( !$this->_ov->is_natural_no_zero_not_required( $this->location_id ) )
    {
      $this->session->set_validationmsg('Invalid location');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->default ) )
    {
      $this->session->set_validationmsg('Invalid default');
      $valid = false;
    }
    return $valid;
  }
}