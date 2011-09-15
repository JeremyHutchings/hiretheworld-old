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
    global $a;

    // Load the models that the tests below will need to use
    $this->CI->load->model('Payment');

    // partially mock the assignment
    $this->CI->load->model('Assignment');
    $a = m::mock('Assignment[payments, refunds]');
    
    

    //$this->dbfixt(array('payments' => 'payments'));

  }

  public function tearDown()
  {

  }

  public function test_paidToDate()
  {
    global $a;
    $a->shouldReceive('payments')->andReturn();
    $a->shouldReceive('refunds')->andReturn();
    
    $this->assertEquals(10, $a->paidToDate());
  }

  public function test_receivedToDate()
  {
  }

}

