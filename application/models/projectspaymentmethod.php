<?php
/**
 * the projects payment method model
 *
 * This class manages the table of projects payment methods.
 *
 * @package HTW
 * @subpackage Finance
 */
class ProjectsPaymentMethod extends BaseModel
{
  // db attributes
  /** @var integer project payment id */
  var $id;
  /** @var integer */
  var $project_id;
  /** @var integer */
  var $payment_method_id;
  /** @var integer (through ip2long) */
  var $ip_addr;
  /** @var float */
  var $ip_lat;
  /** @var float */
  var $ip_long;
  /** @var float */
  var $confidence;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** projects_payment_methods constructor */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'projects_payment_methods';
  }

  /**
   * load by project id and payment method id
   *
   * @param integer
   * @param integer
   * @return mixed bool|object
   */
  public function loadByIds($project_id, $payment_method_id)
  {
    return $this->read(array('project_id' => $project_id, 'payment_method_id' => $payment_method_id));
  }

  /**
   * project payment methods are always valid for now because they
   * should only take input from the system
   */
  public function validateChild()
  {
    $valid = true;
    return $valid;
  }

}
