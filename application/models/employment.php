<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the employment model
 *
 * This class manages the table of employments.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation
 */
class Employment extends BaseModel
{
  // db attributes;
  /** @var integer employment id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $position;
  /** @var string */
  var $start_date;
  /** @var string */
  var $end_date;
  /** @var string */
  var $company;
  /** @var string */
  var $description;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named fr_users_employments
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_users_employments';
  }

  /**
   * returns the start date of the employment
   *
   * @param object $type
   * @return string
   */
  function start($type)
  {
    if( is_null($this->start_date) )
      return '';
    if( $type == 'month')
      return date('n', strtotime($this->start_date));
    elseif( $type == 'year')
      return date('Y', strtotime($this->start_date));
  }

  /**
   * returns the end date of the employment
   *
   * @param object $type
   * @return string
   */
  function end($type)
  {
    if( is_null($this->end_date) )
      return '';
    if($type == 'month')
      return date('n', strtotime($this->end_date));
    elseif( $type == 'year' )
      return date('Y', strtotime($this->end_date));
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->user_id ) )
    {
      $this->session->set_validationmsg('User is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user');
      $valid = false;
    }
    if( !$this->_ov->required( $this->position ) )
    {
      $this->session->set_validationmsg('Position is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->position, 50 ) )
    {
      $this->session->set_validationmsg('Position cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->required( $this->start_date ) )
    {
      $this->session->set_validationmsg('Start date is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_date( $this->start_date ) )
    {
      $this->session->set_validationmsg('Invalid start date');
      $valid = false;
    }
    if( !$this->_ov->valid_date_not_required( $this->end_date ) )
    {
      $this->session->set_validationmsg('Invalid end date');
      $valid = false;
    }
    if( !$this->_ov->required( $this->company ) )
    {
      $this->session->set_validationmsg('Company is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->company, 150 ) )
    {
      $this->session->set_validationmsg('Company cannot exceed max length of 150');
      $valid = false;
    }
    if( !$this->_ov->required( $this->description ) )
    {
      $this->session->set_validationmsg('Company is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->description, 500 ) )
    {
      $this->session->set_validationmsg('Company cannot exceed max length of 500');
      $valid = false;
    }
    return $valid;
  }
}