<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the paymentmethod model
 *
 * This class manages the table for payment_methods.
 *
 * Each payment method _may_ have a fingerprint.  This is the truncated
 * double sha1 of the credit card number + <space> + cvd + <space> +
 * expiry date, where the credit card number is truncated by the final 4
 * characters.  The expiry date is the expiry date on the credit card
 * and is in the format MMYY.
 *
 * This allows us to check for duplicate credit cards.  Do NOT include
 * the user id in the fingerprint field because we need to be able to
 * check for duplicate credit cards across the entire system.  Do NOT
 * include the credit card owner's name in the fingerprint because it is
 * up to the bank to check for valid names, and the bank may accept
 * different names as valid.
 *
 * A global check for duplicate payment methods may be done with the
 * following query:
 *
 *   SELECT p.* FROM payment_methods AS p INNER JOIN
 *
 *   (SELECT count(*) AS `cnt`, `identifier`, `expired`, `fingerprint`
 *     FROM payment_methods WHERE `fingerprint` IS NOT NULL
 *     GROUP BY `identifier`, `expired`, `fingerprint`
 *     HAVING `cnt` > 1) AS f
 *
 *   ON
 *     p.`identifier`=f.`identifier` AND
 *     p.`expired`=f.`expired` AND
 *     p.`fingerprint`=f.`fingerprint`
 *
 *   ORDER BY p.`fingerprint`, p.`id`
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
  /** @var date */
  var $expired;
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
  /** @var integer */
  var $tried;
  /** @var datetime */
  var $date;
  /** @var integer */
  var $status;
  /** @var integer */
  var $primary;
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
  /** @var string */
  var $avs_id;
  /** @var integer */
  var $avs_addr_match;
  /** @var integer */
  var $avs_postal_match;
  /** @var string */
  var $fingerprint;
  /** @var double */
  var $queued;
  /** @var double */
  var $queue_limit;
  /** @var integer */
  var $failed;
  /** @var integer */
  var $fail_limit;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var static array */
  static $_TYPES = array(
    0  => array(
            'name'      => 'Error',
            'code'      => '',
            'external'  => 0,
          ),
    1  => array(
            'name'      => 'Master Card',
            'code'      => 'MC',
            'external'  => 0,
          ),
    2  => array(
            'name'      => 'Visa Card',
            'code'      => 'VI',
            'external'  => 0,
          ),
    3  => array(
            'name'      => 'American Express Card',
            'code'      => 'AM',
            'external'  => 0,
          ),
    4  => array(
            'name'      => 'Diners Club Card',
            'code'      => 'DI',
            'external'  => 0,
          ),
    5  => array(
            'name'      => 'Discover Card',
            'code'      => 'NN',
            'external'  => 0,
          ),
    6  => array(
            'name'      => 'JCB Card',
            'code'      => 'JB',
            'external'  => 0,
          ),
    7  => array(
            'name'      => 'Nextwave Card',
            'code'      => 'NW',
            'external'  => 0,
          ),
    8  => array(
            'name'      => 'Sears Card',
            'code'      => 'SE',
            'external'  => 0,
          ),
    9  => array(
            'name'      => 'Paypal',
            'code'      => 'PP',
            'external'  => 1,
          ),
    10 => array(
            'name'      => 'Unknown',
            'code'      => 'UN',
            'external'  => 1,
          ),
  );

  /** @var static array */
  static $_MONTHS = array('01'=>'01', '02'=>'02', '03'=>'03', '04'=>'04', '05'=>'05', '06'=>'06', '07'=>'07', '08'=>'08', '09'=>'09', '10'=>'10', '11'=>'11', '12'=>'12');

  /** @var static double */
  static $_QUEUE_LIMIT = 50000;

  /** @var static integer */
  static $_FAIL_LIMIT = 5;

  /** @var static integer */
  static $_VERIFICATION_TRIES_LIMIT = 3;

  /** @var static array */
  // the preRatio state is for ratio verification payment methods that
  // fail the second charge
  static $_STATUSES = array(
    'unverified'  => 1,
    'preRatio'    => 8,
    'inProgress'  => 4,
    'active'      => 2,
    'expired'     => 16,
    'locked'      => 32,
  );

  static $_LOG_TYPES = array(
    'new_payment_method'            => 100, // User has added a new payment method. User id in message text.
    'payment_method_verified'       => 101, // User's payment method has been verified. User id in message text
    'payment_method_deleted'        => 102, // User has deleted a payment method. User id in message text
    'payment_method_changed'        => 103, // User has changed their primary payment method. User id in message text
    'payment_method_auto'           => 105, // User has had their payment method automatically verified and made primary. User id in message text
    'payment_method_expiring'       => 106, // created one month before the payment method is set to expire
    'payment_method_expired'        => 107, // payment method has expired
    'payment_failure'               => 221  // A credit transfer failed to be funded. User id and current balance in message text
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
    $ci = &get_instance();

    if( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);

    if( is_null($order_by) ) $order_by = array( 'primary'=>'desc', 'id'=>'asc' );
    if( !is_null($limit) )
    {
      if ( !is_null($start) ) $ci->db->limit( $limit, $start );
      else $ci->db->limit( $limit );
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
      'expired >'  => dbdate(),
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
      $this->date = dbtime();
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
    if ($this->deleted == 1)
    {
      return 'Disabled';
    }
    elseif (($this->primary == 1) && ($this->status == 2))
    {
      return 'Primary & Verified';
    }
    elseif ($this->status == 4)
    {
      return 'Verification in progress';
    }
    elseif ($this->status == 2)
    {
      return 'Verified';
    }
    else
    {
      return ucfirst(array_search($this->status, self::$_STATUSES));
    }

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
   * isExpired
   *
   * Returns true if this payment method is expired.
   */
  public function isExpired()
  {
    return (($this->status == self::$_STATUSES['expired']) || (dbdate() >= $this->expired));
  }

  /**
   * isVerified
   *
   * Returns 'true' if the payment method is active and not deleted or
   * expired.
   *
   * @return boolean
   */
  public function isVerified()
  {
    return ($this->exists() && (!$this->deleted) && $this->is('active') && (!$this->isExpired()));
  } // isVerified

  /**
   * is the number of tries at _VERIFICATION_TRIES_LIMIT?
   */
  public function isTriesExceeded()
  {
    return ($this->tried >= self::$_VERIFICATION_TRIES_LIMIT);
  }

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
    $ci = &get_instance();

    $this->primary = 1;
    $this->date = dbtime();
    $this->save();

    // Make sure all other payment methods that belong to this user are NOT primary
    $ci->db->update('payment_methods', array('primary'=>0), array('user_id'=>$this->user_id, 'id !='=>$this->id));
  }

  /**
   * markVerified
   *
   * Marks this payment method as a verified payment method
   */
  public function markVerified()
  {
    $ci = &get_instance();

    $this->status = self::$_STATUSES['active'];
    $this->date = dbtime();
    $this->save();

    // Remove subscription for unverified payment methods
    $ci->load->model(array('Subscription', 'SystemLog'));
    $logId =$this->owner()->logClassMessage(htw_user::$_LOG_TYPES['payment_method_verified'])->id;
    SystemLog::setSuccessor($logId, 'HTW_User', $this->user_id, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']));
    $this->Subscription->removeSubscription($this->user_id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']), $this->id);
  }

  /**
   * markPrimaryVerified
   *
   * marks the payment method as primary and verified
   */
  public function markPrimaryVerified()
  {
    $ci = &get_instance();

    $this->primary = 1;
    $this->status = self::$_STATUSES['active'];
    $this->date = dbtime();
    $this->save();

    // Remove subscription for unverified payment methods
    $ci->load->model(array('Subscription', 'SystemLog'));
    $logId =$this->owner()->logClassMessage(htw_user::$_LOG_TYPES['payment_method_verified'])->id;
    SystemLog::setSuccessor($logId, 'HTW_User', $this->user_id, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']));
    $this->Subscription->removeSubscription($this->user_id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']), $this->id);  }

  /**
   * is this payment method over the queue limit for charge amounts?
   *
   * If $amount is given, return if this payment method will go over the
   * queue limit if $amount is added to it.
   *
   * @param double
   * @return bool
   */
  public function overQueueLimit($amount = 0)
  {
    $amount += (empty($this->ratio_amt_1)) ? 0 : $this->ratio_amt_1;
    $amount += (empty($this->ratio_amt_2)) ? 0 : $this->ratio_amt_2;
    $amount += $this->queued;
    return
      ((!empty($this->queue_limit)) && ($amount > $this->queue_limit)) ||
      (empty($this->queue_limit) && ($amount > self::$_QUEUE_LIMIT));
  }

  /**
   * is this payment method over the fail limit for charge attempts?
   *
   * If $next is true, return if this payment method will go over the
   * fail limit on the next failed charge attempt.
   *
   * @param bool
   * @return bool
   */
  public function overFailLimit($next = false)
  {
    $failed = ($next) ? $this->failed + 1 : $this->failed;
    return
      ((!empty($this->fail_limit)) && ($failed >= $this->fail_limit)) ||
      (empty($this->fail_limit) && ($failed >= self::$_FAIL_LIMIT));
  }

  /**
   * chargeProfile
   *
   * Charges the user $amount, and returns 'true' if charging is
   * approved.  Do NOT try to charge the profile if the payment method
   * is not 'active'.
   *
   * If the payment method is active, return true if the charge
   * succeeds, or false if there is some type of failure.
   *
   * If the amount is queued, return 1.  If the amount could have been
   * queued, but wasn't (if a queue amount exists, but adding the new
   * amount would bring it over limit), return 0.
   *
   * If the payment method is unverified (inProgress), attempt to queue
   * the amount, so the above (0|1) return applies.
   *
   * $amount may be increased by any queued payment amount if the charge
   * succeeds.  $amount will NOT be increased by the queued amount if
   * the charge fails.
   *
   * @param double $amount
   * @return boolean|0|1
   */
  public function chargeProfile(&$amount)
  {
    // Check expired in case the credit card is expired, and the status
    // hasn't changed yet.
    if ((!$this->exists()) || $this->isExpired())
    {
      return false;
    }

    // We never call chargeProfile on paypal payment methods. Because we need to
    // handle paypal payments inside the controller.
    if( $this->type()->code == 'PP' )
    {
      return false;
    }

    // If $amount + $this->queued == 0, return false because there is
    // nothing to charge.
    if ($amount + $this->queued <= 0)
    {
      return false;
    }

    // If a credit card keeps on failing for some reason, there's
    // probably something wrong with it that we should be looking into.
    if ($this->overFailLimit())
    {
      return false;
    }

    // Another (final?) check to see if we're trying to charge a card in
    // the preRatio state.  This should never happen because cards in
    // process of ratio verification charge the credit card directly
    // (instead of the profile)
    if ($this->status == self::$_STATUSES['preRatio'])
    {
      return false;
    }

    if ($this->is('active'))
    {
      // charge payment method
      $ci = &get_instance();
      $ci->load->library('beanstream');
      $ci->beanstream->amount = $amount + $this->queued;
      $ci->beanstream->orderNumber = time();
      $ci->beanstream->customerCode = $this->code;
      $result = $ci->beanstream->chargeProfile();

      $status = (array_key_exists('trnApproved', $result) and $result['trnApproved'] == 1);
      if ($status)
      {
        if ($this->queued > 0)
        {
          // because the charge succeeded, change $amount to reflect the
          // actual amount that was charged to the payment method
          $amount += $this->queued;
          $this->processQueuedPayment();
        }

      }
      else
      {
        if ($this->queued > 0)
        {
          // If we happen to have a queued amount, it means that we
          // didn't manage to the charge the payment method since it
          // came out of inProgress.  Attempt to add $amount into the
          // queue to be processed later.
          $status = 0;
          if (!$this->overQueueLimit($amount))
          {
            $this->queued += $amount;

            // even if beanstream failed, report 1 (success) to the
            // outside world because we've queued the payment
            $status = 1;
          }

        }

        // lock the payment method if it fails too many times
        $this->failed++;
        if ($this->overFailLimit())
        {
          $this->status = self::$_STATUSES['locked'];
        }

        $this->save();
      }

      return $status;
    }
    elseif ($this->is('inProgress'))
    {
      // queue up payment unless over limit
      if (!$this->overQueueLimit($amount))
      {
        $this->queued += $amount;
        $this->save();

        // report that the amount has been queued
        return 1;
      }

      // amount could have been queued, but it wasn't
      return 0;
    }

    // fail for any other statuses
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
   * canDelete
   *
   * Can only delete a payment method if ratio_amt_* fields are empty.
   */
  public function canDelete()
  {
    return (
      (empty($this->ratio_amt_1) || ($this->ratio_amt_1 == 0)) &&
      (empty($this->ratio_amt_2) || ($this->ratio_amt_2 == 0)) &&
      (empty($this->queued)      || ($this->queued == 0))
    );
  }

  /**
   * calculate expired string
   */
  public function calculateExpiredField($month, $year)
  {
    return dbdate(strtotime("20{$year}-{$month}-01 first day of next month"));
  }

  /**
   * return AVS status
   *
   * Return true if AVS match is good.  use $strict to also match postal
   * codes.
   *
   * @param bool
   * @return bool
   */
  public function avsMatch($strict = false)
  {
    if (!$this->exists())
    {
      return false;
    }

    switch ($this->avs_id)
    {
      case 'A' :
      case 'B' :
        return ($strict) ? false : true; // postal code doesn't match
      case 'D' :
      case 'M' :
      case 'X' :
      case 'Y' :
        return true; // both address and postal code matches
    }

    return false;
  }

  /**
   * add
   *
   * Creates a new payment method.  If $force_active is true, also set
   * the payment method's status to active and don't send out the
   * unverified payment method subscription email.
   *
   * @param mixed object|int
   * @param array
   * @param bool
   * @return boolean
   */
  public function add($owner, $params, $force_active = false)
  {
    // don't allow expired credit cards and don't rely on beanstream to
    // detect that
    $expMonth = $params['expYear'];
    $expYear = $params['expYear'];
    if (empty($expMonth) || empty($expYear) || (date('ym') > "{$expYear}{$expMonth}"))
    {
      return false;
    }

    $ci = &get_instance();
    $ci->load->library('beanstream');
    $ci->beanstream->populate($params);
    $ci->beanstream->orderNumber = time();
    $result = $ci->beanstream->createProfile();
    if ($result['responseCode'] == '1')
    {
      $owner_id = (is_object($owner)) ? $owner->id : $owner;

      $this->type = self::getTypeByCode($result['cardType']);
      $this->identifier = self::extractIdentifier($result['trnCardNumber']);
      $this->expired = $this->calculateExpiredField($params['expMonth'], $params['expYear']);
      $this->code = $result['customerCode'];
      $this->user_id = $owner_id;

      $this->date = (array_key_exists('trnDate', $result)) ? strtotime($result['trnDate']) : time();
      $this->date = dbtime($this->date);

      $this->primary = ($ci->db->where(array('user_id'=>$this->user_id, 'primary'=>1, 'deleted'=>0))->get($this->_table)->num_rows() == 0);
      $this->primary = ($this->primary) ? 1 : 0;

      $this->verification_amount = -1;
      $this->ratio_amt_1 = null;
      $this->ratio_amt_2 = null;
      $this->deleted = 0;
      $this->external = 0;

      $this->ipValidationHelper($params);

      // if we force active, don't consider the ip geolocation
      // confidence
      if ($force_active)
      {
        $this->status = self::$_STATUSES['active'];
      }
      else
      {
        $this->status = ($this->confidence == 1) ? self::$_STATUSES['active'] : self::$_STATUSES['inProgress'];

        // create subscription for verification email after 24 hours
        $ci->load->model(array('Subscription','SystemLog','HTW_User'));
        $this->HTW_User->read($this->user_id);
        $this->Subscription->add($this->user_id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']), $this->id, 1, true, Subscription::generateTrigger(1));
        $this->HTW_User->logClassMessage(htw_user::$_LOG_TYPES['payment_method_unverified']);
      }

      $this->save();

      return true;
    }

    return false;
  } // add

  /**
   * addFailed
   *
   * Creates a new payment method, but assume that profile creation will
   * fail.  addFailed will always return true;
   *
   * @param mixed object|int
   * @param array
   * @return boolean
   */
  public function addFailed($owner, $params)
  {
    $owner_id = (is_object($owner)) ? $owner->id : $owner;

    $this->type = 0;
    $this->identifier = self::extractIdentifier($params['cardNumber']);
    $this->expired = $this->calculateExpiredField($params['expMonth'], $params['expYear']);

    $this->code = '';
    $this->user_id = $owner_id;

    $this->verification_amount = -1;
    $this->ratio_amt_1 = null;
    $this->ratio_amt_2 = null;

    $this->date = dbtime();
    $this->status = 0;

    $this->primary = 0;
    $this->deleted = 0;

    $this->avs_addr_match = 0;
    $this->avs_postal_match = 0;

    $this->ipValidationHelper($params);

    $this->save();
    return true;
  } // addFailed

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
    $ci = &get_instance();
    $ci->load->library('ip_validation');

    $ip_addr = (is_null($ip_addr)) ? $this->input->ip_address() : $ip_addr;

    if (is_null($params))
    {
      $ci->ip_validation->confidence_coordinates($ip_addr, $this->geo_lat, $this->geo_long);
    }
    else
    {
      $city = (isset($params['city'])) ? $params['city'] : null;
      $postalCode = (isset($params['postalCode'])) ? $params['postalCode'] : null;
      $provinceCode = (isset($params['provinceCode'])) ? $params['provinceCode'] : null;
      $countryCode = (isset($params['countryCode'])) ? $params['countryCode'] : null;

      $ci->ip_validation->confidence($ip_addr, $city, $postalCode, $provinceCode, $countryCode);
    }

    $data = $ci->ip_validation->data_confidence();
    $this->ip_addr = ip2long_u32($ip_addr);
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
  public function setIpValidationIfNull($ip_addr = null)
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
        $ci = &get_instance();
        $user = $ci->load->model_temp('htw_user', true);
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
   * calculate the confidence of this payment method from available data
   *
   * @param string
   * @return float
   */
  public function calculateConfidence($ip_addr = null)
  {
    if (!$this->exists())
    {
      return false;
    }

    // only look up geo lat and long if not set
    if (is_null($this->geo_lat) || is_null($this->geo_long))
    {
      // use the current user address (may not be available)
      $ci = &get_instance();
      $user = $ci->load->model_temp('htw_user', true);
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

    $clone = clone $this;
    $clone->ipValidationHelper($params, $ip_addr);
    return $clone->confidence;
  }

  /**
   * close
   *
   * Closes the payment method, sets the payment status to disabled, and
   * returns 'true' if successful.  It is ok to re-close a previously
   * closed profile.
   *
   * @return boolean
   */
  public function close()
  {
    $ci = &get_instance();
    $ci->load->library('beanstream');
    $ci->beanstream->orderNumber = time();
    $ci->beanstream->customerCode = $this->code;
    $result = $ci->beanstream->closeProfile();
    if( $result['responseCode'] == '1' )
    {
      $this->deleted = 1;
      $this->save();

      // If we've just deleted a primary method, another one should become primary
      if ( $this->primary )
      {
        $ci->db->update('payment_methods', array('primary'=>0), array('user_id'=>$this->user_id));
        $ci->db->limit(1)->where('expired >=', dbdate())->where('status !=', self::$_STATUSES['expired'])->update('payment_methods', array('primary'=>1), array('user_id'=>$this->user_id, 'deleted'=>0, 'external'=>0, 'status !='=>self::$_STATUSES['unverified']));
      }

      // Remove subscription for unverified payment methods
      $ci->load->model(array('Subscription', 'SystemLog'));
      $logId =$this->owner()->logClassMessage(htw_user::$_LOG_TYPES['payment_method_verified'])->id;
      SystemLog::setSuccessor($logId, 'HTW_User', $this->user_id, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']));
      $this->Subscription->removeSubscription($this->user_id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']), $this->id);
      return true;
    }
    else
    {
      return false;
    }
  } // close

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
   * unlock this payment method
   *
   * If there are ratio amounts, unlock to the inProgress state, else
   * unlock to the active state.  If the payment method is expired,
   * unlock to expired, but this shouldn't do anything.
   *
   * If a payment method expires with a queued amount, we need to
   * handle it manually for now.
   */
  public function unlock()
  {
    if ((!$this->exists()) || (!$this->is('locked')) || ($this->deleted))
    {
      return;
    }

    if ($this->isExpired())
    {
      $this->status = self::$_STATUSES['expired'];
      $this->save();
      return;
    }

    // the following cases require incrementing the fail_limit
    if
    (
      (empty($this->ratio_amt_1) || ($this->ratio_amt_1 == 0)) &&
      (empty($this->ratio_amt_2) || ($this->ratio_amt_2 == 0))
    )
    {
      $this->status = self::$_STATUSES['active'];
    }
    else
    {
      $this->status = self::$_STATUSES['inProgress'];
    }

    $this->fail_limit = (empty($this->fail_limit)) ? self::$_FAIL_LIMIT : $this->fail_limit;
    $this->fail_limit += self::$_FAIL_LIMIT;

    $this->save();
  }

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
   * The default tolerance is 0.002 on a $10 charge.  If $tolerance is
   * not numeric, dynamically calculate the tolerance so that it is
   * within 2 times the total charge's resolution.
   *
   * External payment methods always verify.
   *
   * @param float
   * @param float
   * @return bool
   */
  public function verifyRatio($amount1, $amount2 = null, $strict = true, $tolerance = null)
  {
    // check exceptional values
    if ($this->external)
    {
      return true;
    }
    elseif
    (
      ($this->tried >= self::$_VERIFICATION_TRIES_LIMIT) ||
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

    // if only one amount is given, do a direct match to either amount
    // within tolerance
    if (empty($amount2))
    {
      $tolerance = (empty($tolerance)) ? 0.01 : $tolerance;
      if
      (!(
        ((($amount1 - $tolerance) < $this->ratio_amt_1) && (($amount1 + $tolerance) > $this->ratio_amt_1)) ||
        ((($amount1 - $tolerance) < $this->ratio_amt_2) && (($amount1 + $tolerance) > $this->ratio_amt_2))
      ))
      {
        return false;
      }

    }

    $r1 = $this->ratio_amt_1;
    $r2 = $this->ratio_amt_2;

    // normalize amounts
    if ($amount1 > $amount2)
    {
      list($amount1, $amount2) = array($amount2, $amount1);
    }

    if ($r1 > $r2)
    {
      list($r1, $r2) = array($r2, $r1);
    }

    // dynamically calculate tolerance
    $rt = $r1 + $r2;
    $xr = $amount1 / $r1;

    if (!is_numeric($tolerance))
    {
      $tolerance = $this->xrTolerance($xr);
    }

    // calculate ratio using both values
    $ratio = $amount1 / ($amount1 + $amount2);

    // compare ratios
    $verification_ratio = $r1 / $rt;

    if (abs($ratio - $verification_ratio) > $tolerance)
    {
      return false;
    }

    $ci = &get_instance();
    $ci->load->model_only('Ledger');

    // reveal the actual invoices and fail the temporary invoice
    $invoice = $ci->load->model_temp('Invoice', true, true);
    $invoice->readRatioTemp($this->id);
    if (!$invoice->exists())
    {
      return false;
    }

    $invoice->action |= Invoice::$_ACTION['flag_fail'];
    $invoice->save();

    Invoice::unfailRatioInvoices($this->id);

    // clear ratio_amt_* fields because we use those to calculate how
    // much in unverified liabilites we have
    $this->ratio_amt_1 = 0;
    $this->ratio_amt_2 = 0;

    $this->status = self::$_STATUSES['active'];
    $this->confidence = 1;
    $this->save();

    // Remove subscription for unverified payment methods
    $ci->load->model(array('Subscription', 'SystemLog'));
    $logId =$this->owner()->logClassMessage(htw_user::$_LOG_TYPES['payment_method_verified'])->id;
    SystemLog::setSuccessor($logId, 'HTW_User', $this->user_id, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']));
    $this->Subscription->removeSubscription($this->user_id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['payment_method_unverified']), $this->id);

    // if there is no primary payment method, make this the primary
    // payment method
    $current_primary = $ci->load->model_temp('paymentmethod', true);
    $current_primary->readPrimary($this->user_id);
    if ((!$current_primary->exists()) || (!$current_primary->is('active')))
    {
      $this->markPrimary();
    }

    return true;
  }

  /**
   * calculate tolerance for verifyRatio
   *
   * Takes $xr exchange rate as a parameter, and returns a tolerance
   * bound.
   *
   * @param float
   * @return float
   */
  private function xrTolerance($xr)
  {
    $r1 = $this->ratio_amt_1;
    $r2 = $this->ratio_amt_2;
    $rt = $r1 + $r2;

    if ($r1 > $r2)
    {
      list($r1, $r2) = array($r2, $r1);
    }

    // old tolerance calculations centered around 0.5
    //$tolerance = 0.02 / ($this->ratio_amt_1 + $this->ratio_amt_2);

    // new tolerance calculations
    // - 0.04 is sort of a magic number that represents cents, but not
    //   quite.  It needs to be tweaked to account for rounding error.
    $at = 0.04;

    if ($xr < 0.05)
    {
      $at *= 2.9;
    }
    if ($xr < 0.15)
    {
      $at *= 2.8;
    }
    if ($xr < 0.25)
    {
      $at *= 2.7;
    }
    elseif ($xr < 0.30)
    {
      $at *= 2.0;
    }
    elseif ($xr < 0.35)
    {
      $at *= 1.9;
    }
    elseif ($xr < 0.50)
    {
      $at *= 1.8;
    }
    if ($xr < 0.55)
    {
      $at *= 1.7;
    }
    elseif ($xr < 0.65)
    {
      $at *= 1.6;
    }
    elseif ($xr < 0.75)
    {
      $at *= 1.4;
    }
    elseif ($xr < 0.80)
    {
      $at *= 1.3;
    }
    elseif ($xr < 0.95)
    {
      $at *= 1.1;
    }

    $tolerance = ($r1 / ($rt - $at)) - ($r1 / $rt);
    return $tolerance;
  }

  /**
   * these should be run if verifyRatio succeeds
   */
  public function verifyRatioSuccess()
  {
    if (!$this->exists())
    {
      return;
    }

    $ci = &get_instance();
    $owner = $this->owner();

    if ($this->queued == 0)
    {
      // If there are no queued payments, we still need to clear any
      // unverified flags.
      if ((!$owner->hasUnverifiedPaymentMethods()) && (!$owner->hasQueuedPaymentMethods()))
      {
        $owner->clear_project_has_unverified_funds();
      }

    }
    else
    {
      // Try to charge the queued amount.  If the charge goes through
      // successfully, any outstanding queued payments will be
      // processed.
      // - fundUser will eventually call chargeProfile
      $ci->load->model_only('Ledger');
      $transaction_ids = Ledger::fundUser(0, $owner->id, $this->id, null, 'Funding queued payments');

      // we only need to attempt to clear queued payments, but don't
      // care if that succeeds or not
    }

    // move contests in moderation to active
    $ci->load->model('project', 'project', true);

    $ci->project->setOwner($owner);
    foreach ($ci->project->moderation() as $data)
    {
      $project = $ci->load->model_temp('project', true);
      $project->load($data);
      $project->approve();
    }

    // make the most recently changed job (if any) active
    $ci->load->model_only('job');
    $conditions['status'] = Job::$_STATUS['open'];
    $count = $ci->auth_user->numberOfJobsStarted($conditions);
    if ($count == 0)
    {
      $row = $ci->db->from('fr_jobs')->where('owner_id', $owner->id)->where('status', Job::$_STATUS['pending'])->where('deleted', 0)->where('approved', 0)->limit(1)->order_by('last_change_date', 'desc')->get()->row();
      if (!empty($row))
      {
        $job = $ci->load->model_temp('job', true);
        $job->load($row);
        $job->initialize($job->budget_type_id);

        // copied from controllers/freelance/jobs/adminApprove
        if (!$job->private)
        {
          $ci->load->library('bitly');
          $ci->load->helper('twitter_helper');

          if($job->isFixed())
          {
            $message = '#jobs ' . money($job->budget, true) . ' ' . $job->title .' '. $this->bitly->shorten(createFreelanceJobURL($job)) .'#' . preg_replace('/[^a-z0-9]/i', '', $job->category()->name);
          }
          else
          {
            $message = '#jobs ' . $job->terms() . ' ' . $job->title . ' ' . $this->bitly->shorten(createFreelanceJobURL($job)) . '#' . preg_replace('/[^a-z0-9]/i', '', $job->category()->name);
          }

          tweet('design', $message);
        }

        $job->approve();
      }

    }

    // if ratio verification completes, add relevant badges
    $owner->setBadge('has-paid');
    $owner->setBadge('verified-payment');
  }

  /**
   * log bad attempt to verify payment method
   *
   * @param double
   * @param double
   */
  public function logBadVerificationAttempt($amount1, $amount2)
  {
    if (!$this->exists())
    {
      return;
    }

    $ci = &get_instance();
    $ci->db->insert('payment_method_tries', array(
      'modified' => dbtime(),
      'payment_method_id' => $this->id,
      'ratio_amt_1' => $amount1,
      'ratio_amt_2' => $amount2
    ));
  }

  /**
   * Should be run as part of chargeProfile.  Detects if queued payments
   * exist, and tries to process them.
   */
  protected function processQueuedPayment()
  {
    $ci = &get_instance();

    // try to charge the queued amount
    $owner = $this->owner();

    $ci->load->model_only('Ledger');
    $invoice = $ci->load->model_temp('invoice', true);

    $invoice->systemInvoice(-1 * $this->queued, $owner->id, null, null, 'Releasing queued payments');
    $invoice->setActionFlag('flag_unverified_cleared');
    $invoice->save();

    // create balancing transaction
    Ledger::transfer($this->queued, $owner->id, null, null, null, null, null, null, null, null, $invoice->note, $invoice->id);

    $this->queued = 0;
    $this->save();

    $invoice->setStatus('completed');
    $invoice->save();

    // clear the queued flag for invoices that use this payment method
    // id
    $flag_unverified = Invoice::$_ACTION['flag_unverified'];
    $flag_unverified_cleared = Invoice::$_ACTION['flag_unverified_cleared'];

    $ci->db->query("
      UPDATE
        invoices AS i
      INNER JOIN
        ledger AS l
      ON
        l.invoice_id = i.id
      SET
        i.action = (i.action | {$flag_unverified_cleared})
      WHERE
        (l.payment_method_id = {$this->id}) AND (i.action & {$flag_unverified} > 0)
    ");

    // clear project_has_unverified_funds flag
    if ((!$owner->hasUnverifiedPaymentMethods()) && (!$owner->hasQueuedPaymentMethods()))
    {
      $owner->clear_project_has_unverified_funds();
    }

  }

  /**
   * calculate the fingerprint of a payment method
   *
   * Return the stored fingerprint unless both parameters are null.
   * Return the empty string if the stored fingerprint does not exist.
   *
   * All parameters are strings.  $expiry is in the format MMYY.  The
   * last 4 digits of $number are truncated so that less information is
   * encoded inside the fingerprint.
   *
   * IMPORTANT!  We MUST truncate the sha1 in order to guarantee some
   * collissions to make it harder to determine if a recalculated hash
   * actually represents the original.
   *
   * @param string
   * @param string
   * @param string
   * @param string
   * @return string
   */
  public function fingerprint($number = null, $cvd = null, $expiry = null)
  {
    $number = strval($number);
    $number = substr($number, 0, strlen($number) - 4);

    if (empty($number) || empty($cvd) || empty($expiry))
    {
      return (empty($this->fingerprint)) ? '' : $this->fingerprint;
    }

    return substr(sha1(sha1("$number $cvd $expiry")), 0, 6);
  }

  /**
   * filter for isUserUnique, isGlobalUnique, getUserDuplicates,
   * getGlobalDuplicates
   *
   * Populates the db object's where clauses.  Return false if the
   * fingerprint field is not available.
   *
   * @param integer|null|false
   * @return void
   */
  private function duplicateFilter($user_id = null)
  {
    $fingerprint = $this->fingerprint();
    if (empty($fingerprint))
    {
      // can't compare if there is no stored fingerprint
      return false;
    }

    $ci = &get_instance();

    // matching type, identifier, expired
    if (!empty($this->type))
    {
      $ci->db->where('type', $this->type);
    }
    if (!empty($this->identifier))
    {
      $ci->db->where('identifier', $this->identifier);
    }
    if (!empty($this->expired))
    {
      $ci->db->where('expired', $this->expired);
    }

    // matching fingerprints
    $ci->db->where('fingerprint', $fingerprint);

    // different behaviours for $user_id
    if (is_null($user_id))
    {
      if (!empty($this->user_id))
      {
        $ci->db->where('user_id', $this->user_id);
      }

    }
    elseif (is_numeric($user_id))
    {
      $ci->db->where('user_id', $user_id);
    }

    // add an extra check to exclude the current id
    if ($this->exists())
    {
      $ci->db->where('id !=', $this->id);
    }

    // don't consider deleted payment methods
    $ci->db->where('deleted', 0);

    return true;
  }

  /**
   * is this payment method a credit card and is it unique to the user?
   *
   * If $user_id is null, use the user id of this payment method.  If a
   * user id is given, use the given user id.  If $user_id is false,
   * don't compare on user id (do a global search).
   *
   * @param integer|null|false
   * @return bool
   */
  public function isUserUnique($user_id = null)
  {
    $ci = &get_instance();

    if (!$this->duplicateFilter($user_id))
    {
      return true;
    }

    $count = (int)$ci->db->select('count(*) cnt')->get($this->_table)->row()->cnt;
    return ($count == 0);
  }

  /**
   * is this payment method a credit card and is it unique over the
   * entire system?
   *
   * @return bool
   */
  public function isGlobalUnique()
  {
    return $this->isUserUnique(false);
  }

  /**
   * get a list of duplicate payment methods for the same user
   *
   * Return array of codeigniter results.
   *
   * @param integer|null|false
   * @return array
   */
  public function getUserDuplicates($user_id = null)
  {
    $ci = &get_instance();

    if (!$this->duplicateFilter($user_id))
    {
      return array();
    }

    return $ci->db->get($this->_table)->result();
  }

  /**
   * get a list of duplicate payment methods across the entire system
   *
   * Return array of codeigniter results.
   *
   * @return array
   */
  public function getGlobalDuplicates()
  {
    return $this->getUserDuplicates(false);
  }

  /**
   * get the total liabilities on all payment methods
   *
   * Sum up all ratio_amt_1 + ratio_amt_2 fields across all payment
   * methods belonging to $user_id.  ratio_amt_* fields are cleared
   * when the payment method is verified.
   *
   * @param integer
   * @return float
   */
  public static function getTotalUnverified($user_id)
  {
    $self = new self;

    $ci = &get_instance();
    $ci->load->model_only('Ledger');

    $data = $ci->db->where('user_id', $user_id)->where('deleted', 0)->get('payment_methods')->result();

    $total = 0;
    foreach ($data as $row)
    {
      $self->load($row);

      $total += (empty($self->ratio_amt_1)) ? 0 : $self->ratio_amt_1;
      $total += (empty($self->ratio_amt_2)) ? 0 : $self->ratio_amt_2;
      $total += (empty($self->queued))      ? 0 : $self->queued;
    }

    return Ledger::roundExternal($total);
  }

  /**
   * get a list of expiring payment methods
   *
   * Return an array of codeigniter results.
   *
   * @return array
   */
  public static function getExpiring()
  {
    $ci = &get_instance();
    return
      $ci->db
        ->where('expired <=', dbdate())
        ->where('status !=', self::$_STATUSES['expired'])
        ->where('external', 0)
        ->where('deleted', 0)
        ->get('payment_methods')->result();
  }

  /**
   * get a list of payment methods that are almost expired
   *
   * 'Almost expired' means expiring within $days (default 33).  Only
   * consider active, not external, not deleted payment methods.
   *
   * This is intended to be used to email out reminders to add new
   * credit cards.
   *
   * Return an array of codeigniter results.
   *
   * @param integer
   * @return array
   */
  public static function getExpiringIn($days = 33)
  {
    $days = (int)$days;

    $ci = &get_instance();
    return
      $ci->db
        ->where('expired <=', dbdate(strtotime("$days days")))
        ->where('status', self::$_STATUSES['active'])
        ->where('external', 0)
        ->where('deleted', 0)
        ->get('payment_methods')->result();
  }

  /****************************************************************
   * BACK-END VALIDATION
   ****************************************************************/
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

}
