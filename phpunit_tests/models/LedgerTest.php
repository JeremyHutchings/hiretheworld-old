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
   * test getOtherEntry
   */
  public function testGetOtherEntry()
  {
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    global $ledger;

    $ledger->clear();
    $other = $ledger->getOtherEntry();
    $this->assertNull($other, "other entry of an empty row should be null");

    // rows 1 and 2 are a transaction pair
    $ledger->read(1);
    $other = $ledger->getOtherEntry();
    $this->assertEquals(2, $other->id, "other entry row should be 2");

    $other = $other->getOtherEntry();
    $this->assertEquals(1, $other->id, "other entry row should be 1");

    // row 3 is a half transaction
    $ledger->read(3);
    $other = $ledger->getOtherEntry();
    $this->assertNull($other->id, "other entry of a single row should be null");
  }

  /**
   * test readTransaction
   */
  public function testReadTransaction()
  {
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    global $ledger;
    $ledger->clear();

    // rows 1 and 2 are a transaction pair
    $ledger->readTransaction(1, true);
    $this->assertEquals(1, $ledger->id, "entry row should be 1");

    $ledger->readTransaction(1, false);
    $this->assertEquals(2, $ledger->id, "entry row should be 2");

    // row 3 is a half transaction
    $ledger->readTransaction(3, true);
    $this->assertEquals(3, $ledger->id, "entry row should be 3");

    $ledger->readTransaction(3, false);
    $this->assertNull($ledger->id, "entry row doesn't exist");

    // transaction 2 doesn't exist
    $ledger->readTransaction(2, true);
    $this->assertNull($ledger->id, "entry row doesn't exist");

    $ledger->readTransaction(2, false);
    $this->assertNull($ledger->id, "entry row doesn't exist");
  }

  /**
   * test transfer
   *
   * make sure a double entry is created on a transfer
   */
  public function testTransfer()
  {
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger'));

    // transfer an amount from root to root
    $amount = 123.45;
    $tx_id = Ledger::transfer($amount, null, null, null, null);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $row->modified, "modified time out of range");
    $this->assertEquals($tx_id, $row->transaction_id, "transaction id should be set to the row id of the first element of the pair");
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertEquals($amount, $row->debit, "debit $amount");
    $this->assertEquals(0, $row->credit, "credit 0");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $row->modified, "modified time out of range");
    $this->assertEquals($tx_id, $row->transaction_id, "transaction id should be set to the row id of the first element of the pair");
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertEquals(0, $row->debit, "debit 0");
    $this->assertEquals($amount, $row->credit, "credit $amount");
  }

  /**
   * test addCredits
   *
   * Builds on testTransfer and makes sure that a target user is set
   * properly.
   */
  public function testAddCredits()
  {
    $this->dbfixt(array(
      'ledger' => __CLASS__ . '/ledger',
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects'
    ));

    global $ledger;

    // transfer credits to user 1's default account
    $amount = 123.45;
    $tx_id = Ledger::addCredits($amount, 1);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['credits'], $row->type, "type should be credits");
    $this->assertEquals(null, $row->user_id, "user id should be null");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertEquals($amount, $row->debit, "debit $amount");
    $this->assertEquals(0, $row->credit, "credit 0");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['credits'], $row->type, "type should be credits");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertEquals(0, $row->debit, "debit 0");
    $this->assertEquals($amount, $row->credit, "credit $amount");

    // transfer credits to user 1's project 2 account in currency 'ca'
    $amount = 234.56;
    $tx_id = Ledger::addCredits($amount, 1, 2, 'ca');

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['credits'], $row->type, "type should be credits");
    $this->assertEquals(null, $row->user_id, "user id should be null");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals('ca', $row->currency, "currency should be 'ca'");
    $this->assertEquals($amount, $row->debit, "debit $amount");
    $this->assertEquals(0, $row->credit, "credit 0");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['credits'], $row->type, "type should be credits");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(2, $row->project_id, "project id should be 2");
    $this->assertEquals('ca', $row->currency, "currency should be 'ca'");
    $this->assertEquals(0, $row->debit, "debit 0");
    $this->assertEquals($amount, $row->credit, "credit $amount");
  }

}

