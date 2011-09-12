<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * Notificationtest_
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 */
class Assignment_billedToDateTest extends CIUnit_TestCase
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
    global $a, $client, $current_user, $job, $provider, $payment;

    // Load the models that the tests below will need to use
    $this->CI->load->model('Payment');
    $payment = m::mock('Payment');

    $a = $this->CI->load->model('Assignment');

    // create a partial mock object of assignment so that fake jobs, owners,
    // addresses and countries and codes can be returned
    $a = m::mock('Assignment[job,client,provider]');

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
    global $a;
    unset($a);
  }

  public function test_billedToDate_client_fixed()
  {
    global $a, $current_user, $job;

    $job->shouldReceive('isFixed')->andReturn(true);

    $current_user->id = 1; // the current user is the client

    // if the provider's bid is 1000, the client should see an amount of 1000/(1-feerate) = 1000/0.85
    $this->assertEquals(round(1000/.85, 2), round($a->billedToDate($current_user), 2));
  }

  public function test_billedToDate_provider_fixed()
  {
    global $a, $current_user, $job;

    $job->shouldReceive('isFixed')->andReturn(true);

    $a->provider_id = 2;
    $current_user->id = 2; // the current user is the provider

    // if the provider's bid is 1000, the provider just sees the bid amount
    $this->assertEquals(1000, $a->billedToDate($current_user));
  }

  public function test_billedToDate_provider_notfixed()
  {
    global $client, $current_user, $provider, $job;

    // re-mock the assignment object because we don't want to test the hoursBilled function here
    $a = m::mock('Assignment[job,client,provider,hoursBilled]');

    $a->shouldReceive('hoursBilled')->andReturn(10);
    $a->shouldReceive('client')->andReturn($client);
    $a->shouldReceive('provider')->andReturn($provider);
    $a->shouldReceive('job')->andReturn($job);

    $a->provider_id = 2;
    $current_user->id = 2; // the current user is the provider
    $job->shouldReceive('isFixed')->andReturn(false);

    // if the provider's bid is 1000 per hour and he's worked 10 hours, then the amount = 10000
    $this->assertEquals(10000, $a->billedToDate($current_user));
  }

  public function test_billedToDate_client_notfixed()
  {
    global $client, $current_user, $provider, $job;

    // re-mock the assignment object because we don't want to test the hoursBilled function here
    $a = m::mock('Assignment[job,client,provider,hoursBilled]');

    $a->shouldReceive('hoursBilled')->andReturn(10);
    $a->shouldReceive('client')->andReturn($client);
    $a->shouldReceive('provider')->andReturn($provider);
    $a->shouldReceive('job')->andReturn($job);

    $current_user->id = 1; // the current user is the client
    $job->shouldReceive('isFixed')->andReturn(false);

    // if the provider's bid is 1000 per hour and he's worked 10 hours, then the amount that the client sees is 10000 + fees = 10000/0.85
    $this->assertEquals(round(10000/0.85, 2), round($a->billedToDate($current_user), 2));
  }

  // todo: these four are just the most basic of basic test cases, should test boundary functions and/or check for rounding errors

}

