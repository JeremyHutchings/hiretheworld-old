<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the subscriptions model
 *
 * This class manages the table of user subscriptions.
 *
 * Users can subscribe to a global, object, and message type.  There may
 * also be an object_key specific to a particular object_type.
 *
 * The negation of global_mask is AND'ed against the global delivery
 * options, and the result of that is OR'ed against delivery_options.
 * These values are used to determine when each subscription runs.
 *
 * The want_* flags determine the action to take when the subscription
 * is processed.  These flags are transferred to the users_log_messages
 * table.
 *
 * The 'processed' field should be set whenever the subscription record
 * is processed.  This means that if a subscription run 'immediate'ly,
 * it will not be run on any of the digest days because 'immediate'
 * takes precedence.  i.e. the delivery options tell each subscription
 * record when to run, and the subscription should not care why it is
 * being run.
 *
 * @package Application
 * @subpackage Models
 */
class Subscription extends BaseModel
{
  // db attributes;
  /** @var integer */
  public $id;
  /** @var datetime */
  public $modified;
  /** @var datetime */
  public $processed;
  /** @var datetime */
  public $trigger_time;
  /** @var integer */
  public $user_id;
  /** @var integer */
  public $global_type;
  /** @var integer */
  public $object_type;
  /** @var integer */
  public $object_key;
  /** @var integer */
  public $message_type;
  /** @var integer */
  public $global_mask;
  /** @var integer */
  public $delivery_options;
  /** @var boolean */
  public $want_email;
  /** @var boolean */
  public $want_rss;
  /** @var boolean */
  public $want_dashboard;

  // Any NON-DB Attribute MUST start with _

  /** @var string table name */
  public $_table;

  // digests currently run at midnight
  public static $_DELIVERY_OPTIONS = array(
    1   => 'immediate',         // immediate delivery (regularly over the day at system-determined intervals)
    2   => 'two times daily',   // run at system-determined times twice daily (once is at the daily digest time)
    4   => 'three times daily', // run at system-determined times three times daily (once is at the daily digest time)
    8   => 'digest monday',     // digest on a certain day (at a system-determined time)
    16  => 'digest tuesday',
    32  => 'digest wednesday',
    64  => 'digest thursday',
    128 => 'digest friday',
    256 => 'digest saturday',
    512 => 'digest sunday'
  );

  /**
   * standard constructor
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'subscriptions';
  }

  /**
   * get global delivery options
   *
   * The global delivery options are set outside the subscriptions
   * table.  Currently, they are found in htw_user(?).
   *
   * This function MUST return an integer.
   *
   * @return int
   */
  public function getGlobalDeliveryOptions()
  {
    $ci = & get_instance();
    $user = $ci->load->model_temp('htw_user', true);
    $user->read($this->user_id);

    // start off by assuming the user doesn't want any notifications
    $preference = 0;
    switch($this->message_type)
    {
      //If this subscription is for contest extension(2101) make sure the message is sent
      case 2101:
      //If this subscription is for pending job expiry (3011) or that a job has expired (3012) make sure the message is sent
      case 3011:
      case 3012:
        //Set the preference to immediate (1). If this message type ever becomes a user option then this block of code will need to be augmented with preferred days for expiry notifications
        $preference = 1;
        break;

      //If this subscription is for new jobs and contests
      case 50004:
        // If user wants email notification for new jobs and contests
        if($user->prefers(26))
        {
          // get the preferred notification days for new projects for
          // this specific user
          $preferred_days = $user->preferredNotificationDays(26);

          // preference will be the sum of 2^x
          // where x is the day the user wants notifications
          // plus 2. (2^3 is the start which means user wants a
          // notification on monday).
          foreach ($preferred_days as $day)
            $preference += pow(2, $day + 2);
        }
    }
    return $preference;
  }

  /**
   * get processed delivery options
   *
   * The negation of global_mask is AND'ed against the global delivery
   * options, and the result of that is OR'ed against delivery_options.
   * These values are used to determine when each subscription runs.
   *
   * @return int
   */
  public function getDeliveryOptions()
  {
    $globalOptions = $this->getGlobalDeliveryOptions();
    $options = ((~(int)$this->global_mask) & $globalOptions);
    return ($options | (int)$this->delivery_options);
  }

  /**
   * should this subscription record be run right now?
   *
   * Take the last processed time into account, mask against the global
   * delivery options and return true if this subscription record should
   * be run right now.
   *
   * see $_DELIVERY_OPTIONS for flag definitions.
   *
   * @return bool
   */
  public function shouldRun()
  {
    if(isset($this->trigger_time) && date('Y-m-d H:i:s')<$this->trigger_time)
    {
      return false;
    }

    $options = $this->getDeliveryOptions();

    if ($options & 1)
    {
      // immediate always runs
      return true;
    }

    // For all other options, since every subscription should be run
    // at midnight, if the last subscription was run before midnight,
    // and the delivery option is set, we should run the subscription
    // now.
    $processed = (empty($this->processed)) ? 0 : strtotime($this->processed);

    // get time at midnight today
    $midnight = strtotime(date('Y-m-d 00:00:00'));
    if (($options & (2 | 4)) && ($processed < $midnight))
    {
      return true;
    }

    // handle 2 or 3 times per day
    // - 2 times a day also runs at 12:00 (noon)
    // - 3 times a day also runs at 08:00 and 16:00
    $time_now  = strtotime(date('Y-m-d H:i:s')); // using strtotime for consistent timezone handling
    $time_0800 = strtotime(date('Y-m-d 08:00:00'));
    $time_1200 = strtotime(date('Y-m-d 12:00:00'));
    $time_1600 = strtotime(date('Y-m-d 16:00:00'));

    if (($options & 2) && ($processed < $time_1200) && ($time_1200 <= $time_now))
    {
      return true;
    }

    if (($options & 4) &&
        (($processed < $time_0800) && ($time_0800 <= $time_now) ||
         (($processed < $time_1600) && ($time_1600 <= $time_now))))
    {
      return true;
    }

    // see if each day's digest should run (if the day's digest flag is
    // set)

    // current day of the week (sunday is 7)
    $dow = (int)date('N');

    // 'digest monday' starts at 2^3
    $dayMask = pow(2, $dow + 2);
    if (($options & $dayMask) && ($processed < $midnight))
    {
      return true;
    }

    // don't need to run right now
    return false;
  }

  /**
   * update the modified time
   *
   * Optionally save the modified time into the database.
   *
   * @param bool
   */
  public function setModified($updateDB = false)
  {
    $this->modified = date('Y-m-d H:i:s');
    if ($updateDB)
    {
      $this->save();
    }

  }

  /**
   * update the processed time
   *
   * Optionally save the processed time into the database.
   *
   * @param bool
   */
  public function setProcessed($updateDB = false)
  {
    $this->processed = date('Y-m-d H:i:s');
    if ($updateDB)
    {
      $this->save();
    }

  }

  /**
   * Update the processed time for a specific user_id and message type
   *
   * This function is used when the user activates email notifications
   *
   * @param int $user_id
   * @param int $message_type
   */
  public static function setProcessedAll($user_id, $message_type)
  {
    $ci = & get_instance();
    $obj = new self();
    $table = $obj->_table;

    $ci->db->set(array('processed'=> date('Y-m-d H:i:s')) )->where(array('user_id'=> $user_id, 'message_type'=> $message_type))->update($table);
  }

  /**
   * load a subscription by object type
   *
   * Load a subscription object by objectType, messageType, objectKey
   *
   * @param int
   * @param int
   * @param int
   * @param int
   * @return bool (result of read)
   */
  public function readByObjectType($user_id, $objectType, $messageType = 0, $objectKey = null)
  {
    $conditions['user_id'] = $user_id;
    $conditions['object_type'] = $objectType;
    $conditions['message_type'] = $messageType;

    if (!is_null($objectKey))
    {
      $conditions['object_key'] = $objectKey;
    }

    return $this->read($conditions);
  }

  /**
   * load a subscription by object class
   *
   * calls readByObjectType
   *
   * @param int
   * @param string
   * @param int
   * @param int
   * @return bool (result of read)
   */
  public function readByObjectClass($user_id, $objectClass, $messageType = 0, $objectKey = null)
  {
    $ci = & get_instance();
    $ci->load->model_only('SystemLog');

    $objectType = SystemLog::getObjectType($objectClass);
    if (empty($objectType))
    {
      return false;
    }

    return $this->readByObjectType($user_id, $objectType, $messageType, $objectKey);
  }

  /**
   * set global, object types
   *
   * obj is the BaseModel object we initialize from.  If objKey is true,
   * set object_key from $obj->$_pk, else use objKey directly if it is
   * not false.
   *
   * Return false if $obj is not a supported class, else true
   *
   * @param string
   * @param mixed
   * @return bool
   */
  public function setFromObj($obj, $objKey = false)
  {
    // make sure that $obj is a supported class first
    $gblType = SystemLog::getGlobalType($obj->logGetGlobalClass());
    $objType = SystemLog::getObjectType(get_class($obj));
    if (($gblType === false) && ($objType === false))
    {
      return false;
    }

    $this->global_type = $gblType;
    $this->object_type = $objType;

    if ($objKey === true)
    {
      $this->object_key = $obj->getPK();
    }
    elseif ($objKey !== false)
    {
      $this->object_key = $objKey;
    }

    return true;
  }

  /**
   * run this subscription
   *
   * Returns an object containing an identifying string for the model
   * that created the log entry, and an array, the result of a ci db
   * query on the system_log table.
   *
   * We should not name this method logMessageList, even though that is
   * what it does, to allow the subscription model to create log
   * entries too.
   *
   * @return object (string 'identity', array 'data')
   */
  public function getLogEntries($options = null)
  {
    $ci = & get_instance();
    $ci->load->model_only('SystemLog');

    if( is_array($options) && array_key_exists('object_type', $options) )
    {
      // load object of class mapped to object_type
      $objClass = SystemLog::getObjectClass($options['object_type']);
      $obj = $ci->load->model_temp($objClass, true);
    }
    else
    {
      // load object of class mapped to object_type
      $objClass = SystemLog::getObjectClass($this->object_type);
      $obj = $ci->load->model_temp($objClass, true);
    }

    // if object_key is not empty, then try to read() into the linked
    // object_type's object.
    if (!empty($this->object_key))
    {
      $obj->read($this->object_key);
    }

    if(is_array($options) && array_key_exists('message_type', $options))
    {
      $message_type = $options['message_type'];
    }
    else
    {
      $message_type = $this->message_type;
    }


    if(is_array($options) && array_key_exists('processed', $options))
    {
      $processed = $options['processed'];
    }
    else
    {
      $processed = $this->processed;
    }

    // call the logMessageList function and return the results
    $data->identity  = $obj->subscriptionIdentifyClass($message_type, $options);
    $data->data = $obj->logMessageList($message_type, $processed, $options);

    return $data;
  }

  /**
   * return a list of user_id's that have subscriptions
   *
   * @param array
   *
   * @return array
   */
  public static function getSubscribedUsers($message_types = null, $order_by = null)
  {
    $obj = new self();
    $table = $obj->_table;

    $ci = &get_instance();

    $ci->db->select('user_id')->distinct();

    if (!empty($message_types))
    {
      $ci->db->where_in('message_type', $message_types);
    }

    if( !empty($order_by) )
    {
      $ci->db->order_by( $order_by );
    }

    return extract_subelements_from_array($ci->db->get($table)->result(), 'user_id');
  }

  /**
   * return a list of subscription records (ids) to run
   *
   * @param int
   * @param mixed int|array
   * @param mixed int|array
   * @return array
   */
  public static function getPendingSubscriptions($user_id = null, $object_type = null, $message_type = null)
  {
    // TODO: we should write sql to only pull in subscriptions that
    // haven't been run yet, but for now, we'll run through every
    // subscription record and test with function shouldRun

    $obj = new self();
    $table = $obj->_table;

    $ci = &get_instance();
    if (!empty($user_id))
    {
      $ci->db->where('user_id', $user_id);
    }
    if (!empty($object_type))
    {
      if(is_array($object_type))
      {
        $ci->db->where_in('object_type', $object_type);
      }
      else
      {
        $ci->db->where('object_type', $object_type);
      }
    }
    if (!empty($message_type))
    {
      if(is_array($message_type))
      {
        $ci->db->where_in('message_type', $message_type);
      }
      else
      {
        $ci->db->where('message_type', $message_type);
      }
    }

    $ci->db->order_by('processed', 'asc');

    $list = array();
    $results = $ci->db->get($table)->result();
    foreach ($results as $result)
    {
      $obj->load($result);
      if ($obj->shouldRun())
      {
        $list[] = $result;
      }

    }

    return $list;
  }

  /**
   * run pending subscriptions
   *
   * Get pending subscriptions list from getPendingSubscriptions() and
   * run them by repeatedly populating a Subscriptions object.  Each
   * Subscriptions object will have its getLogEntries method called.
   *
   * Returns an array of objects containing an array of reasons why the
   * associated object of ci db query results on the system_log table
   * was generated.  These should be fed into SystemLog::populate before
   * being passed into a view.  The result array has duplicates removed.
   *
   * If a subscriptions array is passed in, then we don't call getPendingSubscriptions
   * any more, and we run the subscription that's been passed in
   *
   * @param int
   * @param mixed int|array
   * @param mixed int|array
   * @param mixed array
   * @return object (array 'identities', object 'data')
   */
  public static function runPendingSubscriptions($user_id = null, $object_type = null, $message_type = null, $options = null, $subscriptions = null)
  {
    $obj = new self();

    $list = array();
    if( is_null($subscriptions) )
      $subscriptions = self::getPendingSubscriptions($user_id, $object_type, $message_type);
    elseif( !is_array($subscriptions) )
      $subscriptions = array( $subscriptions );
    foreach ($subscriptions as $subscription)
    {
      $obj->load($subscription);
      $logEntries = $obj->getLogEntries($options);
      $obj->setProcessed(true);  // there's a race condition here when setting the processed time

      // remove duplicates in return array
      // - keep a list of identities that are associated with each log
      //   entry
      foreach ($logEntries->data as $logEntry)
      {
        if (isset($list[$logEntry->id]))
        {
          $list[$logEntry->id]->identities[] = $logEntries->identity;
        }
        else
        {
          $list[$logEntry->id] = (object)array(
            'identities' => array($logEntries->identity),
            'data' => $logEntry
          );
        }

      }

    }

    return $list;
  }

  /**
   * add a new subscription
   *
   * $objectClass should be the classname of a model.  If it is numeric,
   * the corresponding classname will be looked up.
   *
   * $message_type is the object--class-defined message type to
   * subscribe to.
   *
   * $object_key is a key into $objectClass.  This method will first
   * check to see if $object_key exists inside $object_type (as long as
   * $object_key is not empty).
   *
   * 'modified' will be set to 'now', and 'processed' to two weeks
   * before 'now'.  The two week time span is arbitrary.
   *
   * This method will update an existing subscription matching the same
   * $objectClass, $messageType, $objectKey.
   *
   * @param int
   * @param mixed string | int
   * @param int
   * @param int
   * @param  bool
   * @return bool (true if record created or modified)
   */
  public function add($user_id, $objectClass, $messageType = 0, $objectKey = null, $delivery_options = 0, $set_processed_to_now = false, $trigger_time = null)
  {
    $ci = & get_instance();
    $ci->load->model_only('SystemLog');

    $className = (is_numeric($objectClass)) ? SystemLog::getObjectClass($objectClass) : $objectClass;
    if (!$this->readByObjectClass($user_id, $objectClass, $messageType, $objectKey))
    {
      // verify className exists
      $objectType = SystemLog::getObjectType($className);
      if ($objectType !== false)
      {
        // need an object of className to pass into $this->setFromObj
        $obj = $ci->load->model_temp($className, true);
        if (!is_null($objectKey))
        {
          $obj->read($objectKey);
          if (!$obj->exists())
          {
            // objectKey doesn't exist (when we expect it to exist)
            return false;
          }

        }

        $this->setFromObj($obj, true);
        $this->user_id = $user_id;
        $this->message_type = $messageType;
        $this->delivery_options = $delivery_options;
        $this->trigger_time = (is_numeric($trigger_time)) ? date('Y-m-d H:i:s', $trigger_time) : $trigger_time;
      }

    }

    $this->setModified();

    if($set_processed_to_now === true)
    {
      $this->processed = $this->modified;
    }
    elseif( $set_processed_to_now === false )
    {
      $this->processed = date('Y-m-d H:i:s', strtotime('-14 day'));
    }
    else
      $this->processed = $set_processed_to_now;
    return $this->save();
  }

  /**
   * calls 'add' because 'add' does a modify-if-exists, and we want
   * 'modify' to add-if-not-exist
   */
  public function modify($user_id, $objectClass, $messageType = 0, $objectKey = null)
  {
    return $this->add($user_id, $objectClass, $messageType, $objectKey);
  }

  /**
   * remove an existing subscription by subscription id
   * - check to make sure that the subscription belongs to the currently
   *   logged in user if user_id is specified
   *
   * @param int
   * @return bool (result of delete)
   */
  public function remove($id, $user_id = null)
  {
    $conditions[$this->_pk] = $id;
    if (!is_null($user_id))
    {
      $conditions['user_id'] = $user_id;
    }

    $this->read($conditions);
    return $this->delete();
  }

  /*
   *returns true if this is the first time this subscription is processed, ie. the modified time is >= the processed time
   * @return bool
   */
  public function processed()
  {
    return $this->modified < $this->processed;
  }

  /**
   * Remove a specific subscription
   * @param  int $user_id
   * @param  string $object_type
   * @param  string $message_type
   * @param  string $object_key
   * @return bool
   */
  public static function removeSubscription($user_id, $objectClass, $message_type, $object_key)
  {
    $ci = & get_instance();
    $ci->load->model_only('SystemLog');


    $objectType = SystemLog::getObjectType($objectClass);
    if (empty($objectType))
    {
      return false;
    }

    $obj =  new self();
    $table = $obj->_table;

    $ci->db->where(array('user_id'=> $user_id, 'object_type'=> $objectType, 'message_type' => $message_type, 'object_key'=> $object_key));
    return $ci->db->delete($table);
  }

  /**
   * remove all matching subscriptions
   *
   * Remove all matching subscriptions of objectClass.  To delete all
   * message types or object keys, pass in (null or) true for those
   * parameters.
   *
   * Return the result of ci delete.
   *
   * @param string
   * @param mixed int|bool
   * @param mixed int|bool
   * @return bool
   */
  public static function removeAll($objectClass, $messageType = null, $objectKey = null)
  {
    $ci = & get_instance();
    $ci->load->model_only('SystemLog');

    $objectType = SystemLog::getObjectType($objectClass);
    if (empty($objectType))
    {
      return false;
    }

    $messageType = (is_null($messageType)) ? true : $messageType;
    $objectKey = (is_null($objectKey)) ? true : $objectKey;

    $conditions['object_type'] = $objectType;

    if ($messageType !== true)
    {
      $conditions['message_type'] = $messageType;
    }
    if ($objectKey !== true)
    {
      $conditions['object_key'] = $objectKey;
    }

    $obj = new self();
    $table = $obj->_table;

    $ci->db->where($conditions);
    return $ci->db->delete($table);
  }

  /*
  * Generates a date for use with the trigger_time field, add parameters to this method if we need more accurate triggers
  *
  * @param int
  * @return date
  */
  public static function generateTrigger($days)
  {
    return date('Y-m-d H:i:s', strtotime("+$days day"));
  }

  /*
  * Returns all subscriptions of
  * The given message type for the
  * given user_id.
  */
  public function getSubscriptions( $user_id, $message_types )
  {
    $ci = &get_instance();
    $subs = $ci->load->model_temp('subscription', true);
    $table = $subs->_table;

    if( empty($user_id) || empty($message_types) )
      return false;
    if( !is_array($message_types) )
      $message_types = (array) $message_types;

    return $ci->db->where_in('message_type', $message_types)->where('user_id', $user_id)->get($table)->result();
  }

}
