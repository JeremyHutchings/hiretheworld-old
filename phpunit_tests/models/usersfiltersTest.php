<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * UsersFiltersTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class UsersFiltersTest extends CIUnit_TestCase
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
    parent::__construct('UsersFilters model, all');

    // Load the models that the tests below will need to use
    $this->CI->load->model('UsersFilters');
    $this->CI->load->model('SystemProject');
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
    global $filter, $systemProject;

    // Do not mock the class under test
    $filter = $this->CI->UsersFilters;

    // Make a mock class. All fields and methods are null
    $systemProject = m::mock('SystemProject');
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
   * test inStatusGroup function
   *
   * Run through the named groups to test that each named group is
   * represented.
   */
  public function test_inStatusGroup()
  {
    global $filter, $systemProject;

    $project_global_statuses = SystemProject::$_GLOBAL_STATUS;

    // check 'unset' is in no group
    $filter->global_status_mask = $project_global_statuses['unset'];
    foreach ($project_global_statuses as $key => $value)
    {
      if ($key == 'unset')
      {
        $this->assertTrue($filter->inStatusGroup($key), "nothing should be in 'unset' -- except 'unset'");
      }
      else
      {
        $this->assertFalse($filter->inStatusGroup($key), "nothing should be in 'unset'");
      }

    }

    // the 'all' mask should match everything
    $filter->global_status_mask = $project_global_statuses['unset'];
    foreach ($project_global_statuses as $key => $value)
    {
      $filter->global_status_mask |= $value;
    }
    foreach ($project_global_statuses as $key => $value)
    {
      if ($key == 'unset')
      {
        $this->assertFalse($filter->inStatusGroup($key), "everything should be in 'all' -- except 'unset'");
      }
      else
      {
        $this->assertTrue($filter->inStatusGroup($key), "everything should be in 'all'");
      }

    }

    // check identities
    foreach ($project_global_statuses as $key => $value)
    {
      foreach ($project_global_statuses as $key2 => $value2)
      {
        $filter->global_status_mask = $value2;
        if ($key == $key2)
        {
          $this->assertTrue($filter->inStatusGroup($key), "setting $key2($value2) and testing that it is in $key");
        }
        else
        {
          $this->assertFalse($filter->inStatusGroup($key), "setting $key2($value2) and testing that it is in $key");
        }
      }

    }

    // special status groups
    foreach ($project_global_statuses as $key => $value)
    {
      // 1 and 'OPEN' are the same
      $this->assertEquals($filter->inStatusGroup(1, $value), $filter->inStatusGroup('OPEN', $value), "equivalent status groups");

      // 2 and 'CLOSE are the same
      $this->assertEquals($filter->inStatusGroup(2, $value), $filter->inStatusGroup('CLOSE', $value), "equivalent status groups");

      switch ($key)
      {
        case 'stage' :
        case 'open' :
          $this->assertTrue($filter->inStatusGroup('OPEN', $value));
          $this->assertFalse($filter->inStatusGroup('CLOSE', $value));
          break;
        case 'close' :
        case 'archive' :
          $this->assertFalse($filter->inStatusGroup('OPEN', $value));
          $this->assertTrue($filter->inStatusGroup('CLOSE', $value));
          break;
        default:
          $this->assertFalse($filter->inStatusGroup('OPEN', $value), "$key should not be in status group 'OPEN'");
          $this->assertFalse($filter->inStatusGroup('CLOSE', $value), "$key should not be in status group 'CLOSE'");
      }

    }

  }

  function test_readUserFilter()
  {
  }

}

