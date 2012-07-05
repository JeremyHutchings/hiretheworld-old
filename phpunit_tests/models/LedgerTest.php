<?php
// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * LedgerTest
 *
 * @uses CIUnit_test_Case
 * @package Modelstests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class LedgerTest extends CIUnit_TestCase
{
  // floating point tolerance
  protected static $_TOLERANCE = 1e-10;

  /**
   * assert float equals expected within $_TOLERANCE
   * - same interface as assertEquals
   */
  protected function assertFloatEquals($expected, $actual, $message = '')
  {
    $this->assertLessThan($expected + self::$_TOLERANCE, $actual, $message);
    $this->assertGreaterThan($expected - self::$_TOLERANCE, $actual, $message);
  }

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

    // flag to run tests that have already been validated
    $this->testAll = true;

    // Load the models that the tests below will need to use
    $this->CI->load->model('Ledger', 'Ledger', true);
    $this->CI->load->model('Invoice', 'Invoice', true);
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

    // reset ledger
    Ledger::reset();

    // Declare globals so all the test functions below can use them
    global $ledger;
    global $invoice;

    // Do not mock the class under test
    $ledger = $this->CI->Ledger;
    $ledger->clear();

    $invoice = $this->CI->Invoice;
    $invoice->clear();
  }

  /**
   * tearDown is run after every test
   *
   * @access public
   * @return void
   */
  public function tearDown()
  {
    if (isset($this->CI->db))
    {
      //$this->check_x_constraints();
    }

  }

  /**
   * test x_user_id and x_project_id fields
   *
   * This is a passive test that gets called at the end of some other
   * tests after they've created some ledger entries.  Check to see that
   * the x_user_id and x_project_id values are properly mirroring the
   * other entry
   */
  protected function check_x_constraints()
  {
    global $ledger;

    // get all the transaction ids currently in the ledger
    $transaction_ids = Ledger::listTransactionIds(false, false, false, false, false, false, false, false, false);
    foreach ($transaction_ids as $transaction_id)
    {
      $ledger->readTransaction($transaction_id);
      $ledger2 = $ledger->otherEntry();

      if ((!$ledger->exists()) || empty($ledger2))
      {
        continue;
      }

      if ((!is_numeric($ledger->user_id)) || ($ledger->user_id != 0))
      {
        $this->assertEquals($ledger->user_id, $ledger2->x_user_id, "source row user_id = target row x_user_id on transaction_id $transaction_id");
        $this->assertEquals($ledger2->user_id, $ledger->x_user_id, "target row user_id = source row x_user_id on transaction_id $transaction_id");
      }

      $this->assertEquals($ledger->project_id, $ledger2->x_project_id, "source row project_id = target row x_project_id on transaction_id $transaction_id");
      $this->assertEquals($ledger2->project_id, $ledger->x_project_id, "target row project_id = source row x_project_id on transaction_id $transaction_id");
    }

  }

  /**
   * test otherEntry
   */
  public function testOtherEntry()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    global $ledger;

    $ledger->clear();
    $other = $ledger->otherEntry();
    $this->assertNull($other, "other entry of an empty row should be null");

    // rows 1 and 2 are a transaction pair
    $ledger->read(1);
    $other = $ledger->otherEntry();
    $this->assertEquals(2, $other->id, "other entry row should be 2");

    $other = $other->otherEntry();
    $this->assertEquals(1, $other->id, "other entry row should be 1");

    // row 3 is a half transaction
    $ledger->read(3);
    $other = $ledger->otherEntry();
    $this->assertNull($other->id, "other entry of a single row should be null");
  }

  /**
   * test readTransaction (and closeDate)
   *
   * closeDate tested here because closeDate uses readTransaction.
   */
  public function testReadTransaction()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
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

    // test closeDate
    $date = Ledger::closeDate(1);
    $this->assertFalse(empty($date), "close date should exist");

    $date = Ledger::closeDate(2);
    $this->assertFalse($date, "close date should be false because transaction does not exist");

    $date = Ledger::closeDate(3);
    $this->assertNull($date, "close date should be null because transaction exists, but is not complete");
  }

  /**
   * test summary (and balance)
   *
   * balance tested here because balance uses summary.
   */
  public function testSummary()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger_' . __FUNCTION__,
    ));

    // test summary and balance
    $tests = array(
      array(false, false, false, null, null, 14, 35, 35, 0),
      array(null,  false, false, null, null, 5,  33, 0, -33),
      array(1,     false, false, null, null, 4,  2,  5,  3),
      array(2,     false, false, null, null, 1,  0,  1,  1),
      array(3,     false, false, null, null, 1,  0,  1,  1),
      array(4,     false, false, null, null, 0,  0,  0,  0),
      array(4,     false, false, 2,    null, 1,  0,  23, 23),
      array(false, 1,     false, null, null, 0,  0,  0,  0),
      array(false, 99,    false, null, null, 2,  3,  3,  0),
      array(false, false, false, null, 'ca', 2,  34, 34, 0),
      array(2,     false, false, null, 'ca', 1,  34, 0, -34),
      array(3,     false, false, null, 'ca', 1,  0,  34, 34),
    );

    foreach ($tests as $idx => $test)
    {
      $summary = Ledger::summary($test[0], $test[1], $test[2], $test[3], $test[4]);

      $this->assertEquals($test[5], $summary->count, "$idx: should be preset count");
      $this->assertFloatEquals($test[6], $summary->debit, "$idx: should be preset debit");
      $this->assertFloatEquals($test[7], $summary->credit, "$idx: should be preset credit");
      $this->assertFloatEquals($test[8], $summary->balance, "$idx: should be preset balance");

      $balance = Ledger::balance($test[0], $test[1], $test[2], $test[3], $test[4]);
      $this->assertFloatEquals($test[8], $balance, "$idx: should be preset balance");
    }

    // test userBalance
    $tests = array(
      array(1,     null,  null, false, false, false, null, 0),
      array(1,     99,    null, false, false, false, null, 3),
      array(false, false, null, false, false, false, null, 0),
      array(false, null,  null, false, false, false, null, 0),
      array(5    , 98,    null, false, false, false, 2   , 20),
      array(5    , 98,    null, false, false, false, 4   , 12),
      array(5    , 98,    null, false, false, false, 6   , 4),
    );

    foreach ($tests as $idx => $test)
    {
      $balance = Ledger::userBalance($test[0], $test[1], $test[2], $test[3], $test[4], $test[5], $test[6]);
      $this->assertFloatEquals($test[7], $balance, "$idx: should be preset user balance");
    }

  }

  /**
   * test projectSummaries and pendingProjectSummaries
   */
  public function testProjectSummaries()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger_' . __FUNCTION__,
    ));

    // test projectSummaries
    $tests = array(
      1 => array(
        98 => array(1, 1, 0, -1),
      ),
      2 => array(
        98 => array(1, 0, 1, 1),
      ),
      3 => array(), // user does not exist
    );

    foreach ($tests as $user_id => $expected)
    {
      $results = Ledger::projectSummaries($user_id, false, false, null, null, false, false, false, null, true);

      $this->assertEquals(count($expected), count($results), "$user_id: matching expected array");
      foreach ($expected as $expect_transaction_id => $expect)
      {
        $this->assertEquals($expect[0], $results[$expect_transaction_id]->count, "$user_id, $expect_transaction_id: matching expected count");
        $this->assertFloatEquals($expect[1], $results[$expect_transaction_id]->debit, "$user_id, $expect_transaction_id: matching expected debit");
        $this->assertFloatEquals($expect[2], $results[$expect_transaction_id]->credit, "$user_id, $expect_transaction_id: matching expected credit");
        $this->assertFloatEquals($expect[3], $results[$expect_transaction_id]->balance, "$user_id, $expect_transaction_id: matching expected balance");
      }

    }

    // test pendingProjectSummaries
    $tests = array(
      1 => array(
        98 => array(2, 3, 0, -3),
        99 => array(1, 4, 0, -4),
      ),
      2 => array(
        98 => array(2, 0, 3, 3),
        99 => array(1, 0, 4, 4),
      ),
      3 => array(), // user does not exist
    );

    foreach ($tests as $user_id => $expected)
    {
      $results = Ledger::pendingProjectSummaries($user_id);

      $this->assertEquals(count($expected), count($results), "$user_id: matching expected array");
      foreach ($expected as $expect_transaction_id => $expect)
      {
        $this->assertEquals($expect[0], $results[$expect_transaction_id]->count, "$user_id, $expect_transaction_id: matching expected count");
        $this->assertFloatEquals($expect[1], $results[$expect_transaction_id]->debit, "$user_id, $expect_transaction_id: matching expected debit");
        $this->assertFloatEquals($expect[2], $results[$expect_transaction_id]->credit, "$user_id, $expect_transaction_id: matching expected credit");
        $this->assertFloatEquals($expect[3], $results[$expect_transaction_id]->balance, "$user_id, $expect_transaction_id: matching expected balance");
      }

    }

  }

  /**
   * test Ledger::paymentMethodId(user_id, payment_method)
   */
  public function testPaymentMethodId()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
    ));



    $tests = array(
      array(
        'amount'    => 200,
        'user_id'   => 1,
        'method'    => false,
        'expected'  => false // email payment method id should not be set
      ),
      array(
        'amount'    => 200,
        'user_id'   => 1,
        'method'    => true,
        'expected'  => false // email payment method id should not be set
      ),
      array(
        'amount'    => 200,
        'user_id'   => 1,
        'method'    => 3,
        'expected'  => null
      ),
      array(
        'amount'    => 200,
        'user_id'   => 4,
        'method'    => false,
        'expected'  => null // email payment method id should not be set
      ),
      array(
        'amount'    => 200,
        'user_id'   => 4,
        'method'    => true,
        'expected'  => null // email payment method id should not be set
      ),
    );

    foreach( $tests as $test_num => $test)
    {
      Ledger::fundUser($test['amount'], $test['user_id'], $test['method']);

      $ledger_email = $this->CI->ledger_email;
      $method_id = isset($ledger_email->_payment_method_id) ? $ledger_email->_payment_method_id : false;

      $this->assertEquals($method_id, $test['expected'], $test_num . ' : Expected the payment method to be ' . $test['expected']) ;
    }

  }

  /**
   * test paymentMethodSummaries and paymentMethodSummariesByBalance
   */
  public function testPaymentMethodSummaries()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger_' . __FUNCTION__,
    ));

    // test paymentMethodSummaries
    $tests = array(
      1 => array(
        'NULL' => array(
          'NULL' => array(2, 12, 0, -12),
        ),
        51 => array(
          98 => array(3, 3, 4,  1),
          99 => array(1, 0, 16, 16),
        ),
        52 => array(
          98 => array(1, 0, 8,  8),
        ),
      ),
      2 => array(
        'NULL' => array(
          98 => array(2, 0, 3, 3),
        ),
      ),
      3 => false,
    );

    foreach ($tests as $user_id => $test)
    {
      $results = Ledger::paymentMethodSummaries($user_id);

      $expected = $test;
      if ($expected === false)
      {
        $this->assertTrue(empty($results), "$user_id: no results expected");
      }
      else
      {
        $this->assertEquals(count($test), count($results), "$user_id: expected preset count");
        foreach ($expected as $payment_id => $project_data)
        {
          $this->assertEquals(count($project_data), count($results[$payment_id]), "$user_id, $payment_id: expected preset count");
          foreach ($project_data as $project_id => $summary_data)
          {
            $result = $results[$payment_id][$project_id];

            $this->assertEquals($summary_data[0], $result->count, "$user_id, $payment_id, $project_id: expected preset count");
            $this->assertFloatEquals($summary_data[1], $result->debit, "$user_id, $payment_id, $project_id: expected preset debit");
            $this->assertFloatEquals($summary_data[2], $result->credit, "$user_id, $payment_id, $project_id: expected preset credit");
            $this->assertFloatEquals($summary_data[3], $result->balance, "$user_id, $payment_id, $project_id: expected preset balance");
          }

        }

      }

    }

    // test paymentMethodSummariesByBalance
    $results = Ledger::paymentMethodSummariesByBalance(1, false, null, false, false);
    $this->assertFloatEquals(25, $results['balance'], "expected preset overall balance");
    $this->assertFloatEquals(8, $results[52]['balance'], "expected preset balance");
    $this->assertFloatEquals(17, $results[51]['balance'], "expected preset balance");
  }

  /**
   * test completeTransferBalances
   */
  public function testProjectBalances()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger_' . __FUNCTION__,
    ));

    $expected = array(
      98 => (object)array(
        'pending' => -192,
        'credits' => 4,
        'discount' => 0,
        'default' => 8,
        'payment_methods' => array(
          51 => -64,
          52 => -128,
        ),
      ),
      99 => (object)array(
        'pending' => -256,
        'credits' => 512,
        'discount' => 0,
        'default' => 0,
        'payment_methods' => array(
          51 => -256,
        ),
      ),
      'NULL' => (object)array(
        'pending' => 0,
        'credits' => 16,
        'discount' => 1024,
        'default' => 32,
      ),
    );

    $data = Ledger::projectBalances(1);

    $this->assertEquals(count($expected), count($data), "structure match");
    foreach ($expected as $project_id => $project_data)
    {
      $this->assertFloatEquals($project_data->pending, $data[$project_id]->pending, "structure match");
      $this->assertFloatEquals($project_data->credits, $data[$project_id]->credits, "structure match");
      $this->assertFloatEquals($project_data->discount, $data[$project_id]->discount, "structure match");
      $this->assertFloatEquals($project_data->default, $data[$project_id]->default, "structure match");

      if (property_exists($project_data, 'payment_methods'))
      {
        $this->assertEquals(count($project_data->payment_methods), count($data[$project_id]->payment_methods), "structure match");
        foreach ($project_data->payment_methods as $payment_method_id => $payment_amount)
        {
          $this->assertFloatEquals($payment_amount, $data[$project_id]->payment_methods[$payment_method_id], "structure match");
        }

      }

    }

  }

  /**
   * test types
   */
  public function testTypes()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    $tests = array(
      array(1, array('default' => true,  'htwcredit' => false, 'xdebit' => true,  'xcredit' => false)),
      array(2, array('default' => false, 'htwcredit' => true,  'xdebit' => false, 'xcredit' => false)),
      array(3, array('default' => false, 'htwcredit' => false, 'xdebit' => false, 'xcredit' => true)),
      array(4, false),
    );

    foreach ($tests as $idx => $test)
    {
      $user_id = $test[0];
      $attributes = Ledger::types($user_id);

      $elements = $test[1];
      if ($elements === false)
      {
        $this->assertFalse($attributes, "$idx: type should not be available");
      }
      else
      {
        foreach ($elements as $key => $element)
        {
          $this->assertEquals($element, $attributes[Ledger::$_TYPE[$key]], "$idx, $key: check element state in list");
        }

      }

    }

  }

  /**
   * test currencies
   */
  public function testCurrencies()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    $tests = array(
      array(1, array('ca', 'us')),
      array(2, array('us')),
      array(3, array('ca')),
      array(4, false),
    );

    foreach ($tests as $idx => $test)
    {
      $user_id = $test[0];
      $currencies = Ledger::currencies($user_id);

      $elements = $test[1];
      if ($elements === false)
      {
        $this->assertFalse($currencies, "$idx: currencies should not be available");
      }
      else
      {
        $this->assertEquals(count($elements), count($currencies), "$idx: number of currencies should match");
        foreach ($elements as $element)
        {
          $this->assertTrue(in_array($element, $currencies), "$idx: element should be in currency list");
        }

      }

    }

  }

  /**
   * test attributes
   */
  public function testAttributes()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    $tests = array(
      array(1, array('undefined' => false, 'default' => true,  'htwcredit' => true)),
      array(2, array('undefined' => false, 'default' => true,  'htwcredit' => false)),
      array(3, array('undefined' => false, 'default' => false, 'htwcredit' => true)),
      array(4, false),
    );

    foreach ($tests as $idx => $test)
    {
      $user_id = $test[0];
      $attributes = Ledger::attributes($user_id);

      $elements = $test[1];
      if ($elements === false)
      {
        $this->assertFalse($attributes, "$idx: attributes should not be available");
      }
      else
      {
        foreach ($elements as $key => $element)
        {
          $this->assertEquals($element, $attributes[Ledger::$_ATTR[$key]], "$idx, $key: check element state in list");
        }

      }

    }

  }

  /**
   * test invoices
   */
  public function testInvoices()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, null, 1, 99, null, null, null, 1001);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, null, 2, 99, null, null, null, 1002);
    $transaction_ids += Ledger::pendingTransfer($amount, 2, null, null, 1, 99, null, null, null);
    $transaction_ids += Ledger::pendingTransfer($amount, 2, null, null, 2, 99, null, null, null);

    $invoice_ids = Ledger::invoices(false, false, false, Ledger::$_STATUS['pending'], false, false, false, null, $transaction_ids);

    $expected = array(
      1001,
      1002,
    );

    foreach ($expected as $invoice_id)
    {
      $this->assertTrue(in_array($invoice_id, $invoice_ids), "invoice id $invoice_id should exist");
    }

  }

  /**
   * test listTransactions and listTransactionIds
   *
   * Even though these two functions have different internal
   * implementations, they are tested together because they should give
   * the same results (in terms of transaction ids).
   */
  public function testListTransactions()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    // test listTransactions
    $results = Ledger::listTransactions(0, null);
    $this->assertFalse($results, "no transactions for user 0");

    $results = Ledger::listTransactions(1, null);
    $this->assertEquals(1, $results[0]->transaction_id, "transaction id exists for user 1");

    $results = Ledger::listTransactions(2, null, false, 2);
    $this->assertEquals(3, $results[0]->transaction_id, "(in progress) transaction id exists for user 1");

    // test listTransactionIds
    $results = Ledger::listTransactionIds(0, null);
    $this->assertFalse($results, "no transactions for user 0");

    $results = Ledger::listTransactionIds(1, null);
    $this->assertEquals(1, count($results));
    $this->assertEquals(1, $results[1], "transaction id exists for user 1");

    $results = Ledger::listTransactionIds(2, null, false, 2);
    $this->assertEquals(1, count($results));
    $this->assertEquals(3, $results[3], "(in progress) transaction id exists for user 1");
  }

  /**
   * test listTransactionRows
   */
  public function testListTransactionRows()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    $tests = array(
      array(0, false),
      array("1,2", "1,2"),
      array("1,2,3", "1,2,3,4"),
      array(array(1,3,5), "1,2,3,4,5"),
    );

    foreach ($tests as $idx => $test)
    {
      $results = Ledger::listTransactionRows($test[0]);

      $expected = $test[1];
      if ($expected === false)
      {
        $this->assertFalse($results, "$idx: no transaction ids");
      }
      else
      {
        $expected = preg_split('/,/', $expected);

        // compare arrays
        $this->assertEquals(count($expected), count($results));
        foreach ($expected as $key => $value)
        {
          $this->assertEquals($value, $results[$key]->id, "$idx, $key: expected $value");
        }

      }

    }

  }

  /**
   * test listTransactionPairs
   */
  public function testListTransactionPairs()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger_' . __FUNCTION__));

    $tests = array(
      array("1,3", array(1 => "1,2", 3 => "3,4")),
      array("3,5", false),
      array("3,7", array(3 => "3,4")),
      array("5",   false),
      array("7",   false),
    );

    foreach ($tests as $idx => $test)
    {
      $results = Ledger::listTransactionPairs($test[0]);

      $expected = $test[1];
      if ($expected === false)
      {
        $this->assertFalse($results, "$idx: no transaction ids");
      }
      else
      {
        foreach ($expected as $transaction_id => $row_ids)
        {
          $row_ids = preg_split('/,/', $row_ids);

          // compare arrays
          $this->assertEquals(count($row_ids), count($results[$transaction_id]), "$idx, $transaction_id: unexpected count");
          foreach ($row_ids as $key => $row_id)
          {
            $this->assertEquals($row_id, $results[$transaction_id][$key]->id, "$idx, $transaction_id, $key: expected $row_id");
          }

        }

      }

    }

  }

  /**
   * test reverseTransactions
   *
   * Should be sufficient to only test reverseProjectTransactions for
   * now because reversal code is generic to any list of transaction
   * ids.
   */
  public function testReverseTransactions()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger_' . __FUNCTION__,
    ));

    $count = Ledger::reverseProjectTransactions(99);
    $this->assertEquals(2, $count, "expected to reverse 2 transactions");

    // read database to verify new transactions
    $tests = array(
      7  => array(7, 2, 0, 32768),
      8  => array(7, 0, 2, 32768),
      9  => array(9, 1, 0, 32769),
      10 => array(9, 0, 1, 32769),
      11 => false,
    );

    global $ledger;
    foreach ($tests as $row_id => $test)
    {
      $ledger->read($row_id);

      if ($test === false)
      {
        $this->assertFalse($ledger->exists(), "row should not exist");
      }
      else
      {
        $this->assertEquals($test[0], $ledger->transaction_id, "transaction id should match preset");
        $this->assertFloatEquals($test[1], $ledger->debit, "debit should match preset");
        $this->assertFloatEquals($test[2], $ledger->credit, "credit id should match preset");
        $this->assertFloatEquals($test[3], $ledger->attr, "attr id should match preset");
      }

    }

  }

  /**
   * test transfer
   *
   * make sure a double entry is created on a transfer
   */
  public function testTransfer()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('ledger' => __CLASS__ . '/ledger'));

    // transfer an amount from root to root
    $amount = 123.45;
    $tx_id = Ledger::transfer($amount, null, null, null, null, 1);
    $tx_id = current($tx_id);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $row->modified, "modified time out of range");
    $this->assertEquals($tx_id, $row->transaction_id, "transaction id should be set to the row id of the first element of the pair");
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(null, $row->user_id, "user id should match");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals($amount, $row->debit, "debit $amount");
    $this->assertFloatEquals(0, $row->credit, "credit 0");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $row->modified, "modified time out of range");
    $this->assertEquals($tx_id, $row->transaction_id, "transaction id should be set to the row id of the first element of the pair");
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should match");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals(0, $row->debit, "debit 0");
    $this->assertFloatEquals($amount, $row->credit, "credit $amount");

    // transfer a negative amount from root to root
    $amount = -234.56;
    $tx_id = Ledger::transfer($amount, null, null, null, null, 1);
    $tx_id = current($tx_id);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $row->modified, "modified time out of range");
    $this->assertEquals($tx_id, $row->transaction_id, "transaction id should be set to the row id of the first element of the pair");
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should match");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals($amount * -1, $row->debit, "debit $amount");
    $this->assertFloatEquals(0, $row->credit, "credit 0");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $row->modified, "modified time out of range");
    $this->assertEquals($tx_id, $row->transaction_id, "transaction id should be set to the row id of the first element of the pair");
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(null, $row->user_id, "user id should match");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals(0, $row->debit, "debit 0");
    $this->assertFloatEquals($amount * -1, $row->credit, "credit $amount");
  }

  /**
   * test transfer with type change
   */
  public function testTransfer_type_change()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // transfer an amount from root to root
    $amount = 123.45;
    $tx_id = Ledger::transfer($amount, 1, 99, Ledger::$_TYPE['fees'], Ledger::$_ATTR['htwcredit'], 2, 99, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, null, 1001);
    $tx_id = current($tx_id);

    // verify that a two-step transaction happens
    $expected = array(
      3 => array(
        'status' => 1,
        'type' => 1024,
        'user_id' => 1,
        'project_id' => 99,
        'debit' => 123.45,
        'credit' => 0,
        'attr' => 2,
        'invoice_id' => 1001,
      ),
      4 => array(
        'status' => 1,
        'type' => 1024,
        'user_id' => 1,
        'project_id' => 99,
        'debit' => 0,
        'credit' => 123.45,
        'attr' => 1,
        'invoice_id' => 1001,
      ),
      5 => array(
        'status' => 1,
        'type' => 1024,
        'user_id' => 1,
        'project_id' => 99,
        'debit' => 123.45,
        'credit' => 0,
        'attr' => 1,
        'invoice_id' => 1001,
      ),
      6 => array(
        'status' => 1,
        'type' => 0,
        'user_id' => 1,
        'project_id' => 99,
        'debit' => 0,
        'credit' => 123.45,
        'attr' => 1,
        'invoice_id' => 1001,
      ),
      7 => array(
        'status' => 1,
        'type' => 0,
        'user_id' => 1,
        'project_id' => 99,
        'debit' => 123.45,
        'credit' => 0,
        'attr' => 1,
        'invoice_id' => 1001,
      ),
      8 => array(
        'status' => 1,
        'type' => 0,
        'user_id' => 2,
        'project_id' => 99,
        'debit' => 0,
        'credit' => 123.45,
        'attr' => 1,
        'invoice_id' => 1001,
      ),
    );

    global $ledger;
    foreach ($expected as $row_id => $row_expected)
    {
      $ledger->read($row_id);
      foreach ($row_expected as $key => $value)
      {
        $this->assertEquals($value, $ledger->$key, "mismatch on $row_id, $key");
      }

    }

  }

  /**
   * test addCredits (and useCredits)
   *
   * Builds on testTransfer and makes sure that a target user is set
   * properly.
   */
  public function testAddCredits()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'ledger' => __CLASS__ . '/ledger',
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects'
    ));

    // transfer credits to user 1's default account
    $amount = 123.45;
    $tx_id = Ledger::addCredits($amount, 1);
    $tx_id = current($tx_id);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['htwcredit'], $row->type, "type should be credits");
    $this->assertEquals(null, $row->user_id, "user id should be null");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals($amount, $row->debit, "debit $amount");
    $this->assertFloatEquals(0, $row->credit, "credit 0");
    $this->assertEquals(Ledger::$_ATTR['htwcredit'], $row->attr, "htwcredit attr set");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals(0, $row->debit, "debit 0");
    $this->assertFloatEquals($amount, $row->credit, "credit $amount");
    $this->assertEquals(Ledger::$_ATTR['htwcredit'], $row->attr, "htwcredit attr set");

    // use credits from user 1's default account
    $amount = 23.45;
    $tx_id = Ledger::useCredits($amount, 1);
    $tx_id = current($tx_id);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals($amount, $row->debit, "debit $amount");
    $this->assertFloatEquals(0, $row->credit, "credit 0");
    $this->assertEquals(Ledger::$_ATTR['htwcredit'], $row->attr, "htwcredit attr set");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals(0, $row->debit, "debit 0");
    $this->assertFloatEquals($amount, $row->credit, "credit $amount");
    $this->assertEquals(Ledger::$_ATTR['default'], $row->attr, "htwcredit attr not set");

    // transfer credits to user 1's project 2 account in currency 'ca'
    $amount = 234.56;
    $tx_id = Ledger::addCredits($amount, 1, 2, 'ca');
    $tx_id = current($tx_id);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['htwcredit'], $row->type, "type should be credits");
    $this->assertEquals(null, $row->user_id, "user id should be null");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals('ca', $row->currency, "currency should be 'ca'");
    $this->assertFloatEquals($amount, $row->debit, "debit $amount");
    $this->assertFloatEquals(0, $row->credit, "credit 0");
    $this->assertEquals(Ledger::$_ATTR['htwcredit'], $row->attr, "htwcredit attr set");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(2, $row->project_id, "project id should be 2");
    $this->assertEquals('ca', $row->currency, "currency should be 'ca'");
    $this->assertFloatEquals(0, $row->debit, "debit 0");
    $this->assertFloatEquals($amount, $row->credit, "credit $amount");
    $this->assertEquals(Ledger::$_ATTR['htwcredit'], $row->attr, "htwcredit attr set");

    // use credits from user 1's project 2 account in currency 'ca'
    $amount = 34.56;
    $tx_id = Ledger::useCredits($amount, 1, 2, 'ca');
    $tx_id = current($tx_id);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(2, $row->project_id, "project id should be 2");
    $this->assertEquals('ca', $row->currency, "currency should be 'ca'");
    $this->assertFloatEquals($amount, $row->debit, "debit $amount");
    $this->assertFloatEquals(0, $row->credit, "credit 0");
    $this->assertEquals(Ledger::$_ATTR['htwcredit'], $row->attr, "htwcredit attr set");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(2, $row->project_id, "project id should be 2");
    $this->assertEquals('ca', $row->currency, "currency should be 'ca'");
    $this->assertFloatEquals(0, $row->debit, "debit 0");
    $this->assertFloatEquals($amount, $row->credit, "credit $amount");
    $this->assertEquals(Ledger::$_ATTR['default'], $row->attr, "htwcredit attr not set");
  }

  /**
   * test addDiscount
   *
   * Builds on testTransfer and makes sure that a target user is set
   * properly.
   */
  public function testAddDiscount()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'ledger' => __CLASS__ . '/ledger',
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects'
    ));

    // add credits to user 1's project 2 account
    $amount = 123.45;
    $tx_id = Ledger::addDiscount($amount, 1, 2);
    $tx_id = current($tx_id);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['htwcredit'], $row->type, "type should be credits");
    $this->assertEquals(null, $row->user_id, "user id should be null");
    $this->assertEquals(null, $row->project_id, "project id should be null");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals($amount, $row->debit, "debit $amount");
    $this->assertFloatEquals(0, $row->credit, "credit 0");
    $this->assertEquals(Ledger::$_ATTR['htwdiscount'], $row->attr, "htwdiscount attr set");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['completed'], $row->status, "status should be completed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should be 1");
    $this->assertEquals(2, $row->project_id, "project id should be 2");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals(0, $row->debit, "debit 0");
    $this->assertFloatEquals($amount, $row->credit, "credit $amount");
    $this->assertEquals(Ledger::$_ATTR['htwdiscount'], $row->attr, "htwdiscount attr set");
  }

  /**
   * test recordFunding
   *
   * The first rows generated by recordFunding should look like the
   * first rows generated by fundUser.
   */
  public function testRecordFunding()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;

    // use default payment method
    $amount = 123.45;
    $status = Ledger::recordFunding($amount, 1, 2);
    $this->assertTrue(is_array($status), "expected transaction ids");

    $expected = array(
      3 => array(
        'status' => 4,
        'type' => 2,
        'user_id' => null,
        'project_id' => null,
        'currency' => 'us',
        'debit' => $amount,
        'credit' => 0,
        'attr' => Ledger::$_ATTR['default'] | Ledger::$_ATTR['external'],
        'payment_method_id' => null
      ),
      4 => array(
        'status' => 1,
        'type' => 2,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => 0,
        'credit' => $amount,
        'attr' => Ledger::$_ATTR['default'] | Ledger::$_ATTR['external'],
        'payment_method_id' => 2
      ),
      5 => array(
        'status' => 1,
        'type' => 2,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => $amount,
        'credit' => 0,
        'attr' => Ledger::$_ATTR['default'],
        'payment_method_id' => 2
      ),
      6 => array(
        'status' => 1,
        'type' => 0,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => 0,
        'credit' => $amount,
        'attr' => Ledger::$_ATTR['default'],
        'payment_method_id' => null
      ),
    );

    foreach ($expected as $row_id => $row_expected)
    {
      $ledger->read($row_id);
      foreach ($row_expected as $key => $value)
      {
        $this->assertEquals($value, $ledger->$key, "mismatch on $row_id, $key");
      }

    }

  }

  /**
   * test fundUser
   */
  public function testFundUser()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'ledger' => __CLASS__ . '/ledger_' . __FUNCTION__,
    ));

    global $ledger;

    // test error handling of protected method chargePaymentMethod
    $amount = -1;
    $status = Ledger::fundUser($amount, 1);
    $this->assertFalse($status, "amount must be >= 0");

    $amount = 0;
    $status = Ledger::fundUser($amount, 1);
    $this->assertFalse($status, "amount must be >= 0");

    $amount = 1;
    $status = Ledger::fundUser($amount, false);
    $this->assertFalse($status, "payment method must exist");

    $amount = 1;
    $status = Ledger::fundUser($amount, -1);
    $this->assertFalse($status, "payment method must exist");

    // use default payment method
    $amount = 123.45;
    $status = Ledger::fundUser($amount, 1, true);
    $this->assertTrue(is_array($status), "expected transaction ids");

    $expected = array(
      3 => array(
        'status' => 4,
        'type' => 2,
        'user_id' => null,
        'project_id' => null,
        'currency' => 'us',
        'debit' => $amount,
        'credit' => 0,
        'attr' => Ledger::$_ATTR['default'] | Ledger::$_ATTR['external'],
        'payment_method_id' => null
      ),
      4 => array(
        'status' => 1,
        'type' => 2,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => 0,
        'credit' => $amount,
        'attr' => Ledger::$_ATTR['default'] | Ledger::$_ATTR['external'],
        'payment_method_id' => 2
      ),
      5 => array(
        'status' => 1,
        'type' => 2,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => $amount,
        'credit' => 0,
        'attr' => Ledger::$_ATTR['default'],
        'payment_method_id' => 2
      ),
      6 => array(
        'status' => 1,
        'type' => 0,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => 0,
        'credit' => $amount,
        'attr' => Ledger::$_ATTR['default'],
        'payment_method_id' => null
      ),
    );

    foreach ($expected as $row_id => $row_expected)
    {
      $ledger->read($row_id);
      foreach ($row_expected as $key => $value)
      {
        $this->assertEquals($value, $ledger->$key, "mismatch on $row_id, $key");
      }

    }

    // use payment method 1
    $amount = 234.56;
    $status = Ledger::fundUser($amount, 1, 1);
    $this->assertTrue(is_array($status), "expected transaction ids");

    $expected = array(
      7 => array(
        'status' => 4,
        'type' => 2,
        'user_id' => null,
        'project_id' => null,
        'currency' => 'us',
        'debit' => $amount,
        'credit' => 0,
        'attr' => Ledger::$_ATTR['default'] | Ledger::$_ATTR['external'],
        'payment_method_id' => null
      ),
      8 => array(
        'status' => 1,
        'type' => 2,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => 0,
        'credit' => $amount,
        'attr' => Ledger::$_ATTR['default'] | Ledger::$_ATTR['external'],
        'payment_method_id' => 1
      ),
      9 => array(
        'status' => 1,
        'type' => 2,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => $amount,
        'credit' => 0,
        'attr' => Ledger::$_ATTR['default'],
        'payment_method_id' => 1
      ),
      10 => array(
        'status' => 1,
        'type' => 0,
        'user_id' => 1,
        'project_id' => null,
        'currency' => 'us',
        'debit' => 0,
        'credit' => $amount,
        'attr' => Ledger::$_ATTR['default'],
        'payment_method_id' => null
      ),
    );

    foreach ($expected as $row_id => $row_expected)
    {
      $ledger->read($row_id);
      foreach ($row_expected as $key => $value)
      {
        $this->assertEquals($value, $ledger->$key, "mismatch on $row_id, $key");
      }

    }

  }

  /**
   * test fundUser invoice interaction
   * - test automatic invoice generation only
   */
  public function testFundUser_invoices_01()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;
    global $invoice;

    // check to see that fundUser creates an appropriate invoice
    $amount = 12.34;
    $transaction_ids = Ledger::fundUser($amount, 1, true);
    $this->assertTrue(is_array($transaction_ids), "expected transaction ids");

    $invoice->read(1004);
    $this->assertEquals(null, $invoice->user_id, "user_id should be in secondary_user_id field");
    $this->assertEquals(1, $invoice->secondary_user_id, "user_id should be in secondary_user_id field");
    $this->assertTrue($invoice->isAction('subsystem_payment'), "payment subsystem");
    $this->assertTrue($invoice->isAction('rel_system'), "system generated invoice");
    $this->assertEquals($amount, $invoice->amt_freelancer);
    $this->assertEquals(0, $invoice->amt_htw);
    $this->assertEquals(0, $invoice->amt_tax);
    $this->assertEquals($amount, $invoice->amt_total);
    $this->assertEquals(Ledger::$_STATUS['external'], $invoice->status, "system invoice status should be external");
    $this->assertEquals(3, $invoice->payment_transaction_id, "payment transaction id should be the fundUser transaction id");
  }

  /**
   * test fundUser invoice interaction
   * - test automatic invoice generation and invoice update
   */
  public function testFundUser_invoices_02()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;
    global $invoice;

    // check to see that fundUser updates the specified invoice
    $amount = 12.34;
    $transaction_ids = Ledger::fundUser($amount, 1, true, null, null, 1001);
    $this->assertTrue(is_array($transaction_ids), "expected transaction ids");

    $invoice->read(1001);
    $this->assertEquals(Ledger::$_STATUS['completed'], $invoice->status);
    $this->assertEquals(3, $invoice->payment_transaction_id);
  }

  /**
   * test fundUser invoice interaction
   * - test automatic invoice update for batched transactions with
   *   invoices
   */
  public function testFundUser_invoices_03a()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;
    global $invoice;

    // check to see that fundUser updates the specified invoice
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, null, 1, 99, null, null, null, 1001);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, null, 2, 99, null, null, null, 1001);
    $transaction_ids += Ledger::pendingTransfer($amount, 2, null, null, 1, 99, null, null, null, 1002);
    $transaction_ids += Ledger::pendingTransfer($amount, 2, null, null, 2, 99, null, null, null);

    $transaction_ids += Ledger::completeTransfer();

    $expected = array(
      1001 => array(Ledger::$_STATUS['completed'], 11),
      1002 => array(Ledger::$_STATUS['completed'], 15),
      1004 => array(Ledger::$_STATUS['external'], 11),
      1005 => array(Ledger::$_STATUS['external'], 15),
    );

    foreach ($expected as $invoice_id => $data)
    {
      $status = $data[0];
      $payment_transaction_id = $data[1];

      $invoice->read($invoice_id);

      $this->assertTrue($invoice->isAction('rel_system'), 'action should have rel_system');
      $this->assertEquals($status, $invoice->status, "status should match at invoice $invoice_id");
      $this->assertEquals($payment_transaction_id, $invoice->payment_transaction_id, "payment_transaction_id should match at invoice $invoice_id");
    }

  }

  /**
   * test fundUser invoice interaction
   * - test automatic invoice update for batched transactions with
   *   invoices
   */
  public function testFundUser_invoices_03b()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;
    global $invoice;

    // check to see that fundUser updates the specified invoice
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, null, 1, 99, null, null, null, 1001);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, null, 2, 99, null, null, null, 1002);
    $transaction_ids += Ledger::pendingTransfer($amount, 2, null, null, 1, 99, null, null, null);
    $transaction_ids += Ledger::pendingTransfer($amount, 2, null, null, 2, 99, null, null, null);

    $transaction_ids += Ledger::completeTransfer();

    $expected = array(
      1001 => array(Ledger::$_STATUS['completed'], 11),
      1002 => array(Ledger::$_STATUS['completed'], 11),
      1004 => array(Ledger::$_STATUS['external'], 11),
      1005 => array(Ledger::$_STATUS['external'], 15),
    );

    foreach ($expected as $invoice_id => $data)
    {
      $status = $data[0];
      $payment_transaction_id = $data[1];

      $invoice->read($invoice_id);

      $this->assertTrue($invoice->isAction('rel_system'), 'action should have rel_system');
      $this->assertEquals($status, $invoice->status, "status should match at invoice $invoice_id");
      $this->assertEquals($payment_transaction_id, $invoice->payment_transaction_id, "payment_transaction_id should match at invoice $invoice_id");
    }

  }

  /**
   * test fundUser invoice interaction
   * - test automatic invoice update for batched transactions with
   *   invoices, partically funded
   */
  public function testFundUser_invoices_04a()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;
    global $invoice;

    // check to see that fundUser updates the specified invoice
    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(12.34, 1, null, null, 1, 99, null, null, 't1', 1001);
    $transaction_ids += Ledger::pendingTransfer(23.45, 1, null, null, 1, 98, null, null, 't2', 1002);

    $transaction_ids += Ledger::transfer(12.34 + 23.45, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);

    $transaction_ids += Ledger::completeTransfer();

    $expected = array(
      1001 => array(Ledger::$_STATUS['completed'], null),
      1002 => array(Ledger::$_STATUS['completed'], null),
    );

    foreach ($expected as $invoice_id => $data)
    {
      $status = $data[0];
      $payment_transaction_id = $data[1];

      $invoice->read($invoice_id);

      $this->assertTrue($invoice->isAction('rel_system'), 'action should have rel_system');
      $this->assertEquals($status, $invoice->status, "status should match at invoice $invoice_id");
      $this->assertEquals($payment_transaction_id, $invoice->payment_transaction_id, "payment_transaction_id should match at invoice $invoice_id");
    }

  }

  /**
   * test fundUser invoice interaction
   * - test automatic invoice update for batched transactions with
   *   invoices, partically funded
   */
  public function testFundUser_invoices_04b()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;
    global $invoice;

    // check to see that fundUser updates the specified invoice
    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(12.34, 1, null, null, 1, 99, null, null, 't1', 1001);
    $transaction_ids += Ledger::pendingTransfer(23.45, 1, null, null, 1, 98, null, null, 't2', 1001);
    $transaction_ids += Ledger::pendingTransfer(34.56, 2, null, null, 2, 97, null, null, 't2', 1002);
    $transaction_ids += Ledger::pendingTransfer(45.67, 2, null, null, 2, 97, null, null, 't2', null);

    $transaction_ids += Ledger::transfer(12.34 + 23.45, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);

    $transaction_ids += Ledger::completeTransfer();

    $expected = array(
      1001 => array(Ledger::$_STATUS['completed'], null),
      1002 => array(Ledger::$_STATUS['completed'], 13),
      1004 => array(Ledger::$_STATUS['external'], 13),
    );

    foreach ($expected as $invoice_id => $data)
    {
      $status = $data[0];
      $payment_transaction_id = $data[1];

      $invoice->read($invoice_id);

      $this->assertTrue($invoice->isAction('rel_system'), 'action should have rel_system');
      $this->assertEquals($status, $invoice->status, "status should match at invoice $invoice_id");
      $this->assertEquals($payment_transaction_id, $invoice->payment_transaction_id, "payment_transaction_id should match at invoice $invoice_id");
    }

  }

  /**
   * test fundUser_toAmt
   * - no funds in account
   */
  public function testFundUser_toAmt_01()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // check to see that fundUser_toAmt modifies $amount, and charges
    // the correct amount
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::fundUser_toAmt($amount, 1, true);

    $this->assertFloatEquals(12.34, $amount, '$amount should be updated');
    $this->assertFloatEquals(-12.34, Ledger::balance(null, null, false, Ledger::$_STATUS['external']), 'check funding amount');
  }

  /**
   * test fundUser_toAmt
   * - not enough funds in account
   */
  public function testFundUser_toAmt_02()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // check to see that fundUser_toAmt modifies $amount, and charges
    // the correct amount
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::transfer(10.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::fundUser_toAmt($amount, 1, true);

    $this->assertFloatEquals(2.34, $amount, '$amount should be updated');
    $this->assertFloatEquals(-2.34, Ledger::balance(null, null, false, Ledger::$_STATUS['external']), 'check funding amount');
  }

  /**
   * test fundUser_toAmt
   * - exact amount in account
   */
  public function testFundUser_toAmt_03()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // check to see that fundUser_toAmt modifies $amount, and charges
    // the correct amount
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::fundUser_toAmt($amount, 1, true);

    $this->assertFloatEquals(0, $amount, '$amount should be updated');
    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['external']), 'check funding amount');
  }

  /**
   * test fundUser_toAmt
   * - too much funds in account
   */
  public function testFundUser_toAmt_04()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // check to see that fundUser_toAmt modifies $amount, and charges
    // the correct amount
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::transfer($amount + 0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::fundUser_toAmt($amount, 1, true);

    $this->assertFloatEquals(0, $amount, '$amount should be updated');
    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['external']), 'check funding amount');
    $this->assertFloatEquals(12.35, Ledger::balance(1, null), 'check null balance');
  }

  /**
   * test fundProject
   */
  public function testFundProject()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // directly fund project with enough cash in user account
    $transaction_ids = array();
    $amount = 123.45;

    $transaction_ids += Ledger::addDiscount($amount, 1, null);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::fundProject($amount, 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // directly fund project with htw credits
    $transaction_ids = array();
    $amount = 234.56;

    $transaction_ids += Ledger::addCredits($amount, 1);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::fundProject($amount, 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, 98, Ledger::$_ATTR['default']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // directly fund project with a combination of cash and credits
    $transaction_ids = array();
    $amount = 345.67;

    $transaction_ids += Ledger::addDiscount($amount - 300, 1, null);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(45.67, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(45.67, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::addCredits(300, 1);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(300, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(45.67, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(345.67, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::fundProject($amount, 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(300, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(45.67, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(345.67, Ledger::userBalance(1, 98));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // partially fund project (that has a discount in it already)
    $transaction_ids = array();
    $amount = 456.78;

    $transaction_ids += Ledger::addDiscount($amount - 400, 1, null);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(56.78, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(56.78, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::addCredits(401, 1);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(401, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(56.78, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(457.78, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::fundProject($amount, 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(401, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(55.78, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(456.78, Ledger::userBalance(1, 98));
    $this->assertFloatEquals(1, Ledger::userBalance(1, null));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // fund project through a withdrawal
    $transaction_ids = array();
    $amount = 567.89;

    $transaction_ids += Ledger::addDiscount(100, 1, null);
    $transaction_ids += Ledger::addCredits(200, 1);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(200, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(100, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(300, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::fundProject($amount, 1, 98);
    $this->assertFloatEquals(267.89, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(200, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(100, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(567.89, Ledger::userBalance(1, 98));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test transferProject
   */
  public function testTransferProject()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // project has enough cash
    $transaction_ids = array();
    $amount = 123.45;

    $transaction_ids += Ledger::addDiscount($amount, 1, 99);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $transaction_ids += Ledger::transferProject(2, $amount, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // project has enough credits
    $transaction_ids = array();
    $amount = 234.56;

    $transaction_ids += Ledger::addCredits($amount, 1, 99);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));

    $transaction_ids += Ledger::transferProject(2, $amount, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // project has enough cash + credits
    $transaction_ids = array();
    $amount = 345.67;

    $transaction_ids += Ledger::addDiscount($amount - 300, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(45.67, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(45.67, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $transaction_ids += Ledger::addCredits(300, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(300, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(45.67, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(345.67, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $transaction_ids += Ledger::transferProject(2, $amount, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(345.67, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(345.67, Ledger::userBalance(2, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // project has more than enough cash + credits
    $transaction_ids = array();
    $amount = 456.78;

    $transaction_ids += Ledger::addDiscount($amount - 400, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(56.78, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(56.78, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $transaction_ids += Ledger::addCredits(401, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(401, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(56.78, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(457.78, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $transaction_ids += Ledger::transferProject(2, $amount, 1, 99);
    $this->assertFloatEquals(1, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(456.78, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(456.78, Ledger::userBalance(2, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // project needs to be funded from user payment method
    $transaction_ids = array();
    $amount = 567.89;

    $transaction_ids += Ledger::addDiscount(100, 1, 99);
    $transaction_ids += Ledger::addCredits(200, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(200, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(100, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(300, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $transaction_ids += Ledger::transferProject(2, $amount, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(567.89, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(567.89, Ledger::userBalance(2, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // project needs to be funded from user credits and payment method
    $transaction_ids = array();
    $amount = 135.79;

    $transaction_ids += Ledger::addCredits(50, 1, null);
    $transaction_ids += Ledger::addCredits(60, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(50, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(50, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(60, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(60, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $transaction_ids += Ledger::transferProject(2, $amount, 1, 99);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(135.79, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(135.79, Ledger::userBalance(2, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test withdrawProject
   */
  public function testWithdrawProject()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // withdraw full amount
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    $transaction_ids += Ledger::withdrawProject(true, 1, 98);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 98));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // withdraw less than full amount
    $transaction_ids = array();
    $amount = 23.45;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    $transaction_ids += Ledger::withdrawProject($amount - 23, 1, 98);
    $this->assertFloatEquals(0.45, Ledger::userBalance(1, null));
    $this->assertFloatEquals(23, Ledger::userBalance(1, 98));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw more than full amount
    $transaction_ids = array();
    $amount = 34.56;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    $status = Ledger::withdrawProject($amount + 1, 1, 98);
    $this->assertFalse($status, "withdrawing greater than balance should fail");
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw a credit amount
    $transaction_ids = array();
    $amount = 34.56;

    $transaction_ids += Ledger::addCredits($amount, 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    $status = Ledger::withdrawProject($amount, 1, 98);
    $this->assertFalse($status, "withdrawing greater than default balance should fail");
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwcredit']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw a discount amount
    $transaction_ids = array();
    $amount = 45.67;

    $transaction_ids += Ledger::addDiscount($amount, 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    $status = Ledger::withdrawProject($amount, 1, 98);
    $this->assertFalse($status, "withdrawing greater than default balance should fail");
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw a partial credit amount
    $transaction_ids = array();
    $amount = 56.78;

    $transaction_ids += Ledger::transfer($amount - 0.78, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 98);
    $transaction_ids += Ledger::addCredits(0.78, 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    $status = Ledger::withdrawProject($amount, 1, 98);
    $this->assertFalse($status, "withdrawing greater than balance should fail");
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw an amount that belongs to another user
    $transaction_ids = array();
    $amount = 67.89;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 98);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));

    $status = Ledger::withdrawProject($amount, 2, 98);
    $this->assertFalse($status, "withdrawing greater than balance should fail");
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 98));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 98));

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test withdrawUser
   */
  public function testWithdrawUser()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'withdrawal_methods' => __CLASS__ . '/withdrawal_methods',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // withdraw full amount
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::withdrawUser(true, 1);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::balance(null, null, false, Ledger::$_STATUS['external']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // withdraw less than full amount
    $transaction_ids = array();
    $amount = 23.45;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $transaction_ids += Ledger::withdrawUser($amount - 23, 1);
    $this->assertFloatEquals(23, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0.45, Ledger::balance(null, null, false, Ledger::$_STATUS['external']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw more than full amount
    $transaction_ids = array();
    $amount = 34.56;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $status = Ledger::withdrawUser($amount + 1, 1);
    $this->assertFalse($status, "withdrawing greater than balance should fail");
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['external']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw a credit amount
    $transaction_ids = array();
    $amount = 34.56;

    $transaction_ids += Ledger::addCredits($amount, 1, null);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $status = Ledger::withdrawUser($amount, 1);
    $this->assertFalse($status, "withdrawing greater than default balance should fail");
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['external']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw a discount amount
    $transaction_ids = array();
    $amount = 45.67;

    $transaction_ids += Ledger::addDiscount($amount, 1, null);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $status = Ledger::withdrawUser($amount, 1);
    $this->assertFalse($status, "withdrawing greater than default balance should fail");
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['external']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw a partial credit amount
    $transaction_ids = array();
    $amount = 56.78;

    $transaction_ids += Ledger::transfer($amount - 0.78, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(0.78, 1, null);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $status = Ledger::withdrawUser($amount, 1);
    $this->assertFalse($status, "withdrawing greater than balance should fail");
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['external']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // try to withdraw an amount that belongs to another user
    $transaction_ids = array();
    $amount = 67.89;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));

    $status = Ledger::withdrawUser($amount, 2);
    $this->assertFalse($status, "withdrawing greater than balance should fail");
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['external']));

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test proposeTransfer
   *
   * proposeTransfer works almost the same as transfer, so the test is
   * almost the same.
   */
  public function testProposeTransfer()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

     // transfer an amount from system to user 1, project 99
    $amount = 123.45;
    $tx_id = Ledger::proposeTransfer($amount, null, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);

    // verify that the transaction id was set properly and that the
    // proper amounts were debitted and creditted

    $row = $this->CI->db->where('id', $tx_id)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertFloatEquals(Ledger::$_STATUS['proposed'], $row->status, "status should be proposed");
    $this->assertFloatEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(null, $row->user_id, "user id should match");
    $this->assertEquals(null, $row->project_id, "project id should match");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals($amount, $row->debit, "debit $amount");
    $this->assertFloatEquals(0, $row->credit, "credit 0");

    // can assume that the next row is the second half of the transaction
    $row = $this->CI->db->where('id', $tx_id + 1)->where('transaction_id', $tx_id)->get('ledger')->row();
    $this->assertEquals(Ledger::$_STATUS['proposed'], $row->status, "status should be proposed");
    $this->assertEquals(Ledger::$_TYPE['default'], $row->type, "type should be default");
    $this->assertEquals(1, $row->user_id, "user id should match");
    $this->assertEquals(99, $row->project_id, "project id should match");
    $this->assertEquals(Ledger::$_CURRENCY_DEFAULT, $row->currency, "currency should be default currency");
    $this->assertFloatEquals(0, $row->debit, "debit 0");
    $this->assertFloatEquals($amount, $row->credit, "credit $amount");
  }

  /**
   * test propose transfer with parent ids
   */
  public function testProposeTransferParentIds()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;

     // transfer an amount from system to user 1, project 99
    $amount = 1.23;

    $tx_id = Ledger::proposeTransfer(1.00, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, 'note default', 1001, true);
    $tx_id = current($tx_id);

    $parent_id = $tx_id;

    $tx_id = Ledger::proposeTransfer(0.23, 1, 99, Ledger::$_TYPE['taxes'], null, null, Ledger::$_TYPE['default'], null, 'note taxes', 1001, $parent_id);
    $tx_id = current($tx_id);

    // check parent id only
    for ($i = $parent_id; $i <= $tx_id + 1; $i++)
    {
      $ledger->read($i);

      $this->assertEquals($i, $ledger->id, "read properly");
      $this->assertEquals($parent_id, $ledger->parent_id, "parent id should match");
    }

    // search for matching transaction ids
    $transaction_rows = Ledger::listTransactions(false, false, false, false, false, false, false, $parent_id);
    $this->assertEquals(4, count($transaction_rows));

    $elements = array();
    foreach ($transaction_rows as $row)
    {
      $elements[$row->id] = $row->id;
    }

    asort($elements);
    for ($i = $parent_id; $i <= $tx_id + 1; $i++)
    {
      $this->assertTrue(isset($elements[$i]), "row $i should exist");
    }

  }

  /**
   * test markTransferCompleted (single transaction)
   */
  public function testMarkTransferCompleted_single()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // mark a transaction id that doesn't exist
    $transaction_ids = Ledger::markTransferCompleted(3);
    $this->assertFalse($transaction_ids, "marking a non-existent transaction");

    // propose a transfer and mark the transfer by transaction id
    $amount = 123.45;
    $tx_id = Ledger::proposeTransfer($amount, null, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);

    $this->assertFloatEquals(0, Ledger::userBalance(1), "should be 0 balance");
    $this->assertFloatEquals($amount * -1, Ledger::balance(null, null, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals($amount, Ledger::balance(1, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");

    // mark the last transaction id
    $transaction_ids = Ledger::markTransferCompleted($tx_id);
    $this->assertFloatEquals(0, Ledger::userBalance(1), "should be 0 balance");

    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");

    $this->assertFloatEquals(0, Ledger::balance(null, null, false, false), "overall balance should match");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, false, false), "overall balance should match");

    $this->assertFloatEquals(0, Ledger::balance(false, null, false, false), "overall balance should match (even across users)");
    $this->assertFloatEquals(0, Ledger::balance(false, 99, false, false), "overall balance should match (even across users)");
  }

  /**
   * test markTransferCompleted (multiple transactions)
   */
  public function testMarkTransferCompleted_multiple()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // propose transfers and mark by transaction ids
    $tx_ids = array();

    $amount = 12.34;
    $tx_id = Ledger::proposeTransfer($amount, null, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_ids += $tx_id;

    $amount = 23.45;
    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_ids += $tx_id;

    // mark the last transaction id
    $transaction_ids = Ledger::markTransferCompleted($tx_ids);
    $this->assertFloatEquals(0, Ledger::userBalance(1), "should be 0 balance");

    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");

    $this->assertFloatEquals(0, Ledger::balance(null, null, false, false), "overall balance should match");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, false, false), "overall balance should match");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, false, false), "overall balance should match");

    $this->assertFloatEquals(0, Ledger::balance(false, null, false, false), "overall balance should match (even across users)");
    $this->assertFloatEquals(0, Ledger::balance(false, 99, false, false), "overall balance should match (even across users)");
  }

  /**
   * test rejectTransfer (single)
   */
  public function testRejectTransfer_single()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // reject a transaction id that doesn't exist
    $transaction_ids = Ledger::rejectTransfer(3);
    $this->assertFalse($transaction_ids, "rejecting a non-existent transaction");

    // propose a transfer and reject the transfer by transaction id
    $amount = 123.45;
    $tx_id = Ledger::proposeTransfer($amount, null, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);

    $this->assertFloatEquals(0, Ledger::userBalance(1), "should be 0 balance");
    $this->assertFloatEquals($amount * -1, Ledger::balance(null, null, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals($amount, Ledger::balance(1, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");

    // reject the last transaction id
    $transaction_ids = Ledger::rejectTransfer($tx_id);
    $this->assertFloatEquals(0, Ledger::userBalance(1), "should be 0 balance");

    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");

    $this->assertFloatEquals(0, Ledger::balance(null, null, false, false), "overall balance should match");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, false, false), "overall balance should match");

    $this->assertFloatEquals(0, Ledger::balance(false, null, false, false), "overall balance should match (even across users)");
    $this->assertFloatEquals(0, Ledger::balance(false, 99, false, false), "overall balance should match (even across users)");
  }

  /**
   * test rejectTransfer (multiple)
   */
  public function testRejectTransfer_multiple()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // reject a transaction id that doesn't exist
    $transaction_ids = Ledger::rejectTransfer(3);
    $this->assertFalse($transaction_ids, "rejecting a non-existent transaction");

    // propose a transfer and reject the transfer by transaction id
    $tx_ids = array();

    $amount = 12.34;
    $tx_id = Ledger::proposeTransfer($amount, null, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_ids += $tx_id;

    $amount = 23.45;
    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_ids += $tx_id;

    $this->assertFloatEquals(0, Ledger::userBalance(1), "should be 0 balance");
    $this->assertFloatEquals(12.34 * -1, Ledger::balance(null, null, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals(12.34 - 23.45, Ledger::balance(1, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals(23.45, Ledger::balance(2, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");

    // reject the last transaction id
    $transaction_ids = Ledger::rejectTransfer($tx_ids);
    $this->assertFloatEquals(0, Ledger::userBalance(1), "should be 0 balance");

    $this->assertFloatEquals(0, Ledger::balance(null, null, false, Ledger::$_STATUS['proposed']), "proposed balance should match");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, false, Ledger::$_STATUS['proposed']), "proposed balance should match");

    $this->assertFloatEquals(0, Ledger::balance(null, null, false, false), "overall balance should match");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, false, false), "overall balance should match");

    $this->assertFloatEquals(0, Ledger::balance(false, null, false, false), "overall balance should match (even across users)");
    $this->assertFloatEquals(0, Ledger::balance(false, 99, false, false), "overall balance should match (even across users)");
  }

  /**
   * test acceptTransfer
   *
   * test type 1 proposed transfers only; don't autofund
   */
  public function testAcceptTransfer_type1a()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // fail on a transaction id that doesn't exist
    $transaction_ids = Ledger::acceptTransfer(3);
    $this->assertFalse($transaction_ids, "failing on a non-existent transaction");

    // accept transfer, don't use credits, don't autofund
    $transaction_ids = array();
    $amount = 123.45;

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // cover transaction with default
    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with credits
    $transaction_ids = array();
    $amount = 234.56;

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addCredits($amount, 1, null);

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // succeed when allowed to use credits
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with discount
    $transaction_ids = array();
    $amount = 345.67;

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addDiscount($amount, 1, null);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with a combination of credits and discounts
    $transaction_ids = array();
    $amount = 456.78;

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addCredits($amount - 400, 1, null);
    $transaction_ids += Ledger::addDiscount(400, 1, null);

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // succeed when allowed to use credits
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(56.78, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(400, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with cash, credits, and discounts
    $transaction_ids = array();
    $amount = 567.89;

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::transfer(500, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(60, 1, null);
    $transaction_ids += Ledger::addDiscount(7.89, 1, null);

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // succeed when allowed to use credits
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(60, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(7.89, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with cash, credits, and discounts (overfunded)
    $transaction_ids = array();
    $amount = 678.90;

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::transfer(600 + 1, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(70, 1, null);
    $transaction_ids += Ledger::addDiscount(8.90, 1, null);

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // succeed when allowed to use credits
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, false);
    $this->assertFloatEquals(1, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(70, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(8.90, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test acceptTransfer
   *
   * test type 1 proposed transfers only; autofund
   */
  public function testAcceptTransfer_type1b()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // fail on a transaction id that doesn't exist
    $transaction_ids = Ledger::acceptTransfer(3);
    $this->assertFalse($transaction_ids, "failing on a non-existent transaction");

    // accept transfer, don't use credits, autofund
    $transaction_ids = array();
    $amount = 123.45;

    $tx_id = Ledger::proposeTransfer($amount + 1, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    // cover transaction with default
    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null), "autofund moves things into pending; completed balance unaffected");
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['default']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['default']), "no proposed balance");
    $this->assertFloatEquals(-$amount - 1, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending debit from default account");
    $this->assertFloatEquals($amount + 1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending credit into project account");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with credits, autofund
    $transaction_ids = array();
    $amount = 234.56;

    $tx_id = Ledger::proposeTransfer($amount + 1, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addCredits($amount, 1, null);

    // credits are never pending
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, true);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']), "autofund moves things into pending; completed balance unaffected");
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwcredit']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwcredit']), "no proposed balance");
    $this->assertFloatEquals(-$amount - 1, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending debit from default account");
    $this->assertFloatEquals($amount + 1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending credit into project account");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwcredit']), "htwcredits are never pending");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwcredit']), "htwcredits are never pending");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // discounts are never pending
    $transaction_ids = array();
    $amount = 345.67;

    $tx_id = Ledger::proposeTransfer($amount + 1, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addDiscount($amount, 1, null);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']), "autofund moves things into pending; completed balance unaffected");
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwdiscount']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwdiscount']), "no proposed balance");
    $this->assertFloatEquals(-$amount - 1, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending debit from default account");
    $this->assertFloatEquals($amount + 1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending credit into project account");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwdiscount']), "htwdiscounts are never pending");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwdiscount']), "htwdiscounts are never pending");

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test acceptTransfer
   *
   * test type 2 proposed transfers only; don't autofund
   */
  public function testAcceptTransfer_type2a()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // accept transfer, don't use credits, don't autofund
    $transaction_ids = array();
    $amount = 12.34;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // cover transaction with default
    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // accept transfer, don't use credits, don't autofund
    $transaction_ids = array();
    $amount = 23.45;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, null);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // cover transaction with default
    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with credits
    $transaction_ids = array();
    $amount = 34.56;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addCredits($amount, 1, 99);

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // succeed when allowed to use credits
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with discount
    $transaction_ids = array();
    $amount = 45.67;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addDiscount($amount, 1, 99);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with cash, credits, and discounts
    $transaction_ids = array();
    $amount = 56.78;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::transfer(50, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(6, 1, null);
    $transaction_ids += Ledger::addDiscount(0.78, 1, null);

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // succeed when allowed to use credits
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, false);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with cash, credits, and discounts (overfunded)
    $transaction_ids = array();
    $amount = 67.89;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::transfer(60 + 1, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(7, 1, null);
    $transaction_ids += Ledger::addDiscount(0.89, 1, null);

    // fail on transaction without enough funding
    $status = Ledger::acceptTransfer($tx_id, false, false);
    $this->assertFalse($status, "not enough funds to cover proposed transfers");

    // succeed when allowed to use credits
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, false);
    $this->assertFloatEquals(1, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test acceptTransfer
   *
   * test type 2 proposed transfers only; autofund
   */
  public function testAcceptTransfer_type2b()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // fail on a transaction id that doesn't exist
    $transaction_ids = Ledger::acceptTransfer(3);
    $this->assertFalse($transaction_ids, "failing on a non-existent transaction");

    // accept transfer, don't use credits, autofund
    $transaction_ids = array();
    $amount = 123.45;

    $tx_id = Ledger::proposeTransfer($amount + 1, 1, 99, Ledger::$_TYPE['default'], 2, null);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    // cover transaction with default
    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null), "autofund moves things into pending; completed balance unaffected");
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['default']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['default']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "default account not pending");
    $this->assertFloatEquals(-$amount - 1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending debit from project account");
    $this->assertFloatEquals(0, Ledger::userBalance(2, null), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['default']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['default']), "no proposed balance");
    $this->assertFloatEquals($amount + 1, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending credit into default account");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "project account not pending");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // cover transaction with credits, autofund
    $transaction_ids = array();
    $amount = 234.56;

    $tx_id = Ledger::proposeTransfer($amount + 1, 1, 99, Ledger::$_TYPE['default'], 2, null);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addCredits($amount, 1, null);

    // credits are never pending
    $transaction_ids += Ledger::acceptTransfer($tx_id, true, true);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']), "autofund moves things into pending; completed balance unaffected");
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwcredit']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwcredit']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending debit from default account");
    $this->assertFloatEquals(-$amount - 1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending debit from project account");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwcredit']), "htwcredits are never pending");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwcredit']), "htwcredits are never pending");
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwcredit']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwcredit']), "no proposed balance");
    $this->assertFloatEquals($amount + 1, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending credit into default account");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "project account not pending");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwcredit']), "htwcredits are never pending");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwcredit']), "htwcredits are never pending");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // discounts are never pending
    $transaction_ids = array();
    $amount = 345.67;

    $tx_id = Ledger::proposeTransfer($amount + 1, 1, 99, Ledger::$_TYPE['default'], 2, null);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;

    $transaction_ids += Ledger::addDiscount($amount, 1, null);
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']), "autofund moves things into pending; completed balance unaffected");
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwdiscount']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwdiscount']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending debit from default account");
    $this->assertFloatEquals(-$amount - 1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending debit from project account");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwdiscount']), "htwdiscounts are never pending");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwdiscount']), "htwdiscounts are never pending");
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']), "currently no completed balance");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwdiscount']), "no proposed balance");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['htwdiscount']), "no proposed balance");
    $this->assertFloatEquals($amount + 1, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "pending credit into default account");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']), "project account not pending");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwdiscount']), "htwdiscounts are never pending");
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['htwdiscount']), "htwdiscounts are never pending");

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test pendingTransfer
   *
   * Since pendingTransfer calls acceptTransfer, it should be ok to only
   * do one test of each type.
   */
  public function testPendingTransfer()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;

    // type 1 transfer; don't use credits; transaction pending
    // - don't autofund
    $transaction_ids = array();
    $amount = 12.34;

    $status = Ledger::pendingTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, null, null, null, false, false);

    $this->assertFalse($status, "transaction should fail");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    Ledger::reverseTransactionIds($transaction_ids);

    // type 1 transfer; don't use credits; transaction pending
    // - autofund
    $transaction_ids = array();
    $amount = 23.45;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, null, null, null, false, true);

    $this->assertEquals(1, count($transaction_ids), "transaction should be pending");
    $this->assertFloatEquals($amount * -1, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals($amount, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $transaction_keys = array_keys($transaction_ids);
    $ledger->readTransaction($transaction_keys[0]);
    $this->assertEquals(2, $ledger->payment_method_id, "payment method is set");

    Ledger::reverseTransactionIds($transaction_ids);

    // type 2 transfer; use credits; transaction pending
    // - don't autofund
    $transaction_ids = array();
    $amount = 34.56;

    $transaction_ids += Ledger::transfer(30, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, 99);
    $status = Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, false);

    $this->assertFalse($status, "transaction should fail");
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    Ledger::reverseTransactionIds($transaction_ids);

    // type 2 transfer; use credits; transaction pending
    // - autofund
    $transaction_ids = array();
    $amount = 45.67;

    $transaction_ids += Ledger::transfer(40, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, 99);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, true);

    $this->assertEquals(2, count($transaction_ids), "transaction should be pending");
    $this->assertFloatEquals($amount * -1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals($amount, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $transaction_keys = array_keys($transaction_ids);
    $ledger->readTransaction($transaction_keys[1]);
    $this->assertEquals(2, $ledger->payment_method_id, "payment method is set");

    Ledger::reverseTransactionIds($transaction_ids);

    // type 1 transfer; use credits; transaction amount covered
    // - don't autofund
    $transaction_ids = array();
    $amount = 56.78;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, null, null, null, true, false);

    $this->assertEquals(4, count($transaction_ids), "transaction should be completed");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals($amount, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    Ledger::reverseTransactionIds($transaction_ids);

    // type 2 transfer; use credits, discount, default
    // - autofund
    $transaction_ids = array();
    $amount = 67.89;

    $transaction_ids += Ledger::transfer(60, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::transfer(7, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, null);
    $transaction_ids += Ledger::transfer(0.89, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, true);

    $this->assertEquals(11, count($transaction_ids), "transaction should be completed");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals($amount, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    Ledger::reverseTransactionIds($transaction_ids);
  }

  /**
   * test completeTransfer
   *
   * test type 1 transfers only
   */
  public function testCompleteTransfer_type1()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // propose and accept a transfer, autofunded
    $transaction_ids = array();
    $amount = 12.34;

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::completeTransfer(1, false, false);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount * -1, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // completeTransfer for two proposeTransfer's
    $transaction_ids = array();
    $amount = 23.45;

    $tx_id = Ledger::proposeTransfer(23, 1, null, Ledger::$_TYPE['default'], 1, 98);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $tx_id = Ledger::proposeTransfer(0.45, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::completeTransfer(1, false, false);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 98, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(23, Ledger::userBalance(1, 98));
    $this->assertFloatEquals(0.45, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount * -1, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // completeTransfer with existing balance, credits, and discount
    // (don't use credits)
    $transaction_ids = array();
    $amount = 34.56;

    $transaction_ids += Ledger::transfer(30, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(4, 1, null);
    $transaction_ids += Ledger::addDiscount(0.50, 1, null);

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::completeTransfer(1, false, false);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(4, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(4, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(-4.06, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // completeTransfer with existing balance, credits, and discount
    // (use credits)
    $transaction_ids = array();
    $amount = 45.67;

    $transaction_ids += Ledger::transfer(40, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(5, 1, null);
    $transaction_ids += Ledger::addDiscount(0.60, 1, null);

    $tx_id = Ledger::proposeTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::completeTransfer(1, false, true);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(5, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(-0.07, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // completeTransfer with existing balance, credits, and discount;
    // use credits with multiple projects
    $transaction_ids = array();
    $amount = 56.78;

    $tx_id = Ledger::proposeTransfer(($amount / 2) - 1, 1, null, Ledger::$_TYPE['default'], 1, 98);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $tx_id = Ledger::proposeTransfer(($amount / 2) + 1, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::transfer(50, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(6, 1, null);
    $transaction_ids += Ledger::addDiscount(0.70, 1, null);

    $transaction_ids += Ledger::completeTransfer(1, false, true);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 98, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(6, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(($amount / 2) - 1, Ledger::userBalance(1, 98));
    $this->assertFloatEquals(($amount / 2) + 1, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(-0.08, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test completeTransfer
   *
   * test type 2 transfers only
   */
  public function testCompleteTransfer_type2()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // propose and accept a transfer, autofunded
    $transaction_ids = array();
    $amount = 12.34;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::completeTransfer(1, false, false);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals($amount * -1, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // propose and accept a transfer, autofunded; discount and default;
    // credits provided, but not used
    $transaction_ids = array();
    $amount = 23.45;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::transfer(20, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(3, 1, null);
    $transaction_ids += Ledger::addDiscount(0.40, 1, null);

    $transaction_ids += Ledger::completeTransfer(1, false, false);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(3, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(3, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(-3.05, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // propose and accept a transfer, autofunded; discount and default;
    // credits provided and used
    $transaction_ids = array();
    $amount = 34.56;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::transfer(30, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(4, 1, null);
    $transaction_ids += Ledger::addDiscount(0.50, 1, null);

    $transaction_ids += Ledger::completeTransfer(1, false, true);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(-0.06, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // propose and accept a transfer, autofunded; credits, discounts,
    // and defaults over both project and default accounts
    $transaction_ids = array();
    $amount = 45.67;

    $tx_id = Ledger::proposeTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::transfer(30, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(4, 1, null);
    $transaction_ids += Ledger::addDiscount(0.50, 1, null);

    $transaction_ids += Ledger::transfer(10, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);
    $transaction_ids += Ledger::addCredits(1, 1, 99);
    $transaction_ids += Ledger::addDiscount(0.10, 1, 99);

    $transaction_ids += Ledger::completeTransfer(1, false, true);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(-0.07, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // propose and accept a transfer, autofunded; use credits, discount,
    // and default; over multiple projects
    $transaction_ids = array();
    $amount = 56.78;

    $tx_id = Ledger::proposeTransfer(56, 1, 98, Ledger::$_TYPE['default'], 2, 98);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $tx_id = Ledger::proposeTransfer(0.78, 1, 99, Ledger::$_TYPE['default'], 3, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::transfer(50, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(6, 1, null);
    $transaction_ids += Ledger::addDiscount(0.70, 1, null);

    $transaction_ids += Ledger::completeTransfer(1, false, true);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 98, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 98));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 98, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(56, Ledger::userBalance(2, 98));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(0, Ledger::balance(3, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(3, 98, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(3, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(3, null));
    $this->assertFloatEquals(0, Ledger::userBalance(3, 98));
    $this->assertFloatEquals(0.78, Ledger::userBalance(3, 99));
    $this->assertFloatEquals(-0.08, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test completeTransfer
   *
   * test type 3 transfers only
   */
  public function testCompleteTransfer_type3()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // transfer out of a project (enough funds)
    $transaction_ids = array();
    $amount = 1.23;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 1, null, null, null, null, null, null, true, true);

    $this->assertFalse(Ledger::completeTransfer(false, false, true), "no transactions pending");

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // transfer out of a project (not enough funds)
    $transaction_ids = array();
    $amount = 2.34;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 1, null, null, null, null, null, null, true, true);
    $transaction_ids += Ledger::transfer($amount - 1, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    $this->assertFalse(Ledger::completeTransfer(false, false, true), "no transactions pending");

    $this->assertFloatEquals($amount, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals($amount * -1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount - 1, Ledger::userBalance(1, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // transfer out of project (not enough funds initially)
    $transaction_ids = array();
    $amount = 3.45;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 1, null, null, null, null, null, null, true, true);
    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // transfer out of project (not enough funds initially, too much at the end)
    $transaction_ids = array();
    $amount = 4.56;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 1, null, null, null, null, null, null, true, true);
    $transaction_ids += Ledger::transfer($amount + 1, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals(1, Ledger::userBalance(1, 99));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // transfer only default funds out of a project (default + credit = amount)
    $transaction_ids = array();
    $amount = 5.67;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 1, null, null, null, null, null, null, true, true);

    $transaction_ids += Ledger::transfer(5, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, 99);
    $transaction_ids += Ledger::transfer($amount - 5, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    $this->assertFalse(Ledger::completeTransfer(false, false, true), "no transactions pending");

    $this->assertFloatEquals($amount, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals($amount * -1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, 99));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(5, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0.67, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // transfer only default funds out of a project
    $transaction_ids = array();
    $amount = 6.78;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 1, null, null, null, null, null, null, true, true);

    $transaction_ids += Ledger::transfer(0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, 99);
    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0.01, Ledger::userBalance(1, 99));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals($amount, Ledger::userBalance(1, null, null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0.01, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['default']));

    Ledger::reverseTransactionIds($transaction_ids, true);

    // two step queued transfer: type 3 transfers always happen last
    // - type 3 queued up last
    $transaction_ids = array();
    $amount = 7.89;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, true);
    $transaction_ids += Ledger::pendingTransfer($amount, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, null, null, true, true);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $this->assertFloatEquals($amount * -1, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals($amount, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // two step queued transfer: type 3 transfers always happen last
    // - type 3 queued up first
    $transaction_ids = array();
    $amount = 8.90;

    $transaction_ids += Ledger::pendingTransfer($amount, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, null, null, true, true);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, true);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));

    $this->assertFloatEquals($amount * -1, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals($amount, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);

    // two step queued transfer: type 3 transfers always happen last
    // - existing funds
    $transaction_ids = array();
    $amount = 9.11;

    $transaction_ids += Ledger::transfer(0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 2, 99);
    $transaction_ids += Ledger::transfer(0.10, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 2, 99);

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, true, true);
    $transaction_ids += Ledger::pendingTransfer($amount, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, null, true, true);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals($amount, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0.11, Ledger::userBalance(2, 99));

    $this->assertFloatEquals(0.01, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0.10, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals($amount * -1, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals($amount, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test pendingTransfer and completeTransfer
   *
   * Call completeTransfer after pendingTransfer.
   */
  public function testPendingTransferComplete()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // type 2 transfer; use credits, discount, default
    // - autofund
    $transaction_ids = array();
    $amount = 12.34;

    $transaction_ids += Ledger::transfer(10, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::transfer(2, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, null);
    $transaction_ids += Ledger::transfer(0.30, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, true, true);

    $this->assertEquals(4, count($transaction_ids), "transaction should be pending");

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals($amount, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(-0.04, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids);
  }

  /**
   * test force_pending parameter on pendingTransfer
   */
  public function testPendingTransferForcePending()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // type 2 transfer; use credits, discount, default
    // - autofund; force pending
    $transaction_ids = array();
    $amount = 1.23;

    $transaction_ids += Ledger::transfer(1.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::transfer(0.20, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, null);
    $transaction_ids += Ledger::transfer(0.03, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, true, true);

    $this->assertEquals(4, count($transaction_ids), "transaction should be pending");

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals($amount, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(0, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids);

    // type 1, 2, and 3 transfers
    // - autofund; force pending
    $transaction_ids = array();
    $amount = 2.34;

    $transaction_ids += Ledger::transfer(2.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::transfer(0.30, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, 99);
    $transaction_ids += Ledger::transfer(0.04, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);

    $transaction_ids += Ledger::pendingTransfer(1.00, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, null, null, null, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(0.20, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(0.03, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, null, null, true, true, true);

    //$this->assertEquals(6, count($transaction_ids), "transaction should be pending");

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(1.04, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0.03, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(1.10, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0.17, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(0, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");

    Ledger::reverseTransactionIds($transaction_ids);
  }

  /**
   * test failure of completeTransfer
   *
   * Test what happens when completeTransfer fails on a payment method.
   */
  public function testCompleteTransferFailPayment_1()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // call pendingTransfer to initialize pending transfers
    // - before calling completeTransfer, delete payment method id for
    //   user 3
    // - check that the payments for user 3 don't go through
    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(1, 3, 99, Ledger::$_TYPE['default'], 1, 99, null, null, null, null, null, true, true);
    $transaction_ids += Ledger::pendingTransfer(20, 2, 99, Ledger::$_TYPE['default'], 1, 99, null, null, null, null, null, true, true);
    $transaction_ids += Ledger::pendingTransfer(300, 1, 99, Ledger::$_TYPE['default'], 3, 99, null, null, null, null, null, true, true);

    // force a failure on payment method 5
    $this->CI->db->where('id', 5)->delete('payment_methods');

    $transaction_ids += Ledger::completeTransfer();

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(3, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(1, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(-1, Ledger::balance(3, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(3, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(20, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(300, Ledger::balance(3, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(300, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(20, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(3, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test failure of completeTransfer
   *
   * Test what happens when completeTransfer fails on a payment method.
   * Include credits and discounts.
   */
  public function testCompleteTransferFailPayment_2()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // call pendingTransfer to initialize pending transfers
    // - total transfer of 100 from two payment methods
    // - add credits and discounts to see if they are used properly
    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(40, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, 1);
    $transaction_ids += Ledger::pendingTransfer(60, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, 2);

    $transaction_ids += Ledger::transfer(1.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::transfer(0.10, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, null);
    $transaction_ids += Ledger::transfer(0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);

    $transaction_ids += Ledger::transfer(2.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, 99);
    $transaction_ids += Ledger::transfer(0.20, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, 99);
    $transaction_ids += Ledger::transfer(0.02, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    // force a failure on payment method 1
    $this->CI->db->where('id', 1)->delete('payment_methods');

    $transaction_ids += Ledger::completeTransfer();

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(-40, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(40, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(60, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(56.67, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test failure of completeTransfer
   *
   * Test what happens when completeTransfer fails on a payment method.
   * Include credits and discounts.  Variant of test 2 with failure on
   * the primary payment method.
   */
  public function testCompleteTransferFailPayment_3()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // call pendingTransfer to initialize pending transfers
    // - total transfer of 100 from two payment methods
    // - add credits and discounts to see if they are used properly
    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(40, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, 1);
    $transaction_ids += Ledger::pendingTransfer(60, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, 2);

    $transaction_ids += Ledger::transfer(1.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::transfer(0.10, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, null);
    $transaction_ids += Ledger::transfer(0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);

    $transaction_ids += Ledger::transfer(2.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, 99);
    $transaction_ids += Ledger::transfer(0.20, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, 99);
    $transaction_ids += Ledger::transfer(0.02, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    // force a failure on payment method 2
    $this->CI->db->where('id', 2)->delete('payment_methods');

    $transaction_ids += Ledger::completeTransfer();

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(-60, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(60, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(40, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(36.67, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test failure of completeTransfer
   *
   * Test what happens when completeTransfer fails on a payment method.
   * Include credits and discounts.  Variant of test 2 with a forced
   * failure on a payment method charge attempt.
   */
  public function testCompleteTransferFailPayment_4()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // call pendingTransfer to initialize pending transfers
    // - total transfer of 100 from two payment methods
    // - add credits and discounts to see if they are used properly
    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(40, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, 1);
    $transaction_ids += Ledger::pendingTransfer(60, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, 2);

    $transaction_ids += Ledger::transfer(1.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::transfer(0.10, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, null);
    $transaction_ids += Ledger::transfer(0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);

    $transaction_ids += Ledger::transfer(2.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, 99);
    $transaction_ids += Ledger::transfer(0.20, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, 99);
    $transaction_ids += Ledger::transfer(0.02, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    // force a failure on payment method 1
    Ledger::chargePaymentMethodForceFail(array(1));

    $transaction_ids += Ledger::completeTransfer();

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(-40, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(40, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(60, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(56.67, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test failure of completeTransfer
   *
   * Variant of test 4 with failure on the primary payment method.
   */
  public function testCompleteTransferFailPayment_5()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // call pendingTransfer to initialize pending transfers
    // - total transfer of 100 from two payment methods
    // - add credits and discounts to see if they are used properly
    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(40, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, 1);
    $transaction_ids += Ledger::pendingTransfer(60, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, null, null, true, 2);

    $transaction_ids += Ledger::transfer(1.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, null);
    $transaction_ids += Ledger::transfer(0.10, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, null);
    $transaction_ids += Ledger::transfer(0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);

    $transaction_ids += Ledger::transfer(2.00, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], 1, 99);
    $transaction_ids += Ledger::transfer(0.20, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], 1, 99);
    $transaction_ids += Ledger::transfer(0.02, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    // force a failure on payment method 2
    Ledger::chargePaymentMethodForceFail(array(2));

    $transaction_ids += Ledger::completeTransfer();

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(-60, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));
    $this->assertFloatEquals(60, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending']));

    $this->assertFloatEquals(1.11, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(2.22, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));
    $this->assertFloatEquals(40, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed']));

    $this->assertFloatEquals(1.00, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));

    $this->assertFloatEquals(2.00, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));

    $this->assertFloatEquals(0.10, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(0.20, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwdiscount']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(40, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer
   *
   * test mixed transfers (1)
   */
  public function testCompleteTransfer_mixed_1()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // propose and accept a transfer, autofunded; credits, discounts,
    // and defaults over both project and default accounts; add a
    // transfer from user to project
    $transaction_ids = array();

    $tx_id = Ledger::proposeTransfer(11.11, 1, 99, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $tx_id = Ledger::proposeTransfer(22.22, 1, null, Ledger::$_TYPE['default'], 1, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $tx_id = Ledger::proposeTransfer(33.33, 2, null, Ledger::$_TYPE['default'], 2, 98);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $tx_id = Ledger::proposeTransfer(44.44, 1, 99, Ledger::$_TYPE['default'], 2, null);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $transaction_ids += Ledger::transfer(10, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    $transaction_ids += Ledger::addCredits(1, 1, null);
    $transaction_ids += Ledger::addDiscount(0.10, 1, null);

    $transaction_ids += Ledger::transfer(20, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);
    $transaction_ids += Ledger::addCredits(2, 1, 99);
    $transaction_ids += Ledger::addDiscount(0.20, 1, 99);

    $transaction_ids += Ledger::completeTransfer(false, false, true);
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 98, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 98, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 98));
    $this->assertFloatEquals(22.22, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::balance(2, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 98, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(2, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 98, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99, null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(44.44, Ledger::userBalance(2, null));
    $this->assertFloatEquals(33.33, Ledger::userBalance(2, 98));
    $this->assertFloatEquals(11.11, Ledger::userBalance(2, 99));

    $this->assertFloatEquals(-77.80, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals(44.47, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
    $this->assertFloatEquals(33.33, Ledger::balance(2, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer
   *
   * test mixed transfers (2)
   */
  public function testCompleteTransfer_mixed_2()
  {
    return; // don't test this case yet (dec. 5, 2011; see #2382)
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // transfer into and out of the same project account
    $transaction_ids = array();

    $tx_id = Ledger::proposeTransfer(12.34, 3, null, Ledger::$_TYPE['default'], 1, 98);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $tx_id = Ledger::proposeTransfer(23.45, 2, 98, Ledger::$_TYPE['default'], 1, 98);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);

    $tx_id = Ledger::proposeTransfer(34.56, 1, 98, Ledger::$_TYPE['default'], 2, 99);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);
/*
    $tx_id = Ledger::proposeTransfer(45.67, 2, 99, Ledger::$_TYPE['default'], 3, null);
    $tx_id = current($tx_id);
    $transaction_ids[] = $tx_id;
    $transaction_ids += Ledger::acceptTransfer($tx_id, false, true);
*/

    Ledger::nullTransaction('completeTransfer begin');
    $transaction_ids += Ledger::completeTransfer(false, false, true);
    $this->assertFloatEquals(0, Ledger::userBalance(1, null));
    $this->assertFloatEquals(12.34 + 23.45 - 34.56, Ledger::userBalance(1, 98));
    $this->assertFloatEquals(0, Ledger::userBalance(1, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(2, null));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 98));
    $this->assertFloatEquals(0, Ledger::userBalance(2, 99));
    $this->assertFloatEquals(0, Ledger::userBalance(3, null));
    $this->assertFloatEquals(0, Ledger::userBalance(3, 98));
    $this->assertFloatEquals(0, Ledger::userBalance(3, 99));
  }

  /**
   * test completeTransfer
   *
   * test type 1 transfers only
   * - check parents
   */
  public function testCompleteTransfer_parent_type1()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;
    $parent = new Ledger;

    // pending transfer, enough funds
    $transaction_ids = array();
    $amount = 1.23;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);

    end($transaction_ids);
    $pending_id = current($transaction_ids) + 2;
    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, Ledger::$_TYPE['taxes'], 1, 99, null, null, 'note taxes', 1001, null, true, true);

    $marker1_id = $pending_id + 2;

    end($transaction_ids);
    $marker2_id = current($transaction_ids) + 2;

    $this->assertFalse(Ledger::completeTransfer(false, false, true), "no transactions pending");

    // check parent
    for ($i = $marker1_id; $i < $marker2_id; $i++)
    {
      $ledger->read($i);
      $this->assertEquals($i, $ledger->id, "make sure we read the right ledger row");

      $parent->read($pending_id);
      $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");

      $type = ($i > ($marker2_id - 4)) ? $parent->type : Ledger::$_TYPE['default'];
      $this->assertEquals($type, $ledger->type);

      if ((!empty($parent->note)) && (!empty($ledger->note)))
      {
        $this->assertEquals($parent->note, $ledger->note);
      }

    }

    Ledger::reverseTransactionIds($transaction_ids, true);

    // pending transfer, existing funds
    $transaction_ids = array();
    $amount = 2.34;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, Ledger::$_TYPE['fees'], 1, 99, null, null, "note fees", 1002, null, true, true);
    end($transaction_ids);
    $pending_id = current($transaction_ids);

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    end($transaction_ids);
    $marker1_id = current($transaction_ids) + 2;

    $transaction_ids += Ledger::completeTransfer(false, false, true);
    end($transaction_ids);
    $marker2_id = current($transaction_ids) + 2;

    // check parent
    for ($i = $marker1_id; $i < $marker2_id; $i++)
    {
      $ledger->read($i);
      $this->assertEquals($i, $ledger->id, "make sure we read the right ledger row");

      $parent->read($pending_id);
      $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");
      $this->assertEquals($parent->type, $ledger->type);

      if ((!empty($parent->note)) && (!empty($ledger->note)))
      {
        $this->assertEquals($parent->note, $ledger->note);
      }

    }

    Ledger::reverseTransactionIds($transaction_ids, true);

    // pending transfer, autofunded
    $transaction_ids = array();
    $amount = 3.45;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, Ledger::$_TYPE['wage'], 1, 99, null, null, "note wage", 1001, null, true, true);
    end($transaction_ids);
    $pending_id = current($transaction_ids);

    $marker1_id = $pending_id + 6;

    $transaction_ids += Ledger::completeTransfer(false, false, true);
    end($transaction_ids);
    $marker2_id = current($transaction_ids) + 2;

    // check parent
    for ($i = $marker1_id; $i < $marker2_id; $i++)
    {
      $ledger->read($i);
      $this->assertEquals($i, $ledger->id, "make sure we read the right ledger row");

      $parent->read($pending_id);
      $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");
      $this->assertEquals($parent->type, $ledger->type);

      if ((!empty($parent->note)) && (!empty($ledger->note)))
      {
        $this->assertEquals($parent->note, $ledger->note);
      }

    }

    Ledger::reverseTransactionIds($transaction_ids, true);

    // pending transfer, multiple
    $transaction_ids = array();
    $amount = 4.56;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, Ledger::$_TYPE['prize'], 1, 99, null, null, "note prize", null, null, true, true);
    end($transaction_ids);
    $pending1_id = current($transaction_ids);

    $transaction_ids += Ledger::pendingTransfer(0.01, 1, null, Ledger::$_TYPE['options'], 1, 99, null, null, "note options", null, null, true, true);
    end($transaction_ids);
    $pending2_id = current($transaction_ids);

    $transaction_ids += Ledger::transfer($amount + 0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, null);
    end($transaction_ids);
    $marker1_id = current($transaction_ids) + 2;

    $transaction_ids += Ledger::completeTransfer(false, false, true);
    end($transaction_ids);
    $marker2_id = current($transaction_ids) + 2;

    // check parent
    for ($i = $marker1_id; $i < $marker2_id; $i++)
    {
      $ledger->read($i);
      $this->assertEquals($i, $ledger->id, "make sure we read the right ledger row");

      $pending_id =  (($ledger->debit == $amount) || ($ledger->credit == $amount)) ? $pending1_id : $pending2_id;
      $parent->read($pending_id);
      $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");
      $this->assertEquals($parent->type, $ledger->type);

      if ((!empty($parent->note)) && (!empty($ledger->note)))
      {
        $this->assertEquals($parent->note, $ledger->note);
      }

    }

    Ledger::reverseTransactionIds($transaction_ids, true);

    // pending transfer, multiple
    $transaction_ids = array();
    $amount = 5.67;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, "note 1", null, null, true, true);
    end($transaction_ids);
    $pending1_id = current($transaction_ids);

    $transaction_ids += Ledger::pendingTransfer(0.01, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, "note 2", null, null, true, true);
    end($transaction_ids);
    $pending2_id = current($transaction_ids);

    $marker1_id = $pending2_id + 2;

    $transaction_ids += Ledger::completeTransfer(false, false, true);
    end($transaction_ids);
    $marker2_id = current($transaction_ids) + 2;

    // check parent
    for ($i = $marker1_id; $i < $marker2_id; $i++)
    {
      $ledger->read($i);
      $this->assertEquals($i, $ledger->id, "make sure we read the right ledger row");

      if (($ledger->debit == $amount) || ($ledger->credit == $amount))
      {
        $pending_id = $pending1_id;
        $parent->read($pending_id);
        $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");
        $this->assertEquals($parent->type, $ledger->type);

        if ((!empty($parent->note)) && (!empty($ledger->note)))
        {
          $this->assertEquals($parent->note, $ledger->note);
        }

      }
      else if (($ledger->debit == 0.01) || ($ledger->credit == 0.01))
      {
        $pending_id = $pending2_id;
        $parent->read($pending_id);
        $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");
        $this->assertEquals($parent->type, $ledger->type);

        if ((!empty($parent->note)) && (!empty($ledger->note)))
        {
          $this->assertEquals($parent->note, $ledger->note);
        }

      }

    }

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test completeTransfer
   *
   * test type 3 transfers only
   * - check parents
   */
  public function testCompleteTransfer_parent_type3()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    global $ledger;
    $parent = new Ledger;

    // transfer out of a project (enough funds)
    $transaction_ids = array();
    $amount = 1.23;

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);

    end($transaction_ids);
    $pending_id = current($transaction_ids) + 2;
    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['taxes'], 1, null, null, null, 'note on taxes', 1001, null, true, true);

    $marker1_id = $pending_id + 2;

    end($transaction_ids);
    $marker2_id = current($transaction_ids) + 2;

    $this->assertFalse(Ledger::completeTransfer(false, false, true), "no transactions pending");

    // check parent
    for ($i = $marker1_id; $i < $marker2_id; $i++)
    {
      $ledger->read($i);
      $this->assertEquals($i, $ledger->id, "make sure we read the right ledger row");

      $parent->read($pending_id);
      $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");
      $this->assertEquals($parent->type, $ledger->type);

      if ((!empty($parent->note)) && (!empty($ledger->note)))
      {
        $this->assertEquals($parent->note, $ledger->note);
      }

    }

    Ledger::reverseTransactionIds($transaction_ids, true);

    // transfer out of project (not enough funds initially)
    $transaction_ids = array();
    $amount = 2.34;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['wage'], 1, null, null, null, "note", null, null, true, true);
    end($transaction_ids);
    $pending_id = current($transaction_ids);

    $transaction_ids += Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);
    end($transaction_ids);
    $marker1_id = current($transaction_ids) + 2;

    $transaction_ids += Ledger::completeTransfer(false, false, true);
    end($transaction_ids);
    $marker2_id = current($transaction_ids) + 2;

    // check parent
    for ($i = $marker1_id; $i < $marker2_id; $i++)
    {
      $ledger->read($i);
      $this->assertEquals($i, $ledger->id, "make sure we read the right ledger row");

      $parent->read($pending_id);
      $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");
      $this->assertEquals($parent->type, $ledger->type);

      if ((!empty($parent->note)) && (!empty($ledger->note)))
      {
        $this->assertEquals($parent->note, $ledger->note);
      }

    }

    Ledger::reverseTransactionIds($transaction_ids, true);

    // transfer out of project (not enough funds initially; two pending
    // transfers to process)
    $transaction_ids = array();
    $amount = 3.45;

    $transaction_ids += Ledger::pendingTransfer($amount, 1, 99, Ledger::$_TYPE['taxes'], 1, null, null, null, "note taxes", 1001, null, true, true);
    end($transaction_ids);
    $pending1_id = current($transaction_ids);

    $transaction_ids += Ledger::pendingTransfer(0.01, 1, 99, Ledger::$_TYPE['fees'], 1, null, null, null, "note fees", 1002, null, true, true);
    end($transaction_ids);
    $pending2_id = current($transaction_ids);

    $transaction_ids += Ledger::transfer($amount + 0.01, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);
    end($transaction_ids);
    $marker1_id = current($transaction_ids) + 2;

    $transaction_ids += Ledger::completeTransfer(false, false, true);
    end($transaction_ids);
    $marker2_id = current($transaction_ids) + 2;

    // check parent
    for ($i = $marker1_id; $i < $marker2_id; $i++)
    {
      $ledger->read($i);
      $this->assertEquals($i, $ledger->id, "make sure we read the right ledger row");

      $pending_id =  (($ledger->debit == $amount) || ($ledger->credit == $amount)) ? $pending1_id : $pending2_id;
      $parent->read($pending_id);

      $this->assertEquals($pending_id, $ledger->parent_id, "should match parent transaction id");
      $this->assertEquals($parent->type, $ledger->type);

      if ((!empty($parent->note)) && (!empty($ledger->note)))
      {
        $this->assertEquals($parent->note, $ledger->note);
      }

    }

    Ledger::reverseTransactionIds($transaction_ids, true);
  }

  /**
   * test completeTransfer
   *
   * test real transfers (1)
   * - example of escrow funding
   */
  public function testCompleteTransfer_real_1a()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // fund escrow account
    // - queue up request and taxes

    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(1.00, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, 'freelancer fee', null, null, false, true);
    $transaction_ids += Ledger::pendingTransfer(0.20, 1, 99, Ledger::$_TYPE['taxes'], null, null, null, null, 'taxes', null, null, true, true);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals(0.20, Ledger::balance(null, null, Ledger::$_TYPE['taxes'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(1.00, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals(-1.20, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals(1.20, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer
   *
   * test real transfers (1)
   * - example of escrow funding
   */
  public function testCompleteTransfer_real_1b()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // fund escrow account
    // - queue up request and taxes

    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(1.00, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, 'freelancer fee', null, null, false, true);
    $transaction_ids += Ledger::pendingTransfer(0.20, 1, 99, Ledger::$_TYPE['taxes'], null, null, null, null, 'taxes', null, null, true, true);

    $transaction_ids += Ledger::addCredits(0.50, 1, null);
    $transaction_ids += Ledger::addDiscount(0.40, 1, null);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals(0.20, Ledger::balance(null, null, Ledger::$_TYPE['taxes'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0.30, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0.30, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0.40, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(-0.30, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals(0.30, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer
   *
   * test real transfers (1)
   * - example of escrow funding
   */
  public function testCompleteTransfer_real_1c()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // fund escrow account
    // - queue up request and taxes

    $transaction_ids = array();

    $transaction_ids += Ledger::pendingTransfer(1.00, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, 'freelancer escrow', null, null, false, true);
    $transaction_ids += Ledger::pendingTransfer(0.15, 1, 99, Ledger::$_TYPE['taxes'], null, null, null, null, 'taxes', null, null, true, true);
    $transaction_ids += Ledger::pendingTransfer(0.05, 1, 99, Ledger::$_TYPE['fees'], null, null, null, null, 'fees', null, null, true, true);

    $transaction_ids += Ledger::addCredits(0.50, 1, null);
    $transaction_ids += Ledger::addDiscount(0.70, 1, null);

    $transaction_ids += Ledger::completeTransfer(false, false, true);

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals(0.15, Ledger::balance(null, null, Ledger::$_TYPE['taxes'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0.05, Ledger::balance(null, null, Ledger::$_TYPE['fees'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0.30, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0.70, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(0, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer
   *
   * test real transfers (1)
   * - example of escrow funding
   */
  public function testCompleteTransfer_real_1d()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // fund escrow account
    // - queue up request and taxes

    $transaction_ids = array();

    $transaction_ids += Ledger::addCredits(0.50, 1, null);
    $transaction_ids += Ledger::addDiscount(0.70, 1, null);

    // must transfer out of the project before transferring into the project
    $transaction_ids += Ledger::pendingTransfer(0.15, 1, 99, Ledger::$_TYPE['taxes'], null, null, null, null, 'taxes', null, null, true, true);
    $transaction_ids += Ledger::pendingTransfer(0.05, 1, 99, Ledger::$_TYPE['fees'], null, null, null, null, 'fees', null, null, true, true);
    $transaction_ids += Ledger::pendingTransfer(1.00, 1, null, Ledger::$_TYPE['default'], 1, 99, null, null, 'freelancer escrow', null, null, true, true);

    $this->assertFalse(Ledger::completeTransfer(false, false, true), "no pending transactions");

    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['pending'], null, Ledger::$_ATTR['default']));

    $this->assertFloatEquals(0.15, Ledger::balance(null, null, Ledger::$_TYPE['taxes'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0.05, Ledger::balance(null, null, Ledger::$_TYPE['fees'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['default']));
    $this->assertFloatEquals(0.30, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['htwcredit']));
    $this->assertFloatEquals(0.70, Ledger::balance(1, 99, Ledger::$_TYPE['default'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['htwdiscount']));

    $this->assertFloatEquals(0, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals(0, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer
   *
   * test real transfers (01)
   */
  public function testCompleteTransfer_real_01()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger_real_01',
    ));

    Ledger::completeTransfer();

    $this->assertFloatEquals(0, Ledger::balance(1, null));
    $this->assertFloatEquals(90.90, Ledger::balance(2, null));
    $this->assertFloatEquals(11.31, Ledger::balance(null, null)); // 10 + 1.20 + 0.10 + 0.01(2)
  }

  /**
   * test completeTransfer
   *
   * test real transfers (02)
   */
  public function testCompleteTransfer_real_02()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger_real_02',
    ));

    Ledger::completeTransfer();

    $this->assertFloatEquals(0.00, Ledger::balance(1, null));
    $this->assertFloatEquals(5.06, Ledger::balance(1, 99));
    $this->assertFloatEquals(4.50, Ledger::balance(2, null));
    $this->assertFloatEquals(0.00, Ledger::balance(2, 99));
  }

  /**
   * test completeTransfer
   *
   * test real transfers (03)
   */
  public function testCompleteTransfer_real_03()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger_real_03',
    ));

    Ledger::completeTransfer();

    $this->assertFloatEquals( 0.00, Ledger::balance(1, null));
    $this->assertFloatEquals(10.12, Ledger::balance(1, 99));
    $this->assertFloatEquals( 6.30, Ledger::balance(2, null));
    $this->assertFloatEquals( 0.00, Ledger::balance(2, 99));

    // charges to payment method (10.12 + 7.08)
    $this->assertFloatEquals(-17.20, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals( 17.20, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer with the ignoreEscrow bit
   * - existing amounts are less than pending amounts
   */
  public function testCompleteTransferIgnoreEscrow_01()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    $transaction_ids = array();

    // add funds to default and project accounts
    $transaction_ids += Ledger::transfer(2.00, null, null, Ledger::$_TYPE['default'], null, 1, null);
    $transaction_ids += Ledger::transfer(3.00, null, null, Ledger::$_TYPE['default'], null, 1, 99);

    // queued transaction with ignore escrow flag
    $transaction_ids += Ledger::pendingTransfer(10.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1001, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(20.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1002, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(10.00, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, 1003);

    Ledger::completeTransfer();

    $this->assertFloatEquals( 0.00, Ledger::balance(1, null));
    $this->assertFloatEquals( 3.00, Ledger::balance(1, 99));
    $this->assertFloatEquals(10.00, Ledger::balance(2, null));
    $this->assertFloatEquals(20.00, Ledger::balance(2, 99));

    // charges to payment method
    $this->assertFloatEquals(-28, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals( 28, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer with the ignoreEscrow bit
   * - existing default amount is greater than pending amounts
   */
  public function testCompleteTransferIgnoreEscrow_02()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    $transaction_ids = array();

    // add funds to default and project accounts
    $transaction_ids += Ledger::transfer(40.00, null, null, Ledger::$_TYPE['default'], null, 1, null);
    $transaction_ids += Ledger::transfer( 3.00, null, null, Ledger::$_TYPE['default'], null, 1, 99);

    // queued transaction with ignore escrow flag
    $transaction_ids += Ledger::pendingTransfer(10.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1001, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(20.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1002, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(10.00, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, 1003);

    Ledger::completeTransfer();

    $this->assertFloatEquals(10.00, Ledger::balance(1, null));
    $this->assertFloatEquals( 3.00, Ledger::balance(1, 99));
    $this->assertFloatEquals(10.00, Ledger::balance(2, null));
    $this->assertFloatEquals(20.00, Ledger::balance(2, 99));

    // charges to payment method
    $this->assertFloatEquals(  0, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals(  0, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer with the ignoreEscrow bit
   * - existing project amount is greater than pending amounts
   */
  public function testCompleteTransferIgnoreEscrow_03()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    $transaction_ids = array();

    // add funds to default and project accounts
    $transaction_ids += Ledger::transfer( 2.00, null, null, Ledger::$_TYPE['default'], null, 1, null);
    $transaction_ids += Ledger::transfer(35.00, null, null, Ledger::$_TYPE['default'], null, 1, 99);

    // queued transaction with ignore escrow flag
    $transaction_ids += Ledger::pendingTransfer(10.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1001, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(20.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1002, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(10.00, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, 1003);

    Ledger::completeTransfer();

    $this->assertFloatEquals( 0.00, Ledger::balance(1, null));
    $this->assertFloatEquals(35.00, Ledger::balance(1, 99));
    $this->assertFloatEquals(10.00, Ledger::balance(2, null));
    $this->assertFloatEquals(20.00, Ledger::balance(2, 99));

    // charges to payment method
    $this->assertFloatEquals(-28, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals( 28, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer with the ignoreEscrow bit
   * - existing default and project amounts are greater than pending
   *   amounts
   */
  public function testCompleteTransferIgnoreEscrow_04()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    $transaction_ids = array();

    // add funds to default and project accounts
    $transaction_ids += Ledger::transfer(40.00, null, null, Ledger::$_TYPE['default'], null, 1, null);
    $transaction_ids += Ledger::transfer(35.00, null, null, Ledger::$_TYPE['default'], null, 1, 99);

    // queued transaction with ignore escrow flag
    $transaction_ids += Ledger::pendingTransfer(10.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1001, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(20.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1002, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(10.00, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, 1003);

    Ledger::completeTransfer();

    $this->assertFloatEquals(10.00, Ledger::balance(1, null));
    $this->assertFloatEquals(35.00, Ledger::balance(1, 99));
    $this->assertFloatEquals(10.00, Ledger::balance(2, null));
    $this->assertFloatEquals(20.00, Ledger::balance(2, 99));

    // charges to payment method
    $this->assertFloatEquals(  0, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals(  0, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test completeTransfer with the ignoreEscrow bit
   * - existing default and project amounts are equal to pending amounts
   */
  public function testCompleteTransferIgnoreEscrow_05()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'invoices' => __CLASS__ .'/invoices',
      'ledger' => __CLASS__ . '/ledger',
    ));

    $transaction_ids = array();

    // add funds to default and project accounts
    $transaction_ids += Ledger::transfer(30.00, null, null, Ledger::$_TYPE['default'], null, 1, null);
    $transaction_ids += Ledger::transfer(30.00, null, null, Ledger::$_TYPE['default'], null, 1, 99);

    // queued transaction with ignore escrow flag
    $transaction_ids += Ledger::pendingTransfer(10.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1001, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(20.00, 1, 99, Ledger::$_TYPE['default'], 2, 99, null, null, null, 1002, null, true, true, true, true);
    $transaction_ids += Ledger::pendingTransfer(10.00, 2, 99, Ledger::$_TYPE['default'], 2, null, null, null, null, 1003);

    Ledger::completeTransfer();

    $this->assertFloatEquals( 0.00, Ledger::balance(1, null));
    $this->assertFloatEquals(30.00, Ledger::balance(1, 99));
    $this->assertFloatEquals(10.00, Ledger::balance(2, null));
    $this->assertFloatEquals(20.00, Ledger::balance(2, 99));

    // charges to payment method
    $this->assertFloatEquals(  0, Ledger::balance(null, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['external']), "check withdrawal");
    $this->assertFloatEquals(  0, Ledger::balance(1, null, Ledger::$_TYPE['xdebit'], Ledger::$_STATUS['completed'], null, Ledger::$_ATTR['external']), "check withdrawal");
  }

  /**
   * test x_summary, x_balance, x_listTransactionIds, x_listTransactions
   */
  public function test_x_01()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'payment_methods' => __CLASS__ . '/payment_methods',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    Ledger::transfer(1, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 1, 99);
    Ledger::transfer(2, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 2, 99);
    Ledger::transfer(4, 1, 99, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 2, 99);
    Ledger::transfer(8, 2, 99, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], 2, null);

    // check summary
    $this->assertFloatEquals(1, Ledger::x_summary(false, false, 1, 99)->balance, 'transfers into 1, 99');
    $this->assertFloatEquals(3, Ledger::x_summary(null, null, false, false)->balance, 'transfers out of null, null');
    $this->assertFloatEquals(4, Ledger::x_summary(1, 99, false, false)->balance, 'transfers out of 1, 99');
    $this->assertFloatEquals(6, Ledger::x_summary(false, false, 2, 99)->balance, 'transfers into 2, 99');
    $this->assertFloatEquals(8, Ledger::x_summary(2, 99, false, false)->balance, 'transfers out of 2, 99');
    $this->assertFloatEquals(8, Ledger::x_summary(false, false, 2, null)->balance, 'transfers into 2, null');

    $this->assertFloatEquals(1, Ledger::x_summary(null, null, 1, 99)->balance, 'transfers from null, null into 1, 99');
    $this->assertFloatEquals(2, Ledger::x_summary(null, null, 2, 99)->balance, 'transfers from null, null into 2, 99');
    $this->assertFloatEquals(4, Ledger::x_summary(1, 99, 2, 99)->balance, 'transfers from 1, 99 into 2, 99');

    // check balance
    $this->assertFloatEquals(1, Ledger::x_balance(false, false, 1, 99), 'transfers into 1, 99');
    $this->assertFloatEquals(3, Ledger::x_balance(null, null, false, false), 'transfers out of null, null');
    $this->assertFloatEquals(4, Ledger::x_balance(1, 99, false, false), 'transfers out of 1, 99');
    $this->assertFloatEquals(6, Ledger::x_balance(false, false, 2, 99), 'transfers into 2, 99');
    $this->assertFloatEquals(8, Ledger::x_balance(2, 99, false, false), 'transfers out of 2, 99');
    $this->assertFloatEquals(8, Ledger::x_balance(false, false, 2, null), 'transfers into 2, null');

    $this->assertFloatEquals(1, Ledger::x_balance(null, null, 1, 99), 'transfers from null, null into 1, 99');
    $this->assertFloatEquals(2, Ledger::x_balance(null, null, 2, 99), 'transfers from null, null into 2, 99');
    $this->assertFloatEquals(4, Ledger::x_balance(1, 99, 2, 99), 'transfers from 1, 99 into 2, 99');

    // check transaction ids and rows
    $tests = array(
      array(false, false, 1, 99, array(3)),
      array(null, null, false, false, array(3, 5)),
      array(1, 99, false, false, array(7)),
      array(false, false, 2, 99, array(5, 7)),
      array(2, 99, false, false, array(9)),
      array(false, false, 2, null, array(9)),
      array(null, null, 1, 99, array(3)),
      array(null, null, 2, 99, array(5)),
      array(1, 99, 2, 99, array(7)),
    );

    foreach ($tests as $row_num => $row)
    {
      $tx_ids = Ledger::x_listTransactionIds($row[0], $row[1], $row[2], $row[3]);

      $this->assertEquals(count($row[4]), count($tx_ids), "$row_num: array length matches");
      foreach ($row[4] as $key)
      {
        $this->assertEquals($key, $tx_ids[$key], "$row_num: array element $key exists");
      }

      $tx_rows = Ledger::x_listTransactions($row[0], $row[1], $row[2], $row[3]);
      $this->assertEquals(count($row[4]), count($tx_rows), "$row_num: array length matches");
      foreach ($tx_rows as $row_data)
      {
        $this->assertTrue(in_array($row_data->id, $row[4]), "$row_num: array element $key exists");
      }

    }

  }

  /**
   * test pushTransactions (utility function)
   */
  public function testPushTransactions() {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array(
      'users' => __CLASS__ . '/users',
      'projects' => __CLASS__ . '/projects',
      'ledger' => __CLASS__ . '/ledger',
    ));

    // add transaction to stack
    $transaction_id_stack = array();

    $transaction_ids = Ledger::addCredits(1.00, 1);
    $transaction_id_stack += Ledger::pushTransactions($transaction_id_stack, $transaction_ids);

    $array_diff = array_diff($transaction_id_stack, $transaction_ids);

    $this->assertEquals(0, count($array_diff), "no difference in transaction id list");
    $this->assertFloatEquals(1.00, ledger::balance(1), "balance should be credit amount");

    // reverse the stack
    $status = Ledger::pushTransactions($transaction_id_stack, false);

    $this->assertFalse($status, "transaction id list should be empty");
    $this->assertFloatEquals(0, ledger::balance(1), "balance should be 0");

    // add transaction to stack with external funding
    $transaction_id_stack = array();

    $transaction_ids = Ledger::fundUser(2.00, 1);
    $transaction_id_stack += Ledger::pushTransactions($transaction_id_stack, $transaction_ids);

    $array_diff = array_diff($transaction_id_stack, $transaction_ids);

    $this->assertEquals(0, count($array_diff), "no difference in transaction id list");
    $this->assertFloatEquals(2.00, ledger::balance(1), "balance should be credit amount");

    // reverse the stack
    $status = Ledger::pushTransactions($transaction_id_stack, false, true);

    $this->assertFalse($status, "transaction id list should be empty");
    $this->assertFloatEquals(0, ledger::balance(1), "balance should be 0");

    // add transaction to stack with external funding
    $transaction_id_stack = array();

    $transaction_ids = Ledger::fundUser(3.00, 1);
    $transaction_id_stack += Ledger::pushTransactions($transaction_id_stack, $transaction_ids);

    $array_diff = array_diff($transaction_id_stack, $transaction_ids);

    $this->assertEquals(0, count($array_diff), "no difference in transaction id list");
    $this->assertFloatEquals(3.00, ledger::balance(1), "balance should be credit amount");

    // reverse the stack
    $status = Ledger::pushTransactions($transaction_id_stack, false, false);

    $this->assertFalse($status, "transaction id list should be empty");
    $this->assertFloatEquals(3, ledger::balance(1), "balance should be credit amount");
  }

}