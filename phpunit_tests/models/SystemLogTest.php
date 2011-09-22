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
class UserFilterTest extends CIUnit_TestCase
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
    $this->dbfixt(array('system_log' => 'SystemLogTest/system_log_testLog'));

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
   * test getMatchingObjectMessages
   *
   * Load test-specific fixture and run getMatchingObjectMessages on it.
   */
  public function testGetMatchingObjectMessages()
  {
    // load fixtures
    //$this->dbfixt(array('system_log' => 'SystemLogTest/system_log_testLog'));

    global $systemLog;
 }


}