<?
/**
 * the payment model
 *
 * This class manages the table for payments.
 *
 * @package Application
 * @subpackage Models
 */
class Payment extends BaseModel
{
  // db attributes;
  /** @var integer payments id */
  var $id;
  /** @var integer the source of the payment: could be a dt_projects or a fr_job */
  var $source_id;
  /** @var integer the site ID, from the _SITES static variable */
  var $site;
  /** @var float */
  var $amount;
  /** @var datetime */
  var $date;
  /** @var integer the type ID, from the _TYPES static variable*/
  var $type;
  /** @var boolean whether the payment has actually been paid.  Some payments 
   * are logged to the account but not actually deducted from the user's 
   * payment method until a nightly job is run. */
  var $funded;
  /** @var tinyint the subtype, from the _SUBTYPES static variable*/
  var $subtype;
  /** @var string */
  var $note;
  /* @var @todo this field is not in the db, why is this in the fields list */
  var $project_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_TYPES = array(
    'assignment'              => 1,
    'refund'                  => 2,
    'payment method'          => 3,
    'withdrawal'              => 4,
    'design contest'          => 5,
    'design contest fee'      => 6,
    'freelance final payment' => 7,
    'idea contest'            => 8,
    'idea contest fee'        => 9,
    'viral contest'           => 10,
    'viral contest fee'       => 11,
    'promo code credit'       => 12
  );
  /** @var static array */
  static $_SUBTYPES = array(
    'milestone' => array('id' => 1, 'caption' => 'Milestone Payment'),
    'bonus'     => array('id' => 2, 'caption' => 'Bonus'),
    'expence'   => array('id' => 3, 'caption' => 'Expense Reimbursement')
  );
  /** @var static array */
  static $_SITES = array('hiretheworld'=>1, 'designtourney'=>2, 'freelance'=>3, 'idea_contests'=>4);

  /** @var payments constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'payments';
  }

  /**
   * Returns payment information that matches $source->id and $type.
   *
   * @param object $source : ( assignment | withdrawal | paymentmethod | projectwinner | project | promocode )
   * @param integer $type : Using type to search for the result
   *
   * @return stdClass (payments)
   */
  public function readBySource($source, $type)
  {
    $this->load( $this->db->where( array('source_id'=>$source->id, 'type'=>$type))->get('payments')->row() );
  }

  /**
   * Returns the source object of this payment.
   *
   * @return object ( assignment | withdrawal | paymentmethod | projectwinner | project | promocode )
   */
  public function source()
  {
    $index = '_source_'.$this->source_id.'_'.$this->type;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      if (!in_array($this->type, self::$_TYPES)) return null;

      $CI = &get_instance();
      if( $this->type == self::$_TYPES['assignment'] or $this->type == self::$_TYPES['refund'] or $this->type == self::$_TYPES['freelance final payment'])
        $CI->load->model('assignment', $name, true);
      elseif( $this->type == self::$_TYPES['withdrawal'] )
        $CI->load->model('withdrawal', $name, true);
      elseif( $this->type == self::$_TYPES['payment method'] )
        $CI->load->model('paymentmethod', $name, true);
      elseif( $this->type == self::$_TYPES['design contest'] or $this->type == self::$_TYPES['idea contest'])
        $CI->load->model('projectwinner', $name, true);
      elseif( $this->type == self::$_TYPES['design contest fee'] or $this->type == self::$_TYPES['idea contest fee'] )
        $CI->load->model('project', $name, true);
      elseif( $this->type == self::$_TYPES['viral contest fee'] )
        $CI->load->model('vt_contest', $name, true);
      elseif( $this->type == self::$_TYPES['promo code credit'] )
        $CI->load->model('promocode', $name, true);

      $CI->$name->read($this->source_id);
      $this->_custom_vars[$index] = $CI->$name;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns 'true' if the payment's type matches $type.
   *
   * @param integer|string $type
   *
   * @return boolean
   */
  public function is($type)
  {
    if (is_numeric($type))
      return $type == $this->type;
    else
      return self::$_TYPES[$type] == $this->type;
  }

  /**
   * Returns the amount of fees and taxes to be deducted from the source object.
   *
   * @param user object $user : Any user object used to determine if user is client or provider
   *
   * @return integer
   */
  public function amount($user)
  {
    if( $user->getsDebitedFor( $this ) )
    {
      if( $this->type == self::$_TYPES['assignment'] or $this->type == self::$_TYPES['freelance final payment'] )
        return - round(( $this->amount + $this->source()->tax( $this ) ), 2);
      elseif( $this->type == self::$_TYPES['withdrawal'] )
        return - round($this->amount, 2);
      elseif( $this->type == self::$_TYPES['design contest fee'] or $this->type == self::$_TYPES['idea contest fee'] or $this->type == self::$_TYPES['viral contest fee'] )
        return - round( $this->amount, 2);
    }
    else
    {
      if( $this->type == self::$_TYPES['assignment'] )
        return round( $this->amount - $this->source()->fee($this), 2 );
      elseif( $this->type == self::$_TYPES['design contest'] or $this->type == self::$_TYPES['idea contest'] )
        return round($this->amount, 2);
      elseif( $this->type == self::$_TYPES['payment method'] )
        return round($this->amount, 2);
      elseif( $this->type == self::$_TYPES['promo code credit'] )
        return round($this->amount, 2);
    }
  }

  /**
   * Returns the sum of all payments of type payment method for a specific source.
   *
   * @param mixed $source : The source of payment. Could be an assignment, design, idea or viral contest.
   * @param string $type: The key for the type of the payment
   *
   * @return float
   */
  public static function totalPaidFor($source, $type)
  {
    $ci = &get_instance();
    return $ci->db
    ->select_sum('amount')
    ->where('source_id', $source->id)
    ->where('type', self::$_TYPES[$type])
    ->get('payments')
    ->row()
    ->amount;
  }

  /** Gets the caption to put on the invoice payment type
   *
   * @param $type : Defaults to 'freelance', indicating this is for the freelance invoices.
   */
  public function getSubtype($type = 'freelance')
  {
    if ($this->subtype == self::$_SUBTYPES['milestone']['id'])
    {
      return self::$_SUBTYPES['milestone']['caption'];
    }
    elseif ($this->subtype == self::$_SUBTYPES['bonus']['id'])
    {
      return self::$_SUBTYPES['bonus']['caption'];
    }
    elseif ($this->subtype == self::$_SUBTYPES['expence']['id'])
    {
      return self::$_SUBTYPES['expence']['caption'];
    }
    else
    {
      // no subtype; assuming that these will be either upfront or final payments
      if (isset($this->source()->end_date))
      {
        $close_id = $this->db->select_max('payments.id')->from('payments')->where('source_id = '.$this->source_id)->get()->row()->id;
        if ($close_id == $this->id)
        {
          return 'Final Payment';
        }
      }

      return 'Upfront Payment';
    }
  }

  /** This loads the first row from payment_methods with the paypal identifier. @todo verify */
  public function paypal()
  {
    $this->load( $this->db->where( array('identifier'=>'paypal') )->get('payment_methods')->row() );
  }

  /** This loads the first row from payment_methods with an unknown identifier. @todo verify */
  public function unknown()
  {
    $this->load( $this->db->where( array('identifier'=>'unknown') )->get('payment_methods')->row() );
  }

  /** @todo creates a payment entry using the payment type and account credits; unsure + elaboration needed */
  public function create()
  {
    if( $this->is(self::$_TYPES['assignment']) )
    {
      // if we're transfering credits, and we have enough cash in our acccount, then just mark this transaction as funded
      if( $this->source()->job()->owner()->balance( null, 1 ) >= abs( $this->amount($this->source()->job()->owner()) ) )
        $this->funded = 1;
      else
        $this->funded = 0;
    }
    // THIS IS NOT USED RIGHT NOW
    elseif( $this->is(self::$_TYPES['refund']) )
    {
      // if there is money in the account or there is outstanding credits for this assignment, the transaction is funded
      if( $this->source()->provider()->balance( null, 1) >= abs( $this->amount($this->source()->provider()) ) or $this->source()->outstandingCredits() >= abs( $this->amount( $this->source()->provider()) ) )
        $this->funded = 1;
      else
        $this->funded = 0;
    }
    // If the transaction is a credit card payment, mark it as funded
    elseif( $this->is(self::$_TYPES['payment method']) )
    {
      $this->funded = 1;
    }
    elseif( $this->is(self::$_TYPES['withdrawal']) )
    {
      $this->funded = 1;
    }
    elseif( $this->is(self::$_TYPES['design contest fee']) or $this->is(self::$_TYPES['idea contest fee']))
    {
      $this->funded = 1;
    }

    $save_successful = parent::create();

    // if there is a funded refund, fund as many debits as we can for the client
    // THIS IS NOT BEING USED RIGHT NOW
    if( $this->is(self::$_TYPES['refund']) and $this->funded )
    {
      $index = '_debit_'.$this->id;
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('payment', $name, true);
      $debits = $this->source()->job()->owner()->debits($this->source()->job()->owner()->registration_date, date('Y-m-d H:i:s'), 0);
      $amount = $this->source()->job()->owner()->totalCredits($this->source()->job()->owner()->registration_date, date('Y-m-d H:i:s'), 1) + $this->source()->job()->owner()->totalDebits($this->source()->job()->owner()->registration_date, date('Y-m-d H:i:s'), 1);
      foreach( $debits as $debit )
      {
        $CI->$name->load($debit);
        if( $amount >= $CI->$name->amount($this->source()->job()->owner()) )
        {
          $CI->$name->funded = 1;
          $CI->$name->save();
          $amount -= $CI->$name->amount($this->source()->job()->owner());
          if( $amount == 0 )
          {
            break;
          }
        }
      }
    }
    // if there is a funded credit transfer, fund as many debits as we can for the provider
    elseif( $this->is(self::$_TYPES['assignment']) and $this->funded )
    {
      $index = '_debit_'.$this->id;
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('payment', $name, true);
      $debits = $this->source()->provider()->debits($this->source()->provider()->registration_date, date('Y-m-d H:i:s'), 0);
      $amount = $this->source()->provider()->totalCredits($this->source()->provider()->registration_date, date('Y-m-d H:i:s'), 1) + $this->source()->provider()->totalDebits($this->source()->provider()->registration_date, date('Y-m-d H:i:s'), 1);
      foreach( $debits as $debit )
      {
        $CI->$name->load($debit);
        if( $amount >= $CI->$name->amount($this->source()->provider()) )
        {
          $CI->$name->funded = 1;
          $CI->$name->save();
          $amount -= $CI->$name->amount($this->source()->provider());
          if( $amount == 0 )
          {
            break;
          }
        }
      }
    }
    // If we just created a credit card payment transaction through the freelance nightly task, then loop through all the
    // payer's debits, and fund as many of them as you can. This should bring the user's balance back up to zero.
    elseif( $this->is(self::$_TYPES['payment method']) and $this->funded and $this->site == config_item('sites')->freelance )
    {
      $index = '_debit_'.$this->id;
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('payment', $name, true);
      $debits = $this->source()->owner()->debits($this->source()->owner()->registration_date, date('Y-m-d H:i:s'), 0);
      $amount = $this->source()->owner()->totalCredits($this->source()->owner()->registration_date, date('Y-m-d H:i:s'), 1) + $this->source()->owner()->totalDebits($this->source()->owner()->registration_date, date('Y-m-d H:i:s'), 1);
      foreach( $debits as $debit )
      {
        $CI->$name->load($debit);
        if( $amount >= $CI->$name->amount($this->source()->owner()) )
        {
          $CI->$name->funded = 1;
          $CI->$name->save();
          $amount -= $CI->$name->amount($this->source()->owner());
          if( $amount == 0 )
          {
            break;
          }
        }
      }
    }
    return $save_successful;
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->source_id ) )
    {
      $this->session->set_validationmsg('Source is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->source_id ) )
    {
      $this->session->set_validationmsg('Invalid source');
      $valid = false;
    }
    if( !$this->_ov->required( $this->site ) )
    {
      $this->session->set_validationmsg('Site is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->site ) )
    {
      $this->session->set_validationmsg('Invalid site');
      $valid = false;
    }
    if( !$this->_ov->required( $this->amount ) )
    {
      $this->session->set_validationmsg('Amount is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_money( $this->amount ) )
    {
      $this->session->set_validationmsg('Invalid amount');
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
    if( !$this->_ov->max_length( $this->note, 250 ) )
    {
      $this->session->set_validationmsg('Note cannot exceed max length of 250');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->funded ) )
    {
      $this->session->set_validationmsg('Invalid funded status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->subtype ) )
    {
      $this->session->set_validationmsg('Invalid subtype');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->project_id ) )
    {
      $this->session->set_validationmsg('Invalid contest');
      $valid = false;
    }
    return $valid;
  }
}
