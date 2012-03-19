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
  public $timestamp;
  /** @var datetime */
  public $start_timestamp;
  /** @var datetime */
  public $end_timestamp;
  /** @var interval */
  public $interval;

  public static $_TYPES = array(
    'manual'    => 1,   // Freelancer manualy sent this update
    'auto'      => 2,   // Update submitted by the client automaticaly
    'system'    => 3,   // System generated update
    'start'     => 4,   // When the client started recording
    'stop'      => 5    // When the client stoped recording
  );

  public static $_STATUS = array(
    'pending'   => 0,   // Update is sent to employer and is waiting to be approved/rejected
    'locked'    => 1,   // Update has been paid for and is locked
    'delayed'   => 2,   // Update has been sent from the client but is delayed before the employer can see it
    'approved'  => 3,   // Update has been approved by the employer
    'rejected'  => 5    // Update has been rejected by the employer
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
   * updates a work diary record with data posted via API.
   *
   * @param {mixed} $user : user object or ID
   * @param {integer} $id : assignment ID
   *
   * @return {boolean} 
   */
  public function apiPost( $user, $postData )
  {
    $userId = self::checkId($user);
    if( !$userId ) return array();
      
    $id = isset($postData['id']) ? $postData['id'] : 0;
    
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

      if( $this->interval == NULL)
        $this->interval = $assignment->application()->terms()->interval;

      // Generate proper status for the new records:
      if( $this->type == self::$_TYPES['auto'] )
        $this->status = self::$_STATUS['delayed'];
      elseif( $this->type == self::$_TYPES['manual'] )
        $this->status = self::$_STATUS['delayed'];
      elseif( $this->type == self::$_TYPES['start'] 
              or $this->type == self::$_TYPES['stop'] )
        $this->status = self::$_STATUS['approved'];

      $this->save();

      // Update assignment's current percent completed
      if( $assignment->percent_complete != $this->percent_complete )
      {
        $assignment->percent_complete = $this->percent_complete;
        $assignment->save();
      }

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
   * Gets all the start/stop records for this assignment
   * between start_time and end_time
   * @param  {integer} $assignment_id
   * @param  {timestamp} $start_time : Y-m-d H:i:s
   * @param  {timestamp} $end_time : Y-m-d H:i:s
   */
  public function getWorkingTimes($assignment_id, $start_time, $end_time)
  {
    $conditions = array();
    $conditions['assignment_id'] = $assignment_id;
    $conditions['type'] = array(self::$_TYPES['start'], self::$_TYPES['stop']);

    if( $start_time != null )
    {
      $conditions['timestamp >='] = $start_time;
    }

    if( $end_time != null )
    {
      $conditions['timestamp <='] = $end_time;
    }

    return $this->get($conditions, array('timestamp'=>'asc'));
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
               ->select('DATE_FORMAT(timestamp, \'%Y-%m-%d\') as maximum_date', false)
               ->limit(1)
               ->order_by('timestamp', 'asc')
               ->get($this->_table);
    }

    // Find the closest update before the end date
    if( isset($end_date) && $end_date != null )
    {
      $conditions['timestamp <='] = $end_date;
      $ret = $this->db->where($conditions)
               ->select('DATE_FORMAT(MAX(timestamp), \'%Y-%m-%d\') as maximum_date', false)
               ->limit(1)
               ->order_by('timestamp', 'desc')
               ->get($this->_table);
    }
    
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
    if( $this->exists() )
    {
      $this->deleted = 1;
      $this->save();

      /********************************
        @TODO REMOVE
      // Create new start/end updates
      $workdiary_model = $this->load->model_temp('workdiary', true);

      //Start
      $workdiary_model->status = self::$_TYPES['start'];
      $workdiary_model->timestamp = $this->start_timestamp;
      $workdiary_model->save();

      //End
      $workdiary_model->clear();
      $workdiary_model->status = self::$_TYPES['stop'];
      $workdiary_model->timestamp = $this->end_timestamp;
      $workdiary_model->save();
      */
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
      if( $this->isType('manual') )
        $this->status = self::$_STATUS['pending'];
      elseif( $this->isType('auto') )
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
      return 'File uploaded.';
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

      
      // interval is seconds
      $hours = (int)($interval / 3600);
      $mins = round(((($interval / 3600) - $hours) * 60), 1);
    }
    else
    {

      //interval is miliseconds
      $hours = (int)($this->interval / 3600000);
      $mins = round((($this->interval % 3600000) / 60000), 1);
    }

    return array('hours' => $hours, 'mins'=> $mins);
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}
