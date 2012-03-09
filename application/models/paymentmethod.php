<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the paymentmethod model
 *
 * This class manages the table for payment_methods.
 *
 * @package HTW
 * @subpackage Finance
 */
class PaymentMethod extends BaseModel
{
  // db attributes;
  /** @var integer payment_methods id */
  var $id;
  /** @var integer */
  var $type;
  /** @var string */
  var $identifier;
  /** @var string */
  var $code;
  /** @var integer */
  var $user_id;
  /** @var double */
  var $verification_amount;
  /** @var double */
  var $ratio_amt_1;
  /** @var double */
  var $ratio_amt_2;
  /** @var datetime */
  var $date;
  /** @var integer */
  var $status;
  /** @var integer */
  var $primary;
  /** @var integer */
  var $tried;
  /** @var integer */
  var $deleted;
  /** @var integer */
  var $external;
  /** @var integer */
  var $ip_addr;
  /** @var double */
  var $ip_lat;
  /** @var double */
  var $ip_long;
  /** @var float */
  var $confidence;
  /** @var double */
  var $geo_lat;
  /** @var double */
  var $geo_long;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_TYPES = array(
    1  =>array('name'=>'Master Card', 'code'=>'MC', 'external' => 0),
    2  =>array('name'=>'Visa Card', 'code'=>'VI', 'external' => 0),
    3  =>array('name'=>'American Express Card', 'code'=>'AM', 'external' => 0),
    4  =>array('name'=>'Diners Club Card', 'code'=>'DI', 'external' => 0),
    5  =>array('name'=>'Discover Card', 'code'=>'NN', 'external' => 0),
    6  =>array('name'=>'JCB Card', 'code'=>'JB', 'external' => 0),
    7  =>array('name'=>'Nextwave Card', 'code'=>'NW', 'external' => 0),
    8  =>array('name'=>'Sears Card', 'code'=>'SE', 'external' => 0),
    9  =>array('name'=>'Paypal', 'code'=>'PP', 'external' => 1),
    10 =>array('name'=>'Unknown', 'code'=>'UN', 'external' => 1)
  );
  /** @var static array */
  static $_MONTHS = array('01'=>'01', '02'=>'02', '03'=>'03', '04'=>'04', '05'=>'05', '06'=>'06', '07'=>'07', '08'=>'08', '09'=>'09', '10'=>'10', '11'=>'11', '12'=>'12');

  /** @var static array */
  // the preRatio state is for ratio verification payment methods that
  // fail the second charge
  static $_STATUSES = array(
    'unverified'  => 1,
    'inProgress'  => 4,
    'preRatio'    => 8,
    'active'      => 2
  );

  static $_LOG_TYPES = array(
      'new_payment_method'            => 100, //User has added a new payment method. User id in message text.
      'payment_method_verified'       => 101, //User's payment method has been verified. User id in message text
      'payment_method_deleted'        => 102, //User has deleted a payment method. User id in message text
      'payment_method_changed'        => 103, //User has changed their primary payment method. User id in message text
      'payment_method_auto'           => 105, //User has had their payment method automatically verified and made primary. User id in message text
      'payment_failure'               => 221  //A credit transfer failed to be funded. User id and current balance in message text
  );

  /** payment_methods constructor */
  function __construct()
  {
    parent::__construct();
    $this->status = self::$_STATUSES['unverified'];
    $this->_table = 'payment_methods';
  }

  /**********************************************
   * STATIC METHODS
   **********************************************/
  /**
   * @static getTypeByCode
   *
   * Returns the card type by matching with $code.
   *
   * @param string $code
   *
   * @return integer|false
   */
  public static function getTypeByCode($code)
  {
    foreach ( self::$_TYPES as $key => $type )
    {
      if( $type['code'] == $code )
      {
        return $key;
      }

    }
    return false;
  } // getTypeByCode

  /**
   * @static extractIdentifier
   *
   * Extracts the identifier from the card number.
   *
   * @param string $number
   *
   * @return string
   */
  public static function extractIdentifier($number)
  {
    return substr($number, -4, 4);
  } // extractIdentifier

  /**
   * converts status alias to status id
   *
   * @param {mixed} $status : a status to check
   */
  protected static function statusFilter( $status )
  {
    if( isset( $status ) and ($status != 'all') )
    {
      if (is_array($status))
      {
        $filter = array();
        foreach ($status as $cur)
        {
          $ret = self::statusFilter($cur);
          if( is_array($ret) ) $filter = array_merge($filter, $ret);
        }
        return $filter;
      }
      else
      {
        if( isset(self::$_STATUSES[$status]) )
          return array(self::$_STATUSES[$status]);
        elseif (is_numeric($status))
          return array($status);
      }
    }
    return array();
  }

  /**********************************************
   * METHODS
   **********************************************/
  /**
   * get
   *
   * Returns a list of all payment methods matching giving criteria
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of the primary flag field values by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array}
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null )
  {
    if( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);

    if( is_null($order_by) ) $order_by = array( 'primary'=>'desc', 'id'=>'asc' );
    if( !is_null($limit) )
    {
      if ( !is_null($start) ) $this->db->limit( $limit, $start );
      else $this->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by );
  } // get

  /**
   * returns the number of payment methods filtered by given parameters
   *
   * @param {array} $conditions : filters
   *
   * @return {integer}
   */
  public function count( $conditions = null )
  {
    if ( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);

    return parent::count( $conditions );
  }

  /**
   * readPrimary
   *
   * Loads a primary payment method for a given user into the current model and returns true.
   * If the user has no primary method, clears the model and returns false
   *
   * @param {mixed} $owner : payment methods owner object (user) or id
   *
   * @return {boolean}
   */
  public function readPrimary($owner)
  {
    if ( is_object($owner) ) $owner_id = $owner->id;
    else $owner_id = $owner;

    $ret = $this->read(array(
      'user_id = ' => $owner_id,
      'deleted = ' => 0,
      'primary = ' => 1
    ));

    return $ret;
  } // readPrimary

  /**
   * makeExternal
   *
   * Loads an external payment method for a given user into the current model.
   * If the user has no external payment method, a new one will be created
   *
   * @param {mixed} $owner : payment methods' owner object (user) or id
   * @param {string} $type : payment methods' type alias
   *
   * @return {boolean}
   */
  public function makeExternal($owner, $type = 'unknown')
  {
    if ( is_object($owner) ) $owner_id = $owner->id;
    else $owner_id = $owner;

    if ($type == 'paypal') $type = 9;
    elseif ($type == 'unknown') $type = 10;

    $ret = $this->read(array(
      'user_id = '  => $owner_id,
      'deleted = '  => 0,
      'external = ' => 1,
      'type = '     => $type
    ));

    if ( !$ret )
    {
      $this->type = $type;
      $this->user_id = $owner_id;
      $this->date = date('Y-m-d H:i:s');
      $this->status = self::$_STATUSES['active'];
      $this->verification_amount = -1;
      $this->ratio_amt_1 = null;
      $this->ratio_amt_2 = null;
      $this->primary = 0;
      $this->deleted = 0;
      $this->external = 1;
      $this->save();
    }

    return $this;
  } // makeExternal

  /**
   * owner
   *
   * Returns the user who owns this payment method.
   *
   * @return {object:htw_user}
   */
  public function owner()
  {
    return $this->getRelatedModel('htw_user', 'user_id');
  } // owner

  /**
   * cardType
   *
   * Returns the card type, by its name (i.e. Master Card, Visa Card, Paypal).
   *
   * @return string
   */
  public function cardType()
  {
    return self::$_TYPES[$this->type]['name'];
  } // cardType

  /**
   * status
   *
   * Returns text representation of the card's status
   * (Primary, Verification in progress, Unverified, Active, Disabled).
   *
   * @return string
   */
  public function status()
  {
    if ( $this->deleted == 1 ) return 'Disabled';
    if ( $this->primary == 1 && $this->status == 2 ) return 'Primary & Verified';
    elseif ( $this->status == 4 ) return 'Verification in progress';
    else return ucfirst(array_search($this->status, self::$_STATUSES));
  } // status

  /**
   * is
   *
   * Returns 'true' if the payment method's status matches $status.
   * If the payment method does not exist it has no status
   *
   * @param mixed $status
   *
   * @return boolean
   */
  public function is( $status )
  {
    if( isset(self::$_STATUSES[$status]) )
      $status = self::$_STATUSES[$status];
    return ($status === (int)$this->status);
  } // is

  /**
   * isVerified
   *
   * Returns 'true' if the payment method is not unverified and not deleted
   *
   * @return boolean
   */
  public function isVerified()
  {
    return ( $this->exists() and !$this->deleted and !$this->is('unverified') );
  } // isVerified

  /**
   * canVerifyRatio
   *
   * Return true if ratio verification can start.  If $amount is
   * provided, return true only if $amount >= 1.00.
   *
   * @return bool
   */
  public function canVerifyRatio($amount = null)
  {
    if
    (
      $this->external ||
      ($this->status == self::$_STATUSES['active']) ||
      ((!empty($this->verification_amount)) && ($this->verification_amount > 0)) ||
      (!empty($this->ratio_amt_1)) ||
      (!empty($this->ratio_amt_2)) ||
      ((!empty($amount)) && ($amount < 1.00))
    )
    {
      return false;
    }

    return true;
  }

  /**
   * returns true if the payment method is the primary payment method
   *
   * @return boolean
   */
  public function isPrimary()
  {
    return ( $this->primary );
  }

  /**
   * markPrimary
   *
   * Marks this payment method as the primary payment method
   */
  public function markPrimary()
  {
    $this->primary = 1;
    $this->date = date('Y-m-d H:i:s');
    $this->save();

    // Make sure all other payment methods that belong to this user are NOT primary
    $this->db->update('payment_methods', array('primary'=>0), array('user_id'=>$this->user_id, 'id !='=>$this->id));
  }

  /**
   * markVerified
   *
   * Marks this payment method as a verified payment method
   */
  public function markVerified()
  {
    $this->status = self::$_STATUSES['active'];
    $this->date = date('Y-m-d H:i:s');
    $this->save();
  }

  /**
   * markPrimaryVerified
   *
   * marks the payment method as primary and verified
   */
  public function markPrimaryVerified()
  {
    $this->primary = 1;
    $this->status = self::$_STATUSES['active'];
    $this->date = date('Y-m-d H:i:s');
    $this->save();
  }

  /**
   * chargeProfile
   *
   * Charges the user $amount, and returns 'true' if charging is approved.
   *
   * @param integer $amount
   *
   * @return boolean
   */
  public function chargeProfile($amount)
  {
    $CI = &get_instance();
    $CI->load->library('beanstream');
    $CI->beanstream->amount = $amount;
    $CI->beanstream->orderNumber = time();
    $CI->beanstream->customerCode = $this->code;
    $result = $CI->beanstream->chargeProfile();

    if( array_key_exists('trnApproved', $result) and $result['trnApproved'] == 1 )
      return true;
    else
      return false;
  } // chargeProfile

  /**
   * delete
   *
   * Soft-deletes this payment method - a synonym for 'close()'.
   *
   * @return {boolean}
   */
  public function delete()
  {
    return $this->close();
  } // delete

  /**
   * add
   *
   * Creates a new payment method
   *
   * @param mixed object|int
   * @param array
   * @return boolean
   */
  public function add($owner, $params)
  {
    $CI = &get_instance();
    $CI->load->library('beanstream');
    $CI->beanstream->populate($params);
    $CI->beanstream->orderNumber = time();
    $result = $CI->beanstream->createProfile();
    if ($result['responseCode'] == '1')
    {
      $owner_id = (is_object($owner)) ? $owner->id : $owner;

      $this->type = self::getTypeByCode($result['cardType']);
      $this->identifier = self::extractIdentifier($result['trnCardNumber']);
      $this->code = $result['customerCode'];
      $this->user_id = $owner_id;

      $this->date = (array_key_exists('trnDate', $result)) ? strtotime($result['trnDate']) : time();
      $this->date = date('Y-m-d H:i:s', $this->date);

      $this->primary = ($this->db->where(array('user_id'=>$this->user_id, 'primary'=>1, 'deleted'=>0))->get($this->_table)->num_rows() == 0);
      $this->primary = ($this->primary) ? 1 : 0;

      $this->verification_amount = -1;
      $this->ratio_amt_1 = null;
      $this->ratio_amt_2 = null;
      $this->deleted = 0;
      $this->external = 0;

      $this->ipValidationHelper($params);

      if( $this->confidence == 1 )
        $this->status = self::$_STATUSES['active'];
      else
        $this->status = self::$_STATUSES['inProgress'];

      $this->save();
      return true;
    }

    return false;
  } // add

  /**
   * populate ip validation fields
   *
   * Protected method does NOT call save.  This is meant to be used
   * internally to set the ip validation fields only.
   *
   * $params is an array with optional fields city, postalCode,
   * countryCode.  If $params is null, call confidence_coordinates()
   * instead of confidence().
   *
   * If ip_addr is not null, use the given ip address instead.  $ip_addr
   * is expected to be a string.
   *
   * @param mixed array|null
   * @param string
   */
  protected function ipValidationHelper($params = null, $ip_addr = null)
  {
    $CI = &get_instance();
    $CI->load->library('ip_validation');

    $ip_addr = (is_null($ip_addr)) ? $this->input->ip_address() : $ip_addr;

    if (is_null($params))
    {
      $CI->ip_validation->confidence_coordinates($ip_addr, $this->geo_lat, $this->geo_long);
    }
    else
    {
      $city = (isset($params['city'])) ? $params['city'] : null;
      $postalCode = (isset($params['postalCode'])) ? $params['postalCode'] : null;
      $provinceCode = (isset($params['provinceCode'])) ? $params['provinceCode'] : null;
      $countryCode = (isset($params['countryCode'])) ? $params['countryCode'] : null;

      $CI->ip_validation->confidence($ip_addr, $city, $postalCode, $provinceCode, $countryCode);
    }

    $data = $CI->ip_validation->data_confidence();
    $this->ip_addr = ip2long($ip_addr);
    $this->ip_lat = $data->ip_lat;
    $this->ip_long = $data->ip_long;
    $this->confidence = $data->confidence;
    $this->geo_lat = $data->geo_lat;
    $this->geo_long = $data->geo_long;
  } // ipValidationHelper

  /**
   * set the ip_addr and related fields if ip_addr (et al.) is not set
   *
   * Try to set geo lat and long if not already set, but only try to set
   * geo lat and long if ip_addr and lat and long are not already set.
   *
   * If the payment method is already verified, set the confidence of
   * the payment method to 1.0.
   *
   * If $ip_addr is not null, pass it through to ipValidationHelper
   * which uses it to override the detected client ip address.
   *
   * Return false if not exist, true if ip_addr has already been set, or
   * the result of save().
   *
   * @param string
   * @return mixed
   */
  public function setIpValidationIfNull($ip_addr =  null)
  {
    if (!$this->exists())
    {
      return false;
    }

    if (is_null($this->ip_addr) || is_null($this->ip_lat) || is_null($this->ip_long))
    {
      // only look up geo lat and long if not set
      if (is_null($this->geo_lat) || is_null($this->geo_long))
      {
        // use the current user address (may not be available)
        $CI = &get_instance();
        $user = $CI->load->model_temp('htw_user', true);
        $user->read($this->user_id);

        $address = $user->address();
        $params['city'] = $address->city;
        $params['postalCode'] = $address->zip_code;
        $params['countryCode'] = $address->country()->code;
      }
      else
      {
        $params = null;
      }

      $this->ipValidationHelper($params, $ip_addr);

      if ($this->status == self::$_STATUSES['active'])
      {
        $this->confidence = 1.0;
      }

      return $this->save();
    }

    return true;
  } // setIpValidationIfNull

  /**
   * close
   *
   * Closes the payment method, sets the payment status to disabled, and returns 'true' if successful.
   *
   * @return boolean
   */
  public function close()
  {
    $CI = &get_instance();
    $CI->load->library('beanstream');
    $CI->beanstream->orderNumber = time();
    $CI->beanstream->customerCode = $this->code;
    $result = $CI->beanstream->closeProfile();
    if( $result['responseCode'] == '1' )
    {
      $this->deleted = 1;
      $this->save();

      // If we've just deleted a primary method, another one should become primary
      if ( $this->primary )
      {
        $this->db->update('payment_methods', array('primary'=>0), array('user_id'=>$this->user_id));
        $this->db->limit(1)->update('payment_methods', array('primary'=>1), array('user_id'=>$this->user_id, 'deleted'=>0, 'external'=>0, 'status !='=>self::$_STATUSES['unverified']));
      }

      return true;
    }
    else
    {
      return false;
    }
  } // close

  /**
   * startVerification
   *
   * Starts the verification process for this payment method.
   * Generates the verification that is charged to the user's credit card.
   * The user then verifies the card by correctly giving the amount charged.
   */
  public function startVerification()
  {
    // We are not verifying methods that were already verified or disabled
    if( $this->status == self::$_STATUSES['unverified'] )
    {
      $amount = number_format(9.00+lcg_value()*(1.00), 2);
      $this->verification_amount = $amount;
      $this->ratio_amt_1 = null;
      $this->ratio_amt_2 = null;
      $res = $this->chargeProfile( $amount );
      if ( $res )
      {
        $this->status = self::$_STATUSES['inProgress'];
        $this->save();
      }
      return $res;
    }
    return false;
  } // startVerification

  /**
   * startVerificationRatio
   *
   * Starts the ratio verification process for this payment method.
   * Because this method is meant to do ratio verification on the
   * initial payment on the payment method, $amount (as float) is passed
   * in so that we can charge the payment method the correct total
   * amount at the same time.
   *
   * $amount must be >= 1.00, else return false.
   *
   * Attempt to charge credit card for both parts of $amount.  If either
   * payment fails, return false.
   *
   * Mark the invoices generated by the charge attempts as failed.
   * These should only be shown again (unfailed) once verification
   * passes.  In the meantime, create an invoice that says that we
   * charged the payment method for the total amount.
   *
   * If external, don't do anything and return true.
   *
   * @param float
   * @return bool
   */
  public function startVerificationRatio($amount)
  {
    if
    (
      $this->external ||
      ($this->status == self::$_STATUSES['active'])
    )
    {
      return true;
    }
    elseif (!$this->canVerifyRatio($amount))
    {
      return false;
    }

    $ci = &get_instance();

    $ci->load->model_only('Ledger');

    // create amounts
    // - ratio should be <= 0.5
    $ratio = rand() / getrandmax();
    $ratio = ($ratio <= 0.5) ? $ratio : (1 - $ratio);

    $amount = Ledger::roundExternal($amount);

    $amount1 = $ratio * $amount;
    $amount1 = ($amount1 < 0.20) ? 0.20 : $amount1;
    $amount1 = Ledger::roundExternal($amount1);

    $amount2 = Ledger::roundExternal($amount - $amount1);

    $ratio = $amount1 / $amount;

    // attempt to charge payment method
    $transaction_ids = array();

    $transactions1 = Ledger::fundUser($amount1, $this->user_id, $this->id, null, 'verification amount 1');
    if (Ledger::pushTransactions($transaction_ids, $transactions1) === false)
    {
      return false;
    }

    $ledger = $ci->load->model_temp('Ledger', true);
    $ledger->read(current($transactions1));

    $invoice1 = $ci->load->model_temp('Invoice', true);
    $invoice1->read($ledger->invoice_id);
    $invoice1->action |= Invoice::$_ACTION['pay_parts'] | Invoice::$_ACTION['flag_fail'];
    $invoice1->save();

    $transactions2 = Ledger::fundUser($amount2, $this->user_id, $this->id, null, 'verification amount 2');
    if (Ledger::pushTransactions($transaction_ids, $transactions2) === false)
    {
      return false;
    }

    $ledger = $ci->load->model_temp('Ledger', true);
    $ledger->read(current($transactions2));

    $invoice2 = $ci->load->model_temp('Invoice', true);
    $invoice2->read($ledger->invoice_id);
    $invoice2->action |= Invoice::$_ACTION['pay_parts'] | Invoice::$_ACTION['flag_fail'];
    $invoice2->save();

    // only if both charge attemps succeed do we put the payment method
    // into verification inProgress
    $this->status = self::$_STATUSES['inProgress'];
    $this->verification_amount = $amount;
    $this->verification_ratio = $ratio;
    $this->save();

    // create temporary invoice
    $invoice_temp = $ci->load->model_temp('Invoice', true);
    $invoice_temp->payment($this->user_id, $amount, $invoice1->payment_transaction_id);
    $invoice_temp->action |= Invoice::$_ACTION['subsystem_payment'] | Invoice::$_ACTION['pay_temp'];
    $invoice_temp->note = "temporary invoice for payment verification; please verify this payment method";
    $invoice_temp->save();

    return true;
  }

  /**
   * type
   *
   * returns a stdObject of the type of the current object
   *
   * @return stdObject $type
   */

  public function type()
  {
    if( is_numeric ( $this->id ) )
      return (object)self::$_TYPES[ $this->type ];

    return (object)self::$_TYPES[ 10 ];
  }

  /**
   * verify
   *
   * Performs payment method verification. If verification is successful,
   * changes payment method status to 'active' and returns true.
   *
   * @param {integer} $amount1 : Amount to be verified
   *
   * @return {boolean}
   */
  public function verify($amount1)
  {
    if( $this->verification_amount == $amount1 and $this->tried < 3 )
    {
      $this->status = self::$_STATUSES['active'];
      $this->save();
      return true;
    }
    return false;
  } // verify

  /**
   * verifyRatio
   *
   * Performs payment method ratio verification.  If verification is
   * successful, changes payment method status to 'active' and returns
   * true.
   *
   * It doesn't matter which order $amount1 and $amount2 are passed in.
   * The ratio will be calculated as min($amount1, $amount2) divided
   * by sum($amount1, $amount2).
   *
   * If $strict is false, the payment method will verify if $amount1
   * is either the lower or higher value of the ratio pair and $amount2
   * is empty.  Else, $amount1 and $amount2 will both need to be
   * supplied.
   *
   * if either ratio_amt_1 or ratio_amt_2 is empty, or if tried >= 3,
   * return false.
   *
   * If we return true, also unfail the failed invoices for the ratio
   * parts, and fail the temporary invoice for the total.
   *
   * External payment methods always verify.
   *
   * @param float
   * @param float
   * @return bool
   */
  public function verifyRatio($amount1, $amount2 = null, $strict = true, $tolerance = 0.01)
  {
    // check exceptional values
    if ($this->external)
    {
      return true;
    }
    elseif
    (
      ($this->tried >= 3) ||
      empty($amount1) ||
      ($amount1 < 0) ||
      ($strict && empty($amount2)) ||
      ($strict && ($amount2 < 0)) ||
      ($this->verification_amount < 0) ||
      empty($this->verification_amount) ||
      empty($this->ratio_amt_1) ||
      empty($this->ratio_amt_2)
    )
    {
      return false;
    }

    if (empty($amount2))
    {
      // calculate ratio using only one value
      $ratio = $amount1 / $this->verification_amount;
      if ($ratio >= 1)
      {
        return false;
      }

      $ratio = ($ratio < 0.5) ? $ratio : (1 - $ratio);
    }
    else
    {
      // calculate ratio using both values
      $ratio = min($amount1, $amount2) / ($amount1 + $amount2);
    }

    $verification_ratio = min($this->ratio_amt_1, $this->ratio_amt_2) / ($this->ratio_amt_1 + $this->ratio_amt_2);
    if (abs($ratio - $verification_ratio) < $tolerance)
    {
      $ci = &get_instance();
      $ci->load->model_only('Ledger');

      $invoice = $ci->load->model_temp('Invoice', true, true);
      $invoice->readRatioTemp($this->id);
      if (!$invoice->exists())
      {
        return false;
      }

      $invoice->action |= Invoice::$_ACTION['flag_fail'];
      $invoice->save();

      Invoice::unfailRatioInvoices($this->id);

      $this->status = self::$_STATUSES['active'];
      $this->confidence = 1;
      $this->save();

      return true;
    }

    return false;
  }

  /**
  * Create
  * Overwriting the default behaviour
  * If a payment method is being added, as long as it's not
  * external, if the owner hasn't set up a security question yet
  * we will create a default security question for them
  *
  */
  public function create()
  {
    if( $this->external == 0 and !$this->owner()->securityQuestion()->exists() )
    {
      $ci = & get_instance();
      $sq = $ci->load->model_temp('securityquestion');
      $sq->createDefault( $this->owner() );
    }
    parent::create();
  }

  /**********************************************
   * FORM VALIDATION FUNCTIONALITY
   **********************************************/
  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->type ) )
    {
      $this->session->set_validationmsg('Type is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->type ) )
    {
      $this->session->set_validationmsg('Invalid type');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->identifier, 10 ) )
    {
      $this->session->set_validationmsg('Identifier cannot exceed max length of 10');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->code, 32 ) )
    {
      $this->session->set_validationmsg('Code cannot exceed max length of 32');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user');
      $valid = false;
    }
    if( !$this->_ov->required( $this->verification_amount ) )
    {
      $this->session->set_validationmsg('Verification amount is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_verification_amount( $this->verification_amount ) )
    {
      $this->session->set_validationmsg('Invalid verification amount');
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
    if( !$this->_ov->required( $this->status ) )
    {
      $this->session->set_validationmsg('Status is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->status ) )
    {
      $this->session->set_validationmsg('Invalid status');
      $valid = false;
    }
    if( !$this->_ov->required( $this->primary ) )
    {
      $this->session->set_validationmsg('Primary is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural( $this->primary ) )
    {
      $this->session->set_validationmsg('Invalid primary');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->tried ) )
    {
      $this->session->set_validationmsg('Invalid tried status');
      $valid = false;
    }
    return $valid;
  }

  /**********************************************
   * DEPRECATED FUNCTIONALITY
   **********************************************/
  /** Empty function @todo @deprecated */
  public function unknown()
  {

  }
}
