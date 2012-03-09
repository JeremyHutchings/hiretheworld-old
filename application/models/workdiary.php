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

  public static $_TYPES = array(
    'manual' => 1,
    'auto'   => 2,
    'system' => 3,
    'start'  => 4,
    'stop'   => 5
  );

  public static $_STATUS = array(
    'pending'   => 0,
    'locked'    => 1,
    'delayed'   => 2,
    'approved'  => 3,
    'rejected'  => 5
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
      if( $this->type == self::$_TYPES['auto'] || $this->type == self::$_TYPES['manual'] && $this->comment == NULL)
      {
        $this->comment = '';
      }

      // Generate proper status for the new records:
      if( $this->type == self::$_TYPES['auto'] )
        $this->status = self::$_STATUS['delayed'];
      elseif( $this->type == self::$_TYPES['manual'] )
        $this->status = self::$_STATUS['delayed'];
      elseif( $this->type == self::$_TYPES['start'] 
              or $this->type == self::$_TYPES['stop'] )
        $this->status = self::$_STATUS['approved'];

      $this->save();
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


  public function getWorkingTimes($assignment_id, $start_time, $end_time)
  {
    return $this->get(array('assignment_id'=>$assignment_id, 'timestamp <='=> $end_time, 'timestamp >='=> $start_time, 'type'=> array(self::$_TYPES['start'], self::$_TYPES['stop'])), array('timestamp'=>'asc'));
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
    if( !$this->exists() ) 
      return false;

    if( isset(self::$_TYPES[$type]) ) 
    {
      $type = self::$_TYPES[$type];
      return ( $this->type == $type );
    }
  }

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

  public function delete()
  {
    // Can only delete delayed records
    if( $this->exists() && $this->is('delayed') )
    {
      $this->deleted = 1;
      $this->save();
    }
  }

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

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }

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

  public function typeName()
  {
    if( $this->type == 1 )
      return 'Manual';
    elseif( $this->type == 2 )
      return 'Auto';
    else
      return 'System';
  }

  public static function systemLogMessage($log)
  {
    $ci = &get_instance();
    $ci->load->model_only(array('SystemLog', 'Contract'));
    if( isset($log->message_type) && $log->message_type == SystemLog::getMessageOffset('Contract', Contract::$_LOG_TYPES['file_uploaded']) )
    {
      return 'File uploaded.';
    }
  }
}
