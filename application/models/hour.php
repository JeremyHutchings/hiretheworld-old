<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the hour model
 *
 * This class manages the table of hours.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation
 */
class Hour extends BaseModel
{
  // db attributes;
  /** @var integer hour id */
  var $id;
  /** @var integer */
  var $amount;
  /** @var string */
  var $date;
  /** @var integer */
  var $assignment_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named fr_hours
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_hours';
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->amount ) )
    {
      $this->session->set_validationmsg('Amount is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_money( $this->amount ) )
    {
      $this->session->set_validationmsg('Invalid amount');
      $valid = false;
    }
    if( !$this->_ov->required( $this->date ) )
    {
      $this->session->set_validationmsg('Date is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_datetime( $this->date ) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    if( !$this->_ov->required( $this->assignment_id ) )
    {
      $this->session->set_validationmsg('Assignment is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->assignment_id ) )
    {
      $this->session->set_validationmsg('Invalid assignment');
      $valid = false;
    }
    return $valid;
  }
}