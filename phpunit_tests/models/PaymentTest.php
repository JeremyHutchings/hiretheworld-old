<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * PaymentTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTest
 * @copyright 2009-2011 HireTheWorld
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 */
class PaymentTest extends CIUnit_TestCase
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

    $this->CI->load->model('Payment','payment',true);
    $this->dbfixt(array('payments' => 'PaymentTest/payments'));
  }

  public function tearDown()
  {
  }

  /**
   * test function: readBySource
   *
   * Test loading a record by source_id with fixture file containing multiple records
   *
   */
  public function test_readBySource()
  {
    $this->CI->load->model('Assignment');
    $assignment = m::mock('Assignment');
    $assignment->id = 1234;

    $this->CI->payment->readBySource($assignment, Payment::$_TYPES['assignment']);
    $this->assertEquals('Pretty ok work', $this->CI->payment->note);
  }

  public function test_source()
  {
  }

  public function test_is()
  {
  }

  public function test_amount()
  {
  }

  public function test_totalPaidFor()
  {
  }

  public function test_getSubtype()
  {
  }

  public function test_paypay()
  {
  }

  public function test_unknown()
  {
  }

  public function test_create()
  {
  }

  public function test_validateChild()
  {
  }
}

