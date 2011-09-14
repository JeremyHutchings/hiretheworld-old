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
    global $a, $client, $current_user, $job, $provider, $payment;

    // Load the models that the tests below will need to use
    $this->CI->load->model('Payment');
    $payment = m::mock('Payment');

    $a = $this->CI->load->model('Assignment');

    $this->dbfixt(array('payments' => 'payments'));

  }

  public function tearDown()
  {
  }

  public function test_paidToDate()
  {
  }

  public function test_receivedToDate()
  {
  }

}

