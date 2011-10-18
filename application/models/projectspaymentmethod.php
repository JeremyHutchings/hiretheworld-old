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
   * calculate confidence from ip address and payment method
   *
   * Sets ip address, ip_lat, ip_long, and confidence.
   *
   * If $ip_addr is null, use the current client address.
   *
   * @param object
   * @param string
   */
  public function calculateConfidence($paymentMethod, $ip_addr = null)
  {
    $ci = & get_instance();
    $ip_addr = (is_null($ip_addr)) ? $ci->input->ip_address() : $ip_addr;

    // ip validation
    $this->ip_addr = ip2long($ip_addr);

    if ($paymentMethod->ip_addr == $ip_addr)
    {
      $this->ip_lat = $paymentMethod->ip_lat;
      $this->ip_long = $paymentMethod->ip_long;
      $this->confidence = 1.0;
    }
    else
    {
      $ci->load->library('ip_validation');

      // choose the highest confidence we have: either by ip or
      // billing address
      $ci->ip_validation->confidence_coordinates($ip_addr, $paymentMethod->ip_lat, $paymentMethod->ip_long);
      $data_ip = $ci->ip_validation->data_confidence();
      $ci->ip_validation->confidence_coordinates($ip_addr, $paymentMethod->geo_lat, $paymentMethod->geo_long);
      $data_geo = $ci->ip_validation->data_confidence();

      $this->ip_lat = $data_ip->ip_lat;
      $this->ip_long = $data_ip->ip_long;
      $this->confidence = ($data_ip->confidence > $data_geo->confidence) ? $data_ip->confidence : $data_geo->confidence;

      $this->confidence = (is_null($this->confidence)) ? 0.0 : $this->confidence;
    }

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
