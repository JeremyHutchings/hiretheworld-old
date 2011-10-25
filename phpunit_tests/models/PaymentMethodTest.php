<?php
// TODO: Still need to work on test cases for exceptional situations.

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * Notificationtest_
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class PaymentMethodTest extends CIUnit_TestCase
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
    parent::__construct('PaymentMethod model');

    // Load the models that the tests below will need to use
    $this->CI->load->model('PaymentMethod');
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
    global $paymentMethod;

    // Do not mock the class under test
    $paymentMethod = $this->CI->PaymentMethod;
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

  public function testGetTypeByCode()
  {
    global $paymentMethod;

    $cardTypeArray =  array(
    1  =>array('name'=>'Master Card', 'code'=>'MC', 'external' => 0),
    2  =>array('name'=>'Visa Card', 'code'=>'VI', 'external' => 0),
    3  =>array('name'=>'American Express Card', 'code'=>'AM', 'external' => 0),
    4  =>array('name'=>'Diners Club Card', 'code'=>'DI', 'external' => 0),
    5  =>array('name'=>'Discover Card', 'code'=>'NN', 'external' => 0),
    6  =>array('name'=>'JCB Card', 'code'=>'JB', 'external' => 0),
    7  =>array('name'=>'Nextwave Card', 'code'=>'NW', 'external' => 0),
    8  =>array('name'=>'Sears Card', 'code'=>'SE', 'external' => 0),
    9  =>array('name'=>'Paypal', 'code'=>'PP', 'external' => 1),
    10 =>array('name'=>'Unknown', 'code'=>'UN', 'external' => 1));

    global $paymentMethod;

    foreach ($cardTypeArray as $type => $row)
    {
      $paymentMethod->type = $type;
      $this->assertEquals( $paymentMethod->type, $paymentMethod->getTypeByCode($row['code']));
    }

    $paymentMethod->type = NULL;
    $this->assertFalse($paymentMethod->getTypeByCode('asdfaddf'));
  }

  public function testExtractIdentifier()
  {
    global $paymentMethod;
    $ccNumber = $paymentMethod->extractIdentifier('4030000010001234');
    $this->assertEquals( 1234, $ccNumber );
  }

  public function testGet()
  {
    $this->dbfixt(array('payment_methods' => __CLASS__ . '/payment_methods'));
    global $paymentMethod;
    $paymentMethod->id = 1;
    $this->assertEquals(1, count($paymentMethod->get( 2, 1, 'deleted')));
    $this->assertEquals(0, count($paymentMethod->get( 2, 1 )));
    //TODO: Need to test get function with more parameters (including parameters that don't exist in the db and will return 0 rows).
  }

  public function testReadPrimary()
  {
    $this->dbfixt(array('payment_methods' => __CLASS__ . '/payment_methods'));

    global $paymentMethod;

    $this->CI->load->model('PaymentMethod','PM',true);
    $PM = $this->CI->PM->read(1);
    $this->assertFalse($paymentMethod->readPrimary($PM)); // This read will return nothing
    $this->assertEquals( 1, count($paymentMethod->readPrimary(2))); // There will be one read in this case that returns 1 row.
    //TODO: Test the case where there are more than 1 method of payment, use 2 fixtures if necessary.
  }

  public function testMakeExternal()
  { // TODO: Do not really know how to test this...
    $this->dbfixt(array('payment_methods' => __CLASS__ . '/payment_methods'));
    $condition = array();
    global $paymentMethod;

    $this->CI->load->model('PaymentMethod','PM',true);
    $PM = $this->CI->PM->read(1);
    $answer = $paymentMethod->makeExternal($PM); // This enters if ( !$ret )
    $answer2 = $paymentMethod->makeExternal(2);

    //$this->assertFalse($paymentMethod->makeExternal($PM)); // This read will return nothing
  }

  public function testOwner()
  {
    $mockedPaymentMethod = $this->getMock('PaymentMethod',array('getRelatedModel'));
    $mockedPaymentMethod->expects($this->once())
              ->method('getRelatedModel')
              ->with('htw_user', 'user_id')
              ->will($this->returnValue('Went into jobs and called getRelatedModel'));
    $mockedPaymentMethod->owner();
  }

  public function testCardType()
  {
    $cardTypeArray =  array(
    1  =>array('name'=>'Master Card', 'code'=>'MC', 'external' => 0),
    2  =>array('name'=>'Visa Card', 'code'=>'VI', 'external' => 0),
    3  =>array('name'=>'American Express Card', 'code'=>'AM', 'external' => 0),
    4  =>array('name'=>'Diners Club Card', 'code'=>'DI', 'external' => 0),
    5  =>array('name'=>'Discover Card', 'code'=>'NN', 'external' => 0),
    6  =>array('name'=>'JCB Card', 'code'=>'JB', 'external' => 0),
    7  =>array('name'=>'Nextwave Card', 'code'=>'NW', 'external' => 0),
    8  =>array('name'=>'Sears Card', 'code'=>'SE', 'external' => 0),
    9  =>array('name'=>'Paypal', 'code'=>'PP', 'external' => 1),
    10 =>array('name'=>'Unknown', 'code'=>'UN', 'external' => 1));

    global $paymentMethod;

    foreach ($cardTypeArray as $type => $row)
    {
      $paymentMethod->type = $type;
      $this->assertEquals( $row['name'], $paymentMethod->cardType());
    }
    $paymentMethod->type = NULL;
    // TODO: Feed it an invalid name
  }

  public function testStatus()
  {
    // TODO: Feed it an invalid status
    global $paymentMethod;
    $paymentMethod->deleted = 1;
    $this->assertEquals( 'Disabled', $paymentMethod->status());
    $paymentMethod->deleted = NULL;
    $paymentMethod->primary = 1;
    $paymentMethod->status = 2;
    $this->assertEquals( 'Primary', $paymentMethod->status());
    $paymentMethod->status = 4;
    $this->assertEquals( 'Verification in progress', $paymentMethod->status() );
    $paymentMethod->status = 1;
    $this->assertEquals( 'Unverified', $paymentMethod->status());
  }

  public function testIs()
  {
    /**
     * 'unverified'  => 1,
     * 'inProgress'  => 4,
     * 'active'      => 2
    **/
    global $paymentMethod;
    $paymentMethod->status = 1;
    $this->assertTrue($paymentMethod->is('unverified'));
    $this->assertTrue($paymentMethod->is(1));
    $paymentMethod->status = 4;
    $this->assertTrue($paymentMethod->is('inProgress'));
    $this->assertTrue($paymentMethod->is(4));
    $paymentMethod->status = 2;
    $this->assertTrue($paymentMethod->is('active'));
    $this->assertTrue($paymentMethod->is(2));
    // TODO: Feed it an invalid status
  }

  public function testIsVerified()
  {
    global $paymentMethod;
    // Can add own test cases to array if need be
    $testArray = array(
    1 =>array('reinitialize_id' => $paymentMethod->id = 1, 'reinitialize_delete' => $paymentMethod->delete = 0, 'reinitialize_status' => $paymentMethod->status = 4),
    2 =>array('reinitialize_id' => $paymentMethod->id = NULL, 'reinitialize_delete' => $paymentMethod->delete = 0, 'reinitialize_status' => $paymentMethod->status = 1),
    3 =>array('reinitialize_id' => $paymentMethod->id = 1, 'reinitialize_delete' => $paymentMethod->delete = 0, 'reinitialize_status' => $paymentMethod->status = 2),
    4 =>array('reinitialize_id' => $paymentMethod->id = 1, 'reinitialize_delete' => $paymentMethod->delete = NULL, 'reinitialize_status' => $paymentMethod->status = 2),
    5 =>array('reinitialize_id' => $paymentMethod->id = 1, 'reinitialize_delete' => $paymentMethod->delete = NULL, 'reinitialize_status' => $paymentMethod->status = NULL),
    6 =>array('reinitialize_id' => $paymentMethod->id = NULL, 'reinitialize_delete' => $paymentMethod->delete = NULL, 'reinitialize_status' => $paymentMethod->status = NULL)
    );
    $count = 1;
    while($count < count($testArray))
    {
      $testArray[$count]['reinitialize_id'];
      $testArray[$count]['reinitialize_delete'];
      $testArray[$count]['reinitialize_status'];
      if( $paymentMethod->exists() and !$paymentMethod->deleted and !$paymentMethod->is('unverified'))
        {
          $this->assertTrue( $paymentMethod->isVerified());
          $trues++;
        }
      else
        $this->assertFalse($paymentMethod->isVerified());
      $count++;
    };
  }

  public function testIsPrimary()
  { // Should expect $primary to be 1 or 0 only
    global $paymentMethod;
    $paymentMethod->primary = 1;
    if ($paymentMethod->primary = 1) $this->assertEquals( 1 , $paymentMethod->isPrimary());
    else if ($paymentMethod->primary = 0) $this->assertEquals( 0, $paymentMethod->isPrimary());
    else
    { // if any other # is given, i'm just going to turn primary to 0.
      $paymentMethod->primary = 0;
      $this->assertEquals( 0, $paymentMethod->isPrimary());
    }
  }

  public function testMarkPrimary()
  {
    $this->dbfixt(array('payment_methods' => __CLASS__ . '/payment_methods'));
    global $paymentMethod;
    $this->CI->load->model('PaymentMethod','PM',true);
    $paymentMethod->id = 1;

    $paymentMethod->markPrimary();
    $this->assertEquals( 1, $paymentMethod->primary);
  }

  public function testMarkVerified()
  {
    /**
     * 'unverified'  => 1,
     * 'inProgress'  => 4,
     * 'active'      => 2
    **/
    global $paymentMethod;
    $paymentMethod->id = 1;
    $paymentMethod->status = 3;
    $paymentMethod->markVerified();
    $this->assertEquals(2, $paymentMethod->status);
  }

  public function testMarkPrimaryVerified()
  {
    global $paymentMethod;
    $paymentMethod->id = 1;
    $paymentMethod->status = 3;
    $paymentMethod->primary = 1234;
    $paymentMethod->markPrimaryVerified();
    $this->assertEquals( 1, $paymentMethod->primary );
    $this->assertEquals( 2, $paymentMethod->status );
  }

  public function testChargeProfile()
  { // Not sure how to test beanstream
    global $paymentMethod;
    //$paymentMethod->chargeProfile(2514);
  }

  public function testDelete()
  {
  }

  public function testAdd()
  {
  }

  public function testSetIpValidationIfNull()
  {
    $this->dbfixt(array('addresses' => __CLASS__ . '/addresses'));
    $this->dbfixt(array('users' => __CLASS__ . '/users'));

    global $paymentMethod;

    // set dummy values
    $paymentMethod->clear();
    $paymentMethod->id = 1;
    $paymentMethod->user_id = 1;

    $status = $paymentMethod->setIpValidationIfNull();

    $this->assertEquals(0, $paymentMethod->ip_addr, "no ip address should be available");
    $this->assertEquals(0, $paymentMethod->confidence, "confidence should be 0 because no ip address is available");

    // geo lat and long should be vancouver
    $lat = 49.25;
    $long = -123.13;

    $this->assertGreaterThanOrEqual($lat - 0.5, $paymentMethod->geo_lat, "latitude within 0.5 degrees");
    $this->assertLessThanOrEqual($lat + 0.5, $paymentMethod->geo_lat, "latitude within 0.5 degrees for");
    $this->assertGreaterThanOrEqual($long - 0.5, $paymentMethod->geo_long, "longitude within 0.5 degrees");
    $this->assertLessThanOrEqual($long + 0.5, $paymentMethod->geo_long, "longitude within 0.5 degrees for");

    // try calculating confidence with an ip address
    $status = $paymentMethod->setIpValidationIfNull('24.84.201.210');

    $this->assertEquals(1, $paymentMethod->confidence, "confidence should be 1 because ip and geo coordinates match");

    // set payment method to verified; confidence should be 1.0
    $paymentMethod->clear();
    $paymentMethod->id = 1;
    $paymentMethod->user_id = 1;
    $paymentMethod->status = PaymentMethod::$_STATUSES['active'];

    $status = $paymentMethod->setIpValidationIfNull();

    $this->assertEquals(1, $paymentMethod->confidence, "confidence should be 1 because no payment method is verified");
  }

  public function testClose()
  {
  }

  public function testStartVerification()
  {
    /**
     * 'unverified'  => 1,
     * 'inProgress'  => 4,
     * 'active'      => 2
    **/
    global $paymentMethod;
    $paymentMethod->status = 1;
    //$paymentMethod->startVerification();
  }

  public function testType()
  {
    global $paymentMethod;
    $objectAttributes = $paymentMethod->type();
    $this->assertObjectHasAttribute( 'name' , $objectAttributes );
    $this->assertObjectHasAttribute( 'code' , $objectAttributes );
    $this->assertObjectHasAttribute( 'external' , $objectAttributes );
  }

  public function testVerify()
  {
    global $paymentMethod;
    $paymentMethod->verification_amount = 2123;
    $returnsTrue = $paymentMethod->verify(2123);
    $this->assertEquals( 2, $paymentMethod->status);
    $this->assertTrue( $returnsTrue );
    $paymentMethod->tried = 3;
    $this->assertFalse( $paymentMethod->verify(21312));
  }

}

