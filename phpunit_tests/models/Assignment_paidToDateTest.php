<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * Assignment_paidReceidvedToDateTest
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 */
class Assignment_paidReceidvedToDateTest extends CIUnit_TestCase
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
    parent::__construct('Assignment model, billedToDate function');
  }

  public function setUp() {
    parent::setUp();
    global $a, $client, $current_user, $job, $provider, $payment, $provider;

    // Load the models that the tests below will need to use
    $this->CI->load->model('Payment');
    $payment = m::mock('Payment');

    $this->CI->load->model('Assignment');

    // create a partial mock object of assignment so that fake jobs, owners,
    // addresses and countries and codes can be returned
    $a = m::mock('Assignment[job,client,provider]');

    // create a series of full or partial mocks
    $this->CI->load->model('Job');
    $this->CI->load->model('HTW_User');
    $job     = m::mock('Job');
    $owner   = m::mock('HTW_User');

    // ...and chain them back to $a!
    $job->shouldReceive('owner')->andReturn($owner);
    $a->shouldReceive('job')->andReturn($job);

    // mock up users
    $client = m::mock('HTW_User');
    $client->id = 1;
    $a->shouldReceive('client')->andReturn($client);

    $provider = m::mock('FR_User');
    $provider->id = 2;
    $provider->bid = 1000;
    $a->shouldReceive('provider')->andReturn($provider);

    $current_user = m::mock('HTW_user');

  }

  public function tearDown()
  {

  }

  public function test_paidToDate()
  {
    global $a;
    $a->id = 1;
    $this->dbfixt(array('payments' => 'Assignment_paidToDateTest/payments'));
    
    // the amounts added up = 11.91
    $this->assertEquals(11.91, $a->paidToDate());
  }
  
  public function test_receivedToDate()
  {
    global $a, $address, $country;
    $this->dbfixt(array('payments' => 'Assignment_paidToDateTest/payments'));
    
    $country->code = 'CA';
    $address->state = 'BC';
    $a->id = 1;
    
    // paid amount * ( 1 - feeRate ) = receivedToDate
    $this->assertEquals((double)11.91 * (1 - $a->feeRate()), $a->ReceivedToDate());
  }
  
  public function test_withheldPayment()
  {
    global $a, $address, $country;
    $this->dbfixt(array('payments' => 'Assignment_paidToDateTest/payments'));
    
    $country->code = 'CA';
    $address->state = 'BC';
    $a->id = 1;
    
    // withheldPayment = (freelance final payment) * (1 - feeRate)
    $this->assertEquals((double)2 * (1 - $a->feeRate()), $a->withheldPayment());
  }
  
  public function test_payments(){
    global $a;
    $this->dbfixt(array('payments' => 'Assignment_paidToDateTest/payments'));
    
    $a->id = 1;
    $payments = $a->payments(true);
    $this->assertEquals(2, $payments[0]->amount);
  }
  
  public function test_outstandingCredits()
  {
    global $a;
    $this->dbfixt(array('payments' => 'Assignment_paidToDateTest/payments'));
    
    $a->id = 1;
    $this->assertEquals(2, $a->outstandingCredits());
  }
  
  public function test_balance()
  {
    global $client, $job;
    $a = m::mock('Assignment[billedToDate, paidToDate]');
    $a->shouldReceive('billedToDate')->with(m::any())->andReturn(1.01);
    $a->shouldReceive('paidToDate')->with(m::any())->andReturn(2.00);
    
    $this->assertEquals((double)0.99, $a->balance($client));
  }
}

