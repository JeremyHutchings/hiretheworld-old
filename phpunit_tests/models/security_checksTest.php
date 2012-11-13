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

    $security_checks->scache_destroy();
    $security_checks->security_checks->reset();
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

    $all_stats = $security_checks->lower_limit_entries_to_winner();
    $logo_stats = $security_checks->lower_limit_entries_to_winner(1);

    // $all_stats and $logo_stats should be the same because the test
    // set only contains logo stats
    $this->assertEquals($all_stats, $logo_stats, "values should be equal");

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
      $entry_stats = $security_checks->single_contest_user_entry_stats($entry_id);
      foreach ($test as $key => $value)
      {
        $this->assertEquals($value, $entry_stats->$key, "values should be equal for $key");
      }

    }

  }

  /**
   * contest summary stats
   */
  public function test_elite_entry_stats()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_elite_contest_summary' => __CLASS__ . '/bp_elite_contest_summary_' . __FUNCTION__));
    $this->dbfixt(array('bp_elite_freelancers' => __CLASS__ . '/bp_elite_freelancers_' . __FUNCTION__));
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    $all_stats = $security_checks->contest_elite_winner_entry_stats();
    $logo_stats = $security_checks->contest_elite_winner_entry_stats(1);

    // $all_stats and $logo_stats should be the same because the test
    // set only contains logo stats
    foreach ($all_stats as $key => $value)
    {
      $this->assertEquals($value, $logo_stats->$key, "values should be equal for $key");
    }

    // test entry stats function using the same dataset
    $tests = array(
      array(57101, '2012-09-03 02:42:42', array(
        'entries' => 0,
        'total' => 5,
      )),
      array(57530, '2012-09-05 10:04:44', array(
        'entries' => 4,
        'total' => 25,
      )),
      array(57538, '2012-09-05 11:38:54', array(
        'entries' => 1,
        'total' => 10,
      )),
      array(57589, '2012-09-06 07:04:45', array(
        'entries' => 4,
        'total' => 20,
      )),
    );

    foreach ($tests as $test)
    {
      $entry_id = SystemProject::scache_project_id('entry', $test[0]);
      $entry_date = strtotime($test[1]);
      $expected = $test[2];

      $entry_stats = $security_checks->single_contest_elite_entry_stats($entry_id, $entry_date);
      foreach ($expected as $key => $value)
      {
        $this->assertEquals($value, $entry_stats->$key, "values should be equal for $key");
      }

    }

  }

  /**
   * contest summary stats
   */
  public function test_entries_before_winner()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_entries_before_winner' => __CLASS__ . '/bp_entries_before_winner_' . __FUNCTION__));
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    $lower_limit_entries_before_winning = $security_checks->lower_limit_entries_before_winning();
    $this->assertEquals(5, $lower_limit_entries_before_winning, "should match preconfigured value");

    $total_entries_submitted_by_user = $security_checks->total_entries_submitted_by_user(SystemProject::scache_project_id('entry', 22820), strtotime('2011-01-02 12:55:08'));
    $this->assertEquals(6, $total_entries_submitted_by_user, "should match preconfigured value");

    $total_entries_submitted_by_user = $security_checks->total_entries_submitted_by_user(SystemProject::scache_project_id('entry', 22820), strtotime('2011-01-20 18:04:14'));
    $this->assertEquals(8, $total_entries_submitted_by_user, "should match preconfigured value");
  }

  /**
   * contest summary stats
   */
  public function test_time_before_winner()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_freelancer_stats' => __CLASS__ . '/bp_freelancer_stats_' . __FUNCTION__));
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));
    $this->dbfixt(array('users' => __CLASS__ . '/users_' . __FUNCTION__));

    global $security_checks;

    $lower_limit_time_before_winning = $security_checks->lower_limit_time_before_winning();
    $this->assertEquals(575934, $lower_limit_time_before_winning, "should match preconfigured value");

    $user_time_before_winning = $security_checks->user_time_before_winning(SystemProject::scache_project_id('entry', 42847));
    $this->assertEquals(103045, $user_time_before_winning, "should match preconfigured value");

    $user_time_before_winning = $security_checks->user_time_before_winning(SystemProject::scache_project_id('entry', 42847), strtotime('2012-02-08 04:37:26'));
    $this->assertEquals(103046, $user_time_before_winning, "should match preconfigured value");

    $user_time_before_winning = $security_checks->user_time_before_winning(SystemProject::scache_project_id('entry', 42848));
    $this->assertEquals(104638, $user_time_before_winning, "should match preconfigured value");
  }

  /**
   * contest summary stats
   */
  public function test_contest_health()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_dt_healthy' => __CLASS__ . '/bp_dt_healthy_' . __FUNCTION__));
    $this->dbfixt(array('bp_elite_contests' => __CLASS__ . '/bp_elite_contests_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    $average_contest_health = $security_checks->average_contest_health();
    $this->assertEquals(86, round($average_contest_health), "should match preconfigured value");

    $lower_limit_contest_health = $security_checks->lower_limit_contest_health();
    $this->assertEquals(77, round($lower_limit_contest_health), "should match preconfigured value");

    $contest_health = $security_checks->single_contest_health(SystemProject::scache_project_id('entry', 65208));
    $this->assertEquals(87, round($contest_health), "should match preconfigured value");
  }

  /**
   * time to confirmation
   */
  public function test_time_to_confirm()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_project_time_to_confirm' => __CLASS__ . '/bp_project_time_to_confirm_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/dt_projects_' . __FUNCTION__));
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects_winners' => __CLASS__ . '/dt_projects_winners_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    $seconds = $security_checks->lower_limit_entry_to_confirm();
    $this->assertEquals(125113, $seconds, "should match preconfigured value");

    $seconds = $security_checks->lower_limit_contest_end_to_confirm();
    $this->assertEquals(92386, $seconds, "should match preconfigured value");

    $seconds = $security_checks->entry_time_to_confirm(SystemProject::scache_project_id('entry', 65581));
    $this->assertEquals(643825, $seconds, "should match preconfigured value");
  }

  /**
   * distance and country_match
   */
  public function test_distance()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('addresses' => __CLASS__ . '/addresses_' . __FUNCTION__));
    $this->dbfixt(array('countries' => __CLASS__ . '/countries_' . __FUNCTION__));
    $this->dbfixt(array('bp_iptrack' => __CLASS__ . '/bp_iptrack_' . __FUNCTION__));
    $this->dbfixt(array('bp_ipgeo' => __CLASS__ . '/bp_ipgeo_' . __FUNCTION__));
    $this->dbfixt(array('bp_geo' => __CLASS__ . '/bp_geo_' . __FUNCTION__));

    global $security_checks;

    $status = $security_checks->country_match(4704, strtotime('2012-11-01 17:28:33'));
    $this->assertTrue($status, "country should match");

    $distance = $security_checks->distance_to_address(4704, strtotime('2012-11-01 17:28:33'));
    $this->assertNull($distance, "no city provided");

    // modify city
    $this->CI->db->set('city', 'vancouver')->where('id', 7382)->update('addresses');

    $distance = $security_checks->distance_to_address(4704, strtotime('2012-11-01 17:28:33'));
    $this->assertEquals(24, $distance, "should match preconfigured value");

    // modify country
    $this->CI->db->set('country_id', 233)->where('id', 7382)->update('addresses');

    $status = $security_checks->country_match(4704, strtotime('2012-11-01 17:28:33'));
    $this->assertFalse($status, "country should not match");

    // test distance_to_user
    $compare = 7600769;

    $distance = $security_checks->distance_to_user(4704, 13879, null);
    $this->assertEquals($compare, round($distance), "should match preconfigured value");

    $distance = $security_checks->distance_to_user(4704, 13879, -1);
    $this->assertEquals($compare, round($distance), "should match preconfigured value");

    $distance = $security_checks->distance_to_user(4704, 13879, strtotime('2012-11-01 16:09:47'));
    $this->assertEquals($compare, round($distance), "should match preconfigured value");
  }

  /**
   * geo dwell
   */
  public function test_geo_dwell()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_geo_dwell' => __CLASS__ . '/bp_geo_dwell_' . __FUNCTION__));
    $this->dbfixt(array('bp_iptrack' => __CLASS__ . '/bp_iptrack_' . __FUNCTION__));
    $this->dbfixt(array('bp_ipgeo' => __CLASS__ . '/bp_ipgeo_' . __FUNCTION__));

    global $security_checks;

    $lower_limit = $security_checks->lower_limit_geo_dwell();
    $this->assertEquals(82109, round($lower_limit), "should match preconfigured value");

    $data = $security_checks->user_dwell_stats(4704);
    $this->assertEquals(2937621, round($data->seconds_per_geo), "should match preconfigured value");

    $data = $security_checks->user_dwell_stats(4704, strtotime('2012-08-16 16:13:34'));
    $this->assertEquals(2329946, round($data->seconds_per_geo), "should match preconfigured value");

    $data = $security_checks->user_dwell_stats(4704, strtotime('2012-08-16 16:13:34'), strtotime('2012-08-09 17:30:57'));
    $this->assertEquals(600157, round($data->seconds_per_geo), "should match preconfigured value");
  }

  /**
   * iptrack address matching
   */
  public function test_iptrack_match_address()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('addresses' => __CLASS__ . '/addresses_' . __FUNCTION__));
    $this->dbfixt(array('countries' => __CLASS__ . '/countries_' . __FUNCTION__));
    $this->dbfixt(array('bp_iptrack' => __CLASS__ . '/bp_iptrack_' . __FUNCTION__));
    $this->dbfixt(array('bp_ipgeo' => __CLASS__ . '/bp_ipgeo_' . __FUNCTION__));
    $this->dbfixt(array('bp_geo' => __CLASS__ . '/bp_geo_' . __FUNCTION__));

    global $security_checks;

    // address doesn't have a city, so it should pass mode 1
    $status = $security_checks->iptrack_match_address(4704, null);
    $this->assertEquals(1, $status, "address doesn't have a city, so it should pass mode 1");

    // address has the wrong city, so it should pass mode 2
    $this->CI->db->where('id', 7382)->set('city', 'Victoria')->update('addresses');

    $status = $security_checks->iptrack_match_address(4704, null);
    $this->assertEquals(2, $status, "address has the wrong city, so it should pass mode 2");

    // address has the right city, so it should pass mode 3
    $this->CI->db->where('id', 7382)->set('city', 'Vancouver')->update('addresses');

    $status = $security_checks->iptrack_match_address(4704, null);
    $this->assertEquals(3, $status, "address has the right city, so it should pass mode 3");

    // address has the wrong country, so it should fail to mode 0
    $this->CI->db->where('id', 7382)->set('country_id', 233)->update('addresses');

    $status = $security_checks->iptrack_match_address(4704, null);
    $this->assertEquals(0, $status, "address has the wrong country, so it should fail to mode 0");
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

    $a = m::mock('security_checks[load_params, lower_limit_entries_to_winner, single_contest_user_entry_stats]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->shouldReceive('lower_limit_entries_to_winner')->andReturn(0.5);
    $a->shouldReceive('single_contest_user_entry_stats')->andReturn(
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
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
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

  public function test_c1d()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, contest_elite_winner_entry_stats, single_contest_elite_entry_stats]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->shouldReceive('contest_elite_winner_entry_stats')->andReturn((object)array('ulp' => 0.5));
    $a->shouldReceive('single_contest_elite_entry_stats')->andReturn(
      (object)array('percent' => 0.4),
      (object)array('percent' => 0.6)
    );

    // user entry count above limit
    $this->assertFalse($a->c1d(), "user entry count above limit");

    // user entry count below limit
    $this->assertTrue($a->c1d(), "user entry count below limit");
  }

  public function test_c1e()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, lower_limit_entries_before_winning, total_entries_submitted_by_user]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->shouldReceive('lower_limit_entries_before_winning')->andReturn(5);
    $a->shouldReceive('total_entries_submitted_by_user')->andReturn(
      1,
      10
    );

    // user entry count above limit
    $this->assertTrue($a->c1e(), "user entry count below limit");

    // user entry count below limit
    $this->assertFalse($a->c1e(), "user entry count above limit");
  }

  public function test_c1f()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, lower_limit_time_before_winning, user_time_before_winning]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->shouldReceive('lower_limit_time_before_winning')->andReturn(5);
    $a->shouldReceive('user_time_before_winning')->andReturn(
      1,
      10
    );

    // user entry count above limit
    $this->assertTrue($a->c1f(), "time difference below limit");

    // user entry count below limit
    $this->assertFalse($a->c1f(), "time difference above limit");
  }

  public function test_c2a()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, lower_limit_contest_health, single_contest_health]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->shouldReceive('lower_limit_contest_health')->andReturn(5);
    $a->shouldReceive('single_contest_health')->andReturn(
      1,
      10
    );

    // user entry count above limit
    $this->assertTrue($a->c2a(), "health below average");

    // user entry count below limit
    $this->assertFalse($a->c2a(), "health above average");
  }

  public function test_c2b()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/dt_projects_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    // the end date for this contest is the same as the entry date
    $status = $security_checks->c2b(SystemProject::scache_project_id('entry', 55289));
    $this->assertFalse($status, "project has already ended");

    // push the entry date of the entry we're interested in back to
    // ensure failure
    $this->CI->db->where('id', 55435)->set('date', '2012-09-30 00:00:00')->update('dt_entries');

    $status = $security_checks->c2b(SystemProject::scache_project_id('entry', 55435), true);
    $this->assertTrue($status, "project has not ended");
  }

  public function test_c2f()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/dt_projects_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));
    $this->dbfixt(array('payment_methods' => __CLASS__ . '/payment_methods_' . __FUNCTION__));

    global $security_checks;

    // normal verified payment method
    $status = $security_checks->c2f(SystemProject::scache_project_id('entry', 55289));
    $this->assertFalse($status, "verified payment method");

    // set status to unverified
    $this->CI->db->where('id', 839)->set('status', 1)->update('payment_methods');

    $status = $security_checks->c2f(SystemProject::scache_project_id('entry', 55289));
    $this->assertFalse($status, "unverified payment method with address match");

    // break address match
    $this->CI->db->where('id', 839)->set('avs_id', 'N')->update('payment_methods');

    $status = $security_checks->c2f(SystemProject::scache_project_id('entry', 55289));
    $this->assertTrue($status, "unverified payment method with broken address match");
  }

  public function test_c3a()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, lower_limit_entry_to_confirm, entry_time_to_confirm]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->shouldReceive('lower_limit_entry_to_confirm')->andReturn(5);
    $a->shouldReceive('entry_time_to_confirm')->andReturn(
      1,
      10
    );

    // user entry count above limit
    $this->assertTrue($a->c3a(), "time to confirm below lower limit");

    // user entry count below limit
    $this->assertFalse($a->c3a(), "time to confirm above lower limit");
  }

  public function test_c3c()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/dt_projects_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));
    $this->dbfixt(array('users' => __CLASS__ . '/users_' . __FUNCTION__));

    global $security_checks;

    // user that registered within 24 hours
    $status = $security_checks->c3c(SystemProject::scache_project_id('entry', 55530));
    $this->assertTrue($status, "registered within 24 hours");

    // user that did not register within 24 hours
    $status = $security_checks->c3c(SystemProject::scache_project_id('entry', 55508));
    $this->assertFALSE($status, "registered before more than 24 hours");

    // user that did not register within 24 hours
    $status = $security_checks->c3c(SystemProject::scache_project_id('entry', 55949));
    $this->assertFALSE($status, "registered after more than 24 hours");
  }

  public function test_c3d()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/dt_projects_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));
    $this->dbfixt(array('users' => __CLASS__ . '/users_' . __FUNCTION__));

    global $security_checks;

    $status = $security_checks->c3d(SystemProject::scache_project_id('entry', 55508));
    $this->assertFALSE($status, "registered before 12 hours of ending");

    $status = $security_checks->c3d(SystemProject::scache_project_id('entry', 55530));
    $this->assertFALSE($status, "registered before 12 hours of ending");

    $status = $security_checks->c3d(SystemProject::scache_project_id('entry', 55949));
    $this->assertFALSE($status, "registered before 12 hours of ending");

    $status = $security_checks->c3d(SystemProject::scache_project_id('entry', 56471));
    $this->assertFALSE($status, "registered before 12 hours of ending");

    // for this user record to fail
    $this->CI->db
      ->where('id', 10020)
      ->set('registration_date', '2012-09-01')
      ->update('users');

    $status = $security_checks->c3d(SystemProject::scache_project_id('entry', 55508));
    $this->assertTRUE($status, "registered within 12 hours of ending");
  }

  public function test_c3e()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('dt_entries' => __CLASS__ . '/dt_entries_' . __FUNCTION__));
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/dt_projects_' . __FUNCTION__));
    $this->dbfixt(array('projects' => __CLASS__ . '/projects_' . __FUNCTION__));

    global $security_checks;

    // user 11466 will pass
    $status = $security_checks->c3e(SystemProject::scache_project_id('entry', 55534));
    $this->assertFalse($status, "all entries submitted outside of 6 hour window");

    // override user 11503 to fail
    $this->CI->db
      ->where('designer_id', 11503)
      ->set('date', '2012-09-01')
      ->update('dt_entries');

    $status = $security_checks->c3e(SystemProject::scache_project_id('entry', 55952));
    $this->assertTrue($status, "all entries submitted within 6 hour window");
  }

  public function test_c4a1()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, distance_to_address, country_match]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->_project_baseproject->owner_id = 0;
    $a->_entry_baseproject->designer_id = 0;
    $a->_modified = strtotime('2012-12-12');
    $a->shouldReceive('distance_to_address')->andReturn(
      150000,
      150001
    );

    $this->assertFalse($a->c4a1(), "distance below limit");
    $this->assertTrue($a->c4a1(), "distance above limit");
  }

  public function test_c4a2()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, distance_to_address, country_match]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_entry_systemproject->project_subcategory_id = 1;
    $a->_project_baseproject->owner_id = 0;
    $a->_entry_baseproject->designer_id = 0;
    $a->_modified = strtotime('2012-12-12');
    $a->shouldReceive('distance_to_address')->andReturn(
      150000,
      150001,
      150001,
      150001
    );
    $a->shouldReceive('country_match')->andReturn(
      null,
      false,
      true
    );

    $this->assertFalse($a->c4a2(), "distance below limit");
    $this->assertTrue($a->c4a2(), "distance above limit, no country match");
    $this->assertTrue($a->c4a2(), "distance above limit, failed country match");
    $this->assertFalse($a->c4a2(), "distance above limit, country match");
  }

  public function test_c5a1()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, distance_to_user]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject->owner_id = 0;
    $a->_entry_baseproject->designer_id = 0;
    $a->_modified = strtotime('2012-12-12');
    $a->shouldReceive('distance_to_user')->andReturn(
      149999,
      150000,
      150001
    );

    $this->assertTrue($a->c5a1(), "distance below limit");
    $this->assertFalse($a->c5a1(), "distance equal to limit");
    $this->assertFalse($a->c5a1(), "distance above limit");
  }

  public function test_c5a2()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, distance_to_user]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject->owner_id = 0;
    $a->_entry_baseproject->designer_id = 0;
    $a->_modified = strtotime('2012-12-12');
    $a->shouldReceive('distance_to_user')->andReturn(
      149999,
      150000,
      150001
    );

    $this->assertTrue($a->c5a2(), "distance below limit");
    $this->assertFalse($a->c5a2(), "distance equal to limit");
    $this->assertFalse($a->c5a2(), "distance above limit");
  }

  public function test_c5b1()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, lower_limit_geo_dwell, user_dwell_stats]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject->owner_id = 0;
    $a->_entry_baseproject->designer_id = 0;
    $a->_modified = strtotime('2012-12-12');
    $a->shouldReceive('lower_limit_geo_dwell')->andReturn(5);
    $a->shouldReceive('user_dwell_stats')->andReturn(
      null,
      (object)array('seconds_per_geo' => 1, 'geo_count' => 2),
      (object)array('seconds_per_geo' => 1, 'geo_count' => 3),
      (object)array('seconds_per_geo' => 9, 'geo_count' => 3)
    );

    $this->assertTrue($a->c5b1(), "invalid geo dwell data");
    $this->assertFalse($a->c5b1(), "using geo_count < 2 exception");
    $this->assertTrue($a->c5b1(), "dwell below limit");
    $this->assertFalse($a->c5b1(), "dwell above limit");
  }

  public function test_c5b2()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, lower_limit_geo_dwell, user_dwell_stats]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject->owner_id = 0;
    $a->_entry_baseproject->designer_id = 0;
    $a->_modified = strtotime('2012-12-12');
    $a->shouldReceive('lower_limit_geo_dwell')->andReturn(5);
    $a->shouldReceive('user_dwell_stats')->andReturn(
      null,
      (object)array('seconds_per_geo' => 1, 'geo_count' => 2),
      (object)array('seconds_per_geo' => 1, 'geo_count' => 3),
      (object)array('seconds_per_geo' => 9, 'geo_count' => 3)
    );

    $this->assertTrue($a->c5b2(), "invalid geo dwell data");
    $this->assertFalse($a->c5b2(), "using geo_count < 2 exception");
    $this->assertTrue($a->c5b2(), "dwell below limit");
    $this->assertFalse($a->c5b2(), "dwell above limit");
  }

  public function test_c5c1()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, iptrack_match_address]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject->owner_id = 0;
    $a->_entry_baseproject->designer_id = 0;
    $a->_modified = strtotime('2012-12-12');
    $a->shouldReceive('iptrack_match_address')->andReturn(
      3,
      2,
      1,
      0
    );

    $this->assertFalse($a->c5c1(), "employers must be at least mode 1");
    $this->assertFalse($a->c5c1(), "employers must be at least mode 1");
    $this->assertFalse($a->c5c1(), "employers must be at least mode 1");
    $this->assertTrue($a->c5c1(), "employers must be at least mode 1");
  }

  public function test_c5c2()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    global $security_checks;

    $a = m::mock('security_checks[load_params, iptrack_match_address]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject->owner_id = 0;
    $a->_entry_baseproject->designer_id = 0;
    $a->_modified = strtotime('2012-12-12');
    $a->shouldReceive('iptrack_match_address')->andReturn(
      3,
      2,
      1,
      0
    );

    $this->assertFalse($a->c5c2(), "freelancers must be at least mode 1");
    $this->assertFalse($a->c5c2(), "freelancers must be at least mode 1");
    $this->assertFalse($a->c5c2(), "freelancers must be at least mode 1");
    $this->assertTrue($a->c5c2(), "freelancers must be at least mode 1");
  }

  public function test_c5d()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_iptrack' => __CLASS__ . '/bp_iptrack_' . __FUNCTION__));

    global $security_checks;

    $a = m::mock('security_checks[load_params]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject = m::mock('dummy');
    $a->_project_baseproject->shouldReceive('end_date')->andReturn('2012-07-20 12:40:37');
    $a->_project_baseproject->start_date = '2012-07-09 14:38:50';
    $a->_modified = strtotime('2012-12-12');

    // user 7832 will pass
    $a->_project_baseproject->owner_id = 7832;
    $status = $a->c5d(0);
    $this->assertFalse($status, "user should pass");

    // user 6513 will fail
    $a->_project_baseproject->owner_id = 6513;
    $status = $a->c5d(0);
    $this->assertTrue($status, "user should fail");
  }

  public function test_c5e()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_iptrack' => __CLASS__ . '/bp_iptrack_' . __FUNCTION__));

    global $security_checks;

    $a = m::mock('security_checks[load_params]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject = m::mock('dummy');
    $a->_project_baseproject->shouldReceive('end_date')->andReturn('2012-07-20 12:40:37');
    $a->_project_baseproject->start_date = '2012-07-09 14:38:50';
    $a->_modified = strtotime('2012-12-12');

    // user 7832, 6513 will pass
    $a->_project_baseproject->owner_id = 7832;
    $a->_entry_baseproject->designer_id = 6513;
    $status = $a->c5e(0);
    $this->assertFalse($status, "user should pass");

    // user 7832, 6514 will pass
    $a->_project_baseproject->owner_id = 7832;
    $a->_entry_baseproject->designer_id = 6514;
    $status = $a->c5e(0);
    $this->assertFalse($status, "user should pass");

    // user 6513, 3423 will fail
    $a->_project_baseproject->owner_id = 6513;
    $a->_entry_baseproject->designer_id = 3423;
    $status = $a->c5e(0);
    $this->assertTrue($status, "user should fail");
  }

  public function test_c5f()
  {
    /* test development support */ if (!$this->testAll) return; // all in a single line so we can bulk delete these
    $this->dbfixt(array('bp_iptrack' => __CLASS__ . '/bp_iptrack_' . __FUNCTION__));

    global $security_checks;

    $a = m::mock('security_checks[load_params]');
    $a->shouldReceive('load_params')->andReturn(null);
    $a->_project_baseproject = m::mock('dummy');
    $a->_project_baseproject->shouldReceive('end_date')->andReturn('2012-07-20 12:40:37');
    $a->_project_baseproject->start_date = '2012-07-09 14:38:50';
    $a->_modified = strtotime('2012-12-12');

    // user 7832, 6513 will pass
    $a->_project_baseproject->owner_id = 7832;
    $a->_entry_baseproject->designer_id = 6513;
    $status = $a->c5f(0);
    $this->assertFalse($status, "user should pass");

    // user 7832, 6514 will pass
    $a->_project_baseproject->owner_id = 7832;
    $a->_entry_baseproject->designer_id = 6514;
    $status = $a->c5f(0);
    $this->assertFalse($status, "user should pass");

    // user 6513, 3423 will fail
    $a->_project_baseproject->owner_id = 6513;
    $a->_entry_baseproject->designer_id = 3423;
    $status = $a->c5f(0);
    $this->assertTrue($status, "user should fail");
  }

}
