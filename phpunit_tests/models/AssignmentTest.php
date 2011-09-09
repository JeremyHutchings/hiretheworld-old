<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * NotificationTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 */
class AssignnmentTest extends CIUnit_TestCase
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
    parent::__construct('Notification model, event handlers relating to passwords');
  }

  public function setUp() {
    parent::setUp();

    global $a;

    // Load the models that the tests below will need to use
    // create a detached temporary model so that its state is destroyed in between tests
    $a = $this->CI->load->model_temp('Assignment', true, false);
  }

  public function tearDown()
  {
  }

  public function testParseConditionsWithoutOwnerID()
  {
    $conditons = array('id' => 1, 'not_owner_id' => '2');
    // can't test this protected function yet
    //$this->CI->assignment->parseConditions($conditions);
  }

  public function testGet()
  {
    
  }

  public function testCount()
  {
  }

  public function testIsActive()
  {
    global $a;

    $this->assertFalse($a->isActive());

    $a->start_date = date('c');
    // assignment with a date means it is active
    $this->assertTrue($a->isActive());

    $a->end_date = date('c');
    $this->assertFalse($a->isActive());

  }

  public function testIsEnded()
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
}

