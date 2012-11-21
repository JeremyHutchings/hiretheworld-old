<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class Budget_types extends BaseModel
{
  // db attributes;
  var $id;
  var $site;
  var $name;
  var $code;
  var $fee;
  var $deposit;
  var $min_length;
  var $max_length;
  var $prize_multiplier;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'budget_types';
  }

  /**
   * returns an array of all budget types
   *
   * @param integer $type
   * @return array: array
   */
  public function all()
  {
    $ci = &get_instance();

    return $ci->db->get($this->_table)->result_array();
  }

  /**
   * returns an individual budget type
   *
   * @param integer $type
   * @return array: array
   */
  public function get($budget_type_id)
  {
    $ci = &get_instance();

    return $ci->db->get_where($this->_table, array('id' => $budget_type_id))->row_array();
  }

  /**
  *
  * returns the sum of the fee and the deposit
  * for this budget type
  *
  */
  public function amount( $user = null )
  {
    if( empty( $user ) )
    {
      $ci = &get_instance();
      $user = $ci->auth_user;
    }
    if( count( $user->paymentMethods('active') ) === 0 && count( $user->paymentMethods('inProgress') ) === 0 )
      return $this->fee + $this->deposit;
    else
      return $this->fee;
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
    elseif( !$this->_ov->max_length( $this->name, 255 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 255');
      $valid = false;
    }
    if( !$this->_ov->valid_money_not_required( $this->fee ) )
    {
      $this->session->set_validationmsg('Invalid fee');
      $valid = false;
    }
    if( !$this->_ov->required( $this->min_length ) )
    {
      $this->session->set_validationmsg('Minimum length is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural( $this->min_length ) )
    {
      $this->session->set_validationmsg('Invalid minimum length');
      $valid = false;
    }
    if( !$this->_ov->required( $this->max_length ) )
    {
      $this->session->set_validationmsg('Maximum length is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural( $this->max_length ) )
    {
      $this->session->set_validationmsg('Invalid maximum length');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->prize_multiplier ) )
    {
      $this->session->set_validationmsg('Invalid multiplier');
      $valid = false;
    }
    return $valid;
  }
}
