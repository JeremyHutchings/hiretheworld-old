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
    $this->CI->load->model_only('SystemProject');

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

  public function test_c1a()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/dt_projects_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    // dummy $max_date
    $max_date = null;

    // designer submitted entries to other projects before project went
    // live
    $this->assertFalse($security_checks->c1a(SystemProject::scache_project_id('designtourney', 1926), SystemProject::scache_project_id('entry', 52712), $max_date), "designer submitted entries to other projects before project went live");

    // designer submitted entries only to current project
    $this->assertTrue($security_checks->c1a(SystemProject::scache_project_id('designtourney', 1926), SystemProject::scache_project_id('entry', 54543), $max_date), "designer submitted entries only to current project");

    // designer submitted entries also to other projects during the
    // contest duration
    $this->assertTrue($security_checks->c1a(SystemProject::scache_project_id('designtourney', 1926), SystemProject::scache_project_id('entry', 54475), $max_date), "designer submitted entries also to other projects during the contest duration");

    // designer submitted entries only to other projects after the
    // contest ended
    $this->assertTrue($security_checks->c1a(SystemProject::scache_project_id('designtourney', 1926), SystemProject::scache_project_id('entry', 58004), $max_date), "designer submitted entries only to other projects after the contest ended");
  }

}

