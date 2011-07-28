<?
/**
 * the paymentmethod model
 *
 * This class manages the table for payment_methods.
 *
 * @package Application
 * @subpackage Models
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
  /** @var datetime */
  var $date;
  /** @var integer */
  var $status;
  /** @var integer */
  var $primary;
  /** @var integer */
  var $tried;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_TYPES = array(
    1  =>array('name'=>'Master Card', 'code'=>'MC'),
    2  =>array('name'=>'Visa Card', 'code'=>'VI'),
    3  =>array('name'=>'American Express Card', 'code'=>'AM'),
    4  =>array('name'=>'Diners Club Card', 'code'=>'DI'),
    5  =>array('name'=>'Discover Card', 'code'=>'NN'),
    6  =>array('name'=>'JCB Card', 'code'=>'JB'),
    7  =>array('name'=>'Nextwave Card', 'code'=>'NW'),
    8  =>array('name'=>'Sears Card', 'code'=>'SE'),
    9  =>array('name'=>'Paypal', 'code'=>'PP'),
    10 =>array('name'=>'Unknown', 'code'=>'UN')
  );
  /** @var static array */
  static $_MONTHS = array('01'=>'01', '02'=>'02', '03'=>'03', '04'=>'04', '05'=>'05', '06'=>'06', '07'=>'07', '08'=>'08', '09'=>'09', '10'=>'10', '11'=>'11', '12'=>'12');
  /** @var static array */
  static $_STATUSES = array(
    'unverified'  => 1,
    'inProgress'  => 4,
    'active'      => 2,
    'disabled'    => 3
  );

  /** payment_methods constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'payment_methods';
  }

  /** Empty function @todo @deprecated */
  public function unknown()
  {

  }

	/**
	 * Returns a list of all payment methods matching giving criteria
	 *
	 * @param {mixed} $owner : payment methods' owner object (user) or id
	 * @param {mixed} $status : payment method status (could be a numeric ID or a string status alias)
	 *
	 * @return {array} 
	 */
	public function get($owner = null, $status = null)
	{
		$filterOwner = $this->prepareFilter( $owner );
		$filterStatus = $this->prepareFilter( $status );
		$index = 'list_'.(isset($filterOwner)?$filterOwner:'none')
								.'_'.(isset($filterStatus)?$filterStatus:'none');

		if ( !isset($this->_custom_vars[$index]) )
		{
      $this->applyFilter('owner_id', $filterOwner)->applyFilter('status', $filterStatus);
			$this->_custom_vars[$index] = $this->db->get( $this->_table )->result();
		}
		return $this->_custom_vars[$index];
	}

  /**
   * Returns the user who owns this payment method.
   *
   * @return fr_user object
   */
  public function owner()
  {
    return $this->getRelatedModel('htw_user', 'user_id');
  }

  /**
   * Returns the card type, by its name (i.e. Master Card, Visa Card, Paypal).
   *
   * @return string
   * */
  public function cardType()
  {
    return self::$_TYPES[$this->type]['name'];
  }

  /**
   * Returns the card's status (Primary, Unverified, Active, Disabled).
   *
   * @return string
   * */
  public function status()
  {
    if ( $this->primary == 1 && $this->status == 2 )
    {
      return 'Primary';
    }
    elseif ( $this->status == 4 )
    {
      return 'Verification in progress';
    }
    else
    {
      return ucfirst(array_search($this->status, self::$_STATUSES));
    }
  }

  /**
   * Returns 'true' if the payment method's status matches $status.
   *
   * @param integer $status
   *
   * @return boolean
   * */
  public function is( $status )
  {
    return ($status == $this->status);
  }

  /**
   * Returns the card type by matching with $code.
   *
   * @param string $code
   *
   * @return integer|false
   */
  public static function getTypeByCode($code)
  {
    while( $type = current(self::$_TYPES) )
    {
      if( $type['code'] == $code )
      {
        return key(self::$_TYPES);
      }

      next(self::$_TYPES);
    }
    return false;
  }

  /**
   * Extracts the identifier from the card number.
   *
   * @param string $number
   *
   * @return string
   * */
  public static function extractIdentifier($number)
  {
    return substr($number, -4, 4);
  }

  /**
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
  }

  /**
   * Closes the profile, sets the payment status to disabled, and returns 'true' if successful.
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
      $this->status = self::$_STATUSES['disabled'];
      $this->save();
      return true;
    }
    else
    {
      return false;
    }
  }

  /**
   * markPrimary
   * 
   * Marks this payment method as the user's primary payment method. @todo
   */
  public function markPrimary()
  {
    $this->user->db->update('payment_methods', array('primary'=>0), array('user_id'=>$this->user_id));
    $this->primary = 1;
    $this->save();
  } // markPrimary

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
      $this->status = self::$_STATUSES['inProgress'];
      $this->save();
      return $this->chargeProfile( $amount );
    }
    return false;
  } // startVerification

  /**
   * Returns 'true' if payment verification is successful.
   *
   * @param integer $amount1 : Amount to be verified
   *
   * @return boolean
   */
  public function verify($amount1)
  {
    if( !$this->requiresManualVerification() and $this->verification_amount == $amount1 and $this->tried < 3 )
    {
      $this->status = self::$_STATUSES['active'];
      $this->save();
      return true;
    }
    return false;
  }

  /** Saves the payment method. */
  public function save()
  {
    parent::save();
    if( $this->db->where( array('user_id'=>$this->user_id, 'primary'=>1, 'status !='=>self::$_STATUSES['disabled']) )->get($this->_table)->num_rows() == 0 )
    {
      $this->db->order_by('id', 'DESC');
      $this->db->limit(1);
      $this->db->update($this->_table, array('primary'=>1), array('user_id'=>$this->user_id, 'status !='=>self::$_STATUSES['disabled']));
    }
  }

  /**
   * Returns 'true' if the payment method requires manual verification.
   *
   * @return boolean
   */
  public function requiresManualVerification()
  {
    return $this->verification_amount == -1;
  }
  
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