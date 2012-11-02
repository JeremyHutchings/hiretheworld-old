<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * FixtureTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class security_checksTest extends CIUnit_TestCase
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
    parent::__construct('test for security_checks');

    // flag to run tests that have already been validated
    $this->testAll = true;

    // load models
    $this->CI->load->model('security_checks', 'security_checks', true);

    // global access to models
    global $security_checks;

    $security_checks = $this->CI->security_checks;
  }

  /**
   * setUp is run before every test
   *
   * @access public
   * @return void
   */
  public function setUp()
  {
    global $security_checks;

    $security_checks->security_checks->clear();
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

  /********************************************************************
   * begin utility lookup functions
   ********************************************************************/

  /**
   * earliest entry date
   */
  public function test_earliest_entry_date()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));

    global $security_checks;

    $date = $security_checks->earliest_entry_date(1);
    $this->assertNull($date, "null date for non-existent user");

    $test_user = 668;
    $expected_date = '2012-01-01 20:28:18';
    $date = $security_checks->earliest_entry_date($test_user);
    $this->assertEquals($date, $expected_date, "should be valid date for user $test_user");

    $test_user = 4714;
    $expected_date = '2012-01-01 03:38:54';
    $date = $security_checks->earliest_entry_date($test_user);
    $this->assertEquals($date, $expected_date, "should be valid date for user $test_user");

    $test_user = 6867;
    $expected_date = '2012-01-01 05:22:44';
    $date = $security_checks->earliest_entry_date($test_user);
    $this->assertEquals($date, $expected_date, "should be valid date for user $test_user");
  }

  /********************************************************************
   * begin individual security checks
   ********************************************************************/
}

