<?php
// TODO: Still need to work on test cases for exceptional situations.

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * Notificationtest_
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class fr_userTest extends CIUnit_TestCase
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
    parent::__construct('FR_User model');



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
    global $fr_user;
    // Declare globals so all the test functions below can use them


    // Load the models that the tests below will need to use
    $fr_user = $this->CI->load->model_temp('FR_User', true, false);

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

  public function testReadFromUsername()
  {
    // Test case give it a legal username and a bad username.
    return true;
    global $fr_user;
    $this->dbfixt(array('users' => 'FR_UserTest/users'));
    $this->assertFalse($fr_user->readFromUsername('I am awesome'));
    $this->assertTrue($fr_user->readFromUsername('benlittle'));
    $this->assertTrue($fr_user->readFromUsername('Spide-R'));
  }

  public function testHours()
  {
    return true;
    global $fr_user;
    $fr_user->id = 1;
    $this->dbfixt(array('fr_hours' => 'FR_UserTest/fr_hours'));
    $this->dbfixt(array('fr_assignments' => 'FR_UserTest/fr_assignments'));
    $this->dbfixt(array('fr_jobs' => 'FR_UserTest/fr_jobs'));
    $returnedValue = $fr_user->hours();
    var_dump($returnedValue);
  }

  public function testTeam()
  {
  }

  public function testRecentAssignment()
  {
  }

  public function testRecentActiveAssignment()
  {
  }

  public function testFRFeedbackAssignments()
  {
  }

  public function testNumberOfAssignments()
  {
  }

  public function testIsAssignedTo()
  {
  }

  public function testIsInvitedTo()
  {
  }

  public function testHasApplied()
  {
  }

  public function testRecentApplications()
  {
  }

  public function testNumberOfApplications()
  {
  }

  public function testReleaseIncompleteApplications()
  {
  }

  public function testDefaultNotifications()
  {
  }

  public function testAddInterst()
  {
  }

  public function testFilterOptions()
  {
  }

  public function testOptionValue()
  {
  }

  public function testRated()
  {
  }
}
