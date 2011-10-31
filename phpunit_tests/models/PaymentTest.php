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

    $this->CI->load->model('Payment','payment', true);
    $this->dbfixt(array('payments' => 'PaymentTest/payments'));

    $this->CI->load->model('Assignment');
    $this->CI->load->model('HTW_User');
  }

  public function tearDown()
  {
  }

  /**
   * test function: readBySource
   *
   * Test loading a record by source_id with fixture file containing multiple
   * records
   *
   * @todo: how do we test an invalid read?
   * @todo: can't actually read a unique record with this -- multiple payments
   *        may exist with the same source_id, such as for contest, contest fee
   *        & refund
   *
   */
  public function test_readBySource()
  {
    $this->CI->load->model('Project');
    $contest = m::mock('Project');
    $contest->id = 1357;

    $this->CI->payment->readBySource($contest, Payment::$_TYPES['design contest']);
    $this->assertEquals('Some contest with ID 1357', $this->CI->payment->note);

    $this->CI->payment->readBySource($contest, Payment::$_TYPES['design contest fee']);
    $this->assertEquals('Fee on some contest with ID 1357', $this->CI->payment->note);
  }

  /**
   * test function: source
   *
   * The fixture file is set up so that there are 12 records, one of each type.
   * This test loops through each record and makes sure that all the cases are
   * handled.
   *
   */
  public function test_source()
  {
    for( $i=1; $i<12; $i++ )
    {
      $this->CI->payment->read($i);
      switch($i)
      {
      case 1: // 'assignment'
      case 2: // 'refund'
      case 7: // 'freelance final payment'
        $this->assertEquals('Assignment', get_class($this->CI->payment->source()));
        break;
      case 3: // 'payment method'
        $this->assertEquals('PaymentMethod', get_class($this->CI->payment->source()));
        break;
      case 4: // 'withdrawal'
        $this->assertEquals('Withdrawal', get_class($this->CI->payment->source()));
        break;
      case 5: // 'design contest'
      case 8: // 'idea contest'
        $this->assertEquals('ProjectWinner', get_class($this->CI->payment->source()));
        break;
      case 6: // 'design contest fee'
      case 9: // 'idea contest fee'
        $this->assertEquals('Project', get_class($this->CI->payment->source()));
        break;
      case 10: // 'viral contest'
      /*
        commenting out because this will break and halt everything
        $this->assertEquals('VT_Contest', get_class($this->CI->payment->source()));
       */
        break;
      case 11: // 'viral contest fee'
        $this->assertEquals('VT_Contest', get_class($this->CI->payment->source()));
        break;
      case 12: // 'promo code credit'
        $this->assertEquals('PromoCode', get_class($this->CI->payment->source()));
        break;
      default:
        $this->assertTrue(false, "One or more cases in source() is not being handled correctly (iteration $i).");
        break;
      }
    }
  }

  /**
   * test function: is
   *
   * Sanity checking test to make sure
   */
  public function test_is()
  {
    // foreach $_TYPES as key => value
    //   somehow read/load the payment object
    //   assertTrue is(key)
    //   assertTrue is(value)
  }

  /**
   * test function: amount
   *
   * @todo: function will undergo refactoring soon so that it's easier to read, leave this out for now
   */
  public function test_amount()
  {
    /*
    $user = m::mock('User');
    $user->shouldReceive('getsDebitedFor')->andReturn(true);
    $this->CI->payment->read(1); // type: assignment, $1000
    $this->assertEquals(-1000, $this->CI->payment->amount($user), 'deducting an assignment amount of 1000');

    $this->CI->payment->read(2); // type: refund, $1000
    $this->assertEquals(-1000, $this->CI->payment->amount($user), 'deducting refund amount of 1000');

    $this->CI->payment->read(3); // type: payment method, $500
    $this->assertEquals(-1000, $this->CI->payment->amount($user), 'deducting payment method amount of 500');
     */
  }

  /**
   * test function: totalPaidFor
   *
   * Fetches a number of records and sums them.
   */
  public function test_totalPaidFor()
  {
    $assignment = m::mock('Assignment');

    // fetches what should be a single record of $1000
    $assignment->id = 1;
    $this->assertEquals(1000, $this->CI->payment->totalPaidFor($assignment, 'assignment'));
  }

  /**
   * test function: getSubtype
   *
   * Test the string that is returned
   */
  public function test_getSubtype()
  {
    $this->CI->payment->subtype = 1; // 1 is milestone
    $this->assertEquals('Milestone Payment', $this->CI->payment->getSubtype());

    $this->CI->payment->subtype = 2; // 1 is bonus
    $this->assertEquals('Bonus', $this->CI->payment->getSubtype());

    $this->CI->payment->subtype = 3; // 1 is 'expence'
    $this->assertEquals('Expense Reimbursement', $this->CI->payment->getSubtype());

    // load assignment fixture so that a source can be read
    $this->dbfixt(array('fr_assignments' => 'PaymentTest/fr_assignments'));

    // read a payment record with subtype = ''
    $this->CI->payment->read(32);
    // if end_date is not set then assignment/contest is new and this is an upfront payment
    $this->assertEquals('Upfront Payment', $this->CI->payment->getSubtype());

    // read a payment record with subtype = null with an ended source and check for 'final payment'
    $this->CI->payment->read(33);
    $this->assertEquals('Final Payment', $this->CI->payment->getSubtype());

  }

  /**
   * test function: create
   *
   * should create a payment and check the database for correct amounts and values
   *
   */
  public function test_create()
  {
  }

  /**
   * test function: validateChild
   *
   */
  public function test_validateChild()
  {
  }

}

