<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class unverified_payments extends BaseModel
{
  // db attributes;
  var $id;
  var $payment_method_id;
  var $project_id;
  var $amount;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'unverified_payments';
  }

  /**
   * create an unverified payment record and immediately save it
   *
   * @param integer
   * @param integer
   * @param float
   */
  public static function log_unverified_payments($payment_method_id, $project_id, $amount)
  {
    $self = new self;

    $self->payment_method_id = $payment_method_id;
    $self->project_id = $project_id;
    $self->amount = $amount;

    $self->save();
  }

  /**
   * delete all unverified payments associated with $payment_method_id
   *
   * @param integer
   */
  public static function clear_unverified_payments($payment_method_id)
  {
    $self = new self;
    $ci = &get_instance();

    $ci->db->delete($self->_table, array('payment_method_id' => $payment_method_id));
  }

  /**
   * returns the total unverified payments associated with $project_id
   *
   * Return false if there are no unverified amounts associated with the
   * project_id.
   *
   * @param integer
   * @return float|false
   */
  public static function project_unverified_amount($project_id)
  {
    $self = new self;
    $ci = &get_instance();

    $amount = $ci->db->select_sum('amount')->where('project_id', $project_id)->get($self->_table)->row()->amount;

    return (empty($amount) || ($amount == 0)) ? false : floatval($amount);
  }

  /**
   * unverified_payments is an internal model: no need to validate
   */
  public function validateChild()
  {
    return true;
  }

}
