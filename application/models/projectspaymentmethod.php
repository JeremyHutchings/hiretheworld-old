<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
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
  /** @var datetime */
  var $ip_date;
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
   * load first payment method of project id
   *
   * @param integer
   * @return mixed object|false
   */
  public function loadFirstProjectPaymentMethod($project_id)
  {
    $results = $this->db->where('project_id', $project_id)->order_by('id')->limit(1)->get($this->_table)->result_array();
    if (count($results))
    {
      $this->load($results[0]);
      return $this;
    }

    return false;
  }

  /**
   * calculate confidence from ip address and payment method
   *
   * Sets date, ip address, ip_lat, ip_long, and confidence.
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
    $this->ip_date = date('Y-m-d H:i:s');
    $this->ip_addr = ip2long($ip_addr);

    if ($paymentMethod->ip_addr == $this->ip_addr)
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
   * sets the confidence of a project payment method
   *
   * After setting the confidence of the payment method, also set the
   * connected payment method's confidence to the same value if the
   * payment method's confidence is lower.
   *
   * Return true if parent confidence has been set to a higher value.
   *
   * @param float
   * @param bool
   */
  public function setConfidence($confidence = 1.0)
  {
    if (!$this->exists())
    {
      return false;
    }

    // set own confidence
    $this->confidence = $confidence;
    if ($this->save())
    {
      // set parent confidence
      $ci = & get_instance();
      $paymentMethod = $ci->load->model_temp('PaymentMethod', true);

      $paymentMethod->read($this->payment_method_id);
      if ($confidence > $paymentMethod->confidence)
      {
        $paymentMethod->confidence = $confidence;
        $status = $paymentMethod->save();

        return ($status) ? true : false;
      }

    }

    return false;
  }

  /**
   * set confidences for all payment methods that share the same
   * system project id
   *
   * Takes in $project_id and $confidence, and returns true if all the
   * confidences have been successfully set.
   *
   * @param integer
   * @param float
   * @return bool
   */
  public static function setConfidences($project_id, $confidence = 1.0)
  {
    $temp = new self;
    $table = $temp->_table;

    $ci = & get_instance();
    $results = $ci->db->where('project_id', $project_id)->get($table)->result_array();

    $status = true;
    foreach ($results as $projectPaymentMethod)
    {
      $temp->load($projectPaymentMethod);
      $status &= $temp->setConfidence($confidence);
    }

    return $status;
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
