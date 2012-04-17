<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the education model
 *
 * This class manages the table of educations.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation
 */
class Education extends BaseModel
{
  // db attributes;
  /** @var integer education id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $school;
  /** @var string */
  var $area_of_study;
  /** @var string */
  var $degree;
  /** @var string */
  var $start_date;
  /** @var string */
  var $end_date;
  /** @var string */
  var $description;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named fr_users_education
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_users_education';
  }

  /**
   * returns the start date of the education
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
   * returns the end date of the education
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
    if( !$this->_ov->max_length( $this->school, 150 ) )
    {
      $this->session->set_validationmsg('School cannot exceed max length of 150');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->area_of_study, 250 ) )
    {
      $this->session->set_validationmsg('Area of study cannot exceed max length of 250');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->degree, 30 ) )
    {
      $this->session->set_validationmsg('Degree cannot exceed max length of 30');
      $valid = false;
    }
    if( !$this->_ov->valid_date_not_required( $this->start_date ) )
    {
      $this->session->set_validationmsg('Invalid start date');
      $valid = false;
    }
    if( !$this->_ov->valid_date_not_required( $this->end_date ) )
    {
      $this->session->set_validationmsg('Invalid end date');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->description, 500 ) )
    {
      $this->session->set_validationmsg('Description cannot exceed max length of 500');
      $valid = false;
    }
    return $valid;
  }
}