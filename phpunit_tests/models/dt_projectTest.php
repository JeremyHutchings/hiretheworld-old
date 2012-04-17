<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * AddressTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class dt_projectTest extends CIUnit_TestCase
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
    parent::__construct('Address model, all');

    // Load the models that the tests below will need to use
    $this->CI->load->model('project');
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
    global $project;

    // Do not mock the class under test
    $project = $this->CI->project;

    //load categories and types for all tests
    $this->dbfixt(array('categories' => __CLASS__ . '/categories'));
    $this->dbfixt(array('dt_project_types' => __CLASS__ . '/dt_project_types'));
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
   * test function owner
   * 
   * 
  */

  public function testOwner()
  {
    global $project;
    
    // load fixtures
    $this->dbfixt(array('dt_projects' => __CLASS__ . '/project'));
    $this->dbfixt(array('users' => __CLASS__ . '/user'));

    $project->read(1);
    $this->assertEquals( $project->id, 1, "ID Must be 1");

    $owner = $project->owner();
    $this->assertEquals( $owner->first_name, 'David', 'First name must be David');
    $this->assertEquals( $owner->last_name, 'Denofreo', 'Last name must be Denofreo');
  }
  /**
   * test function moderation
   *
   * Test the moderation function with and without passing
   * in a phone number. 
   *
   */
  // public function testModeration()
  // {
  //   global $project;

  //   // load fixtures
  //   $this->dbfixt(array('dt_projects' => __CLASS__ . '/project'));
  //   $this->dbfixt(array('users' => __CLASS__ . '/user'));
  //   $this->dbfixt(array('addresses' => __CLASS__ . '/address'));

  //   $project->read(1);
  //   $this->assertEquals( $project->id, 1, "ID Must be 1");
  
  //   // we don't care what the current status of the project is, when it goes into moderation
  //   $project->moderation();
  //   $this->assertEquals(project::$_STATUS['Moderation'], $project->status, "Status should be set to moderation");

  //   // If we pass in a phone number, then a new phone number should be in the address table 
  //   $project->moderation( '778-123-4567' );
  //   $this->assertEquals( $project->owner()->address()->country_id, 39, "Country should be 39");
  //   $this->assertEquals( $project->owner()->address()->user_id, $project->owner_id, "Owner of the project and the address don't match");
  //   $this->assertEquals( $project->owner()->address()->phone_number, '778-123-4567', "Phone number isn't corrrect");

  //   // Now if there are no address records for this owner, then a new one should be created
  //   $project->owner()->address()->clear();
  //   $this->CI->db->query('TRUNCATE TABLE `addresses`');
  //   $project->moderation( '778-123-4567' );
  //   $this->assertEquals( $project->owner()->address()->country_id, null, "Country should be null");
  //   $this->assertEquals( $project->owner()->address()->user_id, $project->owner_id, "Owner of the project and the address don't match");
  //   $this->assertEquals( $project->owner()->address()->phone_number, '778-123-4567', "Phone number isn't corrrect");

  // }

}
