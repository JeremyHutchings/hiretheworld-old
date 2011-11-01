<?php
// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * LedgerTest
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class LedgerTest extends CIUnit_TestCase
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
    parent::__construct('Ledger model');

    // Load the models that the tests below will need to use
    $this->CI->load->model('Ledger');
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
    global $ledger;

    // Do not mock the class under test
    $ledger = $this->CI->Ledger;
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
   * test transfer
   */
  public function testTransfer()
  {
    global $ledger;

    // transfer an amount from root to root
    $tx_id = Ledger::transfer(123.45, null, null, null, null);

    echo $tx_id;

  }

}

