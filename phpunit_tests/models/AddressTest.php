<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * AddressTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class AddressTest extends CIUnit_TestCase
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
    parent::__construct('Address model, all');

    // Load the models that the tests below will need to use
    $this->CI->load->model('Address');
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
    global $address;

    // Do not mock the class under test
    $address = $this->CI->Address;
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
   * test function clear
   */
  public function testClear()
  {
    global $address;
    $default = new Address;

    $address->clear();
    $this->assertFalse($address->objDiff($default), "object should be null");
    $this->assertFalse($address->exists(), "object id not set");
    $this->assertNull($address->date, "object date not set");

    $address->id = 1;
    $address->date = date('Y-m-d H:i:s');
    $this->assertTrue($address->objDiff($default), "object id is set");
    $this->assertTrue($address->exists(), "object id is set");
    $this->assertNotNull($address->date, "object date is set");

    $address->clear();
    $this->assertFalse($address->objDiff($default), "object should be null");
    $this->assertFalse($address->exists(), "object id not set");
    $this->assertNull($address->date, "object date not set");
  }

  /**
   * test function initialize
   *
   * Only need to test if 'date' is set properly.
   */
  public function testInitialize()
  {
    global $address;
    $address->clear();

    $address->initialize(123);
    $this->assertEquals($address->user_id, 123, "user_id should be equal");
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $address->date, "modified time out of range");
  }

  /**
   * test function save
   *
   * Only testing the 'date' field is set propery on the insert and
   * update cases.
   *
   * TODO: need to test save more thoroughly.
   */
  public function testSave()
  {
    global $address;

    // load fixtures
    $this->dbfixt(array('addresses' => __CLASS__ . '/addresses_' . __FUNCTION__));

    // if updating, the date should not be reset
    $address->clear();
    $address->read(1);
    $this->assertEquals('2010-01-01 00:00:00', $address->date, "update does not modify date");
    $address->save();
    $this->assertEquals('2010-01-01 00:00:00', $address->date, "update does not modify date");

    // if inserting, the date should not be reset if it is already set
    $address->clear();
    $address->user_id = 1;
    $address->date = "2011-11-11 11:11:11";
    $address->country_id = 1;
    $address->save();
    $this->assertEquals('2011-11-11 11:11:11', $address->date, "insert does not modify date");

    // if inserting, the date should be set if it is not already set
    $address->clear();
    $address->user_id = 1;
    $address->country_id = 1;
    $address->save();
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $address->date, "insert should set date");
  }

}