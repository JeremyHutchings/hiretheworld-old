<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the expense model
 *
 * This class manages the table of expenses.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation
 */
class Expense extends BaseModel
{
  // db attributes;
  /** @var integer expense id */
  var $id;
  /** @var integer */
  var $category_id;
  /** @var float */
  var $amount;
  /** @var string */
  var $date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named expenses
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'expenses';
  }
  
  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->category_id ) )
    {
      $this->session->set_validationmsg('Category is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->category_id ) )
    {
      $this->session->set_validationmsg('Invalid category');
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
    return $valid;
  }
}