<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the vt_entry_vote model
 *
 * This class manages the table of vt_entries_votes.
 *
 * @package Application
 * @subpackage Models
 */
class VT_Entry_Vote extends BaseModel
{
  // db attributes;
  var $id;
  var $entry_id;
  var $user_id;
  var $ip;
  var $rating;
  var $date;
  var $voter_type;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  static $_VOTER_TYPES = array(
    array(
      'id'=>1,
      'name'=>'non-member',
      'points'=>array('1'=>1, '2'=>2, '3'=>3, '4'=>4, '5'=>5)),
    array(
      'id'=>2,
      'name'=>'member',
      'points'=>array('1'=>1, '2'=>2, '3'=>4, '4'=>10, '5'=>20)),
    array(
      'id'=>3,
      'name'=>'active',
      'points'=>array('1'=>1, '2'=>2, '3'=>10, '4'=>25, '5'=>50))
    );

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_entries_votes';
  }

  public function voterType($name)
  {
    foreach (self::$_VOTER_TYPES as $type)
    {
      $type = (object) $type;
      if ($type->name == $name)
      {
        return $type;
      }
    }

    // NEEDS RETURN
  }

  public function points()
  {
    foreach (self::$_VOTER_TYPES as $type)
    {
      if ($this->voter_type == $type['id'])
      {
        return $type['points'][$this->rating];
      }
    }

    // NEEDS RETURN
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
		if( !$this->_ov->is_natural_no_zero( $this->entry_id ) )
		{
			$this->session->set_validationmsg('Entry ID is required');
			$valid = false;
		}
		if( !$this->_ov->is_natural_no_zero_not_required( $this->user_id ) )
		{
			$this->session->set_validationmsg('User ID is required');
			$valid = false;
		}
		if( !$this->_ov->required( $this->ip ) )
    {
      $this->session->set_validationmsg('IP is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->ip, 40 ) )
    {
      $this->session->set_validationmsg('IP cannot exceed max length of 40');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->rating ) )
    {
      $this->session->set_validationmsg('Rating is required');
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
    if( !$this->_ov->is_natural_no_zero_not_required( $this->voter_type ) )
    {
      $this->session->set_validationmsg('Invalid voter type');
      $valid = false;
    }
    return $valid;
	}
}