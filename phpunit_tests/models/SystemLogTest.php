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

    // load fixtures
    //$this->dbfixt(array('categories' => 'categories'));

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

}