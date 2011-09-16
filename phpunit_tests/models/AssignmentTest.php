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
class AssignmentTest extends CIUnit_TestCase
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
    parent::__construct('Assignment model, functions not related to payment');
  }

  public function setUp() {
    parent::setUp();
    global $a, $payment;

    // Load the models that the tests below will need to use
    $this->CI->load->model('Payment');
    $payment = m::mock('Payment');

    // Load a detached temporary assignment model so that its state is reset in each setUp()
    $a = $this->CI->load->model_temp('Assignment', true, false);
  }

  public function tearDown()
  {
  }

  /**
   * test_parseConditions_withoutOwnerID 
   * 
   * @access public
   * @return void
   */
  public function test_parseConditions_withoutOwnerID()
  {
    $conditons = array('id' => 1, 'not_owner_id' => '2');
    // can't test this protected function yet
    //$this->CI->assignment->parseConditions($conditions);
  }

  /**
   * test_get 
   * 
   * @access public
   * @return void
   */
  public function test_get()
  {
    //todo
  }

  /**
   * test_count 
   * 
   * @access public
   * @return void
   */
  public function test_count()
  {
    //todo
  }

  public function test_isActive()
  {
    global $a;

    $this->assertFalse($a->isActive());

    $a->start_date = date('c');
    // assignment with a start date means it is active
    $this->assertTrue($a->isActive());

    $a->end_date = date('c');
    // assignment with an end date means it's not active
    $this->assertFalse($a->isActive());

    unset($a->start_date);
    // assignment without a start date means it's not active, even if somehow its end date is set
    $this->assertFalse($a->isActive());
  }

  public function test_isEnded()
  {
    global $a;

    // new assignment should not have ended yet
    $this->assertFalse($a->isEnded());

    $a->start_date = date('c');
    // assignment with start date should not have ended yet
    $this->assertFalse($a->isEnded());

    $a->end_date = date('c');
    // assignment with end date has ended
    $this->assertTrue($a->isEnded());

    $a->end_date = null;
    // assignment with null end date should not have ended yet
    $this->assertFalse($a->isEnded());

    unset($a->end_date);
    // assignment with unset end date has ended
    $this->assertFalse($a->isEnded());
  }
  
  function testWithheldPayment()
  {
    global $a;
  }
}

