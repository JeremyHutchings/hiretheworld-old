<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * AssignmentPaymentStuffTest
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 */
class AssignmentPaymentStuffTest extends CIUnit_TestCase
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
    parent::__construct('Assignment model, functions related to payment');
  }

  public function setUp() {
    parent::setUp();
    global $a, $job, $owner, $address, $country, $payment;

    // Load the models that the tests below will need to use
    $this->CI->load->model('Payment');
    $payment = m::mock('Payment');

    $this->CI->load->model('Assignment');

    // create a partial mock object of assignment so that fake jobs, owners,
    // addresses and countries and codes can be returned
    $a = m::mock('Assignment[job]');

    // create a series of full or partial mocks
    $this->CI->load->model('Job');
    $this->CI->load->model('HTW_User');
    $this->CI->load->model('Address');
    $this->CI->load->model('Country');
    $job     = m::mock('Job');
    $owner   = m::mock('HTW_User');
    $address = m::mock('Address');
    $country = m::mock('Country');

    // ...and chain them back to $a!
    $address->shouldReceive('country')->andReturn($country);
    $owner->shouldReceive('address')->andReturn($address);
    $job->shouldReceive('owner')->andReturn($owner);
    $a->shouldReceive('job')->andReturn($job);
  }

  public function tearDown()
  {
  }

  public function test_fee()
  {
    global $a, $payment;

    $payment->amount = 1000;
    // fee on 1000 should be 150 (15%)
    $this->assertEquals(150,$a->fee($payment));

    // TODO: test_ other values for floating point calculation fun
  }

  public function test_tax_US()
  {
    global $a, $country, $payment;

    $country->code = 'US';
    $payment->amount = 1000;
    // amerkan users don't pay taxes
    $this->assertEquals(0, $a->tax($payment));
  }

  public function test_tax_CA()
  {
    global $a, $country, $payment;

    $country->code = 'CA';
    $payment->amount = 1000;
    // canadian users also pay 0 tax if they don't live in any provinces
    $this->assertEquals(0, $a->tax($payment));
  }

  public function test_tax_CABC()
  {
    global $a, $address, $country, $payment;

    $country->code = 'CA';
    $address->state = 'BC';
    $payment->amount = 1000;
    // British Columbians pay a 12% tax on the fee (currently 15%)
    $this->assertEquals(18, $a->tax($payment));
  }

  public function test_taxRate_CABC()
  {
    global $a, $address, $country, $payment;

    $country->code = 'CA';
    $address->state = 'BC';
    $payment->amount = 1000;
    // British Columbians pay a 12% tax
    $this->assertEquals((double)0.12, $a->taxRate());
    
    $a->start_date = date('Y-m-d H:i:s');
    $this->assertEquals((double)0.12, $a->taxRate());
  }
  
  public function test_taxRate_US()
  {
     global $a, $address, $country, $payment;

    $country->code = 'US';
    $address->state = 'BC';
    $payment->amount = 1000;
    
    $this->assertEquals(0, $a->taxRate());
  }
  
  public function test_feeRate()
  {
    global $a;
    
    $a->start_date = date('Y-m-d H:i:s');
    $this->assertEquals((double)0.15, $a->feeRate());
  }

  /*
   * tax() and taxRate() aren't being tested very extensively because they
   * pretty much just read from a static array.
   */

  public function test_finalPaymentIsWithheld_0payments()
  {
    $a = m::mock('Assignment[withheldPayment]');

    $a->shouldReceive('withheldPayment')->andReturn(0);
    $this->assertFalse($a->finalPaymentIsWithheld());
  }

  public function test_finalPaymentIsWithheld_10payments()
  {
    $a = m::mock('Assignment[withheldPayment]');

    $a->shouldReceive('withheldPayment')->andReturn(10);
    $this->assertTrue($a->finalPaymentIsWithheld());
  }

  public function test_finalPaymentIsWithheld_neg5payments()
  {
    $a = m::mock('Assignment[withheldPayment]');

    $a->shouldReceive('withheldPayment')->andReturn(-5);
    $this->assertFalse($a->finalPaymentIsWithheld());
  }
}

