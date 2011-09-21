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
    // TIME|amount|total|entries|type

    // Checking spaces in getSortOrder
    $filter->sort_order = "TI ME";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Spaces in getSortOrder");

    $filter->sort_order = "TIM  E";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Spaces in getSortOrder");

    $filter->sort_order = "TIME";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Spaces in getSortOrder");

    // Checking continuous bars being replaced by bar
    $filter->sort_order = "TIME|||amount";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Continuous Bars in getSortOrder");
    $this->assertEquals("amount", $test[1], "Continuous Bars in getSortOrder");

    $filter->sort_order = "TIMEamount";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIMEamount", $test[0], "Continuous Bars in getSortOrder");

    $filter->sort_order = "TIME|amount|||";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Continuous Bars in getSortOrder");
    $this->assertEquals("amount", $test[1], "Continuous Bars in getSortOrder");

    $filter->sort_order = "TIME|amount";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Continuous Bars in getSortOrder");
    $this->assertEquals("amount", $test[1], "Continuous Bars in getSortOrder");

    $filter->sort_order = "TIME||amount||entries";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Continuous Bars in getSortOrder");
    $this->assertEquals("amount", $test[1], "Continuous Bars in getSortOrder");
    $this->assertEquals("entries", $test[2], "Continuous Bars in getSortOrder");

    // Checking bars in the beginning of the string
    $filter->sort_order = "|amount";
    $test = $filter->getSortOrder();
    $this->assertEquals("amount", $test[0], "Checking Bars in the beginning of string in getSortOrder");

    $filter->sort_order = "amount";
    $test = $filter->getSortOrder();
    $this->assertEquals("amount", $test[0], "Checking Bars in the beginning of string in getSortOrder");

    // Checking bars in the end of the string
    $filter->sort_order = "amount|";
    $test = $filter->getSortOrder();
    $this->assertEquals("amount", $test[0], "Checking Bars in the end of string in getSortOrder");

    $filter->sort_order = "amount";
    $test = $filter->getSortOrder();
    $this->assertEquals("amount", $test[0], "Checking Bars in the end of string in getSortOrder");

    //Bogeys
    $filter->sort_order = "|  TIME||||||||  amount   entries||type|";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Randomly testing getSortOrder");
    $this->assertEquals("amountentries", $test[1],  "Randomly testing getSortOrder");
    $this->assertEquals("type", $test[2],  "Randomly testing getSortOrder");

    $filter->sort_order = " | TIME| |amount entries ||type";
    $test = $filter->getSortOrder();
    $this->assertEquals("TIME", $test[0], "Randomly testing getSortOrder");
    $this->assertEquals("amountentries", $test[1],  "Randomly testing getSortOrder");
    $this->assertEquals("type", $test[2],  "Randomly testing getSortOrder");
  }

  /**
   * get sort order
   */
  function test_getSQLOrder()
  {
    // TIME|amount|total|entries|type
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    // Uppercase(exlude time) = ASC; Lowercase(exclude time) = DESC; TIME = project_date DESC; time = project_date ASC;
    // Validates fields and should return an answer as shown on the "expected" parameter of assertEquals
    // with order as given by sorted order and DESC and ASC Flags specified accordingly
    $filter->sort_order = "TIME|amount|total|entries|type";
    $test = $filter->getSQLOrder();
    $this->assertEquals("project_date DESC,project_amount DESC,project_total DESC,project_entries DESC,project_type DESC", $test, "Order should be: project_date DESC,project_amount DESC,project_total DESC,project_entries DESC,project_type DESC");


    $filter->sort_order = "time|AMOUNT|TOTAL|ENTRIES|TYPE";
    $test = $filter->getSQLOrder();
    $this->assertEquals("project_date ASC,project_amount ASC,project_total ASC,project_entries ASC,project_type ASC", $test, "Order should be: project_date ASC,project_amount ASC,project_total ASC,project_entries ASC,project_type ASC");

    $filter->sort_order = "time|amount|TOTAL";
    $test = $filter->getSQLOrder();
    $this->assertEquals("project_date ASC,project_amount DESC,project_total ASC", $test, "Order should be: project_date ASC,project_amount DESC,project_total ASC");

    $filter->sort_order = "";
    $test = $filter->getSQLOrder();
    $this->assertEquals("", $test, "Returns nothing");

    $filter->sort_order = "time";
    $test = $filter->getSQLOrder();
    $this->assertEquals("project_date ASC", $test, "Order: project_date ASC");

    $filter->sort_order = "TIME";
    $test = $filter->getSQLOrder();
    $this->assertEquals("project_date DESC", $test, "Order: project_date DESC");

    $filter->sort_order = "Amount|Total|type|Entries";
    $test = $filter->getSQLOrder();
    $this->assertEquals("project_amount ASC,project_total ASC,project_type DESC,project_entries ASC", $test, "Order: project_amount ASC,project_total ASC,project_type DESC,project_entries ASC");

    $filter->sort_order = "entries|total|type|TIME";
    $test = $filter->getSQLOrder();
    $this->assertEquals("project_entries DESC,project_total DESC,project_type DESC,project_date DESC", $test, "Order: project_entries DESC,project_total DESC,project_type DESC,project_date DESC");

  }

  /**
   * get sort order
   */
  function test_updateSortOrder()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    // Test without parameter, should return same sort order
    $filter->sort_order = "time|AMOUNT|TOTAL|ENTRIES|TYPE";
    $test = $filter->updateSortOrder();
    $this->assertEquals("time|AMOUNT|TOTAL|ENTRIES|TYPE", $test, "No entries. Returns same order");

    // Test with capitalized field
    $filter->sort_order = "time|AMOUNT|TOTAL|ENTRIES|TYPE";
    $test = $filter->updateSortOrder('TOTAL');
    $this->assertEquals("TOTAL|time|AMOUNT|ENTRIES|TYPE", $test, "Returns TOTAL to the first sort order");

    // Test with lowercase field
    $filter->sort_order = "time|AMOUNT|TOTAL|entries|TYPE";
    $test = $filter->updateSortOrder('entries');
    $this->assertEquals("entries|time|AMOUNT|TOTAL|TYPE", $test, "Returns entries to the first sort order");

    // Test with last field
    $filter->sort_order = "time|AMOUNT|TOTAL|entries|TYPE";
    $test = $filter->updateSortOrder('TYPE');
    $this->assertEquals("TYPE|time|AMOUNT|TOTAL|entries", $test, "Returns TYPE to the first sort order");

    // Test with first field
    $filter->sort_order = "time|AMOUNT|TOTAL|entries|TYPE";
    $test = $filter->updateSortOrder('time');
    $this->assertEquals("time|AMOUNT|TOTAL|entries|TYPE", $test, "Returns time to the first sort order");

    // Test with bad field
    $filter->sort_order = "time|AMOUNT|TOTAL|entries|TYPE";
    $test = $filter->updateSortOrder('REALLY REALLY BAD FIELD');
    $this->assertEquals("time|AMOUNT|TOTAL|entries|TYPE", $test, "Returns same order");

    // Test with Uppercase sorted order total and lowercase parameter field
    $filter->sort_order = "time|AMOUNT|TOTAL|entries|TYPE";
    $test = $filter->updateSortOrder('total');
    $this->assertEquals("total|time|AMOUNT|entries|TYPE", $test, "Returns total to the first sort order");

    // Test with lowercase sorted order total and Uppercase parameter field
    $filter->sort_order = "time|AMOUNT|TOTAL|entries|TYPE";
    $test = $filter->updateSortOrder('ENTRIES');
    $this->assertEquals("ENTRIES|time|AMOUNT|TOTAL|TYPE", $test, "Returns entries to the first sort order");

    // Test with no sort order
    $filter->sort_order = "";
    $test = $filter->updateSortOrder('ENTRIES');
    $this->assertEquals("ENTRIES", $test, "Returns entries to the first sort order");

    // Test with no sort order
    $filter->sort_order = "ENTRIES";
    $test = $filter->updateSortOrder('ENTRIES');
    $this->assertEquals("ENTRIES", $test, "Returns entries to the first sort order");

    // Test with update with another entry
    $filter->sort_order = "ENTRIES";
    $test = $filter->updateSortOrder('ENTRIES');
    $test = $filter->updateSortOrder('TIME');
    $this->assertEquals("TIME|ENTRIES", $test, "Returns entries to the first sort order");
  }

  /**
   * validateChild
   */
  function test_validateChild()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    // ------------------------------------Testing for user_id---------------------------------------------------------------------------

    $filter->user_id = "user1";
    $filter->defaultFilter(); // initialize variables via defaultFilter every variable will ensure the passing of the if statements
    $test = $filter->validateChild();
    $this->assertTrue($test); // I initialized a user_id which was not initialized in defaultFilter(), I'm expecting true.

    $filter->user_id = "";
    $test = $filter->validateChild();
    $this->assertFalse($test); // Initialized user_id to blank, I'm expecting it to be false

    // Setting user_id again
    $filter->user_id = "user1";

    // ------------------------------------Testing for if (($length <= 0) || ($length > 60) || preg_match('/#\/\?/', $this->name)))-----------------------

    // Currently, defaultFilter has set name to "ALL", set name to 60+ characters, I am expecting false
    $filter->name = "1234567890123456789012345678901234567890123456789012345678901";
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Currently, defaultFilter has set name to "ALL", set name to 0 characters, I am expecting false
    $filter->name = "";
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Currently, defaultFilter has set name to "ALL", set name with a pattern of #/?, Expecting false
    $filter->name = "ALL#/?";
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Currently, defaultFilter has set name to "ALL", set name with a pattern of #/?, Expecting false
    $filter->name = "ALL#/?";
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Reset the filter->name to ALL
    $filter->name = "ALL";

    // ------------------------------------Testing for if ($this->validateSortOrder() === false)------------------------------------------

    $filter->sort_order = "time|AMOUNT|TOTAL|ENTRIES|TYPE";
    $test = $filter->getSQLOrder();
    $this->assertEquals("project_date ASC,project_amount ASC,project_total ASC,project_entries ASC,project_type ASC", $test, "Returns TOTAL to the first sort order");

    $filter->sort_order = "time|AMOUNT|TOTAL|I'M SO AWESOME|TYPE";
    $test = $filter->getSQLOrder();
    $this->assertFalse($test);
    $filter->defaultFilter(); // reset variables

   // ------------------------------------Testing for invalidFlag(array('view_notification', 'view_email', 'view_rss'))-----------------------

    // Tests invalidFlag(array('view_notification', 'view_email', 'view_rss')), Expecting false
    $filter->view_email = 2;
    $filter->view_notification = 1;
    $filter->view_rss = 0;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Tests invalidFlag(array('view_notification', 'view_email', 'view_rss')), Expecting false
    $filter->view_email = 1;
    $filter->view_notification = 2;
    $filter->view_rss = 0;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Tests invalidFlag(array('view_notification', 'view_email', 'view_rss')), Expecting false
    $filter->view_email = 1;
    $filter->view_notification = 0;
    $filter->view_rss = 2;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Tests invalidFlag(array('view_notification', 'view_email', 'view_rss')), Expecting True
    $filter->view_email = 1;
    $filter->view_notification = 0;
    $filter->view_rss = 1;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Tests invalidFlag(array('view_notification', 'view_email', 'view_rss')), Expecting True
    $filter->view_email = 1;
    $filter->view_notification = 1;
    $filter->view_rss = 1;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Tests invalidFlag(array('view_notification', 'view_email', 'view_rss')), Expecting True
    $filter->defaultFilter();
    $filter->view_email = -1;
    $filter->view_notification = -1;
    $filter->view_rss = 1;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // ------------------------------------Testing for global_status_mask------------------------------------------------------------------
    $filter->defaultFilter();
    // Tests global_status_mask > 32, expecting false
    $filter->global_status_mask = 39;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Tests global_status_mask < 32, expecting True
    $filter->global_status_mask = 21;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // ------------------------------------Testing for invalidPosVal(array('modified_low', 'modified_high')) START-----------------------

    // Test invalidPosVal, I expect true
    $filter->modified_high = -1;
    $filter->modified_low = 20;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Test invalidPosVal, I expect false
    $filter->modified_high = -0.5;
    $filter->modified_low = 20;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->modified_high = 20;
    $filter->modified_low = -0.5;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->modified_high = 20;
    $filter->modified_low = -1;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Test invalidPosVal, I expect false
    $filter->modified_high = "HTW";
    $filter->modified_low = 20;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->modified_high = 20;
    $filter->modified_low = "HTW";
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect True
    $filter->modified_high = 20;
    $filter->modified_low = 0;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // ------------------------------------Testing for invalidPosVal(array('amount_low', 'amount_high')) START-----------------------

    // Test invalidPosVal, I expect true
    $filter->amount_high = -1;
    $filter->amount_low = 20;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Test invalidPosVal, I expect false
    $filter->amount_high = -0.5;
    $filter->amount_low = 20;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->amount_high = 20;
    $filter->amount_low = -0.5;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->amount_high = 20;
    $filter->amount_low = -1;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Test invalidPosVal, I expect false
    $filter->amount_high = "HTW";
    $filter->amount_low = 20;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->amount_high = 20;
    $filter->amount_low = "HTW";
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect True
    $filter->amount_high = 20;
    $filter->amount_low = 0;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // ------------------------------------Testing for invalidPosVal(array('total_low', 'total_high')) START-----------------------
    // Test invalidPosVal, I expect true
    $filter->total_high = -1;
    $filter->total_low = 20;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Test invalidPosVal, I expect false
    $filter->total_high = -0.5;
    $filter->total_low = 20;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->total_high = 20;
    $filter->total_low = -0.5;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->total_high = 20;
    $filter->total_low = -1;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Test invalidPosVal, I expect false
    $filter->total_high = "HTW";
    $filter->total_low = 20;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->total_high = 20;
    $filter->total_low = "HTW";
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect True
    $filter->total_high = 20;
    $filter->total_low = 0;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // ------------------------------------Testing for invalidPosVal(array('entries_low', 'entries_high')) START-----------------------
    // Test invalidPosVal, I expect true
    $filter->entries_high = -1;
    $filter->entries_low = 20;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Test invalidPosVal, I expect false
    $filter->entries_high = -0.5;
    $filter->entries_low = 20;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->entries_high = 20;
    $filter->entries_low = -0.5;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->entries_high = 20;
    $filter->entries_low = -1;
    $test = $filter->validateChild();
    $this->assertTrue($test);

    // Test invalidPosVal, I expect false
    $filter->entries_high = "HTW";
    $filter->entries_low = 20;
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect false
    $filter->entries_high = 20;
    $filter->entries_low = "HTW";
    $test = $filter->validateChild();
    $this->assertFalse($test);

    // Test invalidPosVal, I expect True
    $filter->entries_high = 20;
    $filter->entries_low = 0;
    $test = $filter->validateChild();
    $this->assertTrue($test);

  }

  /**
   * fixVars
   */
  function test_fixVars()
  {
    global $filter, $systemProject;
    $compareFilter = $this->CI->load->model_temp('UsersFilters');

    // --------------------------------------------------------Testing the empty name------------------------------------------------
    $filter->name="";
    $test = $filter->fixVars();
    $this->assertEquals("default custom filter", $filter->name, "Testing the empty name. It should return 'default custom filter'");

    // --------------------------------------------------Testing preg_replace on the name--------------------------------------------
    $filter->name = "HTW";
    $filter->fixVars();
    $this->assertEquals("HTW", $filter->name, "Testing with a valid name. It should return the name");

    $filter->name = "HTW#";
    $filter->fixVars();
    $this->assertEquals("HTW", $filter->name, "Testing with a invalid name. It should return the expected name");

    $filter->name = "HTW$";
    $filter->fixVars();
    $this->assertEquals("HTW", $filter->name, "Testing with a invalid name. It should return the expected name");

    $filter->name = "HTW%";
    $filter->fixVars();
    $this->assertEquals("HTW", $filter->name, "Testing with a invalid name. It should return the expected name");

    $filter->name = "HTW/";
    $filter->fixVars();
    $this->assertEquals("HTW", $filter->name, "Testing with a invalid name. It should return the expected name");

    $filter->name = "HTW#%?";
    $filter->fixVars();
    $this->assertEquals("HTW", $filter->name, "Testing with a valid name. It should return the name");

    $filter->name = "HTW#$%/?";
    $filter->fixVars();
    $this->assertEquals("HTW", $filter->name, "Testing with a valid name. It should return the name");

    //--------------------------------------------------------Testing the fixed_sort_order------------------------------------------------
    // Valid sort_order
    // time|AMOUNT|TOTAL|ENTRIES|TYPE
    $filter->sort_order = "time|||AMOUNT||||TOTAL|ENTRIES|TYPE";
    $test = $filter->fixVars();
    $this->assertEquals("time|AMOUNT|TOTAL|ENTRIES|TYPE", $filter->sort_order, "Valid sort order. Returns time|AMOUNT|TOTAL|ENTRIES|TYPE");

    // Invalid sort_order
    // "time amount total entries type"
    $filter->sort_order = "time amount total entries type";
    $test = $filter->fixVars();
    $this->assertEquals("", $filter->sort_order, "Invalid sort order, should return nothing");

    //-------------------------------------------------------fixFlag(array('view_notification', 'view_email', 'view_rss'))----------------
    $filter->view_notification = 2;
    $filter->view_email = -200;
    $filter->view_rss = 0;
    $test = $filter->fixVars();
    $cleanArray = array($filter->view_notification, $filter->view_email, $filter->view_rss);
    foreach ($cleanArray as $entry)
    {
      $this->assertContains($entry, array(0,1));
    }

    //------------------------------------------------------fixPosVal--------------------------------------------------------------------
    // Makes invalid numbers 0 or 1
    $filter->modified_high = "HELLO WORLD";
    $filter->modified_low = -500;
    $filter->amount_high = 0;
    $filter->amount_low = -1;
    $filter->total_high = 200;
    $filter->total_low = "HELLO WORLD";
    $filter->entries_high = -200;
    $filter->entries_low = "Brown bear";
    $test = $filter->fixVars();
    $cleanedArray = array($filter->modified_high, $filter->modified_low, $filter->amount_high, $filter->amount_low, $filter->total_high, $filter->total_low, $filter->entries_high, $filter->entries_low);
    foreach ($cleanedArray as $entry)
    {
      if(!is_numeric($entry) || is_string($entry))
      {
        $this->assertEquals(-1, $entry, "It was some string, so this should be -1");
      }
      else if($entry < 0)
      {
        $this->assertEquals(-1, $entry, "It was less than 0, so this should be -1");
      }
    }

  }

}
