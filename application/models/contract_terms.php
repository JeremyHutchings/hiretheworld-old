<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the contract_terms model
 *
 * This class manages the table of contract terms proposed for freelance jobs.
 *
 * @package Freelance
 * @subpackage Contract
 */
class contract_terms extends BaseModel
{
  /**
   * @var {integer} unique record id
   * @access public
   */
  public $id;

  /**
   * @var {integer} contract id.
   * @access public
   * @todo  rename to contract_id
   */
  public $application_id;

  /**
   * @var {date} the date the contract terms were proposed
   * @access public
   */
  public $date;

  /**
   * @var {integer} an id of the comment that was posted with this contract proposal
   * @access public
   */
  //public $comment_id;

  /****** Contract terms *******/
  /**
   * @var {float} bid amount (dollars)
   * @access public
   */
  public $bid;

  /**
   * @var {float} upfront payment amount (dollars)
   * @access public
   */
  public $upfront_payment;

  /**
   * @var {integer} delivery
   * @access public
   */
  public $delivery;

  /**
   * @var {integer} iNUTS auto-update interval
   * @access public
   */
  public $interval;

  /**
   * @var datetime How long is this contract good for
   * @access public
   */
  public $expiry_date;

  /**
   * @var {integer} Person who offered this contract
   * @access public
   */
  public $user_id;

  /**
   * @var {character} Job type for this contract
   * @access public
   */
  public $job_type;

  /**
   * @var  {integer} Hours/week for an hourly job
   * @access  public
   */
  public $workload;

  /**
   * @var  {integer} Project Timeline settings
   * @access  public
   */
  public $project_timeline;

  /**
   * @var  {datetime} Estimated end date
   * @access  public
   */
  public $estimated_end_date;

  /**
   * @var  {string} Position Title
   * @access  public
   */
  public $position_title;


  /**
   * @var  {string} Definition of unit
   * @access  public
   */
  public $unit_name;

  /**
   * @var bool Is the term system generated?
   * @access  public
   */
  public $auto;


  // Any NON-DB Attribute MUST start with _

  /** @var static string */
  static $_HOURLY_TYPE = 'h';
  /** @var static string */
  static $_FIXED_BUDGET_TYPE = 'f';
  /** @var static string */
  static $_PER_UNIT_TYPE = 'p';

  /** @var {array} a list of all fields considered as contract terms. Is being used for loop checks instead of copy-pasted if statements */
  static $_TERMS_FIELDS = array(
    'bid',
    'upfront_payment',
    'delivery',
    'expiry_date',
    'user_id',
    'interval',
    'job_type',
    'workload',
    'project_timeline',
    'estimated_end_date',
    'position_title',
    'unit_name',
    'auto'
  );

  /** @var {array} job types */
  static $_JOB_TYPES = array(
    'h' => 'Hourly Rate',
    'f' => 'Fixed Budget',
    'p' => 'Per Unit'
  );

  /** @var {array} delivery options */
  static $_DELIVERY = array(
    1 => 'Less than 1 week',
    2 => 'Less than 1 month',
    3 => '1 to 3 months',
    4 => '3 to 6 months',
    5 => 'More than 6 months'
  );

  /** @var {array} delivery option in days */
  static $_DELIVERY_DAYS = array(
    1 => 7,
    2 => 30,
    3 => 90,
    4 => 180,
    5 => 360 // more than 6 months, 1 year?
  );

  /** @var static array */
  static $_TIMELINE_SETTINGS = array(
    0 => 'None',
    1 => 'System Controlled Screen-shots',
    2 => 'Freelancer Controlled Screen-shots',
    3 => 'Text Updates Only'
  );

  /** @var static array */
  static $_TIMELINE_DESCRIPTIONS_FREELANCER = array(
    0 => 'No screen-shots or text updates. Hours worked are manually reported. Employer must approve work before paying.',
    1 => 'Screenshots are taken randomly in each interval. Autobilling is active.',
    2 => 'The freelancer controls when the screenshot is taken in each interval. Autobilling is active.',
    3 => 'No screen-shots. The freelancer enters regular text updates which appear in your Timeline. Autobilling is active.'
  );

  /** @var static array */
  static $_TIMELINE_DESCRIPTIONS_EMPLOYER = array(
    0 => 'No screen-shots or text updates. Hours worked are manually reported.',
    1 => 'Screenshots are taken randomly in each interval.',
    2 => 'The freelancer controls when the screenshot is taken in each interval.',
    3 => 'No screen-shots. The freelancer enters regular text updates which appear in your Timeline'
  );


  /** @var static array */
  static $_WORK_LOADS = array(
    1 => '< 10',
    2 => '10 to 30 ',
    3 => '> 30'
  );

  /** @var array */
  static $_FEES = array(
    array('start_date'=>'2010-06-01', 'end_date'=>'2011-11-02', 'rate'=>0.15),
    array('start_date'=>'2011-11-02', 'end_date'=>null, 'rate'=>0.10),
  );

  /** @var array */
  static $_TAXES = array(
    array('state'=>'AB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'BC', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.12),
    array('state'=>'MB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'NB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'NL', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'NS', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.15),
    array('state'=>'NT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'NU', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'ON', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'PE', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'QC', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'SK', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'YT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05)
  );

  public function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_contract_terms';
  }


  public function get( $conditions = null, $order_by = null, $limit = null )
  {
    $ci = &get_instance();

    if( !is_null($limit) )
    {
      $ci->db->limit( $limit );
    }

    return parent::get( $conditions, $order_by );
  }

  /**
   * returns the tax rate for the given user and date
   *
   * @return {float}
   */
  public function taxRate($user = null, $state = null)
  {
    if(is_null($user))
      $user = $this->client();

    $date = 'now';
    if(isset($this->date))
      $date = $this->date;

    if( empty($state) and $user->address($date)->country()->code == 'CA' )
      $state = $user->address($date)->state;

    if( !empty( $state ) && $state != '--' )
    {
      foreach( self::$_TAXES as $tax )
      {
        if( strtotime($tax['start_date']) < strtotime($date) and ( is_null($tax['end_date']) or strtotime($tax['end_date']) >= strtotime($date) ) and $tax['state'] == $state )
        {
          return $tax['rate'];
        }
      }
    }
    else
    {
      return 0;
    }
  }

  /**
   * returns the fee rate
   *
   * @return float
   */
  public static function feeRate($date = null)
  {
    if( is_null($date) ) $date = strtotime('now');
    else $date = strtotime($date);

    foreach( self::$_FEES as $fee )
    {
      $start_date = strtotime( $fee['start_date'] );
      $end_date = strtotime( $fee['end_date'] );
      if( $start_date < $date and ( is_null($fee['end_date']) or $end_date >= $date ) )
      {
        return $fee['rate'];
      }
    }
  }

  /**
   * returns an application that this contract is based on
   * @deprecated use 'contract()' instead
   * @return object
   */
  public function application()
  {
    return $this->getRelatedModel('contract', 'application_id');
  }

  /**
   * returns a contract record for this terms
   *
   * @return object
   */
  public function contract()
  {
    return $this->getRelatedModel('contract', 'application_id');
  }

  /**
   * returns an instance of the job model object for the contract's job
   *
   * @return object
   */
  public function job()
  {
    return $this->application()->job();
  }

  /**
   * returns an instance of the fr_user model object for th contract's provider
   *
   * @return object
   */
  public function provider()
  {
    return $this->application()->provider();
  }

  /**
   * returns an instance of the user model object for th contract's owner
   *
   * @return object
   */
  public function client()
  {
    return $this->application()->job()->owner();
  }

  /**
   * returns the delivery time if the key exists, otherwise an empty string
   *
   * @return string
   */
  public function delivery()
  {
    if (!array_key_exists($this->delivery, self::$_DELIVERY)) return "";
    return self::$_DELIVERY[$this->delivery];
  }

  public function isExpired()
  {
    if( !$this->exists() )
      return false;

    return (strtotime($this->expiry_date) < strtotime('now'));
  }

  /**
   * Returns 'true' if the job is paid at an hourly rate.
   *
   * @return {boolean}
   */
  public function isHourly()
  {
    return( $this->job_type == self:: $_HOURLY_TYPE );
  }

  /**
   * Returns 'true' if the job is paid by a fixed price.
   *
   * @return {boolean}
   */
  public function isFixed()
  {
    return( $this->job_type == self:: $_FIXED_BUDGET_TYPE );
  }


  /**
   * Returns 'true' if the job is paid per unit.
   *
   * @return {boolean}
   */
  public function isPerUnit()
  {
    return( $this->job_type == self:: $_PER_UNIT_TYPE );
  }

  /**
   * returns the bid description.
   *
   * @param string $type "number" by default
   *
   * @return string
   */
  public function bid($type='number')
  {
    switch($type)
    {
      case 'no-prefix':
        if( $this->isFixed() )
        {
          return money($this->bid);
        }
        elseif ($this->isHourly() )
        {
          return money($this->bid).'/ hr';
        }
        elseif ($this->isPerUnit() )
        {
          $unit = (isset($this->unit_name)) ? $this->unit_name : (empty($this->job()->unit_name) ? 'unit' : $this->job()->unit_name);
          return money($this->bid).' / '. $unit ;
        }
        else
        {
          return money($this->bid);
        }
      break;
      case 'short':
        if( $this->isFixed() )
        {
          return 'Fixed - '.money($this->bid);
        }
        elseif ($this->isHourly() )
        {
          return 'Hourly - '.money($this->bid).'/hour';
        }
        elseif ($this->isPerUnit() )
        {
          $unit = (isset($this->unit_name)) ? $this->unit_name : (empty($this->job()->unit_name) ? 'unit' : $this->job()->unit_name);
          return 'Per Unit - '.money($this->bid).' / '. $unit ;
        }
        else
        {
          return money($this->bid);
        }
      break;
      case 'full':
        if( $this->isFixed() )
        {
          return 'Fixed '.money($this->bid).' USD ( '.money(abs($this->upfront_payment)).' Upfront, Delivery in '.$this->delivery().')';
        }
        elseif ($this->isHourly() )
        {
          return 'Hourly '.money($this->bid).' USD / hour ( Delivery in '.$this->delivery().')';
        }
        elseif ($this->isPerUnit() )
        {
          $unit = (isset($this->unit_name)) ? $this->unit_name : (empty($this->job()->unit_name) ? 'unit' : $this->job()->unit_name);
          return 'Per Unit - ' . money($this->bid) . ' USD / ' . $unit . ' ( Delivery in ' . $this->delivery() . ')';
        }
        else
        {
          return money($this->bid).' USD (Delivery in '.$this->delivery().')';
        }
      break;
      default:
        return number_format($this->bid, 2, '.', '');
    }
  }

  /**
   * returns the upfront payment percent
   *
   * @return {float}
   */
  public function upfrontPaymentPercent()
  {
    if( $this->bid > 0 )
      return round($this->upfront_payment / $this->bid * 100, 0);
    else
      return 0;
  }

  /**
   * returns the upfront payment amount
   *
   * @return {float}
   */
  public function upfrontPayment()
  {
    switch ($this->job_type)
    {
      case 'f' :
        if ($this->upfront_payment)
          return money($this->upfront_payment).' ( '.$this->upfrontPaymentPercent().'% )';
        else
          return '( 0% )';
      default :
        return money($this->upfront_payment);
    }

  }

  /**
   * returns the total upfront payment amount, including tax
   *
   * $date is a string, and $user is the owner user object.
   *
   * @param string
   * @param object
   * @return float
   */
  public function upfrontPaymentTotal($date = null, $user = null)
  {
    return $this->upfront_payment * (1 + ($this->feeRate($date) * $this->taxRate($user)));
  }

  /**
   * returns the HTW fee amount for these contract terms
   *
   * @return {float}
   */
  public function fee()
  {
    return $this->bid * $this->feeRate();
  }

  /**
   * returns the tax amount for these contract terms
   *
   * @return {float}
   */
  public function tax()
  {
    if( strtoupper( $this->client()->address()->country()->code ) == 'CA' )
      return $this->fee() * $this->taxRate();
    else
      return 0;
  }


  /**
   * Returns the unit name of the job
   */
  public function getUnitName()
  {
    $unit = (isset($this->unit_name)) ? $this->unit_name : (empty($this->job()->unit_name) ? 'unit' : $this->job()->unit_name);
    return $unit;
  }

 /**
   * Returns the job budget type (fixed/hourly/per unit).
   *
   * @return string
   */
  public function type()
  {
    if( $this->job_type == self::$_FIXED_BUDGET_TYPE )
      return 'Fixed Budget';
    elseif( $this->job_type == self::$_PER_UNIT_TYPE )
      return 'Per Unit';
    elseif( $this->job_type == self::$_HOURLY_TYPE )
      return 'Hourly Rate';
    else
      return 'Undefined';
  }

  /**
   * returns a CSS class with a background icon indicating this job's type
   *
   * @return {string}
   */
  public function getTypeIcon()
  {
    if( $this->job_type == 'p' )
      return 'icon-job-per-unit';
    elseif( $this->job_type == 'h' )
      return 'icon-job-hourly';
    else
      return 'icon-job-fixed';
  }

  /**
   * creates a record in the contract_terms table
   *
   * @param {array} $terms : new terms to be set
   * @param {integer} $applicationId : id of the parent application object
   * @param {mixed} $comment : a comment that wasposted along with this terms change
   * @param {date} $date : date and time of the change. Current time by default
   *
   * @return {integer} : an id of the saved record
   */
  public function set($terms, $applicationId, $comment = 0, $date = null)
  {
    $changed = false;
    foreach( self::$_TERMS_FIELDS as $field )
    {
      if( isset($terms[$field]) and $terms[$field] != $this->$field )
      {
        $this->$field = $terms[$field];
        $changed = true;
      }
    }

    // Save only if the terms have been changed
    if( $changed )
    {
      // Additional information and foreign keys
      $this->application_id = $applicationId;
      $this->date = ( is_null($date) ) ? dbtime() : dbtime(strtotime($date));
      //if( is_object($comment) ) $this->comment_id = $comment->getPK();
      //else $this->comment_id = $comment;

      // We need a new record
      $this->id = null;
      $this->save();
    }

    return $this->id;
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->bid) )
    {
      $this->session->set_validationmsg('Invalid bid');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->upfront_payment) )
    {
      $this->session->set_validationmsg('Invalid escrow payment');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->delivery) )
    {
      $this->session->set_validationmsg('Invalid delivery status');
      $valid = false;
    }
    return $valid;
  }
}
