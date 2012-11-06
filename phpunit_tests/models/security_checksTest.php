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
    $this->testAll = false;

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

  /**
   * winner stats
   */
  public function test_winner_stats()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_project_entries_to_winner' => __CLASS__ . '/bp_project_entries_to_winner_' . __FUNCTION__));
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    $all_stats = $security_checks->winner_entry_stats();
    $logo_stats = $security_checks->winner_entry_stats(1);

    // $all_stats and $logo_stats should be the same because the test
    // set only contains logo stats
    foreach ($all_stats as $key => $value)
    {
      $this->assertEquals($value, $logo_stats->$key, "values should be equal for $key");
    }

    // test entry stats function using the same dataset
    $tests = array(
      46138 => array(
        'entries' => 2,
        'total' => 5,
      ),
      46148 => array(
        'entries' => 3,
        'total' => 10,
      ),
      46314 => array(
        'entries' => 4,
        'total' => 6,
      ),
      46325 => array(
        'entries' => 8,
        'total' => 12,
      ),
    );

    foreach ($tests as $entry_id => $test)
    {
      $entry_stats = $security_checks->entry_stats($entry_id);
      foreach ($test as $key => $value)
      {
        $this->assertEquals($value, $entry_stats->$key, "values should be equal for $key");
      }

    }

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
    $this->assertFalse($security_checks->c1a(SystemProject::scache_project_id('entry', 54412), $max_date), "designer submitted entries to other projects before project went live");

    // designer submitted entries only to current project
    $this->assertTrue($security_checks->c1a(SystemProject::scache_project_id('entry', 54543), $max_date), "designer submitted entries only to current project");

    // designer submitted entries also to other projects during the
    // contest duration
    $this->assertTrue($security_checks->c1a(SystemProject::scache_project_id('entry', 54475), $max_date), "designer submitted entries also to other projects during the contest duration");

    // designer submitted entries only to other projects after the
    // contest ended
    $this->assertTrue($security_checks->c1a(SystemProject::scache_project_id('entry', 58004), $max_date), "designer submitted entries only to other projects after the contest ended");
  }

  public function test_c1b()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, winner_entry_stats, entry_stats]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->shouldReceive('winner_entry_stats')->andReturn((object)array('llp' => 0.5));
    $a->shouldReceive('entry_stats')->andReturn(
      (object)array('percent' => 0.6),
      (object)array('percent' => 0.4)
    );

    // user entry count above limit
    $this->assertFalse($a->c1b(), "user entry count above limit");

    // user entry count below limit
    $this->assertTrue($a->c1b(), "user entry count below limit");
  }

  public function test_c1c()
  {
    ///* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    $status = $security_checks->c1c(SystemProject::scache_project_id('entry', 66669), true);
    $this->assertTrue($status, "only entry in project in time frame (auto date)");

    $status = $security_checks->c1c(SystemProject::scache_project_id('entry', 66669), '2012-10-27 00:17:35');
    $this->assertTrue($status, "only entry in project in time frame");

    $status = $security_checks->c1c(SystemProject::scache_project_id('entry', 66669), '2012-10-29 18:13:07');
    $this->assertFalse($status, "other entry in another project in time frame");
  }

}
