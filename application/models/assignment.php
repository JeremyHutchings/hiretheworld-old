<?php
/**
 * the assignment model
 *
 * This class manages the table of assignments.
 * An assignment is a contract between an employer and a freelancer
 * regarding the certain job. This model refers to the freelancer model
 * ($provider_id) and the job model ($job_id) classes.
 *
 * @package Freelance
 * @subpackage assignment
 * @todo verification of documentation
 */
class Assignment extends BaseModel
{
  // db attributes
  /** @var integer assignment id */
  var $id;
  /** @var integer */
  var $job_id;
  /** @var integer */
  var $application_id;
  /** @var integer */
  var $provider_id;
  /** @var integer */
  var $reason_id;
  /** @var string */
  var $provider_title;
  /** @var string */
  var $start_date;
  /** @var string */
  var $end_date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var array */
  static $_FEES = array( array('start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.15) );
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
    array('state'=>'YT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05) );
  /** @var array */
  static $_STATUS = array(
    'active'    => 1,
    'ended'     => 2,
    'pending'   => 3,
    'rejected'  => 4
  );
  
  /**
   * calls parent constructor to construct a table named fr_assignments
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_assignments';
  }
  
  /**
   * prepares assignment status for the filter
   *
   * @param {mixed} $status null by default
   * 
   * @return {array}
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
        if( isset(self::$_STATUS[$status]) )
          return array(self::$_STATUS[$status]);
        elseif (is_numeric($status))
          return array($status);
      }
    }
    
    return array();
  }

  /**
   * prepares an array of filters for get/count functions
   *
   * @param {array} $conditions : filters
   *
   * @return {array}
   */
  protected function parseConditions($conditions = null)
  {
    if ( !is_array($conditions) ) $conditions = array();
    
    if( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);
    
    if( isset($conditions['owner_id']) )
    {
      $this->db->join('fr_jobs', 'fr_jobs.id = '.$this->_table.'job_id', 'LEFT');
      $conditions['fr_jobs.owner_id'] = $conditions['owner_id'];
      unset($conditions['owner_id']);
    }    
  } 

  /**
   * returns a list of all assignments filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of activity dates by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array} : a list of applications satisfying giving filters
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null )
  {
    $conditions = $this->parseConditions($conditions);
    
    $this->db->group_by($this->_table.'.id');
    if( is_null($order_by) ) $order_by = array( 'end_date' => 'DESC', 'start_date' => 'DESC' );
    if( !is_null($limit) )
    {
      if( !is_null($start) ) $this->db->limit( $limit, $start );
      else $this->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by );
  }

  /**
   * returns the number of assignments filtered by given parameters
   *
   * @param {array} $conditions : filters
   *
   * @return {integer} 
   */
  public function count( $conditions = null )
  {
    $conditions = $this->parseConditions($conditions);
    return parent::count( $conditions );
  }

  /**
   * returns the status (active or ended) of the assignment
   *
   * @return string
   */
  public function status()
  {
    $now = date('Y-m-d H:i:s');
    if( $this->isActive() )
    {
      $started = diffToString(diff($now, $this->start_date));
      return 'Started '.$started;
    }
    elseif( $this->isEnded() )
    {
      $ended = diffToString(diff($now, $this->end_date));
      return 'Ended '.$ended;
    }
  }

  /**
   * returns an application that this contract (assignment) is based on
   *
   * @return object
   */
  public function application()
  {
    return $this->getRelatedModel('candidate', 'application_id');
  }

  /**
   * returns an instance of the fr_user model object for the assignment's provider
   *
   * @return object
   */
  public function provider()
  {
    return $this->getRelatedModel('fr_user', 'provider_id');
  }

  /**
   * returns an instance of the user model object for the assignment's owner
   *
   * @return object
   */
  public function client()
  {
    return $this->getRelatedModel('job', 'job_id')->owner();
  }

  /**
   * returns an instance of the job model object for the assignment's job
   *
   * @return object
   */
  public function job()
  {
    return $this->getRelatedModel('job', 'job_id');
  }

  /**
   * returns an instance of the reason model object for the assignment's ending reason
   *
   * @return object
   */
  public function reason()
  {
    return $this->getRelatedModel('reason', 'reason_id');
  }

  /**
   * returns true if the assignment was rejected
   * @return boolean
   */
  public function isRejected()
  {
    return $this->reason_id == self:: $_STATUS['rejected'];
  }

  /**
   * returns the amount of money corresponding to a term for a job
   *
   * @param object $user
   * @param string $type 'short' by default
   * @return string
   */
  public function terms($user, $type='short')
  {
    $amount = 0;
    if( $user->id == $this->client()->id )
    {
      $amount = $this->application()->bid / ( 1 - $this->feeRate() );
    }
    elseif( $user->id == $this->provider_id )
    {
      $amount = $this->application()->bid;
    }

    switch( $type )
    {
      case 'full':
        if( $this->job()->isFixed() )
        {
          return 'Fixed price - '.money($amount).' USD ( $'.number_format($this->provider()->upfront_payment, 2).' Upfront, Delivery in '.$this->provider()->delivery().')';
        }
        elseif( $this->job()->isHourly() )
        {
          return 'Hourly - '.money($amount).' USD per hour ( Delivery in '.$this->provider()->delivery().')';
        }
        break;
      case 'money':
        if( $this->job()->isFixed() )
        {
          return money($amount).' USD';
        }
        elseif( $this->job()->isHourly() )
        {
          return money($amount).' USD per hour';
        }
        break;
      case 'number':
        return $amount;
        break;
      case 'short':
      default:
        if( $this->job()->isFixed() )
        {
          return 'Fixed price - '.money($amount).' USD';
        }
        elseif( $this->job()->isHourly() )
        {
          return 'Hourly - '.money($amount).' USD per hour';
        }
        break;
    }
  }

  /**
   * returns the fee
   *
   * @param object $payment
   * @return float
   */
  public function fee( $payment )
  {
    $index = '_fee_'.$payment->date.'_'.$payment->amount;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $this->_custom_vars[$index] = true;
      $this->$index = $payment->amount * $this->feeRate();
    }
    return $this->$index;
  }

  /**
   * returns the tax
   *
   * @param object $payment
   * @return float
   */
  public function tax( $payment )
  {
    $index = '_tax_'.$payment->date.'_'.$payment->amount;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      if( strtolower( $this->job()->owner()->address()->country()->code ) == 'ca' )
      {
        $this->$index = $this->fee($payment) * $this->taxRate();
      }
      else
      {
        $this->$index = 0;
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns the tax rate
   *
   * @return float
   */
  public function taxRate()
  {
    if( !is_null($this->start_date) )
    {
      $date = $this->start_date;
    }
    else
    {
      $date = date('Y-m-d H:i:s');
    }

    if( $this->job()->owner()->address($date)->country()->code == 'CA' )
    {
      foreach( self::$_TAXES as $tax )
      {
        if( strtotime($tax['start_date']) <= strtotime($date) and ( is_null($tax['end_date']) or strtotime($tax['end_date']) >= strtotime($date) ) and $tax['state'] == $this->job()->owner()->address($date)->state )
        {
          return $tax['rate'];
          break;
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
  public function feeRate()
  {
    if( !is_null($this->start_date) )
    {
      $date = $this->start_date;
    }
    else
    {
      $date = date('Y-m-d');
    }

    foreach( self::$_FEES as $fee )
    {
      if( strtotime($fee['start_date']) <= strtotime($date) and ( is_null($fee['end_date']) or strtotime($fee['end_date']) >= strtotime($date) ) )
      {
        return $fee['rate'];
        break;
      }
    }
  }

  /**
   * checks if the assignment is active
   *
   * @return boolean true if the assignment is active
   */
  public function isActive()
  {
    return( isset($this->start_date) and is_null($this->end_date) );
  }

  /**
   * checks if the assignment has ended
   *
   * @return boolean true if the assignment has ended
   */
  public function isEnded()
  {
    return ( isset( $this->end_date) );
  }

  /**
   * returns the amount that the user has been billed so far
   *
   * @return float
   */
  public function billedToDate($user)
  {
    if( $user->id == $this->client()->id )
    {
      $amount = $this->provider()->bid / ( 1 - $this->feeRate() );
    }
    elseif( $user->id == $this->provider_id )
    {
      $amount = $this->provider()->bid;
    }

    if( $this->job()->isFixed() )
    {
      return $amount;
    }
    else
    {
      return $amount * $this->hoursBilled();
    }
  }

  /**
   * returns the amount the client has paid so far
   *
   * @return float
   */
  public function paidToDate()
  {
    $total = 0;

    foreach( $this->payments() as $payment ) $total += $payment->amount;
    foreach( $this->refunds() as $refund ) $total -= $refund->amount;

    return $total;
  }

  /**
   * returns the amount the provider has been paid so far, or returns the amount the client has paid so far
   *
   * @return float
   */
  public function receivedToDate()
  {
    $total = 0;

    foreach( $this->payments() as $payment ) $total += ( $payment->amount - $this->feeRate() * $payment->amount );
    foreach( $this->refunds() as $refund ) $total -= ( $refund->amount - $this->feeRate() * $refund->amount );

    return $total;
  }

  /**
   * Returns 'true' if this assignment has the final payment withheld from the freelancer.
   *
   * @return boolean
   */
  public function finalPaymentIsWithheld()
  {
    if( $this->withheldPayment() > 0 )
      return true;
    else
      return false;
  }

  /**
   * Returns the amount of the final payment withhelf from the freelancer.
   *
   * @return float
   */
  public function withheldPayment()
  {
    $index = '_payments_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('payment', $name, true);
      $this->_custom_vars[$index] = true;
      $withheld_payments = $this->db->from('payments')->where('source_id', $this->id)->where('type = '.payment::$_TYPES['freelance final payment'])->get()->result();
      $this->$index = 0;
      foreach ($withheld_payments as $payment)
      {
        $this->$index += ( $payment->amount - $this->feeRate() * $payment->amount );
      }
    }
    return $this->$index;
  }

  /**
   * returns payments, of a particular source, that are refunds
   *
   * @return array: stdObject
   */
  public function refunds()
  {
    $index = '_refunds_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('payment', $name, true);
      $this->_custom_vars[$index] = true;
      $this->$index = $this->db->from('payments')->where( array('source_id'=>$this->id, 'type'=>payment::$_TYPES['refund']) )->get()->result();
    }
    return $this->$index;
  }

  /**
   * returns payments, of a particular source, that are from assignments
   *
   * @param boolean $outstanding false by default
   * @return array: stdObject
   */
  public function payments($outstanding = false)
  {
    $index = '_payments_'.$this->id.'_'.$outstanding;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('payment', $name, true);
      $this->_custom_vars[$index] = true;
      if( $outstanding )
      {
        $this->db->where('payments.funded = 0');
      }

      $this->$index = $this->db->from('payments')->where('payments.source_id = '.$this->id.' AND type IN ('.payment::$_TYPES['assignment'].', '.payment::$_TYPES['freelance final payment'].')')->order_by('date','desc')->get()->result();

    }
    return $this->$index;
  }

  /**
   * returns the outstanding credits
   *
   * @return float
   */
  public function outstandingCredits()
  {
    $total = 0;
    foreach( $this->payments(true) as $credit )
    {
      $total += $credit->amount;
    }
    return $total;
  }

  /**
   * returns the user's current balance
   *
   * @param object $user
   * @return float
   */
  public function balance($user)
  {
    return abs( number_format($this->billedToDate($user), 2) - number_format($this->paidToDate($user), 2) );
  }

  /**
   * adds a rating's data for a site into the site_ratings table according to the user type
   *
   * @param array $ratings
   * @param string $user_type 'client' or 'provider'
   */
  public function rateSite($ratings, $user_type)
  {
    if( $user_type == 'client' )
      $user_id = $this->job()->owner()->id;
    else
      $user_id = $this->provider_id;
    foreach($ratings as $key=>$value)
    {
      $this->db->insert( 'site_ratings', array( 'source_id'=>$this->id, 'rating_id'=>$key, 'user_id'=>$user_id, 'value'=>$value, 'date'=>date('Y-m-d H:i:s'), 'site'=>config_item('sites')->freelance ) );
    }
  }

  /**
   * returns the number of hours worked for a particular assignment
   *
   * @return array: stdObject
   */
  public function hours()
  {
    if( !isset($this->_custom_vars['_hours']) )
    {
      $this->_custom_vars['_hours'] = true;
      $this->_hours = $this->db->from('fr_hours')->where( array('assignment_id'=>$this->id) )->get()->result();
    }
    return $this->_hours;
  }

  /**
   * returns the number of hours that has been billed
   *
   * @return float
   */
  public function hoursBilled()
  {
    $hours = 0;
    foreach($this->hours() as $hour)
    {
      $hours += $hour->amount;
    }
    return $hours;
  }

  /**
   * returns the feedback score for the given user on the current assignment
   *
   * @param {string} $userType : 'client' or 'provider'
   *
   * @return float
   */
  public function feedbackScore($userType)
  {
    $CI = &get_instance();
    $CI->load->model('rating', 'rating', true);
    if ($userType == 'client' or $userType == 'cl')
    {
      return rating::score($this->job()->owner_id, $this->id);
    }
    elseif ($userType == 'provider' or $userType == 'pr')
    {
      return rating::score($this->provider_id, $this->id);
    }
    else
    {
      return 0;
    }
  }

  /**
   * returns the user's feedback score for an assignment if it has been scored, otherwise returns a message stating it's awaiting feedback
   *
   * @param {string} $userType : 'client' or 'provider'
   *
   * @return string
   */
  public function feedbackScoreText($userType)
  {
    $score = $this->feedbackScore($userType);
    if ($score and ($userType == 'client' or $userType == 'cl'))
    {
      $text = 'Employer has scored '.round($score, 2).'/5 on this assignment';
    }
    elseif ($score and ($userType == 'provider' or $userType == 'pr'))
    {
      $text = 'Contractor has scored '.round($score, 2).'/5 on this assignment';
    }
    else
    {
      $text = 'This assignment is awaiting feedback';
    }

    return $text;
  }

  /**
   * Returns the user's rating summary separately for each criteria in an array.
   *
   * @param {string} $userType : 'client' or 'provider'
   *
   * @return {array: stdClass} (ratings)
   */
  public function feedbackRatings($userType)
  {
    $CI = &get_instance();
    $CI->load->model('rating', 'rating', true);

    if ($userType == 'client' or $userType == 'cl')
    {
      return rating::ratings($this->job()->owner_id, $this->id);
    }
    elseif ($userType == 'provider' or $userType == 'pr')
    {
      return rating::ratings($this->provider_id, $this->id);
    }
    else
    {
      return array();
    }
  }

  /**
   * returns feedback comments of a particular source
   *
   * @param string $table
   * @return string
   */
  protected function feedbackComments($table)
  {
    $index = '_'.$table.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $res = $this->db
        ->from($table)
        ->join('comments', $table.'.comment_id=comments.id')
        ->where('source_id = '.$this->id)
        ->where('site = '.config_item('sites')->freelance)
        ->get()->row();

      if (is_object($res))
      {
        $this->$index = $res->body;
      }
      else
      {
        $this->$index = '';
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns feedback comments for the provider
   *
   * @return string
   */
  public function feedbackCommentsProvider()
  {
    return $this->feedbackComments('provider_comments');
  }

  /**
   * returns feedback comments for the client
   *
   * @return string
   */
  public function feedbackCommentsClient()
  {
    return $this->feedbackComments('client_comments');
  }

  /**
   * returns feedback comments for the user, who is a provider or client, of a particular source
   *
   * @param object $user
   * @return string
   */
  public function comments($user)
  {
    if ( $user->id == $this->provider_id )
    {
      return $this->feedbackComments('provider_comments');
    }
    else
    {
      return $this->feedbackComments('client_comments');
    }
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->job_id ) )
    {
      $this->session->set_validationmsg('Job is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->job_id ) )
    {
      $this->session->set_validationmsg('Invalid job');
      $valid = false;
    }
    if( !$this->_ov->required( $this->provider_id ) )
    {
      $this->session->set_validationmsg('Contractor is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->provider_id ) )
    {
      $this->session->set_validationmsg('Invalid Contractor');
      $valid = false;
    }
    if( !$this->_ov->required( $this->provider_title ) )
    {
      $this->session->set_validationmsg('Contractor title is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->provider_title, 100 ) )
    {
      $this->session->set_validationmsg('Contractor title cannot exceed max length of 100');
      $valid = false;
    }
    if( !$this->_ov->required( $this->start_date ) )
    {
      $this->session->set_validationmsg('Start date required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_datetime( $this->start_date ) )
    {
      $this->session->set_validationmsg('Invalid start date');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime_not_required( $this->end_date ) )
    {
      $this->session->set_validationmsg('Invalid end date');
      $valid = false;
    }
    if( !$this->_ov->valid_id_not_required( $this->reason_id ) )
    {
      $this->session->set_validationmsg('Invalid reason');
      $valid = false;
    }
    return $valid;
  }
}