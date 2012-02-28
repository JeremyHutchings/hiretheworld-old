<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the withdrawal model
 *
 * This class manages the table for withdrawals.
 *
 * @package Application
 * @subpackage Models
 */
class Withdrawal extends BaseModel
{
  // db attributes;
  /** @var integer withdrawals id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var float */
  var $amount;
  /** @var integer */
  var $method_id;
  /** @var datetime */
  var $date;
  /** @var integer */
  var $status;
  /** @var integer */
  var $invoice_id;

  var $usernames = array();
  var $users = array();
  var $user_ids = array();

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_METHODS = array(
    array('name'=>'PayPal', 'type'=>1, 'fee'=>1, 'start_date'=>'2010-12-15', 'end_date'=>'2011-11-02'),
    array('name'=>'Payoneer', 'type'=>2, 'fee'=>10, 'start_date'=>'2010-12-15', 'end_date'=>'2011-11-02'),
    array('name'=>'Western Union', 'type'=>3, 'fee'=>10, 'start_date'=>'2010-12-15', 'end_date'=>'2011-11-02'),
    array('name'=>'PayPal', 'type'=>1, 'fee'=>1, 'start_date'=>'2011-11-03', 'end_date'=>null),
    array('name'=>'Payoneer', 'type'=>2, 'fee'=>1, 'start_date'=>'2011-11-03', 'end_date'=>null),
    array('name'=>'Western Union', 'type'=>3, 'fee'=>5, 'start_date'=>'2011-11-03', 'end_date'=>null)
  );
  /** @var static array */
  static $_STATUS = array('Requested'=>1, 'Processed'=>2, 'Cancelled'=>3);

  static $_LOG_TYPES = array(
      'withdraw_request'         => 115, //User is requesting withdrawal of money in their account. User id, method name, and amount in message text
      'withdraw_processed'       => 116, //User's withdrawal request has been processed. User id, method name, and amount in message text. Handled in admin controller
  );

  /** withdrawals constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'withdrawals';
  }

  /**
   * Returns the withdrawal fee based on the payment type (i.e. PayPal, Payoneer).
   * Returns '0' on if payment type is not set.
   *
   * @param integer $type
   *
   * @return integer
   */
  public function fee($type, $date = null)
  {
    if( is_null($date) )
      $date = time();
    else
      $date = strtotime( $date );
    foreach( self::$_METHODS as $method )
    {
      $start_date = strtotime( $method['start_date'] );
      $end_date = strtotime( $method['end_date'] );
      if( $method['type'] == $type and $start_date <= $date and ( is_null($method['end_date']) or $end_date >= $date ) )
        return $method['fee'];
    }
    return 0;
  }

  /**
   * Returns the withdrawal method of this withdrawal.
   *
   * @return WithdrawalMethod Object
   */
  public function method()
  {
    $index = '_method_'.$this->method_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('withdrawalmethod', $name, true);
      $CI->$name->read($this->method_id);
      $this->$index = $CI->$name;
    }
    return $this->$index;
  }

  /**
   * Return withdrawal fees within a time range.
   *
   * @param datetime $start_date
   * @param datetime $end_date
   *
   * @return integer
   */
  public function fees($start_date, $end_date)
  {
    $index = '_withdrawal_fees_'.$start_date.'_'.$end_date;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('withdrawal', $name, true);
      $fees = 0;
      $withdrawals = $this->db->where( array('date >='=>$start_date, 'date <'=>$end_date) )->get('withdrawals')->result();
      foreach( $withdrawals as $withdrawal )
      {
        $ci->$name->load($withdrawal);
        $fees += $ci->$name->fee( $ci->$name->method()->type, $withdrawal->date );
      }
      $this->$index = $fees;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Gets the owner of this withdrawal.
   *
   * @return HTW_User Object
   */
  public function owner()
  {
    $index = '_owner_'.$this->user_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('htw_user', $name, true);
      $CI->$name->read($this->user_id);
      $this->$index = $CI->$name;
      $this->_custom_vars[$index] = true;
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
    if( !$this->_ov->is_natural_no_zero( $this->user_id) )
    {
      $this->session->set_validationmsg('User ID is required');
      $valid = false;
    }
    if( !$this->_ov->valid_money( $this->amount) )
    {
      $this->session->set_validationmsg('Invalid amount');
      $valid = false;
    }
    if( !$this->_ov->is_numeric_not_required( $this->method_id ) )
    {
      $this->session->set_validationmsg('Invalid method ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->date ) )
    {
      $this->session->set_validationmsg('Date is required');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime( $this->date) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->status) )
    {
      $this->session->set_validationmsg('Status is required');
      $valid = false;
    }
    return $valid;
  }
}
