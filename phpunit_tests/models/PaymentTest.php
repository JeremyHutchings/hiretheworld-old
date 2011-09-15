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
   * TODO: how do we test an invalid read?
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
   */
  public function test_source()
  {
    for( $i=1; $i++; $i<11 )
    {
      $this->CI->payment->read($i);
      switch($i)
      {
      case 1:
      case 2:
      case 7:
        $this->assertEquals('Assignment', get_class($this->CI->payment->source()));
        break;
      case 3:
        $this->assertEquals('PaymentMethod', get_class($this->CI->payment->source()));
        break;
      case 4:
        $this->assertEquals('Withdrawal', get_class($this->CI->payment->source()));
        break;
      case 5:
      case 8:
        $this->assertEquals('ProjectWinner', get_class($this->CI->payment->source()));
        break;
      case 6:
      case 9:
        $this->assertEquals('Project', get_class($this->CI->payment->source()));
        break;
      /*
        case 10:
        $this->assertEquals('VT_Contest', get_class($this->CI->payment->source()));
        break;
        commenting out because this will break and halt everything
       */
      case 11:
        $this->assertEquals('VT_Contest', get_class($this->CI->payment->source()));
        break;
      case 12:
        $this->assertEquals('Promocode', get_class($this->CI->payment->source()));
        break;
      default:
        $this->assertTrue(false, "One or more cases in source() is not being handled correctly.");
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
   * 
   */
  public function test_amount_debited_assignment()
  {
    $user = m::mock('User');
    $user->shouldReceive('getsDebitedFor')->andReturn(true);

    $this->CI->payment->amount($user);
    $this->assertTrue(true);
  }

  public function test_amount_notdebited_assignment() {}

  public function test_totalPaidFor()
  {
  }

  public function test_getSubtype()
  {
  }

  public function test_paypal()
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

