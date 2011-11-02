<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * UserFilterTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class SystemLogTest extends CIUnit_TestCase
{
  /**
   * __construct
   *
   * @access public
   * @return void
   */
  public function __construct()
  {
    // Name this test bundle
    parent::__construct('SystemLog model, all');

    // Load the models that the tests below will need to use
    $this->CI->load->model('SystemLog');
    $this->CI->load->model('SystemProject');
  }

  /**
   * setUp is run before every test
   *
   * @access public
   * @return void
   */
  public function setUp()
  {
    parent::setUp();

    // Declare globals so all the test functions below can use them
    global $systemLog;

    // Do not mock the class under test
    $systemLog = $this->CI->SystemLog;

    // Make a mock class. All fields and methods are null
    $systemProject = m::mock('SystemProject');
  }

  /**
   * tearDown is run after every test
   *
   * @access public
   * @return void
   */
  public function tearDown()
  {
  }

  /**
   * tests for getObjectType and getObjectClass
   */
  public function testObjectTypes()
  {
    global $systemLog;

    // classList expects failure if value is -1
    $classList = array(
      'Project' => 2,
      'Job' => 3,
      'VT_Contest' => 5,
      'SystemProject' => 50,
      'UserFilter' => 100,
      'UnknownClass' => -1,
      'Class WithSpace' => -1,
    );

    foreach ($classList as $class => $type)
    {
      $testType = $systemLog->getObjectType($class);
      if ($type == -1)
      {
        $this->assertFalse($testType, "invalid class $class should map to type false");
      }
      else
      {
        $this->assertEquals($type, $testType, "incorrect type $testType for class $class");
      }

      $testClass = $systemLog->getObjectClass($type);
      if ($type == -1)
      {
        $this->assertFalse($testClass, "invalid type $type should map to class false");
      }
      else
      {
        $this->assertEquals($class, $testClass, "incorrect class $testClass for type $type");
      }

    }

  }

  /**
   * tests for getGlobalType and getGlobalClass
   */
  public function testGlobalTypes()
  {
    global $systemLog;

    // classList expects failure if value is -1
    $classList = array(
      'BaseModel' => 0,
      'BaseProject' => 1,
      'basemodel' => -1,
      '.' => -1,
    );

    foreach ($classList as $class => $type)
    {
      $testType = $systemLog->getGlobalType($class);
      if ($type == -1)
      {
        $this->assertFalse($testType, "invalid class $class should map to type false");
      }
      else
      {
        $this->assertEquals($type, $testType, "incorrect type $testType for class $class");
      }

      $testClass = $systemLog->getGlobalClass($type);
      if ($type == -1)
      {
        $this->assertFalse($testClass, "invalid type $type should map to class false");
      }
      else
      {
        $this->assertEquals($class, $testClass, "incorrect class $testClass for type $type");
      }

    }

  }

  /**
   * test getMessageOffset
   */
  public function testGetMessageOffset()
  {
     global $systemLog;

    // classList expects failure if value is -1
    $classList = array(
      'Project' => 2,
      'Job' => 3,
      'VT_Contest' => 5,
      'SystemProject' => 50,
      'UserFilter' => 100,
      'BaseModel' => 0,
      'BaseProject' => 1000001,
      'UnknownClass' => -1,
      'Class WithSpace' => -1,
    );

    // message types to test on (expects failure if -1)
    $messageList = array(
      0 => 0,
      1 => 1,
      50 => 50,
      998 => 998,
      999 => 999,
      1000 => -1,
      1001 => -1,
      1000000 => -1,
      -1 => -1,
      -1000000 => -1,
    );

    // object range multiplier
    $multiplier = 1000;

    foreach ($classList as $class => $type)
    {
      $testOffset = $systemLog->getMessageOffset($class);
      if ($type == -1)
      {
        $this->assertFalse($testOffset, "invalid class $class should map to offset false");
      }
      else
      {
        $offset = $type * $multiplier;
        $this->assertEquals($offset, $testOffset, "incorrect offset for class $class");

        foreach ($messageList as $message => $expected)
        {
          $testOffset = $systemLog->getMessageOffset($class, $message);
          if ($expected == -1)
          {
            $this->assertFalse($testOffset, "invalid offset $message should map to offset false");
          }
          else
          {
            $expectedOffset = $offset + $expected;
            $this->assertEquals($expectedOffset, $testOffset, "incorrect offset for message $message");
          }

        }

      }

    }

  }

  /**
   * log a few test messages
   *
   * Check that logging is working by directly examining the database.
   * Write a few pre-determined log entries and see if the database
   * entries match our expected values.
   */
  public function testLog()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    // log entries to put into the database
    $entries = array(
      array(0, 0, 0, 0, 0, null, false, false),
      array("BaseModel", 1, "BaseModel", 2, 3, null, false, false),
      array("BaseModel", 11, "BaseModel", 22, 33, "44", false, false),
      array("BaseModel", 111, "BaseModel", 222, 333, "444", true, false),
      array("BaseProject", 1111, "Job", 2222, 3333, "4444", true, true),
      array("BaseProject", 11111, "SystemProject", 22222, 33333, "44444", false, true),
      array("BaseProject", 111111, "UserFilter", 222222, 123, "444444", true, true),
    );
    $expect = array(
      array(0, 0, 0, 0, 0, null, 0),
      array(0, 1, 0, 2, 3, null, 0),
      array(0, 11, 0, 22, 33, "44", 0),
      array(0, 111, 0, 222, 333, "444", 1),
      array(1, 1111, 3, 2222, 0, "4444", 1),
      array(1, 11111, 50, 22222, 0, "44444", 0),
      array(1, 111111, 100, 222222, 100123, "444444", 1),
    );

    // fieldname -> index number mappings for $entries --> $expect
    $mapping = array(
      'global_type' => 0,
      'global_key' => 1,
      'object_type' => 2,
      'object_key' => 3,
      'message_type' => 4,
      'message_text' => 5,
      'message_text_only' => 6
    );

    foreach ($entries as $key => $entry)
    {
      // log to db
      $systemLog->log($entry[0], $entry[1], $entry[2], $entry[3], $entry[4], $entry[5], $entry[6], $entry[7]);

      // verify log entries
      // - when testing modified date, allow an extra second of delay
      $row = $this->CI->db->get('system_log')->last_row();
      $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $row->modified, "modified time out of range on key $key");
      foreach ($mapping as $k => $v)
      {
        $this->assertEquals($expect[$key][$v], $row->$k, "system_log data doesn't match expected on key $key, index $k");
      }

    }

  }

  /**
   * set successors on a few log entries
   */
  public function testSetSuccessor()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    // set successor of existing record
    // - also check exclude self
    $systemLog->setSuccessor(1, 'Project', 3, 0);
    $row = $this->CI->db->where('id', 1)->get('system_log')->row();
    $this->assertNull($row->successor, "check successor not set");
    $row = $this->CI->db->where('id', 2)->get('system_log')->row();
    $this->assertEquals(1, $row->successor, "check successor set");

    // try to set successor of non-existent record (last row should still be 3)
    $systemLog->setSuccessor(1, 'Project', 3, 1);
    $row = $this->CI->db->get('system_log')->last_row();
    $this->assertEquals(3, $row->id, "did not add an extra row");

    // add a record and set successor
    $systemLog->log('BaseModel', 0, 'BaseModel', 1, 2);
    $systemLog->setSuccessor(4, 'Project', 0, 0);
    $row = $this->CI->db->where('id', 3)->get('system_log')->row();
    $this->assertEquals(4, $row->successor, "check successor set");

    // try to set a successor again after it has already been set
    $systemLog->setSuccessor(1, 'Project', 0, 0);
    $row = $this->CI->db->where('id', 3)->get('system_log')->row();
    $this->assertEquals(4, $row->successor, "check successor not modified");
  }

  /**
   * test logSetSuccessor with the systemLog object
   *
   * This test should be ok because logSetSuccessor is defined in the
   * BaseModel and SystemLog is a descendent of BaseModel.
   */
  public function testLogSetSuccessor()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    // create some log entries
    $systemLog->read(1);
    $systemLog->logMessage(1);

    // set successors for existing log entries
    $systemLog->read(3);

    $systemLog->logSetSuccessor(2, 1);
    $row = $this->CI->db->where('id', 1)->get('system_log')->row();
    $this->assertEquals(2, $row->successor, "successor is set");
    $row = $this->CI->db->where('id', 2)->get('system_log')->row();
    $this->assertNull($row->successor, "successor is not set");

    $systemLog->logSetSuccessor(3, 1);
    $row = $this->CI->db->where('id', 1)->get('system_log')->row();
    $this->assertEquals(2, $row->successor, "successor is set");
    $row = $this->CI->db->where('id', 2)->get('system_log')->row();
    $this->assertEquals(3, $row->successor, "successor is set");
  }

  /**
   * test logSetClassSuccessor with the systemLog object
   *
   * This test is exactly the same as testLogSetSuccessor except that it
   * calls logSetClassSuccessor instead of logSetSuccessor.
   */
  public function testLogSetClassSuccessor()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    // create some log entries
    $systemLog->read(1);
    $systemLog->logClassMessage(1);

    // set successors for existing log entries
    $systemLog->read(3);

    $systemLog->logSetClassSuccessor(2, 1);
    $row = $this->CI->db->where('id', 1)->get('system_log')->row();
    $this->assertEquals(2, $row->successor, "successor is set");
    $row = $this->CI->db->where('id', 2)->get('system_log')->row();
    $this->assertNull($row->successor, "successor is not set");

    $systemLog->logSetClassSuccessor(3, 1);
    $row = $this->CI->db->where('id', 1)->get('system_log')->row();
    $this->assertEquals(2, $row->successor, "successor is set");
    $row = $this->CI->db->where('id', 2)->get('system_log')->row();
    $this->assertEquals(3, $row->successor, "successor is set");
  }

  /**
   * test getMatchingObjectMessages
   *
   * Load test-specific fixture and run getMatchingObjectMessages on it.
   */
  public function testGetMatchingObjectMessages()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    // parameters to feed into the test
    $params = array(
      array(0, 0, null),
      array(0, 1, null),
      array(0, 2, null),
      array(2, 0, null),
      array(2, 3, null),
      array(3, 2, null),
      array(3, 3, null),

      array(0, 0, '2010-10-10'),
      array(0, 1, '2010-10-10'),
      array(0, 2, '2010-10-10'),
      array(2, 0, '2010-10-10'),
      array(2, 3, '2010-10-10'),
      array(3, 2, '2010-10-10'),
      array(3, 3, '2010-10-10'),

      array(0, 0, '2011-10-10'),
      array(0, 1, '2011-10-10'),
      array(0, 2, '2011-10-10'),
      array(2, 0, '2011-10-10'),
      array(2, 3, '2011-10-10'),
      array(3, 2, '2011-10-10'),
      array(3, 3, '2011-10-10'),

      array(0, 0, '2011-12-13'),
      array(0, 1, '2011-12-13'),
      array(0, 2, '2011-12-13'),
      array(2, 0, '2011-12-13'),
      array(2, 3, '2011-12-13'),
      array(3, 2, '2011-12-13'),
      array(3, 3, '2011-12-13'),
    );
    $expect = array(
      array(),
      array(1),
      array(4),
      array(2),
      array(5),
      array(7,12),
      array(8,11),

      array(),
      array(1),
      array(4),
      array(2),
      array(5),
      array(7,12),
      array(8,11),

      array(),
      array(),
      array(),
      array(),
      array(),
      array(7,12),
      array(8,11),

      array(),
      array(),
      array(),
      array(),
      array(),
      array(12),
      array(11),
    );

    foreach ($params as $key => $param)
    {
      $rows = $systemLog->getMatchingObjectMessages($param[0], $param[1], $param[2]);

      $records = array();
      foreach ($rows as $row)
      {
        $records[] = $row->id;
      }
      sort($records);

      $this->assertEquals(implode(',', $expect[$key]), implode(',', $records), "key mismatch on key $key");
    }

  }

  /**
   * getLastMessage on a few log entries
   */
  public function testGetLastMessage()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    // get last message
    $obj = $systemLog->getLastMessage('Project', 3, 1);
    $this->assertEquals(2, $obj->id, "matches preset id");
  }

  /**
   * test logLastMessage with the systemLog object
   *
   * This test should be ok because logLastMessage is defined in the
   * BaseModel and SystemLog is a descendent of BaseModel.
   */
  public function testLogLastMessage()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    // get last message
    $obj = $systemLog->logLastMessage(1);
    $this->assertEquals(2, $obj->id, "matches preset id");

    $obj = $systemLog->logLastMessage(2);
    $this->assertEquals(3, $obj->id, "matches preset id");

    $obj = $systemLog->logLastMessage(3);
    $this->assertFalse($obj, "message should not exist");
  }

  /**
   * test logLastClassMessage with the systemLog object
   *
   * This test is exactly the same as testLogSetSuccessor except that it
   * calls logSetClassSuccessor instead of logSetSuccessor.
   */
  public function testLogLastClassMessage()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    // get last message
    $obj = $systemLog->logLastClassMessage(1);
    $this->assertEquals(2, $obj->id, "matches preset id");

    $obj = $systemLog->logLastClassMessage(2);
    $this->assertEquals(3, $obj->id, "matches preset id");

    $obj = $systemLog->logLastClassMessage(3);
    $this->assertFalse($obj, "message should not exist");
  }

  /**
   * test setProcessed
   *
   * Load test-specific fixture and run getMatchingObjectMessages on it.
   * When testing processed date, allow an extra second of delay.
   */
  public function testSetProcessed()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));

    global $systemLog;

    $systemLog->id = null;
    $systemLog->processed = null;
    $systemLog->setProcessed();
    $this->assertNull($systemLog->processed, "processed time should be null");

    $systemLog->id = null;
    $systemLog->processed = null;
    $systemLog->read(1);
    $systemLog->setProcessed();
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $systemLog->processed, "processed time out of range");
    $systemLog->read(1);
    $this->assertNull($systemLog->processed, "processed time should be null (re-read)");

    $systemLog->id = null;
    $systemLog->processed = null;
    $systemLog->read(1);
    $systemLog->setProcessed(true);
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $systemLog->processed, "processed time out of range");
    $systemLog->read(1);
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $systemLog->processed, "processed time out of range (re-read)");
  }

  /**
   * test load (and also load_logged_object via load)
   */
  public function testLoad()
  {
    // load fixtures
    $this->dbfixt(array('system_log' => __CLASS__ . '/system_log_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/dt_projects_' . __FUNCTION__));

    global $systemLog;

    $row = $this->CI->db->where('id', 1)->get('system_log')->first_row();

    // don't load log object
    $systemLog->id = null;
    $systemLog->processed = null;
    $systemLog->_logged_object = null;
    $systemLog->load($row);

    $this->assertEquals($row->id, $systemLog->id, "log should be loaded at id {$row->id}");
    $this->assertNull($systemLog->_logged_object, "log object should not be loaded");

    // load log object, but don't set processed time
    $systemLog->id = null;
    $systemLog->processed = null;
    $systemLog->_logged_object = null;
    $systemLog->load($row, true);

    $this->assertEquals($row->id, $systemLog->id, "log should be loaded at id {$row->id}");
    $this->assertNotNull($systemLog->_logged_object, "log object should be loaded");
    $this->assertEquals('Project', get_class($systemLog->_logged_object), "bad log object class");
    $this->assertEquals(3, $systemLog->_logged_object->id, "loaded log object id mismatch");

    $systemLog->read(1);
    $this->assertNull($systemLog->processed, "processed time should not be set");

    // load log object, and set processed time
    $systemLog->id = null;
    $systemLog->processed = null;
    $systemLog->_logged_object = null;
    $systemLog->load($row, true, true);

    $this->assertEquals($row->id, $systemLog->id, "log should be loaded at id {$row->id}");
    $this->assertNotNull($systemLog->_logged_object, "log object should be loaded");
    $this->assertEquals('Project', get_class($systemLog->_logged_object), "bad log object class");
    $this->assertEquals(3, $systemLog->_logged_object->id, "loaded log object id mismatch");

    $systemLog->read(1);
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $systemLog->processed, "processed time out of range (re-read)");

    // load log object without object key (_logged_object should be
    // created, but it should not be 'read')
    $row = $this->CI->db->where('id', 2)->get('system_log')->first_row();

    $systemLog->id = null;
    $systemLog->processed = null;
    $systemLog->_logged_object = null;
    $systemLog->load($row, true, true);

    $this->assertEquals($row->id, $systemLog->id, "log should be loaded at id {$row->id}");
    $this->assertNotNull($systemLog->_logged_object, "log object should be loaded");
    $this->assertEquals('Project', get_class($systemLog->_logged_object), "bad log object class");
    $this->assertNull($systemLog->_logged_object->id, "loaded log object should be null");

    $systemLog->read(1);
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $systemLog->processed, "processed time out of range (re-read)");
  }

}