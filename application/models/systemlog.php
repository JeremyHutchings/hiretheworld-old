<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the system log model
 *
 * This class stores the activity logs for all BaseModel type objects.
 * Each BaseModel object is expected to be able to render its own log
 * entry given the following parameters:
 * - mode ('email', 'rss', 'dashboard')
 * - modified
 * - message_type (message type defined by the client class)
 * - message_text (message text supplied by the client class)
 *
 * Message types are defined by each client object.  Predefined types
 * may be found in self::$_BASE_LOG_TYPES.  Each object type may define
 * up to 1000 message types.  Message types for global models starting
 * from 1e9.  Message types for other object types start from the object
 * type id multiplied by 1000.  Client classes should use
 * getMessageOffset to manage their own message types.
 *
 * The system log is meant to be 'rotated' every week or so.  On
 * rotation, old log entries should be archived to another table to keep
 * the system log relatively short (for better system performance).
 *
 * @package Application
 * @subpackage Models
 */
class SystemLog extends BaseModel
{
  // db attributes;
  /** @var integer */
  public $id;
  /** @var date */
  public $modified;
  /** @var date */
  public $processed;
  /** @var integer */
  public $successor;
  /** @var integer */
  public $global_type;
  /** @var integer */
  public $global_key;
  /** @var integer */
  public $object_type;
  /** @var integer */
  public $object_key;
  /** @var integer */
  public $message_type;
  /** @var string */
  public $message_text;
  /** @var boolean */
  public $message_text_only;

  // Any NON-DB Attribute MUST start with _

  /** @var string table name */
  public $_table;

  /** @var object BaseModel object of $object_type */
  public $_logged_object;

  /** @var array - mapping table to give each base model object an id */
  protected static $_OBJECT_TYPES = array(
    'Project'           => 2,   // contests (both design and idea contests)
    'Job'               => 3,   // freelance jobs
    'VT_Contest'        => 5,   // video contests
    'HTW_User'          => 10,  // General Users
    'DT_User'           => 11,  // Designtourney Specific user
    'FR_User'           => 12,  // Freelance jobs user
    'Entry'             => 20,  // Contest entry
    'ProjectWinner'     => 21,  // Winning contest entry
    'File'              => 25,  // Uploaded File
    'Contract'          => 30,  // Freelance contract
    'Assignment'        => 31,  // Freelance Assignment
    'SystemProject'     => 50,  // system projects
    'PaymentMethod'     => 60,  // Payment Methods
    'Payment'           => 61,  // Payments
    'WithdrawalMethod'  => 62,  // Withdrawal Methods
    'Withdrawal'        => 63,  // Withdrawals
    'Comment'           => 70,  // Comments
    'UserFilter'        => 100, // custom user filters
    'SystemLog'         => 999, // allow the system log to log itself (for unit testing only)
  );

  /** @var array - mapping table to give each global model object an id */
  protected static $_GLOBAL_TYPES = array(
    'BaseModel'     => 0,  // base model
    'BaseProject'   => 1,  // jobs (contests, freelance, video)
    'CI_Email'      => 10, // Emails
  );

  /** @var array - predefined message types (belongs to base model) */
  protected static $_BASE_LOG_TYPES = array(
    0   => 'default',
    1   => 'record created',
    2   => 'record updated',
    3   => 'record deleted',
    998 => 'generic message', // use $message_text field
    999 => 'max base model message',
  );

  // number of message types per object type
  private static $_object_group_size = 1000;

  // global object types start at _global_offset
  private static $_global_offset = 1000000000;

  /**
   * standard constructor
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'system_log';
  }

  /**
   * get the object type id given a base model name
   *
   * Intended usage is to pass the __CLASS__ magic constant in as the
   * first parameter.  Alternatively, we can use get_class().
   *
   * @param string
   * @return mixed (int or false on error)
   */
  public static function getObjectType($class)
  {
    if (isset(self::$_OBJECT_TYPES[$class]))
    {
      return self::$_OBJECT_TYPES[$class];
    }

    return false;
  }

  /**
   * get the base model name given an object type id
   *
   * @param int
   * @return mixed (string or false on error)
   */
  public static function getObjectClass($type_id)
  {
    return array_search($type_id, self::$_OBJECT_TYPES);
  }

  /**
   * get the global type id given a base model name
   *
   * Intended usage is to pass the __CLASS__ magic constant in as the
   * first parameter.  Alternatively, we can use get_class().
   *
   * @param string
   * @return mixed (int or false on error)
   */
  public static function getGlobalType($class)
  {
    if (isset(self::$_GLOBAL_TYPES[$class]))
    {
      return self::$_GLOBAL_TYPES[$class];
    }

    return false;
  }

  /**
   * get the global model name given an object type id
   *
   * @param int
   * @return mixed (string or false on error)
   */
  public static function getGlobalClass($type_id)
  {
    return array_search($type_id, self::$_GLOBAL_TYPES);
  }

  /**
   * get message (type) offset
   *
   * Given a classname, determine its message type offset.  If the
   * classname is not recognized, return false.  Also return false if
   * the type is out of range (i.e. < 0 or >= _global_offset).
   *
   * class - result of get_class
   * type  - message type
   *
   * @param string
   * @param int
   * @return mixed int or false on failure
   */
  public static function getMessageOffset($class, $type = 0)
  {
    // validate type range
    if (($type < 0) || ($type >= self::$_object_group_size))
    {
      return false;
    }

    // search global types first
    $type_id = self::getGlobalType($class);
    if ($type_id === 0)
    {
      // BaseModel
      return ($type_id * self::$_object_group_size) + $type;
    }
    elseif ($type_id !== false)
    {
      return ($type_id * self::$_object_group_size) + $type + self::$_global_offset;
    }

    // search normal types
    $type_id = self::getObjectType($class);
    if ($type_id !== false)
    {
      return ($type_id * self::$_object_group_size) + $type;
    }

    // classname not recognized
    return false;
  }

  /**
   * log a message
   *
   * Saves into the log after populating a new log object.  $globalClass
   * and $globalKey should be available if thie method is called from a
   * BaseModel global object (e.g. BaseProject).
   *
   * globalClass - the class of the global object (see _GLOBAL_TYPES)
   * globalKey   - primary key into the global object
   * objectClass - the class of the client object (see _OBJECT_TYPES)
   * objectKey   - primary key into the client object
   * type        - client-defined message type
   * text        - client-supplied message text
   *
   * Returns log object if the save (insert) was successful, else false.
   *
   * @param string
   * @param int
   * @param string
   * @param int
   * @param int
   * @param string
   * @param bool
   * @param bool
   * @return mixed object|bool
   */
  public static function log($globalClass, $globalKey, $objectClass, $objectKey, $type, $text = null, $textOnly = false, $customType = false)
  {
    $type = ($customType) ? self::getMessageOffset($objectClass, $type) : $type;

    $obj = new self();

    $obj->modified = date('Y-m-d H:i:s');
    $obj->processed = null;
    $obj->successor = null;
    $obj->global_type = self::getGlobalType($globalClass);
    $obj->global_key = $globalKey;
    $obj->object_type = self::getObjectType($objectClass);
    $obj->object_key = $objectKey;
    $obj->message_type = $type;
    $obj->message_text = $text;
    $obj->message_text_only = $textOnly;

    if ($obj->save())
    {
      return $obj;
    }

    return false;
  }

  /**
   * set the successor field to a new system log id
   *
   * $exclude is a list of log id's to exclude.  The $successor id is
   * always excluded.  Pass in false or an empty array to not exclude
   * anything else.
   *
   * Match $objectClass, $objectKey, and $type to load system log
   * records (there may be more than one matching record).  If a
   * successor has already been set, do not match that log entry.  See
   * method log for definitions of objectClass, objectKey, and type.
   *
   * Do NOT update the modified time because the log entry should only
   * record the time it was created at.
   *
   * $successor must be a valid system log id.  Currently this is not
   * enforced, but may be enforced in the future.
   *
   * Returns if the update was successful.
   *
   * @param mixed object|int
   * @param string
   * @param int
   * @param int
   * @param mixed int|array
   * @param bool
   * @return mixed object|bool
   */
  public static function setSuccessor($successor, $objectClass, $objectKey, $type, $exclude = false, $customType = false)
  {
    $obj = new self();
    $table = $obj->_table;

    $type = ($customType) ? self::getMessageOffset($objectClass, $type) : $type;
    $objectType = self::getObjectType($objectClass);

    $successor = (is_object($successor) and is_a($successor, "SystemLog")) ? $successor->id : $successor;

    $exclude = (is_array($exclude)) ? $exclude : array();
    $exclude[] = $successor;

    $ci = &get_instance();
    $status = $ci->db->where(array('object_type' => $objectType, 'object_key' => $objectKey, 'message_type' => $type))
      ->where('successor', null)
      ->where_not_in('id', $exclude)
      ->update($table, array('successor' => $successor));

    return $status;
  }

  /**
   * get matching object and message types
   *
   * Given objectType and messageType, return all matching entries from
   * the system_log table.  Only match entries where the successor field
   * is null.
   *
   * If $checkSuccessor is true (by default), check the successor to
   * make sure that it is null.
   *
   * If $objectType or $messageType are null or false, don't include
   * those fields in the query.
   *
   * @param integer
   * @param integer
   * @param time string
   * @param bool
   * @return array
   */
  public static function getMatchingObjectMessages($objectType, $messageType, $lastProcessed = null, $checkSuccessor = true)
  {
    return self::getMatchingObjectKeyMessages($objectType, $messageType, false, $lastProcessed, $checkSuccessor);
  }

  /**
   * get matching object and message types, and also matching object key
   *
   * Given objectType and messageType, return all matching entries from
   * the system_log table.  Only match entries where the successor field
   * is null.
   *
   * If $checkSuccessor is true (by default), check the successor to
   * make sure that it is null.
   *
   * If $objectType or $messageType are null or false, don't include
   * those fields in the query.
   *
   * @param integer
   * @param integer
   * @param integer
   * @param time string
   * @param bool
   * @return array
   */
  public static function getMatchingObjectKeyMessages($objectType, $messageType, $objectKey, $lastProcessed = null, $checkSuccessor = true)
  {
    $obj = new self();
    $table = $obj->_table;

    if ($checkSuccessor)
    {
      $conditions['successor'] = null;
    }

    if ((!is_null($objectType)) && ($objectType !== false))
    {
      $objectType = (is_numeric($objectType)) ? $objectType : self::getObjectType($objectType);
      $conditions['object_type'] = $objectType;
    }

    if ((!is_null($messageType)) && ($messageType !== false))
    {
      $conditions['message_type'] = $messageType;
    }

    if ((!is_null($objectKey)) && ($objectKey !== false))
    {
      $conditions['object_key'] = $objectKey;
    }

    if ((!is_null($lastProcessed)) && ($lastProcessed !== false))
    {
      $conditions['modified >='] = $lastProcessed;
    }

    $ci = &get_instance();
    return $ci->db->where($conditions)->get($table)->result();
  }

  /**
   * get last matching objectClass, objectType, messageType where
   * successor is not null
   *
   * See method log for definitions of objectClass, objectKey, and type.
   * Ignore objectKey if it is null.
   *
   * @param string
   * @param int
   * @param int
   * @param bool
   * @return mixed object|false
   */
  public static function getLastMessage($objectClass, $objectKey, $type, $customType = false)
  {
    $obj = new self();
    $table = $obj->_table;

    $type = ($customType) ? self::getMessageOffset($objectClass, $type) : $type;
    $objectType = self::getObjectType($objectClass);

    $conditions['successor'] = null;
    $conditions['object_type'] = $objectType;
    $conditions['message_type'] = $type;

    if ((!empty($objectKey)) && ($objectKey !== 0))
    {
      $conditions['object_key'] = $objectKey;
    }

    $ci = &get_instance();
    $result = $ci->db->where($conditions)->order_by('modified', 'desc')->get($table, 1);
    return ($result->num_rows() > 0) ? $result->row() : false;
  }

  /**
   * set the processed field
   *
   * Set the processed field to now() if it is null.
   * Optionally save the processed time into the database.
   *
   * @param bool
   */
  public function setProcessed($updateDB = false)
  {
    if ($this->exists() && empty($this->processed))
    {
      $this->processed = date('Y-m-d H:i:s');

      if ($updateDB)
      {
        $this->save();
      }

    }

  }

  /**
   * load $_logged_object with the BaseModel descendent object of
   * object_type
   *
   * Call setProcessed($updateProcessed) if the read is successful.  By
   * default, this does NOT write into the database, but it does update
   * the processed date in the model.
   *
   * Pass $detached into CI->load->model_temp.  If $detached is true,
   * then we create a new detached object.
   *
   * Returns the status of read, or false if failed.
   *
   * @param bool
   * @param bool
   * @return bool
   */
  public function load_logged_object($updateProcessed = false, $detached = false)
  {
    if (!$this->exists())
    {
      return false;
    }

    // get class to load
    $class = $this->getObjectClass($this->object_type);
    if ($class === false)
    {
      return false;
    }

    // load the model with primary key
    $ci = & get_instance();
    $this->_logged_object = $ci->load->model_temp($class, $detached);

    // clear new object if it shouldn't be loaded with object_key, else
    // try to load via object_key
    if (empty($this->object_key))
    {
      $this->_logged_object->clear();
      $status = true;
    }
    else
    {
      $status = $this->_logged_object->read($this->object_key);
    }

    // always try to setProcessed, but only optionally write back to the
    // database
    if ($status)
    {
      $this->setProcessed($updateProcessed);
    }

    return ($status !== false);
  }

  /**
   * overload load with additional parameters
   *
   * See documentation on functions load and load_logged_object.
   * Assumes that load($object) will always be ok, but still checks
   * exist() on the object before continuing.
   *
   * @param bool $load_logged_object (calls load_logged_object if true)
   * @return bool
   */
  public function load($object, $load_logged_object = false, $updateProcessed = false, $detached = false)
  {
    parent::load($object);
    if (!$this->exists())
    {
      return false;
    }

    if ($load_logged_object === false)
    {
      return true;
    }

    return $this->load_logged_object($updateProcessed, $detached);
  }

  /**
   * this class does not need to be validated because it only takes
   * internal input
   */
  public function validateChild()
  {
    return true;
  }

}
