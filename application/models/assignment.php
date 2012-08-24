<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the assignment model
 *
 * This class manages the table of assignments.
 * An assignment is a chunk of work for a contractor on a freelance job (contract).
 *
 * For now we assume that every contract can has only one assignment,
 * but this is going to change when we implement milestones and re-hiring.
 *
 * @package Freelance
 * @subpackage Contract
 */

// project model depends on the BaseProject model
$ci = &get_instance();
$ci->load->model_only('BaseProject');

class Assignment extends BaseProject
{
  /**
   * @var {integer} unique assignment id
   * @access public
   */
  public $id;

  /**
   * @var {string} assignment title. Reserved
   * @access public
   */
  public $title;

  /**
   * @var {integer} job id (refers to a job posting this assignment is based on)
   * @access public
   */
  public $job_id;

  /**
   * @var {integer} contract id
   * @access public
   * @todo  rename to contract_id
   */
  public $application_id;

  /**
   * @var {integer} contractor id
   * @access public
   */
  public $provider_id;

  /**
   * @todo we probably should have conventional 'status' field instead
   * @var {integer} id of the reason why this assignment was ended.
   * @access public
   */
  public $reason_id;

  /**
   * @var {date} assignment start date
   * @access public
   */
  public $start_date;

  /**
   * @var {date} assignment end date
   * @access public
   */
  public $end_date;

  /**
   * @var {integer} current percent of completion
   * @access public
   */
  public $percent_complete;

  /**
   * @var {boolean} do we show the unverified warning? (defaults to 1)
   * @access public
   */
  public $warn_unverified;

  // Any NON-DB Attribute MUST start with _
  static $_LOG_TYPES = array (
    'job_offer_accepted'      => 160,   //A job offer has been accepted and the assignment has started. Check message text for job id.
    'assignment_comment'      => 170,   //A comment has been left on the contract
    'assignment_ended'        => 180   //An assignment related to this job has ended. Check message text for job id.
  );

  // API metadata
  // Map model's fields to API request's fields
  public static $_API_FIELDS = array(
    'fr_assignments.id'               => 'id',
    'fr_assignments.title'            => 'name',
    'fr_assignments.job_id'           => 'job_id',
    'fr_assignments.application_id'   => 'contract_id',
    'fr_assignments.provider_id'      => 'provider_id',
    'fr_assignments.start_date'       => 'start_date',
    'fr_assignments.end_date'         => 'end_date',
    'fr_assignments.percent_complete' => 'percent_complete'
  );

  // What are the intervals for each time scale
  // in the work diary graph.
  // This is used to calculate how much time the
  // freelancer has worked in each interval
  public static $_TIME_SCALE_DIVISIONS = array(
    'day'   =>  24,
    'week'  =>  28,
    'month' =>  58
  );

  /**
   * calls parent constructor to construct a table named fr_assignments
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_assignments';

    // warn_unverified defaults to 1
    $this->warn_unverified = 1;

    $this->_project_type = 101; // arbitrary number
    $this->_project_field_status = '';
    $this->_project_field_deleted = '';
    $this->_project_field_name = '';
  }

  /**
   * returns a list of all assignments for a given user.
   * The user must be involved in these assignments as a contractor
   *
   * @param {mixed} $user : user object or ID
   * @param {integer} $id : assignment ID
   *
   * @return {array} : a list of assignments (an empty array in case of an error)
   */
  public function apiGet( $user, $conditions = array() )
  {
    $userId = self::checkId($user);
    if( !$userId ) return array();

    $condition = array('provider_id' => $userId);
    $conditions = array_merge($conditions, $condition);

    $ret = $this->get($conditions, null, null, null, 'array', self::$_API_FIELDS);

    // For now: assignments list only works for contractors
    //$conditions = array('owner_id' => $userId);
    //$ret = array_merge($ret, $this->get($conditions, null, null, null, 'array', self::$_API_FIELDS));

    return $ret;
  }

  /**
   * prepares an array of filters for get/count functions
   *
   * @param {array} $conditions : filters
   *
   * @return {array}
   */
  protected static function parseConditions($conditions = null)
  {
    if ( !is_array($conditions) ) $conditions = array();

    $ci = &get_instance();

    if( isset($conditions['owner_id']) )
    {
      $ci->db->join('fr_jobs', 'fr_jobs.id = fr_assignments.job_id', 'LEFT');
      $conditions['fr_jobs.owner_id'] = $conditions['owner_id'];
      unset($conditions['owner_id']);
    }

    if( isset($conditions['status']) )
    {
      if( $conditions['status'] == 'completed' )
        $conditions['end_date_not_null'] = array('sql' => 'end_date IS NOT null');
      elseif( $conditions['status'] == 'in-progress' )
        $conditions['end_date_null'] = array('sql' => 'end_date IS null');
      unset($conditions['status']);
    }

    return $conditions;
  }

  /**
   * returns a list of all assignments filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of activity dates by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array} : a list of assignments satisfying giving filters
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null, $format = 'object', $fields = null )
  {
    $ci = &get_instance();

    $conditions = self::parseConditions($conditions);

    $ci->db->group_by($this->_table.'.id');
    if( is_null($order_by) )
      $order_by = array(
        'fr_assignments.end_date'   => 'DESC',
        'fr_assignments.start_date' => 'DESC'
      );

    if( !is_null($limit) )
    {
      if( !is_null($start) ) $ci->db->limit( $limit, $start );
      else $ci->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by, $format, $fields );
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
    $conditions = self::parseConditions($conditions);
    return parent::count( $conditions );
  }

  /**
   * returns the status (active or ended) of the assignment
   *
   * @return string
   */
  public function status()
  {
    if( $this->isActive() )
      return 'In Progress';
    elseif( $this->isEnded() )
      return 'Ended';
  }

  /**
   * Returns the last activitiy of this assignment
   *
   * @return string
   */
  public function lastActivity()
  {
    $now = dbtime();
    if( $this->isActive() )
    {
      $started = diffToString(diff($now, $this->start_date));
      return 'Work started '.$started;
    }
    elseif( $this->isEnded() )
    {
      $ended = diffToString(diff($now, $this->end_date));
      return 'Ended '.$ended;
    }
  }

  public function name()
  {
    return $this->title;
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
   * returns an application that this contract (assignment) is based on
   *
   * @return object
   */
  public function application()
  {
    return $this->getRelatedModel('contract', 'application_id');
  }

  /**
   * returns contract terms for this assignment
   *
   * @return object
   */
  public function contract_terms()
  {
    return $this->application()->terms();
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
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_subcategory_id()
  {
    return $this->job()->category_id;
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

  public function owner()
  {
    return $this->client();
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
   * checks if a given user is one of the contract sides (either employer or provider)
   *
   * @param mixed $user : user object or user ID to be checked
   *
   * @return boolean
   */
  public function involves($user)
  {
    if( !$this->exists() ) return false;

    $user = self::checkId($user);
    if( !$user ) return false;

    $index = '_involves_'.$user;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      if( $this->provider_id == $user or $this->job()->owner_id == $user )
        $this->_custom_vars[$index] = true;
      else
        $this->_custom_vars[$index] = false;
    }

    return $this->_custom_vars[$index];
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
      $this->$index = $payment->amount * $this->feeRate( $payment->date );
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
    return $this->application()->terms()->taxRate();
  }

  /**
   * returns the tax rate for 'now'
   *
   * If $date is null, return the tax rate for 'now'.
   *
   * @return float
   */
  public function taxRateNow($date = null)
  {
    return parent::taxRate(is_null($date) ? dbtime() : $date);
  }

  /**
   * returns the fee rate
   *
   * @return float
   */
  public function feeRate( $date = null )
  {
    if( is_null( $date ) and isset( $this->start_date ) ) $date = $this->start_date;
    return $this->application()->terms()->feeRate( $date );
  }

  /**
   * returns the fee rate for 'now'
   *
   * If $date is null, return the fee rate for 'now'.
   *
   * @param string
   * @return float
   */
  public function feeRateNow($date = null)
  {
    return $this->application()->terms()->feeRate($date);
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
      $amount = $this->application()->terms()->bid / ( 1 - $this->feeRate() );
    }
    elseif( $user->id == $this->provider_id )
    {
      $amount = $this->application()->terms()->bid;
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
   * returns the amount the freelancer has been paid so far
   *
   * @return float
   */
  public function paidToDate()
  {
    $ci = &get_instance();

    $ci->load->model('ledger', 'ledger', true);

    $summary_to_freelancer = Ledger::x_summary($this->job()->owner_id, $this->project_get_project_id(), $this->provider_id, $this->project_get_project_id(), false, false, Ledger::$_STATUS['completed'], null, false, false, false, false, null);
    $summary_to_htw = Ledger::x_summary($this->job()->owner_id, $this->project_get_project_id(), null, $this->project_get_project_id(), false, false, Ledger::$_STATUS['completed'], null, false, false, false, false, null);
    return ($summary_to_freelancer->balance + $summary_to_htw->balance);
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

  public function type()
  {
    return $this->application()->terms()->job_type;
  }

  /**
   * Returns the amount of the final payment withhelf from the freelancer.
   *
   * @return float
   */
  public function withheldPayment()
  {
    $ci = &get_instance();

    $index = '_payments_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('payment', $name, true);
      $this->_custom_vars[$index] = true;
      $withheld_payments = $ci->db->from('payments')->where('source_id', $this->id)->where('type = '.payment::$_TYPES['freelance final payment'])->get()->result();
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
    $ci = &get_instance();

    $index = '_refunds_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('payment', $name, true);
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->db->from('payments')->where( array('source_id'=>$this->id, 'type'=>payment::$_TYPES['refund']) )->get()->result();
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
    $ci = &get_instance();

    $index = '_payments_'.$this->id.'_'.$outstanding;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('payment', $name, true);
      $this->_custom_vars[$index] = true;
      if( $outstanding )
      {
        $ci->db->where('payments.funded = 0');
      }

      $this->$index = $ci->db->from('payments')->where('payments.source_id = '.$this->id.' AND type IN ('.payment::$_TYPES['assignment'].', '.payment::$_TYPES['freelance final payment'].')')->order_by('date', 'desc')->get()->result();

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
   * returns the amount of money corresponding to a term for a job
   *
   * @param object $user
   * @param string $type 'short' by default
   * @return string
   */
  public function terms($user=null, $type = 'short')
  {
    switch( $type )
    {
      case 'full':
        return $this->application()->bid('full');
        break;
      case 'money':
        return $this->application()->bid('short');
        break;
      case 'number':
        return $this->application()->bid();
        break;
      case 'short':
      default:
        if( $this->job()->isFixed() )
        {
          return 'Fixed price - '.$this->application()->bid('short');
        }
        elseif( $this->job()->isHourly() )
        {
          return 'Hourly - '.$this->application()->bid('short');
        }
        break;
    }
  }

  public function budget()
  {
    return $this->application()->bid('short');
  }

  public function typeFull()
  {
    return 'Freelance Job';
  }

  public function getTypeIcon()
  {
    return $this->job()->getTypeIcon();
  }

  public function setPercentCompletes($percent)
  {
    $this->percent_complete = $percent;
    $this->save();
  }

  /**
   * Private Function used to calculate time line work heights
   * generalized to work with all time scales
   */
  private function calculateIntervalHeights($start_time, &$working_hours, &$result, $intervals, $increments, $increment_seconds)
  {
    // Manually adding an end time which is NOW.
    $date_now = dbtime();

    $start = strtotime($start_time);
    $last_start = $start;

    $working = false;

    // If the very first result is a stop then we have been working.
    if( count($working_hours) > 0 && $working_hours[0]->type == WorkDiary::$_TYPES['stop'] && $working_hours[0]->timestamp != $date_now )
    {
      $working = true;
    }

    // Determine the hight of each interval
    for($i = 1;$i <= $intervals;$i++)
    {
      $result[$i] = 0;

      // End of this interval is
      //  +1 hours later in day view
      //  +6 hours in week view
      //  +12 hours in month view
      $end = strtotime('+' . $increments, $start);

      foreach($working_hours as $index=>$working_hour)
      {
        $time = strtotime($working_hour->timestamp);

        // If we have a stop work record and we are working
        // from some time in the past
        if( $working_hour->type == WorkDiary::$_TYPES['stop'] )
        {
          // If the end time is after this interval then mark this
          // interval as 100%
          if( $time >= $end  && $working )
          {
            $check_start = ($last_start > $start) ? $last_start : $start;
            $result[$i] += ($end - $check_start) / $increment_seconds;

            break;
          }
          // If end time is inside the interval then calculate the height
          else if ( $time < $end && $working )
          {
            $check_start = ($last_start > $start) ? $last_start : $start;
            $result[$i] += ($time - $check_start) / $increment_seconds;
            $working = false;

            // We are done with this record, get rid of it
            unset($working_hours[$index]);
          }
        }
        else if ( $working_hour->type == WorkDiary::$_TYPES['start'] )
        {
          // If this is a start record and falls in this interval
          // set the working flag and the height of this interval
          if( ($time >= ($start - 30) || $index == 0) && $time <= $end )
          {
            $working = true;
            // Do not need this record anymore
            unset($working_hours[$index]);
            $last_start = $time;
          }
        }
      }

      // If we are working and we have not found any end times! then just work untill the end
      if( $working && (!isset($result[$i]) || $result[$i] == 0 ) )
      {
        $result[$i] = 1;
      }

      $start = $end;
    }
  }

  public function calculateWorkingPercents($start_time, $end_time, $time_scale)
  {
    $ci = &get_instance();

    $intervals = self::$_TIME_SCALE_DIVISIONS[$time_scale];
    $result = array();

    $ci->load->model('workdiary');
    $conditions = array(
      'assignment_id' => $this->id ,
      'timestamp >='  => $start_time,
      'timestamp <='  => $end_time,
      'deleted !='    => 1
    );

    $messages = $this->workdiary->get($conditions, array('timestamp' => 'asc', 'type'=> 'asc'));

    // We will add the last end record to working_hours at the end of this for each
    $working_hours = array();
    $last_end_timestamp = null;
    foreach( $messages as $index => $message )
    {
      if( abs(strtotime($message->start_timestamp) - strtotime($last_end_timestamp)) > 30 || $index == 0 )
      {
        if( $last_end_timestamp !== null)
        {
          $stop = (object)array(
              'type'      => workdiary::$_TYPES['stop'],
              'timestamp' => $last_end_timestamp
          );
          $working_hours[] = $stop;
        }

        $start = (object)array(
            'type'      => workdiary::$_TYPES['start'],
            'timestamp' => $message->start_timestamp
        );
        $working_hours[] = $start;
      }

      // Stop
      if( $message == end($messages) )
      {
        $stop = (object)array(
            'type'      => workdiary::$_TYPES['stop'],
            'timestamp' => $message->end_timestamp
        );
        $working_hours[] = $stop;
      }

      $last_end_timestamp = $message->end_timestamp;

    }

    // Working_hours is changed inside the function
    // result array is set inside the function
    if( $time_scale == 'day' )
    {
      $this->calculateIntervalHeights($start_time, $working_hours, $result, $intervals, '1 hours', 3600);
    }
    else if ( $time_scale == 'week' )
    {
      $this->calculateIntervalHeights($start_time, $working_hours, $result, $intervals, '6 hours', 21600);
    }
    else if ( $time_scale == 'month' )
    {
      $this->calculateIntervalHeights($start_time, $working_hours, $result, $intervals, '12 hours', 43200);
    }

    return $result;
  }

  /**
   * Returns workdiary updates for this assignment
   * @param  {datetime}  $start_date : Y-m-d H:i:s
   * @param  {datetime}  $end_date : Y-m-d H:i:s
   * @param  {integer} $page : pagination
   */
  public function getWorkdiary($start_date = null, $end_date = null, $page = 1)
  {
    $ci = &get_instance();

    $ci->load->model('workdiary');
    $conditions = array(
      'assignment_id' => $this->id ,
      'timestamp >='  => $start_date,
      'timestamp <='  => $end_date,
      'deleted'       => 0
    );

    $ret = $this->workdiary->get($conditions, array('timestamp' => 'desc', 'type'=> 'asc', 'overtime' => 'desc'), 20, ($page - 1) * 20);
    return $ret;
  }

  /**
   * Gets closest updates based on date and direction
   * @param  {datetime}  $date : Y-m-d H:i:s
   * @param  {string} $direction : back or forward
   */
  public function getClosestUpdate($date, $direction = 'back')
  {
    $ci = &get_instance();

    $ci->load->model('workdiary');
    if($direction == 'forward')
    {
      $new_date = $this->workdiary->findNextUpdate($this->id, $date, null);
    }
    else
    {
      $new_date = $this->workdiary->findNextUpdate($this->id, null, $date);
    }

    // Nothing to show
    if($new_date == null)
    {
      return array('result' => array(), 'new_date' => $date);
    }

    // We convert to local time to see what day in local time we need to find.
    $new_day = convertUTCtoLocalString($new_date);

    // Convert back to UTC to get the full range for the day
    $day_start = convertLocaltoUTCString(date('Y-m-d 00:00:00', strtotime($new_day)));
    $day_end = convertLocaltoUTCString(date('Y-m-d 23:59:59', strtotime($new_day)));

    $conditions = array(
      'assignment_id' =>  $this->id,
      'timestamp >='  =>  $day_start,
      'timestamp <='  =>  $day_end,
      'deleted'       => 0
      );

    return array(
      'result'    => $this->workdiary->get($conditions, array('timestamp' => 'desc', 'type'=> 'asc', 'overtime' => 'desc'), 20, 0),
      'day_start' => $day_start,
      'day_end'   => $day_end,
      'new_date'  => $new_day
    );
  }

  /**
   * returns the number of hours worked for a particular assignment
   *
   * @return array: stdObject
   */
  public function hours()
  {
    $ci = &get_instance();

    if( !isset($this->_custom_vars['_hours']) )
    {
      $this->_custom_vars['_hours'] = true;
      $this->_hours = $ci->db->from('fr_hours')->where( array('assignment_id'=>$this->id) )->get()->result();
    }
    return $this->_hours;
  }

  /**
   *
   * @return {integer}
   */
  public function totalLoggedHours()
  {
    $ci = &get_instance();

    $ci->load->model('workdiary');

    $conditions = array(
      'assignment_id' => $this->id,
      'deleted !='    => 1,
      'type'          => array(WorkDiary::$_TYPES['auto'],WorkDiary::$_TYPES['time']),
      'status'        => WorkDiary::$_STATUS['locked'],
    );

    $times = $this->workdiary->get($conditions, array('timestamp' => 'desc'));

    $total = 0;
    foreach( $times as $time )
    {
      if( strtotime($time->end_timestamp) > strtotime($time->start_timestamp) )
        $total += strtotime($time->end_timestamp) - strtotime($time->start_timestamp);
    }

    $total = ( $total < 0 ) ? 0 : $total;
    return $total;
  }

  /**
   * Returns number of seconds the freelancer has worked for this assignment
   * Uses the timeBillable() function
   *
   * if a workdiary object is passed as for $include_extra_update it will be
   * included in the calculation. This is used when a new workdiary is received
   * so that we can tell if it is an overtime update or not, before actually
   * saving the update into the database.
   *
   * @param string $period
   * @param WorkDiary $include_extra_update
   * @return integer total seconds
   */
  public function timeWorked($period = null, $recalculate = false, $limit_date = null, $page = null)
  {
    if( !$this->exists() )
      return 0;

    // using the same timeBillable rules here
    // but forcing the function to inlclude all updates instead of only approved
    // updates
    $time = $this->timeBillable($period, true, $recalculate, $limit_date, $page);

    return $time;
  }

  /**
   * Amount of time billable for the provided pay period
   *   defaults to current pay period
   *
   * recalculate forces a re calculate ignoring the indexed values.
   *
   * @param  string    $period    YYYYWW
   * @return {integer}            total seconds
   */
  public function timeBillable($period = null, $include_all = false, $recalculate = false, $limit_date = null, $page = null)
  {
    $ci = &get_instance();

    if( !$this->exists() )
      return 0;

    if( $period === null )
      $period = date('YW');

    $extra = !empty($include_extra_update) && isset($include_extra_update->timestamp) ? $include_extra_update->timestamp : '0';
    $index = $this->createIndex( $this->id, $period, ($include_all ? 'include_all': ''), $extra, 'time_billable' );

    if( isset($this->_custom_vars[$index]) && !$recalculate )
      return $this->_custom_vars[$index];

    $terms = $this->application()->terms();
    $cap = $terms->workload * 60 * 60;

    $ci = &get_instance();
    $workdiary = $ci->load->model_temp('workdiary', true);

    // Should not autobill non hourly jobs
    if( $terms->job_type != 'h' )
      return 0;

    $status = array();
    $status[] = WorkDiary::$_STATUS['approved'];

    if($include_all)
    {
      $status[] = WorkDiary::$_STATUS['locked'];
      $status[] = WorkDiary::$_STATUS['delayed'];
    }

    $total = 0;
    $overtime = 0;
    $update_ids = array();

    if( $terms->project_timeline == 2 || $terms->project_timeline == 3 )
    {
      $file = $ci->load->model_temp('file', true);

      // NEED to have files
      $files_join = '';
      $limit_date_query = '';
      $page_query = '';

      if( $terms->project_timeline == 2 )
      {
        $files_join = 'join files on files.source_id = w_x.id and files.deleted =  0 and files.type = ' . $file->type('wdf')->id;
      }

      if( $limit_date != null )
      {
        $limit_date_query =  " and w.timestamp <= '$limit_date'";
        $limit_date_query .= " and w_x.timestamp <= '$limit_date'";
      }

      if( $page != null )
      {
        $page_query = 'limit ' . (20 * ($page - 1)) . ',18446744073709551615 ';
      }

      $valid_updates = $ci->db->query('
          select w.start_timestamp, w.end_timestamp, w.id, w.overtime
          from work_diary w
          join work_diary w_x on w_x.timestamp <= w.end_timestamp
            and w_x.timestamp >= w.start_timestamp
            and w_x.comment IS NOT NULL
          ' . $files_join . '
          where w.type = ' . WorkDiary::$_TYPES['time'] . '
            ' . $limit_date_query . '
            and w.assignment_id = ' . $this->id . '
            and w.deleted = 0
            and w.pay_period = ' . $period . '
            and w.status IN (' . implode(',',$status) . ')
            and w_x.status IN (' . implode(',',$status) . ')
            and w_x.type IN (2,1)
            and w_x.deleted = 0
            and w_x.pay_period = ' . $period . '
          group by w.id
          order by w.start_timestamp desc
          ' . $page_query)->result();

      $last_update = null;
      foreach( $valid_updates as $update )
      {
        $diff = strtotime($update->end_timestamp) - strtotime($update->start_timestamp);
        if( $diff > 0 )
        {
          $is_overtime = $update->overtime == 1;

          if( $is_overtime )
            $overtime += $diff;
          else
            $total += $diff;

          if( $last_update != null )
          {
            $diff = strtotime($update->end_timestamp) - strtotime($last_update->start_timestamp);
            if( $diff > 0 )
            {
              if( $is_overtime )
                $overtime -= $diff;
              else
                $total -= $diff;
            }
          }

          $last_update = $update;
          $update_ids[] = $update->id;
        }
      }
    }
    else if ($terms->project_timeline == 1)
    {
      $conditions = array(
        'work_diary.assignment_id' => $this->id,
        'work_diary.deleted'       => 0,
        'work_diary.type'          => array(WorkDiary::$_TYPES['auto'],WorkDiary::$_TYPES['manual'],WorkDiary::$_TYPES['time']),
        'work_diary.status'        => $status,
        'work_diary.pay_period'    => $period
      );

      if( $limit_date != null )
      {
        $conditions['work_diary.timestamp <='] = $limit_date;
      }

      $limit = null;
      $start = null;
      if( $page != null )
      {
        $limit = 1000000;
        $start = 20 * ($page - 1);
      }

      $updates = $workdiary->updates($conditions, array('timestamp' => 'desc'), $limit, $start);

      $last_update = null;
      foreach( $updates as $update )
      {

        if (!property_exists($update, 'has_file'))
          $should_include = false;
        else
          $should_include = ($update->has_file && isset($update->comment) && strlen($update->comment) > 0);

        if( (($should_include && $update->type == WorkDiary::$_TYPES['auto']) || $include_all)
          && isset($update->start_timestamp) && isset($update->end_timestamp)
          && strtotime($update->end_timestamp) > strtotime($update->start_timestamp) )
        {

          $diff = strtotime($update->end_timestamp) - strtotime($update->start_timestamp);
          $is_overtime = $update->overtime == 1;

          if( $is_overtime )
            $overtime += $diff;
          else
            $total += $diff;

          if( $last_update != null )
          {
            $diff = strtotime($update->end_timestamp) - strtotime($last_update->start_timestamp);
            if( $diff > 0 )
            {
              if( $is_overtime )
                $overtime -= $diff;
              else
                $total -= $diff;
            }
          }

          $last_update = $update;
          $update_ids[] = $update->id;
        }
      }
    }

    $total = ( $total < 0 ) ? 0 : $total;
    $overtime = ( $overtime < 0 ) ? 0 : $overtime;
    $sum = $total + $overtime;

    // if we have overtime then we should bill the whole cap.
    $billable = ( $overtime > 0 && $terms->workload != 0) ? ($terms->workload * 60 * 60) : $total;

    $ret = (object)array(
      'total' => $total,
      'billable' => $billable,
      'overtime' => $overtime + $total - $billable,
      'sum' => $sum,
      'update_ids' => $update_ids);

    $this->_custom_vars[$index] = $ret;
    return $this->_custom_vars[$index];
  }

  /**
   * Total amount billable for given pay period
   *
   * @param  {string} $period YYYYWW
   * @return {integer} total dollar value
   */
  public function amountBillable($period = null, $recalculate = false)
  {
    $time = $this->timeBillable($period, false, $recalculate);

    $total_hours = $time->total / 3600;
    $overtime_hours = $time->overtime / 3600;
    $billable_hours = $time->billable / 3600;

    $bid = $this->application()->bid();

    $amount = (object)array(
      'total'=> $total_hours * $bid,
      'overtime' => $overtime_hours * $bid,
      'billable' => $billable_hours * $bid,
      'sum' => ($total_hours + $overtime_hours) * $bid
    );

    return $amount;
  }

  /**
   * Will go through all OT updates for a pay period to see if they are still
   * in overtime. if not it, will set overtime on the update to 0 and return
   * the invoice id set on the update.
   *
   * used when an updates is deleted, or when hourly cap is changed by the
   * employer
   *
   * @param  integer $period YYYYWW
   */
  public function adjustUpdates($period = null)
  {
    $ci = &get_instance();

    if( !$this->exists() )
      return 0;

    if( $period === null )
      $period = date('YW');

    $workdiary = $ci->load->model_temp('workdiary', true);

    // Delete any time updates that have nothing in the range
    $delete_updates = $ci->db->query("
      select * from work_diary w
      where w.id not in
      (
        select b.id from work_diary a join work_diary b
        on a.assignment_id = b.assignment_id
          and a.assignment_id = {$this->id}
          and a.timestamp >= b.start_timestamp
          and a.timestamp <= b.end_timestamp
          and a.client_guid = b.client_guid
        where a.type in (1,2)
        and a.deleted = 0
        group by b.id
        having count(*) >= 1
      )
      and w.assignment_id= {$this->id} and w.type = " . WorkDiary::$_TYPES['time'] . "
      and w.deleted = 0
      and w.pay_period = {$period}
    ")->result();


    foreach($delete_updates as $update)
    {
      $workdiary->load($update);
      $workdiary->deleted = 1;
      $workdiary->save();
    }

    // Adjust OT now
    $overtime_updates = $workdiary->get(array(
      'deleted'       => 0,
      'assignment_id' => $this->id,
      'pay_period'    => $period,
      'status'        => WorkDiary::$_STATUS['approved'],
      'type'          => array(WorkDiary::$_TYPES['auto'], WorkDiary::$_TYPES['time']),
      'overtime'      => '1'
    ), array('timestamp' => 'asc'));

    $time_worked = $this->timeWorked($period, true);
    $new_time_worked = $time_worked->total;

    $terms = $this->contract_terms();
    $ot_invoice = null;

    foreach($overtime_updates as $update)
    {
      $workdiary->load($update);

      $new_time_worked += (strtotime($workdiary->end_timestamp) - strtotime($workdiary->start_timestamp));

      // Workload is saved in hours, we need to convert to seconds
      if( ($new_time_worked <= $terms->workload * 60 * 60) || $terms->workload == 0 )
      {
        if( $ot_invoice == null && isset($workdiary->invoice_id) )
          $ot_invoice = $workdiary->invoice_id;

        $workdiary->overtime = 0;
        $workdiary->save();
      }
      else
      {
        // As soon as we have an update that makes time worked more than
        // workload stop the loop
        break;
      }
    }

    // Return the invoice id if the OT update is part of an invoice
    return $ot_invoice;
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

  public function feedback($user_id, $source_id)
  {
    if( !$this->exists() )
      return false;

    $ci = &get_instance();
    $comment = $ci->load->model_only('comment');

    $htw_user = $ci->load->model_temp('htw_user', true);
    $assignment = $ci->load->model_temp('assignment', true);

    $assignment->read($source_id);
    if( $this->job()->owner_id == $user_id )
    {
      $user_type = 'client';
      $htw_user->read($assignment->provider_id);
    }
    else
    {
      $user_type = 'provider';
      $htw_user->read($assignment->client()->id);
    }

    $rating = new stdClass();
    $rating->user_name = $htw_user->user_name;
    $rating->score = rating::average(false, $user_id, null, $assignment);

    // extracting the comment string from the comment object
    $rating->comment = Comment::feedbackComments($source_id, config_item('sites')->freelance, $user_type);
    $rating->comment = (is_object($rating->comment)) ? $rating->comment->body : null;

    return array($rating);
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
    $ci = &get_instance();
    $ci->load->model('rating', 'rating', true);
    if ($userType == 'client' or $userType == 'cl')
    {
      return rating::score($this->job()->owner_id, $this);
    }
    elseif ($userType == 'provider' or $userType == 'pr')
    {
      return rating::score($this->provider_id, $this);
    }
    else
    {
      return 0;
    }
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
    $ci = &get_instance();
    $ci->load->model('rating', 'rating', true);

    if ($userType == 'client' or $userType == 'cl')
    {
      return rating::ratings($this->job()->owner_id, $this);
    }
    elseif ($userType == 'provider' or $userType == 'pr')
    {
      return rating::ratings($this->provider_id, $this);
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
    $ci = &get_instance();

    $index = '_'.$table.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $res = $ci->db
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
   * returns feedback comments for the user, who is a provider or client, of a
   * particular source
   *
   * @param object $user
   * @return string
   */
  public function comments($user)
  {
    $ret = '';
    $user_id = self::checkId($user);
    if( !$user_id ) return $ret;

    if( $user_id == $this->provider_id )
    {
      $ret = $this->feedbackComments('provider_comments');
    }
    else
    {
      $ret = $this->feedbackComments('client_comments');
    }
    return $ret;
  }

  /**
   * adds a rating's data for a site into the site_ratings table according to
   * the user type
   *
   * @param array $ratings
   * @param string $user_type 'client' or 'provider'
   */
  public function rateSite($ratings, $user_type)
  {
    $ci = &get_instance();

    switch ($user_type)
    {
      case 'client' :
        $user_id = $this->job()->owner()->id;
        break;
      case 'provider' :
        $user_id = $this->provider_id;
        break;
      default :
        return;
    }

    $ci = &get_instance();
    $ci->load->model_only('Rating');

    Rating::rateSite($user_id, $this, $ratings);
  }

  /**
   * Passes the save call up to parent::save().
   *
   * @return boolean
   */
  public function save()
  {
    if( empty($this->title) ) $this->title = $this->application()->provider_title;
    if( empty($this->title) ) $this->title = $this->job()->title;

    // Save the record
    return parent::save();
  }

  /****************************************************************
   * Rating FUNCTIONALITY
   ****************************************************************/

  /**
   * See superclass documentation.
   *
   * @param mixed object|integer
   * @param string
   * @access public
   * @return bolean
   */
  public function ratedBy($user, $type = 'user')
  {
    return parent::ratedBy($user, $type);
  }

  /****************************************************************
   * BaseProject FUNCTIONALITY
   ****************************************************************/

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_visible()
  {
    // assignments should never be visible in browse
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_global_status()
  {
    // status is not currently used
    return 0;
  }

  /**
   * @return {string} the provider title of the assignment
   */
  public function project_get_name()
  {
    return $this->name();
  }

  /**
   * See superclass documentation.
   *
   * @return  int
   */
  public function project_get_owner_id()
  {
    return $this->owner()->id;
  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    $date = (empty($this->end_date)) ? $this->start_date : $this->end_date;
    return (empty($date)) ? $this->job()->project_get_date() : $date;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_amount()
  {
    // amount is currently not used
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_total()
  {
    // total is currently not used
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_entries()
  {
    // number of entries is always 1
    return 1;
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
    if( !$this->_ov->required( $this->job_id ) )
    {
      $this->session->set_validationmsg('Project is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->job_id ) )
    {
      $this->session->set_validationmsg('Invalid Project');
      $valid = false;
    }
    if( !$this->_ov->required( $this->provider_id ) )
    {
      $this->session->set_validationmsg('freelancer is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->provider_id ) )
    {
      $this->session->set_validationmsg('Invalid freelancer');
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
