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

    // load fixtures
    $this->dbfixt(array('categories' => 'categories'));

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
    global $filter, $category, $systemProject;

    // Do not mock the class under test
    $filter = $this->CI->UsersFilters;

    // want live category data
    $category = $this->CI->Category;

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
            'status' => $filter->getStatusGroup('OPEN') | $filter->getStatusGroup('CLOSE'),
          ),
        );

    foreach ($defaultFilters as $filterName => $filterState)
    {
      // check against default filters
      $filter->readUserFilter($filterName);
      $compareFilter->defaultFilter($filterName);

      $this->assertFalse($filter->objDiff($compareFilter));

      // check status groups and subcategories of $filter
      $this->assertEquals($filterState['status'], $filter->global_status_mask, "Checking filter $filterName");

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

    // the compare filter is loaded with the default filter

    // check invalid autofilters
    foreach (array('C0', 'c0', 'F0', 'f0') as $filterName)
    {
      $filter->defaultFilter($filterName);
      $this->assertFalse($filter->objDiff($compareFilter), "invalid autofilter '$filterName'");
    }

    // check a small selection of valid autofilters
    $tests = array();
    $tests[] = array(
      'name' => 'C3',
      'expected_contest' => '{"1":{"3":3}}',
      'expected_freelance' => ''
    );
    $tests[] = array(
      'name' => 'c1',
      'expected_contest' => '{"3":{"19":{"1":1}}}',
      'expected_freelance' => ''
    );
    $tests[] = array(
      'name' => 'F1',
      'expected_contest' => '',
      'expected_freelance' => '{"1":1}'
    );
    $tests[] = array(
      'name' => 'f2',
      'expected_contest' => '',
      'expected_freelance' => '{"1":{"2":2}}'
    );
    foreach ($tests as $test)
    {
      $test = (object)$test;

      $filter->defaultFilter($test->name);
      $this->assertTrue($filter->objDiff($compareFilter), "valid autofilter '{$test->name}'");
      $this->assertEquals($test->expected_contest, $filter->subcategory_list_contest, "valid autofilter check contest subcategory '{$test->name}'");
      $this->assertEquals($test->expected_freelance, $filter->subcategory_list_freelance, "valid autofilter check freelance subcategory '{$test->name}'");
    }

  }

  /**
   * Load auto filters (contests)
   *
   * Make sure that each load also matches the auto filter
   */
  function test_readUserFilter_auto_contests()
  {
    global $filter, $category, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    $ci = &get_instance();
    $tempCategory = $this->CI->load->model_temp('Category');

    // iterate through contest categories
    $contestTypes =
      array(
        category::$_TYPES['dt_project'],
        category::$_TYPES['idea_contest'],
      );
    foreach ($contestTypes as $type)
    {
      $categories = $category->all($type);
      foreach ($categories as $category_data)
      {
        // check autofilter on this category
        $tempCategory->read($category_data->id);
        $filter->readUserFilter("auto {$tempCategory->name} (C{$tempCategory->id})");

        $this->assertEquals("{\"$type\":{\"{$category_data->id}\":{$category_data->id}}}", $filter->subcategory_list_contest, "auto contest filter (contest subcategory): {$tempCategory->name} (C{$tempCategory->id})");
        $this->assertEmpty($filter->subcategory_list_freelance, "auto contest filter (freelance subcategory):  {$tempCategory->name} (C{$tempCategory->id})");

        // check autofilter on subcategories
        $subcategories = $tempCategory->projectTypes();
        foreach ($subcategories as $subcategory_data)
        {
          $filter->readUserFilter("auto {$subcategory_data->name} (c{$subcategory_data->id})");

          $this->assertEquals("{\"$type\":{\"{$category_data->id}\":{\"{$subcategory_data->id}\":{$subcategory_data->id}}}}", $filter->subcategory_list_contest, "auto contest filter (contest subcategory): {$tempCategory->name} (c{$tempCategory->id})");
          $this->assertEmpty($filter->subcategory_list_freelance, "auto contest filter (freelance subcategory):  {$tempCategory->name} (c{$tempCategory->id})");
        }

      }

    }

  }

  /**
   * Load auto filters (jobs)
   *
   * Make sure that each load also matches the auto filter
   */
  function test_readUserFilter_auto_jobs()
  {
    global $filter, $category, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    $ci = &get_instance();
    $tempCategory = $this->CI->load->model_temp('Category');

    $categories = $category->all(category::$_TYPES['category'], true);
    foreach ($categories as $category_data)
    {
      // check autofilter on this category
      $tempCategory->read($category_data->id);
      $filter->readUserFilter("auto {$tempCategory->name} (F{$tempCategory->id})");

      $this->assertEmpty($filter->subcategory_list_contest, "auto freelance filter (contest subcategory):  {$tempCategory->name} (F{$tempCategory->id})");
      $this->assertEquals("{\"{$tempCategory->id}\":{$tempCategory->id}}", $filter->subcategory_list_freelance, "auto freelance filter (freelance subcategory): {$tempCategory->name} (F{$tempCategory->id})");

      // check autofilter on subcategories
      $subcategories = $tempCategory->subCategories(true);
      foreach ($subcategories as $subcategory_data)
      {
        $filter->readUserFilter("auto {$subcategory_data->name} (f{$subcategory_data->id})");

        $this->assertEmpty($filter->subcategory_list_contest, "auto freelance filter (contest subcategory):  {$tempCategory->name} (f{$tempCategory->id})");
        $this->assertEquals("{\"{$tempCategory->id}\":{\"{$subcategory_data->id}\":{$subcategory_data->id}}}", $filter->subcategory_list_freelance, "auto freelance filter (freelance subcategory): {$tempCategory->name} (f{$tempCategory->id})");
      }

    }

  }

  /**
   * Load named filters
   */
  function test_readUserFilter_named()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');
  }

  /**
   * get job types
   */
  function test_getJobTypes()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    // empty subcategory_lists should return an empty array
    $filter->subcategory_list_contest = '';
    $filter->subcategory_list_freelance = '';
    $jobTypes = $filter->getJobTypes();
    $this->assertEmpty($jobTypes);

    // map project model types to category types
    // - mapping found in config[sites] in config.php
    //  'designtourney'   => 2,
    //  'freelance'       => 3,
    //  'idea_contests'   => 4,
    //  'viral_contests'  => 5,
    //$project_types = array(
    //  2 => 3, // design contest
    //  3 => 1, // freelance
    //  4 => 8, // idea contest
    //  5 => 9, // video contests
    //);

    // array of all types to compare against
    $allJobTypes = array(2,3,4,5);

    // array of tests and expected results
    $tests = array();

    $tests[] = array(
      'message' => 'inject "all" into subcategories lists - should return all job types (2,3,4,5)',
      'contest' => '["0"]',
      'freelance' => '["0"]',
      'expected' => array(2,3,4,5)
    );
    $tests[] = array(
      'message' => 'design contests only',
      'contest' => '{"3":"3"}',
      'freelance' => '',
      'expected' => array(2)
    );
    $tests[] = array(
      'message' => 'design contests and subcategories',
      'contest' => '{"3":{"19":{"1":"1","13":"13","16":"16"},"20":{"2":"2"}}}',
      'freelance' => '',
      'expected' => array(2)
    );
    $tests[] = array(
      'message' => 'design and idea contests, and subcategories',
      'contest' => '{"3":{"19":{"1":"1"}},"8":{"32":{"30":"30"}}}',
      'freelance' => '',
      'expected' => array(2,4)
    );
    $tests[] = array(
      'message' => 'design and idea contests, and subcategories',
      'contest' => '{"3":{"19":{"1":"1"}},"8":{"32":{"30":"30"}}}',
      'freelance' => '',
      'expected' => array(2,4)
    );
    $tests[] = array(
      'message' => 'design, idea, and video contests, and subcategories',
      'contest' => '{"3":{"19":{"1":"1"},"21":{"20":"20"}},"9":"9","8":{"32":{"30":"30","32":"32"}}}',
      'freelance' => '',
      'expected' => array(2,4,5)
    );
    $tests[] = array(
      'message' => 'video contests and freelance',
      'contest' => '{"9":"9"}',
      'freelance' => '["0"]',
      'expected' => array(3,5)
    );
    $tests[] = array(
      'message' => 'video contests and freelance subcategories',
      'contest' => '{"9":"9"}',
      'freelance' => '{"5":{"23":"23","21":"21"},"6":"6"}',
      'expected' => array(3,5)
    );
    $tests[] = array(
      'message' => 'freelance subcategories only',
      'contest' => '',
      'freelance' => '{"5":{"23":"23","21":"21"},"6":{"131":"131"},"25":{"81":"81"}}',
      'expected' => array(3)
    );

    foreach ($tests as $test)
    {
      $test = (object)$test;

      $filter->subcategory_list_contest = $test->contest;
      $filter->subcategory_list_freelance = $test->freelance;
      $jobTypes = $filter->getJobTypes();
      foreach ($allJobTypes as $expected)
      {
        if (in_array($expected, $test->expected))
        {
          $this->assertContains($expected, $jobTypes, $test->message);
        }
        else
        {
          $this->assertNotContains($expected, $jobTypes, $test->message);
        }

      }

    } // foreach (running all tests)

  }

  /**
   * get sort order
   */
  function test_getSortOrder()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');
  }

  /**
   * get sort order
   */
  function test_getSQLOrder()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');
  }

  /**
   * get sort order
   */
  function test_updateSortOrder()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');
  }

  /**
   * validateChild
   */
  function test_validateChild()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');
  }

  /**
   * fixVars
   */
  function test_fixVars()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');
  }

}
