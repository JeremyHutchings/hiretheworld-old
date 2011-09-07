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
    $this->CI->load->model('Category');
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

  /**
   * Load default filters
   *
   * Make sure that each load matches the named default filter.  Also
   * check the 'DEFAULT' default filter.
   */
  function test_readUserFilter_defaults()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    $defaultFilters =
      array(
        'ALL' =>
          array(
            'status' => $filter->getStatusGroup('OPEN') | $filter->getStatusGroup('CLOSE'),
          ),
        'DESIGN' =>
          array(
            'status' => $filter->getStatusGroup('OPEN'),
            'subcategory_contest' => Category::$_TYPES['dt_project'],
          ),
        'IDEA' =>
          array(
            'status' => $filter->getStatusGroup('OPEN'),
            'subcategory_contest' => Category::$_TYPES['idea_contest'],
          ),
        'VIDEO' =>
          array(
            'status' => $filter->getStatusGroup('OPEN'),
            'subcategory_contest' => Category::$_TYPES['video_contest'],
          ),
        'CONTESTS' =>
          array(
            'status' => $filter->getStatusGroup('OPEN'),
            'subcategory_contest' => 0,
          ),
        'FREELANCE' =>
          array(
            'status' => $filter->getStatusGroup('OPEN'),
            'subcategory_freelance' => 0,
          ),
        'OPEN' =>
          array(
            'status' => $filter->getStatusGroup('OPEN'),
          ),
        'CLOSE' =>
          array(
            'status' => $filter->getStatusGroup('CLOSE'),
          ),
        'DEFAULT' =>
          array(
            'status' => $filter->getStatusGroup('OPEN'),
          ),
        );

    foreach ($defaultFilters as $filterName => $filterState)
    {
      // check against default filters
      $filter->readUserFilter($filterName);
      $compareFilter->defaultFilter($filterName);

      $this->assertFalse($filter->objDiff($compareFilter));

      // check status groups and subcategories of $filter
      $this->assertEquals($filterState['status'], $filter->global_status_mask);

      $subcategory_contest = '';
      if (isset($filterState['subcategory_contest']))
      {
        $type = $filterState['subcategory_contest'];
        $subcategory_contest = json_encode(array($type => $type));
      }
      $this->assertEquals($subcategory_contest, $filter->subcategory_list_contest);

      $subcategory_freelance = '';
      if (isset($filterState['subcategory_freelance']))
      {
        $type = $filterState['subcategory_freelance'];
        $subcategory_freelance = json_encode(array($type => $type));
      }
      $this->assertEquals($subcategory_freelance, $filter->subcategory_list_freelance);
    }

    // non-existent names go to the 'DEFAULT' filter
    $compareFilter->defaultFilter();
    $nonexistentFilters = array('NOT_EXIST_A', 'NOT_EXIST_AB', 'NOT_EXIST_ABC', 'NOT_EXIST_ABCD');
    foreach ($nonexistentFilters as $filterName)
    {
      $filter->readUserFilter($filterName);
      $this->assertFalse($filter->objDiff($compareFilter));
    }

  }

  /**
   * Load dummy auto filters.  These filters may not exist
   */
  function test_readUserFilter_auto_dummy()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    //$filter->defaultFilter('C1');
  }

  /**
   * Load auto filters (contests)
   *
   * Make sure that each load also matches the auto filter
   */
  function test_readUserFilter_auto_contests()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    // iterate through contest categories
    $contestTypes =
      array(
        category::$_TYPES['dt_project'],
        category::$_TYPES['idea_contest'],
      );
    foreach ($contestTypes as $type)
    {
      // todo: should test on all contest categories - requires database access
    }

  }

  /**
   * Load auto filters (jobs)
   *
   * Make sure that each load also matches the auto filter
   */
  function test_readUserFilter_auto_jobs()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');
  }

  /**
   * Load named filters
   */
  function test_readUserFilter_named()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');
  }

}
