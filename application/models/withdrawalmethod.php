<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the withdrawalmethod model
 *
 * This class manages the table for withdrawal_methods.
 *
 * @package HTW
 * @subpackage Finance
 */
class WithdrawalMethod extends BaseModel
{
  // db attributes;
  /** @var integer withdrawal_methods id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var integer */
  var $type;
  /** @var string */
  var $address;
  /** @var datetime */
  var $date;
  /** @var integer */
  var $deleted;
  // User credentials for this method might have different captions (depend on a method's type)
  /** @var string */
  var $credential1;
  /** @var string */
  var $credential2;
  /** @var string */
  var $credential3;
  /** @var string */
  var $credential4;
  /** @var string */
  var $credential5;
  /** @var string */
  var $credential6;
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
  // for $_TYPES, 'trust' is an enumeration of 'y'es, 'n'o, and 'u'nknown
  /** @var static {array} array */
  static $_TYPES = array(
    1 => array(
      'name'        => 'PayPal (Free)',
      'fee'         => 0,
      'type'        => 1,
      'trust'       => 'u',
      'credentials' => array(
        array('field' => 'credential1', 'label' => 'Registered Email Address:', 'validation' => 'email')
      )
    ),
    2 => array(
      'name'        => 'Payoneer (Free)',
      'fee'         => 0,
      'type'        => 2,
      'trust'       => 'y',
      'credentials' => array(
        array('field' => 'credential1', 'label' => 'Registered email address:', 'validation' => 'email'),
        array('field' => 'credential2', 'label' => 'Last 4 digits of your Payoneer Card:', 'validation' => 'digits', 'attributes'=>array('maxlength' => 4))
      )
    ),
    3 => array(
      'name'        => 'Western Union ($5 fee)',
      'fee'         => 5,
      'type'        => 3,
      'trust'       => 'n',
      'credentials' => array(
        array('field' => 'credential1', 'label' => 'Registered Full Name:'),
        array('field' => 'credential2', 'label' => 'Registered Country:', 'field_type'=>'dropdown', 'options'=>'countries')
      )
    ),
    4 => array(
      'name'        => 'Mailed Cheque - US Only (Free)',
      'fee'         => 0,
      'type'        => 4,
      'trust'       => 'y',
      'credentials' => array(
        array('field' => 'credential1', 'label' => 'First and Last Name:'),
        array('field' => 'credential2', 'label' => 'Street Address:'),
        array('field' => 'credential3', 'label' => 'City:'),
        array('field' => 'credential4', 'label' => 'State:', 'field_type'=>'dropdown', 'options'=>'states'),
        array('field' => 'credential5', 'label' => 'Zip Code:')
      )
    ),
    5 => array(
      'name'        => 'Email Money Transfer - Canada Only (Free)',
      'fee'         => 0,
      'type'        => 5,
      'trust'       => 'y',
      'credentials' => array(
        array('field' => 'credential1', 'label' => 'Email Address:'),
      )
    )
  );

  static $_UNKNOWN_TYPE = 1001;

  static $_LOG_TYPES = array(
      'new_withdrawal_method'         => 110, //User has added a new withdrawal method. User id and method name in message text
      'withdrawal_method_deleted'     => 112, //User has removed a withdrawal method. User id and method name in message text
  );

  /** withdrawal_methods constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'withdrawal_methods';
  }

  /**
   * Returns the name of the withdrawal method (i.e. PayPal, Payoneer).
   *
   * @return string
   */
  public function name()
  {
    if( array_key_exists($this->type, self::$_TYPES) )
      return self::$_TYPES[$this->type]['name'];
    elseif( $this->type == self::$_UNKNOWN_TYPE )
      return 'Unknown Method';
    else
      return '';
  }

  /**
   * Returns the credentials of this withdrawal method.
   *
   * @return string
   */
  public function credentials()
  {
    if ( !$this->exists() or $this->type == self::$_UNKNOWN_TYPE)
    {
      return 'Unknown';
    }
    else
    {
      $format = & self::$_TYPES[$this->type]['credentials'];
      $ret = '';
      $br = '';
      foreach ($format as $cur)
      {
        if( array_key_exists('options', $cur) and $cur['options'] == 'countries' )
        {
          $ci = &get_instance();
          $country = '_country_'.$this->id.'_model';
          $ci->load->model('country', $country);
          $ci->$country->read( $this->{$cur['field']} );
          $cred = $ci->$country->name;
        }
        else
          $cred = $this->{$cur['field']};
        $ret .= $br.$cred;
        $br = ', ';
      }
      if( empty( $ret ) )
        $ret = self::$_TYPES[$this->type]['name'];
      return $ret;
    }
  }

  /**
   * Returns the fee for this withdrawal method.
   *
   * @return integer
   */
  public function fee()
  {
    return self::$_TYPES[$this->type]['fee'];
  }

  /**
   * return the trust type of the payment method
   *
   * If $type == null, return values are:
   * 'y' : trusted
   * 'u' : unknown trust
   * 'n' : untrusted
   *
   * Otherwise, return true if $type matches the trust type.
   *
   * @return string|boolean
   */
  public function trust($type = null)
  {
    return
      (empty($type)) ?
      self::$_TYPES[$this->type]['trust'] :
      (self::$_TYPES[$this->type]['trust'] == $type);
  }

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
  * Make an unknown withdrawal method
  * for a user
  */
  public function makeUnknown($owner)
  {
    if ( is_object($owner) ) $owner_id = $owner->id;
    else $owner_id = $owner;
    $this->read( array('user_id'=>$owner_id, 'type'=>self::$_UNKNOWN_TYPE) );
    if( !$this->exists() )
    {
      $this->type = self::$_UNKNOWN_TYPE;
      $this->user_id = $owner_id;
      $this->date = dbtime();
      $this->deleted = 0;
      $this->save();
    }
    return $this;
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
    if( !$this->_ov->required( $this->user_id ) )
    {
      $this->session->set_validationmsg('User ID is required');
      $valid = false;
    }
    else if( !$this->_ov->is_natural_no_zero( $this->user_id) )
    {
      $this->session->set_validationmsg('User ID is required');
      $valid = false;
    }
    if( !$this->_ov->required( $this->type ) )
    {
      $this->session->set_validationmsg('Type is required');
      $valid = false;
    }
    else if( !$this->_ov->is_natural_no_zero( $this->type) )
    {
      $this->session->set_validationmsg('Invalid type');
      $valid = false;
    }
    if( !$this->_ov->required( $this->date ) )
    {
      $this->session->set_validationmsg('Date is required');
      $valid = false;
    }
    else if( !$this->_ov->valid_datetime( $this->date) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    if( !$this->_ov->required( $this->deleted) )
    {
      $this->session->set_validationmsg('Deleted status bit is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->deleted) )
    {
      $this->session->set_validationmsg('Invalid deleted status bit');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->credential1, 250) )
    {
      $this->session->set_validationmsg('Credentials cannot exceed max length of 250');
      $valid = false;
    }

    // if we're adding a paypal or a payoneer withdrawal method
    // then the first credential must be a valid email
    elseif( $this->type == 1 or $this->type == 2 )
    {
      if( !$this->_ov->valid_email( $this->credential1 ) )
      {
        $this->session->set_validationmsg('Invalid email address');
        $valid = false;
      }
    }
    if( !$this->_ov->max_length( $this->credential2, 250) )
    {
      $this->session->set_validationmsg('Credentials cannot exceed max length of 250');
      $valid = false;
    }

    // if we're adding a payoneer method, then make sure the second
    // credential is 4 digits only
    elseif( $this->type == 2 )
    {
      if( !$this->_ov->is_natural( $this->credential2 ) or !$this->_ov->max_length( $this->credential2, 4 ) )
      {
        $this->session->set_validationmsg('Payoneer card identifier can only be 4 digits of greater or equal to zero');
        $valid = false;
      }
    }
    if( !$this->_ov->max_length( $this->credential3, 250) )
    {
      $this->session->set_validationmsg('Credentials cannot exceed max length of 250');
      $valid = false;
    }

    // if we're adding a western union method, then make sure the
    // second credential is a number > 0
    elseif( $this->type == 3 )
    {
      if( !$this->_ov->is_natural_no_zero( $this->credential2 ) )
      {
        $this->session->set_validationmsg('Invalid country');
        $valid = false;
      }
    }
    return $valid;
  }
}
