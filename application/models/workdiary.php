<?php if( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the Work Diary model
 *
 * This class manages contractor's work diary records.
 *
 * @package Freelance
 * @subpackage Contract
 */
class WorkDiary extends BaseModel
{
  // db attributes;
  /** @var integer country id */
  public $id;
  /** @var string */
  public $type;
  /** @var integer */
  public $assignment_id;
  /** @var string */
  public $comment;
  /** @var integer */
  public $percent_complete;
  /** @var integer */
  public $status;
  /** @var boolean */
  public $deleted;
  /** @var datetime */
  protected $timestamp;
  /** @var datetime */
  protected $start_timestamp;
  /** @var datetime */
  protected $end_timestamp;
  /** @var interval */
  public $interval;
  /** @var pay_period */
  public $pay_period;
  /** @var client_guid */
  public $client_guid;
  /** @var datetime */
  public $old_offset;
  /** @var datetime */
  public $new_offset;
  /** @var datetime */
  public $created_date;
  /** @var long */
  protected $original_timestamp;
  /** @var long */
  protected $original_start_timestamp;
  /** @var long */
  protected $original_end_timestamp;


  public static $_TYPES = array(
    'manual'    => 1,   // Freelancer manualy sent this update
    'auto'      => 2,   // Update submitted by the client automaticaly
    'system'    => 3,   // System generated update
    'start'     => 4,   // When the client started recording
    'stop'      => 5,   // When the client stoped recording
    'time'      => 6    // Empty records to keep track of working time
  );

  public static $_STATUS = array(
    'pending'   => 0,   // Update is sent to employer and is waiting to be approved/rejected
    'locked'    => 1,   // Update has been paid for and is locked
    'delayed'   => 2,   // Update has been sent from the client but is delayed before the employer can see it
    'approved'  => 3,   // Update has been approved by the employer
    'rejected'  => 5    // Update has been rejected by the employer
  );

  static $_LOG_TYPES = array(
    'update'                      => 10,  // A new update has been made in the work diary
  );

  /**
   * calls parent constructor to construct a table named countries
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'work_diary';
  }

  /**
   * all timestamps are stored as UTC in the data base.
   * overwriting so we get correct time in the views
   */
  public function __get($value)
  {
    $ci = &get_instance();
    $ci->load->helper('date_helper');
    switch ($value)
    {
      case 'timestamp':
        return convertUTCtoLocalString($this->timestamp);
        break;
      case 'start_timestamp':
        return convertUTCtoLocalString($this->start_timestamp);
        break;
      case 'end_timestamp':
        return convertUTCtoLocalString($this->end_timestamp);
        break;
      default:
        return parent::__get($value);
    }
  }

  /**
   * updates a work diary record with data posted via API.
   *
   * @param {object} $user : freelancer, MUST be of an object type
   * @param {integer} $id : assignment ID
   *
   * @return {boolean}
   */
  public function apiPost( $user, $postData )
  {
    // We are not doing self::checkId($user) here because
    // we expect the $user variable to be of a certain type
    if( ! $user instanceof HTW_User ) return false;
    if( ! $user->exists() ) return false;

    $userId = $user->getPK();
    if( !$userId ) return false;

    $id = isset($postData['id']) ? $postData['id'] : 0;

    // Save the client posted timestamps in the db so we can troubleshoot the offset adjustments if necessary
    $id = isset($postData['id']) ? $postData['id'] : 0;
    $id = isset($postData['id']) ? $postData['id'] : 0;
    $id = isset($postData['id']) ? $postData['id'] : 0;

    $postData['original_timestamp'] = $postData['timestamp'];

    if(isset($postData['start_timestamp']))
      $postData['original_start_timestamp'] = $postData['start_timestamp'];

    if(isset($postData['end_timestamp']))
      $postData['original_end_timestamp'] = $postData['end_timestamp'];

    // Java does timestamps in milliseconds while PHP uses seconds
    if(isset($postData['timestamp']))
      $postData['timestamp'] = round($postData['timestamp']/1000);

    if(isset($postData['start_timestamp']))
      $postData['start_timestamp'] = round($postData['start_timestamp']/1000);

    if(isset($postData['end_timestamp']))
      $postData['end_timestamp'] = round($postData['end_timestamp']/1000);

    if(isset($postData['localUTC']))
      $postData['new_offset'] = round($postData['localUTC']/1000) - $_SERVER['REQUEST_TIME'];
    else
      $postData['new_offset'] = 0;

    if(isset($postData['offset']))
      $postData['old_offset'] = round($postData['offset']/1000);
    else
      $postData['old_offset'] = 0;

    // Fix the timestamps
    // vo_last_update
    $this->load->helper('date_helper');

    $o_timestamp = $postData['timestamp'] - $postData['old_offset'];

    if(isset($postData['start_timestamp']))
      $o_start_timestamp = $postData['start_timestamp'] - $postData['old_offset'];

    if(isset($postData['end_timestamp']))
      $o_end_timestamp = $postData['end_timestamp'] - $postData['old_offset'];

    $n_timestamp = $postData['timestamp'] - $postData['new_offset'];

    if(isset($postData['start_timestamp']))
      $n_start_timestamp = $postData['start_timestamp'] - $postData['new_offset'];

    if(isset($postData['end_timestamp']))
      $n_end_timestamp = $postData['end_timestamp'] - $postData['new_offset'];

    // Try to use the offset calculated at the beginning of the interval. If the datetimes are in the future try with new_offset
    if($o_timestamp <= time() && (!isset($postData['start_timestamp']) || $o_start_timestamp <= time()) && (!isset($postData['end_timestamp']) || $o_end_timestamp <= time()))
    {
      // Use Old Offset
      $postData['timestamp'] = $o_timestamp;

      if(isset($postData['start_timestamp']))
        $postData['start_timestamp'] = $o_start_timestamp;
      if(isset($postData['end_timestamp']))
        $postData['end_timestamp'] = $o_end_timestamp;
    }
    else if($n_timestamp <= time() && (!isset($postData['start_timestamp']) || $n_start_timestamp <= time()) && (!isset($postData['end_timestamp']) || $n_end_timestamp <= time()))
    {
      // Use New Offset
      $postData['timestamp'] = $n_timestamp;

      if(isset($postData['start_timestamp']))
        $postData['start_timestamp'] = $n_start_timestamp;

      if(isset($postData['end_timestamp']))
        $postData['end_timestamp'] = $n_end_timestamp;
    }
    else
    {
      // Attach this update to the last update
      $result = $this->get(array('assignment_id'=> $postData['assignment_id']), array('timestamp'=>'desc'), 1);
      if(count($result))
      {
        $latest = $result[0];

        $offset = 0;
        if( isset($latest->end_timestamp) )
        {
          $last_end = new DateTime($latest->end_timestamp, new DateTimeZone('UTC'));
          $offset = $postData['start_timestamp'] - $last_end->getTimestamp();
        }

        $postData['timestamp'] = $postData['timestamp'] - $offset;

        if(isset($postData['start_timestamp']))
          $postData['start_timestamp'] = $postData['start_timestamp'] - $offset;

        if(isset($postData['end_timestamp']))
          $postData['end_timestamp'] = $postData['end_timestamp'] - $offset;
      }
    }

    // Prepare timestamps for insertion into the db
    if(isset($postData['timestamp']))
      $postData['timestamp'] = gmdate("Y-m-d H:i:s", $postData['timestamp']);

    if(isset($postData['start_timestamp']))
      $postData['start_timestamp'] = gmdate("Y-m-d H:i:s", $postData['start_timestamp']);

    if(isset($postData['end_timestamp']))
      $postData['end_timestamp'] = gmdate("Y-m-d H:i:s", $postData['end_timestamp']);

    // Map guid to client_guid for insertion into the db
    if(isset($postData['guid']))
      $postData['client_guid'] = $postData['guid'];
    else
      $postData['client_guid'] = 0;

    if( !$id )
    {
      $this->populate($postData);
      $this->id = 0;

      // If this is not a system message and the comment is not set force it to empty string
      if( ($this->type == self::$_TYPES['auto'] || $this->type == self::$_TYPES['manual']) && $this->comment == NULL)
      {
        $this->comment = '';
      }

      // Get assignment object for this update
      $assignment = $this->assignment();

      // Doesn't belong to this assignment or not hired any more.
      if( $assignment->provider_id != $userId || !$assignment->application()->is('hired') )
        return true;

      if( $this->interval == NULL)
        $this->interval = $assignment->application()->terms()->interval;

      // What pay period this update belongs to
      $this->pay_period = date('YW');

      // Generate proper status for the new records:
      if( $this->type == self::$_TYPES['auto'] )
      {
        if( $user->auto_post )
        {
          $this->status = self::$_STATUS['approved'];
        }
        else
        {
          $this->status = self::$_STATUS['delayed'];
        }
      }
      elseif( $this->type == self::$_TYPES['manual'] )
      {
        if( $user->auto_post )
        {
          $this->status = self::$_STATUS['approved'];
        }
        else
        {
          $this->status = self::$_STATUS['delayed'];
        }
      }
      elseif( $this->type == self::$_TYPES['start'] or $this->type == self::$_TYPES['stop'] or $this->type == self::$_TYPES['time'] )
      {
        $this->status = self::$_STATUS['approved'];
      }
      // Set the current server date
      $this->created_date = date('Y-m-d H:i:s');

      $this->save();

      $this->logClassMessage(self::$_LOG_TYPES['update'], $this->type);

      // Update assignment's current percent completed
      if( $assignment->percent_complete != $this->percent_complete )
      {
        $assignment->percent_complete = $this->percent_complete;
        $assignment->save();
      }

      //Update users last update
      $user->updateVOLastUpdate();

      return true;
    }
    else
    {
      $this->read($id);
      if( $this->exists() and ($this->assignment()->provider_id == $userId) )
      {
        $this->populate($postData);
        $this->save();
        return true;
      }
    }

    return false;
  }

  /**
   * returns a list of all work diary updates filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of activity dates by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array}
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null )
  {
    if( !is_null($limit) )
    {
      if( !is_null($start) ) $this->db->limit( $limit, $start );
      else $this->db->limit( $limit );
    }

    return parent::get( $conditions, $order_by );
  }

  /**
  * This function gets all the updates from the database
  * and joins on the files table for a specific assignment
  */
  public function updates( $conditions, $order_by )
  {
    $ci = & get_instance();
    $file = $ci->load->model_temp('file');
    $this->db->select('files.id as has_file')->join('files', 'files.source_id = work_diary.id', 'left')->where('files.type', $file->type('wdf')->id)->where('files.deleted', 0);
    return $this->get($conditions, $order_by);
  }

  /**
   * returns an instance of the fr_assignments model object for this work diary update
   *
   * @return object
   */
  public function assignment()
  {
    return $this->getRelatedModel('assignment', 'assignment_id');
  }

  /**
   * returns true if work diary update status field is set
   *
   * @param  string $status
   * @return boolean
   */
  public function is($status)
  {
    if( !$this->exists() )
      return false;

    if( isset(self::$_STATUS[$status]) )
    {
      $status = self::$_STATUS[$status];
      return ( $this->status == $status );
    }
    else if( $status ==  'overtime' )
    {
      // @TODO
    }
  }

  /**
   * Returns true if type is the same as input
   * @param  string $type [description]
   * @return boolean
   */
  public function isType($type)
  {
    if( isset(self::$_TYPES[$type]) )
    {
      $type = self::$_TYPES[$type];
      return ( $this->type == $type );
    }
  }

  /**
   * Finds the next available update
   * if start_date is set
   *   Finds the next update AFTER the start_date
   * if end_date is set
   *   Finds the next update BEFORE the end_date
   *
   *  @return TimeStamp
   */
  public function findNextUpdate($assignment_id, $start_date = null, $end_date = null)
  {
    $conditions = array('assignment_id' => $assignment_id, 'deleted =' => 0);

    // Find the closest update after the start date
    if( isset($start_date) && $start_date != null )
    {
      $conditions['timestamp >='] = $start_date;
      $ret = $this->db->where($conditions)
               ->select('timestamp as maximum_date', false)
               ->limit(1)
               ->order_by('timestamp', 'asc')
               ->get($this->_table);
    }

    // Find the closest update before the end date
    if( isset($end_date) && $end_date != null )
    {
      $conditions['timestamp <='] = $end_date;
      $ret = $this->db->where($conditions)
               ->select('MAX(timestamp) as maximum_date', false)
               ->limit(1)
               ->order_by('timestamp', 'desc')
               ->get($this->_table);
    }

    // No data.
    if( !isset($ret) || $ret == null )
      return null;

    $row = $ret->row();
    if( isset($row->maximum_date) )
    {
      return $ret->row()->maximum_date;
    }
    else
    {
      return null;
    }
  }

  public function approve()
  {
    if( $this->exists() )
    {
      $this->status = self::$_STATUS['approved'];
      $this->save();
    }
  }

  public function reject()
  {
    if( $this->exists() && $this->is('pending') )
    {
      $this->status = self::$_STATUS['rejected'];
      $this->save();
    }
  }
  /**
   * Delete the update
   */
  public function delete()
  {
    if( $this->exists() && !$this->is('locked') )
    {
      $this->deleted = 1;
      $this->save();

      // Need to recalculate the invoice if it exists
      // What if there are more than one invoices pending
      $this->load->model('ledger');
      $this->load->model('invoice');

      $assignment = $this->assignment();
      $project_id = $assignment->project_get_project_id();

      $invoice_pay_period = $this->pay_period + 1;
      $invoice = $this->db->where('status', Ledger::$_STATUS['proposed'])
                          ->where('(action & 0x7F400018) = 0x02400018')
                          ->where('DATE_FORMAT(created, \'%Y%u\') = ' . $invoice_pay_period)
                          ->where('project_id', $project_id)
                          ->limit(1)->get('invoices')->row();

      if( $invoice )
      {
        $this->invoice->load($invoice);

        //reverse transactions for the previous bill
        Ledger::reverseTransactions(false, false, false, false, false, false, $this->invoice->id , false, null);

        $new_bill_amount = $assignment->amountBillable($this->pay_period);
        $seconds_worked = $assignment->timeBillable($this->pay_period);
        $bill_time = secondsToString($seconds_worked, true);

        $this->invoice->note = 'Auto Bill for ' . $bill_time->string;


        // Cancel the invoice if new amount is 0
        if( $new_bill_amount <= 0)
        {
          $this->invoice->setRawAmount($assignment, $new_bill_amount);
          $this->invoice->status = Ledger::$_STATUS['cancelled'];
          $this->invoice->save();
        }
        else
        {
          $this->invoice->setRawAmount($assignment, $new_bill_amount);
          $this->invoice->save();

          $employer_id = $assignment->client()->id;
          $project_id = $assignment->project_get_project_id();
          $freelancer_id = $assignment->application()->provider_id;

          Ledger::proposeTransfer($this->invoice->amt_total, $employer_id, $project_id, Ledger::$_TYPE['default'], $freelancer_id, $project_id, Ledger::$_TYPE['default'], null, $this->invoice->note, $this->invoice->id);
        }
      }
    }
  }

  /**
   * Marks the update as approved or pending based on type
   */
  public function sendToEmployer()
  {
    // Can only submit delayed records
    if( $this->exists() && $this->is('delayed') )
    {
      $this->status = self::$_STATUS['approved'];
      $this->save();
    }
  }

  /**
   * Update file (screenshot)
   * @return File
   */
  public function file()
  {
    $index = '_work_diary_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $file = $this->load->model_temp('file', true);
      $file->read( array('source_id' => $this->id, 'type' => $file->type('wdf')->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Return string representation of the update type
   * @return string
   */
  public function typeName()
  {
    if( $this->type == 1 )
      return 'Manual';
    elseif( $this->type == 2 )
      return 'Auto';
    else
      return 'System';
  }

  /**
   * Returns what message to show based on the systemlog
   * @param  SystemLog $log
   * @return string
   */
  public static function systemLogMessage($log)
  {
    $ci = &get_instance();
    $ci->load->model_only(array('SystemLog', 'Contract'));
    if( isset($log->message_type) && $log->message_type == SystemLog::getMessageOffset('Contract', Contract::$_LOG_TYPES['file_uploaded']) )
    {
      $message_data = json_decode($log->message_text);

      return '<a titl="View files" href="' . site_url('freelance/assignments/files/' . $message_data->assignment_id) . '">File uploaded.</a>';
    }
  }

  /**
   * Returns an array with hours and minutes logged for this update
   * @return array ["hours" , "mins"]
   */
  public function getTimeLogged()
  {
    // look at timestamps if they are available
    if( $this->start_timestamp != null && $this->end_timestamp != null)
    {
      $interval = (strtotime($this->end_timestamp) - strtotime($this->start_timestamp));
      return secondsToString($interval);
    }
    else
    {
      return milisecondsToString($this->interval);
    }
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}
